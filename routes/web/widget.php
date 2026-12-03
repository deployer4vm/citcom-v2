<?php

use App\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/widget')->middleware(['auth', 'permission:widget'])->name('widget.')->group(function () {

    // widget
    Route::get('/', [WidgetController::class, 'list'])
        ->name('list');

    Route::get('/create/{type}', [WidgetController::class, 'create'])
        ->name('create')
        ->middleware('permission:widget_create');
    Route::post('/store/{type}', [WidgetController::class, 'store'])
        ->name('store')
        ->middleware('permission:widget_create');
    Route::put('/reset-position', [WidgetController::class, 'resetPosition'])
        ->name('resetPosition')
        ->middleware('permission:widget_update');
    Route::post('/position-drag', [WidgetController::class, 'positionDrag'])
        ->name('positionDrag')
        ->middleware('permission:widget_update');
    Route::put('/{id}/publish', [WidgetController::class, 'publish'])
        ->name('publish')
        ->middleware('permission:widget_update');
    Route::get('{type}/{id}/edit', [WidgetController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:widget_update');
    Route::put('{type}/{id}', [WidgetController::class, 'update'])
        ->name('update')
        ->middleware('permission:widget_update');
    Route::put('/{id}/approval/{approval}', [WidgetController::class, 'approval'])
        ->name('approval')
        ->middleware('permission:widget_update');
    Route::put('/{id}/position/{position}', [WidgetController::class, 'position'])
        ->name('position')
        ->middleware('permission:widget_update');
    Route::delete('/{id}/force', [WidgetController::class, 'forceDelete'])
        ->name('delete.force')
        ->middleware('permission:widget_delete');

});