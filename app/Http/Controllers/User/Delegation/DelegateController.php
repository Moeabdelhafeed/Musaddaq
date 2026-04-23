<?php

namespace App\Http\Controllers\User\Delegation;

use App\Helpers\ApiResponse;
use App\Helpers\SendSMS;
use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Delegation;
use App\Models\DelegationTerminate;
use App\Models\PaymentTerm;
use App\Models\Terminate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Notifications\DelegationActivatedNotification;
use App\Notifications\DelegationDeclinedNotification;
use App\Notifications\DelegationTerminationRequestNotification;
use App\Notifications\DelegationTerminationRejectedNotification;
use App\Notifications\DelegationTerminatedNotification;
use App\Notifications\DelegationTerminatedTenantNotification;
use App\Notifications\DelegateContractCreatedNotification;
use App\Notifications\NewContractProposalNotification;
use App\Notifications\ContractTerminationRequestNotification;
use App\Notifications\ContractTerminatedNotification;

class DelegateController extends Controller
{
    public function getDelegations(Request $request)
    {
        $request->validate([
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:pending,active,suspended,terminating,terminated,declined',
            'sort' => 'nullable|string|in:asc,desc',
        ]);

        $user = $request->user();
        $delegations = Delegation::forDelegate($user->id);

        if ($request->status) {
            $delegations->where('status', $request->status);
        }

        $sort = $request->sort ?? 'desc';
        $delegations->orderBy('created_at', $sort);

        $paginate = $request->paginate;
        if (!$paginate) {
            $delegations = $delegations->get();
        } else {
            $delegations = $delegations->paginate($paginate);
        }

        $counts = [
            'pending' => Delegation::forDelegate($user->id)->where('status', 'pending')->count(),
            'active' => Delegation::forDelegate($user->id)->where('status', 'active')->count(),
            'suspended' => Delegation::forDelegate($user->id)->where('status', 'suspended')->count(),
            'terminating' => Delegation::forDelegate($user->id)->where('status', 'terminating')->count(),
            'terminated' => Delegation::forDelegate($user->id)->where('status', 'terminated')->count(),
            'declined' => Delegation::forDelegate($user->id)->where('status', 'declined')->count(),
        ];

        return ApiResponse::success([
            'delegations' => $delegations,
            'counts' => $counts,
        ]);
    }

