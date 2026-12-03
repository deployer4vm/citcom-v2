<?php

use App\Http\Controllers\Master\ApiContoller;
use App\Http\Controllers\Master\TagsController;
use App\Http\Controllers\Master\TemplateController;
use App\Http\Controllers\Master\UrlController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/master')->middleware(['auth', 'permission:master'])->name('master.')->group(function () {

    //--- api
    Route::prefix('api')->name('api.')->middleware('permission:api')->group(function () {
        Route::get('/', [ApiContoller::class, 'list'])
            ->name('list');
        Route::get('create', [ApiContoller::class, 'create'])
            ->name('create')
            ->middleware('permission:api_create');
        Route::post('/', [ApiContoller::class, 'store'])
            ->name('store')
            ->middleware('permission:api_create');
        Route::get('{id}/edit', [ApiContoller::class, 'edit'])
            ->name('edit')
            ->middleware('permission:api_update');
        Route::put('{id}', [ApiContoller::class, 'update'])
            ->name('update')
            ->middleware('permission:api_update');
        Route::put('{id}/activate', [ApiContoller::class, 'activate'])
            ->name('activate')
            ->middleware('permission:api_update');
        Route::put('{id}/regenerate', [ApiContoller::class, 'regenerate'])
            ->name('regenerate')
            ->middleware('permission:api_update');
        Route::delete('/{id}/force', [ApiContoller::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:api_delete');
    });

    //--- url
    Route::prefix('url')->name('url.')->middleware('permission:url')->group(function () {
        Route::get('/', [UrlController::class, 'list'])
            ->name('list');
        Route::get('create', [UrlController::class, 'create'])
            ->name('create')
            ->middleware('permission:url_create');
        Route::post('/', [UrlController::class, 'store'])
            ->name('store')
            ->middleware('permission:url_create');
        Route::get('{id}/edit', [UrlController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:url_update');
        Route::put('{id}', [UrlController::class, 'update'])
            ->name('update')
            ->middleware('permission:url_update');
        Route::delete('/{id}/force', [UrlController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:url_delete');
    });

    //--- template
    Route::prefix('template')->name('template.')->middleware('role:webdev|super')->group(function () {
        Route::get('/', [TemplateController::class, 'list'])
            ->name('list');
        Route::get('create', [TemplateController::class, 'create'])
            ->name('create');
        Route::post('/', [TemplateController::class, 'store'])
            ->name('store');
        Route::get('{id}/edit', [TemplateController::class, 'edit'])
            ->name('edit');
        Route::put('{id}', [TemplateController::class, 'update'])
            ->name('update');
        Route::delete('/{id}/force', [TemplateController::class, 'forceDelete'])
            ->name('delete.force');
    });

    //--- tags
    Route::prefix('tags')->name('tags.')->middleware('permission:tags')->group(function () {
        Route::get('/', [TagsController::class, 'list'])
            ->name('list');
        Route::get('create', [TagsController::class, 'create'])
            ->name('create')
            ->middleware('permission:tag_create');
        Route::post('/', [TagsController::class, 'store'])
            ->name('store')
            ->middleware('permission:tag_create');
        Route::get('{id}/edit', [TagsController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:tag_update');
        Route::put('{id}', [TagsController::class, 'update'])
            ->name('update')
            ->middleware('permission:tag_update');
        Route::put('{id}/approval', [TagsController::class, 'approval'])
            ->name('approval')
            ->middleware('permission:tag_approval');
        Route::put('{id}/standar', [TagsController::class, 'standar'])
            ->name('standar')
            ->middleware('permission:tag_standar');
        Route::delete('/{id}/force', [TagsController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:tag_delete');
    });

});