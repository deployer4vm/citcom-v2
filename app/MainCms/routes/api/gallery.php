<?php

use App\MainCms\Controllers\Gallery\GalleryCategoryController;
use App\MainCms\Controllers\Gallery\GalleryAlbumController;
use Illuminate\Support\Facades\Route;

Route::prefix('gallery')->middleware('api_check')->group(function () {
    
});