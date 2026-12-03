@extends('layouts.apps.layout-auth')
@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h4">Set up two-factor authentication</h1>
        <ol class="pl-3">
            <li>Open Google Authenticator, Microsoft Authenticator, or another TOTP authenticator app.</li>
            <li>Scan this QR code, or enter the setup key manually.</li>
            <li>Enter the six-digit code to confirm setup.</li>
        </ol>
        <div class="text-center my-3" role="img" aria-label="Authenticator setup QR code">{!! $qrCode !!}</div>
        <details class="mb-3">
            <summary class="py-2">Show manual setup key</summary>
            <p class="mt-2"><code style="overflow-wrap:anywhere">{{ $secret }}</code></p>
            <p>Keep this key private. Do not share the QR code or setup key.</p>
        </details>
        <form method="POST" action="{{ $action }}">
            @csrf
            <div class="form-group">
                <label for="code">Verification code</label>
                <input class="form-control" id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required
                    @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
                @error('code')<p class="text-danger mt-2" id="code-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <button class="btn btn-main btn-block py-2" type="submit">Confirm setup</button>
        </form>
        @guest
            <form method="POST" action="{{ route('two-factor.cancel') }}" class="mt-3">
                @csrf
                <button class="btn btn-default btn-block py-2" type="submit">Back to sign in</button>
            </form>
        @endguest
    </div>
</div>
@endsection
