<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\UserPointTransaction;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function wallet(Request $request, RewardPointService $rewards): JsonResponse
    {
        $user = $rewards->syncDueRecurringRewards($request->user());

        return response()->json($this->walletPayload($user, $rewards));
    }

    public function redeemCard(Request $request, RewardPointService $rewards): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255'],
        ]);

        $card = $rewards->redeemCard($request->user(), $validated['code']);
        $user = $request->user()->fresh();

        return response()->json([
            'message' => 'Card redeemed successfully',
            'card' => $card,
            'wallet' => $this->walletPayload($user, $rewards),
        ]);
    }

    public function discountPreview(Request $request, RewardPointService $rewards): JsonResponse
    {
        $validated = $request->validate([
            'points' => ['required', 'integer', 'min:0'],
            'subtotal' => ['nullable', 'numeric', 'min:0'],
        ]);

        $subtotal = array_key_exists('subtotal', $validated)
            ? (float) $validated['subtotal']
            : $this->cartSubtotal($request);

        return response()->json($rewards->discountPreview(
            $request->user(),
            (int) $validated['points'],
            $subtotal
        ));
    }

    private function walletPayload($user, RewardPointService $rewards): array
    {
        return [
            'points_balance' => (int) $user->points_balance,
            'points_per_usd' => $rewards->pointsPerUsd(),
            'transactions' => UserPointTransaction::query()
                ->where('user_id', $user->id)
                ->latest()
                ->limit(20)
                ->get(),
            'active_cards' => $user->redeemedRechargeCards()
                ->with('tier:id,name')
                ->whereIn('status', ['redeemed'])
                ->latest('redeemed_at')
                ->limit(20)
                ->get(),
        ];
    }

    private function cartSubtotal(Request $request): float
    {
        return (float) Cart::query()
            ->where('user_id', $request->user()->id)
            ->get()
            ->sum(fn (Cart $item) => $item->getSubtotal());
    }
}
