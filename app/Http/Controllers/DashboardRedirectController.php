<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController extends Controller
{
    /**
     * Redirect the user to the appropriate dashboard.
     */
    public function index()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                \Illuminate\Support\Facades\Log::info('DashboardRedirect: No user found, redirecting to login');
                return redirect()->route('login');
            }

            // ... [rest of the logic] ...
            // (Note: I'm keeping the logic but wrapping it)

            // Allow super admin bypass early
            if ($user->hasRole('super_admin')) {
                return redirect()->route('admin.super.dashboard');
            }

            // Resolve salon slug safely
            $slug = null;
            if ($user->salon_id) {
                $user->load('salon');
                if ($user->salon && !empty(trim($user->salon->slug))) {
                    $slug = trim($user->salon->slug);
                }
            }
            if (!$slug) {
                $slug = session('current_salon_slug') ?? (app()->bound('current_salon') ? optional(app('current_salon'))->slug : null) ?? 'demo-salon';
            }

            // Customer portal redirect
            if ($user->hasRole('customer') && !$user->hasAnyRole(['salon_admin', 'manager', 'super_admin'])) {
                // If user is primarily customer (no employee role, or customer profile without staff profile)
                if (!$user->hasRole('employee') || ($user->customer()->exists() && !$user->employee()->exists())) {
                    return redirect()->route('customer.dashboard', ['salon_slug' => $slug]);
                }
            }

            // Normal redirection logic...
            if ($user->salon_id && $slug) {
                $hasAdminOrCustomRole = $user->roles()
                    ->whereNotIn('name', ['employee', 'customer'])
                    ->get()
                    ->contains(fn ($role) => method_exists($role, 'isActive') ? $role->isActive() : (bool) ($role->status ?? true));

                if ($user->hasRole('employee') && !$hasAdminOrCustomRole) {
                    $canUsePos = $user->salon && $user->salon->canUseFeature('POS System') && \App\Helpers\ModuleHelper::posEnabled() && $user->can('pos.view');
                    if ($canUsePos) {
                        return redirect()->route('admin.pos.index', ['salon_slug' => $slug, 'view' => 'barber']);
                    }
                    return redirect()->route('employee.dashboard', ['salon_slug' => $slug]);
                }

                if ($user->hasRole('customer')) {
                    return redirect()->route('customer.dashboard', ['salon_slug' => $slug]);
                }

                return redirect()->route('dashboard', ['salon_slug' => $slug]);
            }

            // Fallback
            Auth::logout();
            return redirect()->route('home')->with('error', 'Temporary issue accessing dashboard. Please try again later.');

        } catch (\Exception $e) {
            \Log::error("DashboardRedirect Error: " . $e->getMessage());
            // Safe fallback if DB is locked
            if (Auth::check() && Auth::user()->hasRole('super_admin')) {
                return redirect()->route('admin.super.dashboard');
            }
            return redirect()->route('home')->with('error', 'Database is currently busy. Please refresh in a moment.');
        }
    }
}
