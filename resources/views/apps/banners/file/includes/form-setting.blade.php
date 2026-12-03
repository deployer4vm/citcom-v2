<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.setting')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- url --}}
        @php
            $showUrl = !$data['banner']['config']['file_show_url'] ||
                isset($data['file']) && !$data['file']['config']['show_url'];
        @endphp
        <div class="form-group {{ $showUrl ? 'hide-form' : '' }}">
            <label class="form-label">@lang('banner.file.data.field_name.url')</label>
            <input type="text" class="form-control" name="url" 
                value="{{ !isset($data['file']) ? old('url') : old('url', $data['file']['url']) }}" 
                placeholder="@lang('banner.file.form.input_description.url')">
        </div>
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
                        {{ !isset($data['file']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['file']['publish']) ? 'checked' : '') }}>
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
                        {{ !isset($data['file']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['file']['public']) ? 'checked' : '') }}>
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
                        {{ !isset($data['file']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['file']['locked']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.locked')</small>
            </div>
        </div>
        @else
        <input type="hidden" name="locked" value="{{ !isset($data['file']) ? 0 : $data['file']['locked'] }}">
        @endrole

        <div class="hide-form">
            <hr class="border-light">
            {{-- title --}}
            <div class="form-group row">
                <div class="col-md-6 text-md-left">
                    <label class="col-form-label text-sm-left">
                        @lang('banner.file.data.field_name.config.show_title')
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                        @php
                            $showTitle = (old('config.show_title') ? 'checked' : 
                                ($data['banner']['config']['file_show_title'] ? 'checked' : ''));
                        @endphp
                        <input class="custom-control-input" id="show_title" type="checkbox" name="config[show_title]" value="1" 
                            {{ !isset($data['file']) ? $showTitle : (old('config.show_title', $data['file']['config']['show_title']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="show_title">@lang('global.label.optional.1')</label>
                    </div>
                </div>
            </div>
            {{-- description --}}
            <div class="form-group row">
                <div class="col-md-6 text-md-left">
                    <label class="col-form-label text-sm-left">
                        @lang('banner.file.data.field_name.config.show_description')
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                        @php
                            $showDescription = (old('config.show_description') ? 'checked' : 
                                ($data['banner']['config']['file_show_description'] ? 'checked' : ''));
                        @endphp
                        <input class="custom-control-input" id="show_description" type="checkbox" name="config[show_description]" value="1" 
                            {{ !isset($data['file']) ? $showDescription : (old('config.show_description', $data['file']['config']['show_description']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                    </div>
                </div>
            </div>
            {{-- url --}}
            <div class="form-group row">
                <div class="col-md-6 text-md-left">
                    <label class="col-form-label text-sm-left">
                        @lang('banner.file.data.field_name.config.show_url')
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                        @php
                            $showUrl = (old('config.show_url') ? 'checked' : 
                                ($data['banner']['config']['file_show_url'] ? 'checked' : ''));
                        @endphp
                        <input class="custom-control-input" id="show_url" type="checkbox" name="config[show_url]" value="1" 
                            {{ !isset($data['file']) ? $showUrl : (old('config.show_url', $data['file']['config']['show_url']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="show_url">@lang('global.label.optional.1')</label>
                    </div>
                </div>
            </div>
            {{-- custom field --}}
            <div class="form-group row">
                <div class="col-md-6 text-md-left">
                    <label class="col-form-label text-sm-left">
                        @lang('banner.file.data.field_name.config.show_custom_field')
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                        @php
                            $showCustomField = (old('config.show_custom_field') ? 'checked' : 
                                ($data['banner']['config']['file_show_custom_field'] ? 'checked' : ''));
                        @endphp
                        <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                            {{ !isset($data['file']) ? $showCustomField : (old('config.show_custom_field', $data['file']['config']['show_custom_field']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>