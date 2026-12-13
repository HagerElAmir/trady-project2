<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminPermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->role !== 'employee' || !$user->is_active) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $employee = $user->employeeProfile;
        $employeePermissions = $employee?->permissions ?? [];

        if (!$employee || !$employee->is_active) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (in_array('*', $employeePermissions, true) || collect($permissions)->contains(fn ($permission) => in_array($permission, $employeePermissions, true))) {
            return $next($request);
        }

        return response()->json(['message' => 'Forbidden'], 403);
    }
}
