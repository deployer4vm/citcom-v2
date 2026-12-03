{{-- image --}}
<div class="form-group row {{ isset($data['widget']) && !$data['widget']['config']['show_image'] ? 'hide-form' : '' }}">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.image')
    </label>
    <div class="col-sm-10">
        <div class="input-group">
            <input type="text" class="form-control  text-bolder" id="image1" aria-label="Image" aria-describedby="button-image" 
                name="content[image][file]" placeholder="@lang('global.label.browse')"
                value="{{ !isset($data['widget']) ? old('content.image.file') : old('content.image.file', $data['widget']['content']['image']['filepath']) }}"
                readonly>
            <span class="input-group-append">
                <button class="btn btn-main" type="button" id="button-image"><i class="fi fi-rr-folder"></i></button>
                <button class="btn btn-danger" type="button" id="button-image-clear" title="@lang('global.button.clear')">
                    <i class="fi fi-rs-trash-xmark"></i>
                </button>
            </span>
        </div>
        <div class="input-group mt-2">
            <input type="text" class="form-control text-bolder mr-2" name="content[image][title]" placeholder="@lang('global.form.input_caption.title')"
                value="{{ !isset($data['widget']) ? old('content.image.title') : old('contentimage.title', $data['widget']['content']['image']['title']) }}">
            <input type="text" class="form-control text-bolder" name="content[image][alt]" placeholder="@lang('global.form.input_caption.alt')"
                value="{{ !isset($data['widget']) ? old('content.image.alt') : old('content.image.alt', $data['widget']['content']['image']['alt']) }}">
        </div>
    </div>
</div>