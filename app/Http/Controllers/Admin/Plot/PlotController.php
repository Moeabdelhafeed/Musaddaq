<?php

namespace App\Http\Controllers\Admin\plot;

use App\Http\Controllers\Controller;
use App\Models\Plot;
use App\Models\Village;
use Illuminate\Http\Request;

class PlotController extends Controller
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
            'village_id' => 'nullable|integer|exists:villages,id',
            'status' => 'nullable|string|in:null,active,inactive',
            'no_village' => 'nullable|boolean',
        ]);
        $query = Plot::query();
        if ($request->title) {
            $query->where('name', 'like', '%' . $request->title . '%') ->orWhere('name_ar', 'like', '%' . $request->title . '%');
        }
        if ($request->village_id) {
            $query->where('village_id', $request->village_id);
        }
        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }
        if ($request->no_village) {
            $query->whereNull('village_id');
        }
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
        $paginate = $request->paginate ?? 10;
        $plots = $query->paginate($paginate);
        $stats = Plot::all();
        $villages = Village::all();
        return view('admin.plot.index', compact('plots', 'request', 'stats', 'villages'));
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
            'name' => 'required|string|max:255|unique:plots,name',
            'name_ar' => 'required|string|max:255|unique:plots,name_ar',
            'village_id' => 'required|integer|exists:villages,id',
            'status' => 'required|boolean',
        ]);
        Plot::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'village_id' => $request->village_id,
            'status' => $request->status,
        ]);
        return redirect()->route('admin.plots.index')
            ->with('success', __('admin.plot_created_successfully'), $request->all());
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
            'name' => 'required|string|max:255|unique:plots,name,' . $id,
            'name_ar' => 'required|string|max:255|unique:plots,name_ar,' . $id,
            'village_id' => 'required|integer|exists:villages,id',
            'status' => 'required|boolean',
        ]);

        $plot = Plot::find($id);
        $plot->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'village_id' => $request->village_id,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.plots.index')
            ->with('success', __('admin.plot_updated_successfully'), $request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        Plot::find($id)->delete();
        return redirect()->route('admin.plots.index', $request->all())
            ->with('success', __('admin.plot_deleted_successfully'), $request->all());
    }
}
