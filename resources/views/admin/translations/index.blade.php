@extends('layouts.app')

@section('title',  session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.translations') : env('APP_NAME_EN') . ' - ' . __('admin.translations'))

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

    <!-- Error Message -->
    @if(session('error'))
    <div class="alert z-50 alert-error fixed top-5 end-5 w-max mb-6">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- Error Messages -->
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

    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ __('admin.translations') }}</h1>
                    <p class="text-gray-600 mt-2">{{ __('admin.manage_translations_and_their_values') }}</p>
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
                                {{ __('admin.search_by_key_or_value') }}
                                @if($request->filled('title'))
                                    <span class="badge badge-primary badge-sm">{{ __('admin.active') }}</span>
                                @endif
                            </span>
                        </label>
                        <input type="text" name="title" value="{{ $request->title }}"
                               placeholder="{{ __('admin.search_translations') }}"
                               class="input input-bordered w-full {{ $request->filled('title') ? 'input-primary' : '' }}">
                    </div>

                    <div class="form-control w-full sm:w-32">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{ __('admin.language') }}
                                @if($request->filled('locale'))
                                    <span class="badge badge-primary badge-sm">{{ __('admin.active') }}</span>
                                @endif
                            </span>
                        </label>
                        <select name="locale" class="select select-bordered w-full {{ $request->filled('locale') ? 'select-primary' : '' }}">
                            <option value="" {{ !$request->filled('locale') || $request->locale === 'ar' ? 'selected' : '' }}>{{ __('admin.arabic') }}</option>
                            <option value="en" {{ $request->locale === 'en' ? 'selected' : '' }}>{{ __('admin.english') }}</option>
                        </select>
                    </div>

                    <div class="form-control w-full sm:w-32">
                        <label class="label">
                            <span class="label-text font-medium flex items-center gap-2">
                                {{__('admin.per_page')}}
                                @if($request->paginate && $request->paginate !== '10')
                                    <span class="badge badge-primary badge-sm">{{__('admin.active')}}</span>
                                @endif
                            </span>
                        </label>
                        <select name="paginate" class="select select-bordered focus:outline-none w-full sm:w-auto {{ $request->paginate && $request->paginate !== '10' ? 'select-primary' : '' }}">
                            <option value="10" {{ $request->paginate === '10' || !$request->paginate ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $request->paginate === '25' ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $request->paginate === '50' ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $request->paginate === '100' ? 'selected' : '' }}>100</option>
                        </select>
                    </div>

                    <div class="flex gap-2 w-full sm:w-auto">
                        <button type="submit" class="button w-full sm:w-auto">{{__('admin.search')}}</button>
                        <a href="{{ route('admin.translations.index') }}" class="button-outline w-full sm:w-auto text-center">{{__('admin.clear')}}</a>
                    </div>
                </form>

                <!-- Active Filters Display -->
                @php
                    $activeFilters = [];
                    if ($request->filled('title')) {
                        $activeFilters[] = ['label' => __('admin.search') . ': "' . $request->title . '"', 'param' => 'title'];
                    }
                    if ($request->filled('locale')) {
                        $activeFilters[] = ['label' => __('admin.language') . ': ' . ($request->locale === 'en' ? __('admin.english') : __('admin.arabic')), 'param' => 'locale'];
                    }
                    if ($request->paginate && $request->paginate !== '10') {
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
                                <a href="{{ route('admin.translations.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline ms-2">
                                    {{__('admin.clear_all')}}
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Stats Section -->

        <!-- Translations Table -->
        <div class="card bg-white shadow-sm mx-2 sm:mx-0">
            <div class="card-body p-0">
                @if($translationsValues->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-start font-semibold text-gray-700">{{__('admin.id')}}</th>
                                <th class="text-start font-semibold text-gray-700">{{__('admin.translation_key')}}</th>
                                <th class="text-start font-semibold text-gray-700">{{__('admin.translation_value')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.attributes_count')}}</th>
                                <th class="text-center font-semibold text-gray-700">{{__('admin.actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($translationsValues as $translation)
                            <tr class="hover">
                                <td class="font-medium">#{{ $translation->id }}</td>
                                <td class="font-medium">{{ $translation->translationKey->key }}</td>
                                <td class="max-w-xs">
                                    <span class="block truncate" title="{{ $translation->value }}">
                                        {{ Str::limit($translation->value, 50) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-outline">{{ $translation->number_of_attributes }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="showEditModal({{ $translation->id }}, '{{ $translation->translationKey->key }}', '{{ addslashes($translation->value) }}', '{{ $translation->locale }}', {{ $translation->number_of_attributes }})"
                                                class="button-outline button-sm" title="{{__('admin.edit')}}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button onclick="showDeleteModal({{ $translation->translationKey->id }}, '{{ $translation->translationKey->key }}')"
                                                class="button-outline button-sm text-error hover:bg-error hover:text-white" title="{{__('admin.delete')}}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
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
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_translations_found')}}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{__('admin.get_started_by_creating_translations')}}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Pagination -->
        @if($translationsValues->hasPages())
            <div class="mt-8 mx-2 sm:mx-0">
                <div class="card bg-white shadow-sm">
                    <div class="card-body p-4 sm:p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                            <!-- Pagination Info -->
                            <div class="text-xs sm:text-sm text-gray-500 text-center sm:text-start">
                                {{__('admin.showing')}} {{ $translationsValues->firstItem() ?? 0 }} {{__('admin.to')}} {{ $translationsValues->lastItem() ?? 0 }}
                                {{__('admin.of')}} {{ $translationsValues->total() }} {{__('admin.results')}}
                            </div>

                            <!-- Custom Pagination Links -->
                            <div class="flex justify-center">
                                {{ $translationsValues->appends(request()->query())->links('vendor.pagination.custom') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

<!-- Edit Translation Modal -->
<div id="editModal" class="modal">
    <div class="modal-box max-w-2xl">
        <h3 class="font-bold text-lg mb-4">{{__('admin.edit_translation')}}</h3>

        <form method="POST" action="" id="editForm">
            @csrf
            @method('PUT')

            <div class="form-control mb-4">
                <label class="label">
                    <span class="label-text font-medium">{{__('admin.translation_key')}}</span>
                </label>
                <input type="text" id="editKey" disabled class="input input-bordered w-full" readonly>
            </div>

            <div class="form-control mb-4">
                <label class="label">
                    <span class="label-text font-medium">{{__('admin.translation_value')}}</span>
                </label>
                <textarea id="editValue" name="value" class="textarea textarea-bordered w-full h-32" placeholder="{{__('admin.enter_translation_value')}}"></textarea>
                <div class="text-sm text-gray-500 mt-1">
                    <div class="mb-2">
                        {{__('admin.translation_attributes_note')}}: <span id="attributesCount" class="font-medium">0/0</span>
                    </div>
                    <div class="text-xs bg-gray-100 p-2 rounded">
                        <strong>{{__('admin.example')}}:</strong> <code class="bg-white px-1 rounded">::name::</code> <code class="bg-white px-1 rounded">::email::</code> <code class="bg-white px-1 rounded">::count::</code>
                    </div>
                </div>
            </div>

            <div class="modal-action">
                <button type="button" onclick="closeEditModal()" class="button-outline">{{__('admin.cancel')}}</button>
                <button type="submit" class="button">{{__('admin.save_changes')}}</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Translation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-box w-11/12 max-w-md">
        <h3 class="text-lg font-bold text-gray-900 mb-4">{{__('admin.delete_translation')}}</h3>

        <div class="space-y-4">
            <div class="p-3 bg-error/10 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-error me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <span class="text-error font-medium">{{__('admin.danger')}}</span>
                </div>
                <p class="text-sm text-gray-700 mt-2">
                    {{__('admin.are_you_sure_you_want_to_delete')}} <strong id="deleteTranslationKey"></strong>?
                </p>
                <p class="text-sm text-red-600 mt-2 font-medium">
                    {{__('admin.this_will_delete_all_translations_for_this_key')}}
                </p>
                <p class="text-sm text-gray-600 mt-2">
                    {{__('admin.this_action_cannot_be_undone')}}
                </p>
            </div>
        </div>

        <div class="modal-action mt-6">
            <button type="button" onclick="closeDeleteModal()" class="button-outline">{{__('admin.cancel')}}</button>
            <button type="button" onclick="confirmDelete()" id="confirmDeleteBtn" class="button bg-error hover:bg-red-600 text-white border-error">
                <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                {{__('admin.delete_translation')}}
            </button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeDeleteModal()"></div>
</div>

<script>
let expectedAttributesCount = 0;

function showEditModal(id, key, value, locale, attributesCount) {
    expectedAttributesCount = attributesCount;

    // Open modal first
    document.getElementById('editModal').classList.add('modal-open');

    // Now set values (modal should be visible now)
    const editKey = document.getElementById('editKey');
    const editValue = document.getElementById('editValue');
    const editForm = document.getElementById('editForm');

    if (editKey) editKey.value = key;
    if (editValue) editValue.value = value;
    if (editForm) editForm.action = `/translations/${id}`;

    // Update count immediately with current value
    updateAttributesCount();
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('modal-open');
}

function updateAttributesCount() {
    const textarea = document.getElementById('editValue');
    const countElement = document.getElementById('attributesCount');

    if (!textarea || !countElement) return;

    const colonCount = Math.floor((textarea.value.match(/:/g) || []).length / 4);
    countElement.textContent = colonCount + '/' + expectedAttributesCount;

    // Color coding: green if matches, red if not
    if (colonCount === expectedAttributesCount) {
        countElement.className = 'font-medium text-green-600';
    } else {
        countElement.className = 'font-medium text-red-600';
    }
}

// Delete modal functionality
let deleteTranslationId = null;

function showDeleteModal(id, key) {
    deleteTranslationId = id;
    document.getElementById('deleteTranslationKey').textContent = key;

    document.getElementById('deleteModal').classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('modal-open');
    document.body.style.overflow = 'auto';
    deleteTranslationId = null;
}

function confirmDelete() {
    if (!deleteTranslationId) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/translations/${deleteTranslationId}`;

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

// Update attributes count as user types
document.addEventListener('DOMContentLoaded', function() {
    const editValue = document.getElementById('editValue');
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');

    if (editValue) {
        editValue.addEventListener('input', updateAttributesCount);
    }

    // Close modals when clicking outside
    if (editModal) {
        editModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
    }

    if (deleteModal) {
        deleteModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    }
});

// Close delete modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && document.getElementById('deleteModal').classList.contains('modal-open')) {
        closeDeleteModal();
    }
});
</script>

@endsection
