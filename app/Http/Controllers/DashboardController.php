<?php

namespace App\Http\Controllers;

use App\MainCms\Services\ContentElection;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public static function routeFor(User $user): string
    {
        if ($user->hasBackendRole()) {
            return 'dashboard';
        }

        if ($user->can('elections')) {
            return 'feature.elections';
        }

        return config('cmsConfig.module.user.auth.login') ? 'dashboard.fe' : 'dashboard';
    }

    public function index(Request $request, ContentElection $election): View|RedirectResponse
    {
        if (self::routeFor($request->user()) === 'feature.elections') {
            return redirect()->route('feature.elections');
        }

        $showElections = config('cmsConfig.module.content.active_childs.section') && $request->user()->hasRole('member');

        return view('apps.dashboard.index', [
            'title' => __('dashboard.name'),
            'showElections' => $showElections,
            'dashboardElections' => $showElections ? $election->dashboardBallots($request) : collect(),
        ]);
    }
}
