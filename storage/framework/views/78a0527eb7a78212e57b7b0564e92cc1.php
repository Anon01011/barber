<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/saas-dashboard.css')); ?>">
    <style>
        .health-hero {
            background: linear-gradient(135deg, #0b0f17 0%, #1e293b 100%);
            border-radius: 16px;
            padding: 1.5rem 1.75rem;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .health-hero.failover-mode {
            background: linear-gradient(135deg, #450a0a 0%, #7f1d1d 100%);
            border-color: rgba(239, 68, 68, 0.4);
        }
        .log-terminal {
            background: #0b0f17;
            color: #a7f3d0;
            font-family: 'Fira Code', 'Cascadia Code', monospace;
            font-size: 0.75rem;
            padding: 1rem;
            border-radius: 10px;
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #1e293b;
            line-height: 1.5;
        }
        .pulse-indicator {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            margin-right: 6px;
            animation: pulse-ring 2s infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
        .pulse-danger {
            animation: pulse-ring-danger 1.5s infinite;
        }
        @keyframes pulse-ring-danger {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.8); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-3">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="<?php echo e(route('admin.super.dashboard')); ?>" class="text-muted text-decoration-none small">&larr; Dashboard</a>
                <span class="text-muted small">/</span>
                <span class="text-primary small fw-semibold">System Health &amp; DB Safety</span>
            </div>
            <h1 class="h4 mb-0 text-gray-800 font-weight-bold mt-1">Platform System Health &amp; High Availability</h1>
            <p class="text-muted x-small mb-0">Deep infrastructure diagnostics, automated snapshots, DB replica failover &amp; live health.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form action="<?php echo e(route('admin.system-health.replica.sync')); ?>" method="POST" class="d-inline m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm fw-bold">
                    <i class="fas fa-sync-alt me-1"></i> Sync Replica
                </button>
            </form>
            <form action="<?php echo e(route('admin.system-health.backup.create')); ?>" method="POST" class="d-inline m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm fw-bold">
                    <i class="fas fa-database me-1"></i> Create DB Snapshot Now
                </button>
            </form>
            <button onclick="window.location.reload()" class="btn btn-white btn-xs shadow-sm border px-3 rounded-pill fw-semibold">
                <i class="fas fa-redo-alt text-primary me-1"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- CRITICAL FAILOVER ALERT BANNER (If Active) -->
    <?php if(!empty($failoverStatus['failover_active'])): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 rounded-3" role="alert">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center p-3">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div>
                    <h5 class="alert-heading mb-1 fw-bold">FAILOVER MODE ACTIVE — Application Running on Database Replica</h5>
                    <p class="mb-0 small">
                        Primary database is unreachable or offline. All read/write traffic is redirected to the standby replica.
                        <?php if(!empty($failoverStatus['failover_since'])): ?>
                            <br><span class="opacity-75">Active since: <?php echo e($failoverStatus['failover_since']); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <div>
                <form action="<?php echo e(route('admin.system-health.failover.deactivate')); ?>" method="POST" class="d-inline" onsubmit="return confirm('Ensure the primary database is restored before switching back.');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-light text-danger fw-bold shadow-sm rounded-pill px-4">
                        <i class="fas fa-undo-alt me-1"></i> Restore Primary Database
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Health Hero Banner -->
    <div class="health-hero mb-4 position-relative overflow-hidden shadow-sm <?php echo e(!empty($failoverStatus['failover_active']) ? 'failover-mode' : ''); ?>">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; background: <?php echo e(!empty($failoverStatus['failover_active']) ? 'rgba(239, 68, 68, 0.2)' : 'rgba(16, 185, 129, 0.2)'); ?>; border: 2px solid <?php echo e(!empty($failoverStatus['failover_active']) ? '#ef4444' : '#10b981'); ?>; color: <?php echo e(!empty($failoverStatus['failover_active']) ? '#ef4444' : '#10b981'); ?>;">
                        <i class="fas fa-shield-alt fa-2x"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <h5 class="mb-0 fw-bold text-white">Database Safety &amp; High Availability</h5>
                            <?php if(empty($failoverStatus['failover_active'])): ?>
                                <span class="chip-pill chip-pill-success"><span class="pulse-indicator bg-success"></span> Primary DB Active &bull; Replica Standby Ready</span>
                            <?php else: ?>
                                <span class="chip-pill chip-pill-danger"><span class="pulse-indicator bg-danger pulse-danger"></span> Failover Mode &bull; Replica in Use</span>
                            <?php endif; ?>
                        </div>
                        <p class="mb-0 text-white-50 small">
                            Active DB: <strong class="text-white"><?php echo e($metrics['database']['database_name']); ?></strong> (<?php echo e($metrics['database']['total_size_mb']); ?> MB) &bull; 
                            <?php echo e($metrics['database']['table_count']); ?> Tables &bull;
                            Uptime: <strong class="text-white"><?php echo e($metrics['database']['uptime_days']); ?> Days</strong> &bull;
                            Memory: <strong class="text-white"><?php echo e($metrics['server']['memory_used_mb']); ?> MB</strong> &bull;
                            Replica Synced: <strong class="text-white"><?php echo e($failoverStatus['replica_synced_at'] ?? 'Never'); ?></strong>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-inline-flex flex-column align-items-lg-end">
                    <div class="small text-white-50">Disk Utilization</div>
                    <div class="d-flex align-items-center gap-2 mt-1">
                        <div class="progress" style="width: 140px; height: 8px; background: rgba(255,255,255,0.2); border-radius: 20px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo e($metrics['storage']['disk_used_percentage']); ?>%"></div>
                        </div>
                        <span class="fw-bold text-white small"><?php echo e($metrics['storage']['disk_used_percentage']); ?>%</span>
                    </div>
                    <div class="x-small text-white-50 mt-1"><?php echo e($metrics['storage']['disk_free_gb']); ?> GB free of <?php echo e($metrics['storage']['disk_total_gb']); ?> GB</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 1: Platform Business Vitals -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-calendar-check text-primary me-1"></i> Today's Bookings</span>
                    <i class="fas fa-info-circle text-muted x-small" data-bs-toggle="tooltip" title="Appointments created today across all salons."></i>
                </div>
                <div class="saas-metric-val"><?php echo e(number_format($metrics['business']['bookings_today'] ?? 0)); ?></div>
                <div class="x-small text-muted mt-1">Real-time daily throughput</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-clock text-amber me-1"></i> Pending Appointments</span>
                    <i class="fas fa-info-circle text-muted x-small" data-bs-toggle="tooltip" title="Appointments currently awaiting confirmation."></i>
                </div>
                <div class="saas-metric-val"><?php echo e(number_format($metrics['business']['pending_bookings'] ?? 0)); ?></div>
                <div class="x-small text-muted mt-1">Awaiting salon / staff response</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-store text-success me-1"></i> Active Salons</span>
                    <i class="fas fa-info-circle text-muted x-small" data-bs-toggle="tooltip" title="Active salon tenants operating on the platform."></i>
                </div>
                <div class="saas-metric-val"><?php echo e(number_format($metrics['business']['active_salons'] ?? 0)); ?></div>
                <div class="x-small text-muted mt-1">Tenant isolation enforced</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-crown text-purple me-1"></i> Active Subscriptions</span>
                    <i class="fas fa-info-circle text-muted x-small" data-bs-toggle="tooltip" title="Current paid subscriptions active."></i>
                </div>
                <div class="saas-metric-val"><?php echo e(number_format($metrics['business']['active_subscriptions'] ?? 0)); ?></div>
                <div class="x-small text-muted mt-1">SaaS billing status healthy</div>
            </div>
        </div>
    </div>

    <!-- Row 2: 4 Key Infrastructure Diagnostics -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-tachometer-alt text-success me-1"></i> Buffer Pool Hit Rate</span>
                    <span class="badge bg-success-light text-success font-weight-bold"><?php echo e($metrics['buffer_pool']['hit_rate'] ?? 99); ?>%</span>
                </div>
                <div class="saas-metric-val"><?php echo e($metrics['buffer_pool']['hit_rate'] ?? 99); ?>%</div>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: <?php echo e($metrics['buffer_pool']['hit_rate'] ?? 99); ?>%"></div>
                </div>
                <div class="x-small text-muted mt-1">InnoDB cache memory efficiency</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-hourglass-half text-amber me-1"></i> Slow Queries</span>
                    <i class="fas fa-info-circle text-muted x-small" data-bs-toggle="tooltip" title="Queries exceeding long_query_time threshold."></i>
                </div>
                <div class="saas-metric-val"><?php echo e($metrics['slow_queries']['count'] ?? 0); ?></div>
                <div class="x-small text-<?php echo e(($metrics['slow_queries']['count'] ?? 0) > 20 ? 'danger' : 'success'); ?> font-weight-bold mt-1">
                    <i class="fas fa-<?php echo e(($metrics['slow_queries']['count'] ?? 0) > 20 ? 'exclamation-triangle' : 'check-circle'); ?> me-1"></i>
                    Threshold: &gt; <?php echo e($metrics['slow_queries']['threshold_seconds'] ?? 10); ?>s
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-bolt text-primary me-1"></i> Cache Latency</span>
                    <span class="badge bg-primary-light text-primary fw-semibold"><?php echo e(ucfirst($metrics['cache_health']['driver'] ?? 'file')); ?></span>
                </div>
                <div class="saas-metric-val"><?php echo e($metrics['cache_health']['latency_ms'] ?? 1.2); ?> <span class="text-muted fw-normal" style="font-size: 0.9rem;">ms</span></div>
                <div class="x-small text-success font-weight-bold mt-1">
                    <i class="fas fa-check-circle me-1"></i> Roundtrip write &amp; read probe OK
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="saas-metric-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="saas-metric-label"><i class="fas fa-envelope text-info me-1"></i> SMTP Mail Reachability</span>
                    <span class="badge bg-<?php echo e(($metrics['smtp_probe']['reachable'] ?? true) ? 'success' : 'danger'); ?>-light text-<?php echo e(($metrics['smtp_probe']['reachable'] ?? true) ? 'success' : 'danger'); ?>">
                        <?php echo e(($metrics['smtp_probe']['reachable'] ?? true) ? 'Reachable' : 'Unreachable'); ?>

                    </span>
                </div>
                <div class="saas-metric-val" style="font-size: 1.15rem; line-height: 1.8;">
                    <?php echo e($metrics['smtp_probe']['host'] ?? 'Local / Configured'); ?>:<?php echo e($metrics['smtp_probe']['port'] ?? 587); ?>

                </div>
                <div class="x-small text-muted mt-1">
                    Driver: <?php echo e($metrics['smtp_probe']['mailer'] ?? 'smtp'); ?>

                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: High Availability Failover Controls & Snapshots Table -->
    <div class="row g-4 mb-4">
        <!-- HA & Failover Control Panel -->
        <div class="col-lg-5">
            <div class="saas-table-card h-100">
                <div class="saas-table-card-header d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fas fa-random text-primary me-2"></i>
                        <span>High Availability &amp; DB Failover</span>
                    </div>
                    <?php if(empty($failoverStatus['is_failover_active'])): ?>
                        <span class="chip-pill chip-pill-success">Normal Mode</span>
                    <?php else: ?>
                        <span class="chip-pill chip-pill-danger">Failover Active</span>
                    <?php endif; ?>
                </div>
                <div class="p-3">
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Current Active Connection:</span>
                            <span class="badge bg-<?php echo e(empty($failoverStatus['is_failover_active']) ? 'primary' : 'danger'); ?> px-3 py-1">
                                <?php echo e($failoverStatus['active_connection'] ?? 'mysql'); ?>

                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Primary DB Probe:</span>
                            <span class="text-<?php echo e(($failoverStatus['primary_status']['healthy'] ?? true) ? 'success' : 'danger'); ?> fw-bold small">
                                <i class="fas fa-<?php echo e(($failoverStatus['primary_status']['healthy'] ?? true) ? 'check-circle' : 'times-circle'); ?>"></i>
                                <?php echo e(($failoverStatus['primary_status']['healthy'] ?? true) ? 'Online (' . ($failoverStatus['primary_status']['latency_ms'] ?? 1) . 'ms)' : 'Offline / Unreachable'); ?>

                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Replica DB Probe:</span>
                            <span class="text-<?php echo e(($failoverStatus['replica_status']['healthy'] ?? true) ? 'success' : 'warning'); ?> fw-bold small">
                                <i class="fas fa-<?php echo e(($failoverStatus['replica_status']['healthy'] ?? true) ? 'check-circle' : 'exclamation-circle'); ?>"></i>
                                <?php echo e(($failoverStatus['replica_status']['healthy'] ?? true) ? 'Standby Ready (' . ($failoverStatus['replica_status']['latency_ms'] ?? 1) . 'ms)' : 'Not Configured / Offline'); ?>

                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Last Replica Sync:</span>
                            <span class="text-dark fw-semibold small"><?php echo e($failoverStatus['replica_last_synced'] ?? 'Recent'); ?></span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <form action="<?php echo e(route('admin.system-health.replica.sync')); ?>" method="POST" class="flex-grow-1">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100 fw-bold">
                                <i class="fas fa-sync me-1"></i> Sync Replica from Snapshot
                            </button>
                        </form>

                        <?php if(empty($failoverStatus['is_failover_active'])): ?>
                            <form action="<?php echo e(route('admin.system-health.failover.activate')); ?>" method="POST" class="flex-grow-1" onsubmit="return confirm('Switch database connection to replica? Traffic will immediately route to mysql_replica.');">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-bold">
                                    <i class="fas fa-exchange-alt me-1"></i> Test Failover to Replica
                                </button>
                            </form>
                        <?php else: ?>
                            <form action="<?php echo e(route('admin.system-health.failover.deactivate')); ?>" method="POST" class="flex-grow-1" onsubmit="return confirm('Restore primary database connection?');">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">
                                    <i class="fas fa-undo me-1"></i> Restore Primary DB
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Database Backups & Snapshots Management -->
        <div class="col-lg-7">
            <div class="saas-table-card h-100">
                <div class="saas-table-card-header d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fas fa-database text-primary me-2"></i>
                        <span>Database Snapshots &amp; Backups</span>
                    </div>
                    <form action="<?php echo e(route('admin.system-health.backup.create')); ?>" method="POST" class="d-inline m-0">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="replica_only" value="0">
                        <button type="submit" class="btn btn-xs btn-primary rounded-pill px-3 fw-semibold">
                            <i class="fas fa-plus me-1"></i> Snapshot Now
                        </button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 x-small">
                        <thead>
                            <tr>
                                <th>Backup File</th>
                                <th>Type</th>
                                <th>Size</th>
                                <th>Created</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $backups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fas fa-file-code text-<?php echo e($b['is_replica'] ? 'success' : 'primary'); ?>"></i>
                                            <span class="fw-semibold text-truncate" style="max-width: 200px;" title="<?php echo e($b['filename']); ?>"><?php echo e($b['filename']); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($b['is_replica']): ?>
                                            <span class="chip-pill chip-pill-success"><i class="fas fa-sync-alt"></i> Standby Replica</span>
                                        <?php else: ?>
                                            <span class="chip-pill chip-pill-blue">Archive Snapshot</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?php echo e($b['size_formatted']); ?></td>
                                    <td class="text-muted"><?php echo e($b['created_at']); ?></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="<?php echo e(route('admin.system-health.backup.download', $b['filename'])); ?>" class="btn btn-xs btn-outline-primary" title="Download SQL Dump">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <?php if(!$b['is_replica']): ?>
                                                <form action="<?php echo e(route('admin.system-health.backup.delete', $b['filename'])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this backup file?');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-xs btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No database backups generated yet. Click "Snapshot Now" above.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: 7-Day Activity Chart + Scheduler Automated Tasks -->
    <div class="row g-4 mb-4">
        <!-- 7-Day Server Request / Activity Graph -->
        <div class="col-lg-6">
            <div class="saas-table-card h-100">
                <div class="saas-table-card-header d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fas fa-chart-area text-info me-2"></i>
                        <span>Platform Activity &amp; Load (Last 7 Days)</span>
                    </div>
                    <span class="chip-pill chip-pill-neutral">Bookings vs Tenants</span>
                </div>
                <div class="p-3">
                    <div style="height: 250px;">
                        <canvas id="healthActivityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Automated Scheduler Tasks Health -->
        <div class="col-lg-6">
            <div class="saas-table-card h-100">
                <div class="saas-table-card-header d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fas fa-clock text-primary me-2"></i>
                        <span>Automated Scheduled Jobs &amp; Safety Tasks</span>
                    </div>
                    <span class="badge bg-success-light text-success fw-semibold">Cron Active</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 x-small">
                        <thead>
                            <tr>
                                <th>Command</th>
                                <th>Schedule</th>
                                <th class="text-end">Last Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $metrics['scheduler'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="font-monospace fw-bold text-dark"><?php echo e($task['command']); ?></td>
                                    <td class="text-muted"><?php echo e($task['schedule']); ?></td>
                                    <td class="text-end">
                                        <span class="badge bg-light text-dark border"><?php echo e($task['last_run']); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Scheduler commands registered in Kernel.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 5: Largest Database Tables & System Environment -->
    <div class="row g-4 mb-4">
        <!-- Top Database Tables Breakdown -->
        <div class="col-lg-7">
            <div class="saas-table-card h-100">
                <div class="saas-table-card-header">
                    <i class="fas fa-table text-primary me-2"></i>
                    <span>Top Database Tables Breakdown (Size &amp; Row Count)</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 x-small">
                        <thead>
                            <tr>
                                <th>Table</th>
                                <th>Engine</th>
                                <th>Rows</th>
                                <th>Data Size</th>
                                <th>Index Size</th>
                                <th class="text-end">Total Size</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="fw-bold text-dark"><?php echo e($tbl->name); ?></td>
                                    <td><span class="badge bg-light text-muted border"><?php echo e($tbl->engine ?? $tbl->ENGINE ?? 'InnoDB'); ?></span></td>
                                    <td><?php echo e(number_format($tbl->rows)); ?></td>
                                    <td class="text-muted"><?php echo e($tbl->data_mb); ?> MB</td>
                                    <td class="text-muted"><?php echo e($tbl->index_mb); ?> MB</td>
                                    <td class="text-end fw-bold text-primary"><?php echo e($tbl->size_mb); ?> MB</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- System & Runtime Configuration -->
        <div class="col-lg-5">
            <div class="saas-table-card h-100">
                <div class="saas-table-card-header">
                    <i class="fas fa-sliders-h text-primary me-2"></i>
                    <span>Environment &amp; Runtime Settings</span>
                </div>
                <div class="list-group list-group-flush x-small">
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">PHP Version</span>
                        <span class="fw-bold text-dark"><?php echo e($metrics['server']['php_version']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">Laravel Framework</span>
                        <span class="fw-bold text-dark"><?php echo e($metrics['server']['laravel_version']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">MySQL Server</span>
                        <span class="fw-bold text-dark"><?php echo e($metrics['database']['version']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">Operating System</span>
                        <span class="fw-bold text-dark"><?php echo e($metrics['server']['os']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">OPcache Enabled</span>
                        <span class="badge bg-<?php echo e(!empty($metrics['opcache']['enabled']) ? 'success' : 'secondary'); ?>-light text-<?php echo e(!empty($metrics['opcache']['enabled']) ? 'success' : 'secondary'); ?>">
                            <?php echo e(!empty($metrics['opcache']['enabled']) ? 'Active (' . ($metrics['opcache']['hit_rate'] ?? 0) . '% Hit Rate)' : 'Disabled'); ?>

                        </span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">Upload Max File Size</span>
                        <span class="fw-bold text-dark"><?php echo e($metrics['server']['upload_max_filesize']); ?> (Post: <?php echo e($metrics['server']['post_max_size']); ?>)</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">Cache Driver</span>
                        <span class="fw-bold text-dark"><?php echo e(ucfirst($metrics['server']['cache_driver'])); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                        <span class="text-muted">Session Driver</span>
                        <span class="fw-bold text-dark"><?php echo e(ucfirst($metrics['server']['session_driver'])); ?></span>
                    </div>
                </div>
                <div class="p-3 border-top bg-light">
                    <form action="<?php echo e(route('admin.system-settings.clear-cache')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-danger btn-sm w-100 shadow-sm fw-semibold">
                            <i class="fas fa-broom me-2"></i> Flush Framework Cache
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 6: Live Log Inspection Terminal -->
    <div class="row g-4">
        <div class="col-12">
            <div class="saas-table-card">
                <div class="saas-table-card-header d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fas fa-terminal text-info me-2"></i>
                        <span>Recent System Log Entries (storage/logs/laravel.log)</span>
                    </div>
                    <span class="text-muted x-small">Showing latest entries (Reverse chronological)</span>
                </div>
                <div class="p-3">
                    <div class="log-terminal">
                        <?php $__empty_1 = true; $__currentLoopData = $metrics['logs']['recent_entries']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="mb-1 text-wrap <?php echo e(stripos($entry, 'ERROR') !== false || stripos($entry, 'Exception') !== false ? 'text-danger fw-bold' : ''); ?>">
                                <?php echo e($entry); ?>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-muted">No log entries found. System log is clean.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('healthActivityChart')?.getContext('2d');
        if (!ctx) return;

        const trendData = <?php echo json_encode($metrics['activity_trend'], 15, 512) ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: trendData.labels || [],
                datasets: [
                    {
                        label: 'Appointments',
                        data: trendData.bookings || [],
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.08)',
                        borderWidth: 2,
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'New Salons',
                        data: trendData.salons || [],
                        borderColor: '#10b981',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        tension: 0.35,
                        borderDash: [4, 4]
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 12, font: { size: 11, family: 'Plus Jakarta Sans' } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 10 } },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    },
                    x: {
                        ticks: { font: { size: 10 } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.super-admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views/super-admin/system-health/index.blade.php ENDPATH**/ ?>