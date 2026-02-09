@extends('layouts.app')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - ' . $page->title_ar : env('APP_NAME_EN') . ' - ' . $page->title)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
/* Ensure Quill content displays properly with Tailwind */
#contentViewEn, #contentViewAr {
    /* Apply Quill's prose styles */
}
#contentViewEn ol, #contentViewAr ol {
    list-style-type: decimal;
    margin-left: 1.5rem;
    padding-left: 0;
}
#contentViewEn ul, #contentViewAr ul {
    list-style-type: disc;
    margin-left: 1.5rem;
    padding-left: 0;
}
#contentViewEn li, #contentViewAr li {
    margin-bottom: 0.25rem;
}
</style>
@endsection

@section('content')



<div class="min-h-screen bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-80  bg-white shadow-lg border-r border-gray-200 flex flex-col">
            <!-- Header -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-900">{{__('admin.pages')}}</h2>
                    <a href="{{ route('admin.pages.create') }}" class="button btn-sm">
                        <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        {{__('admin.add_new')}}
                    </a>
                </div>
            </div>

            <!-- Search -->
            <div class="p-4 border-b border-gray-200">
                <div class="relative">
                    <input type="text"
                           id="pageSearch"
                           placeholder="{{__('admin.search_pages')}}"
                           class="input input-bordered w-full ps-10">

                </div>
            </div>

            <!-- Pages List -->
            <div class="flex-1 overflow-y-auto">
                <div id="pagesList" class="divide-y divide-gray-200">
                    @php
                        $pages = \App\Models\Page::orderBy('created_at', 'desc')->get();
                    @endphp
                    @forelse($pages as $p)
                        <a href="{{ route('admin.pages.show', $p->id) }}"
                            class="block {{ $p->id == request()->route('id') ? ' border-s-4 border-b-0 border-web-secondary/50' : '' }} p-4 hover:bg-gray-50 transition-colors"
                           data-page-id="{{ $p->id }}">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">
                                        {{ session('locale') == 'ar' ? $p->title_ar : $p->title }}
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-1">/{{ $p->slug }}</p>
                                </div>
                                <div class="flex items-center ml-2">
                                    @if($p->status)
                                        <div class="w-2 h-2 bg-green-500 rounded-full" title="{{__('admin.active')}}"></div>
                                    @else
                                        <div class="w-2 h-2 bg-gray-300 rounded-full" title="{{__('admin.inactive')}}"></div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{__('admin.no_pages_found')}}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{__('admin.get_started_by_creating_a_new_page')}}</p>
                            <div class="mt-6">
                                <a href="{{ route('admin.pages.create') }}" class="button mx-auto">
                                    {{__('admin.add_new_page')}}
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <div class="w-full max-w-7xl mx-auto p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                        {{ session('locale') == 'ar' ? $page->title_ar : $page->title }}
                    </h1>
                    <p class="text-gray-600 mt-2">{{__('admin.page_details_and_content')}}</p>
                    <div class="flex items-center gap-2 mt-2">
                       
                        @if($page->status)
                            <div class="badge badge-success gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                {{__('admin.active')}}
                            </div>
                        @else
                            <div class="badge badge-error gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                {{__('admin.inactive')}}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.pages.edit', $page->id) }}" class="button w-full sm:w-auto flex items-center justify-center">
                        <svg class="w-5 h-5 me-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>{{__('admin.edit')}}</span>
                    </a>
                    <button onclick="showDeleteModal({{ $page->id }}, '{{ session('locale') == 'ar' ? $page->title_ar : $page->title }}')" class="button-outline w-full sm:w-auto text-error hover:bg-error hover:text-white flex items-center justify-center">
                        <svg class="w-5 h-5 me-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span>{{__('admin.delete')}}</span>
                    </button>
                 
                </div>
            </div>
        </div>

        <!-- Content -->
        <div id="viewContent" class="space-y-8">
            <!-- Basic Information -->
            <div class="card bg-white shadow-sm">
                <div class="card-body">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{__('admin.basic_information')}}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">{{__('admin.id')}}</label>
                            <p class="font-mono text-sm text-gray-900">#{{ $page->id }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">{{__('admin.slug')}}</label>
                            <p class="font-mono text-sm text-blue-600">{{ $page->slug }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">{{__('admin.status')}}</label>
                            <p class="text-sm">
                                @if($page->status)
                                    <span class="text-success">{{__('admin.active')}}</span>
                                @else
                                    <span class="text-error">{{__('admin.inactive')}}</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">{{__('admin.created_at')}}</label>
                            <p class="text-sm text-gray-600">{{ $page->created_at_local }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-500">{{__('admin.updated_at')}}</label>
                            <p class="text-sm text-gray-600">{{ $page->updated_at_local }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- English Content -->
            <div class="card bg-white shadow-sm">
                <div class="card-body">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{__('admin.content')}} ({{__('admin.english')}})</h3>
                    <div class="prose prose-sm max-w-none">
                        <div id="contentViewEn" class="text-gray-900">{!! $page->content !!}</div>
                    </div>
                </div>
            </div>

            <!-- Arabic Content -->
            <div class="card bg-white shadow-sm">
                <div class="card-body">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{__('admin.content')}} ({{__('admin.arabic')}})</h3>
                    <div class="prose prose-sm max-w-none" dir="rtl">
                        <div id="contentViewAr" class="text-gray-900">{!! $page->content_ar !!}</div>
                    </div>
                </div>
            </div>
        </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Page Modal -->
<div id="deletePageModal" class="modal">
    <div class="modal-box w-11/12 max-w-md">
        <h3 class="text-lg font-bold text-gray-900 mb-4">{{__('admin.delete_page')}}</h3>

        <div class="space-y-4">
            <p class="text-gray-700">
                {{__('admin.are_you_sure_you_want_to_delete')}} <strong id="deletePageName"></strong>?
            </p>

            <div id="associatedItemsWarning" class="p-3 bg-warning/10 outline-warning rounded-lg h-max">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-warning me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <span class="text-warning font-medium">{{__('admin.warning')}}</span>
                </div>
                <p class="text-sm text-gray-700 mt-2">
                    {{__('admin.this_action_will_permanently_delete_this_page')}}
                </p>
            </div>
        </div>

        <div class="modal-action mt-6">
            <button type="button" onclick="closeDeleteModal()" class="button-outline">{{__('admin.cancel')}}</button>
            <button type="button" onclick="confirmDelete()" id="confirmDeleteBtn" class="button bg-error hover:bg-red-600 text-white border-error">
                <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                {{__('admin.delete_page')}}
            </button>
        </div>
    </div>
    <div class="modal-backdrop" onclick="closeDeleteModal()"></div>
</div>

<script>
// Delete modal functionality
let deletePageId = null;

function showDeleteModal(pageId, pageName) {
    deletePageId = pageId;
    document.getElementById('deletePageName').textContent = pageName;

    document.getElementById('deletePageModal').classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deletePageModal').classList.remove('modal-open');
    document.body.style.overflow = 'auto';
    deletePageId = null;
}

function confirmDelete() {
    if (!deletePageId) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/pages/destroy/${deletePageId}`;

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
    if (event.key === 'Escape' && document.getElementById('deletePageModal').classList.contains('modal-open')) {
        closeDeleteModal();
    }
});

// Sidebar search functionality
document.getElementById('pageSearch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const pageItems = document.querySelectorAll('#pagesList a[data-page-id]');

    pageItems.forEach(item => {
        const title = item.querySelector('h3').textContent.toLowerCase();
        const slug = item.querySelector('p').textContent.toLowerCase();

        if (title.includes(searchTerm) || slug.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>

@endsection
