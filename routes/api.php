<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChallengeController;
use App\Http\Controllers\Api\CounterController;
use App\Http\Controllers\Api\ManualEntryController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public auth routes
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('register/verify-otp', [AuthController::class, 'verifyRegistrationOtp'])->name('auth.register.verify-otp');
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');
});

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::post('auth/fcm-token', [AuthController::class, 'updateFcmToken'])->name('auth.fcm-token.update');

    // User
    Route::get('user', [UserController::class, 'show'])->name('user.show');
    Route::post('update-profile', [UserController::class, 'update'])->name('user.update');

    // Counter
    Route::prefix('counter')->name('counter.')->group(function () {
        Route::post('increment', [CounterController::class, 'increment'])->name('increment');
        Route::post('reset', [CounterController::class, 'reset'])->name('reset');
        Route::get('today', [CounterController::class, 'today'])->name('today');
    });

    // Manual entry
    Route::post('manual-entry', [ManualEntryController::class, 'store'])->name('manual-entry.store');

    // Challenges
    Route::get('challenges', [ChallengeController::class, 'index'])->name('challenges.index');
    Route::post('challenge/join', [ChallengeController::class, 'join'])->name('challenges.join');
    Route::get('challenge/{challenge}', [ChallengeController::class, 'show'])->name('challenges.show');
});
