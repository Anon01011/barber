<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-5">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2 bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.super.dashboard')); ?>"
                                class="text-muted text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.salons.index')); ?>"
                                class="text-muted text-decoration-none">Salons</a></li>
                        <li class="breadcrumb-item active text-primary" aria-current="page">Details</li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white rounded-circle shadow-sm border p-1" style="width: 50px; height: 50px;">
                        <img src="<?php echo e($salon->logo_url); ?>" alt="<?php echo e($salon->name); ?>" class="w-100 h-100 rounded-circle object-fit-cover">
                    </div>
                    <div>
                        <h1 class="h3 mb-0 text-gray-800 fw-bold d-flex align-items-center gap-3">
                            <?php echo e($salon->name); ?>

                        </h1>
                    </div>
                    <?php if($salon->isOnTrial()): ?>
                        <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3">On
                            Trial</span>
                    <?php elseif($salon->activeSubscription): ?>
                        <span
                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Active</span>
                    <?php else: ?>
                        <span
                            class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Inactive</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <?php if((!$salon->is_active || ($salon->activeSubscription && $salon->activeSubscription->status === 'pending'))): ?>
                    <form action="<?php echo e(route('admin.salons.approve', $salon)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-success text-white shadow-sm fw-medium px-4"
                            onclick="return confirm('Are you sure you want to approve this salon?')">
                            <i class="fas fa-check me-2"></i> Approve Salon
                        </button>
                    </form>
                <?php endif; ?>
                <a href="<?php echo e(route('admin.salons.edit', $salon)); ?>"
                    class="btn btn-white bg-white border shadow-sm text-dark fw-medium">
                    <i class="fas fa-edit me-2"></i> Edit Details
                </a>
                <a href="<?php echo e(route('admin.salons.index')); ?>"
                    class="btn btn-white bg-white border shadow-sm text-dark fw-medium">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
            </div>
        </div>

        <!-- Quick Stats Row -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle bg-primary-subtle p-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-dollar-sign text-primary fa-lg"></i>
                            </div>
                            <span class="badge bg-success-subtle text-success rounded-pill">+12%</span>
                        </div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-1">Total Revenue</h6>
                        <h3 class="fw-bold text-dark mb-0">
                            <?php echo e(app(\App\Services\SettingsService::class)->get('currency_symbol', '$', $salon->id)); ?><?php echo e(number_format($stats['total_revenue'], 2)); ?>

                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle bg-success-subtle p-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-calendar-check text-success fa-lg"></i>
                            </div>
                            <span class="badge bg-success-subtle text-success rounded-pill">+5%</span>
                        </div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-1">Total Bookings</h6>
                        <h3 class="fw-bold text-dark mb-0"><?php echo e(number_format($stats['total_bookings'])); ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle bg-info-subtle p-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-users text-info fa-lg"></i>
                            </div>
                            <span class="badge bg-success-subtle text-success rounded-pill">+8%</span>
                        </div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-1">Total Customers</h6>
                        <h3 class="fw-bold text-dark mb-0"><?php echo e(number_format($stats['total_customers'])); ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle bg-warning-subtle p-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-store text-warning fa-lg"></i>
                            </div>
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill">Fixed</span>
                        </div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-1">Active Branches</h6>
                        <h3 class="fw-bold text-dark mb-0"><?php echo e($stats['total_branches']); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <ul class="nav nav-pills card-header-pills gap-2" id="salonTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-medium px-4" id="overview-tab" data-bs-toggle="tab"
                            data-bs-target="#overview" type="button" role="tab">
                            <i class="fas fa-home me-2"></i>Overview
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-medium px-4" id="subscription-tab" data-bs-toggle="tab"
                            data-bs-target="#subscription" type="button" role="tab">
                            <i class="fas fa-credit-card me-2"></i>Subscription
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-medium px-4" id="users-tab" data-bs-toggle="tab" data-bs-target="#users"
                            type="button" role="tab">
                            <i class="fas fa-users me-2"></i>Staff & Users
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-medium px-4" id="branches-tab" data-bs-toggle="tab"
                            data-bs-target="#branches" type="button" role="tab">
                            <i class="fas fa-code-branch me-2"></i>Branches
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-medium px-4" id="payments-tab" data-bs-toggle="tab"
                            data-bs-target="#payments" type="button" role="tab">
                            <i class="fas fa-history me-2"></i>Payments
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-medium px-4" id="settings-tab" data-bs-toggle="tab"
                            data-bs-target="#settings" type="button" role="tab">
                            <i class="fas fa-cog me-2"></i>Settings
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-4">
                <div class="tab-content" id="salonTabContent">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="row g-4">
                            <!-- Left Column: Details -->
                            <div class="col-lg-8">
                                <div class="row g-4">
                                    <div class="col-12">
                                        <div class="card border bg-light h-100">
                                            <div class="card-body">
                                                <h6 class="text-uppercase text-muted fw-bold mb-3 small">Salon Information
                                                </h6>
                                                <div class="row g-3">
                                                    <div class="col-sm-6">
                                                        <label class="text-muted small">Salon Name</label>
                                                        <p class="fw-bold text-dark mb-0"><?php echo e($salon->name); ?></p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="text-muted small">Business Type</label>
                                                        <p class="fw-bold text-dark mb-0"><?php echo e(ucfirst($salon->business_type ?? 'salon')); ?></p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="text-muted small">Slug / URL</label>
                                                        <p class="mb-0"><code><?php echo e($salon->slug); ?></code></p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="text-muted small">Email Address</label>
                                                        <p class="mb-0"><a href="mailto:<?php echo e($salon->email); ?>"
                                                                class="text-decoration-none"><?php echo e($salon->email); ?></a></p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="text-muted small">Phone Number</label>
                                                        <p class="fw-bold text-dark mb-0"><?php echo e($salon->phone ?? 'N/A'); ?></p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="text-muted small">Website</label>
                                                        <p class="mb-0">
                                                            <?php if($salon->website && safe_http_url($salon->website)): ?>
                                                                <a href="<?php echo e(safe_http_url($salon->website)); ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none"><?php echo e($salon->website); ?></a>
                                                            <?php else: ?>
                                                                <span class="text-muted"><?php echo e($salon->website ?: 'N/A'); ?></span>
                                                            <?php endif; ?>
                                                        </p>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="text-muted small">Registered On</label>
                                                        <p class="fw-bold text-dark mb-0">
                                                            <?php echo e($salon->created_at->format('M d, Y')); ?> <span
                                                                class="text-muted fw-normal small">(<?php echo e($salon->created_at->diffForHumans()); ?>)</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="text-muted small">Address</label>
                                                        <p class="fw-bold text-dark mb-0"><?php echo e($salon->address ?? 'N/A'); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="card border bg-light h-100">
                                            <div class="card-body">
                                                <h6 class="text-uppercase text-muted fw-bold mb-3 small">Subscription Status</h6>
                                                <?php
                                                    $overviewTrialEnd = $salon->effectiveTrialEndsAt();
                                                    $overviewActiveSub = $salon->activeSubscription;
                                                ?>
                                                <?php if($overviewActiveSub): ?>
                                                    <div class="d-flex align-items-center <?php echo e($salon->isOnTrial() ? 'mb-3 pb-3 border-bottom' : ''); ?>">
                                                        <div class="bg-success-subtle text-success rounded-circle p-2 me-3">
                                                            <i class="fas fa-gem fa-lg"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <h6 class="fw-bold text-dark mb-0"><?php echo e($overviewActiveSub->plan->name ?? 'Plan'); ?> Plan</h6>
                                                                <?php
                                                                    $subDaysLeft = $overviewActiveSub->daysUntilExpiration();
                                                                ?>
                                                                <?php if($subDaysLeft !== null && $subDaysLeft <= 7): ?>
                                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill"><?php echo e($subDaysLeft === 0 ? 'Expires Today' : 'Expiring Soon'); ?></span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Active</span>
                                                                <?php endif; ?>
                                                            </div>
                                                            <p class="small text-muted mb-0">
                                                                <?php if($overviewActiveSub->ends_at): ?>
                                                                    Ends on <strong><?php echo e($overviewActiveSub->ends_at->format('M d, Y')); ?></strong>
                                                                    (<?php echo e($subDaysLeft > 0 ? $subDaysLeft . ' days remaining' : ($subDaysLeft === 0 ? 'Expires today' : 'Expired')); ?>)
                                                                <?php else: ?>
                                                                    Never Expires
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if($salon->isOnTrial() && $overviewTrialEnd): ?>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-info-subtle text-info rounded-circle p-2 me-3">
                                                            <i class="fas fa-clock fa-lg"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <h6 class="fw-bold text-dark mb-0">Trial Period</h6>
                                                                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill">On Trial</span>
                                                            </div>
                                                            <div class="progress" style="height: 6px;">
                                                                <?php
                                                                    $totalTrialDays = max(1, (int) $salon->created_at->copy()->startOfDay()->diffInDays($overviewTrialEnd->copy()->startOfDay()));
                                                                    $daysLeft = (int) ($salon->trialDaysLeft() ?? 0);
                                                                    $percent = min(100, max(0, (1 - ($daysLeft / $totalTrialDays)) * 100));
                                                                ?>
                                                                <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo e($percent); ?>%"></div>
                                                            </div>
                                                            <p class="small text-muted mt-2 mb-0">
                                                                <strong><?php echo e($daysLeft); ?> <?php echo e($daysLeft === 1 ? 'day' : 'days'); ?> remaining</strong>. Ends on <?php echo e($overviewTrialEnd->format('M d, Y')); ?>

                                                            </p>
                                                        </div>
                                                    </div>
                                                <?php elseif(!$overviewActiveSub): ?>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-danger-subtle text-danger rounded-circle p-2 me-3">
                                                            <i class="fas fa-times-circle fa-lg"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="fw-bold text-dark mb-1">No Active Subscription</h6>
                                                            <p class="small text-muted mb-0">Updates and features are disabled.</p>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="card border bg-light h-100">
                                            <div class="card-body">
                                                <h6 class="text-uppercase text-muted fw-bold mb-3 small">Owner Details</h6>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($salon->owner->name ?? 'N/A')); ?>&background=random&size=128"
                                                        class="rounded-circle shadow-sm me-3"
                                                        style="width: 64px; height: 64px;">
                                                    <div>
                                                        <h5 class="fw-bold text-dark mb-1">
                                                            <?php echo e($salon->owner->name ?? 'N/A'); ?>

                                                        </h5>
                                                        <div class="text-muted small mb-1">
                                                            <i class="fas fa-envelope me-1"></i>
                                                            <?php echo e($salon->owner->email ?? 'N/A'); ?>

                                                        </div>
                                                        <?php if($salon->owner && $salon->owner->phone): ?>
                                                            <div class="text-muted small">
                                                                <i class="fas fa-phone me-1"></i> <?php echo e($salon->owner->phone); ?>

                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="ms-auto text-end">
                                                        <div class="text-muted small">Last Login</div>
                                                        <div class="fw-bold text-dark">
                                                            <?php echo e($salon->last_login_at ? $salon->last_login_at->format('M d, Y H:i') : 'Never'); ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Performance & Actions -->
                            <div class="col-lg-4">
                                <div class="card border h-100">
                                    <div class="card-body">
                                        <h6 class="text-uppercase text-muted fw-bold mb-4 small">Performance (This Month)
                                        </h6>

                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-end mb-2">
                                                <div>
                                                    <span class="text-dark fw-medium d-block">Revenue</span>
                                                    <small class="text-muted"><?php echo e($stats['monthly_revenue'] > 0 && $stats['total_revenue'] > 0 ? round(($stats['monthly_revenue'] / $stats['total_revenue']) * 100, 1) . '% of total' : 'New'); ?></small>
                                                </div>
                                                <span class="fw-bold text-success h5 mb-0">
                                                    <?php echo e(app(\App\Services\SettingsService::class)->get('currency_symbol', '$', $salon->id)); ?>

                                                    <?php echo e(number_format($stats['monthly_revenue'], 2)); ?>

                                                </span>
                                            </div>
                                            <?php
                                                $revPercent = $stats['total_revenue'] > 0 ? ($stats['monthly_revenue'] / $stats['total_revenue']) * 100 : 0;
                                                $revPercent = min(100, max(5, $revPercent)); // Min 5% for visibility, max 100%
                                            ?>
                                            <div class="progress bg-success-subtle" style="height: 8px;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    style="width: <?php echo e($revPercent); ?>%; border-radius: 6px;" aria-valuenow="<?php echo e($revPercent); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-end mb-2">
                                                <div>
                                                    <span class="text-dark fw-medium d-block">Bookings</span>
                                                    <?php
                                                        $bookingLimit = $salon->getBookingLimit();
                                                        $isUnlimited = $bookingLimit === null || $bookingLimit === -1;
                                                        $bookingPercent = 0;
                                                        if (!$isUnlimited && $bookingLimit > 0) {
                                                            $bookingPercent = ($stats['monthly_bookings'] / $bookingLimit) * 100;
                                                            $limitText = $stats['monthly_bookings'] . ' / ' . $bookingLimit;
                                                        } else {
                                                             $bookingPercent = $stats['total_bookings'] > 0 ? ($stats['monthly_bookings'] / $stats['total_bookings']) * 100 : 0;
                                                             $limitText = $isUnlimited ? 'Unlimited' : 'No Limit';
                                                        }
                                                        $barPercent = min(100, max(5, $bookingPercent));
                                                    ?>
                                                    <small class="text-muted"><?php echo e($isUnlimited ? 'Contribution: ' . round($bookingPercent, 1) . '%' : 'Usage: ' . round($bookingPercent, 1) . '%'); ?></small>
                                                </div>
                                                <span class="fw-bold text-primary h5 mb-0"><?php echo e(number_format($stats['monthly_bookings'])); ?> <small class="text-muted fs-6 fw-normal">/ <?php echo e($isUnlimited ? '∞' : $bookingLimit); ?></small></span>
                                            </div>
                                            <div class="progress bg-primary-subtle" style="height: 8px;">
                                                <div class="progress-bar bg-primary" role="progressbar"
                                                    style="width: <?php echo e($barPercent); ?>%; border-radius: 6px;" aria-valuenow="<?php echo e($barPercent); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-end mb-2">
                                                <div>
                                                    <span class="text-dark fw-medium d-block">Packages</span>
                                                    <?php
                                                        $pkgLimit = $stats['package_limit'] ?? null;
                                                        $isPkgUnlimited = $pkgLimit === null || $pkgLimit === -1;
                                                    ?>
                                                    <small class="text-muted"><?php echo e($isPkgUnlimited ? 'Unlimited' : 'Limit: ' . $pkgLimit); ?></small>
                                                </div>
                                                <span class="fw-bold text-dark h6 mb-0"><?php echo e($stats['total_packages'] ?? 0); ?> <small class="text-muted fw-normal">/ <?php echo e($isPkgUnlimited ? '∞' : $pkgLimit); ?></small></span>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-end mb-2">
                                                <div>
                                                    <span class="text-dark fw-medium d-block">Memberships</span>
                                                    <?php
                                                        $memLimit = $stats['membership_limit'] ?? null;
                                                        $isMemUnlimited = $memLimit === null || $memLimit === -1;
                                                    ?>
                                                    <small class="text-muted"><?php echo e($isMemUnlimited ? 'Unlimited' : 'Limit: ' . $memLimit); ?></small>
                                                </div>
                                                <span class="fw-bold text-dark h6 mb-0"><?php echo e($stats['total_memberships'] ?? 0); ?> <small class="text-muted fw-normal">/ <?php echo e($isMemUnlimited ? '∞' : $memLimit); ?></small></span>
                                            </div>
                                        </div>

                                        <hr class="my-4">

                                        <h6 class="text-uppercase text-muted fw-bold mb-3 small">Quick Actions</h6>
                                        <div class="d-grid gap-2">
                                            <a href="<?php echo e(route('booking.guest', ['salon_slug' => $salon->slug])); ?>"
                                                target="_blank" class="btn btn-outline-primary text-start">
                                                <i class="fas fa-external-link-alt me-2"></i> Visit Public Page
                                            </a>
                                            <form action="<?php echo e(route('admin.salons.impersonate', $salon)); ?>"
                                                method="POST">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-outline-dark text-start w-100">
                                                    <i class="fas fa-user-shield me-2"></i> Login as Owner
                                                </button>
                                            </form>
                                            <a href="<?php echo e(route('admin.notifications.create', ['salon_id' => $salon->id])); ?>"
                                                class="btn btn-outline-secondary text-start">
                                                <i class="fas fa-envelope me-2"></i> Send Notification
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subscription Tab -->
                    <div class="tab-pane fade" id="subscription" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="card bg-white border shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="text-uppercase text-muted small fw-bold mb-4">Current Plan</h6>
                                        <?php if($salon->activeSubscription): ?>
                                            <div class="d-flex align-items-center mb-4">
                                                <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 56px; height: 56px;">
                                                    <i class="fas fa-gem fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h4 class="mb-1 fw-bold text-dark">
                                                        <?php echo e($salon->activeSubscription->plan->name ?? 'Plan'); ?>

                                                    </h4>
                                                    <span
                                                        class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Active</span>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted">Price</span>
                                                <span
                                                    class="fw-bold text-dark"><?php echo e(app(\App\Services\SettingsService::class)->get('currency_symbol', '$', $salon->id)); ?>

                                                    <?php echo e(number_format($salon->activeSubscription->plan->price ?? 0, 2)); ?> /
                                                    month</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted">Billing Cycle</span>
                                                <span class="fw-medium text-dark"><?php echo e(($salon->activeSubscription->plan->duration_in_days ?? 30)); ?> days</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted">Expires / Renewal</span>
                                                <?php $subTabDaysLeft = $salon->activeSubscription->daysUntilExpiration(); ?>
                                                <span class="fw-medium text-dark">
                                                    <?php echo e($salon->activeSubscription->ends_at ? $salon->activeSubscription->ends_at->format('M d, Y') : 'N/A'); ?>

                                                    <?php if($subTabDaysLeft !== null): ?>
                                                        (<?php echo e($subTabDaysLeft > 0 ? $subTabDaysLeft . 'd remaining' : ($subTabDaysLeft === 0 ? 'Expires today' : 'Expired')); ?>)
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center py-4">
                                                <div
                                                    class="bg-warning-subtle text-warning rounded-circle d-inline-flex p-3 mb-3">
                                                    <i class="fas fa-exclamation-circle fa-2x"></i>
                                                </div>
                                                <p class="mb-0 text-muted fw-medium">No active subscription found.</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card bg-white border shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="text-uppercase text-muted small fw-bold mb-4">Trial Status</h6>
                                        <?php $tabTrialEndsAt = $salon->effectiveTrialEndsAt(); ?>
                                        <?php if($salon->isOnTrial() && $tabTrialEndsAt): ?>
                                            <div class="alert alert-info border-0 bg-info-subtle text-info-emphasis mb-0">
                                                <div class="d-flex">
                                                    <div class="me-3">
                                                        <i class="fas fa-clock fa-2x"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="alert-heading h6 fw-bold">Active Trial Period</h5>
                                                        <p class="mb-0 small"><?php echo e($salon->trialDaysLeft()); ?> days remaining.
                                                            Trial ends on <span
                                                                class="fw-bold"><?php echo e($tabTrialEndsAt->format('M d, Y')); ?></span>.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center py-4 text-muted">
                                                <div
                                                    class="bg-secondary-subtle text-secondary rounded-circle d-inline-flex p-3 mb-3">
                                                    <i class="fas fa-history fa-2x"></i>
                                                </div>
                                                <p class="mb-0 fw-medium">Trial period has ended or was never started.</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card border shadow-sm">
                                    <div class="card-header bg-white py-3 border-bottom">
                                        <h6 class="m-0 font-weight-bold text-dark">Subscription History</h6>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th
                                                            class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                            Plan</th>
                                                        <th
                                                            class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                            Amount</th>
                                                        <th
                                                            class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                            Status</th>
                                                        <th
                                                            class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                            Started</th>
                                                        <th
                                                            class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                            Ended</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $salon->subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td class="px-4 fw-medium"><?php echo e($sub->plan->name ?? 'Deleted Plan'); ?></td>
                                                            <td class="px-4">
                                                                <?php echo e(app(\App\Services\SettingsService::class)->get('currency_symbol', '$', $salon->id)); ?>

                                                                <?php echo e(number_format($sub->plan->price ?? 0, 2)); ?>

                                                            </td>
                                                            <td class="px-4">
                                                                <span
                                                                    class="badge bg-<?php echo e($sub->status === 'active' ? 'success' : ($sub->status === 'expired' ? 'danger' : 'secondary')); ?>-subtle text-<?php echo e($sub->status === 'active' ? 'success' : ($sub->status === 'expired' ? 'danger' : 'secondary')); ?> border border-<?php echo e($sub->status === 'active' ? 'success' : ($sub->status === 'expired' ? 'danger' : 'secondary')); ?>-subtle px-2 py-1 rounded-pill">
                                                                    <?php echo e(ucfirst($sub->status)); ?>

                                                                </span>
                                                            </td>
                                                            <td class="px-4 text-muted small">
                                                                <?php echo e($sub->starts_at->format('M d, Y')); ?>

                                                            </td>
                                                            <td class="px-4 text-muted small">
                                                                <?php echo e($sub->ends_at ? $sub->ends_at->format('M d, Y') : 'N/A'); ?>

                                                            </td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users Tab -->
                    <div class="tab-pane fade" id="users" role="tabpanel">
                        <div class="card border shadow-sm">
                            <div
                                class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-dark">Staff & System Users</h6>
                                <span
                                    class="badge bg-primary-subtle text-primary rounded-pill px-3"><?php echo e($salon->users->count()); ?>

                                    Total</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                    User</th>
                                                <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                    Email</th>
                                                <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                    Roles</th>
                                                <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                    Status</th>
                                                <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">
                                                    Joined</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $salon->users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td class="px-4">
                                                        <div class="d-flex align-items-center">
                                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($user->name)); ?>&background=random"
                                                                class="rounded-circle me-3 border"
                                                                style="width: 36px; height: 36px;">
                                                            <span class="fw-bold text-dark"><?php echo e($user->name); ?></span>
                                                        </div>
                                                    </td>
                                                    <td class="px-4 text-muted"><?php echo e($user->email); ?></td>
                                                    <td class="px-4">
                                                        <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <span
                                                                class="badge bg-light text-dark border me-1 fw-normal"><?php echo e($role->name); ?></span>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </td>
                                                    <td class="px-4">
                                                        <span
                                                            class="badge bg-<?php echo e($user->status === 'active' ? 'success' : 'danger'); ?>-subtle text-<?php echo e($user->status === 'active' ? 'success' : 'danger'); ?> border border-<?php echo e($user->status === 'active' ? 'success' : 'danger'); ?>-subtle rounded-pill px-2">
                                                            <?php echo e(ucfirst($user->status)); ?>

                                                        </span>
                                                    </td>
                                                    <td class="px-4 text-muted small"><?php echo e($user->created_at->format('M d, Y')); ?>

                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Branches Tab -->
                    <div class="tab-pane fade" id="branches" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="fw-bold text-dark mb-0">Salon Branches</h5>
                                    <span class="badge bg-dark rounded-pill px-3"><?php echo e($branches->count()); ?> Total</span>
                                </div>
                            </div>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card border shadow-sm h-100 position-relative overflow-hidden">
                                        <?php if($branch->is_active): ?>
                                            <div class="position-absolute top-0 end-0 mt-3 me-3">
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Active</span>
                                            </div>
                                        <?php else: ?>
                                            <div class="position-absolute top-0 end-0 mt-3 me-3">
                                                <span
                                                    class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Inactive</span>
                                            </div>
                                        <?php endif; ?>

                                        <div class="card-body p-4">
                                            <div class="d-flex align-items-center mb-4">
                                                <div class="bg-primary-subtle text-primary rounded-circle p-3 d-flex align-items-center justify-content-center me-3"
                                                    style="width: 48px; height: 48px;">
                                                    <i class="fas fa-store"></i>
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold text-dark mb-1"><?php echo e($branch->name); ?></h6>
                                                    <div class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i>
                                                        <?php echo e(\Illuminate\Support\Str::limit($branch->address ?? 'No address', 30)); ?>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="vstack gap-2 mb-4">
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-phone fa-fw me-2"></i> <?php echo e($branch->phone ?? 'No phone'); ?>

                                                </div>
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-envelope fa-fw me-2"></i>
                                                    <?php echo e($branch->email ?? 'No email'); ?>

                                                </div>
                                            </div>

                                            <div class="row g-2 pt-3 border-top">
                                                <div class="col-6">
                                                    <div class="text-center p-2 rounded bg-light">
                                                        <div class="fw-bold text-dark h5 mb-0"><?php echo e($branch->users_count); ?></div>
                                                        <div class="text-muted small text-uppercase" style="font-size: 0.7rem;">
                                                            Staff</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center p-2 rounded bg-light">
                                                        <div class="fw-bold text-dark h5 mb-0"><?php echo e($branch->bookings_count); ?>

                                                        </div>
                                                        <div class="text-muted small text-uppercase" style="font-size: 0.7rem;">
                                                            Bookings</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- Payments Tab -->
                    <div class="tab-pane fade" id="payments" role="tabpanel">
                        <div class="card border shadow-sm">
                                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                                        <h6 class="m-0 font-weight-bold text-dark">Recent SaaS Payments</h6>
                                        <a href="<?php echo e(route('admin.payments.index', ['salon_id' => $salon->id])); ?>" class="btn btn-sm btn-primary shadow-sm px-3">View All History</a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">ID</th>
                                                        <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">Date</th>
                                                        <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">Amount</th>
                                                        <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">Method</th>
                                                        <th class="px-4 py-3 text-secondary small text-uppercase fw-bold border-0">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                        <tr>
                                                            <td class="px-4 text-muted small">#<?php echo e($payment->id); ?></td>
                                                            <td class="px-4 text-muted small"><?php echo e($payment->created_at->format('M d, Y H:i')); ?></td>
                                                            <td class="px-4 fw-bold text-dark">
                                                                <?php echo e(app(\App\Services\SettingsService::class)->get('currency_symbol', '$', $salon->id)); ?><?php echo e(number_format(abs($payment->amount), 2)); ?>

                                                            </td>
                                                            <td class="px-4 text-muted small"><?php echo e(ucfirst($payment->payment_method ?? 'N/A')); ?></td>
                                                            <td class="px-4">
                                                                <span class="badge bg-<?php echo e($payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger')); ?>-subtle text-<?php echo e($payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger')); ?> border border-<?php echo e($payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger')); ?>-subtle rounded-pill px-2">
                                                                    <?php echo e(ucfirst($payment->status)); ?>

                                                                </span>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center py-5 text-muted">
                                                                <div class="mb-2"><i class="fas fa-receipt fa-2x text-light"></i></div>
                                                                No payments found.
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Settings Tab -->
                            <div class="tab-pane fade" id="settings" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-lg-6">
                                        <h6 class="text-uppercase text-muted small fw-bold mb-3">Mail Configuration (SMTP)</h6>
                                        <div class="card border shadow-sm">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-borderless mb-0">
                                                        <tr>
                                                            <th width="40%" class="text-muted small py-2">Driver</th>
                                                            <td class="small fw-bold text-dark py-2"><?php echo e($salon->mail_driver ?? 'Default'); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-muted small py-2">Host</th>
                                                            <td class="small fw-bold text-dark py-2"><?php echo e($salon->mail_host ?? 'N/A'); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-muted small py-2">Port</th>
                                                            <td class="small fw-bold text-dark py-2"><?php echo e($salon->mail_port ?? 'N/A'); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-muted small py-2">Encryption</th>
                                                            <td class="small fw-bold text-dark py-2"><?php echo e($salon->mail_encryption ?? 'N/A'); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-muted small py-2">From Address</th>
                                                            <td class="small fw-bold text-dark py-2"><?php echo e($salon->mail_from_address ?? 'N/A'); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-muted small py-2">From Name</th>
                                                            <td class="small fw-bold text-dark py-2"><?php echo e($salon->mail_from_name ?? 'N/A'); ?></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <h6 class="text-uppercase text-muted small fw-bold mb-3">System Settings</h6>
                                        <div class="card border-0 bg-info-subtle mb-3">
                                            <div class="card-body d-flex">
                                                <i class="fas fa-info-circle text-info mt-1 me-3"></i>
                                                <div class="small text-info-emphasis">
                                                    These settings are managed by the salon owner. As a Super Admin, you can override them in the Edit section if necessary.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-grid">
                                            <a href="<?php echo e(route('admin.salons.edit', $salon)); ?>" class="btn btn-primary shadow-sm">
                                                <i class="fas fa-cog me-2"></i> Configure System Settings
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function () {
            // Handle tab switching from URL hash
            var hash = window.location.hash;
            if (hash) {
                $('.nav-link[data-bs-target="' + hash + '"]').tab('show');
            }

            // Update URL hash when tab changes
            $('.nav-link').on('shown.bs.tab', function (e) {
                window.location.hash = $(e.target).attr('data-bs-target');
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.super-admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views/super-admin/salons/show.blade.php ENDPATH**/ ?>