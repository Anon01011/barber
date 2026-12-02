@props(['salonSlug' => null, 'isEmployeePortal' => false])

<!-- Bookings Section -->
@if(optional(auth()->user()->salon)->canUseFeature('Booking System') && \App\Helpers\ModuleHelper::appointmentsEnabled())
    @if((!$isEmployeePortal && auth()->user()->can('bookings.view')) || auth()->user()->can('bookings.view_stats'))
        <div class="sidebar-section">
            <a href="#" class="sidebar-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                data-bs-toggle="collapse" data-bs-target="#bookingsSubmenu"
                aria-expanded="{{ request()->routeIs('admin.bookings.*') ? 'true' : 'false' }}"
                data-bs-placement="right" title="Bookings">
                <i class="fas fa-calendar-alt sidebar-icon"></i>
                <span class="sidebar-text">Bookings</span>
                <i
                    class="fas fa-chevron-{{ request()->routeIs('admin.bookings.*') ? 'up' : 'down' }} ms-auto chevron"></i>
            </a>
            <div class="collapse {{ request()->routeIs('admin.bookings.*') ? 'show' : '' }}" id="bookingsSubmenu">
                @if(!$isEmployeePortal)
                    @can('bookings.view')
                        <div class="px-4 py-1">
                            <a href="{{ route('admin.bookings.index', ['salon_slug' => $salonSlug]) }}"
                                class="sidebar-item sub-item {{ request()->routeIs('admin.bookings.index') ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="All Bookings">
                                <i class="fas fa-list-ul sidebar-icon"></i>
                                <span class="sidebar-text">All Bookings</span>
                            </a>
                        </div>
                    @endcan
                @endif
                @can('bookings.view_stats')
                    <div class="px-4 py-1">
                        <a href="{{ route('admin.bookings.stats', ['salon_slug' => $salonSlug]) }}"
                            class="sidebar-item sub-item {{ request()->routeIs('admin.bookings.stats') ? 'active' : '' }}"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Booking Stats">
                            <i class="fas fa-chart-bar sidebar-icon"></i>
                            <span class="sidebar-text">Booking Stats</span>
                        </a>
                    </div>
                @endcan
            </div>
        </div>
    @endif

    @can('bookings.manage_guest')
        <a href="{{ route('admin.guest-booking.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.guest-booking.*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Guest Booking">
            <i class="fas fa-link sidebar-icon"></i>
            <span class="sidebar-text">Guest Booking</span>
        </a>
    @endcan
@endif

