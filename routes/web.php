<?php

use App\Helpers\ApiResponse;
use App\Helpers\SendSMS;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\Governorate\GovernorateController;
use App\Http\Controllers\Admin\District\DistrictController;
use App\Http\Controllers\Admin\Plot\PlotController;
use App\Http\Controllers\Admin\Village\VillageController;
use App\Http\Controllers\Admin\Neighborhood\NeighborhoodController;
use App\Http\Controllers\Admin\Settings\SettingsController;
use App\Http\Controllers\Admin\AssetTypes\AssetTypesController;
use App\Http\Controllers\Admin\Type\TypeController;
use App\Http\Controllers\Admin\Contract\ContarctController;
use App\Http\Controllers\Admin\Contract\ContractTermController;
use App\Http\Controllers\Admin\Contract\PaymentTermController;
use App\Http\Controllers\Admin\Pages\PagesController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\Admin\Translations\TranslationsController;
use App\Http\Controllers\Admin\Request\RequestController;
use App\Http\Controllers\Admin\Prices\PriceController;
use App\Http\Controllers\Admin\Delegation\DelegationController as AdminDelegationController;
use App\Http\Controllers\Admin\Faq\FaqController as AdminFaqController;
use App\Http\Controllers\User\Certificate\CertificateController;
use App\Models\User;
use App\Notifications\TestNoti;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;




// login
Route::post('/login', [AuthController::class, 'login'])->name('login')->middleware(['guest']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form')->middleware(['guest']);


// logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth', 'admin'])->name('logout');

// privacy policy
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

// delete account link
Route::get('/delete-account', function () {
    return view('delete-account');
})->name('delete-account');



// dashboard
Route::get('/', [AuthController::class, 'dashboard'])->middleware(['auth', 'admin'])->name('admin.dashboard');

// governorate
Route::get('/governorate', [GovernorateController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.governorates.index');
Route::post('/governorate/store', [GovernorateController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.governorates.store');
Route::put('/governorate/{id}', [GovernorateController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.governorates.update');
Route::delete('/governorate/destroy/{id}', [GovernorateController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.governorates.destroy');

// district
Route::get('/district', [DistrictController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.districts.index');
Route::post('/district/store', [DistrictController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.districts.store');
Route::put('/district/{id}', [DistrictController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.districts.update');
Route::delete('/district/destroy/{id}', [DistrictController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.districts.destroy');

// village
Route::get('/village', [VillageController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.villages.index');
Route::post('/village/store', [VillageController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.villages.store');
Route::put('/village/{id}', [VillageController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.villages.update');
Route::delete('/village/destroy/{id}', [VillageController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.villages.destroy');

// plot
Route::get('/plot', [PlotController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.plots.index');
Route::post('/plot/store', [PlotController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.plots.store');
Route::put('/plot/{id}', [PlotController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.plots.update');
Route::delete('/plot/destroy/{id}', [PlotController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.plots.destroy');

// neighborhood
Route::get('/neighborhood', [NeighborhoodController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.neighborhoods.index');
Route::post('/neighborhood/store', [NeighborhoodController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.neighborhoods.store');
Route::put('/neighborhood/{id}', [NeighborhoodController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.neighborhoods.update');
Route::delete('/neighborhood/destroy/{id}', [NeighborhoodController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.neighborhoods.destroy');

Route::post('/settings/locale', [SettingsController::class, 'setLocale'])->name('admin.settings.locale');

// asset types
Route::get('/assettypes', [AssetTypesController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.assettypes.index');
Route::post('/assettypes/store', [AssetTypesController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.assettypes.store');
Route::put('/assettypes/{id}', [AssetTypesController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.assettypes.update');
Route::delete('/assettypes/destroy/{id}', [AssetTypesController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.assettypes.destroy');

// types
Route::get('/types', [TypeController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.types.index');
Route::post('/types/store', [TypeController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.types.store');
Route::put('/types/{id}', [TypeController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.types.update');
Route::delete('/types/destroy/{id}', [TypeController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.types.destroy');

// contract terms
Route::get('/contractterms', [ContractTermController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.contractterms.index');
Route::post('/contractterms/store', [ContractTermController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.contractterms.store');
Route::put('/contractterms/{id}', [ContractTermController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.contractterms.update');
Route::delete('/contractterms/destroy/{id}', [ContractTermController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.contractterms.destroy');

// payment terms
Route::get('/paymentterms', [PaymentTermController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.paymentterms.index');
Route::post('/paymentterms/store', [PaymentTermController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.paymentterms.store');
Route::put('/paymentterms/{id}', [PaymentTermController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.paymentterms.update');
Route::delete('/paymentterms/destroy/{id}', [PaymentTermController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.paymentterms.destroy');

// users
Route::get('/users', [UserController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.users.index');

// certificate requests
Route::get('/certificate-requests', [RequestController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.requests.index');

// contracts
Route::get('/contracts', [ContarctController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.contracts.index');

// translations
Route::get('/translations', [TranslationsController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.translations.index');
Route::put('/translations/{id}', [TranslationsController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.translations.update');
Route::delete('/translations/{id}', [TranslationsController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.translations.destroy');

// pages
Route::get('/pages', [PagesController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.pages.index');
Route::get('/pages/create', [PagesController::class, 'create'])->middleware(['auth', 'admin'])->name('admin.pages.create');
Route::post('/pages/store', [PagesController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.pages.store');
Route::get('/pages/{id}', [PagesController::class, 'show'])->middleware(['auth', 'admin'])->name('admin.pages.show');
Route::get('/pages/{id}/edit', [PagesController::class, 'edit'])->middleware(['auth', 'admin'])->name('admin.pages.edit');
Route::put('/pages/{id}', [PagesController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.pages.update');
Route::delete('/pages/destroy/{id}', [PagesController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.pages.destroy');
Route::post('/pages/generate-slug', [PagesController::class, 'generateSlug'])->middleware(['auth', 'admin'])->name('admin.pages.generate-slug');

// delegations
Route::get('/delegations', [AdminDelegationController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.delegations.index');
Route::get('/delegations/{id}', [AdminDelegationController::class, 'show'])->middleware(['auth', 'admin'])->name('admin.delegations.show');

// prices
Route::get('/prices', [PriceController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.prices.index');
Route::put('/prices/{id}', [PriceController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.prices.update');

// faqs
Route::get('/faqs', [AdminFaqController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.faqs.index');
Route::post('/faqs', [AdminFaqController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.faqs.store');
Route::put('/faqs/{id}', [AdminFaqController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.faqs.update');
Route::delete('/faqs/destroy/{id}', [AdminFaqController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.faqs.destroy');
Route::post('/faqs/categories', [AdminFaqController::class, 'storeCategory'])->middleware(['auth', 'admin'])->name('admin.faqs.categories.store');
Route::put('/faqs/categories/{id}', [AdminFaqController::class, 'updateCategory'])->middleware(['auth', 'admin'])->name('admin.faqs.categories.update');
Route::delete('/faqs/categories/destroy/{id}', [AdminFaqController::class, 'destroyCategory'])->middleware(['auth', 'admin'])->name('admin.faqs.categories.destroy');


