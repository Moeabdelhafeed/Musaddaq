<?php

namespace App\Http\Controllers\Admin\neighborhood;

use App\Http\Controllers\Controller;
use App\Models\Neighborhood;
use App\Models\Plot;
use Illuminate\Http\Request;

class NeighborhoodController extends Controller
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
            'plot_id' => 'nullable|integer|exists:plots,id',
'status' => 'nullable|string|in:null,active,inactive',
            'no_plot' => 'nullable|boolean',
        ]);
        $query = Neighborhood::query();
        if ($request->title) {
            $query->where('name', 'like', '%' . $request->title . '%') ->orWhere('name_ar', 'like', '%' . $request->title . '%');
        }
        if ($request->plot_id) {
            $query->where('plot_id', $request->plot_id);
        }
        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }
        if ($request->no_plot) {
            $query->whereNull('plot_id');
        }
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
        $paginate = $request->paginate ?? 10;
        $neighborhoods = $query->paginate($paginate);
        $stats = Neighborhood::all();
        $plots = Plot::all();
        return view('admin.neighborhood.index', compact('neighborhoods', 'request', 'stats', 'plots'));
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
            'name' => 'required|string|max:255|unique:neighborhoods,name',
            'name_ar' => 'required|string|max:255|unique:neighborhoods,name_ar',
            'plot_id' => 'required|integer|exists:plots,id',
            'status' => 'required|boolean',
        ]);
        Neighborhood::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'plot_id' => $request->plot_id,
            'status' => $request->status,
        ]);
        return redirect()->route('admin.neighborhoods.index')
            ->with('success', __('admin.neighborhood_created_successfully'), $request->all());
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
            'name' => 'required|string|max:255|unique:neighborhoods,name,' . $id,
            'name_ar' => 'required|string|max:255|unique:neighborhoods,name_ar,' . $id,
            'plot_id' => 'required|integer|exists:plots,id',
            'status' => 'required|boolean',
        ]);

        $neighborhood = Neighborhood::find($id);
        $neighborhood->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'plot_id' => $request->plot_id,
            'status' => $request->status,
        ]);

     

        return redirect()->route('admin.neighborhoods.index')
            ->with('success', __('admin.neighborhood_updated_successfully'), $request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        Neighborhood::find($id)->delete();
        return redirect()->route('admin.neighborhoods.index', $request->all())
            ->with('success', __('admin.neighborhood_deleted_successfully'), $request->all());
    }
}
