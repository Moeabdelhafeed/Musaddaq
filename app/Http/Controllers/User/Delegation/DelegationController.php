<?php

namespace App\Http\Controllers\User\Delegation;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Delegation;
use App\Models\DelegationClause;
use App\Models\DelegationTerminate;
use App\Models\User;
use Illuminate\Http\Request;

use App\Notifications\DelegationCreatedNotification;
use App\Notifications\DelegationSuspendedNotification;
use App\Notifications\DelegationTerminatedNotification;
use App\Notifications\DelegationTerminatedTenantNotification;
use App\Notifications\DelegationTerminationRequestNotification;
use App\Notifications\DelegationTerminationRejectedNotification;

class DelegationController extends Controller
{
    public function getDelegations(Request $request)
    {
        $request->validate([
            'paginate' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:pending,active,suspended,terminating,terminated,declined',
            'sort' => 'nullable|string|in:asc,desc',
        ]);

        $user = $request->user();
        $delegations = Delegation::forOwner($user->id);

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
            'pending' => Delegation::forOwner($user->id)->where('status', 'pending')->count(),
            'active' => Delegation::forOwner($user->id)->where('status', 'active')->count(),
            'suspended' => Delegation::forOwner($user->id)->where('status', 'suspended')->count(),
            'terminating' => Delegation::forOwner($user->id)->where('status', 'terminating')->count(),
            'terminated' => Delegation::forOwner($user->id)->where('status', 'terminated')->count(),
            'declined' => Delegation::forOwner($user->id)->where('status', 'declined')->count(),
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

        $delegation = Delegation::forOwner($request->user()->id)
            ->with('clauses', 'contracts', 'currentContract', 'terminate')
            ->find($request->id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        return ApiResponse::success($delegation);
    }

    public function createDelegation(Request $request)
    {
        $request->validate([
            'delegate_id' => 'required|integer|exists:users,id',
            'delegate_type' => 'required|string|in:lawyer,individual',
            'bar_number' => 'required_if:delegate_type,lawyer|nullable|string|regex:/^\d{4,10}$/',
            'governorate_id' => 'required|integer|exists:governorates,id',
            'district_id' => 'required|integer|exists:districts,id',
            'village_id' => 'required|integer|exists:villages,id',
            'plot_id' => 'required|integer|exists:plots,id',
            'neighborhood_id' => 'required|integer|exists:neighborhoods,id',
            'exact_location' => 'required|string',
            'asset_number' => 'required|string',
            'asset_type_id' => 'required|integer|exists:asset_types,id',
            'clauses' => 'nullable|array',
            'owner_signature' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $owner = $request->user();
        $delegate = User::find($request->delegate_id);

        if ($owner->id == $delegate->id) {
            return ApiResponse::error(__('api.cannot_delegate_to_yourself'), null, 400);
        }

        if ($delegate->role->name == 'admin') {
            return ApiResponse::error(__('api.cannot_delegate_to_admin'), null, 400);
        }

        if ($delegate->id_verified_at == null || $delegate->phone_number_verified_at == null) {
            return ApiResponse::error(__('api.delegate_not_verified'), null, 400);
        }

        // Check property not already delegated (active-ish statuses)
        $exists = Delegation::whereIn('status', ['pending', 'active', 'suspended', 'terminating'])
            ->where('governorate_id', $request->governorate_id)
            ->where('district_id', $request->district_id)
            ->where('village_id', $request->village_id)
            ->where('plot_id', $request->plot_id)
            ->where('neighborhood_id', $request->neighborhood_id)
            ->where('asset_number', $request->asset_number)
            ->exists();

        if ($exists) {
            return ApiResponse::error(__('api.property_already_delegated'), null, 400);
        }

        $path = $request->file('owner_signature')->store('delegations', 'public');

        $delegation = Delegation::create([
            'owner_id' => $owner->id,
            'delegate_id' => $delegate->id,
            'delegate_type' => $request->delegate_type,
            'bar_number' => $request->bar_number,
            'status' => 'pending',
            'governorate_id' => $request->governorate_id,
            'district_id' => $request->district_id,
            'village_id' => $request->village_id,
            'plot_id' => $request->plot_id,
            'neighborhood_id' => $request->neighborhood_id,
            'exact_location' => $request->exact_location,
            'asset_number' => $request->asset_number,
            'asset_type_id' => $request->asset_type_id,
            'owner_signature' => $path,
        ]);

        if ($request->clauses) {
            foreach ($request->clauses as $index => $clauseText) {
                DelegationClause::create([
                    'delegation_id' => $delegation->id,
                    'clause_text' => $clauseText,
                    'sort_order' => $index,
                ]);
            }
        }

        $delegate->notify(new DelegationCreatedNotification($delegation));

        return ApiResponse::success(
            $delegation->fresh(['clauses']),
            __('api.delegation_created')
        );
    }

    public function suspendDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
        ]);

        $delegation = Delegation::forOwner($request->user()->id)->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if ($delegation->status !== 'active') {
            return ApiResponse::error(__('api.delegation_not_active'), null, 400);
        }

        $delegation->update(['status' => 'suspended']);
        $delegation->delegate->notify(new DelegationSuspendedNotification($delegation));

        return ApiResponse::success($delegation->fresh(), __('api.delegation_suspended'));
    }

