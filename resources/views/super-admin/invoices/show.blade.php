@extends('layouts.super-admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Invoice #{{ $payment->transaction_id }}</h1>
        <div>
            <a href="{{ route('admin.invoices.download', $payment->id) }}" class="btn btn-primary">
                <i class="fas fa-download me-2"></i>Download PDF
            </a>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            @php
                $settingsSvc = app(\App\Services\SettingsService::class);
                $platformName = $settingsSvc->get('app_name', config('app.name', 'Salon CMS'));
                $platformEmail = $settingsSvc->get('contact_email', config('mail.from.address', ''));
                $platformPhone = $settingsSvc->get('contact_phone', '');
                $platformAddress = $settingsSvc->get('contact_address', '');
            @endphp
            <div class="row mb-4">
                <div class="col-sm-6">
                    <h5 class="mb-3">From:</h5>
                    <h3 class="text-dark mb-1">{{ $platformName }}</h3>
                    @if($platformAddress)<div>{{ $platformAddress }}</div>@endif
                    @if($platformEmail)<div>Email: {{ $platformEmail }}</div>@endif
                    @if($platformPhone)<div>Phone: {{ $platformPhone }}</div>@endif
                </div>
                <div class="col-sm-6 text-sm-end">
                    <h5 class="mb-3">To:</h5>
                    <h3 class="text-dark mb-1">{{ $payment->salon->name ?? 'Deleted Salon' }}</h3>
                    @if($payment->salon?->address)<div>{{ $payment->salon->address }}</div>@endif
                    <div>Email: {{ $payment->salon->email ?? 'N/A' }}</div>
                    <div>Phone: {{ $payment->salon->phone ?? 'N/A' }}</div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="center">#</th>
                            <th>Item</th>
                            <th>Description</th>
                            <th class="right">Unit Cost</th>
                            <th class="center">Qty</th>
                            <th class="right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="center">1</td>
                            <td class="strong">{{ $payment->subscription?->plan?->name ?? 'Platform Subscription' }}</td>
                            <td class="left">Subscription for {{ $payment->subscription?->plan?->duration_in_days ?? 30 }} days</td>
                            <td class="right">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</td>
                            <td class="center">1</td>
                            <td class="right">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-lg-4 col-sm-5 ms-auto">
                    <table class="table table-clear">
                        <tbody>
                            <tr>
                                <td class="left"><strong>Subtotal</strong></td>
                                <td class="right">{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="left"><strong>Total</strong></td>
                                <td class="right"><strong>{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
