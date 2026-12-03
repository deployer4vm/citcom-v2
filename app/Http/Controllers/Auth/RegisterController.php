<?php

namespace App\Http\Controllers\Auth;

use App\Facades\User\User;
use App\Facades\User\UserAuth;
use App\Base\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ActivateAccountRequest;
use App\Mail\User\ActivateAccount;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RegisterController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.user.auth.register')) {
            return abort(404);
        }
    }

    /**
     * Show Register Form
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function showRegisterForm(Request $request): View
    {
        $recaptcha = config('recaptcha.version') == 'v2' && 
            config('cmsConfig.website.package.recaptcha_activate.register');

        return view('web.auth.register', [
            'title' => __('auth.register.name'),
            'recaptcha' => $recaptcha
        ]);
    }

    /**
     * Register
     * 
     * @param \App\Http\Requests\Auth\RegisterRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $input = $request->all();

        $register = UserAuth::register($input);
        if ($register) {
            
            if (!config('cmsConfig.module.user.auth.activate_account')) {
                Auth::login($input);
            }

            return redirect()->route('login.fe')->with('success', __('auth.register.alert.success'));
        }
        
        return back()->with('failed', UserAuth::error());
    }

    /**
     * Show Activate Form
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function showActivateForm(Request $request): View
    {
        if (!config('cmsConfig.module.user.auth.activate_account'))
            return abort(404);

        $recaptcha = config('recaptcha.version') == 'v2' && 
            config('cmsConfig.website.package.recaptcha_activate.activate_account');

        return view('web.auth.activate-account', [
            'title' => __('auth.activate.name'),
            'recaptcha' => $recaptcha
        ]);
    }

    /**
     * Send Link Activate
     * Proses pengiriman link aktivasi akun
     * 
     * @param \App\Http\Requests\Auth\ActivateAccountRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendLinkActivate(ActivateAccountRequest $request): RedirectResponse
    {
        if (!config('cmsConfig.module.user.auth.activate_account'))
            return abort(404);

        $user = User::getUser(['email' => $request->email]);

        try {
            
            $email = Crypt::encrypt($request->email);
            $expired = now()->addHours(3)->format('YmdHis');
            $data = [
                'title' => __('auth.activate.mail.title'),
                'email' => $request->email,
                'name' => $user['name'],
                'expired' => $expired,
                'link' => route('register.activate', ['email' => $email, 'expired' => $expired]),
            ];

            Mail::to($request->email)->send(new ActivateAccount($data));

            return redirect()->back()->with('info', __('auth.activate.alert.info_active'));

        } catch (Exception $e) {
            return redirect()->back()->with('failed', $e->getMessage());
        }
        
    }

    /**
     * Activate
     * Proses pengaktivan akun
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function activate(Request $request)
    {
        if (!config('cmsConfig.module.user.auth.activate_account'))
            return abort(404);

        $email = Crypt::decrypt($request->route('email'));
        $expired = $request->route('expired');

        if ($expired >= now()->addHours(3)->format('YmdHis')) {
            return redirect()->route('login.fe')->with('warning', __('auth.register.alert.warning_expired'));
        }

        $activate = UserAuth::activateAccount($email);
        if ($activate) {
            return redirect()->route('login.fe')->with('info', __('auth.activate.alert.activate_success'));
        }

        return redirect()->route('login.fe')->with('failed', UserAuth::error());
    }
}
