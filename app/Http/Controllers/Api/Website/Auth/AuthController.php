<?php

namespace App\Http\Controllers\Api\Website\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Website\Auth\ChangePasswordRequest;
use App\Http\Requests\Api\Website\Auth\LoginRequest;
use App\Http\Requests\Api\Website\Auth\RegisterRequest;
use App\Http\Resources\Api\Website\UserResource;
use App\Services\Api\Website\AuthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');
        $deviceName = $this->getDeviceName($request);

        $result = $this->authService->login($credentials, $deviceName);

        return match ($result['status']) {
            'invalid_credentials' => ApiResponse::error(__('auth.failed'), 401),
            'inactive' => ApiResponse::error(__('auth.inactive'), 403),
            'success' => ApiResponse::success([
                'token' => $result['token'],
                'user' => new UserResource($result['user']),
            ], __('auth.login_success')),
        };
    }

    public function register(RegisterRequest $request)
    {
        $userData = $request->validated();
        $userData['is_active'] = 1;

        $device_name = $request->device_name ?: $this->getDeviceName($request);
        $result = $this->authService->register($userData, $device_name);

        return match ($result['status']) {
            'error' => ApiResponse::error(__('auth.register_failed'), 500),
            'success' => ApiResponse::success([
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ], __('auth.register_success'), 201),
        };
    }

    public function logout(Request $request)
    {
        $result = $this->authService->logout(
            $request->user(),
            $request->boolean('deleteAll')
        );

        return match ($result['status']) {
            'error' => ApiResponse::error(__('auth.logout_failed'), 500),
            'success' => ApiResponse::success(null, __('auth.logout_success')),
        };
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $user = $request->user();
        $passwords = ['old_password'=>$request->old_password,'new_password'=>$request->new_password];
        try {
            $result = $this->authService->changePassword($user,$passwords,$request->boolean('logoutOthers'));
            return match ($result['status']) {
                'outOther' => ApiResponse::success(null, __('auth.change_password_logout_others')),
                'changedOnly' => ApiResponse::success(null, __('auth.change_password_success')),
                'error' => ApiResponse::error(__('auth.old_password_incorrect'), 422),
            };
        } catch (\Throwable $th) {
            report($th);
            return ApiResponse::error(__('auth.change_password_failed'), 500);
        }
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email'=>['required','email']
        ]);

        $result = $this->authService->sendOtp($request->email);
        return match ($result['status']) {
            'error' => ApiResponse::error(__('auth.email_sent_if_exists')),
            'success' => ApiResponse::success(null, __('auth.email_sent_if_exists'))
        };


    }

    public function resetPassword(Request $request)
    {
        $request->validate(
            [
                'email'=>['required','email'],
                'otp' => ['required','string','min:6'],
                'password' => ['required','string','min:8']
            ]
        );

        $result = $this->authService->resetPassword($request->email, $request->password, $request->otp);
        return match ($result['status']) {
            'error' => ApiResponse::error(__('auth.otp_errors'), 500),
            'success' => ApiResponse::success(null, __('auth.password_reset_success'))
        };
    }

    // ai gen function to det name of device
    private function getDeviceName(Request $request): string
    {

        $userAgent = $request->userAgent() ?? '';

        return match (true) {
            str_contains($userAgent, 'PostmanRuntime') => 'Postman',
            str_contains($userAgent, 'Edg') => 'Edge',
            str_contains($userAgent, 'Chrome') => 'Chrome',
            str_contains($userAgent, 'Firefox') => 'Firefox',
            str_contains($userAgent, 'Safari') => 'Safari',
            $userAgent !== '' => $userAgent,
            default => 'Unknown Device',
        };
    }
}
