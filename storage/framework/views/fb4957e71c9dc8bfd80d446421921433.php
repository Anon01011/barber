<?php $__env->startSection('title', 'Staff Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-1 text-staff">Staff Management</h2>
                <p class="text-muted mb-0">Manage your salon staff members and their roles</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="<?php echo e(route('admin.staff.schedules')); ?>" class="btn btn-outline-secondary px-3 py-1.5 rounded-pill fw-semibold shadow-xs"
                    style="border: 1px solid var(--theme-accent, #c5a880); color: #8c6d42; background: #fff;">
                    <i class="fas fa-calendar-week me-2"></i>View Schedules
                </a>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('staff.create')): ?>
                <button type="button" class="btn px-3 py-1.5 rounded-pill fw-semibold shadow-xs text-white"
                    style="background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%); border: 1px solid var(--theme-accent, #c5a880);"
                    data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    <i class="fas fa-plus me-2"></i>Add New Staff
                </button>
                <?php endif; ?>
            </div>
        </div>



        <!-- Content Card -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="row g-3 align-items-center justify-content-between">
                    <div class="col-12 col-md-auto">
                        <h5 class="card-title mb-0 text-staff">Staff List</h5>
                    </div>
                    <div class="col-12 col-md-auto">
                        <form action="<?php echo e(route('admin.staff.index')); ?>" method="GET" class="d-flex gap-2">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Search staff..." value="<?php echo e(request('search')); ?>">
                            </div>
                            <select name="status" class="form-select form-select-sm" style="width: auto;"
                                onchange="this.form.submit()">
                                <option value="">All Status</option>
                                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Active</option>
                                <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Inactive
                                </option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Staff Member</th>
                                <th class="py-3 text-muted small fw-bold text-uppercase">Contact</th>
                                <th class="py-3 text-muted small fw-bold text-uppercase">Role</th>
                                <th class="py-3 text-muted small fw-bold text-uppercase">Status</th>
                                <th class="px-4 py-3 text-end text-muted small fw-bold text-uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                <div class="avatar-title rounded-circle bg-primary text-white shadow-sm">
                                                    <?php echo e(collect(explode(' ', $member->name))->map(fn($s) => strtoupper(substr($s, 0, 1)))->take(2)->join('')); ?>

                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark"><?php echo e($member->name); ?></h6>
                                                <small class="text-muted" style="font-size: 0.75rem;">ID:
                                                    #<?php echo e($member->staff_id ?? $member->id); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex flex-column">
                                            <span class="text-dark small"><i
                                                    class="fas fa-envelope me-2 text-muted"></i><?php echo e($member->email ? \App\Helpers\CustomerDataHelper::getMaskedStaffEmail($member) : 'No Email'); ?></span>
                                            <?php if($member->phone): ?>
                                                <span class="text-muted small mt-1"><i
                                                        class="fas fa-phone me-2 text-muted"></i><?php echo e(\App\Helpers\CustomerDataHelper::getMaskedStaffPhone($member)); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <?php
                                            $primaryRole = $member->roles->where('name', '!=', 'employee')->first() ?? $member->roles->first();
                                        ?>
                                        <?php if($primaryRole): ?>
                                            <span class="badge bg-light text-dark border fw-normal"><?php echo e(ucfirst(str_replace('_', ' ', $primaryRole->name))); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border fw-normal">Staff</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3">
                                        <?php if($member->status == 'active'): ?>
                                            <span
                                                class="badge bg-success-subtle text-white border border-success-subtle rounded-pill px-3">Active</span>
                                        <?php else: ?>
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="btn-group">
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('staff.edit')): ?>
                                            <button class="btn btn-sm btn-light text-muted"
                                                onclick="editStaff(<?php echo e($member->id); ?>)" data-bs-toggle="tooltip"
                                                title="Edit Details">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('staff.manage_schedule')): ?>
                                            <button class="btn btn-sm btn-light text-muted"
                                                onclick="manageSchedule(<?php echo e($member->id); ?>, '<?php echo e($member->name); ?>')"
                                                data-bs-toggle="tooltip" title="Manage Schedule">
                                                <i class="fas fa-calendar-alt"></i>
                                            </button>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('staff.delete')): ?>
                                            <form action="<?php echo e(route('admin.staff.destroy', $member->id)); ?>" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this staff member?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-light text-danger"
                                                    data-bs-toggle="tooltip" title="Delete Staff">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                                            <p class="mb-0">No staff members found.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if($staff->hasPages()): ?>
                <div class="card-footer bg-white border-top-0 py-3">
                    <?php echo e($staff->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Staff Modal -->
    <div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form action="<?php echo e(route('admin.staff.store')); ?>" method="POST" id="addStaffForm" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" autocomplete="off">
                <?php echo csrf_field(); ?>
                <!-- Modal Header -->
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-xs"
                            style="width: 44px; height: 44px; min-width: 44px; background: rgba(197, 168, 128, 0.16); color: #8c6d42; font-size: 1.15rem;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0 fs-5" id="addStaffModalLabel">Add New Staff Member</h5>
                            <small class="text-muted" style="font-size: 0.78rem;">Configure personal details, compensation, portal credentials, and service capabilities</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body with Scrollable Area -->
                <div class="modal-body p-4 custom-scrollbar" style="max-height: calc(100vh - 190px); overflow-y: auto;">
                        <!-- Section 1: Staff Identity -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="rounded-2 d-inline-flex align-items-center justify-content-center"
                                    style="width: 24px; height: 24px; background: rgba(197, 168, 128, 0.18); color: #8c6d42; font-size: 0.75rem;">
                                    <i class="fas fa-user"></i>
                                </span>
                                <h6 class="text-uppercase fw-bold text-secondary mb-0" style="font-size: 0.76rem; letter-spacing: 0.5px;">Staff Identity</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter staff member's full name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Phone Number</label>
                                    <div class="input-group">
                                        <input type="text" name="phone" id="create_phone" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="Mobile number" value="<?php echo e(old('phone')); ?>">
                                        <input type="hidden" name="country_code" value="+974">
                                    </div>
                                    <div id="create_phone_feedback" class="small mt-1" style="font-size: 0.72rem; display: none;"></div>
                                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Branch / Location</label>
                                    <select name="branch_id" class="form-select">
                                        <option value="">Select Branch (Optional)</option>
                                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Account Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="active" selected>Active (Available for appointments)</option>
                                        <option value="inactive">Inactive (Suspended)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-dark mb-1">Physical Address <span class="text-muted fw-normal">(Optional)</span></label>
                                    <textarea name="address" class="form-control" rows="2" placeholder="Street address, apartment, city..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Role & Commission Profile -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="rounded-2 d-inline-flex align-items-center justify-content-center"
                                    style="width: 24px; height: 24px; background: rgba(197, 168, 128, 0.18); color: #8c6d42; font-size: 0.75rem;">
                                    <i class="fas fa-id-badge"></i>
                                </span>
                                <h6 class="text-uppercase fw-bold text-secondary mb-0" style="font-size: 0.76rem; letter-spacing: 0.5px;">Role & Compensation</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Assigned Role <span class="text-danger">*</span></label>
                                    <select name="role" id="create_role" class="form-select" required>
                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($role->name); ?>" <?php echo e($role->name == 'employee' ? 'selected' : ''); ?>>
                                                <?php echo e(ucfirst(str_replace('_', ' ', $role->name))); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Commission Profile</label>
                                    <select name="commission_profile_id" class="form-select">
                                        <option value="">No Commission Profile</option>
                                        <?php $__currentLoopData = \App\Models\CommissionProfile::where('salon_id', auth()->user()->salon_id)->where('is_active', true)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($profile->id); ?>"><?php echo e($profile->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Staff Portal Access & Credentials -->
                        <div class="mb-4">
                            <div class="p-3 rounded-3 border" style="background: linear-gradient(135deg, #fdfbf7 0%, #f7f4ed 100%); border-color: rgba(197, 168, 128, 0.3) !important;">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 40px; height: 40px; min-width: 40px; background: rgba(197, 168, 128, 0.2); color: #8c6d42; font-size: 1rem;">
                                            <i class="fas fa-key"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark mb-0.5" style="font-size: 0.88rem;">Allow Staff Portal Login</div>
                                            <small class="text-muted d-block" style="font-size: 0.75rem; line-height: 1.35;">Enable dashboard and mobile app access for this staff member</small>
                                        </div>
                                    </div>
                                    <div class="form-check form-switch mb-0 ms-3">
                                        <input class="form-check-input" type="checkbox" id="create_allow_login" name="allow_login" value="1"
                                            onchange="toggleCreateLoginFields()" role="switch" style="width: 2.3em; height: 1.2em; cursor: pointer;">
                                    </div>
                                </div>
                                <div class="login-field mt-3 pt-3 border-top" style="display: none; border-color: rgba(197, 168, 128, 0.2) !important;">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold text-dark mb-1">Email Address <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white text-muted border-end-0"><i class="fas fa-envelope"></i></span>
                                                <input type="email" name="email" id="create_email" class="form-control border-start-0 ps-1" placeholder="staff.member@example.com">
                                            </div>
                                            <div id="create_email_feedback" class="small mt-1" style="font-size: 0.72rem; display: none;"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold text-dark mb-1">Account Password <span class="text-danger">*</span></label>
                                            <input type="password" name="password" id="create_password" class="form-control" placeholder="••••••••">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold text-dark mb-1">Confirm Password <span class="text-danger">*</span></label>
                                            <input type="password" name="password_confirmation" id="create_password_confirmation" class="form-control" placeholder="••••••••">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Assign Services -->
                        <div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center"
                                        style="width: 24px; height: 24px; background: rgba(197, 168, 128, 0.18); color: #8c6d42; font-size: 0.75rem;">
                                        <i class="fas fa-cut"></i>
                                    </span>
                                    <h6 class="text-uppercase fw-bold text-secondary mb-0" style="font-size: 0.76rem; letter-spacing: 0.5px;">Assign Services</h6>
                                    <span class="badge rounded-pill ms-1" id="create_services_counter" style="font-size: 0.7rem; background: rgba(197, 168, 128, 0.2); color: #8c6d42;">0 of <?php echo e(count($services)); ?> selected</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-xs rounded-pill px-2.5 py-1 fw-semibold"
                                        style="border: 1px solid var(--theme-accent, #c5a880); color: #8c6d42; background: #fff;"
                                        onclick="toggleAllServices('create_services_container', true)">
                                        <i class="fas fa-check-double me-1"></i>Select All
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2.5 py-1 fw-semibold"
                                        onclick="toggleAllServices('create_services_container', false)">
                                        <i class="fas fa-times me-1"></i>Deselect All
                                    </button>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1" placeholder="Filter services..."
                                        onkeyup="filterServices(this, 'create_services_container')" style="font-size: 0.8rem;">
                                </div>
                            </div>
                            <div class="border rounded-3 p-2.5 bg-light custom-scrollbar" style="max-height: 175px; overflow-y: auto;">
                                <div class="row g-2" id="create_services_container">
                                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6 service-item">
                                            <div class="p-2 bg-white rounded-2 border d-flex align-items-center gap-2 shadow-xs cursor-pointer h-100 service-select-card"
                                                onclick="if(event.target.tagName !== 'INPUT' && event.target.tagName !== 'LABEL') { const cb = this.querySelector('input'); cb.checked = !cb.checked; }">
                                                <input class="form-check-input mt-0 ms-1" type="checkbox" name="services[]" value="<?php echo e($service->id); ?>"
                                                    id="create_service_<?php echo e($service->id); ?>" style="cursor: pointer;">
                                                <label class="form-check-label small fw-medium text-dark mb-0 cursor-pointer text-truncate" for="create_service_<?php echo e($service->id); ?>" style="font-size: 0.8rem;">
                                                    <?php echo e($service->name); ?>

                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                        <div class="text-muted small" style="font-size: 0.76rem;">
                            <i class="fas fa-info-circle me-1" style="color: #8c6d42;"></i>Staff member will receive access immediately upon creation
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary px-3 py-1.5 rounded-pill fw-semibold" data-bs-dismiss="modal" style="font-size: 0.82rem;">
                                <i class="fas fa-times me-1.5"></i>Cancel
                            </button>
                            <button type="submit" id="create_staff_submit_btn" class="btn px-4 py-1.5 rounded-pill fw-semibold shadow-xs text-white"
                                style="font-size: 0.82rem; background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%); border: 1px solid var(--theme-accent, #c5a880);">
                                <i class="fas fa-check me-1.5"></i>Create Staff Member
                            </button>
                        </div>
                    </div>
            </form>
        </div>
    </div>

    <!-- Edit Staff Modal -->
    <div class="modal fade" id="editStaffModal" tabindex="-1" aria-labelledby="editStaffModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form id="editStaffForm" method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" autocomplete="off">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <!-- Modal Header -->
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-xs"
                            style="width: 44px; height: 44px; min-width: 44px; background: rgba(197, 168, 128, 0.16); color: #8c6d42; font-size: 1.15rem;">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0 fs-5" id="editStaffModalLabel">Edit Staff Details</h5>
                            <small class="text-muted" style="font-size: 0.78rem;">Modify staff credentials, roles, compensation, and assigned services</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body with Scrollable Area -->
                <div class="modal-body p-4 custom-scrollbar" style="max-height: calc(100vh - 190px); overflow-y: auto;">
                    <!-- Section 1: Staff Identity -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-2 d-inline-flex align-items-center justify-content-center"
                                style="width: 24px; height: 24px; background: rgba(197, 168, 128, 0.18); color: #8c6d42; font-size: 0.75rem;">
                                <i class="fas fa-user"></i>
                            </span>
                            <h6 class="text-uppercase fw-bold text-secondary mb-0" style="font-size: 0.76rem; letter-spacing: 0.5px;">Staff Identity</h6>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark mb-1">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark mb-1">Phone Number</label>
                                <div class="input-group">
                                    <input type="text" name="phone" id="edit_phone" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="Mobile number">
                                    <input type="hidden" name="country_code" value="+974">
                                </div>
                                <div id="edit_phone_feedback" class="small mt-1" style="font-size: 0.72rem; display: none;"></div>
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Branch / Location</label>
                                    <select name="branch_id" id="edit_branch" class="form-select">
                                        <option value="">Select Branch (Optional)</option>
                                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Account Status <span class="text-danger">*</span></label>
                                    <select name="status" id="edit_status" class="form-select" required>
                                        <option value="active">Active (Available for appointments)</option>
                                        <option value="inactive">Inactive (Suspended)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-dark mb-1">Physical Address <span class="text-muted fw-normal">(Optional)</span></label>
                                    <textarea name="address" id="edit_address" class="form-control" rows="2" placeholder="Street address, apartment, city..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Role & Commission Profile -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="rounded-2 d-inline-flex align-items-center justify-content-center"
                                    style="width: 24px; height: 24px; background: rgba(197, 168, 128, 0.18); color: #8c6d42; font-size: 0.75rem;">
                                    <i class="fas fa-id-badge"></i>
                                </span>
                                <h6 class="text-uppercase fw-bold text-secondary mb-0" style="font-size: 0.76rem; letter-spacing: 0.5px;">Role & Compensation</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Assigned Role <span class="text-danger">*</span></label>
                                    <select name="role" id="edit_role" class="form-select" required>
                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($role->name); ?>"><?php echo e(ucfirst(str_replace('_', ' ', $role->name))); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Commission Profile</label>
                                    <select name="commission_profile_id" id="edit_commission_profile_id" class="form-select">
                                        <option value="">No Commission Profile</option>
                                        <?php $__currentLoopData = \App\Models\CommissionProfile::where('salon_id', auth()->user()->salon_id)->where('is_active', true)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($profile->id); ?>"><?php echo e($profile->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Staff Portal Access & Credentials -->
                        <div class="mb-4">
                            <div class="p-3 rounded-3 border" style="background: linear-gradient(135deg, #fdfbf7 0%, #f7f4ed 100%); border-color: rgba(197, 168, 128, 0.3) !important;">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 40px; height: 40px; min-width: 40px; background: rgba(197, 168, 128, 0.2); color: #8c6d42; font-size: 1rem;">
                                            <i class="fas fa-key"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark mb-0.5" style="font-size: 0.88rem;">Allow Staff Portal Login</div>
                                            <small class="text-muted d-block" style="font-size: 0.75rem; line-height: 1.35;">Enable dashboard and mobile app access for this staff member</small>
                                        </div>
                                    </div>
                                    <div class="form-check form-switch mb-0 ms-3">
                                        <input class="form-check-input" type="checkbox" id="edit_allow_login" name="allow_login" value="1"
                                            onchange="toggleEditLoginFields()" role="switch" style="width: 2.3em; height: 1.2em; cursor: pointer;">
                                    </div>
                                </div>
                                <div class="edit-login-field mt-3 pt-3 border-top" style="display: none; border-color: rgba(197, 168, 128, 0.2) !important;">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold text-dark mb-1">Email Address <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white text-muted border-end-0"><i class="fas fa-envelope"></i></span>
                                                <input type="email" name="email" id="edit_email" class="form-control border-start-0 ps-1" placeholder="staff.member@example.com">
                                            </div>
                                            <div id="edit_email_feedback" class="small mt-1" style="font-size: 0.72rem; display: none;"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold text-dark mb-1">Password <span class="text-muted fw-normal">(Leave blank to keep)</span></label>
                                            <input type="password" name="password" id="edit_password" class="form-control" placeholder="••••••••">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold text-dark mb-1">Confirm Password</label>
                                            <input type="password" name="password_confirmation" id="edit_password_confirmation" class="form-control" placeholder="••••••••">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Assign Services -->
                        <div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center"
                                        style="width: 24px; height: 24px; background: rgba(197, 168, 128, 0.18); color: #8c6d42; font-size: 0.75rem;">
                                        <i class="fas fa-cut"></i>
                                    </span>
                                    <h6 class="text-uppercase fw-bold text-secondary mb-0" style="font-size: 0.76rem; letter-spacing: 0.5px;">Assign Services</h6>
                                    <span class="badge rounded-pill ms-1" id="edit_services_counter" style="font-size: 0.7rem; background: rgba(197, 168, 128, 0.2); color: #8c6d42;">0 of <?php echo e(count($services)); ?> selected</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-xs rounded-pill px-2.5 py-1 fw-semibold"
                                        style="border: 1px solid var(--theme-accent, #c5a880); color: #8c6d42; background: #fff;"
                                        onclick="toggleAllServices('edit_services_container', true)">
                                        <i class="fas fa-check-double me-1"></i>Select All
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2.5 py-1 fw-semibold"
                                        onclick="toggleAllServices('edit_services_container', false)">
                                        <i class="fas fa-times me-1"></i>Deselect All
                                    </button>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1" placeholder="Filter services..."
                                        onkeyup="filterServices(this, 'edit_services_container')" style="font-size: 0.8rem;">
                                </div>
                            </div>
                            <div class="border rounded-3 p-2.5 bg-light custom-scrollbar" style="max-height: 175px; overflow-y: auto;">
                                <div class="row g-2" id="edit_services_container">
                                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6 service-item">
                                            <div class="p-2 bg-white rounded-2 border d-flex align-items-center gap-2 shadow-xs cursor-pointer h-100 service-select-card"
                                                onclick="if(event.target.tagName !== 'INPUT' && event.target.tagName !== 'LABEL') { const cb = this.querySelector('input'); cb.checked = !cb.checked; }">
                                                <input class="form-check-input mt-0 ms-1" type="checkbox" name="services[]" value="<?php echo e($service->id); ?>"
                                                    id="edit_service_<?php echo e($service->id); ?>" style="cursor: pointer;">
                                                <label class="form-check-label small fw-medium text-dark mb-0 cursor-pointer text-truncate" for="edit_service_<?php echo e($service->id); ?>" style="font-size: 0.8rem;">
                                                    <?php echo e($service->name); ?>

                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                        <div class="text-muted small" style="font-size: 0.76rem;">
                            <i class="fas fa-info-circle me-1" style="color: #8c6d42;"></i>Updated credentials and service assignments apply immediately
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary px-3 py-1.5 rounded-pill fw-semibold" data-bs-dismiss="modal" style="font-size: 0.82rem;">
                                <i class="fas fa-times me-1.5"></i>Cancel
                            </button>
                            <button type="submit" id="edit_staff_submit_btn" class="btn px-4 py-1.5 rounded-pill fw-semibold shadow-xs text-white"
                                style="font-size: 0.82rem; background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%); border: 1px solid var(--theme-accent, #c5a880);">
                                <i class="fas fa-save me-1.5"></i>Update Staff Member
                            </button>
                        </div>
                    </div>
            </form>
        </div>
    </div>

    <!-- Schedule Modal -->
    <div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-xs"
                            style="width: 44px; height: 44px; min-width: 44px; background: rgba(197, 168, 128, 0.16); color: #8c6d42; font-size: 1.15rem;">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0 fs-5" id="scheduleModalLabel">Manage Working Schedule</h5>
                            <small class="text-muted" style="font-size: 0.78rem;" id="scheduleStaffName">Working hours, overtime, and time-off tracking</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                            <input class="form-check-input" type="checkbox" id="toggleAllDays" onchange="toggleAllDays(this)" role="switch" style="width: 2.2em; height: 1.15em; cursor: pointer;">
                            <label class="form-check-label small fw-semibold text-muted mb-0" for="toggleAllDays">Toggle All Days</label>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>

                <div class="modal-body p-4 custom-scrollbar">
                    <form id="scheduleForm">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="table-responsive border rounded-3 mb-4 shadow-xs">
                            <table class="table table-hover table-borderless mb-0 small align-middle">
                                <thead class="border-bottom" style="background-color: #f8fafc;">
                                    <tr>
                                        <th class="py-2.5 ps-3 text-secondary text-uppercase fw-bold" style="font-size: 0.74rem;">Day</th>
                                        <th class="py-2.5 text-center text-secondary text-uppercase fw-bold" style="font-size: 0.74rem;">Working Status</th>
                                        <th class="py-2.5 text-secondary text-uppercase fw-bold" style="font-size: 0.74rem;">Regular Shift</th>
                                        <th class="py-2.5 text-center text-secondary text-uppercase fw-bold" style="font-size: 0.74rem;">Overtime</th>
                                        <th class="py-2.5 text-secondary text-uppercase fw-bold" style="font-size: 0.74rem;">OT Window</th>
                                    </tr>
                                </thead>
                                <tbody id="scheduleTableBody">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mb-4">
                            <button type="button" class="btn btn-outline-secondary px-3 py-1.5 rounded-pill fw-semibold me-2" data-bs-dismiss="modal" style="font-size: 0.82rem;">Cancel</button>
                            <button type="submit" class="btn px-4 py-1.5 rounded-pill fw-semibold shadow-xs text-white"
                                style="font-size: 0.82rem; background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%); border: 1px solid var(--theme-accent, #c5a880);">
                                <i class="fas fa-save me-1.5"></i>Save Schedule
                            </button>
                        </div>
                    </form>

                    <div class="p-3.5 rounded-3 border bg-light">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-2 d-inline-flex align-items-center justify-content-center"
                                style="width: 24px; height: 24px; background: rgba(197, 168, 128, 0.18); color: #8c6d42; font-size: 0.75rem;">
                                <i class="fas fa-plane-departure"></i>
                            </span>
                            <h6 class="text-uppercase fw-bold text-secondary mb-0" style="font-size: 0.76rem; letter-spacing: 0.5px;">Absences & Time Off</h6>
                        </div>
                        <form id="absenceForm" class="mb-3">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1" style="font-size: 0.72rem;">Start Date & Time</label>
                                    <input type="datetime-local" name="start_at" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1" style="font-size: 0.72rem;">End Date & Time</label>
                                    <input type="datetime-local" name="end_at" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1" style="font-size: 0.72rem;">Reason</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="reason" class="form-control" placeholder="e.g. Vacation, Sick leave">
                                        <button class="btn btn-outline-secondary fw-semibold" type="submit"
                                            style="border-color: var(--theme-accent, #c5a880); color: #8c6d42; background: #fff;">
                                            <i class="fas fa-plus me-1"></i>Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive bg-white border rounded-3" style="max-height: 160px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0 small">
                                <thead class="border-bottom sticky-top" style="background-color: #f8fafc;">
                                    <tr>
                                        <th class="py-2 ps-3 text-secondary text-uppercase fw-bold" style="font-size: 0.72rem;">Start</th>
                                        <th class="py-2 text-secondary text-uppercase fw-bold" style="font-size: 0.72rem;">End</th>
                                        <th class="py-2 text-secondary text-uppercase fw-bold" style="font-size: 0.72rem;">Reason</th>
                                        <th class="py-2 text-end pe-3 text-secondary text-uppercase fw-bold" style="font-size: 0.72rem;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="absencesTableBody">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('styles'); ?>
        <style>
            /* Staff Modern Luxury Theme Colors */
            .text-staff {
                color: #8c6d42 !important;
            }

            .btn-staff {
                background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%) !important;
                border: 1px solid var(--theme-accent, #c5a880) !important;
                color: #ffffff !important;
            }

            .btn-staff:hover {
                background: linear-gradient(135deg, var(--theme-accent-hover, #b38e5d) 0%, #9e7a4b 100%) !important;
                border-color: var(--theme-accent-hover, #b38e5d) !important;
                color: #ffffff !important;
            }

            .btn-staff-outline {
                border: 1px solid var(--theme-accent, #c5a880) !important;
                color: #8c6d42 !important;
                background-color: #ffffff !important;
            }

            .btn-staff-outline:hover {
                background-color: rgba(197, 168, 128, 0.12) !important;
                color: #7a5c32 !important;
            }

            /* Service Selection Cards */
            .service-select-card {
                border: 1.5px solid #e2e8f0;
                transition: all 0.15s ease-in-out;
            }

            .service-select-card:hover {
                border-color: rgba(197, 168, 128, 0.5) !important;
                background-color: #fdfbf7 !important;
                box-shadow: 0 2px 6px rgba(197, 168, 128, 0.12);
            }

            .service-select-card input[type="checkbox"]:checked + label {
                font-weight: 600 !important;
                color: #8c6d42 !important;
            }

            /* Custom form switch */
            .form-switch .form-check-input:checked {
                background-color: var(--theme-accent, #c5a880) !important;
                border-color: var(--theme-accent, #c5a880) !important;
            }

            /* Custom scrollbar */
            .custom-scrollbar::-webkit-scrollbar {
                width: 5px;
            }
            .custom-scrollbar::-webkit-scrollbar-track {
                background: #f8fafc;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 4px;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }

            .shadow-xs {
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            }

            .cursor-pointer {
                cursor: pointer;
            }

            .btn-xs {
                padding: 0.2rem 0.5rem !important;
                font-size: 0.72rem !important;
                line-height: 1.2 !important;
            }

            /* Avatar Styles */
            .avatar {
                width: 35px;
                height: 35px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                vertical-align: middle;
            }

            .avatar-title {
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.85rem;
                font-weight: 600;
                padding: 2px;
                text-align: center;
                line-height: 1;
                background: linear-gradient(135deg, var(--theme-accent, #c5a880) 0%, var(--theme-accent-hover, #b38e5d) 100%) !important;
            }

            /* Background Utilities */
            .bg-primary-subtle {
                background-color: rgba(197, 168, 128, 0.14) !important;
            }

            .bg-success-subtle {
                background-color: rgba(25, 135, 84, 0.1);
            }

            .bg-secondary-subtle {
                background-color: rgba(108, 117, 125, 0.1);
            }

            /* Z-Index Fixes */
            .modal {
                z-index: 1060 !important;
            }

            .modal-backdrop {
                z-index: 1055 !important;
            }
        </style>
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('scripts'); ?>
        <script>
            const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            let currentStaffId = null;
            let currentEditingStaffId = null;
            const salonDefaultStart = "<?php echo e(app(\App\Services\SettingsService::class)->get('working_hours_start', '09:00')); ?>";
            const salonDefaultEnd = "<?php echo e(app(\App\Services\SettingsService::class)->get('working_hours_end', '17:00')); ?>";

            // Initialize Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

            function updateServiceCounters() {
                const createChecked = document.querySelectorAll('#create_services_container input[type="checkbox"]:checked').length;
                const createTotal = document.querySelectorAll('#create_services_container input[type="checkbox"]').length;
                const createEl = document.getElementById('create_services_counter');
                if (createEl) createEl.textContent = `${createChecked} of ${createTotal} selected`;

                const editChecked = document.querySelectorAll('#edit_services_container input[type="checkbox"]:checked').length;
                const editTotal = document.querySelectorAll('#edit_services_container input[type="checkbox"]').length;
                const editEl = document.getElementById('edit_services_counter');
                if (editEl) editEl.textContent = `${editChecked} of ${editTotal} selected`;
            }

            function editStaff(id) {
                currentEditingStaffId = id;

                // Clear previous validation state
                ['edit_phone', 'edit_email'].forEach(fieldId => {
                    const el = document.getElementById(fieldId);
                    if (el) el.classList.remove('is-invalid', 'is-valid');
                });
                ['edit_phone_feedback', 'edit_email_feedback'].forEach(feedId => {
                    const el = document.getElementById(feedId);
                    if (el) { el.style.display = 'none'; el.innerHTML = ''; }
                });
                const editSubmitBtn = document.getElementById('edit_staff_submit_btn');
                if (editSubmitBtn) editSubmitBtn.disabled = false;

                fetch(`<?php echo e(url('')); ?>/<?php echo e(request()->current_salon->slug ?? ''); ?>/admin/staff/${id}/edit`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('edit_name').value = data.name;
                        document.getElementById('edit_email').value = data.email;

                        const phoneInput = document.getElementById('edit_phone');
                        phoneInput.value = data.phone || '';

                        // Let intlTelInput update the flag if it is initialized
                        if (window.customerPhoneHandler) {
                            const handlerData = window.customerPhoneHandler.phoneInputs.find(p => p.input === phoneInput);
                            if (handlerData && handlerData.iti && data.phone) {
                                handlerData.iti.setNumber(data.phone);
                            }
                        }

                        // Trigger input event to auto-detect country for legacy numbers
                        phoneInput.dispatchEvent(new Event('input', { bubbles: true }));

                        document.getElementById('edit_address').value = data.address || '';
                        document.getElementById('edit_status').value = data.status;
                        document.getElementById('edit_role').value = data.role;
                        document.getElementById('edit_branch').value = data.branch_id || '';
                        document.getElementById('edit_commission_profile_id').value = data.commission_profile_id || '';

                        // Handle login fields
                        document.getElementById('edit_allow_login').checked = data.allow_login;
                        toggleEditLoginFields();

                        // Handle services
                        const serviceIds = data.services || [];
                        document.querySelectorAll('#edit_services_container input[type="checkbox"]').forEach(cb => {
                            cb.checked = serviceIds.includes(parseInt(cb.value));
                        });
                        updateServiceCounters();

                        document.getElementById('editStaffForm').action = `<?php echo e(url('')); ?>/<?php echo e(request()->current_salon->slug ?? ''); ?>/admin/staff/${id}`;

                        var myModal = new bootstrap.Modal(document.getElementById('editStaffModal'));
                        myModal.show();
                    })

            }

            function toggleCreateLoginFields() {
                const allowLogin = document.getElementById('create_allow_login').checked;
                const fields = document.querySelectorAll('.login-field');
                fields.forEach(field => field.style.display = allowLogin ? 'block' : 'none');

                document.getElementById('create_email').required = allowLogin;
                document.getElementById('create_password').required = allowLogin;
                document.getElementById('create_password_confirmation').required = allowLogin;
                // Role is always required
                document.getElementById('create_role').required = true;
            }

            function toggleEditLoginFields() {
                const allowLogin = document.getElementById('edit_allow_login').checked;
                const fields = document.querySelectorAll('.edit-login-field');
                fields.forEach(field => field.style.display = allowLogin ? 'block' : 'none');

                document.getElementById('edit_email').required = allowLogin;
                // Role is always required
                document.getElementById('edit_role').required = true;
            }

            function filterServices(input, containerId) {
                const filter = input.value.toLowerCase();
                const container = document.getElementById(containerId);
                const items = container.getElementsByClassName('service-item');

                for (let i = 0; i < items.length; i++) {
                    const label = items[i].getElementsByTagName('label')[0];
                    if (label.innerText.toLowerCase().indexOf(filter) > -1) {
                        items[i].style.display = "";
                    } else {
                        items[i].style.display = "none";
                    }
                }
            }

            function toggleAllServices(containerId, checked) {
                const container = document.getElementById(containerId);
                const checkboxes = container.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(cb => {
                    if (cb.closest('.service-item').style.display !== 'none') {
                        cb.checked = checked;
                    }
                });
                updateServiceCounters();
            }

            function manageSchedule(staffId, staffName) {
                currentStaffId = staffId;
                document.getElementById('scheduleStaffName').textContent = `Schedule for ${staffName}`;

                fetch(`<?php echo e(url('')); ?>/<?php echo e(request()->current_salon->slug ?? ''); ?>/admin/staff/${staffId}/schedule`)
                    .then(res => res.json())
                    .then(data => {
                        const tbody = document.getElementById('scheduleTableBody');
                        tbody.innerHTML = '';

                        const scheduleMap = {};
                        data.forEach(item => scheduleMap[item.day_of_week] = item);

                        for (let i = 0; i < 7; i++) {
                            const item = scheduleMap[i] || {
                                day_of_week: i,
                                is_working: false,
                                start_time: salonDefaultStart,
                                end_time: salonDefaultEnd,
                                allows_overtime: false,
                                overtime_start: '18:00',
                                overtime_end: '20:00'
                            };
                            const isWorking = item.is_working ? 'checked' : '';
                            const allowsOT = item.allows_overtime ? 'checked' : '';
                            const startTime = item.start_time ? item.start_time.substring(0, 5) : salonDefaultStart.substring(0, 5);
                            const endTime = item.end_time ? item.end_time.substring(0, 5) : salonDefaultEnd.substring(0, 5);
                            const otStart = item.overtime_start ? item.overtime_start.substring(0, 5) : '18:00';
                            const otEnd = item.overtime_end ? item.overtime_end.substring(0, 5) : '20:00';

                            const row = `
                                                                                                                                                                        <tr>
                                                                                                                                                                            <td class="ps-3 fw-medium text-muted">${daysOfWeek[i]}</td>
                                                                                                                                                                            <td class="text-center">
                                                                                                                                                                                <div class="form-check form-switch d-inline-block mb-0">
                                                                                                                                                                                    <input class="form-check-input" type="checkbox" name="schedule[${i}][is_working]" value="1" ${isWorking} onchange="toggleTimeInputs(this)">
                                                                                                                                                                                    <input type="hidden" name="schedule[${i}][day_of_week]" value="${i}">
                                                                                                                                                                                    <input type="hidden" name="schedule[${i}][is_working]" value="0" disabled> 
                                                                                                                                                                                </div>
                                                                                                                                                                            </td>
                                                                                                                                                                            <td>
                                                                                                                                                                                <div class="d-flex align-items-center gap-1">
                                                                                                                                                                                    <input type="time" class="form-control form-control-sm px-1 text-center" style="height: 28px;" name="schedule[${i}][start_time]" value="${startTime}" ${!item.is_working ? 'disabled' : ''}>
                                                                                                                                                                                    <span class="text-muted small">-</span>
                                                                                                                                                                                    <input type="time" class="form-control form-control-sm px-1 text-center" style="height: 28px;" name="schedule[${i}][end_time]" value="${endTime}" ${!item.is_working ? 'disabled' : ''}>
                                                                                                                                                                                </div>
                                                                                                                                                                            </td>
                                                                                                                                                                            <td class="text-center">
                                                                                                                                                                                <div class="form-check form-switch d-inline-block mb-0">
                                                                                                                                                                                    <input class="form-check-input ot-checkbox" type="checkbox" name="schedule[${i}][allows_overtime]" value="1" ${allowsOT} onchange="toggleOTInputs(this)" ${!item.is_working ? 'disabled' : ''}>
                                                                                                                                                                                </div>
                                                                                                                                                                            </td>
                                                                                                                                                                            <td>
                                                                                                                                                                                <div class="d-flex align-items-center gap-1">
                                                                                                                                                                                    <input type="time" class="form-control form-control-sm px-1 text-center ot-input" style="height: 28px;" name="schedule[${i}][overtime_start]" value="${otStart}" ${!item.allows_overtime || !item.is_working ? 'disabled' : ''}>
                                                                                                                                                                                    <span class="text-muted small">-</span>
                                                                                                                                                                                    <input type="time" class="form-control form-control-sm px-1 text-center ot-input" style="height: 28px;" name="schedule[${i}][overtime_end]" value="${otEnd}" ${!item.allows_overtime || !item.is_working ? 'disabled' : ''}>
                                                                                                                                                                                </div>
                                                                                                                                                                            </td>
                                                                                                                                                                        </tr>
                                                                                                                                                                    `;
                            tbody.insertAdjacentHTML('beforeend', row);
                        }

                        // Fix for checkbox value submission
                        document.querySelectorAll('#scheduleTableBody input[type="checkbox"][name$="[is_working]"]').forEach(cb => {
                            cb.addEventListener('change', function () {
                                const container = this.closest('.form-check');
                                const hidden = container.querySelector('input[type="hidden"][name$="[is_working]"]');
                                if (hidden) hidden.disabled = this.checked;
                            });
                            // Initial state
                            const container = cb.closest('.form-check');
                            const hidden = container.querySelector('input[type="hidden"][name$="[is_working]"]');
                            if (hidden) hidden.disabled = cb.checked;
                        });
                    });

                loadAbsences(staffId);
                // Reset toggle all checkbox
                document.getElementById('toggleAllDays').checked = false;
                new bootstrap.Modal(document.getElementById('scheduleModal')).show();
            }

            function toggleAllDays(masterCheckbox) {
                const checkboxes = document.querySelectorAll('#scheduleTableBody input[type="checkbox"][name$="[is_working]"]');
                checkboxes.forEach(cb => {
                    cb.checked = masterCheckbox.checked;
                    toggleTimeInputs(cb);

                    // Trigger the hidden input fix - find the hidden input with the same name in the same container
                    const container = cb.closest('.form-check');
                    const hidden = container.querySelector('input[type="hidden"][name$="[is_working]"]');
                    if (hidden) hidden.disabled = cb.checked;
                });
            }

            function toggleTimeInputs(checkbox) {
                const row = checkbox.closest('tr');
                const regularInputs = row.querySelectorAll('input[type="time"]:not(.ot-input)');
                const otCheckbox = row.querySelector('.ot-checkbox');

                regularInputs.forEach(input => input.disabled = !checkbox.checked);

                if (otCheckbox) {
                    otCheckbox.disabled = !checkbox.checked;
                    if (!checkbox.checked) {
                        otCheckbox.checked = false;
                        toggleOTInputs(otCheckbox);
                    } else {
                        toggleOTInputs(otCheckbox);
                    }
                }
            }

            function toggleOTInputs(checkbox) {
                const row = checkbox.closest('tr');
                const otInputs = row.querySelectorAll('.ot-input');
                otInputs.forEach(input => input.disabled = !checkbox.checked);
            }

            function loadAbsences(staffId) {
                fetch(`<?php echo e(url('')); ?>/<?php echo e(request()->current_salon->slug ?? ''); ?>/admin/staff/${staffId}/schedule/absences`)
                    .then(res => res.json())
                    .then(data => {
                        const tbody = document.getElementById('absencesTableBody');
                        tbody.innerHTML = '';
                        if (data.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No upcoming absences</td></tr>';
                            return;
                        }
                        data.forEach(absence => {
                            const row = `
                                                                                                                                                                        <tr>
                                                                                                                                                                            <td>${new Date(absence.start_at).toLocaleString()}</td>
                                                                                                                                                                            <td>${new Date(absence.end_at).toLocaleString()}</td>
                                                                                                                                                                            <td>${absence.reason || '-'}</td>
                                                                                                                                                                            <td>
                                                                                                                                                                                <button type="button" class="btn btn-xs btn-danger" onclick="deleteAbsence(${absence.id})">&times;</button>
                                                                                                                                                                            </td>
                                                                                                                                                                        </tr>
                                                                                                                                                                    `;
                            tbody.insertAdjacentHTML('beforeend', row);
                        });
                    });
            }

            document.getElementById('scheduleForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                const data = { schedule: [] };

                const rawData = {};
                for (let [key, value] of formData.entries()) {
                    const match = key.match(/schedule\[(\d+)\]\[(\w+)\]/);
                    if (match) {
                        const index = match[1];
                        const field = match[2];
                        if (!rawData[index]) rawData[index] = {};
                        rawData[index][field] = value;
                    }
                }

                data.schedule = Object.values(rawData).map(item => ({
                    day_of_week: parseInt(item.day_of_week),
                    is_working: item.is_working == '1',
                    start_time: item.start_time,
                    end_time: item.end_time,
                    allows_overtime: item.allows_overtime == '1',
                    overtime_start: item.overtime_start,
                    overtime_end: item.overtime_end
                }));

                fetch(`<?php echo e(url('')); ?>/<?php echo e(request()->current_salon->slug ?? ''); ?>/admin/staff/${currentStaffId}/schedule`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message);
                    })
                    .catch(err => alert('Error saving schedule'));
            });

            document.getElementById('absenceForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch(`<?php echo e(url('')); ?>/<?php echo e(request()->current_salon->slug ?? ''); ?>/admin/staff/${currentStaffId}/schedule/absences`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.message) {
                            this.reset();
                            loadAbsences(currentStaffId);
                        }
                    })
                    .catch(err => alert('Error adding absence'));
            });

            // Form validation for Add Staff
            const addStaffForm = document.getElementById('addStaffForm');
            if (addStaffForm) {
                addStaffForm.addEventListener('submit', function (e) {
                    if (window.customerPhoneHandler && !window.customerPhoneHandler.validateForm(this)) {
                        e.preventDefault();
                        return false;
                    }
                });
            }

            // Form validation for Edit Staff
            const editStaffForm = document.getElementById('editStaffForm');
            if (editStaffForm) {
                editStaffForm.addEventListener('submit', function (e) {
                    if (window.customerPhoneHandler && !window.customerPhoneHandler.validateForm(this)) {
                        e.preventDefault();
                        return false;
                    }
                });
            }

            function deleteAbsence(id) {
                if (!confirm('Remove this absence?')) return;
                fetch(`<?php echo e(url('')); ?>/<?php echo e(request()->current_salon->slug ?? ''); ?>/admin/staff/${currentStaffId}/schedule/absences/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                    .then(res => res.json())
                    .then(() => loadAbsences(currentStaffId));
            }

            // Real-Time Availability Validation Logic
            function debounce(func, wait) {
                let timeout;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            function checkStaffAvailability(field, inputEl, feedbackEl, excludeId, submitBtn) {
                if (!inputEl || !feedbackEl) return;
                const val = inputEl.value.trim();
                if (!val) {
                    feedbackEl.style.display = 'none';
                    feedbackEl.innerHTML = '';
                    inputEl.classList.remove('is-invalid', 'is-valid');
                    if (submitBtn) submitBtn.disabled = false;
                    return;
                }

                feedbackEl.style.display = 'block';
                feedbackEl.className = 'small mt-1 text-muted';
                feedbackEl.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Checking availability...';

                const checkUrl = "<?php echo e(route('admin.staff.check-availability')); ?>";
                const params = new URLSearchParams({ field: field, value: val });
                if (excludeId) params.append('exclude_id', excludeId);

                fetch(`${checkUrl}?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.available) {
                            inputEl.classList.add('is-invalid');
                            inputEl.classList.remove('is-valid');
                            feedbackEl.className = 'small mt-1 text-danger';
                            feedbackEl.innerHTML = `<i class="fas fa-exclamation-circle me-1"></i>${data.message}`;
                            if (submitBtn) submitBtn.disabled = true;
                        } else {
                            inputEl.classList.remove('is-invalid');
                            inputEl.classList.add('is-valid');
                            feedbackEl.className = 'small mt-1 text-success';
                            feedbackEl.innerHTML = `<i class="fas fa-check-circle me-1"></i>${data.message}`;
                            if (submitBtn) submitBtn.disabled = false;
                        }
                    })
                    .catch(() => {
                        feedbackEl.style.display = 'none';
                    });
            }

            document.addEventListener('DOMContentLoaded', function () {
                updateServiceCounters();

                // Listen for individual service checkbox changes
                document.querySelectorAll('#create_services_container input[type="checkbox"], #edit_services_container input[type="checkbox"]').forEach(cb => {
                    cb.addEventListener('change', updateServiceCounters);
                });

                // Real-time validation for Create Staff
                const createPhone = document.getElementById('create_phone');
                const createPhoneFeedback = document.getElementById('create_phone_feedback');
                const createSubmitBtn = document.getElementById('create_staff_submit_btn');
                if (createPhone) {
                    const debouncedCheckPhone = debounce(() => {
                        checkStaffAvailability('phone', createPhone, createPhoneFeedback, null, createSubmitBtn);
                    }, 400);
                    createPhone.addEventListener('input', debouncedCheckPhone);
                    createPhone.addEventListener('blur', () => {
                        checkStaffAvailability('phone', createPhone, createPhoneFeedback, null, createSubmitBtn);
                    });
                }

                const createEmail = document.getElementById('create_email');
                const createEmailFeedback = document.getElementById('create_email_feedback');
                if (createEmail) {
                    const debouncedCheckEmail = debounce(() => {
                        checkStaffAvailability('email', createEmail, createEmailFeedback, null, createSubmitBtn);
                    }, 400);
                    createEmail.addEventListener('input', debouncedCheckEmail);
                    createEmail.addEventListener('blur', () => {
                        checkStaffAvailability('email', createEmail, createEmailFeedback, null, createSubmitBtn);
                    });
                }

                // Real-time validation for Edit Staff
                const editPhone = document.getElementById('edit_phone');
                const editPhoneFeedback = document.getElementById('edit_phone_feedback');
                const editSubmitBtn = document.getElementById('edit_staff_submit_btn');
                if (editPhone) {
                    const debouncedCheckEditPhone = debounce(() => {
                        checkStaffAvailability('phone', editPhone, editPhoneFeedback, currentEditingStaffId, editSubmitBtn);
                    }, 400);
                    editPhone.addEventListener('input', debouncedCheckEditPhone);
                    editPhone.addEventListener('blur', () => {
                        checkStaffAvailability('phone', editPhone, editPhoneFeedback, currentEditingStaffId, editSubmitBtn);
                    });
                }

                const editEmail = document.getElementById('edit_email');
                const editEmailFeedback = document.getElementById('edit_email_feedback');
                if (editEmail) {
                    const debouncedCheckEditEmail = debounce(() => {
                        checkStaffAvailability('email', editEmail, editEmailFeedback, currentEditingStaffId, editSubmitBtn);
                    }, 400);
                    editEmail.addEventListener('input', debouncedCheckEditEmail);
                    editEmail.addEventListener('blur', () => {
                        checkStaffAvailability('email', editEmail, editEmailFeedback, currentEditingStaffId, editSubmitBtn);
                    });
                }
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views/staff/index.blade.php ENDPATH**/ ?>