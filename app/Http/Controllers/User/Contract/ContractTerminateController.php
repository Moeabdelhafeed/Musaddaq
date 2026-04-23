<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Terminate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Notifications\ContractTerminationRequestNotification;
use App\Notifications\ContractTerminatedNotification;

class ContractTerminateController extends Controller
{
    public function terminateContract(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:contracts,id',
            'reason' => 'required|string',
        ]);

        $contract = $request->user()->allContracts()->find($request->id);

        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        if ($contract->status === 'terminated') {
            return ApiResponse::error(__('api.contract_already_terminated'), null, 400);
        }

        if (!in_array($contract->status, ['active', 'not_started'])) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        // Block owner termination of delegation contracts while parent delegation not yet terminated
        if (
            $contract->delegation_id
            && $request->user()->id == $contract->owner_id
            && optional($contract->delegation)->status !== 'terminated'
        ) {
            return ApiResponse::error(__('api.cannot_terminate_delegation_contract_as_owner'), null, 400);
        }

        $terminate = $contract->terminate;

        if ($terminate) {
            return ApiResponse::error(__('api.contract_already_terminated'), null, 400);
        }

        if ($request->user()->id == $contract->owner_id) {
            $owner_terminated = true;
            $tenant_terminated = false;
        } else {
            $owner_terminated = false;
            $tenant_terminated = true;
        }

        $contract->terminate()->create([
            'owner_terminated' => $owner_terminated,
            'tenant_terminated' => $tenant_terminated,
            'terminated_at' => Carbon::now()->toDateString(),
        ]);

        $contract->reason()->create([
            'user_id' => $request->user()->id,
            'reason' => $request->reason,
            'type' => 'terminated',
        ]);

        $otherParty = ($request->user()->id == $contract->owner_id) ? $contract->tenant : $contract->owner;
        $otherParty->notify(new ContractTerminationRequestNotification($contract));

        return ApiResponse::success(['contract' => $contract->fresh()]);
    }

    public function decideTerminate(Request $request)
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
        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        // Check if user has access to this contract
        $userContract = $request->user()->allContracts()
            ->whereIn('status', ['active', 'not_started'])
            ->find($contract->id);

        if (!$userContract) {
            return ApiResponse::error(__('api.contract_not_found'), null, 404);
        }

        if ($terminate->owner_terminated && $terminate->tenant_terminated) {
            return ApiResponse::error(__('api.contract_already_terminated_by_both_parties'), null, 400);
        }

        if ($contract->owner_id == $request->user()->id) {
            if ($terminate->owner_terminated) {
                return ApiResponse::error(__('api.contract_already_terminated_by_owner'), null, 400);
            }
        } else {
            if ($terminate->tenant_terminated) {
                return ApiResponse::error(__('api.contract_already_terminated_by_tenant'), null, 400);
            }
        }

        if (
            ($contract->owner_id == $request->user()->id && $terminate->owner_terminated) ||
            ($contract->tenant_id == $request->user()->id && $terminate->tenant_terminated)
        ) {
            return ApiResponse::error(__('api.cannot_decide_own_termination_request'), null, 403);
        }

        if ($request->accepted) {
            DB::transaction(function () use ($contract, $terminate) {

                // ✅ FIX: correct relation name
                $contract->load(['paymentTerm', 'payments.request']);

                $months = (int) ($contract->paymentTerm?->duration ?? 0);

                // ✅ Terminate contract
                $contract->update(['status' => 'terminated']);

                $terminate->update([
                    'owner_terminated' => true,
                    'tenant_terminated' => true,
                ]);

                // ✅ If duration is 0 -> terminate only
                if ($months === 0) {
                    return;
                }

                // ✅ DATE logic
                $tz = config('app.timezone_name', config('app.timezone', 'UTC'));
                $today = Carbon::now($tz)->startOfDay();

                foreach ($contract->payments as $payment) {
                    if (!$payment->end_date) {
                        continue;
                    }

                    // end_date is DATE
                    $periodEnd = Carbon::parse($payment->end_date, $tz)->startOfDay();
                    $periodStart = $periodEnd->copy()->subMonthsNoOverflow($months)->startOfDay();

                    /**
                     * ✅ Delete ONLY if today is BEFORE the period starts
                     * If today is inside [periodStart..periodEnd] => DON'T delete
                     */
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


        $otherParty = ($request->user()->id == $contract->owner_id) ? $contract->tenant : $contract->owner;
        $otherParty->notify(new ContractTerminatedNotification($contract));

        return ApiResponse::success(['contract' => $contract->fresh()]);
    }

}
