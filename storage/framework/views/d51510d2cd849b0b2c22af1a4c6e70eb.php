<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['salonSlug' => null, 'isEmployeePortal' => false]));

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

foreach (array_filter((['salonSlug' => null, 'isEmployeePortal' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!-- Bookings Section -->
<?php if(optional(auth()->user()->salon)->canUseFeature('Booking System') && \App\Helpers\ModuleHelper::appointmentsEnabled()): ?>
    <?php if((!$isEmployeePortal && auth()->user()->can('bookings.view')) || auth()->user()->can('bookings.view_stats')): ?>
        <div class="sidebar-section">
            <a href="#" class="sidebar-item <?php echo e(request()->routeIs('admin.bookings.*') ? 'active' : ''); ?>"
                data-bs-toggle="collapse" data-bs-target="#bookingsSubmenu"
                aria-expanded="<?php echo e(request()->routeIs('admin.bookings.*') ? 'true' : 'false'); ?>"
                data-bs-placement="right" title="Bookings">
                <i class="fas fa-calendar-alt sidebar-icon"></i>
                <span class="sidebar-text">Bookings</span>
                <i
                    class="fas fa-chevron-<?php echo e(request()->routeIs('admin.bookings.*') ? 'up' : 'down'); ?> ms-auto chevron"></i>
            </a>
            <div class="collapse <?php echo e(request()->routeIs('admin.bookings.*') ? 'show' : ''); ?>" id="bookingsSubmenu">
                <?php if(!$isEmployeePortal): ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('bookings.view')): ?>
                        <div class="px-4 py-1">
                            <a href="<?php echo e(route('admin.bookings.index', ['salon_slug' => $salonSlug])); ?>"
                                class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.bookings.index') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="All Bookings">
                                <i class="fas fa-list-ul sidebar-icon"></i>
                                <span class="sidebar-text">All Bookings</span>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('bookings.view_stats')): ?>
                    <div class="px-4 py-1">
                        <a href="<?php echo e(route('admin.bookings.stats', ['salon_slug' => $salonSlug])); ?>"
                            class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.bookings.stats') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Booking Stats">
                            <i class="fas fa-chart-bar sidebar-icon"></i>
                            <span class="sidebar-text">Booking Stats</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('bookings.manage_guest')): ?>
        <a href="<?php echo e(route('admin.guest-booking.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.guest-booking.*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Guest Booking">
            <i class="fas fa-link sidebar-icon"></i>
            <span class="sidebar-text">Guest Booking</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<!-- POS Section -->
<?php if((auth()->user()->can('pos.view') || auth()->user()->can('pos.view_reports')) && optional(auth()->user()->salon)->canUseFeature('POS System') && \App\Helpers\ModuleHelper::posEnabled()): ?>
    <?php $posBusinessType = optional(auth()->user()->salon)->business_type; ?>
    <?php if($isEmployeePortal): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('pos.view')): ?>
            <a href="<?php echo e(route('admin.pos.index', ['salon_slug' => $salonSlug, 'view' => 'barber'])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.pos.index') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="POS">
                <i class="fas fa-cash-register sidebar-icon"></i>
                <span class="sidebar-text">POS</span>
            </a>
            <a href="<?php echo e(route('admin.pos.sales.index', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.pos.sales.*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Sales History">
                <i class="fas fa-receipt sidebar-icon"></i>
                <span class="sidebar-text">Sales History</span>
            </a>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('pos.view_reports')): ?>
            <a href="<?php echo e(route('admin.pos.analytics.index', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.pos.analytics.*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="POS Analytics">
                <i class="fas fa-chart-line sidebar-icon"></i>
                <span class="sidebar-text">POS Analytics</span>
            </a>
        <?php endif; ?>
    <?php else: ?>
        <div class="sidebar-section">
            <a href="#" class="sidebar-item <?php echo e(request()->routeIs('admin.pos.*') ? 'active' : ''); ?>"
                data-bs-toggle="collapse" data-bs-target="#posSubmenu"
                aria-expanded="<?php echo e(request()->routeIs('admin.pos.*') ? 'true' : 'false'); ?>" data-bs-placement="right"
                title="<?php echo e($posBusinessType === 'barber' ? 'Barber POS' : ($posBusinessType === 'both' ? 'Salon & Barber POS' : 'POS Management')); ?>">
                <i class="fas <?php echo e($posBusinessType === 'barber' ? 'fa-scissors text-warning' : ($posBusinessType === 'both' ? 'fa-store text-warning' : 'fa-cash-register')); ?> sidebar-icon"></i>
                <span class="sidebar-text"><?php echo e($posBusinessType === 'barber' ? 'Barber POS' : ($posBusinessType === 'both' ? 'Salon & Barber POS' : 'POS Management')); ?></span>
                <i
                    class="fas fa-chevron-<?php echo e(request()->routeIs('admin.pos.*') ? 'up' : 'down'); ?> ms-auto chevron"></i>
            </a>
            <div class="collapse <?php echo e(request()->routeIs('admin.pos.*') ? 'show' : ''); ?>" id="posSubmenu">
                <div class="px-4 py-1">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('pos.view')): ?>
                        <?php if($posBusinessType === 'both'): ?>
                            <a href="<?php echo e(route('admin.pos.index', ['salon_slug' => $salonSlug])); ?>"
                                class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.pos.index') && !request()->query('view') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Salon Terminal">
                                <i class="fas fa-shopping-cart sidebar-icon"></i>
                                <span class="sidebar-text">Salon Terminal</span>
                            </a>
                            <a href="<?php echo e(route('admin.pos.index', ['salon_slug' => $salonSlug])); ?>?view=barber"
                                class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.pos.index') && request()->query('view') === 'barber' ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Barber Terminal">
                                <i class="fas fa-scissors sidebar-icon text-warning"></i>
                                <span class="sidebar-text">Barber Terminal</span>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('admin.pos.index', ['salon_slug' => $salonSlug])); ?>"
                                class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.pos.index') ? 'active' : ''); ?>"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="<?php echo e($posBusinessType === 'barber' ? 'Barber Terminal' : 'POS Terminal'); ?>">
                                <i class="fas <?php echo e($posBusinessType === 'barber' ? 'fa-scissors' : 'fa-shopping-cart'); ?> sidebar-icon"></i>
                                <span class="sidebar-text"><?php echo e($posBusinessType === 'barber' ? 'Barber Terminal' : 'POS Terminal'); ?></span>
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo e(route('admin.pos.sales.index', ['salon_slug' => $salonSlug])); ?>"
                            class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.pos.sales.*') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Sales History">
                            <i class="fas fa-receipt sidebar-icon"></i>
                            <span class="sidebar-text">Sales History</span>
                        </a>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('pos.view_reports')): ?>
                        <a href="<?php echo e(route('admin.pos.analytics.index', ['salon_slug' => $salonSlug])); ?>"
                            class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.pos.analytics.*') ? 'active' : ''); ?>"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Analytics">
                            <i class="fas fa-chart-line sidebar-icon"></i>
                            <span class="sidebar-text">Analytics</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Customers -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customers.view')): ?>
    <?php if(optional(auth()->user()->salon)->canUseFeature('Customer Management') && \App\Helpers\ModuleHelper::customersEnabled()): ?>
        <a href="<?php echo e(route('admin.customers.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.customers.*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Customers">
            <i class="fas fa-users sidebar-icon"></i>
            <span class="sidebar-text">Customers</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<!-- Customer Feedback & Reviews -->
