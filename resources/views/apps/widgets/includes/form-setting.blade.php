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
                        {{ !isset($data['widget']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['widget']['publish']) ? 'checked' : '') }}>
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
                        {{ !isset($data['widget']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['widget']['public']) ? 'checked' : '') }}>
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
                        {{ !isset($data['widget']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['widget']['locked']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.locked')</small>
            </div>
        </div>
        @else
        <input type="hidden" name="locked" value="{{ !isset($data['widget']) ? 0 : $data['widget']['locked'] }}">
        @endrole

        <div class="hide-form">
            <hr class="border-light">
            {{-- image --}}
            <div class="form-group row">
                <div class="col-md-6 text-md-left">
                    <label class="col-form-label text-sm-left">
                        @lang('widget.data.field_name.config.show_image')
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" id="show_image" type="checkbox" name="config[show_image]" value="1" 
                            {{ !isset($data['widget']) ? (old('config.show_image') ? 'checked' : '') : (old('config.show_image', $data['widget']['config']['show_image']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="show_image">@lang('global.label.optional.1')</label>
                    </div>
                </div>
            </div>
             {{-- url --}}
             <div class="form-group row">
                <div class="col-md-6 text-md-left">
                    <label class="col-form-label text-sm-left">
                        @lang('widget.data.field_name.config.show_url')
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" id="show_url" type="checkbox" name="config[show_url]" value="1" 
                            {{ !isset($data['widget']) ? (old('config.show_url') ? 'checked' : '') : (old('config.show_url', $data['widget']['config']['show_url']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="show_url">@lang('global.label.optional.1')</label>
                    </div>
                </div>
            </div>
            {{-- custom field --}}
            <div class="form-group row">
                <div class="col-md-6 text-md-left">
                    <label class="col-form-label text-sm-left">
                        @lang('widget.data.field_name.config.show_custom_field')
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                            {{ !isset($data['widget']) ? (old('config.show_custom_field') ? 'checked' : '') : (old('config.show_custom_field', $data['widget']['config']['show_custom_field']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>