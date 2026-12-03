<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('banner.file.name')
            ])
        </h5>
        <p>@lang('banner.name') : <b class="text-main">{!! Str::limit($data['banner']->fieldLang()['name'], 20) !!}</b></p>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- type --}}
        @if (!isset($data['file']))
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('banner.file.data.field_name.type')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <select id="type" class="form-control show-tick @error('type') is-invalid @enderror" name="type" data-style="btn-default">
                    <option value=" " selected disabled>--- @lang('global.label.select') ---</option>
                    @if ($data['banner']['config']['type_image'])
                    <option value="0">@lang('banner.file.data.label.type_0')</option>
                    @endif
                    @if ($data['banner']['config']['type_video'])
                    <option value="1">@lang('banner.file.data.label.type_1')</option>
                    @endif
                    @if ($data['banner']['config']['type_text'])
                    <option value="2">@lang('banner.file.data.label.type_2')</option>
                    @endif
                </select>
                @include('components.field-error', ['field' => 'type'])
            </div>
        </div>
        @else
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('banner.file.data.field_name.type')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" value="@lang('banner.file.data.label.type_'.$data['file']['type'])" readonly>
            </div>
        </div>
        @endif

        @if (!isset($data['file']))
        {{-- image type --}}
        <div class="form-group row" id="image_type_form">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('banner.file.data.field_name.image_type')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <select id="image_type" class="form-control show-tick @error('image_type') is-invalid @enderror" name="image_type" data-style="btn-default">
                    <option value=" " selected disabled>--- @lang('global.label.select') ---</option>
                    @for ($i = 0; $i <= 2; $i++)
                    <option value="{{ $i }}">@lang('banner.file.data.label.image_type_'.$i)</option>
                    @endfor
                </select>
                @include('components.field-error', ['field' => 'image_type'])
            </div>
        </div>
        {{-- video type --}}
        <div class="form-group row" id="video_type_form">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('banner.file.data.field_name.video_type')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <select id="video_type" class="form-control show-tick @error('video_type') is-invalid @enderror" name="video_type" data-style="btn-default">
                    <option value=" " selected disabled>--- @lang('global.label.select') ---</option>
                    @for ($i = 0; $i <= 1; $i++)
                    <option value="{{ $i }}">@lang('banner.file.data.label.video_type_'.$i)</option>
                    @endfor
                </select>
                @include('components.field-error', ['field' => 'video_type'])
            </div>
        </div>
        @elseif ($data['file']['type'] == '0')
        {{-- image type --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('banner.file.data.field_name.image_type')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" value="@lang('banner.file.data.label.image_type_'.$data['file']['image_type'])" readonly>
            </div>
        </div>
        @elseif ($data['file']['type'] == '1')
        {{-- video type --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('banner.file.data.field_name.video_type')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" value="@lang('banner.file.data.label.video_type_'.$data['file']['video_type'])" readonly>
            </div>
        </div>
        @endif

        {{-- image --}}
        @if (!isset($data['file']) || isset($data['file']) && $data['file']['type'] == '0')
            {{-- image upload --}}
            @if (!isset($data['file']) || isset($data['file']) && $data['file']['image_type'] == '0')
            <div class="form-group row" id="image_upload">
                <div class="col-md-2 text-md-right">
                    <label class="col-form-label text-sm-right">
                        @lang('banner.file.form.input_caption.upload')
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                    </label>
                </div>
                <div class="col-md-10">
                    @isset ($data['file'])
                    <input type="hidden" name="old_file" value="{{ $data['file']['file'] }}">
                    @endisset
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="customFileImage" lang="en" name="file_image_upload">
                        <label class="custom-file-label btn-main" for="customFileImage">
                            @lang('global.label.browse')
                        </label>
                    </div>
                    @include('components.field-error', ['field' => 'file_image_upload'])
                    <small class="form-text">
                        @lang('global.label.allowed') : <strong>{{ Str::upper(config('cmsConfig.system.file.banner.mimes_image')) }}</strong>.
                        @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.banner.pixel') }}</strong>.
                        @lang('global.label.max_size') : <strong id="size_image"></strong>
                    </small>
                </div>
            </div>
            @endif

            {{-- image filemanager --}}
            @if (!isset($data['file']) || isset($data['file']) && $data['file']['image_type'] == '1')
            <div class="form-group row" id="image_filemanager">
                <label class="col-form-label col-sm-2 text-sm-right">
                    @lang('banner.file.form.input_caption.filemanager')
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                </label>
                <div class="col-sm-10">
                    <div class="input-group">
                        <input type="text" class="form-control text-bolder @error('file_filemanager') is-invalid @enderror" id="image1" aria-label="Image" aria-describedby="button-image"
                            name="file_filemanager" placeholder="@lang('global.label.browse')"
                            value="{{ !isset($data['file']) ? old('file_filemanager') : old('file_filemanager', $data['file']['file']) }}"
                            readonly
                        >
                        <span class="input-group-append">
                            <button class="btn btn-main" type="button" id="button-image"><i class="fi fi-rr-folder"></i></button>
                            <button class="btn btn-danger" type="button" id="button-image-clear" title="@lang('global.button.clear')">
                                <i class="fi fi-rs-trash-xmark"></i>
                            </button>
                        </span>
                    </div>
                    @include('components.field-error', ['field' => 'file_filemanager'])
                </div>
            </div>
            @endif

            {{-- image url --}}
            @if (!isset($data['file']) || isset($data['file']) && $data['file']['image_type'] == '2')
            <div class="form-group row" id="image_url">
                <label class="col-form-label col-sm-2 text-sm-right">
                    @lang('banner.file.form.input_caption.file_url')
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control text-bolder" name="file_url" 
                        value="{{ !isset($data['file']) ? old('file_url') : old('file_url', $data['file']['file']) }}" 
                        placeholder="@lang('banner.file.form.input_description.file_url')">
                    @include('components.field-error', ['field' => 'file_url'])
                </div>
            </div>
            @endif
        @endif

        {{-- video --}}
        @if (!isset($data['file']) || isset($data['file']) && $data['file']['type'] == '1')
            {{-- video upload --}}
            @if (!isset($data['file']) || isset($data['file']) && $data['file']['video_type'] == '0')
            <div class="form-group row" id="video_upload">
                <div class="col-md-2 text-md-right">
                    <label class="col-form-label text-sm-right">
                        @lang('banner.file.form.input_caption.upload')
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                    </label>
                </div>
                <div class="col-md-10">
                    @isset($data['file'])
                    <input type="hidden" name="old_file" value="{{ $data['file']['file'] }}">
                    @endisset
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="customFileVideo" lang="en" name="file_video_upload">
                        <label class="custom-file-label btn-main" for="customFileVideo">
                            @lang('global.label.browse')
                        </label>
                    </div>
                    @include('components.field-error', ['field' => 'file_video_upload'])
                    <small class="form-text">
                        @lang('global.label.allowed') : <strong>{{ Str::upper(config('cmsConfig.system.file.banner.mimes_video')) }}</strong>.
                        @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.banner.pixel') }}</strong>.
                        @lang('global.label.max_size') : <strong id="size_video"></strong>
                    </small>
                </div>
            </div>
            @endif

            {{-- video youtube --}}
            @if (!isset($data['file']) || isset($data['file']) && $data['file']['video_type'] == '1')
            <div class="form-group row" id="video_youtube">
                <label class="col-form-label col-sm-2 text-sm-right">
                    @lang('banner.file.form.input_caption.file_youtube')
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="file_youtube" 
                        value="{{ !isset($data['file']) ? old('file_youtube') : old('file_youtube', $data['file']['file']) }}" 
                        placeholder="@lang('banner.file.form.input_description.file_youtube')">
                    @include('components.field-error', ['field' => 'file_youtube'])
                    <small class="form-text">@lang('banner.file.data.field_description.youtube_id')</small>
                </div>
            </div>
            @endif

            {{-- thumbnail --}}
            <div class="form-group row" id="video_thumbnail">
                <div class="col-md-2 text-md-right">
                    <label class="col-form-label text-sm-right">
                        @lang('banner.file.data.field_name.thumbnail')
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                    </label>
                </div>
                <div class="col-md-10">
                    @isset($data['file'])
                    <input type="hidden" name="old_thumbnail" value="{{ $data['file']['thumbnail'] }}">
                    @endisset
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="customFileThumbnail" lang="en" name="file_thumbnail">
                        <label class="custom-file-label btn-main" for="customFileThumbnail">
                            @lang('global.label.browse')
                        </label>
                    </div>
                    @include('components.field-error', ['field' => 'file_thumbnail'])
                    <small class="form-text">
                        @lang('global.label.allowed') : <strong>{{ Str::upper(config('cmsConfig.system.file.banner.thumbnail.mimes')) }}</strong>.
                        @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.banner.thumbnail.pixel') }}</strong>.
                        @lang('global.label.max_size') : <strong id="size_thumbnail"></strong>
                    </small>
                </div>
            </div>
        @endif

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
                        {{ isset($data['file']) ? ($data['file']['multiple_lang'] ? 'checked' : '') : '' }}>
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
                @php
                    $showTitle = !$data['banner']['config']['file_show_title'] || 
                        (isset($data['file']) && !$data['file']['config']['show_title']);
                @endphp
                <div class="form-group row {{ $showTitle ? 'hide-form' : '' }}">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.title')
                        @if ($key == app()->getLocale())
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        @endif
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control text-bolder" name="title_{{ $key }}" 
                            value="{{ !isset($data['file']) ? old('title_'.$key) : 
                                old('title_'.$key, ($data['file']->fieldLang($key, true) ? 
                                $data['file']->fieldLang($key, true)['title'] : '')) }}" 
                            placeholder="@lang('global.form.input_description.title')">
                        @include('components.field-error', ['field' => 'title_'.$key])
                    </div>
                </div>
                {{-- description --}}
                @php
                    $showDescription = !$data['banner']['config']['file_show_description'] || 
                        (isset($data['file']) && !$data['file']['config']['show_description']);
                @endphp
                <div class="form-group row {{ $showDescription ? 'hide-form' : '' }}">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.description')
                    </label>
                    <div class="col-sm-10">
                        <textarea class="form-control tiny-mce" name="description_{{ $key }}" placeholder="@lang('global.form.input_description.description')">{{ !isset($data['file']) ? old('description_'.$key) : old('description_'.$key, ($data['file']->fieldLang($key, true) ? $data['file']->fieldLang($key, true)['description'] : '')) }}</textarea>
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
                title="{{ isset($data['file']) ? __('global.button.save_change') : __('global.button.save') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['file']) ? __('global.button.save_change') : __('global.button.save') }}</span>
            </button>
            <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                title="{{ isset($data['file']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['file']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
            </button>
            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                <i class="fi fi-rr-refresh"></i>
                <span>{{ __('global.button.reset') }}</span>
            </button>
        </div>
    </div>
</div>