<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\RechargeCard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RechargeCardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $statusCounts = RechargeCard::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $query = RechargeCard::query()
            ->with(['tier:id,name', 'batch:id,name', 'redeemer:id,name,email'])
            ->latest();

        if ($request->filled('status') && $request->string('status')->toString() !== 'all') {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhereHas('redeemer', function ($redeemer) use ($search) {
                        $redeemer->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $cards = $query->paginate($request->integer('per_page', 20));
        $payload = $cards->toArray();
        $payload['status_counts'] = [
            'unused' => (int) ($statusCounts['unused'] ?? 0),
            'redeemed' => (int) ($statusCounts['redeemed'] ?? 0),
            'revoked' => (int) ($statusCounts['revoked'] ?? 0),
            'expired' => (int) ($statusCounts['expired'] ?? 0),
        ];

        return response()->json($payload);
    }

    public function revoke(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', Rule::in(['revoked'])],
        ]);

        $card = RechargeCard::query()->findOrFail($id);

        if ($card->status === 'revoked') {
            return response()->json(['message' => 'Card is already revoked', 'card' => $card]);
        }

        $card->update([
            'status' => 'revoked',
            'revoked_by' => $request->user()->id,
            'revoked_at' => now(),
            'revocation_reason' => $validated['reason'] ?? null,
            'next_grant_at' => null,
        ]);

        return response()->json([
            'message' => 'Recharge card revoked',
            'card' => $card->fresh(['tier', 'batch', 'redeemer']),
        ]);
    }
}
