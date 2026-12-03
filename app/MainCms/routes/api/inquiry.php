<?php

use App\MainCms\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

Route::prefix('inquiry')->middleware('api_check')->group(function () {
    
});