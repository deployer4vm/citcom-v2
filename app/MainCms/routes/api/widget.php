<?php

use App\MainCms\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::prefix('widget')->middleware('api_check')->group(function () {
    
});