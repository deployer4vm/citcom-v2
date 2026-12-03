@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['user']) ? route('user.store', $queryParam) : 
    route('user.update', array_merge(['id' => $data['user']['id']], $queryParam)) }}" 
    method="POST" enctype="multipart/form-data">
    @csrf
    @isset ($data['user'])
        @method('PUT')
        <input type="hidden" name="old_email" value="{{ $data['user']['email'] }}">
        @isset ($data['user']['avatar']['filename'])
        <input type="hidden" name="old_avatar" value="{{ $data['user']['avatar']['filename'] }}">
        @endisset
    @endisset

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <h5 class="card-header my-2">
                    @lang('global.form.name_attribute', [
                        'attribute' => __('user.name')
                    ])
                </h5>
                <hr class="border-light m-0">

                <div class="card-body">
                    {{-- avatar --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.data.field_name.avatar')
                        </label>
                        <div class="col-sm-10">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFileImage" lang="en" name="avatar">
                                <label class="custom-file-label btn-main" for="customFileImage">
                                    @lang('global.label.browse')
                                </label>
                            </div>
                            @include('components.field-error', ['field' => 'avatar'])
                            <small class="form-text">
                                @lang('global.label.allowed') : <strong>{{ Str::upper(config('cmsConfig.system.file.avatar.mimes')) }}</strong>.
                                @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.avatar.pixel') }}</strong>.
                                @lang('global.label.max_size') : <strong id="size_avatar"></strong>
                            </small>
                        </div>
                    </div>
                    {{-- name --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.data.field_name.name')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('name') is-invalid @enderror" name="name" 
                                value="{{ !isset($data['user']) ? old('name') : old('name', $data['user']['name']) }}" 
                                placeholder="@lang('user.form.input_description.name')" autofocus>
                            @include('components.field-error', ['field' => 'name'])
                        </div>
                    </div>
                    {{-- email --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.data.field_name.email')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('email') is-invalid @enderror" name="email" 
                                value="{{ !isset($data['user']) ? old('email') : old('email', $data['user']['email']) }}" 
                                placeholder="@lang('user.form.input_description.email')">
                            @include('components.field-error', ['field' => 'email'])
                        </div>
                    </div>
                    {{-- phone --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.data.field_name.phone')
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('phone') is-invalid @enderror" name="phone" 
                                value="{{ !isset($data['user']) ? old('phone') : old('phone', $data['user']['phone']) }}" 
                                placeholder="@lang('user.form.input_description.phone')">
                            @include('components.field-error', ['field' => 'phone'])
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
                                    {{ !isset($data['user']) ? (old('active') ? 'checked' : 'checked') : (old('active', $data['user']['active']) ? 'checked' : '') }}>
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
                                    {{ !isset($data['user']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['user']['locked']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                            </div>
                            <small class="form-text">@lang('global.form.input_description.locked')</small>
                        </div>
                    </div>
                    @endrole

                    <hr class="border-light mb-4">
                    <h5>@lang('user.form.label.account')</h5>

                    {{-- role --}}
                    @if (!isset($data['user']) || isset($data['user']) && isset($data['user']['roles'][0]))
                    <div class="form-group row">
                        <div class="col-md-2 text-md-right">
                            <label class="col-form-label text-sm-right">
                                @lang('user.role.name')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                        </div>
                        <div class="col-md-10">
                            <select id="roles" class="form-control text-bolder @error('roles') is-invalid @enderror" name="roles" data-style="btn-default">
                                <option value="" disabled selected>-- @lang('global.label.select') --</option>
                                @foreach ($data['roles'] as $item)
                                <option value="{{ $item['name'] }}" data-with-permission="{{ $item['with_permission'] }}" 
                                    {{ isset($data['user']) ? ($data['user']['roles'][0]['name'] == $item['name'] ? 'selected' : '') : '' }}>
                                    {{ $item['label'].' ['.$item['name'].']' }}
                                </option>
                                @endforeach
                            </select>
                            @include('components.field-error', ['field' => 'roles'])
                        </div>
                    </div>
                    @else
                    <input type="hidden" name="roles" value="{{ isset($data['user']['roles'][0]) ? $data['user']['roles'][0]['name'] : '' }}">
                    @endif
                    {{-- username --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.data.field_name.username')
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control text-bolder @error('username') is-invalid @enderror" name="username" 
                                value="{{ !isset($data['user']) ? old('username') : old('username', $data['user']['username']) }}" 
                                placeholder="@lang('user.form.input_description.username')">
                            @include('components.field-error', ['field' => 'username'])
                        </div>
                    </div>
                    {{-- password --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.data.field_name.password')
                            @if (!isset($data['user']))
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            @endif
                        </label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                    name="password" placeholder="@lang('user.form.input_description.password')">
                                <div class="input-group-append">
                                    <i class="input-group-text toggle-password fi fi-rr-eye text-main" toggle="#password"></i>
                                </div>
                                @include('components.field-error', ['field' => 'password'])
                            </div>
                            @include('components.field-error', ['field' => 'password_confirmation'])
                            <small class="form-text">
                                @lang('user.data.field_description.password')
                            </small>
                        </div>
                    </div>

                    {{-- password confirmation --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.form.input_caption.password_confirmation')
                            @if (!isset($data['user']))
                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            @endif
                        </label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <input id="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                    name="password_confirmation"  placeholder="@lang('user.form.input_description.password_confirmation')">
                                <div class="input-group-append">
                                    <i class="input-group-text toggle-password-confirmation fi fi-rr-eye text-main" toggle="#password_confirmation"></i>
                                </div>
                                @include('components.field-error', ['field' => 'password_confirmation'])
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-light m-0 mb-2">
                <div class="card-footer justify-content-center">
                    <div class="box-btn">
                        <button class="btn btn-main w-icon" type="submit" name="action" value="back" 
                            title="{{ isset($data['user']) ? __('global.button.save_change') : __('global.button.save') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['user']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                        </button>
                        <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                            title="{{ isset($data['user']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ isset($data['user']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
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
                    @lang('global.form.name_attribute', [
                        'attribute' => __('user.profile.name')
                    ])
                </h5>
                <hr class="border-light m-0">

                <div class="card-body">
                    {{-- gender --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('user.profile.data.field_name.gender')
                        </label>
                        <div class="col-sm-10">
                            <div class="custom-controls-stacked">
                                <label class="custom-control custom-radio">
                                    <input name="custom-radio-3" type="radio" class="custom-control-input"
                                        name="gender" value="1" {{ !isset($data['user']['profile']) ? (old('gender') == '1' ? 'checked' : '') : 
                                            (old('gender', $data['user']['profile']['gender']) == '1' ? 'checked' : '') }}>
                                    <span class="custom-control-label">@lang('user.profile.data.label.gender_1')</span>
                                </label>
                                <label class="custom-control custom-radio">
                                    <input name="custom-radio-3" type="radio" class="custom-control-input"
                                        name="gender" value="0" {{ !isset($data['user']['profile']) ? (old('gender') == '0' ? 'checked' : 'checked') : 
                                            (old('gender', $data['user']['profile']['gender']) == '0' ? 'checked' : '') }}>
                                    <span class="custom-control-label">@lang('user.profile.data.label.gender_0')</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    {{-- date of birth --}}
                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">
                            @lang('user.profile.data.field_name.date_of_birth')
                        </label>
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control datepicker" name="date_of_birth" readonly 
                                value="{{ !isset($data['user']['profile']) ? old('date_of_birth') : 
                                    old('date_of_birth', ($data['user']['profile']['date_of_birth'] ? 
                                    $data['user']['profile']['date_of_birth']->format('Y-m-d') : '')) }}"
                                placeholder="@lang('user.profile.form.input_description.date_of_birth')"
                            />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fi fi-rr-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    {{-- address --}}
                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">
                            @lang('user.profile.data.field_name.address')
                        </label>
                        <textarea class="form-control" name="address" placeholder="@lang('user.profile.form.input_description.address')">{{ isset($data['user']['profile']) ? old('address', $data['user']['profile']['address']) : old('address') }}</textarea>
                    </div>
                    {{-- postal code --}}
                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">
                            @lang('user.profile.data.field_name.postal_code')
                        </label>
                        <input class="form-control" name="postal_code" value="{{ isset($data['user']['profile']) ? old('postal_code', $data['user']['profile']['postal_code']) : old('postal_code') }}"
                                placeholder="@lang('user.profile.form.input_description.postal_code')">
                    </div>
                    {{-- social media --}}
                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">
                            @lang('user.profile.data.field_name.social_media')
                        </label>
                        @foreach (config('cmsConfig.module.user.profile.social_media') as $key => $item)
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="{{ $item['icon'] }}" title="{{ $item['caption'] }}"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control" name="social_media[{{ $key }}]"
                                value="{{ isset($data['user']['profile']['social_media'][$key]) ? 
                                    old('social_media['.$key.']', $data['user']['profile']['social_media'][$key]) : old('social_media['.$key.']') }}"
                                placeholder="@lang('user.profile.form.input_description.social_media')">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row" id="manage_access">
        <div class="col-md-8">
            <div class="card overflow-hidden">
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
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script src="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
@endsection

@section('jsbody')
<script src="{{ asset('assets/template/helper.js') }}"></script>
<script>
    // size file upload
    $('#size_avatar').html(formatBytes('{{ config('cmsConfig.system.file.avatar.size') }}'));

    // file browse
    $(".custom-file-input").on("change", function () {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });

    // toggle password
    $(".toggle-password, .toggle-password-confirmation").click(function() {
        $(this).toggleClass("fi-rr-eye fi-rr-eye-crossed");

        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
            $(this).attr('title','@lang('user.label.hide_password')');
        } else {
            input.attr("type", "password");
            $(this).attr('title','@lang('user.label.show_password')');
        }
    });

    // permissions
    @if (isset($data['user']) && isset($data['user']['roles'][0]) && !$data['user']['roles'][0]['with_permission'])
        $('#manage_access').show();
    @else
        $('#manage_access').hide();
    @endif
    $('#roles').on('change', function() {
        var val = $(this).find('option:selected').attr('data-with-permission');
        if (val == 0) {
            $('#manage_access').show();
        } else {
            $('#manage_access').hide();
        }
    });

    // check all
    $('#checkall').click(function () {
        $('.check-parent, .check-child').prop('checked', true).prop('disabled', false);
    });
    $('#uncheckall').click(function () {
        $('.check-parent').prop('checked', false);
        $('.check-child').prop('checked', false);
    });

    // datepicker
    $(".datepicker").datepicker({ 
        format: 'yyyy-mm-dd',
        endDate: new Date(),
        todayHighlight: true
    });
</script>
@include('components.toastr')
@endsection