@extends('layouts.apps.layout')

@section('content')
    <form
        action="{{ !isset($data['media'])
            ? route('page.media.store', ['pageId' => $data['page']['id']])
            : route('page.media.update', ['pageId' => $data['page']['id'], 'id' => $data['media']['id']]) }}"
        method="POST">
        @csrf
        @isset($data['media'])
            @method('PUT')
        @endisset

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('global.form.name_attribute', [
                                'attribute' => __('page.media.name'),
                            ])
                        </h5>
                        <p>@lang('page.name') : <b class="text-main">{!! Str::limit($data['page']->fieldLang()['title'], 20) !!}</b></p>
                    </div>
                    <hr class="border-light m-0">

                    <div class="card-body">
                        {{-- is youtube --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('page.media.form.input_caption.from_youtube')
                            </label>
                            <div class="col-sm-10">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="is_youtube" type="checkbox" name="is_youtube"
                                        value="1"
                                        {{ isset($data['media']) ? ($data['media']['is_youtube'] ? 'checked' : '') : '' }}>
                                    <label class="custom-control-label" for="is_youtube">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                        {{-- youtube id --}}
                        <div class="form-group row" id="youtube_id">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('page.media.data.field_name.youtube_id')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control text-bolder" name="youtube_id"
                                    value="{{ !isset($data['media']) ? old('youtube_id') : old('youtube_id', $data['media']['youtube_id']) }}"
                                    placeholder="@lang('page.media.form.input_description.youtube_id')">
                                @include('components.field-error', ['field' => 'youtube_id'])
                                <small class="form-text">@lang('page.media.data.field_description.youtube_id')</small>
                            </div>
                        </div>
                        {{-- files --}}
                        <div id="files">
                            {{-- file --}}
                            <div class="form-group row">
                                <label class="col-form-label col-sm-2 text-sm-right">
                                    @lang('page.media.data.field_name.files.file')
                                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                                </label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <input type="text" class="form-control text-bolder" id="image1"
                                            aria-label="Image" aria-describedby="button-image" name="files[file]"
                                            placeholder="@lang('global.label.browse')"
                                            value="{{ !isset($data['media']) ? old('files.file') : old('files.file', $data['media']['files']['file']) }}"
                                            readonly>
                                        <span class="input-group-append">
                                            <button class="btn btn-main" type="button" id="button-image"><i
                                                    class="fi fi-rr-folder"></i></button>
                                            <button class="btn btn-danger" type="button" id="button-image-clear"
                                                title="@lang('global.button.clear')">
                                                <i class="fi fi-rs-trash-xmark"></i>
                                            </button>
                                        </span>
                                    </div>
                                    @include('components.field-error', ['field' => 'files.file'])
                                </div>
                            </div>

                            {{-- thumbnail --}}
                            <div class="form-group row">
                                <label class="col-form-label col-sm-2 text-sm-right">
                                    @lang('page.media.data.field_name.files.thumbnail')
                                </label>
                                <div class="col-sm-10">
                                    <div class="input-group">
                                        <input type="text" class="form-control text-bolder" id="image2"
                                            aria-label="Image2" aria-describedby="button-image2" name="files[thumbnail]"
                                            placeholder="@lang('global.label.browse')"
                                            value="{{ !isset($data['media']) ? old('files.thumbnail') : old('files.thumbnail', $data['media']['files']['thumbnail']) }}"
                                            readonly>
                                        <span class="input-group-append">
                                            <button class="btn btn-main" type="button" id="button-image2"><i
                                                    class="fi fi-rr-folder"></i></button>
                                            <button class="btn btn-danger" type="button" id="button-image-clear2"
                                                title="@lang('global.button.clear')">
                                                <i class="fi fi-rs-trash-xmark"></i>
                                            </button>
                                        </span>
                                    </div>
                                    @include('components.field-error', ['field' => 'files.thumbnail'])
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
                                        <input class="custom-control-input" id="multiple_lang" type="checkbox"
                                            name="multiple_lang" value="1"
                                            {{ isset($data['media']) ? ($data['media']['multiple_lang'] ? 'checked' : '') : '' }}>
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

                                    {{-- title --}}
                                    <div class="form-group row">
                                        <label class="col-form-label col-sm-2 text-sm-right">
                                            @lang('global.form.input_caption.title')
                                            <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                                        </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control text-bolder"
                                                name="title_{{ $key }}"
                                                value="{{ !isset($data['media'])
                                                    ? old('title_' . $key)
                                                    : old('title_' . $key, $data['media']->fieldLang($key, true) ? $data['media']->fieldLang($key, true)['title'] : '') }}"
                                                placeholder="@lang('global.form.input_description.title')">
                                            @include('components.field-error', [
                                                'field' => 'title_' . $key,
                                            ])

                                            @include('components.field-error', ['field' => 'title'])
                                        </div>
                                    </div>
                                    {{-- description --}}
                                    <div class="form-group row">
                                        <label class="col-form-label col-sm-2 text-sm-right">
                                            @lang('global.form.input_caption.description')
                                        </label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control tiny-mce" name="description_{{ $key }}" placeholder="@lang('global.form.input_description.description')">{{ !isset($data['media']) ? old('description_' . $key) : old('description_' . $key, $data['media']->fieldLang($key, true) ? $data['media']->fieldLang($key, true)['description'] : '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            {{-- url --}}
                            <div class="form-group row">
                                <label class="col-form-label col-sm-2 text-sm-right">
                                    @lang('global.form.input_caption.url')
                                </label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control text-bolder" name="url"
                                        value="{{ !isset($data['media']) ? old('url', '') : old('url', $data['media']['url']) }}"
                                        placeholder="@lang('global.form.input_description.url')">
                                    @include('components.field-error', ['field' => 'url'])
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-light m-0 mb-2">
                    <div class="card-footer justify-content-center">
                        <div class="box-btn">
                            <button class="btn btn-main w-icon" type="submit" name="action" value="back"
                                title="{{ isset($data['media']) ? __('global.button.save_change') : __('global.button.save') }}">
                                <i class="fi fi-rr-disk"></i>
                                <span>{{ isset($data['media']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                            </button>
                            <button class="btn btn-success w-icon" type="submit" name="action" value="exit"
                                title="{{ isset($data['media']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                                <i class="fi fi-rr-disk"></i>
                                <span>{{ isset($data['media']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
                            </button>
                            <button type="reset" class="btn btn-default w-icon"
                                title="{{ __('global.button.reset') }}">
                                <i class="fi fi-rr-refresh"></i>
                                <span>{{ __('global.button.reset') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('global.label.setting')
                        </h5>
                    </div>
                    <hr class="border-light m-0">

                    <div class="card-body">
                        {{-- publish --}}
                        <div class="form-group row">
                            <div class="col-md-2 text-md-right">
                                <label class="col-form-label text-sm-right">
                                    @lang('global.label.publish.1')
                                </label>
                            </div>
                            <div class="col-md-10">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="publish" type="checkbox" name="publish"
                                        value="1"
                                        {{ !isset($data['media']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['media']['publish']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="publish">@lang('global.label.optional.1')</label>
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
                                        <input class="custom-control-input" id="locked" type="checkbox" name="locked"
                                            value="1"
                                            {{ !isset($data['media']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['media']['locked']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                                    </div>
                                    <small class="form-text">@lang('global.form.input_description.locked')</small>
                                </div>
                            </div>
                        @else
                            <input type="hidden" name="locked"
                                value="{{ !isset($data['media']) ? 0 : $data['media']['locked'] }}">
                        @endrole
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    {{-- <script src="{{ config('cmsConfig.website.package.tinymce_cdn') }}" referrerpolicy="origin"></script> --}}
    <script src="{{ asset('assets/template/vendor/libs/wysiwyg/tinymce.min.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>
    <script>
        // tab lang
        @if (isset($data['media']) && $data['media']['multiple_lang'])
            $(".tab_lang").show();
        @else
            $(".tab_lang").hide();
        @endif

        $("#multiple_lang").change(function() {
            if (this.checked) {
                $(".tab_lang").show();
            } else {
                $(".tab_lang").hide();
            }
        });

        // is youtube 
        @if (isset($data['media']) && $data['media']['is_youtube'])
            $('#youtube_id').show();
            $('#files').hide();
        @else
            $('#youtube_id').hide();
            $('#files').show();
        @endif

        $('#is_youtube').change(function() {
            if (this.checked) {
                $('#youtube_id').show();
                $('#files').hide();
            } else {
                $('#youtube_id').hide();
                $('#files').show();
            }
        });

        // filemanager btn
        $('#button-image-clear').click(function() {
            $('#image1').val('');
        });
        $('#button-image-clear2').click(function() {
            $('#image2').val('');
        });

        @if (!auth()->user()->hasRole('webdev|super'))
            $('.hide-form').hide();
        @endif
    </script>

    @include('includes.fm-button')
    @include('includes.tinymce-fm')
    @include('components.toastr')
@endsection
