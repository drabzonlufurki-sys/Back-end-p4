<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim($user->rolename ?? ''));
        $allowedRoles = array_map(fn ($role) => strtolower(trim($role)), $roles);

        if (!in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Onvoldoende rechten');
        }

        return $next($request);
    }
}
