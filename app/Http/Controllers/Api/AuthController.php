<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdateFcmTokenRequest;
use App\Http\Requests\Auth\VerifyRegistrationOtpRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const MOCK_REGISTRATION_OTP = '0303';

    public function register(RegisterRequest $request): JsonResponse
    {
        $registrationData = $request->validated();
        $deviceName = $registrationData['device_name'] ?? 'mobile';
        unset($registrationData['device_name']);

        $otpToken = Str::random(64);

        Cache::put($this->registrationOtpCacheKey($otpToken), [
            'user' => $registrationData,
            'device_name' => $deviceName,
        ], now()->addMinutes(10));

        return response()->json([
            'message' => 'OTP sent successfully.',
            'otp_token' => $otpToken,
        ]);
    }

    public function verifyRegistrationOtp(VerifyRegistrationOtpRequest $request): JsonResponse
    {
        $otpToken = $request->input('otp_token');
        $cacheKey = $this->registrationOtpCacheKey($otpToken);
        $pendingRegistration = Cache::get($cacheKey);

        if ($pendingRegistration === null) {
            throw ValidationException::withMessages([
                'otp_token' => ['The OTP token is invalid or expired.'],
            ]);
        }

        if ($request->input('otp') !== self::MOCK_REGISTRATION_OTP) {
            throw ValidationException::withMessages([
                'otp' => ['The provided OTP is incorrect.'],
            ]);
        }

        Validator::make($pendingRegistration['user'], [
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
        ])->validate();

        /** @var User $user */
        $user = User::query()->create($pendingRegistration['user']);

        Cache::forget($cacheKey);

        $token = $user->createToken($pendingRegistration['device_name'])->plainTextToken;

        return response()->json([
            'message' => 'Registration successful.',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        /** @var User|null $user */
        $user = User::query()->where('phone', $request->input('phone'))->first();

        if ($user === null || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'phone' => ['The provided credentials are incorrect.'],
            ]);
        }

        if ($request->has('fcm_token')) {
            $user->forceFill([
                'fcm_token' => $request->input('fcm_token'),
            ])->save();
        }

        $token = $user->createToken($request->input('device_name', 'mobile'))->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        $user?->forceFill([
            'fcm_token' => null,
        ])->save();

        $user?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out.',
        ]);
    }

    public function updateFcmToken(UpdateFcmTokenRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $user->forceFill([
            'fcm_token' => $request->input('fcm_token'),
        ])->save();

        return response()->json([
            'message' => 'FCM token updated successfully.',
            'user' => $user,
        ]);
    }

    private function registrationOtpCacheKey(string $otpToken): string
    {
        return "registration_otp:{$otpToken}";
    }
}
