<?php

namespace App\Http\Controllers\Admin\AssetTypes;

use App\Http\Controllers\Controller;
use App\Models\AssetType;
use Illuminate\Http\Request;

class AssetTypesController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:null,active,inactive',
        ]);
    
        $query = AssetType::query();
    
        // Filter by title
        if ($request->title) {
            $query->where('name', 'like', '%' . $request->title . '%') ->orWhere('name_ar', 'like', '%' . $request->title . '%');
        }

        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }

            
        // Sort by created_at
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
    
        // Pagination
        $paginate = $request->paginate ?? 10;
        $assettypes = $query->paginate($paginate);
        $stats = AssetType::all();
    
        // Return view with compact 
        return view('admin.assettypes.index', compact('assettypes', 'request', 'stats'));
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
            'name' => 'required|string|max:255|unique:asset_types,name',
            'name_ar' => 'required|string|max:255|unique:asset_types,name_ar',
            'status' => 'required|boolean',
        ]);
        
        AssetType::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'status' => $request->status,
        ]);
        
        return redirect()->route('admin.assettypes.index')
         
            ->with('success', __('admin.assettype_created_successfully'));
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
            'name' => 'required|string|max:255|unique:asset_types,name,' . $id,
            'name_ar' => 'required|string|max:255|unique:asset_types,name_ar,' . $id,
            'status' => 'required|boolean',
        ]);

        $assettype = AssetType::findOrFail($id);
        
        $assettype->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'status' => $request->status,
        ]);
        
       
        return redirect()->route('admin.assettypes.index')
            
            ->with('success', __('admin.assettype_updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        AssetType::find($id)->delete();

        return redirect()->route('admin.assettypes.index', $request->all())
            ->with('success', __('admin.assettype_deleted_successfully'));
    }
}
