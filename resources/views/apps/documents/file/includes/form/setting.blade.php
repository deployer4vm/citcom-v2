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
                    <input class="custom-control-input" id="publish" type="checkbox" name="publish" value="1"
                        {{ !isset($data['document_file']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['document_file']['publish']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="publish">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        {{-- public --}}
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.label.public')
                </label>
            </div>
            <div class="col-md-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="public" type="checkbox" name="public" value="1"
                        {{ !isset($data['document_file']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['document_file']['public']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="public">@lang('global.label.optional.1')</label>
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
                        <input class="custom-control-input" id="locked" type="checkbox" name="locked" value="1"
                            {{ !isset($data['document_file']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['document_file']['locked']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                    </div>
                    <small class="form-text">@lang('global.form.input_description.locked')</small>
                </div>
            </div>
        @else
            <input type="hidden" name="locked"
                value="{{ !isset($data['document_file']) ? 0 : $data['document_file']['locked'] }}">
        @endrole
        {{-- cover --}}
        <div
            class="form-group {{ isset($data['document_file']) && !$data['document_file']['config']['show_cover'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.cover')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image2" aria-label="Image"
                    aria-describedby="button-image2" name="cover[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['document_file']) ? old('cover.file') : old('cover.file', $data['document_file']['cover']['filepath']) }}"
                    readonly>
                <span class="input-group-append">
                    <button class="btn btn-main" type="button" id="button-image2"><i
                            class="fi fi-rr-folder"></i></button>
                    <button class="btn btn-danger" type="button" id="button-image2-clear" title="@lang('global.button.clear')">
                        <i class="fi fi-rs-trash-xmark"></i>
                    </button>
                </span>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="cover[title]"
                    placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['document_file']) ? old('cover.title') : old('cover.title', $data['document_file']['cover']['title']) }}">
                <input type="text" class="form-control text-bolder" name="cover[alt]"
                    placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['document_file']) ? old('cover.alt') : old('cover.alt', $data['document_file']['cover']['alt']) }}">
            </div>
        </div>
    </div>
</div>
