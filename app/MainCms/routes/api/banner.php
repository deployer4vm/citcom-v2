<?php

use App\MainCms\Controllers\BannerController;
use Illuminate\Support\Facades\Route;

Route::prefix('banner')->middleware('api_check')->group(function () {
    
});