<?php

namespace App\Http\Controllers\Admin\Contract;

use App\Http\Controllers\Controller;
use App\Models\AssetType;
use App\Models\ContractTerm;
use Illuminate\Http\Request;

class ContractTermController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:null,active,inactive',
            'asset_type_id' => 'nullable|integer|exists:asset_types,id',
        ]);
    
        $query = ContractTerm::query();
    
        // Filter by title
        if ($request->title) {
            $query->where('term', 'like', '%' . $request->title . '%') ->orWhere('term_ar', 'like', '%' . $request->title . '%');
        }

        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }

        if ($request->asset_type_id) {
            $query->where('asset_type_id', $request->asset_type_id);
        }

        // Sort by created_at
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
        
        // Pagination
        $paginate = $request->paginate ?? 10;
        $contractterms = $query->paginate($paginate);
        $stats = ContractTerm::all();   
        $assetTypes = AssetType::all();
        // Return view with compact 
        return view('admin.contractterms.index', compact('contractterms', 'request', 'stats', 'assetTypes'));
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
            'term' => 'required|string|max:255|unique:contract_terms,term',
            'term_ar' => 'required|string|max:255|unique:contract_terms,term_ar',
            'status' => 'required|boolean',
            'asset_type_id' => 'required|integer|exists:asset_types,id',
        ]);
        
        ContractTerm::create([
            'term' => $request->term,
            'term_ar' => $request->term_ar,
            'status' => $request->status,
            'asset_type_id' => $request->asset_type_id,
        ]);
        
        return redirect()->route('admin.contractterms.index')
         
            ->with('success', __('admin.contractterm_created_successfully'));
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
            'term' => 'required|string|max:255|unique:contract_terms,term,' . $id,
            'term_ar' => 'required|string|max:255|unique:contract_terms,term_ar,' . $id,
            'status' => 'required|boolean',
            'asset_type_id' => 'required|integer|exists:asset_types,id',
        ]);

        $contractterm = ContractTerm::findOrFail($id);
        
        $contractterm->update([
            'term' => $request->term,
            'term_ar' => $request->term_ar,
            'status' => $request->status,
            'asset_type_id' => $request->asset_type_id,
        ]);
        
       
        return redirect()->route('admin.contractterms.index')
            
            ->with('success', __('admin.contractterm_updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        ContractTerm::find($id)->delete();

        return redirect()->route('admin.contractterms.index', $request->all())
            ->with('success', __('admin.contractterm_deleted_successfully'));
    }
}
