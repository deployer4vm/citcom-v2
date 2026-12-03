<?php

use App\Http\Controllers\Banner\BannerController;
use App\Http\Controllers\Banner\BannerFileController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/banner')->middleware(['auth', 'permission:banner'])->name('banner.')->group(function () {

    // banner
    Route::get('/', [BannerController::class, 'list'])
        ->name('list');

    // autocomplete
    Route::get('autocomplete', [BannerController::class, 'listAutoComplete']);

    Route::get('/create', [BannerController::class, 'create'])
        ->name('create')
        ->middleware('permission:banner_create');
    Route::post('/store', [BannerController::class, 'store'])
        ->name('store')
        ->middleware('permission:banner_create');
    Route::put('/reset-position', [BannerController::class, 'resetPosition'])
        ->name('resetPosition')
        ->middleware('permission:banner_update');
    Route::post('/position-drag', [BannerController::class, 'positionDrag'])
        ->name('positionDrag')
        ->middleware('permission:banner_update');
    Route::get('/{id}/edit', [BannerController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:banner_update');
    Route::put('/{id}', [BannerController::class, 'update'])
        ->name('update')
        ->middleware('permission:banner_update');
    Route::put('/{id}/publish', [BannerController::class, 'publish'])
        ->name('publish')
        ->middleware('permission:banner_update');
    Route::put('/{id}/approval/{approval}', [BannerController::class, 'approval'])
        ->name('approval')
        ->middleware('permission:banner_update');
    Route::put('/{id}/position/{position}', [BannerController::class, 'position'])
        ->name('position')
        ->middleware('permission:banner_update');
    Route::delete('/{id}/force', [BannerController::class, 'forceDelete'])
        ->name('delete.force')
        ->middleware('permission:banner_delete');

    // file
    Route::prefix('{bannerId}/file')->middleware('permission:banner_file')->name('file.')->group(function () {
        Route::get('/', [BannerFileController::class, 'list'])
            ->name('list');

        Route::get('/create', [BannerFileController::class, 'create'])
            ->name('create')
            ->middleware('permission:banner_file_create');
        Route::post('/store', [BannerFileController::class, 'store'])
            ->name('store')
            ->middleware('permission:banner_file_create');
        Route::post('/store/multiple', [BannerFileController::class, 'storeMultiple'])
            ->name('store.multiple')
            ->middleware('permission:banner_file_create');
        Route::put('/reset-position', [BannerFileController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:banner_file_update');
        Route::post('/position-drag', [BannerFileController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:banner_file_update');
        Route::get('/{id}/edit', [BannerFileController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:banner_file_update');
        Route::put('/{id}', [BannerFileController::class, 'update'])
            ->name('update')
            ->middleware('permission:banner_file_update');
        Route::put('/{id}/publish', [BannerFileController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:banner_file_update');
        Route::put('/{id}/position/{position}', [BannerFileController::class, 'position'])
            ->name('position')
            ->middleware('permission:banner_file_update');
        Route::delete('/{id}/force', [BannerFileController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:banner_file_delete');
    });

});