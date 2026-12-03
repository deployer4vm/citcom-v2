<?php

use App\MainCms\Controllers\Gallery\GalleryAlbumController;
use App\MainCms\Controllers\Gallery\GalleryCategoryController;
use Illuminate\Support\Facades\Route;

$group = ['middleware' => ['language']];

if (config('cmsConfig.system.language.needLocale')) {
    $group['prefix'] = '{locale?}';
}

Route::group($group, function () {

    //--- list
    Route::get('gallery', [GalleryCategoryController::class, 'list'])
        ->name('gallery.list');

    //--- category
    Route::get('gallery/cat/{slugCategory}', [GalleryCategoryController::class, 'read'])
        ->name('gallery.category.read');

    //--- album
    Route::get('gallery/{slugAlbum}', [GalleryAlbumController::class, 'read'])
        ->name('gallery.album.read');

});