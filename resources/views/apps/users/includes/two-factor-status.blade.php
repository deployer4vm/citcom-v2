@php($twoFactorEnabled = $data['user']->hasTwoFactorAuthentication())
<section class="card mb-4" aria-labelledby="profile-two-factor-title">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between">
        <div class="mr-3 mb-2">
            <h2 id="profile-two-factor-title" class="h5 mb-2">Two-factor authentication (2FA)
                <span class="badge badge-{{ $twoFactorEnabled ? 'success' : 'warning' }} ml-2">{{ $twoFactorEnabled ? 'Enabled' : 'Setup required' }}</span>
            </h2>
            <p class="mb-0">{{ $twoFactorEnabled ? 'Your account uses an authenticator code when signing in. Manage your recovery codes in Security.' : 'Two-factor authentication is required for all admin and member accounts. Set up your authenticator to continue.' }}</p>
            @if ($twoFactorEnabled && $data['user']->two_factor_confirmed_at)
                <small class="d-block mt-1">Enabled on {{ $data['user']->two_factor_confirmed_at->format('d M Y H:i') }} ({{ config('app.timezone') }})</small>
            @endif
        </div>
        <a class="btn btn-outline-main my-2" href="{{ route('two-factor.settings.show') }}">{{ $twoFactorEnabled ? 'Manage security' : 'Set up authenticator' }}</a>
    </div>
</section>
