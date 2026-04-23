<?php

use App\Helpers\ApiResponse;
use App\Helpers\SendSMS;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\Contract\PaymentTermController;
use App\Http\Controllers\Admin\Efawateer\EfawateerController;
use App\Http\Controllers\User\Notification\NotificationController;
use App\Models\User;
use App\Notifications\TestNoti;
use Carbon\Carbon;
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Controllers\User\Contract\AssetsTypeController;
use App\Http\Controllers\User\Contract\ContarctController;
use App\Http\Controllers\User\Contract\ContractAsTenantController;
use App\Http\Controllers\User\Contract\ContractTermController;
use App\Http\Controllers\User\Contract\ContractTerminateController;
use App\Http\Controllers\User\Contract\LocationController;
use App\Http\Controllers\User\TypeController;
use App\Http\Controllers\User\Contract\PaymentTermController as ContractPaymentTermController;
use App\Http\Controllers\User\Certificate\CertificateController;
use App\Http\Controllers\User\Contract\ContactCertificateController;
use App\Http\Controllers\User\Pages\PagesController;
use App\Http\Controllers\User\Translations\TranslationsController;
use App\Http\Controllers\User\Delegation\DelegationController;
use App\Http\Controllers\User\Delegation\DelegateController;
use App\Http\Controllers\User\Faq\FaqController as UserFaqController;
use App\Http\Middleware\SetLocaleMiddleware;
use App\Http\Middleware\XApiTokenMiddlleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {

    $user = $request->user();

    return ApiResponse::success($user->fresh(), 'User data');
})->middleware('auth:sanctum', 'user');



