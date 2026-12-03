@extends('layouts.apps.layout')

@section('content')
<form action="{{ !isset($data['category']) ? route('menu.category.store', $queryParam) : 
    route('menu.category.update', array_merge(['id' => $data['category']['id']], $queryParam)) }}" 
    method="POST">
    @csrf
    @isset ($data['category'])
        @method('PUT')
    @endisset

    <div class="row justify-content-center">
        <div class="col-md-8">  
            <div class="card">
                <h5 class="card-header my-2">
                    @lang('global.form.name_attribute', [
                        'attribute' => __('menu.category.data.name')
                    ])
                </h5>
                <hr class="border-light m-0">
        
                <div class="card-body">
                    {{-- code --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('menu.category.data.field_name.code')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder" name="code" 
                                value="{{ !isset($data['category']) ? old('code') : old('code', $data['category']['code']) }}" 
                                placeholder="@lang('menu.category.form.input_description.code')" autofocus
                                {{ isset($data['category']) ? 'readonly' : '' }}>
                            @include('components.field-error', ['field' => 'code'])
                            <small class="form-text">@lang('menu.category.data.field_description.code')</small>
                        </div>
                    </div>
                    {{-- name --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('menu.category.data.field_name.name')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('name') is-invalid @enderror" name="name" 
                                value="{{ !isset($data['category']) ? old('name') : old('name', $data['category']['name']) }}" 
                                placeholder="@lang('menu.category.form.input_description.name')">
                            @include('components.field-error', ['field' => 'name'])
                        </div>
                    </div>
                    {{-- status --}}
                    <div class="form-group row">
                        <div class="col-md-2 text-md-right">
                            <label class="col-form-label text-sm-right">
                                @lang('global.table.column_name.status')
                            </label>
                        </div>
                        <div class="col-md-10">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="active" type="checkbox" name="active" value="1"
                                    {{ !isset($data['category']) ? (old('active') ? 'checked' : 'checked') : (old('active', $data['category']['active']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="active">@lang('global.label.active.1')</label>
                            </div>
                        </div>
                    </div>
                    {{-- locked --}}
                    <div class="form-group row">
                        <div class="col-md-2 text-md-right">
                            <label class="col-form-label text-sm-right">
                                @lang('global.form.input_caption.locked')
                            </label>
                        </div>
                        <div class="col-md-10">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="locked" type="checkbox" name="locked" value="1"
                                    {{ !isset($data['category']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['category']['locked']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                            </div>
                            <small class="form-text">@lang('global.form.input_description.locked')</small>
                        </div>
                    </div>
                </div>
        
                <hr class="border-light m-0 mb-2">
                <div class="card-footer justify-content-center">
                    <div class="box-btn">
                        <button class="btn btn-main w-icon" type="submit" name="action" value="back" 
                            title="{{ isset($data['category']) ? __('global.button.save_change') : __('global.button.save') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['category']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                        </button>
                        <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                            title="{{ isset($data['category']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['category']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
                        </button>
                        <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                            <i class="fi fi-rr-refresh"></i>
                            <span>{{ __('global.button.reset') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <h5 class="card-header my-2">
                    @lang('global.label.setting')
                </h5>
                <hr class="border-light m-0">
            
                <div class="card-body">
                    {{-- show description --}}
                    <div class="form-group row">
                        <div class="col-md-4 text-md-right">
                            <label class="col-form-label text-sm-right">
                                @lang('menu.category.data.field_name.config.show_description')
                            </label>
                        </div>
                        <div class="col-md-8">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="show_description" type="checkbox" name="config[show_description]" value="1" 
                                    {{ !isset($data['category']) ? (old('config.show_description') ? 'checked' : '') : (old('config.show_description', $data['category']['config']['show_description']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                            </div>
                        </div>
                    </div>
                    {{-- show image --}}
                    <div class="form-group row">
                        <div class="col-md-4 text-md-right">
                            <label class="col-form-label text-sm-right">
                                @lang('menu.category.data.field_name.config.show_image')
                            </label>
                        </div>
                        <div class="col-md-8">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="show_image" type="checkbox" name="config[show_image]" value="1" 
                                    {{ !isset($data['category']) ? (old('config.show_image') ? 'checked' : '') : (old('config.show_image', $data['category']['config']['show_image']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_image">@lang('global.label.optional.1')</label>
                            </div>
                        </div>
                    </div>
                    {{-- show icon --}}
                    <div class="form-group row">
                        <div class="col-md-4 text-md-right">
                            <label class="col-form-label text-sm-right">
                                @lang('menu.category.data.field_name.config.show_icon')
                            </label>
                        </div>
                        <div class="col-md-8">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="show_icon" type="checkbox" name="config[show_icon]" value="1" 
                                    {{ !isset($data['category']) ? (old('config.show_icon') ? 'checked' : '') : (old('config.show_icon', $data['category']['config']['show_icon']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_icon">@lang('global.label.optional.1')</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('jsbody')
<script>

</script>
@include('components.toastr')
@endsection