<?php if(auth()->user()->hasRole('super_admin') || auth()->user()->can('marketing.manage_reviews')): ?>
    <?php if(\App\Helpers\ModuleHelper::feedbackEnabled() && (optional(auth()->user()->salon)->hasFeedbackModule() || (method_exists(optional(auth()->user()->salon), 'isOnTrial') && optional(auth()->user()->salon)->isOnTrial()))): ?>
        <a href="<?php echo e(route('admin.feedback.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.feedback.*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Feedback & Reviews">
            <i class="fas fa-star sidebar-icon"></i>
            <span class="sidebar-text">Feedback &amp; Reviews</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<!-- Staff & Commissions -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('staff.view')): ?>
    <?php if(optional(auth()->user()->salon)->canUseFeature('Staff Management') && \App\Helpers\ModuleHelper::staffEnabled()): ?>
        <a href="<?php echo e(route('admin.staff.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.staff.*') ? 'active' : ''); ?>" data-bs-toggle="tooltip"
            data-bs-placement="right" title="Staff">
            <i class="fas fa-users sidebar-icon"></i>
            <span class="sidebar-text">Staff</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('commissions.view')): ?>
    <?php if(optional(auth()->user()->salon)->canUseFeature('Commission Management') && \App\Helpers\ModuleHelper::isEnabled('commissions')): ?>
        <a href="<?php echo e(route('admin.commissions.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.commissions.*') && !request()->routeIs('admin.commissions.reports') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Commissions">
            <i class="fas fa-percent sidebar-icon"></i>
            <span class="sidebar-text">Commissions</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<!-- Catalog (Services, Packages, Memberships, Inventory) -->
