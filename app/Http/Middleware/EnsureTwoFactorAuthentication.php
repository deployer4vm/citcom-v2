<?php

namespace App\Http\Middleware;

use App\Services\TwoFactorAuthentication;
use App\Services\UserImpersonation;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureTwoFactorAuthentication
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->has(UserImpersonation::SESSION_KEY)) {
            $actor = app(UserImpersonation::class)->actor($request);
            if (!$actor) {
                return $this->requireSignIn($request);
            }

            $request->attributes->set(UserImpersonation::class, $actor);
            if (!$request->routeIs('user.bypass.stop')) {
                abort_unless(in_array($request->method(), ['GET', 'HEAD'], true)
                    && !$request->routeIs('two-factor.*', 'user.profile.email.*', 'cache.clear', 'optimize.clear'),
                    403, 'Login as is read-only.');
            }

            $response = $next($request);
            $response->headers->set('Cache-Control', 'no-store, private');
            return $response;
        }

        $user = $request->user();
        if ($user && !$request->routeIs('logout')) {
            if (!$user->active || ($user->hasTwoFactorAuthentication() &&
                !hash_equals(app(TwoFactorAuthentication::class)->marker($user), (string) $request->session()->get('two_factor.verified')))) {
                return $this->requireSignIn($request);
            }
            if (config('two-factor.required', true) && !$user->hasTwoFactorAuthentication() && !$request->routeIs('two-factor.settings.*')) {
                return $request->expectsJson() ? response()->json(['message' => 'Two-factor setup required.'], 403)
                    : redirect()->route('two-factor.settings.show');
            }
        }
        return $next($request);
    }

    private function requireSignIn(Request $request)
    {
        Auth::logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson() ? response()->json(['message' => 'Two-factor sign-in required.'], 401)
            : redirect()->route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login');
    }
}
