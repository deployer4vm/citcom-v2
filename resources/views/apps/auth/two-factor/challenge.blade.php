@extends('layouts.apps.layout-auth')
@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h4">Two-factor authentication</h1>
        <p>Enter the six-digit code from your authenticator app.</p>
        <form action="{{ route('two-factor.verify') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="code">Verification code</label>
                <input class="form-control" id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code"
                    @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
                @error('code')<p class="text-danger mt-2" id="code-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <details class="mb-3" @if ($errors->has('recovery_code')) open @endif>
                <summary class="py-2">Use a recovery code instead</summary>
                <label for="recovery-code" class="mt-2">Recovery code</label>
                <input class="form-control" id="recovery-code" name="recovery_code" type="text" autocomplete="off" maxlength="20"
                    @error('recovery_code') aria-invalid="true" aria-describedby="recovery-error" @enderror>
                <small class="form-text">Leave the verification code empty when using a recovery code. Each recovery code works once.</small>
                @error('recovery_code')<p id="recovery-error" class="text-danger" role="alert">{{ $message }}</p>@enderror
            </details>
            <button type="submit" class="btn btn-main btn-block py-2">Verify and sign in</button>
        </form>
        <form method="POST" action="{{ route('two-factor.cancel') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-default btn-block py-2">Back to sign in</button>
        </form>
    </div>
</div>
@endsection