<?php if(auth()->user()->can('services.view') || auth()->user()->can('services.manage_categories')): ?>
    <?php if((optional(auth()->user()->salon)->canUseFeature('Service Management') || optional(auth()->user()->salon)->canUseFeature('Booking System')) && \App\Helpers\ModuleHelper::servicesEnabled()): ?>
        <a href="<?php echo e(route('admin.services.categories.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.services.categories.*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Categories">
            <i class="fas fa-tags sidebar-icon"></i>
            <span class="sidebar-text">Categories</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('packages.view')): ?>
    <?php if(optional(auth()->user()->salon)->canUseFeature('Packages') && \App\Helpers\ModuleHelper::packagesEnabled()): ?>
        <a href="<?php echo e(route('admin.packages.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.packages.*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Packages">
            <i class="fas fa-gift sidebar-icon"></i>
            <span class="sidebar-text">Packages</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('memberships.view')): ?>
    <?php if(optional(auth()->user()->salon)->canUseFeature('Memberships') && \App\Helpers\ModuleHelper::membershipsEnabled()): ?>
        <a href="<?php echo e(route('admin.memberships.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.memberships.*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Memberships">
            <i class="fas fa-id-card sidebar-icon"></i>
            <span class="sidebar-text">Memberships</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('inventory.view')): ?>
    <?php if(optional(auth()->user()->salon)->canUseFeature('Inventory Management') && \App\Helpers\ModuleHelper::inventoryEnabled()): ?>
        <a href="<?php echo e(route('admin.inventory.index', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.inventory.*') && !request()->routeIs('admin.inventory.reports*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Inventory">
            <i class="fas fa-boxes sidebar-icon"></i>
            <span class="sidebar-text">Inventory</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<!-- AI Copilot & Automations -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ai.view')): ?>
    <?php if(optional(auth()->user()->salon)->canUseFeature('AI Insights & Automation') && \App\Helpers\ModuleHelper::aiEnabled()): ?>
        <a href="<?php echo e(route('admin.ai.hub', ['salon_slug' => $salonSlug])); ?>"
            class="sidebar-item <?php echo e(request()->routeIs('admin.ai.*') ? 'active' : ''); ?>"
            data-bs-toggle="tooltip" data-bs-placement="right" title="AI Copilot & Automations">
            <i class="fas fa-robot sidebar-icon text-warning"></i>
            <span class="sidebar-text fw-bold">AI Copilot</span>
            <span class="badge bg-purple text-white ms-auto" style="font-size: 0.65rem;">PRO AI</span>
        </a>
    <?php endif; ?>
<?php endif; ?>

<!-- Reports -->
<?php
    $reportsModuleAllowed = optional(auth()->user()->salon)->canUseFeature('Analytics & Reports') && \App\Helpers\ModuleHelper::reportsEnabled();
    $canAiReport = $reportsModuleAllowed && auth()->user()->can('ai.view') && optional(auth()->user()->salon)->canUseFeature('AI Insights & Automation') && \App\Helpers\ModuleHelper::aiEnabled();
    $canSalesReport = $reportsModuleAllowed && auth()->user()->can('reports.sales');
    $canApptReport = $reportsModuleAllowed && auth()->user()->can('reports.appointments');
    $canStaffReport = $reportsModuleAllowed && auth()->user()->can('reports.staff');
    $canCustomerReport = $reportsModuleAllowed && auth()->user()->can('reports.customers');
    $canOverviewReport = $reportsModuleAllowed && auth()->user()->can('reports.view');
    $canCommissionReports = auth()->user()->can('commissions.view_reports') && optional(auth()->user()->salon)->canUseFeature('Commission Management') && \App\Helpers\ModuleHelper::isEnabled('commissions');
    $canInventoryReports = auth()->user()->can('inventory.view_reports') && optional(auth()->user()->salon)->canUseFeature('Inventory Management') && \App\Helpers\ModuleHelper::inventoryEnabled();
    $showReportsSection = $canOverviewReport || $canAiReport || $canSalesReport || $canApptReport || $canStaffReport || $canCustomerReport || $canCommissionReports || $canInventoryReports;
    $reportsRouteActive = request()->routeIs('admin.reports.*') || request()->routeIs('admin.commissions.reports') || request()->routeIs('admin.inventory.reports*');