<!-- POS Section -->
@if((auth()->user()->can('pos.view') || auth()->user()->can('pos.view_reports')) && optional(auth()->user()->salon)->canUseFeature('POS System') && \App\Helpers\ModuleHelper::posEnabled())
    @php $posBusinessType = optional(auth()->user()->salon)->business_type; @endphp
    @if($isEmployeePortal)
        @can('pos.view')
            <a href="{{ route('admin.pos.index', ['salon_slug' => $salonSlug, 'view' => 'barber']) }}"
                class="sidebar-item {{ request()->routeIs('admin.pos.index') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="POS">
                <i class="fas fa-cash-register sidebar-icon"></i>
                <span class="sidebar-text">POS</span>
            </a>
            <a href="{{ route('admin.pos.sales.index', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.pos.sales.*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Sales History">
                <i class="fas fa-receipt sidebar-icon"></i>
                <span class="sidebar-text">Sales History</span>
            </a>
        @endcan
        @can('pos.view_reports')
            <a href="{{ route('admin.pos.analytics.index', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.pos.analytics.*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="POS Analytics">
                <i class="fas fa-chart-line sidebar-icon"></i>
                <span class="sidebar-text">POS Analytics</span>
            </a>
        @endcan
    @else
        <div class="sidebar-section">
            <a href="#" class="sidebar-item {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}"
                data-bs-toggle="collapse" data-bs-target="#posSubmenu"
                aria-expanded="{{ request()->routeIs('admin.pos.*') ? 'true' : 'false' }}" data-bs-placement="right"
                title="{{ $posBusinessType === 'barber' ? 'Barber POS' : ($posBusinessType === 'both' ? 'Salon & Barber POS' : 'POS Management') }}">
                <i class="fas {{ $posBusinessType === 'barber' ? 'fa-scissors text-warning' : ($posBusinessType === 'both' ? 'fa-store text-warning' : 'fa-cash-register') }} sidebar-icon"></i>
                <span class="sidebar-text">{{ $posBusinessType === 'barber' ? 'Barber POS' : ($posBusinessType === 'both' ? 'Salon & Barber POS' : 'POS Management') }}</span>
                <i
                    class="fas fa-chevron-{{ request()->routeIs('admin.pos.*') ? 'up' : 'down' }} ms-auto chevron"></i>
            </a>
            <div class="collapse {{ request()->routeIs('admin.pos.*') ? 'show' : '' }}" id="posSubmenu">
                <div class="px-4 py-1">
                    @can('pos.view')
                        @if($posBusinessType === 'both')
                            <a href="{{ route('admin.pos.index', ['salon_slug' => $salonSlug]) }}"
                                class="sidebar-item sub-item {{ request()->routeIs('admin.pos.index') && !request()->query('view') ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Salon Terminal">
                                <i class="fas fa-shopping-cart sidebar-icon"></i>
                                <span class="sidebar-text">Salon Terminal</span>
                            </a>
                            <a href="{{ route('admin.pos.index', ['salon_slug' => $salonSlug]) }}?view=barber"
                                class="sidebar-item sub-item {{ request()->routeIs('admin.pos.index') && request()->query('view') === 'barber' ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="Barber Terminal">
                                <i class="fas fa-scissors sidebar-icon text-warning"></i>
                                <span class="sidebar-text">Barber Terminal</span>
                            </a>
                        @else
                            <a href="{{ route('admin.pos.index', ['salon_slug' => $salonSlug]) }}"
                                class="sidebar-item sub-item {{ request()->routeIs('admin.pos.index') ? 'active' : '' }}"
                                data-bs-toggle="tooltip" data-bs-placement="right" title="{{ $posBusinessType === 'barber' ? 'Barber Terminal' : 'POS Terminal' }}">
                                <i class="fas {{ $posBusinessType === 'barber' ? 'fa-scissors' : 'fa-shopping-cart' }} sidebar-icon"></i>
                                <span class="sidebar-text">{{ $posBusinessType === 'barber' ? 'Barber Terminal' : 'POS Terminal' }}</span>
                            </a>
                        @endif
                        <a href="{{ route('admin.pos.sales.index', ['salon_slug' => $salonSlug]) }}"
                            class="sidebar-item sub-item {{ request()->routeIs('admin.pos.sales.*') ? 'active' : '' }}"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Sales History">
                            <i class="fas fa-receipt sidebar-icon"></i>
                            <span class="sidebar-text">Sales History</span>
                        </a>
                    @endcan
                    @can('pos.view_reports')
                        <a href="{{ route('admin.pos.analytics.index', ['salon_slug' => $salonSlug]) }}"
                            class="sidebar-item sub-item {{ request()->routeIs('admin.pos.analytics.*') ? 'active' : '' }}"
                            data-bs-toggle="tooltip" data-bs-placement="right" title="Analytics">
                            <i class="fas fa-chart-line sidebar-icon"></i>
                            <span class="sidebar-text">Analytics</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    @endif
@endif

<!-- Customers -->
@can('customers.view')
    @if(optional(auth()->user()->salon)->canUseFeature('Customer Management') && \App\Helpers\ModuleHelper::customersEnabled())
        <a href="{{ route('admin.customers.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Customers">
            <i class="fas fa-users sidebar-icon"></i>
            <span class="sidebar-text">Customers</span>
        </a>
    @endif
@endcan

<!-- Customer Feedback & Reviews -->
@if(auth()->user()->hasRole('super_admin') || auth()->user()->can('marketing.manage_reviews'))
    @if(\App\Helpers\ModuleHelper::feedbackEnabled() && (optional(auth()->user()->salon)->hasFeedbackModule() || (method_exists(optional(auth()->user()->salon), 'isOnTrial') && optional(auth()->user()->salon)->isOnTrial())))
        <a href="{{ route('admin.feedback.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Feedback & Reviews">
            <i class="fas fa-star sidebar-icon"></i>
            <span class="sidebar-text">Feedback &amp; Reviews</span>
        </a>
    @endif
@endif

<!-- Staff & Commissions -->
@can('staff.view')
    @if(optional(auth()->user()->salon)->canUseFeature('Staff Management') && \App\Helpers\ModuleHelper::staffEnabled())
        <a href="{{ route('admin.staff.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" data-bs-toggle="tooltip"
            data-bs-placement="right" title="Staff">
            <i class="fas fa-users sidebar-icon"></i>
            <span class="sidebar-text">Staff</span>
        </a>
    @endif
