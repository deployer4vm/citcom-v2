<?php

use App\Http\Controllers\Document\DocumentController;
use App\Http\Controllers\Document\DocumentFileController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/document')->middleware(['auth', 'permission:document'])->name('document.')->group(function () {

    Route::get('/', [DocumentController::class, 'list'])->name('list');
    Route::get('/autocomplete', [DocumentController::class, 'listAutoComplete'])->name('listAutoComplete');
    Route::get('/create', [DocumentController::class, 'create'])
        ->name('create')
        ->middleware('permission:document_create');
    Route::post('/store', [DocumentController::class, 'store'])
        ->name('store')
        ->middleware('permission:document_create');
    Route::put('/reset-position', [DocumentController::class, 'resetPosition'])
        ->name('resetPosition')
        ->middleware('permission:document_update');
    Route::get('/{id}/edit', [DocumentController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:document_update');
    Route::put('/{id}', [DocumentController::class, 'update'])
        ->name('update')
        ->middleware('permission:document_update');
    Route::put('/{id}/publish', [DocumentController::class, 'publish'])
        ->name('publish')
        ->middleware('permission:document_update');
    Route::put('/{id}/approval/{approval}', [DocumentController::class, 'approval'])
        ->name('approval')
        ->middleware('permission:document_update');
    Route::put('/{id}/position/{position}', [DocumentController::class, 'updatePosition'])
        ->name('position')
        ->middleware('permission:document_update');
    Route::delete('/{id}/force', [DocumentController::class, 'forceDelete'])
        ->name('delete.force')
        ->middleware('permission:document_delete');


    // file
    Route::prefix('{documentId}/file')->middleware('permission:document_file')->name('file.')->group(function () {
        Route::get('/', [DocumentFileController::class, 'list'])
            ->name('list');

        Route::get('/create', [DocumentFileController::class, 'create'])
            ->name('create')
            ->middleware('permission:document_file_create');
        Route::post('/store', [DocumentFileController::class, 'store'])
            ->name('store')
            ->middleware('permission:document_file_create');
        Route::put('/reset-position', [DocumentFileController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:document_file_update');
        Route::post('/position-drag', [DocumentFileController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:document_file_update');
        Route::get('/{id}/edit', [DocumentFileController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:document_file_update');
        Route::put('/{id}', [DocumentFileController::class, 'update'])
            ->name('update')
            ->middleware('permission:document_file_update');
        Route::put('/{id}/publish', [DocumentFileController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:document_file_update');
        Route::put('/{id}/selected', [DocumentFileController::class, 'selected'])
            ->name('selected')
            ->middleware('permission:document_file_update');
        Route::put('/{id}/position/{position}', [DocumentFileController::class, 'updatePosition'])
            ->name('position')
            ->middleware('permission:document_file_update');
        Route::delete('/{id}/force', [DocumentFileController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:document_file_delete');
    });

    //Log
    Route::get('log', [DocumentFileController::class, 'listLog'])
        ->name('log.list');

});

Route::get('/document/{id}/download', [DocumentFileController::class, 'download'])
    ->name('document.download');
