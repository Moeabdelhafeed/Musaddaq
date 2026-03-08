<?php

namespace App\Http\Controllers\User;

use App\Helpers\ApiResponse;
use App\Helpers\OcrHelper;
use App\Helpers\SendSMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ForgotPasswordOtp;
use App\Models\ChangePhoneOtp;
use App\Models\OTP;
use App\Models\Role;
use App\Models\User;
use Codesmiths\LaravelOcrSpace\Enums\Language;
use Codesmiths\LaravelOcrSpace\Enums\OcrSpaceEngine;
use Codesmiths\LaravelOcrSpace\Facades\OcrSpace;
use Codesmiths\LaravelOcrSpace\OcrSpaceOptions;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use function PHPUnit\Framework\isNull;

use App\Notifications\WelcomeNotification;

class AuthController extends Controller
{
    // Set to true to return OTP in response instead of sending SMS
    protected $testing = false;
    protected $enableAccountDeletion = true;
    protected $showDeleteButton = false;

    public function register(Request $request)
    {
        $request->validate([
            'policy_agreed' => 'required|boolean',
            'phone_number' => 'required|string|max:255|unique:users,phone_number',
            'password' => 'required|string|min:8|max:255|confirmed',
            'fcm_token' => 'required|string|max:255',
        ]);

        if (!$request->policy_agreed) {
            return ApiResponse::error(__('api.policy_not_agreed'), null, 401);
        }

        $role = Role::where('name', 'user')->first();

        $usersFcm = User::where('fcm_token', $request->fcm_token)->get();

        if (count($usersFcm) > 0) {
            $usersFcm->each(function ($user) {
                $user->fcm_token = null;
                $user->save();
            });
        }


        $user = User::create([
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'fcm_token' => $request->fcm_token
        ]);

        $user->notify(new WelcomeNotification());




        $token = $user->createToken('user_token', ['*'], now()->addDays(1))->plainTextToken;



        $otp = OTP::create([
            'user_id' => $user->id,
            'otp' => random_int(100000, 999999),
            'expires_at' => now()->addMinutes(5),
        ]);

        if (!$this->testing) {
            $msg = __('api.otp_message', ['otp' => $otp->otp]);
            SendSMS::send($user->phone_number, $msg);
        }

        $responseData = ['token' => $token, 'user' => $user->fresh()];
        if ($this->testing) {
            $responseData['otp'] = $otp->otp;
        }

        return ApiResponse::success($responseData, __('api.user_registered'));
    }

    public function sendOtp(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }
        $user->otps()->delete();


        $otp = OTP::create([
            'user_id' => $user->id,
            'otp' => random_int(100000, 999999),
            'expires_at' => now()->addMinutes(5),
        ]);

        if (!$this->testing) {
            $msg = __('api.otp_message', ['otp' => $otp->otp]);
            SendSMS::send($user->phone_number, $msg);
        }

        $responseData = ['user' => $user->fresh()];
        if ($this->testing) {
            $responseData['otp'] = $otp->otp;
        }

        return ApiResponse::success($responseData, __('api.otp_sent'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'remember_me' => 'required|boolean',
            'phone_number' => 'required|string|max:255|exists:users,phone_number',
            'password' => 'required|string|max:255',
            'fcm_token' => 'required|string|max:255',
        ]);

