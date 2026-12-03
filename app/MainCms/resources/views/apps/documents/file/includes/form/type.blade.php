<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('document.file.name'),
            ])
        </h5>
        <p>@lang('document.name') : <b class="text-main">{!! Str::limit($data['document']->fieldLang()['name'], 20) !!}</b></p>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="form-label" for="type">
                    @lang('document.file.column_name.type')
                </label>
            </div>
            <div class="col-md-10">
                <select id="file-type" class="form-control text-bolder mx-1" name="type" data-style="btn-default">
                    <option value=" " selected disabled>@lang('global.label.select')</option>
                    @foreach (config('cmsConfig.module.document.file.type') as $key => $value)
                        <option value="{{ $key }}"
                            {{ !isset($data['document_file']) ? (old('type', 'ASC') == '' . $key . '' ? 'selected' : '') : (old('type', $data['document_file']['type']) == '' . $key . '' ? 'selected' : '') }}>
                            {{ $value }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        @if (!isset($data['document_file']) || (isset($data['document_file']) && $data['document_file']['type'] == '0'))
            <div class="form-group row" id="file-upload">
                <div class="col-md-2 text-md-right">
                    <label class="col-form-label text-sm-right">@lang('document.file.type.file')</label>
                </div>
                <div class="col-md-10">
                    @if (isset($data['document_file']))
                        <input type="hidden" name="old_file" value="{{ $data['document_file']['file'] }}">
                    @endif
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="customFileImage" lang="en"
                            name="file_document">
                        <label class="custom-file-label btn-main" for="customFileImage">
                            @lang('global.label.browse')
                        </label>
                    </div>
                    @include('components.field-error', ['field' => 'file_document'])
                    <small class="form-text">
                        Allowed : <strong>{{ Str::upper(config('cmsConfig.system.file.document.mimes')) }}</strong>.
                        Max Size : <strong id="size-file"></strong>
                    </small>
                </div>
            </div>
        @endif
        @if (!isset($data['document_file']) || (isset($data['document_file']) && $data['document_file']['type'] == '1'))
            <div class="form-group row" id="file-fileman">
                <label class="col-form-label col-sm-2 text-sm-right">@lang('document.file.type.filemanager')</label>
                <div class="col-sm-10">
                    <div class="input-group">
                        <input type="text"
                            class="form-control text-bolder @error('filemanager') is-invalid @enderror" id="image1"
                            aria-label="Image" aria-describedby="button-image" name="filemanager"
                            value="{{ isset($data['document_file']) ? old('filemanager', $data['document_file']['file']) : '' }}"
                            placeholder="@lang('global.label.browse') file...">
                        <div class="input-group-append" title="browse file">
                            <button class="btn btn-main file-name w-icon" id="button-image" type="button"><i
                                    class="fi fi-rr-folder"></i>&nbsp; @lang('global.label.browse')</button>
                        </div>
                    </div>
                    @include('components.field-error', ['field' => 'filemanager'])
                </div>
            </div>
        @endif
        @if (!isset($data['document_file']) || (isset($data['document_file']) && $data['document_file']['type'] == '2'))
            <div class="form-group row" id="file-url">
                <label class="col-form-label col-sm-2 text-sm-right">@lang('document.file.type.url')</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control text-bolder @error('file_url') is-invalid @enderror"
                        name="file_url" placeholder=""
                        value="{{ isset($data['document_file']) ? old('file_url', $data['document_file']['file']) : '' }}">
                    @include('components.field-error', ['field' => 'file_url'])
                </div>
            </div>
        @endif
    </div>

    <hr class="border-light m-0 mb-2">
    <div class="card-footer justify-content-center">
        <div class="box-btn">
            <button class="btn btn-main w-icon" type="submit" name="action" value="back"
                title="{{ isset($data['document_file']) ? __('global.button.save_change') : __('global.button.save') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['document_file']) ? __('global.button.save_change') : __('global.button.save') }}</span>
            </button>
            <button class="btn btn-success w-icon" type="submit" name="action" value="exit"
                title="{{ isset($data['document_file']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['document_file']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
            </button>
            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                <i class="fi fi-rr-refresh"></i>
                <span>{{ __('global.button.reset') }}</span>
            </button>
        </div>
    </div>
</div>
@if (!isset($data['document_file']))
    <script>
        //type
        $('#file-upload').hide();
        $('#file-fileman').hide();
        $('#file-url').hide();

        $('#file-type').on('change', function() {

            if (this.value == '0') {
                $('#file-upload').show();
                $('#file-fileman').hide();
                $('#file-url').hide();
            }

            if (this.value == '1') {
                $('#file-upload').hide();
                $('#file-fileman').show();
                $('#file-url').hide();
            }

            if (this.value == '2') {
                $('#file-upload').hide();
                $('#file-fileman').hide();
                $('#file-url').show();
            }
        });
    </script>
@endif

@section('jsbody')
    <script src="{{ asset('assets/template/helper.js') }}"></script>
    <script>
        // size file upload
        $('#size-file').html(formatBytes('{{ config('cmsConfig.system.file.document.size') }}'));
        // FILE BROWSE
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
    </script>
    @include('includes.fm-button')
@endsection
