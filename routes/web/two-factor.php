<?php

use App\Http\Controllers\Auth\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::prefix('two-factor')->name('two-factor.')->middleware('guest')->group(function () {
    Route::get('challenge', [TwoFactorController::class, 'challenge'])->name('challenge');
    Route::post('challenge', [TwoFactorController::class, 'verify'])->middleware('throttle:two-factor')->name('verify');
    Route::get('setup', [TwoFactorController::class, 'setup'])->name('setup');
    Route::post('setup', [TwoFactorController::class, 'confirm'])->middleware('throttle:two-factor')->name('confirm');
    Route::post('cancel', [TwoFactorController::class, 'cancel'])->name('cancel');
});

Route::prefix('account/security')->name('two-factor.settings.')->middleware('auth')->group(function () {
    Route::get('/', [TwoFactorController::class, 'settings'])->name('show');
    Route::get('setup', [TwoFactorController::class, 'settingsSetup'])->name('setup');
    Route::post('setup', [TwoFactorController::class, 'startSetup'])->middleware('throttle:two-factor')->name('start');
    Route::post('confirm', [TwoFactorController::class, 'confirmSettings'])->middleware('throttle:two-factor')->name('confirm');
    Route::post('recovery-codes', [TwoFactorController::class, 'regenerateRecoveryCodes'])->middleware('throttle:two-factor')->name('recovery');
    Route::post('disable', [TwoFactorController::class, 'disable'])->middleware('throttle:two-factor')->name('disable');
});
