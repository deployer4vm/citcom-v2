<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Maintenance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $segment = request()->segment(1);
        $urlUnBlock = config('cmsConfig.system.maintenance.url_unblock');

        if (config('cmsConfig.system.maintenance.active')) {
            if (!in_array($segment, $urlUnBlock)) {
                return redirect()->route('maintenance');
            }
        }

        return $next($request);
    }
}
