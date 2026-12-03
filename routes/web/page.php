<?php

use App\Http\Controllers\Page\PageController;
use App\Http\Controllers\Page\PageMediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/page')->middleware(['auth', 'permission:page'])->name('page.')->group(function () {

    // page
    Route::get('/', [PageController::class, 'list'])
        ->name('list');

    // autocomplete
    Route::get('autocomplete', [PageController::class, 'listAutoComplete']);

    Route::get('/create', [PageController::class, 'create'])
        ->name('create')
        ->middleware('permission:page_create');
    Route::post('/store', [PageController::class, 'store'])
        ->name('store')
        ->middleware('permission:page_create');
    Route::put('/reset-position', [PageController::class, 'resetPosition'])
        ->name('resetPosition')
        ->middleware('permission:page_update');
    Route::get('/{id}/edit', [PageController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:page_update');
    Route::put('/{id}', [PageController::class, 'update'])
        ->name('update')
        ->middleware('permission:page_update');
    Route::put('/{id}/publish', [PageController::class, 'publish'])
        ->name('publish')
        ->middleware('permission:page_update');
    Route::put('/{id}/approval/{approval}', [PageController::class, 'approval'])
        ->name('approval')
        ->middleware('permission:page_update');
    Route::put('/{id}/position/{position}', [PageController::class, 'position'])
        ->name('position')
        ->middleware('permission:page_update');
    Route::delete('/{id}/force', [PageController::class, 'forceDelete'])
        ->name('delete.force')
        ->middleware('permission:page_delete');

    // media
    Route::prefix('{pageId}/media')->middleware('permission:page_media')->name('media.')->group(function () {
        Route::get('/', [PageMediaController::class, 'list'])
            ->name('list');

        Route::get('/create', [PageMediaController::class, 'create'])
            ->name('create')
            ->middleware('permission:page_media_create');
        Route::post('/store', [PageMediaController::class, 'store'])
            ->name('store')
            ->middleware('permission:page_media_create');
        Route::put('/reset-position', [PageMediaController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:page_media_update');
        Route::post('/position-drag', [PageMediaController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:page_media_update');
        Route::get('/{id}/edit', [PageMediaController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:page_media_update');
        Route::put('/{id}', [PageMediaController::class, 'update'])
            ->name('update')
            ->middleware('permission:page_media_update');
        Route::put('/{id}/publish', [PageMediaController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:page_media_update');
        Route::put('/{id}/position/{position}', [PageMediaController::class, 'position'])
            ->name('position')
            ->middleware('permission:page_media_update');
        Route::delete('/{id}/force', [PageMediaController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:page_media_delete');
    });
});