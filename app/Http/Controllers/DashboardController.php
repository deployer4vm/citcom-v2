<?php

namespace App\Http\Controllers;

use App\Notifications\Testing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        if (config('cmsConfig.module.user.auth.login') && 
            !Auth::user()->hasRole(config('cmsConfig.module.user.auth.role_backend'))) {
            return redirect()->route('dashboard.fe');
        }
    }

    /**
     * Index
     * 
     * @return Illuminate\View\View 
     */
    public function index(): View
    {   
        return view('apps.dashboard.index', [
            'title' => __('dashboard.name')
        ]);
    }
}
