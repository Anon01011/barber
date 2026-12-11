<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    /**
     * Hardcoded default system roles that cannot be deleted.
     */
    public static array $defaultProtectedRoles = [
        'super_admin',
        'salon_admin',
        'admin',
        'manager',
        'employee',
        'customer',
        'receptionist'
    ];

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        // $this->middleware('role:super_admin|salon_admin'); // Removed to allow custom roles with permission

        // Check for subscription feature access
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->isSuperAdmin()) {
                if (!$user->salon || !$user->salon->canUseFeature('Role Management')) {
                    abort(403, 'Upgrade your plan to manage roles.');
                }
            }
            return $next($request);
        });
    }

    public function index()
    {
        $user = auth()->user();

        $query = Role::with(['permissions'])
            ->withCount([
                'users' => function ($query) use ($user) {
                    if (!$user->isSuperAdmin()) {
                        $query->where('users.salon_id', $user->salon_id);
                    }
                }
            ]);

        if (!$user->isSuperAdmin() || app()->bound('current_salon')) {
            $salonId = app()->bound('current_salon') ? app('current_salon')->id : $user->salon_id;
            $query->where('salon_id', $salonId)
                ->where('name', '!=', 'super_admin');
        }

        $roles = $query->orderBy('created_at', 'desc')->get();

        // Ensure all permissions defined in PermissionService exist in DB
        $flatPermissions = \App\Services\PermissionService::getFlatPermissions();
        if (Permission::count() < count($flatPermissions)) {
            foreach ($flatPermissions as $permName) {
                Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
            }
        }

        // Get permissions based on plan features for salon admins
        if ($user->isSuperAdmin()) {
            $permissions = Permission::all();
        } else {
            // Get salon's plan
            $plan = $user->salon?->activeSubscription?->plan;

            // Get available permission names based on plan and salon modules
            $availablePermissionNames = \App\Services\PermissionService::getAvailablePermissions($plan, $user->salon_id);

            // Fetch actual Permission models
            $permissions = Permission::whereIn('name', $availablePermissionNames)->get();
        }

        // For non-super admins, mark which permissions are available in their plan
        if (!$user->isSuperAdmin()) {
            $settingsService = app(\App\Services\SettingsService::class);
            $enabledModules = $settingsService->get('enabled_modules', [], $user->salon_id, false);
            $subscription = $user->salon?->activeSubscription;
            $plan = $subscription?->plan;

            // If salon has an active subscription, default to showing all as available
            $hasActiveSubscription = $subscription && $subscription->isActive();

            // Map permission prefixes to Modules and Plan Features
            $prefixMap = [
                'bookings' => ['module' => 'appointments', 'feature' => 'Booking System'],
                'appointments' => ['module' => 'appointments', 'feature' => 'Booking System'],
                'packages' => ['module' => 'packages', 'feature' => 'Packages'],
                'memberships' => ['module' => 'memberships', 'feature' => 'Memberships'],
                'services' => ['module' => 'services', 'feature' => ['Service Management', 'Booking System']],
                'staff' => ['module' => 'staff', 'feature' => 'Staff Management'],
                'reports' => ['module' => 'reports', 'feature' => ['Analytics & Reports', 'Basic Reports', 'Advanced Reports']],
                'finance' => ['module' => 'reports', 'feature' => ['Analytics & Reports', 'Advanced Reports']],
                'marketing' => ['module' => 'reports', 'feature' => ['Analytics & Reports', 'Email Marketing', 'Email Notifications']],
                'customers' => ['module' => 'customers', 'feature' => ['Customer Management', 'Booking System']],
                'view_unmasked_customer_data' => ['module' => 'customers', 'feature' => ['Customer Management', 'Booking System']],
                'pos' => ['module' => 'pos', 'feature' => ['POS System', 'Basic POS System']],
                'inventory' => ['module' => 'inventory', 'feature' => 'Inventory Management'],
                'products' => ['module' => 'inventory', 'feature' => 'Inventory Management'],
                'commissions' => ['module' => 'commissions', 'feature' => 'Commission Management'],
                'ai' => ['module' => 'ai', 'feature' => ['AI Insights & Automation', 'AI Insights & Copilot']],
                'system' => ['module' => 'system', 'feature' => null],
                'salon' => ['module' => 'salon', 'feature' => null],
            ];

            $permissionFeatureOverrides = [
                'salon.manage_branches' => ['module' => 'branches', 'feature' => ['Multi-Branch Support', 'Multi-Branch Management']],
                'salon.manage_email_templates' => ['module' => 'email', 'feature' => ['Email Notifications', 'Email Marketing']],
                'salon.manage_email_settings' => ['module' => 'email', 'feature' => ['Email Notifications', 'Email Marketing']],
                'customers.manage_loyalty' => ['module' => 'loyalty', 'feature' => ['Loyalty Program', 'Loyalty Rewards Program']],
                'marketing.manage_loyalty' => ['module' => 'loyalty', 'feature' => ['Loyalty Program', 'Loyalty Rewards Program']],
                'marketing.manage_reviews' => ['module' => 'feedback', 'feature' => ['Customer Feedback & Reviews', 'Customer Feedback']],
                'system.manage_roles' => ['module' => 'system', 'feature' => ['Role Management']],
            ];

            // Mark each permission as available or not (aligned with PermissionService)
            $permissions = $permissions->map(function ($permission) use ($enabledModules, $plan, $prefixMap, $permissionFeatureOverrides, $hasActiveSubscription) {
                $prefix = $permission->name === 'view_unmasked_customer_data' ? 'customers' : explode('.', $permission->name)[0];
                $map = $permissionFeatureOverrides[$permission->name] ?? ($prefixMap[$prefix] ?? ['module' => $prefix, 'feature' => null]);
                $module = $map['module'];
                $feature = $map['feature'];

                // Default to available if has active subscription
                $isAvailable = $hasActiveSubscription;

                // Only check restrictions if we have plan/module data AND subscription is active
                if ($hasActiveSubscription && (!empty($enabledModules) || $plan)) {
                    // Check if module is enabled (only if modules are configured)
                    if (!empty($enabledModules)) {
                        $isModuleEnabled = in_array($module, ['system', 'salon', 'commissions', 'email', 'ai', 'loyalty', 'feedback']) ||
                            (!isset($enabledModules[$module]) || (bool) $enabledModules[$module]);

                        if (!$isModuleEnabled) {
                            $isAvailable = false;
                        }
                    }

                    // Check if plan has any matching feature
                    if ($isAvailable && $plan && $feature) {
                        $planFeatures = $plan->features;

                        if (is_array($planFeatures) && !empty($planFeatures)) {
                            $hasAnyFeature = false;
                            foreach ((array) $feature as $candidateFeature) {
                                if ($plan->hasFeature($candidateFeature)) {
                                    $hasAnyFeature = true;
                                    break;
                                }
                            }
                            $isAvailable = $hasAnyFeature;
                        }
                    }
                }

                // Mark permission availability
                $permission->is_available = $isAvailable;
                $permission->requires_feature = is_array($feature) ? implode(' / ', $feature) : $feature;
                $permission->requires_module = $module;

                return $permission;
            });
        } else {
            // Super admin sees all permissions as available
            $permissions = $permissions->map(function ($permission) {
                $permission->is_available = true;
                $permission->requires_feature = null;
                $permission->requires_module = null;
                return $permission;
            });
        }

        // Group permissions by module for better organization
        $groupedPermissions = $permissions->groupBy(function ($permission) {
            if ($permission->name === 'view_unmasked_customer_data') {
                return 'Customers';
            }
            $parts = explode('.', $permission->name);
            return ucfirst($parts[0] ?? 'other');
        });

        // Add clean, concise module metadata for display
        $moduleMetadata = [
            'system' => ['name' => 'System & Admin', 'icon' => 'shield-alt', 'description' => 'System roles, user permissions, and security logs'],
            'bookings' => ['name' => 'Bookings', 'icon' => 'calendar-check', 'description' => 'Appointment bookings, calendars, and schedules'],
            'appointments' => ['name' => 'Appointments', 'icon' => 'calendar-alt', 'description' => 'Client appointment records and calendar workflows'],
            'services' => ['name' => 'Services', 'icon' => 'cut', 'description' => 'Services catalog, pricing, categories, and duration'],
            'packages' => ['name' => 'Packages', 'icon' => 'gift', 'description' => 'Service bundles and promotional package deals'],
            'memberships' => ['name' => 'Memberships', 'icon' => 'id-card', 'description' => 'Customer memberships and recurring member benefits'],
            'pos' => ['name' => 'POS & Checkout', 'icon' => 'cash-register', 'description' => 'Sales register, cart checkout, refunds, and receipts'],
            'inventory' => ['name' => 'Inventory', 'icon' => 'boxes', 'description' => 'Stock tracking, stock replenishment, and suppliers'],
            'products' => ['name' => 'Products', 'icon' => 'box', 'description' => 'Product data, categories, imports, and exports'],
            'customers' => ['name' => 'Customers', 'icon' => 'user-friends', 'description' => 'Customer directory, history, loyalty, and communications'],
            'staff' => ['name' => 'Staff & Team', 'icon' => 'users', 'description' => 'Staff directory, schedules, attendance, and performance'],
            'commissions' => ['name' => 'Commissions', 'icon' => 'percentage', 'description' => 'Commission rules, staff payout summaries, and approvals'],
            'reports' => ['name' => 'Reports', 'icon' => 'chart-line', 'description' => 'Operational analytics, sales, and activity reports'],
            'finance' => ['name' => 'Finance & Sales', 'icon' => 'file-invoice-dollar', 'description' => 'Financial register, transaction audit, taxes, and revenue analytics'],
            'marketing' => ['name' => 'Marketing', 'icon' => 'bullhorn', 'description' => 'Notifications setup, customer reviews, loyalty, and AI campaigns'],
            'ai' => ['name' => 'AI Copilot', 'icon' => 'robot', 'description' => 'AI smart assistant, predictive insights, and automated actions'],
            'branches' => ['name' => 'Branches', 'icon' => 'code-branch', 'description' => 'Branch switching and multi-location management'],
            'salon' => ['name' => 'Salon Settings', 'icon' => 'store', 'description' => 'Salon profile, working hours, and notification setup'],
        ];

        $routePrefix = $user->isSuperAdmin() ? 'admin.super.roles' : 'admin.roles';
        $protectedRoles = self::$defaultProtectedRoles;

        return view('admin.roles.index', compact('roles', 'permissions', 'groupedPermissions', 'routePrefix', 'moduleMetadata', 'protectedRoles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles')->where(function ($query) {
                    $user = auth()->user();
                    if ($user->isSuperAdmin()) {
                        return $query->whereNull('salon_id');
                    }
                    return $query->where(function ($q) use ($user) {
                        $q->where('salon_id', $user->salon_id)
                            ->orWhereNull('salon_id');
                    });
                }),
                'regex:/^[a-z0-9_]+$/'
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:0,1'],
            'permissions' => ['required', 'array'],
            'permissions.*' => [
                'exists:permissions,id',
                function ($attribute, $value, $fail) {
                    $user = auth()->user();
                    if (!$user->isSuperAdmin()) {
                        $permission = Permission::find($value);
                        if (!$permission) {
                            $fail('Invalid permission.');
                            return;
                        }

                        // Check if permission is available in the salon's plan
                        $plan = $user->salon?->activeSubscription?->plan;
                        $availablePermissionNames = \App\Services\PermissionService::getAvailablePermissions($plan);

                        if (!in_array($permission->name, $availablePermissionNames)) {
                            $fail('This permission is not available in your current plan.');
                        }
                    }
                }
            ]
        ]);

        try {
            DB::beginTransaction();

            $roleData = [
                'name' => strtolower($validated['name']),
                'guard_name' => 'web',
                'description' => $request->description,
                'status' => $request->has('status') ? ($request->status == '1') : true
            ];

            if (!auth()->user()->isSuperAdmin() || app()->bound('current_salon')) {
                $roleData['salon_id'] = app()->bound('current_salon') ? app('current_salon')->id : auth()->user()->salon_id;
            }

            $role = Role::create($roleData);

            // Convert permission IDs to permission names
            $permissionNames = Permission::whereIn('id', $validated['permissions'])
                ->pluck('name')
                ->toArray();

            $role->syncPermissions($permissionNames);

            // Clear permission cache so users with this new role get fresh permissions immediately
            cache()->forget('spatie.permission.cache');
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Role created successfully',
                'role' => $role->load(['permissions', 'users'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create role',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Role $role)
    {
        // Only super_admin role is protected from modification
        if ($role->name === 'super_admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot modify the super_admin role.'
            ], 403);
        }

        if (!auth()->user()->isSuperAdmin() && $role->salon_id !== auth()->user()->salon_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles')->ignore($role->id)->where(function ($query) use ($role) {
                    $user = auth()->user();
                    if ($user->isSuperAdmin()) {
                        return $query->whereNull('salon_id');
                    }
                    return $query->where(function ($q) use ($role) {
                        $q->where('salon_id', $role->salon_id)
                            ->orWhereNull('salon_id');
                    });
                }),
                'regex:/^[a-z0-9_]+$/'
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:0,1'],
            'permissions' => ['required', 'array'],
            'permissions.*' => [
                'exists:permissions,id',
                function ($attribute, $value, $fail) {
                    $user = auth()->user();
                    if (!$user->isSuperAdmin()) {
                        $permission = Permission::find($value);
                        if (!$permission) {
                            $fail('Invalid permission.');
                            return;
                        }

                        // Check if permission is available in the salon's plan
                        $plan = $user->salon?->activeSubscription?->plan;
                        $availablePermissionNames = \App\Services\PermissionService::getAvailablePermissions($plan);

                        if (!in_array($permission->name, $availablePermissionNames)) {
                            $fail('This permission is not available in your current plan.');
                        }
                    }
                }
            ]
        ]);

        // Prevent modifying the system key of default protected roles
        if (in_array(strtolower($role->name), self::$defaultProtectedRoles) && strtolower($validated['name']) !== strtolower($role->name)) {
            return response()->json([
                'status' => 'error',
                'message' => 'The system key for default role "' . $role->name . '" cannot be modified.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $updateData = [
                'name' => $validated['name'],
                'description' => $request->description,
            ];

            if ($request->has('status')) {
                $updateData['status'] = $request->status == '1';
            }

            $role->update($updateData);

            // Convert permission IDs to permission names
            $permissionNames = Permission::whereIn('id', $validated['permissions'])
                ->pluck('name')
                ->toArray();

            $role->syncPermissions($permissionNames);

            // Clear permission cache for all users with this role and tenant cache
            foreach ($role->users as $user) {
                $user->forgetCachedPermissions();
            }
            cache()->forget('spatie.permission.cache');
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Role updated successfully',
                'role' => $role->fresh(['permissions', 'users'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update role',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Role $role)
    {
        if (in_array(strtolower($role->name), self::$defaultProtectedRoles)) {
            return response()->json([
                'status' => 'error',
                'message' => 'The default system role "' . $role->name . '" is protected and cannot be deleted.'
            ], 403);
        }

        if (!auth()->user()->isSuperAdmin() && $role->salon_id !== auth()->user()->salon_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized action.'
            ], 403);
        }

        if ($role->users()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot delete role with assigned users'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $role->permissions()->detach();
            $role->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Role deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete role',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function toggleStatus(Role $role)
    {
        try {
            // Check if the role is super admin or salon admin
            if ($role->name === 'super_admin' || $role->name === 'salon_admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot modify ' . $role->name . ' role status'
                ], 403);
            }

            DB::beginTransaction();

            // Toggle the status
            $role->status = !$role->status;
            $role->save();

            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Role status updated successfully',
                'data' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'status' => $role->status
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error toggling role status: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update role status',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred'
            ], 500);
        }
    }

    public function getTemplates()
    {
        try {
            $user = auth()->user();
            $plan = $user->salon?->activeSubscription?->plan;

            // Get templates from service
            $templates = \App\Services\PermissionService::getRoleTemplates($plan);

            // We need to convert permission names to IDs for the frontend
            // First get all relevant permissions
            $permissionNames = [];
            foreach ($templates as $template) {
                $permissionNames = array_merge($permissionNames, $template['permissions']);
            }
            $permissionNames = array_unique($permissionNames);

            $permissions = Permission::whereIn('name', $permissionNames)->pluck('id', 'name');

            // Map permission names to IDs in templates
            foreach ($templates as $key => &$template) {
                $template['permissions'] = collect($template['permissions'])->map(function ($name) use ($permissions) {
                    return $permissions[$name] ?? null;
                })->filter()->values()->toArray();
            }

            return response()->json([
                'status' => 'success',
                'templates' => $templates
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch role templates',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function edit(Role $role)
    {
        try {
            // Check if user has permission to edit this role
            // Check if user has permission to edit this role
            // Allow if: user is super admin, role belongs to user's salon, or role is global
            if (!auth()->user()->isSuperAdmin() && $role->salon_id !== null && $role->salon_id !== auth()->user()->salon_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized action.'
                ], 403);
            }

            // Eager load relationships
            $role->load(['permissions']);

            // Get users count and users filtered by salon for non-super admins
            $user = auth()->user();
            $usersQuery = $role->users();

            if (!$user->isSuperAdmin()) {
                $usersQuery->where('users.salon_id', $user->salon_id);
            }

            $usersCount = $usersQuery->count();

            // Get all permissions with their IDs and names
            $roleData = [
                'id' => $role->id,
                'name' => $role->name,
                'description' => $role->description,
                'status' => (bool) $role->status,
                'users_count' => $usersCount,
                'is_protected' => in_array(strtolower($role->name), self::$defaultProtectedRoles),
                'permissions' => $role->permissions->map(function ($permission) {
                    $module = $permission->name === 'view_unmasked_customer_data'
                        ? 'customers'
                        : explode('.', $permission->name)[0];
                    return [
                        'id' => $permission->id,
                        'name' => $permission->name,
                        'module' => $module
                    ];
                })->toArray(),
                'users' => [] // Removed full users list to prevent memory exhaustion
            ];

            // Determine if the role is editable by the current user
            $isEditable = true;

            // Only super_admin role is non-editable
            if ($role->name === 'super_admin') {
                $isEditable = false;
            }

            // Non-super admins can only edit roles from their own salon
            if (!auth()->user()->isSuperAdmin()) {
                if ($role->salon_id !== auth()->user()->salon_id) {
                    $isEditable = false;
                }
            }

            return response()->json([
                'status' => 'success',
                'role' => $roleData,
                'is_editable' => $isEditable
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in edit role:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch role data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getUsers(Role $role)
    {
        try {
            $user = auth()->user();

            // Check if user has permission to access this role
            // Allow if: user is super admin, role belongs to user's salon, or role is global (salon_id is null)
            if (!$user->isSuperAdmin() && $role->salon_id !== null && $role->salon_id !== $user->salon_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized access to this role'
                ], 403);
            }

            $query = $role->users()->select('users.id', 'users.name', 'users.email', 'users.status');

            // Filter by salon for non-super admins
            if (!$user->isSuperAdmin()) {
                $query->where('users.salon_id', $user->salon_id);
            }

            $users = $query->orderBy('users.name')->limit(100)->get();

            return response()->json([
                'status' => 'success',
                'users' => $users
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching role users:', [
                'role_id' => $role->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch users: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getAvailableUsers(Role $role)
    {
        try {
            $user = auth()->user();

            // Check if user has permission to access this role
            // Allow if: user is super admin, role belongs to user's salon, or role is global (salon_id is null)
            if (!$user->isSuperAdmin() && $role->salon_id !== null && $role->salon_id !== $user->salon_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized access to this role'
                ], 403);
            }

            $query = User::whereDoesntHave('roles', function ($q) use ($role) {
                if ($role->name !== 'customer') {
                    $q->where('roles.name', '!=', 'customer');
                }
            })
                ->select('users.id', 'users.name', 'users.email');

            // Filter by salon for non-super admins
            if (!$user->isSuperAdmin()) {
                $query->where('users.salon_id', $user->salon_id);
            }

            $users = $query->orderBy('users.name')->limit(100)->get();

            return response()->json([
                'status' => 'success',
                'users' => $users
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching available users:', [
                'role_id' => $role->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch available users: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addUser(Request $request, Role $role)
    {
        try {
            $currentUser = auth()->user();

            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = User::findOrFail($request->user_id);

            // Verify user belongs to the same salon (for non-super admins)
            if (!$currentUser->isSuperAdmin()) {
                if ($role->name === 'super_admin') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Unauthorized to assign platform administrator role.'
                    ], 403);
                }

                if ($user->salon_id !== $currentUser->salon_id) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Cannot assign role to user from another salon'
                    ], 403);
                }

                // Verify role belongs to the same salon OR is a global role
                if ($role->salon_id !== null && $role->salon_id !== $currentUser->salon_id) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Cannot assign role from another salon'
                    ], 403);
                }
            }

            if ($user->hasRole($role)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User already has this role'
                ], 422);
            }

            if ($role->name !== 'customer') {
                $existingRole = $user->roles()->where('name', '!=', 'customer')->first();
                if ($existingRole) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User already has the "' . $existingRole->name . '" role. Remove them from that role before assigning another.'
                    ], 422);
                }
            }

            $user->assignRole($role);
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            return response()->json([
                'status' => 'success',
                'message' => 'User added to role successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to add user to role: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeUser(Role $role, User $user)
    {
        try {
            $currentUser = auth()->user();

            // Verify user belongs to the same salon (for non-super admins)
            if (!$currentUser->isSuperAdmin()) {
                if ($role->name === 'super_admin') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Unauthorized to modify platform administrator role.'
                    ], 403);
                }

                if ($user->salon_id !== $currentUser->salon_id) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Cannot remove role from user in another salon'
                    ], 403);
                }
            }

            if (!$user->hasRole($role)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User does not have this role'
                ], 422);
            }

            if ($role->name === 'super_admin' && $role->users()->count() <= 1) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Cannot remove the last super admin'
                ], 422);
            }

            // Prevent salon admin from removing their own salon_admin role if they're the last one
            if ($role->name === 'salon_admin' && $user->id === $currentUser->id) {
                $salonAdminCount = $role->users()
                    ->where('users.salon_id', $currentUser->salon_id)
                    ->count();

                if ($salonAdminCount <= 1) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Cannot remove the last salon admin from your salon'
                    ], 422);
                }
            }

            $user->removeRole($role);
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            return response()->json([
                'status' => 'success',
                'message' => 'User removed from role successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to remove user from role: ' . $e->getMessage()
            ], 500);
        }
    }
}