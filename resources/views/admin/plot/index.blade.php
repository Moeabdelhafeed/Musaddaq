@extends('layouts.app')

@section('title',  session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.plots') : env('APP_NAME_EN') . ' - ' . __('admin.plots'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">
    <!-- Success Message -->

        @if(session('success'))
        <div class="alert z-50 alert-success fixed top-5 end-5 w-max mb-6">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if($errors->any())
        @foreach($errors->all() as $error)
        <div class="alert z-50 alert-error fixed top-5 end-5 w-max mb-6">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>

                <span>{{ $error }}</span>
            </div>
            @endforeach
        @endif
    <!-- Error Messages -->

    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{__('admin.plots')}}</h1>
                    <p class="text-gray-600 mt-2">{{__('admin.manage_plots_and_their_village_associations')}}</p>
                </div>
                <button onclick="showModal()" class="button w-full sm:w-auto">
                    <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    {{__('admin.add_plot')}}
                </button>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="card bg-white shadow-sm mb-6 mx-2 sm:mx-0">
            <div class="card-body p-4 sm:p-6">
                <form method="GET" class="space-y-4 sm:space-y-0 sm:flex sm:flex-wrap sm:gap-4 sm:items-end">
                    <div class="form-control flex-1">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{__('admin.search_by_name')}}
                                @if($request->filled('title'))
                                    <span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
                                @endif
                            </span>
                        </label>
                        <input type="text" name="title" value="{{ $request->title }}"
                               placeholder="{{__('admin.search_plots')}}"
                               class="input input-bordered w-full {{ $request->filled('title') ? 'input-primary' : '' }}">
                    </div>

                    <div class="form-control w-full sm:w-48">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{__('admin.status')}}
                                @if($request->status && $request->status !== 'null')
                                    <span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
                                @endif
                            </span>
                        </label>
                        <select name="status" class="select select-bordered w-full {{ $request->status && $request->status !== 'null' ? 'select-primary' : '' }}">
                            <option value="null" {{ $request->status === 'null' || $request->status === null ? 'selected' : '' }}>{{__('admin.all')}}</option>
                            <option value="active" {{ $request->status === 'active' ? 'selected' : '' }}>{{__('admin.active')}}</option>
                            <option value="inactive" {{ $request->status === 'inactive' ? 'selected' : '' }}>{{__('admin.inactive')}}</option>
                        </select>
                    </div>

                    <div class="form-control w-full sm:w-48">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{__('admin.village')}}
                                @if($request->filled('village_id'))
                                    <span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
                                @endif
                            </span>
                        </label>
                        <select name="village_id" class="select select-bordered w-full {{ $request->filled('village_id') ? 'select-primary' : '' }}">
                            <option value="">{{__('admin.all_villages')}}</option>
                            @foreach($villages as $village)
                                <option value="{{ $village->id }}" {{ $request->village_id == $village->id ? 'selected' : '' }}>
                                    {{ session('locale') == 'ar' ? $village->name_ar : $village->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="form-control w-full sm:w-32">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{__('admin.sort')}}
                                @if($request->sort && $request->sort !== 'desc')
                                    <span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
                                @endif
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
                        <a href="{{ route('admin.plots.index') }}" class="button-outline w-full sm:w-auto text-center">{{__('admin.clear')}}</a>
                    </div>
                </form>

                <!-- Active Filters Display -->
                @php
                    $activeFilters = [];
                    if ($request->filled('title')) {
                        $activeFilters[] = ['label' => __('admin.search') . ': "' . $request->title . '"', 'param' => 'title'];
                    }
                    if ($request->status && $request->status !== 'null') {
                        $activeFilters[] = ['label' => __('admin.status') . ': ' . ($request->status === 'active' ? __('admin.active') : __('admin.inactive')), 'param' => 'status'];
                    }
                    if ($request->filled('village_id')) {
                        $village = $villages->find($request->village_id);
                        $villageName = $village ? (session('locale') == 'ar' ? $village->name_ar : $village->name) : 'Unknown';
                        $activeFilters[] = ['label' => __('admin.village') . ': ' . $villageName, 'param' => 'village_id'];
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
                                <a href="{{ route('admin.plots.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline ms-2">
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
                <div class="stat-title text-xs sm:text-sm">{{__('admin.total_plots')}}</div>
                <div class="stat-value text-primary text-lg sm:text-2xl">{{ $stats->count() }}</div>
            </div>

            <div class="stat bg-white rounded-lg shadow-sm p-4">
                <div class="stat-figure text-success">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="stat-title text-xs sm:text-sm">{{__('admin.active')}}</div>
                <div class="stat-value text-success text-lg sm:text-2xl">{{ $stats->where('status', 1)->count() }}</div>
            </div>

            <div class="stat bg-white rounded-lg shadow-sm p-4">
                <div class="stat-figure text-warning">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="stat-title text-xs sm:text-sm">{{__('admin.inactive')}}</div>
                <div class="stat-value text-warning text-lg sm:text-2xl">{{ $stats->where('status', 0)->count() }}</div>
            </div>

            <div class="stat bg-white rounded-lg shadow-sm p-4">
                <div class="stat-figure text-info">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div class="stat-title text-xs sm:text-sm">{{__('admin.this_page')}}</div>
                <div class="stat-value text-info text-lg sm:text-2xl">{{ $plots->count() }}</div>
            </div>
        </div>

        <!-- Main Table - Desktop View -->
        <div class="card bg-white shadow-sm hidden lg:block">
            <div class="card-body p-0">
                @if($plots->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="text-start font-semibold text-gray-700">{{__('admin.id')}}</th>
                                    <th class="text-start font-semibold text-gray-700">{{__('admin.name')}}</th>
                                    <th class="text-center font-semibold text-gray-700">{{__('admin.village')}}</th>
                                    <th class="text-center font-semibold text-gray-700">{{__('admin.status')}}</th>
                                    <th class="text-center font-semibold text-gray-700">{{__('admin.neighborhoods')}}</th>
                                    <th class="text-center font-semibold text-gray-700">{{__('admin.created')}}</th>
                                    <th class="text-center font-semibold text-gray-700">{{__('admin.actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($plots as $plot)
                                    <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $plot->id }}">
                                        <td class="font-mono text-sm text-gray-600">#{{ $plot->id }}</td>
                                        
                                        <!-- Name -->
                                        <td>
                                            <div class="view-mode">
                                                <div class="font-medium text-gray-900" id="name-{{ $plot->id }}">
                                                    {{ $plot->name }}
                                                </div>
                                                <div class="text-sm text-gray-500 mt-1" dir="rtl" id="name-ar-{{ $plot->id }}">
                                                    {{ $plot->name_ar }}
                                                </div>
                                            </div>
                                            <div class="edit-mode hidden space-y-2">
                                                <input type="text" 
                                                       id="edit-name-{{ $plot->id }}" 
                                                       value="{{ $plot->name }}"
                                                       placeholder="English name"
                                                       class="input input-bordered input-sm w-full">
                                                <input type="text" 
                                                       id="edit-name-ar-{{ $plot->id }}" 
                                                       value="{{ $plot->name_ar }}"
                                                       placeholder="Arabic name"
                                                       dir="rtl"
                                                       class="input input-bordered input-sm w-full">
                                            </div>
                                        </td>

                                        <!-- Village -->
                                        <td class="text-center">
                                            <div class="view-mode" id="village-{{ $plot->id }}">
                                                @if($plot->village)
                                                    <a href="{{ route('admin.villages.index', ['title' => session('locale') == 'ar' ? $plot->village->name_ar : $plot->village->name]) }}" class="badge badge-outline">{{ session('locale') == 'ar' ? $plot->village->name_ar : $plot->village->name }}</a>
                                                @else
                                                    <div class="badge badge-warning gap-2">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        {{__('admin.no_village')}}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="edit-mode hidden">
                                                <select id="edit-village-{{ $plot->id }}" class="select select-bordered select-sm">
                                                    <option value="">{{__('admin.select_village')}}</option>
                                                    @foreach($villages as $village)
                                                        <option value="{{ $village->id }}" {{ $plot->village_id == $village->id ? 'selected' : '' }}>
                                                            {{ session('locale') == 'ar' ? $village->name_ar : $village->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td class="text-center">
                                            <div class="view-mode" id="status-{{ $plot->id }}">
                                                @if($plot->status)
                                                    <div class="badge badge-success gap-2">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        {{__('admin.active')}}
                                                    </div>
                                                @else
                                                    <div class="badge badge-error gap-2">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        {{__('admin.inactive')}}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="edit-mode hidden">
                                                <select id="edit-status-{{ $plot->id }}" class="select select-bordered select-sm">
                                                    <option value="1" {{ $plot->status ? 'selected' : '' }}>{{__('admin.active')}}</option>
                                                    <option value="0" {{ !$plot->status ? 'selected' : '' }}>{{__('admin.inactive')}}</option>
                                                </select>
                                            </div>
                                        </td>

                                        <!-- Neighborhoods Count -->
                                        <td class="text-center">
                                            <div class="badge badge-outline">{{ $plot->neighborhoods()->count() }}</div>
                                        </td>

                                        <!-- Created Date -->
                                        <td class="text-center text-sm text-gray-600">
                                            {{ $plot->created_at->format('M d, Y') }}
                                        </td>

                                        <!-- Actions -->
                                        <td class="text-center">
                                            <div class="flex justify-center flex-nowrap whitespace-nowrap gap-2">
                                                <!-- View Mode Actions -->
                                                <div class="view-mode">
                                                    <button class="button-outline button-sm" title="{{__('admin.view_details')}}" onclick="showViewModal({{ $plot->id }})">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        </svg>
                                                    </button>
                                                    <button class="button-outline button-sm" 
                                                            title="{{__('admin.edit')}}" 
                                                            onclick="toggleEditMode({{ $plot->id }})">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </button>
                                                    <button onclick="showDeleteModal({{ $plot->id }}, '{{ $plot->name }}', {{ $plot->neighborhoods()->count() }})" class="button-outline button-sm text-error hover:bg-error hover:text-white" title="{{__('admin.delete')}}">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                                
                                                <!-- Edit Mode Actions -->
                                                <div class="edit-mode hidden">
                                                    <div class="flex gap-2">
                                                        
                                                        <button class="button button-sm" 
                                                                title="Save" 
                                                                onclick="saveChanges({{ $plot->id }})">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                        </button>
                                                        <button class="button-outline button-sm" 
                                                                title="Cancel" 
                                                                onclick="cancelEdit({{ $plot->id }})">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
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
        </div>


        <!-- Mobile Cards View -->
        <div class="lg:hidden">
            @if($plots->count() > 0)
                <div class="space-y-4 px-2">
                    @foreach($plots as $plot)
                        <div class="card bg-white shadow-sm" id="mobile-row-{{ $plot->id }}">
                            <div class="card-body p-4 sm:p-6">
                                <!-- Header with ID and Status -->
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-sm text-gray-600">#{{ $plot->id }}</span>
                                        <div class="view-mode" id="mobile-status-{{ $plot->id }}">
                                            @if($plot->status)
                                                <div class="badge badge-success gap-2">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    {{__('admin.active')}}
                                                </div>
                                            @else
                                                <div class="badge badge-error gap-2">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    {{__('admin.inactive')}}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="edit-mode hidden">
                                            <select id="mobile-edit-status-{{ $plot->id }}" class="select select-bordered select-sm">
                                                <option value="1" {{ $plot->status ? 'selected' : '' }}>{{__('admin.active')}}</option>
                                                <option value="0" {{ !$plot->status ? 'selected' : '' }}>{{__('admin.inactive')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="text-xs text-gray-500">{{ $plot->created_at->format('M d, Y') }}</div>
                                </div>

                                <!-- Names -->
                                <div class="space-y-3 mb-4">
                                    <!-- English Name -->
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.name')}} ({{__('admin.english')}})</label>
                                        <div class="view-mode font-medium text-gray-900 mt-1" id="mobile-name-{{ $plot->id }}">
                                            {{ $plot->name }}
                                        </div>
                                        <div class="edit-mode hidden">
                                            <input type="text"
                                                   id="mobile-edit-name-{{ $plot->id }}"
                                                   value="{{ $plot->name }}"
                                                   placeholder="{{__('admin.english_name')}}"
                                                   class="input input-bordered input-sm w-full mt-1">
                                        </div>
                                    </div>

                                    <!-- Arabic Name -->
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.name')}} ({{__('admin.arabic')}})</label>
                                        <div class="view-mode text-sm font-medium text-gray-900 mt-1" dir="rtl" id="mobile-name-ar-{{ $plot->id }}">
                                            {{ $plot->name_ar }}
                                        </div>
                                        <div class="edit-mode hidden">
                                            <input type="text"
                                                   id="mobile-edit-name-ar-{{ $plot->id }}"
                                                   value="{{ $plot->name_ar }}"
                                                   placeholder="{{__('admin.arabic_name')}}"
                                                   class="input input-bordered input-sm w-full mt-1"
                                                   dir="rtl">
                                        </div>
                                    </div>

                                    <!-- Village -->
                                    <div>
                                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.village')}}</label>
                                        <div class="view-mode mt-1" id="mobile-village-{{ $plot->id }}">
                                            @if($plot->village)
                                                <a href="{{ route('admin.villages.index', ['title' => session('locale') == 'ar' ? $plot->village->name_ar : $plot->village->name]) }}" class="badge badge-outline">{{ session('locale') == 'ar' ? $plot->village->name_ar : $plot->village->name }}</a>
                                            @else
                                                <div class="badge badge-warning gap-2">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    {{__('admin.no_village')}}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="edit-mode hidden">
                                            <select id="mobile-edit-village-{{ $plot->id }}" class="select select-bordered select-sm w-full mt-1">
                                                <option value="">{{__('admin.select_village')}}</option>
                                                @foreach($villages as $village)
                                                    <option value="{{ $village->id }}" {{ $plot->village_id == $village->id ? 'selected' : '' }}>
                                                        {{ session('locale') == 'ar' ? $village->name_ar : $village->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Neighborhoods Count -->
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{__('admin.neighborhoods')}}</span>
                                    <div class="badge badge-outline">{{ $plot->neighborhoods()->count() }}</div>
                                </div>

                                <!-- Actions -->
                                <div class="flex justify-end gap-2 mt-4">
                                    <!-- View Mode Actions -->
                                    <div class="view-mode flex gap-2 flex-wrap">
                                        <button class="button-outline button-sm" title="{{__('admin.view_details')}}" onclick="showViewModal({{ $plot->id }})">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                        <button class="button-outline button-sm"
                                                title="{{__('admin.edit')}}"
                                                onclick="toggleMobileEditMode({{ $plot->id }})">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button onclick="showDeleteModal({{ $plot->id }}, '{{ $plot->name }}', {{ $plot->neighborhoods()->count() }})" class="button-outline button-sm text-error hover:bg-error hover:text-white" title="{{__('admin.delete')}}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Edit Mode Actions -->
                                    <div class="edit-mode hidden">
                                        <div class="flex gap-2 flex-wrap">
                                            <button class="button button-sm"
                                                    title="{{__('admin.save')}}"
                                                    onclick="saveMobileChanges({{ $plot->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                            <button class="button-outline button-sm"
                                                    title="{{__('admin.cancel')}}"
                                                    onclick="cancelMobileEdit({{ $plot->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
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
        @if($plots->hasPages())
            <div class="mt-8 mx-2 sm:mx-0">
                <div class="card bg-white shadow-sm">
                    <div class="card-body p-4 sm:p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                            <!-- Pagination Info -->
                            <div class="text-xs sm:text-sm text-gray-500 text-center sm:text-start">
                                {{__('admin.showing')}} {{ $plots->firstItem() ?? 0 }} {{__('admin.to')}} {{ $plots->lastItem() ?? 0 }}
                                {{__('admin.of')}} {{ $plots->total() }} {{__('admin.results')}}
                            </div>

                            <!-- Custom Pagination Links -->
                            <div class="flex justify-center">
                                {{ $plots->appends(request()->query())->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

<!-- Add Plot Modal -->
<div id="addPlotModal" class="modal">
    <div class="modal-box w-11/12 max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Add New Plot</h3>
            <button onclick="closeModal()" class="button-outline button-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="addPlotForm" method="POST" action="{{ route('admin.plots.store') }}" class="space-y-6">
            @csrf

            <!-- Name (English) -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{__('admin.name')}} ({{__('admin.english')}}) <span class="text-error">*</span></span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       placeholder="{{__('admin.enter_plot_name_in_english')}}"
                       class="input input-bordered w-full @error('name') input-error @enderror"
                       value="{{ old('name') }}"
                       required>
                @error('name')
                    <label class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </label>
                @enderror
            </div>

            <!-- Name (Arabic) -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{__('admin.name')}} ({{__('admin.arabic')}}) <span class="text-error">*</span></span>
                </label>
                <input type="text"
                       name="name_ar"
                       id="name_ar"
                       placeholder="{{__('admin.enter_plot_name_in_arabic')}}"
                       class="input input-bordered w-full @error('name_ar') input-error @enderror"
                       value="{{ old('name_ar') }}"
                       dir="rtl"
                       required>
                @error('name_ar')
                    <label class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </label>
                @enderror
            </div>

            <!-- Village Selection -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{__('admin.village')}} <span class="text-error">*</span></span>
                </label>
                <select name="village_id"
                        id="village_id"
                        class="select select-bordered w-full @error('village_id') select-error @enderror"
                        required>
                    <option value="">{{__('admin.select_village')}}</option>
                    @foreach($villages as $village)
                        <option value="{{ $village->id }}" {{ old('village_id') == $village->id ? 'selected' : '' }}>
                            {{ session('locale') == 'ar' ? $village->name_ar : $village->name }}
                        </option>
                    @endforeach
                </select>
                @error('village_id')
                    <label class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </label>
                @enderror
            </div>

            <!-- Status -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{__('admin.status')}} <span class="text-error">*</span></span>
                </label>
                <select name="status"
                        id="status"
                        class="select select-bordered w-full @error('status') select-error @enderror"
                        required>
                    <option value="">{{__('admin.select_status')}}</option>
                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>{{__('admin.active')}}</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>{{__('admin.inactive')}}</option>
                </select>
                @error('status')
                    <label class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </label>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="modal-action">
                <button type="button" onclick="closeModal()" class="button-outline">{{__('admin.cancel')}}</button>
                <button type="submit" class="button">
                    <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    {{__('admin.create_plot')}}
                </button>
            </div>
        </form>
    </div>
    <div class="modal-backdrop" onclick="closeModal()"></div>
</div>

<!-- Delete Plot Modal -->
<div id="deletePlotModal" class="modal">
    <div class="modal-box w-11/12 max-w-md">
        <h3 class="text-lg font-bold text-gray-900 mb-4">{{__('admin.delete_plot')}}</h3>

        <div class="space-y-4">
            <p class="text-gray-700">
                {{__('admin.are_you_sure_you_want_to_delete')}} <strong id="deletePlotName"></strong>?
            </p>

            <div id="associatedItemsWarning" class="p-3 bg-warning/10 rounded-lg h-max">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-warning me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <span class="text-warning font-medium">{{__('admin.warning')}}:</span>
                </div>
                <p class="text-sm text-gray-700 mt-2">
                    {{__('admin.this_action_will_permanently_delete_this_plot_and_all_associated_data')}}
                </p>
            </div>
        </div>

        <div class="modal-action mt-6">
            <button type="button" onclick="closeDeleteModal()" class="button-outline">{{__('admin.cancel')}}</button>
            <button type="button" onclick="confirmDelete()" id="confirmDeleteBtn" class="button bg-error hover:bg-red-600 text-white border-error">
                <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                {{__('admin.delete_plot')}}
            </button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeDeleteModal()"></div>
</div>

<script>
function showModal() {
    document.getElementById('addPlotModal').classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('addPlotModal').classList.remove('modal-open');
    document.body.style.overflow = 'auto';
    // Reset form
    document.getElementById('addPlotForm').reset();
    // Clear any error styling
    document.querySelectorAll('.input-error, .select-error').forEach(el => {
        el.classList.remove('input-error', 'select-error');
    });
    // Clear error messages
    document.querySelectorAll('.label-text-alt.text-error').forEach(el => {
        el.textContent = '';
    });
}

// Close modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});

// Form submission with loading state
document.getElementById('addPlotForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    submitBtn.innerHTML = `
        <span class="loading loading-spinner loading-sm me-2"></span>
        {{__('admin.creating')}}...
    `;
    submitBtn.disabled = true;

    // Re-enable button after 5 seconds as fallback
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Inline editing functionality
let originalData = {};

function toggleEditMode(plotId) {
    const row = document.getElementById(`row-${plotId}`);
    const viewModeElements = row.querySelectorAll('.view-mode');
    const editModeElements = row.querySelectorAll('.edit-mode');

    // Store original data for cancel functionality
    originalData[plotId] = {
        name: document.getElementById(`name-${plotId}`).textContent.trim(),
        name_ar: document.getElementById(`name-ar-${plotId}`).textContent.trim(),
        village: document.getElementById(`village-${plotId}`).querySelector('.badge').textContent.trim(),
        status: document.getElementById(`status-${plotId}`).querySelector('.badge').textContent.trim()
    };

    // Switch to edit mode
    viewModeElements.forEach(el => el.classList.add('hidden'));
    editModeElements.forEach(el => el.classList.remove('hidden'));

    // Focus on first input
    document.getElementById(`edit-name-${plotId}`).focus();
}

function cancelEdit(plotId) {
    const row = document.getElementById(`row-${plotId}`);
    const viewModeElements = row.querySelectorAll('.view-mode');
    const editModeElements = row.querySelectorAll('.edit-mode');

    // Restore original data
    if (originalData[plotId]) {
        document.getElementById(`edit-name-${plotId}`).value = originalData[plotId].name;
        document.getElementById(`edit-name-ar-${plotId}`).value = originalData[plotId].name_ar;
        document.getElementById(`edit-status-${plotId}`).value = originalData[plotId].status === 'Active' ? '1' : '0';
        // Note: Village restoration would need the actual village ID, not just the name
    }

    // Switch back to view mode
    viewModeElements.forEach(el => el.classList.remove('hidden'));
    editModeElements.forEach(el => el.classList.add('hidden'));

    // Clear stored data
    delete originalData[plotId];
}

function saveChanges(plotId) {
    const name = document.getElementById(`edit-name-${plotId}`).value.trim();
    const nameAr = document.getElementById(`edit-name-ar-${plotId}`).value.trim();
    const villageId = document.getElementById(`edit-village-${plotId}`).value;
    const status = document.getElementById(`edit-status-${plotId}`).value;

    // Basic validation
    if (!name || !nameAr) {
        alert('Please fill in all required fields');
        return;
    }

    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/plot/${plotId}`;

    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';

    const nameField = document.createElement('input');
    nameField.type = 'hidden';
    nameField.name = 'name';
    nameField.value = name;

    const nameArField = document.createElement('input');
    nameArField.type = 'hidden';
    nameArField.name = 'name_ar';
    nameArField.value = nameAr;

    const villageField = document.createElement('input');
    villageField.type = 'hidden';
    villageField.name = 'village_id';
    villageField.value = villageId;

    const statusField = document.createElement('input');
    statusField.type = 'hidden';
    statusField.name = 'status';
    statusField.value = status;

    form.appendChild(csrfToken);
    form.appendChild(methodField);
    form.appendChild(nameField);
    form.appendChild(nameArField);
    form.appendChild(villageField);
    form.appendChild(statusField);

    // Show loading state
    const saveBtn = document.querySelector(`button[onclick="saveChanges(${plotId})"]`);
    if (saveBtn) {
        saveBtn.innerHTML = '<span class="loading loading-spinner loading-sm"></span>';
        saveBtn.disabled = true;
    }

    document.body.appendChild(form);
    form.submit();
}

// Mobile editing functionality
function toggleMobileEditMode(plotId) {
    const card = document.getElementById(`mobile-row-${plotId}`);
    const viewModeElements = card.querySelectorAll('.view-mode');
    const editModeElements = card.querySelectorAll('.edit-mode');

    // Store original data for cancel functionality
    originalData[plotId] = {
        name: document.getElementById(`mobile-name-${plotId}`).textContent.trim(),
        name_ar: document.getElementById(`mobile-name-ar-${plotId}`).textContent.trim(),
        village: document.getElementById(`mobile-village-${plotId}`).querySelector('.badge').textContent.trim(),
        status: document.getElementById(`mobile-status-${plotId}`).querySelector('.badge').textContent.trim()
    };

    // Switch to edit mode
    viewModeElements.forEach(el => el.classList.add('hidden'));
    editModeElements.forEach(el => el.classList.remove('hidden'));

    // Focus on first input
    document.getElementById(`mobile-edit-name-${plotId}`).focus();
}

function cancelMobileEdit(plotId) {
    const card = document.getElementById(`mobile-row-${plotId}`);
    const viewModeElements = card.querySelectorAll('.view-mode');
    const editModeElements = card.querySelectorAll('.edit-mode');

    // Restore original data
    if (originalData[plotId]) {
        document.getElementById(`mobile-edit-name-${plotId}`).value = originalData[plotId].name;
        document.getElementById(`mobile-edit-name-ar-${plotId}`).value = originalData[plotId].name_ar;
        document.getElementById(`mobile-edit-status-${plotId}`).value = originalData[plotId].status === 'Active' ? '1' : '0';
        // Note: Village restoration would need the actual village ID, not just the name
    }

    // Switch back to view mode
    viewModeElements.forEach(el => el.classList.remove('hidden'));
    editModeElements.forEach(el => el.classList.add('hidden'));

    // Clear stored data
    delete originalData[plotId];
}

function saveMobileChanges(plotId) {
    const name = document.getElementById(`mobile-edit-name-${plotId}`).value.trim();
    const nameAr = document.getElementById(`mobile-edit-name-ar-${plotId}`).value.trim();
    const villageId = document.getElementById(`mobile-edit-village-${plotId}`).value;
    const status = document.getElementById(`mobile-edit-status-${plotId}`).value;

    // Basic validation
    if (!name || !nameAr) {
        alert('Please fill in all required fields');
        return;
    }

    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/plot/${plotId}`;

    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';

    const nameField = document.createElement('input');
    nameField.type = 'hidden';
    nameField.name = 'name';
    nameField.value = name;

    const nameArField = document.createElement('input');
    nameArField.type = 'hidden';
    nameArField.name = 'name_ar';
    nameArField.value = nameAr;

    const villageField = document.createElement('input');
    villageField.type = 'hidden';
    villageField.name = 'village_id';
    villageField.value = villageId;

    const statusField = document.createElement('input');
    statusField.type = 'hidden';
    statusField.name = 'status';
    statusField.value = status;

    form.appendChild(csrfToken);
    form.appendChild(methodField);
    form.appendChild(nameField);
    form.appendChild(nameArField);
    form.appendChild(villageField);
    form.appendChild(statusField);

    // Show loading state
    const saveBtn = document.querySelector(`button[onclick="saveMobileChanges(${plotId})"]`);
    if (saveBtn) {
        saveBtn.innerHTML = '<span class="loading loading-spinner loading-sm"></span>';
        saveBtn.disabled = true;
    }

    document.body.appendChild(form);
    form.submit();
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert z-50 alert-${type} fixed top-5 end-5 w-max mb-6`;

    const icon = type === 'success' ?
        '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>' :
        '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';

    notification.innerHTML = `${icon}<span>${message}</span>`;

    // Add to page
    document.body.appendChild(notification);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Delete modal functionality
let deletePlotId = null;

function showDeleteModal(plotId, plotName, neighborhoodsCount) {
    deletePlotId = plotId;
    document.getElementById('deletePlotName').textContent = plotName;

    document.getElementById('deletePlotModal').classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deletePlotModal').classList.remove('modal-open');
    document.body.style.overflow = 'auto';
    deletePlotId = null;
}

function confirmDelete() {
    if (!deletePlotId) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/plot/destroy/${deletePlotId}`;

    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'DELETE';

    form.appendChild(csrfToken);
    form.appendChild(methodField);

    // Show loading state
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const originalText = confirmBtn.innerHTML;
    confirmBtn.innerHTML = '<span class="loading loading-spinner loading-sm me-2"></span>Deleting...';
    confirmBtn.disabled = true;

    // Close modal
    closeDeleteModal();

    // Submit form
    document.body.appendChild(form);
    form.submit();
}

// Close delete modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && document.getElementById('deletePlotModal').classList.contains('modal-open')) {
        closeDeleteModal();
    }
});

// View modal functionality
function showViewModal(plotId) {
    // Try desktop selectors first
    const enNameEl = document.getElementById(`name-${plotId}`) || document.getElementById(`mobile-name-${plotId}`);
    const arNameEl = document.getElementById(`name-ar-${plotId}`) || document.getElementById(`mobile-name-ar-${plotId}`);

    const en = enNameEl ? enNameEl.textContent.trim() : '';
    const ar = arNameEl ? arNameEl.textContent.trim() : '';

    // Get village name
    const villageEl = document.querySelector(`#row-${plotId} td:nth-child(3) .view-mode .badge`) || document.getElementById(`mobile-village-${plotId}`)?.querySelector('.badge');
    const village = villageEl ? villageEl.textContent.trim() : '';

    document.getElementById('viewPlotEn').textContent = en;
    document.getElementById('viewPlotAr').textContent = ar;
    document.getElementById('viewPlotVillage').textContent = village;

    document.getElementById('viewPlotModal').classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeViewModal() {
    document.getElementById('viewPlotModal').classList.remove('modal-open');
    document.body.style.overflow = 'auto';
}

// Close view modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && document.getElementById('viewPlotModal').classList.contains('modal-open')) {
        closeViewModal();
    }
});
</script>

<!-- View Plot Modal -->
<div id="viewPlotModal" class="modal">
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
                    <span class="label-text font-medium">{{ __('admin.name') }} ({{ __('admin.english') }})</span>
                </label>
                <div id="viewPlotEn" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.name') }} ({{ __('admin.arabic') }})</span>
                </label>
                <div id="viewPlotAr" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900" dir="rtl"></div>
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">{{ __('admin.village') }}</span>
                </label>
                <div id="viewPlotVillage" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>
        </div>

        <div class="modal-action">
            <button type="button" onclick="closeViewModal()" class="button">{{ __('admin.close') ?? 'Close' }}</button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeViewModal()"></div>
</div>

@endsection
