<?php

use App\MainCms\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::prefix('page')->middleware('api_check')->group(function () {
    
});