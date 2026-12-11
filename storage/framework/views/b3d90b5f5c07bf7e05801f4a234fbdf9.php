<?php
    $hasEditErrors = $errors->hasAny(['name', 'email', 'phone', 'address']);
    $hasSecurityErrors = $errors->updatePassword->any() || $errors->userDeletion->any();
    $status = session('status');

    $activeTab = match (true) {
        $hasSecurityErrors || $status === 'password-updated' => 'security',
        $hasEditErrors || in_array($status, ['profile-updated', 'verification-link-sent'], true) => 'edit',
        default => 'overview',
    };
?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4 profile-page">
        
        <div class="card border-0 shadow-sm overflow-hidden mb-4 profile-hero-card">
            <div class="profile-hero-banner position-relative">
                <div class="profile-hero-pattern"></div>
            </div>
            <div class="card-body position-relative pt-0 px-4 pb-4">
                <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-end gap-3 gap-sm-4">
                        <div class="profile-avatar-wrap flex-shrink-0">
                            <?php if($user->avatar): ?>
                                <img src="<?php echo e(Storage::url($user->avatar)); ?>" alt="<?php echo e($user->name); ?>"
                                    class="profile-avatar-img rounded-circle shadow">
                            <?php else: ?>
                                <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($user->name)); ?>&background=f8fafc&color=1e293b&size=150&font-size=0.45&bold=true"
                                    alt="<?php echo e($user->name); ?>" class="profile-avatar-img rounded-circle shadow">
                            <?php endif; ?>
                        </div>

                        <div class="pt-1 pt-sm-3">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h1 class="h3 fw-bold text-dark mb-0"><?php echo e($user->name); ?></h1>
                                <?php if($user->status === 'active'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                        <i class="fas fa-check-circle me-1"></i>Active
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1">
                                        <i class="fas fa-ban me-1"></i><?php echo e(ucfirst($user->status ?? 'inactive')); ?>

                                    </span>
                                <?php endif; ?>
                            </div>

                            <p class="text-muted mb-2 d-flex align-items-center flex-wrap gap-2">
                                <span><i class="fas fa-envelope me-1 opacity-75"></i><?php echo e($user->email); ?></span>
                                <?php if($user->phone): ?>
                                    <span class="text-muted opacity-50 d-none d-sm-inline">|</span>
                                    <span><i class="fas fa-phone me-1 opacity-75"></i><?php echo e($user->phone); ?></span>
                                <?php endif; ?>
                            </p>

                            <div class="d-flex flex-wrap gap-2">
                                <?php $__empty_1 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <span class="badge profile-role-badge rounded-pill px-3 py-1">
                                        <i class="fas fa-user-shield me-1"></i><?php echo e(ucfirst(str_replace('_', ' ', $role->name))); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">
                                        <i class="fas fa-user me-1"></i>Member
                                    </span>
                                <?php endif; ?>
                                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">
                                    <i class="fas fa-calendar-alt me-1"></i>Joined <?php echo e($user->created_at->format('M Y')); ?>

                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 pt-2 pt-md-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 js-switch-profile-tab"
                            data-target-tab="#edit-tab">
                            <i class="fas fa-pen me-1"></i>Edit Profile
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 js-switch-profile-tab"
                            data-target-tab="#security-tab">
                            <i class="fas fa-shield-alt me-1"></i>Security
                        </button>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card border-0 shadow-sm profile-content-card">
            <div class="card-header bg-white border-bottom pt-2 pb-0 px-3 px-md-4">
                <ul class="nav nav-tabs nav-tabs-custom card-header-tabs flex-nowrap overflow-auto" id="profileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-3 px-3 px-md-4 fw-semibold text-nowrap <?php echo e($activeTab === 'overview' ? 'active' : ''); ?>"
                            id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab"
                            aria-controls="overview" aria-selected="<?php echo e($activeTab === 'overview' ? 'true' : 'false'); ?>">
                            <i class="fas fa-user me-2"></i>Overview
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-3 px-3 px-md-4 fw-semibold text-nowrap <?php echo e($activeTab === 'edit' ? 'active' : ''); ?>"
                            id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit" type="button" role="tab"
                            aria-controls="edit" aria-selected="<?php echo e($activeTab === 'edit' ? 'true' : 'false'); ?>">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-3 px-3 px-md-4 fw-semibold text-nowrap <?php echo e($activeTab === 'security' ? 'active' : ''); ?>"
                            id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab"
                            aria-controls="security" aria-selected="<?php echo e($activeTab === 'security' ? 'true' : 'false'); ?>">
                            <i class="fas fa-shield-alt me-2"></i>Security
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-3 p-md-4">
                <div class="tab-content" id="profileTabsContent">

                    
                    <div class="tab-pane fade <?php echo e($activeTab === 'overview' ? 'show active' : ''); ?>" id="overview"
                        role="tabpanel" aria-labelledby="overview-tab">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Account Details</h5>
                                <p class="text-muted small mb-0">Summary of your contact information, role access, and recent activity.</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 js-switch-profile-tab"
                                data-target-tab="#edit-tab">
                                <i class="fas fa-edit me-1"></i>Update Info
                            </button>
                        </div>

                        <div class="row g-3 g-md-4">
                            <div class="col-md-6">
                                <div class="profile-info-tile p-3 rounded-3 border h-100 d-flex align-items-center">
                                    <div class="profile-tile-icon rounded-circle me-3 flex-shrink-0">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <small class="text-muted d-block text-uppercase fw-semibold profile-tile-label">Full Name</small>
                                        <span class="fw-semibold text-dark d-block text-truncate"><?php echo e($user->name); ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="profile-info-tile p-3 rounded-3 border h-100 d-flex align-items-center">
                                    <div class="profile-tile-icon rounded-circle me-3 flex-shrink-0">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="min-w-0 flex-grow-1">
                                        <small class="text-muted d-block text-uppercase fw-semibold profile-tile-label">Email Address</small>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="fw-semibold text-dark text-break"><?php echo e($user->email); ?></span>
                                            <?php if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail): ?>
                                                <?php if($user->hasVerifiedEmail()): ?>
                                                    <span class="badge bg-success-subtle text-success rounded-pill">Verified</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning-subtle text-warning rounded-pill">Unverified</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="profile-info-tile p-3 rounded-3 border h-100 d-flex align-items-center">
                                    <div class="profile-tile-icon rounded-circle me-3 flex-shrink-0">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <small class="text-muted d-block text-uppercase fw-semibold profile-tile-label">Phone Number</small>
                                        <span class="fw-semibold <?php echo e($user->phone ? 'text-dark' : 'text-muted fst-italic'); ?>">
                                            <?php echo e($user->phone ?: 'Not Provided'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="profile-info-tile p-3 rounded-3 border h-100 d-flex align-items-center">
                                    <div class="profile-tile-icon rounded-circle me-3 flex-shrink-0">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <small class="text-muted d-block text-uppercase fw-semibold profile-tile-label">Address</small>
                                        <span class="fw-semibold <?php echo e($user->address ? 'text-dark' : 'text-muted fst-italic'); ?>">
                                            <?php echo e($user->address ?: 'Not Provided'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="profile-info-tile p-3 rounded-3 border h-100 d-flex align-items-center">
                                    <div class="profile-tile-icon rounded-circle me-3 flex-shrink-0">
                                        <i class="fas fa-user-tag"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <small class="text-muted d-block text-uppercase fw-semibold profile-tile-label">Role</small>
                                        <span class="fw-semibold text-dark">
                                            <?php echo e($user->roles->isNotEmpty() ? $user->roles->pluck('name')->map(fn($n) => ucfirst(str_replace('_', ' ', $n)))->join(', ') : 'Member'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="profile-info-tile p-3 rounded-3 border h-100 d-flex align-items-center">
                                    <div class="profile-tile-icon rounded-circle me-3 flex-shrink-0">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <small class="text-muted d-block text-uppercase fw-semibold profile-tile-label">Last Login</small>
                                        <span class="fw-semibold text-dark">
                                            <?php echo e($user->last_login_at ? $user->last_login_at->format('F d, Y h:i A') : 'Never'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="tab-pane fade <?php echo e($activeTab === 'edit' ? 'show active' : ''); ?>" id="edit"
                        role="tabpanel" aria-labelledby="edit-tab">
                        <div class="row">
                            <div class="col-12 col-xl-10">
                                <div class="mb-4">
                                    <h5 class="fw-bold text-dark mb-1">Update Profile Information</h5>
                                    <p class="text-muted small mb-0">Keep your display name, email address, and contact details up to date.</p>
                                </div>

                                <?php if(session('status') === 'profile-updated'): ?>
                                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Profile updated successfully.</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <form id="profileUpdateForm" method="post" action="<?php echo e(route('profile.update')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('patch'); ?>

                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label for="name" class="form-label fw-semibold text-dark">Display Name</label>
                                            <div class="input-group profile-input-group <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid-group <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                                <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                                                <input type="text"
                                                    class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    id="name" name="name" value="<?php echo e(old('name', $user->name)); ?>"
                                                    required autocomplete="name" placeholder="Enter your full name">
                                            </div>
                                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="email" class="form-label fw-semibold text-dark">Email Address</label>
                                            <div class="input-group profile-input-group <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid-group <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                                <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                                <input type="email"
                                                    class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    id="email" name="email" value="<?php echo e(old('email', $user->email)); ?>"
                                                    required autocomplete="username" placeholder="name@example.com">
                                            </div>
                                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                                            <?php if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail()): ?>
                                                <div class="mt-3 p-3 bg-warning-subtle rounded-3 border border-warning-subtle">
                                                    <p class="small text-dark mb-2">
                                                        <i class="fas fa-exclamation-circle me-1"></i>Your email address is unverified.
                                                    </p>
                                                    <button form="send-verification" class="btn btn-sm btn-warning rounded-pill px-3">
                                                        Re-send Verification Email
                                                    </button>
                                                </div>
                                                <?php if(session('status') === 'verification-link-sent'): ?>
                                                    <div class="alert alert-success mt-2 mb-0 small" role="alert">
                                                        A new verification link has been sent to your email address.
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="phone" class="form-label fw-semibold text-dark">Phone Number</label>
                                            <div class="profile-phone-wrapper">
                                                <input type="tel"
                                                    class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    id="phone" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>"
                                                    autocomplete="tel" placeholder="Enter phone number">
                                            </div>
                                            <div class="form-text text-muted">Select your country code and enter your local number.</div>
                                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="address" class="form-label fw-semibold text-dark">Address</label>
                                            <div class="input-group profile-input-group <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid-group <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                                <span class="input-group-text"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                                <input type="text"
                                                    class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    id="address" name="address" value="<?php echo e(old('address', $user->address)); ?>"
                                                    autocomplete="street-address" placeholder="Street, city, or area">
                                            </div>
                                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-3 mt-4 pt-3 border-top">
                                        <?php if(session('status') === 'profile-updated'): ?>
                                            <span class="text-success small fade-in fw-semibold">
                                                <i class="fas fa-check-circle me-1"></i>Saved Successfully
                                            </span>
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </form>

                                <form id="send-verification" method="post" action="<?php echo e(route('verification.send')); ?>">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </div>
                        </div>
                    </div>

                    
                    <div class="tab-pane fade <?php echo e($activeTab === 'security' ? 'show active' : ''); ?>" id="security"
                        role="tabpanel" aria-labelledby="security-tab">
                        <div class="row">
                            <div class="col-12 col-xl-10">
                                
                                <div class="mb-5">
                                    <div class="mb-4">
                                        <h5 class="fw-bold text-dark mb-1">Change Password</h5>
                                        <p class="text-muted small mb-0">Use a strong, unique password to keep your account protected.</p>
                                    </div>

                                    <?php if(session('status') === 'password-updated'): ?>
                                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Password updated successfully.</span>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php endif; ?>

                                    <form method="post" action="<?php echo e(route('password.update')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('put'); ?>

                                        <div class="mb-3">
                                            <label for="current_password" class="form-label fw-semibold text-dark">Current Password</label>
                                            <div class="input-group profile-input-group">
                                                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                                <input type="password"
                                                    class="form-control <?php if($errors->updatePassword->has('current_password')): ?> is-invalid <?php endif; ?>"
                                                    id="current_password" name="current_password"
                                                    autocomplete="current-password" placeholder="Enter current password">
                                                <button class="btn btn-outline-secondary profile-password-toggle js-toggle-password"
                                                    type="button" data-target="current_password" aria-label="Toggle password visibility">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <?php if($errors->updatePassword->has('current_password')): ?>
                                                <div class="text-danger small mt-1"><?php echo e($errors->updatePassword->first('current_password')); ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="password" class="form-label fw-semibold text-dark">New Password</label>
                                                <div class="input-group profile-input-group">
                                                    <span class="input-group-text"><i class="fas fa-key text-muted"></i></span>
                                                    <input type="password"
                                                        class="form-control <?php if($errors->updatePassword->has('password')): ?> is-invalid <?php endif; ?>"
                                                        id="password" name="password" autocomplete="new-password"
                                                        placeholder="Enter new password">
                                                    <button class="btn btn-outline-secondary profile-password-toggle js-toggle-password"
                                                        type="button" data-target="password" aria-label="Toggle password visibility">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                                <?php if($errors->updatePassword->has('password')): ?>
                                                    <div class="text-danger small mt-1"><?php echo e($errors->updatePassword->first('password')); ?></div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="password_confirmation" class="form-label fw-semibold text-dark">Confirm New Password</label>
                                                <div class="input-group profile-input-group">
                                                    <span class="input-group-text"><i class="fas fa-check-circle text-muted"></i></span>
                                                    <input type="password"
                                                        class="form-control <?php if($errors->updatePassword->has('password_confirmation')): ?> is-invalid <?php endif; ?>"
                                                        id="password_confirmation" name="password_confirmation"
                                                        autocomplete="new-password" placeholder="Re-enter new password">
                                                    <button class="btn btn-outline-secondary profile-password-toggle js-toggle-password"
                                                        type="button" data-target="password_confirmation" aria-label="Toggle password visibility">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                                <?php if($errors->updatePassword->has('password_confirmation')): ?>
                                                    <div class="text-danger small mt-1"><?php echo e($errors->updatePassword->first('password_confirmation')); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-wrap align-items-center justify-content-end gap-3 mt-4 pt-3 border-top">
                                            <?php if(session('status') === 'password-updated'): ?>
                                                <span class="text-success small fade-in fw-semibold">
                                                    <i class="fas fa-check-circle me-1"></i>Password Updated
                                                </span>
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                                                <i class="fas fa-key me-2"></i>Update Password
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <hr class="my-4 my-md-5">

                                
                                <?php echo $__env->make('admin.settings.partials.trusted-devices', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                                <hr class="my-4 my-md-5">

                                
                                <div class="bg-danger-subtle rounded-3 p-4 border border-danger-subtle">
                                    <div class="d-flex flex-column flex-sm-row align-items-start gap-3">
                                        <div class="bg-white p-2 rounded-circle shadow-sm text-danger flex-shrink-0">
                                            <i class="fas fa-exclamation-triangle fa-lg"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-danger fw-bold mb-1">Delete Account</h5>
                                            <p class="text-muted small mb-3">
                                                Once your account is deleted, all of its resources and data will be permanently deleted.
                                                Before deleting your account, please download any data or information that you wish to retain.
                                            </p>
                                            <button type="button" class="btn btn-danger btn-sm rounded-pill px-3"
                                                data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
                                                <i class="fas fa-trash-alt me-1"></i>Delete Account
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg overflow-hidden">
                <form method="post" action="<?php echo e(route('profile.destroy')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('delete'); ?>
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="confirmUserDeletionModalLabel">
                            <i class="fas fa-exclamation-triangle me-2"></i>Delete Account
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="text-dark mb-4">
                            Are you sure you want to delete your account? Once your account is deleted, all of its resources
                            and data will be permanently deleted. Please enter your password to confirm you would like to
                            permanently delete your account.
                        </p>
                        <div class="mb-2">
                            <label for="password_deletion" class="form-label fw-semibold">Password</label>
                            <div class="input-group profile-input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password"
                                    class="form-control <?php if($errors->userDeletion->has('password')): ?> is-invalid <?php endif; ?>"
                                    id="password_deletion" name="password" placeholder="Enter your password to confirm">
                                <button class="btn btn-outline-secondary profile-password-toggle js-toggle-password"
                                    type="button" data-target="password_deletion" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <?php if($errors->userDeletion->has('password')): ?>
                                <div class="text-danger small mt-1"><?php echo e($errors->userDeletion->first('password')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Delete Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php $__env->startPush('styles'); ?>
        <style>
            .profile-hero-card,
            .profile-content-card {
                border-radius: 1rem;
            }

            .profile-hero-banner {
                height: 140px;
                background: linear-gradient(135deg, var(--theme-gradient-start, #0b0f17) 0%, var(--theme-gradient-end, #1e293b) 100%);
            }

            .profile-hero-pattern {
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at 18% 30%, rgba(255, 255, 255, 0.14) 0%, transparent 45%),
                    radial-gradient(circle at 85% 20%, rgba(197, 168, 128, 0.24) 0%, transparent 40%);
                pointer-events: none;
            }

            .profile-avatar-wrap {
                margin-top: -68px;
                position: relative;
                z-index: 2;
            }

            .profile-avatar-img {
                width: 132px;
                height: 132px;
                object-fit: cover;
                border: 4px solid #ffffff;
                background-color: #ffffff;
            }

            .profile-role-badge {
                background-color: var(--theme-accent-light, #f3ede2);
                color: var(--theme-primary, #1e293b);
                border: 1px solid var(--theme-border, #e2e8f0);
            }

            .nav-tabs-custom .nav-link {
                color: #64748b;
                border: none;
                border-bottom: 3px solid transparent;
                transition: color 0.2s ease, border-color 0.2s ease;
            }

            .nav-tabs-custom .nav-link:hover {
                color: var(--theme-primary, #1e293b);
                border-color: transparent;
            }

            .nav-tabs-custom .nav-link.active {
                color: var(--theme-primary, #1e293b);
                background-color: transparent;
                border-bottom-color: var(--theme-accent, #c5a880);
            }

            .profile-info-tile {
                background-color: #f8fafc;
                border-color: #e2e8f0 !important;
                transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
            }

            .profile-info-tile:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
                border-color: var(--theme-accent, #c5a880) !important;
            }

            .profile-tile-icon {
                width: 44px;
                height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: #ffffff;
                color: var(--theme-accent, #c5a880);
                border: 1px solid #e2e8f0;
                box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
                font-size: 1rem;
            }

            .profile-tile-label {
                font-size: 0.7rem;
                letter-spacing: 0.05em;
            }

            .profile-input-group {
                border-radius: 0.5rem;
                overflow: hidden;
            }

            .profile-input-group .input-group-text {
                background-color: #f8fafc;
                border-color: #cbd5e1;
                padding: 0.55rem 0.85rem;
            }

            .profile-input-group .form-control {
                border-color: #cbd5e1;
                padding: 0.55rem 0.85rem;
                min-height: 42px;
            }

            .profile-input-group .form-control:focus {
                box-shadow: none;
                border-color: var(--theme-accent, #c5a880);
            }

            .profile-input-group:focus-within {
                box-shadow: 0 0 0 0.2rem rgba(197, 168, 128, 0.22);
            }

            .profile-input-group:focus-within .input-group-text,
            .profile-input-group:focus-within .profile-password-toggle {
                border-color: var(--theme-accent, #c5a880);
            }

            .profile-password-toggle {
                border-color: #cbd5e1;
                background-color: #f8fafc;
                color: #64748b;
            }

            .profile-password-toggle:hover {
                background-color: #f1f5f9;
                color: #1e293b;
            }

            /* Keep intl-tel-input completely free of input-group flex wrapping and ps-0 overlap */
            .profile-phone-wrapper .iti {
                width: 100%;
                display: block;
            }

            .profile-phone-wrapper .iti__flag-container {
                z-index: 3;
            }

            .profile-phone-wrapper .iti__selected-flag {
                background-color: #f8fafc;
                border-right: 1px solid #cbd5e1;
                border-top-left-radius: 0.5rem;
                border-bottom-left-radius: 0.5rem;
                padding: 0 12px;
            }

            .profile-phone-wrapper .iti--separate-dial-code .iti__selected-dial-code {
                margin-left: 8px;
                font-weight: 500;
                color: #334155;
            }

            .profile-phone-wrapper .form-control {
                width: 100%;
                min-height: 42px;
                border-radius: 0.5rem;
                border-color: #cbd5e1;
                padding-top: 0.55rem;
                padding-bottom: 0.55rem;
                padding-right: 0.85rem;
            }

            .profile-phone-wrapper .form-control:focus {
                border-color: var(--theme-accent, #c5a880);
                box-shadow: 0 0 0 0.2rem rgba(197, 168, 128, 0.22);
            }

            .fade-in {
                animation: profileFadeIn 0.35s ease;
            }

            @keyframes profileFadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-2px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 575.98px) {
                .profile-hero-banner {
                    height: 110px;
                }

                .profile-avatar-wrap {
                    margin-top: -52px;
                }

                .profile-avatar-img {
                    width: 104px;
                    height: 104px;
                }
            }
        </style>
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const phoneInput = document.getElementById('phone');
                const editTabEl = document.getElementById('edit-tab');
                const profileForm = document.getElementById('profileUpdateForm');

                function syncPhoneInputPadding() {
                    if (!phoneInput) {
                        return;
                    }

                    const itiContainer = phoneInput.closest('.iti');
                    if (!itiContainer) {
                        return;
                    }

                    const flagContainer = itiContainer.querySelector('.iti__flag-container');
                    const selectedFlag = itiContainer.querySelector('.iti__selected-flag');
                    const flagWidth = Math.max(
                        flagContainer ? flagContainer.getBoundingClientRect().width : 0,
                        selectedFlag ? selectedFlag.getBoundingClientRect().width : 0
                    );

                    if (flagWidth > 0) {
                        const targetPadding = Math.ceil(flagWidth + 18);
                        phoneInput.style.setProperty('padding-left', targetPadding + 'px', 'important');
                    }
                }

                function bindPhoneObservers() {
                    if (!phoneInput) {
                        return;
                    }

                    syncPhoneInputPadding();

                    const itiContainer = phoneInput.closest('.iti');
                    const flagContainer = itiContainer?.querySelector('.iti__flag-container');
                    if (flagContainer && typeof ResizeObserver !== 'undefined' && !flagContainer.dataset.paddingObserved) {
                        flagContainer.dataset.paddingObserved = '1';
                        const observer = new ResizeObserver(function () {
                            syncPhoneInputPadding();
                        });
                        observer.observe(flagContainer);
                    }

                    const itiInstance = window.intlTelInputGlobals?.getInstance(phoneInput);
                    if (itiInstance && itiInstance.promise && !phoneInput.dataset.itiPromiseBound) {
                        phoneInput.dataset.itiPromiseBound = '1';
                        itiInstance.promise.then(function () {
                            requestAnimationFrame(syncPhoneInputPadding);
                            setTimeout(syncPhoneInputPadding, 50);
                        });
                    }
                }

                if (phoneInput) {
                    requestAnimationFrame(bindPhoneObservers);
                    setTimeout(bindPhoneObservers, 150);
                    setTimeout(bindPhoneObservers, 500);

                    ['countrychange', 'input', 'focus'].forEach(function (evtName) {
                        phoneInput.addEventListener(evtName, function () {
                            requestAnimationFrame(syncPhoneInputPadding);
                        });
                    });
                }

                if (editTabEl) {
                    editTabEl.addEventListener('shown.bs.tab', function () {
                        requestAnimationFrame(bindPhoneObservers);
                        setTimeout(syncPhoneInputPadding, 60);
                        setTimeout(syncPhoneInputPadding, 200);
                    });
                }

                if (profileForm && phoneInput) {
                    profileForm.addEventListener('submit', function () {
                        if (phoneInput.value.trim() === '') {
                            return;
                        }

                        const itiInstance = window.intlTelInputGlobals?.getInstance(phoneInput);
                        if (itiInstance && typeof itiInstance.getNumber === 'function') {
                            const formattedNumber = itiInstance.getNumber();
                            if (formattedNumber) {
                                phoneInput.value = formattedNumber;
                            }
                        }
                    });
                }

                document.querySelectorAll('.js-switch-profile-tab').forEach(function (button) {
                    button.addEventListener('click', function () {
                        const targetSelector = button.getAttribute('data-target-tab');
                        const tabTrigger = targetSelector ? document.querySelector(targetSelector) : null;
                        if (tabTrigger && window.bootstrap?.Tab) {
                            window.bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
                            tabTrigger.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                    });
                });

                document.querySelectorAll('.js-toggle-password').forEach(function (toggleBtn) {
                    toggleBtn.addEventListener('click', function () {
                        const inputId = toggleBtn.getAttribute('data-target');
                        const targetInput = inputId ? document.getElementById(inputId) : null;
                        const icon = toggleBtn.querySelector('i');
                        if (!targetInput) {
                            return;
                        }

                        const reveal = targetInput.type === 'password';
                        targetInput.type = reveal ? 'text' : 'password';

                        if (icon) {
                            icon.classList.toggle('fa-eye', !reveal);
                            icon.classList.toggle('fa-eye-slash', reveal);
                        }
                    });
                });

                <?php if($errors->userDeletion->any()): ?>
                    const deletionModalEl = document.getElementById('confirmUserDeletionModal');
                    if (deletionModalEl && window.bootstrap?.Modal) {
                        window.bootstrap.Modal.getOrCreateInstance(deletionModalEl).show();
                    }
                <?php endif; ?>
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views/profile/edit.blade.php ENDPATH**/ ?>