
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['salonSlug' => null, 'portalContext' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['salonSlug' => null, 'portalContext' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $salonSlug = $salonSlug 
        ?? request()->route('salon_slug') 
        ?? optional(auth()->user()?->salon)->slug 
        ?? (auth()->user()?->salon_id ? optional(\App\Models\Salon::find(auth()->user()->salon_id))->slug : null)
        ?? (app()->bound('current_salon') ? optional(app('current_salon'))->slug : null)
        ?? session('current_salon_slug');
?>
<?php $settings = app('App\Services\SettingsService'); ?>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <img src="<?php echo e($settings->getLogoUrl()); ?>" alt="Logo" class="sidebar-brand-icon"
                        style="width: 30px; height: 30px; object-fit: cover; border-radius: 50%;">
                    <span class="sidebar-brand-text">
                        <?php echo e($settings->get('business_name') === 'My Business' ? (optional(auth()->user()->salon)->name ?? $settings->get('business_name')) : ($settings->get('business_name') ?? optional(auth()->user()->salon)->name ?? 'Salon CMS')); ?>

                    </span>
                </div>
            </div>
            <div class="sidebar-menu">
                <?php
                    $sidebarUser = auth()->user();
                    $hasAdminOrCustomRole = $sidebarUser->roles()
                        ->whereNotIn('name', ['customer', 'employee'])
                        ->get()
                        ->contains(fn ($role) => method_exists($role, 'isActive') ? $role->isActive() : (bool) ($role->status ?? true));

                    // Clean mutually exclusive portal context:
                    // 1. If user is currently on customer routes -> customer portal
                    // 2. If user is currently on employee routes -> employee portal
                    // 3. Admin/manager/staff/pos_staff/inventory_staff/custom roles -> admin
                    // 4. Pure customer -> customer, pure employee -> employee
                    if (request()->routeIs('customer.*')) {
                        $portalContext = 'customer';
                    } elseif (request()->routeIs('employee.*')) {
                        $portalContext = 'employee';
                    } elseif ($sidebarUser->hasAnyRole(['super_admin', 'salon_admin', 'manager']) || $hasAdminOrCustomRole) {
                        $portalContext = 'admin';
                    } elseif ($sidebarUser->hasRole('customer') && !$sidebarUser->hasRole('employee')) {
                        $portalContext = 'customer';
                    } elseif ($sidebarUser->hasRole('customer') && $sidebarUser->customer()->exists() && !$sidebarUser->employee()->exists()) {
                        $portalContext = 'customer';
                    } elseif ($sidebarUser->hasRole('employee')) {
                        $portalContext = 'employee';
                    } elseif ($sidebarUser->hasRole('customer')) {
                        $portalContext = 'customer';
                    } else {
                        $portalContext = 'admin';
                    }
                ?>

                <?php if($portalContext === 'customer'): ?>
                    <!-- Customer Menu Items Only -->
                    <?php
                        $custSalonSlug = optional($sidebarUser->salon)->slug ?? request()->current_salon->slug ?? 'demo-salon';
                    ?>
                    <a href="<?php echo e(route('customer.dashboard', ['salon_slug' => $custSalonSlug])); ?>"
                        class="sidebar-item <?php echo e(request()->routeIs('customer.dashboard') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard">
                        <i class="fas fa-home sidebar-icon"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('customer.appointments.create', ['salon_slug' => $custSalonSlug])); ?>"
                        class="sidebar-item <?php echo e(request()->routeIs('customer.appointments.create') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Book Appointment">
                        <i class="fas fa-plus-circle sidebar-icon"></i>
                        <span class="sidebar-text">Book Appointment</span>
                    </a>
                    <a href="<?php echo e(route('customer.appointments.index', ['salon_slug' => $custSalonSlug])); ?>"
                        class="sidebar-item <?php echo e(request()->routeIs('customer.appointments.index') || request()->routeIs('customer.appointments.show') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="My Appointments">
                        <i class="fas fa-calendar-alt sidebar-icon"></i>
                        <span class="sidebar-text">My Appointments</span>
                    </a>
                    <?php if(\App\Helpers\ModuleHelper::loyaltyEnabled() && (optional($sidebarUser->salon)->hasLoyaltyProgram() || (method_exists(optional($sidebarUser->salon), 'isOnTrial') && optional($sidebarUser->salon)->isOnTrial()))): ?>
                        <?php
                            $customerRecord = $sidebarUser->customer;
                            $points = $customerRecord ? ($customerRecord->loyalty_points ?? 0) : 0;
                        ?>
                        <a href="<?php echo e(route('customer.points.index', ['salon_slug' => $custSalonSlug])); ?>"
                            class="sidebar-item <?php echo e(request()->routeIs('customer.points.*') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="My Loyalty Points & Rewards">
                            <i class="fas fa-coins text-warning sidebar-icon"></i>
                            <span class="sidebar-text d-flex align-items-center justify-content-between flex-grow-1 me-2">
                                <span>Loyalty Points</span>
                                <span class="badge bg-warning text-dark fw-bold px-2 py-0.5 rounded-pill" style="font-size: 0.72rem;"><?php echo e(number_format($points)); ?></span>
                            </span>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('profile.edit')); ?>"
                        class="sidebar-item <?php echo e(request()->routeIs('profile.edit') ? 'active' : ''); ?>" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="Profile">
                        <i class="fas fa-user sidebar-icon"></i>
                        <span class="sidebar-text">Profile</span>
                    </a>

                <?php elseif($portalContext === 'employee'): ?>
                    <!-- Employee Menu Items + Dynamic Role Permissions -->
                    <?php
                        $empSalonSlug = $salonSlug ?? optional($sidebarUser->salon)->slug;
                    ?>
                    <a href="<?php echo e(route('employee.dashboard', ['salon_slug' => $empSalonSlug])); ?>"
                        class="sidebar-item <?php echo e(request()->routeIs('employee.dashboard') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard">
                        <i class="fas fa-home sidebar-icon"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('bookings.view')): ?>
                        <?php if(optional($sidebarUser->salon)->canUseFeature('Booking System') && \App\Helpers\ModuleHelper::appointmentsEnabled()): ?>
                        <a href="<?php echo e(route('employee.appointments.index', ['salon_slug' => $empSalonSlug])); ?>"
                            class="sidebar-item <?php echo e(request()->routeIs('employee.appointments.index') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="My Appointments">
                            <i class="fas fa-calendar-check sidebar-icon"></i>
                            <span class="sidebar-text">My Appointments</span>
                        </a>
                        <a href="<?php echo e(route('employee.appointments.today', ['salon_slug' => $empSalonSlug])); ?>"
                            class="sidebar-item <?php echo e(request()->routeIs('employee.appointments.today') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Today's Appointments">
                            <i class="fas fa-calendar-day sidebar-icon"></i>
                            <span class="sidebar-text">Today's Appointments</span>
                        </a>
                        <a href="<?php echo e(route('employee.appointments.upcoming', ['salon_slug' => $empSalonSlug])); ?>"
                            class="sidebar-item <?php echo e(request()->routeIs('employee.appointments.upcoming') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Upcoming">
                            <i class="fas fa-calendar-week sidebar-icon"></i>
                            <span class="sidebar-text">Upcoming</span>
                        </a>
                        <a href="<?php echo e(route('employee.appointments.completed', ['salon_slug' => $empSalonSlug])); ?>"
                            class="sidebar-item <?php echo e(request()->routeIs('employee.appointments.completed') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Completed">
                            <i class="fas fa-check-double sidebar-icon"></i>
                            <span class="sidebar-text">Completed</span>
                        </a>
                        <a href="<?php echo e(route('employee.earnings', ['salon_slug' => $empSalonSlug])); ?>"
                            class="sidebar-item <?php echo e(request()->routeIs('employee.earnings') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="My Earnings">
                            <i class="fas fa-dollar-sign sidebar-icon"></i>
                            <span class="sidebar-text">My Earnings</span>
                        </a>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php echo $__env->make('components.layout.partials.admin-permission-menu', ['salonSlug' => $empSalonSlug, 'isEmployeePortal' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <a href="<?php echo e(route('profile.edit')); ?>"
                        class="sidebar-item <?php echo e(request()->routeIs('profile.edit') || request()->routeIs('employee.profile.*') ? 'active' : ''); ?>" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="Profile">
                        <i class="fas fa-user sidebar-icon"></i>
                        <span class="sidebar-text">Profile</span>
                    </a>

                <?php else: ?>
                    <!-- Admin / Manager Menu Items -->
                    <?php
                        $dashRoute = $sidebarUser->hasRole('super_admin')
                            ? route('admin.super.dashboard')
                            : ($salonSlug ? route('dashboard', ['salon_slug' => $salonSlug]) : route('home.dashboard'));
                    ?>
                    <a href="<?php echo e($dashRoute); ?>"
                        class="sidebar-item <?php echo e(request()->routeIs('dashboard') || request()->routeIs('admin.super.dashboard') || request()->routeIs('home.dashboard') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard">
                        <i class="fas fa-home sidebar-icon"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>

                        <?php echo $__env->make('components.layout.partials.admin-permission-menu', ['salonSlug' => $salonSlug, 'isEmployeePortal' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- System Management Section - Only for Super Admin -->
                        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'super_admin')): ?>
                        <div class="sidebar-section">
                            <div class="sidebar-section-header">
                                <i class="fas fa-cogs sidebar-icon"></i>
                                <span class="sidebar-text">System Management</span>
                            </div>

                            <!-- Salons Management -->
                            <a href="<?php echo e(route('admin.salons.index')); ?>"
                                class="sidebar-item <?php echo e(request()->routeIs('admin.salons.*') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Salons">
                                <i class="fas fa-store sidebar-icon"></i>
                                <span class="sidebar-text">Salons</span>
                            </a>

                            <!-- Plans Management -->
                            <a href="<?php echo e(route('admin.plans.index')); ?>"
                                class="sidebar-item <?php echo e(request()->routeIs('admin.plans.*') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Plans">
                                <i class="fas fa-tags sidebar-icon"></i>
                                <span class="sidebar-text">Plans</span>
                            </a>

                            <!-- Subscriptions Management -->
                            <a href="<?php echo e(route('admin.subscriptions.index')); ?>"
                                class="sidebar-item <?php echo e(request()->routeIs('admin.subscriptions.*') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Subscriptions">
                                <i class="fas fa-crown sidebar-icon"></i>
                                <span class="sidebar-text">Subscriptions</span>
                            </a>

                            <!-- Payments Management -->
                            <a href="<?php echo e(route('admin.payments.index')); ?>"
                                class="sidebar-item <?php echo e(request()->routeIs('admin.payments.*') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Payments">
                                <i class="fas fa-credit-card sidebar-icon"></i>
                                <span class="sidebar-text">Payments</span>
                            </a>

                            <!-- Reports -->
                            <a href="<?php echo e(route('admin.saas.reports.index')); ?>"
                                class="sidebar-item <?php echo e(request()->routeIs('admin.saas.reports.*') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Reports">
                                <i class="fas fa-chart-bar sidebar-icon"></i>
                                <span class="sidebar-text">Reports</span>
                            </a>

                            <!-- Modules Management -->
                            <a href="<?php echo e(route('admin.modules.index')); ?>"
                                class="sidebar-item <?php echo e(request()->routeIs('admin.modules.*') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Modules">
                                <i class="fas fa-puzzle-piece sidebar-icon"></i>
                                <span class="sidebar-text">Modules</span>
                            </a>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('system.manage_roles')): ?>
                                <a href="<?php echo e(route('admin.super.roles.index')); ?>"
                                    class="sidebar-item <?php echo e(request()->routeIs('admin.super.roles.*') ? 'active' : ''); ?>"
                                    data-bs-toggle="tooltip" data-bs-placement="right" title="Roles & Permissions">
                                    <i class="fas fa-user-shield sidebar-icon"></i>
                                    <span class="sidebar-text">Roles & Permissions</span>
                                </a>
                            <?php endif; ?>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('system.manage_settings')): ?>
                                <a href="<?php echo e(route('admin.system-settings.index')); ?>"
                                    class="sidebar-item <?php echo e(request()->routeIs('admin.system-settings.*') ? 'active' : ''); ?>"
                                    data-bs-toggle="tooltip" data-bs-placement="right" title="System Settings">
                                    <i class="fas fa-cog sidebar-icon"></i>
                                    <span class="sidebar-text">System Settings</span>
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                <?php endif; ?> 
            </div> 
        </div> 
    <!-- Mobile Sidebar Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<?php /**PATH C:\Ketan\projects\barber\resources\views/components/layout/desktop-sidebar.blade.php ENDPATH**/ ?>