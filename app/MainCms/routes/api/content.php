<?php

use App\MainCms\Controllers\Content\ContentSectionController;
use App\MainCms\Controllers\Content\ContentCategoryController;
use App\MainCms\Controllers\Content\ContentPostController;
use Illuminate\Support\Facades\Route;

Route::prefix('content')->middleware('api_check')->group(function () {
    
});