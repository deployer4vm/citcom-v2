<?php

use App\Http\Controllers\Feature\ConfigController;
use App\Http\Controllers\Feature\FilemanagerController;
use App\Http\Controllers\Feature\LanguageTextController;
use App\Http\Controllers\Feature\NotificationController;
use App\Http\Controllers\Feature\VisitorController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/feature')->middleware(['auth', 'permission:feature'])->name('feature.')->group(function () {

    //--- notification
    Route::prefix('notification')->name('notification.')->middleware('permission:notification')->group(function () {
        Route::get('/list', [NotificationController::class, 'list'])
            ->name('list');
        Route::post('/mark-as-read', [NotificationController::class, 'markAsRead'])
            ->name('read.all');
        Route::get('/read/{id}', [NotificationController::class, 'read'])
            ->name('read');
    });

    //--- config
    Route::prefix('config')->name('config.')->middleware('permission:config')->group(function () {
        Route::get('/{group}', [ConfigController::class, 'form'])
            ->name('form');
        Route::post('/{group}', [ConfigController::class, 'update'])
            ->name('update');
        Route::post('/{id}/delete-file', [ConfigController::class, 'deleteFile'])
            ->name('delete.file');
    });

    //--- language text
    Route::prefix('language-text')->name('languageText.')->middleware('permission:language_text')->group(function () {
        Route::get('/', [LanguageTextController::class, 'form'])
            ->name('form');
        Route::post('/{lang}', [LanguageTextController::class, 'update'])
            ->name('update');
    });

    //--- filemanager
    Route::get('filemanager', [FilemanagerController::class, 'index'])
        ->name('filemanager')
        ->middleware('permission:filemanager');

    //--- visitor
    Route::prefix('visitor')->name('visitor')->middleware('permission:visitor')->group(function () {
        Route::get('/', [VisitorController::class, 'index']);
        Route::get('/data', [VisitorController::class, 'data'])
            ->name('.data');
        Route::get('/data-last-week', [VisitorController::class, 'dataLastWeek'])
            ->name('.data.lastWeek');
    });
    
});