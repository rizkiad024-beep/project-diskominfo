<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\SupportPortalController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', [SupportPortalController::class, 'home'])->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/register', [CustomerAuthController::class, 'create'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'store'])->middleware('throttle:registration')->name('register.store');
    Route::get('/login', [CustomerAuthController::class, 'login'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'authenticate'])->middleware('throttle:login')->name('login.authenticate');
    Route::get('/forgot-password', [CustomerAuthController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->middleware('throttle:login')->name('password.email');
    Route::get('/reset-password/{token}', [CustomerAuthController::class, 'resetPassword'])->name('password.reset');
    Route::post('/reset-password', [CustomerAuthController::class, 'updatePassword'])->middleware('throttle:login')->name('password.update');
});

Route::post('/logout', [CustomerAuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/live', [UserDashboardController::class, 'live'])->name('dashboard.live');
    Route::post('/tickets/{ticket}/messages', [UserDashboardController::class, 'storeMessage'])->middleware('throttle:ticket-write')->name('tickets.messages.store');
    Route::get('/open-ticket', [SupportPortalController::class, 'create'])->name('tickets.create');
    Route::post('/open-ticket', [SupportPortalController::class, 'store'])->middleware('throttle:ticket-write')->name('tickets.store');
});
Route::get('/email/verify', fn () => view('auth.verify-email'))->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('tickets.create')->with('status', 'Email berhasil diverifikasi.');
})->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'Tautan verifikasi baru telah dikirim.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
Route::get('/check-ticket', [SupportPortalController::class, 'check'])->name('tickets.check');
Route::post('/check-ticket', [SupportPortalController::class, 'showStatus'])->middleware('throttle:ticket-status')->name('tickets.status');
