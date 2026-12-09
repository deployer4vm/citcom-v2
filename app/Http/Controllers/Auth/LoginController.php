<?php

namespace App\Http\Controllers\Auth;

use App\Facades\User\UserAuth;
use App\Base\BaseController;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\User\LoginFailed;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class LoginController extends BaseController
{
    /**
     * Show Login Form
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function showLoginForm(Request $request): View
    {
        $type = 0;
        $view = 'apps.auth.login';
        $title = 'name_backend';
        $recaptcha = config('recaptcha.version') == 'v2' && 
            config('cmsConfig.website.package.recaptcha_activate.login_backend');
        if ($request->segment(1) == 'login') {
            $type = 1;
            $view = 'web.auth.login';
            $title = 'name';
            $recaptcha = config('recaptcha.version') == 'v2' && 
                config('cmsConfig.website.package.recaptcha_activate.login');
        }

        $data['faileds'] = User::loginFailedTotal([
            'ip_address' => $request->ip(),
            'user_type' => $type
        ]);

        return view($view, compact('data'), [
            'title' => __('auth.login.'.$title),
            'recaptcha' => $recaptcha
        ]);
    }

    /**
     * Login
     * 
     * @param \App\Http\Requests\Auth\LoginRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['remember'] = $request->has('remember');
        $input['forms'] = $request->forms();
        if ($request->segment(1) == 'admin') {
            $input['type'] = 'backend';
        }
        $userType = isset($input['type']) ? 0 : 1;

        $login = UserAuth::login($input);
        if ($login) {
            User::deleteLoginFailed([
                ['ip_address' => $request->ip()],
                ['user_type', $userType]
            ]);

            if ($request->session()->has('two_factor.pending')) {
                return redirect()->route('two-factor.challenge');
            }

            $destination = $request->segment(1) === 'login' ? 'home' : DashboardController::routeFor($request->user());
            return redirect()->route($destination)->with('success', __('auth.login.alert.success'));
        }

        $getError = UserAuth::error();

        // jika lock login aktif
        $cfgLock = config('cmsConfig.module.user.auth.login_lock.active');
        $cfgLockTotal = config('cmsConfig.module.user.auth.login_lock.total');
        $totalFailed = User::loginFailedTotal([
            'ip_address' => $request->ip(),
            'user_type' => $userType
        ]);

        if ($cfgLock) {
            if ($totalFailed < $cfgLockTotal) {
                User::createLoginFailed([
                    'ip_address' => $request->ip(),
                    'username' => $input['username'],
                    'password' => '[redacted]',
                    'failed_time' => now(),
                    'user_type' => $userType
                ]);

                return back()->with('failed', $getError);
            }

            if ($totalFailed == ($cfgLockTotal-1)) {

                $data = \Illuminate\Support\Arr::except($input, ['password', 'forms', 'code', 'recovery_code']);
                $data['title'] = __('auth.login.mail.login_failed.name');
                $data['ip_address'] = $request->ip();
                $mailTo = User::listUserNotif('email_login_failed')->pluck('email')->toArray();
                if (count($mailTo) > 0) {
                    Mail::to($mailTo)->send(new LoginFailed($data));
                }

                return back()->with('warning', __('auth.alert.lock_form'));
            }

            return back()->with('warning', __('auth.alert.lock_form'));
        }
        
        return back()->with('failed', $getError);
    }

    /**
     * Logout
     * 
     * @param \App\Http\Requests\Auth\LoginRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request) : RedirectResponse
    {
        $logout = UserAuth::logout();
        if ($logout) {
            $redirect = redirect()->route('login');
            if (!$request->input(['is_backend'])) {
                $redirect = redirect()->route('login.fe');
            }

            return $redirect->with('success', __('auth.logout.alert.success'));
        }

        return redirect()->back()->with('failed', UserAuth::error());
    }
}
