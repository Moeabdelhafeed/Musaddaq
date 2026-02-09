<?php

namespace App\Http\Controllers\Admin\Contract;

use App\Http\Controllers\Controller;
use App\Models\PaymentTerm;
use Illuminate\Http\Request;

class PaymentTermController extends Controller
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
            'status' => 'nullable|string|in:null,active,inactive',
        ]);
        
        $query = PaymentTerm::query();
    
        // Filter by title
        if ($request->title) {
            $query->where('name', 'like', '%' . $request->title . '%') ->orWhere('name_ar', 'like', '%' . $request->title . '%');
        }

        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active');
        }

        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
        $paginate = $request->paginate ?? 10;
        $paymentTerms = $query->paginate($paginate);
        $stats = PaymentTerm::all();
        return view('admin.paymentterms.index', compact('paymentTerms', 'request', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'status' => 'required|boolean',
        ]);
        
        PaymentTerm::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'duration' => $request->duration,
            'status' => $request->status,
        ]);
        return redirect()->route('admin.paymentterms.index')
            ->with('success', __('admin.paymentterm_created_successfully'));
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
            'name' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'status' => 'required|boolean',
        ]);
        
        PaymentTerm::findOrFail($id)->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'duration' => $request->duration,
            'status' => $request->status,
        ]);
        return redirect()->route('admin.paymentterms.index')
            ->with('success', __('admin.paymentterm_updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        PaymentTerm::findOrFail($id)->delete();
        return redirect()->route('admin.paymentterms.index')
            ->with('success', __('admin.paymentterm_deleted_successfully'));
    }
}