    public function getDelegation(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:delegations,id',
        ]);

        $delegateId = $request->user()->id;

        $delegation = Delegation::forDelegate($delegateId)
            ->with([
                'clauses',
                'contracts' => fn($q) => $q->where('created_by_delegate_id', $delegateId),
                'currentContract' => fn($q) => $q->where('created_by_delegate_id', $delegateId),
                'terminate',
            ])
            ->find($request->id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        return ApiResponse::success($delegation);
    }

    public function signDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
            'delegate_signature' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $delegation = Delegation::forDelegate($request->user()->id)->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if ($delegation->status !== 'pending') {
            return ApiResponse::error(__('api.delegation_not_pending'), null, 400);
        }

        $path = $request->file('delegate_signature')->store('delegations', 'public');
        $delegation->update([
            'delegate_signature' => $path,
            'status' => 'active',
        ]);

        $delegation->owner->notify(new DelegationActivatedNotification($delegation));

        return ApiResponse::success($delegation->fresh(), __('api.delegation_signed'));
    }

    public function declineDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
        ]);

        $delegation = Delegation::forDelegate($request->user()->id)->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if ($delegation->status !== 'pending') {
            return ApiResponse::error(__('api.delegation_cannot_decline'), null, 400);
        }

        $delegation->update(['status' => 'declined']);
        $delegation->owner->notify(new DelegationDeclinedNotification($delegation));

        return ApiResponse::success($delegation->fresh(), __('api.delegation_declined'));
    }

    public function terminateDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
            'reason' => 'nullable|string|max:1000',
        ]);

        $delegation = Delegation::forDelegate($request->user()->id)->with('terminate')->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if (!in_array($delegation->status, ['active', 'suspended'])) {
            return ApiResponse::error(__('api.delegation_not_active'), null, 400);
        }

        if ($delegation->terminate) {
            return ApiResponse::error(__('api.delegation_termination_already_requested'), null, 400);
        }

        DelegationTerminate::create([
            'delegation_id' => $delegation->id,
            'delegate_terminated' => true,
            'previous_status' => $delegation->status,
            'reason' => $request->reason,
        ]);

        $delegation->update(['status' => 'terminating']);
        $delegation->owner->notify(new DelegationTerminationRequestNotification($delegation));

        return ApiResponse::success($delegation->fresh(['terminate']), __('api.delegation_termination_requested'));
    }

    public function decideTerminateDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
            'accepted' => 'required|boolean',
        ]);

        $delegation = Delegation::forDelegate($request->user()->id)->with('terminate')->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if ($delegation->status !== 'terminating') {
            return ApiResponse::error(__('api.delegation_not_terminating'), null, 400);
        }

        $terminate = $delegation->terminate;

        if (!$terminate || !$terminate->owner_terminated || $terminate->delegate_terminated) {
            return ApiResponse::error(__('api.delegation_not_terminating'), null, 400);
        }

        if ($request->boolean('accepted')) {
            $terminate->update([
                'delegate_terminated' => true,
                'terminated_at' => now(),
            ]);
            $this->finalizeTermination($delegation);
            return ApiResponse::success($delegation->fresh(['terminate']), __('api.delegation_termination_accepted'));
        }

        $prev = $terminate->previous_status ?? 'active';
        $terminate->delete();
        $delegation->update(['status' => $prev]);
        $delegation->owner->notify(new DelegationTerminationRejectedNotification($delegation));

        return ApiResponse::success($delegation->fresh(), __('api.delegation_termination_rejected'));
    }

    protected function finalizeTermination(Delegation $delegation): void
    {
        $delegation->update([
            'status' => 'terminated',
            'terminated_at' => now(),
            'terminated_by' => request()->user()->id,
            'termination_reason' => $delegation->terminate?->reason,
        ]);

        $affectedContracts = $delegation->contracts()
            ->whereNotIn('status', ['terminated', 'completed', 'declined'])
            ->get();

        foreach ($affectedContracts as $contract) {
            $contract->update(['created_by_delegate_id' => null]);
            if ($contract->tenant) {
                $contract->tenant->notify(new DelegationTerminatedTenantNotification($contract, $delegation));
            }
        }

        $delegation->owner->notify(new DelegationTerminatedNotification($delegation));
    }

    public function createContract(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
            'tenant_id' => 'required|integer|exists:users,id',
            'type_id' => 'required|integer|exists:types,id',
            'start_date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'payment_term_id' => 'required|integer|exists:payment_terms,id',
            'payment_amount' => 'required|numeric',
            'terms' => 'required|array',
            'delegate_signature' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $delegate = $request->user();

        $delegation = Delegation::forDelegate($delegate->id)
            ->active()
            ->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_active'), null, 400);
        }

        // Block if active/pending contract already exists on this delegation
        $hasActiveContract = $delegation->contracts()
            ->whereIn('status', ['pending', 'not_started', 'active'])
            ->exists();

        if ($hasActiveContract) {
            return ApiResponse::error(__('api.delegation_has_active_contract'), null, 400);
        }

        $owner = $delegation->owner;
        $tenant = User::find($request->tenant_id);

        if ($tenant->role->name == 'admin') {
            return ApiResponse::error(__('api.cannot_create_contract_with_admin'), null, 400);
        }

        if ($tenant->id == $owner->id) {
            return ApiResponse::error(__('api.cannot_create_contract_with_owner'), null, 400);
        }

        if ($tenant->id == $delegate->id) {
            return ApiResponse::error(__('api.cannot_create_contract_with_yourself'), null, 400);
        }

        if ($tenant->id_verified_at == null || $tenant->phone_number_verified_at == null) {
            return ApiResponse::error(__('api.tenant_not_verified'), null, 400);
        }

        $paymentTerm = PaymentTerm::find($request->payment_term_id);
        if ($paymentTerm->duration != 0 && $request->duration % $paymentTerm->duration != 0) {
            return ApiResponse::error(__('api.duration_not_compatible_with_payment_term'), null, 400);
        }

        $path = $request->file('delegate_signature')->store('contracts', 'public');

        $contract = Contract::create([
            'owner_id' => $owner->id,
            'owner_phone_number' => $owner->phone_number,
            'tenant_phone_number' => $tenant->phone_number,
            'tenant_id' => $tenant->id,
            'delegation_id' => $delegation->id,
            'created_by_delegate_id' => $delegate->id,
            'governorate_id' => $delegation->governorate_id,
            'district_id' => $delegation->district_id,
            'village_id' => $delegation->village_id,
            'plot_id' => $delegation->plot_id,
            'neighborhood_id' => $delegation->neighborhood_id,
            'exact_location' => $delegation->exact_location,
            'asset_number' => $delegation->asset_number,
            'type_id' => $request->type_id,
            'asset_type_id' => $delegation->asset_type_id,
            'start_date' => Carbon::parse($request->start_date)->format('Y-m-d'),
            'duration' => $request->duration,
            'payment_term_id' => $request->payment_term_id,
            'payment_amount' => $request->payment_amount,
            'terms' => $request->terms,
            'owner_signature' => $path,
        ]);

        SendSMS::send($owner->phone_number, __('api.delegate_contract_created_owner_sms'));
        SendSMS::send($tenant->phone_number, __('api.contract_created_tenant_sms'));

        $owner->notify(new DelegateContractCreatedNotification($contract, $delegation));
        $tenant->notify(new NewContractProposalNotification($contract));

        return ApiResponse::success(
            $contract->fresh(['owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm', 'delegation', 'createdByDelegate']),
            __('api.contract_created')
        );
    }

    public function getContracts(Request $request)
    {
        $request->validate([
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:null,pending,active,declined,terminated,completed,terminating,not_started',
            'status_group' => 'nullable|string|in:active_contracts,inactive_contracts',
            'sort' => 'nullable|string|in:asc,desc',
        ]);

        $user = $request->user();
        $base = fn() => Contract::where('created_by_delegate_id', $user->id);

        $contracts = $base()->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm', 'delegation');

        if ($request->status_group) {
            if ($request->status_group === 'active_contracts') {
                $contracts->whereIn('status', ['pending', 'active', 'not_started'])
                    ->whereDoesntHave('terminate');
            } elseif ($request->status_group === 'inactive_contracts') {
                $contracts->whereIn('status', ['declined', 'terminated', 'completed']);
            }
        } elseif ($request->status && $request->status !== 'null') {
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
            'pending' => $base()->where('status', 'pending')->count(),
            'active' => $base()->where('status', 'active')->whereDoesntHave('terminate')->count(),
            'not_started' => $base()->where('status', 'not_started')->whereDoesntHave('terminate')->count(),
            'declined' => $base()->where('status', 'declined')->count(),
            'terminated' => $base()->where('status', 'terminated')->count(),
            'completed' => $base()->where('status', 'completed')->count(),
            'terminating' => $base()->whereHas('terminate', function ($q) {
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
            'counts' => $counts,
        ]);
    }

    public function getContract(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
        ]);

        $contract = Contract::where('created_by_delegate_id', $request->user()->id)
            ->with('owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm', 'delegation', 'createdByDelegate')
            ->find($request->id);

        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        return ApiResponse::success($contract);
    }

    public function cancelContract(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
        ]);

        $contract = Contract::where('created_by_delegate_id', $request->user()->id)
            ->with('delegation')
            ->find($request->id);

        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        if (optional($contract->delegation)->status !== 'active') {
            return ApiResponse::error(__('api.delegation_not_active'), null, 400);
        }

        if ($contract->status !== 'pending') {
            return ApiResponse::error(__('api.contract_not_pending'), null, 400);
        }

        $contract->delete();

        return ApiResponse::success(['message' => __('api.contract_cancelled')]);
    }

    public function terminateContract(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
            'reason' => 'required|string',
        ]);

        $contract = Contract::where('created_by_delegate_id', $request->user()->id)
            ->with('delegation', 'terminate')
            ->find($request->id);

        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        if (optional($contract->delegation)->status !== 'active') {
            return ApiResponse::error(__('api.delegation_not_active'), null, 400);
        }

        if ($contract->status === 'terminated') {
            return ApiResponse::error(__('api.contract_already_terminated'), null, 400);
        }

        if (!in_array($contract->status, ['active', 'not_started'])) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        if ($contract->terminate) {
            return ApiResponse::error(__('api.contract_already_terminated'), null, 400);
        }

        // Delegate acts as owner-proxy → owner_terminated=true
        $contract->terminate()->create([
            'owner_terminated' => true,
            'tenant_terminated' => false,
            'terminated_at' => Carbon::now()->toDateString(),
        ]);

        $contract->reason()->create([
            'user_id' => $request->user()->id,
            'reason' => $request->reason,
            'type' => 'terminated',
        ]);

        if ($contract->tenant) {
            $contract->tenant->notify(new ContractTerminationRequestNotification($contract));
        }

        return ApiResponse::success(['contract' => $contract->fresh()]);
    }

    public function decideTerminateContract(Request $request)
    {
        $request->validate([
            'terminate_id' => 'required|integer|exists:terminates,id',
            'accepted' => 'required|boolean',
        ]);

        $terminate = Terminate::find($request->terminate_id);
        if (!$terminate) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        $contract = $terminate->contract;
        if (!$contract || $contract->created_by_delegate_id !== $request->user()->id) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        if (optional($contract->delegation)->status !== 'active') {
            return ApiResponse::error(__('api.delegation_not_active'), null, 400);
        }

        if (!in_array($contract->status, ['active', 'not_started'])) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        if ($terminate->owner_terminated && $terminate->tenant_terminated) {
            return ApiResponse::error(__('api.contract_already_terminated_by_both_parties'), null, 400);
        }

        // Delegate decides as owner — so other side must have been tenant request
        if (!$terminate->tenant_terminated) {
            return ApiResponse::error(__('api.cannot_decide_own_termination_request'), null, 403);
        }

        if ($terminate->owner_terminated) {
            return ApiResponse::error(__('api.contract_already_terminated_by_owner'), null, 400);
        }

        if ($request->boolean('accepted')) {
            DB::transaction(function () use ($contract, $terminate) {
                $contract->load(['paymentTerm', 'payments.request']);
                $months = (int) ($contract->paymentTerm?->duration ?? 0);

                $contract->update(['status' => 'terminated']);
                $terminate->update([
                    'owner_terminated' => true,
                    'tenant_terminated' => true,
                ]);

                if ($months === 0) {
                    return;
                }

                $tz = config('app.timezone_name', config('app.timezone', 'UTC'));
                $today = Carbon::now($tz)->startOfDay();

                foreach ($contract->payments as $payment) {
                    if (!$payment->end_date) {
                        continue;
                    }
                    $periodEnd = Carbon::parse($payment->end_date, $tz)->startOfDay();
                    $periodStart = $periodEnd->copy()->subMonthsNoOverflow($months)->startOfDay();

                    if ($today->lt($periodStart)) {
                        if ($payment->request) {
                            $payment->request->delete();
                        }
                        $payment->delete();
                    }
                }
            });
        } else {
            $terminate->delete();
            $contract->reason()->delete();
        }

        if ($contract->tenant) {
            $contract->tenant->notify(new ContractTerminatedNotification($contract));
        }

        return ApiResponse::success(['contract' => $contract->fresh()]);
    }
}
