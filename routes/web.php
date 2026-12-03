<?php

use App\Http\Controllers\DashboardController;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// ADMIN
Route::prefix('admin')->middleware('auth')->group(function () {
    //--- dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

// cache
Route::get('clear-cache', function() {
    Artisan::call('cache:clear');
    return back()->with('success', 'Cache cleared');
})->name('cache.clear');

Route::get('optimize-clear', function() {
    Artisan::call('optimize:clear');
    return back()->with('success', ' All cleared');
})->name('optimize.clear');
