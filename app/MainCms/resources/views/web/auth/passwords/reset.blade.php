{{-- default halaman, sesuaikan berdasarkan kebutuhan (frontend) --}}
@extends('layouts.apps.layout-auth')

@section('content')
<!-- Text -->
<div class="title-heading text-center">
    <h3>@lang('auth.reset_password.name')</h3>
</div>

<!-- Form -->
<form class="form-box" action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email ?? old('email') }}" 
        required autocomplete="email">
    @include('components.field-error', ['field' => 'email'])
    @include('components.field-error', ['field' => 'token'])

    <!-- password -->
    <div class="form-group">
        <div class="input-alt w-icon">
            <label class="form-label" for="password">
                @lang('auth.reset_password.form.input_caption.password')
            </label>
            <input id="password" type="password" class="form-control text-bolder @error('password') is-invalid @enderror"
                name="password" placeholder="@lang('auth.reset_password.form.input_description.password')">
            <i class="toggle-password fi fi-br-eye" toggle="#password"></i>
        </div>
        @include('components.field-error', ['field' => 'password'])
        <small class="form-text">
            @lang('user.data.field_description.password')
        </small>
    </div>

    <!-- password confirmation -->
    <div class="form-group">
        <div class="input-alt w-icon">
            <label class="form-label" for="password_confirmation">
                @lang('auth.reset_password.form.input_caption.password_confirmation')
            </label>
            <input id="password_confirmation" type="password" class="form-control text-bolder @error('password_confirmation') is-invalid @enderror"
                name="password_confirmation" placeholder="@lang('auth.reset_password.form.input_description.password_confirmation')">
            <i class="toggle-password_confirmation fi fi-br-eye" toggle="#password_confirmation"></i>
        </div>
        @include('components.field-error', ['field' => 'password_confirmation'])
    </div>

    <button type="submit" class="btn btn-main btn-xl w-100 mt-3" title="@lang('auth.reset_password.form.action.reset')">
        @lang('auth.reset_password.form.action.reset')
    </button>
</form>
<!-- / Form -->
@endsection

@section('jsbody')
<script>
    // toggle password
    $(".toggle-password, .toggle-password_confirmation").click(function () {
        $(".toggle-password, .toggle-password_confirmation").toggleClass("looked");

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
