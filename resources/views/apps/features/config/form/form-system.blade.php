@extends('apps.features.config.form')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
@endsection

@section('componen-content')
<form class="m-form m-form--fit m-form--label-align-right"
    action="{{ route('feature.config.update', ['group' => 'system']) }}" method="POST"
    enctype="multipart/form-data">
    @csrf

    <div class="card-body">
        @isset($data['config']['system']['protocol'])
        {{-- protocol --}}
        <div id="protocol" class="form-group">
            <label class="form-label">
                {{ $data['config']['system']['protocol']['name'] }}
            </label>
            <select name="protocol" class="form-control text-bolder" data-style="btn-default">
                @foreach (config('cmsConfig.system.protocol') as $key => $item)
                <option value="{{ $key }}" {{ old('protocol', $data['config']['system']['protocol']['value']) == $key ? 'selected' : '' }}>
                    {{ $item }}
                </option>
                @endforeach
            </select>
            @include('components.field-error', ['field' => 'protocol'])
        </div>
        @endisset
        @isset($data['config']['system']['is_single_page'])
        {{-- is single page --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['system']['is_single_page']['name'] }}
            </label>
            <label class="custom-control custom-checkbox">
                <input class="custom-control-input" type="checkbox" id="is_single_page" name="is_single_page" value="1"
                    {{ old('is_single_page', $data['config']['system']['is_single_page']['value']) ? 'checked' : '' }}> 
                <label class="custom-control-label" for="is_single_page">@lang('global.label.optional.1')</label>
            </label>
            @include('components.field-error', ['field' => 'is_single_page'])
        </div>
        @endisset
        @isset($data['config']['system']['multiple_lang'])
        {{-- multiple lang --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['system']['multiple_lang']['name'] }}
            </label>
            <label class="custom-control custom-checkbox">
                <input class="custom-control-input" type="checkbox" id="multiple_lang" name="multiple_lang" value="1"
                    {{ $data['config']['system']['multiple_lang']['value'] ? 'checked' : '' }}> 
                <label class="custom-control-label" for="multiple_lang">@lang('global.label.optional.1')</label>
            </label>
            @include('components.field-error', ['field' => 'multiple_lang'])
        </div>
        @endisset
        @isset($data['config']['system']['default_lang'])
        {{-- default lang --}}
        <div id="default_lang" class="form-group">
            <label class="form-label">
                {{ $data['config']['system']['default_lang']['name'] }}
            </label>
            <select name="default_lang" class="form-control text-bolder" data-style="btn-default">
                @foreach (config('cmsConfig.system.language.list') as $key => $item)
                <option value="{{ $key }}" {{ old('default_lang', $data['config']['system']['default_lang']['value']) == $key ? 'selected' : '' }}>
                    {{ $item['name'] }}
                </option>
                @endforeach
            </select>
            @include('components.field-error', ['field' => 'default_lang'])
        </div>
        @endisset
        @isset($data['config']['system']['system_email'])
        {{-- system email --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['system']['system_email']['name'] }}
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <input type="text" class="form-control text-bolder" name="system_email" 
                value="{{ old('system_email', $data['config']['system']['system_email']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'system_email'])
        </div>
        @endisset
        @isset($data['config']['system']['maintenance'])
        {{-- maintenance --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['system']['maintenance']['name'] }}
            </label>
            <label class="custom-control custom-checkbox">
                <input class="custom-control-input" type="checkbox" id="maintenance" name="maintenance" value="1"
                    {{ old('maintenance', $data['config']['system']['maintenance']['value']) ? 'checked' : '' }}> 
                <label class="custom-control-label" for="maintenance">@lang('global.label.optional.1')</label>
            </label>
            @include('components.field-error', ['field' => 'maintenance'])
        </div>
        @endisset

        <hr class="border-light">
        <h5>@lang('feature.config.form.label.cookie_consent')</h5>

        @isset($data['config']['system']['cookie_consent'])
        {{-- cookie consent --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['system']['cookie_consent']['name'] }}
            </label>
            <label class="custom-control custom-checkbox">
                <input class="custom-control-input" type="checkbox" id="cookie_consent" name="cookie_consent" value="1"
                    {{ $data['config']['system']['cookie_consent']['value'] ? 'checked' : '' }}> 
                <label class="custom-control-label" for="cookie_consent">@lang('global.label.optional.1')</label>
            </label>
            @include('components.field-error', ['field' => 'cookie_consent'])
        </div>
        @endisset
        @isset($data['config']['system']['cookie_consent_name'])
        {{-- cookie consent name --}}
        <div class="form-group cookie-consent">
            <label class="form-label">
                {{ $data['config']['system']['cookie_consent_name']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="cookie_consent_name" 
                value="{{ old('cookie_consent_name', $data['config']['system']['cookie_consent_name']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'cookie_consent_name'])
        </div>
        @endisset
        @isset($data['config']['system']['cookie_consent_lifetime'])
        {{-- cookie consent lifetime --}}
        <div class="form-group cookie-consent">
            <label class="form-label">
                {{ $data['config']['system']['cookie_consent_lifetime']['name'] }}
            </label>
            <div class="input-group mb-2">
                <input type="text" class="form-control text-bolder" name="cookie_consent_lifetime" 
                    value="{{ old('cookie_consent_lifetime', $data['config']['system']['cookie_consent_lifetime']['value']) }}" 
                    placeholder="@lang('feature.config.form.input_description.enter_value')">
                <div class="input-group-append">
                    <span class="input-group-text">
                        @lang('feature.config.form.label.day')
                    </span>
                </div>
            </div>
            @include('components.field-error', ['field' => 'cookie_consent_lifetime'])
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

@section('jsbody')
<script>
    @if(isset($data['config']['system']['multiple_lang']) && $data['config']['system']['multiple_lang'])
        $("#default_lang").show();
    @else
        $("#default_lang").hide();
    @endif

    $("#multiple_lang").change(function() {
        if (this.checked) {
            $("#default_lang").show();
        } else {
            $("#default_lang").hide();
        }    
    });

    // cookie
    @if(isset($data['config']['system']['cookie_consent']))
        @if ($data['config']['system']['cookie_consent']['value'] == '1') 
            $(".cookie-consent").show();
        @else
            $(".cookie-consent").hide();
        @endif
    @else
        $(".cookie-show").hide();
    @endif

    $("#cookie_consent").change(function() {
        if (this.checked) {
            $(".cookie-consent").show();
        } else {
            $(".cookie-consent").hide();
        }    
    });
</script>
@include('components.toastr')
@endsection