<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function broadcast(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'type'    => 'sometimes|string|max:50',
        ]);

        $customers = User::where('role', 'customer')->get();

        foreach ($customers as $customer) {
            Notification::create([
                'user_id' => $customer->id,
                'type'    => $validated['type'] ?? 'admin',
                'title'   => $validated['title'],
                'message' => $validated['message'],
            ]);
        }

        return response()->json([
            'message' => 'Notification sent to ' . $customers->count() . ' customers',
        ]);
    }

    public function sendToUser(Request $request, int $userId): JsonResponse
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'type'    => 'sometimes|string|max:50',
        ]);

        $user = User::findOrFail($userId);

        Notification::create([
            'user_id' => $user->id,
            'type'    => $validated['type'] ?? 'admin',
            'title'   => $validated['title'],
            'message' => $validated['message'],
        ]);

        return response()->json(['message' => 'Notification sent to ' . $user->name]);
    }
}