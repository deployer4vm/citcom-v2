@if (app(\App\Services\UserImpersonation::class)->needsTwoFactorSetup(request()))
    <div class="alert alert-info" role="status">
        <strong>Login as</strong> requires two-factor authentication on your account.
        <a class="alert-link" href="{{ route('two-factor.settings.show') }}">Set up two-factor authentication</a>.
    </div>
@endif
