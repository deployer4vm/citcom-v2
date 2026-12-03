<?php

use App\MainCms\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('menu')->middleware('api_check')->group(function () {
    
});