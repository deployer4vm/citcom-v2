<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('menu.name')
            ])
        </h5>
        @isset($data['parent'])
        <p><strong>@lang('menu.form.label.under') : </strong> <b class="text-main">{!! $data['parent']['menuable']['title'] !!}</b></p>
        @endisset
        <p><strong>@lang('menu.category.data.name') : </strong> <b class="text-main">{!! Str::limit($data['category']['name'], 15) !!}</b></p>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- external link --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('menu.form.input_caption.external_link')
            </label>
            <div class="col-sm-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="not_from_module" type="checkbox" name="config[not_from_module]" value="1" id="not_from_module"
                        {{ !isset($data['menu']) ? (old('config.not_from_module') ? 'checked' : '') : (old('config.not_from_module', $data['menu']['config']['not_from_module']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="not_from_module">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        {{-- module --}}
        <div class="form-group row internal-link">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('global.table.column_name.module')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <select name="module" id="modules" class="form-control text-bolder">
                    <option value="" selected>-- @lang('global.label.select') --</option>
                    @foreach (config('cmsSystem.modules.menu') as $key => $item)
                    <option value="{{ $key }}" {{ !isset($data['menu']) ? (old('module') == $key ? 'selected' : '') : 
                            (old('module', $data['menu']['module']) == $key ? 'selected' : '') }}>
                        {{ $item }}
                    </option>
                    @endforeach
                </select>
                @include('components.field-error', ['field' => 'module'])
            </div>
        </div>
        {{-- menuable --}}
        <div class="form-group row internal-link">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('menu.form.input_caption.content')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                @if(isset($data['menu']) && !$data['menu']['config']['not_from_module'])
                <input type="hidden" name="menuable_id" value="{{ $data['menu']['menuable_id'] }}">
                <input id="menuable" type="text" class="form-control text-bolder mb-1" value="{!! $data['menuable']['title'] !!}" readonly>
                @endif
                <select id="menuable_id" class="form-control select-autocomplete" name="menuable_id">
                    <option value="" disabled selected>-- @lang('global.label.select') --</option>
                </select>
                @include('components.field-error', ['field' => 'menuable_id'])
            </div>
        </div>
        {{-- url --}}
        <div class="form-group row external-link">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('menu.data.field_name.config.url')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="config[url]" 
                    value="{{ !isset($data['menu']) ? old('config.url') : old('config.url', $data['menu']['config']['url']) }}" 
                    placeholder="@lang('menu.form.input_description.config.url')">
                @include('components.field-error', ['field' => 'config.url'])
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
                        {{ isset($data['menu']) ? ($data['menu']['multiple_lang'] ? 'checked' : '') : '' }}>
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
                        @if ($key == app()->getLocale())
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        @endif
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control text-bolder" name="title_{{ $key }}" 
                            value="{{ !isset($data['menu']) ? old('title_'.$key) : 
                                old('title_'.$key, ($data['menu']->fieldLang($key, true) ? 
                                $data['menu']->fieldLang($key, true)['title'] : '')) }}" 
                            placeholder="@lang('global.form.input_description.title')">
                        @include('components.field-error', ['field' => 'title_'.$key])
                    </div>
                </div>
                {{-- description --}}
                <div class="form-group row {{ !$data['category']['config']['show_description'] ? 'hide-form' : '' }}">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.description')
                    </label>
                    <div class="col-sm-10">
                        <textarea class="form-control tiny-mce" name="description_{{ $key }}" placeholder="@lang('global.form.input_description.description')">{{ !isset($data['menu']) ? old('description_'.$key) : old('description_'.$key, ($data['menu']->fieldLang($key, true) ? $data['menu']->fieldLang($key, true)['description'] : '')) }}</textarea>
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
                title="{{ isset($data['menu']) ? __('global.button.save_change') : __('global.button.save') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['menu']) ? __('global.button.save_change') : __('global.button.save') }}</span>
            </button>
            <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                title="{{ isset($data['menu']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['menu']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
            </button>
            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                <i class="fi fi-rr-refresh"></i>
                <span>{{ __('global.button.reset') }}</span>
            </button>
        </div>
    </div>
</div>