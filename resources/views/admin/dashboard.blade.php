@extends('layouts.app')

@section('title', session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.dashboard') : env('APP_NAME_EN') . ' - ' . __('admin.dashboard'))

@section('content')
<div class="min-h-screen p-6 bg-gray-100">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Page Header -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.dashboard') }}</h1>
                    <p class="text-gray-600 mt-1">{{ __('admin.welcome_back') }}</p>
                </div>
                <div class="text-sm text-gray-500">
                    {{ now()->format('l, F j, Y') }}
                </div>
            </div>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Payment Status Cards -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.paid_payments') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $paidPayments }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.pending_payments') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $pendingPayments }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.overdue_payments') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $overduePayments }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ms-4">
                            <p class="text-sm font-medium text-gray-600">{{ __('admin.total_users') }}</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Payment Status Distribution -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.payment_status_distribution') }}</h3>
                <canvas id="paymentStatusChart" class="w-full h-64"></canvas>
            </div>

            <!-- Contract Status Distribution -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.contract_status_distribution') }}</h3>
                <canvas id="contractStatusChart" class="w-full h-64"></canvas>
            </div>

            <!-- Monthly Trends -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.monthly_contract_trends') }}</h3>
                <canvas id="monthlyContractsChart" class="w-full h-64"></canvas>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.monthly_payment_trends') }}</h3>
                <canvas id="monthlyPaymentsChart" class="w-full h-64"></canvas>
            </div>
        </div>

        <!-- Geographic and Asset Distribution -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Contracts by Governorate -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.contracts_by_governorate') }}</h3>
                <div class="space-y-3">
                    @foreach($contractsByGovernorate as $item)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">{{ $item->name }}</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($item->count / max($contractsByGovernorate->pluck('count')->toArray())) * 100 }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $item->count }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Contracts by Asset Type -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.contracts_by_asset_type') }}</h3>
                <div class="space-y-3">
                    @foreach($contractsByAssetType as $item)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">{{ $item->name }}</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($item->count / max($contractsByAssetType->pluck('count')->toArray())) * 100 }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $item->count }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Dashboard Notifications/Alerts -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.dashboard_alerts') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Overdue Payments -->
                <div class="space-y-3">
                    <h4 class="text-sm font-medium text-red-600 flex items-center">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        {{ __('admin.overdue_payments') }} ({{ $overduePaymentsList->count() }})
                    </h4>
                    @forelse($overduePaymentsList as $payment)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                        <p class="text-sm font-medium text-red-800">{{ $payment->contract->tenant->name }}</p>
                        <p class="text-xs text-red-600">{{ __('admin.amount') }}: ${{ $payment->amount }}</p>
                        <p class="text-xs text-red-600">{{ __('admin.due_date') }}: {{ $payment->end_date->format('M d, Y') }}</p>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">{{ __('admin.no_overdue_payments') }}</p>
                    @endforelse
                </div>

                <!-- Expiring Contracts -->
                <div class="space-y-3">
                    <h4 class="text-sm font-medium text-yellow-600 flex items-center">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ __('admin.expiring_contracts') }} ({{ $expiringContracts->count() }})
                    </h4>
                    @forelse($expiringContracts as $contract)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <p class="text-sm font-medium text-yellow-800">{{ $contract->tenant->name }}</p>
                        <p class="text-xs text-yellow-600">{{ __('admin.expires_on') }}: {{ \Carbon\Carbon::parse($contract->start_date)->addMonths($contract->duration)->format('M d, Y') }}</p>
                        <p class="text-xs text-yellow-600">{{ __('admin.location') }}: {{ $contract->governorate->name ?? 'N/A' }}</p>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">{{ __('admin.no_expiring_contracts') }}</p>
                    @endforelse
                </div>

                <!-- Pending Verifications -->
                <div class="space-y-3">
                    <h4 class="text-sm font-medium text-blue-600 flex items-center">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ __('admin.pending_verifications') }} ({{ $pendingVerifications->count() }})
                    </h4>
                    @forelse($pendingVerifications as $user)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <p class="text-sm font-medium text-blue-800">{{ $user->name }}</p>
                        <p class="text-xs text-blue-600">{{ $user->phone_number }}</p>
                        <div class="flex space-x-2 mt-1">
                            @if(!$user->phone_number_verified_at)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-red-100 text-red-800">{{ __('admin.phone_not_verified') }}</span>
                            @endif
                            @if(!$user->id_verified_at)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-orange-100 text-orange-800">{{ __('admin.id_not_verified') }}</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">{{ __('admin.all_users_verified') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Contracts -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.recent_contracts') }}</h3>
                <div class="space-y-4">
                    @forelse($recentContracts as $contract)
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $contract->tenant->name }}</p>
                            <p class="text-sm text-gray-500">{{ $contract->governorate->name ?? 'N/A' }} • {{ $contract->created_at_local }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($contract->status == 'active') bg-green-100 text-green-800
                                @elseif($contract->status == 'expired') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($contract->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">{{ __('admin.no_recent_contracts') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Payments -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.recent_payments') }}</h3>
                <div class="space-y-4">
                    @forelse($recentPayments as $payment)
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $payment->contract->tenant->name }}</p>
                            <p class="text-sm text-gray-500">${{ $payment->amount }} • {{ $payment->created_at_local }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($payment->status == 'paid') bg-green-100 text-green-800
                                @elseif($payment->status == 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">{{ __('admin.no_recent_payments') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('admin.quick_actions') }}</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <a href="{{ route('admin.contracts.index') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-900">{{ __('admin.view_contracts') }}</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <svg class="w-8 h-8 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-900">{{ __('admin.manage_users') }}</span>
                </a>

                <a href="{{ route('admin.translations.index') }}" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-900">{{ __('admin.translations') }}</span>
                </a>

                <a href="{{ route('admin.governorates.index') }}" class="flex flex-col items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                    <svg class="w-8 h-8 text-orange-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-900">{{ __('admin.locations') }}</span>
                </a>

                <a href="{{ route('admin.assettypes.index') }}" class="flex flex-col items-center p-4 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                    <svg class="w-8 h-8 text-indigo-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-900">{{ __('admin.asset_types') }}</span>
                </a>

                <a href="{{ route('admin.contractterms.index') }}" class="flex flex-col items-center p-4 bg-pink-50 rounded-lg hover:bg-pink-100 transition-colors">
                    <svg class="w-8 h-8 text-pink-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-900">{{ __('admin.contract_terms') }}</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment Status Chart
    const paymentCtx = document.getElementById('paymentStatusChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'doughnut',
        data: {
            labels: ['{{ __("admin.paid") }}', '{{ __("admin.pending") }}', '{{ __("admin.overdue") }}'],
            datasets: [{
                data: [{{ $paidPayments }}, {{ $pendingPayments }}, {{ $overduePayments }}],
                backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Contract Status Chart
    const contractCtx = document.getElementById('contractStatusChart').getContext('2d');
    new Chart(contractCtx, {
        type: 'doughnut',
        data: {
            labels: ['{{ __("admin.active") }}', '{{ __("admin.expired") }}', '{{ __("admin.terminated") }}'],
            datasets: [{
                data: [{{ $activeContracts }}, {{ $expiredContracts }}, {{ $terminatedContracts }}],
                backgroundColor: ['#10B981', '#6B7280', '#EF4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Monthly Contracts Chart
    const monthlyContractsCtx = document.getElementById('monthlyContractsChart').getContext('2d');
    new Chart(monthlyContractsCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($monthlyContracts as $data)
                '{{ $data['month'] }}',
                @endforeach
            ],
            datasets: [{
                label: '{{ __("admin.contracts") }}',
                data: [
                    @foreach($monthlyContracts as $data)
                    {{ $data['count'] }},
                    @endforeach
                ],
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Monthly Payments Chart
    const monthlyPaymentsCtx = document.getElementById('monthlyPaymentsChart').getContext('2d');
    new Chart(monthlyPaymentsCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($monthlyPayments as $data)
                '{{ $data['month'] }}',
                @endforeach
            ],
            datasets: [{
                label: '{{ __("admin.payments") }}',
                data: [
                    @foreach($monthlyPayments as $data)
                    {{ $data['count'] }},
                    @endforeach
                ],
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endsection
