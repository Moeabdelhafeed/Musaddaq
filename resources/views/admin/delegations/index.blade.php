@extends('layouts.app')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - ' . __('admin.delegations') : env('APP_NAME_EN') . ' - ' . __('admin.delegations'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">

<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ __('admin.delegations') }}</h1>
                <p class="text-gray-600 mt-2">{{ __('admin.manage_delegations_and_their_details') }}</p>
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
                            {{ __('admin.search_delegations') }}
                        </span>
                    </label>
                    <input type="text" name="title" value="{{ $request->title }}"
                            placeholder="{{ __('admin.search_delegations') }}"
                            class="input input-bordered w-full {{ $request->filled('title') ? 'input-primary' : '' }}">
                </div>

                <div class="form-control w-full sm:w-48">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.status') }}</span></label>
                    <select name="status" class="select select-bordered w-full {{ $request->filled('status') ? 'select-primary' : '' }}">
                        <option value="">{{ __('admin.all') }}</option>
                        <option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>{{ __('admin.pending') }}</option>
                        <option value="active" {{ $request->status == 'active' ? 'selected' : '' }}>{{ __('admin.active') }}</option>
                        <option value="suspended" {{ $request->status == 'suspended' ? 'selected' : '' }}>{{ __('admin.suspended') }}</option>
                        <option value="terminating" {{ $request->status == 'terminating' ? 'selected' : '' }}>{{ __('admin.terminating') }}</option>
                        <option value="terminated" {{ $request->status == 'terminated' ? 'selected' : '' }}>{{ __('admin.terminated') }}</option>
                        <option value="declined" {{ $request->status == 'declined' ? 'selected' : '' }}>{{ __('admin.declined') }}</option>
                    </select>
                </div>

                <div class="form-control w-full sm:w-48">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.delegate_type') }}</span></label>
                    <select name="delegate_type" class="select select-bordered w-full {{ $request->filled('delegate_type') ? 'select-primary' : '' }}">
                        <option value="">{{ __('admin.all') }}</option>
                        <option value="lawyer" {{ $request->delegate_type == 'lawyer' ? 'selected' : '' }}>{{ __('admin.lawyer') }}</option>
                        <option value="individual" {{ $request->delegate_type == 'individual' ? 'selected' : '' }}>{{ __('admin.individual') }}</option>
                    </select>
                </div>

                <div class="form-control w-full sm:w-36">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.sort') }}</span></label>
                    <select name="sort" class="select select-bordered w-full">
                        <option value="desc" {{ $request->sort == 'desc' ? 'selected' : '' }}>{{ __('admin.newest') }}</option>
                        <option value="asc" {{ $request->sort == 'asc' ? 'selected' : '' }}>{{ __('admin.oldest') }}</option>
                    </select>
                </div>

                <div class="form-control w-full sm:w-28">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.per_page') }}</span></label>
                    <select name="paginate" class="select select-bordered w-full">
                        <option value="10" {{ $request->paginate == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $request->paginate == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $request->paginate == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="submit" class="btn bg-web-secondary text-white hover:bg-opacity-90 flex-1 sm:flex-none">
                        {{ __('admin.search') }}
                    </button>
                    <a href="{{ route('admin.delegations.index') }}" class="btn btn-outline flex-1 sm:flex-none">
                        {{ __('admin.clear') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-title text-xs">{{ __('admin.total_delegations') }}</div>
            <div class="stat-value text-lg">{{ $stats->count() }}</div>
        </div>
        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-title text-xs">{{ __('admin.pending') }}</div>
            <div class="stat-value text-lg text-yellow-600">{{ $stats->where('status', 'pending')->count() }}</div>
        </div>
        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-title text-xs">{{ __('admin.active') }}</div>
            <div class="stat-value text-lg text-green-600">{{ $stats->where('status', 'active')->count() }}</div>
        </div>
        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-title text-xs">{{ __('admin.suspended') }}</div>
            <div class="stat-value text-lg text-orange-600">{{ $stats->where('status', 'suspended')->count() }}</div>
        </div>
        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-title text-xs">{{ __('admin.terminated') }}</div>
            <div class="stat-value text-lg text-red-600">{{ $stats->where('status', 'terminated')->count() }}</div>
        </div>
    </div>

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

    <!-- Delegations List -->
    <div class="card bg-white shadow-sm mx-2 sm:mx-0">
        <div class="card-body p-0">
            @if($delegations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th>{{ __('admin.id') }}</th>
                                <th>{{ __('admin.owner') }}</th>
                                <th>{{ __('admin.delegate') }}</th>
                                <th>{{ __('admin.delegate_type') }}</th>
                                <th>{{ __('admin.bar_number') }}</th>
                                <th>{{ __('admin.asset_number') }}</th>
                                <th>{{ __('admin.status') }}</th>
                                <th>{{ __('admin.created') }}</th>
                                <th>{{ __('admin.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($delegations as $delegation)
                                <tr class="hover:bg-gray-50">
                                    <td class="font-medium">#{{ $delegation->id }}</td>
                                    <td>
                                        <div class="font-medium">{{ session('locale') == 'ar' ? ($delegation->owner->name_ar ?? $delegation->owner->name) : ($delegation->owner->name ?? $delegation->owner->name_ar) }}</div>
                                        <div class="text-sm text-gray-500">{{ $delegation->owner->phone_number }}</div>
                                    </td>
                                    <td>
                                        <div class="font-medium">{{ session('locale') == 'ar' ? ($delegation->delegate->name_ar ?? $delegation->delegate->name) : ($delegation->delegate->name ?? $delegation->delegate->name_ar) }}</div>
                                        <div class="text-sm text-gray-500">{{ $delegation->delegate->phone_number }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $delegation->delegate_type == 'lawyer' ? 'badge-primary' : 'badge-ghost' }}">
                                            {{ __('admin.' . $delegation->delegate_type) }}
                                        </span>
                                    </td>
                                    <td>{{ $delegation->bar_number ?? '-' }}</td>
                                    <td>{{ $delegation->asset_number }}</td>
                                    <td>
                                        <span class="badge {{ $statusColors[$delegation->status] ?? 'badge-ghost' }}">
                                            {{ __('admin.' . $delegation->status) }}
                                        </span>
                                    </td>
                                    <td class="text-sm">{{ $delegation->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('admin.delegations.show', $delegation->id) }}" class="btn btn-sm btn-outline">
                                            {{ __('admin.view_details') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4 border-t">
                    {{ $delegations->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('admin.no_delegations_found') }}</h3>
                </div>
            @endif
        </div>
    </div>
</div>

</div>

@endsection
