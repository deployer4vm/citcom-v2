@extends('layouts.apps.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-8 col-md-8">

            <form
                action="{{ !isset($data['stack'])
                    ? route('member.company_stack.store', $queryParam)
                    : route('member.company_stack.update', array_merge(['id' => $data['stack']['id']], $queryParam)) }}"
                method="POST">
                @csrf
                @isset($data['stack'])
                    @method('PUT')
                @endisset

                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('global.form.name_attribute', [
                                'attribute' => __('member.stack.name'),
                            ])
                        </h5>
                        @isset($data['parent'])
                            <p><strong>@lang('member.stack.form.label.under') : </strong> <b class="text-main">{{ $data['parent']['name'] }}</b></p>
                        @endisset
                    </div>
                    <hr class="border-light m-0">

                    <div class="card-body">
                        {{-- name --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.stack.data.field_name.name')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control text-bolder @error('name') is-invalid @enderror"
                                    name="name"
                                    value="{{ !isset($data['stack']) ? old('name') : old('name', $data['stack']['name']) }}"
                                    placeholder="@lang('member.stack.form.input_description.name')" autofocus>
                                @include('components.field-error', ['field' => 'name'])
                            </div>
                        </div>
                        <hr class="border-light">
                        @role('webdev|super')
                            {{-- with child --}}
                            <div class="form-group row">
                                <div class="col-md-2 text-md-right">
                                    <label class="col-form-label text-sm-right">
                                        @lang('member.stack.data.field_name.with_child')
                                    </label>
                                </div>
                                <div class="col-md-10">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="with_child" type="checkbox" name="with_child"
                                            value="1"
                                            {{ !isset($data['stack']) ? (old('with_child') ? 'checked' : '') : (old('with_child', $data['stack']['with_child']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="with_child">@lang('global.label.optional.1')</label>
                                    </div>
                                    <small class="form-text">@lang('member.stack.data.field_description.with_child')</small>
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
                                        <input class="custom-control-input" id="locked" type="checkbox" name="locked"
                                            value="1"
                                            {{ !isset($data['stack']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['stack']['locked']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                                    </div>
                                    <small class="form-text">@lang('global.form.input_description.locked')</small>
                                </div>
                            </div>
                        @else
                            <input type="hidden" name="locked"
                                value="{{ !isset($data['stack']) ? 0 : $data['stack']['locked'] }}">
                        @endrole
                    </div>

                    <hr class="border-light m-0 mb-2">
                    <div class="card-footer justify-content-center">
                        <div class="box-btn">
                            <button class="btn btn-main w-icon" type="submit" name="action" value="back"
                                title="{{ isset($data['stack']) ? __('global.button.save_change') : __('global.button.save') }}">
                                <i class="fi fi-rr-disk"></i>
                                <span>{{ isset($data['stack']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                            </button>
                            <button class="btn btn-success w-icon" type="submit" name="action" value="exit"
                                title="{{ isset($data['stack']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                                <i class="fi fi-rr-disk"></i>
                                <span>{{ isset($data['stack']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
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
