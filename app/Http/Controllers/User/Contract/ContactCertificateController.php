<?php

namespace App\Http\Controllers\User\Contract;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Price;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Helpers\SendSMS;
use ArPHP\I18N\Arabic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Notifications\ContractCertificateReadyNotification;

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

        // Load relationships
        $user->load([
            'contractsAsTenant.owner',
            'contractsAsTenant.governorate',
            'contractsAsTenant.district',
            'contractsAsTenant.village',
            'contractsAsTenant.plot',
            'contractsAsTenant.neighborhood',
            'contractsAsTenant.assetType',
            'contractsAsTenant.paymentTerm',
            'contractsAsTenant.payments',
            'contractsAsTenant.terminate',
            'contractsAsTenant.reason'
        ]);

        // Render the HTML view
        $reportHtml = view('certificates.certificate', compact('user'))->render();

        // Process Arabic text using ar-php library
        $arabic = new Arabic();
        $p = $arabic->arIdentify($reportHtml);

        for ($i = count($p) - 1; $i >= 0; $i -= 2) {
            $utf8ar = $arabic->utf8Glyphs(substr($reportHtml, $p[$i - 1], $p[$i] - $p[$i - 1]));
            $reportHtml = substr_replace($reportHtml, $utf8ar, $p[$i - 1], $p[$i] - $p[$i - 1]);
        }

        // Generate PDF from processed HTML
        $pdf = Pdf::loadHTML($reportHtml);

        $path = 'certificates/' . Str::random(40) . '.' . time() . '.pdf';
        Storage::disk('public')->put($path, $pdf->output());

        $certificate = $user->certificates()->create([
            'file' => $path,
        ]);

        $message = __('api.certificate_created') . ' ' . $certificate->file;

        SendSMS::send($user->phone_number, $message);

        $user->notify(new ContractCertificateReadyNotification($certificate));

        return ApiResponse::success(['request' => $req->fresh()], __('api.contract_certificate_created'));
    }

    public function getContractCertificateRequests(Request $request)
    {

        $request->validate([
            'contract_id' => 'required|integer|exists:contracts,id',
        ]);

        $user = $request->user();
        $requests = $user->requests()->where('service_type', 'contract')->where('contract_id', $request->contract_id)->where('status', 'unpaid')->with('contract')->get();
        return ApiResponse::success(['requests' => $requests], __('api.requests_fetched'));
    }
}
