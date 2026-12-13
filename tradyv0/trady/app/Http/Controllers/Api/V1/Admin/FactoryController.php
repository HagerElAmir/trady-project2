<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FactoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Factory::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $factories = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($factories);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateFactory($request, 'required|email|unique:factories,email');
        $validated['is_active'] = true;

        $password = $validated['password'] ?? $validated['phone'] ?? 'password';
        unset($validated['password']);

        $factory = DB::transaction(function () use ($validated, $password) {
            $user = User::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'password' => Hash::make($password),
                    'role' => 'factory',
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'is_active' => true,
                ]
            );

            $validated['user_id'] = $user->id;

            return Factory::create($validated);
        });

        return response()->json([
            'message' => 'Factory created',
            'factory' => $factory,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $factory = Factory::findOrFail($id);
        return response()->json($factory);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $factory = Factory::findOrFail($id);
        $validated = $this->validateFactory($request, 'sometimes|email|unique:factories,email,' . $id, true);

        $password = $validated['password'] ?? null;
        unset($validated['password']);

        DB::transaction(function () use ($factory, $validated, $password) {
            $factory->update($validated);

            if ($factory->user) {
                $userData = array_filter([
                    'name' => $factory->name,
                    'email' => $factory->email,
                    'role' => 'factory',
                    'phone' => $factory->phone,
                    'address' => $factory->address,
                    'is_active' => $factory->is_active,
                ], fn ($value) => $value !== null);

                if ($password) {
                    $userData['password'] = Hash::make($password);
                }

                $factory->user->update($userData);
            }
        });

        return response()->json([
            'message' => 'Factory updated',
            'factory' => $factory,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Factory::findOrFail($id)->delete();
        return response()->json(['message' => 'Factory deleted']);
    }

    private function validateFactory(Request $request, string $emailRule, bool $partial = false): array
    {
        return $request->validate([
            'name' => ($partial ? 'sometimes' : 'required') . '|string|max:255',
            'email' => $emailRule,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'online_payment' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
            'cut_percentage' => 'nullable|numeric|min:0|max:100',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
            'bank_iban' => 'nullable|string|max:255',
        ]);
    }
}
