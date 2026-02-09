<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\PaymentTerm;
use Illuminate\Http\Request;

class PaymentTermController extends Controller
{
   public function getPaymentTerms(Request $request){
    $paymentTerms = PaymentTerm::getPaymentTermsLocale()->where('status', true);
    return ApiResponse::success($paymentTerms);
   }
}
