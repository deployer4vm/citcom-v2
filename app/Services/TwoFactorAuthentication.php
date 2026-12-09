<?php

namespace App\Services;

use App\Http\Controllers\DashboardController;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthentication
{
    public function __construct(private Google2FA $totp) {}

    public function marker(User $user): string
    {
        return hash('sha256', $user->id.'|'.$user->getRawOriginal('two_factor_secret').'|'.$user->password);
    }

    public function begin(Request $request, User $user, bool $remember, bool $backend): void
    {
        $request->session()->regenerate();
        $request->session()->forget('two_factor');
        $request->session()->put('two_factor.pending', [
            'id' => $user->id, 'remember' => $remember, 'backend' => $backend,
            'password_hash' => hash('sha256', $user->password),
            'expires' => time() + config('two-factor.challenge_seconds', 300),
        ]);
    }

    public function pendingUser(Request $request): ?User
    {
        $pending = $request->session()->get('two_factor.pending');
        if (!$pending || ($pending['expires'] ?? 0) <= time()) {
            $request->session()->forget('two_factor');
            return null;
        }
        $user = User::find($pending['id']);
        if (!$user || !$user->active || !hash_equals($pending['password_hash'], hash('sha256', $user->password)) ||
            ($pending['backend'] && !$user->canSignInToBackend())) {
            $request->session()->forget('two_factor');
            return null;
        }

        return $user;
    }

    public function secret(Request $request, User $user): string
    {
        if (!$request->session()->has('two_factor.enrollment')) {
            $request->session()->put('two_factor.enrollment', [
                'id' => $user->id, 'secret' => Crypt::encryptString($this->totp->generateSecretKey()),
                'expires' => time() + config('two-factor.challenge_seconds', 300),
                'password_hash' => hash('sha256', $user->password),
            ]);
        }
        $enrollment = $request->session()->get('two_factor.enrollment');
        if ($enrollment['id'] !== $user->id || $enrollment['expires'] <= time() ||
            !hash_equals($enrollment['password_hash'], hash('sha256', $user->password))) {
            $request->session()->forget('two_factor.enrollment');
            throw ValidationException::withMessages(['code' => 'Setup expired. Start again with your password.']);
        }

        return Crypt::decryptString($enrollment['secret']);
    }

    public function qrCode(User $user, #[\SensitiveParameter] string $secret): string
    {
        $uri = $this->totp->getQRCodeUrl(config('two-factor.issuer', 'CITCOM'), $user->email, $secret);
        return (new Writer(new ImageRenderer(new RendererStyle(220), new SvgImageBackEnd())))->writeString($uri);
    }

    private function attempt(User $user): void
    {
        $key = 'two-factor-attempts:'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['code' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
        }
        RateLimiter::hit($key, 300);
    }

    public function enroll(User $user, #[\SensitiveParameter] string $secret, #[\SensitiveParameter] string $code): array
    {
        $this->attempt($user);
        return DB::transaction(function () use ($user, $secret, $code) {
            $password = $user->password;
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (!$user->active || !hash_equals($password, $user->password) || $user->hasTwoFactorAuthentication()) {
                throw ValidationException::withMessages(['code' => 'Setup is unavailable. Sign in again.']);
            }
            $step = preg_match('/^\d{6}$/D', $code) ? $this->totp->verifyKeyNewer($secret, $code, null, 1) : false;
            if ($step === false) {
                throw ValidationException::withMessages(['code' => 'The verification code is invalid or expired.']);
            }
            $codes = $this->newRecoveryCodes();
            $user->forceFill([
                'two_factor_secret' => $secret, 'two_factor_confirmed_at' => now(),
                'two_factor_last_step' => $step,
                'two_factor_recovery_codes' => array_map(fn ($value) => hash('sha256', $value), $codes),
            ])->save();
            RateLimiter::clear('two-factor-attempts:'.$user->id);

            return $codes;
        });
    }

    public function verify(User $user, #[\SensitiveParameter] ?string $code, #[\SensitiveParameter] ?string $recoveryCode): void
    {
        $this->attempt($user);
        DB::transaction(function () use ($user, $code, $recoveryCode) {
            $password = $user->password;
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (!$user->active || !hash_equals($password, $user->password) || !$user->hasTwoFactorAuthentication()) {
                throw ValidationException::withMessages(['code' => 'Sign in again to continue.']);
            }
            if ($recoveryCode) {
                $hash = hash('sha256', trim($recoveryCode));
                $codes = $user->two_factor_recovery_codes ?? [];
                $key = array_search($hash, $codes, true);
                if ($key === false) {
                    throw ValidationException::withMessages(['recovery_code' => 'This recovery code is invalid or has already been used.']);
                }
                unset($codes[$key]);
                $user->two_factor_recovery_codes = array_values($codes);
            } else {
                $step = $code && preg_match('/^\d{6}$/D', $code)
                    ? $this->totp->verifyKeyNewer($user->two_factor_secret, $code, $user->two_factor_last_step, 1) : false;
                if ($step === false) {
                    throw ValidationException::withMessages(['code' => 'The code is invalid, expired, or already used. Wait for the next code and try again.']);
                }
                $user->two_factor_last_step = $step;
            }
            $user->save();
            RateLimiter::clear('two-factor-attempts:'.$user->id);
        });
    }

    public function newRecoveryCodes(): array
    {
        return array_map(fn () => bin2hex(random_bytes(10)), range(1, 8));
    }

    public function finish(Request $request, User $user): string
    {
        $pending = $request->session()->get('two_factor.pending');
        $target = $pending && !$pending['backend'] ? route('home') : route(DashboardController::routeFor($user));
        Auth::login($user, (bool) ($pending['remember'] ?? false));
        $request->session()->regenerate();
        $request->session()->forget('two_factor');
        $request->session()->put('two_factor.verified', $this->marker($user));
        \App\Facades\User\UserAuth::setSession($user->session);

        return $target;
    }
}
