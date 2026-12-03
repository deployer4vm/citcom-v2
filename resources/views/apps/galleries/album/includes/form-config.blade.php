<div class="card overflow-hidden {{ !auth()->user()->hasRole('webdev|super') ? 'template' : '' }} {{ !auth()->user()->can('gallery_file') ? 'hide-form' : '' }}">
    <h5 class="card-header my-2">
        @lang('global.label.config')
    </h5>
    <hr class="border-light m-0">

    <div class="row no-gutters row-bordered row-border-light">
        <div class="col-md-3 pt-0">
            <div class="list-group list-group-flush account-settings-links">
                @role('webdev|super')
                <a class="list-group-item list-group-item-action active" data-toggle="list" href="#config-default" title="Default">
                    Default
                </a>
                @endrole
                <a class="list-group-item list-group-item-action" data-toggle="list" href="#config-file" title="@lang('gallery.file.data.name')">
                    @lang('gallery.file.data.name')
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                {{-- default --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'show active' }}" id="config-default">
                   <div class="card-body">
                        <div class="form-row">
                            {{-- description --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_description" type="checkbox" name="config[show_description]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.show_description') ? 'checked' : 'checked') : (old('config.show_description', $data['album']['config']['show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_cover" type="checkbox" name="config[show_cover]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.show_cover') ? 'checked' : '') : (old('config.show_cover', $data['album']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_banner" type="checkbox" name="config[show_banner]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.show_banner') ? 'checked' : '') : (old('config.show_banner', $data['album']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.show_custom_field') ? 'checked' : '') : (old('config.show_custom_field', $data['album']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
                {{-- file --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? (!auth()->user()->can('gallery_file') ? 'hide-form' : 'show active') : '' }}" id="config-file">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- type image --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.type_image')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="type_image" type="checkbox" name="config[type_image]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.type_image') ? 'checked' : 'checked') : (old('config.type_image', $data['album']['config']['type_image']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="type_image">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- type video --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.type_video')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="type_video" type="checkbox" name="config[type_video]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.type_video') ? 'checked' : '') : (old('config.type_video', $data['album']['config']['type_video']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="type_video">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- title --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.file_show_title')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_show_title" type="checkbox" name="config[file_show_title]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.file_show_title') ? 'checked' : '') : (old('config.file_show_title', $data['album']['config']['file_show_title']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_show_title">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- description --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.file_show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_show_description" type="checkbox" name="config[file_show_description]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.file_show_description') ? 'checked' : '') : (old('config.file_show_description', $data['album']['config']['file_show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.file_show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_show_custom_field" type="checkbox" name="config[file_show_custom_field]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.file_show_custom_field') ? 'checked' : '') : (old('config.file_show_custom_field', $data['album']['config']['file_show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- full action --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.file_full_action')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_full_action" type="checkbox" name="config[file_full_action]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.file_full_action') ? 'checked' : 'checked') : (old('config.file_full_action', $data['album']['config']['file_full_action']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_full_action">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.file_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_paginate" type="checkbox" name="config[file_paginate]" value="1" 
                                        {{ !isset($data['album']) ? (old('config.file_paginate') ? 'checked' : 'checked') : (old('config.file_paginate', $data['album']['config']['file_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[file_limit]"
                                    value="{{ !isset($data['album']) ? old('config.file_limit', 6) : old('config.file_limit', $data['album']['config']['file_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('gallery.album.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[file_order_by]">
                                        @foreach (config('cmsConfig.module.gallery.ordering.file') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['album']) ? (old('config.file_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.file_order_by', $data['album']['config']['file_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[file_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['album']) ? (old('config.file_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.file_order_type', $data['album']['config']['file_order_type']) == ''.$key.'' ? 'selected' : '') }}>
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