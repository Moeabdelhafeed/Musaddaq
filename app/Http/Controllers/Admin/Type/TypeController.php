<?php

namespace App\Http\Controllers\Admin\Type;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:null,active,inactive',
        ]);

        $query = Type::query();

        // Filter by title
        if ($request->filled('title')) {
            $query->where('name', 'like', '%' . $request->title . '%') ->orWhere('name_ar', 'like', '%' . $request->title . '%');
        }

        // Sort by created_at
        $query->orderBy('created_at', $request->input('sort', 'desc'));

        // Filter by status only if not "null"
        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }

        // Pagination
        $types = $query->paginate($request->input('paginate', 10))
                              ->appends($request->all()); // <-- keeps query params in pagination links

        $stats = Type::all();

        return view('admin.type.index', compact('types', 'request', 'stats'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:types,name',
            'name_ar' => 'required|string|max:255|unique:types,name_ar',
            'status' => 'required|boolean',
        ]);

        Type::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.types.index')
            ->with('success', __('admin.type_created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:types,name,' . $id,
            'name_ar' => 'required|string|max:255|unique:types,name_ar,' . $id,
            'status' => 'required|boolean',
        ]);

        $type = Type::findOrFail($id);

        $type->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.types.index')
            ->with('success', __('admin.type_updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {

        Type::find($id)->delete();
        return redirect()->route('admin.types.index', $request->all())

            ->with('success', __('admin.type_deleted_successfully'));
    }
}
