<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // LOGIN: Wajib aktif agar user bisa masuk
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // REGISTER & FORGOT PASSWORD: Dimatikan untuk keamanan internal
    // Route::get('register', ...);
    // Route::post('register', ...);
    // Route::get('forgot-password', ...);
    // Route::post('forgot-password', ...);
    
    // RESET PASSWORD: Dimatikan karena forgot-password tidak aktif
    /*
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
    */
});

Route::middleware('auth')->group(function () {
    // EMAIL VERIFICATION: Dimatikan karena pendaftaran dilakukan Admin
    /*
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->middleware('throttle:6,1')->name('verification.send');
    */

    // CONFIRM PASSWORD: Perlu untuk keamanan saat mau ubah data sensitif
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // UPDATE PASSWORD: Wajib aktif agar user bisa ganti password sendiri
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // LOGOUT: Wajib aktif
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});