@endcan

@can('commissions.view')
    @if(optional(auth()->user()->salon)->canUseFeature('Commission Management') && \App\Helpers\ModuleHelper::isEnabled('commissions'))
        <a href="{{ route('admin.commissions.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.commissions.*') && !request()->routeIs('admin.commissions.reports') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Commissions">
            <i class="fas fa-percent sidebar-icon"></i>
            <span class="sidebar-text">Commissions</span>
        </a>
    @endif
@endcan

<!-- Catalog (Services, Packages, Memberships, Inventory) -->
@if(auth()->user()->can('services.view') || auth()->user()->can('services.manage_categories'))
    @if((optional(auth()->user()->salon)->canUseFeature('Service Management') || optional(auth()->user()->salon)->canUseFeature('Booking System')) && \App\Helpers\ModuleHelper::servicesEnabled())
        <a href="{{ route('admin.services.categories.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.services.categories.*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Categories">
            <i class="fas fa-tags sidebar-icon"></i>
            <span class="sidebar-text">Categories</span>
        </a>
    @endif
@endif

@can('packages.view')
    @if(optional(auth()->user()->salon)->canUseFeature('Packages') && \App\Helpers\ModuleHelper::packagesEnabled())
        <a href="{{ route('admin.packages.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Packages">
            <i class="fas fa-gift sidebar-icon"></i>
            <span class="sidebar-text">Packages</span>
        </a>
    @endif
@endcan

@can('memberships.view')
    @if(optional(auth()->user()->salon)->canUseFeature('Memberships') && \App\Helpers\ModuleHelper::membershipsEnabled())
        <a href="{{ route('admin.memberships.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.memberships.*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Memberships">
            <i class="fas fa-id-card sidebar-icon"></i>
            <span class="sidebar-text">Memberships</span>
        </a>
    @endif
@endcan

@can('inventory.view')
    @if(optional(auth()->user()->salon)->canUseFeature('Inventory Management') && \App\Helpers\ModuleHelper::inventoryEnabled())
        <a href="{{ route('admin.inventory.index', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.inventory.*') && !request()->routeIs('admin.inventory.reports*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="Inventory">
            <i class="fas fa-boxes sidebar-icon"></i>
            <span class="sidebar-text">Inventory</span>
        </a>
    @endif
@endcan

<!-- AI Copilot & Automations -->
@can('ai.view')
    @if(optional(auth()->user()->salon)->canUseFeature('AI Insights & Automation') && \App\Helpers\ModuleHelper::aiEnabled())
        <a href="{{ route('admin.ai.hub', ['salon_slug' => $salonSlug]) }}"
            class="sidebar-item {{ request()->routeIs('admin.ai.*') ? 'active' : '' }}"
            data-bs-toggle="tooltip" data-bs-placement="right" title="AI Copilot & Automations">
            <i class="fas fa-robot sidebar-icon text-warning"></i>
            <span class="sidebar-text fw-bold">AI Copilot</span>
            <span class="badge bg-purple text-white ms-auto" style="font-size: 0.65rem;">PRO AI</span>
        </a>
    @endif
@endcan

