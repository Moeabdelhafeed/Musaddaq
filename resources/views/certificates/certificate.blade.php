<!DOCTYPE html>
<html lang="{{ session('locale', 'ar') }}" dir="{{ session('locale', 'ar') === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('admin.rental_history_certificate') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 30px;
            direction: {{ session('locale', 'ar') === 'ar' ? 'rtl' : 'ltr' }};
        }

        .certificate-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
        }

        .certificate-header h1 {
            font-size: 26px;
            margin-bottom: 5px;
        }

        .certificate-header .subtitle {
            font-size: 14px;
            opacity: 0.9;
        }

        .issue-date {
            text-align: center;
            color: #6b7280;
            font-size: 11px;
            margin-bottom: 20px;
        }

        /* User Profile Section */
        .profile-section {
            background: #f0f9ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 5px solid #0284c7;
        }

        .profile-header {
            font-size: 18px;
            font-weight: bold;
            color: #0369a1;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #bae6fd;
        }

        .profile-grid {
            display: table;
            width: 100%;
        }

        .profile-row {
            display: table-row;
        }

        .profile-label {
            display: table-cell;
            font-weight: bold;
            color: #075985;
            padding: 8px;
            width: 35%;
        }

        .profile-value {
            display: table-cell;
            padding: 8px;
            color: #0c4a6e;
        }

        /* Statistics Overview */
        .stats-overview {
            display: table;
            width: 100%;
            margin-bottom: 25px;
            border-collapse: separate;
            border-spacing: 10px;
        }

        .stat-box {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            color: white;
        }

        .stat-box.total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-box.active {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stat-box.completed {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .stat-box.terminated {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 12px;
            opacity: 0.9;
        }

        /* Section Styling */
        .section {
            margin-bottom: 25px;
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }

        /* Contract Items */
        .contract-item {
            background: #f9fafb;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 4px solid #d1d5db;
        }

        .contract-item.active {
            {{ session('locale', 'ar') === 'ar' ? 'border-right-color' : 'border-left-color' }}: #10b981;
            background: #f0fdf4;
        }

        .contract-item.completed {
            {{ session('locale', 'ar') === 'ar' ? 'border-right-color' : 'border-left-color' }}: #3b82f6;
            background: #eff6ff;
        }

        .contract-item.terminated {
            {{ session('locale', 'ar') === 'ar' ? 'border-right-color' : 'border-left-color' }}: #ef4444;
            background: #fef2f2;
        }

        .contract-item.declined {
            {{ session('locale', 'ar') === 'ar' ? 'border-right-color' : 'border-left-color' }}: #f59e0b;
            background: #fffbeb;
        }

        .contract-header {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .contract-id {
            display: table-cell;
            font-weight: bold;
            color: #1f2937;
            font-size: 13px;
        }

        .contract-status {
            display: table-cell;
            text-align: {{ session('locale', 'ar') === 'ar' ? 'left' : 'right' }};
        }

        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-badge.active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.completed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.terminated {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge.declined {
            background: #fef3c7;
            color: #92400e;
        }

        .contract-details {
            font-size: 11px;
            color: #4b5563;
            line-height: 1.5;
        }

        .contract-detail-row {
            margin: 3px 0;
        }

        /* Payment Statistics */
        .payment-stats {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            margin-bottom: 15px;
        }

        .payment-stat-item {
            display: table-cell;
            padding: 12px;
            text-align: center;
            border-radius: 6px;
            width: 25%;
        }

        .payment-stat-item.total-payments {
            background: #ede9fe;
            color: #5b21b6;
        }

        .payment-stat-item.paid-payments {
            background: #d1fae5;
            color: #065f46;
        }

        .payment-stat-item.unpaid-payments {
            background: #fee2e2;
            color: #991b1b;
        }

        .payment-stat-item.overdue-payments {
            background: #fef3c7;
            color: #92400e;
        }

        .payment-stat-number {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .payment-stat-label {
            font-size: 10px;
            font-weight: bold;
        }

        /* Payment Items */
        .payment-item {
            background: #f9fafb;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 5px;
            display: table;
            width: 100%;
            font-size: 11px;
        }

        .payment-item.paid {
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 4px solid #10b981;
            background: #f0fdf4;
        }

        .payment-item.paid_late {
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 4px solid #f59e0b;
            background: #fffbeb;
        }

        .payment-item.unpaid {
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 4px solid #ef4444;
            background: #fef2f2;
        }

        .payment-item.overdue {
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 4px solid #dc2626;
            background: #fef2f2;
            font-weight: bold;
        }

        .payment-col {
            display: table-cell;
            padding: 4px;
            vertical-align: middle;
        }

        .payment-contract {
            width: 25%;
            color: #6b7280;
        }

        .payment-amount {
            width: 20%;
            font-weight: bold;
            color: #1f2937;
        }

        .payment-date {
            width: 25%;
            color: #6b7280;
        }

        .payment-status {
            width: 30%;
            text-align: {{ session('locale', 'ar') === 'ar' ? 'left' : 'right' }};
        }

        /* Summary Box */
        .summary-box {
            background: #fef3c7;
            padding: 15px;
            border-radius: 8px;
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 5px solid #f59e0b;
            margin-top: 25px;
        }

        .summary-title {
            font-size: 14px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 10px;
        }

        .summary-text {
            font-size: 11px;
            color: #78350f;
            line-height: 1.6;
        }

        /* Verification Badge */
        .verification-badge {
            text-align: center;
            margin-top: 30px;
            padding: 15px;
            background: #f0fdf4;
            border: 2px dashed #10b981;
            border-radius: 8px;
        }

        .verification-text {
            font-size: 11px;
            color: #065f46;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
            border-top: 2px solid #e5e7eb;
            padding-top: 15px;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #9ca3af;
            font-style: italic;
        }
    </style>
</head>
<body>
    @if(isset($user))
    <!-- Certificate Header -->
    <div class="certificate-header">
        <h1>{{ __('admin.rental_history_certificate') }}</h1>
        <div class="subtitle">{{ session('locale') == 'ar' ? env('APP_NAME_AR') : env('APP_NAME_EN') }}</div>
    </div>

    <div class="issue-date">
        {{ __('admin.issue_date') }}: {{ now()->format('Y-m-d') }}
    </div>

    <!-- User Profile Section -->
    <div class="profile-section">
        <div class="profile-header">{{ __('admin.user_information') }}</div>
        <div class="profile-grid">
            <div class="profile-row">
                <div class="profile-label">{{ __('admin.name') }}</div>
                <div class="profile-value">{{ $user->name }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">{{ __('admin.phone_number') }}</div>
                <div class="profile-value">{{ $user->phone_number }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">{{ __('admin.national_id') }}</div>
                <div class="profile-value">{{ $user->national_id }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">{{ __('admin.verification_status') }}</div>
                <div class="profile-value">
                    @if($user->phone_number_verified_at && $user->id_verified_at)
                        ✓ {{ __('admin.verified') }}
                    @else
                        ✗ {{ __('admin.unverified') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    @php
        $contractsAsTenant = $user->contractsAsTenant;
        $totalContracts = $contractsAsTenant->count();
        $activeContracts = $contractsAsTenant->where('status', 'active')->count();
        $completedContracts = $contractsAsTenant->where('status', 'completed')->count();
        $terminatedContracts = $contractsAsTenant->where('status', 'terminated')->count();
        $declinedContracts = $contractsAsTenant->where('status', 'declined')->count();
        
        // Get all payments from contracts where user is tenant
        $allPayments = $contractsAsTenant->flatMap(function($contract) {
            return $contract->payments;
        });
        
        $totalPayments = $allPayments->count();
        $paidPayments = $allPayments->whereIn('status', ['paid', 'paid_late'])->count();
        $unpaidPayments = $allPayments->where('status', 'unpaid')->count();
        $overduePayments = $allPayments->where('status', 'overdue')->count();
    @endphp

    <!-- Statistics Overview -->
    <div class="stats-overview">
        <div class="stat-box total">
            <div class="stat-number">{{ $totalContracts }}</div>
            <div class="stat-label">{{ __('admin.total_contracts') }}</div>
        </div>
        <div class="stat-box active">
            <div class="stat-number">{{ $activeContracts }}</div>
            <div class="stat-label">{{ __('admin.active_contracts') }}</div>
        </div>
        <div class="stat-box completed">
            <div class="stat-number">{{ $completedContracts }}</div>
            <div class="stat-label">{{ __('admin.completed_contracts') }}</div>
        </div>
        <div class="stat-box terminated">
            <div class="stat-number">{{ $terminatedContracts }}</div>
            <div class="stat-label">{{ __('admin.terminated_contracts') }}</div>
        </div>
    </div>

    <!-- Active Contracts -->
    @if($contractsAsTenant->where('status', 'active')->count() > 0)
    <div class="section">
        <div class="section-title">{{ __('admin.active_contracts') }}</div>
        @foreach($contractsAsTenant->where('status', 'active') as $contract)
        <div class="contract-item active">
            <div class="contract-header">
                <div class="contract-id">{{ __('admin.contract') }} #{{ $contract->id }}</div>
                <div class="contract-status">
                    <span class="status-badge active">{{ __('admin.active') }}</span>
                </div>
            </div>
            <div class="contract-details">
                <div class="contract-detail-row">
                    <strong>{{ __('admin.owner') }}:</strong> {{ $contract->owner->name ?? 'N/A' }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.location') }}:</strong> 
                    {{ session('locale') == 'ar' ? ($contract->governorate->name_ar ?? $contract->governorate->name ?? 'N/A') : ($contract->governorate->name ?? 'N/A') }}
                    - {{ session('locale') == 'ar' ? ($contract->district->name_ar ?? $contract->district->name ?? 'N/A') : ($contract->district->name ?? 'N/A') }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.start_date') }}:</strong> {{ $contract->start_date ? $contract->start_date->format('Y-m-d') : 'N/A' }}
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    <strong>{{ __('admin.duration') }}:</strong> {{ $contract->duration }} {{ __('admin.months') }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.payment_amount') }}:</strong> {{ number_format($contract->payment_amount, 2) }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Completed Contracts -->
    @if($completedContracts > 0)
    <div class="section">
        <div class="section-title">{{ __('admin.completed_contracts') }}</div>
        @foreach($contractsAsTenant->where('status', 'completed') as $contract)
        <div class="contract-item completed">
            <div class="contract-header">
                <div class="contract-id">{{ __('admin.contract') }} #{{ $contract->id }}</div>
                <div class="contract-status">
                    <span class="status-badge completed">{{ __('admin.completed') }}</span>
                </div>
            </div>
            <div class="contract-details">
                <div class="contract-detail-row">
                    <strong>{{ __('admin.owner') }}:</strong> {{ $contract->owner->name ?? 'N/A' }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.location') }}:</strong> 
                    {{ session('locale') == 'ar' ? ($contract->governorate->name_ar ?? $contract->governorate->name ?? 'N/A') : ($contract->governorate->name ?? 'N/A') }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.start_date') }}:</strong> {{ $contract->start_date ? $contract->start_date->format('Y-m-d') : 'N/A' }}
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    <strong>{{ __('admin.duration') }}:</strong> {{ $contract->duration }} {{ __('admin.months') }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Terminated Contracts -->
    @if($terminatedContracts > 0)
    <div class="section">
        <div class="section-title">{{ __('admin.terminated_contracts') }}</div>
        @foreach($contractsAsTenant->where('status', 'terminated') as $contract)
        <div class="contract-item terminated">
            <div class="contract-header">
                <div class="contract-id">{{ __('admin.contract') }} #{{ $contract->id }}</div>
                <div class="contract-status">
                    <span class="status-badge terminated">{{ __('admin.terminated') }}</span>
                </div>
            </div>
            <div class="contract-details">
                <div class="contract-detail-row">
                    <strong>{{ __('admin.owner') }}:</strong> {{ $contract->owner->name ?? 'N/A' }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.termination_reason_label') }}:</strong> 
                    {{ $contract->terminate->reason ?? 'N/A' }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.requested_by') }}:</strong> 
                    {{ $contract->terminate ? __('admin.' . $contract->terminate->requested_by) : 'N/A' }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Declined Contracts -->
    @if($declinedContracts > 0)
    <div class="section">
        <div class="section-title">{{ __('admin.declined_contracts') }}</div>
        @foreach($contractsAsTenant->where('status', 'declined') as $contract)
        <div class="contract-item declined">
            <div class="contract-header">
                <div class="contract-id">{{ __('admin.contract') }} #{{ $contract->id }}</div>
                <div class="contract-status">
                    <span class="status-badge declined">{{ __('admin.declined') }}</span>
                </div>
            </div>
            <div class="contract-details">
                <div class="contract-detail-row">
                    <strong>{{ __('admin.owner') }}:</strong> {{ $contract->owner->name ?? 'N/A' }}
                </div>
                <div class="contract-detail-row">
                    <strong>{{ __('admin.decline_reason_label') }}:</strong> 
                    {{ $contract->reason->reason ?? 'N/A' }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Payment History -->
    @if($totalPayments > 0)
    <div class="section">
        <div class="section-title">{{ __('admin.payment_history') }}</div>
        
        <!-- Payment Statistics -->
        <div class="payment-stats">
            <div class="payment-stat-item total-payments">
                <div class="payment-stat-number">{{ $totalPayments }}</div>
                <div class="payment-stat-label">{{ __('admin.total_payments') }}</div>
            </div>
            <div class="payment-stat-item paid-payments">
                <div class="payment-stat-number">{{ $paidPayments }}</div>
                <div class="payment-stat-label">{{ __('admin.paid_payments') }}</div>
            </div>
            <div class="payment-stat-item unpaid-payments">
                <div class="payment-stat-number">{{ $unpaidPayments }}</div>
                <div class="payment-stat-label">{{ __('admin.unpaid_payments') }}</div>
            </div>
            <div class="payment-stat-item overdue-payments">
                <div class="payment-stat-number">{{ $overduePayments }}</div>
                <div class="payment-stat-label">{{ __('admin.overdue_payments') }}</div>
            </div>
        </div>

        <!-- Unpaid/Overdue Payments List -->
        @php
            $criticalPayments = $allPayments->whereIn('status', ['unpaid', 'overdue'])->sortBy('due_date');
        @endphp

        @if($criticalPayments->count() > 0)
        <div style="margin-top: 15px;">
            <div style="font-weight: bold; margin-bottom: 10px; color: #dc2626;">
                {{ __('admin.unpaid_payments_list') }}
            </div>
            @foreach($criticalPayments as $payment)
            <div class="payment-item {{ $payment->status }}">
                <div class="payment-col payment-contract">
                    {{ __('admin.contract') }} #{{ $payment->contract_id }}
                </div>
                <div class="payment-col payment-amount">
                    {{ number_format($payment->amount, 2) }}
                </div>
                <div class="payment-col payment-date">
                    {{ \Carbon\Carbon::parse($payment->due_date)->format('Y-m-d') }}
                </div>
                <div class="payment-col payment-status">
                    <span class="status-badge {{ $payment->status }}">
                        {{ __('admin.' . $payment->status) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Recent Paid Payments -->
        @php
            $recentPaidPayments = $allPayments->whereIn('status', ['paid', 'paid_late'])->sortByDesc('updated_at')->take(5);
        @endphp

        @if($recentPaidPayments->count() > 0)
        <div style="margin-top: 15px;">
            <div style="font-weight: bold; margin-bottom: 10px; color: #059669;">
                {{ __('admin.recent_paid_payments') }}
            </div>
            @foreach($recentPaidPayments as $payment)
            <div class="payment-item {{ $payment->status }}">
                <div class="payment-col payment-contract">
                    {{ __('admin.contract') }} #{{ $payment->contract_id }}
                </div>
                <div class="payment-col payment-amount">
                    {{ number_format($payment->amount, 2) }}
                </div>
                <div class="payment-col payment-date">
                    {{ \Carbon\Carbon::parse($payment->due_date)->format('Y-m-d') }}
                </div>
                <div class="payment-col payment-status">
                    <span class="status-badge {{ $payment->status }}">
                        {{ __('admin.' . $payment->status) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @endif

    <!-- Summary / Recommendation -->
    <div class="summary-box">
        <div class="summary-title">{{ __('admin.summary_assessment') }}</div>
        <div class="summary-text">
            @if($totalContracts == 0)
                {{ __('admin.no_previous_rental_history') }}
            @elseif($overduePayments > 0)
                {{ __('admin.warning_overdue_payments', ['count' => $overduePayments]) }}
            @elseif($terminatedContracts > 0 && $completedContracts == 0)
                {{ __('admin.warning_terminated_contracts') }}
            @elseif($completedContracts > 0 && $overduePayments == 0)
                {{ __('admin.good_record', ['count' => $completedContracts]) }}
            @else
                {{ __('admin.has_rental_history') }}
            @endif
        </div>
    </div>

    <!-- Verification Badge -->
    <div class="verification-badge">
        <div class="verification-text">
            {{ __('admin.this_certificate_is_issued', [
                'app_name' => session('locale') == 'ar' ? env('APP_NAME_AR') : env('APP_NAME_EN'),
                'date' => now()->format('Y-m-d')
            ]) }}
        </div>
    </div>

    <div class="footer">
        <p>{{ session('locale') == 'ar' ? env('APP_NAME_AR') : env('APP_NAME_EN') }}</p>
        <p>{{ __('admin.generated_on') }}: {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>

    @else
    <div class="certificate-header">
        <h1>{{ __('admin.error') }}</h1>
        <div class="subtitle">{{ __('admin.user_data_not_found') }}</div>
    </div>
    @endif
</body>
</html>
