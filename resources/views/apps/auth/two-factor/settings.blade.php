@extends('layouts.apps.layout-auth')
@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h4">Security</h1>
        <h2 class="h5 mt-3">Two-factor authentication</h2>
        @if (!$enabled)
            @error('code')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
        @endif
        @if (!$enabled)
            <p>{{ config('two-factor.required') ? 'Setup required. Add an authenticator app before continuing to your account.' : 'Disabled. Set up an authenticator app to enable two-factor authentication.' }}</p>
            <form method="POST" action="{{ route('two-factor.settings.start') }}">
                @csrf
                <div class="form-group">
                    <label for="current-password">Current password</label>
                    <input type="password" class="form-control" id="current-password" name="current_password" autocomplete="current-password" required
                        @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror>
                    @error('current_password')<p id="current-password-error" class="text-danger" role="alert">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn btn-main btn-block py-2">Set up authenticator</button>
            </form>
        @else
            <p><strong>Enabled</strong>. An authenticator code is required each time you sign in.</p>
            <h2 class="h5 mt-4">Recovery codes</h2>
            <p>Create new recovery codes if your saved codes are lost or exposed. All previous codes will stop working.</p>
            <form method="POST" action="{{ route('two-factor.settings.recovery') }}">
                @csrf
                <div class="form-group">
                    <label for="current-password">Current password</label>
                    <input type="password" class="form-control" id="current-password" name="current_password" autocomplete="current-password" required
                        @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror>
                    @error('current_password')<p id="current-password-error" class="text-danger" role="alert">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label for="code">Verification code</label>
                    <input type="text" class="form-control" id="code" name="code" autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required
                        @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
                    @error('code')<p id="code-error" class="text-danger" role="alert">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn btn-main btn-block py-2">Generate new recovery codes</button>
            </form>
            @unless (config('two-factor.required'))
                <h2 class="h5 mt-4">Disable two-factor authentication</h2>
                <p>Your existing recovery codes will stop working.</p>
                <form method="POST" action="{{ route('two-factor.settings.disable') }}">
                    @csrf
                    <div class="form-group">
                        <label for="disable-password">Current password</label>
                        <input type="password" class="form-control" id="disable-password" name="current_password" autocomplete="current-password" required>
                        @error('current_password', 'disableTwoFactor')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label for="disable-code">Verification code</label>
                        <input type="text" class="form-control" id="disable-code" name="code" autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
                        @error('code', 'disableTwoFactor')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn btn-outline-danger btn-block py-2">Disable two-factor authentication</button>
                </form>
            @endunless
        @endif
        @if ($enabled || !config('two-factor.required'))
            <a href="{{ route('user.profile') }}" class="btn btn-default btn-block mt-3 py-2">Back to profile</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <input type="hidden" name="is_backend" value="1">
            <button class="btn btn-default btn-block py-2" type="submit">Sign out</button>
        </form>
    </div>
</div>
@endsection
