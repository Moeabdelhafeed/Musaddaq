<?php

namespace App\Http\Controllers\Admin\Contract;

use App\Http\Controllers\Controller;
use App\Models\AssetType;
use App\Models\Contract;
use App\Models\District;
use App\Models\Governorate;
use App\Models\Neighborhood;
use App\Models\PaymentTerm;
use App\Models\Plot;
use App\Models\Type;
use App\Models\Village;
use Illuminate\Http\Request;

class ContarctController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'governorate_id' => 'nullable|integer|exists:governorates,id',
            'district_id' => 'nullable|integer|exists:districts,id',
            'village_id' => 'nullable|integer|exists:villages,id',
            'plot_id' => 'nullable|integer|exists:plots,id',
            'neighborhood_id' => 'nullable|integer|exists:neighborhoods,id',
            'asset_type_id' => 'nullable|integer|exists:asset_types,id',
            'type_id' => 'nullable|integer|exists:types,id',
            'start_date' => 'nullable|date',
            'duration_years' => 'nullable|integer|min:1|max:10',
            'duration_months' => 'nullable|integer|min:1|max:11',
            'payment_term_id' => 'nullable|integer|exists:payment_terms,id',
            'payment_amount' => 'nullable|numeric',
            'status' => 'nullable|string|in:null,pending,not_started,active,declined,terminated,completed',
            'paginate' => 'nullable|integer|min:1',
        ]);

        $query = Contract::query()->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'type', 'paymentTerm', 'terminate', 'reason', 'payments');


        if ($request->title) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('owner', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->title . '%')
                        ->orWhere('name_ar', 'like', '%' . $request->title . '%')
                        ->orWhere('national_id', 'like', '%' . $request->title . '%')
                        ->orWhere('phone_number', 'like', '%' . $request->title . '%');
                })
                    ->orWhereHas('tenant', function ($q) use ($request) {
                        $q->where('name', 'like', '%' . $request->title . '%')
                            ->orWhere('name_ar', 'like', '%' . $request->title . '%')
                            ->orWhere('national_id', 'like', '%' . $request->title . '%')
                            ->orWhere('phone_number', 'like', '%' . $request->title . '%');
                    })
                    ->orWhere('owner_phone_number', 'like', '%' . $request->title . '%')
                    ->orWhere('tenant_phone_number', 'like', '%' . $request->title . '%')
                    ->orWhere('asset_number', 'like', '%' . $request->title . '%')
                    ->orWhere('exact_location', 'like', '%' . $request->title . '%');
            });
        }


        if ($request->governorate_id) {
            $query->where('governorate_id', $request->governorate_id);
        }
        if ($request->district_id) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->village_id) {
            $query->where('village_id', $request->village_id);
        }
        if ($request->plot_id) {
            $query->where('plot_id', $request->plot_id);
        }
        if ($request->neighborhood_id) {
            $query->where('neighborhood_id', $request->neighborhood_id);
        }
        if ($request->asset_type_id) {
            $query->where('asset_type_id', $request->asset_type_id);
        }
        if ($request->type_id) {
            $query->where('type_id', $request->type_id);
        }
        if ($request->start_date) {
            $query->whereDate('start_date', $request->start_date);
        }
        if ($request->duration_years || $request->duration_months) {
            // Filter contracts where duration equals the selected number of years (converted to months)
            $totalMonths = $request->duration_years * 12 + $request->duration_months;

            $query->where('duration', $totalMonths);
        }


        if ($request->payment_term_id) {
            $query->where('payment_term_id', $request->payment_term_id);
        }
        if ($request->payment_amount) {
            $query->where('payment_amount', $request->payment_amount);
        }
        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status);
        }




        // Sort by created_at
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);

        // Pagination
        $paginate = $request->paginate ?? 10;
        $contracts = $query->paginate($paginate);

        // Return view with compact
        $stats = Contract::all();
        $governorates = Governorate::all();
        $districts = District::all();
        $villages = Village::all();
        $plots = Plot::all();
        $neighborhoods = Neighborhood::all();
        $assetTypes = AssetType::all();
        $types = Type::all();
        $paymentTerms = PaymentTerm::all();
        return view('admin.contracts.index', compact('contracts', 'request', 'stats', 'governorates', 'districts', 'villages', 'plots', 'neighborhoods', 'assetTypes', 'types', 'paymentTerms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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



}