    public function reactivateDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
        ]);

        $delegation = Delegation::forOwner($request->user()->id)->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if ($delegation->status !== 'suspended') {
            return ApiResponse::error(__('api.delegation_not_suspended'), null, 400);
        }

        $delegation->update(['status' => 'active']);

        return ApiResponse::success($delegation->fresh(), __('api.delegation_reactivated'));
    }

    public function terminateDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
            'reason' => 'nullable|string|max:1000',
        ]);

        $delegation = Delegation::forOwner($request->user()->id)->with('terminate')->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if (!in_array($delegation->status, ['active', 'suspended'])) {
            return ApiResponse::error(__('api.delegation_not_active'), null, 400);
        }

        if ($delegation->terminate) {
            return ApiResponse::error(__('api.delegation_termination_already_requested'), null, 400);
        }

        // Create pending termination request from owner (two-sided)
        DelegationTerminate::create([
            'delegation_id' => $delegation->id,
            'owner_terminated' => true,
            'previous_status' => $delegation->status,
            'reason' => $request->reason,
        ]);

        $delegation->update(['status' => 'terminating']);
        $delegation->delegate->notify(new DelegationTerminationRequestNotification($delegation));

        return ApiResponse::success($delegation->fresh(['terminate']), __('api.delegation_termination_requested'));
    }

    public function decideTerminateDelegation(Request $request)
    {
        $request->validate([
            'delegation_id' => 'required|integer|exists:delegations,id',
            'accepted' => 'required|boolean',
        ]);

        $delegation = Delegation::forOwner($request->user()->id)->with('terminate')->find($request->delegation_id);

        if (!$delegation) {
            return ApiResponse::error(__('api.delegation_not_found'), null, 404);
        }

        if ($delegation->status !== 'terminating') {
            return ApiResponse::error(__('api.delegation_not_terminating'), null, 400);
        }

        $terminate = $delegation->terminate;

        if (!$terminate || !$terminate->delegate_terminated || $terminate->owner_terminated) {
            return ApiResponse::error(__('api.delegation_not_terminating'), null, 400);
        }

        if ($request->boolean('accepted')) {
            $terminate->update([
                'owner_terminated' => true,
                'terminated_at' => now(),
            ]);
            $this->finalizeTermination($delegation, $request);
            return ApiResponse::success($delegation->fresh(['terminate']), __('api.delegation_termination_accepted'));
        }

        // Rejected → delete row, revert to previous status
        $prev = $terminate->previous_status ?? 'active';
        $terminate->delete();
        $delegation->update(['status' => $prev]);
        $delegation->delegate->notify(new DelegationTerminationRejectedNotification($delegation));

        return ApiResponse::success($delegation->fresh(), __('api.delegation_termination_rejected'));
    }

    protected function finalizeTermination(Delegation $delegation, Request $request): void
    {
        $delegation->update([
            'status' => 'terminated',
            'terminated_at' => now(),
            'terminated_by' => $request->user()->id,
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

        $delegation->delegate->notify(new DelegationTerminatedNotification($delegation));
    }

    public function checkDelegate(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:255|exists:users,phone_number',
            'national_id' => 'required|string|max:255|exists:users,national_id',
        ]);

        $user = User::where('phone_number', $request->phone_number)
            ->where('national_id', $request->national_id)
            ->first();

        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }

        if ($user->role->name == 'admin') {
            return ApiResponse::error(__('api.cannot_delegate_to_admin'), null, 400);
        }

        if ($user->id_verified_at == null || $user->phone_number_verified_at == null) {
            return ApiResponse::error(__('api.delegate_not_verified'), null, 400);
        }

        if ($user->id == $request->user()->id) {
            return ApiResponse::error(__('api.cannot_delegate_to_yourself'), null, 400);
        }

        return ApiResponse::success(['user' => $user->fresh()]);
    }
}
