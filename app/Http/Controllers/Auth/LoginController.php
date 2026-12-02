<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        // $this->middleware('guest')->except('logout');
    }

    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home.dashboard');
        }

        if ($request->query('mode') !== 'password') {
            $deviceService = app(\App\Services\TrustedDeviceService::class);
            $device = $deviceService->getTrustedDeviceFromRequest($request);
            if ($device && $device->user && $device->user->devicePin && $device->user->devicePin->pin_enabled) {
                return redirect()->route('pin.login');
            }
        }

        $settings = app(\App\Services\SettingsService::class);
        $appName = $settings->get('app_name', config('app.name', 'SalonPro'));
        $appLogo = $settings->getLogoUrl();
        $faviconUrl = $settings->getFaviconUrl();
        $activeRole = $request->query('role', 'salon');

        return view('auth.login', compact('settings', 'appName', 'appLogo', 'faviconUrl', 'activeRole'));
    }

    public function showAdminLoginForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home.dashboard');
        }

        if ($request->query('mode') !== 'password') {
            $deviceService = app(\App\Services\TrustedDeviceService::class);
            $device = $deviceService->getTrustedDeviceFromRequest($request);
            if ($device && $device->user && $device->user->devicePin && $device->user->devicePin->pin_enabled) {
                return redirect()->route('pin.login');
            }
        }

        $settings = app(\App\Services\SettingsService::class);
        $appName = $settings->get('app_name', config('app.name', 'SalonPro'));
        $appLogo = $settings->getLogoUrl();
        $faviconUrl = $settings->getFaviconUrl();
        $activeRole = 'admin';

        return view('auth.admin-login', compact('settings', 'appName', 'appLogo', 'faviconUrl', 'activeRole'));
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            $user->load('salon'); // Eager load salon relationship

            // Check if user has any staff, admin, or custom role (pure customers must use customer login)
            $hasStaffOrAdminRole = $user->roles()
                ->where('name', '!=', 'customer')
                ->get()
                ->contains(fn ($role) => method_exists($role, 'isActive') ? $role->isActive() : (bool) ($role->status ?? true));
            if ($hasStaffOrAdminRole) {
                // Refresh permissions
                $user->forgetCachedPermissions();
                $user->load('roles.permissions');

                // Single Salon Mode Handling
                if (env('SINGLE_SALON_MODE', false)) {
                    $slug = env('SINGLE_SALON_SLUG', 'intranet');
                    if ($user->hasRole('employee')) {
                        $canUsePos = $user->salon && $user->salon->canUseFeature('POS System') && \App\Helpers\ModuleHelper::posEnabled() && $user->can('pos.view');
                        if ($canUsePos) {
                            return redirect()->route('admin.pos.index', ['salon_slug' => $slug, 'view' => 'barber']);
                        }
                        return redirect()->route('employee.dashboard', ['salon_slug' => $slug]);
                    }
                    return redirect()->route('dashboard', ['salon_slug' => $slug]);
                }

                // Route Super Admin to Super Admin dashboard
                if ($user->hasRole('super_admin')) {
                    return redirect()->intended('/admin/dashboard');
                }

                // Route customer portal users to their dashboard
                if ($user->hasRole('customer') && !$user->hasAnyRole(['salon_admin', 'manager', 'employee', 'super_admin'])) {
                    $slug = $user->salon?->slug ?? session('current_salon_slug') ?? 'default';
                    return redirect()->route('customer.dashboard', ['salon_slug' => $slug]);
                }

                // SaaS Check for salon users
                if ($user->salon) {
                    if (!$user->salon->is_active) {
                        // Check if there's a pending subscription (e.g. manual payment waiting for approval)
                        $pendingSubscription = $user->salon->subscriptions()
                            ->where('status', 'pending')
                            ->latest()
                            ->first();

                        if (!$pendingSubscription) {
                            Auth::logout();
                            return back()->withErrors(['email' => 'Your salon subscription has expired or is inactive.']);
                        }
                        // If pending subscription exists, allow login so they can see the pending approval page
                    }

                    if (!$user->salon->activeSubscription) {
                        // Allow login if pending subscription exists
                        $pendingSubscription = $user->salon->subscriptions()
                            ->where('status', 'pending')
                            ->latest()
                            ->first();

                        if (!$pendingSubscription) {
                            Auth::logout();
                            return back()->withErrors(['email' => 'Your salon does not have an active subscription.']);
                        }
                    }

                    // Set salon context in session
                    session(['salon_id' => $user->salon_id]);
                } else {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Your account is not properly configured.']);
                }

                // Check if eligible for Trusted Device registration
                $deviceService = app(\App\Services\TrustedDeviceService::class);
                $forgetOtherUserCookie = null;
                if ($deviceService->isUserEligible($user)) {
                    $currentDevice = $deviceService->getTrustedDeviceFromRequest($request);
                    if ($currentDevice && $currentDevice->user_id !== $user->id) {
                        $forgetOtherUserCookie = $deviceService->createForgetCookie();
                        $currentDevice = null;
                    }
                    if (!$currentDevice && !session('pin_setup_skipped')) {
                        session(['pin_setup_pending' => true]);
                        $response = redirect()->route('pin.setup.prompt');
                        if ($forgetOtherUserCookie) {
                            $response->withCookie($forgetOtherUserCookie);
                        }
                        return $response;
                    }
                }

                // Redirect pure employees to POS barber screen or employee dashboard
                $hasAdminOrCustomRole = $user->roles()
                    ->whereNotIn('name', ['employee', 'customer'])
                    ->get()
                    ->contains(fn ($role) => method_exists($role, 'isActive') ? $role->isActive() : (bool) ($role->status ?? true));

                if ($user->hasRole('employee') && !$hasAdminOrCustomRole) {
                    $canUsePos = $user->salon && $user->salon->canUseFeature('POS System') && \App\Helpers\ModuleHelper::posEnabled() && $user->can('pos.view');
                    if ($canUsePos) {
                        return redirect()->route('admin.pos.index', ['salon_slug' => $user->salon->slug, 'view' => 'barber']);
                    }
                    return redirect()->route('employee.dashboard', ['salon_slug' => $user->salon->slug]);
                }

                // If user's salon operates as barber or has barber plan, route directly to terminal POS interface only if authorized
                if ($user->salon && $user->salon->isBarber() && $user->can('pos.view') && \App\Helpers\ModuleHelper::posEnabled()) {
                    return redirect()->route('admin.pos.index', ['salon_slug' => $user->salon->slug]);
                }

                return redirect()->route('dashboard', ['salon_slug' => $user->salon->slug]);
            }

            Auth::logout();
            return back()->withErrors(['email' => 'You do not have admin access.']);
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginInput = trim((string)$request->input('email'));
        $credentials = [
            'email' => $loginInput,
            'password' => $request->input('password'),
        ];

        // Allow customers to sign in with phone number as well as email
        if (!filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $matchingCustomers = \App\Models\Customer::where(function ($q) use ($loginInput) {
                    $q->where('phone', $loginInput)
                      ->orWhere('secondary_number', $loginInput);
                })
                ->whereNotNull('user_id')
                ->with('user')
                ->get();

            // Disambiguate across multiple linked portal accounts by verifying password hash
            $resolvedEmail = null;
            foreach ($matchingCustomers as $mc) {
                if ($mc->user && \Illuminate\Support\Facades\Hash::check($credentials['password'], $mc->user->password)) {
                    $resolvedEmail = $mc->user->email;
                    break;
                }
            }

            if (!$resolvedEmail && $matchingCustomers->isNotEmpty() && $matchingCustomers->first()->user) {
                $resolvedEmail = $matchingCustomers->first()->user->email;
            }

            if ($resolvedEmail) {
                $credentials['email'] = $resolvedEmail;
            }
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            $user->load('salon'); // Eager load salon relationship

            // Refresh permissions
            $user->forgetCachedPermissions();
            $user->load('roles.permissions');

            // Single Salon Mode Handling
            if (env('SINGLE_SALON_MODE', false)) {
                $slug = env('SINGLE_SALON_SLUG', 'intranet');
                if ($user->hasRole('employee')) {
                    $canUsePos = $user->salon && $user->salon->canUseFeature('POS System') && \App\Helpers\ModuleHelper::posEnabled() && $user->can('pos.view');
                    if ($canUsePos) {
                        return redirect()->route('admin.pos.index', ['salon_slug' => $slug, 'view' => 'barber']);
                    }
                    return redirect()->route('employee.dashboard', ['salon_slug' => $slug]);
                }
                return redirect()->route('dashboard', ['salon_slug' => $slug]);
            }

            // Route based on role
            if ($user->hasRole('super_admin')) {
                // Super Admin - no salon context needed
                return redirect()->intended('/admin/dashboard');
            }

            // Route customer portal users to their dashboard
            if ($user->hasRole('customer') && !$user->hasAnyRole(['salon_admin', 'manager', 'employee', 'super_admin'])) {
                $slug = $user->salon?->slug ?? session('current_salon_slug') ?? 'default';
                return redirect()->route('customer.dashboard', ['salon_slug' => $slug]);
            }

            // SaaS Check for salon users
            if ($user->salon) {
                if (!$user->salon->is_active) {
                    // Check if there's a pending subscription (e.g. manual payment waiting for approval)
                    $pendingSubscription = $user->salon->subscriptions()
                        ->where('status', 'pending')
                        ->latest()
                        ->first();

                    if (!$pendingSubscription) {
                        Auth::logout();
                        return back()->withErrors(['email' => 'Your salon subscription has expired or is inactive.']);
                    }
                    // If pending subscription exists, allow login so they can see the pending approval page
                }

                // Check if salon has active subscription
                if (!$user->salon->activeSubscription) {
                    // Allow login if pending subscription exists
                    $pendingSubscription = $user->salon->subscriptions()
                        ->where('status', 'pending')
                        ->latest()
                        ->first();

                    if (!$pendingSubscription) {
                        Auth::logout();
                        return back()->withErrors(['email' => 'Your salon does not have an active subscription.']);
                    }
                }

                // Set salon context in session
                session(['salon_id' => $user->salon_id]);
            } else {
                // User has no salon and is not super admin
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is not properly configured.']);
            }

            // Check if eligible for Trusted Device registration
            $deviceService = app(\App\Services\TrustedDeviceService::class);
            $forgetOtherUserCookie = null;
            if ($deviceService->isUserEligible($user)) {
                $currentDevice = $deviceService->getTrustedDeviceFromRequest($request);
                if ($currentDevice && $currentDevice->user_id !== $user->id) {
                    $forgetOtherUserCookie = $deviceService->createForgetCookie();
                    $currentDevice = null;
                }
                if (!$currentDevice && !session('pin_setup_skipped')) {
                    session(['pin_setup_pending' => true]);
                    $response = redirect()->route('pin.setup.prompt');
                    if ($forgetOtherUserCookie) {
                        $response->withCookie($forgetOtherUserCookie);
                    }
                    return $response;
                }
            }

            // Redirect pure employees to POS barber screen or employee dashboard
            $hasAdminOrCustomRole = $user->roles()
                ->whereNotIn('name', ['employee', 'customer'])
                ->get()
                ->contains(fn ($role) => method_exists($role, 'isActive') ? $role->isActive() : (bool) ($role->status ?? true));

            if ($user->hasRole('employee') && !$hasAdminOrCustomRole) {
                $canUsePos = $user->salon && $user->salon->canUseFeature('POS System') && \App\Helpers\ModuleHelper::posEnabled() && $user->can('pos.view');
                if ($canUsePos) {
                    return redirect()->route('admin.pos.index', ['salon_slug' => $user->salon->slug, 'view' => 'barber']);
                }
                return redirect()->route('employee.dashboard', ['salon_slug' => $user->salon->slug]);
            }

            // If user's salon operates as barber or has barber plan, route directly to terminal POS interface only if authorized
            if ($user->salon && $user->salon->isBarber() && $user->can('pos.view') && \App\Helpers\ModuleHelper::posEnabled()) {
                return redirect()->route('admin.pos.index', ['salon_slug' => $user->salon->slug]);
            }

            return redirect()->route('dashboard', ['salon_slug' => $user->salon->slug]);
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    protected function authenticated(Request $request, $user)
    {
        // Redirect to dashboard
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    protected function redirectTo()
    {
        return RouteServiceProvider::HOME;
    }
}