?>
<?php if($showReportsSection): ?>
    <div class="sidebar-section">
        <a href="#" class="sidebar-item <?php echo e($reportsRouteActive ? 'active' : ''); ?>"
            data-bs-toggle="collapse" data-bs-target="#reportsSubmenu"
            aria-expanded="<?php echo e($reportsRouteActive ? 'true' : 'false'); ?>"
            data-bs-placement="right" title="Reports">
            <i class="fas fa-chart-pie sidebar-icon"></i>
            <span class="sidebar-text">Reports</span>
            <i
                class="fas fa-chevron-<?php echo e($reportsRouteActive ? 'up' : 'down'); ?> ms-auto chevron"></i>
        </a>
        <div class="collapse <?php echo e($reportsRouteActive ? 'show' : ''); ?>" id="reportsSubmenu">
            <div class="px-4 py-1">
                <?php if($canOverviewReport): ?>
                    <a href="<?php echo e(route('admin.reports.index', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.reports.index') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Reports Overview">
                        <i class="fas fa-tachometer-alt sidebar-icon"></i>
                        <span class="sidebar-text">Reports Overview</span>
                    </a>
                <?php endif; ?>
                <?php if($canAiReport): ?>
                    <a href="<?php echo e(route('admin.reports.ai-insights', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.reports.ai-insights') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Smart AI Insights">
                        <i class="fas fa-brain sidebar-icon text-warning"></i>
                        <span class="sidebar-text fw-bold">Smart AI Insights</span>
                        <span class="badge bg-purple text-white ms-auto" style="font-size: 0.65rem;">AI</span>
                    </a>
                <?php endif; ?>
                <?php if($canSalesReport): ?>
                    <a href="<?php echo e(route('admin.reports.sales', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.reports.sales') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Sales Reports">
                        <i class="fas fa-chart-line sidebar-icon"></i>
                        <span class="sidebar-text">Sales Reports</span>
                    </a>
                <?php endif; ?>
                <?php if($canApptReport): ?>
                    <a href="<?php echo e(route('admin.reports.appointments', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.reports.appointments') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Appointment Reports">
                        <i class="fas fa-calendar-alt sidebar-icon"></i>
                        <span class="sidebar-text">Appointment Reports</span>
                    </a>
                <?php endif; ?>
                <?php if($canStaffReport): ?>
                    <a href="<?php echo e(route('admin.reports.staff', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.reports.staff') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Staff Performance">
                        <i class="fas fa-users sidebar-icon"></i>
                        <span class="sidebar-text">Staff Performance</span>
                    </a>
                <?php endif; ?>
                <?php if($canCustomerReport): ?>
                    <a href="<?php echo e(route('admin.reports.customers', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.reports.customers') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Customer Insights">
                        <i class="fas fa-user-friends sidebar-icon"></i>
                        <span class="sidebar-text">Customer Insights</span>
                    </a>
                <?php endif; ?>
                <?php if($canCommissionReports): ?>
                    <a href="<?php echo e(route('admin.commissions.reports', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.commissions.reports') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Commissions">
                        <i class="fas fa-hand-holding-usd sidebar-icon"></i>
                        <span class="sidebar-text">Commissions</span>
                    </a>
                    <a href="<?php echo e(route('admin.reports.commissions.payouts', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.reports.commissions.payouts') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Payouts">
                        <i class="fas fa-wallet sidebar-icon"></i>
                        <span class="sidebar-text">Payouts</span>
                    </a>
                <?php endif; ?>
                <?php if($canInventoryReports): ?>
                    <a href="<?php echo e(route('admin.inventory.reports.index', ['salon_slug' => $salonSlug])); ?>"
                        class="sidebar-item sub-item <?php echo e(request()->routeIs('admin.inventory.reports*') ? 'active' : ''); ?>"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Inventory & Consumables">
                        <i class="fas fa-boxes sidebar-icon"></i>
                        <span class="sidebar-text">Inventory Reports</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Salon Management -->
