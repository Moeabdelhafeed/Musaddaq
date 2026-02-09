<?php

namespace App\Http\Controllers\Admin\Village;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;

class VillageController extends Controller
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
            'district_id' => 'nullable|integer|exists:districts,id',
           'status' => 'nullable|string|in:null,active,inactive',
            'no_district' => 'nullable|boolean',
        ]);
        $query = Village::query();
        if ($request->title) {
            $query->where('name', 'like', '%' . $request->title . '%') ->orWhere('name_ar', 'like', '%' . $request->title . '%');
        }
        if ($request->district_id) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }
        if ($request->no_district) {
            $query->whereNull('district_id');
        }
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
        $paginate = $request->paginate ?? 10;
        $villages = $query->paginate($paginate);
        $stats = Village::all();
        $districts = District::all();
        return view('admin.village.index', compact('villages', 'request', 'stats', 'districts'));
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
            'name' => 'required|string|max:255|unique:villages,name',
            'name_ar' => 'required|string|max:255|unique:villages,name_ar',
            'district_id' => 'required|integer|exists:districts,id',
            'status' => 'required|boolean',
        ]);
        Village::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'district_id' => $request->district_id,
            'status' => $request->status,
        ]);
        return redirect()->route('admin.villages.index')
            ->with('success', __('admin.village_created_successfully'), $request->all());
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
            'name' => 'required|string|max:255|unique:villages,name,' . $id,
            'name_ar' => 'required|string|max:255|unique:villages,name_ar,' . $id,
            'district_id' => 'required|integer|exists:districts,id',
            'status' => 'required|boolean',
        ]);

        $village = Village::find($id);
        $village->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'district_id' => $request->district_id,
            'status' => $request->status,
        ]);

      
        
        return redirect()->route('admin.villages.index')
            ->with('success', __('admin.village_updated_successfully'), $request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        Village::find($id)->delete();
        return redirect()->route('admin.villages.index', $request->all())
            ->with('success', __('admin.village_deleted_successfully'), $request->all());
    }
}
