<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffOrCustomRole
{
    /**
     * Allow super_admin or any authenticated salon user who holds at least one
     * active non-customer role (including custom salon roles) or direct permissions.
     * Pure customer accounts are strictly forbidden from admin routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Unauthorized.');
        }

        if ($user->hasRole('super_admin')) {
            return $next($request);
        }

        $hasStaffOrCustomRole = $user->roles()
            ->where('name', '!=', 'customer')
            ->get()
            ->contains(fn ($role) => method_exists($role, 'isActive') ? $role->isActive() : (bool) ($role->status ?? true));

        if (!$hasStaffOrCustomRole && $user->permissions()->count() === 0) {
            abort(403, 'User does not have the right roles.');
        }

        return $next($request);
    }
}
