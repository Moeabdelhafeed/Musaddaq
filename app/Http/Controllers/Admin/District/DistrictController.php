<?php

namespace App\Http\Controllers\Admin\District;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Governorate;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
            'governorate_id' => 'nullable|integer|exists:governorates,id',
            'status' => 'nullable|string|in:null,active,inactive',
            'no_governorate' => 'nullable|boolean',
        ]);
    
        $query = District::query();
    
        // Filter by title
        if ($request->title) {
            $query->where('name', 'like', '%' . $request->title . '%') ->orWhere('name_ar', 'like', '%' . $request->title . '%');
        }

        if ($request->governorate_id) {
            $query->where('governorate_id', $request->governorate_id);
        }

        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }

        if ($request->no_governorate) {
            $query->whereNull('governorate_id');
        }
    
        // Sort by created_at
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
    
        // Pagination
        $paginate = $request->paginate ?? 10;
        $districts = $query->paginate($paginate);
        $stats = District::all();
        $governorates = Governorate::all();
    
        // Return view with compact 
        return view('admin.district.index', compact('districts', 'request', 'stats', 'governorates'));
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
            'name' => 'required|string|max:255|unique:districts,name',
            'name_ar' => 'required|string|max:255|unique:districts,name_ar',
            'governorate_id' => 'required|integer|exists:governorates,id',
            'status' => 'required|boolean',
        ]);
        
        District::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'governorate_id' => $request->governorate_id,
            'status' => $request->status,
        ]);
        
        return redirect()->route('admin.districts.index')
         
            ->with('success', __('admin.district_created_successfully'));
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
            'name' => 'required|string|max:255|unique:districts,name,' . $id,
            'name_ar' => 'required|string|max:255|unique:districts,name_ar,' . $id,
            'governorate_id' => 'required|integer|exists:governorates,id',
            'status' => 'required|boolean',
        ]);

        $district = District::findOrFail($id);
        
        $district->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'governorate_id' => $request->governorate_id,
            'status' => $request->status,
        ]);
        
       
        return redirect()->route('admin.districts.index')
            
            ->with('success', __('admin.district_updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        District::find($id)->delete();

        return redirect()->route('admin.districts.index', $request->all())
            ->with('success', __('admin.district_deleted_successfully'));
    }
}
