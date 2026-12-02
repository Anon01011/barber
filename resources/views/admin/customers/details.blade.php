@extends('layouts.app')

@section('title', $customer->name . ' - Customer Details')

@section('content')
<style>
    /* Compact Modern Dashboard Styles */
    .customer-compact-card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .customer-avatar-badge {
        width: 54px;
        height: 54px;
        min-width: 54px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
    }
    .customer-kpi-card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 10px 14px;
        transition: all 0.2s ease;
    }
    .customer-kpi-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    .kpi-icon-pill {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }
    .nav-tabs-modern {
        border-bottom: 2px solid #e2e8f0;
        gap: 4px;
    }
    .nav-tabs-modern .nav-link {
        border: none;
        border-bottom: 2px solid transparent;
        color: #64748b;
        font-weight: 600;
        font-size: 0.84rem;
        padding: 8px 14px;
        border-radius: 6px 6px 0 0;
        transition: all 0.2s ease;
        background: transparent;
    }
    .nav-tabs-modern .nav-link:hover {
        color: #334155;
        background: #f8fafc;
    }
    .nav-tabs-modern .nav-link.active {
        color: #4f46e5;
        border-bottom: 2px solid #4f46e5;
        background: transparent;
    }
    .nav-tabs-modern .nav-link .badge {
        font-size: 0.68rem;
        padding: 2px 6px;
    }
    .table-compact th {
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        color: #64748b;
        background-color: #f8fafc;
        padding: 8px 12px;
        border-top: none;
    }
    .table-compact td {
        font-size: 0.82rem;
        padding: 8px 12px;
        vertical-align: middle;
    }
    .review-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
        transition: all 0.2s ease;
    }
    .review-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }
    .star-rating i {
        font-size: 0.8rem;
    }
    /* Proper Modern Reference Badges */
    .ref-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.74rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none !important;
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .ref-badge-invoice {
        background: #f1f5f9;
        color: #0369a1;
        border: 1px solid #cbd5e1;
    }
    .ref-badge-invoice:hover {
        background: #0284c7;
        color: #ffffff !important;
        border-color: #0284c7;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.3);
        transform: translateY(-1px);
    }
    .ref-badge-invoice:hover i {
        color: #ffffff !important;
    }
    .ref-badge-booking {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .ref-badge-ai {
        background: #faf5ff;
        color: #6b21a8;
        border: 1px solid #e9d5ff;
    }
</style>

<div class="container-fluid px-3 py-2">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
                <li class="breadcrumb-item"><a href="{{ route('dashboard', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug')]) }}" class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.customers.index', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug')]) }}" class="text-decoration-none text-muted">Customers</a></li>
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">{{ $customer->name }}</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.customers.index', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug')]) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">
                <i class="fas fa-arrow-left me-1"></i>Back to Customers
            </a>
        </div>
    </div>

    <!-- Customer Profile Header Card (Ultra-compact) -->
    <div class="customer-compact-card p-3 mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <!-- Left: Avatar + Details -->
            <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="customer-avatar-badge flex-shrink-0">
                    @php
                        $nameParts = explode(' ', trim($customer->name ?? 'Customer'));
                        $initials = count($nameParts) >= 2 
                            ? strtoupper(substr($nameParts[0], 0, 1) . substr(end($nameParts), 0, 1))
                            : strtoupper(substr($customer->name ?? 'C', 0, 2));
                    @endphp
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h4 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.15rem;">{{ $customer->name }}</h4>
                        <!-- Customer Code Badge -->
                        <span class="badge bg-light text-dark border font-monospace px-2 py-1" style="font-size: 0.72rem;" title="Customer ID">
                            <i class="fas fa-id-card text-primary me-1"></i>{{ $customer->customer_id ?? ('CUST-' . str_pad($customer->id, 6, '0', STR_PAD_LEFT)) }}
                        </span>
                        <!-- Status Badge -->
                        <span class="badge {{ ($customer->status ?? 'active') === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }} rounded-pill px-2.5 py-1" style="font-size: 0.72rem; display: inline-flex; align-items: center;">
                            <i class="fas fa-circle-dot me-1" style="font-size: 0.45rem;"></i>{{ ucfirst($customer->status ?? 'active') }}
                        </span>
                        @if($customer->is_guest)
                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1" style="font-size: 0.72rem; display: inline-flex; align-items: center;">Guest</span>
                        @endif
                        @php
                            $activeMembership = $customer->memberships->where('status', 'active')->first();
                        @endphp
                        @if($activeMembership)
                            <span class="badge bg-warning bg-opacity-10 text-dark border border-warning rounded-pill px-2.5 py-1" style="font-size: 0.72rem; display: inline-flex; align-items: center;" title="Active Membership">
                                <i class="fas fa-crown text-warning me-1"></i>{{ $activeMembership->membership->name ?? 'VIP Member' }}
                            </span>
                        @endif
                    </div>

                    <!-- Compact Contact Details Bar -->
                    <div class="d-flex align-items-center gap-3 flex-wrap text-muted" style="font-size: 0.78rem;">
                        <span>
                            <i class="fas fa-phone-alt me-1 text-primary"></i>
                            @if($customer->phone)
                                @if(!empty($customer->display_phone) && $customer->display_phone !== $customer->phone)
                                    <span class="text-muted">{{ $customer->display_phone }}</span>
                                @else
                                    <a href="tel:{{ $customer->phone }}" class="text-decoration-none text-muted">{{ $customer->phone }}</a>
                                @endif
                            @else
                                <em>No phone</em>
                            @endif
                        </span>
                        <span>
                            <i class="fas fa-envelope me-1 text-primary"></i>
                            @if($customer->email)
                                @if(!empty($customer->display_email) && $customer->display_email !== $customer->email)
                                    <span class="text-muted">{{ $customer->display_email }}</span>
                                @else
                                    <a href="mailto:{{ $customer->email }}" class="text-decoration-none text-muted">{{ $customer->email }}</a>
                                @endif
                            @else
                                <em>No email</em>
                            @endif
                        </span>
                        <span>
                            <i class="fas fa-venus-mars me-1 text-secondary"></i>{{ ucfirst($customer->gender ?? 'Not specified') }}
                        </span>
                        @if($customer->dob)
                            <span>
                                <i class="fas fa-birthday-cake me-1 text-info"></i>{{ format_date($customer->dob) }}
                            </span>
                        @endif
                        @if($customer->anniversary)
                            <span>
                                <i class="fas fa-heart me-1 text-danger"></i>{{ format_date($customer->anniversary) }}
                            </span>
                        @endif
                        <span>
                            <i class="fas fa-calendar-check me-1 text-secondary"></i>Joined {{ format_date($customer->created_at) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap flex-shrink-0">
                @can('customers.edit')
                    <button type="button" class="btn btn-sm btn-primary py-1 px-2.5 fw-semibold" onclick="loadEditCustomerModal({{ $customer->id }})" style="font-size: 0.76rem;">
                        <i class="fas fa-edit me-1"></i>Edit Customer
                    </button>
                @endcan
                @canany(['customers.manage_loyalty', 'marketing.manage_loyalty'])
                    <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-semibold py-1 px-2" data-bs-toggle="modal" data-bs-target="#adjustLoyaltyModal" onclick="document.querySelector('#adjustLoyaltyForm select[name=type]').value = 'manual_adjustment';" style="font-size: 0.76rem;">
                        <i class="fas fa-coins text-warning me-1"></i>Adjust Points
                    </button>
                @endcanany
                @can('customers.edit')
                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2" data-bs-toggle="modal" data-bs-target="#addNoteModal" style="font-size: 0.76rem;">
                        <i class="fas fa-sticky-note me-1"></i>Add Note
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" data-bs-toggle="modal" data-bs-target="#editMedicalNotesModal" style="font-size: 0.76rem;">
                        <i class="fas fa-heartbeat me-1"></i>Medical Note
                    </button>
                @endcan

                @canany(['customers.edit', 'customers.delete'])
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.76rem;">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="font-size: 0.8rem;">
                            @can('customers.edit')
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0)" onclick="toggleCustomerStatus({{ $customer->id }})">
                                        <i class="fas {{ ($customer->status ?? 'active') === 'active' ? 'fa-ban text-warning' : 'fa-check-circle text-success' }} me-2"></i>
                                        {{ ($customer->status ?? 'active') === 'active' ? 'Mark as Inactive' : 'Mark as Active' }}
                                    </a>
                                </li>
                            @endcan
                            @can('customers.delete')
                                @if(($stats['total_bookings'] ?? 0) == 0)
                                    @can('customers.edit')
                                        <li><hr class="dropdown-divider"></li>
                                    @endcan
                                    <li>
                                        <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteCustomer({{ $customer->id }})">
                                            <i class="fas fa-trash me-2"></i>Delete Customer
                                        </a>
                                    </li>
                                @endif
                            @endcan
                        </ul>
                    </div>
                @endcanany
            </div>
        </div>
    </div>

    <!-- Compact Key KPI Cards Row -->
    <div class="row g-2 mb-3">
        <!-- Total Spent -->
        <div class="col-6 col-md-4 col-lg-2">
            <div class="customer-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small" style="font-size: 0.72rem; font-weight: 600;">TOTAL SPENT</span>
                    <div class="kpi-icon-pill bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="fw-bold text-dark" style="font-size: 1.05rem;">
                    {{ format_currency($stats['total_spent'] ?? 0) }}
                </div>
                <small class="text-muted" style="font-size: 0.68rem;">Lifetime purchases</small>
            </div>
        </div>

        <!-- Unpaid Balance -->
        <div class="col-6 col-md-4 col-lg-2">
            <div class="customer-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small" style="font-size: 0.72rem; font-weight: 600;">UNPAID DUE</span>
                    <div class="kpi-icon-pill {{ ($stats['unpaid_balance'] ?? 0) > 0 ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' }}">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
                <div class="fw-bold {{ ($stats['unpaid_balance'] ?? 0) > 0 ? 'text-danger' : 'text-success' }}" style="font-size: 1.05rem;">
                    {{ format_currency($stats['unpaid_balance'] ?? 0) }}
                </div>
                <small class="text-muted" style="font-size: 0.68rem;">Pending balance</small>
            </div>
        </div>

        <!-- Loyalty Points -->
        <div class="col-6 col-md-4 col-lg-2">
            <div class="customer-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small" style="font-size: 0.72rem; font-weight: 600;">LOYALTY POINTS</span>
                    <div class="kpi-icon-pill bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
                <div class="fw-bold text-dark" style="font-size: 1.05rem;">
                    {{ number_format($stats['loyalty_points'] ?? 0) }} <span style="font-size: 0.75rem; font-weight: normal;">pts</span>
                </div>
                <small class="text-muted" style="font-size: 0.68rem;">Worth {{ format_currency(($stats['loyalty_points'] ?? 0) * 0.05) }}</small>
            </div>
        </div>

        <!-- Total Visits -->
        <div class="col-6 col-md-4 col-lg-2">
            <div class="customer-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small" style="font-size: 0.72rem; font-weight: 600;">VISITS / BOOKINGS</span>
                    <div class="kpi-icon-pill bg-info bg-opacity-10 text-info">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
                <div class="fw-bold text-dark" style="font-size: 1.05rem;">
                    {{ $stats['total_bookings'] ?? 0 }}
                </div>
                <small class="text-muted" style="font-size: 0.68rem;">{{ $customer->bookings->where('status', 'completed')->count() }} completed</small>
            </div>
        </div>

        <!-- Favorite Service -->
        <div class="col-6 col-md-4 col-lg-2">
            <div class="customer-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small" style="font-size: 0.72rem; font-weight: 600;">TOP SERVICE</span>
                    <div class="kpi-icon-pill bg-danger bg-opacity-10 text-danger">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
                <div class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;" title="{{ $stats['favorite_service'] ?? 'N/A' }}">
                    {{ Str::limit($stats['favorite_service'] ?? 'N/A', 16) }}
                </div>
                <small class="text-muted" style="font-size: 0.68rem;">Most booked</small>
            </div>
        </div>

        <!-- Last Visit -->
        <div class="col-6 col-md-4 col-lg-2">
            <div class="customer-kpi-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small" style="font-size: 0.72rem; font-weight: 600;">LAST VISIT</span>
                    <div class="kpi-icon-pill bg-secondary bg-opacity-10 text-secondary">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;">
                    {{ !empty($stats['last_visit']) ? format_date($stats['last_visit']) : 'Never' }}
                </div>
                <small class="text-muted" style="font-size: 0.68rem;">Recent check-in</small>
            </div>
        </div>
    </div>

    <!-- AI Client Intelligence & Return Radar (Domain-Aware AI from Architecture Plan) -->
    @if(isset($aiIntelligence))
        <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%); border: 1px solid rgba(99, 102, 241, 0.3) !important; border-radius: 12px; color: #ffffff; overflow: hidden;">
            <div class="card-body p-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <!-- Left: AI Radar Details -->
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: rgba(99, 102, 241, 0.25); border: 1px solid rgba(165, 180, 252, 0.35); box-shadow: 0 4px 12px rgba(0,0,0,0.3);">
                            <i class="fas fa-robot text-warning fs-5"></i>
                        </div>
                        <div class="min-w-0">
                            <!-- Pills Row -->
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 20px; font-size: 0.68rem; font-weight: 800; font-family: monospace; background: rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.45); color: #fde047; letter-spacing: 0.5px;">
                                    <i class="fas fa-bolt"></i> AI CLIENT RADAR
                                </span>
                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff !important; letter-spacing: 0.2px;">
                                    <i class="fas fa-{{ $aiIntelligence['tier_icon'] ?? 'crown' }} text-warning"></i>
                                    <span>{{ $aiIntelligence['tier'] ?? 'VIP Champion' }}</span>
                                </span>
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; {{ ($aiIntelligence['is_overdue'] ?? false) ? 'background: rgba(239, 68, 68, 0.22); border: 1px solid rgba(239, 68, 68, 0.45); color: #fca5a5 !important;' : 'background: rgba(34, 197, 94, 0.22); border: 1px solid rgba(34, 197, 94, 0.45); color: #86efac !important;' }}">
                                    <i class="fas fa-heartbeat"></i>
                                    <span>{{ $aiIntelligence['retention_risk'] ?? 'Healthy Retention' }}</span>
                                </span>
                            </div>
                            <!-- Chips Row -->
                            <div class="d-flex align-items-center gap-2 flex-wrap" style="font-size: 0.76rem;">
                                <span style="display: inline-flex; align-items: center; padding: 2px 8px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 5px; color: #cbd5e1;">
                                    <i class="fas fa-history text-info me-1"></i>Cadence: <strong class="text-white ms-1">Every ~{{ $aiIntelligence['cadence_days'] }}d</strong>
                                </span>
                                <span style="display: inline-flex; align-items: center; padding: 2px 8px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 5px; color: #cbd5e1;">
                                    <i class="fas fa-calendar-check text-warning me-1"></i>Predicted: <strong class="text-white ms-1">{{ $aiIntelligence['next_predicted_date'] }}</strong>
                                </span>
                                <span style="display: inline-flex; align-items: center; padding: 2px 8px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 5px; color: #cbd5e1;">
                                    <i class="fas fa-magic me-1" style="color: #c084fc;"></i>AI Upsell: <strong class="text-white ms-1">{{ $aiIntelligence['suggested_upsell'] }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Actions Alignment -->
                    <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-md-auto">
                        @if(!empty($aiIntelligence['whatsapp_rebooking_link']))
                            <a href="{{ $aiIntelligence['whatsapp_rebooking_link'] }}" target="_blank"
                               class="btn btn-sm d-inline-flex align-items-center gap-2 fw-bold text-white shadow-sm"
                               style="background: #16a34a; border: 1px solid #22c55e; padding: 6px 14px; font-size: 0.78rem; border-radius: 20px; white-space: nowrap; transition: all 0.2s;"
                               title="Draft rebooking message via WhatsApp">
                                <i class="fab fa-whatsapp fs-6"></i>
                                <span>1-Tap WhatsApp Rebook</span>
                            </a>
                        @endif
                        @canany(['customers.manage_loyalty', 'marketing.manage_loyalty'])
                            <button type="button" class="btn btn-sm d-inline-flex align-items-center gap-1 fw-semibold text-white"
                                    data-bs-toggle="modal" data-bs-target="#adjustLoyaltyModal"
                                    onclick="document.querySelector('#adjustLoyaltyForm select[name=type]').value = 'bonus';"
                                    style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.28); padding: 6px 13px; font-size: 0.78rem; border-radius: 20px; white-space: nowrap; transition: all 0.2s;"
                                    title="Credit bonus loyalty points">
                                <i class="fas fa-gift text-warning me-1"></i>
                                <span>Award Bonus</span>
                            </button>
                        @endcanany
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Navigation Tabs Bar (Sleek UI/UX) -->
    <ul class="nav nav-tabs nav-tabs-modern mb-3" id="customerDetailsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-loyalty-btn" data-bs-toggle="tab" data-bs-target="#tab-loyalty" type="button" role="tab" aria-controls="tab-loyalty" aria-selected="true">
                <i class="fas fa-coins text-warning me-1"></i>Loyalty & Rewards
                <span class="badge bg-warning bg-opacity-25 text-dark ms-1">{{ number_format($stats['loyalty_points']) }} pts</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-bookings-btn" data-bs-toggle="tab" data-bs-target="#tab-bookings" type="button" role="tab" aria-controls="tab-bookings" aria-selected="false">
                <i class="fas fa-calendar-check text-primary me-1"></i>Bookings & Activity
                <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $customer->bookings->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-packages-btn" data-bs-toggle="tab" data-bs-target="#tab-packages" type="button" role="tab" aria-controls="tab-packages" aria-selected="false">
                <i class="fas fa-box-open text-info me-1"></i>Packages & Membership
                @if(isset($packageData['stats']) && count($packageData['stats']) > 0)
                    <span class="badge bg-info bg-opacity-10 text-info ms-1">{{ count($packageData['stats']) }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-reviews-btn" data-bs-toggle="tab" data-bs-target="#tab-reviews" type="button" role="tab" aria-controls="tab-reviews" aria-selected="false">
                <i class="fas fa-star text-warning me-1"></i>Reviews & Ratings
                <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1">{{ $totalReviewsCount ?? 0 }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-notes-btn" data-bs-toggle="tab" data-bs-target="#tab-notes" type="button" role="tab" aria-controls="tab-notes" aria-selected="false">
                <i class="fas fa-notes-medical text-danger me-1"></i>Notes & Medical
                @if(!empty($customer->medical_notes))
                    <span class="badge bg-danger text-white ms-1">Alert</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-activity-btn" data-bs-toggle="tab" data-bs-target="#tab-activity" type="button" role="tab" aria-controls="tab-activity" aria-selected="false">
                <i class="fas fa-stream text-secondary me-1"></i>Timeline
            </button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="customerDetailsTabsContent">
        <!-- ==================== TAB 1: LOYALTY & REWARDS ==================== -->
        <div class="tab-pane fade show active" id="tab-loyalty" role="tabpanel" aria-labelledby="tab-loyalty-btn">
            <div class="card border-0 shadow-sm customer-compact-card mb-3">
                <div class="card-header bg-white border-bottom py-2 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark d-flex align-items-center" style="font-size: 0.9rem;">
                            <i class="fas fa-coins text-warning me-2"></i>Loyalty Points & Rewards Ledger
                        </h6>
                        <small class="text-muted" style="font-size: 0.72rem;">Complete audit log of points earned, bonuses awarded, redemptions, and manual adjustments</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning bg-opacity-10 text-dark border border-warning px-2 py-1 font-monospace" style="font-size: 0.78rem;">
                            Current Balance: <strong>{{ number_format($customer->loyalty_points ?? 0) }} pts</strong> ({{ format_currency(($customer->loyalty_points ?? 0) * 0.05) }})
                        </span>
                        @canany(['customers.manage_loyalty', 'marketing.manage_loyalty'])
                            <button type="button" class="btn btn-sm btn-warning text-dark fw-bold py-1 px-2" data-bs-toggle="modal" data-bs-target="#adjustLoyaltyModal" style="font-size: 0.75rem;">
                                <i class="fas fa-plus-minus me-1"></i>Adjust Points
                            </button>
                        @endcanany
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(isset($loyaltyTransactions) && $loyaltyTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-compact mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Type</th>
                                        <th>Points</th>
                                        <th>Description / Reason</th>
                                        <th>Reference</th>
                                        <th>Awarded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($loyaltyTransactions as $tx)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold text-dark">{{ format_date($tx->created_at) }}</div>
                                                <small class="text-muted" style="font-size: 0.7rem;">{{ format_time($tx->created_at) }}</small>
                                            </td>
                                            <td>
                                                @php
                                                    $badgeStyles = [
                                                        'earned' => [
                                                            'bg' => '#ecfdf5',
                                                            'color' => '#065f46',
                                                            'border' => '#a7f3d0',
                                                            'icon' => 'fa-arrow-up',
                                                        ],
                                                        'redeemed' => [
                                                            'bg' => '#fef2f2',
                                                            'color' => '#991b1b',
                                                            'border' => '#fecaca',
                                                            'icon' => 'fa-arrow-down',
                                                        ],
                                                        'manual_adjustment' => [
                                                            'bg' => '#fffbeb',
                                                            'color' => '#92400e',
                                                            'border' => '#fcd34d',
                                                            'icon' => 'fa-sliders-h',
                                                        ],
                                                        'bonus' => [
                                                            'bg' => '#eef2ff',
                                                            'color' => '#3730a3',
                                                            'border' => '#c7d2fe',
                                                            'icon' => 'fa-gift',
                                                        ],
                                                        'adjusted' => [
                                                            'bg' => '#f0f9ff',
                                                            'color' => '#075985',
                                                            'border' => '#bae6fd',
                                                            'icon' => 'fa-sync-alt',
                                                        ],
                                                        'refund_reversal' => [
                                                            'bg' => '#f8fafc',
                                                            'color' => '#334155',
                                                            'border' => '#cbd5e1',
                                                            'icon' => 'fa-undo',
                                                        ],
                                                    ];
                                                    $bStyle = $badgeStyles[$tx->type] ?? [
                                                        'bg' => '#f8fafc',
                                                        'color' => '#475569',
                                                        'border' => '#e2e8f0',
                                                        'icon' => 'fa-circle',
                                                    ];
                                                @endphp
                                                <span class="badge rounded-pill fw-semibold" style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; font-size: 0.76rem; font-weight: 600; line-height: 1.25; background-color: {{ $bStyle['bg'] }}; color: {{ $bStyle['color'] }}; border: 1px solid {{ $bStyle['border'] }}; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                                                    <i class="fas {{ $bStyle['icon'] }}" style="font-size: 0.68rem; opacity: 0.9;"></i>
                                                    {{ ucwords(str_replace('_', ' ', $tx->type)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold {{ $tx->points > 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.88rem;">
                                                    {{ $tx->points > 0 ? '+' : '' }}{{ number_format($tx->points) }} pts
                                                </span>
                                            </td>
                                            <td style="max-width: 340px;">
                                                <div class="fw-medium text-dark text-truncate" title="{{ $tx->notes ?? $tx->description }}">
                                                    {{ $tx->notes ?? $tx->description }}
                                                </div>
                                                @if($tx->discount_amount > 0)
                                                    <small class="text-muted" style="font-size: 0.7rem;">Discount: {{ format_currency($tx->discount_amount) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($tx->pos_sale_id)
                                                    @php
                                                        $invNumber = $tx->posSale?->invoice_number ?: ('INV-' . str_pad($tx->pos_sale_id, 6, '0', STR_PAD_LEFT));
                                                    @endphp
                                                    <a href="{{ route('admin.pos.sales.show', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'sale' => $tx->pos_sale_id]) }}" class="ref-badge ref-badge-invoice" title="View Sale Invoice {{ $invNumber }}">
                                                        <i class="fas fa-file-invoice me-1"></i>{{ $invNumber }}
                                                    </a>
                                                @elseif($tx->booking_id)
                                                    <span class="ref-badge ref-badge-booking" title="Booking #{{ $tx->booking_id }}">
                                                        <i class="fas fa-calendar-check me-1"></i>{{ $tx->booking?->booking_number ?? ('BK-' . str_pad($tx->booking_id, 5, '0', STR_PAD_LEFT)) }}
                                                    </span>
                                                @else
                                                    <span class="ref-badge ref-badge-ai" title="AI Scheduled Loyalty Automation">
                                                        <i class="fas fa-robot me-1"></i>AI VIP Bonus
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-muted" style="font-size: 0.75rem;">
                                                    {{ $tx->creator->name ?? 'AI System' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-coins fa-2x mb-2 text-warning opacity-50"></i>
                            <p class="mb-1 fw-semibold text-dark" style="font-size: 0.85rem;">No Loyalty Transactions Yet</p>
                            <p class="text-muted small mb-0" style="font-size: 0.75rem;">Points earned from POS checkouts, AI VIP bonuses, and manual credits will show here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: BOOKINGS & APPOINTMENTS ==================== -->
        <div class="tab-pane fade" id="tab-bookings" role="tabpanel" aria-labelledby="tab-bookings-btn">
            <div class="card border-0 shadow-sm customer-compact-card mb-3">
                <div class="card-header bg-white border-bottom py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">
                                <i class="fas fa-calendar-check text-primary me-2"></i>Bookings History
                            </h6>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2" id="bookingCount" style="font-size: 0.72rem;">
                                {{ $customer->bookings->count() }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <input type="text" id="bookingSearch" class="form-control form-control-sm" placeholder="Search service, staff..." style="font-size: 0.75rem; width: 170px;">
                            <select id="statusFilter" class="form-select form-select-sm" style="font-size: 0.75rem; width: 130px;">
                                <option value="">All Statuses</option>
                                <option value="completed">Completed</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="pending">Pending</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($customer->bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-compact mb-0 align-middle" id="bookingsTable">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Service</th>
                                        <th>Assigned Staff</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customer->bookings as $booking)
                                        @php
                                            $searchData = strtolower(($booking->service->name ?? '') . ' ' . ($booking->staff->name ?? '') . ' ' . $booking->status);
                                        @endphp
                                        <tr data-status="{{ strtolower($booking->status) }}" data-search="{{ $searchData }}">
                                            <td>
                                                <div class="fw-semibold text-dark">{{ format_date($booking->start_time) }}</div>
                                                <small class="text-muted" style="font-size: 0.7rem;">{{ format_time($booking->start_time) }} - {{ format_time($booking->end_time) }}</small>
                                            </td>
                                            <td>
                                                <div class="fw-medium text-dark">{{ $booking->service->name ?? 'Service' }}</div>
                                                <small class="text-muted" style="font-size: 0.7rem;">{{ $booking->service->duration ?? 0 }} mins</small>
                                            </td>
                                            <td>
                                                <span class="text-muted" style="font-size: 0.8rem;">
                                                    <i class="fas fa-user-circle me-1 text-secondary"></i>{{ $booking->staff->name ?? 'Unassigned' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusClass = [
                                                        'completed' => 'bg-info-subtle text-info border border-info-subtle',
                                                        'confirmed' => 'bg-success-subtle text-success border border-success-subtle',
                                                        'pending' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                                        'cancelled' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                                    ][strtolower($booking->status)] ?? 'bg-secondary-subtle text-secondary border';
                                                @endphp
                                                <span class="badge {{ $statusClass }} rounded-pill px-2.5 py-1" style="font-size: 0.72rem; display: inline-flex; align-items: center;">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-dark">{{ format_currency($booking->amount ?? 0) }}</span>
                                            </td>
                                            <td class="text-end pe-3">
                                                <a href="#" class="btn btn-xs btn-light border view-booking-btn py-0 px-2" style="font-size: 0.72rem;"
                                                   data-booking="{{ json_encode([
                                                       'id' => $booking->id,
                                                       'service' => $booking->service->name ?? 'N/A',
                                                       'start_time' => $booking->start_time,
                                                       'end_time' => $booking->end_time,
                                                       'duration' => $booking->service->duration ?? 0,
                                                       'customer' => $customer->name,
                                                       'staff' => $booking->staff->name ?? 'Unassigned',
                                                       'status' => $booking->status,
                                                       'notes' => $booking->notes ?? ''
                                                   ]) }}">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr id="emptyBookingsState" style="display: none;">
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-search me-1"></i>No bookings match your filter criteria.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-2x mb-2 text-muted opacity-50"></i>
                            <p class="mb-0 fw-semibold text-dark" style="font-size: 0.85rem;">No Bookings Found</p>
                            <p class="text-muted small" style="font-size: 0.75rem;">This customer has not booked any appointments yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ==================== TAB 3: PACKAGES & MEMBERSHIP ==================== -->
        <div class="tab-pane fade" id="tab-packages" role="tabpanel" aria-labelledby="tab-packages-btn">
            <div class="row g-2 mb-3">
                <!-- Membership Card -->
                <div class="col-12 col-md-5">
                    <div class="card border-0 shadow-sm customer-compact-card h-100">
                        <div class="card-header bg-white border-bottom py-2 px-3">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.88rem;">
                                <i class="fas fa-id-badge text-warning me-2"></i>Active Membership
                            </h6>
                        </div>
                        <div class="card-body p-3">
                            @if($activeMembership)
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; font-size: 1.1rem;">
                                        <i class="fas fa-crown"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $activeMembership->membership->name ?? 'VIP Membership' }}</h6>
                                        <small class="text-muted" style="font-size: 0.72rem;">Type: {{ ucfirst($activeMembership->membership->membership_type ?? 'Standard') }}</small>
                                    </div>
                                </div>
                                <div class="bg-light p-2 rounded mb-2" style="font-size: 0.75rem;">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Start Date:</span>
                                        <span class="fw-semibold text-dark">{{ format_date($activeMembership->start_date) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Expires:</span>
                                        <span class="fw-semibold text-dark">{{ $activeMembership->end_date ? format_date($activeMembership->end_date) : 'Lifetime' }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-3 text-muted">
                                    <i class="fas fa-crown fa-2x mb-2 text-secondary opacity-50"></i>
                                    <p class="mb-1 fw-semibold text-dark" style="font-size: 0.82rem;">No Active Membership</p>
                                    <p class="small text-muted mb-0" style="font-size: 0.72rem;">Assign a membership to give discount benefits and VIP rewards.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Active Package Balances -->
                <div class="col-12 col-md-7">
                    <div class="card border-0 shadow-sm customer-compact-card h-100">
                        <div class="card-header bg-white border-bottom py-2 px-3">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.88rem;">
                                <i class="fas fa-box-open text-info me-2"></i>Remaining Package Services
                            </h6>
                        </div>
                        <div class="card-body p-2">
                            @if(isset($packageData['active_balances']) && $packageData['active_balances']->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-compact mb-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th>Package</th>
                                                <th>Service</th>
                                                <th>Remaining</th>
                                                <th>Expiry</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($packageData['active_balances'] as $packageId => $balances)
                                                @foreach($balances as $balance)
                                                    <tr>
                                                        <td class="fw-semibold text-dark">{{ $balance->package->name ?? 'Package' }}</td>
                                                        <td>{{ $balance->service->name ?? 'Service' }}</td>
                                                        <td>
                                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle font-monospace px-2 py-0" style="font-size: 0.72rem;">
                                                                {{ $balance->quantity_remaining }} left
                                                            </span>
                                                        </td>
                                                        <td class="text-muted" style="font-size: 0.72rem;">
                                                            {{ $balance->expires_at ? format_date($balance->expires_at) : 'No Expiry' }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-3 text-muted">
                                    <i class="fas fa-box-open fa-2x mb-2 text-secondary opacity-50"></i>
                                    <p class="mb-1 fw-semibold text-dark" style="font-size: 0.82rem;">No Active Packages</p>
                                    <p class="small text-muted mb-0" style="font-size: 0.72rem;">Customer has no pre-paid package service balances.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 4: REVIEWS & RATINGS ==================== -->
        <div class="tab-pane fade" id="tab-reviews" role="tabpanel" aria-labelledby="tab-reviews-btn">
            <div class="card border-0 shadow-sm customer-compact-card mb-3">
                <div class="card-header bg-white border-bottom py-2 px-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <!-- Rating Summary Score -->
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">
                                <i class="fas fa-star text-warning me-2"></i>Customer Reviews & Ratings
                            </h6>
                            <div class="d-flex align-items-center bg-warning bg-opacity-10 border border-warning rounded-pill px-2.5 py-1" style="font-size: 0.75rem;">
                                <span class="fw-bold text-dark me-1">{{ number_format($averageRating ?? 0, 1) }}</span>
                                <div class="text-warning me-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= round($averageRating ?? 0))
                                            <i class="fas fa-star" style="font-size: 0.65rem;"></i>
                                        @else
                                            <i class="far fa-star" style="font-size: 0.65rem;"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-muted" style="font-size: 0.68rem;">({{ $totalReviewsCount ?? 0 }} {{ Str::plural('review', $totalReviewsCount ?? 0) }})</span>
                            </div>
                        </div>

                        <!-- Filter Dropdown (Newest, Oldest, Highest, Lowest) -->
                        <form method="GET" action="{{ route('admin.customers.details', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'customer' => $customer]) }}#tab-reviews" id="reviewFilterForm" class="d-flex align-items-center gap-2">
                            <label for="reviewSortSelect" class="small text-muted mb-0 flex-shrink-0" style="font-size: 0.75rem;">Sort by:</label>
                            <select name="review_sort" id="reviewSortSelect" class="form-select form-select-sm" style="font-size: 0.75rem; width: 150px;" onchange="this.form.submit()">
                                <option value="newest" {{ ($reviewSort ?? 'newest') === 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="oldest" {{ ($reviewSort ?? '') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                <option value="highest" {{ ($reviewSort ?? '') === 'highest' ? 'selected' : '' }}>Highest Rating (5★ → 1★)</option>
                                <option value="lowest" {{ ($reviewSort ?? '') === 'lowest' ? 'selected' : '' }}>Lowest Rating (1★ → 5★)</option>
                            </select>
                        </form>
                    </div>
                </div>
                <div class="card-body p-3">
                    @if(isset($ratings) && $ratings->count() > 0)
                        <div class="row g-2 mb-3">
                            @foreach($ratings as $rating)
                                <div class="col-12 col-md-6">
                                    <div class="review-card h-100">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <div>
                                                <div class="star-rating text-warning mb-1">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= $rating->rating)
                                                            <i class="fas fa-star"></i>
                                                        @else
                                                            <i class="far fa-star text-muted opacity-50"></i>
                                                        @endif
                                                    @endfor
                                                    <span class="badge bg-warning bg-opacity-25 text-dark ms-1" style="font-size: 0.65rem;">{{ $rating->rating }}/5</span>
                                                </div>
                                                <div class="fw-semibold text-dark" style="font-size: 0.82rem;">
                                                    {{ $rating->service->name ?? 'General Service' }}
                                                </div>
                                            </div>
                                            <div class="text-muted text-end" style="font-size: 0.7rem;">
                                                <div>{{ format_date($rating->created_at) }}</div>
                                                <small>{{ format_time($rating->created_at) }}</small>
                                            </div>
                                        </div>

                                        @if($rating->comment)
                                            <div class="bg-light p-2 rounded mt-2 border-start border-3 border-warning" style="font-size: 0.78rem; font-style: italic;">
                                                "{{ $rating->comment }}"
                                            </div>
                                        @else
                                            <p class="text-muted small mt-2 mb-0" style="font-size: 0.72rem;"><em>No written comment provided.</em></p>
                                        @endif

                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top" style="font-size: 0.72rem;">
                                            <span class="text-muted">
                                                <i class="fas fa-user-circle me-1 text-secondary"></i>Served by: <strong>{{ $rating->staff->name ?? 'Staff' }}</strong>
                                            </span>
                                            @if($rating->booking_id)
                                                <span class="badge bg-light text-muted border">Booking #{{ $rating->booking_id }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination Links (Recent 10) -->
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top flex-wrap gap-2">
                            <span class="text-muted small" style="font-size: 0.75rem;">
                                Showing {{ $ratings->firstItem() ?? 0 }} to {{ $ratings->lastItem() ?? 0 }} of {{ $ratings->total() }} reviews
                            </span>
                            <div>
                                {{ $ratings->fragment('tab-reviews')->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @elseif(($totalReviewsCount ?? 0) > 0)
                        <div class="text-center py-4">
                            <i class="fas fa-filter fa-2x mb-2 text-muted opacity-50"></i>
                            <p class="mb-1 fw-semibold text-dark" style="font-size: 0.85rem;">No reviews found on this page or for this filter</p>
                            <a href="{{ route('admin.customers.details', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'customer' => $customer]) }}#tab-reviews" class="btn btn-sm btn-outline-primary" style="font-size: 0.75rem;">Reset Filter</a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-star fa-2x mb-2 text-warning opacity-50"></i>
                            <p class="mb-1 fw-semibold text-dark" style="font-size: 0.85rem;">No Reviews Yet</p>
                            <p class="text-muted small mb-0" style="font-size: 0.75rem;">When this customer completes service feedback and ratings, they will appear here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ==================== TAB 5: NOTES & MEDICAL ==================== -->
        <div class="tab-pane fade" id="tab-notes" role="tabpanel" aria-labelledby="tab-notes-btn">
            <div class="row g-2">
                <!-- Medical / Allergies Alert Card -->
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm customer-compact-card h-100">
                        <div class="card-header bg-white border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold text-danger d-flex align-items-center" style="font-size: 0.88rem;">
                                <i class="fas fa-heartbeat text-danger me-2"></i>Medical & Allergy Alerts
                            </h6>
                            @can('customers.edit')
                                <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2" data-bs-toggle="modal" data-bs-target="#editMedicalNotesModal" style="font-size: 0.72rem;">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </button>
                            @endcan
                        </div>
                        <div class="card-body p-3">
                            @if(!empty($customer->medical_notes))
                                <div class="alert alert-danger bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded p-2 mb-0" style="font-size: 0.8rem;">
                                    <i class="fas fa-exclamation-triangle me-1 text-danger"></i>
                                    {{ $customer->medical_notes }}
                                </div>
                            @else
                                <div class="text-muted small py-2" style="font-size: 0.78rem;">
                                    <i class="fas fa-check-circle text-success me-1"></i>No medical alerts or allergies recorded for this customer.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Customer General Notes Card -->
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm customer-compact-card h-100">
                        <div class="card-header bg-white border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold text-dark d-flex align-items-center" style="font-size: 0.88rem;">
                                <i class="fas fa-sticky-note text-primary me-2"></i>General Notes & Preferences
                            </h6>
                            @can('customers.edit')
                                <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#addNoteModal" style="font-size: 0.72rem;">
                                    <i class="fas fa-edit me-1"></i>Edit Note
                                </button>
                            @endcan
                        </div>
                        <div class="card-body p-3">
                            @if(!empty($customer->notes))
                                <div class="bg-light p-2 rounded border" style="font-size: 0.8rem; white-space: pre-wrap;">{{ $customer->notes }}</div>
                            @else
                                <div class="text-muted small py-2" style="font-size: 0.78rem;">
                                    <em>No notes recorded. Click 'Edit Note' to add preferences or reminders.</em>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 6: TIMELINE & ACTIVITY ==================== -->
        <div class="tab-pane fade" id="tab-activity" role="tabpanel" aria-labelledby="tab-activity-btn">
            <div class="card border-0 shadow-sm customer-compact-card mb-3">
                <div class="card-header bg-white border-bottom py-2 px-3">
                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.88rem;">
                        <i class="fas fa-stream text-secondary me-2"></i>Recent Activity Timeline
                    </h6>
                </div>
                <div class="card-body p-3">
                    @php
                        $activities = collect([]);
                        if($customer->bookings) {
                            $activities = $activities->merge($customer->bookings->map(function ($b) {
                                return (object) [
                                    'title' => 'Appointment: ' . ($b->service->name ?? 'Service'),
                                    'description' => 'Status: ' . ucfirst($b->status) . ' (' . format_currency($b->amount ?? 0) . ')',
                                    'date' => $b->start_time ?? $b->created_at,
                                    'icon' => 'calendar-check',
                                    'color' => 'primary'
                                ];
                            }));
                        }
                        if(isset($loyaltyTransactions)) {
                            $activities = $activities->merge($loyaltyTransactions->map(function ($tx) {
                                return (object) [
                                    'title' => 'Loyalty ' . ucwords(str_replace('_', ' ', $tx->type)) . ' (' . ($tx->points > 0 ? '+' : '') . $tx->points . ' pts)',
                                    'description' => $tx->notes ?? $tx->description,
                                    'date' => $tx->created_at,
                                    'icon' => 'coins',
                                    'color' => 'warning'
                                ];
                            }));
                        }
                        $sortedActivities = $activities->sortByDesc('date')->take(10);
                    @endphp

                    @if($sortedActivities->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($sortedActivities as $act)
                                <div class="list-group-item px-0 py-2 border-bottom">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-{{ $act->color }} bg-opacity-10 text-{{ $act->color }} p-1 rounded">
                                                <i class="fas fa-{{ $act->icon }}" style="font-size: 0.72rem;"></i>
                                            </span>
                                            <span class="fw-semibold text-dark" style="font-size: 0.8rem;">{{ $act->title }}</span>
                                        </div>
                                        <small class="text-muted" style="font-size: 0.7rem;">{{ format_date($act->date) }}</small>
                                    </div>
                                    <p class="mb-0 text-muted ps-4" style="font-size: 0.74rem;">{{ $act->description }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3 text-muted">
                            <i class="fas fa-history fa-2x mb-2 opacity-50"></i>
                            <p class="mb-0 small">No recent activity recorded.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODALS ==================== -->

<!-- Edit Customer Modal Component -->
<x-modals.edit-customer />

<!-- Adjust Loyalty Points Modal -->
<div class="modal fade" id="adjustLoyaltyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header border-0 bg-warning bg-opacity-10 py-3 px-4">
                <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                    <i class="fas fa-coins text-warning me-2"></i>Adjust Loyalty Points
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="adjustLoyaltyForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-light border d-flex justify-content-between align-items-center py-2 px-3 mb-3">
                        <span class="text-muted small">Current Balance:</span>
                        <span class="fw-bold fs-6 text-dark">{{ number_format($customer->loyalty_points ?? 0) }} pts</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Points to Credit / Debit <span class="text-danger">*</span></label>
                        <input type="number" name="points" class="form-control form-control-sm" placeholder="e.g. 50 (add) or -20 (deduct)" required>
                        <small class="text-muted" style="font-size: 0.7rem;">Positive number awards points, negative number deducts.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Transaction Description / Reason <span class="text-danger">*</span></label>
                        <input type="text" name="reason" class="form-control form-control-sm" placeholder="e.g. Goodwill bonus, VIP award, Service compensation" required>
                        <small class="text-muted" style="font-size: 0.7rem;">Audit reason will be recorded permanently in customer's rewards ledger.</small>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Adjustment Type</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="manual_adjustment">Manual Adjustment</option>
                            <option value="bonus">Bonus / Promotion</option>
                            <option value="refund_reversal">Refund Reversal</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-warning text-dark fw-bold px-3" id="saveLoyaltyAdjustmentBtn">
                        <i class="fas fa-check me-1"></i>Apply Adjustment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add/Edit Note Modal -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-2 px-3">
                <h6 class="modal-title fw-bold d-flex align-items-center mb-0">
                    <i class="fas fa-sticky-note me-2"></i>Update Customer Note
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateNotesForm" action="{{ route('admin.customers.update-notes', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'customer' => $customer]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-3">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Customer Notes & Preferences</label>
                        <textarea class="form-control" name="notes" rows="4" placeholder="Enter notes about preferences, styling choices, formulas...">{{ $customer->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">Save Notes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Medical Notes Modal -->
<div class="modal fade" id="editMedicalNotesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white border-0 py-2 px-3">
                <h6 class="modal-title fw-bold d-flex align-items-center mb-0">
                    <i class="fas fa-heartbeat me-2"></i>Edit Medical & Allergy Notes
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateMedicalNotesForm" action="{{ route('admin.customers.update-notes', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'customer' => $customer]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-3">
                    <div class="alert alert-warning py-1 px-2 mb-2" style="font-size: 0.72rem;">
                        <i class="fas fa-shield-alt me-1"></i>Medical alerts appear prominently to staff when selecting services or chemical treatments.
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Medical Conditions & Allergies</label>
                        <textarea class="form-control" name="medical_notes" rows="3" placeholder="e.g. Skin sensitivity, Ammonia allergy, Scalp psoriasis...">{{ $customer->medical_notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger">Save Medical Note</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Booking Details Modal -->
<div class="modal fade" id="bookingDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom py-2 px-3">
                <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                    <i class="fas fa-calendar-check text-primary me-2"></i>Booking Details
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">SERVICE</span>
                            <strong id="booking-service" class="text-dark" style="font-size: 0.8rem;"></strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">STAFF</span>
                            <strong id="booking-staff" class="text-dark" style="font-size: 0.8rem;"></strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">DATE & TIME</span>
                            <strong id="booking-datetime" class="text-dark" style="font-size: 0.78rem;"></strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">STATUS</span>
                            <span id="booking-status" class="badge"></span>
                        </div>
                    </div>
                </div>
                <div class="p-2 bg-light rounded">
                    <span class="text-muted d-block" style="font-size: 0.68rem;">NOTES</span>
                    <p id="booking-notes" class="mb-0 text-muted" style="font-size: 0.75rem;">No notes available</p>
                </div>
            </div>
            <div class="modal-footer border-0 p-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tab persistence via URL hash (#tab-reviews, #tab-bookings, etc.)
        const hash = window.location.hash;
        if (hash) {
            const triggerEl = document.querySelector(`button[data-bs-target="${hash}"]`);
            if (triggerEl) {
                const tab = bootstrap.Tab.getOrCreateInstance(triggerEl);
                tab.show();
            }
        }

        // When tab changes, update URL hash without jump
        const tabButtons = document.querySelectorAll('#customerDetailsTabs button[data-bs-toggle="tab"]');
        tabButtons.forEach(btn => {
            btn.addEventListener('shown.bs.tab', function (e) {
                const targetHash = e.target.getAttribute('data-bs-target');
                if (history.pushState) {
                    history.pushState(null, null, targetHash);
                } else {
                    location.hash = targetHash;
                }
            });
        });

        // Booking filter logic
        const bookingSearch = document.getElementById('bookingSearch');
        const statusFilter = document.getElementById('statusFilter');
        const bookingsTable = document.getElementById('bookingsTable');
        const bookingCount = document.getElementById('bookingCount');
        const emptyState = document.getElementById('emptyBookingsState');

        function filterBookings() {
            if (!bookingsTable) return;
            const query = (bookingSearch?.value || '').toLowerCase();
            const status = (statusFilter?.value || '').toLowerCase();
            const rows = bookingsTable.querySelectorAll('tbody tr[data-status]');
            let visibleCount = 0;

            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status') || '';
                const rowSearch = row.getAttribute('data-search') || '';
                const matchesQuery = !query || rowSearch.includes(query);
                const matchesStatus = !status || rowStatus === status;

                if (matchesQuery && matchesStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (bookingCount) bookingCount.textContent = visibleCount;
            if (emptyState) emptyState.style.display = visibleCount === 0 ? '' : 'none';
        }

        if (bookingSearch) bookingSearch.addEventListener('input', filterBookings);
        if (statusFilter) statusFilter.addEventListener('change', filterBookings);

        // View booking details modal trigger
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.view-booking-btn');
            if (btn) {
                e.preventDefault();
                try {
                    const data = JSON.parse(btn.getAttribute('data-booking'));
                    document.getElementById('booking-service').textContent = data.service || 'N/A';
                    document.getElementById('booking-staff').textContent = data.staff || 'Unassigned';
                    document.getElementById('booking-datetime').textContent = data.start_time ? new Date(data.start_time).toLocaleString() : '-';
                    document.getElementById('booking-notes').textContent = data.notes || 'No notes available';

                    const statusBadge = document.getElementById('booking-status');
                    statusBadge.textContent = (data.status || 'pending').toUpperCase();
                    statusBadge.className = 'badge ' + (data.status === 'completed' ? 'bg-success' : (data.status === 'confirmed' ? 'bg-info' : 'bg-secondary'));

                    const modal = new bootstrap.Modal(document.getElementById('bookingDetailsModal'));
                    modal.show();
                } catch(err) {
                    console.error('Error parsing booking data', err);
                }
            }
        });

        // Loyalty points adjustment form submit handler
        $('#adjustLoyaltyForm').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $('#saveLoyaltyAdjustmentBtn');
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Saving...');

            $.ajax({
                url: "{{ route('admin.customers.adjust-loyalty-points', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'customer' => $customer]) }}",
                method: 'POST',
                data: $form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    $('#adjustLoyaltyModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Points Updated!',
                        text: res.message || 'Loyalty points successfully adjusted.',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.hash = '#tab-loyalty';
                        window.location.reload();
                    });
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html('<i class="fas fa-check me-1"></i>Apply Adjustment');
                    const msg = xhr.responseJSON?.message || 'Failed to adjust points.';
                    Swal.fire('Error', msg, 'error');
                }
            });
        });
    });

    // Toggle customer status
    function toggleCustomerStatus(customerId) {
        Swal.fire({
            title: 'Change Status?',
            text: 'Are you sure you want to change the status of this customer?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, change it!'
        }).then((result) => {
            if (result.isConfirmed) {
                const url = "{{ route('admin.customers.toggle-status', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'customer' => $customer]) }}";
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('Updated!', data.message, 'success').then(() => window.location.reload());
                    } else {
                        Swal.fire('Error', data.message || 'Failed to toggle status', 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Network error', 'error'));
            }
        });
    }

    // Delete customer
    function deleteCustomer(customerId) {
        Swal.fire({
            title: 'Delete Customer?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                const url = "{{ route('admin.customers.destroy', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug'), 'customer' => $customer]) }}";
                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('Deleted!', data.message, 'success').then(() => {
                            window.location.href = "{{ route('admin.customers.index', ['salon_slug' => $customer->salon?->slug ?? request('salon_slug')]) }}";
                        });
                    } else {
                        Swal.fire('Cannot Delete', data.message || 'Error deleting customer', 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Network error', 'error'));
            }
        });
    }

    // Refresh page when customer profile is updated via Edit modal
    window.addEventListener('customer-updated', function() {
        window.location.reload();
    });
</script>
@endpush
