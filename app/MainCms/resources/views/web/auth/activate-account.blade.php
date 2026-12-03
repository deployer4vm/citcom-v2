{{-- default halaman, sesuaikan berdasarkan kebutuhan (frontend) --}}
@extends('layouts.apps.layout-auth')

@section('jshead')
{!! $recaptcha ? htmlScriptTagJsApi() : '' !!}
@endsection

@section('content')
<!-- Text -->
<div class="title-heading text-center">
    <h3>@lang('auth.activate.name')</h3>
    <p>@lang('auth.activate.description')</p>
</div>

<!-- Form -->
<form class="form-box" action="{{ route('register.activate.send') }}" method="POST">
    @csrf

    <!-- email -->
    <div class="form-group">
        <div class="input-alt w-icon">
            <label class="form-label" for="email">
                @lang('auth.activate.form.input_caption.email')
            </label>
            <input id="email" type="text" class="form-control text-bolder @error('email') is-invalid @enderror" 
                name="email" value="{{ old('email') }}"
                placeholder="@lang('auth.activate.form.input_description.email')">
            <i class="fi fi-rr-envelope"></i>
        </div>
        @include('components.field-error', ['field' => 'email'])
    </div>
    <!-- recaptcha -->
    @if ($recaptcha)
    <div class="form-group">
        {!! htmlFormSnippet() !!}
        @error('g-recaptcha-response')
            <label class="error jquery-validation-error small form-text invalid-feedback">
                {!! $message !!}
            </label>
        @enderror
    </div>
    @endif

    <button type="submit" class="btn btn-main btn-xl w-100 mt-3" title="@lang('auth.activate.form.action.activate')">
        @lang('auth.activate.form.action.activate')
    </button>
</form>

<div class="d-flex justify-content-center">
    <a href="{{ route('login.fe') }}" title="@lang('auth.login.label.back_to')">
        @lang('auth.login.label.back_to')
    </a>
</div>
@endsection

@section('jsbody')
@include('components.toastr')
@endsection