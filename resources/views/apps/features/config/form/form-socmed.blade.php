@extends('apps.features.config.form')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
@endsection

@section('componen-content')
<form class="m-form m-form--fit m-form--label-align-right"
    action="{{ route('feature.config.update', ['group' => 'socmed']) }}" method="POST"
    enctype="multipart/form-data">
    @csrf

    <div class="card-body">
        @foreach ($data['config']['socmed'] as $socmed)
            @isset($socmed)
            <div class="form-group">
                <label class="form-label">
                    {{ $socmed['name'] }}
                </label>
                <input type="text" class="form-control text-bolder" name="{{ $socmed['name'] }}"
                    value="{{ old($socmed['name'], $socmed['value']) }}"
                    placeholder="@lang('feature.config.form.input_description.enter_value')">
                @include('components.field-error', ['field' => $socmed['name']])
            </div>
            @endisset
        @endforeach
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
@include('components.toastr')
@endsection
