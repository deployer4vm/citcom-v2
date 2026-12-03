<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('inquiry.field.name')
            ])
        </h5>
        <p>@lang('inquiry.field.data.field_name.type') : <b class="text-main">{!! Str::limit(strtoupper(str_replace('_', ' ', $data['type'])), 15) !!}</b></p>
        <p>@lang('inquiry.name') : <b class="text-main">{!! Str::limit($data['inquiry']->fieldLang()['name'], 15) !!}</b></p>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- name --}}
        <div class="form-group row {{ isset($data['field']) && !auth()->user('webdev|super') ? 'hide-form' : '' }}">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('global.form.input_caption.name')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="name"
                    value="{{ !isset($data['field']) ? old('name') : old('name', $data['field']['name']) }}"
                    placeholder="@lang('global.form.input_description.name')" autofocus>
                @include('components.field-error', ['field' => 'name'])
                <small class="form-text">@lang('inquiry.field.data.field_description.name')</small>
            </div>
        </div>
    </div>
</div>

<div class="card card-body">
    @include('apps.inquiries.field.includes.form-type.'.$data['type'])
</div>

<div class="card card-body">
    {{-- id --}}
    <div class="form-group row">
        <label class="col-form-label col-sm-2 text-sm-right">
            @lang('inquiry.field.data.field_name.properties.id')
        </label>
        <div class="col-sm-10">
            <input type="text" class="form-control text-bolder" name="properties[id]"
                value="{{ !isset($data['field']) ? old('properties.id') :
                old('properties.id', $data['field']['properties']['id']) }}"
            placeholder="@lang('inquiry.field.form.input_description.properties.id')">
        </div>
    </div>
    {{-- class --}}
    <div class="form-group row">
        <label class="col-form-label col-sm-2 text-sm-right">
            @lang('inquiry.field.data.field_name.properties.class')
        </label>
        <div class="col-sm-10">
            <input type="text" class="form-control text-bolder" name="properties[class]"
                value="{{ !isset($data['field']) ? old('properties.class') :
                    old('properties.class', $data['field']['properties']['class']) }}"
                placeholder="@lang('inquiry.field.form.input_description.properties.class')">
        </div>
    </div>
    {{-- attribute --}}
    <div class="form-group row">
        <label class="col-form-label col-sm-2 text-sm-right">
            @lang('inquiry.field.data.field_name.properties.attribute')
        </label>
        <div class="col-sm-10">
            <input type="text" class="form-control text-bolder" name="properties[attribute]"
                value="{{ !isset($data['field']) ? old('properties.attribute') :
                    old('properties.attribute', $data['field']['properties']['attribute']) }}"
                placeholder="@lang('inquiry.field.form.input_description.properties.attribute')">
        </div>
    </div>
    {{-- validation --}}
    @if ($data['field_type']['validations'])
    <div class="form-group row">
        <label class="col-form-label col-sm-2 text-sm-right">
            @lang('inquiry.field.data.field_name.validation')
        </label>
        <div class="col-sm-10">
            @foreach ($data['field_type']['validations'] as $key => $item)
            <div class="custom-control custom-checkbox">
                <input class="custom-control-input" id="val-{{ $key }}" type="checkbox" name="validation[{{ $key }}]" value="1"
                    {{ !isset($data['field']) ? (old('validation['.$key.']') ? 'checked' : '') : (old('validation['.$key.']', $data['field']['validation'][$key]) ? 'checked' : '') }}>
                <label class="custom-control-label" for="val-{{ $key }}">{{ $item }}</label>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    {{-- is unique --}}
    <div class="form-group row">
        <label class="col-form-label col-sm-2 text-sm-right">
            @lang('inquiry.field.data.field_name.is_unique')
        </label>
        <div class="col-sm-10">
            <div class="custom-control custom-checkbox">
                <input class="custom-control-input" id="is_unique" type="checkbox" name="is_unique" value="1"
                    {{ !isset($data['field']) ? (old('is_unique') ? 'checked' : '') : (old('is_unique', $data['field']['is_unique']) ? 'checked' : '') }}>
                <label class="custom-control-label" for="is_unique">@lang('global.label.optional.1')</label>
            </div>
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
                    {{ isset($data['field']) ? ($data['field']['multiple_lang'] ? 'checked' : '') : '' }}>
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

            {{-- label --}}
            <div class="form-group row">
                <label class="col-form-label col-sm-2 text-sm-right">
                    @lang('inquiry.field.data.field_name.label')
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control text-bolder" name="label_{{ $key }}"
                        value="{{ !isset($data['field']) ? old('label_'.$key) :
                            old('label_'.$key, ($data['field']->fieldLang($key, true) ?
                            $data['field']->fieldLang($key, true)['label'] : '')) }}"
                        placeholder="@lang('inquiry.field.form.input_description.label')">
                    @include('components.field-error', ['field' => 'label_'.$key])
                </div>
            </div>
            {{-- placeholder --}}
            <div class="form-group row">
                <label class="col-form-label col-sm-2 text-sm-right">
                    @lang('inquiry.field.data.field_name.placeholder')
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control text-bolder" name="placeholder_{{ $key }}"
                        value="{{ !isset($data['field']) ? old('placeholder_'.$key) :
                            old('placeholder_'.$key, ($data['field']->fieldLang($key, true) ?
                            $data['field']->fieldLang($key, true)['placeholder'] : '')) }}"
                        placeholder="@lang('inquiry.field.form.input_description.placeholder')">
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <hr class="border-light m-0 mb-2">
    <div class="card-footer justify-content-center">
        <div class="box-btn">
            <button class="btn btn-main w-icon" type="submit" name="action" value="back"
                title="{{ isset($data['field']) ? __('global.button.save_change') : __('global.button.save') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['field']) ? __('global.button.save_change') : __('global.button.save') }}</span>
            </button>
            <button class="btn btn-success w-icon" type="submit" name="action" value="exit"
                title="{{ isset($data['field']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['field']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
            </button>
            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                <i class="fi fi-rr-refresh"></i>
                <span>{{ __('global.button.reset') }}</span>
            </button>
        </div>
    </div>
</div>
