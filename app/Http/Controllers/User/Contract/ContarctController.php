<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Helpers\SendSMS;
use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\PaymentTerm;
use App\Models\Terminate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Notifications\NewContractProposalNotification;
use App\Notifications\ContractCreatedOwnerNotification;

class ContarctController extends Controller
{
    public function getContracts(Request $request)
    {
        $request->validate([
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:null,pending,active,declined,terminated,completed,terminating,not_started,delegate',
            'status_group' => 'nullable|string|in:active_contracts,inactive_contracts',
            'sort' => 'nullable|string|in:asc,desc',
        ]);

        $user = $request->user();

        $contracts = $user->contracts()->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm', 'delegation', 'createdByDelegate');

        // status=delegate → only contracts currently managed by a delegate (terminated-delegation contracts revert to normal)
        if ($request->status === 'delegate') {
            $contracts->whereNotNull('created_by_delegate_id');
        }
        // else: no filter → returns ALL contracts (direct + delegation)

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
        elseif ($request->status && $request->status !== 'null' && $request->status !== 'delegate') {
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
            'pending' => $user->contracts()->where('status', 'pending')->count(),
            'active' => $user->contracts()->where('status', 'active')->whereDoesntHave('terminate')->count(),
            'not_started' => $user->contracts()->where('status', 'not_started')->whereDoesntHave('terminate')->count(),
            'declined' => $user->contracts()->where('status', 'declined')->count(),
            'terminated' => $user->contracts()->where('status', 'terminated')->count(),
            'completed' => $user->contracts()->where('status', 'completed')->count(),
            'terminating' => $user->contracts()->whereHas('terminate', function ($q) {
                $q->where(function ($q) {
                    $q->where('owner_terminated', true)
                        ->where('tenant_terminated', false);
                })->orWhere(function ($q) {
                    $q->where('owner_terminated', false)
                        ->where('tenant_terminated', true);
                });
            })->count(),
            'delegate' => $user->contracts()->whereNotNull('created_by_delegate_id')->count(),
        ];

        return ApiResponse::success([
            'contracts' => $contracts,
            'counts' => $counts
        ]);
    }

    public function getContract(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
        ]);

        $contract = $request->user()->contracts()->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm')->find($request->id);
        return ApiResponse::success($contract);
    }

    public function createContract(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|integer|exists:users,id',
            'governorate_id' => 'required|integer|exists:governorates,id',
            'district_id' => 'required|integer|exists:districts,id',
            'village_id' => 'required|integer|exists:villages,id',
            'plot_id' => 'required|integer|exists:plots,id',
            'type_id' => 'required|integer|exists:types,id',
            'neighborhood_id' => 'required|integer|exists:neighborhoods,id',
            'exact_location' => 'required|string',
            'asset_number' => 'required|string',
            'asset_type_id' => 'required|integer|exists:asset_types,id',
            'start_date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'payment_term_id' => 'required|integer|exists:payment_terms,id',
            'payment_amount' => 'required|numeric',
            'terms' => 'required|array',
            'owner_signature' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $paymentTerm = PaymentTerm::find($request->payment_term_id);


        if ($paymentTerm->duration != 0) {

            if ($request->duration % $paymentTerm->duration != 0) {
                return ApiResponse::error(__('api.duration_not_compatible_with_payment_term'), null, 400);
            }
        }


        $now = Carbon::now();




        if ($request->user()->id == $request->tenant_id) {
            return ApiResponse::error(__('api.cannot_create_contract_with_yourself'), null, 400);
        }

        $owner = $request->user();
        $tenant = User::find($request->tenant_id);

        if ($tenant->role->name == 'admin') {
            return ApiResponse::error(__('api.cannot_create_contract_with_admin'), null, 400);
        }

        if ($tenant->id_verified_at == null || $tenant->phone_number_verified_at == null) {
            return ApiResponse::error(__('api.tenant_not_verified'), null, 400);
        }

        $path = null;

        if ($request->hasFile('owner_signature')) {
            // Store in storage/app/public/images
            $path = $request->file('owner_signature')->store('contracts', 'public');
        }
        $contract = $owner->contracts()->create([
            'owner_id' => $owner->id,
            'owner_phone_number' => $owner->phone_number,
            'tenant_phone_number' => $tenant->phone_number,
            'tenant_id' => $tenant->id,
            'governorate_id' => $request->governorate_id,
            'district_id' => $request->district_id,
            'village_id' => $request->village_id,
            'plot_id' => $request->plot_id,
            'neighborhood_id' => $request->neighborhood_id,
            'exact_location' => $request->exact_location,
            'asset_number' => $request->asset_number,
            'type_id' => $request->type_id,
            'asset_type_id' => $request->asset_type_id,
            'start_date' => Carbon::parse($request->start_date)->format('Y-m-d'),
            'duration' => $request->duration,
            'payment_term_id' => $request->payment_term_id,
            'payment_amount' => $request->payment_amount,
            'terms' => $request->terms,
            'owner_signature' => $path,
        ]);

        $ownerMsg = __('api.contract_created_owner_sms');
        SendSMS::send($owner->phone_number, $ownerMsg);

        $tenantMsg = __('api.contract_created_tenant_sms');
        SendSMS::send($tenant->phone_number, $tenantMsg);

        $owner->notify(new ContractCreatedOwnerNotification($contract));
        $tenant->notify(new NewContractProposalNotification($contract));










        return ApiResponse::success(
            $contract->fresh(['owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm'])
        );
    }



    public function checkUser(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:255|exists:users,phone_number',
            'national_id' => 'required|string|max:255|exists:users,national_id',
        ]);

        $user = User::where('phone_number', $request->phone_number)->where('national_id', $request->national_id)->first();
        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }
        if ($user->id_verified_at == null || $user->phone_number_verified_at == null) {
            return ApiResponse::error(__('api.user_not_verified'), null, 400);
        }
        return ApiResponse::success(['user' => $user->fresh()]);
    }

    public function cancelContract(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
        ]);

        $contract = $request->user()->contracts()->find($request->id);

        if ($contract->status !== 'pending') {
            return ApiResponse::error(__('api.contract_not_pending'), null, 400);
        }

        $contract->delete();


        return ApiResponse::success(['message' => __('api.contract_cancelled')]);
    }



}

