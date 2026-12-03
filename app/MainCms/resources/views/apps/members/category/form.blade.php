@extends('layouts.apps.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-8 col-md-8">

            <form
                action="{{ !isset($data['category'])
                    ? route('member.company_category.store', $queryParam)
                    : route('member.company_category.update', array_merge(['id' => $data['category']['id']], $queryParam)) }}"
                method="POST">
                @csrf
                @isset($data['category'])
                    @method('PUT')
                @endisset

                <div class="card">
                    <h5 class="card-header my-2">
                        @lang('global.form.name_attribute', [
                            'attribute' => __('member.category.name'),
                        ])
                    </h5>
                    <hr class="border-light m-0">

                    <div class="card-body">
                        @if (config('cmsConfig.system.language.multiple'))
                            <div class="form-group row">
                                <div class="col-md-2 text-md-right">
                                    <label class="col-form-label text-sm-right">
                                        @lang('global.form.input_caption.multiple_lang')
                                    </label>
                                </div>
                                <div class="col-md-10">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="multiple_lang" type="checkbox"
                                            name="multiple_lang" value="1"
                                            {{ isset($data['category']) ? ($data['category']['multiple_lang'] ? 'checked' : '') : '' }}>
                                        <label class="custom-control-label" for="multiple_lang">@lang('global.label.optional.1')</label>
                                    </div>
                                    <small class="form-text">@lang('global.form.input_description.multiple_lang')</small>
                                </div>
                            </div>
                        @endif

                        @include('components.lang-tabs')
                        <div class="tab-content">
                            @foreach ($data['languages'] as $key => $item)
                                <div class="tab-pane fade {{ $key == app()->getLocale() ? 'show active' : '' }}"
                                    id="{{ $key }}_tab">
                                    @if (count($data['languages']) > 1)
                                        <h5 class="text-center font-weight-semibold tab_lang">
                                            @lang('global.label.language') : <b class="text-main">{{ $item['name'] }}</b>
                                        </h5>
                                    @endif
                                    {{-- name --}}
                                    <div class="form-group row">
                                        <label class="col-form-label col-sm-2 text-sm-right">
                                            @lang('member.category.data.field_name.name')
                                            @if ($key == app()->getLocale())
                                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                                            @endif
                                        </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control text-bolder"
                                                name="name_{{ $key }}"
                                                value="{{ !isset($data['category'])
                                                    ? old('name_' . $key)
                                                    : old(
                                                        'name_' . $key,
                                                        $data['category']->fieldLang($key, true) ? $data['category']->fieldLang($key, true)['name'] : '',
                                                    ) }}"
                                                placeholder="@lang('member.category.form.input_description.name')">
                                            @include('components.field-error', ['field' => 'name_' . $key])
                                        </div>
                                    </div>
                                    {{-- description --}}
                                    <div class="form-group row">
                                        <label class="col-form-label col-sm-2 text-sm-right">
                                            @lang('member.category.data.field_name.description')
                                        </label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control text-bolder" name="description_{{ $key }}" placeholder="@lang('member.category.form.input_description.name')">{{ !isset($data['category']) ? old('description_' . $key) : old('description_' . $key, $data['category']->fieldLang($key, true) ? $data['category']->fieldLang($key, true)['description'] : '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {{-- icon --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('menu.data.field_name.config.icon')
                            </label>
                            <div class="col-sm-10">
                                <textarea rows="3" class="form-control text-bolder" name="icon">
                                    {{ !isset($data['category']) ? old('icon') : old('icon', $data['category']['icon']) }}
                                </textarea>
                                <small class="form-text">Icon svg</small>
                            </div>
                        </div>
                        <hr class="border-light">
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
                                        <input class="custom-control-input" id="locked" type="checkbox" name="locked"
                                            value="1"
                                            {{ !isset($data['category']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['category']['locked']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                                    </div>
                                    <small class="form-text">@lang('global.form.input_description.locked')</small>
                                </div>
                            </div>
                        @else
                            <input type="hidden" name="locked"
                                value="{{ !isset($data['category']) ? 0 : $data['category']['locked'] }}">
                        @endrole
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
            </form>

        </div>
    </div>
@endsection

@section('jsbody')
    <script>
        // tab lang
        @if (isset($data['category']) && $data['category']['multiple_lang'])
            $(".tab_lang").show();
        @else
            $(".tab_lang").hide();
        @endif

        $("#multiple_lang").on('click', function() {
            $(".tab_lang").toggle();
        });
    </script>
    @include('components.toastr')
@endsection
