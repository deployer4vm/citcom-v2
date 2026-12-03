<?php

namespace App\MainCms\Controllers\Auth;

use App\Http\Controllers\Auth\RegisterController as ParentController;
use App\MainCms\Facades\Member;
use Illuminate\Http\Request;
use App\MainCms\Models\City;
use App\MainCms\Models\Province;
use App\Facades\User\UserAuth;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends ParentController
{
    public function showRegisterForm(Request $request): View
    {
        $recaptcha = config('recaptcha.version') == 'v2' && 
            config('cmsConfig.website.package.recaptcha_activate.register');
        
        $data['provinces'] = Province::all();
        $data['cities'] = City::all();
        $data['industries'] = Member::listIndustry(
            [],
            0,
            false
        );
        
        return view('web.auth.register', [
            'title' => __('auth.register.name'),
            'recaptcha' => $recaptcha,
            'data' => $data
        ]);
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $input = $request->all();

        $register = UserAuth::register($input);
        if ($register) {
            return back()->with('success', __('auth.register.alert.success'));
            
            // if (!config('cmsConfig.module.user.auth.activate_account')) {
            //     Auth::login($input);
            // }

            // return redirect()->route('login.fe')->with('success', __('auth.register.alert.success'));
        }
        
        return back()->with('failed', UserAuth::error());
    }
}