<div class="card overflow-hidden {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' : '' }}">
    <h5 class="card-header my-2">
        @lang('global.label.config')
    </h5>
    <hr class="border-light m-0">

    <div class="row no-gutters row-bordered row-border-light">
        <div class="col-md-3 pt-0">
            <div class="list-group list-group-flush account-settings-links">
                <a class="list-group-item list-group-item-action active" data-toggle="list" href="#config-default" title="Default">
                    Default
                </a>
                <a class="list-group-item list-group-item-action" data-toggle="list" href="#config-file" title="@lang('banner.file.data.name')">
                    @lang('banner.file.data.name')
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                {{-- default --}}
                <div class="tab-pane fade show active" id="config-default">
                   <div class="card-body">
                        <div class="form-row">
                            {{-- description --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_description" type="checkbox" name="config[show_description]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.show_description') ? 'checked' : 'checked') : (old('config.show_description', $data['banner']['config']['show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.show_custom_field') ? 'checked' : '') : (old('config.show_custom_field', $data['banner']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- type text --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.type_text')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="type_text" type="checkbox" name="config[type_text]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.type_text') ? 'checked' : '') : (old('config.type_text', $data['banner']['config']['type_text']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="type_text">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- type image --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.type_image')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="type_image" type="checkbox" name="config[type_image]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.type_image') ? 'checked' : 'checked') : (old('config.type_image', $data['banner']['config']['type_image']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="type_image">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- type video --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.type_video')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="type_video" type="checkbox" name="config[type_video]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.type_video') ? 'checked' : '') : (old('config.type_video', $data['banner']['config']['type_video']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="type_video">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
                {{-- file --}}
                <div class="tab-pane fade" id="config-file">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- title --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.file_show_title')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_show_title" type="checkbox" name="config[file_show_title]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.file_show_title') ? 'checked' : 'checked') : (old('config.file_show_title', $data['banner']['config']['file_show_title']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_show_title">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- description --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.file_show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_show_description" type="checkbox" name="config[file_show_description]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.file_show_description') ? 'checked' : '') : (old('config.file_show_description', $data['banner']['config']['file_show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- url --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.file_show_url')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_show_url" type="checkbox" name="config[file_show_url]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.file_show_url') ? 'checked' : '') : (old('config.file_show_url', $data['banner']['config']['file_show_url']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_show_url">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.file_show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_show_custom_field" type="checkbox" name="config[file_show_custom_field]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.file_show_custom_field') ? 'checked' : '') : (old('config.file_show_custom_field', $data['banner']['config']['file_show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- full action --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('banner.data.field_name.config.file_full_action')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_full_action" type="checkbox" name="config[file_full_action]" value="1" 
                                        {{ !isset($data['banner']) ? (old('config.file_full_action') ? 'checked' : 'checked') : (old('config.file_full_action', $data['banner']['config']['file_full_action']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_full_action">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[file_limit]"
                                    value="{{ !isset($data['banner']) ? old('config.file_limit', 3) : old('config.file_limit', $data['banner']['config']['file_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('banner.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[file_order_by]">
                                        @foreach (config('cmsConfig.module.banner.ordering.file') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['banner']) ? (old('config.file_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.file_order_by', $data['banner']['config']['file_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[file_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['banner']) ? (old('config.file_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.file_order_type', $data['banner']['config']['file_order_type']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>