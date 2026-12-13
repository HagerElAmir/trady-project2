<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardTier;
use App\Models\RechargeCard;
use App\Models\RechargeCardBatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RechargeCardBatchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $batches = RechargeCardBatch::query()
            ->with(['tier:id,name', 'creator:id,name'])
            ->withCount(['cards', 'unusedCards', 'redeemedCards', 'revokedCards'])
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return response()->json($batches);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'card_tier_id' => ['required', 'exists:card_tiers,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:today'],
            'is_nonstop' => ['sometimes', 'boolean'],
        ]);

        $tier = CardTier::query()->where('is_active', true)->findOrFail($validated['card_tier_id']);
        $isNonstop = (bool) ($validated['is_nonstop'] ?? $tier->is_nonstop);
        $expiresAt = (!$isNonstop && !empty($validated['expires_at']))
            ? Carbon::parse($validated['expires_at'])->endOfDay()
            : null;

        if (!$expiresAt && !$isNonstop && $tier->default_expires_in_days) {
            $expiresAt = now()->addDays((int) $tier->default_expires_in_days)->endOfDay();
        }

        if ($tier->recurring_points > 0 && !$isNonstop && !$expiresAt) {
            return response()->json([
                'message' => 'Set an expiry date or enable nonstop rewards for recurring card tiers.',
            ], 422);
        }

        $batch = DB::transaction(function () use ($request, $validated, $tier, $isNonstop, $expiresAt) {
            $batch = RechargeCardBatch::query()->create([
                'card_tier_id' => $tier->id,
                'created_by' => $request->user()->id,
                'name' => $validated['name'] ?: $tier->name . ' batch',
                'quantity' => (int) $validated['quantity'],
                'generated_count' => 0,
                'initial_points' => $tier->initial_points,
                'recurring_points' => $tier->recurring_points,
                'recurring_interval' => $tier->recurring_interval,
                'recurring_interval_days' => $tier->recurring_interval_days,
                'expires_at' => $expiresAt,
                'is_nonstop' => $isNonstop,
                'price_egp' => $tier->price_egp,
                'price_usd' => $tier->price_usd,
                'price_gbp' => $tier->price_gbp,
                'metadata' => ['tier_snapshot' => $tier->toArray()],
            ]);

            for ($i = 0; $i < (int) $validated['quantity']; $i++) {
                RechargeCard::query()->create([
                    'recharge_card_batch_id' => $batch->id,
                    'card_tier_id' => $tier->id,
                    'code' => $this->uniqueCode(),
                    'name' => $tier->name,
                    'initial_points' => $tier->initial_points,
                    'recurring_points' => $tier->recurring_points,
                    'recurring_interval' => $tier->recurring_interval,
                    'recurring_interval_days' => $tier->recurring_interval_days,
                    'expires_at' => $expiresAt,
                    'is_nonstop' => $isNonstop,
                    'price_egp' => $tier->price_egp,
                    'price_usd' => $tier->price_usd,
                    'price_gbp' => $tier->price_gbp,
                    'status' => 'unused',
                ]);
            }

            $batch->update(['generated_count' => (int) $validated['quantity']]);

            return $batch->fresh(['tier', 'cards']);
        });

        return response()->json([
            'message' => 'Recharge cards generated',
            'batch' => $batch,
        ], 201);
    }

    private function uniqueCode(): string
    {
        do {
            $code = 'Trady-' . Str::upper(Str::random(4)) . '-' . Str::upper(Str::random(4));
        } while (RechargeCard::query()->where('code', $code)->exists());

        return $code;
    }
}
