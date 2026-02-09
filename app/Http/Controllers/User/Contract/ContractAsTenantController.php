<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Requests;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Notifications\ContractAcceptedNotification;
use App\Notifications\ContractDeclinedNotification;

class ContractAsTenantController extends Controller
{
    public function getContractsAsTenant(Request $request)
    {
        $request->validate([
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:null,pending,active,declined,terminated,completed,terminating,not_started',
            'status_group' => 'nullable|string|in:active_contracts,inactive_contracts',
            'sort' => 'nullable|string|in:asc,desc',
        ]);

        $user = $request->user();

        $contracts = $user->contractsAsTenant()->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm');

        // Handle status_group parameter
        if ($request->status_group) {
            if ($request->status_group === 'active_contracts') {
                $contracts->whereIn('status', ['pending', 'active', 'not_started'])
                    ->whereDoesntHave('terminate');
            } elseif ($request->status_group === 'inactive_contracts') {
                $contracts->whereIn('status', ['declined', 'terminated', 'completed']);
            }
        }
        // Handle individual status parameter (only if status_group is not set)
        elseif ($request->status && $request->status !== 'null') {
            if ($request->status === 'terminating') {
                $contracts->whereHas('terminate', function ($q) {
                    $q->where(function ($q) {
                        $q->where('owner_terminated', true)
                            ->where('tenant_terminated', false);
                    })->orWhere(function ($q) {
                        $q->where('owner_terminated', false)
                            ->where('tenant_terminated', true);
                    });
                });
            } elseif ($request->status === 'active' || $request->status === 'not_started') {
                $contracts->where('status', $request->status)
                    ->whereDoesntHave('terminate');
            } else {
                $contracts->where('status', $request->status);
            }
        }

        $sort = $request->sort ?? 'desc';
        $contracts->orderBy('created_at', $sort);

        $paginate = $request->paginate;
        if (!$paginate) {
            $contracts = $contracts->get();
        } else {
            $contracts = $contracts->paginate($paginate);
        }

        $counts = [
            'pending' => $user->contractsAsTenant()->where('status', 'pending')->count(),
            'active' => $user->contractsAsTenant()->where('status', 'active')->whereDoesntHave('terminate')->count(),
            'not_started' => $user->contractsAsTenant()->where('status', 'not_started')->whereDoesntHave('terminate')->count(),
            'declined' => $user->contractsAsTenant()->where('status', 'declined')->count(),
            'terminated' => $user->contractsAsTenant()->where('status', 'terminated')->count(),
            'completed' => $user->contractsAsTenant()->where('status', 'completed')->count(),
            'terminating' => $user->contractsAsTenant()->whereHas('terminate', function ($q) {
                $q->where(function ($q) {
                    $q->where('owner_terminated', true)
                        ->where('tenant_terminated', false);
                })->orWhere(function ($q) {
                    $q->where('owner_terminated', false)
                        ->where('tenant_terminated', true);
                });
            })->count(),
        ];

        return ApiResponse::success([
            'contracts' => $contracts,
            'counts' => $counts
        ]);
    }

    public function getContractAsTenant(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
        ]);

        $contract = $request->user()->contractsAsTenant()->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm')->find($request->id);
        return ApiResponse::success($contract);
    }

    public function acceptContractAsTenant(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
            'tenant_signature' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = $request->user();

        $contract = $user->contractsAsTenant()->where('status', 'pending')->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm')->find($request->id);

        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        $today = Carbon::today()->toDateString();
        $start_date = Carbon::parse($contract->start_date)->toDateString();
        $end_date = Carbon::parse($contract->start_date)->addMonths($contract->duration)->toDateString();


        // Optional: prevent accepting expired contract
        if ($contract->status === 'declined') {
            return ApiResponse::error(__('api.contract_expired'));
        }

        if ($today < $start_date) {
            $contract->status = 'not_started';
        } elseif ($today >= $start_date && $today <= $end_date) {
            $contract->status = 'active';
        }

        $path = null;
        if ($request->hasFile('tenant_signature')) {
            $path = $request->file('tenant_signature')->store('contracts', 'public');
        }

        $contract->tenant_signature = $path;


        $contract->save();

        $paymentTerm = $contract->paymentTerm;

        if ($paymentTerm->duration == 0) {

            $billNo = Str::random(15);
            $request = $user->requests()->create([
                'billing_no' => $billNo,
                'bill_no' => $billNo,
                'service_type' => 'payment',
                'amount' => $contract->payment_amount,
                'issue_date' => Carbon::now(),
                'due_date' => Carbon::parse($contract->start_date)->addMonths(1),
                'expiry_date' => null,
            ]);
            $payment = $contract->payments()->create([
                'request_id' => $request->id,
                'amount' => $contract->payment_amount,
                'end_date' => Carbon::parse($contract->start_date)->addMonths(1),
            ]);


        } else {
            $paymentCount = floor($contract->duration / $paymentTerm->duration);


            for ($i = 0; $i < $paymentCount; $i++) {
                $billNo = Str::random(15);
                $dueDate = Carbon::parse($contract->start_date)->addMonths($i + 1);

                $request = $user->requests()->create([
                    'billing_no' => $billNo,
                    'bill_no' => $billNo,
                    'service_type' => 'payment',
                    'amount' => $contract->payment_amount,
                    'issue_date' => Carbon::now(),
                    'due_date' => $dueDate,
                    'expiry_date' => null,
                ]);

                $payment = $contract->payments()->create([
                    'request_id' => $request->id,
                    'amount' => $contract->payment_amount,
                    'end_date' => $dueDate->format('Y-m-d'),

                ]);
            }
        }

        $contract->owner->notify(new ContractAcceptedNotification($contract->fresh()));

        return ApiResponse::success(['contract' => $contract->fresh(['owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm'])], __('api.contract_accepted'));


    }


    public function declineContractAsTenant(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
            'reason' => 'required|string',
        ]);

        $contract = $request->user()->contractsAsTenant()->where('status', 'pending')->find($request->id);

        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        $contract->status = 'declined';
        $contract->reason()->create([
            'user_id' => $request->user()->id,
            'reason' => $request->reason,
            'type' => 'declined',
        ]);
        $contract->save();

        $contract->owner->notify(new ContractDeclinedNotification($contract));

        return ApiResponse::success(['contract' => $contract->fresh()], __('api.contract_declined'));
    }

}
