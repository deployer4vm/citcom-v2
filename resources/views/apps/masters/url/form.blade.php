@extends('layouts.apps.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-8 col-md-8">

        <form action="{{ !isset($data['url']) ? route('master.url.store', $queryParam) : 
            route('master.url.update', array_merge(['id' => $data['url']['id']], $queryParam)) }}" 
            method="POST">
            @csrf
            @isset ($data['url'])
                @method('PUT')
            @endisset

            <div class="card">
                <h5 class="card-header my-2">
                    @lang('global.form.name_attribute', [
                        'attribute' => __('master.url.data.name')
                    ])
                </h5>
                <hr class="border-light m-0">

                <div class="card-body">
                    {{-- slug --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.url.data.field_name.slug')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('slug') is-invalid @enderror" name="slug" 
                                value="{{ !isset($data['url']) ? old('slug') : old('slug', $data['url']['slug']) }}" 
                                placeholder="@lang('master.url.form.input_description.slug')" autofocus>
                            @include('components.field-error', ['field' => 'slug'])
                            <small class="form-text">@lang('global.form.input_description.slug')</small>
                        </div>
                    </div>
                    {{-- module  --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.url.data.field_name.module')
                        </label>
                        <div class="col-sm-10">
                            <select class="form-control text-bolder @error('module') is-invalid @enderror" name="module" data-style="btn-default">
                                <option value="" selected>-- @lang('global.label.select') --</option>
                                @foreach ($data['modules'] as $key => $item)
                                <option value="{{ $key }}" {{ !isset($data['url']) ? (old('module') == $key ? 'selected' : '') : 
                                        (old('module', $data['url']['module']) == $key ? 'selected' : '') }}>
                                    {{ $item }}
                                </option>
                                @endforeach
                            </select>
                            @include('components.field-error', ['field' => 'module'])
                        </div>
                    </div>
                    {{-- urlable id --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.url.data.field_name.urlable_id')
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('urlable_id') is-invalid @enderror" name="urlable_id" 
                                value="{{ !isset($data['url']) ? old('urlable_id') : old('urlable_id', $data['url']['urlable_id']) }}" 
                                placeholder="@lang('master.url.form.input_description.urlable_id')">
                            @include('components.field-error', ['field' => 'urlable_id'])
                        </div>
                    </div>
                    {{-- urlable type --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.url.data.field_name.urlable_type')
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('urlable_type') is-invalid @enderror" name="urlable_type" 
                                value="{{ !isset($data['url']) ? old('urlable_type') : old('urlable_type', $data['url']['urlable_type']) }}" 
                                placeholder="@lang('master.url.form.input_description.urlable_type')">
                            @include('components.field-error', ['field' => 'urlable_type'])
                        </div>
                    </div>
                    @role('webdev|super')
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
                                    {{ !isset($data['url']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['url']['locked']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                            </div>
                            <small class="form-text">@lang('global.form.input_description.locked')</small>
                        </div>
                    </div>
                    @else
                    <input type="hidden" name="locked" value="{{ !isset($data['url']) ? 0 : $data['url']['locked'] }}">
                    @endrole
                </div>

                <hr class="border-light m-0 mb-2">
                <div class="card-footer justify-content-center">
                    <div class="box-btn">
                        <button class="btn btn-main w-icon" type="submit" name="action" value="back" 
                            title="{{ isset($data['url']) ? __('global.button.save_change') : __('global.button.save') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['url']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                        </button>
                        <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                            title="{{ isset($data['url']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['url']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
                        </button>
                        <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                            <i class="fi fi-rr-refresh"></i>
                            <span>{{ __('global.button.reset') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection

@section('jsbody')
@include('components.toastr')
@endsection