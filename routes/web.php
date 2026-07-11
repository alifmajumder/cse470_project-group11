<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MissedCallController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home');
});

Route::get('/register', [AuthController::class, 'create']);
Route::post('/register', [AuthController::class, 'store']);

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

// --------------------------------------------------------------------------
// Feature 2: SMS Alert & Missed Call System
// --------------------------------------------------------------------------

/*
 * Telephony provider webhook — no CSRF needed (external POST from IVR platform).
 * The MissedCallController validates an optional X-Webhook-Token header instead.
 */
Route::post('/webhook/missed-call', [MissedCallController::class, 'handleWebhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('webhook.missed-call');

/*
 * Admin-only endpoint to broadcast job alerts for a specific task.
 * Protect with your auth middleware once authentication is wired up.
 */
Route::post('/sms/send-alert', [SmsController::class, 'sendAlertViaHttp'])
    ->middleware(['auth'])
    ->name('sms.send-alert');

Route::get('/sms/dashboard', [SmsController::class, 'dashboard'])
    ->name('sms.dashboard');

// Language switcher — stores chosen locale in session
Route::get('/lang/{locale}', function (string $locale) {
    $supported = ['en', 'bn'];
    if (in_array($locale, $supported, true)) {
        session(['locale' => $locale]);
    }
    return redirect()->back()->withHeaders(['Vary' => 'Accept-Language']);
})->name('lang.switch')->where('locale', 'en|bn');

// --------------------------------------------------------------------------
// Feature 19: Admin Dashboard & User Verification
// --------------------------------------------------------------------------

Route::get('/admin/users', [AdminController::class, 'index'])
    ->middleware('auth');
    
Route::post('/admin/verify/{id}', [AdminController::class, 'verifyUser'])
    ->middleware('auth');