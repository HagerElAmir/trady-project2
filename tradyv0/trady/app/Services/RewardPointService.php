<?php

namespace App\Services;

use App\Models\Order;
use App\Models\RechargeCard;
use App\Models\RewardSetting;
use App\Models\User;
use App\Models\UserPointTransaction;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RewardPointService
{
    private const DEFAULT_POINTS_PER_USD = 100.0;

    public function pointsPerUsd(): float
    {
        $setting = RewardSetting::query()->where('key', 'points_per_usd')->first();
        $points = (float) data_get($setting?->value ?? [], 'points', self::DEFAULT_POINTS_PER_USD);

        return max(0.01, $points);
    }

    public function setPointsPerUsd(float $points): RewardSetting
    {
        return RewardSetting::query()->updateOrCreate(
            ['key' => 'points_per_usd'],
            ['value' => ['points' => max(0.01, $points)]]
        );
    }

    public function syncDueRecurringRewards(User $user): User
    {
        return DB::transaction(function () use ($user) {
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $now = now();

            $cards = RechargeCard::query()
                ->where('redeemed_by', $lockedUser->id)
                ->where('status', 'redeemed')
                ->where('recurring_points', '>', 0)
                ->whereNotNull('next_grant_at')
                ->where('next_grant_at', '<=', $now)
                ->lockForUpdate()
                ->get();

            foreach ($cards as $card) {
                $this->grantDueRecurringRewards($lockedUser, $card, $now);
            }

            return $lockedUser->fresh();
        });
    }

    public function redeemCard(User $user, string $code): RechargeCard
    {
        $normalizedCode = $this->normalizeCode($code);

        return DB::transaction(function () use ($user, $normalizedCode) {
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $card = RechargeCard::query()
                ->where('code', $normalizedCode)
                ->lockForUpdate()
                ->first();

            if (!$card) {
                throw ValidationException::withMessages(['code' => 'Card code was not found.']);
            }

            if ($card->status === 'redeemed') {
                throw ValidationException::withMessages(['code' => 'This card was already redeemed.']);
            }

            if ($card->status === 'revoked') {
                throw ValidationException::withMessages(['code' => 'This card was revoked by the admin.']);
            }

            if ($card->expires_at && $card->expires_at->isPast()) {
                $card->update(['status' => 'expired']);
                throw ValidationException::withMessages(['code' => 'This card has expired.']);
            }

            $now = now();
            $card->fill([
                'status' => 'redeemed',
                'redeemed_by' => $lockedUser->id,
                'redeemed_at' => $now,
                'last_granted_at' => $now,
                'next_grant_at' => $this->nextGrantAt($card, $now),
            ])->save();

            if ($card->initial_points > 0) {
                $this->credit(
                    $lockedUser,
                    $card->initial_points,
                    'card_redeem',
                    $card,
                    null,
                    "Redeemed {$card->name}",
                    ['code' => $card->code]
                );
            }

            return $card->fresh(['tier']);
        });
    }

    public function discountPreview(User $user, int $requestedPoints, float $subtotal): array
    {
        $syncedUser = $this->syncDueRecurringRewards($user);

        return $this->discountPreviewForBalance(
            (int) $syncedUser->points_balance,
            $requestedPoints,
            $subtotal
        );
    }

    public function discountPreviewForBalance(int $balance, int $requestedPoints, float $subtotal): array
    {
        $pointsPerUsd = $this->pointsPerUsd();
        $subtotal = max(0, round($subtotal, 2));
        $requestedPoints = max(0, $requestedPoints);
        $maxPointsForSubtotal = (int) floor($subtotal * $pointsPerUsd);
        $appliedPoints = min($requestedPoints, max(0, $balance), $maxPointsForSubtotal);
        $discountUsd = min($subtotal, round($appliedPoints / $pointsPerUsd, 2));

        return [
            'points_balance' => max(0, $balance),
            'requested_points' => $requestedPoints,
            'applied_points' => $appliedPoints,
            'points_per_usd' => $pointsPerUsd,
            'discount_usd' => $discountUsd,
            'remaining_balance' => max(0, $balance - $appliedPoints),
            'subtotal_after_discount' => max(0, round($subtotal - $discountUsd, 2)),
            'max_points_for_subtotal' => $maxPointsForSubtotal,
        ];
    }

    public function spendForOrder(User $lockedUser, Order $order, int $points, float $discountUsd): ?UserPointTransaction
    {
        if ($points <= 0) {
            return null;
        }

        if ((int) $lockedUser->points_balance < $points) {
            throw ValidationException::withMessages([
                'points_to_apply' => 'You do not have enough points for this discount.',
            ]);
        }

        $lockedUser->points_balance = (int) $lockedUser->points_balance - $points;
        $lockedUser->save();

        return UserPointTransaction::query()->create([
            'user_id' => $lockedUser->id,
            'order_id' => $order->id,
            'type' => 'order_discount',
            'points' => -$points,
            'balance_after' => (int) $lockedUser->points_balance,
            'description' => "Used {$points} points on order {$order->order_number}",
            'metadata' => [
                'discount_usd' => $discountUsd,
                'points_per_usd' => $this->pointsPerUsd(),
            ],
        ]);
    }

    public function credit(
        User $lockedUser,
        int $points,
        string $type,
        ?RechargeCard $card = null,
        ?Order $order = null,
        ?string $description = null,
        array $metadata = []
    ): UserPointTransaction {
        $points = max(0, $points);
        $lockedUser->points_balance = (int) $lockedUser->points_balance + $points;
        $lockedUser->save();

        return UserPointTransaction::query()->create([
            'user_id' => $lockedUser->id,
            'recharge_card_id' => $card?->id,
            'order_id' => $order?->id,
            'type' => $type,
            'points' => $points,
            'balance_after' => (int) $lockedUser->points_balance,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }

    public function intervalDaysFor(string $interval, ?int $customDays = null): ?int
    {
        return match ($interval) {
            'day' => 1,
            'every_other_day' => 2,
            'week' => 7,
            'custom' => $customDays && $customDays > 0 ? $customDays : null,
            default => null,
        };
    }

    public function normalizeIntervalDays(string $interval, ?int $customDays = null): ?int
    {
        return $this->intervalDaysFor($interval, $customDays);
    }

    private function grantDueRecurringRewards(User $lockedUser, RechargeCard $card, CarbonInterface $now): void
    {
        $intervalDays = $this->intervalDaysFor($card->recurring_interval, $card->recurring_interval_days);

        if (!$intervalDays || $card->recurring_points <= 0 || !$card->next_grant_at) {
            $card->next_grant_at = null;
            $card->save();
            return;
        }

        $nextGrantAt = $card->next_grant_at->copy();
        $lastGrantedAt = null;
        $grantCount = 0;
        $points = 0;

        while ($nextGrantAt->lessThanOrEqualTo($now) && $grantCount < 365) {
            if (!$card->is_nonstop && $card->expires_at && $nextGrantAt->greaterThan($card->expires_at)) {
                break;
            }

            $grantCount++;
            $points += (int) $card->recurring_points;
            $lastGrantedAt = $nextGrantAt->copy();
            $nextGrantAt->addDays($intervalDays);
        }

        if ($points > 0) {
            $this->credit(
                $lockedUser,
                $points,
                'recurring_reward',
                $card,
                null,
                "Recurring reward from {$card->name}",
                ['grant_count' => $grantCount, 'code' => $card->code]
            );
            $card->last_granted_at = $lastGrantedAt;
        }

        $card->next_grant_at = (!$card->is_nonstop && $card->expires_at && $nextGrantAt->greaterThan($card->expires_at))
            ? null
            : $nextGrantAt;
        $card->save();
    }

    private function nextGrantAt(RechargeCard $card, CarbonInterface $from): ?CarbonInterface
    {
        $intervalDays = $this->intervalDaysFor($card->recurring_interval, $card->recurring_interval_days);

        if (!$intervalDays || $card->recurring_points <= 0) {
            return null;
        }

        $nextGrantAt = $from->copy()->addDays($intervalDays);

        if (!$card->is_nonstop && $card->expires_at && $nextGrantAt->greaterThan($card->expires_at)) {
            return null;
        }

        return $nextGrantAt;
    }

    private function normalizeCode(string $code): string
    {
        return strtoupper(trim($code));
    }
}