        $user = User::where('phone_number', $request->phone_number)->first();






        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }

        if (!Hash::check($request->password, $user->password)) {
            return ApiResponse::error(__('api.invalid_credentials'), null, 401);
        }

        if ($user->role->name !== 'user') {
            return ApiResponse::error(__('api.user_not_admin'), null, 401);
        }

        $usersFcm = User::where('fcm_token', $request->fcm_token)->get();

        if (count($usersFcm) > 0) {
            $usersFcm->each(function ($user) {
                $user->fcm_token = null;
                $user->save();
            });
        }

        $user->fcm_token = $request->fcm_token;
        $user->save();





        if ($user->phone_number_verified_at === null) {
            $token = $user->createToken('user_token', ['*'], now()->addDays(1))->plainTextToken;
            $otp = OTP::create([
                'user_id' => $user->id,
                'otp' => random_int(100000, 999999),
                'expires_at' => now()->addMinutes(5),
            ]);

            if (!$this->testing) {
                $msg = __('api.otp_message', ['otp' => $otp->otp]);
                SendSMS::send($user->phone_number, $msg);
            }

            $responseData = ['user' => $user->fresh(), 'token' => $token];
            if ($this->testing) {
                $responseData['otp'] = $otp->otp;
            }

            return ApiResponse::success($responseData, __('api.user_not_verified'));
        }

        if ($user->id_verified_at === null) {
            $token = $user->createToken('user_token', ['*'], now()->addDays(1))->plainTextToken;
            return ApiResponse::success(['user' => $user->fresh(), 'token' => $token], __('api.user_not_verified'));

        }

        if ($request->remember_me) {
            $token = $user->createToken('user_token', ['*'], now()->addDays(30))->plainTextToken;
        } else {
            $token = $user->createToken('user_token', ['*'], now()->addDays(1))->plainTextToken;
        }



        return ApiResponse::success(['token' => $token, 'user' => $user->fresh()], __('api.login_successful'));

    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return ApiResponse::success(null, __('api.logout_successful'));
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'remember_me' => 'required|boolean',
            'otp' => 'required|string|max:255',
        ]);

        $user = $request->user();
        $otp = $user->otps()->where('otp', $request->otp)->where('expires_at', '>', now())->first();

        if (!$otp) {
            return ApiResponse::error(__('api.invalid_otp'), null, 401);
        }



        $user->phone_number_verified_at = now();
        $user->save();



        $user->tokens()->delete();
        $user->otps()->delete();

        if ($request->remember_me) {
            $token = $user->createToken('user_token', ['*'], now()->addDays(30))->plainTextToken;
        } else {
            $token = $user->createToken('user_token', ['*'], now()->addDays(1))->plainTextToken;
        }

        return ApiResponse::success(['token' => $token, 'user' => $user->fresh()], __('api.otp_verified'));

    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:255|exists:users,phone_number',
        ]);

        $user = User::where('phone_number', $request->phone_number)->first();

        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }



        $user->forgotPasswordOtps()->delete();
        $otp = ForgotPasswordOtp::create([
            'user_id' => $user->id,
            'otp' => random_int(100000, 999999),
            'expires_at' => now()->addMinutes(5),
        ]);

        if (!$this->testing) {
            $msg = __('api.otp_message', ['otp' => $otp->otp]);
            SendSMS::send($user->phone_number, $msg);
        }

        $responseData = ['user' => $user->fresh()];
        if ($this->testing) {
            $responseData['otp'] = $otp->otp;
        }

        return ApiResponse::success($responseData, __('api.forgot_password_otp_sent'));

    }


    public function verifyForgotPasswordOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255|exists:users,phone_number',
        ]);

        $user = User::where('phone_number', $request->phone_number)->first();



        $otp = $user->forgotPasswordOtps()->where('otp', $request->otp)->where('expires_at', '>', now())->first();

        if (!$otp) {
            return ApiResponse::error(__('api.invalid_otp'), null, 401);
        }


        return ApiResponse::success(['user' => $user->fresh()], __('api.forgot_password_otp_verified'));

    }

    public function changeForgotPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|max:255|confirmed',
            'phone_number' => 'required|string|max:255|exists:users,phone_number',
            'otp' => 'required|string|max:255',
        ]);

        $user = User::where('phone_number', $request->phone_number)->first();

        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }

        $otp = $user->forgotPasswordOtps()->where('otp', $request->otp)->where('expires_at', '>', now())->first();

        if (!$otp) {
            return ApiResponse::error(__('api.invalid_otp'), null, 401);
        }

        $user->tokens()->delete();
        $user->forgotPasswordOtps()->delete();

        $user->password = Hash::make($request->password);
        $user->save();

        return ApiResponse::success(['user' => $user->fresh()], __('api.forgot_password_changed'));
    }


    public function changePhone(Request $request)
    {

        $request->validate([
            'new_phone_number' => 'required|string|max:255|unique:users,phone_number',
        ]);

        $user = $request->user();

        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }



        $user->changePhoneOtps()->delete();
        $otp = ChangePhoneOtp::create([
            'user_id' => $user->id,
            'new_phone_number' => $request->new_phone_number,
            'otp' => random_int(100000, 999999),
            'expires_at' => now()->addMinutes(5),
        ]);

        if (!$this->testing) {
            $msg = __('api.otp_message', ['otp' => $otp->otp]);
            SendSMS::send($request->new_phone_number, $msg);
        }

        $responseData = ['user' => $user->fresh(), 'new_phone_number' => $request->new_phone_number];
        if ($this->testing) {
            $responseData['otp'] = $otp->otp;
        }

        return ApiResponse::success($responseData, __('api.change_phone_otp_sent'));

    }


    public function changePhoneNumber(Request $request)
    {

        $request->validate([
            'otp' => 'required|string|max:255',
        ]);
        $user = $request->user();



        $otp = $user->changePhoneOtps()->where('otp', $request->otp)->where('expires_at', '>', now())->first();

        if (!$otp) {
            return ApiResponse::error(__('api.invalid_otp'), null, 401);
        }

        $user->tokens()->delete();
        $user->changePhoneOtps()->delete();



        $user->phone_number = $otp->new_phone_number;
        $user->phone_number_verified_at = now();
        $user->save();

        $token = $user->createToken('user_token', ['*'], now()->addDays(1))->plainTextToken;

        return ApiResponse::success(['user' => $user->fresh(), 'new_phone_number' => $otp->new_phone_number, 'token' => $token], __('api.change_phone_changed'));

    }



    public function checkId(Request $request)
    {
        $request->validate([
            'id' => 'required|image|max:5000',
        ]);

        // Get uploaded image
        $image = $request->file('id');

        $data = OcrHelper::getText($image);

        if ($data['is_adult'] === false) {
            return ApiResponse::error(__('api.user_must_be_18_or_older'), null, 401);
        }

        return ApiResponse::success($data, null);
    }

    public function confirmId(Request $request)
    {
        $request->validate([
            'id' => 'required|image|max:5000',
        ]);

        $user = $request->user();

        // Get uploaded image
        $image = $request->file('id');

        $data = OcrHelper::getText($image);


        if (is_null($data['name_en']) || is_null($data['name_ar']) || is_null($data['national_number'])) {
            return ApiResponse::error(__('api.invalid_id'), null, 401);
        }
        if ($data['is_adult'] === false) {
            return ApiResponse::error(__('api.user_must_be_18_or_older'), null, 401);
        }
        if (!is_null($user->national_id)) {
            return ApiResponse::error(__('api.id_already_confirmed'), null, 401);
        }
        $user->update([
            'name' => $data['name_en'],
            'name_ar' => $data['name_ar'],
            'national_id' => $data['national_number'],
            'id_verified_at' => now(),
        ]);


        return ApiResponse::success(['user' => $user->fresh()], null);
    }

    public function changePassword(Request $request)
    {

        $request->validate([

            'old_password' => 'required|string|max:255',

            'password' => 'required|string|min:8|max:255|confirmed',

        ]);



        $user = $request->user();



        if (!$user) {

            return ApiResponse::error(__('api.user_not_found'), null, 404);

        }



        if (!Hash::check($request->old_password, $user->password)) {

            return ApiResponse::error(__('api.invalid_old_password'), ['old_password' => [__('api.invalid_old_password')]], 401);

        }



        $user->tokens()->delete();



        $user->password = Hash::make($request->password);

        $user->save();



        $token = $user->createToken('user_token', ['*'], now()->addDays(30))->plainTextToken;



        return ApiResponse::success(['user' => $user->fresh(), 'token' => $token], __('api.password_changed'));

    }

    public function showDeleteAccount(Request $request)
    {
        return ApiResponse::success(['show_delete' => $this->showDeleteButton], null);
    }

    public function deleteAccount(Request $request)
    {
        if (!$this->enableAccountDeletion) {
            return ApiResponse::error(__('api.account_deletion_disabled') ?? 'Account deletion is currently disabled.', null, 403);
        }

        $user = $request->user();

        if (!$user) {
            return ApiResponse::error(__('api.user_not_found'), null, 404);
        }

        $user->tokens()->delete();
        $user->delete();

        return ApiResponse::success(null, __('api.account_deleted_successfully') ?? 'Account deleted successfully.');
    }

}