Route::group(['prefix' => 'user'], function () {
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::post('/send-otp', [UserAuthController::class, 'sendOtp'])->middleware(['auth:sanctum', 'user']);
    Route::post('/login', [UserAuthController::class, 'login']);
    Route::post('/logout', [UserAuthController::class, 'logout'])->middleware(['auth:sanctum', 'user']);
    Route::post('/verify-otp', [UserAuthController::class, 'verifyOtp'])->middleware(['auth:sanctum', 'user']);

    // id
    Route::post('/check-id', [UserAuthController::class, 'checkId'])->middleware(['auth:sanctum', 'user', 'otp']);
    Route::post('/confirm-id', [UserAuthController::class, 'confirmId'])->middleware(['auth:sanctum', 'user', 'otp']);


    // forgot password
    Route::post('/forgot-password', [UserAuthController::class, 'forgotPassword']);
    Route::post('/verify-forgot-password', [UserAuthController::class, 'verifyForgotPasswordOtp']);
    Route::post('/change-forgot-password', [UserAuthController::class, 'changeForgotPassword']);

    // change phone
    Route::post('/change-phone', [UserAuthController::class, 'changePhone'])->middleware(['auth:sanctum', 'user', 'otp']);
    Route::post('/change-phone-number', [UserAuthController::class, 'changePhoneNumber'])->middleware(['auth:sanctum', 'user', 'otp']);

    // change password
    Route::post('/change-password', [UserAuthController::class, 'changePassword'])->middleware(['auth:sanctum', 'user']);

    // contract Locations
    Route::get('/contract/locations/governorates', [LocationController::class, 'getGovernorates'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/contract/locations/districts', [LocationController::class, 'getDistricts'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/contract/locations/villages', [LocationController::class, 'getVillages'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/contract/locations/plots', [LocationController::class, 'getPlots'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/contract/locations/neighborhoods', [LocationController::class, 'getNeighborhoods'])->middleware(['auth:sanctum', 'user', 'verified']);

    // contract Asset Types
    Route::get('/contract/asset-types', [AssetsTypeController::class, 'getAssetTypes'])->middleware(['auth:sanctum', 'user', 'verified']);

    // contract Types
    Route::get('/contract/types', [TypeController::class, 'getTypes'])->middleware(['auth:sanctum', 'user', 'verified']);

    // contract Contract Terms
    Route::get('/contract/contract-terms', [ContractTermController::class, 'getContractTerms'])->middleware(['auth:sanctum', 'user', 'verified']);

    // contract Payment Terms

    Route::get('/contract/payment-terms', [ContractPaymentTermController::class, 'getPaymentTerms'])->middleware(['auth:sanctum', 'user', 'verified']);

    // contract
    Route::get('/contracts', [ContarctController::class, 'getContracts'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/contract', [ContarctController::class, 'getContract'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/contract/create', [ContarctController::class, 'createContract'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/contract/cancel', [ContarctController::class, 'cancelContract'])->middleware(['auth:sanctum', 'user', 'verified']);

    // contract as tenant
    Route::get('/contracts/tenant', [ContractAsTenantController::class, 'getContractsAsTenant'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/contract/tenant', [ContractAsTenantController::class, 'getContractAsTenant'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/contract/tenant/accept', [ContractAsTenantController::class, 'acceptContractAsTenant'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/contract/tenant/decline', [ContractAsTenantController::class, 'declineContractAsTenant'])->middleware(['auth:sanctum', 'user', 'verified']);


    // contract terminate
    Route::post('/contract/terminate', [ContractTerminateController::class, 'terminateContract'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/contract/decide-terminate', [ContractTerminateController::class, 'decideTerminate'])->middleware(['auth:sanctum', 'user', 'verified']);

    // check user
    Route::post('/contract/check-user', [ContarctController::class, 'checkUser'])->middleware(['auth:sanctum', 'user', 'verified']);

    // certificate
    Route::post('/certificate/create', [CertificateController::class, 'createCertificate'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/certificate/requests', [CertificateController::class, 'getCertificateRequests'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/certificate/contract/create', [ContactCertificateController::class, 'createContractCertificate'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/certificate/contract/requests', [ContactCertificateController::class, 'getContractCertificateRequests'])->middleware(['auth:sanctum', 'user', 'verified']);

    // translations
    Route::get('/translations', [TranslationsController::class, 'getTranslations']);
    Route::post('/translation/create', [TranslationsController::class, 'createTranslation']);
    Route::post('/translations/create', [TranslationsController::class, 'bulkCreateTranslations']);

    // pages
    Route::get('/pages', [PagesController::class, 'getAllPages']);
    Route::get('/pages/{slug}', [PagesController::class, 'getPageBySlug']);

    // notifications
    Route::get('/notifications', [NotificationController::class, 'getNotifications'])->middleware(['auth:sanctum', 'user']);

    // faqs
    Route::get('/faqs', [UserFaqController::class, 'getFaqs']);

    // account deletion
    Route::get('/show-delete-account', [UserAuthController::class, 'showDeleteAccount']);
    Route::post('/delete-account', [UserAuthController::class, 'deleteAccount'])->middleware(['auth:sanctum', 'user']);

    // ===== Delegation (Wakala) - Owner Side =====
    Route::get('/delegations', [DelegationController::class, 'getDelegations'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/delegation', [DelegationController::class, 'getDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegation/create', [DelegationController::class, 'createDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegation/suspend', [DelegationController::class, 'suspendDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegation/reactivate', [DelegationController::class, 'reactivateDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegation/terminate', [DelegationController::class, 'terminateDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegation/decide-terminate', [DelegationController::class, 'decideTerminateDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegation/check-delegate', [DelegationController::class, 'checkDelegate'])->middleware(['auth:sanctum', 'user', 'verified']);

    // ===== Delegation (Wakala) - Delegate Side =====
    Route::get('/delegate/delegations', [DelegateController::class, 'getDelegations'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/delegate/delegation', [DelegateController::class, 'getDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/delegation/sign', [DelegateController::class, 'signDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/delegation/decline', [DelegateController::class, 'declineDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/delegation/terminate', [DelegateController::class, 'terminateDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/delegation/decide-terminate', [DelegateController::class, 'decideTerminateDelegation'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/contract/create', [DelegateController::class, 'createContract'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/contract/cancel', [DelegateController::class, 'cancelContract'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/contract/terminate', [DelegateController::class, 'terminateContract'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::post('/delegate/contract/decide-terminate', [DelegateController::class, 'decideTerminateContract'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/delegate/contracts', [DelegateController::class, 'getContracts'])->middleware(['auth:sanctum', 'user', 'verified']);
    Route::get('/delegate/contract', [DelegateController::class, 'getContract'])->middleware(['auth:sanctum', 'user', 'verified']);

});

Route::prefix('efawateer')->group(function () {
    Route::post('/billpull', [EfawateerController::class, 'billPull'])->withoutMiddleware([
        'throttle:60,1',
        SetLocaleMiddleware::class,
        XApiTokenMiddlleware::class,
    ]);
    Route::post('/billpay', [EfawateerController::class, 'billPay'])->withoutMiddleware([
        'throttle:60,1',
        SetLocaleMiddleware::class,
        XApiTokenMiddlleware::class,
    ]);




});

