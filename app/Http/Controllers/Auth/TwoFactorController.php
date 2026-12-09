<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorAuthentication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TwoFactorController extends Controller
{
    public function __construct(private TwoFactorAuthentication $twoFactor) {}

    private function page(string $view, array $data = [])
    {
        return response()->view('apps.auth.two-factor.'.$view, $data + ['title' => 'Two-factor authentication'])
            ->header('Cache-Control', 'no-store, private')->header('Referrer-Policy', 'no-referrer');
    }

    private function pending(Request $request): User
    {
        $user = $this->twoFactor->pendingUser($request);
        if (!$user) {
            throw ValidationException::withMessages(['code' => 'Your sign-in session expired. Sign in with your password again.'])
                ->redirectTo(route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login'));
        }
        return $user;
    }

    public function challenge(Request $request)
    {
        $user = $this->pending($request);
        return $user->hasTwoFactorAuthentication() ? $this->page('challenge') : redirect()->route('two-factor.setup');
    }

    public function verify(Request $request)
    {
        $user = $this->pending($request);
        $input = $request->validate([
            'code' => ['nullable', 'required_without:recovery_code', 'prohibits:recovery_code', 'regex:/^\d{6}$/D'],
            'recovery_code' => ['nullable', 'required_without:code', 'prohibits:code', 'regex:/^[a-f0-9]{20}$/D'],
        ]);
        $this->twoFactor->verify($user, $input['code'] ?? null, $input['recovery_code'] ?? null);
        $target = $this->twoFactor->finish($request, $user->fresh());
        return redirect()->to($target);
    }

    public function setup(Request $request)
    {
        $user = $this->pending($request);
        if ($user->hasTwoFactorAuthentication()) {
            return redirect()->route('two-factor.challenge');
        }
        return $this->setupPage($request, $user, route('two-factor.confirm'));
    }

    private function setupPage(Request $request, User $user, string $action)
    {
        $secret = $this->twoFactor->secret($request, $user);
        return $this->page('setup', [
            'secret' => $secret, 'qrCode' => $this->twoFactor->qrCode($user, $secret), 'action' => $action,
        ]);
    }

    private function completeSetup(Request $request, User $user)
    {
        // Confirmation must use the same secret the user scanned, never create one on POST.
        if (!$request->session()->has('two_factor.enrollment')) {
            throw ValidationException::withMessages(['code' => 'Start setup and scan the QR code first.']);
        }
        $input = $request->validate(['code' => ['required', 'regex:/^\d{6}$/D']]);
        $secret = $this->twoFactor->secret($request, $user);
        $codes = $this->twoFactor->enroll($user, $secret, $input['code']);
        $target = $this->twoFactor->finish($request, $user->fresh());
        if ($request->routeIs('two-factor.settings.confirm')) {
            $target = route('user.profile');
        }
        return $this->page('recovery', compact('codes', 'target'));
    }

    public function confirm(Request $request)
    {
        return $this->completeSetup($request, $this->pending($request));
    }

    public function settings(Request $request)
    {
        return $this->page('settings', ['enabled' => $request->user()->hasTwoFactorAuthentication()]);
    }

    public function startSetup(Request $request)
    {
        $request->validate(['current_password' => 'required|current_password:web']);
        abort_if($request->user()->hasTwoFactorAuthentication(), 409, 'Two-factor authentication is already enabled.');
        $request->session()->forget('two_factor.enrollment');
        $this->twoFactor->secret($request, $request->user());
        return redirect()->route('two-factor.settings.setup');
    }

    public function settingsSetup(Request $request)
    {
        if (!$request->session()->has('two_factor.enrollment')) {
            return redirect()->route('two-factor.settings.show')->withErrors(['code' => 'Start setup with your current password.']);
        }
        abort_if($request->user()->hasTwoFactorAuthentication(), 409, 'Two-factor authentication is already enabled.');
        return $this->setupPage($request, $request->user(), route('two-factor.settings.confirm'));
    }

    public function confirmSettings(Request $request)
    {
        return $this->completeSetup($request, $request->user());
    }

    public function regenerateRecoveryCodes(Request $request)
    {
        $input = $request->validate([
            'current_password' => 'required|current_password:web', 'code' => ['required', 'regex:/^\d{6}$/D'],
        ]);
        $codes = DB::transaction(function () use ($request, $input) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            if (!Hash::check($input['current_password'], $user->password)) {
                throw ValidationException::withMessages(['current_password' => 'The password is incorrect.']);
            }
            $this->twoFactor->verify($user, $input['code'], null);
            $codes = $this->twoFactor->newRecoveryCodes();
            $user->refresh()->forceFill([
                'two_factor_recovery_codes' => array_map(fn ($value) => hash('sha256', $value), $codes),
            ])->save();
            return $codes;
        });
        return $this->page('recovery', ['codes' => $codes, 'target' => route('two-factor.settings.show')]);
    }

    public function disable(Request $request)
    {
        abort_if(config('two-factor.required'), 403);

        $input = $request->validateWithBag('disableTwoFactor', [
            'current_password' => 'required|current_password:web',
            'code' => ['required', 'regex:/^\d{6}$/D'],
        ]);

        try {
            DB::transaction(function () use ($request, $input) {
                $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                if (!Hash::check($input['current_password'], $user->password)) {
                    throw ValidationException::withMessages(['current_password' => 'The password is incorrect.']);
                }

                $this->twoFactor->verify($user, $input['code'], null);
                $user->forceFill([
                    'two_factor_secret' => null,
                    'two_factor_confirmed_at' => null,
                    'two_factor_last_step' => null,
                    'two_factor_recovery_codes' => null,
                    'remember_token' => Str::random(60),
                ])->save();
            });
        } catch (ValidationException $exception) {
            throw $exception->errorBag('disableTwoFactor');
        }

        $request->session()->forget('two_factor');
        $request->session()->regenerate(true);

        return redirect()->route('user.profile');
    }

    public function cancel(Request $request)
    {
        $request->session()->forget('two_factor');
        $request->session()->regenerate();
        return redirect()->route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login');
    }
}
