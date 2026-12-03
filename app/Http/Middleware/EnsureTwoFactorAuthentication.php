<?php

namespace App\Http\Middleware;

use App\Services\TwoFactorAuthentication;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureTwoFactorAuthentication
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && !$request->routeIs('logout')) {
            if (!$user->active || ($user->hasTwoFactorAuthentication() &&
                !hash_equals(app(TwoFactorAuthentication::class)->marker($user), (string) $request->session()->get('two_factor.verified')))) {
                Auth::logoutCurrentDevice();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return $request->expectsJson() ? response()->json(['message' => 'Two-factor sign-in required.'], 401)
                    : redirect()->route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login');
            }
            if (config('two-factor.required', true) && !$user->hasTwoFactorAuthentication() && !$request->routeIs('two-factor.settings.*')) {
                return $request->expectsJson() ? response()->json(['message' => 'Two-factor setup required.'], 403)
                    : redirect()->route('two-factor.settings.show');
            }
        }
        return $next($request);
    }
}
