<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Models\User;
use App\Models\Subscription;
use App\Models\SuperAdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class SalonManagementController extends Controller
{
    /**
     * Display a listing of salons
     */
    public function index(Request $request)
    {
        $query = Salon::with(['owner', 'activeSubscription.plan']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('license_key', 'like', "%{$search}%")
                    ->orWhereHas('owner', function ($qOwner) use ($search) {
                        $qOwner->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by business type
        if ($request->filled('business_type')) {
            $query->where('business_type', $request->business_type);
        }

        // Filter by plan
        if ($request->filled('plan_id')) {
            $query->whereHas('activeSubscription', function ($q) use ($request) {
                $q->where('plan_id', $request->plan_id);
            });
        }

        // Filter by status
        if ($request->has('status') && $request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'pending') {
                $query->whereHas('activeSubscription', function ($q) {
                    $q->where('status', 'pending');
                });
            }
        }

        $salons = $query->latest()->paginate(15)->withQueryString();

        $businessTypes = Salon::whereNotNull('business_type')->distinct()->pluck('business_type')->toArray();
        $plans = \App\Models\Plan::where('is_active', true)->orderBy('name')->get();

        return view('super-admin.salons.index', compact('salons', 'businessTypes', 'plans'));
    }

    /**
     * Helper to resolve salon by slug, ID, or model instance
     */
    protected function resolveSalon($salon): Salon
    {
        if ($salon instanceof Salon) {
            return $salon;
        }

        if (is_numeric($salon)) {
            return Salon::where('id', $salon)->first() 
                ?? Salon::where('slug', $salon)->firstOrFail();
        }

        return Salon::where('slug', $salon)->firstOrFail();
    }

    /**
     * Approve a pending salon
     */
    public function approve($salon)
    {
        $salon = $this->resolveSalon($salon);

        try {
            \DB::beginTransaction();

            // Activate salon if inactive
            if (!$salon->is_active) {
                $salon->update(['is_active' => true]);
            }

            // Activate subscription
            $subscription = $salon->activeSubscription;
            if ($subscription && $subscription->status === 'pending') {
                $subscription->update(['status' => 'active']);
            }

            \DB::commit();
            DashboardController::clearCache();

            // Log action
            SuperAdminAuditLog::logAction(
                'salon.approve',
                $salon->id,
                Salon::class,
                $salon->id,
                ['salon_name' => $salon->name]
            );

            return back()->with('success', 'Salon approved successfully');

        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Failed to approve salon: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new salon
     */
    public function create()
    {
        $plans = \App\Models\Plan::where('is_active', true)->get();
        return view('super-admin.salons.create', compact('plans'));
    }

    /**
     * Store a newly created salon
     */
    public function store(Request $request)
    {
        $request->merge([
            'phone' => normalize_phone($request->input('phone')),
            'owner_phone' => normalize_phone($request->input('owner_phone')),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_type' => 'required|string|in:salon,barber,both',
            'slug' => 'required|string|max:255|unique:salons',
            'email' => 'required|email|max:255|unique:salons',
            'phone' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('salons', 'phone'),
            ],
            'address' => 'nullable|string',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|max:255|unique:users,email',
            'owner_phone' => 'nullable|string|max:50',
            'owner_password' => ['required', 'confirmed', Password::defaults()],
            'plan_id' => 'nullable|exists:plans,id',
            'trial_days' => 'nullable|integer|min:0',
            'timezone' => 'required|string|max:255',
            'currency' => 'required|string|max:10',
        ]);

        try {
            \DB::beginTransaction();

            // Create salon
            $salon = Salon::create([
                'name' => $validated['name'],
                'business_type' => $validated['business_type'],
                'slug' => $validated['slug'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'timezone' => $validated['timezone'],
                'currency' => $validated['currency'],
                'is_active' => true,
            ]);

            // Create owner user
            $owner = User::create([
                'name' => $validated['owner_name'],
                'email' => $validated['owner_email'],
                'phone' => $validated['owner_phone'] ?? null,
                'password' => \Hash::make($validated['owner_password']),
                'salon_id' => $salon->id,
            ]);

            // Retrieve plan if selected
            $plan = !empty($validated['plan_id']) ? \App\Models\Plan::find($validated['plan_id']) : null;

            // Seed default roles for this salon (Pass plan to ensure correct permissions)
            \App\Services\SalonRoleSeederService::seedDefaultRoles($salon->id, $plan);

            // Assign salon-specific salon_admin role
            $salonAdminRole = \App\Models\Role::where('name', 'salon_admin')
                ->where('salon_id', $salon->id)
                ->first();

            if ($salonAdminRole) {
                $owner->assignRole($salonAdminRole);
            } else {
                $owner->assignRole('salon_admin');
            }

            // Update salon owner_id
            $salon->update(['owner_id' => $owner->id]);

            // Create default branch (Only if plan supports it)
            if ($plan && $plan->hasFeature('Multi-Branch Support')) {
                \App\Models\Branch::create([
                    'salon_id' => $salon->id,
                    'name' => $salon->name . ' Main Branch',
                    'address' => $validated['address'] ?? '',
                    'phone' => $validated['phone'] ?? '',
                    'email' => $validated['email'],
                    'is_active' => true,
                ]);
            }

            // Create subscription if plan selected
            $trialDays = (int) ($validated['trial_days'] ?? 0);
            $trialEndsAt = $trialDays > 0 ? now()->addDays($trialDays)->endOfDay() : null;

            if ($plan) {
                $subscription = \App\Models\Subscription::create([
                    'salon_id' => $salon->id,
                    'plan_id' => $plan->id,
                    'status' => 'active',
                    'trial_ends_at' => $trialEndsAt,
                    'starts_at' => now(),
                    'ends_at' => $trialEndsAt && $plan->price <= 0
                        ? $trialEndsAt->copy()
                        : now()->addDays((int) $plan->duration_in_days)->endOfDay(),
                ]);

                $salon->update([
                    'trial_ends_at' => $trialEndsAt,
                    'subscription_id' => $subscription->id,
                    'subscription_status' => 'active',
                ]);
            } elseif ($trialEndsAt) {
                $salon->update([
                    'trial_ends_at' => $trialEndsAt,
                    'subscription_status' => 'trial',
                ]);
            }

            \DB::commit();
            DashboardController::clearCache();

            // Initialize AI domain profile for new salon (non-fatal)
            try {
                app(\App\Services\AI\AiDomainContextService::class)->initializeTenantAiProfile($salon);
                \Log::info('AI domain profile initialized for salon: ' . $salon->name);
            } catch (\Exception $aiEx) {
                \Log::warning('AI domain profile init failed (non-fatal): ' . $aiEx->getMessage());
            }

            // Log super admin action
            SuperAdminAuditLog::logAction(
                'salon.create',
                $salon->id,
                Salon::class,
                $salon->id,
                ['salon_name' => $salon->name, 'owner_email' => $validated['owner_email']]
            );

            return redirect()->route('admin.salons.show', $salon)
                ->with('success', 'Salon created successfully');

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Salon creation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to create salon: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified salon
     */
    public function show($salon)
    {
        $salon = $this->resolveSalon($salon);
        $salon->load([
            'owner',
            'subscriptions.plan',
            'users' => fn($q) => $q->withoutGlobalScopes(),
            'branches' => fn($q) => $q->withoutGlobalScopes(),
            'activeSubscription.plan'
        ]);

        // 1. Calculate Monthly Revenue (Bookings + POS)
        $monthlyBookingRevenue = $salon->bookings()
            ->withoutGlobalScopes()
            ->whereIn('status', ['completed', 'staff_completed'])
            ->whereMonth('start_time', now()->month)
            ->whereYear('start_time', now()->year)
            ->whereNotExists(function ($query) {
                $query->select(\DB::raw(1))
                    ->from('pos_sale_items')
                    ->join('pos_sales', 'pos_sale_items.sale_id', '=', 'pos_sales.id')
                    ->whereColumn('pos_sale_items.booking_id', 'bookings.id')
                    ->where('pos_sales.status', '!=', 'voided');
            })
            ->sum('amount');

        // POS Sales
        $monthlyPosRevenue = \App\Models\PosSale::where('salon_id', $salon->id)
            ->where('status', '!=', 'voided')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum(\DB::raw('total - tip'));

        $monthlyRevenue = $monthlyBookingRevenue + $monthlyPosRevenue;

        if ($monthlyRevenue <= 0) {
            $monthlyRevenue = $salon->bookings()
                ->withoutGlobalScopes()
                ->select('bookings.amount', 'services.price')
                ->leftJoin('services', 'bookings.service_id', '=', 'services.id')
                ->where('bookings.salon_id', $salon->id)
                ->where(function ($q) {
                    $q->where('bookings.payment_status', 'paid')
                        ->orWhere('bookings.amount', '>', 0);
                })
                ->whereNotIn('bookings.status', ['cancelled', 'no_show'])
                ->whereMonth('bookings.created_at', now()->month)
                ->whereYear('bookings.created_at', now()->year)
                ->sum(\DB::raw('CASE WHEN bookings.amount > 0 THEN bookings.amount ELSE COALESCE(services.price, 0) END'));
        }

        // 2. Calculate Total Revenue (Bookings + POS)
        $totalBookingRevenue = $salon->bookings()
            ->withoutGlobalScopes()
            ->whereIn('status', ['completed', 'staff_completed'])
            ->whereNotExists(function ($query) {
                $query->select(\DB::raw(1))
                    ->from('pos_sale_items')
                    ->join('pos_sales', 'pos_sale_items.sale_id', '=', 'pos_sales.id')
                    ->whereColumn('pos_sale_items.booking_id', 'bookings.id')
                    ->where('pos_sales.status', '!=', 'voided');
            })
            ->sum('amount');

        $totalPosRevenue = \App\Models\PosSale::where('salon_id', $salon->id)
            ->where('status', '!=', 'voided')
            ->sum(\DB::raw('total - tip'));

        $totalRevenue = $totalBookingRevenue + $totalPosRevenue;

        if ($totalRevenue <= 0) {
            $totalRevenue = $salon->bookings()
                ->withoutGlobalScopes()
                ->select('bookings.amount', 'services.price')
                ->leftJoin('services', 'bookings.service_id', '=', 'services.id')
                ->where('bookings.salon_id', $salon->id)
                ->where(function ($q) {
                    $q->where('bookings.payment_status', 'paid')
                        ->orWhere('bookings.amount', '>', 0);
                })
                ->whereNotIn('bookings.status', ['cancelled', 'no_show'])
                ->sum(\DB::raw('CASE WHEN bookings.amount > 0 THEN bookings.amount ELSE COALESCE(services.price, 0) END'));
        }

        $stats = [
            'total_users' => $salon->users()->withoutGlobalScopes()->count(),
            'total_branches' => $salon->branches()->withoutGlobalScopes()->count(),
            'total_bookings' => $salon->bookings()->withoutGlobalScopes()->count(),
            'total_revenue' => $totalRevenue,
            'total_customers' => $salon->customers()->withoutGlobalScopes()->count(),
            'total_services' => $salon->services()->withoutGlobalScopes()->count(),
            'total_packages' => $salon->packages()->withoutGlobalScopes()->count(),
            'total_memberships' => $salon->memberships()->withoutGlobalScopes()->count(),
            'package_limit' => $salon->getPackageLimit(),
            'membership_limit' => $salon->getMembershipLimit(),
            'monthly_bookings' => $salon->bookings()->withoutGlobalScopes()->whereMonth('start_time', now()->month)->whereYear('start_time', now()->year)->count(),
            'monthly_revenue' => $monthlyRevenue,
        ];

        // Get recent payments
        $payments = $salon->saasPayments()
            ->latest()
            ->take(10)
            ->get();

        // Get branches with some stats
        $branches = $salon->branches()->withoutGlobalScopes()->withCount(['users', 'bookings'])->get();

        return view('super-admin.salons.show', compact('salon', 'stats', 'payments', 'branches'));
    }

    /**
     * Show the form for editing the specified salon
     */
    public function edit($salon)
    {
        $salon = $this->resolveSalon($salon);
        $salon->load(['owner', 'activeSubscription']);
        $plans = \App\Models\Plan::where('is_active', true)->get();
        return view('super-admin.salons.edit', compact('salon', 'plans'));
    }

    /**
     * Update the specified salon
     */
    public function update(Request $request, $salon)
    {
        $salon = $this->resolveSalon($salon);

        $request->merge([
            'phone' => normalize_phone($request->input('phone')),
            'owner_phone' => normalize_phone($request->input('owner_phone')),
            'website' => safe_http_url($request->input('website')),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'business_type' => 'required|string|in:salon,barber,both',
            'email' => 'required|email|max:255|unique:salons,email,' . $salon->id,
            'phone' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('salons', 'phone')->ignore($salon->id),
            ],
            'website' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\//i'],
            'address' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'plan_id' => 'nullable|exists:plans,id',
            'trial_ends_at' => 'nullable|date',
            'subscription_ends_at' => 'nullable|date',
            'mail_driver' => 'nullable|string|max:50',
            'mail_host' => 'nullable|string|max:255',
            'mail_port' => 'nullable|integer',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|max:20',
            'mail_from_address' => 'nullable|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|max:255|unique:users,email,' . ($salon->owner_id ?? 0),
            'owner_phone' => 'nullable|string|max:50',
            'timezone' => 'required|string|max:255',
            'currency' => 'required|string|max:10',
        ]);

        try {
            \DB::beginTransaction();

            $oldData = $salon->only(['name', 'email', 'is_active', 'phone', 'website', 'address', 'trial_ends_at']);
            $newPlanId = $request->plan_id;
            $activeSubscription = $salon->activeSubscription;
            $latestSubscription = $activeSubscription ?? $salon->subscription;
            $oldSalonTrial = $salon->trial_ends_at;
            $oldSubTrial = $latestSubscription?->trial_ends_at;
            $oldSubEnds = $latestSubscription?->ends_at;

            $trialEndsAt = $request->filled('trial_ends_at')
                ? \Carbon\Carbon::parse($request->trial_ends_at)->endOfDay()
                : null;
            $subscriptionEndsAt = $request->filled('subscription_ends_at')
                ? \Carbon\Carbon::parse($request->subscription_ends_at)->endOfDay()
                : null;

            $trialDateChanged = ($oldSalonTrial?->format('Y-m-d') !== $trialEndsAt?->format('Y-m-d'))
                || ($oldSubTrial?->format('Y-m-d') !== $trialEndsAt?->format('Y-m-d'));
            $endDateExplicitlyChanged = $subscriptionEndsAt !== null
                && $oldSubEnds?->format('Y-m-d') !== $subscriptionEndsAt->format('Y-m-d');

            $data = [
                'name' => $request->name,
                'business_type' => $request->business_type,
                'email' => $request->email,
                'is_active' => $request->has('is_active'),
                'phone' => $request->phone,
                'website' => $request->website,
                'address' => $request->address,
                'trial_ends_at' => $trialEndsAt,
                'mail_driver' => $request->input('mail_driver') ?: ($salon->mail_driver ?? 'smtp'),
                'mail_host' => $request->mail_host,
                'mail_port' => $request->mail_port,
                'mail_username' => $request->mail_username,
                'mail_encryption' => $request->mail_encryption,
                'mail_from_address' => $request->mail_from_address,
                'mail_from_name' => $request->mail_from_name,
                'timezone' => $request->timezone,
                'currency' => $request->currency,
            ];

            // Handle Logo Upload
            if ($request->hasFile('logo')) {
                if ($salon->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($salon->logo)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($salon->logo);
                }
                $data['logo'] = $request->file('logo')->store('salons/logos', 'public');
            }

            // Handle Mail Password
            if ($request->filled('mail_password')) {
                $data['mail_password'] = $request->mail_password;
            }

            $salon->update($data);

            // Update owner details
            if ($salon->owner) {
                $salon->owner->update([
                    'name' => $request->owner_name,
                    'email' => $request->owner_email,
                    'phone' => $request->owner_phone,
                ]);
            }

            // Handle plan assignment, custom subscription end date, and trial synchronization.
            // Assign/activate a fresh subscription whenever there is no active subscription (e.g. expired) OR plan changed.
            if ($newPlanId && (!$activeSubscription || (int) $activeSubscription->plan_id !== (int) $newPlanId)) {
                $newPlan = \App\Models\Plan::find($newPlanId);

                if ($activeSubscription) {
                    $newSubscription = $activeSubscription->upgradeTo($newPlan);
                } else {
                    // Close out any stale expired subscriptions marked 'active' so history stays clean
                    \App\Models\Subscription::where('salon_id', $salon->id)
                        ->where('status', 'active')
                        ->update(['status' => 'expired']);

                    $newSubscription = \App\Models\Subscription::create([
                        'salon_id' => $salon->id,
                        'plan_id' => $newPlan->id,
                        'status' => 'active',
                        'starts_at' => now(),
                        'ends_at' => now()->addDays(max(1, (int) $newPlan->duration_in_days))->endOfDay(),
                    ]);
                }

                // Clear stale past trial date if admin didn't explicitly update it while assigning a new plan
                $effectiveTrialEndsAt = ($trialEndsAt && ($trialEndsAt->isFuture() || $trialDateChanged))
                    ? $trialEndsAt
                    : null;

                if ($endDateExplicitlyChanged || ($subscriptionEndsAt && !$oldSubEnds && $subscriptionEndsAt->isFuture())) {
                    $targetEndsAt = $subscriptionEndsAt;
                } elseif ($effectiveTrialEndsAt && $effectiveTrialEndsAt->isFuture() && ((float) $newPlan->price <= 0 || $trialDateChanged)) {
                    $targetEndsAt = $effectiveTrialEndsAt->copy();
                } else {
                    $targetEndsAt = now()->addDays(max(1, (int) $newPlan->duration_in_days))->endOfDay();
                }

                $newSubscription->update([
                    'trial_ends_at' => $effectiveTrialEndsAt,
                    'ends_at' => $targetEndsAt,
                    'status' => 'active',
                ]);

                \App\Services\SalonRoleSeederService::seedDefaultRoles($salon->id, $newPlan);
                app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

                $salon->update([
                    'subscription_status' => 'active',
                    'subscription_id' => $newSubscription->id,
                    'trial_ends_at' => $effectiveTrialEndsAt,
                ]);

                $salon->unsetRelation('activeSubscription');
                $salon->unsetRelation('subscription');
                $salon->refresh();
            } elseif ($newPlanId && $activeSubscription) {
                if ($endDateExplicitlyChanged) {
                    $targetEndsAt = $subscriptionEndsAt;
                } elseif ($trialDateChanged && $trialEndsAt) {
                    $endsTrackedTrial = ($oldSubTrial && $oldSubEnds && $oldSubEnds->isSameDay($oldSubTrial))
                        || ($oldSalonTrial && $oldSubEnds && $oldSubEnds->isSameDay($oldSalonTrial));

                    $targetEndsAt = (!$oldSubEnds || $trialEndsAt->gt($oldSubEnds) || $endsTrackedTrial)
                        ? $trialEndsAt->copy()
                        : ($subscriptionEndsAt ?? $oldSubEnds);
                } else {
                    $targetEndsAt = $subscriptionEndsAt ?? $oldSubEnds;
                }

                $shouldBeActive = ($targetEndsAt && $targetEndsAt->isFuture())
                    || ($trialEndsAt && $trialEndsAt->isFuture())
                    || $targetEndsAt === null;

                $activeSubscription->update([
                    'trial_ends_at' => $trialEndsAt,
                    'ends_at' => $targetEndsAt,
                    'status' => $shouldBeActive ? 'active' : $activeSubscription->status,
                ]);

                $salon->update([
                    'subscription_id' => $activeSubscription->id,
                    'subscription_status' => $shouldBeActive ? 'active' : $salon->subscription_status,
                ]);

                $salon->unsetRelation('activeSubscription');
                $salon->unsetRelation('subscription');
                $salon->refresh();
            } elseif (!$newPlanId) {
                if ($activeSubscription) {
                    $activeSubscription->update([
                        'status' => 'cancelled',
                        'cancelled_at' => now(),
                    ]);
                }

                $salon->update([
                    'subscription_id' => null,
                    'subscription_status' => ($trialEndsAt && $trialEndsAt->isFuture()) ? 'trial' : 'inactive',
                ]);

                $salon->unsetRelation('activeSubscription');
                $salon->unsetRelation('subscription');
                $salon->refresh();
            }

            \DB::commit();
            DashboardController::clearCache();

            // Initialize AI domain profile for new salon (non-fatal)
            try {
                app(\App\Services\AI\AiDomainContextService::class)->initializeTenantAiProfile($salon);
                \Log::info('AI domain profile initialized for salon: ' . $salon->name);
            } catch (\Exception $aiEx) {
                \Log::warning('AI domain profile init failed (non-fatal): ' . $aiEx->getMessage());
            }

            // Log super admin action
            SuperAdminAuditLog::logAction(
                'salon.update',
                $salon->id,
                Salon::class,
                $salon->id,
                ['old' => $oldData, 'new' => $salon->getChanges()]
            );

            return redirect()->route('admin.salons.show', $salon)
                ->with('success', 'Salon updated successfully');

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Salon update failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update salon: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified salon
     */
    public function destroy($salon)
    {
        $salon = $this->resolveSalon($salon);

        // Soft delete or deactivate
        $salon->update(['is_active' => false]);
        DashboardController::clearCache();

        // Log super admin action
        SuperAdminAuditLog::logAction(
            'salon.deactivate',
            $salon->id,
            Salon::class,
            $salon->id,
            ['salon_name' => $salon->name]
        );

        return redirect()->route('admin.salons.index')
            ->with('success', 'Salon deactivated successfully');
    }

    /**
     * Impersonate salon owner
     */
    public function impersonate($salon)
    {
        $salon = $this->resolveSalon($salon);
        $salon->load('owner');

        if (!$salon->owner) {
            return back()->with('error', 'This salon does not have an owner assigned.');
        }

        $adminUser = auth()->user();
        $adminId   = $adminUser->id;
        $adminName = $adminUser->name;

        // Log the impersonation start BEFORE switching identities
        SuperAdminAuditLog::logAction(
            'IMPERSONATION_STARTED',
            $salon->id,
            \App\Models\User::class,
            $salon->owner->id,
            [
                'salon_name'       => $salon->name,
                'salon_slug'       => $salon->slug,
                'owner_id'         => $salon->owner->id,
                'owner_name'       => $salon->owner->name,
                'admin_id'         => $adminId,
                'admin_name'       => $adminName,
                'ip'               => request()->ip(),
            ]
        );

        // Store current admin ID in session to allow returning (BEFORE login())
        session(['impersonator_id'   => $adminId]);
        session(['impersonator_name' => $adminName]);
        session(['impersonated_salon_id'   => $salon->id]);
        session(['impersonated_salon_name' => $salon->name]);

        // Login as salon owner and regenerate session to prevent session fixation
        \Illuminate\Support\Facades\Auth::login($salon->owner);
        session()->regenerate();

        return redirect()->route('home.dashboard')
            ->with('success', 'You are now logged in as ' . e($salon->owner->name) . ' (Owner of ' . e($salon->name) . ')');
    }

    /**
     * Stop impersonation and return to the platform Super Admin session.
     *
     * SECURITY FIX (Vuln 2 – CWE-862): provides the required "Return to Platform Admin"
     * mechanism so impersonation sessions cannot get stuck.
     */
    public function stopImpersonate()
    {
        $adminId = session('impersonator_id');

        if (!$adminId) {
            return redirect()->route('login')
                ->with('error', 'No active impersonation session found.');
        }

        $admin = \App\Models\User::find($adminId);

        if (!$admin) {
            session()->forget(['impersonator_id', 'impersonator_name', 'impersonated_salon_id', 'impersonated_salon_name']);
            return redirect()->route('login')
                ->with('error', 'Original admin account not found. Please log in again.');
        }

        // Capture info before wiping session
        $salonId   = session('impersonated_salon_id');
        $salonName = session('impersonated_salon_name');

        // Clear impersonation keys first, then restore admin
        session()->forget(['impersonator_id', 'impersonator_name', 'impersonated_salon_id', 'impersonated_salon_name']);

        // Log the exit (using admin_id directly since we're switching back)
        SuperAdminAuditLog::create([
            'admin_id'   => $adminId,
            'action'     => 'IMPERSONATION_ENDED',
            'salon_id'   => $salonId,
            'target_type' => null,
            'target_id'  => null,
            'data'       => [
                'salon_name' => $salonName,
                'ip'         => request()->ip(),
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        // Re-login as the original admin and regenerate session
        \Illuminate\Support\Facades\Auth::login($admin);
        session()->regenerate();

        return redirect()->route('admin.super.dashboard')
            ->with('success', 'You have exited impersonation and returned to the Platform Admin dashboard.');
    }
}

