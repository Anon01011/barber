<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-900 fw-bold">System Configuration</h1>
                <p class="text-muted mb-0">Manage global application settings, payments, and integrations.</p>
            </div>

            <div class="d-flex gap-2">
                <form action="<?php echo e(route('admin.system-settings.clear-cache')); ?>" method="POST" class="d-inline"
                    onsubmit="return confirm('This will clear all system caches. Continue?');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-white border shadow-sm text-danger fw-medium">
                        <i class="fas fa-sync-alt me-2"></i>Purge Cache
                    </button>
                </form>
                <button type="submit" form="settings-form" class="btn btn-primary shadow-sm fw-bold px-4">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>

        <form action="<?php echo e(route('admin.system-settings.update')); ?>" method="POST" enctype="multipart/form-data"
            id="settings-form" novalidate>
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="row g-4">
                <!-- Navigation Sidebar -->
                <div class="col-lg-3">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 1.5rem; z-index: 1;">
                        <div class="card-body p-2">
                            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                                aria-orientation="vertical">
                                <button class="nav-link active d-flex align-items-center mb-1 p-3" id="v-pills-general-tab"
                                    data-bs-toggle="pill" data-bs-target="#general" type="button" role="tab">
                                    <div class="icon-square bg-light text-dark rounded-3 me-3 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;">
                                        <i class="fas fa-sliders-h"></i>
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold">General</div>
                                        <div class="small opacity-75">Branding & Localization</div>
                                    </div>
                                </button>

                                <button class="nav-link d-flex align-items-center mb-1 p-3" id="v-pills-payment-tab"
                                    data-bs-toggle="pill" data-bs-target="#payment" type="button" role="tab">
                                    <div class="icon-square bg-light text-dark rounded-3 me-3 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold">Payments</div>
                                        <div class="small opacity-75">Gateways & Currency</div>
                                    </div>
                                </button>

                                <button class="nav-link d-flex align-items-center mb-1 p-3" id="v-pills-email-tab"
                                    data-bs-toggle="pill" data-bs-target="#email" type="button" role="tab">
                                    <div class="icon-square bg-light text-dark rounded-3 me-3 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold">Email Config</div>
                                        <div class="small opacity-75">SMTP & Drivers</div>
                                    </div>
                                </button>

                                <button class="nav-link d-flex align-items-center mb-1 p-3" id="v-pills-automation-tab"
                                    data-bs-toggle="pill" data-bs-target="#automation" type="button" role="tab">
                                    <div class="icon-square bg-light text-dark rounded-3 me-3 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;">
                                        <i class="fas fa-robot"></i>
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold">Automation</div>
                                        <div class="small opacity-75">Subscription Rules</div>
                                    </div>
                                </button>

                                <button class="nav-link d-flex align-items-center mb-1 p-3" id="v-pills-integrations-tab"
                                    data-bs-toggle="pill" data-bs-target="#integrations" type="button" role="tab">
                                    <div class="icon-square bg-light text-dark rounded-3 me-3 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;">
                                        <i class="fas fa-plug"></i>
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold">Integrations</div>
                                        <div class="small opacity-75">Analytics & SMS</div>
                                    </div>
                                </button>

                                <button class="nav-link d-flex align-items-center p-3" id="v-pills-website-tab"
                                    data-bs-toggle="pill" data-bs-target="#website" type="button" role="tab">
                                    <div class="icon-square bg-light text-dark rounded-3 me-3 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px;">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold">Website & CMS</div>
                                        <div class="small opacity-75">Landing, About, Contact & Legal</div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="tab-content" id="v-pills-tabContent">

                                <!-- General Section -->
                                <div class="tab-pane fade show active" id="general" role="tabpanel">
                                    <h5 class="fw-bold text-gray-800 mb-4">General Settings</h5>

                                    <div class="row g-4">
                                        <div class="col-md-12">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Application
                                                Identity</label>
                                            <input type="text" class="form-control form-control-lg" name="app_name"
                                                value="<?php echo e(old('app_name', trim($settings['app_name'] ?? config('app.name'), '"'))); ?>"
                                                placeholder="e.g. Salon SaaS">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Logo</label>
                                            <div class="card bg-light border-0 text-center p-3">
                                                <?php if(isset($settings['app_logo'])): ?>
                                                    <img src="<?php echo e(asset('storage/' . $settings['app_logo'])); ?>"
                                                        class="mx-auto d-block mb-3" style="max-height: 60px;"
                                                        id="logo-preview">
                                                <?php else: ?>
                                                    <img src="" class="mx-auto d-block mb-3 d-none" style="max-height: 60px;"
                                                        id="logo-preview-new">
                                                    <div id="logo-placeholder" class="text-muted mb-3"><i
                                                            class="far fa-image fa-2x"></i></div>
                                                <?php endif; ?>
                                                <input type="file" class="form-control form-control-sm" name="app_logo"
                                                    accept="image/*" onchange="previewImage(this, 'logo')">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label
                                                class="form-label small fw-bold text-muted text-uppercase">Favicon</label>
                                            <div class="card bg-light border-0 text-center p-3">
                                                <?php if(isset($settings['app_favicon'])): ?>
                                                    <img src="<?php echo e(asset('storage/' . $settings['app_favicon'])); ?>"
                                                        class="mx-auto d-block mb-3" style="max-height: 32px;"
                                                        id="favicon-preview">
                                                <?php else: ?>
                                                    <img src="" class="mx-auto d-block mb-3 d-none" style="max-height: 32px;"
                                                        id="favicon-preview-new">
                                                    <div id="favicon-placeholder" class="text-muted mb-3"><i
                                                            class="far fa-star fa-2x"></i></div>
                                                <?php endif; ?>
                                                <input type="file" class="form-control form-control-sm" name="app_favicon"
                                                    accept="image/*" onchange="previewImage(this, 'favicon')">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="my-2">
                                        </div>

                                        <div class="col-md-4">
                                            <label
                                                class="form-label small fw-bold text-muted text-uppercase">Timezone</label>
                                            <select class="form-select" name="app_timezone">
                                                <option value="UTC" <?php echo e(($settings['app_timezone'] ?? 'UTC') == 'UTC' ? 'selected' : ''); ?>>UTC</option>
                                                <option value="America/New_York" <?php echo e(($settings['app_timezone'] ?? '') == 'America/New_York' ? 'selected' : ''); ?>>America/New York</option>
                                                <option value="Europe/London" <?php echo e(($settings['app_timezone'] ?? '') == 'Europe/London' ? 'selected' : ''); ?>>Europe/London</option>
                                                <option value="Asia/Kolkata" <?php echo e(($settings['app_timezone'] ?? '') == 'Asia/Kolkata' ? 'selected' : ''); ?>>Asia/Kolkata</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Date
                                                Format</label>
                                            <select class="form-select" name="date_format">
                                                <option value="Y-m-d" <?php echo e(($settings['date_format'] ?? 'Y-m-d') == 'Y-m-d' ? 'selected' : ''); ?>>YYYY-MM-DD</option>
                                                <option value="m/d/Y" <?php echo e(($settings['date_format'] ?? '') == 'm/d/Y' ? 'selected' : ''); ?>>MM/DD/YYYY</option>
                                                <option value="d/m/Y" <?php echo e(($settings['date_format'] ?? '') == 'd/m/Y' ? 'selected' : ''); ?>>DD/MM/YYYY</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Time
                                                Format</label>
                                            <select class="form-select" name="time_format">
                                                <option value="H:i" <?php echo e(($settings['time_format'] ?? 'H:i') == 'H:i' ? 'selected' : ''); ?>>24 Hour (14:30)</option>
                                                <option value="h:i A" <?php echo e(($settings['time_format'] ?? '') == 'h:i A' ? 'selected' : ''); ?>>12 Hour (02:30 PM)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Section -->
                                <div class="tab-pane fade" id="payment" role="tabpanel">
                                    <h5 class="fw-bold text-gray-800 mb-4">Payment & Currency</h5>

                                    <div class="row g-4 text-center mb-4">
                                        <div class="col-md-6">
                                            <div
                                                class="card h-100 <?php echo e(($settings['enable_online_payment'] ?? true) ? 'border-primary bg-primary-subtle' : 'border-light bg-light'); ?>">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                                        <i
                                                            class="fas fa-credit-card fa-2x mb-2 <?php echo e(($settings['enable_online_payment'] ?? true) ? 'text-primary' : 'text-muted'); ?>"></i>
                                                    </div>
                                                    <h6 class="fw-bold">Online Payments</h6>
                                                    <div class="form-check form-switch d-flex justify-content-center">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            name="enable_online_payment" value="1" <?php echo e(old('enable_online_payment', $settings['enable_online_payment'] ?? true) ? 'checked' : ''); ?>>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div
                                                class="card h-100 <?php echo e(($settings['enable_manual_payment'] ?? true) ? 'border-success bg-success-subtle' : 'border-light bg-light'); ?>">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                                        <i
                                                            class="fas fa-file-invoice-dollar fa-2x mb-2 <?php echo e(($settings['enable_manual_payment'] ?? true) ? 'text-success' : 'text-muted'); ?>"></i>
                                                    </div>
                                                    <h6 class="fw-bold">Manual Payments (Offline)</h6>
                                                    <div class="form-check form-switch d-flex justify-content-center">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            name="enable_manual_payment" value="1" <?php echo e(old('enable_manual_payment', $settings['enable_manual_payment'] ?? true) ? 'checked' : ''); ?>>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Currency
                                                Code</label>
                                            <select class="form-select" name="currency" id="currency">
                                                <option value="USD" <?php echo e(($settings['currency'] ?? '') == 'USD' ? 'selected' : ''); ?>>USD - US Dollar</option>
                                                <option value="EUR" <?php echo e(($settings['currency'] ?? '') == 'EUR' ? 'selected' : ''); ?>>EUR - Euro</option>
                                                <option value="GBP" <?php echo e(($settings['currency'] ?? '') == 'GBP' ? 'selected' : ''); ?>>GBP - British Pound</option>
                                                <option value="INR" <?php echo e(($settings['currency'] ?? '') == 'INR' ? 'selected' : ''); ?>>INR - Indian Rupee</option>
                                                <option value="AED" <?php echo e(($settings['currency'] ?? '') == 'AED' ? 'selected' : ''); ?>>AED - UAE Dirham</option>
                                                <option value="QAR" <?php echo e(($settings['currency'] ?? '') == 'QAR' ? 'selected' : ''); ?>>QAR - Qatari Riyal</option>
                                                <option value="SAR" <?php echo e(($settings['currency'] ?? '') == 'SAR' ? 'selected' : ''); ?>>SAR - Saudi Riyal</option>
                                                <option value="CAD" <?php echo e(($settings['currency'] ?? '') == 'CAD' ? 'selected' : ''); ?>>CAD - Canadian Dollar</option>
                                                <option value="AUD" <?php echo e(($settings['currency'] ?? '') == 'AUD' ? 'selected' : ''); ?>>AUD - Australian Dollar</option>
                                                <option value="JPY" <?php echo e(($settings['currency'] ?? '') == 'JPY' ? 'selected' : ''); ?>>JPY - Japanese Yen</option>
                                                <option value="CNY" <?php echo e(($settings['currency'] ?? '') == 'CNY' ? 'selected' : ''); ?>>CNY - Chinese Yuan</option>
                                                <option value="CHF" <?php echo e(($settings['currency'] ?? '') == 'CHF' ? 'selected' : ''); ?>>CHF - Swiss Franc</option>
                                                <option value="SGD" <?php echo e(($settings['currency'] ?? '') == 'SGD' ? 'selected' : ''); ?>>SGD - Singapore Dollar</option>
                                                <option value="ZAR" <?php echo e(($settings['currency'] ?? '') == 'ZAR' ? 'selected' : ''); ?>>ZAR - South African Rand</option>
                                                <option value="BRL" <?php echo e(($settings['currency'] ?? '') == 'BRL' ? 'selected' : ''); ?>>BRL - Brazilian Real</option>
                                                <option value="RUB" <?php echo e(($settings['currency'] ?? '') == 'RUB' ? 'selected' : ''); ?>>RUB - Russian Ruble</option>
                                                <option value="KRW" <?php echo e(($settings['currency'] ?? '') == 'KRW' ? 'selected' : ''); ?>>KRW - South Korean Won</option>
                                                <option value="TRY" <?php echo e(($settings['currency'] ?? '') == 'TRY' ? 'selected' : ''); ?>>TRY - Turkish Lira</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Symbol</label>
                                            <select class="form-select" name="currency_symbol" id="currency_symbol">
                                                <option value="$" <?php echo e(($settings['currency_symbol'] ?? '') == '$' ? 'selected' : ''); ?>>$ (Dollar/Peso)</option>
                                                <option value="€" <?php echo e(($settings['currency_symbol'] ?? '') == '€' ? 'selected' : ''); ?>>€ (Euro)</option>
                                                <option value="£" <?php echo e(($settings['currency_symbol'] ?? '') == '£' ? 'selected' : ''); ?>>£ (Pound)</option>
                                                <option value="₹" <?php echo e(($settings['currency_symbol'] ?? '') == '₹' ? 'selected' : ''); ?>>₹ (Rupee)</option>
                                                <option value="د.إ" <?php echo e(($settings['currency_symbol'] ?? '') == 'د.إ' ? 'selected' : ''); ?>>د.إ (AED)</option>
                                                <option value="QR" <?php echo e(($settings['currency_symbol'] ?? '') == 'QR' ? 'selected' : ''); ?>>QR (Qatari Riyal)</option>
                                                <option value="SR" <?php echo e(($settings['currency_symbol'] ?? '') == 'SR' ? 'selected' : ''); ?>>SR (Saudi Riyal)</option>
                                                <option value="¥" <?php echo e(($settings['currency_symbol'] ?? '') == '¥' ? 'selected' : ''); ?>>¥ (Yen/Yuan)</option>
                                                <option value="Fr" <?php echo e(($settings['currency_symbol'] ?? '') == 'Fr' ? 'selected' : ''); ?>>Fr (Franc)</option>
                                                <option value="S$" <?php echo e(($settings['currency_symbol'] ?? '') == 'S$' ? 'selected' : ''); ?>>S$ (SGD)</option>
                                                <option value="R" <?php echo e(($settings['currency_symbol'] ?? '') == 'R' ? 'selected' : ''); ?>>R (Rand)</option>
                                                <option value="R$" <?php echo e(($settings['currency_symbol'] ?? '') == 'R$' ? 'selected' : ''); ?>>R$ (Real)</option>
                                                <option value="₽" <?php echo e(($settings['currency_symbol'] ?? '') == '₽' ? 'selected' : ''); ?>>₽ (Ruble)</option>
                                                <option value="₩" <?php echo e(($settings['currency_symbol'] ?? '') == '₩' ? 'selected' : ''); ?>>₩ (Won)</option>
                                                <option value="₺" <?php echo e(($settings['currency_symbol'] ?? '') == '₺' ? 'selected' : ''); ?>>₺ (Lira)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Tax Rate
                                                (%)</label>
                                            <input type="number" step="0.01" class="form-control" name="tax_rate"
                                                value="<?php echo e($settings['tax_rate'] ?? 0); ?>">
                                        </div>

                                        <div class="col-12 mt-4 mb-2">
                                            <h6 class="fw-bold text-dark border-bottom pb-2">Stripe Configuration</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-muted small">Publishable Key</label>
                                            <input type="text" class="form-control" name="stripe_publishable_key"
                                                value="<?php echo e($settings['stripe_publishable_key'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-muted small">Secret Key</label>
                                            <input type="password" class="form-control" name="stripe_secret_key"
                                                autocomplete="new-password"
                                                placeholder="<?php echo e(!empty($configuredSecrets['stripe_secret_key']) ? '•••••••• (Configured — leave blank to keep)' : 'Enter Stripe secret key'); ?>"
                                                value="">
                                        </div>

                                        <div class="col-12 mt-4 mb-2">
                                            <h6 class="fw-bold text-dark border-bottom pb-2">PayPal Configuration</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-muted small">Client ID</label>
                                            <input type="text" class="form-control" name="paypal_client_id"
                                                value="<?php echo e($settings['paypal_client_id'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-muted small">Secret</label>
                                            <input type="password" class="form-control" name="paypal_secret"
                                                autocomplete="new-password"
                                                placeholder="<?php echo e(!empty($configuredSecrets['paypal_secret']) ? '•••••••• (Configured — leave blank to keep)' : 'Enter PayPal secret'); ?>"
                                                value="">
                                        </div>
                                    </div>
                                </div>

                                <!-- Email Section -->
                                <div class="tab-pane fade" id="email" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="fw-bold text-gray-800 mb-0">Email Configuration</h5>
                                        <button type="button" class="btn btn-sm btn-info text-white shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#testEmailModal">
                                            <i class="fas fa-paper-plane me-1"></i> Send Test
                                        </button>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Mail
                                                Driver</label>
                                            <select class="form-select form-select-lg" name="mail_driver" id="mail_driver"
                                                onchange="toggleMailFields()">
                                                <option value="smtp" <?php echo e(($settings['mail_driver'] ?? 'smtp') == 'smtp' ? 'selected' : ''); ?>>SMTP (Recommended)</option>
                                                <option value="mailgun" <?php echo e(($settings['mail_driver'] ?? '') == 'mailgun' ? 'selected' : ''); ?>>Mailgun</option>
                                                <option value="ses" <?php echo e(($settings['mail_driver'] ?? '') == 'ses' ? 'selected' : ''); ?>>Amazon SES</option>
                                                <option value="log" <?php echo e(($settings['mail_driver'] ?? '') == 'log' ? 'selected' : ''); ?>>Log File (Debug)</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Sender
                                                Email</label>
                                            <input type="email" class="form-control" name="mail_from_address"
                                                value="<?php echo e($settings['mail_from_address'] ?? config('mail.from.address')); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Sender
                                                Name</label>
                                            <input type="text" class="form-control" name="mail_from_name"
                                                value="<?php echo e($settings['mail_from_name'] ?? config('mail.from.name')); ?>">
                                        </div>

                                        <!-- SMTP Fields -->
                                        <div id="smtp_fields" class="driver-fields col-12 row g-3 mt-2">
                                            <div class="col-12">
                                                <h6 class="border-bottom pb-2 fw-bold">SMTP Settings</h6>
                                            </div>
                                            <div class="col-md-8">
                                                <label class="form-label text-muted small">Host</label>
                                                <input type="text" class="form-control" name="mail_host"
                                                    value="<?php echo e($settings['mail_host'] ?? ''); ?>"
                                                    placeholder="smtp.example.com">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small">Port</label>
                                                <input type="number" class="form-control" name="mail_port"
                                                    value="<?php echo e(trim($settings['mail_port'] ?? '587', '"')); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small">Username</label>
                                                <input type="text" class="form-control" name="mail_username"
                                                    value="<?php echo e($settings['mail_username'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small">Password</label>
                                                <input type="password" class="form-control" name="mail_password"
                                                    autocomplete="new-password"
                                                    placeholder="<?php echo e(!empty($configuredSecrets['mail_password']) ? '•••••••• (Configured — leave blank to keep)' : 'Enter SMTP password'); ?>"
                                                    value="">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small">Encryption</label>
                                                <select class="form-select" name="mail_encryption">
                                                    <option value="tls" <?php echo e(($settings['mail_encryption'] ?? 'tls') == 'tls' ? 'selected' : ''); ?>>TLS</option>
                                                    <option value="ssl" <?php echo e(($settings['mail_encryption'] ?? '') == 'ssl' ? 'selected' : ''); ?>>SSL</option>
                                                    <option value="" <?php echo e(($settings['mail_encryption'] ?? '') == '' ? 'selected' : ''); ?>>None</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Other drivers hidden for brevity but structure maintained -->
                                        <div id="mailgun_fields" class="driver-fields col-12 row g-3 mt-2"
                                            style="display: none;">
                                            <div class="col-12">
                                                <h6 class="border-bottom pb-2 fw-bold">Mailgun Settings</h6>
                                            </div>
                                            <div class="col-md-6"><input type="text" class="form-control"
                                                    name="mailgun_domain" placeholder="Domain"
                                                    value="<?php echo e($settings['mailgun_domain'] ?? ''); ?>"></div>
                                            <div class="col-md-6"><input type="password" class="form-control"
                                                    name="mailgun_secret" autocomplete="new-password"
                                                    placeholder="<?php echo e(!empty($configuredSecrets['mailgun_secret']) ? '•••••••• (Configured — leave blank to keep)' : 'Secret'); ?>"
                                                    value=""></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Automation Section -->
                                <div class="tab-pane fade" id="automation" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="fw-bold text-gray-800 mb-0">Automation Rules</h5>
                                        <a href="<?php echo e(route('admin.email-templates.index')); ?>"
                                            class="btn btn-sm btn-outline-primary shadow-sm">
                                            <i class="fas fa-edit me-1"></i> Templates
                                        </a>
                                    </div>

                                    <div class="row g-4">
                                        <!-- Expired Logic -->
                                        <div class="col-lg-12">
                                            <div class="card border border-danger-subtle bg-danger-subtle h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-start gap-3">
                                                        <div class="bg-white p-2 rounded-circle text-danger shadow-sm">
                                                            <i class="fas fa-ban fa-lg"></i>
                                                        </div>
                                                        <div class="w-100">
                                                            <div class="form-check form-switch float-end">
                                                                <input class="form-check-input" type="checkbox"
                                                                    style="width: 3em; height: 1.5em;" role="switch"
                                                                    name="email_subscription_expired_enabled" value="1" <?php echo e(($settings['email_subscription_expired_enabled'] ?? true) ? 'checked' : ''); ?>>
                                                            </div>
                                                            <h6 class="fw-bold text-danger mb-1">Subscription Expiration
                                                                Handling</h6>
                                                            <p class="small text-muted mb-0">
                                                                Automatically deactivate salon and send "Expired" email on
                                                                end date.
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Warnings Logic -->
                                        <div class="col-lg-12">
                                            <div class="card border border-warning-subtle bg-warning-subtle h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-start gap-3">
                                                        <div class="bg-white p-2 rounded-circle text-warning shadow-sm">
                                                            <i class="fas fa-bell fa-lg"></i>
                                                        </div>
                                                        <div class="w-100">
                                                            <div class="form-check form-switch float-end">
                                                                <input class="form-check-input" type="checkbox"
                                                                    style="width: 3em; height: 1.5em;" role="switch"
                                                                    name="email_subscription_expiring_soon_enabled"
                                                                    value="1" <?php echo e(($settings['email_subscription_expiring_soon_enabled'] ?? true) ? 'checked' : ''); ?>>
                                                            </div>
                                                            <h6 class="fw-bold text-dark mb-3">Expiration Reminders</h6>

                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label small fw-bold opacity-75">1st
                                                                        Notice (Days Before)</label>
                                                                    <div class="input-group bg-white rounded shadow-sm">
                                                                        <span
                                                                            class="input-group-text border-0 bg-transparent"><i
                                                                                class="far fa-clock"></i></span>
                                                                        <input type="number" class="form-control border-0"
                                                                            name="email_subscription_expiring_soon_days_1"
                                                                            value="<?php echo e($settings['email_subscription_expiring_soon_days_1'] ?? 7); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label
                                                                        class="form-label small fw-bold opacity-75">Urgent
                                                                        Notice (Days Before)</label>
                                                                    <div class="input-group bg-white rounded shadow-sm">
                                                                        <span
                                                                            class="input-group-text border-0 bg-transparent text-danger"><i
                                                                                class="fas fa-exclamation-circle"></i></span>
                                                                        <input type="number" class="form-control border-0"
                                                                            name="email_subscription_expiring_soon_days_2"
                                                                            value="<?php echo e($settings['email_subscription_expiring_soon_days_2'] ?? 3); ?>">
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

                                <!-- Integrations Section -->
                                <div class="tab-pane fade" id="integrations" role="tabpanel">
                                    <h5 class="fw-bold text-gray-800 mb-4">Integrations</h5>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Google
                                                Analytics ID</label>
                                            <input type="text" class="form-control" name="google_analytics_id"
                                                value="<?php echo e($settings['google_analytics_id'] ?? ''); ?>"
                                                placeholder="G-XXXXXXXX">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Facebook Pixel
                                                ID</label>
                                            <input type="text" class="form-control" name="facebook_pixel_id"
                                                value="<?php echo e($settings['facebook_pixel_id'] ?? ''); ?>">
                                        </div>

                                        <div class="col-12">
                                            <hr>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    name="enable_sms" value="1" <?php echo e(($settings['enable_sms'] ?? false) ? 'checked' : ''); ?>>
                                                <label class="form-check-label fw-bold">Enable SMS Gateway (Twilio)</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="twilio_sid" placeholder="SID"
                                                value="<?php echo e($settings['twilio_sid'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="password" class="form-control" name="twilio_token"
                                                autocomplete="new-password"
                                                placeholder="<?php echo e(!empty($configuredSecrets['twilio_token']) ? '•••••••• (Configured — leave blank to keep)' : 'Auth Token'); ?>"
                                                value="">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="twilio_from"
                                                placeholder="From Number" value="<?php echo e($settings['twilio_from'] ?? ''); ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- Website & CMS Section -->
                                <div class="tab-pane fade" id="website" role="tabpanel">
                                    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                                        <div>
                                            <h5 class="fw-bold text-gray-800 mb-1">Public Website &amp; CMS Management</h5>
                                            <p class="text-muted small mb-0">Control landing page, about story, contact details, legal agreements, and dynamic FAQ.</p>
                                        </div>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-semibold">
                                            <i class="fas fa-cloud-upload-alt me-1"></i> SaaS Platform CMS
                                        </span>
                                    </div>

                                    <!-- CMS 6 Sub-Tabs Navigation -->
                                    <ul class="nav nav-pills mb-4 p-2 bg-light rounded-3 gap-2 border flex-wrap" id="cms-subtabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active fw-semibold" id="cms-home-tab" data-bs-toggle="pill" data-bs-target="#cms-home" type="button" role="tab">
                                                <i class="fas fa-home me-2"></i>Home Page
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-semibold" id="cms-about-tab" data-bs-toggle="pill" data-bs-target="#cms-about" type="button" role="tab">
                                                <i class="fas fa-info-circle me-2"></i>About Us
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-semibold" id="cms-contact-tab" data-bs-toggle="pill" data-bs-target="#cms-contact" type="button" role="tab">
                                                <i class="fas fa-address-book me-2"></i>Contact &amp; Socials
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-semibold" id="cms-terms-tab" data-bs-toggle="pill" data-bs-target="#cms-terms" type="button" role="tab">
                                                <i class="fas fa-file-contract me-2"></i>Terms &amp; Conditions
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-semibold" id="cms-privacy-tab" data-bs-toggle="pill" data-bs-target="#cms-privacy" type="button" role="tab">
                                                <i class="fas fa-user-shield me-2"></i>Privacy Policy
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-semibold" id="cms-reviews-tab" data-bs-toggle="pill" data-bs-target="#cms-reviews" type="button" role="tab">
                                                <i class="fas fa-star me-2"></i>Reviews &amp; Testimonials
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-semibold" id="cms-faq-tab" data-bs-toggle="pill" data-bs-target="#cms-faq" type="button" role="tab">
                                                <i class="fas fa-question-circle me-2"></i>FAQ Questions
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- Sub-Tabs Content Panes -->
                                    <div class="tab-content" id="cms-subtabs-content">

                                        <!-- ==================== TAB 1: HOME PAGE CONTENT ==================== -->
                                        <div class="tab-pane fade show active" id="cms-home" role="tabpanel">
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3">
                                                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-heading me-2 text-primary"></i>Hero Section &amp; Main CTA</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Announcement Badge</label>
                                                            <input type="text" class="form-control" name="hero_badge"
                                                                value="<?php echo e(old('hero_badge', $settings['hero_badge'] ?? '✨ The All-In-One Cloud Platform for Salons & Barbershops')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Hero Main Headline</label>
                                                            <input type="text" class="form-control form-control-lg fw-semibold" name="hero_title"
                                                                value="<?php echo e(old('hero_title', $settings['hero_title'] ?? 'Supercharge Your Salon & Barbershop Operations & Growth')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Hero Subtitle / Description</label>
                                                            <textarea class="form-control" name="hero_subtitle" rows="3"><?php echo e(old('hero_subtitle', $settings['hero_subtitle'] ?? 'Effortless 24/7 online appointments, omnichannel cloud POS, automated client retention, staff commissions, and multi-branch control built for modern beauty & grooming leaders.')); ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Primary CTA Button Text</label>
                                                            <input type="text" class="form-control" name="hero_primary_btn_text"
                                                                value="<?php echo e(old('hero_primary_btn_text', $settings['hero_primary_btn_text'] ?? 'Start 14-Day Free Trial')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Primary CTA URL / Route</label>
                                                            <input type="text" class="form-control" name="hero_primary_btn_url"
                                                                value="<?php echo e(old('hero_primary_btn_url', $settings['hero_primary_btn_url'] ?? '/register-salon')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Secondary CTA Button Text</label>
                                                            <input type="text" class="form-control" name="hero_secondary_btn_text"
                                                                value="<?php echo e(old('hero_secondary_btn_text', $settings['hero_secondary_btn_text'] ?? 'View Pricing Plans')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Secondary CTA URL</label>
                                                            <input type="text" class="form-control" name="hero_secondary_btn_url"
                                                                value="<?php echo e(old('hero_secondary_btn_url', $settings['hero_secondary_btn_url'] ?? '#plans-section')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Custom Hero Image (Optional)</label>
                                                            <input type="file" class="form-control" name="hero_image" accept="image/*" onchange="previewImage(this, 'hero')">
                                                            <div class="form-text">Recommended size: 1600x1000px JPG/PNG/WebP. Leave empty to use default platform visual.</div>
                                                            <?php if(isset($settings['hero_image']) && !empty($settings['hero_image'])): ?>
                                                                <div class="mt-2">
                                                                    <span class="small text-muted me-2">Current Image:</span>
                                                                    <img src="<?php echo e(asset('storage/' . $settings['hero_image'])); ?>" class="img-thumbnail rounded" style="max-height: 80px;" id="hero-preview">
                                                                </div>
                                                            <?php endif; ?>
                                                            <img src="" class="img-thumbnail rounded mt-2 d-none" style="max-height: 80px;" id="hero-preview-new">
                                                        </div>

                                                        <!-- Platform Live Counters -->
                                                        <div class="col-12 mt-3 pt-3 border-top">
                                                            <label class="form-label small fw-bold text-muted text-uppercase d-block mb-2">Live Highlight Stats Strip</label>
                                                            <div class="row g-2">
                                                                <div class="col-md-3">
                                                                    <div class="input-group input-group-sm">
                                                                        <input type="text" class="form-control fw-bold" name="hero_stat_1_val" placeholder="Value" value="<?php echo e(old('hero_stat_1_val', $settings['hero_stat_1_val'] ?? '15k+')); ?>">
                                                                        <input type="text" class="form-control" name="hero_stat_1_lbl" placeholder="Label" value="<?php echo e(old('hero_stat_1_lbl', $settings['hero_stat_1_lbl'] ?? 'Active Salons & Barbers')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="input-group input-group-sm">
                                                                        <input type="text" class="form-control fw-bold" name="hero_stat_2_val" placeholder="Value" value="<?php echo e(old('hero_stat_2_val', $settings['hero_stat_2_val'] ?? '4.9 ★')); ?>">
                                                                        <input type="text" class="form-control" name="hero_stat_2_lbl" placeholder="Label" value="<?php echo e(old('hero_stat_2_lbl', $settings['hero_stat_2_lbl'] ?? 'Software Satisfaction')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="input-group input-group-sm">
                                                                        <input type="text" class="form-control fw-bold" name="hero_stat_3_val" placeholder="Value" value="<?php echo e(old('hero_stat_3_val', $settings['hero_stat_3_val'] ?? '99.9%')); ?>">
                                                                        <input type="text" class="form-control" name="hero_stat_3_lbl" placeholder="Label" value="<?php echo e(old('hero_stat_3_lbl', $settings['hero_stat_3_lbl'] ?? 'Cloud Uptime SLA')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="input-group input-group-sm">
                                                                        <input type="text" class="form-control fw-bold" name="hero_stat_4_val" placeholder="Value" value="<?php echo e(old('hero_stat_4_val', $settings['hero_stat_4_val'] ?? '100%')); ?>">
                                                                        <input type="text" class="form-control" name="hero_stat_4_lbl" placeholder="Label" value="<?php echo e(old('hero_stat_4_lbl', $settings['hero_stat_4_lbl'] ?? 'PCI-DSS Compliant')); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Bottom VIP Banner -->
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3">
                                                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-bullhorn me-2 text-info"></i>Bottom Conversion Banner</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Banner Tag</label>
                                                            <input type="text" class="form-control" name="cta_banner_tag"
                                                                value="<?php echo e(old('cta_banner_tag', $settings['cta_banner_tag'] ?? 'Transform Your Business')); ?>">
                                                        </div>
                                                        <div class="col-md-8">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Banner Headline</label>
                                                            <input type="text" class="form-control" name="cta_banner_title"
                                                                value="<?php echo e(old('cta_banner_title', $settings['cta_banner_title'] ?? 'Ready to Modernize Your Salon Operations?')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Banner Subtitle</label>
                                                            <textarea class="form-control" name="cta_banner_subtitle" rows="2"><?php echo e(old('cta_banner_subtitle', $settings['cta_banner_subtitle'] ?? 'Join over 15,000 salon and barbershop owners who trust us with their bookings, payments, and client relationships.')); ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Banner Button Text</label>
                                                            <input type="text" class="form-control" name="cta_banner_btn_text"
                                                                value="<?php echo e(old('cta_banner_btn_text', $settings['cta_banner_btn_text'] ?? 'Register Salon Now')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Banner Button URL</label>
                                                            <input type="text" class="form-control" name="cta_banner_btn_url"
                                                                value="<?php echo e(old('cta_banner_btn_url', $settings['cta_banner_btn_url'] ?? '/register-salon')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ==================== TAB 2: ABOUT US PAGE ==================== -->
                                        <div class="tab-pane fade" id="cms-about" role="tabpanel">
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3">
                                                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-info-circle me-2 text-warning"></i>About Us Story &amp; Purpose</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">About Page Hero Title</label>
                                                            <input type="text" class="form-control" name="about_hero_title"
                                                                value="<?php echo e(old('about_hero_title', $settings['about_hero_title'] ?? 'Powering Modern Salons & Barbershops Globally')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">About Page Hero Subtitle</label>
                                                            <textarea class="form-control" name="about_hero_subtitle" rows="2"><?php echo e(old('about_hero_subtitle', $settings['about_hero_subtitle'] ?? 'We empower beauty entrepreneurs, barbers, and multi-branch salon brands with intelligent technology, frictionless bookings, and automated growth.')); ?></textarea>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Heritage / Story Headline</label>
                                                            <input type="text" class="form-control" name="about_story_title"
                                                                value="<?php echo e(old('about_story_title', $settings['about_story_title'] ?? 'Our Mission & Heritage')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Story Paragraph 1</label>
                                                            <textarea class="form-control" name="about_story_p1" rows="5"><?php echo e(old('about_story_p1', $settings['about_story_p1'] ?? 'Born out of a genuine passion for grooming artistry and operational excellence, our platform bridges traditional craftsmanship with cutting-edge cloud intelligence. From single-chair independent barbers to luxury multi-location hair spas, we provide the digital foundation to grow sustainably.')); ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Story Paragraph 2</label>
                                                            <textarea class="form-control" name="about_story_p2" rows="5"><?php echo e(old('about_story_p2', $settings['about_story_p2'] ?? 'We believe technology should simplify your day, not complicate it. Our mission is to eliminate phone tag, automate scheduling, optimize inventory, and track team commissions effortlessly so you can focus on delivering unforgettable client transformations.')); ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Our Mission Statement</label>
                                                            <textarea class="form-control" name="about_mission" rows="4"><?php echo e(old('about_mission', $settings['about_mission'] ?? 'To empower beauty and grooming professionals worldwide with intuitive, enterprise-grade software that accelerates growth, elevates client loyalty, and maximizes profitability.')); ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Our Vision Statement</label>
                                                            <textarea class="form-control" name="about_vision" rows="4"><?php echo e(old('about_vision', $settings['about_vision'] ?? 'To be the world’s most trusted salon management ecosystem, defining the standard for salon operations, guest experiences, and business automation.')); ?></textarea>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">About Page Featured Image (Optional)</label>
                                                            <input type="file" class="form-control" name="about_image" accept="image/*" onchange="previewImage(this, 'about')">
                                                            <div class="form-text">Recommended size: 1200x800px JPG/PNG/WebP. Leave empty to use default photo.</div>
                                                            <?php if(isset($settings['about_image']) && !empty($settings['about_image'])): ?>
                                                                <div class="mt-2">
                                                                    <span class="small text-muted me-2">Current Image:</span>
                                                                    <img src="<?php echo e(asset('storage/' . $settings['about_image'])); ?>" class="img-thumbnail rounded" style="max-height: 80px;" id="about-preview">
                                                                </div>
                                                            <?php endif; ?>
                                                            <img src="" class="img-thumbnail rounded mt-2 d-none" style="max-height: 80px;" id="about-preview-new">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ==================== TAB 3: CONTACT & SOCIALS ==================== -->
                                        <div class="tab-pane fade" id="cms-contact" role="tabpanel">
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3">
                                                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-map-marked-alt me-2 text-success"></i>Contact Details &amp; Social Channels</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Contact Phone</label>
                                                            <input type="text" class="form-control" name="contact_phone"
                                                                value="<?php echo e(old('contact_phone', $settings['contact_phone'] ?? '+974 66266581')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Contact Email</label>
                                                            <input type="email" class="form-control" name="contact_email"
                                                                value="<?php echo e(old('contact_email', $settings['contact_email'] ?? 'info@fsqatar.com')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Physical Headquarters Address</label>
                                                            <input type="text" class="form-control" name="contact_address"
                                                                value="<?php echo e(old('contact_address', $settings['contact_address'] ?? 'Salwa Road, Doha, State of Qatar')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Operating / Support Hours</label>
                                                            <input type="text" class="form-control" name="contact_working_hours"
                                                                value="<?php echo e(old('contact_working_hours', $settings['contact_working_hours'] ?? 'Mon – Sun: 8:00 AM – 9:00 PM')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Google Maps Embed URL / Iframe Code (Optional)</label>
                                                            <input type="text" class="form-control" name="contact_map_iframe"
                                                                value="<?php echo e(old('contact_map_iframe', $settings['contact_map_iframe'] ?? '')); ?>"
                                                                placeholder="https://maps.google.com/maps?q=... or full iframe embed URL">
                                                        </div>

                                                        <!-- Social Media Links -->
                                                        <div class="col-12 pt-3 border-top">
                                                            <label class="form-label small fw-bold text-muted text-uppercase d-block mb-2">Social Media Channels</label>
                                                            <div class="row g-2">
                                                                <div class="col-md-4">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text"><i class="fab fa-facebook-f text-primary"></i></span>
                                                                        <input type="url" class="form-control" name="social_facebook" placeholder="Facebook URL" value="<?php echo e(old('social_facebook', $settings['social_facebook'] ?? 'https://facebook.com')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text"><i class="fab fa-instagram text-danger"></i></span>
                                                                        <input type="url" class="form-control" name="social_instagram" placeholder="Instagram URL" value="<?php echo e(old('social_instagram', $settings['social_instagram'] ?? 'https://instagram.com')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text"><i class="fab fa-twitter text-info"></i></span>
                                                                        <input type="url" class="form-control" name="social_twitter" placeholder="Twitter/X URL" value="<?php echo e(old('social_twitter', $settings['social_twitter'] ?? 'https://twitter.com')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text"><i class="fab fa-linkedin-in text-primary"></i></span>
                                                                        <input type="url" class="form-control" name="social_linkedin" placeholder="LinkedIn URL" value="<?php echo e(old('social_linkedin', $settings['social_linkedin'] ?? 'https://linkedin.com')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text"><i class="fab fa-youtube text-danger"></i></span>
                                                                        <input type="url" class="form-control" name="social_youtube" placeholder="YouTube URL" value="<?php echo e(old('social_youtube', $settings['social_youtube'] ?? '')); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ==================== TAB 4: TERMS & CONDITIONS ==================== -->
                                        <div class="tab-pane fade" id="cms-terms" role="tabpanel">
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-file-contract me-2 text-danger"></i>SaaS Platform Terms &amp; Conditions</h6>
                                                        <small class="text-muted">Manage numbered legal sections dynamically. Table of contents and reading pane auto-update.</small>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-sm btn-primary" onclick="addTermsSectionRow()">
                                                            <i class="fas fa-plus me-1"></i>Add Terms Section
                                                        </button>
                                                        <a href="<?php echo e(route('terms')); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-external-link-alt me-1"></i>View Live Terms
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="alert alert-info py-2 small mb-3">
                                                        <i class="fas fa-info-circle me-1"></i> <strong>SaaS Architecture Note:</strong> This page governs the SaaS cloud platform service for salon partners and public users. Individual salons configure their own internal cancellation and booking rules inside their salon admin panel.
                                                    </div>

                                                    <div class="row g-3 mb-4">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Terms Page Title</label>
                                                            <input type="text" class="form-control" name="terms_page_title"
                                                                value="<?php echo e(old('terms_page_title', $settings['terms_page_title'] ?? 'Terms & Conditions')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Last Updated Label</label>
                                                            <input type="text" class="form-control" name="terms_last_updated"
                                                                value="<?php echo e(old('terms_last_updated', $settings['terms_last_updated'] ?? 'November 2026')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Terms Page Subtitle</label>
                                                            <textarea class="form-control" name="terms_page_subtitle" rows="2"><?php echo e(old('terms_page_subtitle', $settings['terms_page_subtitle'] ?? 'SaaS Platform Service Agreement, Master Subscription Terms, and Salon Partner Policies.')); ?></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="small fw-bold text-muted text-uppercase">Dynamic Terms &amp; Conditions Sections</span>
                                                        <span class="badge bg-secondary-subtle text-secondary">Auto-generates Table of Contents</span>
                                                    </div>

                                                    <input type="hidden" name="terms_sections_present" value="1">

                                                    <?php
                                                        $landingCtrl = app(\App\Http\Controllers\LandingPageController::class);
                                                        if (old('terms_sections_present') !== null) {
                                                            $currentTermsSections = [];
                                                            $oldTitles = old('terms_section_titles', []);
                                                            $oldContents = old('terms_section_contents', []);
                                                            foreach ($oldTitles as $idx => $t) {
                                                                $currentTermsSections[] = [
                                                                    'title' => $t,
                                                                    'content' => $oldContents[$idx] ?? '',
                                                                ];
                                                            }
                                                        } else {
                                                            $currentTermsSections = $landingCtrl->getTermsSections('', '', false);
                                                        }
                                                    ?>

                                                    <div id="terms-sections-container">
                                                        <?php $__currentLoopData = $currentTermsSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tSec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div class="card border mb-3 shadow-none rounded-3 terms-section-card" id="terms-sec-<?php echo e($index); ?>">
                                                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                                                    <span class="fw-bold small text-muted">
                                                                        <i class="fas fa-file-contract text-danger me-2"></i>Section #<span class="terms-section-num"><?php echo e($index + 1); ?></span>
                                                                    </span>
                                                                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeTermsSectionRow(this)">
                                                                        <i class="fas fa-trash-alt me-1"></i>Delete
                                                                    </button>
                                                                </div>
                                                                <div class="card-body p-3">
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-muted mb-1">Section Heading / Title</label>
                                                                        <input type="text" class="form-control" name="terms_section_titles[]" value="<?php echo e($tSec['title'] ?? ''); ?>" required placeholder="e.g. Acceptance & Master Subscription Agreement">
                                                                    </div>
                                                                    <div>
                                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                                            <label class="form-label small fw-bold text-muted mb-0">Section Content (Markdown &amp; Text)</label>
                                                                            <div class="btn-group btn-group-xs" role="group">
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '**', '**')"><i class="fas fa-bold me-1"></i>Bold</button>
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '- ', '\n')"><i class="fas fa-list-ul me-1"></i>Bullet</button>
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '[Link Text](https://example.com)', '')"><i class="fas fa-link me-1"></i>Link</button>
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '> ', '\n')"><i class="fas fa-quote-left me-1"></i>Callout</button>
                                                                            </div>
                                                                        </div>
                                                                        <textarea class="form-control font-monospace small" name="terms_section_contents[]" rows="5" required placeholder="Enter section text, clauses, bullet lists, or bold definitions..."><?php echo e($tSec['content'] ?? ''); ?></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>

                                                    <button type="button" class="btn btn-outline-danger w-100 py-2 border-dashed" onclick="addTermsSectionRow()">
                                                        <i class="fas fa-plus me-1"></i> Add Another Terms Section
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ==================== TAB 5: PRIVACY POLICY ==================== -->
                                        <div class="tab-pane fade" id="cms-privacy" role="tabpanel">
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-user-shield me-2 text-success"></i>SaaS Platform Privacy Policy</h6>
                                                        <small class="text-muted">Manage numbered privacy clauses dynamically. Table of contents and reading pane auto-update.</small>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-sm btn-primary" onclick="addPrivacySectionRow()">
                                                            <i class="fas fa-plus me-1"></i>Add Privacy Section
                                                        </button>
                                                        <a href="<?php echo e(route('privacy')); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-external-link-alt me-1"></i>View Live Privacy
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="alert alert-info py-2 small mb-3">
                                                        <i class="fas fa-info-circle me-1"></i> <strong>Data Isolation Architecture:</strong> The SaaS privacy policy covers platform cloud infrastructure, tenant encryption, and partner account data. Individual salon privacy policies for guest clients are preserved in salon tenant settings.
                                                    </div>

                                                    <div class="row g-3 mb-4">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Privacy Page Title</label>
                                                            <input type="text" class="form-control" name="privacy_page_title"
                                                                value="<?php echo e(old('privacy_page_title', $settings['privacy_page_title'] ?? 'Privacy Policy')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Last Updated Label</label>
                                                            <input type="text" class="form-control" name="privacy_last_updated"
                                                                value="<?php echo e(old('privacy_last_updated', $settings['privacy_last_updated'] ?? 'November 2026')); ?>">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Privacy Page Subtitle</label>
                                                            <textarea class="form-control" name="privacy_page_subtitle" rows="2"><?php echo e(old('privacy_page_subtitle', $settings['privacy_page_subtitle'] ?? 'Your privacy and salon client data security are our highest priority. Learn how our cloud platform protects your data.')); ?></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="small fw-bold text-muted text-uppercase">Dynamic Privacy Policy Sections</span>
                                                        <span class="badge bg-secondary-subtle text-secondary">Auto-generates Table of Contents</span>
                                                    </div>

                                                    <input type="hidden" name="privacy_sections_present" value="1">

                                                    <?php
                                                        if (old('privacy_sections_present') !== null) {
                                                            $currentPrivacySections = [];
                                                            $oldTitles = old('privacy_section_titles', []);
                                                            $oldContents = old('privacy_section_contents', []);
                                                            foreach ($oldTitles as $idx => $t) {
                                                                $currentPrivacySections[] = [
                                                                    'title' => $t,
                                                                    'content' => $oldContents[$idx] ?? '',
                                                                ];
                                                            }
                                                        } else {
                                                            $currentPrivacySections = $landingCtrl->getPrivacySections('', '', false);
                                                        }
                                                    ?>

                                                    <div id="privacy-sections-container">
                                                        <?php $__currentLoopData = $currentPrivacySections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pSec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div class="card border mb-3 shadow-none rounded-3 privacy-section-card" id="privacy-sec-<?php echo e($index); ?>">
                                                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                                                    <span class="fw-bold small text-muted">
                                                                        <i class="fas fa-shield-alt text-success me-2"></i>Section #<span class="privacy-section-num"><?php echo e($index + 1); ?></span>
                                                                    </span>
                                                                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removePrivacySectionRow(this)">
                                                                        <i class="fas fa-trash-alt me-1"></i>Delete
                                                                    </button>
                                                                </div>
                                                                <div class="card-body p-3">
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-muted mb-1">Section Heading / Title</label>
                                                                        <input type="text" class="form-control" name="privacy_section_titles[]" value="<?php echo e($pSec['title'] ?? ''); ?>" required placeholder="e.g. Platform Roles: Data Controller vs Data Processor">
                                                                    </div>
                                                                    <div>
                                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                                            <label class="form-label small fw-bold text-muted mb-0">Section Content (Markdown &amp; Text)</label>
                                                                            <div class="btn-group btn-group-xs" role="group">
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '**', '**')"><i class="fas fa-bold me-1"></i>Bold</button>
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '- ', '\n')"><i class="fas fa-list-ul me-1"></i>Bullet</button>
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '[Link Text](https://example.com)', '')"><i class="fas fa-link me-1"></i>Link</button>
                                                                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '> ', '\n')"><i class="fas fa-quote-left me-1"></i>Callout</button>
                                                                            </div>
                                                                        </div>
                                                                        <textarea class="form-control font-monospace small" name="privacy_section_contents[]" rows="5" required placeholder="Enter section data protection details, GDPR rules, bullet lists..."><?php echo e($pSec['content'] ?? ''); ?></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>

                                                    <button type="button" class="btn btn-outline-success w-100 py-2 border-dashed" onclick="addPrivacySectionRow()">
                                                        <i class="fas fa-plus me-1"></i> Add Another Privacy Section
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ==================== TAB 6: REVIEWS & TESTIMONIALS ==================== -->
                                        <div class="tab-pane fade" id="cms-reviews" role="tabpanel">
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-star me-2 text-warning"></i>Client Reviews &amp; Testimonials</h6>
                                                        <small class="text-muted">Manage social proof testimonials shown on the public landing page.</small>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-primary" onclick="addReviewRow()">
                                                        <i class="fas fa-plus me-1"></i>Add Review
                                                    </button>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-3 mb-4">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Reviews Section Title</label>
                                                            <input type="text" class="form-control" name="reviews_title"
                                                                value="<?php echo e(old('reviews_title', $settings['reviews_title'] ?? 'Trusted by 15,000+ Salons & Barbers Worldwide')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">Reviews Section Subtitle</label>
                                                            <textarea class="form-control" name="reviews_subtitle" rows="2"><?php echo e(old('reviews_subtitle', $settings['reviews_subtitle'] ?? 'Hear how leading barbershops and luxury hair studios streamlined appointments, eliminated no-shows, and scaled revenue.')); ?></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="small fw-bold text-muted text-uppercase">Salon Partner Testimonials</span>
                                                        <span class="badge bg-secondary-subtle text-secondary">Shown dynamically on Landing Page</span>
                                                    </div>

                                                    <input type="hidden" name="reviews_present" value="1">

                                                    <?php
                                                        if (old('reviews_present') !== null) {
                                                            $currentReviews = [];
                                                            $oldNames = old('review_names', []);
                                                            $oldRoles = old('review_roles', []);
                                                            $oldRatings = old('review_ratings', []);
                                                            $oldTexts = old('review_texts', []);
                                                            $oldAvatars = old('review_avatars', []);
                                                            foreach ($oldNames as $idx => $name) {
                                                                $currentReviews[] = [
                                                                    'name' => $name,
                                                                    'role' => $oldRoles[$idx] ?? '',
                                                                    'rating' => (int)($oldRatings[$idx] ?? 5),
                                                                    'text' => $oldTexts[$idx] ?? '',
                                                                    'avatar' => $oldAvatars[$idx] ?? '',
                                                                ];
                                                            }
                                                        } else {
                                                            $currentReviews = $landingCtrl->getReviewsItems();
                                                        }
                                                    ?>

                                                    <div id="review-rows-container">
                                                        <?php $__currentLoopData = $currentReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $rev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div class="card border mb-3 shadow-none rounded-3 review-row" id="review-row-<?php echo e($index); ?>">
                                                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                                                    <span class="fw-bold small text-muted">
                                                                        <i class="fas fa-star text-warning me-2"></i>Review #<span class="review-row-num"><?php echo e($index + 1); ?></span>
                                                                    </span>
                                                                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeReviewRow(this)">
                                                                        <i class="fas fa-trash-alt me-1"></i>Delete
                                                                    </button>
                                                                </div>
                                                                <div class="card-body p-3">
                                                                    <div class="row g-2 mb-3">
                                                                        <div class="col-md-4">
                                                                            <label class="form-label small fw-bold text-muted mb-1">Reviewer Name</label>
                                                                            <input type="text" class="form-control" name="review_names[]" value="<?php echo e($rev['name'] ?? ''); ?>" required placeholder="e.g. David Kingston">
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label class="form-label small fw-bold text-muted mb-1">Role / Salon Name</label>
                                                                            <input type="text" class="form-control" name="review_roles[]" value="<?php echo e($rev['role'] ?? ''); ?>" placeholder="e.g. Owner, Kingston Lounge">
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <label class="form-label small fw-bold text-muted mb-1">Rating</label>
                                                                            <select class="form-select" name="review_ratings[]">
                                                                                <option value="5" <?php echo e(($rev['rating'] ?? 5) == 5 ? 'selected' : ''); ?>>★★★★★ 5</option>
                                                                                <option value="4" <?php echo e(($rev['rating'] ?? 5) == 4 ? 'selected' : ''); ?>>★★★★☆ 4</option>
                                                                                <option value="3" <?php echo e(($rev['rating'] ?? 5) == 3 ? 'selected' : ''); ?>>★★★☆☆ 3</option>
                                                                                <option value="2" <?php echo e(($rev['rating'] ?? 5) == 2 ? 'selected' : ''); ?>>★★☆☆☆ 2</option>
                                                                                <option value="1" <?php echo e(($rev['rating'] ?? 5) == 1 ? 'selected' : ''); ?>>★☆☆☆☆ 1</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <label class="form-label small fw-bold text-muted mb-1">Initials / Avatar</label>
                                                                            <input type="text" class="form-control" name="review_avatars[]" value="<?php echo e($rev['avatar'] ?? ''); ?>" placeholder="e.g. DK">
                                                                        </div>
                                                                    </div>
                                                                    <div>
                                                                        <label class="form-label small fw-bold text-muted mb-1">Testimonial Quote</label>
                                                                        <textarea class="form-control" name="review_texts[]" rows="2" required placeholder="Enter feedback quote..."><?php echo e($rev['text'] ?? ''); ?></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>

                                                    <button type="button" class="btn btn-outline-warning text-dark w-100 py-2 border-dashed" onclick="addReviewRow()">
                                                        <i class="fas fa-plus me-1"></i> Add Another Review / Testimonial
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ==================== TAB 6: FAQ QUESTIONS ==================== -->
                                        <div class="tab-pane fade" id="cms-faq" role="tabpanel">
                                            <div class="card border rounded-3 shadow-none mb-4">
                                                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                                                    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-question-circle me-2 text-primary"></i>Frequently Asked Questions (FAQ)</h6>
                                                    <button type="button" class="btn btn-sm btn-primary" onclick="addFaqRow()">
                                                        <i class="fas fa-plus me-1"></i>Add FAQ Question
                                                    </button>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-3 mb-4">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">FAQ Section Title</label>
                                                            <input type="text" class="form-control" name="faq_title"
                                                                value="<?php echo e(old('faq_title', $settings['faq_title'] ?? 'Frequently Asked Questions')); ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-muted text-uppercase">FAQ Section Subtitle</label>
                                                            <input type="text" class="form-control" name="faq_subtitle"
                                                                value="<?php echo e(old('faq_subtitle', $settings['faq_subtitle'] ?? 'Everything you need to know about our salon platform, 14-day trial, POS hardware, and data migration.')); ?>">
                                                        </div>
                                                    </div>

                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="small fw-bold text-muted text-uppercase">Interactive Q&amp;A Accordion Items</span>
                                                        <span class="badge bg-secondary-subtle text-secondary">Shown dynamically on Landing Page</span>
                                                    </div>

                                                    <input type="hidden" name="faq_present" value="1">

                                                    <?php
                                                        if (old('faq_present') !== null) {
                                                            $currentFaqs = [];
                                                            $oldQuestions = old('faq_questions', []);
                                                            $oldAnswers = old('faq_answers', []);
                                                            foreach ($oldQuestions as $idx => $q) {
                                                                $currentFaqs[] = [
                                                                    'question' => $q,
                                                                    'answer' => $oldAnswers[$idx] ?? '',
                                                                ];
                                                            }
                                                        } else {
                                                            $currentFaqs = $landingCtrl->getFaqItems();
                                                        }
                                                    ?>

                                                    <div id="faq-rows-container">
                                                        <?php $__currentLoopData = $currentFaqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faqItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div class="card border mb-3 shadow-none rounded-3 faq-row" id="faq-row-<?php echo e($index); ?>">
                                                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                                                    <span class="fw-bold small text-muted"><i class="fas fa-question-circle text-primary me-2"></i>Question #<span class="faq-row-num"><?php echo e($index + 1); ?></span></span>
                                                                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeFaqRow(this)">
                                                                        <i class="fas fa-trash-alt me-1"></i>Delete
                                                                    </button>
                                                                </div>
                                                                <div class="card-body p-3">
                                                                    <div class="mb-2">
                                                                        <label class="form-label small fw-bold text-muted mb-1">Question Title</label>
                                                                        <input type="text" class="form-control" name="faq_questions[]" value="<?php echo e($faqItem['question'] ?? ''); ?>" required placeholder="e.g. How does the 14-day free trial work?">
                                                                    </div>
                                                                    <div>
                                                                        <label class="form-label small fw-bold text-muted mb-1">Detailed Answer</label>
                                                                        <textarea class="form-control" name="faq_answers[]" rows="2" required placeholder="Detailed clear answer for visitors..."><?php echo e($faqItem['answer'] ?? ''); ?></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>

                                                    <button type="button" class="btn btn-outline-primary w-100 py-2 border-dashed" onclick="addFaqRow()">
                                                        <i class="fas fa-plus me-1"></i> Add Another FAQ Question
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
        </form>
    </div>

    <!-- Test Email Modal -->
    <div class="modal fade" id="testEmailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Send Test Email</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo e(route('admin.system-settings.test-email')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <p class="text-muted small">Send a test email to verify your SMTP configuration.</p>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="test_email" name="email"
                                placeholder="name@example.com" required>
                            <label for="test_email">Recipient Email</label>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        function previewImage(input, type) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById(type + '-preview-new').src = e.target.result;
                    document.getElementById(type + '-preview-new').classList.remove('d-none');
                    if (document.getElementById(type + '-placeholder')) {
                        document.getElementById(type + '-placeholder').classList.add('d-none');
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Toolbar formatting helper for markdown syntax insertion
        function insertSyntax(textareaName, prefix, suffix) {
            const el = document.getElementsByName(textareaName)[0];
            if (!el) return;
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const text = el.value;
            const selected = text.substring(start, end) || 'Section Title';
            const replacement = prefix + selected + suffix;
            el.value = text.substring(0, start) + replacement + text.substring(end);
            el.focus();
            el.setSelectionRange(start + prefix.length, start + prefix.length + selected.length);
        }

        // Dynamic FAQ Row Management
        function addFaqRow() {
            const container = document.getElementById('faq-rows-container');
            const rowCount = container.querySelectorAll('.faq-row').length;
            const newIndex = rowCount;

            const rowDiv = document.createElement('div');
            rowDiv.className = 'card border mb-3 shadow-none rounded-3 faq-row';
            rowDiv.id = 'faq-row-' + newIndex;
            rowDiv.innerHTML = `
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold small text-muted"><i class="fas fa-question-circle text-primary me-2"></i>Question #<span class="faq-row-num">${newIndex + 1}</span></span>
                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeFaqRow(this)">
                        <i class="fas fa-trash-alt me-1"></i>Delete
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted mb-1">Question Title</label>
                        <input type="text" class="form-control" name="faq_questions[]" required placeholder="e.g. Can we export client records?">
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-muted mb-1">Detailed Answer</label>
                        <textarea class="form-control" name="faq_answers[]" rows="2" required placeholder="Detailed clear answer for visitors..."></textarea>
                    </div>
                </div>
            `;
            container.appendChild(rowDiv);
            rowDiv.querySelector('input').focus();
        }

        function removeFaqRow(btn) {
            const card = btn.closest('.faq-row');
            if (card) {
                card.remove();
                // Renumber remaining rows
                const container = document.getElementById('faq-rows-container');
                const rows = container.querySelectorAll('.faq-row');
                rows.forEach((row, idx) => {
                    const numSpan = row.querySelector('.faq-row-num');
                    if (numSpan) numSpan.textContent = idx + 1;
                });
            }
        }

        // Card-specific toolbar formatting helper for markdown syntax insertion
        function insertSyntaxToCard(btn, prefix, suffix) {
            const cardBody = btn.closest('.card-body');
            if (!cardBody) return;
            const el = cardBody.querySelector('textarea');
            if (!el) return;
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const text = el.value;
            const selected = text.substring(start, end) || 'Sample text';
            const replacement = prefix + selected + suffix;
            el.value = text.substring(0, start) + replacement + text.substring(end);
            el.focus();
            el.setSelectionRange(start + prefix.length, start + prefix.length + selected.length);
        }

        // Dynamic Terms & Conditions Section Management
        function addTermsSectionRow() {
            const container = document.getElementById('terms-sections-container');
            const rowCount = container.querySelectorAll('.terms-section-card').length;
            const newIndex = rowCount;

            const card = document.createElement('div');
            card.className = 'card border mb-3 shadow-none rounded-3 terms-section-card';
            card.id = 'terms-sec-' + newIndex;
            card.innerHTML = `
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold small text-muted">
                        <i class="fas fa-file-contract text-danger me-2"></i>Section #<span class="terms-section-num">${newIndex + 1}</span>
                    </span>
                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeTermsSectionRow(this)">
                        <i class="fas fa-trash-alt me-1"></i>Delete
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted mb-1">Section Heading / Title</label>
                        <input type="text" class="form-control" name="terms_section_titles[]" required placeholder="e.g. Governing Law & Arbitration">
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold text-muted mb-0">Section Content (Markdown &amp; Text)</label>
                            <div class="btn-group btn-group-xs" role="group">
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '**', '**')"><i class="fas fa-bold me-1"></i>Bold</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '- ', '\\n')"><i class="fas fa-list-ul me-1"></i>Bullet</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '[Link Text](https://example.com)', '')"><i class="fas fa-link me-1"></i>Link</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '> ', '\\n')"><i class="fas fa-quote-left me-1"></i>Callout</button>
                            </div>
                        </div>
                        <textarea class="form-control font-monospace small" name="terms_section_contents[]" rows="5" required placeholder="Enter section text, clauses, bullet lists..."></textarea>
                    </div>
                </div>
            `;
            container.appendChild(card);
            card.querySelector('input').focus();
        }

        function removeTermsSectionRow(btn) {
            const card = btn.closest('.terms-section-card');
            if (card) {
                card.remove();
                const container = document.getElementById('terms-sections-container');
                const cards = container.querySelectorAll('.terms-section-card');
                cards.forEach((c, idx) => {
                    const numSpan = c.querySelector('.terms-section-num');
                    if (numSpan) numSpan.textContent = idx + 1;
                });
            }
        }

        // Dynamic Privacy Policy Section Management
        function addPrivacySectionRow() {
            const container = document.getElementById('privacy-sections-container');
            const rowCount = container.querySelectorAll('.privacy-section-card').length;
            const newIndex = rowCount;

            const card = document.createElement('div');
            card.className = 'card border mb-3 shadow-none rounded-3 privacy-section-card';
            card.id = 'privacy-sec-' + newIndex;
            card.innerHTML = `
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold small text-muted">
                        <i class="fas fa-shield-alt text-success me-2"></i>Section #<span class="privacy-section-num">${newIndex + 1}</span>
                    </span>
                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removePrivacySectionRow(this)">
                        <i class="fas fa-trash-alt me-1"></i>Delete
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted mb-1">Section Heading / Title</label>
                        <input type="text" class="form-control" name="privacy_section_titles[]" required placeholder="e.g. Cookie & Tracking Policies">
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold text-muted mb-0">Section Content (Markdown &amp; Text)</label>
                            <div class="btn-group btn-group-xs" role="group">
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '**', '**')"><i class="fas fa-bold me-1"></i>Bold</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '- ', '\\n')"><i class="fas fa-list-ul me-1"></i>Bullet</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '[Link Text](https://example.com)', '')"><i class="fas fa-link me-1"></i>Link</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="insertSyntaxToCard(this, '> ', '\\n')"><i class="fas fa-quote-left me-1"></i>Callout</button>
                            </div>
                        </div>
                        <textarea class="form-control font-monospace small" name="privacy_section_contents[]" rows="5" required placeholder="Enter section data protection details, GDPR rules..."></textarea>
                    </div>
                </div>
            `;
            container.appendChild(card);
            card.querySelector('input').focus();
        }

        function removePrivacySectionRow(btn) {
            const card = btn.closest('.privacy-section-card');
            if (card) {
                card.remove();
                const container = document.getElementById('privacy-sections-container');
                const cards = container.querySelectorAll('.privacy-section-card');
                cards.forEach((c, idx) => {
                    const numSpan = c.querySelector('.privacy-section-num');
                    if (numSpan) numSpan.textContent = idx + 1;
                });
            }
        }

        // Dynamic Review / Testimonial Row Management
        function addReviewRow() {
            const container = document.getElementById('review-rows-container');
            const rowCount = container.querySelectorAll('.review-row').length;
            const newIndex = rowCount;

            const card = document.createElement('div');
            card.className = 'card border mb-3 shadow-none rounded-3 review-row';
            card.id = 'review-row-' + newIndex;
            card.innerHTML = `
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold small text-muted">
                        <i class="fas fa-star text-warning me-2"></i>Review #<span class="review-row-num">${newIndex + 1}</span>
                    </span>
                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeReviewRow(this)">
                        <i class="fas fa-trash-alt me-1"></i>Delete
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted mb-1">Reviewer Name</label>
                            <input type="text" class="form-control" name="review_names[]" required placeholder="e.g. Sarah Jenkins">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted mb-1">Role / Salon Name</label>
                            <input type="text" class="form-control" name="review_roles[]" placeholder="e.g. Founder, Luxe Hair Studio">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted mb-1">Rating</label>
                            <select class="form-select" name="review_ratings[]">
                                <option value="5" selected>★★★★★ 5</option>
                                <option value="4">★★★★☆ 4</option>
                                <option value="3">★★★☆☆ 3</option>
                                <option value="2">★★☆☆☆ 2</option>
                                <option value="1">★☆☆☆☆ 1</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted mb-1">Initials / Avatar</label>
                            <input type="text" class="form-control" name="review_avatars[]" placeholder="e.g. SJ">
                        </div>
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-muted mb-1">Testimonial Quote</label>
                        <textarea class="form-control" name="review_texts[]" rows="2" required placeholder="Enter feedback quote..."></textarea>
                    </div>
                </div>
            `;
            container.appendChild(card);
            card.querySelector('input').focus();
        }

        function removeReviewRow(btn) {
            const card = btn.closest('.review-row');
            if (card) {
                card.remove();
                const container = document.getElementById('review-rows-container');
                const rows = container.querySelectorAll('.review-row');
                rows.forEach((row, idx) => {
                    const numSpan = row.querySelector('.review-row-num');
                    if (numSpan) numSpan.textContent = idx + 1;
                });
            }
        }

        function toggleMailFields() {
            const driver = document.getElementById('mail_driver').value;
            document.querySelectorAll('.driver-fields').forEach(field => field.style.display = 'none');
            if (document.getElementById(driver + '_fields')) {
                document.getElementById(driver + '_fields').style.display = 'flex';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            toggleMailFields();

            // Highlight invalid inputs and switch tab
            const invalidInput = document.querySelector('.is-invalid');
            if (invalidInput) {
                const tabPane = invalidInput.closest('.tab-pane');
                const tabId = tabPane.getAttribute('id');
                const tabButton = document.querySelector(`[data-bs-target="#${tabId}"]`);
                if (tabButton) {
                    const tab = new bootstrap.Tab(tabButton);
                    tab.show();
                }
            }

            // Auto Currency Symbol
            const currencySelect = document.getElementById('currency');
            const symbolSelect = document.getElementById('currency_symbol');

            if (currencySelect && symbolSelect) {
                currencySelect.addEventListener('change', function () {
                    const currency = this.value;
                    const symbolMap = {
                        'USD': '$', // Dollar
                        'EUR': '€', // Euro
                        'GBP': '£', // Pound
                        'INR': '₹', // Rupee
                        'AED': 'د.إ', // Dirham
                        'QAR': 'QR', // Riyal
                        'SAR': 'SR', // Saudi Riyal
                        'CAD': '$', // Canadian Dollar
                        'AUD': '$', // Australian Dollar
                        'JPY': '¥', // Yen
                        'CNY': '¥', // Yuan
                        'CHF': 'Fr', // Franc
                        'SGD': 'S$', // Singapore Dollar
                        'ZAR': 'R', // Rand
                        'BRL': 'R$', // Real
                        'RUB': '₽', // Ruble
                        'KRW': '₩', // Won
                        'TRY': '₺' // Lira
                    };

                    if (symbolMap[currency]) {
                        symbolSelect.value = symbolMap[currency];
                    }
                });
            }
        });
    </script>

    <style>
        .nav-pills .nav-link {
            color: #5a5c69;
            transition: all 0.2s;
            border-radius: 0.5rem;
        }

        .nav-pills .nav-link:hover {
            background-color: #f8f9fc;
            color: #4e73df;
        }

        .nav-pills .nav-link.active {
            background-color: #4e73df;
            color: white !important;
        }

        .nav-pills .nav-link.active .icon-square {
            background-color: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }

        .nav-pills .nav-link.active .text-muted {
            color: rgba(255, 255, 255, 0.8) !important;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.super-admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views/super-admin/settings/index.blade.php ENDPATH**/ ?>