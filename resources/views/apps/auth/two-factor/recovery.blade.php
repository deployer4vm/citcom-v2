@extends('layouts.apps.layout-auth')
@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h4">Save your recovery codes</h1>
        <p>Two-factor authentication is active. Store these codes somewhere safe, such as your password manager.</p>
        <p>Use a recovery code if you lose access to your authenticator. Each code works once. These codes are only shown now.</p>
        <ul class="list-unstyled p-3 border rounded" aria-label="Recovery codes">
            @foreach ($codes as $code)<li class="py-1"><code>{{ $code }}</code></li>@endforeach
        </ul>
        <p>Generating new recovery codes invalidates all previous codes.</p>
        <a href="{{ $target }}" class="btn btn-main btn-block py-2">Continue</a>
    </div>
</div>
@endsection
