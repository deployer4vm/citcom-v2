@extends('layouts.apps.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-8 col-md-8">

        <form action="{{ !isset($data['api']) ? route('master.api.store', $queryParam) : 
            route('master.api.update', array_merge(['id' => $data['api']['id']], $queryParam)) }}" 
            method="POST">
            @csrf
            @isset ($data['api'])
                @method('PUT')
            @endisset

            <div class="card">
                <h5 class="card-header my-2">
                    @lang('global.form.name_attribute', [
                        'attribute' => __('master.api.data.name')
                    ])
                </h5>
                <hr class="border-light m-0">

                <div class="card-body">
                    {{-- name --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.api.data.field_name.name')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('name') is-invalid @enderror" name="name" 
                                value="{{ !isset($data['api']) ? old('name') : old('name', $data['api']['name']) }}" 
                                placeholder="@lang('master.api.form.input_description.name')" autofocus>
                            @include('components.field-error', ['field' => 'name'])
                        </div>
                    </div>
                    {{-- description  --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.api.data.field_name.description')
                        </label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="description" placeholder="@lang('master.api.form.input_description.description')">{{ !isset($data['api']) ? old('description') : old('description', $data['api']['description']) }}</textarea>
                        </div>
                    </div>
                    {{-- module  --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.api.data.field_name.modules')
                        </label>
                        <div class="col-sm-10">
                            <div style="overflow: scroll; height: 150px;">
                                @foreach ($data['modules'] as $key => $item)
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="module_{{ $key }}" type="checkbox" name="modules[{{ $key }}]" value="1"
                                        {{ !isset($data['api']) ? (old('modules['.$key.']') ? 'checked' : '') : 
                                        (old('modules['.$key.']', $data['api']['modules'][$key]) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="module_{{ $key }}">{{ $item }}</label>
                                </div>
                                @endforeach
                            </div>
                            <small class="form-text">@lang('master.api.data.field_description.modules')</small>
                        </div>
                    </div>
                    {{-- ip address --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('master.api.data.field_name.ip_address')
                        </label>
                        <div class="col-sm-10">
                            <button type="button" id="add_ip" class="btn btn-dark btn-sm w-icon mb-2" title="@lang('master.api.form.action.add_ip')">
                                <i class="fi fi-rr-add"></i> <span>@lang('master.api.form.action.add_ip')</span>
                            </button>
                            <div id="list_ip">
                                @if(isset($data['api']) && is_array($data['api']['ip_address']))
                                    @foreach ($data['api']['ip_address'] as $key => $ip)
                                    <div class="input-group mb-2 num-list" id="delete-{{ $key }}">
                                        <input type="text" class="form-control" name="ip_address[]" value="{{ $ip }}"
                                            placeholder="@lang('master.api.form.input_description.ip_address')">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-danger" id="remove_ip" data-id="{{ $key }}">
                                                <i class="fi fi-rr-cross-circle"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                            @include('components.field-error', ['field' => 'ip_address'])
                            <small class="form-text">@lang('master.api.data.field_description.ip_address')</small>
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
                                    {{ !isset($data['api']) ? (old('active') ? 'checked' : 'checked') : (old('active', $data['api']['active']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="active">@lang('global.label.active.1')</label>
                            </div>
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
                                    {{ !isset($data['api']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['api']['locked']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                            </div>
                            <small class="form-text">@lang('global.form.input_description.locked')</small>
                        </div>
                    </div>
                    @else
                    <input type="hidden" name="locked" value="{{ !isset($data['api']) ? 0 : $data['api']['locked'] }}">
                    @endrole
                </div>

                <hr class="border-light m-0 mb-2">
                <div class="card-footer justify-content-center">
                    <div class="box-btn">
                        <button class="btn btn-main w-icon" type="submit" name="action" value="back" 
                            title="{{ isset($data['api']) ? __('global.button.save_change') : __('global.button.save') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['api']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                        </button>
                        <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                            title="{{ isset($data['api']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['api']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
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
    // list ip
    $(document).ready(function () {
        @if(isset($data['api']) && is_array($data['api']['ip_address']))
            var no = {{ count($data['api']['ip_address']) }};
        @else
            var no = 1;
        @endif

        $("#add_ip").click(function() {
            $("#list_ip").append(`
                <div class="input-group mb-2 num-list" id="delete-`+no+`">
                    <input type="text" class="form-control" name="ip_address[]"
                        placeholder="@lang('master.api.form.input_description.ip_address')">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger" id="remove_ip" data-id="`+no+`"><i class="fi fi-rr-cross-circle"></i></button>
                    </div>
                </div>
            `);

            var noOfColumns = $('.num-list').length;
            var maxNum = 5;
            if (noOfColumns < maxNum) {
                $("#add_ip").show();
            } else {
                $("#add_ip").hide();
            }

            no++;
        });
    });
    // end list ip

    // remove ip
    $(document).on('click', '#remove_ip', function() {
        var id = $(this).attr("data-id");
        $("#delete-"+id).remove();
    });
    // end remove ip
</script>
@include('components.toastr')
@endsection