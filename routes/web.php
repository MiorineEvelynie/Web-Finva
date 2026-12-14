<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BotApiController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('home');

// Auth Pages & Actions
Route::get('/auth', [AuthController::class, 'showAuth'])->name('auth');
Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Google OAuth (Laravel Socialite)
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Authenticated Workspace Routes
Route::middleware('auth')->group(function () {
    Route::get('/workspace', [WorkspaceController::class, 'index'])->name('workspace');
    Route::post('/workspace/plan', [WorkspaceController::class, 'updatePlan'])->name('workspace.plan');
    Route::post('/workspace/telegram', [WorkspaceController::class, 'saveTelegramId'])->name('workspace.telegram');
    Route::post('/workspace/telegram/disconnect', [WorkspaceController::class, 'disconnectTelegram'])->name('workspace.telegram.disconnect');
    Route::post('/workspace/sheets', [WorkspaceController::class, 'saveSheet'])->name('workspace.sheets');

    // Checkout / Pembayaran
    Route::get('/checkout', [PaymentController::class, 'show'])->name('checkout');
    Route::post('/checkout', [PaymentController::class, 'store'])->name('checkout.pay');
    Route::get('/checkout/receipt/{reference}', [PaymentController::class, 'receipt'])->name('checkout.receipt');

    Route::post('/auth/bot-password', [AuthController::class, 'setBotPassword'])->name('auth.bot_password');
});

// Bot Telegram API Endpoints (CSRF excluded in bootstrap/app.php)
Route::post('/api/bot/login', [BotApiController::class, 'login'])->middleware('throttle:bot-login');
Route::get('/api/workspace/telegram/by-id/{telegramUserId}', [BotApiController::class, 'lookupByTelegramId'])->middleware('throttle:bot-lookup');

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::view('/privacy', 'privacy')->name('privacy');