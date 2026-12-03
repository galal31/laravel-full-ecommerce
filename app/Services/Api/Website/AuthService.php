<?php

namespace App\Services\Api\Website;

use App\Models\User;
use App\Notifications\Api\SendPasswordResetOtpNotification;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(array $credentials, string $tokenName = 'api-token'): array
    {
        $user = User::whereEmail($credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return ['status' => 'invalid_credentials'];
        }

        if (! $user->is_active) {
            return ['status' => 'inactive'];
        }

        // إنشاء توكن جديد مرتبط باسم الجهاز أو المتصفح
        $token = $user->createToken($tokenName)->plainTextToken;

        return [
            'status' => 'success',
            'user' => $user,
            'token' => $token,
        ];
    }

    public function register(array $userDetails, string $tokenName = 'api-token')
    {
        $user = User::create($userDetails);
        if ($user) {
            $token = $user->createToken($tokenName)->plainTextToken;

            return [
                'status' => 'success', 'user' => $user, 'token' => $token,
            ];
        }

        return ['status' => 'error'];
    }

    public function logout(User $user, bool $deleteAll = false): array
    {
        try {
            if ($deleteAll) {
                $user->tokens()->delete();
            } else {
                $user->currentAccessToken()?->delete();
            }

            return ['status' => 'success'];
        } catch (\Throwable $th) {
            report($th);

            return ['status' => 'error'];
        }
    }

    public function changePassword(User $user, array $passwords, bool $logoutOthers)
    {
        $old = $passwords['old_password'];
        $new = $passwords['new_password'];

        if (! Hash::check($old, $user->password)) {
            return ['status' => 'error'];
        }

        $user->update(['password' => $new]);

        if ($logoutOthers) {
            $user->tokens()->where('id', '!=', $user->currentAccessToken()->id)->delete();

            return ['status' => 'outOther'];
        }

        return ['status' => 'changedOnly'];
    }

    public function sendOtp(string $email)
    {
        $user = User::whereEmail($email)->first();
        if (!$user) {
            return ['status' => 'error'];
        }
        $otp = (string) random_int(000000, 999999);
        DB::table('password_reset_tokens')->updateOrInsert(['email' => $email], ['token' => Hash::make($otp), 'created_at'=> now()]);
        $user->notify(new SendPasswordResetOtpNotification($otp));

        return ['status' => 'success', 'otp' => $otp];

    }

    public function resetPassword(string $email, string $password, string $otp)
    {

        $row = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $row || Carbon::parse($row->created_at)->addMinutes(60)->isPast() || ! Hash::check($otp, $row->token)) {
            return ['status' => 'error'];
        }
        DB::transaction(function () use ($email, $password) {
            $user = User::whereEmail($email)->first();
            $user->password = Hash::make($password);
            $user->save();
            $user->tokens()->delete();
            DB::table('password_reset_tokens')->where('email', $email)->delete();
        });

        return ['status' => 'success'];

    }
}
