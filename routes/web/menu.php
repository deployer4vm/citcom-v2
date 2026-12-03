<?php

use App\Http\Controllers\Menu\MenuCategoryController;
use App\Http\Controllers\Menu\MenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/menu')->middleware(['auth', 'permission:menu'])->name('menu.')->group(function () {

    //--- category
    Route::prefix('category')->name('category.')->group(function() {
        Route::get('/', [MenuCategoryController::class, 'list'])
            ->name('list');

        Route::get('/create', [MenuCategoryController::class, 'create'])
            ->name('create')
            ->middleware('role:webdev|super');
        Route::post('/store', [MenuCategoryController::class, 'store'])
            ->name('store')
            ->middleware('role:webdev|super');
        Route::get('/{id}/edit', [MenuCategoryController::class, 'edit'])
            ->name('edit')
            ->middleware('role:webdev|super');
        Route::put('/{id}', [MenuCategoryController::class, 'update'])
            ->name('update')
            ->middleware('role:webdev|super');
        Route::put('/{id}/activate', [MenuCategoryController::class, 'activate'])
            ->name('activate')
            ->middleware('role:webdev|super');
        Route::delete('/{id}/force', [MenuCategoryController::class, 'forceDelete'])
            ->name('delete.force');
    });

    //--- menu
    Route::prefix('category/{categoryId}/menu')->group(function() {
        Route::get('/', [MenuController::class, 'list'])
            ->name('list');

        Route::get('/create', [MenuController::class, 'create'])
            ->name('create')
            ->middleware('permission:menu_create');
        Route::post('/store', [MenuController::class, 'store'])
            ->name('store')
            ->middleware('permission:menu_create');
        Route::put('/reset-position', [MenuController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:menu_update');
        Route::get('/{id}/edit', [MenuController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:menu_update');
        Route::put('/{id}', [MenuController::class, 'update'])
            ->name('update')
            ->middleware('permission:menu_update');
        Route::put('/{id}/publish', [MenuController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:menu_update');
        Route::put('/{id}/approval/{approval}', [MenuController::class, 'approval'])
            ->name('approval')
            ->middleware('permission:menu_update');
        Route::put('/{id}/position/{position}', [MenuController::class, 'position'])
            ->name('position')
            ->middleware('permission:menu_update');
        Route::delete('/{id}/force', [MenuController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:menu_delete');
    });
    
});