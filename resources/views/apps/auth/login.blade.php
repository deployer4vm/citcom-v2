@extends('layouts.apps.layout-auth')

@section('jshead')
{!! $recaptcha ? htmlScriptTagJsApi() : '' !!}
@endsection

@section('content')
<!-- Text -->
<div class="title-heading text-center">
    <h3>@lang('auth.login.name_backend')</h3>
</div>

<!-- Form -->
<form class="form-box" action="{{ route('login') }}" method="POST">
    @csrf

    @if ($data['faileds'] >= config('cmsConfig.module.user.auth.login_lock.total_warning'))
    <div class="alert alert-warning alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">×</button>
        @lang('auth.alert.lock_warning', [
        'attr_failed' => $data['faileds'],
        'attr_failed_def' => config('cmsConfig.module.user.auth.login_lock.total'),
        'attr_hour' => config('cmsConfig.module.user.auth.login_lock.time'),
        ])
    </div>
    @endif

    <!-- username -->
    <div class="form-group">
        <div class="input-alt w-icon">
            <label class="form-label" for="username">
                @lang('auth.login.form.input_caption.username')
            </label>
            <input id="username" type="text" class="form-control text-bolder @error('username') is-invalid @enderror" 
                name="username" value="{{ old('username') }}"
                placeholder="@lang('auth.login.form.input_description.username')">
            <i class="fi fi-br-user"></i>
        </div>
        @include('components.field-error', ['field' => 'username'])
    </div>
    <!-- password -->
    <div class="form-group">
        <div class="input-alt w-icon">
            <label class="form-label" for="password">
                @lang('auth.login.form.input_caption.password')
            </label>
            <input id="password" type="password" class="form-control text-bolder @error('password') is-invalid @enderror"
                name="password" placeholder="@lang('auth.login.form.input_description.password')">
            <i class="toggle-password fi fi-br-eye" toggle="#password"></i>
        </div>
        @include('components.field-error', ['field' => 'password'])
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

    <div class="form-group row">
        @if (config('cmsConfig.module.user.auth.remember_me'))
        <div class="col-md-6">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input form-check-input"
                    name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="custom-control-label form-check-label" for="remember">
                    @lang('auth.login.form.input_caption.remember_me')
                </label>
            </div>
        </div>
        @endif
        <div class="col-md-6 text-right">
            @if (config('cmsConfig.module.user.auth.forgot_password'))
            <a href="{{ route('password.email') }}" class="font-weight-semibold" title=" @lang('auth.login.label.forgot_password')">
                @lang('auth.login.label.forgot_password')
            </a>
            @endif
        </div>
    </div>

    <button type="submit" class="btn btn-main btn-xl w-100 mt-3" title="@lang('auth.login.form.action.signin')">
        @lang('auth.login.form.action.signin')
    </button>
</form>

<div class="d-flex justify-content-center">
    <a href="{{ route('home') }}" target="_blank" title="@lang('global.label.goto_web')">
        @lang('global.label.goto_web')
        <i class="fi fi-rr-plane-alt mt-1 ml-1"></i>
    </a>
</div>
@endsection

@section('jsbody')
<script>
    // toggle password
    $(".toggle-password").click(function () {
        $(".toggle-password").toggleClass("looked");

        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
            $(this).attr('title','@lang('user.label.hide_password')');
        } else {
            input.attr("type", "password");
            $(this).attr('title','@lang('user.label.show_password')');
        }
    });
</script>

@include('components.toastr')
@endsection