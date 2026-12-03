<?php

use App\MainCms\Controllers\Member\MemberController;
use App\MainCms\Controllers\Member\CompanyCategoryController;
use App\MainCms\Controllers\Member\CompanyStackController;
use Illuminate\Support\Facades\Route;

Route::prefix('member')->middleware('api_check')->group(function () {
    
});