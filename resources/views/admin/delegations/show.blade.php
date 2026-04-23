@extends('layouts.app')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - ' . __('admin.delegation_details') : env('APP_NAME_EN') . ' - ' . __('admin.delegation_details'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.delegations.index') }}" class="btn btn-outline btn-sm">
            &larr; {{ __('admin.delegations') }}
        </a>
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ __('admin.delegation_details') }} #{{ $delegation->id }}</h1>
        </div>
    </div>

    <!-- Status Badge -->
    <div class="mb-6">
        @php
            $statusColors = [
                'pending' => 'badge-warning',
                'active' => 'badge-success',
                'suspended' => 'badge-error',
                'terminating' => 'badge-warning',
                'terminated' => 'badge-neutral',
                'declined' => 'badge-neutral',
            ];
        @endphp
        <span class="badge badge-lg {{ $statusColors[$delegation->status] ?? 'badge-ghost' }}">
            {{ __('admin.' . $delegation->status) }}
        </span>
        @if($delegation->delegate_type == 'lawyer')
            <span class="badge badge-lg badge-primary ms-2">{{ __('admin.lawyer') }}</span>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Owner Information -->
        <div class="card bg-white shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg mb-4">{{ __('admin.owner_information') }}</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.name') }}</span>
                        <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->owner->name_ar ?? $delegation->owner->name) : ($delegation->owner->name ?? $delegation->owner->name_ar) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.phone_number') }}</span>
                        <span class="font-medium">{{ $delegation->owner->phone_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.national_id') }}</span>
                        <span class="font-medium">{{ $delegation->owner->national_id }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delegate Information -->
        <div class="card bg-white shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg mb-4">{{ __('admin.delegate_information') }}</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.name') }}</span>
                        <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->delegate->name_ar ?? $delegation->delegate->name) : ($delegation->delegate->name ?? $delegation->delegate->name_ar) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.phone_number') }}</span>
                        <span class="font-medium">{{ $delegation->delegate->phone_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.national_id') }}</span>
                        <span class="font-medium">{{ $delegation->delegate->national_id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.delegate_type') }}</span>
                        <span class="font-medium">{{ __('admin.' . $delegation->delegate_type) }}</span>
                    </div>
                    @if($delegation->bar_number)
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('admin.bar_number') }}</span>
                        <span class="font-medium">{{ $delegation->bar_number }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($delegation->terminated_at)
    <div class="card bg-red-50 border border-red-200 shadow-sm mb-6">
        <div class="card-body">
            <h2 class="card-title text-lg text-red-700 mb-4">{{ __('admin.termination_reason') }}</h2>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.terminated_at') }}</span>
                    <span class="font-medium">{{ $delegation->terminated_at->format('Y-m-d H:i') }}</span>
                </div>
                @if($delegation->terminatedByUser)
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.terminated_by') }}</span>
                    <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->terminatedByUser->name_ar ?? $delegation->terminatedByUser->name) : ($delegation->terminatedByUser->name ?? $delegation->terminatedByUser->name_ar) }}</span>
                </div>
                @endif
                @if($delegation->termination_reason)
                <div>
                    <span class="text-gray-600">{{ __('admin.reason') }}</span>
                    <p class="mt-1 font-medium">{{ $delegation->termination_reason }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Property (inline, one per delegation) -->
    <div class="card bg-white shadow-sm mb-6">
        <div class="card-body">
            <h2 class="card-title text-lg mb-4">{{ __('admin.property_details') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.governorate') }}</span>
                    <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->governorate->name_ar ?? $delegation->governorate->name) : ($delegation->governorate->name ?? $delegation->governorate->name_ar) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.district') }}</span>
                    <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->district->name_ar ?? $delegation->district->name) : ($delegation->district->name ?? $delegation->district->name_ar) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.village') }}</span>
                    <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->village->name_ar ?? $delegation->village->name) : ($delegation->village->name ?? $delegation->village->name_ar) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.plot') }}</span>
                    <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->plot->name_ar ?? $delegation->plot->name) : ($delegation->plot->name ?? $delegation->plot->name_ar) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.neighborhoods') }}</span>
                    <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->neighborhood->name_ar ?? $delegation->neighborhood->name) : ($delegation->neighborhood->name ?? $delegation->neighborhood->name_ar) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.exact_location') }}</span>
                    <span class="font-medium">{{ $delegation->exact_location }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.asset_number') }}</span>
                    <span class="font-medium">{{ $delegation->asset_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.asset_type') }}</span>
                    <span class="font-medium">{{ session('locale') == 'ar' ? ($delegation->assetType->name_ar ?? $delegation->assetType->name) : ($delegation->assetType->name ?? $delegation->assetType->name_ar) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Clauses -->
    @if($delegation->clauses->count() > 0)
    <div class="card bg-white shadow-sm mb-6">
        <div class="card-body">
            <h2 class="card-title text-lg mb-4">{{ __('admin.delegation_clauses') }} ({{ $delegation->clauses->count() }})</h2>
            <div class="space-y-3">
                @foreach($delegation->clauses->sortBy('sort_order') as $index => $clause)
                    <div class="flex gap-3 p-3 bg-gray-50 rounded-lg">
                        <span class="badge badge-sm badge-outline">{{ $index + 1 }}</span>
                        <p>{{ $clause->clause_text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Contracts -->
    <div class="card bg-white shadow-sm mb-6">
        <div class="card-body">
            <h2 class="card-title text-lg mb-4">{{ __('admin.delegation_contracts') }} ({{ $delegation->contracts->count() }})</h2>
            @if($delegation->contracts->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th>{{ __('admin.id') }}</th>
                                <th>{{ __('admin.tenant') }}</th>
                                <th>{{ __('admin.asset_number') }}</th>
                                <th>{{ __('admin.status') }}</th>
                                <th>{{ __('admin.start_date') }}</th>
                                <th>{{ __('admin.payment_amount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($delegation->contracts as $contract)
                                <tr>
                                    <td>#{{ $contract->id }}</td>
                                    <td>{{ session('locale') == 'ar' ? ($contract->tenant->name_ar ?? $contract->tenant->name) : ($contract->tenant->name ?? $contract->tenant->name_ar) }}</td>
                                    <td>{{ $contract->asset_number }}</td>
                                    <td>
                                        @php
                                            $contractStatusColors = [
                                                'pending' => 'badge-warning',
                                                'not_started' => 'badge-info',
                                                'active' => 'badge-success',
                                                'declined' => 'badge-error',
                                                'terminated' => 'badge-neutral',
                                                'completed' => 'badge-primary',
                                            ];
                                        @endphp
                                        <span class="badge {{ $contractStatusColors[$contract->status] ?? 'badge-ghost' }}">
                                            {{ __('admin.' . $contract->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $contract->start_date ? $contract->start_date->format('Y-m-d') : '-' }}</td>
                                    <td>{{ $contract->payment_amount }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No contracts yet</p>
            @endif
        </div>
    </div>

    @if($delegation->terminate)
    <div class="card bg-yellow-50 border border-yellow-200 shadow-sm mb-6">
        <div class="card-body">
            <h2 class="card-title text-lg text-yellow-800 mb-4">{{ __('admin.pending_termination') }}</h2>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.owner') }}</span>
                    <span class="font-medium">{{ $delegation->terminate->owner_terminated ? '✓' : '—' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('admin.delegate') }}</span>
                    <span class="font-medium">{{ $delegation->terminate->delegate_terminated ? '✓' : '—' }}</span>
                </div>
                @if($delegation->terminate->reason)
                <div>
                    <span class="text-gray-600">{{ __('admin.reason') }}</span>
                    <p class="mt-1 font-medium">{{ $delegation->terminate->reason }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

</div>

@endsection
