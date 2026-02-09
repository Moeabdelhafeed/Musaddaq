<?php

namespace App\Http\Controllers\Admin\Pages;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PagesController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:null,active,inactive',
        ]);

        $query = Page::query();

        // Filter by title
        if ($request->title) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->title . '%')
                  ->orWhere('title_ar', 'like', '%' . $request->title . '%');
            });
        }

        // Filter by slug
        if ($request->slug) {
            $query->where('slug', 'like', '%' . $request->slug . '%');
        }

        // Filter by status
        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }

        // Sort by created_at
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);

        // Pagination
        $paginate = $request->paginate ?? 10;
        $pages = $query->paginate($paginate);

        // Get statistics
        $stats = Page::all();

        return view('admin.pages.index', compact('pages', 'request', 'stats'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'content' => 'required|string',
            'content_ar' => 'required|string',
            'status' => 'required|boolean',
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('pages', 'slug')
            ],
        ]);

        Page::create([
            'slug' => $request->slug,
            'title' => $request->title,
            'title_ar' => $request->title_ar,
            'content' => $request->content,
            'content_ar' => $request->content_ar,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.pages.index')
            ->with('success', __('admin.page_created_successfully'));
    }

    public function show($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.show', compact('page'));
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'content' => 'required|string',
            'content_ar' => 'required|string',
            'status' => 'required|boolean',
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('pages', 'slug')->ignore($id)
            ],
        ]);

        $page->update([
            'slug' => $request->slug,
            'title' => $request->title,
            'title_ar' => $request->title_ar,
            'content' => $request->content,
            'content_ar' => $request->content_ar,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.pages.index')
            ->with('success', __('admin.page_updated_successfully'));
    }

    public function destroy(Request $request, $id)
    {
        Page::find($id)->delete();

        return redirect()->route('admin.pages.index', $request->all())
            ->with('success', __('admin.page_deleted_successfully'));
    }

    // AJAX method to generate slug from title
    public function generateSlug(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;

        // Ensure unique slug
        while (Page::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return response()->json(['slug' => $slug]);
    }
}
