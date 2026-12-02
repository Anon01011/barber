<?php $__env->startSection('title', 'Role Management'); ?>

<?php $__env->startPush('meta'); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4 animate-fade-in" id="roleManagementContainer"
        data-base-url="<?php echo e(route($routePrefix . '.index')); ?>">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Role Management</h1>
                <p class="text-muted mb-0">Manage user roles and their permissions</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                <i class="fas fa-plus me-2"></i>Add New Role
            </button>
        </div>

        <!-- Quick Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1 text-white-50">Total Roles</h6>
                                <h2 class="mt-2 mb-0"><?php echo e($roles->count()); ?></h2>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-user-shield fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1 text-white-50">Active Roles</h6>
                                <h2 class="mt-2 mb-0"><?php echo e($roles->filter->isActive()->count()); ?></h2>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-check-circle fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1 text-white-50">Inactive Roles</h6>
                                <h2 class="mt-2 mb-0"><?php echo e($roles->reject->isActive()->count()); ?></h2>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-pause-circle fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1 text-white-50">Total Permissions</h6>
                                <h2 class="mt-2 mb-0"><?php echo e($permissions->count()); ?></h2>
                            </div>
                            <div class="icon-wrapper">
                                <i class="fas fa-key fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="roleSearch"
                                placeholder="Search roles by name or description...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-outline-primary w-100" data-bs-toggle="modal"
                            data-bs-target="#roleTemplatesModal">
                            <i class="fas fa-copy me-2"></i>Role Templates
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role List -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Description</th>
                                <th>Permissions</th>
                                <th>Users</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr data-role-id="<?php echo e($role->id); ?>">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-wrapper bg-primary bg-opacity-10 text-primary me-3">
                                                <i class="fas fa-user-shield"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0"><?php echo e($role->name); ?></h6>
                                                <small class="text-muted">Created
                                                    <?php echo e($role->created_at->diffForHumans()); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            class="text-muted"><?php echo e(Str::limit($role->description ?? 'No description provided', 50)); ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php $__currentLoopData = $role->permissions->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="permission-badge" data-bs-toggle="tooltip"
                                                    title="<?php echo e($permission->description); ?>">
                                                    <i class="fas fa-<?php echo e($permission->icon ?? 'check-circle'); ?>"></i>
                                                    <?php echo e(\App\Services\PermissionService::getPermissionLabel($permission->name)); ?>

                                                </span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($role->permissions->count() > 3): ?>
                                                <span class="permission-badge">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                    +<?php echo e($role->permissions->count() - 3); ?> more
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info">
                                            <i class="fas fa-users me-1"></i>
                                            <?php echo e($role->users_count); ?> users
                                        </span>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input role-status-toggle" type="checkbox"
                                                data-role-id="<?php echo e($role->id); ?>" <?php echo e($role->isActive() ? 'checked' : ''); ?> <?php echo e(($role->name === 'super_admin' || $role->name === 'salon_admin') ? 'disabled' : ''); ?>>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-action manage-users"
                                                data-role-id="<?php echo e($role->id); ?>" data-role-name="<?php echo e($role->name); ?>"
                                                data-bs-toggle="modal" data-bs-target="#manageUsersModal" title="Manage Users">
                                                <i class="fas fa-users"></i>
                                            </button>
                                            <?php if($role->name !== 'super_admin'): ?>
                                                <button type="button" class="btn btn-action edit" data-role-id="<?php echo e($role->id); ?>"
                                                    data-bs-toggle="modal" data-bs-target="#editRoleModal" title="Edit Role">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <?php
                                                    $isProtectedRole = in_array(strtolower($role->name), ['super_admin', 'salon_admin', 'admin', 'manager', 'employee', 'customer', 'receptionist']);
                                                ?>
                                                <?php if(!$isProtectedRole): ?>
                                                    <button type="button" class="btn btn-action delete" data-role-id="<?php echo e($role->id); ?>"
                                                        data-bs-toggle="tooltip" title="Delete Role">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <span class="d-inline-block" data-bs-toggle="tooltip" title="Default System Role (Cannot be deleted)">
                                                        <button type="button" class="btn btn-action text-muted" disabled style="opacity: 0.4; cursor: not-allowed;">
                                                            <i class="fas fa-lock"></i>
                                                        </button>
                                                    </span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Role Modal -->
    <div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <form id="addRoleForm" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" method="POST" action="<?php echo e(route($routePrefix . '.store')); ?>" autocomplete="off" novalidate>
                <?php echo csrf_field(); ?>
                <!-- Modal Header -->
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-xs" style="width: 44px; height: 44px; min-width: 44px; background: rgba(197, 168, 128, 0.16); color: #8c6d42; font-size: 1.15rem;">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0 fs-5" id="addRoleModalLabel">Create New Role</h5>
                            <small class="text-muted" style="font-size: 0.78rem;">Define role credentials and configure modular plan permissions</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-0">
                    <div class="role-modal-layout">
                        <!-- Left Column - Role Identity & Settings -->
                        <div class="role-modal-left-col">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="text-uppercase fw-bold text-secondary mb-0 d-flex align-items-center" style="font-size: 0.78rem; letter-spacing: 0.6px;">
                                    <i class="fas fa-id-badge me-2" style="color: #8c6d42;"></i>Role Identity
                                </h6>
                                <span class="badge rounded-pill px-2 py-0.5" style="font-size: 0.7rem; background: rgba(197, 168, 128, 0.15); color: #8c6d42; border: 1px solid rgba(197, 168, 128, 0.3);">New</span>
                            </div>

                            <div class="mb-3">
                                <label for="roleName" class="form-label small fw-semibold text-dark mb-1 d-flex align-items-center justify-content-between">
                                    <span>System Name / Key <span class="text-danger">*</span></span>
                                    <small class="text-muted font-monospace" style="font-size: 0.68rem;">a-z, 0-9, _</small>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white text-muted border-end-0">
                                        <i class="fas fa-tag"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1"
                                        id="roleName" name="name" required pattern="[a-z0-9_]+"
                                        title="Only lowercase letters, numbers, and underscores are allowed"
                                        placeholder="e.g. senior_stylist">
                                </div>
                                <div class="invalid-feedback">Please enter a valid role key (lowercase, numbers, underscores).</div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex align-items-center justify-content-between p-2.5 bg-white rounded-3 border">
                                    <div>
                                        <div class="fw-semibold text-dark small">Role Status</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">Allow staff assignment</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-semibold px-2 py-0.5 status-text" style="font-size: 0.72rem;">Active</span>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" id="roleStatus" name="status" value="1" checked role="switch" style="width: 2.2em; height: 1.15em; cursor: pointer;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="roleDescription" class="form-label small fw-semibold text-dark mb-1">
                                    Description <span class="text-muted fw-normal">(Optional)</span>
                                </label>
                                <textarea class="form-control bg-white" id="roleDescription" name="description" rows="3" maxlength="1000"
                                    placeholder="Describe the purpose and responsibilities of this role..."></textarea>
                                <div class="form-text text-muted" style="font-size: 0.7rem;">Max 1000 characters</div>
                            </div>

                            <div class="p-3 bg-white rounded-3 border border-dashed mt-3">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-shield-alt mt-0.5" style="color: #8c6d42; font-size: 0.85rem;"></i>
                                    <div style="font-size: 0.74rem;" class="text-muted">
                                        <strong class="text-dark d-block mb-0.5">Plan Feature Protection</strong>
                                        Permissions automatically adapt to active plan features. Unavailable modules are securely hidden.
                                    </div>
                                </div>
                            </div>

                            <div id="addRoleFormErrors" class="alert alert-danger d-none mt-3" style="font-size: 0.78rem;"></div>
                        </div>

                        <!-- Right Column - Two-Pane Permissions Explorer -->
                        <div class="role-modal-right-col">
                            <!-- Top Toolbar -->
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-2 mb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="text-uppercase fw-bold text-dark mb-0 d-flex align-items-center" style="font-size: 0.78rem; letter-spacing: 0.6px;">
                                        <i class="fas fa-key me-2" style="color: #8c6d42;"></i>Module Permissions
                                    </h6>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                        <?php echo e($permissions->count()); ?> Available
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="input-group input-group-sm" style="width: 220px;">
                                        <span class="input-group-text bg-light border-end-0 text-muted">
                                            <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0 ps-1" id="addPermissionSearch" placeholder="Search permissions..." style="font-size: 0.78rem;">
                                        <button class="btn btn-outline-secondary border-start-0" type="button" id="addClearSearch" style="font-size: 0.75rem; display: none;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Master Select All Strip -->
                            <div class="master-select-all-strip">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="addSelectAllPermissions">
                                    <label class="form-check-label" for="addSelectAllPermissions">
                                        Select All Permissions
                                    </label>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="text-muted small" style="font-size: 0.76rem;">Selected:</span>
                                    <span id="addSelectedCount" class="badge rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 0.75rem; background: var(--theme-accent, #c5a880); color: #fff;">0</span>
                                    <span class="text-muted small" style="font-size: 0.76rem;">/ <?php echo e($permissions->count()); ?></span>
                                </div>
                            </div>

                            <!-- Two-Pane Split Container (Flex layout with fixed Category Rail width to prevent truncation) -->
                            <div class="role-two-pane-container">
                                <!-- Left Category Rail -->
                                <div class="role-category-rail custom-scrollbar d-flex flex-column">
                                    <div class="p-2 border-bottom bg-white text-muted fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                        Categories (<?php echo e(count($groupedPermissions)); ?>)
                                    </div>
                                    <div class="category-nav-list">
                                        <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moduleKey => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $mKey = strtolower($moduleKey);
                                                $meta = $moduleMetadata[$mKey] ?? [
                                                    'name' => ucfirst($moduleKey),
                                                    'icon' => 'cog',
                                                    'description' => 'Module permissions'
                                                ];
                                            ?>
                                            <div class="category-nav-item <?php echo e($loop->first ? 'active' : ''); ?>"
                                                data-tab-module="<?php echo e($moduleKey); ?>"
                                                data-group="group-<?php echo e(Str::slug($moduleKey)); ?>"
                                                onclick="switchCategoryTab(this, 'add', '<?php echo e($moduleKey); ?>')">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center min-w-0">
                                                        <div class="category-icon me-2">
                                                            <i class="fas fa-<?php echo e($meta['icon'] ?? 'cog'); ?>"></i>
                                                        </div>
                                                        <span class="fw-semibold text-dark text-nowrap cat-label" style="font-size: 0.82rem;"><?php echo e($meta['name']); ?></span>
                                                    </div>
                                                    <span class="badge bg-white text-secondary border rounded-pill category-count-pill ms-1" style="font-size: 0.68rem; white-space: nowrap;" data-module="<?php echo e($moduleKey); ?>">
                                                        0/<?php echo e(count($modulePermissions)); ?>

                                                    </span>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>

                                <!-- Right Category Permissions Workspace -->
                                <div class="role-category-workspace custom-scrollbar d-flex flex-column">
                                    <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moduleKey => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $mKey = strtolower($moduleKey);
                                            $meta = $moduleMetadata[$mKey] ?? [
                                                'name' => ucfirst($moduleKey),
                                                'icon' => 'cog',
                                                'description' => 'Module permissions'
                                            ];
                                        ?>
                                        <div class="module-permission-pane <?php echo e($loop->first ? '' : 'd-none'); ?>" id="addModulePane<?php echo e($moduleKey); ?>" data-module="<?php echo e($moduleKey); ?>">
                                            <!-- Module Header Bar -->
                                            <div class="module-header-bar">
                                                <div class="d-flex align-items-center gap-3 overflow-hidden">
                                                    <div class="module-header-icon">
                                                        <i class="fas fa-<?php echo e($meta['icon'] ?? 'cog'); ?>"></i>
                                                    </div>
                                                    <div class="overflow-hidden">
                                                        <div class="fw-bold text-dark" style="font-size:.88rem; line-height:1.3;"><?php echo e($meta['name']); ?></div>
                                                        <div class="text-muted text-truncate" style="font-size:.71rem;"><?php echo e($meta['description'] ?? 'Granular access controls'); ?></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                    <button type="button" class="btn-select-module toggle-module-btn"
                                                        data-module="<?php echo e($moduleKey); ?>"
                                                        onclick="toggleCategoryPermissions('add', '<?php echo e($moduleKey); ?>')">
                                                        <i class="fas fa-check-double me-1"></i>Select All
                                                    </button>
                                                    <input class="form-check-input module-select-all d-none" type="checkbox" id="addModuleSelectAll<?php echo e($moduleKey); ?>" data-module="<?php echo e($moduleKey); ?>">
                                                </div>
                                            </div>

                                            <!-- Permission Cards 2-Col Grid -->
                                            <div class="row g-3">
                                                <?php $__currentLoopData = $modulePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if(!isset($permission->is_available) || $permission->is_available): ?>
                                                    <div class="col-md-6" data-group="group-<?php echo e(Str::slug($permission->group ?? 'ungrouped')); ?>">
                                                        <div class="permission-card"
                                                            data-perm-id="<?php echo e($permission->id); ?>"
                                                            onclick="const cb = this.querySelector('.permission-checkbox'); if (event.target !== cb && event.target.tagName !== 'LABEL') { cb.checked = !cb.checked; cb.dispatchEvent(new Event('change', { bubbles: true })); }">
                                                            <div class="d-flex align-items-start gap-2">
                                                                <input type="checkbox" class="form-check-input permission-checkbox mt-1"
                                                                    id="addPermission<?php echo e($permission->id); ?>"
                                                                    name="permissions[]" value="<?php echo e($permission->id); ?>"
                                                                    data-module="<?php echo e($moduleKey); ?>"
                                                                    data-permission-name="<?php echo e($permission->name); ?>"
                                                                    title="<?php echo e($permission->description ?? $permission->name); ?>">
                                                                <div class="flex-grow-1 min-w-0 overflow-hidden">
                                                                    <label class="form-check-label cursor-pointer mb-0 d-block w-100" for="addPermission<?php echo e($permission->id); ?>">
                                                                        <div class="permission-name mb-1">
                                                                            <?php echo e(\App\Services\PermissionService::getPermissionLabel($permission->name)); ?>

                                                                        </div>
                                                                        <div class="role-screen-badge-row">
                                                                            <?php
                                                                                $screenName = \App\Services\PermissionService::getPermissionScreen($permission->name);
                                                                            ?>
                                                                            <span class="role-screen-pill" title="Screen: <?php echo e($screenName); ?>">
                                                                                <i class="fas fa-desktop"></i>
                                                                                <span class="screen-name"><?php echo e($screenName); ?></span>
                                                                            </span>
                                                                        </div>
                                                                        <div class="permission-code-row">
                                                                            <code class="permission-code"><?php echo e($permission->name); ?></code>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    <!-- No Permissions Found (Add Modal) -->
                                    <div class="text-center py-5 d-none" id="addNoPermissionsFound">
                                        <i class="fas fa-search fa-2x mb-3" style="color:rgba(197,168,128,.4);"></i>
                                        <h6 class="fw-semibold text-muted">No permissions match your search</h6>
                                        <p class="small text-muted mb-0">Try clearing or adjusting your search keywords</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                    <div class="text-muted small" style="font-size: 0.76rem;">
                        <i class="fas fa-info-circle me-1" style="color: #8c6d42;"></i>Check permissions to grant access to specific routes and views.
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary px-3 py-1.5 rounded-pill fw-semibold" data-bs-dismiss="modal" style="font-size: 0.82rem;">
                            <i class="fas fa-times me-1.5"></i>Cancel
                        </button>
                        <button type="submit" class="btn px-4 py-1.5 rounded-pill fw-semibold shadow-xs text-white" style="font-size: 0.82rem; background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%); border: 1px solid var(--theme-accent, #c5a880);">
                            <span class="spinner-border spinner-border-sm d-none me-1.5" role="status" aria-hidden="true"></span>
                            <i class="fas fa-check me-1.5"></i>Create Role
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <form id="editRoleForm" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" method="POST"
                action="<?php echo e(route($routePrefix . '.update', ['role' => '__ROLE_ID__'])); ?>" novalidate>
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="role_id" value="">

                <!-- Modal Header -->
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-xs" style="width: 44px; height: 44px; min-width: 44px; background: rgba(197, 168, 128, 0.16); color: #8c6d42; font-size: 1.15rem;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0 fs-5" id="editRoleModalLabel">Edit Role Configuration</h5>
                            <small class="text-muted" style="font-size: 0.78rem;">Modify role properties, active status, and granular screen permissions</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-0">
                    <div class="role-modal-layout">
                        <!-- Left Column - Basic Information & Metrics -->
                        <div class="role-modal-left-col">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="text-uppercase fw-bold text-secondary mb-0 d-flex align-items-center" style="font-size: 0.78rem; letter-spacing: 0.6px;">
                                    <i class="fas fa-id-badge me-2" style="color: #8c6d42;"></i>Role Identity
                                </h6>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill fw-semibold" id="roleStatusBadge" style="font-size: 0.7rem;">
                                    <i class="fas fa-check-circle me-1"></i>Active
                                </span>
                            </div>

                            <!-- Protected System Role Notice Banner -->
                            <div id="editProtectedRoleBanner" class="alert p-2.5 rounded-3 mb-3 d-none" style="background: rgba(197, 168, 128, 0.12); border: 1px solid rgba(197, 168, 128, 0.3); font-size: 0.74rem;">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-shield-alt mt-0.5" style="color: #8c6d42; font-size: 0.88rem;"></i>
                                    <div>
                                        <strong class="d-block" style="color: #7a5c32;">Default System Role</strong>
                                        <span class="text-muted" style="font-size: 0.7rem;">This core system role is protected. Its key name cannot be modified and it cannot be deleted.</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="editRoleName" class="form-label small fw-semibold text-dark mb-1 d-flex align-items-center justify-content-between">
                                    <span>System Name / Key <span class="text-danger">*</span></span>
                                    <small class="text-muted font-monospace" style="font-size: 0.68rem;">a-z, 0-9, _</small>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white text-muted border-end-0">
                                        <i class="fas fa-tag"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1"
                                        id="editRoleName" name="name" required pattern="[a-z0-9_]+"
                                        title="Only lowercase letters, numbers, and underscores are allowed"
                                        placeholder="e.g. salon_manager">
                                </div>
                                <div class="invalid-feedback">Please enter a valid role name.</div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex align-items-center justify-content-between p-2.5 bg-white rounded-3 border">
                                    <div>
                                        <div class="fw-semibold text-dark small">Role Status</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">Allow staff assignment</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-semibold px-2 py-0.5 status-text" style="font-size: 0.72rem;">Active</span>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" id="editRoleStatus" name="status"
                                                value="1" role="switch" style="width: 2.2em; height: 1.15em; cursor: pointer;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="editRoleDescription" class="form-label small fw-semibold text-dark mb-1">
                                    Description <span class="text-muted fw-normal">(Optional)</span>
                                </label>
                                <textarea class="form-control bg-white" id="editRoleDescription"
                                    name="description" rows="3" maxlength="1000"
                                    placeholder="Describe the purpose and responsibilities of this role..."></textarea>
                                <div class="form-text text-muted" style="font-size: 0.7rem;">Max 1000 characters</div>
                            </div>

                            <!-- Role Live Stats Mini-Card -->
                            <div class="card border rounded-3 bg-white p-3 mb-3 shadow-none">
                                <div class="text-uppercase text-muted fw-bold mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Role Live Statistics</div>
                                <div class="row g-2 text-center">
                                    <div class="col-6">
                                        <div class="p-2 rounded-2 bg-light border">
                                            <small class="text-muted d-block" style="font-size: 0.68rem;">Assigned Users</small>
                                            <span class="h5 fw-bold text-dark mb-0" id="roleUsersCount">0</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 rounded-2 bg-light border">
                                            <small class="text-muted d-block" style="font-size: 0.68rem;">Permissions</small>
                                            <span class="h5 fw-bold mb-0" id="rolePermissionsCount" style="color: #8c6d42;">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-none">
                                    <span id="roleUsersCountText">0</span>
                                </div>
                            </div>

                            <div id="editRoleFormErrors" class="alert alert-danger d-none mt-3" style="font-size: 0.78rem;"></div>
                        </div>

                        <!-- Right Column - Two-Pane Permissions Explorer -->
                        <div class="role-modal-right-col">
                            <!-- Top Toolbar -->
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-2 mb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="text-uppercase fw-bold text-dark mb-0 d-flex align-items-center" style="font-size: 0.78rem; letter-spacing: 0.6px;">
                                        <i class="fas fa-key me-2" style="color: #8c6d42;"></i>Module Permissions
                                    </h6>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                        <?php echo e($permissions->count()); ?> Available
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="input-group input-group-sm" style="width: 220px;">
                                        <span class="input-group-text bg-light border-end-0 text-muted">
                                            <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0 ps-1" id="permissionSearch" placeholder="Search permissions..." style="font-size: 0.78rem;">
                                        <button class="btn btn-outline-secondary border-start-0" type="button" id="clearSearch" style="font-size: 0.75rem; display: none;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Master Select All Strip -->
                            <div class="master-select-all-strip">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllPermissions">
                                    <label class="form-check-label" for="selectAllPermissions">
                                        Select All Permissions
                                    </label>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="text-muted small" style="font-size: 0.76rem;">Selected:</span>
                                    <span id="selectedCount" class="badge rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 0.75rem; background: var(--theme-accent, #c5a880); color: #fff;">0</span>
                                    <span class="text-muted small" style="font-size: 0.76rem;">/ <?php echo e($permissions->count()); ?></span>
                                </div>
                            </div>

                            <!-- Two-Pane Split Container (Flex layout with fixed Category Rail width to prevent truncation) -->
                            <div class="role-two-pane-container">
                                <!-- Left Category Rail -->
                                <div class="role-category-rail category-rail custom-scrollbar d-flex flex-column">
                                    <div class="p-2 border-bottom bg-white text-muted fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                        Categories (<?php echo e(count($groupedPermissions)); ?>)
                                    </div>
                                    <div class="category-nav-list">
                                        <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moduleKey => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $mKey = strtolower($moduleKey);
                                                $meta = $moduleMetadata[$mKey] ?? [
                                                    'name' => ucfirst($moduleKey),
                                                    'icon' => 'cog',
                                                    'description' => 'Module permissions'
                                                ];
                                            ?>
                                            <div class="category-nav-item <?php echo e($loop->first ? 'active' : ''); ?>"
                                                data-tab-module="<?php echo e($moduleKey); ?>"
                                                data-group="group-<?php echo e(Str::slug($moduleKey)); ?>"
                                                onclick="switchCategoryTab(this, 'edit', '<?php echo e($moduleKey); ?>')">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center min-w-0">
                                                        <div class="category-icon me-2">
                                                            <i class="fas fa-<?php echo e($meta['icon'] ?? 'cog'); ?>"></i>
                                                        </div>
                                                        <span class="fw-semibold text-dark text-nowrap cat-label" style="font-size: 0.82rem;"><?php echo e($meta['name']); ?></span>
                                                    </div>
                                                    <span class="badge bg-white text-secondary border rounded-pill category-count-pill ms-1" style="font-size: 0.68rem; white-space: nowrap;" data-module="<?php echo e($moduleKey); ?>">
                                                        0/<?php echo e(count($modulePermissions)); ?>

                                                    </span>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>

                                <!-- Right Category Permissions Workspace -->
                                <div class="role-category-workspace category-workspace custom-scrollbar d-flex flex-column">
                                    <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moduleKey => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $mKey = strtolower($moduleKey);
                                            $meta = $moduleMetadata[$mKey] ?? [
                                                'name' => ucfirst($moduleKey),
                                                'icon' => 'cog',
                                                'description' => 'Module permissions'
                                            ];
                                        ?>
                                        <div class="module-permission-pane <?php echo e($loop->first ? '' : 'd-none'); ?>" id="editModulePane<?php echo e($moduleKey); ?>" data-module="<?php echo e($moduleKey); ?>">
                                            <!-- Module Header Bar -->
                                            <div class="module-header-bar">
                                                <div class="d-flex align-items-center gap-3 overflow-hidden">
                                                    <div class="module-header-icon">
                                                        <i class="fas fa-<?php echo e($meta['icon'] ?? 'cog'); ?>"></i>
                                                    </div>
                                                    <div class="overflow-hidden">
                                                        <div class="fw-bold text-dark" style="font-size:.88rem; line-height:1.3;"><?php echo e($meta['name']); ?></div>
                                                        <div class="text-muted text-truncate" style="font-size:.71rem;"><?php echo e($meta['description'] ?? 'Granular access controls'); ?></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                    <button type="button" class="btn-select-module toggle-module-btn"
                                                        data-module="<?php echo e($moduleKey); ?>"
                                                        onclick="toggleCategoryPermissions('edit', '<?php echo e($moduleKey); ?>')">
                                                        <i class="fas fa-check-double me-1"></i>Select All
                                                    </button>
                                                    <input class="form-check-input module-select-all d-none" type="checkbox" id="editModuleSelectAll<?php echo e($moduleKey); ?>" data-module="<?php echo e($moduleKey); ?>">
                                                </div>
                                            </div>

                                            <!-- Permission Cards 2-Col Grid -->
                                            <div class="row g-3">
                                                <?php $__currentLoopData = $modulePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if(!isset($permission->is_available) || $permission->is_available): ?>
                                                    <div class="col-md-6" data-group="group-<?php echo e(Str::slug($permission->group ?? 'ungrouped')); ?>">
                                                        <div class="permission-card"
                                                            data-perm-id="<?php echo e($permission->id); ?>"
                                                            onclick="const cb = this.querySelector('.permission-checkbox'); if (event.target !== cb && event.target.tagName !== 'LABEL') { cb.checked = !cb.checked; cb.dispatchEvent(new Event('change', { bubbles: true })); }">
                                                            <div class="d-flex align-items-start gap-2">
                                                                <input type="checkbox" class="form-check-input permission-checkbox mt-1"
                                                                    id="editPermission<?php echo e($permission->id); ?>"
                                                                    name="permissions[]" value="<?php echo e($permission->id); ?>"
                                                                    data-module="<?php echo e($moduleKey); ?>"
                                                                    data-permission-name="<?php echo e($permission->name); ?>"
                                                                    title="<?php echo e($permission->description ?? $permission->name); ?>">
                                                                <div class="flex-grow-1 min-w-0 overflow-hidden">
                                                                    <label class="form-check-label cursor-pointer mb-0 d-block w-100" for="editPermission<?php echo e($permission->id); ?>">
                                                                        <div class="permission-name mb-1">
                                                                            <?php echo e(\App\Services\PermissionService::getPermissionLabel($permission->name)); ?>

                                                                        </div>
                                                                        <div class="role-screen-badge-row">
                                                                            <?php
                                                                                $screenName = \App\Services\PermissionService::getPermissionScreen($permission->name);
                                                                            ?>
                                                                            <span class="role-screen-pill" title="Screen: <?php echo e($screenName); ?>">
                                                                                <i class="fas fa-desktop"></i>
                                                                                <span class="screen-name"><?php echo e($screenName); ?></span>
                                                                            </span>
                                                                        </div>
                                                                        <div class="permission-code-row">
                                                                            <code class="permission-code"><?php echo e($permission->name); ?></code>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    <div class="text-center py-5 d-none" id="noPermissionsFound">
                                        <i class="fas fa-search fa-2x mb-3" style="color:rgba(197,168,128,.4);"></i>
                                        <h6 class="fw-semibold text-muted">No permissions match your search</h6>
                                        <p class="small text-muted mb-0">Try clearing or adjusting your search keywords</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-link text-danger p-0 fw-semibold text-decoration-none" id="deleteRoleBtn" style="font-size: 0.82rem;">
                            <i class="far fa-trash-alt me-1"></i>Delete Role
                        </button>
                        <span class="text-muted small d-none" id="editRoleProtectedNotice" style="font-size: 0.78rem;">
                            <i class="fas fa-lock me-1 text-muted"></i>Default System Role (Protected)
                        </span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary px-3 py-1.5 rounded-pill fw-semibold" data-bs-dismiss="modal" style="font-size: 0.82rem;">
                            <i class="fas fa-times me-1.5"></i>Cancel
                        </button>
                        <button type="submit" class="btn px-4 py-1.5 rounded-pill fw-semibold shadow-xs text-white" style="font-size: 0.82rem; background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%); border: 1px solid var(--theme-accent, #c5a880);">
                            <span class="spinner-border spinner-border-sm d-none me-1.5" role="status" aria-hidden="true"></span>
                            <i class="fas fa-save me-1.5"></i>Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Role Templates Modal -->
    <div class="modal fade" id="roleTemplatesModal" tabindex="-1" aria-labelledby="roleTemplatesModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content overflow-hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="roleTemplatesModalLabel">Role Templates</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card h-100 template-card" data-template="manager">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-user-tie me-2 text-primary"></i>
                                        Manager
                                    </h5>
                                    <p class="card-text">Full access to all system features with user management
                                        capabilities.</p>
                                    <div class="template-permissions">
                                        <span class="badge bg-light text-dark">User Management</span>
                                        <span class="badge bg-light text-dark">Role Management</span>
                                        <span class="badge bg-light text-dark">All Permissions</span>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <button type="button" class="btn btn-primary w-100 use-template"
                                        data-template="manager">
                                        Use Template
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 template-card" data-template="staff">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-user me-2 text-white"></i>
                                        Staff
                                    </h5>
                                    <p class="card-text">Standard access to core system features for daily operations.</p>
                                    <div class="template-permissions">
                                        <span class="badge bg-light text-dark">View Reports</span>
                                        <span class="badge bg-light text-dark">Basic Operations</span>
                                        <span class="badge bg-light text-dark">Limited Access</span>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <button type="button" class="btn btn-primary w-100 use-template" data-template="staff">
                                        Use Template
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 template-card" data-template="pos_staff">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-cash-register me-2 text-info"></i>
                                        POS Staff
                                    </h5>
                                    <p class="card-text">Access to point of sale and basic inventory management.</p>
                                    <div class="template-permissions">
                                        <span class="badge bg-light text-dark">POS Access</span>
                                        <span class="badge bg-light text-dark">Basic Inventory</span>
                                        <span class="badge bg-light text-dark">Sales Reports</span>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <button type="button" class="btn btn-primary w-100 use-template"
                                        data-template="pos_staff">
                                        Use Template
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 template-card" data-template="inventory_staff">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-boxes me-2 text-warning"></i>
                                        Inventory Staff
                                    </h5>
                                    <p class="card-text">Full access to inventory management and stock control.</p>
                                    <div class="template-permissions">
                                        <span class="badge bg-light text-dark">Inventory Management</span>
                                        <span class="badge bg-light text-dark">Stock Control</span>
                                        <span class="badge bg-light text-dark">Reports</span>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <button type="button" class="btn btn-primary w-100 use-template"
                                        data-template="inventory_staff">
                                        Use Template
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Manage Users Modal -->
    <div class="modal fade" id="manageUsersModal" tabindex="-1" aria-labelledby="manageUsersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content overflow-hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="manageUsersModalLabel">Manage Role Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Current Users</h6>
                                    <button type="button" class="btn btn-primary btn-sm" id="addUserToRole">
                                        <i class="fas fa-plus me-2"></i>Add User
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover" id="roleUsersTable">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Users will be loaded here dynamically -->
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
    </div>

    <!-- Add User to Role Modal -->
    <div class="modal fade" id="addUserToRoleModal" tabindex="-1" aria-labelledby="addUserToRoleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content overflow-hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserToRoleModalLabel">Add User to Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="userSearch" class="form-label">Search Users</label>
                        <input type="text" class="form-control" id="userSearch" placeholder="Search by name or email...">
                    </div>
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-hover" id="availableUsersTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Available users will be loaded here dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Remove User Confirmation Modal -->
    <div class="modal fade" id="removeUserConfirmModal" tabindex="-1" aria-labelledby="removeUserConfirmModalLabel"
        aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content overflow-hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="removeUserConfirmModalLabel">Confirm User Removal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        tabindex="-1"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove this user from the role?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" tabindex="-1">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmRemoveUser" tabindex="1">
                        <i class="fas fa-user-minus me-2"></i>Remove User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Role Confirmation Modal -->
    <div class="modal fade" id="deleteRoleConfirmModal" tabindex="-1" aria-labelledby="deleteRoleConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow overflow-hidden">
                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title" id="deleteRoleConfirmModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Confirm Role Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Are you sure you want to delete the role "<span id="deleteRoleName"
                            class="fw-bold"></span>"?</p>
                    <p class="text-danger mt-2 mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteRole">
                        <i class="fas fa-trash-alt me-2"></i>Delete Role
                    </button>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
    <!-- Role Management JavaScript -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/roles.js']); ?>
    <script>
        function switchCategoryTab(tabEl, prefix, moduleKey) {
            const modal = tabEl.closest('.modal');
            if (!modal) return;

            // Deactivate all nav items in this modal
            modal.querySelectorAll('.category-nav-item').forEach(el => {
                el.classList.remove('active', 'bg-white', 'shadow-xs');
                el.classList.add('bg-transparent');
            });

            // Activate clicked item
            tabEl.classList.add('active', 'bg-white', 'shadow-xs');
            tabEl.classList.remove('bg-transparent');

            // Hide all panes in this modal
            modal.querySelectorAll('.module-permission-pane').forEach(pane => {
                pane.classList.add('d-none');
            });

            // Show active pane
            const targetPane = modal.querySelector('#' + prefix + 'ModulePane' + moduleKey);
            if (targetPane) {
                targetPane.classList.remove('d-none');
            }

            // Always ensure empty state is hidden when a category tab is selected
            const emptyState = modal.querySelector('#' + (prefix === 'add' ? 'addNoPermissionsFound' : 'noPermissionsFound'));
            if (emptyState) {
                emptyState.classList.add('d-none');
            }
        }

        function toggleCategoryPermissions(prefix, moduleKey) {
            const modal = document.querySelector(prefix === 'add' ? '#addRoleModal' : '#editRoleModal');
            if (!modal) return;

            const checkboxes = modal.querySelectorAll('.permission-checkbox[data-module="' + moduleKey + '"]');
            if (!checkboxes.length) return;

            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            const newChecked = !allChecked;

            checkboxes.forEach(cb => {
                cb.checked = newChecked;
                cb.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }

        function updateCategoryCounters(modal, moduleKey) {
            if (!modal || !moduleKey) return;
            const totalCheckboxes = modal.querySelectorAll('.permission-checkbox[data-module="' + moduleKey + '"]');
            const checkedCheckboxes = modal.querySelectorAll('.permission-checkbox[data-module="' + moduleKey + '"]:checked');
            const pill = modal.querySelector('.category-count-pill[data-module="' + moduleKey + '"]');
            const toggleBtn = modal.querySelector('.toggle-module-btn[data-module="' + moduleKey + '"]');

            if (pill) {
                pill.textContent = checkedCheckboxes.length + '/' + totalCheckboxes.length;
                if (checkedCheckboxes.length === totalCheckboxes.length && totalCheckboxes.length > 0) {
                    pill.className = 'badge bg-success-subtle text-success border border-success-subtle rounded-pill category-count-pill fw-bold';
                    pill.style.cssText = 'font-size: 0.68rem;';
                } else if (checkedCheckboxes.length > 0) {
                    pill.className = 'badge rounded-pill category-count-pill fw-semibold';
                    pill.style.cssText = 'font-size: 0.68rem; background: rgba(197, 168, 128, 0.18) !important; color: #8c6d42 !important; border: 1px solid rgba(197, 168, 128, 0.35) !important;';
                } else {
                    pill.className = 'badge bg-white text-secondary border rounded-pill category-count-pill';
                    pill.style.cssText = 'font-size: 0.68rem;';
                }
            }

            if (toggleBtn) {
                if (checkedCheckboxes.length === totalCheckboxes.length && totalCheckboxes.length > 0) {
                    toggleBtn.innerHTML = '<i class="fas fa-times me-1"></i>Clear All';
                    toggleBtn.className = 'btn btn-xs btn-outline-secondary rounded-pill px-3 py-1.5 toggle-module-btn fw-semibold';
                    toggleBtn.style.cssText = '';
                } else {
                    toggleBtn.innerHTML = '<i class="fas fa-check-double me-1"></i>Select All';
                    toggleBtn.className = 'btn btn-xs rounded-pill px-3 py-1.5 toggle-module-btn fw-semibold';
                    toggleBtn.style.cssText = 'border: 1px solid var(--theme-accent, #c5a880); color: #8c6d42; background: #ffffff;';
                }
            }
        }

        function refreshAllCategoryCounters(modal) {
            if (!modal) return;
            modal.querySelectorAll('.category-nav-item').forEach(item => {
                const mod = item.dataset.tabModule;
                if (mod) {
                    updateCategoryCounters(modal, mod);
                }
            });

            // Sync permission card visual highlight
            modal.querySelectorAll('.permission-checkbox').forEach(cb => {
                const card = cb.closest('.permission-card');
                if (card) {
                    card.classList.toggle('is-checked', cb.checked);
                }
            });
        }
        window.refreshAllCategoryCounters = refreshAllCategoryCounters;

        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('change', function(e) {
                if (e.target && e.target.classList.contains('permission-checkbox')) {
                    const modal = e.target.closest('.modal');
                    if (modal) {
                        const card = e.target.closest('.permission-card');
                        if (card) {
                            card.classList.toggle('is-checked', e.target.checked);
                        }
                        updateCategoryCounters(modal, e.target.dataset.module);
                    }
                }
            });

            ['addRoleModal', 'editRoleModal'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('shown.bs.modal', function() {
                        // Reset search and empty states on modal open
                        const searchIn = el.querySelector('#permissionSearch, #addPermissionSearch');
                        if (searchIn) searchIn.value = '';
                        const clearBtn = el.querySelector('#clearSearch, #addClearSearch');
                        if (clearBtn) clearBtn.style.display = 'none';
                        const emptyMsg = el.querySelector('#noPermissionsFound, #addNoPermissionsFound');
                        if (emptyMsg) emptyMsg.classList.add('d-none');

                        // Show all cards that might have been filtered out
                        el.querySelectorAll('.col-md-6[data-group]').forEach(col => {
                            col.style.display = '';
                        });
                        el.querySelectorAll('.category-nav-item').forEach(nav => {
                            nav.style.display = '';
                        });

                        refreshAllCategoryCounters(el);
                    });
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>