@extends('layouts.app')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - ' . __('admin.faq_chat') : env('APP_NAME_EN') . '
- ' . __('admin.faq_chat'))

@section('content')

<div class="min-h-screen p-6 bg-gray-50">

    @if(session('success'))
    <div class="alert z-50 alert-success fixed top-5 end-5 w-max mb-6">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif
    @if($errors->any())
    @foreach($errors->all() as $error)
    <div class="alert z-50 alert-error fixed top-5 end-5 w-max mb-6">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ $error }}</span>
    </div>
    @endforeach
    @endif

    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ __('admin.faq_chat') }}</h1>
                    <p class="text-gray-600 mt-2">{{ __('admin.manage_faqs') }}</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <button onclick="showAddCategoryModal()"
                        class="button-outline w-full sm:w-auto inline-flex items-center justify-center">
                        <svg class="w-5 h-5 me-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                        {{ __('admin.add_category') }}
                    </button>
                    <button onclick="showAddFaqModal()"
                        class="button w-full sm:w-auto inline-flex items-center justify-center">
                        <svg class="w-5 h-5 me-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        {{ __('admin.add_faq') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="card bg-white shadow-sm mb-6 mx-2 sm:mx-0">
            <div class="card-body p-4 sm:p-6">
                <form method="GET" class="space-y-4 sm:space-y-0 sm:flex sm:flex-wrap sm:gap-4 sm:items-end">
                    <div class="form-control flex-1">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{ __('admin.search_by_name') }}
                                @if($request->filled('search'))
                                <span class="badge badge-primary badge-sm">{{ __('admin.active') }}</span>
                                @endif
                            </span>
                        </label>
                        <input type="text" name="search" value="{{ $request->search }}"
                            placeholder="{{ __('admin.search_faqs') }}"
                            class="input input-bordered w-full {{ $request->filled('search') ? 'input-primary' : '' }}">
                    </div>

                    <div class="form-control w-full sm:w-52">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{ __('admin.category') }}
                                @if($request->filled('category_id'))
                                <span class="badge badge-primary badge-sm">{{ __('admin.active') }}</span>
                                @endif
                            </span>
                        </label>
                        <select name="category_id"
                            class="select select-bordered w-full {{ $request->filled('category_id') ? 'select-primary' : '' }}">
                            <option value="">{{ __('admin.all_categories') }}</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $request->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} / {{ $cat->name_ar }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-control w-full sm:w-40">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{ __('admin.status') }}
                                @if($request->status && $request->status !== 'null')
                                <span class="badge badge-primary badge-sm">{{ __('admin.active') }}</span>
                                @endif
                            </span>
                        </label>
                        <select name="status"
                            class="select select-bordered w-full {{ $request->status && $request->status !== 'null' ? 'select-primary' : '' }}">
                            <option value="null" {{ !$request->status || $request->status === 'null' ? 'selected' : ''
                                }}>{{ __('admin.all') }}</option>
                            <option value="active" {{ $request->status === 'active' ? 'selected' : '' }}>{{
                                __('admin.active') }}</option>
                            <option value="inactive" {{ $request->status === 'inactive' ? 'selected' : '' }}>{{
                                __('admin.inactive') }}</option>
                        </select>
                    </div>

                    <div class="form-control w-full sm:w-32">
                        <label class="label">
                            <span class="label-text font-medium">{{ __('admin.sort') }}</span>
                        </label>
                        <select name="sort" class="select select-bordered w-full">
                            <option value="asc" {{ ($request->sort ?? 'asc') === 'asc' ? 'selected' : '' }}>{{
                                __('admin.oldest') }}</option>
                            <option value="desc" {{ $request->sort === 'desc' ? 'selected' : '' }}>{{ __('admin.newest')
                                }}</option>
                        </select>
                    </div>

                    <div class="form-control w-full sm:w-32">
                        <label class="label">
                            <span class="label-text font-medium">{{ __('admin.per_page') }}</span>
                        </label>
                        <select name="paginate" class="select select-bordered w-full">
                            <option value="10" {{ ($request->paginate ?? 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $request->paginate == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $request->paginate == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                        <button type="submit" class="button w-full sm:w-auto">{{ __('admin.search') }}</button>
                        <a href="{{ route('admin.faqs.index') }}" class="button-outline w-full sm:w-auto text-center">{{
                            __('admin.clear') }}</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8 mx-2 sm:mx-0">
            <div class="stat bg-white rounded-lg shadow-sm p-4">
                <div class="stat-figure text-primary">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="stat-title text-xs sm:text-sm">{{ __('admin.total_faqs') }}</div>
                <div class="stat-value text-primary text-lg sm:text-2xl">{{ $stats->count() }}</div>
            </div>
            <div class="stat bg-white rounded-lg shadow-sm p-4">
                <div class="stat-figure text-success">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="stat-title text-xs sm:text-sm">{{ __('admin.active') }}</div>
                <div class="stat-value text-success text-lg sm:text-2xl">{{ $stats->where('status', true)->count() }}
                </div>
            </div>
            <div class="stat bg-white rounded-lg shadow-sm p-4">
                <div class="stat-figure text-warning">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="stat-title text-xs sm:text-sm">{{ __('admin.inactive') }}</div>
                <div class="stat-value text-warning text-lg sm:text-2xl">{{ $stats->where('status', false)->count() }}
                </div>
            </div>
            <div class="stat bg-white rounded-lg shadow-sm p-4">
                <div class="stat-figure text-info">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                        </path>
                    </svg>
                </div>
                <div class="stat-title text-xs sm:text-sm">{{ __('admin.faq_categories') }}</div>
                <div class="stat-value text-info text-lg sm:text-2xl">{{ $categories->count() }}</div>
            </div>
        </div>

        <!-- Categories Section -->
        @if($categories->count() > 0)
        <div class="card bg-white shadow-sm mb-6 mx-2 sm:mx-0">
            <div class="card-body p-4 sm:p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.faq_categories') }}</h2>
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-start font-semibold text-gray-700">{{ __('admin.id') }}</th>
                                <th class="text-start font-semibold text-gray-700">{{ __('admin.name') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.sort_order') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.status') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $cat)
                            <tr class="hover:bg-gray-50 transition-colors" id="cat-row-{{ $cat->id }}">
                                <td class="font-mono text-sm text-gray-600">#{{ $cat->id }}</td>
                                <td>
                                    <div class="view-mode">
                                        <div class="font-medium text-gray-900" id="cat-name-{{ $cat->id }}">{{
                                            $cat->name }}</div>
                                        <div class="text-sm text-gray-500 mt-1" dir="rtl"
                                            id="cat-name-ar-{{ $cat->id }}">{{ $cat->name_ar }}</div>
                                    </div>
                                    <div class="edit-mode hidden space-y-2">
                                        <input type="text" id="cat-edit-name-{{ $cat->id }}" value="{{ $cat->name }}"
                                            placeholder="English name" class="input input-bordered input-sm w-full">
                                        <input type="text" id="cat-edit-name-ar-{{ $cat->id }}"
                                            value="{{ $cat->name_ar }}" placeholder="Arabic name" dir="rtl"
                                            class="input input-bordered input-sm w-full">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="view-mode" id="cat-sort-{{ $cat->id }}">{{ $cat->sort_order }}</div>
                                    <div class="edit-mode hidden">
                                        <input type="number" id="cat-edit-sort-{{ $cat->id }}"
                                            value="{{ $cat->sort_order }}" min="0"
                                            class="input input-bordered input-sm w-20 mx-auto">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="view-mode" id="cat-status-{{ $cat->id }}">
                                        @if($cat->status)
                                        <div class="badge badge-success gap-1"><svg class="w-3 h-3" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>{{ __('admin.active') }}</div>
                                        @else
                                        <div class="badge badge-error gap-1"><svg class="w-3 h-3" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                    clip-rule="evenodd"></path>
                                            </svg>{{ __('admin.inactive') }}</div>
                                        @endif
                                    </div>
                                    <div class="edit-mode hidden">
                                        <select id="cat-edit-status-{{ $cat->id }}"
                                            class="select select-bordered select-sm">
                                            <option value="1" {{ $cat->status ? 'selected' : '' }}>{{ __('admin.active')
                                                }}</option>
                                            <option value="0" {{ !$cat->status ? 'selected' : '' }}>{{
                                                __('admin.inactive') }}</option>
                                        </select>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <div class="view-mode flex gap-2">
                                            <button class="button-outline button-sm"
                                                onclick="toggleCatEditMode({{ $cat->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button
                                                class="button-outline button-sm text-error hover:bg-error hover:text-white"
                                                onclick="showDeleteCategoryModal({{ $cat->id }}, '{{ addslashes($cat->name) }}')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="edit-mode hidden flex gap-2">
                                            <button class="button button-sm" onclick="saveCatChanges({{ $cat->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                            <button class="button-outline button-sm"
                                                onclick="cancelCatEdit({{ $cat->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- FAQs Table - Desktop -->
        <div class="card bg-white shadow-sm hidden lg:block mx-0">
            <div class="card-body p-0">
                @if($faqs->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-start font-semibold text-gray-700">{{ __('admin.id') }}</th>
                                <th class="text-start font-semibold text-gray-700">{{ __('admin.category') }}</th>
                                <th class="text-start font-semibold text-gray-700">{{ __('admin.question') }}</th>
                                <th class="text-start font-semibold text-gray-700">{{ __('admin.answer') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.sort_order') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.status') }}</th>
                                <th class="text-center font-semibold text-gray-700">{{ __('admin.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($faqs as $faq)
                            <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $faq->id }}">
                                <td class="font-mono text-sm text-gray-600">#{{ $faq->id }}</td>

                                <!-- Category -->
                                <td>
                                    <div class="view-mode">
                                        <span class="badge badge-ghost text-xs" id="cat-label-{{ $faq->id }}">{{
                                            $faq->category?->name ?? '-' }}</span>
                                    </div>
                                    <div class="edit-mode hidden">
                                        <select id="edit-cat-{{ $faq->id }}"
                                            class="select select-bordered select-sm w-full">
                                            @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $faq->faq_category_id == $cat->id ?
                                                'selected' : '' }}>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </td>

                                <!-- Question -->
                                <td class="max-w-xs">
                                    <div class="view-mode">
                                        <div class="font-medium text-gray-900 truncate" id="q-{{ $faq->id }}"
                                            title="{{ $faq->question }}">{{ Str::limit($faq->question, 60) }}</div>
                                        <div class="text-sm text-gray-500 mt-1 truncate" dir="rtl"
                                            id="q-ar-{{ $faq->id }}" title="{{ $faq->question_ar }}">{{
                                            Str::limit($faq->question_ar, 60) }}</div>
                                    </div>
                                    <div class="edit-mode hidden space-y-2">
                                        <textarea id="edit-q-{{ $faq->id }}"
                                            class="textarea textarea-bordered textarea-sm w-full"
                                            rows="2">{{ $faq->question }}</textarea>
                                        <textarea id="edit-q-ar-{{ $faq->id }}"
                                            class="textarea textarea-bordered textarea-sm w-full" dir="rtl"
                                            rows="2">{{ $faq->question_ar }}</textarea>
                                    </div>
                                </td>

                                <!-- Answer -->
                                <td class="max-w-xs">
                                    <div class="view-mode">
                                        <div class="text-sm text-gray-700 truncate" id="a-{{ $faq->id }}"
                                            title="{{ strip_tags($faq->answer) }}">{{
                                            Str::limit(strip_tags($faq->answer), 60) }}</div>
                                        <div class="text-sm text-gray-500 mt-1 truncate" dir="rtl"
                                            id="a-ar-{{ $faq->id }}" title="{{ strip_tags($faq->answer_ar) }}">{{
                                            Str::limit(strip_tags($faq->answer_ar), 60) }}</div>
                                    </div>
                                    <div class="edit-mode hidden space-y-2">
                                        <textarea id="edit-a-{{ $faq->id }}"
                                            class="textarea textarea-bordered textarea-sm w-full"
                                            rows="3">{{ $faq->answer }}</textarea>
                                        <textarea id="edit-a-ar-{{ $faq->id }}"
                                            class="textarea textarea-bordered textarea-sm w-full" dir="rtl"
                                            rows="3">{{ $faq->answer_ar }}</textarea>
                                    </div>
                                </td>

                                <!-- Sort Order -->
                                <td class="text-center">
                                    <div class="view-mode" id="sort-{{ $faq->id }}">{{ $faq->sort_order }}</div>
                                    <div class="edit-mode hidden">
                                        <input type="number" id="edit-sort-{{ $faq->id }}"
                                            value="{{ $faq->sort_order }}" min="0"
                                            class="input input-bordered input-sm w-20 mx-auto">
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="text-center">
                                    <div class="view-mode" id="status-{{ $faq->id }}">
                                        @if($faq->status)
                                        <div class="badge badge-success gap-1"><svg class="w-3 h-3" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>{{ __('admin.active') }}</div>
                                        @else
                                        <div class="badge badge-error gap-1"><svg class="w-3 h-3" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                    clip-rule="evenodd"></path>
                                            </svg>{{ __('admin.inactive') }}</div>
                                        @endif
                                    </div>
                                    <div class="edit-mode hidden">
                                        <select id="edit-status-{{ $faq->id }}"
                                            class="select select-bordered select-sm">
                                            <option value="1" {{ $faq->status ? 'selected' : '' }}>{{ __('admin.active')
                                                }}</option>
                                            <option value="0" {{ !$faq->status ? 'selected' : '' }}>{{
                                                __('admin.inactive') }}</option>
                                        </select>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <div class="view-mode flex gap-2">
                                            <button class="button-outline button-sm"
                                                onclick="showViewModal({{ $faq->id }})"
                                                title="{{ __('admin.view_details') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button class="button-outline button-sm"
                                                onclick="toggleEditMode({{ $faq->id }})" title="{{ __('admin.edit') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button
                                                class="button-outline button-sm text-error hover:bg-error hover:text-white"
                                                onclick="showDeleteModal({{ $faq->id }}, '{{ addslashes(Str::limit($faq->question, 50)) }}')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="edit-mode hidden flex gap-2">
                                            <button class="button button-sm" onclick="saveChanges({{ $faq->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                            <button class="button-outline button-sm"
                                                onclick="cancelEdit({{ $faq->id }})">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center  py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                    <p class="text-gray-500 text-lg">{{ __('admin.no_faqs_found') }}</p>
                    <button onclick="showAddFaqModal()" class="button mx-auto mt-4">{{ __('admin.add_faq') }}</button>
                </div>
                @endif
            </div>
        </div>

        <!-- FAQs - Mobile Cards -->
        <div class="lg:hidden space-y-4 mx-2">
            @forelse($faqs as $faq)
            <div class="card bg-white shadow-sm" id="mobile-row-{{ $faq->id }}">
                <div class="card-body p-4">
                    <div class="flex justify-between items-start mb-3">
                        <span class="font-mono text-sm text-gray-500">#{{ $faq->id }}</span>
                        <div class="flex items-center gap-2">
                            <span class="badge badge-ghost text-xs">{{ $faq->category?->name ?? '-' }}</span>
                            @if($faq->status)
                            <span class="badge badge-success badge-sm">{{ __('admin.active') }}</span>
                            @else
                            <span class="badge badge-error badge-sm">{{ __('admin.inactive') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="view-mode">
                        <p class="font-medium text-gray-900 text-sm">{{ Str::limit($faq->question, 80) }}</p>
                        <p class="text-sm text-gray-500 mt-1" dir="rtl">{{ Str::limit($faq->question_ar, 80) }}</p>
                        <p class="text-xs text-gray-400 mt-2">{{ Str::limit(strip_tags($faq->answer), 100) }}</p>
                    </div>
                    <div class="flex gap-2 mt-3 flex-wrap">
                        <button class="button-outline button-sm flex-1" onclick="showViewModal({{ $faq->id }})">{{
                            __('admin.view_details') }}</button>
                        <button class="button-outline button-sm flex-1"
                            onclick="showEditFaqModal({{ $faq->id }}, {{ $faq->faq_category_id }}, {{ json_encode($faq->question) }}, {{ json_encode($faq->question_ar) }}, {{ json_encode($faq->answer) }}, {{ json_encode($faq->answer_ar) }}, {{ $faq->sort_order }}, {{ $faq->status ? 1 : 0 }})">{{
                            __('admin.edit') }}</button>
                        <button class="button-outline button-sm text-error hover:bg-error hover:text-white flex-1"
                            onclick="showDeleteModal({{ $faq->id }}, '{{ addslashes(Str::limit($faq->question, 50)) }}')">{{
                            __('admin.delete') }}</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-16">
                <p class="text-gray-500">{{ __('admin.no_faqs_found') }}</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($faqs->hasPages())
            <div class="mt-8 mx-2 sm:mx-0">
                <div class="card bg-white shadow-sm">
                    <div class="card-body p-4 sm:p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                            <div class="text-xs sm:text-sm text-gray-500 text-center sm:text-start">
                                {{ __('admin.showing') }} {{ $faqs->firstItem() ?? 0 }} {{ __('admin.to') }} {{ $faqs->lastItem() ?? 0 }}
                                {{ __('admin.of') }} {{ $faqs->total() }} {{ __('admin.results') }}
                            </div>
                            <div class="flex justify-center">
                                {{ $faqs->appends(request()->query())->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

<!-- ===================== MODALS ===================== -->

<!-- Add FAQ Modal -->
<div id="addFaqModal" class="modal">
    <div class="modal-box w-11/12 max-w-3xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">{{ __('admin.add_faq') }}</h3>
            <button onclick="closeAddFaqModal()" class="button-outline button-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <form id="addFaqForm" method="POST" action="{{ route('admin.faqs.store') }}">
            @csrf
            <div class="space-y-4">
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.category') }}
                            *</span></label>
                    <select name="faq_category_id" required class="select select-bordered w-full">
                        <option value="">{{ __('admin.select_category') }}</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} / {{ $cat->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.question') }} ({{
                                __('admin.english') }}) *</span></label>
                        <textarea name="question" required class="textarea textarea-bordered w-full" rows="3"
                            placeholder="{{ __('admin.enter_question_english') }}"></textarea>
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.question') }} ({{
                                __('admin.arabic') }}) *</span></label>
                        <textarea name="question_ar" required class="textarea textarea-bordered w-full" rows="3"
                            dir="rtl" placeholder="{{ __('admin.enter_question_arabic') }}"></textarea>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.answer') }} ({{
                                __('admin.english') }}) *</span></label>
                        <textarea name="answer" required class="textarea textarea-bordered w-full" rows="4"
                            placeholder="{{ __('admin.enter_answer_english') }}"></textarea>
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.answer') }} ({{
                                __('admin.arabic') }}) *</span></label>
                        <textarea name="answer_ar" required class="textarea textarea-bordered w-full" rows="4" dir="rtl"
                            placeholder="{{ __('admin.enter_answer_arabic') }}"></textarea>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.sort_order')
                                }}</span></label>
                        <input type="number" name="sort_order" value="0" min="0" class="input input-bordered w-full">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.status')
                                }}</span></label>
                        <select name="status" class="select select-bordered w-full">
                            <option value="1">{{ __('admin.active') }}</option>
                            <option value="0">{{ __('admin.inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-action">
                <button type="button" onclick="closeAddFaqModal()" class="button-outline">{{ __('admin.cancel')
                    }}</button>
                <button type="submit" class="button">{{ __('admin.create') }}</button>
            </div>
        </form>
    </div>
    <div class="modal-backdrop" onclick="closeAddFaqModal()"></div>
</div>

<!-- Edit FAQ Modal (for mobile) -->
<div id="editFaqModal" class="modal">
    <div class="modal-box w-11/12 max-w-3xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">{{ __('admin.edit') }}</h3>
            <button onclick="closeEditFaqModal()" class="button-outline button-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <form id="editFaqForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.category') }}
                            *</span></label>
                    <select name="faq_category_id" id="modal-edit-cat" required class="select select-bordered w-full">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} / {{ $cat->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.question') }} ({{
                                __('admin.english') }}) *</span></label>
                        <textarea name="question" id="modal-edit-q" required class="textarea textarea-bordered w-full"
                            rows="3"></textarea>
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.question') }} ({{
                                __('admin.arabic') }}) *</span></label>
                        <textarea name="question_ar" id="modal-edit-q-ar" required
                            class="textarea textarea-bordered w-full" rows="3" dir="rtl"></textarea>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.answer') }} ({{
                                __('admin.english') }}) *</span></label>
                        <textarea name="answer" id="modal-edit-a" required class="textarea textarea-bordered w-full"
                            rows="4"></textarea>
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.answer') }} ({{
                                __('admin.arabic') }}) *</span></label>
                        <textarea name="answer_ar" id="modal-edit-a-ar" required
                            class="textarea textarea-bordered w-full" rows="4" dir="rtl"></textarea>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.sort_order')
                                }}</span></label>
                        <input type="number" name="sort_order" id="modal-edit-sort" min="0"
                            class="input input-bordered w-full">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.status')
                                }}</span></label>
                        <select name="status" id="modal-edit-status" class="select select-bordered w-full">
                            <option value="1">{{ __('admin.active') }}</option>
                            <option value="0">{{ __('admin.inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-action">
                <button type="button" onclick="closeEditFaqModal()" class="button-outline">{{ __('admin.cancel')
                    }}</button>
                <button type="submit" class="button">{{ __('admin.save') }}</button>
            </div>
        </form>
    </div>
    <div class="modal-backdrop" onclick="closeEditFaqModal()"></div>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" class="modal">
    <div class="modal-box w-11/12 max-w-lg">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">{{ __('admin.add_category') }}</h3>
            <button onclick="closeAddCategoryModal()" class="button-outline button-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.faqs.categories.store') }}">
            @csrf
            <div class="space-y-4">
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.name') }} ({{
                            __('admin.english') }}) *</span></label>
                    <input type="text" name="name" required class="input input-bordered w-full"
                        placeholder="{{ __('admin.enter_category_name_english') }}">
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">{{ __('admin.name') }} ({{
                            __('admin.arabic') }}) *</span></label>
                    <input type="text" name="name_ar" required class="input input-bordered w-full" dir="rtl"
                        placeholder="{{ __('admin.enter_category_name_arabic') }}">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.sort_order')
                                }}</span></label>
                        <input type="number" name="sort_order" value="0" min="0" class="input input-bordered w-full">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">{{ __('admin.status')
                                }}</span></label>
                        <select name="status" class="select select-bordered w-full">
                            <option value="1">{{ __('admin.active') }}</option>
                            <option value="0">{{ __('admin.inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-action">
                <button type="button" onclick="closeAddCategoryModal()" class="button-outline">{{ __('admin.cancel')
                    }}</button>
                <button type="submit" class="button">{{ __('admin.create') }}</button>
            </div>
        </form>
    </div>
    <div class="modal-backdrop" onclick="closeAddCategoryModal()"></div>
</div>

<!-- Delete FAQ Modal -->
<div id="deleteFaqModal" class="modal">
    <div class="modal-box w-11/12 max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">{{ __('admin.delete') }}</h3>
            <button onclick="closeDeleteModal()" class="button-outline button-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <div class="alert alert-warning mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
            </svg>
            <span id="deleteFaqName" class="text-sm"></span>
        </div>
        <div class="modal-action">
            <button type="button" onclick="closeDeleteModal()" class="button-outline">{{ __('admin.cancel') }}</button>
            <button type="button" id="confirmDeleteBtn" onclick="confirmDelete()" class="btn btn-error">{{
                __('admin.delete') }}</button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeDeleteModal()"></div>
</div>

<!-- Delete Category Modal -->
<div id="deleteCategoryModal" class="modal">
    <div class="modal-box w-11/12 max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">{{ __('admin.delete') }}</h3>
            <button onclick="closeDeleteCategoryModal()" class="button-outline button-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <div class="alert alert-warning mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
            </svg>
            <span id="deleteCategoryName" class="text-sm"></span>
        </div>
        <div class="modal-action">
            <button type="button" onclick="closeDeleteCategoryModal()" class="button-outline">{{ __('admin.cancel')
                }}</button>
            <button type="button" id="confirmDeleteCategoryBtn" onclick="confirmDeleteCategory()"
                class="btn btn-error">{{ __('admin.delete') }}</button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeDeleteCategoryModal()"></div>
</div>

<!-- View FAQ Modal -->
<div id="viewFaqModal" class="modal">
    <div class="modal-box w-11/12 max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">{{ __('admin.view_details') }}</h3>
            <button onclick="closeViewModal()" class="button-outline button-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <div class="space-y-4">
            <div class="form-control">
                <label class="label"><span class="label-text font-medium">{{ __('admin.question') }} ({{
                        __('admin.english') }})</span></label>
                <div id="view-q" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900"></div>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text font-medium">{{ __('admin.question') }} ({{
                        __('admin.arabic') }})</span></label>
                <div id="view-q-ar" class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900" dir="rtl"></div>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text font-medium">{{ __('admin.answer') }} ({{
                        __('admin.english') }})</span></label>
                <div id="view-a"
                    class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900 whitespace-pre-wrap"></div>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text font-medium">{{ __('admin.answer') }} ({{
                        __('admin.arabic') }})</span></label>
                <div id="view-a-ar"
                    class="p-3 bg-gray-50 rounded border border-gray-200 text-gray-900 whitespace-pre-wrap" dir="rtl">
                </div>
            </div>
        </div>
        <div class="modal-action">
            <button type="button" onclick="closeViewModal()" class="button">{{ __('admin.close') }}</button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeViewModal()"></div>
</div>

<script>
    // --- Add FAQ Modal ---
    function showAddFaqModal() {
        document.getElementById('addFaqModal').classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
    function closeAddFaqModal() {
        document.getElementById('addFaqModal').classList.remove('modal-open');
        document.body.style.overflow = 'auto';
    }

    // --- Add Category Modal ---
    function showAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.remove('modal-open');
        document.body.style.overflow = 'auto';
    }

    // --- Edit FAQ Modal (mobile) ---
    function showEditFaqModal(id, catId, q, qAr, a, aAr, sort, status) {
        document.getElementById('editFaqForm').action = `/faqs/${id}`;
        document.getElementById('modal-edit-cat').value = catId;
        document.getElementById('modal-edit-q').value = q;
        document.getElementById('modal-edit-q-ar').value = qAr;
        document.getElementById('modal-edit-a').value = a;
        document.getElementById('modal-edit-a-ar').value = aAr;
        document.getElementById('modal-edit-sort').value = sort;
        document.getElementById('modal-edit-status').value = status;
        document.getElementById('editFaqModal').classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
    function closeEditFaqModal() {
        document.getElementById('editFaqModal').classList.remove('modal-open');
        document.body.style.overflow = 'auto';
    }

    // --- View Modal ---
    function showViewModal(id) {
        const q = document.getElementById(`q-${id}`)?.getAttribute('title') || document.getElementById(`q-${id}`)?.textContent.trim() || '';
        const qAr = document.getElementById(`q-ar-${id}`)?.getAttribute('title') || document.getElementById(`q-ar-${id}`)?.textContent.trim() || '';
        const a = document.getElementById(`a-${id}`)?.getAttribute('title') || document.getElementById(`a-${id}`)?.textContent.trim() || '';
        const aAr = document.getElementById(`a-ar-${id}`)?.getAttribute('title') || document.getElementById(`a-ar-${id}`)?.textContent.trim() || '';
        document.getElementById('view-q').textContent = q;
        document.getElementById('view-q-ar').textContent = qAr;
        document.getElementById('view-a').textContent = a;
        document.getElementById('view-a-ar').textContent = aAr;
        document.getElementById('viewFaqModal').classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
    function closeViewModal() {
        document.getElementById('viewFaqModal').classList.remove('modal-open');
        document.body.style.overflow = 'auto';
    }

    // --- Delete FAQ Modal ---
    let deleteFaqId = null;
    function showDeleteModal(id, name) {
        deleteFaqId = id;
        document.getElementById('deleteFaqName').textContent = name;
        document.getElementById('deleteFaqModal').classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
    function closeDeleteModal() {
        document.getElementById('deleteFaqModal').classList.remove('modal-open');
        document.body.style.overflow = 'auto';
        deleteFaqId = null;
    }
    function confirmDelete() {
        if (!deleteFaqId) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/faqs/destroy/${deleteFaqId}`;
        const csrf = document.createElement('input');
        csrf.type = 'hidden'; csrf.name = '_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const method = document.createElement('input');
        method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
        form.appendChild(csrf); form.appendChild(method);
        document.getElementById('confirmDeleteBtn').innerHTML = '<span class="loading loading-spinner loading-sm"></span>';
        document.getElementById('confirmDeleteBtn').disabled = true;
        closeDeleteModal();
        document.body.appendChild(form);
        form.submit();
    }

    // --- Delete Category Modal ---
    let deleteCategoryId = null;
    function showDeleteCategoryModal(id, name) {
        deleteCategoryId = id;
        document.getElementById('deleteCategoryName').textContent = name;
        document.getElementById('deleteCategoryModal').classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
    function closeDeleteCategoryModal() {
        document.getElementById('deleteCategoryModal').classList.remove('modal-open');
        document.body.style.overflow = 'auto';
        deleteCategoryId = null;
    }
    function confirmDeleteCategory() {
        if (!deleteCategoryId) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/faqs/categories/destroy/${deleteCategoryId}`;
        const csrf = document.createElement('input');
        csrf.type = 'hidden'; csrf.name = '_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const method = document.createElement('input');
        method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
        form.appendChild(csrf); form.appendChild(method);
        document.getElementById('confirmDeleteCategoryBtn').innerHTML = '<span class="loading loading-spinner loading-sm"></span>';
        document.getElementById('confirmDeleteCategoryBtn').disabled = true;
        closeDeleteCategoryModal();
        document.body.appendChild(form);
        form.submit();
    }

    // --- Inline edit (desktop) ---
    let originalData = {};

    function toggleEditMode(id) {
        const row = document.getElementById(`row-${id}`);
        row.querySelectorAll('.view-mode').forEach(el => el.classList.add('hidden'));
        row.querySelectorAll('.edit-mode').forEach(el => el.classList.remove('hidden'));
    }
    function cancelEdit(id) {
        const row = document.getElementById(`row-${id}`);
        row.querySelectorAll('.view-mode').forEach(el => el.classList.remove('hidden'));
        row.querySelectorAll('.edit-mode').forEach(el => el.classList.add('hidden'));
    }
    function saveChanges(id) {
        const catId = document.getElementById(`edit-cat-${id}`).value;
        const q = document.getElementById(`edit-q-${id}`).value.trim();
        const qAr = document.getElementById(`edit-q-ar-${id}`).value.trim();
        const a = document.getElementById(`edit-a-${id}`).value.trim();
        const aAr = document.getElementById(`edit-a-ar-${id}`).value.trim();
        const sort = document.getElementById(`edit-sort-${id}`).value;
        const status = document.getElementById(`edit-status-${id}`).value;
        if (!q || !qAr || !a || !aAr) { alert('Please fill all required fields'); return; }
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/faqs/${id}`;
        const fields = { _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'), _method: 'PUT', faq_category_id: catId, question: q, question_ar: qAr, answer: a, answer_ar: aAr, sort_order: sort, status: status };
        for (const [k, v] of Object.entries(fields)) {
            const inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = k; inp.value = v;
            form.appendChild(inp);
        }
        document.body.appendChild(form);
        form.submit();
    }

    // --- Inline edit categories ---
    function toggleCatEditMode(id) {
        const row = document.getElementById(`cat-row-${id}`);
        row.querySelectorAll('.view-mode').forEach(el => el.classList.add('hidden'));
        row.querySelectorAll('.edit-mode').forEach(el => el.classList.remove('hidden'));
    }
    function cancelCatEdit(id) {
        const row = document.getElementById(`cat-row-${id}`);
        row.querySelectorAll('.view-mode').forEach(el => el.classList.remove('hidden'));
        row.querySelectorAll('.edit-mode').forEach(el => el.classList.add('hidden'));
    }
    function saveCatChanges(id) {
        const name = document.getElementById(`cat-edit-name-${id}`).value.trim();
        const nameAr = document.getElementById(`cat-edit-name-ar-${id}`).value.trim();
        const sort = document.getElementById(`cat-edit-sort-${id}`).value;
        const status = document.getElementById(`cat-edit-status-${id}`).value;
        if (!name || !nameAr) { alert('Please fill all required fields'); return; }
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/faqs/categories/${id}`;
        const fields = { _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'), _method: 'PUT', name: name, name_ar: nameAr, sort_order: sort, status: status };
        for (const [k, v] of Object.entries(fields)) {
            const inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = k; inp.value = v;
            form.appendChild(inp);
        }
        document.body.appendChild(form);
        form.submit();
    }

    // Escape key closes modals
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        ['addFaqModal', 'editFaqModal', 'addCategoryModal', 'deleteFaqModal', 'deleteCategoryModal', 'viewFaqModal'].forEach(id => {
            document.getElementById(id).classList.remove('modal-open');
        });
        document.body.style.overflow = 'auto';
    });
</script>

@endsection