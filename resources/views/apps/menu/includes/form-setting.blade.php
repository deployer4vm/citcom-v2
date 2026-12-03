<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.setting')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- target blank --}}
        <div class="form-group row">
            <div class="col-md-4 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('menu.data.field_name.config.target_blank')
                </label>
            </div>
            <div class="col-md-8">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="target_blank" type="checkbox" name="config[target_blank]" value="1" 
                        {{ !isset($data['menu']) ? (old('config.target_blank') ? 'checked' : '') : (old('config.target_blank', $data['menu']['config']['target_blank']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="target_blank">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        {{-- publish --}}
        <div class="form-group row">
            <div class="col-md-4 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.label.publish.1')
                </label>
            </div>
            <div class="col-md-8">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="publish" type="checkbox" name="publish" value="1"
                        {{ !isset($data['menu']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['menu']['publish']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="publish">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        @if (config('cmsConfig.module.user.auth.login'))
        {{-- public --}}
        <div class="form-group row">
            <div class="col-md-4 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.label.public')
                </label>
            </div>
            <div class="col-md-8">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="public" type="checkbox" name="public" value="1"
                        {{ !isset($data['menu']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['menu']['public']) ? 'checked' : '') }}>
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
            <div class="col-md-4 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.form.input_caption.locked')
                </label>
            </div>
            <div class="col-md-8">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="locked" type="checkbox" name="locked" value="1"
                        {{ !isset($data['menu']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['menu']['locked']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.locked')</small>
            </div>
        </div>
        @else
        <input type="hidden" name="locked" value="{{ !isset($data['menu']) ? 0 : $data['menu']['locked'] }}">
        @endrole
        {{-- edit menu --}}
        <div class="form-group row hide-form">
            <div class="col-md-4 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('menu.data.field_name.config.edit_public_menu')
                </label>
            </div>
            <div class="col-md-8">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="edit_public_menu" type="checkbox" name="config[edit_public_menu]" value="1" 
                        {{ !isset($data['menu']) ? (old('config.edit_public_menu') ? 'checked' : '') : (old('config.edit_public_menu', $data['menu']['config']['edit_public_menu']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="edit_public_menu">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        {{-- create child --}}
        <div class="form-group row hide-form">
            <div class="col-md-4 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('menu.data.field_name.config.create_child')
                </label>
            </div>
            <div class="col-md-8">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="create_child" type="checkbox" name="config[create_child]" value="1" 
                        {{ !isset($data['menu']) ? (old('config.create_child') ? 'checked' : '') :  (old('config.create_child', $data['menu']['config']['create_child']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="create_child">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        {{-- icon --}}
        <div class="form-group {{ !$data['category']['config']['show_icon'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('menu.data.field_name.config.icon')</label>
            <input type="text" class="form-control text-bolder" name="config[icon]" 
                value="{{ !isset($data['menu']) ? old('config.icon') : old('config.icon', $data['menu']['config.icon']) }}" 
                placeholder="@lang('menu.form.input_description.config.icon')">
        </div>
        {{-- image --}}
        <div class="form-group {{ !$data['category']['config']['show_image'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('menu.data.field_name.config.image')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image1" aria-label="Image" aria-describedby="button-image" 
                    name="config[image][file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['menu']) ? old('config.image.file') : old('config.image.file', $data['menu']['config']['image']['filepath']) }}"
                    readonly>
                <span class="input-group-append">
                    <button class="btn btn-main" type="button" id="button-image"><i class="fi fi-rr-folder"></i></button>
                    <button class="btn btn-danger" type="button" id="button-image-clear" title="@lang('global.button.clear')">
                        <i class="fi fi-rs-trash-xmark"></i>
                    </button>
                </span>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="config[image][title]" placeholder="@lang('global.form.input_caption.title')"
                value="{{ !isset($data['menu']) ? old('config.image.title') : old('config.image.title', $data['menu']['config']['image']['title']) }}">
                <input type="text" class="form-control text-bolder" name="config[image][alt]" placeholder="@lang('global.form.input_caption.alt')"
                value="{{ !isset($data['menu']) ? old('config.image.alt') : old('config.image.alt', $data['menu']['config']['image']['alt']) }}">
            </div>
        </div>
    </div>
</div>