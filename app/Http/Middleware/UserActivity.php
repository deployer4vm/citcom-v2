<?php

namespace App\Http\Middleware;

use App\Services\UserImpersonation;
use Closure;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

use Symfony\Component\HttpFoundation\Response;

use App\Models\UserSession;

class UserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !$request->session()->has(UserImpersonation::SESSION_KEY)) {
            $expiresAt = now()->addMinutes(2); /* keep online for 2 min */
            Cache::put('user-online-' . Auth::user()['id'], true, $expiresAt);
  
            /* last seen */
            UserSession::where('user_id', Auth::user()['id'])
                ->update(['last_seen' => now()]);
        }

        return $next($request);
    }
}
