<?php $__env->startSection('title', 'Booking Analytics & Intelligence'); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        /* ═══════════════════════════════════════════════════════════════
           ANALYTICS & STATS DASHBOARD — MODERN SAAS DESIGN SYSTEM
           ═══════════════════════════════════════════════════════════════ */
        :root {
            --stats-primary:   #4f46e5;
            --stats-primary-light: rgba(79, 70, 229, 0.08);
            --stats-success:   #10b981;
            --stats-warning:   #f59e0b;
            --stats-info:      #06b6d4;
            --stats-danger:    #ef4444;
            --stats-purple:    #8b5cf6;
            --stats-dark:      #1e293b;
            --stats-card-border: rgba(226, 232, 240, 0.9);
        }

        .stats-shell {
            background: #f8fafc;
            min-height: calc(100vh - 120px);
            padding-bottom: 3rem;
        }

        /* ── Top Summary Header & Breadcrumbs ── */
        .stats-header-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--stats-card-border);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03);
            padding: 1.25rem 1.75rem;
            margin-bottom: 1.5rem;
        }

        /* ── Modern Navigation Tabs ── */
        .analytics-tabs-wrap {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid var(--stats-card-border);
            padding: 6px;
            display: inline-flex;
            flex-wrap: wrap;
            gap: 4px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 1.5rem;
            width: 100%;
        }

        .analytics-tab-btn {
            border: none;
            background: transparent;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            cursor: pointer;
        }

        .analytics-tab-btn:hover {
            color: var(--stats-primary);
            background: #f1f5f9;
        }

        .analytics-tab-btn.active {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
        }

        .analytics-tab-btn .badge-pill {
            font-size: 0.72rem;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: inherit;
        }

        /* ── Metric Cards ── */
        .analytics-stat-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid var(--stats-card-border);
            padding: 1.25rem;
            box-shadow: 0 4px 16px -2px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .analytics-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px -4px rgba(79, 70, 229, 0.1);
        }

        .stat-icon-bubble {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .stat-meta-label {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .stat-main-number {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.1;
            color: #0f172a;
        }

        .stat-sub-text {
            font-size: 0.78rem;
            color: #94a3b8;
            margin-top: 0.35rem;
        }

        /* ── Card Panels ── */
        .analytics-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--stats-card-border);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            height: 100%;
        }

        .analytics-panel-header {
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .analytics-panel-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .analytics-panel-body {
            padding: 1.25rem 1.5rem;
        }

        .chart-box {
            position: relative;
            width: 100%;
            height: 310px;
        }

        /* ── Modern Table Styles ── */
        .custom-stats-table th {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            background: #f8fafc;
            border-top: none;
            padding: 0.85rem 1rem;
        }

        .custom-stats-table td {
            font-size: 0.86rem;
            vertical-align: middle;
            padding: 0.85rem 1rem;
            color: #334155;
            border-color: #f1f5f9;
        }

        .custom-stats-table tr:hover td {
            background-color: #f8fafc;
        }

        /* ── Spotlight Banner ── */
        .spotlight-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 16px;
            color: #ffffff;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.3);
        }

        @media (max-width: 768px) {
            .analytics-tab-btn {
                flex: 1 1 calc(50% - 4px);
                justify-content: center;
                padding: 0.5rem 0.75rem;
                font-size: 0.8rem;
            }
            .chart-box {
                height: 250px;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="stats-shell">
    <div class="container-fluid py-3">

        
        <div class="stats-header-card d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-2.5 py-1 rounded-pill fw-semibold" style="font-size:0.75rem;">
                        <i class="fas fa-chart-pie me-1"></i> Salon Analytics
                    </span>
                    <span class="text-muted small">Updated Realtime</span>
                </div>
                <h3 class="fw-bold mb-0 text-slate-900" style="font-size: 1.45rem;">
                    Booking & Revenue Intelligence
                </h3>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="text-end me-2 d-none d-md-block">
                    <div class="small text-muted">Active Window</div>
                    <div class="fw-semibold text-slate-800" style="font-size:0.85rem;"><?php echo e(\Carbon\Carbon::parse($startDate)->format('d M Y')); ?> – <?php echo e(\Carbon\Carbon::parse($endDate)->format('d M Y')); ?></div>
                </div>
                <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold">
                    <i class="fas fa-calendar-alt me-1"></i> Bookings List
                </a>
                <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-primary btn-sm px-3 rounded-pill fw-semibold">
                    <i class="fas fa-calendar-alt me-1"></i> Calendar
                </a>
            </div>
        </div>

        
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
            <div class="card-body py-3 px-4">
                <form method="GET" action="<?php echo e(route('admin.bookings.stats', ['salon_slug' => request('salon_slug')])); ?>" id="statsFilterForm">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="fw-semibold text-muted me-1" style="font-size:0.82rem;"><i class="fas fa-filter me-1"></i>Period:</span>
                        <?php $__currentLoopData = [
                            'today'       => 'Today',
                            'yesterday'   => 'Yesterday',
                            'this_week'   => 'This Week',
                            'this_month'  => 'This Month',
                            'last_30_days'=> 'Last 30 Days',
                            '6_months'    => '6 Months',
                            'this_year'   => 'This Year',
                            'all'         => 'All Time',
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('admin.bookings.stats', ['salon_slug' => request('salon_slug'), 'date_range' => $val])); ?>"
                               class="btn btn-sm <?php echo e(($dateRange ?? '6_months') === $val ? 'btn-primary' : 'btn-outline-secondary'); ?> rounded-pill fw-semibold"
                               style="font-size:0.78rem;"><?php echo e($label); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <div class="ms-auto d-flex align-items-center gap-2 flex-wrap">
                            <input type="hidden" name="date_range" value="custom">
                            <input type="date" name="start_date" class="form-control form-control-sm rounded-pill px-3"
                                   style="font-size:0.82rem; width:145px;" value="<?php echo e($startDate); ?>" placeholder="From">
                            <span class="text-muted small">→</span>
                            <input type="date" name="end_date" class="form-control form-control-sm rounded-pill px-3"
                                   style="font-size:0.82rem; width:145px;" value="<?php echo e($endDate); ?>" placeholder="To">
                            <button type="submit" class="btn btn-sm btn-dark rounded-pill fw-semibold px-3" style="font-size:0.78rem;">
                                <i class="fas fa-search me-1"></i> Apply
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="analytics-stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-meta-label">Total Bookings</div>
                            <div class="stat-main-number"><?php echo e(number_format($totalBookings)); ?></div>
                        </div>
                        <div class="stat-icon-bubble bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="stat-sub-text d-flex justify-content-between align-items-center">
                        <span>Today: <strong><?php echo e($todayBookings); ?></strong></span>
                        <span>This Month: <strong><?php echo e($monthBookings); ?></strong></span>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="analytics-stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-meta-label">Total Gross Earnings</div>
                            <div class="stat-main-number text-success">
                                <?php echo e(currency_symbol()); ?><?php echo e(number_format($totalRevenue, 2)); ?>

                            </div>
                        </div>
                        <div class="stat-icon-bubble bg-success bg-opacity-10 text-success">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                    <div class="stat-sub-text d-flex justify-content-between align-items-center">
                        <span>This Month: <strong><?php echo e(currency_symbol()); ?><?php echo e(number_format($monthRevenue, 2)); ?></strong></span>
                        <span class="badge <?php echo e(($earningsChange ?? 0) >= 0 ? 'bg-success' : 'bg-danger'); ?> bg-opacity-10 <?php echo e(($earningsChange ?? 0) >= 0 ? 'text-success' : 'text-danger'); ?>">
                            <?php echo e(($earningsChange ?? 0) >= 0 ? '+' : ''); ?><?php echo e($earningsChange ?? 0); ?>%
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="analytics-stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-meta-label">Avg. Booking Value</div>
                            <div class="stat-main-number text-info">
                                <?php echo e(currency_symbol()); ?><?php echo e(number_format($avgBookingValue ?? 0, 2)); ?>

                            </div>
                        </div>
                        <div class="stat-icon-bubble bg-info bg-opacity-10 text-info">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                    <div class="stat-sub-text d-flex justify-content-between align-items-center">
                        <span>Avg Tip: <strong><?php echo e(currency_symbol()); ?><?php echo e(number_format($avgTipValue ?? 0, 2)); ?></strong></span>
                        <span>Tips Total: <strong><?php echo e(currency_symbol()); ?><?php echo e(number_format($totalTips ?? 0, 2)); ?></strong></span>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="analytics-stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-meta-label">Completion Velocity</div>
                            <div class="stat-main-number text-warning">
                                <?php echo e($bookingCompletionRate ?? 0); ?>%
                            </div>
                        </div>
                        <div class="stat-icon-bubble bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                    </div>
                    <div class="stat-sub-text d-flex justify-content-between align-items-center">
                        <span>Completed: <strong><?php echo e($completedBookings); ?></strong></span>
                        <span>Cancel Rate: <strong class="text-danger"><?php echo e($cancellationRate ?? 0); ?>%</strong></span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="analytics-tabs-wrap" id="analyticsTabs" role="tablist">
            <button class="analytics-tab-btn active" id="tab-overview-btn" data-bs-toggle="tab" data-bs-target="#pane-overview" type="button" role="tab">
                <i class="fas fa-chart-line text-primary"></i>
                <span>Overview & Trends</span>
            </button>
            <button class="analytics-tab-btn" id="tab-services-btn" data-bs-toggle="tab" data-bs-target="#pane-services" type="button" role="tab">
                <i class="fas fa-spa text-info"></i>
                <span>Services & Catalog</span>
                <span class="badge-pill bg-slate-200 text-slate-700"><?php echo e($topServices->count()); ?></span>
            </button>
            <button class="analytics-tab-btn" id="tab-staff-btn" data-bs-toggle="tab" data-bs-target="#pane-staff" type="button" role="tab">
                <i class="fas fa-users text-purple"></i>
                <span>Staff Performance</span>
                <span class="badge-pill bg-slate-200 text-slate-700"><?php echo e(count($topEmployees)); ?></span>
            </button>
            <button class="analytics-tab-btn" id="tab-customers-btn" data-bs-toggle="tab" data-bs-target="#pane-customers" type="button" role="tab">
                <i class="fas fa-user-friends text-success"></i>
                <span>Clients & Retention</span>
                <span class="badge-pill bg-slate-200 text-slate-700"><?php echo e($topCustomers->count()); ?></span>
            </button>
            <button class="analytics-tab-btn" id="tab-reviews-btn" data-bs-toggle="tab" data-bs-target="#pane-reviews" type="button" role="tab">
                <i class="fas fa-star text-warning"></i>
                <span>Reviews & Feedback</span>
                <span class="badge-pill bg-slate-200 text-slate-700"><?php echo e($totalReviews ?? 0); ?></span>
            </button>
        </div>

        
        <div class="tab-content" id="analyticsTabContent">

            
            <div class="tab-pane fade show active" id="pane-overview" role="tabpanel">
                
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="card p-3 border-0 shadow-sm rounded-4 text-center">
                            <span class="text-muted small fw-semibold text-uppercase">Today</span>
                            <h4 class="fw-bold mb-0 mt-1 text-primary"><?php echo e($todayBookings); ?></h4>
                            <small class="text-muted"><?php echo e(currency_symbol()); ?><?php echo e(number_format($todayRevenue, 2)); ?></small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="card p-3 border-0 shadow-sm rounded-4 text-center">
                            <span class="text-muted small fw-semibold text-uppercase">This Week</span>
                            <h4 class="fw-bold mb-0 mt-1 text-info"><?php echo e($weekBookings ?? '0'); ?></h4>
                            <small class="text-muted">Bookings</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="card p-3 border-0 shadow-sm rounded-4 text-center">
                            <span class="text-muted small fw-semibold text-uppercase">This Month</span>
                            <h4 class="fw-bold mb-0 mt-1 text-success"><?php echo e($monthBookings ?? '0'); ?></h4>
                            <small class="text-muted"><?php echo e(currency_symbol()); ?><?php echo e(number_format($monthRevenue, 2)); ?></small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="card p-3 border-0 shadow-sm rounded-4 text-center">
                            <span class="text-muted small fw-semibold text-uppercase">Upcoming</span>
                            <h4 class="fw-bold mb-0 mt-1 text-purple" style="color:var(--stats-purple);"><?php echo e($upcomingBookings); ?></h4>
                            <small class="text-muted">Confirmed</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="card p-3 border-0 shadow-sm rounded-4 text-center">
                            <span class="text-muted small fw-semibold text-uppercase">Completed</span>
                            <h4 class="fw-bold mb-0 mt-1 text-success"><?php echo e($completedBookings); ?></h4>
                            <small class="text-muted">Finished</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="card p-3 border-0 shadow-sm rounded-4 text-center">
                            <span class="text-muted small fw-semibold text-uppercase">Cancelled</span>
                            <h4 class="fw-bold mb-0 mt-1 text-danger"><?php echo e($cancelledBookings); ?></h4>
                            <small class="text-danger"><?php echo e($cancellationRate); ?>% rate</small>
                        </div>
                    </div>
                </div>

                
                <div class="row g-4 mb-4">
                    <div class="col-xxl-8 col-lg-7">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-chart-line text-primary"></i>
                                    <span>Monthly Booking & Revenue Growth Trend</span>
                                </h5>
                                <span class="badge bg-light text-slate-600 px-3 py-2 rounded-pill fw-medium"><?php echo e($trendBadge ?? 'Last 6 Months'); ?></span>
                            </div>
                            <div class="analytics-panel-body">
                                <div class="chart-box">
                                    <canvas id="monthlyTrendsChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-lg-5">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-chart-pie text-primary"></i>
                                    <span>Status Distribution</span>
                                </h5>
                            </div>
                            <div class="analytics-panel-body">
                                <div class="chart-box">
                                    <canvas id="statusChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="row g-4">
                    <div class="col-12">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-coins text-warning"></i>
                                    <span>Revenue Composition (Service Revenue vs Tips Breakdown)</span>
                                </h5>
                                <div class="d-flex gap-2">
                                    <span class="badge bg-soft-primary text-primary px-2.5 py-1.5 rounded-pill small">
                                        <i class="fas fa-circle me-1" style="font-size:0.5rem;"></i> Direct Booking + POS
                                    </span>
                                </div>
                            </div>
                            <div class="analytics-panel-body">
                                <div class="chart-box" style="height: 280px;">
                                    <canvas id="revenueTrendChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="tab-pane fade" id="pane-services" role="tabpanel">
                <div class="row g-4">
                    <div class="col-xxl-5 col-lg-6">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-chart-pie text-info"></i>
                                    <span>Service Booking Distribution</span>
                                </h5>
                            </div>
                            <div class="analytics-panel-body">
                                <?php if($bookingsByService->isEmpty()): ?>
                                    <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                                        <i class="fas fa-chart-pie fa-3x mb-3 opacity-20"></i>
                                        <p class="mb-0 fw-semibold">No service data available</p>
                                        <small>Complete bookings will appear here</small>
                                    </div>
                                <?php else: ?>
                                    <div class="chart-box" style="height: 320px;">
                                        <canvas id="serviceDistributionChart"></canvas>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-7 col-lg-6">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-spa text-primary"></i>
                                    <span>Top Performing Services</span>
                                </h5>
                                <a href="<?php echo e(route('admin.services.categories.index')); ?>" class="btn btn-sm btn-link text-decoration-none">
                                    Manage Catalog &rarr;
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table custom-stats-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Service Name</th>
                                            <th class="text-center">Bookings</th>
                                            <th>Est. Revenue</th>
                                            <th>Rating</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $topServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold me-2.5" style="width:36px;height:36px;">
                                                            <?php echo e(substr($service->name, 0, 1)); ?>

                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold text-slate-800"><?php echo e($service->name); ?></div>
                                                            <small class="text-muted"><?php echo e($service->category->name ?? 'General Category'); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2.5 py-1 rounded-pill fw-bold">
                                                        <?php echo e($service->booking_count); ?>

                                                    </span>
                                                </td>
                                                <td class="fw-bold text-slate-800">
                                                    <?php echo e(currency_symbol()); ?><?php echo e(number_format($service->price * $service->booking_count, 2)); ?>

                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <i class="fas fa-star text-warning small"></i>
                                                        <span class="fw-semibold text-slate-700"><?php echo e(number_format($service->average_rating ?? 0, 1)); ?></span>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-light rounded-circle shadow-sm view-service-details"
                                                        data-bs-toggle="modal" data-bs-target="#serviceDetailsModal"
                                                        data-service-id="<?php echo e($service->service_id); ?>"
                                                        data-service-name="<?php echo e($service->name); ?>"
                                                        data-service-category="<?php echo e($service->category->name ?? 'General'); ?>"
                                                        data-service-price="<?php echo e($service->price); ?>"
                                                        data-service-bookings="<?php echo e($service->booking_count); ?>"
                                                        data-service-rating="<?php echo e($service->average_rating ?? 0); ?>">
                                                        <i class="fas fa-eye text-slate-600"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">No service booking records found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="tab-pane fade" id="pane-staff" role="tabpanel">
                <div class="row g-4">
                    
                    <?php if(isset($topEmployee) && $topEmployee->name !== 'N/A'): ?>
                    <div class="col-12">
                        <div class="spotlight-card d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-lg bg-warning text-slate-900 rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width:58px;height:58px;font-size:1.5rem;">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <div>
                                    <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill fw-bold text-uppercase mb-1">
                                        Top Performer of the Period
                                    </span>
                                    <h4 class="fw-bold mb-0 text-white"><?php echo e($topEmployee->name); ?></h4>
                                    <div class="text-slate-400 small mt-1">
                                        Completed <strong class="text-warning"><?php echo e($topEmployee->booking_count); ?></strong> successful client appointments.
                                    </div>
                                </div>
                            </div>
                            <div>
                                <a href="<?php echo e(route('admin.staff.index')); ?>" class="btn btn-light rounded-pill px-4 fw-semibold">
                                    <i class="fas fa-users-cog me-1"></i> Staff Directory
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    
                    <div class="col-12">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-user-check text-purple"></i>
                                    <span>Staff Booking & Earnings Leaderboard</span>
                                </h5>
                                <a href="<?php echo e(route('admin.staff.index')); ?>" class="btn btn-sm btn-link text-decoration-none">View All Staff &rarr;</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table custom-stats-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Staff Member</th>
                                            <th class="text-center">Completed Bookings</th>
                                            <th>Booking Volume</th>
                                            <th>Tips Collected</th>
                                            <th>Client Rating</th>
                                            <th class="text-end">Full Profile</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $topEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php echo e($employee->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($employee->name) . '&background=random'); ?>"
                                                            alt="<?php echo e($employee->name); ?>" class="rounded-circle me-2.5 shadow-sm" style="width:36px;height:36px;object-fit:cover;"
                                                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name='+encodeURIComponent('<?php echo e($employee->name[0] ?? 'U'); ?>')+''">
                                                        <div>
                                                            <div class="fw-semibold text-slate-800"><?php echo e($employee->name); ?></div>
                                                            <small class="text-muted"><?php echo e($employee->position ?? 'Stylist / Barber'); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-1.5 rounded-pill fw-bold">
                                                        <?php echo e($employee->booking_count); ?> visits
                                                    </span>
                                                </td>
                                                <td class="fw-bold text-slate-800">
                                                    <?php echo e(currency_symbol()); ?><?php echo e(number_format($employee->booking_amount ?? 0, 2)); ?>

                                                </td>
                                                <td class="text-info fw-semibold">
                                                    <?php echo e(currency_symbol()); ?><?php echo e(number_format($employee->tips ?? 0, 2)); ?>

                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <i class="fas fa-star text-warning small"></i>
                                                        <span class="fw-semibold text-slate-700"><?php echo e(number_format($employee->rating ?? 0, 1)); ?></span>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-light rounded-circle shadow-sm view-employee-details"
                                                        data-bs-toggle="modal" data-bs-target="#employeeDetailsModal"
                                                        data-employee-id="<?php echo e($employee->staff_id); ?>"
                                                        data-employee-name="<?php echo e($employee->name); ?>"
                                                        data-employee-position="<?php echo e($employee->position ?? 'Employee'); ?>"
                                                        data-employee-avatar="<?php echo e($employee->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($employee->name) . '&background=random'); ?>"
                                                        data-employee-bookings="<?php echo e($employee->booking_count); ?>"
                                                        data-employee-earnings="<?php echo e($employee->revenue ?? 0); ?>"
                                                        data-employee-rating="<?php echo e($employee->rating ?? 0); ?>">
                                                        <i class="fas fa-eye text-slate-600"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">No staff booking records found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="tab-pane fade" id="pane-customers" role="tabpanel">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card p-4 border-0 shadow-sm rounded-4 h-100 bg-white d-flex flex-column justify-content-between">
                            <div>
                                <div class="stat-meta-label">Client Retention Velocity</div>
                                <h3 class="fw-bold text-success mb-2"><?php echo e($repeatCustomerRate ?? 0); ?>%</h3>
                                <p class="text-muted small">
                                    Percentage of total clients who have returned for more than 1 appointment.
                                </p>
                            </div>
                            <div class="progress" style="height: 10px; border-radius: 6px;">
                                <div class="progress-bar bg-success rounded-pill" role="progressbar"
                                    style="width: <?php echo e($repeatCustomerRate ?? 0); ?>%"
                                    aria-valuenow="<?php echo e($repeatCustomerRate ?? 0); ?>" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card p-4 border-0 shadow-sm rounded-4 h-100 bg-white">
                            <div class="stat-meta-label">Peak Scheduling Hours</div>
                            <h3 class="fw-bold text-primary mb-2"><?php echo e($peakHours ?? 'N/A'); ?></h3>
                            <p class="text-muted small mb-0">
                                The most requested chair hours based on confirmed database bookings.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card p-4 border-0 shadow-sm rounded-4 h-100 bg-white">
                            <div class="stat-meta-label">Busiest Day of the Week</div>
                            <h3 class="fw-bold text-warning mb-2"><?php echo e($busiestDay ?? 'N/A'); ?></h3>
                            <p class="text-muted small mb-0">
                                Highest traffic volume day across your salon calendar.
                            </p>
                        </div>
                    </div>

                    
                    <div class="col-12">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-crown text-warning"></i>
                                    <span>Top VIP Clients by Spend & Frequency</span>
                                </h5>
                                <a href="<?php echo e(route('admin.customers.index')); ?>" class="btn btn-sm btn-link text-decoration-none">
                                    View Full Client Directory &rarr;
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table custom-stats-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Client</th>
                                            <th class="text-center">Total Bookings</th>
                                            <th>Service Spend</th>
                                            <th>Tips Given</th>
                                            <th>Total Spend</th>
                                            <th class="text-end">Quick Profile</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $topCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm rounded-circle bg-info bg-opacity-10 text-info fw-bold d-flex align-items-center justify-content-center me-2.5" style="width:36px;height:36px;">
                                                            <?php echo e(substr($customer->customer->full_name ?? 'C', 0, 1)); ?>

                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold text-slate-800"><?php echo e($customer->customer->full_name ?? 'Unknown Customer'); ?></div>
                                                            <small class="text-muted"><?php echo e($customer->customer->display_phone ?? 'No Phone'); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info bg-opacity-10 text-info px-2.5 py-1 rounded-pill fw-bold">
                                                        <?php echo e($customer->booking_count); ?> visits
                                                    </span>
                                                </td>
                                                <td class="fw-semibold text-slate-800">
                                                    <?php echo e(currency_symbol()); ?><?php echo e(number_format($customer->total_booking_amount, 2)); ?>

                                                </td>
                                                <td class="text-success fw-medium">
                                                    <?php echo e(currency_symbol()); ?><?php echo e(number_format($customer->total_tips, 2)); ?>

                                                </td>
                                                <td class="fw-bold text-primary">
                                                    <?php echo e(currency_symbol()); ?><?php echo e(number_format($customer->total_spent, 2)); ?>

                                                </td>
                                                <td class="text-end">
                                                    <button type="button" onclick="viewCustomer(<?php echo e($customer->customer_id); ?>)"
                                                        class="btn btn-sm btn-light rounded-circle shadow-sm" title="Quick View">
                                                        <i class="fas fa-eye text-slate-600"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">No client records found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="tab-pane fade" id="pane-reviews" role="tabpanel">
                <div class="row g-4">
                    
                    <div class="col-xxl-4 col-lg-5">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-heart text-danger"></i>
                                    <span>Experience & Health Radar</span>
                                </h5>
                            </div>
                            <div class="analytics-panel-body">
                                <div class="mb-4 text-center p-3 bg-light rounded-4">
                                    <div class="display-5 fw-bold text-warning mb-1">
                                        <?php echo e($customerSatisfaction ?? 0); ?>

                                    </div>
                                    <div class="d-flex justify-content-center gap-1 mb-2">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star text-warning"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <small class="text-muted fw-semibold">
                                        Overall Client Satisfaction Score (out of 5.0)
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1.5 small fw-semibold">
                                        <span class="text-muted">Booking Completion Rate</span>
                                        <span class="text-success"><?php echo e($bookingCompletionRate ?? 0); ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success rounded-pill" style="width: <?php echo e($bookingCompletionRate ?? 0); ?>%"></div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1.5 small fw-semibold">
                                        <span class="text-muted">Positive Reviews (&ge;4 Stars)</span>
                                        <span class="text-info"><?php echo e($positiveReviews ?? 0); ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-info rounded-pill" style="width: <?php echo e($positiveReviews ?? 0); ?>%"></div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1.5 small fw-semibold">
                                        <span class="text-muted">Repeat Customer Rate</span>
                                        <span class="text-warning"><?php echo e($repeatCustomerRate ?? 0); ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-warning rounded-pill" style="width: <?php echo e($repeatCustomerRate ?? 0); ?>%"></div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1.5 small fw-semibold">
                                        <span class="text-muted">Cancellation Loss Rate</span>
                                        <span class="text-danger"><?php echo e($cancellationRate ?? 0); ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-danger rounded-pill" style="width: <?php echo e($cancellationRate ?? 0); ?>%"></div>
                                    </div>
                                </div>

                                <div class="p-3 border rounded-3 bg-white mt-4">
                                    <div class="small text-muted mb-1 fw-bold text-uppercase">Total Verified Feedback</div>
                                    <div class="h5 fw-bold mb-0 text-slate-800"><?php echo e($totalReviews ?? 0); ?> Reviews Recorded</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-xxl-8 col-lg-7">
                        <div class="analytics-panel">
                            <div class="analytics-panel-header">
                                <h5 class="analytics-panel-title">
                                    <i class="fas fa-comments text-primary"></i>
                                    <span>Recent Client Reviews</span>
                                </h5>
                                <span class="badge bg-light text-muted px-2.5 py-1">Last 5 Feedbacks</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table custom-stats-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Client</th>
                                            <th>Service</th>
                                            <th>Rating</th>
                                            <th>Feedback Comment</th>
                                            <th>When</th>
                                            <th class="text-end">Inspect</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = ($recentReviews ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-xs rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-2" style="width:30px;height:30px;font-size:0.75rem;">
                                                            <?php echo e(substr($review->customer_name, 0, 1)); ?>

                                                        </div>
                                                        <span class="fw-semibold text-slate-800"><?php echo e($review->customer_name); ?></span>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-light text-slate-700"><?php echo e($review->service_name); ?></span></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-1 text-warning small">
                                                        <?php
                                                            $rating = $review->rating ?? 0;
                                                            $flooredRating = floor($rating);
                                                            $hasHalfStar = ($rating - $flooredRating) >= 0.5;
                                                        ?>
                                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                                            <?php if($i <= $flooredRating): ?>
                                                                <i class="fas fa-star"></i>
                                                            <?php elseif($i == $flooredRating + 1 && $hasHalfStar): ?>
                                                                <i class="fas fa-star-half-alt"></i>
                                                            <?php else: ?>
                                                                <i class="far fa-star text-slate-300"></i>
                                                            <?php endif; ?>
                                                        <?php endfor; ?>
                                                        <span class="ms-1 fw-bold text-slate-700">(<?php echo e(number_format($rating, 1)); ?>)</span>
                                                    </div>
                                                </td>
                                                <td class="text-truncate" style="max-width: 180px;" title="<?php echo e($review->comment ?? ''); ?>">
                                                    <?php echo e(Str::limit($review->comment ?? 'No written comment', 35)); ?>

                                                </td>
                                                <td class="small text-muted"><?php echo e($review->created_at->diffForHumans()); ?></td>
                                                <td class="text-end">
                                                    <button class="btn btn-sm btn-light rounded-circle shadow-sm view-review" data-review-id="<?php echo e($review->id); ?>">
                                                        <i class="fas fa-eye text-slate-600"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">No customer reviews registered yet.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>



<!-- Review Details Modal -->
<div class="modal fade" id="reviewDetailsModal" tabindex="-1" aria-labelledby="reviewDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white border-0 py-3.5 px-4" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle p-2 me-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-star text-warning fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white" id="reviewDetailsModalLabel">Review Details</h5>
                        <small style="opacity: 0.85;">Customer Rating & Commentary</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <label class="text-muted small mb-1 fw-semibold text-uppercase">Customer</label>
                            <h6 class="mb-0 fw-bold text-slate-800" id="reviewCustomerName"></h6>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <label class="text-muted small mb-1 fw-semibold text-uppercase">Service Booked</label>
                            <h6 class="mb-0 fw-bold text-slate-800" id="reviewServiceName"></h6>
                        </div>
                    </div>
                </div>

                <div class="p-3 border rounded-3 text-center mb-3 bg-white">
                    <label class="text-muted small d-block mb-1 fw-semibold text-uppercase">Customer Rating</label>
                    <div id="reviewRatingStars" class="d-flex align-items-center justify-content-center mb-1 fs-4 text-warning"></div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small mb-1 fw-semibold text-uppercase">Feedback Statement</label>
                    <div class="p-3 bg-light rounded-3">
                        <p id="reviewComment" class="mb-0 text-dark" style="line-height: 1.7; font-size: 0.92rem;"></p>
                    </div>
                </div>

                <div class="d-flex align-items-center text-muted small">
                    <i class="fas fa-clock me-1.5"></i>
                    <span id="reviewDate"></span>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-2 px-4">
                <button type="button" class="btn btn-secondary btn-sm px-3 rounded-pill" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Employee Details Modal -->
<div class="modal fade" id="employeeDetailsModal" tabindex="-1" aria-labelledby="employeeDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom py-3 px-4 bg-light">
                <h5 class="modal-title fw-bold text-slate-800 mb-0" id="employeeDetailsModalLabel">Staff Performance Card</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row align-items-center mb-4">
                    <div class="col-md-4 text-center border-end">
                        <img id="employeeAvatar" src="https://ui-avatars.com/api/?name=Employee&background=random"
                            class="rounded-circle shadow-sm mb-2" style="width:84px;height:84px;object-fit:cover;" alt="Avatar">
                        <h5 id="employeeName" class="fw-bold mb-0 text-slate-800"></h5>
                        <p id="employeePosition" class="text-muted small mb-1"></p>
                        <div id="employeeRating" class="d-flex justify-content-center gap-1 text-warning small"></div>
                    </div>
                    <div class="col-md-8 ps-md-4">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 text-center">
                                    <span class="text-muted small text-uppercase fw-semibold">Completed Bookings</span>
                                    <h4 id="completedBookings" class="fw-bold mb-0 mt-1 text-slate-900">0</h4>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 text-center">
                                    <span class="text-muted small text-uppercase fw-semibold">Total Tips (Earnings)</span>
                                    <h4 id="totalEarnings" class="fw-bold mb-0 mt-1 text-success"><?php echo e(currency_symbol()); ?>0.00</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-slate-800 mb-2">Recent Bookings Served</h6>
                <div class="table-responsive border rounded-3">
                    <table class="table table-sm table-hover mb-0" style="font-size:0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Tip</th>
                                <th>Rating</th>
                            </tr>
                        </thead>
                        <tbody id="recentBookings">
                            <tr>
                                <td colspan="7" class="text-center py-3">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                    <span class="ms-2">Loading recent bookings...</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-2 px-4">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Close</button>
                <a href="#" id="viewAllBookings" class="btn btn-primary btn-sm rounded-pill">
                    <i class="fas fa-calendar-alt me-1"></i>View All Bookings
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Service Details Modal -->
<div class="modal fade" id="serviceDetailsModal" tabindex="-1" aria-labelledby="serviceDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0 pt-3 px-3 text-end">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-1 text-center">
                <div class="avatar-lg mx-auto mb-3 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 72px; height: 72px; font-size:1.8rem;">
                    <i class="fas fa-spa"></i>
                </div>
                <h4 id="serviceName" class="fw-bold mb-1 text-slate-900"></h4>
                <span id="serviceCategory" class="badge bg-light text-slate-700 px-3 py-1.5 rounded-pill mb-2 fw-medium"></span>
                <div id="serviceRating" class="d-flex justify-content-center gap-1 text-warning mb-3"></div>

                <div class="row g-2 text-start">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted small text-uppercase fw-semibold d-block">Bookings</span>
                            <h4 id="serviceBookings" class="fw-bold mb-0 text-slate-900">0</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted small text-uppercase fw-semibold d-block">Price</span>
                            <h4 id="servicePrice" class="fw-bold mb-0 text-primary"><?php echo e(currency_symbol()); ?>0.00</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted small text-uppercase fw-semibold d-block">Revenue</span>
                            <h4 id="serviceRevenue" class="fw-bold mb-0 text-success"><?php echo e(currency_symbol()); ?>0.00</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted small text-uppercase fw-semibold d-block">Avg Score</span>
                            <div id="serviceAvgRating" class="fw-bold text-slate-800 mt-1"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('components'); ?>
    <?php if (isset($component)) { $__componentOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modals.view-customer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modals.view-customer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1)): ?>
<?php $attributes = $__attributesOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1; ?>
<?php unset($__attributesOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1)): ?>
<?php $component = $__componentOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1; ?>
<?php unset($__componentOriginalfb3baf888dedf2e6e0b6af1f18b4c4a1); ?>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const currencySymbol = '<?php echo e(currency_symbol()); ?>';

        // Keep chart instances globally so we can trigger resize on tab switch
        let chartMonthlyTrends = null;
        let chartStatus = null;
        let chartRevenue = null;
        let chartService = null;

        document.addEventListener('DOMContentLoaded', function () {
            // ── 1. Monthly Trends Chart ──
            const monthlyCtx = document.getElementById('monthlyTrendsChart');
            if (monthlyCtx) {
                const monthlyLabels = <?php echo json_encode($monthlyLabels ?? [], 15, 512) ?>;
                const monthlyBookings = <?php echo json_encode($monthlyData ?? [], 15, 512) ?>;
                const monthlyRevenue = <?php echo json_encode($monthlyRevenue ?? [], 15, 512) ?>;

                chartMonthlyTrends = new Chart(monthlyCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: monthlyLabels,
                        datasets: [
                            {
                                label: 'Bookings',
                                data: monthlyBookings,
                                backgroundColor: 'rgba(79, 70, 229, 0.10)',
                                borderColor: '#4f46e5',
                                borderWidth: 2.5,
                                tension: 0.35,
                                fill: true,
                                pointRadius: 5,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#4f46e5',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                yAxisID: 'y',
                            },
                            {
                                label: 'Revenue (' + currencySymbol + ')',
                                data: monthlyRevenue,
                                backgroundColor: 'rgba(16, 185, 129, 0.05)',
                                borderColor: '#10b981',
                                borderWidth: 2.5,
                                tension: 0.35,
                                fill: false,
                                pointRadius: 5,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#10b981',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                yAxisID: 'y1',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top', labels: { boxWidth: 12, font: { weight: '600' } } },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function (context) {
                                        return context.datasetIndex === 1
                                            ? context.dataset.label + ': ' + currencySymbol + Number(context.raw).toLocaleString()
                                            : context.dataset.label + ': ' + Number(context.raw).toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(226, 232, 240, 0.6)' },
                                title: { display: true, text: 'Bookings Volume' },
                                ticks: { precision: 0 }
                            },
                            y1: {
                                beginAtZero: true,
                                position: 'right',
                                grid: { drawOnChartArea: false },
                                title: { display: true, text: 'Gross Revenue' },
                                ticks: {
                                    callback: function (value) { return currencySymbol + Number(value).toLocaleString(); }
                                }
                            }
                        }
                    }
                });
            }

            // ── 2. Status Distribution Doughnut Chart ──
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                chartStatus = new Chart(statusCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: <?php echo json_encode($bookingsByStatus->keys()->map(fn($status) => ucfirst(str_replace('_', ' ', $status)))->toArray()) ?>,
                        datasets: [{
                            data: <?php echo json_encode($bookingsByStatus->values()->toArray(), 15, 512) ?>,
                            backgroundColor: ['#4f46e5', '#10b981', '#06b6d4', '#f59e0b', '#ef4444', '#94a3b8'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { position: 'right', labels: { boxWidth: 10, font: { size: 11 } } },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? Math.round((context.raw / total) * 100) : 0;
                                        return `${context.label}: ${context.raw} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // ── 3. Revenue Trend Stacked Bar Chart ──
            const revenueCtx = document.getElementById('revenueTrendChart');
            if (revenueCtx) {
                chartRevenue = new Chart(revenueCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($monthlyLabels ?? [], 15, 512) ?>,
                        datasets: [
                            {
                                label: 'Booking Revenue',
                                data: <?php echo json_encode($monthlyBookingAmount ?? [], 15, 512) ?>,
                                backgroundColor: '#4f46e5',
                                borderRadius: 6
                            },
                            {
                                label: 'Tips',
                                data: <?php echo json_encode($monthlyTips ?? [], 15, 512) ?>,
                                backgroundColor: '#10b981',
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top', labels: { boxWidth: 12 } },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function (ctx) {
                                        return ctx.dataset.label + ': ' + currencySymbol + Number(ctx.raw).toLocaleString();
                                    },
                                    footer: function (items) {
                                        let sum = items.reduce((acc, it) => acc + (it.raw || 0), 0);
                                        return 'Total Combined: ' + currencySymbol + sum.toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            x: { stacked: true, grid: { display: false } },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                grid: { color: 'rgba(226, 232, 240, 0.6)' },
                                ticks: {
                                    callback: function (val) { return currencySymbol + Number(val).toLocaleString(); }
                                }
                            }
                        }
                    }
                });
            }

            // ── 4. Service Distribution Doughnut Chart ──
            const serviceCtx = document.getElementById('serviceDistributionChart');
            if (serviceCtx) {
                const rawServiceData = <?php echo json_encode($bookingsByService ?? [], 15, 512) ?>;
                const serviceData = Array.isArray(rawServiceData) ? rawServiceData : Object.values(rawServiceData || {});
                const serviceLabels = serviceData.map(item => item.name || (item.service ? item.service.name : `Service #${item.service_id}`));
                const serviceCounts = serviceData.map(item => item.booking_count || item.count || 0);

                chartService = new Chart(serviceCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: serviceLabels,
                        datasets: [{
                            data: serviceCounts,
                            backgroundColor: ['#4f46e5', '#06b6d4', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } },
                            tooltip: {
                                callbacks: {
                                    label: function (ctx) {
                                        const tot = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                        const p = tot > 0 ? Math.round((ctx.raw / tot) * 100) : 0;
                                        return `${ctx.label}: ${ctx.raw} (${p}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // ── 5. Tab Change Listener (Auto-resize Chart.js canvas) ──
            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn => {
                btn.addEventListener('shown.bs.tab', function () {
                    setTimeout(() => {
                        window.dispatchEvent(new Event('resize'));
                        if (chartMonthlyTrends) { chartMonthlyTrends.resize(); chartMonthlyTrends.update(); }
                        if (chartStatus) { chartStatus.resize(); chartStatus.update(); }
                        if (chartRevenue) { chartRevenue.resize(); chartRevenue.update(); }
                        if (chartService) { chartService.resize(); chartService.update(); }
                    }, 60);
                });
            });

            // ── 6. Helper to render star rating HTML ──
            function renderStarRating(rating) {
                const r = parseFloat(rating) || 0;
                const full = Math.floor(r);
                const half = (r % 1) >= 0.5;
                let html = '';
                for (let i = 1; i <= 5; i++) {
                    if (i <= full) {
                        html += '<i class="fas fa-star text-warning"></i>';
                    } else if (i === full + 1 && half) {
                        html += '<i class="fas fa-star-half-alt text-warning"></i>';
                    } else {
                        html += '<i class="far fa-star text-slate-300"></i>';
                    }
                }
                html += `<span class="ms-1.5 fw-semibold text-slate-700">(${r.toFixed(1)})</span>`;
                return html;
            }

            // ── 7. Service Modal Handler ──
            document.querySelectorAll('.view-service-details').forEach(button => {
                button.addEventListener('click', function () {
                    const name = this.getAttribute('data-service-name') || '';
                    const cat = this.getAttribute('data-service-category') || 'General';
                    const price = parseFloat(this.getAttribute('data-service-price')) || 0;
                    const bookings = parseInt(this.getAttribute('data-service-bookings')) || 0;
                    const rating = parseFloat(this.getAttribute('data-service-rating')) || 0;

                    document.getElementById('serviceName').textContent = name;
                    document.getElementById('serviceCategory').textContent = cat;
                    document.getElementById('serviceBookings').textContent = bookings;
                    document.getElementById('servicePrice').textContent = currencySymbol + price.toFixed(2);
                    document.getElementById('serviceRevenue').textContent = currencySymbol + (price * bookings).toFixed(2);
                    document.getElementById('serviceRating').innerHTML = renderStarRating(rating);
                    document.getElementById('serviceAvgRating').innerHTML = renderStarRating(rating);
                });
            });

            // ── 8. Employee Modal Handler & Bookings Loader ──
            let employeeModalInstance = null;
            document.querySelectorAll('.view-employee-details').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.getAttribute('data-employee-id');
                    const name = this.getAttribute('data-employee-name') || 'Employee';
                    const pos = this.getAttribute('data-employee-position') || 'Stylist';
                    const avatar = this.getAttribute('data-employee-avatar');
                    const bookings = this.getAttribute('data-employee-bookings') || '0';
                    const earnings = parseFloat(this.getAttribute('data-employee-earnings')) || 0;
                    const rating = parseFloat(this.getAttribute('data-employee-rating')) || 0;

                    document.getElementById('employeeName').textContent = name;
                    document.getElementById('employeePosition').textContent = pos;
                    document.getElementById('completedBookings').textContent = bookings;
                    document.getElementById('totalEarnings').textContent = currencySymbol + earnings.toFixed(2);
                    document.getElementById('employeeRating').innerHTML = renderStarRating(rating);

                    const avatarEl = document.getElementById('employeeAvatar');
                    if (avatarEl) {
                        avatarEl.src = avatar;
                        avatarEl.onerror = function () {
                            this.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=random`;
                        };
                    }

                    // Update View All Bookings link
                    const pathParts = window.location.pathname.split('/').filter(s => s);
                    const salonSlug = pathParts[0] || 'default';
                    const viewAllBtn = document.getElementById('viewAllBookings');
                    if (viewAllBtn) {
                        viewAllBtn.href = `/${salonSlug}/admin/staff/${id}`;
                    }

                    // Fetch staff recent bookings
                    const tbody = document.getElementById('recentBookings');
                    if (tbody) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div><span class="ms-2">Loading bookings...</span></td></tr>';

                        fetch(`/${salonSlug}/admin/bookings/employee/${id}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(list => {
                            if (!Array.isArray(list) || list.length === 0) {
                                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-3 text-muted">No recent bookings recorded for this staff member.</td></tr>';
                                return;
                            }
                            tbody.innerHTML = list.map((b, idx) => `
                                <tr>
                                    <td>${idx + 1}</td>
                                    <td>${b.date || 'N/A'}</td>
                                    <td>${b.service || 'N/A'}</td>
                                    <td><span class="badge bg-success bg-opacity-10 text-success">${b.status || 'completed'}</span></td>
                                    <td class="fw-semibold">${b.amount ? currencySymbol + Number(b.amount).toFixed(2) : '—'}</td>
                                    <td class="text-info">${b.tip_amount ? currencySymbol + Number(b.tip_amount).toFixed(2) : '—'}</td>
                                    <td>${renderStarRating(b.rating || 0)}</td>
                                </tr>
                            `).join('');
                        })
                        .catch(() => {
                            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-3 text-muted">No recent bookings found.</td></tr>';
                        });
                    }

                    if (!employeeModalInstance) {
                        employeeModalInstance = new bootstrap.Modal(document.getElementById('employeeDetailsModal'));
                    }
                    employeeModalInstance.show();
                });
            });

            // ── 9. Review Modal Handler ──
            document.querySelectorAll('.view-review').forEach(button => {
                button.addEventListener('click', function () {
                    const row = this.closest('tr');
                    const customerName = row.querySelector('td:nth-child(1)').innerText.trim();
                    const serviceName = row.querySelector('td:nth-child(2)').innerText.trim();
                    const ratingMatch = row.querySelector('td:nth-child(3)').innerText.match(/\((\d+(\.\d+)?)\)/);
                    const ratingVal = ratingMatch ? parseFloat(ratingMatch[1]) : 5.0;
                    const comment = row.querySelector('td:nth-child(4)').getAttribute('title') || row.querySelector('td:nth-child(4)').innerText.trim();
                    const date = row.querySelector('td:nth-child(5)').innerText.trim();

                    document.getElementById('reviewCustomerName').textContent = customerName;
                    document.getElementById('reviewServiceName').textContent = serviceName;
                    document.getElementById('reviewComment').textContent = comment;
                    document.getElementById('reviewDate').textContent = date;
                    document.getElementById('reviewRatingStars').innerHTML = renderStarRating(ratingVal);

                    const reviewModal = new bootstrap.Modal(document.getElementById('reviewDetailsModal'));
                    reviewModal.show();
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views\admin\bookings\stats.blade.php ENDPATH**/ ?>