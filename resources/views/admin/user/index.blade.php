@extends('layouts.app')

@section('title',  session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.users') : env('APP_NAME_EN') . ' - ' . __('admin.users'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">

<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{__('admin.users')}}</h1>
                <p class="text-gray-600 mt-2">{{__('admin.manage_users_and_their_details')}}</p>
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
                            {{__('admin.search_users')}}
                        </span>
                    </label>
                    <input type="text" name="name" value="{{ $request->name }}"
                            placeholder="{{__('admin.search_users')}}"
                            class="input input-bordered w-full {{ $request->filled('name') ? 'input-primary' : '' }}">
                </div>
                <div class="form-control w-full sm:w-48">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{__('admin.role')}}
                        </span>
                    </label>
                    <select name="role_id" class="select select-bordered w-full {{ $request->filled('role_id') ? 'select-primary' : '' }}">
                        <option value="">{{__('admin.all')}}</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $request->role_id == $role->id ? 'selected' : '' }}>
                                {{ session('locale') == 'ar' ? $role->name : $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-control w-full sm:w-48">
                    <label class="label">
                        <span class="label-text font-medium flex items-center gap-2">
                            {{ __('admin.verification') }}
                        </span>
                    </label>
                    <select name="verified" class="select select-bordered w-full {{ $request->filled('verified') ? 'select-primary' : '' }}">
                        <option value="">{{__('admin.all')}}</option>
                        <option value="phone" {{ $request->verified === 'phone' ? 'selected' : '' }}>{{ __('admin.phone') }}</option>
                        <option value="id" {{ $request->verified === 'id' ? 'selected' : '' }}>{{ __('admin.id_short') }}</option>
                        <option value="all" {{ $request->verified === 'all' ? 'selected' : '' }}>{{ __('admin.verified') }}</option>
                        <option value="unverified" {{ $request->verified === 'unverified' ? 'selected' : '' }}>{{ __('admin.unverified') }}</option>
                    </select>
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
                            @if($request->paginate && $request->paginate != 10)
                                <span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
                            @endif
                        </span>
                    </label>
                    <select name="paginate" class="select select-bordered w-full sm:w-auto {{ $request->paginate && $request->paginate != 10 ? 'select-primary' : '' }}">
                        <option value="10" {{ $request->paginate == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $request->paginate == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $request->paginate == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>

                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                    <button type="submit" class="button w-full sm:w-auto">{{__('admin.search')}}</button>
                    <a href="{{ route('admin.users.index') }}" class="button-outline w-full sm:w-auto text-center">{{__('admin.clear')}}</a>
                </div>
            </form>

            <!-- Active Filters Display -->
            @php
                $activeFilters = [];
                if ($request->filled('name')) {
                    $activeFilters[] = ['label' => __('admin.search') . ': "' . $request->name . '"', 'param' => 'name'];
                }
                if ($request->filled('role_id')) {
                    $role = $roles->firstWhere('id', (int) $request->role_id);
                    $roleName = $role ? (session('locale') == 'ar' ? $role->name : $role->name) : 'Unknown';
                    $activeFilters[] = ['label' => __('admin.role') . ': ' . $roleName, 'param' => 'role_id'];
                }
                if ($request->verified && $request->verified !== 'null') {
                    $labelMap = [
                        'phone' => __('admin.phone_number'),
                        'id' => __('admin.id'),
                        'unverified' => __('admin.inactive'),
                        'all' => __('admin.active'),
                    ];
                    $activeFilters[] = ['label' => __('admin.status') . ': ' . ($labelMap[$request->verified] ?? $request->verified), 'param' => 'verified'];
                }
                if ($request->sort && $request->sort !== 'desc') {
                    $activeFilters[] = ['label' => __('admin.sort') . ': ' . ($request->sort === 'asc' ? __('admin.oldest') : __('admin.newest')), 'param' => 'sort'];
                }
                if ($request->paginate && $request->paginate != 10) {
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
                            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline ms-2">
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
            <div class="stat-title text-xs sm:text-sm">{{__('admin.total_users')}}</div>
            <div class="stat-value text-primary text-lg sm:text-2xl">{{ $stats['total'] ?? 0 }}</div>
        </div>

        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-figure text-success">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="stat-title text-xs sm:text-sm">{{__('admin.phone_number')}} {{__('admin.verified') ?? 'Verified'}}</div>
            <div class="stat-value text-success text-lg sm:text-2xl">{{ $stats['verified_phone'] ?? 0 }}</div>
        </div>

        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-figure text-success">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="stat-title text-xs sm:text-sm">{{__('admin.id')}} {{__('admin.verified') ?? 'Verified'}}</div>
            <div class="stat-value text-success text-lg sm:text-2xl">{{ $stats['verified_id'] ?? 0 }}</div>
        </div>

        <div class="stat bg-white rounded-lg shadow-sm p-4">
            <div class="stat-figure text-info">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <div class="stat-title text-xs sm:text-sm">{{__('admin.this_page')}}</div>
            <div class="stat-value text-info text-lg sm:text-2xl">{{ $users->count() }}</div>
        </div>
    </div>

    <!-- Main Table - Desktop View -->
    <div class="card bg-white shadow-sm hidden lg:block">
        <div class="card-body p-0">
            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-start font-semibold text-gray-700">{{__('admin.id')}}</th>
                                <th class="text-start font-semibold text-gray-700">{{__('admin.name')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.phone_number')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.national_id')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.role')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.verification') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.created')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $user->id }}">
                                    <td class="font-mono text-sm text-gray-600">#{{ $user->id }}</td>
                                    <td>
                                        <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500 mt-1" dir="rtl">{{ $user->name_ar }}</div>
                                    </td>
                                    <td class="text-center text-sm text-gray-900">{{ $user->phone_number }}</td>
                                    <td class="text-center text-sm text-gray-900">{{ $user->national_id ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-outline">{{ $user->role->name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="flex items-center justify-center gap-1 flex-wrap">
                                            @php
                                             
                                                $hasId = !is_null($user->id_verified_at);
                                                $hasPhone = !is_null($user->phone_number_verified_at);
                                            @endphp
                                            @if(!$hasPhone && !$hasId)
                                                <div class="badge badge-warning">{{ __('admin.unverified') }}</div>
                                            @else
                                                @if($hasPhone)
                                                    <div class="badge badge-success">{{ __('admin.phone') }}</div>
                                                @endif
                                                @if($hasId)
                                                    <div class="badge badge-success">{{ __('admin.id_short') }}</div>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center text-sm text-gray-600">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td class="text-center">
                                        <div class="flex justify-center gap-2">
                                            <button class="button-outline button-sm" title="{{__('admin.view_details')}}" onclick="showViewModal({{ $user->id }})">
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
                    <h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_users_found')}}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{__('admin.get_started_by_creating_a_new_user')}}</p>
                </div>
            @endif
        </div>
    </div>


    <!-- Mobile Cards View -->
    <div class="lg:hidden">
        @if($users->count() > 0)
            <div class="space-y-4 px-2">
                @foreach($users as $user)
                    <div class="card bg-white shadow-sm" id="mobile-row-{{ $user->id }}">
                        <div class="card-body p-4 sm:p-6">
                            <!-- Header with ID and Status -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-sm text-gray-600">#{{ $user->id }}</span>
                                    
                                    @php
                                        $hasPhone = !is_null($user->phone_number_verified_at);
                                        $hasId = !is_null($user->id_verified_at);
                                    @endphp
                                    <div class="flex items-center gap-1">
                                        @if(!$hasPhone && !$hasId)
                                            <div class="badge badge-warning">{{ __('admin.unverified') }}</div>
                                        @else
                                            @if($hasPhone)
                                                <div class="badge badge-success">{{ __('admin.phone') }}</div>
                                            @endif
                                            @if($hasId)
                                                <div class="badge badge-success">{{ __('admin.id_short') }}</div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">{{ $user->created_at->format('M d, Y') }}</div>
                            </div>

                            <!-- Names -->
                            <div class="space-y-3 mb-4">
                                <!-- English Name -->
                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.name')}} ({{__('admin.english')}})</label>
                                    <div class="view-mode font-medium text-gray-900 mt-1" id="mobile-name-{{ $user->id }}">
                                        {{ $user->name }}
                                    </div>
                                </div>

                                <!-- Arabic Name -->
                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.name')}} ({{__('admin.arabic')}})</label>
                                    <div class="view-mode text-sm font-medium text-gray-900 mt-1" dir="rtl" id="mobile-name-ar-{{ $user->id }}">
                                        {{ $user->name_ar }}
                                    </div>
                                </div>

                                <!-- Contact / National ID -->
                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.phone_number')}}</label>
                                    <div class="view-mode mt-1">{{ $user->phone_number }}</div>
                                </div>
                                <div>
                                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.national_id')}}</label>
                                    <div class="view-mode mt-1">{{ $user->national_id ?? '-' }}</div>
                                </div>
                            </div>

                            <!-- Neighborhoods Count -->
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.role')}}</span>
                                <div class="badge badge-outline">{{ $user->role->name }}</div>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end gap-2 mt-4">
                                <!-- View Mode Actions -->
                                <div class="view-mode flex gap-2 flex-wrap">
                                    <button class="button-outline button-sm" title="{{__('admin.view_details')}}" onclick="showViewModal({{ $user->id }})">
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
                <h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_plots_found')}}</h3>
                <p class="mt-1 text-sm text-gray-500">{{__('admin.get_started_by_creating_a_new_plot')}}</p>
                <div class="mt-6">
                    <button onclick="showModal()" class="button mx-auto">
                        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        {{__('admin.add_plot')}}
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
        <div class="mt-8 mx-2 sm:mx-0">
            <div class="card bg-white shadow-sm">
                <div class="card-body p-4 sm:p-6">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <!-- Pagination Info -->
                        <div class="text-xs sm:text-sm text-gray-500 text-center sm:text-start">
                            {{__('admin.showing')}} {{ $users->firstItem() ?? 0 }} {{__('admin.to')}} {{ $users->lastItem() ?? 0 }}
                            {{__('admin.of')}} {{ $users->total() }} {{__('admin.results')}}
                        </div>

                        <!-- Custom Pagination Links -->
                        <div class="flex justify-center">
                            {{ $users->appends(request()->query())->links('vendor.pagination.custom') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
</div>

<!-- View User Modal -->
<div id="viewUserModal" class="modal">
    <div class="modal-box w-11/12 max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-gray-900">{{__('admin.view_details')}}</h3>
            <button onclick="closeViewModal()" class="button-outline button-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="space-y-6">
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.name') }}</span>
                </label>
                <div id="viewUserName" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.phone') }}</span>
                </label>
                <div id="viewUserPhone" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.national_id') }}</span>
                </label>
                <div id="viewUserNationalId" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.role') }}</span>
                </label>
                <div id="viewUserRole" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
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
function showViewModal(userId) {
    // Try desktop selectors first
    const nameEl = document.querySelector(`#row-${userId} td:first-child .font-medium`) || document.getElementById(`mobile-name-${userId}`);
    const phoneEl = document.querySelector(`#row-${userId} td:nth-child(2)`) || document.getElementById(`mobile-phone-${userId}`);
    const nationalIdEl = document.querySelector(`#row-${userId} td:nth-child(3)`) || document.getElementById(`mobile-national-id-${userId}`);
    const roleEl = document.querySelector(`#row-${userId} td:nth-child(4) .badge`) || document.getElementById(`mobile-role-${userId}`)?.querySelector('.badge');

    const name = nameEl ? nameEl.textContent.trim() : '';
    const phone = phoneEl ? phoneEl.textContent.trim() : '';
    const nationalId = nationalIdEl ? nationalIdEl.textContent.trim() : '';
    const role = roleEl ? roleEl.textContent.trim() : '';

    document.getElementById('viewUserName').textContent = name;
    document.getElementById('viewUserPhone').textContent = phone;
    document.getElementById('viewUserNationalId').textContent = nationalId;
    document.getElementById('viewUserRole').textContent = role;

    document.getElementById('viewUserModal').classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeViewModal() {
    document.getElementById('viewUserModal').classList.remove('modal-open');
    document.body.style.overflow = 'auto';
}

// Close view modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && document.getElementById('viewUserModal').classList.contains('modal-open')) {
        closeViewModal();
    }
});
</script>

@endsection
