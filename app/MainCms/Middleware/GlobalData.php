<?php

namespace App\MainCms\Middleware;

use Closure;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

use Symfony\Component\HttpFoundation\Response;

use App\Facades\Feature;
use App\Facades\Inquiry;
use App\Facades\Menu;
use App\Facades\Page;
use App\Facades\Widget;

class GlobalData
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->segment(1) === 'admin') {
            $user = $request->user();
            if ($user && !$user->hasBackendRole()) {
                if ($user->can('elections')) {
                    abort_unless($request->routeIs('dashboard', 'feature.elections', 'content.section.election.results',
                        'content.section.post.list', 'content.section.post.create', 'content.section.post.store',
                        'content.section.post.edit', 'content.section.post.update',
                        'user.profile', 'user.profile.*') || $request->is('admin/user/profile'), 404);
                } else {
                    abort_if(config('cmsConfig.module.user.auth.login'), 404);
                }
            }
        }

        //--- Query Params
        $passingData['queryParam'] = $request->query();
        $passingData['totalQueryParam'] = count($passingData['queryParam']);

        if (!in_array($request->segment(1), ['authentication', 'admin'])) {

            // load global widget
            $passingData['widget_globals'] = Widget::getTypeData(
                [
                    ['publish', 1],
                    ['approval', 1],
                    ['is_global', 1]
                ],
                0,
                false,
                [
                    ['position', 'ASC']
                ]
            );

            // load menu
            $passingData['menu'] = Menu::listMenuData();

            if (config('cmsConfig.system.language.multiple')) {
                // load languages
                $passingData['languages'] = Feature::setLanguages();
            }
        }
        
        Feature::setConfig();
        View::share($passingData);

        return $next($request);
    }
}
