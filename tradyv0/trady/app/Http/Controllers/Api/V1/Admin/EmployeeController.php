<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    private const VALID_PERMISSIONS = [
        'customers-page',
        'suppliers-page',
        'products-page',
        'categories-page',
        'currencies-page',
        'sales-page',
        'commissions-page',
        'orders-page',
        'messages-page',
        'card-generator-page',
        'withdrawal-requests-page',
        'ads-page',
        'shipping-page',
        'expenses-page',
        'debts-page',
    ];

    public function index(Request $request): JsonResponse
    {
        $query = Employee::with('user')->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return response()->json($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatedEmployee($request);

        $employee = DB::transaction(function () use ($request, $validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'employee',
                'is_active' => true,
            ]);

            return Employee::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'permissions' => array_values(array_unique($validated['permissions'] ?? [])),
                'is_active' => true,
                'created_by' => $request->user()->id,
            ]);
        });

        return response()->json([
            'message' => 'Employee created',
            'employee' => $employee->load('user'),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $employee = Employee::with('user')->findOrFail($id);
        $validated = $this->validatedEmployee($request, $employee);

        DB::transaction(function () use ($employee, $validated) {
            $employeeData = collect($validated)->only(['name', 'email', 'permissions', 'is_active'])->all();
            if (isset($employeeData['permissions'])) {
                $employeeData['permissions'] = array_values(array_unique($employeeData['permissions']));
            }

            $employee->update($employeeData);

            $userData = collect($validated)->only(['name', 'email', 'is_active'])->all();
            $userData['role'] = 'employee';
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $employee->user->update($userData);
        });

        return response()->json([
            'message' => 'Employee updated',
            'employee' => $employee->fresh('user'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $employee = Employee::with('user')->findOrFail($id);
        $employee->user?->delete();

        return response()->json(['message' => 'Employee deleted']);
    }

    private function validatedEmployee(Request $request, ?Employee $employee = null): array
    {
        $userId = $employee?->user_id;
        $employeeId = $employee?->id;
        $creating = !$employee;

        return $request->validate([
            'name' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'email' => [
                $creating ? 'required' : 'sometimes',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
                Rule::unique('employees', 'email')->ignore($employeeId),
            ],
            'password' => [$creating ? 'required' : 'nullable', 'string', 'min:6'],
            'permissions' => [$creating ? 'required' : 'sometimes', 'array', 'min:1'],
            'permissions.*' => ['string', Rule::in(self::VALID_PERMISSIONS)],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
