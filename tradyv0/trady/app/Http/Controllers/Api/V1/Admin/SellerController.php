<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SellerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Seller::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $sellers = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($sellers);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateSeller($request, 'required|email|unique:sellers,email');
        $validated['is_active'] = true;
        $validated['online_payments'] = $validated['online_payments'] ?? $validated['phone'] ?? '';

        $password = $validated['password'] ?? $validated['phone'] ?? 'password';
        unset($validated['password']);

        $seller = DB::transaction(function () use ($validated, $password) {
            $user = User::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'password' => Hash::make($password),
                    'role' => 'seller',
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'is_active' => true,
                ]
            );

            $validated['user_id'] = $user->id;

            return Seller::create($validated);
        });

        return response()->json([
            'message' => 'Seller created',
            'seller' => $seller,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $seller = Seller::with('products')->findOrFail($id);
        return response()->json($seller);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $seller = Seller::findOrFail($id);
        $validated = $this->validateSeller($request, 'sometimes|email|unique:sellers,email,' . $id, true);

        $password = $validated['password'] ?? null;
        unset($validated['password']);

        DB::transaction(function () use ($seller, $validated, $password) {
            $seller->update($validated);

            if ($seller->user) {
                $userData = array_filter([
                    'name' => $seller->name,
                    'email' => $seller->email,
                    'role' => 'seller',
                    'phone' => $seller->phone,
                    'address' => $seller->address,
                    'is_active' => $seller->is_active,
                ], fn ($value) => $value !== null);

                if ($password) {
                    $userData['password'] = Hash::make($password);
                }

                $seller->user->update($userData);
            }
        });

        return response()->json([
            'message' => 'Seller updated',
            'seller' => $seller,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Seller::findOrFail($id)->delete();
        return response()->json(['message' => 'Seller deleted']);
    }

    private function validateSeller(Request $request, string $emailRule, bool $partial = false): array
    {
        return $request->validate([
            'name' => ($partial ? 'sometimes' : 'required') . '|string|max:255',
            'email' => $emailRule,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'online_payments' => 'nullable|string|max:30',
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
