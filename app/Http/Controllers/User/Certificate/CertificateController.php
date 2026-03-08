<?php

namespace App\Http\Controllers\User\Certificate;

use App\Helpers\ApiResponse;
use App\Helpers\SendSMS;
use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Price;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function createCertificate(Request $request)
    {
        // Get the authenticated user with their contracts and payments
        $user = $request->user();


        if ($user->requests()->where('service_type', 'certificate')->where('status', 'unpaid')->exists()) {
            return ApiResponse::error(__('api.certificate_already_requested'), null, 409);
        }

        $price = Price::where('key', 'certificate')->first();
        if (!$price) {
            return ApiResponse::error(__('api.price_not_found'), null, 404);
        }

        $billNo = Str::random(15);
        $req = $user->requests()->create([
            'billing_no' => $billNo,
            'bill_no' => $billNo,
            'amount' => $price->value,
            'service_type' => 'certificate',
            'issue_date' => now(),
            'due_date' => now()->addHours(1),
            'expiry_date' => now()->addHours(1),
        ]);

        $message = __('api.certificate_request_in_process');
        SendSMS::send($user->phone_number, $message);

        return ApiResponse::success(['request' => $req->fresh()], __('api.certificate_request_in_process'));
    }

    public function getCertificateRequests(Request $request)
    {
        $user = $request->user();
        $requests = $user->requests()->where('service_type', 'certificate')->where('status', 'unpaid')->get();
        return ApiResponse::success(['requests' => $requests], __('api.requests_fetched'));
    }
}
