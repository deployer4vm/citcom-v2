<?php

use App\Http\Controllers\Gallery\GalleryAlbumController;
use App\Http\Controllers\Gallery\GalleryCategoryController;
use App\Http\Controllers\Gallery\GalleryFileController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/gallery')->middleware(['auth', 'permission:gallery'])->name('gallery.')->group(function () {

    // autocomplete
    Route::get('category/autocomplete', [GalleryCategoryController::class, 'listAutoComplete']);
    Route::get('album/autocomplete', [GalleryAlbumController::class, 'listAutoComplete']);

    //--- category
    Route::prefix('category')->middleware('permission:gallery_category')->name('category.')->group(function () {
        Route::get('/', [GalleryCategoryController::class, 'list'])
            ->name('list');

        Route::get('/create', [GalleryCategoryController::class, 'create'])
            ->name('create')
            ->middleware('permission:gallery_category_create');
        Route::post('/store', [GalleryCategoryController::class, 'store'])
            ->name('store')
            ->middleware('permission:gallery_category_create');
        Route::put('/reset-position', [GalleryCategoryController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:gallery_category_update');
        Route::post('/position-drag', [GalleryCategoryController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:gallery_category_update');
        Route::get('/{id}/edit', [GalleryCategoryController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:gallery_category_update');
        Route::put('/{id}', [GalleryCategoryController::class, 'update'])
            ->name('update')
            ->middleware('permission:gallery_category_update');
        Route::put('/{id}/publish', [GalleryCategoryController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:gallery_category_update');
        Route::put('/{id}/approval/{approval}', [GalleryCategoryController::class, 'approval'])
            ->name('approval')
            ->middleware('permission:gallery_category_update');
        Route::put('/{id}/position/{position}', [GalleryCategoryController::class, 'position'])
            ->name('position')
            ->middleware('permission:gallery_category_update');
        Route::delete('/{id}/force', [GalleryCategoryController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:gallery_category_delete');
    });

    //--- album
    Route::prefix('album')->middleware('permission:gallery_album')->name('album.')->group(function () {
        Route::get('/', [GalleryAlbumController::class, 'list'])
            ->name('list');

        Route::get('/create', [GalleryAlbumController::class, 'create'])
            ->name('create')
            ->middleware('permission:gallery_album_create');
        Route::post('/store', [GalleryAlbumController::class, 'store'])
            ->name('store')
            ->middleware('permission:gallery_album_create');
        Route::put('/reset-position', [GalleryAlbumController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:gallery_album_update');
        Route::post('/position-drag', [GalleryAlbumController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:gallery_album_update');
        Route::get('/{id}/edit', [GalleryAlbumController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:gallery_album_update');
        Route::put('/{id}', [GalleryAlbumController::class, 'update'])
            ->name('update')
            ->middleware('permission:gallery_album_update');
        Route::put('/{id}/publish', [GalleryAlbumController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:gallery_album_update');
        Route::put('/{id}/approval/{approval}', [GalleryAlbumController::class, 'approval'])
            ->name('approval')
            ->middleware('permission:gallery_album_update');
        Route::put('/{id}/position/{position}', [GalleryAlbumController::class, 'position'])
            ->name('position')
            ->middleware('permission:gallery_album_update');
        Route::delete('/{id}/force', [GalleryAlbumController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:gallery_album_delete');

        // file
        Route::prefix('{albumId}/file')->middleware('permission:gallery_file')->name('file.')->group(function () {
            Route::get('/', [GalleryFileController::class, 'list'])
                ->name('list');
    
            Route::get('/create', [GalleryFileController::class, 'create'])
                ->name('create')
                ->middleware('permission:gallery_file_create');
            Route::post('/store', [GalleryFileController::class, 'store'])
                ->name('store')
                ->middleware('permission:gallery_file_create');
            Route::post('/store/multiple', [GalleryFileController::class, 'storeMultiple'])
                ->name('store.multiple')
                ->middleware('permission:gallery_file_create');
            Route::put('/reset-position', [GalleryFileController::class, 'resetPosition'])
                ->name('resetPosition')
                ->middleware('permission:gallery_file_update');
            Route::post('/position-drag', [GalleryFileController::class, 'positionDrag'])
                ->name('positionDrag')
                ->middleware('permission:gallery_file_update');
            Route::get('/{id}/edit', [GalleryFileController::class, 'edit'])
                ->name('edit')
                ->middleware('permission:gallery_file_update');
            Route::put('/{id}', [GalleryFileController::class, 'update'])
                ->name('update')
                ->middleware('permission:gallery_file_update');
            Route::put('/{id}/publish', [GalleryFileController::class, 'publish'])
                ->name('publish')
                ->middleware('permission:gallery_file_update');
            Route::put('/{id}/position/{position}', [GalleryFileController::class, 'position'])
                ->name('position')
                ->middleware('permission:gallery_file_update');
            Route::delete('/{id}/force', [GalleryFileController::class, 'forceDelete'])
                ->name('delete.force')
                ->middleware('permission:gallery_file_delete');
        });
    });

});