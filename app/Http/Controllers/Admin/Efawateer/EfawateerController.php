<?php

namespace App\Http\Controllers\Admin\Efawateer;

use App\Helpers\EfawateerApiResponse;
use App\Helpers\SendSMS;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Requests;
use ArPHP\I18N\Arabic;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Notifications\CertificateReadyNotification;
use App\Notifications\ContractCertificateReadyNotification;
use App\Notifications\PaymentReceivedNotification;
use App\Notifications\PaymentReceivedOwnerNotification;

class EfawateerController extends Controller
{
    public function billPull(Request $request)
    {
        $billerCode = (int) env('APP_EFAWATEER_BILLER_CODE');

        // 1) Auth
        $auth = $request->header('Authorization');
        $guid = (string) $request->input('MFEP.MsgHeader.GUID', '');

        if (!$auth || $auth !== 'Basic ' . env('APP_EFAWATEER_AUTH')) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 401, 'Unauthorized');
        }

        // 2) Structure
        $mfep = $request->input('MFEP');
        if (!$mfep) {
            return EfawateerApiResponse::billPullError('', $billerCode, 400, 'Invalid MFEP structure');
        }

        $header = $mfep['MsgHeader'] ?? null;
        $body = $mfep['MsgBody'] ?? null;

        if (!$header || !$body) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Missing MsgHeader or MsgBody');
        }

        // Validate required header fields
        $tmStp = $header['TmStp'] ?? null;
        $guid = (string) ($header['GUID'] ?? '');
        $reqTyp = $header['TrsInf']['ReqTyp'] ?? null;
        $sdrCode = $header['TrsInf']['SdrCode'] ?? null;
        $rcvCode = $header['TrsInf']['RcvCode'] ?? null;

        if (!$tmStp) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Missing required header field: TmStp');
        }

        if (!$guid) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Missing required header field: GUID');
        }

        if (!$sdrCode) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Missing required header field: TrsInf.SdrCode');
        }

        if (!$rcvCode) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Missing required header field: TrsInf.RcvCode');
        }

        if ($reqTyp !== 'BILPULRQ') {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Invalid Request Type - must be BILPULRQ');
        }

        // Validate receiver code matches biller code
        if ((int) $rcvCode !== $billerCode) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Invalid Receiver Code');
        }

        // 3) Body validation
        $billingNo = (string) data_get($body, 'AcctInfo.BillingNo', '');
        $billNo = (string) data_get($body, 'AcctInfo.BillNo', '');
        $serviceType = (string) data_get($body, 'ServiceType', '');

        if ($billingNo === '' || $billNo === '' || $serviceType === '') {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 400, 'Missing required bill information');
        }

        // ServiceType should match what CTM registered for you
        $allowedServiceTypes = ['certificate', 'contract', 'payment'];
        if (!in_array($serviceType, $allowedServiceTypes, true)) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 404, 'Service type not supported');
        }

        // 4) Lookup
        $bill = Requests::where('billing_no', $billingNo)->where('service_type', $serviceType)->first();
        if (!$bill) {
            return EfawateerApiResponse::billPullError($guid, $billerCode, 404, 'Bill not found');
        }

        $billStatus = match ($bill->status) {
            'paid' => 'BillPaid',
            'expired' => 'BillExpired',
            default => 'BillNew',
        };


        return EfawateerApiResponse::billPullSuccess([
            'billing_no' => $bill->billing_no,
            'bill_no' => $bill->bill_no ?: $bill->billing_no,
            'status' => $billStatus,
            'amount' => $bill->amount,
            'issue_date' => optional($bill->issue_date)->toIso8601String(),
            'due_date' => optional($bill->due_date)->toIso8601String(),
            'expiry_date' => optional($bill->expiry_date)->toIso8601String(),
            'service_type' => $bill->service_type ?: $serviceType,
            'customer_name' => optional($bill->user)->name ?? '',
            'free_text' => 'certificate Request',
        ], $guid, $billerCode);
    }

    public function billPay(Request $request)
    {
        $billerCode = (int) env('APP_EFAWATEER_BILLER_CODE');

        // Always respond success envelope for notifications (to stop retries)
        $guid = (string) $request->input('MFEP.MsgHeader.GUID', '');
        $fallbackJoebpps = (string) $request->input('MFEP.MsgBody.Transactions.TrxInf.JOEBPPSTrx', '');

        // 1) Auth (even if invalid => ACK success)
        $auth = $request->header('Authorization');
        if (!$auth || $auth !== 'Basic ' . env('APP_EFAWATEER_AUTH')) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess(
                $guid,
                $billerCode,
                $fallbackJoebpps,
                $request->input('MFEP.MsgBody.Transactions.TrxInf.ProcessDate'),
                $request->input('MFEP.MsgBody.Transactions.TrxInf.STMTDate')
                ?? $request->input('MFEP.MsgBody.Transactions.TrxInf.StmtDate')
            );
        }

        // 2) Structure (if broken => ACK success)
        $mfep = $request->input('MFEP');
        if (!$mfep) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess($guid, $billerCode, $fallbackJoebpps);
        }

        $header = $mfep['MsgHeader'] ?? null;
        $body = $mfep['MsgBody'] ?? null;

        if (!$header || !$body) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess($guid, $billerCode, $fallbackJoebpps);
        }

        // Header (log but continue processing)
        $tmStp = $header['TmStp'] ?? null;
        $guid = (string) ($header['GUID'] ?? $guid);
        $reqTyp = $header['TrsInf']['ReqTyp'] ?? null;
        $sdrCode = $header['TrsInf']['SdrCode'] ?? null;
        $rcvCode = $header['TrsInf']['RcvCode'] ?? null;

        if (!$tmStp)
            Log::warning('Payment notification missing TmStp', ['guid' => $guid]);
        if (!$sdrCode)
            Log::warning('Payment notification missing SdrCode', ['guid' => $guid]);
        if (!$rcvCode)
            Log::warning('Payment notification missing RcvCode', ['guid' => $guid]);

        if ($reqTyp !== 'BLRPMTNTFRQ') {
            Log::warning('Payment notification invalid ReqTyp', ['reqTyp' => $reqTyp, 'guid' => $guid]);
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess($guid, $billerCode, $fallbackJoebpps);
        }

        // Receiver code must match (if present)
        if ($rcvCode !== null && (int) $rcvCode !== $billerCode) {
            Log::warning('Payment notification invalid receiver code', ['rcvCode' => $rcvCode, 'expected' => $billerCode, 'guid' => $guid]);
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess($guid, $billerCode, $fallbackJoebpps);
        }

        // 3) Extract TrxInf
        $trxInf = data_get($body, 'Transactions.TrxInf');
        if (!$trxInf || !is_array($trxInf)) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess($guid, $billerCode, $fallbackJoebpps);
        }

        $billingNo = (string) data_get($trxInf, 'AcctInfo.BillingNo', '');
        $billNo = (string) data_get($trxInf, 'AcctInfo.BillNo', '');
        $joebppsTrx = (string) data_get($trxInf, 'JOEBPPSTrx', '');

        $processDate = data_get($trxInf, 'ProcessDate');
        $stmtDate = data_get($trxInf, 'STMTDate') ?? data_get($trxInf, 'StmtDate');

        // Accept common variants seen in integrations
        $bankTrxId = data_get($trxInf, 'BankTrxId')
            ?? data_get($trxInf, 'BankTrxID')
            ?? data_get($trxInf, 'BankTrxID' . '') // no-op safety
            ?? data_get($trxInf, 'BankTrxID ')
            ?? data_get($trxInf, 'BankTrxId ')
            ?? data_get($trxInf, 'BankTrxID')
            ?? data_get($trxInf, 'BankTrxID')
            ?? data_get($trxInf, 'BankTrxID')
            ?? data_get($trxInf, 'BankTrxID')
            ?? data_get($trxInf, 'BankTrxID');

        // Also handle BankTrxId only (most common from CTM docs)
        $bankTrxId = $bankTrxId ?? data_get($trxInf, 'BankTrxId');

        $pmtStatus = data_get($trxInf, 'PmtStatus');
        $dueAmtRaw = data_get($trxInf, 'DueAmt');
        $paidAmtRaw = data_get($trxInf, 'PaidAmt');

        // Minimal required checks (but still ACK)
        if (($billingNo === '' && $billNo === '') || $joebppsTrx === '' || !$processDate || !$stmtDate || !$bankTrxId || !$pmtStatus || $dueAmtRaw === null || $paidAmtRaw === null) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess(
                $guid,
                $billerCode,
                $joebppsTrx ?: $fallbackJoebpps,
                (string) $processDate,
                (string) $stmtDate
            );
        }

        // 4) Find bill (BillingNo optional => try billing_no then bill_no)
        $bill = null;

        if ($billingNo !== '') {
            $bill = Requests::where('billing_no', $billingNo)->first();
        }
        if (!$bill && $billNo !== '') {
            $bill = Requests::where('bill_no', $billNo)->first();
        }
        if (!$bill) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess($guid, $billerCode, $joebppsTrx, (string) $processDate, (string) $stmtDate);
        }

        // 5) ✅ Idempotency: exact duplicate notification (same JOEBPPSTrx + same BankTrxId) => ACK
        $storedJoebpps = (string) ($bill->joebpps_trx ?? '');
        $storedBankTrx = (string) ($bill->bank_trx_id ?? '');

        if (
            $storedJoebpps !== '' && $storedBankTrx !== '' &&
            $storedJoebpps === $joebppsTrx &&
            $storedBankTrx === (string) $bankTrxId
        ) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess(
                $guid,
                $billerCode,
                $joebppsTrx,
                (string) $processDate,
                (string) $stmtDate
            );
        }

        // 6) If already paid and we have a stored JOEBPPSTrx, ACK (avoid reprocessing)
        if ($bill->status === 'paid' && !empty($bill->joebpps_trx)) {
            return EfawateerApiResponse::billerReceivePaymentNotificationSuccess(
                $guid,
                $billerCode,
                (string) $bill->joebpps_trx,
                (string) $processDate,
                (string) $stmtDate
            );
        }

        // 7) Amount compare (safe parse)
        $paidAmtFloat = (float) str_replace(',', '', (string) $paidAmtRaw);
        $dueAmtFloat = (float) str_replace(',', '', (string) $dueAmtRaw);

        if ($paidAmtFloat >= $dueAmtFloat && $paidAmtFloat > 0) {
            $bill->status = 'paid';
            $bill->paid_at = now();
        }

        // Always store refs for auditing / retries
        $bill->joebpps_trx = $joebppsTrx;
        $bill->bank_trx_id = (string) $bankTrxId;
        $bill->save();

        // 8) Handle service type specific logic
        $bill->loadMissing(['user', 'certificate', 'contractCertificate', 'contract', 'payments']);

        if ($bill->service_type === 'certificate') {
            // Handle certificate payment logic
            if ($bill->status === 'paid' && $bill->user && !$bill->certificate) {
                $user = $bill->user;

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
                    'contractsAsTenant.reason',
                ]);

                $reportHtml = view('certificates.certificate', compact('user'))->render();

                $arabic = new Arabic();
                $p = $arabic->arIdentify($reportHtml);

                for ($i = count($p) - 1; $i >= 0; $i -= 2) {
                    $utf8ar = $arabic->utf8Glyphs(substr($reportHtml, $p[$i - 1], $p[$i] - $p[$i - 1]));
                    $reportHtml = substr_replace($reportHtml, $utf8ar, $p[$i - 1], $p[$i] - $p[$i - 1]);
                }

                $pdf = Pdf::loadHTML($reportHtml);

                $path = 'certificates/' . Str::random(40) . '.' . time() . '.pdf';
                Storage::disk('public')->put($path, $pdf->output());

                $certificate = $bill->certificate()->create(['file' => $path]);

                $link = asset('storage/' . $certificate->file);
                $message = __('api.certificate_link_msg', ['link' => $link]);
                SendSMS::send($user->phone_number, $message);

                $user->notify(new CertificateReadyNotification($certificate));
            }
        } elseif ($bill->service_type === 'contract') {
            // Handle contract certificate payment logic
            Log::info('Processing contract certificate', [
                'request_id' => $bill->id,
                'contract_id' => $bill->contract_id,
                'status' => $bill->status,
                'has_user' => $bill->user ? true : false,
                'has_contract_certificate' => $bill->contractCertificate ? true : false
            ]);

            if ($bill->status === 'paid' && $bill->user && !$bill->contractCertificate && $bill->contract_id) {
                // Find the specific contract for this request
                $contract = $bill->contract;

                Log::info('Contract lookup result', [
                    'request_id' => $bill->id,
                    'request_contract_id' => $bill->contract_id,
                    'contract_found' => $contract ? true : false,
                    'contract_id' => $contract ? $contract->id : null
                ]);

                if ($contract) {
                    // Load contract relationships
                    $contract->load([
                        'owner',
                        'tenant',
                        'governorate',
                        'district',
                        'village',
                        'neighborhood',
                        'plot',
                        'assetType',
                        'payments'
                    ]);

                    $contractHtml = view('certificates.contract', compact('contract'))->render();

                    $arabic = new Arabic();
                    $p = $arabic->arIdentify($contractHtml);

                    for ($i = count($p) - 1; $i >= 0; $i -= 2) {
                        $utf8ar = $arabic->utf8Glyphs(substr($contractHtml, $p[$i - 1], $p[$i] - $p[$i - 1]));
                        $contractHtml = substr_replace($contractHtml, $utf8ar, $p[$i - 1], $p[$i] - $p[$i - 1]);
                    }

                    $pdf = Pdf::loadHTML($contractHtml);

                    $path = 'contracts/' . Str::random(40) . '.' . time() . '.pdf';
                    Storage::disk('public')->put($path, $pdf->output());

                    $contractCertificate = $bill->contractCertificate()->create([
                        'contract_id' => $bill->contract_id,
                        'file' => $path
                    ]);

                    Log::info('Contract certificate created', [
                        'request_id' => $bill->id,
                        'contract_id' => $bill->contract_id,
                        'contract_certificate_id' => $contractCertificate->id,
                        'file_path' => $path
                    ]);

                    $link = asset('storage/' . $contractCertificate->file);
                    $message = __('api.contract_certificate_link_msg', ['link' => $link]);
                    SendSMS::send($bill->user->phone_number, $message);

                    $bill->user->notify(new ContractCertificateReadyNotification($contractCertificate));
                } else {
                    Log::warning('Contract not found or invalid status', [
                        'request_id' => $bill->id,
                        'request_contract_id' => $bill->contract_id,
                        'user_id' => $bill->user->id
                    ]);
                }
            } else {
                Log::info('Contract certificate conditions not met', [
                    'request_id' => $bill->id,
                    'contract_id' => $bill->contract_id,
                    'status' => $bill->status,
                    'has_user' => $bill->user ? true : false,
                    'has_contract_certificate' => $bill->contractCertificate ? true : false
                ]);
            }
        } elseif ($bill->service_type === 'payment') {
            // Handle payment logic (adapted from ContractAsTenantController)
            if ($bill->status === 'paid' && $bill->user) {
                // First, find and update the specific payment for this request
                $requestPayment = Payment::where('request_id', $bill->id)->first();
                if ($requestPayment) {
                    // Mark this payment as paid
                    $requestPayment->paid_amount = $requestPayment->amount; // Assume full payment
                    $requestPayment->paid_at = now()->toDateString();
                    $requestPayment->status = 'paid';
                    $requestPayment->save();

                    Log::info('Request payment marked as paid via Efawateer', [
                        'request_id' => $bill->id,
                        'payment_id' => $requestPayment->id,
                        'amount' => $requestPayment->amount,
                        'status' => $requestPayment->status
                    ]);
                }

                // Then handle contract payments if they exist
                if ($bill->payments->isNotEmpty()) {
                    $today = now()->toDateString();

                    foreach ($bill->payments as $payment) {
                        // Check if payment belongs to user's contracts as tenant and is not in excluded statuses
                        $contract = $bill->user->contractsAsTenant()
                            ->whereNotIn('status', ['pending', 'declined'])
                            ->where('id', $payment->contract_id)
                            ->first();

                        if (!$contract) {
                            Log::warning('Payment notification: Contract not found or invalid status', [
                                'request_id' => $bill->id,
                                'payment_id' => $payment->id,
                                'contract_id' => $payment->contract_id,
                                'user_id' => $bill->user_id
                            ]);
                            continue;
                        }

                        // Check if payment is active or unpaid
                        if (!in_array($payment->status, ['active', 'unpaid'])) {
                            Log::warning('Payment notification: Payment not in valid status for processing', [
                                'request_id' => $bill->id,
                                'payment_id' => $payment->id,
                                'payment_status' => $payment->status
                            ]);
                            continue;
                        }

                        // Update payment amount (use the bill amount or payment amount)
                        $paymentAmount = min($paidAmtFloat, $payment->amount - $payment->paid_amount);

                        if ($paymentAmount <= 0) {
                            Log::warning('Payment notification: No valid amount to process', [
                                'request_id' => $bill->id,
                                'payment_id' => $payment->id,
                                'paid_amount' => $paidAmtFloat,
                                'remaining_amount' => $payment->amount - $payment->paid_amount
                            ]);
                            continue;
                        }

                        $end_date = \Carbon\Carbon::parse($payment->end_date)->toDateString();

                        // Update paid amount
                        $payment->paid_amount += $paymentAmount;
                        $payment->paid_at = now()->toDateString();


                        // Check if payment is fully paid
                        if ($payment->paid_amount >= $payment->amount) {
                            // Fully paid - check if late
                            if ($today > $end_date) {
                                $payment->status = 'paid_late';
                            } else {
                                $payment->status = 'paid';
                            }
                        } else {
                            // Partially paid - keep as active or unpaid based on date
                            if ($payment->status == 'unpaid') {
                                $payment->status = 'unpaid'; // Keep as unpaid if already unpaid
                            } else {
                                $payment->status = 'active'; // Keep as active if currently active
                            }
                        }

                        $payment->save();

                        Log::info('Payment processed via Efawateer', [
                            'request_id' => $bill->id,
                            'payment_id' => $payment->id,
                            'contract_id' => $contract->id,
                            'user_id' => $bill->user_id,
                            'amount_paid' => $paymentAmount,
                            'total_paid' => $payment->paid_amount,
                            'status' => $payment->status
                        ]);

                        $bill->user->notify(new PaymentReceivedNotification($payment));
                        $contract->owner->notify(new PaymentReceivedOwnerNotification($payment));
                    }
                }
            }
        } else {
            // Log unknown service type
            Log::warning('Payment notification: Unknown service type', [
                'request_id' => $bill->id,
                'service_type' => $bill->service_type,
                'guid' => $guid
            ]);
        }

        // 9) ACK Success
        return EfawateerApiResponse::billerReceivePaymentNotificationSuccess(
            $guid,
            $billerCode,
            $joebppsTrx,
            (string) $processDate,
            (string) $stmtDate
        );
    }


}
