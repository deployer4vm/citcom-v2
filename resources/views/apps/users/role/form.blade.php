@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-8 col-md-8">

        <form action="{{ !isset($data['role']) ? route('user.role.store', $queryParam) : 
            route('user.role.update', array_merge(['id' => $data['role']['id']], $queryParam)) }}"
            method="POST">
            @csrf
            @isset ($data['role'])
                @method('PUT')
            @endisset

            <div class="card">
                <h5 class="card-header my-2">
                    @lang('global.form.name_attribute', [
                        'attribute' => __('user.role.name')
                    ])
                </h5>
                <hr class="border-light m-0">

                <div class="card-body">
                    {{-- label --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.role.data.field_name.label')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('label') is-invalid @enderror" name="label" 
                                value="{{ !isset($data['role']) ? old('label') : old('label', $data['role']['label']) }}" 
                                placeholder="@lang('user.role.form.input_description.label')" autofocus>
                            @include('components.field-error', ['field' => 'label'])
                        </div>
                    </div>
                    {{-- name --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.role.data.field_name.name')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('name') is-invalid @enderror" name="name" 
                                value="{{ !isset($data['role']) ? old('name') : old('name', $data['role']['name']) }}" 
                                placeholder="@lang('user.role.form.input_description.name')" 
                                {{ isset($data['role']) && $data['role']['locked'] ? 'readonly' : '' }}>
                            @include('components.field-error', ['field' => 'name'])
                            <small class="form-text">@lang('user.role.data.field_description.name')</small>
                        </div>
                    </div>
                    {{-- level --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.role.data.field_name.level')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <select class="form-control text-bolder @error('level') is-invalid @enderror" name="level" data-style="btn-default">
                                <option value="" disabled selected>-- @lang('global.label.select') --</option>
                                @for ($i = 1; $i <= 100; $i++)
                                <option value="{{ $i }}" {{ !isset($data['role']) ? (old('level') == $i ? 'selected' : '') : 
                                    (old('level', $data['role']['level']) == $i ? 'selected' : '') }}>
                                    {{ $i }}
                                </option>
                                @endfor
                            </select>
                            @include('components.field-error', ['field' => 'level'])
                        </div>
                    </div>
                    {{-- with permission --}}
                    <div class="form-group row">
                        <div class="col-md-2 text-md-right">
                            <label class="col-form-label text-sm-right">
                                @lang('user.role.data.field_name.with_permission')
                            </label>
                        </div>
                        <div class="col-md-10">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="with_permission" type="checkbox" name="with_permission" value="1"
                                    {{ isset($data['role']) && $data['role']['with_permission'] ? 'checked' : '' }}>
                                <label class="custom-control-label" for="with_permission">@lang('global.label.optional.1')</label>
                            </div>
                            <small class="form-text">@lang('user.role.data.field_description.with_permission')</small>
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
                                    {{ !isset($data['role']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['role']['locked']) ? 'checked' : '') }}>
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
                            title="{{ isset($data['role']) ? __('global.button.save_change') : __('global.button.save') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['role']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                        </button>
                        <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                            title="{{ isset($data['role']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['role']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
                        </button>
                        <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                            <i class="fi fi-rr-refresh"></i>
                            <span>{{ __('global.button.reset') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden" id="manage_access">
                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                    <label class="btn btn-dark w-icon d-flex justify-content-center" id="checkall">
                        <span class="mr-1">CHECK ALL</span> <i class="fi fi-sr-checkbox"></i>
                    </label>
                    <label class="btn btn-dark w-icon d-flex justify-content-center" id="uncheckall">
                        <span class="mr-1">UNCHECK ALL</span> <i class="fi fi-rr-checkbox"></i>
                    </label>
                </div>

                <div class="row no-gutters row-bordered row-border-light">
                    <div class="col-md-3 pt-0">
                        <div class="list-group list-group-flush account-settings-links">
                            @foreach ($data['permissions'] as $key => $item)
                            <a class="list-group-item list-group-item-action {{ $loop->first ? 'active' : '' }}" data-toggle="list" href="#permission-{{ $item['id'] }}">
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="tab-content">
                            @foreach ($data['permissions'] as $key => $item)
                            <div class="tab-pane fade {{ $loop->first ? 'active show' : '' }}" id="permission-{{ $item['id'] }}">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input class="custom-control-input check-parent" type="checkbox" id="parent-{{ $item['id'] }}"
                                                                name="permissions[]" value="{{ $item['name'] }}" data-parent-id="{{ $item['id'] }}"
                                                                {{ isset($data['permission_ids']) ? (in_array($item['name'], $data['permission_ids']) ? 'checked' : '') : '' }}
                                                            >
                                                            <label class="custom-control-label" for="parent-{{ $item['id'] }}"></label>
                                                        </div>
                                                    </div>
                                                </th>
                                                <th colspan="2">
                                                    @lang('user.role.form.label.manage_access') <br>
                                                    <small><i>{{ $item['description'] }}</i></small>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $no = 1;
                                            @endphp
                                            @foreach ($item['childs'] as $keyChild => $itemChild)
                                            <tr>
                                                <td style="width: 10px;">
                                                    @if ($itemChild['level'] == 1)
                                                    {{ $no++ }}.
                                                    @endif
                                                </td>
                                                <td style="width: 240px;">
                                                    @if ($itemChild['level'] > 2)
                                                    {!! str_repeat('&nbsp;', ($itemChild['level']-2)*15) !!}    
                                                    @endif
                                                    {{ $itemChild['label'] }} <br>
                                                    @if ($itemChild['level'] > 2)
                                                    {!! str_repeat('&nbsp;', ($itemChild['level']-2)*15) !!}    
                                                    @endif
                                                    <small><i>{{ $itemChild['description'] }}</i></small>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input class="custom-control-input check-parent" type="checkbox" id="child-{{ $itemChild['id'] }}"
                                                                name="permissions[]" value="{{ $itemChild['name'] }}" data-parent-id="{{ $itemChild['id'] }}"
                                                                {{ isset($data['permission_ids']) ? (in_array($itemChild['name'], $data['permission_ids']) ? 'checked' : '') : '' }}
                                                            >
                                                            <label class="custom-control-label" for="child-{{ $itemChild['id'] }}"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection

@section('jsbody')
<script>
    // access
    @if (isset($data['role']) && $data['role']['with_permission'])
        $('#manage_access').show();
    @else
        $('#manage_access').hide();
    @endif
    $("#with_permission").change(function() {
        if (this.checked) {
            $('#manage_access').show();
        } else {
            $('#manage_access').hide();
        }    
    });
    // end access
    
    // check all
    $('#checkall').click(function () {
        $('.check-parent, .check-child').prop('checked', true).prop('disabled', false);
    });
    $('#uncheckall').click(function () {
        $('.check-parent').prop('checked', false);
        $('.check-child').prop('checked', false);
    });
    // end check all
</script>
@include('components.toastr')
@endsection