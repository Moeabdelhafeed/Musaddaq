@extends('layouts.app')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - ' . __('admin.edit_page') : env('APP_NAME_EN') . ' - ' . __('admin.edit_page'))

@section('head')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
@endsection

@section('content')

<div class="min-h-screen bg-gray-50">
    <div class="flex w-full h-screen">
        <!-- Sidebar -->
        <div class="w-80 bg-white shadow-lg border-r border-gray-200 flex flex-col">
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
                           class="block {{ $p->id == request()->route('id') ? 'border-s-4 border-b-0 border-web-secondary/50' : '' }} p-4 hover:bg-gray-50 transition-colors"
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

    <div class=" mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{__('admin.edit_page')}}</h1>
                    <p class="text-gray-600 mt-2">{{__('admin.update_page_information_and_content')}}</p>
                </div>
                <div class="flex gap-2">

                    <a href="{{ route('admin.pages.show', $page->id) }}" class="button-outline w-full sm:w-auto text-center flex items-center justify-center">
                        <svg class="w-5 h-5 me-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>{{__('admin.back_to_pages')}}</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="card bg-white shadow-sm">
            <div class="card-body p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.pages.update', $page->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Title (English) -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">{{__('admin.title')}} ({{__('admin.english')}}) <span class="text-error">*</span></span>
                        </label>
                        <input type="text"
                               name="title"
                               id="title"
                               placeholder="{{__('admin.enter_page_title_in_english')}}"
                               class="input input-bordered w-full @error('title') input-error @enderror"
                               value="{{ old('title', $page->title) }}"
                               required>
                        @error('title')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <!-- Title (Arabic) -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">{{__('admin.title')}} ({{__('admin.arabic')}}) <span class="text-error">*</span></span>
                        </label>
                        <input type="text"
                               name="title_ar"
                               id="title_ar"
                               placeholder="{{__('admin.enter_page_title_in_arabic')}}"
                               class="input input-bordered w-full @error('title_ar') input-error @enderror"
                               value="{{ old('title_ar', $page->title_ar) }}"
                               dir="rtl"
                               required>
                        @error('title_ar')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">{{__('admin.slug')}} <span class="text-error">*</span></span>
                        </label>
                        <div class="flex gap-2">
                            <input type="text"
                                   name="slug"
                                   id="slug"
                                   placeholder="{{__('admin.enter_page_slug')}}"
                                   class="input input-bordered flex-1 @error('slug') input-error @enderror"
                                   value="{{ old('slug', $page->slug) }}"
                                   required>
                            <button type="button" onclick="generateSlug()" class="button-outline">{{__('admin.generate_slug')}}</button>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">{{__('admin.slug_help_text')}}</div>
                        @error('slug')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <!-- Content (English) -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">{{__('admin.content')}} ({{__('admin.english')}}) <span class="text-error">*</span></span>
                        </label>
                        <div id="editor" dir="ltr" class="min-h-[200px] h-max border border-gray-300 rounded-lg @error('content') border-error @enderror"></div>
                        <input type="hidden" name="content" id="content_input">
                        @error('content')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <!-- Content (Arabic) -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">{{__('admin.content')}} ({{__('admin.arabic')}}) <span class="text-error">*</span></span>
                        </label>
                        <div id="editor_ar" dir="ltr" class="min-h-[200px] h-max border border-gray-300 rounded-lg @error('content_ar') border-error @enderror"></div>
                        <input type="hidden" name="content_ar" id="content_ar_input">
                        @error('content_ar')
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
                            <option value="1" {{ old('status', $page->status) == '1' ? 'selected' : '' }}>{{__('admin.active')}}</option>
                            <option value="0" {{ old('status', $page->status) == '0' ? 'selected' : '' }}>{{__('admin.inactive')}}</option>
                        </select>
                        @error('status')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                        <button type="submit" class="button w-full sm:w-auto flex items-center justify-center">
                            <svg class="w-5 h-5 me-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>{{__('admin.update_page')}}</span>
                        </button>
                        <a href="{{ route('admin.pages.index') }}" class="button-outline w-full sm:w-auto text-center flex items-center justify-center">{{__('admin.cancel')}}</a>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>

// Initialize Quill editors
const quill = new Quill('#editor', {
    theme: 'snow',
    placeholder: '{{ __("admin.enter_page_content_in_english") }}',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

            [{ 'size': ['small', false, 'large', 'huge'] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'script': 'sub'}, { 'script': 'super' }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            [{ 'align': [] }],
            ['blockquote', 'code-block'],
            ['link', 'image', 'video'],
            ['clean']
        ]
    }
});

const quillAr = new Quill('#editor_ar', {
    theme: 'snow',
    placeholder: '{{ __("admin.enter_page_content_in_arabic") }}',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

            [{ 'size': ['small', false, 'large', 'huge'] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'script': 'sub'}, { 'script': 'super' }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            [{ 'align': [] }],
            ['blockquote', 'code-block'],
            ['link', 'image', 'video'],
            ['clean']
        ]
    }
});

// Set initial content for edit mode
document.addEventListener('DOMContentLoaded', function() {
    // Set English content
    @if($page->content)
        quill.root.innerHTML = @json($page->content);
    @endif

    // Set Arabic content
    @if($page->content_ar)
        quillAr.root.innerHTML = @json($page->content_ar);
    @endif
});

// Function to update hidden inputs with editor content
function updateHiddenInputs() {
    const content = quill.root.innerHTML;
    const contentAr = quillAr.root.innerHTML;
    document.getElementById('content_input').value = content;
    document.getElementById('content_ar_input').value = contentAr;
}

// Update hidden inputs on every editor change
quill.on('text-change', updateHiddenInputs);
quillAr.on('text-change', updateHiddenInputs);

// Also update on form submission as backup
document.querySelector('form').addEventListener('submit', function(e) {
    updateHiddenInputs();
});

// Generate slug function
function generateSlug() {
    const title = document.getElementById('title').value;
    if (!title) {
        alert('{{ __("admin.please_enter_title_first") }}');
        return;
    }

    fetch('{{ route("admin.pages.generate-slug") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ title: title })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('slug').value = data.slug;
    })
    .catch(error => {
        console.error('Error generating slug:', error);
        alert('{{ __("admin.error_generating_slug") }}');
    });
}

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
