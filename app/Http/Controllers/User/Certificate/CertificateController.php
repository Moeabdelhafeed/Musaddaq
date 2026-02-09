<?php

namespace App\Http\Controllers\User\Certificate;

use App\Helpers\ApiResponse;
use App\Helpers\SendSMS;
use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Price;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use ArPHP\I18N\Arabic;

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

        // // Load relationships
        // $user->load([
        //     'contractsAsTenant.owner',
        //     'contractsAsTenant.governorate',
        //     'contractsAsTenant.district',
        //     'contractsAsTenant.village',
        //     'contractsAsTenant.plot',
        //     'contractsAsTenant.neighborhood',
        //     'contractsAsTenant.assetType',
        //     'contractsAsTenant.paymentTerm',
        //     'contractsAsTenant.payments',
        //     'contractsAsTenant.terminate',
        //     'contractsAsTenant.reason'
        // ]);

        // // Render the HTML view
        // $reportHtml = view('certificates.certificate', compact('user'))->render();

        // // Process Arabic text using ar-php library
        // $arabic = new Arabic();
        // $p = $arabic->arIdentify($reportHtml);

        // for ($i = count($p)-1; $i >= 0; $i-=2) {
        //     $utf8ar = $arabic->utf8Glyphs(substr($reportHtml, $p[$i-1], $p[$i] - $p[$i-1]));
        //     $reportHtml = substr_replace($reportHtml, $utf8ar, $p[$i-1], $p[$i] - $p[$i-1]);
        // }

        // // Generate PDF from processed HTML
        // $pdf = Pdf::loadHTML($reportHtml);

        // $path = 'certificates/' . Str::random(40) . '.' . time() . '.pdf';
        // Storage::disk('public')->put($path, $pdf->output());

        // $certificate = $user->certificates()->create([
        //     'file' => $path,
        // ]);

        // $message = __('api.certificate_created') . ' ' . $certificate->file;

        // SendSMS::send($user->phone_number, $message);

        return ApiResponse::success(['request' => $req->fresh()], __('api.certificate_created'), 200);
    }

    public function getCertificateRequests(Request $request)
    {
        $user = $request->user();
        $requests = $user->requests()->where('service_type', 'certificate')->where('status', 'unpaid')->get();
        return ApiResponse::success(['requests' => $requests], __('api.requests_fetched'), 200);
    }
}