<?php
    $canSalonSettings = auth()->user()->can('salon.manage_settings');
    $emailNotifEnabled = optional(auth()->user()->salon)->canUseFeature('Email Notifications') && \App\Helpers\ModuleHelper::marketingEnabled();
    $canMailSettings = !$canSalonSettings && $emailNotifEnabled && auth()->user()->can('salon.manage_email_settings');
    $canEmailTemplates = $emailNotifEnabled && auth()->user()->can('salon.manage_email_templates');
    $canBackup = \App\Helpers\ModuleHelper::dataBackupEnabled()
        && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('salon_admin') || auth()->user()->can('system.manage_backups'))
        && (auth()->user()->hasRole('super_admin') || optional(auth()->user()->salon)->canUseFeature('data_backup'));
    $canBranches = auth()->user()->can('salon.manage_branches') && optional(auth()->user()->salon)->canUseFeature('Multi-Branch Support') && \App\Helpers\ModuleHelper::branchesEnabled();
    $canRoles = (auth()->user()->hasRole('super_admin') || auth()->user()->can('system.manage_roles')) && optional(auth()->user()->salon)->canUseFeature('Role Management') && \App\Helpers\ModuleHelper::isEnabled('roles');
    $showSalonMgmt = $canSalonSettings || $canMailSettings || $canEmailTemplates || $canBackup || $canBranches || $canRoles;
?>
<?php if($showSalonMgmt): ?>
    <div class="sidebar-section">
        <div class="sidebar-section-header">
            <i class="fas fa-store sidebar-icon"></i>
            <span class="sidebar-text">Salon Management</span>
        </div>

        <?php if($canSalonSettings): ?>
            <a href="<?php echo e(route('admin.salon-settings.index', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.salon-settings.*') || request()->routeIs('admin.saas.settings.mail*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Salon Settings">
                <i class="fas fa-cogs sidebar-icon"></i>
                <span class="sidebar-text">Salon Settings</span>
            </a>
        <?php elseif($canMailSettings): ?>
            <a href="<?php echo e(route('admin.saas.settings.mail', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.saas.settings.mail*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Mail Settings">
                <i class="fas fa-envelope-open-text sidebar-icon"></i>
                <span class="sidebar-text">Mail Settings</span>
            </a>
        <?php endif; ?>

        <?php if($canEmailTemplates): ?>
            <a href="<?php echo e(route('admin.saas.settings.email-templates', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.saas.settings.email-templates*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Email Templates">
                <i class="fas fa-mail-bulk sidebar-icon"></i>
                <span class="sidebar-text">Email Templates</span>
            </a>
        <?php endif; ?>

        <?php if($canBackup): ?>
            <a href="<?php echo e(route('admin.backup.index', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.backup.*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Data Backup &amp; Restore">
                <i class="fas fa-database sidebar-icon"></i>
                <span class="sidebar-text">Data Backup</span>
            </a>
        <?php endif; ?>

        <?php if($canBranches): ?>
            <a href="<?php echo e(route('admin.branches.index', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.branches.*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Branches">
                <i class="fas fa-building sidebar-icon"></i>
                <span class="sidebar-text">Branches</span>
            </a>
        <?php endif; ?>

        <?php if($canRoles): ?>
            <a href="<?php echo e(route('admin.roles.index', ['salon_slug' => $salonSlug])); ?>"
                class="sidebar-item <?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Roles & Permissions">
                <i class="fas fa-user-shield sidebar-icon"></i>
                <span class="sidebar-text">Roles & Permissions</span>
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Ketan\projects\barber\resources\views/components/layout/partials/admin-permission-menu.blade.php ENDPATH**/ ?>