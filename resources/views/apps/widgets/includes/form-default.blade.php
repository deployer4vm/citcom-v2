<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('widget.name')
            ])
        </h5>
        <p>@lang('widget.data.field_name.type') : <b class="text-main">{!! Str::limit(strtoupper(str_replace('_', ' ', $data['type'])), 15) !!}</b></p>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- code --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('widget.data.field_name.code')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="code"
                    value="{{ !isset($data['widget']) ? old('code') : old('code', $data['widget']['code']) }}"
                    placeholder="@lang('widget.form.input_description.code')"
                    autofocus {{ isset($data['widget']) ? 'readonly' : '' }}>
                @include('components.field-error', ['field' => 'code'])
                <small class="form-text">@lang('widget.data.field_description.code')</small>
            </div>
        </div>
        {{-- is global --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('widget.data.field_name.is_global')
            </label>
            <div class="col-sm-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="is_global" type="checkbox" name="is_global" value="1" id="is_global"
                        {{ !isset($data['widget']) ? (old('is_global') ? 'checked' : '') : (old('is_global', $data['widget']['is_global']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="is_global">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        {{--widget set --}}
        <div class="form-group row widget-set">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('widget.data.field_name.widget_set')
            </label>
            <div class="col-sm-10">
                <select name="widget_set" class="form-control text-bolder">
                    @foreach (config('cmsSystem.modules.widget_set') as $key => $item)
                    <option value="{{ $key }}" {{ !isset($data['widget']) ? (old('widget_set') == $key ? 'selected' : '') :
                            (old('widget_set', $data['widget']['widget_set']) == $key ? 'selected' : '') }}>
                        {{ $item }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        @includeIf('apps.widgets.includes.type.form-'.$data['type'])

        {{-- ordering --}}
        @if ($data['type'] != 'text')
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('widget.data.field_name.config.ordering')
            </label>
            <div class="col-sm-10">
                <div class="input-group">
                    <select class="form-control text-bolder" name="config[order_by]">
                        @foreach (config('cmsConfig.module.widget.ordering.select') as $key => $value)
                        <option value="{{ $key }}" {{ !isset($data['widget']) ? (old('config.order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.order_by', $data['widget']['config']['order_by']) == ''.$key.'' ? 'selected' : '') }}>
                            {{ $value }}
                        </option>
                        @endforeach
                    </select>
                    <select class="form-control text-bolder" name="config[order_type]" data-style="btn-default">
                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                        <option value="{{ $key }}" {{ !isset($data['widget']) ? (old('config.order_type', 'asc') == ''.$key.'' ? 'selected' : '') : (old('config.order_type', $data['widget']['config']['order_type']) == ''.$key.'' ? 'selected' : '') }}>
                            {{ $value }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        @endif
        {{-- url --}}
        <div class="form-group row {{ isset($data['widget']) && !$data['widget']['config']['show_url'] ? 'hide-form' : '' }}">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('widget.data.field_name.content.url')
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="content[url]"
                    value="{{ !isset($data['widget']) ? old('content.url') : old('content.url', $data['widget']['content']['url']) }}"
                    placeholder="@lang('widget.form.input_description.content.url')">
            </div>
        </div>

        <hr class="border-light">

        @if (config('cmsConfig.system.language.multiple'))
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.form.input_caption.multiple_lang')
                </label>
            </div>
            <div class="col-md-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="multiple_lang" type="checkbox" name="multiple_lang" value="1"
                        {{ isset($data['widget']) ? ($data['widget']['multiple_lang'] ? 'checked' : '') : '' }}>
                    <label class="custom-control-label" for="multiple_lang">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.multiple_lang')</small>
            </div>
        </div>
        @endif

        @include('components.lang-tabs')
        <div class="tab-content">
            @foreach ($data['languages'] as $key => $item)
            <div class="tab-pane fade {{ $key == app()->getLocale() ? 'show active' : '' }}" id="{{ $key }}_tab">
                @if (count($data['languages']) > 1)
                <h5 class="text-center font-weight-semibold tab_lang">
                    @lang('global.label.language') : <b class="text-main">{{ $item['name'] }}</b>
                </h5>
                @endif

                {{-- title --}}
                <div class="form-group row">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.title')
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control text-bolder" name="title_{{ $key }}"
                            value="{{ !isset($data['widget']) ? old('title_'.$key) :
                                old('title_'.$key, ($data['widget']->fieldLang($key, true) ?
                                $data['widget']->fieldLang($key, true)['title'] : '')) }}"
                            placeholder="@lang('widget.form.input_description.title')">
                        @include('components.field-error', ['field' => 'title_'.$key])
                    </div>
                </div>
                {{-- description --}}
                <div class="form-group row {{ isset($data['album']) && !$data['album']['config']['show_description'] ? 'hide-form' : '' }}">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.description')
                    </label>
                    <div class="col-sm-10">
                        <textarea class="form-control tiny-mce" name="description_{{ $key }}" placeholder="@lang('global.form.input_description.description')">{{ !isset($data['widget']) ? old('description_'.$key) :
                            old('description_'.$key, ($data['widget']->fieldLang($key, true) ?
                            $data['widget']->fieldLang($key, true)['description'] : '')) }}</textarea>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <hr class="border-light m-0 mb-2">
    <div class="card-footer justify-content-center">
        <div class="box-btn">
            <button class="btn btn-main w-icon" type="submit" name="action" value="back"
                title="{{ isset($data['widget']) ? __('global.button.save_change') : __('global.button.save') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['widget']) ? __('global.button.save_change') : __('global.button.save') }}</span>
            </button>
            <button class="btn btn-success w-icon" type="submit" name="action" value="exit"
                title="{{ isset($data['widget']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['widget']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
            </button>
            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                <i class="fi fi-rr-refresh"></i>
                <span>{{ __('global.button.reset') }}</span>
            </button>
        </div>
    </div>
</div>
