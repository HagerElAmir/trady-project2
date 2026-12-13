<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardTier;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CardTierController extends Controller
{
    public function index(): JsonResponse
    {
        $tiers = CardTier::query()
            ->withCount(['batches', 'cards'])
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return response()->json($tiers);
    }

    public function store(Request $request, RewardPointService $rewards): JsonResponse
    {
        $tier = CardTier::query()->create($this->validatedTier($request, $rewards));

        return response()->json([
            'message' => 'Card tier created',
            'tier' => $tier,
        ], 201);
    }

    public function update(Request $request, int $id, RewardPointService $rewards): JsonResponse
    {
        $tier = CardTier::query()->findOrFail($id);
        $tier->update($this->validatedTier($request, $rewards, false, $tier));

        return response()->json([
            'message' => 'Card tier updated',
            'tier' => $tier->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $tier = CardTier::query()->findOrFail($id);
        $tier->update(['is_active' => false]);

        return response()->json(['message' => 'Card tier disabled']);
    }

    private function validatedTier(Request $request, RewardPointService $rewards, bool $creating = true, ?CardTier $tier = null): array
    {
        $validated = $request->validate([
            'name' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'initial_points' => [$creating ? 'required' : 'sometimes', 'integer', 'min:0', 'max:1000000'],
            'recurring_points' => [$creating ? 'required' : 'sometimes', 'integer', 'min:0', 'max:1000000'],
            'recurring_interval' => [$creating ? 'required' : 'sometimes', Rule::in(['none', 'day', 'every_other_day', 'week', 'custom'])],
            'recurring_interval_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'default_expires_in_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'is_nonstop' => ['sometimes', 'boolean'],
            'price_egp' => ['sometimes', 'numeric', 'min:0', 'max:999999.99'],
            'price_usd' => ['sometimes', 'numeric', 'min:0', 'max:999999.99'],
            'price_gbp' => ['sometimes', 'numeric', 'min:0', 'max:999999.99'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $recurringPoints = (int) ($validated['recurring_points'] ?? $tier?->recurring_points ?? 0);
        $interval = $validated['recurring_interval'] ?? $tier?->recurring_interval ?? 'none';

        if ($recurringPoints === 0) {
            $validated['recurring_interval'] = 'none';
            $validated['recurring_interval_days'] = null;
        } else {
            if ($interval === 'none') {
                throw ValidationException::withMessages([
                    'recurring_interval' => 'Choose a recurring interval when recurring points are greater than zero.',
                ]);
            }

            $validated['recurring_interval_days'] = $rewards->normalizeIntervalDays(
                $interval,
                $validated['recurring_interval_days'] ?? null
            );

            if (!$validated['recurring_interval_days']) {
                throw ValidationException::withMessages([
                    'recurring_interval_days' => 'Set a valid recurring interval length.',
                ]);
            }
        }

        return $validated;
    }
}
