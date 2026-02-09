<!DOCTYPE html>
<html lang="{{ session('locale', 'ar') }}" dir="{{ session('locale', 'ar') === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('admin.contract_certificate') }}</title>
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

        /* Contract Information Section */
        .contract-section {
            background: #f0f9ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 5px solid #0284c7;
        }

        .contract-header {
            font-size: 18px;
            font-weight: bold;
            color: #0369a1;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #bae6fd;
        }

        .contract-grid {
            display: table;
            width: 100%;
        }

        .contract-row {
            display: table-row;
        }

        .contract-label {
            display: table-cell;
            font-weight: bold;
            color: #075985;
            padding: 8px;
            width: 35%;
        }

        .contract-value {
            display: table-cell;
            padding: 8px;
            color: #0c4a6e;
        }

        /* Parties Information */
        .parties-section {
            display: table;
            width: 100%;
            margin-bottom: 25px;
            border-collapse: separate;
            border-spacing: 15px;
        }

        .party-box {
            display: table-cell;
            width: 50%;
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .party-title {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }

        .party-detail {
            margin: 6px 0;
            font-size: 11px;
        }

        .party-label {
            font-weight: bold;
            color: #6b7280;
        }

        .party-value {
            color: #1f2937;
        }

        /* Contract Details */
        .details-section {
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            margin-bottom: 25px;
        }

        .details-title {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }

        .details-grid {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px;
        }

        .detail-item {
            display: table-cell;
            width: 33%;
            background: #f9fafb;
            padding: 12px;
            border-radius: 5px;
            text-align: center;
        }

        .detail-number {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .detail-label {
            font-size: 11px;
            color: #6b7280;
            font-weight: bold;
        }

        /* Payment Terms */
        .payment-section {
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            margin-bottom: 25px;
        }

        .payment-title {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }

        .payment-item {
            background: #f9fafb;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 5px;
            display: table;
            width: 100%;
            font-size: 11px;
        }

        .payment-col {
            display: table-cell;
            padding: 4px;
            vertical-align: middle;
        }

        .payment-amount {
            width: 25%;
            font-weight: bold;
            color: #1f2937;
        }

        .payment-date {
            width: 35%;
            color: #6b7280;
        }

        .payment-status {
            width: 40%;
            text-align: {{ session('locale', 'ar') === 'ar' ? 'left' : 'right' }};
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
        }

        .status-badge.active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.paid {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Terms and Conditions */
        .terms-section {
            background: #fef3c7;
            padding: 15px;
            border-radius: 8px;
            {{ session('locale', 'ar') === 'ar' ? 'border-right' : 'border-left' }}: 5px solid #f59e0b;
            margin-bottom: 25px;
        }

        .terms-title {
            font-size: 14px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 10px;
        }

        .terms-text {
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
    </style>
</head>
<body>
    @if(isset($contract))
    <!-- Certificate Header -->
    <div class="certificate-header">
        <h1>{{ __('admin.contract_certificate') }}</h1>
        <div class="subtitle">{{ session('locale') == 'ar' ? env('APP_NAME_AR') : env('APP_NAME_EN') }}</div>
    </div>

    <div class="issue-date">
        {{ __('admin.issue_date') }}: {{ now()->format('Y-m-d') }}
    </div>

    <!-- Contract Information -->
    <div class="contract-section">
        <div class="contract-header">{{ __('admin.contract_information') }}</div>
        <div class="contract-grid">
            <div class="contract-row">
                <div class="contract-label">{{ __('admin.contract_id') }}</div>
                <div class="contract-value">#{{ $contract->id }}</div>
            </div>
            <div class="contract-row">
                <div class="contract-label">{{ __('admin.contract_type') }}</div>
                <div class="contract-value">{{ $contract->assetType->name ?? 'N/A' }}</div>
            </div>
            <div class="contract-row">
                <div class="contract-label">{{ __('admin.status') }}</div>
                <div class="contract-value">
                    <span class="status-badge active">{{ __('admin.' . $contract->status) }}</span>
                </div>
            </div>
            <div class="contract-row">
                <div class="contract-label">{{ __('admin.start_date') }}</div>
                <div class="contract-value">{{ $contract->start_date ? $contract->start_date->format('Y-m-d') : 'N/A' }}</div>
            </div>
            <div class="contract-row">
                <div class="contract-label">{{ __('admin.duration') }}</div>
                <div class="contract-value">{{ $contract->duration }} {{ __('admin.months') }}</div>
            </div>
            <div class="contract-row">
                <div class="contract-label">{{ __('admin.payment_amount') }}</div>
                <div class="contract-value">{{ number_format($contract->payment_amount, 3) }} {{ __('admin.currency') }}</div>
            </div>
        </div>
    </div>

    <!-- Parties Information -->
    <div class="parties-section">
        <div class="party-box">
            <div class="party-title">{{ __('admin.owner_information') }}</div>
            <div class="party-detail">
                <span class="party-label">{{ __('admin.name') }}:</span>
                <span class="party-value">{{ $contract->owner->name ?? 'N/A' }}</span>
            </div>
            <div class="party-detail">
                <span class="party-label">{{ __('admin.phone_number') }}:</span>
                <span class="party-value">{{ $contract->owner->phone_number ?? 'N/A' }}</span>
            </div>
            <div class="party-detail">
                <span class="party-label">{{ __('admin.national_id') }}:</span>
                <span class="party-value">{{ $contract->owner->national_id ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="party-box">
            <div class="party-title">{{ __('admin.tenant_information') }}</div>
            <div class="party-detail">
                <span class="party-label">{{ __('admin.name') }}:</span>
                <span class="party-value">{{ $contract->tenant->name ?? 'N/A' }}</span>
            </div>
            <div class="party-detail">
                <span class="party-label">{{ __('admin.phone_number') }}:</span>
                <span class="party-value">{{ $contract->tenant->phone_number ?? 'N/A' }}</span>
            </div>
            <div class="party-detail">
                <span class="party-label">{{ __('admin.national_id') }}:</span>
                <span class="party-value">{{ $contract->tenant->national_id ?? 'N/A' }}</span>
            </div>
        </div>
    </div>

    <!-- Property Details -->
    <div class="details-section">
        <div class="details-title">{{ __('admin.property_details') }}</div>
        <div class="details-grid">
            <div class="detail-item">
                <div class="detail-number">{{ $contract->plot->plot_number ?? 'N/A' }}</div>
                <div class="detail-label">{{ __('admin.plot_number') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-number">
                    {{ session('locale') == 'ar' ? ($contract->neighborhood->name_ar ?? $contract->neighborhood->name ?? 'N/A') : ($contract->neighborhood->name ?? 'N/A') }}
                </div>
                <div class="detail-label">{{ __('admin.neighborhood') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-number">
                    {{ session('locale') == 'ar' ? ($contract->village->name_ar ?? $contract->village->name ?? 'N/A') : ($contract->village->name ?? 'N/A') }}
                </div>
                <div class="detail-label">{{ __('admin.village') }}</div>
            </div>
        </div>
        <div class="details-grid" style="margin-top: 10px;">
            <div class="detail-item">
                <div class="detail-number">
                    {{ session('locale') == 'ar' ? ($contract->district->name_ar ?? $contract->district->name ?? 'N/A') : ($contract->district->name ?? 'N/A') }}
                </div>
                <div class="detail-label">{{ __('admin.district') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-number">
                    {{ session('locale') == 'ar' ? ($contract->governorate->name_ar ?? $contract->governorate->name ?? 'N/A') : ($contract->governorate->name ?? 'N/A') }}
                </div>
                <div class="detail-label">{{ __('admin.governorate') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-number">{{ number_format($contract->plot->area ?? 0, 2) }}</div>
                <div class="detail-label">{{ __('admin.area_sqm') }}</div>
            </div>
        </div>
    </div>

    <!-- Payment Schedule -->
    @if($contract->payments && $contract->payments->count() > 0)
    <div class="payment-section">
        <div class="payment-title">{{ __('admin.payment_schedule') }}</div>
        @foreach($contract->payments->sortBy('end_date') as $payment)
        <div class="payment-item">
            <div class="payment-col payment-amount">
                {{ number_format($payment->amount, 3) }}
            </div>
            <div class="payment-col payment-date">
                {{ \Carbon\Carbon::parse($payment->end_date)->format('Y-m-d') }}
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

    <!-- Terms and Conditions -->
    <div class="terms-section">
        <div class="terms-title">{{ __('admin.important_notes') }}</div>
        <div class="terms-text">
            {{ __('admin.contract_terms_conditions') }}
        </div>
    </div>

    <!-- Verification Badge -->
    <div class="verification-badge">
        <div class="verification-text">
            {{ __('admin.contract_certificate_issued', [
                'app_name' => session('locale') == 'ar' ? env('APP_NAME_AR') : env('APP_NAME_EN'),
                'date' => now()->format('Y-m-d'),
                'contract_id' => $contract->id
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
        <div class="subtitle">{{ __('admin.contract_data_not_found') }}</div>
    </div>
    @endif
</body>
</html>
