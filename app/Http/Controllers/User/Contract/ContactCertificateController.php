<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Price;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Helpers\SendSMS;

class ContactCertificateController extends Controller
{
    public function createContractCertificate(Request $request)
    {

        $request->validate([
            'contract_id' => 'required|integer|exists:contracts,id',
        ]);

        $user = $request->user();

        $contract = $user->contractsAsTenant()->find($request->contract_id);

        if (!$contract) {
            $contract = $user->contracts()->find($request->contract_id);
        }

        if (!$contract) {
            return ApiResponse::error(__('api.contract_not_found_or_invalid'), null, 404);
        }


        if ($user->requests()->where('contract_id', $request->contract_id)->where('service_type', 'contract')->where('status', 'paid')->exists()) {
            return ApiResponse::error(__('api.contract_certificate_already_paid'), null, 409);
        }

        if ($user->requests()->where('contract_id', $request->contract_id)->where('service_type', 'contract')->where('status', 'unpaid')->exists()) {
            return ApiResponse::error(__('api.contract_certificate_already_requested'), null, 409);
        }

        $price = Price::where('key', 'contract_certificate')->first();
        if (!$price) {
            return ApiResponse::error(__('api.price_not_found'), null, 404);
        }

        $billNo = Str::random(15);
        $req = $user->requests()->create([
            'billing_no' => $billNo,
            'bill_no' => $billNo,
            'contract_id' => $contract->id,
            'amount' => $price->value,
            'service_type' => 'contract',
            'issue_date' => now(),
            'due_date' => now()->addHours(1),
            'expiry_date' => now()->addHours(1),
        ]);

        $message = __('api.contract_certificate_request_in_process');
        SendSMS::send($user->phone_number, $message);

        return ApiResponse::success(['request' => $req->fresh()], __('api.contract_certificate_request_in_process'));
    }

    public function getContractCertificateRequests(Request $request)
    {

        $request->validate([
            'contract_id' => 'required|integer|exists:contracts,id',
        ]);

        $user = $request->user();
        $requests = $user->requests()
            ->where('service_type', 'contract')
            ->where('contract_id', $request->contract_id)
            ->where(function ($q) {
                $q->where('status', 'unpaid')
                    ->orWhere('status', 'paid');
            })
            ->with('contract', 'contractCertificate')
            ->get();

        return ApiResponse::success(['requests' => $requests], __('api.requests_fetched'));
    }
}
