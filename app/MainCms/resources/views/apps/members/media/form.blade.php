@extends('layouts.apps.layout')

@section('content')
    <form
        action="{{ !isset($data['media'])
            ? route('member.media.store', ['memberId' => $data['member']['id']])
            : route('member.media.update', ['memberId' => $data['member']['id'], 'id' => $data['media']['id']]) }}"
        method="POST" enctype="multipart/form-data">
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
                                'attribute' => __('member.media.name'),
                            ])
                        </h5>
                        <p>@lang('member.name') : <b class="text-main">{!! Str::limit($data['member']->fieldLang()['company_name'], 20) !!}</b></p>
                    </div>
                    <hr class="border-light m-0">

                    <div class="card-body">
                        <input type="hidden" name="category"
                            value="{{ !isset($data['media']) ? $data['category'] : $data['media']['category'] }}">
                        {{-- category --}}
                        {{-- <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.media.data.field_name.category')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-10">
                                <select name="category" class="form-control select2">
                                    <option value="" selected>-- @lang('global.label.select') --</option>
                                    @foreach (config('cmsConfig.module.member.media_category') as $key => $item)
                                        <option value="{{ $key }}"
                                            {{ !isset($data['media']) ? (old('category') == $key ? 'selected' : '') : (old('category', $data['media']['category']) == $key ? 'selected' : '') }}>
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}

                        {{-- files --}}
                        <div id="files">
                            {{-- file --}}
                            <div class="form-group row">
                                <label class="col-form-label col-sm-2 text-sm-right">
                                    @lang('member.media.data.field_name.files.file')
                                    {{-- <i class="text-danger" title="@lang('global.form.label.required')">*</i> --}}
                                </label>
                                <div class="col-sm-10">
                                    @if (isset($data['media']['files']))
                                        <input type="hidden" name="old_file" value="{{ $data['media']['files']['file'] }}">
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="customImage" lang="en"
                                            name="files[file]">
                                        <label class="custom-file-label btn-main" for="customImage">
                                            @if (isset($data['media']['files']))
                                                {{ $data['media']['files']['file'] }}
                                            @else
                                                @lang('global.label.browse')
                                            @endif
                                        </label>
                                        <small class="form-text">
                                            Size Recommendation:
                                            <strong>{{ request('category') == 1 ? '64 x 64px' : '720 x 540px' }}</strong>
                                            Max Size : <strong id="size-file"></strong>
                                            Mimes :
                                            <strong>{{ config('cmsConfig.system.file.member.media.mimes') }}</strong>
                                        </small>
                                    </div>
                                    @include('components.field-error', ['field' => 'files.file'])
                                </div>
                            </div>

                            {{-- thumbnail --}}
                            {{-- <div class="form-group row">
                                <label class="col-form-label col-sm-2 text-sm-right">
                                    @lang('member.media.data.field_name.files.thumbnail')
                                </label>
                                <div class="col-sm-10">
                                    @if (isset($data['media']['files']))
                                        <input type="hidden" name="old_thumbnail"
                                            value="{{ $data['media']['files']['thumbnail'] }}">
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="customImage" lang="en"
                                            name="files[thumbnail]">
                                        <label class="custom-file-label btn-main" for="customImage">
                                            @lang('global.label.browse')
                                        </label>
                                    </div>
                                    @include('components.field-error', ['field' => 'files.thumbnail'])
                                </div>
                            </div> --}}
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
                                        </div>
                                    </div>
                                    {{-- category --}}
                                    <div class="form-group row">
                                        <label class="col-form-label col-sm-2 text-sm-right">
                                            @lang('member.media.data.field_name.category')
                                        </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control text-bolder"
                                                name="category_{{ $key }}"
                                                value="{{ !isset($data['media'])
                                                    ? old('category_' . $key)
                                                    : old(
                                                        'category_' . $key,
                                                        $data['media']->fieldLang($key, true) ? $data['media']->fieldLang($key, true)['category'] : '',
                                                    ) }}"
                                                placeholder=" @lang('member.media.data.field_name.category')">
                                        </div>
                                    </div>
                                    @if (request('category') != null && request('category') == 2)
                                        {{-- client --}}
                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-2 text-sm-right">
                                                @lang('member.media.data.field_name.client')
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control text-bolder"
                                                    name="client_{{ $key }}"
                                                    value="{{ !isset($data['media'])
                                                        ? old('client_' . $key)
                                                        : old(
                                                            'client_' . $key,
                                                            $data['media']->fieldLang($key, true) ? $data['media']->fieldLang($key, true)['client'] : '',
                                                        ) }}"
                                                    placeholder="@lang('member.media.data.field_name.client')">
                                            </div>
                                        </div>
                                        {{-- project schedule --}}
                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-2 text-sm-right">
                                                @lang('member.media.data.field_name.project_schedule')
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control text-bolder"
                                                    name="project_schedule_{{ $key }}"
                                                    value="{{ !isset($data['media'])
                                                        ? old('project_schedule_' . $key)
                                                        : old(
                                                            'project_schedule_' . $key,
                                                            $data['media']->fieldLang($key, true) ? $data['media']->fieldLang($key, true)['project_schedule'] : '',
                                                        ) }}"
                                                    placeholder="@lang('member.media.data.field_name.project_schedule')">
                                            </div>
                                        </div>
                                    @endif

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
        // file browse
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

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

        // size file upload
        $('#size-file').html(formatBytes('{{ config('cmsConfig.system.file.member.media.size') }}'));

        // file browse
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        @if (!auth()->user()->hasRole('webdev|super'))
            $('.hide-form').hide();
        @endif
    </script>

    @include('includes.fm-button')
    @include('includes.tinymce-fm')
    @include('components.toastr')
@endsection
