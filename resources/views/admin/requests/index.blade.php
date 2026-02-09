@extends('layouts.app')

@section('title',  session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.requests') : env('APP_NAME_EN') . ' - ' . __('admin.requests'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">

<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{__('admin.requests')}}</h1>
                <p class="text-gray-600 mt-2">{{__('admin.manage_requests_and_their_status')}}</p>
            </div>

        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="card bg-white shadow-sm mb-6 mx-2 sm:mx-0">
        <div class="card-body p-4 sm:p-6">
            <form method="GET" class="space-y-4 sm:space-y-0 sm:flex sm:flex-wrap sm:gap-4 sm:items-end">
                <div class="form-control flex-1">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{__('admin.billing_no')}}
                        </span>
                    </label>
                    <input type="text" name="billing_no" value="{{ $request->billing_no }}"
                            placeholder="{{__('admin.search_billing_no')}}"
                            class="input input-bordered w-full {{ $request->filled('billing_no') ? 'input-primary' : '' }}">
                </div>
                <div class="form-control flex-1">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{__('admin.service_type')}}
                        </span>
                    </label>
                    <select name="service_type" class="select select-bordered w-full {{ $request->filled('service_type') ? 'select-primary' : '' }}">
                        <option value="">{{__('admin.all_service_types')}}</option>
                        <option value="contract" {{ $request->service_type === 'contract' ? 'selected' : '' }}>{{ __('admin.contract') }}</option>
                        <option value="certificate" {{ $request->service_type === 'certificate' ? 'selected' : '' }}>{{ __('admin.certificate') }}</option>
                        <option value="payment" {{ $request->service_type === 'payment' ? 'selected' : '' }}>{{ __('admin.payment') }}</option>
                    </select>
                </div>
                <div class="form-control w-full sm:w-48">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{__('admin.status')}}
                        </span>
                    </label>
                    <select name="status" class="select select-bordered w-full {{ $request->filled('status') ? 'select-primary' : '' }}">
                        <option value="">{{__('admin.all')}}</option>
                        <option value="unpaid" {{ $request->status === 'unpaid' ? 'selected' : '' }}>{{ __('admin.unpaid') }}</option>
                        <option value="paid" {{ $request->status === 'paid' ? 'selected' : '' }}>{{ __('admin.paid') }}</option>
                        <option value="expired" {{ $request->status === 'expired' ? 'selected' : '' }}>{{ __('admin.expired') }}</option>
                    </select>
                </div>
                <div class="form-control flex-1">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{__('admin.user_name')}}
                        </span>
                    </label>
                    <input type="text" name="user_name" value="{{ $request->user_name }}"
                            placeholder="{{__('admin.search_user_name')}}"
                            class="input input-bordered w-full {{ $request->filled('user_name') ? 'input-primary' : '' }}">
                </div>
                <div class="form-control w-full sm:w-32">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{__('admin.sort')}}
                        </span>
                    </label>
                    <select name="sort" class="select select-bordered focus:outline-none w-full sm:w-auto {{ $request->sort && $request->sort !== 'desc' ? 'select-primary' : '' }}">
                        <option value="desc" {{ $request->sort === 'desc' ? 'selected' : '' }}>{{__('admin.newest')}}</option>
                        <option value="asc" {{ $request->sort === 'asc' ? 'selected' : '' }}>{{__('admin.oldest')}}</option>
                    </select>
                </div>

                <div class="form-control w-full sm:w-32">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{__('admin.per_page')}}
                            @if($request->paginate && $request->paginate != 15)
                                <span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
                            @endif
                        </span>
                    </label>
                    <select name="paginate" class="select select-bordered w-full sm:w-auto {{ $request->paginate && $request->paginate != 15 ? 'select-primary' : '' }}">
                        <option value="15" {{ $request->paginate == 15 ? 'selected' : '' }}>15</option>
                        <option value="25" {{ $request->paginate == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $request->paginate == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>

                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                    <button type="submit" class="button w-full sm:w-auto">{{__('admin.search')}}</button>
                    <a href="{{ route('admin.requests.index') }}" class="button-outline w-full sm:w-auto text-center">{{__('admin.clear')}}</a>
                </div>
            </form>

            <!-- Universal Search Bar -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <form method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="form-control flex-1">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                {{__('admin.search_everything')}}
                            </span>
                        </label>
                        <input type="text" name="search" value="{{ $request->search }}"
                                placeholder="{{__('admin.search_in_all_fields')}}"
                                class="input input-bordered w-full {{ $request->filled('search') ? 'input-primary' : '' }}">
                    </div>
                    <div class="flex gap-2">
                        @if($request->filled('search'))
                            <a href="{{ route('admin.requests.index') }}" class="button-outline">{{__('admin.clear_search')}}</a>
                        @endif
                        <button type="submit" class="button">
                            <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            {{__('admin.search')}}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Active Filters Display -->
            @php
                $activeFilters = [];
                if ($request->filled('search')) {
                    $activeFilters[] = ['label' => __('admin.search_everything') . ': "' . $request->search . '"', 'param' => 'search'];
                } elseif (!$request->filled('search')) {
                    if ($request->filled('billing_no')) {
                        $activeFilters[] = ['label' => __('admin.billing_no') . ': "' . $request->billing_no . '"', 'param' => 'billing_no'];
                    }
                    if ($request->filled('service_type')) {
                        $activeFilters[] = ['label' => __('admin.service_type') . ': "' . $request->service_type . '"', 'param' => 'service_type'];
                    }
                    if ($request->filled('status')) {
                        $activeFilters[] = ['label' => __('admin.status') . ': ' . $request->status, 'param' => 'status'];
                    }
                    if ($request->filled('user_name')) {
                        $activeFilters[] = ['label' => __('admin.user_name') . ': "' . $request->user_name . '"', 'param' => 'user_name'];
                    }
                }
                if ($request->sort && $request->sort !== 'desc') {
                    $activeFilters[] = ['label' => __('admin.sort') . ': ' . ($request->sort === 'asc' ? __('admin.oldest') : __('admin.newest')), 'param' => 'sort'];
                }
                if ($request->paginate && $request->paginate != 15) {
                    $activeFilters[] = ['label' => __('admin.per_page') . ': ' . $request->paginate, 'param' => 'paginate'];
                }
            @endphp

            @if(count($activeFilters) > 0)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-medium text-gray-600">{{__('admin.active_filters')}}:</span>
                        @foreach($activeFilters as $filter)
                            <div class="badge badge-primary gap-2">
                                {{ $filter['label'] }}
                                <a href="{{ request()->fullUrlWithQuery(array_merge(request()->query(), [$filter['param'] => null])) }}"
                                    class="text-primary-content hover:text-primary-content/80 ms-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                        @if(count($activeFilters) > 1)
                            <a href="{{ route('admin.requests.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline ms-2">
                                {{__('admin.clear_all')}}
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8 mx-2 sm:mx-0">
        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-figure text-primary">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div class="stat-title text-xs sm:text-sm">{{__('admin.total_requests')}}</div>
            <div class="stat-value text-primary text-lg sm:text-2xl">{{ $stats['total'] ?? 0 }}</div>
        </div>

        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-figure text-warning">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="stat-title text-xs sm:text-sm">{{__('admin.unpaid')}}</div>
            <div class="stat-value text-warning text-lg sm:text-2xl">{{ $stats['unpaid'] ?? 0 }}</div>
        </div>

        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-figure text-success">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="stat-title text-xs sm:text-sm">{{__('admin.paid')}}</div>
            <div class="stat-value text-success text-lg sm:text-2xl">{{ $stats['paid'] ?? 0 }}</div>
        </div>

        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-figure text-error">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="stat-title text-xs sm:text-sm">{{__('admin.expired')}}</div>
            <div class="stat-value text-error text-lg sm:text-2xl">{{ $stats['expired'] ?? 0 }}</div>
        </div>

    </div>

    <!-- Main Table - Desktop View -->
    <div class="card bg-white shadow-sm hidden lg:block">
        <div class="card-body p-0">
            @if($requests->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-start font-semibold text-gray-700">{{__('admin.id')}}</th>
                                <th class="text-start font-semibold text-gray-700">{{__('admin.user')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.billing_no')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.bill_no')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.service_type')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.amount')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.status') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.joebpps_trx')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.bank_trx_id')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.issue_date')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.due_date')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.expiry_date')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.paid_at')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $requestItem)
                                <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $requestItem->id }}">
                                    <td class="font-mono text-sm text-gray-600">#{{ $requestItem->id }}</td>
                                    <td>
                                        <div class="font-medium text-gray-900">{{ $requestItem->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $requestItem->user->phone_number }}</div>
                                    </td>
                                    <td class="text-center text-sm text-gray-900">{{ $requestItem->billing_no }}</td>
                                    <td class="text-center text-sm text-gray-900">{{ $requestItem->bill_no ?? '-' }}</td>
                                    <td class="text-center text-sm text-gray-900">{{ $requestItem->service_type }}</td>
                                    <td class="text-center text-sm text-gray-900">{{ number_format($requestItem->amount, 3) }}</td>
                                    <td class="text-center">
                                        @if($requestItem->status === 'paid')
                                            <div class="badge badge-success">{{ __('admin.paid') }}</div>
                                        @elseif($requestItem->status === 'unpaid')
                                            <div class="badge badge-warning">{{ __('admin.unpaid') }}</div>
                                        @elseif($requestItem->status === 'expired')
                                            <div class="badge badge-error">{{ __('admin.expired') }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center text-sm text-gray-900">{{ $requestItem->joebpps_trx ?? '-' }}</td>
                                    <td class="text-center text-sm text-gray-900">{{ $requestItem->bank_trx_id ?? '-' }}</td>
                                    <td class="text-center text-sm text-gray-600">{{ $requestItem->issue_date->format('M d, Y') }}</td>
                                    <td class="text-center text-sm text-gray-600">{{ $requestItem->due_date->format('M d, Y') }}</td>
                                    <td class="text-center text-sm text-gray-600">{{ $requestItem->expiry_date ? $requestItem->expiry_date->format('M d, Y') : __('admin.open_time') }}</td>
                                    <td class="text-center text-sm text-gray-600">{{ $requestItem->paid_at ? $requestItem->paid_at->format('M d, Y') : '-' }}</td>
                                    <td class="text-center">
                                        <div class="flex justify-center gap-2">
                                            <button class="button-outline button-sm" title="{{__('admin.view_details')}}" onclick="showViewModal({{ $requestItem->id }}, '{{ ($requestItem->service_type === 'certificate' && $requestItem->certificate ? $requestItem->certificate->file : ($requestItem->service_type === 'contract' && $requestItem->contractCertificate ? $requestItem->contractCertificate->file : '')) ?? '' }}')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_requests_found')}}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{__('admin.requests_will_appear_here_when_users_create_them')}}</p>
                </div>
            @endif
        </div>
    </div>


    <!-- Mobile Cards View -->
    <div class="lg:hidden">
        @if($requests->count() > 0)
            <div class="space-y-4 px-2">
                @foreach($requests as $requestItem)
                    <div class="card bg-white shadow-sm" id="mobile-row-{{ $requestItem->id }}">
                        <div class="card-body p-4 sm:p-6">
                            <!-- Header with ID and Status -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-sm text-gray-600">#{{ $requestItem->id }}</span>

                                    @if($requestItem->status === 'paid')
                                        <div class="badge badge-success">{{ __('admin.paid') }}</div>
                                    @elseif($requestItem->status === 'unpaid')
                                        <div class="badge badge-warning">{{ __('admin.unpaid') }}</div>
                                    @elseif($requestItem->status === 'expired')
                                        <div class="badge badge-error">{{ __('admin.expired') }}</div>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500">{{ $requestItem->created_at->format('M d, Y') }}</div>
                            </div>

                            <!-- User Info -->
                            <div class="space-y-3 mb-4">
                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.user')}}</label>
                                    <div class="view-mode font-medium text-gray-900 mt-1">
                                        {{ $requestItem->user->name }}
                                    </div>
                                    <div class="view-mode text-sm text-gray-500 mt-1">
                                        {{ $requestItem->user->phone_number }}
                                    </div>
                                </div>

                                <!-- Billing Details -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.billing_no')}}</label>
                                        <div class="view-mode mt-1">{{ $requestItem->billing_no }}</div>
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.bill_no')}}</label>
                                        <div class="view-mode mt-1">{{ $requestItem->bill_no ?? '-' }}</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.service_type')}}</label>
                                        <div class="view-mode mt-1">{{ $requestItem->service_type }}</div>
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.amount')}}</label>
                                        <div class="view-mode mt-1">{{ number_format($requestItem->amount, 3) }}</div>
                                    </div>
                                </div>

                                <!-- Transaction Details -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.joebpps_trx')}}</label>
                                        <div class="view-mode mt-1">{{ $requestItem->joebpps_trx ?? '-' }}</div>
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.bank_trx_id')}}</label>
                                        <div class="view-mode mt-1">{{ $requestItem->bank_trx_id ?? '-' }}</div>
                                    </div>
                                </div>

                                <!-- Dates -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.issue_date')}}</label>
                                        <div class="view-mode mt-1">{{ $requestItem->issue_date->format('M d, Y') }}</div>
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.due_date')}}</label>
                                        <div class="view-mode mt-1">{{ $requestItem->due_date->format('M d, Y') }}</div>
                                    </div>
                                </div>

                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.expiry_date')}}</label>
                                    <div class="view-mode mt-1">{{ $requestItem->expiry_date ? $requestItem->expiry_date->format('M d, Y') : __('admin.open_time') }}</div>
                                </div>

                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.paid_at')}}</label>
                                    <div class="view-mode mt-1">{{ $requestItem->paid_at ? $requestItem->paid_at->format('M d, Y') : '-' }}</div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end gap-2 mt-4">
                                <div class="view-mode flex gap-2 flex-wrap">
                                    <button class="button-outline button-sm" title="{{__('admin.view_details')}}" onclick="showViewModal({{ $requestItem->id }}, '{{ ($requestItem->service_type === 'certificate' && $requestItem->certificate ? $requestItem->certificate->file : ($requestItem->service_type === 'contract' && $requestItem->contractCertificate ? $requestItem->contractCertificate->file : '')) ?? '' }}')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_requests_found')}}</h3>
                <p class="mt-1 text-sm text-gray-500">{{__('admin.requests_will_appear_here_when_users_create_them')}}</p>
            </div>
        @endif
    </div>

    <!-- Pagination -->
    @if($requests->hasPages())
        <div class="mt-8 mx-2 sm:mx-0">
            <div class="card bg-white shadow-sm">
                <div class="card-body p-4 sm:p-6">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <!-- Pagination Info -->
                        <div class="text-xs sm:text-sm text-gray-500 text-center sm:text-start">
                            {{__('admin.showing')}} {{ $requests->firstItem() ?? 0 }} {{__('admin.to')}} {{ $requests->lastItem() ?? 0 }}
                            {{__('admin.of')}} {{ $requests->total() }} {{__('admin.results')}}
                        </div>

                        <!-- Custom Pagination Links -->
                        <div class="flex justify-center">
                            {{ $requests->appends(request()->query())->links('vendor.pagination.custom') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
</div>

<!-- View Request Modal -->
<div id="viewRequestModal" class="modal">
    <div class="modal-box w-11/12 max-h-[90svh] max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-gray-900">{{__('admin.view_request_details')}}</h3>
            <button onclick="closeViewModal()" class="button-outline button-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="space-y-6">
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.id') }}</span>
                </label>
                <div id="viewRequestId" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.user') }}</span>
                </label>
                <div id="viewRequestUser" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.billing_no') }}</span>
                </label>
                <div id="viewRequestBillingNo" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.bill_no') }}</span>
                </label>
                <div id="viewRequestBillNo" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.service_type') }}</span>
                </label>
                <div id="viewRequestServiceType" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.amount') }}</span>
                </label>
                <div id="viewRequestAmount" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.joebpps_trx') }}</span>
                </label>
                <div id="viewRequestJoebppsTrx" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.bank_trx_id') }}</span>
                </label>
                <div id="viewRequestBankTrxId" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.status') }}</span>
                </label>
                <div id="viewRequestStatus" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.issue_date') }}</span>
                </label>
                <div id="viewRequestIssueDate" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.due_date') }}</span>
                </label>
                <div id="viewRequestDueDate" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.expiry_date') }}</span>
                </label>
                <div id="viewRequestExpiryDate" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.paid_at') }}</span>
                </label>
                <div id="viewRequestPaidAt" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control" id="serviceContentContainer">
                <label class="label">
                    <span class="label-text font-medium" id="serviceContentLabel">{{ __('admin.certificate') }}</span>
                </label>
                <div id="viewRequestServiceContent" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900">
                    <!-- Certificate download button will be inserted here by JavaScript -->
                </div>
            </div>
        </div>

        <div class="modal-action">
            <button type="button" onclick="closeViewModal()" class="button">{{ __('admin.close') ?? 'Close' }}</button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeViewModal()"></div>
</div>

<script>
// View modal functionality
function showViewModal(requestId, certificateUrl = '') {
    // Find the request row
    const row = document.getElementById(`row-${requestId}`) || document.getElementById(`mobile-row-${requestId}`);
    if (!row) return;

    // Extract data from the row - desktop table
    let id = row.querySelector('.font-mono')?.textContent?.trim() || '';
    let userName = row.querySelector('td:nth-child(2) .font-medium')?.textContent?.trim() || '';
    let userPhone = row.querySelector('td:nth-child(2) .text-gray-500')?.textContent?.trim() || '';
    let billingNo = row.querySelector('td:nth-child(3)')?.textContent?.trim() || '';
    let billNo = row.querySelector('td:nth-child(4)')?.textContent?.trim() || '';
    let serviceType = row.querySelector('td:nth-child(5)')?.textContent?.trim() || '';
    let amount = row.querySelector('td:nth-child(6)')?.textContent?.trim() || '';
    let statusBadge = row.querySelector('.badge')?.textContent?.trim() || '';
    let joebppsTrx = row.querySelector('td:nth-child(8)')?.textContent?.trim() || '';
    let bankTrxId = row.querySelector('td:nth-child(9)')?.textContent?.trim() || '';
    let issueDate = row.querySelector('td:nth-child(10)')?.textContent?.trim() || '';
    let dueDate = row.querySelector('td:nth-child(11)')?.textContent?.trim() || '';
    let expiryDate = row.querySelector('td:nth-child(12)')?.textContent?.trim() || '';
    let paidAt = row.querySelector('td:nth-child(13)')?.textContent?.trim() || '';
    // Generate service content based on service type
    let serviceContent = '';
    let serviceContentLabel = '';

    console.log('Service type:', serviceType, 'Certificate URL:', certificateUrl);

    if (serviceType === 'certificate') {
        if (certificateUrl) {
            serviceContent = `<a href="${certificateUrl}" target="_blank" class="button w-max"
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ __('admin.download_certificate') }}
            </a>`;
        } else {
            serviceContent = '-';
        }
        serviceContentLabel = '{{ __("admin.certificate") }}';
    } else if (serviceType === 'contract') {
        console.log('Processing contract certificate');
        if (certificateUrl) {
            console.log('Contract certificate URL found:', certificateUrl);
            serviceContent = `<a href="${certificateUrl}" target="_blank" class="button w-max"
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ __('admin.download_certificate') }}
            </a>`;
        } else {
            console.log('No contract certificate URL found');
            serviceContent = '-';
        }
        serviceContentLabel = '{{ __("admin.contract_certificate") }}';
    } else if (serviceType === 'payment') {
        serviceContent = '{{ __("admin.payment_request") }}';
        serviceContentLabel = '{{ __("admin.payment") }}';
    } else if (serviceType === 'contract') {
        serviceContent = '{{ __("admin.contract_request") }}';
        serviceContentLabel = '{{ __("admin.contract") }}';
    } else {
        serviceContent = '-';
        serviceContentLabel = '{{ __("admin.service_content") }}';
    }

    // If desktop data is not found, try mobile card
    if (!billingNo) {
        const mobileUser = row.querySelector('.view-mode.font-medium')?.textContent?.trim() || '';
        const mobilePhone = row.querySelector('.text-gray-500')?.textContent?.trim() || '';
        const mobileBillingNo = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Billing No'))?.textContent?.trim() || '';
        const mobileBillNo = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Bill No'))?.textContent?.trim() || '';
        const mobileServiceTypeElement = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Service Type'));
        const mobileServiceType = mobileServiceTypeElement?.textContent?.trim() || '';
        const mobileAmount = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Amount'))?.textContent?.trim() || '';
        const mobileJoebppsTrx = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Joebpps'))?.textContent?.trim() || '';
        const mobileBankTrxId = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Bank Trx'))?.textContent?.trim() || '';
        const mobileIssueDate = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Issue Date'))?.textContent?.trim() || '';
        const mobileDueDate = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Due Date'))?.textContent?.trim() || '';
        const mobileExpiryDate = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Expiry Date'))?.textContent?.trim() || '';
        const mobilePaidAt = Array.from(row.querySelectorAll('.view-mode')).find(el => el.previousElementSibling?.textContent?.includes('Paid At'))?.textContent?.trim() || '';

        userName = mobileUser;
        userPhone = mobilePhone;
        billingNo = mobileBillingNo;
        billNo = mobileBillNo;
        serviceType = mobileServiceType;
        amount = mobileAmount;
        joebppsTrx = mobileJoebppsTrx;
        bankTrxId = mobileBankTrxId;
        issueDate = mobileIssueDate;
        dueDate = mobileDueDate;
        expiryDate = mobileExpiryDate;
        paidAt = mobilePaidAt;

        // Update service content for mobile if certificate exists
        if ((serviceType === 'certificate' || serviceType === 'contract') && certificateUrl) {
            serviceContent = `<a href="${certificateUrl}" target="_blank" class="button"
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ __('admin.download_certificate') }}
            </a>`;
        }
    }

    document.getElementById('viewRequestId').textContent = id;
    document.getElementById('viewRequestUser').textContent = `${userName} (${userPhone})`;
    document.getElementById('viewRequestBillingNo').textContent = billingNo;
    document.getElementById('viewRequestBillNo').textContent = billNo;
    document.getElementById('viewRequestServiceType').textContent = serviceType;
    document.getElementById('viewRequestAmount').textContent = amount;
    document.getElementById('viewRequestStatus').textContent = statusBadge;
    document.getElementById('viewRequestJoebppsTrx').textContent = joebppsTrx;
    document.getElementById('viewRequestBankTrxId').textContent = bankTrxId;
    document.getElementById('viewRequestIssueDate').textContent = issueDate;
    document.getElementById('viewRequestDueDate').textContent = dueDate;
    document.getElementById('viewRequestExpiryDate').textContent = expiryDate;
    document.getElementById('viewRequestPaidAt').textContent = paidAt || '-';

    // Update service content based on service type
    document.getElementById('serviceContentLabel').textContent = serviceContentLabel;
    document.getElementById('viewRequestServiceContent').innerHTML = serviceContent;

    document.getElementById('viewRequestModal').classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeViewModal() {
    document.getElementById('viewRequestModal').classList.remove('modal-open');
    document.body.style.overflow = 'auto';
}

// Close view modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && document.getElementById('viewRequestModal').classList.contains('modal-open')) {
        closeViewModal();
    }
});
</script>

@endsection