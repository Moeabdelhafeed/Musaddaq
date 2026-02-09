@extends('layouts.app')

@section('title',  session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.pages') : env('APP_NAME_EN') . ' - ' . __('admin.pages'))

@section('content')

<div class="min-h-screen bg-gray-50">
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

    <!-- Main Layout -->
    <div class="flex h-screen">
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
                    @forelse($pages as $p)
                        <a href="{{ route('admin.pages.show', $p->id) }}"
                           class="block p-4 hover:bg-gray-50 transition-colors {{ request()->route('id') == $p->id ? 'border-s-4 border-b-0 border-web-secondary/50' : '' }}"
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

            <!-- Pagination -->
            @if($pages->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $pages->appends(request()->query())->links('vendor.pagination.simple-tailwind') }}
                </div>
            @endif
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Content will be loaded here via AJAX or direct navigation -->
            <div id="pageContent" class="flex-1 p-8">
                <div class="text-center py-20">
                    <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">{{__('admin.select_a_page_to_view')}}</h3>
                    <p class="mt-2 text-gray-500">{{__('admin.choose_a_page_from_the_sidebar_to_start_editing')}}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Sidebar search functionality
document.getElementById('pageSearch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const pageItems = document.querySelectorAll('#pagesList > a');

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

// Highlight active page in sidebar
document.addEventListener('DOMContentLoaded', function() {
    const currentUrl = window.location.href;
    const pageLinks = document.querySelectorAll('#pagesList a');

    pageLinks.forEach(link => {
        if (currentUrl.includes(link.getAttribute('href'))) {
            link.classList.add('bg-blue-50', 'border-r-4', 'border-blue-500');
        }
    });
});
</script>

@endsection
