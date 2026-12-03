<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.setting')
    </h5>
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
                        {{ !isset($data['inquiry']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['inquiry']['publish']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="publish">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        @if (config('cmsConfig.module.user.auth.login'))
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
                        {{ !isset($data['inquiry']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['inquiry']['public']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="public">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        @else
        <input type="hidden" name="public" value="1">
        @endif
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
                        {{ !isset($data['inquiry']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['inquiry']['locked']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.locked')</small>
            </div>
        </div>
        @else
        <input type="hidden" name="locked" value="{{ !isset($data['inquiry']) ? 0 : $data['inquiry']['locked'] }}">
        @endrole
        {{-- detail --}}
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.form.input_caption.detail')
                </label>
            </div>
            <div class="col-md-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="detail" type="checkbox" name="detail" value="1"
                        {{ !isset($data['inquiry']) ? (old('detail') ? 'checked' : 'checked') : 
                            (old('detail', $data['inquiry']['detail']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="detail">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.detail')</small>
            </div>
        </div>
        {{-- cover --}}
        <div class="form-group {{ isset($data['inquiry']) && !$data['inquiry']['config']['show_cover'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.cover')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image1" aria-label="Image" aria-describedby="button-image" 
                    name="cover[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['inquiry']) ? old('cover.file') : old('cover.file', $data['inquiry']['cover']['filepath']) }}"
                    readonly>
                <span class="input-group-append">
                    <button class="btn btn-main" type="button" id="button-image"><i class="fi fi-rr-folder"></i></button>
                    <button class="btn btn-danger" type="button" id="button-image-clear" title="@lang('global.button.clear')">
                        <i class="fi fi-rs-trash-xmark"></i>
                    </button>
                </span>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="cover[title]" placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['inquiry']) ? old('cover.title') : old('cover.title', $data['inquiry']['cover']['title']) }}">
                <input type="text" class="form-control text-bolder" name="cover[alt]" placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['inquiry']) ? old('cover.alt') : old('cover.alt', $data['inquiry']['cover']['alt']) }}">
            </div>
        </div>
        {{-- banner --}}
        <div class="form-group {{ isset($data['inquiry']) && !$data['inquiry']['config']['show_banner'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.banner')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image2" aria-label="Image2" aria-describedby="button-image2" 
                    name="banner[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['inquiry']) ? old('banner.file') : old('banner.file', $data['inquiry']['banner']['filepath']) }}"
                    readonly>
                <span class="input-group-append">
                    <button class="btn btn-main" type="button" id="button-image2"><i class="fi fi-rr-folder"></i></button>
                    <button class="btn btn-danger" type="button" id="button-image-clear2" title="@lang('global.button.clear')">
                        <i class="fi fi-rs-trash-xmark"></i>
                    </button>
                </span>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="banner[title]" placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['inquiry']) ? old('banner.title') : old('banner.title', $data['inquiry']['banner']['title']) }}">
                <input type="text" class="form-control text-bolder" name="banner[alt]" placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['inquiry']) ? old('banner.alt') : old('banner.alt', $data['inquiry']['banner']['alt']) }}">
            </div>
        </div>
    </div>
</div>