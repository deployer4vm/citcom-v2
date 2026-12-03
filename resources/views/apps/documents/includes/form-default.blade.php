<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('document.name')
            ])
        </h5>
        @isset($data['parent'])
        <p><strong>@lang('document.form.label.under') : </strong> <b class="text-main">{!! $data['parent']->fieldLang()['title'] !!}</b></p>
        @endisset
    </div>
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
                    <input class="custom-control-input" id="multiple_lang" type="checkbox" name="multiple_lang" value="1"
                        {{ isset($data['document']) ? ($data['document']['multiple_lang'] ? 'checked' : '') : '' }}>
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

                {{-- name --}}
                <div class="form-group row">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.name')
                        @if ($key == app()->getLocale())
                        <i class="text-danger" name="@lang('global.form.label.required')">*</i>
                        @endif
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control text-bolder {{ $key == app()->getLocale() ? 'convert_slug' : '' }}" name="name_{{ $key }}"
                            value="{{ !isset($data['document']) ? old('name_'.$key) :
                                old('name_'.$key, ($data['document']->fieldLang($key, true) ?
                                $data['document']->fieldLang($key, true)['name'] : '')) }}"
                            placeholder="@lang('global.form.input_description.name')" autofocus>
                        @include('components.field-error', ['field' => 'name_'.$key])
                    </div>
                </div>
                @if ($key == app()->getLocale())
                {{-- slug --}}
                <div class="form-group row">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.slug')
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                    </label>
                    <div class="col-sm-10">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    {{ url('/').'/'.(isset($data['parent']) ? ($data['parent']['slug_child'] ? $data['parent']['slug_child'].'/' : $data['parent']['slug'].'/') : '') }}
                                </span>
                            </div>
                            <input type="text" class="form-control text-bolder slug_spot" name="slug"
                                value="{{ !isset($data['document']) ? old('slug') : old('slug', $data['document']['slug']) }}"
                                placeholder="@lang('global.form.input_description.slug_placeholder')" {{ auth()->user()->hasRole('webdev|super') || auth()->user()->can('document_create') && isset($data['document']) &&
                                !$data['document']['parent'] ? '' : 'readonly' }}>
                        </div>
                        @include('components.field-error', ['field' => 'slug'])
                        <small class="form-text">@lang('global.form.input_description.slug')</small>
                    </div>
                </div>
                @endif
                {{-- description --}}
                <div class="form-group row {{ isset($data['document']) && !$data['document']['config']['show_description'] ? 'hide-form' : '' }}">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.description')
                    </label>
                    <div class="col-sm-10">
                        <textarea class="form-control tiny-mce" name="description_{{ $key }}" placeholder="@lang('global.form.input_description.description')">{{ !isset($data['document']) ? old('description_'.$key) : old('description_'.$key, ($data['document']->fieldLang($key, true) ? $data['document']->fieldLang($key, true)['description'] : '')) }}</textarea>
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
                title="{{ isset($data['document']) ? __('global.button.save_change') : __('global.button.save') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['document']) ? __('global.button.save_change') : __('global.button.save') }}</span>
            </button>
            <button class="btn btn-success w-icon" type="submit" name="action" value="exit"
                title="{{ isset($data['document']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['document']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
            </button>
            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                <i class="fi fi-rr-refresh"></i>
                <span>{{ __('global.button.reset') }}</span>
            </button>
        </div>
    </div>
</div>