<!-- Reports -->
@php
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
@endphp
@if($showReportsSection)
    <div class="sidebar-section">
        <a href="#" class="sidebar-item {{ $reportsRouteActive ? 'active' : '' }}"
            data-bs-toggle="collapse" data-bs-target="#reportsSubmenu"
            aria-expanded="{{ $reportsRouteActive ? 'true' : 'false' }}"
            data-bs-placement="right" title="Reports">
            <i class="fas fa-chart-pie sidebar-icon"></i>
            <span class="sidebar-text">Reports</span>
            <i
                class="fas fa-chevron-{{ $reportsRouteActive ? 'up' : 'down' }} ms-auto chevron"></i>
        </a>
        <div class="collapse {{ $reportsRouteActive ? 'show' : '' }}" id="reportsSubmenu">
            <div class="px-4 py-1">
                @if($canOverviewReport)
                    <a href="{{ route('admin.reports.index', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Reports Overview">
                        <i class="fas fa-tachometer-alt sidebar-icon"></i>
                        <span class="sidebar-text">Reports Overview</span>
                    </a>
                @endif
                @if($canAiReport)
                    <a href="{{ route('admin.reports.ai-insights', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.reports.ai-insights') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Smart AI Insights">
                        <i class="fas fa-brain sidebar-icon text-warning"></i>
                        <span class="sidebar-text fw-bold">Smart AI Insights</span>
                        <span class="badge bg-purple text-white ms-auto" style="font-size: 0.65rem;">AI</span>
                    </a>
                @endif
                @if($canSalesReport)
                    <a href="{{ route('admin.reports.sales', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Sales Reports">
                        <i class="fas fa-chart-line sidebar-icon"></i>
                        <span class="sidebar-text">Sales Reports</span>
                    </a>
                @endif
                @if($canApptReport)
                    <a href="{{ route('admin.reports.appointments', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.reports.appointments') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Appointment Reports">
                        <i class="fas fa-calendar-alt sidebar-icon"></i>
                        <span class="sidebar-text">Appointment Reports</span>
                    </a>
                @endif
                @if($canStaffReport)
                    <a href="{{ route('admin.reports.staff', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.reports.staff') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Staff Performance">
                        <i class="fas fa-users sidebar-icon"></i>
                        <span class="sidebar-text">Staff Performance</span>
                    </a>
                @endif
                @if($canCustomerReport)
                    <a href="{{ route('admin.reports.customers', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.reports.customers') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Customer Insights">
                        <i class="fas fa-user-friends sidebar-icon"></i>
                        <span class="sidebar-text">Customer Insights</span>
                    </a>
                @endif
                @if($canCommissionReports)
                    <a href="{{ route('admin.commissions.reports', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.commissions.reports') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Commissions">
                        <i class="fas fa-hand-holding-usd sidebar-icon"></i>
                        <span class="sidebar-text">Commissions</span>
                    </a>
                    <a href="{{ route('admin.reports.commissions.payouts', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.reports.commissions.payouts') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Payouts">
                        <i class="fas fa-wallet sidebar-icon"></i>
                        <span class="sidebar-text">Payouts</span>
                    </a>
                @endif
                @if($canInventoryReports)
                    <a href="{{ route('admin.inventory.reports.index', ['salon_slug' => $salonSlug]) }}"
                        class="sidebar-item sub-item {{ request()->routeIs('admin.inventory.reports*') ? 'active' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="right" title="Inventory & Consumables">
                        <i class="fas fa-boxes sidebar-icon"></i>
                        <span class="sidebar-text">Inventory Reports</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif

<!-- Salon Management -->
@php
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
@endphp
@if($showSalonMgmt)
    <div class="sidebar-section">
        <div class="sidebar-section-header">
            <i class="fas fa-store sidebar-icon"></i>
            <span class="sidebar-text">Salon Management</span>
        </div>

        @if($canSalonSettings)
            <a href="{{ route('admin.salon-settings.index', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.salon-settings.*') || request()->routeIs('admin.saas.settings.mail*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Salon Settings">
                <i class="fas fa-cogs sidebar-icon"></i>
                <span class="sidebar-text">Salon Settings</span>
            </a>
        @elseif($canMailSettings)
            <a href="{{ route('admin.saas.settings.mail', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.saas.settings.mail*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Mail Settings">
                <i class="fas fa-envelope-open-text sidebar-icon"></i>
                <span class="sidebar-text">Mail Settings</span>
            </a>
        @endif

        @if($canEmailTemplates)
            <a href="{{ route('admin.saas.settings.email-templates', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.saas.settings.email-templates*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Email Templates">
                <i class="fas fa-mail-bulk sidebar-icon"></i>
                <span class="sidebar-text">Email Templates</span>
            </a>
        @endif

        @if($canBackup)
            <a href="{{ route('admin.backup.index', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.backup.*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Data Backup &amp; Restore">
                <i class="fas fa-database sidebar-icon"></i>
                <span class="sidebar-text">Data Backup</span>
            </a>
        @endif

        @if($canBranches)
            <a href="{{ route('admin.branches.index', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.branches.*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Branches">
                <i class="fas fa-building sidebar-icon"></i>
                <span class="sidebar-text">Branches</span>
            </a>
        @endif

        @if($canRoles)
            <a href="{{ route('admin.roles.index', ['salon_slug' => $salonSlug]) }}"
                class="sidebar-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                data-bs-toggle="tooltip" data-bs-placement="right" title="Roles & Permissions">
                <i class="fas fa-user-shield sidebar-icon"></i>
                <span class="sidebar-text">Roles & Permissions</span>
            </a>
        @endif
    </div>
@endif
