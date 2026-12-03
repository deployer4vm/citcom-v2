<?php

use App\Http\Controllers\Inquiry\InquiryController;
use App\Http\Controllers\Inquiry\InquiryFieldController;
use App\Http\Controllers\Inquiry\InquiryFormController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/inquiry')->middleware(['auth', 'permission:inquiry'])->name('inquiry.')->group(function () {

    // inquiry
    Route::get('/', [InquiryController::class, 'list'])
        ->name('list');

    // autocomplete
    Route::get('autocomplete', [InquiryController::class, 'listAutoComplete']);

    Route::get('/create', [InquiryController::class, 'create'])
        ->name('create')
        ->middleware('permission:inquiry_create');
    Route::post('/store', [InquiryController::class, 'store'])
        ->name('store')
        ->middleware('permission:inquiry_create');
    Route::put('/reset-position', [InquiryController::class, 'resetPosition'])
        ->name('resetPosition')
        ->middleware('permission:inquiry_update');
    Route::post('/position-drag', [InquiryController::class, 'positionDrag'])
        ->name('positionDrag')
        ->middleware('permission:inquiry_update');
    Route::get('/{id}/edit', [InquiryController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:inquiry_update');
    Route::put('/{id}', [InquiryController::class, 'update'])
        ->name('update')
        ->middleware('permission:inquiry_update');
    Route::put('/{id}/publish', [InquiryController::class, 'publish'])
        ->name('publish')
        ->middleware('permission:inquiry_update');
    Route::put('/{id}/approval/{approval}', [InquiryController::class, 'approval'])
        ->name('approval')
        ->middleware('permission:inquiry_update');
    Route::put('/{id}/position/{position}', [InquiryController::class, 'position'])
        ->name('position')
        ->middleware('permission:inquiry_update');
    Route::delete('/{id}/force', [InquiryController::class, 'forceDelete'])
        ->name('delete.force')
        ->middleware('permission:inquiry_delete');

    //--- form
    Route::prefix('{inquiryId}/form')->name('form.')->group(function () {
        Route::get('/', [InquiryFormController::class, 'list'])
            ->name('list');
        Route::post('/export', [InquiryFormController::class, 'export'])
            ->name('export');
        Route::delete('/reset', [InquiryFormController::class, 'reset'])
            ->name('reset');
        Route::put('/{id}/read', [InquiryFormController::class, 'read'])
            ->name('read');
        Route::delete('/{id}', [InquiryFormController::class, 'delete'])
            ->name('delete');
    });

    //--- field
    Route::prefix('{inquiryId}/field')->middleware('permission:inquiry_field')->name('field.')->group(function () {
        Route::get('/', [InquiryFieldController::class, 'list'])
            ->name('list');

        Route::get('/create/{type}', [InquiryFieldController::class, 'create'])
            ->name('create')
            ->middleware('permission:inquiry_field_create');
        Route::post('/store/{type}', [InquiryFieldController::class, 'store'])
            ->name('store')
            ->middleware('permission:inquiry_field_create');
        Route::put('/reset-position', [InquiryFieldController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:inquiry_field_update');
        Route::post('/position-drag', [InquiryFieldController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:inquiry_field_update');
       
        Route::put('/{id}/publish', [InquiryFieldController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:inquiry_field_update');
        Route::put('/{id}/position/{position}', [InquiryFieldController::class, 'position'])
            ->name('position')
            ->middleware('permission:inquiry_field_update');

        Route::get('{type}/{id}/edit', [InquiryFieldController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:inquiry_field_update');
        Route::put('{type}/{id}', [InquiryFieldController::class, 'update'])
            ->name('update')
            ->middleware('permission:inquiry_field_update');
            
        Route::delete('/{id}/force', [InquiryFieldController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:inquiry_field_delete');
    });

});