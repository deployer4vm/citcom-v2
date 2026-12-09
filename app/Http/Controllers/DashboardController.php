<?php

namespace App\Http\Controllers;

use App\MainCms\Services\ContentElection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public static function routeFor(User $user): string
    {
        return config('cmsConfig.module.user.auth.login') && !$user->hasRole(config('cmsConfig.module.user.auth.role_backend'))
            ? 'dashboard.fe'
            : 'dashboard';
    }

    public function index(Request $request, ContentElection $election): View
    {
        $showElections = config('cmsConfig.module.content.active_childs.section') && $request->user()->hasRole('member');

        return view('apps.dashboard.index', [
            'title' => __('dashboard.name'),
            'showElections' => $showElections,
            'dashboardElections' => $showElections ? $election->dashboardBallots($request) : collect(),
        ]);
    }
}
