<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RewardSettingController extends Controller
{
    public function show(RewardPointService $rewards): JsonResponse
    {
        return response()->json([
            'points_per_usd' => $rewards->pointsPerUsd(),
        ]);
    }

    public function update(Request $request, RewardPointService $rewards): JsonResponse
    {
        $validated = $request->validate([
            'points_per_usd' => ['required', 'numeric', 'min:0.01', 'max:100000'],
        ]);

        $rewards->setPointsPerUsd((float) $validated['points_per_usd']);

        return response()->json([
            'message' => 'Reward settings updated',
            'points_per_usd' => $rewards->pointsPerUsd(),
        ]);
    }
}
