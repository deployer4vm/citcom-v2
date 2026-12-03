@extends('layouts.apps.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-8 col-md-8">

        <form action="{{ !isset($data['template']) ? route('master.template.store', $queryParam) : 
            route('master.template.update', array_merge(['id' => $data['template']['id']], $queryParam)) }}" 
            method="POST">
            @csrf
            @isset ($data['template'])
                @method('PUT')
            @endisset

            <div class="card">
                <h5 class="card-header my-2">
                    @lang('global.form.name_attribute', [
                        'attribute' => __('master.template.name')
                    ])
                </h5>
                <hr class="border-light m-0">

                <div class="card-body">
                    {{-- name --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.template.data.field_name.name')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('name') is-invalid @enderror" name="name" 
                                value="{{ !isset($data['template']) ? old('name') : old('name', $data['template']['name']) }}" 
                                placeholder="@lang('master.template.form.input_description.name')" autofocus>
                            @include('components.field-error', ['field' => 'name'])
                        </div>
                    </div>
                    @if (!isset($data['template']))
                    {{-- module  --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.template.data.field_name.module')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <select id="modules" class="form-control text-bolder @error('module') is-invalid @enderror" name="module" data-style="btn-default">
                                <option value="" selected>-- @lang('global.label.select') --</option>
                                @foreach ($data['modules'] as $key => $item)
                                <option value="{{ $key }}" data-is-array="{{ is_array($item['custom_path']) ? 1 : 0 }}">
                                    {{ $item['caption'] }}
                                </option>
                                @endforeach
                            </select>
                            @include('components.field-error', ['field' => 'module'])
                        </div>
                    </div>
                    {{-- type  --}}
                    <div id="type" class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.template.data.field_name.type')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <div id="type_form"></div>
                            @include('components.field-error', ['field' => 'type'])
                        </div>
                    </div>
                    {{-- filename --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.template.data.field_name.filename')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('filename') is-invalid @enderror" name="filename" 
                                value="{{ !isset($data['template']) ? old('filename') : old('name', $data['template']['filename']) }}" 
                                placeholder="@lang('master.template.form.input_description.filename')">
                            @include('components.field-error', ['field' => 'filename'])
                            <small class="form-text">@lang('master.template.data.field_description.filename')</small>
                        </div>
                    </div>
                    @else
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.template.data.field_name.module')
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" value="{{ ucwords(str_replace('_', ' ', $data['template']['module'])) }}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.template.data.field_name.type')
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" value="{{ $data['template']['type'] }}" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.template.data.field_name.filename')
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" value="{{ $data['template']['filename'] }}" readonly>
                        </div>
                    </div>
                    @endif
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
                                    {{ !isset($data['template']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['template']['locked']) ? 'checked' : '') }}>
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
                            title="{{ isset($data['template']) ? __('global.button.save_change') : __('global.button.save') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['template']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                        </button>
                        <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                            title="{{ isset($data['template']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['template']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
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
<script>
    // change module
    $('#type').hide();
    $('#modules').on('change', function() {
        $('#type').show();
        $('#type_form').html('');
        
        var val = $(this).find('option:selected').attr('data-is-array');
        if (val == 1) {
            $("#type_form").append(`
                <select name="type" class="form-control text-bolder" data-style="btn-default">
                    <option value="" disabled selected>-- @lang('global.label.select') --</option>
                    <option value="list" class="type-val">List View</option>
                    <option value="detail" class="type-val">Detail View</option>
                </select>
            `);
        } else if (val == 0) {
            $("#type_form").append(`
                <input type="text" class="form-control text-bolder" name="type" value="custom" readonly>
            `);
        } else {
            $('#type_form').html('');
            $('#type').hide();
        }
    });
    // end change module
</script>
@include('components.toastr')
@endsection