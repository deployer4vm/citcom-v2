<div class="card card-body">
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
                    {{ isset($data['document_file']) ? ($data['document_file']['multiple_lang'] ? 'checked' : '') : '' }}>
                <label class="custom-control-label" for="multiple_lang">@lang('global.label.optional.1')</label>
            </div>
            <small class="form-text">@lang('global.form.input_description.multiple_lang')</small>
        </div>
    </div>

    <hr class="border-light mb-4">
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
                    <input type="text" class="form-control text-bolder {{ $key == app()->getLocale() ? 'convert_slug' : '' }}" name="title_{{ $key }}"
                        value="{{ !isset($data['document_file']) ? old('title_'.$key) :
                            old('title_'.$key, ($data['document_file']->fieldLang($key, true) ?
                            $data['document_file']->fieldLang($key, true)['title'] : '')) }}"
                        placeholder="@lang('global.form.input_description.title')" autofocus>
                    @include('components.field-error', ['field' => 'title_'.$key])
                </div>
            </div>

            {{-- deskripsi --}}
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
