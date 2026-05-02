<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChallengeController;
use App\Http\Controllers\Api\CompetitionController;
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
    Route::post('password/forgot', [AuthController::class, 'forgotPassword'])->name('auth.password.forgot');
    Route::post('password/reset', [AuthController::class, 'resetPassword'])->name('auth.password.reset');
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
    Route::post('user/language-preference', [UserController::class, 'updateLanguagePreference'])->name('user.language-preference.update');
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

    // Competitions
    Route::get('competitions', [CompetitionController::class, 'index'])->name('competitions.index');
    Route::post('competitions', [CompetitionController::class, 'store'])->name('competitions.store');
    Route::get('competitions/joined', [CompetitionController::class, 'joined'])->name('competitions.joined');
    Route::get('competitions/{competition}', [CompetitionController::class, 'show'])->name('competitions.show');
    Route::get('competitions/{competition}/summary', [CompetitionController::class, 'summary'])->name('competitions.summary');
    Route::post('competitions/{competition}/join', [CompetitionController::class, 'join'])->name('competitions.join');
    Route::post('competitions/{competition}/zikar', [CompetitionController::class, 'storeZikar'])->name('competitions.zikar.store');
});
