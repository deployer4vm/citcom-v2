<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserImpersonation
{
    public const SESSION_KEY = 'user_impersonation';

    public function __construct(private TwoFactorAuthentication $twoFactor) {}

    public function needsTwoFactorSetup(Request $request): bool
    {
        $actor = $request->user();

        return $actor && !$request->session()->has(self::SESSION_KEY)
            && $this->isStaffActor($actor) && !$actor->hasTwoFactorAuthentication();
    }

    public function canStart(Request $request, User $target): bool
    {
        $actor = $request->user();

        return $actor && !$request->session()->has(self::SESSION_KEY)
            && $this->canImpersonate($actor, $target)
            && hash_equals($this->twoFactor->marker($actor), (string) $request->session()->get('two_factor.verified'));
    }

    public function start(Request $request, User $target): void
    {
        abort_unless($this->canStart($request, $target), 403);

        $actor = $request->user();
        $context = [
            'actor_id' => $actor->id,
            'actor_marker' => $this->twoFactor->marker($actor),
            'target_id' => $target->id,
            'target_marker' => $this->twoFactor->marker($target),
        ];

        Auth::logoutCurrentDevice();
        $request->session()->invalidate();
        Auth::login($target);
        $request->session()->regenerateToken();
        $request->session()->put(self::SESSION_KEY, $context);

        Log::info('User impersonation started', ['actor_id' => $actor->id, 'target_id' => $target->id]);
    }

    public function actor(Request $request): ?User
    {
        $context = $request->session()->get(self::SESSION_KEY);
        $target = $request->user();
        if (!$context || !$target || $target->id !== $context['target_id']
            || !hash_equals($this->twoFactor->marker($target), $context['target_marker'])) {
            return null;
        }

        $actor = User::find($context['actor_id']);

        return $actor && $this->canImpersonate($actor, $target)
            && hash_equals($this->twoFactor->marker($actor), $context['actor_marker']) ? $actor : null;
    }

    public function stop(Request $request, User $actor): void
    {
        $targetId = $request->user()->id;
        Auth::logoutCurrentDevice();
        $request->session()->invalidate();
        Auth::login($actor);
        $request->session()->regenerateToken();
        $request->session()->put('two_factor.verified', $this->twoFactor->marker($actor));

        Log::info('User impersonation ended', ['actor_id' => $actor->id, 'target_id' => $targetId]);
    }

    private function canImpersonate(User $actor, User $target): bool
    {
        if (!$this->isStaffActor($actor) || !$target->active || $actor->is($target)
            || !$actor->hasTwoFactorAuthentication()) {
            return false;
        }

        $actorLevel = $actor->roles->min('level');
        $targetLevel = $target->roles->min('level');

        return $actorLevel !== null && $targetLevel !== null && $actorLevel < $targetLevel;
    }

    private function isStaffActor(User $actor): bool
    {
        return $actor->active && $actor->hasRole(['webdev', 'super', 'admin']) && $actor->can('users');
    }
}
