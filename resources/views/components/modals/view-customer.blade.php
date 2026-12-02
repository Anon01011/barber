<style>
    #viewCustomerModal .modal-header {
        border-bottom: 1px solid rgba(197, 168, 128, 0.25) !important;
        padding: 0.75rem 1.25rem;
        background: linear-gradient(135deg, #0b0f17 0%, #1a2232 100%);
        position: relative;
        overflow: hidden;
    }
    #viewCustomerModal .modal-header:before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 100%; height: 100%;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.5;
    }
    #viewCustomerModal .modal-title {
        font-weight: 600;
        color: #fff !important;
        font-size: 1.1rem;
        letter-spacing: -0.3px;
        position: relative;
        display: flex;
        margin: 0;
        line-height: 1.2;
        align-items: center;
    }
    #viewCustomerModal .modal-body {
        padding: 0;
        background: #f8f9fa;
    }
    .vc-profile-header {
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        padding: 0.9rem 1.25rem;
    }
    .vc-avatar {
        width: 52px; height: 52px; min-width: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0b0f17 0%, #1a2232 100%);
        color: #c5a880;
        font-size: 1.25rem;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        border: 2px solid rgba(197,168,128,0.4);
        letter-spacing: -0.5px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .vc-cust-id-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 9px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.72rem;
        font-weight: 700;
        color: #1d4ed8;
        letter-spacing: 0.3px;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
    }
    .vc-cust-id-badge:hover { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
    .vc-action-btn {
        font-size: 0.74rem;
        padding: 4px 11px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-flex; align-items: center; gap: 5px;
        transition: all 0.15s ease;
        line-height: 1.2;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .vc-kpi-strip {
        display: flex;
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        padding: 0;
    }
    .vc-kpi-item {
        flex: 1;
        padding: 0.65rem 0.8rem;
        text-align: center;
        border-right: 1px solid #f1f5f9;
        position: relative;
    }
    .vc-kpi-item:last-child { border-right: none; }
    .vc-kpi-label {
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        display: block;
        margin-bottom: 2px;
    }
    .vc-kpi-value {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        display: block;
        line-height: 1.1;
    }
    .vc-kpi-sub {
        font-size: 0.62rem;
        color: #94a3b8;
        display: block;
        margin-top: 1px;
    }
    .vc-body-grid {
        display: grid;
        grid-template-columns: 290px 1fr;
        gap: 0;
        min-height: 0;
    }
    .vc-left-panel {
        background: #fff;
        border-right: 1px solid #e9ecef;
        padding: 1rem 1.15rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        overflow-y: auto;
        max-height: 380px;
    }
    .vc-right-panel {
        background: #f8f9fa;
        padding: 0.9rem 1.15rem;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        max-height: 380px;
    }
    .vc-section-title {
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #4f46e5;
        margin-bottom: 0.45rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .vc-field-label {
        font-size: 0.64rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: block;
        margin-bottom: 2px;
    }
    .vc-field-value {
        font-size: 0.82rem;
        font-weight: 600;
        color: #0f172a;
        display: block;
        word-break: break-word;
        line-height: 1.3;
    }
    /* Appointment table in right panel */
    .vc-apt-table { font-size: 0.76rem; }
    .vc-apt-table th {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        padding: 6px 8px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        white-space: nowrap;
    }
    .vc-apt-table td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .vc-apt-table tr:last-child td { border-bottom: none; }
    .vc-apt-tabs .nav-link {
        font-size: 0.74rem;
        font-weight: 600;
        padding: 5px 14px;
        color: #64748b;
        border-radius: 6px;
        border: 1px solid transparent;
        margin-right: 4px;
        transition: all 0.15s;
    }
    .vc-apt-tabs .nav-link:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .vc-apt-tabs .nav-link.active {
        color: #0f172a;
        background: #fff;
        border: 1px solid #cbd5e1;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .vc-modal-footer {
        background: #fff;
        border-top: 1px solid #e9ecef;
        padding: 0.6rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    @media (max-width: 767px) {
        .vc-body-grid { grid-template-columns: 1fr; }
        .vc-left-panel, .vc-right-panel { max-height: none; border-right: none; border-bottom: 1px solid #e9ecef; }
        .vc-kpi-strip { flex-wrap: wrap; }
        .vc-kpi-item { flex: 0 0 33.33%; border-bottom: 1px solid #f0f0f0; }
    }
</style>

@component('components.modal', [
    'id'              => 'viewCustomerModal',
    'title'           => 'Customer Details',
    'size'            => 'xl',
    'headerClass'     => 'border-0',
    'titleClass'      => 'fw-bold mb-0 text-white',
    'closeButtonClass'=> 'btn-close btn-close-white opacity-100'
])
<div class="customer-details" data-customer-id="">

    {{-- ===== PROFILE HEADER ===== --}}
    <div class="vc-profile-header">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
            {{-- Avatar & Meta --}}
            <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="vc-avatar flex-shrink-0" id="vcAvatar">
                    <i class="fas fa-user"></i>
                </div>

                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h5 class="mb-0 fw-bold text-dark" id="customerName" style="font-size:1.05rem; line-height:1.2;">John Doe</h5>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0" id="customerStatus" style="font-size:0.65rem; font-weight:600;">Active</span>
                        <span id="vcVipBadge" style="display:none; font-size:0.65rem; font-weight:700;" class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-0">
                            <i class="fas fa-crown me-1"></i>VIP
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        {{-- CUST ID badge (prominent, copyable) --}}
                        <button type="button" class="vc-cust-id-badge" id="customerIdBadge" title="Click to copy Customer ID" onclick="copyVcCustId(this)">
                            <i class="fas fa-id-card" style="font-size:0.65rem;"></i>
                            <span id="customerIdDisplay">CUST-0000-000000</span>
                            <i class="far fa-copy ms-1 text-muted" style="font-size:0.65rem;"></i>
                        </button>
                        <span class="text-muted small" id="customerSince" style="font-size:0.72rem;">
                            <i class="fas fa-calendar me-1"></i>Member since —
                        </span>
                    </div>
                </div>
            </div>

            {{-- Action buttons (Right-aligned, matching height & clean spacing) --}}
            <div class="d-flex align-items-center gap-1 flex-wrap flex-shrink-0 ms-md-auto">
                @php
                    $currentSalon = auth()->user()?->salon;
                    $smsEnabled   = $currentSalon && $currentSalon->canUseFeature('SMS Notifications') && app(\App\Services\SettingsService::class)->get('enable_sms', false, $currentSalon->id);
                @endphp
                <a href="#" class="btn btn-sm btn-outline-primary vc-action-btn" id="emailLink" title="Send Email">
                    <i class="far fa-envelope"></i><span>Email</span>
                </a>
                <a href="#" class="btn btn-sm btn-outline-secondary vc-action-btn" id="callLink" title="Call Customer">
                    <i class="fas fa-phone"></i><span>Call</span>
                </a>
                @if($smsEnabled)
                <a href="#" class="btn btn-sm btn-outline-info vc-action-btn" id="smsLink" title="Send SMS">
                    <i class="fas fa-sms"></i><span>SMS</span>
                </a>
                @endif
                <button type="button" class="btn btn-sm btn-outline-warning text-dark vc-action-btn fw-bold" id="viewUnpaidBillsBtn" title="View Unpaid Bills">
                    <i class="fas fa-exclamation-circle text-danger"></i><span>Unpaid</span>
                </button>
                <button type="button" class="btn btn-sm btn-outline-success vc-action-btn" id="viewBillHistoryBtn" title="View Invoices & Sales">
                    <i class="fas fa-file-invoice"></i><span>Bills</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ===== KPI STRIP ===== --}}
    <div class="vc-kpi-strip">
        <div class="vc-kpi-item">
            <span class="vc-kpi-label"><i class="fas fa-calendar-check me-1 text-primary"></i>Bookings</span>
            <span class="vc-kpi-value" id="totalBookings">—</span>
        </div>
        <div class="vc-kpi-item">
            <span class="vc-kpi-label"><i class="fas fa-walking me-1 text-info"></i>Visits</span>
            <span class="vc-kpi-value" id="totalVisits">—</span>
        </div>
        <div class="vc-kpi-item">
            <span class="vc-kpi-label"><i class="fas fa-coins me-1 text-warning"></i>Points</span>
            <span class="vc-kpi-value text-warning" id="vcLoyaltyPoints">—</span>
        </div>
        <div class="vc-kpi-item">
            <span class="vc-kpi-label"><i class="fas fa-clock me-1 text-secondary"></i>Last Visit</span>
            <span class="vc-kpi-value" id="lastVisit" style="font-size:0.80rem;">—</span>
        </div>
        <div class="vc-kpi-item">
            <span class="vc-kpi-label"><i class="fas fa-star me-1 text-danger"></i>Top Service</span>
            <span class="vc-kpi-value" id="preferredService" style="font-size:0.75rem;">—</span>
        </div>
    </div>

    {{-- ===== BODY GRID ===== --}}
    <div class="vc-body-grid">

        {{-- LEFT: Profile & Contact (Wider 290px container prevents text wrapping) --}}
        <div class="vc-left-panel">

            {{-- Contact Info --}}
            <div>
                <div class="vc-section-title"><i class="fas fa-user-circle"></i> Contact Info</div>
                {{-- Email full-width so it never wraps --}}
                <div class="mb-2">
                    <span class="vc-field-label"><i class="far fa-envelope me-1"></i>Email</span>
                    <span class="vc-field-value text-break" id="customerEmail">—</span>
                </div>
                {{-- Phone & Preferred on row --}}
                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <span class="vc-field-label"><i class="fas fa-phone me-1"></i>Phone</span>
                        <span class="vc-field-value text-nowrap" id="customerPhone">—</span>
                    </div>
                    <div class="col-5">
                        <span class="vc-field-label"><i class="far fa-comment-dots me-1"></i>Preferred</span>
                        <span class="vc-field-value" id="customerPreferredContact">—</span>
                    </div>
                </div>
                <div id="secondaryNumberSection" style="display:none;" class="mb-2">
                    <span class="vc-field-label"><i class="fas fa-phone-alt me-1"></i>Secondary Phone</span>
                    <span class="vc-field-value text-nowrap" id="customerSecondaryNumber">—</span>
                </div>
            </div>

            {{-- Personal Details --}}
            <div>
                <div class="vc-section-title"><i class="fas fa-id-badge"></i> Personal</div>
                <div class="row g-2">
                    <div class="col-6" id="genderSection" style="display:none;">
                        <span class="vc-field-label">Gender</span>
                        <span class="vc-field-value" id="customerGender">—</span>
                    </div>
                    <div class="col-6" id="dobSection" style="display:none;">
                        <span class="vc-field-label">Birthday</span>
                        <span class="vc-field-value" id="customerDob">—</span>
                    </div>
                    <div class="col-6" id="anniversarySection" style="display:none;">
                        <span class="vc-field-label">Anniversary</span>
                        <span class="vc-field-value" id="customerAnniversary">—</span>
                    </div>
                    <div class="col-6" id="sourceSection" style="display:none;">
                        <span class="vc-field-label">Source</span>
                        <span class="vc-field-value" id="customerSource">—</span>
                    </div>
                    <div class="col-12" id="locationSection" style="display:none;">
                        <span class="vc-field-label">Location</span>
                        <span class="vc-field-value" id="customerLocation">—</span>
                    </div>
                </div>
                <span id="vcNoPersonalInfo" class="text-muted" style="font-size:0.72rem; display:none;">No personal details added.</span>
            </div>

            {{-- SMS Preferences --}}
            @if($smsEnabled)
            <div>
                <div class="vc-section-title"><i class="fas fa-sms"></i> SMS Preferences</div>
                <div class="row g-2">
                    <div class="col-6">
                        <span class="vc-field-label">Promotional</span>
                        <span id="promotionalSms" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0" style="font-size:0.65rem;">Enabled</span>
                    </div>
                    <div class="col-6">
                        <span class="vc-field-label">Transactional</span>
                        <span id="transactionalSms" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0" style="font-size:0.65rem;">Enabled</span>
                    </div>
                </div>
            </div>
            @endif

            {{-- Notes & Medical --}}
            <div id="notesCardSection" style="display:none;">
                <div class="vc-section-title"><i class="fas fa-sticky-note"></i> Notes & Medical</div>
                <div id="addressSection" style="display:none;" class="mb-2">
                    <span class="vc-field-label"><i class="fas fa-map-marker-alt me-1"></i>Address</span>
                    <span class="vc-field-value" id="customerAddress">—</span>
                </div>
                <div id="notesSection" style="display:none;" class="mb-2">
                    <span class="vc-field-label"><i class="fas fa-pen-alt me-1"></i>Customer Notes</span>
                    <span class="vc-field-value" id="customerNotes">—</span>
                </div>
                <div id="medicalNotesSection" style="display:none;" class="p-2 rounded bg-danger-subtle border border-danger-subtle mb-1">
                    <span class="vc-field-label text-danger fw-bold"><i class="fas fa-shield-virus me-1"></i>Medical Alert</span>
                    <span class="vc-field-value text-danger" id="customerMedicalNotes">—</span>
                </div>
            </div>

        </div>{{-- /left --}}

        {{-- RIGHT: Appointment History (Aligned, crisp table headers & badges) --}}
        <div class="vc-right-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="vc-section-title mb-0"><i class="fas fa-calendar-alt"></i> Appointment History</span>
                <a href="#" id="viewAllBookings" class="btn btn-sm btn-outline-primary py-1 px-2 d-inline-flex align-items-center gap-1" style="font-size:0.72rem; border-radius:6px; font-weight:600;">
                    <i class="fas fa-external-link-alt" style="font-size:0.65rem;"></i> View All
                </a>
            </div>

            {{-- Tabs --}}
            <ul class="nav nav-tabs vc-apt-tabs mb-2 border-0" id="bookingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#vcUpcoming" type="button" role="tab">
                        <i class="fas fa-calendar-check me-1"></i>Upcoming
                        <span id="upcomingCount" class="badge bg-primary ms-1" style="font-size:0.62rem;">0</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="past-tab" data-bs-toggle="tab" data-bs-target="#vcPast" type="button" role="tab">
                        <i class="fas fa-history me-1"></i>Past
                    </button>
                </li>
            </ul>

            {{-- Tab Content --}}
            <div class="tab-content flex-grow-1" id="bookingTabsContent" style="overflow-y:auto; max-height:300px; border:1px solid #e2e8f0; border-radius:8px; background:#fff;">
                {{-- Upcoming --}}
                <div class="tab-pane fade show active" id="vcUpcoming" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table vc-apt-table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Date / Time</th>
                                    <th>Service</th>
                                    <th>Staff</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Amt</th>
                                </tr>
                            </thead>
                            <tbody id="upcomingBookings">
                                <tr><td colspan="5" class="text-center text-muted py-3" style="font-size:0.75rem;">No upcoming appointments</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Past --}}
                <div class="tab-pane fade" id="vcPast" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table vc-apt-table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Date / Time</th>
                                    <th>Service</th>
                                    <th>Staff</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Amt</th>
                                </tr>
                            </thead>
                            <tbody id="pastBookings">
                                <tr><td colspan="5" class="text-center text-muted py-3" style="font-size:0.75rem;">No past appointments</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>{{-- /right --}}
    </div>{{-- /body-grid --}}

    {{-- ===== FOOTER ===== --}}
    <div class="vc-modal-footer">
        <span id="vcCopyFeedback" class="text-success small fw-semibold" style="display:none; font-size:0.72rem;">
            <i class="fas fa-check-circle me-1"></i>Customer ID copied to clipboard!
        </span>
        <div class="ms-auto">
            <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal" style="font-size:0.76rem; border-radius:6px;">
                <i class="fas fa-times me-1"></i>Close
            </button>
        </div>
    </div>

</div>
@endcomponent

@push('scripts')
<script>
    function copyVcCustId(el) {
        const id = document.getElementById('customerIdDisplay')?.textContent?.trim();
        if (!id) return;
        const showFeedback = () => {
            const fb = document.getElementById('vcCopyFeedback');
            if (fb) { fb.style.display = 'inline'; setTimeout(() => fb.style.display = 'none', 2000); }
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(id).then(showFeedback).catch(() => fallbackCopyVc(id, showFeedback));
        } else {
            fallbackCopyVc(id, showFeedback);
        }
    }

    function fallbackCopyVc(text, cb) {
        try {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            if (cb) cb();
        } catch (e) {}
    }

    function escapeVcHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    let currentCustomerLoadToken = 0;

    function viewCustomer(id) {
        if (!id) {
            if (window.notifications) window.notifications.show('Error: No customer ID provided', 'error');
            return;
        }

        const modal = document.getElementById('viewCustomerModal');
        if (!modal) {
            if (window.notifications) window.notifications.show('Error: Could not open customer details', 'error');
            return;
        }

        const modalBody = modal.querySelector('.modal-body');
        if (!modalBody) return;

        const originalContent = modalBody.innerHTML;
        const thisToken = ++currentCustomerLoadToken;

        // Loading spinner
        modalBody.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                <div class="mt-2 text-muted small">Loading customer details…</div>
            </div>`;

        let modalInstance = bootstrap.Modal.getInstance(modal);
        if (!modalInstance) {
            modalInstance = new bootstrap.Modal(modal, { keyboard: true, backdrop: true });
        }
        modalInstance.show();

        @php
            $salonSlug = request()->route('salon_slug') ?? request('salon_slug') ?? (auth()->user()?->salon?->slug ?? 'default');
        @endphp
        fetch(`{{ route('admin.customers.index', ['salon_slug' => $salonSlug]) }}/${id}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            const ct = response.headers.get("content-type");
            if (ct && ct.indexOf("application/json") !== -1) {
                return response.json().then(data => {
                    if (!response.ok) throw new Error(data.message || `HTTP ${response.status}`);
                    return data;
                });
            }
            return response.text().then(() => { throw new Error(`Server returned non-JSON (Status: ${response.status})`); });
        })
        .then(data => {
            if (thisToken !== currentCustomerLoadToken) return;
            if (!data) throw new Error('No data received');

            if (data.success && data.data) {
                const c = data.data;

                // Restore HTML
                modalBody.innerHTML = originalContent;

                // Set data-customer-id
                const detailContainer = modal.querySelector('.customer-details');
                if (detailContainer) detailContainer.dataset.customerId = c.id;

                // ── Helpers ──────────────────────────────────────────────
                const setText = (sel, txt, fb = '—') => {
                    const el = document.getElementById(sel);
                    if (el) el.textContent = (txt !== null && txt !== undefined && txt !== '') ? txt : fb;
                };
                const setHtml = (sel, html) => {
                    const el = document.getElementById(sel);
                    if (el) el.innerHTML = html;
                };
                const show = id => { const el = document.getElementById(id); if (el) el.style.display = ''; };
                const hide = id => { const el = document.getElementById(id); if (el) el.style.display = 'none'; };
                const toggle = (id, v) => v ? show(id) : hide(id);

                const getInitials = name => {
                    if (!name) return '?';
                    const p = name.trim().split(' ');
                    return p.length >= 2 ? (p[0][0] + p[p.length-1][0]).toUpperCase() : name.substring(0,2).toUpperCase();
                };

                // ── Avatar ───────────────────────────────────────────────
                const avatarEl = modal.querySelector('#vcAvatar');
                if (avatarEl) {
                    const initials = getInitials(c.full_name || c.name);
                    avatarEl.innerHTML = `<span style="font-size:1.15rem;font-weight:700;">${initials}</span>`;
                }

                // ── Status + VIP + Membership ────────────────────────────
                const statusBadge = document.getElementById('customerStatus');
                if (statusBadge) {
                    const s = c.status || 'inactive';
                    statusBadge.textContent = s.charAt(0).toUpperCase() + s.slice(1);
                    statusBadge.className = `badge ${s === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'} rounded-pill px-2 py-0`;
                }

                // VIP badge
                if (c.loyalty_points >= 1000 || c.is_vip) {
                    setHtml('vcVipBadge', '<i class="fas fa-crown me-1"></i>VIP');
                    show('vcVipBadge');
                } else {
                    hide('vcVipBadge');
                }

                // ── CUST ID badge ────────────────────────────────────────
                setText('customerIdDisplay', c.customer_id || 'N/A');

                // ── Basic name & since ────────────────────────────────────
                setText('customerName', c.full_name || c.name);

                const sinceEl = document.getElementById('customerSince');
                if (sinceEl && c.created_at) {
                    try {
                        const d = new Date(c.created_at);
                        sinceEl.innerHTML = `<i class="fas fa-calendar me-1"></i>Member since ${d.toLocaleDateString('en-US', {year:'numeric', month:'long', day:'numeric'})}`;
                    } catch(e) { sinceEl.innerHTML = '<i class="fas fa-calendar me-1"></i>Member since —'; }
                }

                // ── KPI strip ─────────────────────────────────────────────
                setText('totalBookings', c.total_bookings, '0');
                setText('totalVisits',   c.total_visits,   '0');
                setText('lastVisit',     c.last_visit,     'Never');
                setText('preferredService', c.preferred_service, '—');
                setText('vcLoyaltyPoints', c.loyalty_points != null ? Number(c.loyalty_points).toLocaleString() + ' pts' : '—');

                // ── Contact ───────────────────────────────────────────────
                setText('customerEmail', c.email, 'No email');
                setText('customerPhone', c.phone, 'No phone');
                setText('customerPreferredContact',
                    c.preferred_contact
                        ? c.preferred_contact.charAt(0).toUpperCase() + c.preferred_contact.slice(1)
                        : 'Phone');

                toggle('secondaryNumberSection', !!c.secondary_number);
                if (c.secondary_number) setText('customerSecondaryNumber', c.secondary_number);

                // ── Personal details ──────────────────────────────────────
                let hasPersonal = false;
                if (c.gender)      { toggle('genderSection', true);      setText('customerGender', c.gender.charAt(0).toUpperCase()+c.gender.slice(1));  hasPersonal=true; }
                else                 toggle('genderSection', false);
                if (c.dob) {
                    toggle('dobSection', true);
                    try { setText('customerDob', new Date(c.dob).toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'})); }
                    catch(e) { setText('customerDob', c.dob); }
                    hasPersonal = true;
                } else toggle('dobSection', false);
                if (c.anniversary) {
                    toggle('anniversarySection', true);
                    try { setText('customerAnniversary', new Date(c.anniversary).toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'})); }
                    catch(e) { setText('customerAnniversary', c.anniversary); }
                    hasPersonal = true;
                } else toggle('anniversarySection', false);
                if (c.source)    { toggle('sourceSection', true);    setText('customerSource', c.source.charAt(0).toUpperCase()+c.source.slice(1)); hasPersonal=true; }
                else               toggle('sourceSection', false);
                if (c.location)  { toggle('locationSection', true);  setText('customerLocation', c.location); hasPersonal=true; }
                else               toggle('locationSection', false);
                toggle('vcNoPersonalInfo', !hasPersonal);

                // ── SMS preferences ───────────────────────────────────────
                const promoEl = document.getElementById('promotionalSms');
                if (promoEl) {
                    promoEl.textContent = c.send_promotional_sms ? 'Enabled' : 'Disabled';
                    promoEl.className   = `badge ${c.send_promotional_sms ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary'} rounded-pill px-2 py-0`;
                }
                const tranEl = document.getElementById('transactionalSms');
                if (tranEl) {
                    tranEl.textContent = c.send_transactional_sms ? 'Enabled' : 'Disabled';
                    tranEl.className   = `badge ${c.send_transactional_sms ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary'} rounded-pill px-2 py-0`;
                }

                // ── Notes card ────────────────────────────────────────────
                const hasNotes = !!(c.address || c.notes || c.medical_notes);
                toggle('notesCardSection', hasNotes);
                toggle('addressSection',     !!c.address);      if (c.address)      setText('customerAddress',     c.address);
                toggle('notesSection',       !!c.notes);        if (c.notes)        setText('customerNotes',       c.notes);
                toggle('medicalNotesSection',!!c.medical_notes);if (c.medical_notes) setText('customerMedicalNotes',c.medical_notes);

                // ── Action buttons ────────────────────────────────────────
                const setBtn = (id, href, ok) => {
                    const btn = document.getElementById(id);
                    if (!btn) return;
                    if (ok) { btn.href = href; btn.classList.remove('disabled'); btn.onclick = null; }
                    else    { btn.href = '#'; btn.classList.add('disabled'); btn.onclick = e => e.preventDefault(); }
                };
                setBtn('emailLink', `mailto:${c.email}`, !!c.email);
                if (c.phone && typeof c.phone === 'string') {
                    const ph = c.phone.replace(/[^\d+]/g,'');
                    setBtn('callLink', `tel:${ph}`, true);
                    setBtn('smsLink',  `sms:${ph}`, true);
                } else {
                    setBtn('callLink', '#', false);
                    setBtn('smsLink',  '#', false);
                }

                // ── Appointment renderer ──────────────────────────────────
                const renderBookings = (bookings, containerId, emptyMsg) => {
                    const tbody = document.getElementById(containerId);
                    if (!tbody) return;
                    if (!bookings || !bookings.length) {
                        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-3" style="font-size:0.75rem;">${escapeVcHtml(emptyMsg)}</td></tr>`;
                        return;
                    }
                    let html = '';
                    bookings.forEach(b => {
                        try {
                            const svc  = escapeVcHtml((b.service?.name) || b.service_name || 'N/A');
                            const stf  = escapeVcHtml(b.staff?.name || b.staff_name || 'Unassigned');
                            // Format status properly without underscore (e.g., 'No Show')
                            const stat = escapeVcHtml(b.status ? b.status.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'Pending');
                            let sCls   = 'warning';
                            if (b.status === 'completed')                                   sCls = 'success';
                            else if (['cancelled','no_show','rejected'].includes(b.status)) sCls = 'danger';
                            else if (['confirmed','approved','paid','arrived'].includes(b.status)) sCls = 'primary';

                            let bDate = 'N/A', bTime = '';
                            const dv = b.start_time || b.booking_date || b.date || b.formatted_date || b.created_at;
                            if (dv) {
                                if (typeof dv === 'string' && dv.includes(',')) {
                                    [bDate, bTime] = dv.split(',').map(s => s.trim());
                                } else {
                                    const dt = new Date(dv);
                                    if (!isNaN(dt)) {
                                        bDate = dt.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
                                        bTime = dt.toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit',hour12:true});
                                    }
                                }
                            }
                            const price = parseFloat(b.amount || b.service?.price || 0).toFixed(2);
                            const sym   = escapeVcHtml(c.currency_symbol || '₹');
                            html += `<tr>
                                <td><div style="font-size:0.75rem;font-weight:600;">${escapeVcHtml(bDate)}</div><small class="text-muted" style="font-size:0.65rem;">${escapeVcHtml(bTime)}</small></td>
                                <td style="font-size:0.75rem;font-weight:500;">${svc}</td>
                                <td style="font-size:0.72rem;color:#64748b;">${stf}</td>
                                <td><span class="badge bg-${sCls}-subtle text-${sCls} border border-${sCls}-subtle rounded-pill px-2 py-0" style="font-size:0.65rem;font-weight:600;">${stat}</span></td>
                                <td class="text-end pe-3 fw-bold text-dark" style="font-size:0.76rem;">${sym}${price}</td>
                            </tr>`;
                        } catch(e) {}
                    });
                    tbody.innerHTML = html;
                };

                renderBookings(c.upcoming_bookings, 'upcomingBookings', 'No upcoming appointments');
                renderBookings(c.past_bookings,     'pastBookings',     'No past appointments');

                const uc = document.getElementById('upcomingCount');
                if (uc) uc.textContent = c.upcoming_bookings ? c.upcoming_bookings.length : 0;

                // ── View All link ─────────────────────────────────────────
                const viewAllBtn = document.getElementById('viewAllBookings');
                if (viewAllBtn) {
                    viewAllBtn.href = `{{ route('admin.customers.index', ['salon_slug' => $salonSlug]) }}/${c.customer_id || c.id}/details`;
                    viewAllBtn.onclick = function(e) { e.preventDefault(); window.location.href = this.href; };
                }

            } else {
                throw new Error(data.message || 'Failed to load customer data');
            }
        })
        .catch(error => {
            if (thisToken !== currentCustomerLoadToken) return;
            modalBody.innerHTML = `
                <div class="text-center py-5">
                    <div class="text-danger mb-3"><i class="fas fa-exclamation-circle fa-3x"></i></div>
                    <h5 class="mb-2">Error Loading Customer</h5>
                    <p class="text-muted small">${escapeVcHtml(error.message || 'An error occurred.')}</p>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" data-bs-dismiss="modal">Close</button>
                </div>`;
        });
    }

    // Bill buttons via event delegation (content replaced via innerHTML)
    document.addEventListener('click', function(e) {
        const unpaidBtn  = e.target.closest('#viewUnpaidBillsBtn');
        const historyBtn = e.target.closest('#viewBillHistoryBtn');
        if (unpaidBtn || historyBtn) {
            const dc = e.target.closest('.customer-details');
            const cid = dc ? dc.dataset.customerId : null;
            if (cid && typeof window.openBillActivityModal === 'function') {
                const vm = bootstrap.Modal.getInstance(document.getElementById('viewCustomerModal'));
                if (vm) vm.hide();
                unpaidBtn ? window.openBillActivityModal(cid, 'unpaid') : window.openBillActivityModal(cid);
            }
        }
    });
</script>
@endpush
