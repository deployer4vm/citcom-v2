<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;
use App\Http\Controllers\DashboardController as AccountDashboard;
use App\MainCms\Services\ContentElection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends BaseController
{
    public function index(Request $request, ContentElection $election, AccountDashboard $dashboard): RedirectResponse|View
    {
        $route = AccountDashboard::routeFor($request->user());

        return $route === 'dashboard.fe'
            ? $dashboard->index($request, $election)
            : redirect()->route($route);
    }
}
