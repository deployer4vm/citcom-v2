<?php

use App\MainCms\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// after login
Route::middleware('auth')->group(function () {
    //--- dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.fe');
});
