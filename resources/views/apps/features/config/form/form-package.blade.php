@extends('apps.features.config.form')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
@endsection

@section('componen-content')
<form class="m-form m-form--fit m-form--label-align-right"
    action="{{ route('feature.config.update', ['group' => 'package']) }}" method="POST"
    enctype="multipart/form-data">
    @csrf

    <div class="card-body">
        <h5 class="mb-0">@lang('feature.config.form.label.recaptcha')</h5>
        <small>{!! __('feature.config.form.input_description.package.recaptcha') !!}</small>
        <br><br>

        @isset($data['config']['package']['recaptcha_version'])
        {{-- recaptcha version --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['package']['recaptcha_version']['name'] }}
            </label>
            <select name="recaptcha_version" class="form-control" data-style="btn-default">
                @foreach (config('cmsConfig.system.recaptcha.version') as $key => $item)
                <option value="{{ $key }}" {{ old('recaptcha_version', $data['config']['package']['recaptcha_version']['value']) == $key ? 'selected' : '' }}>
                    {{ $item }}
                </option>
                @endforeach
            </select>
            @include('components.field-error', ['field' => 'recaptcha_version'])
        </div>
        @endisset
        @isset($data['config']['package']['recaptcha_site_key'])
        {{-- recaptcha site key --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['package']['recaptcha_site_key']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="recaptcha_site_key" 
                value="{{ old('recaptcha_site_key', $data['config']['package']['recaptcha_site_key']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'recaptcha_site_key'])
        </div>
        @endisset
        @isset($data['config']['package']['recaptcha_secret_key'])
        {{-- recaptcha secret key --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['package']['recaptcha_secret_key']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="recaptcha_secret_key" 
                value="{{ old('recaptcha_secret_key', $data['config']['package']['recaptcha_secret_key']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'recaptcha_secret_key'])
        </div>
        @endisset
        @isset($data['config']['package']['recaptcha_skip_ip'])
        {{-- recaptcha skip ip --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['package']['recaptcha_skip_ip']['name'] }}
            </label>
            <input class="form-control" data-role="tagsinput" name="recaptcha_skip_ip" data-role="tagsinput"
                value="{{ old('recaptcha_skip_ip', $data['config']['package']['recaptcha_skip_ip']['value']) }}" 
                placeholder="">
            <small class="form-text">@lang('global.label.separated_comma')</small>
        </div>
        @endisset
        @isset($data['config']['package']['recaptcha_activate'])
        {{-- recaptcha activate --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['package']['recaptcha_activate']['name'] }}
            </label>
            @foreach (config('cmsConfig.system.recaptcha.activate') as $key => $item)
            <div class="custom-control custom-checkbox {{ in_array($key, ['login', 'forgot_password', 'register', 'activate_account']) && !config('cmsConfig.module.user.auth.'.$key) ? 'hide' : '' }}">
                <input class="custom-control-input" id="recaptcha_{{ $key }}" type="checkbox" name="recaptcha_activate[{{ $key }}]" value="1"
                    {{ old('recaptcha_activate['.$key.']', config('cmsConfig.website.package.recaptcha_activate.'.$key)) ? 'checked' : '' }}>
                <label class="custom-control-label" for="recaptcha_{{ $key }}">{{ $item }}</label>
            </div>
            @endforeach
        </div>
        @endisset

        <hr class="border-light">
        <h5>@lang('feature.config.form.label.text_editor')</h5>

        @isset($data['config']['package']['tinymce_cdn'])
        {{-- tinymce cdn --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['package']['tinymce_cdn']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="tinymce_cdn" 
                value="{{ old('tinymce_cdn', $data['config']['package']['tinymce_cdn']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'tinymce_cdn'])
            <small class="form-text">{!! __('feature.config.form.input_description.package.tinymce_cdn') !!}</small>
        </div>
        @endisset

        @if (isset($data['config']['package']['googlemap_key']))
        <hr class="border-light">
        <h5>@lang('feature.config.form.label.other')</h5>
        @endif

        @isset($data['config']['package']['googlemap_key'])
        {{-- google map key --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['package']['googlemap_key']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="googlemap_key" 
                value="{{ old('googlemap_key', $data['config']['package']['googlemap_key']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'googlemap_key'])
            <small class="form-text">{!! __('feature.config.form.input_description.package.googlemap_key') !!}</small>
        </div>
        @endisset
    </div>

    <hr class="border-light m-0 mb-3">
    <div class="card-footer justify-content-center">
        <button type="submit" class="btn btn-main w-icon" title="@lang('global.button.save_change')">
            <i class="fi fi-rr-disk"></i> <span>@lang('global.button.save_change')</span>
        </button>
    </div>
</form>
@endsection

@section('scripts')
<script src="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
@endsection

@section('jsbody')
<script>
    $(".hide").hide();
</script>

@include('components.toastr')
@endsection