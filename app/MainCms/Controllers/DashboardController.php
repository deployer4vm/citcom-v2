<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;
use Illuminate\Support\Facades\Auth;

class DashboardController extends BaseController
{
    public function __construct()
    {
        if (
            !config('cmsConfig.module.user.auth.login') ||
            Auth::user()->hasRole(config('cmsConfig.module.user.auth.role_backend'))
        ) {
            return redirect()->route('dashboard');
        }
    }
}