<?php

namespace App\Repositories\User;

use Exception;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use App\Base\BaseRepository;
use App\Facades\User\User;
use App\Mail\User\ActivateAccount;
use App\Models\UserSession;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserAuth extends BaseRepository implements \App\Contracts\User\UserAuth
{
    /**
     * Login
     * Proses pengecekan login
     * 
     * @param array $input
     * 
     * @return bool
     */
    public function login(array $input = []): bool
    {
        $isUserExist = \App\Models\User::where('username', $input['username'])
            ->orWhere('email', $input['username'])->first();
        if (!$isUserExist || !$isUserExist->active) {
            $this->error = __('auth.login.alert.failed');
            return false;
        }

        $checkRole = true;
        if (isset($input['type']) && $input['type'] == 'backend')
            $checkRole = $isUserExist->hasRole(config('cmsConfig.module.user.auth.role_backend'));

        if (!$checkRole) {
            $this->error = __('auth.login.alert.failed');
            return false;
        }

        try {

            // cek jika website maintenance
            $maintenance = config('cmsConfig.system.maintenance.active');
            if ($maintenance == true && $isUserExist->roles[0]['level'] > 3) {
                $this->error = __('alert.text.suspend', [
                    'attribute' => 'Website'
                ]);
                return false;
            }
            
            $remember = $input['remember'] ? true : false;
            $auth = Auth::validate(array_merge($input['forms'], ['active' => 1]));
            if ($auth) {
                if (config('two-factor.required', true) || $isUserExist->hasTwoFactorAuthentication()) {
                    app(\App\Services\TwoFactorAuthentication::class)->begin(
                        request(), $isUserExist, $remember, ($input['type'] ?? null) === 'backend'
                    );
                    return true;
                }
                Auth::login($isUserExist, $remember);
                request()->session()->regenerate();
                $this->setSession($isUserExist['session']);
                return true;
            } else {
                $this->error = __('auth.login.alert.failed');
                return false;
            }

        } catch (Exception $e) {
            Log::error('app\Repositories\User\UserAuth login() : '.$e);

            $this->error = __('auth.login.alert.failed').' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Set Session
     * Create / Update session untuk user yang berhasil login
     * 
     * @param model $session
     * 
     * @return bool
     */
    public function setSession($session): bool
    {
        $ipAddress = request()->ip();
        $dateNow = now();
        $userAgent = request()->server('HTTP_USER_AGENT');

        if (empty($session)) {
            UserSession::create([
                'user_id' => Auth::user()->id,
                'ip_address' => $ipAddress,
                'first_access' => $dateNow,
                'last_login' => $dateNow,
                'user_agent' => $userAgent
            ]);
        } else {
            $session->update([
                'ip_address' => $ipAddress,
                'last_login' => $dateNow,
                'user_agent' => $userAgent
            ]);
        }

        return true;
    }

    /**
     * Logout
     * Proses logout & hapus session
     * 
     * @return bool
     */
    public function logout(): bool
    {
        try {
            
            $session = Auth::user()['session'];
            if (!empty($session)) {
                $session->update([
                    'last_activity' => now(),
                ]);
            }
            
            Auth::logout();
            Session::flush();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\UserAuth logout() : '.$e);

            $this->error = __('auth.logout.alert.failed').' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Register
     * Proses pendaftaran user
     * 
     * @param array $input
     * 
     * @param bool
     */
    public function register(array $input): bool
    {
        $checkActivateAccount = config('cmsConfig.module.user.auth.activate_account');

        try {

            if ($checkActivateAccount) {
                $input['active'] = 1;
                $input['active_at'] = now()->format('Y-m-d H:i:s');
            }

            $create  = User::createUser($input);
            if (!$create) {
                $this->error = User::error();
                return false;
            }

            // send email activate
            if ($checkActivateAccount) {
                $email = Crypt::encrypt($input['email']);
                $expired = now()->addHours(3)->format('YmdHis');
                Mail::to($input['email'])->send(new ActivateAccount([
                    'title' => __('auth.activate.mail.title'),
                    'email' => $input['email'],
                    'name' => $input['name'],
                    'expired' => $expired,
                    'link' => route('register.activate', ['email' => $email, 'expired' => $expired]),
                ]));
            }

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\UserAuth register() : '.$e);

            $this->error = __('auth.register.alert.failed').' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Activate Account
     * Proses aktivasi akun jika setelah register tidak mendapatkan link aktivasi
     * 
     * @param string $email
     * 
     * @param bool
     */
    public function activateAccount(string $email): bool
    {
        $user = User::getUser(['email' => $email, 'active' => 0]);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {

            $user->active = 1;
            $user->active_at = now();
            $user->updated_by = $user['id'];
            $user->save();
            
            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\UserAuth activateAccount() : '.$e);

            $this->error = __('user.alert.activate').' : '.$e->getMessage();
            return false;
        }
    }
}
