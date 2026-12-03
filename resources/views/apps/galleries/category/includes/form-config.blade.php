<div class="card overflow-hidden {{ !auth()->user()->hasRole('webdev|super') ? 'template' : '' }} {{ !auth()->user()->can('gallery_album') && !auth()->user()->can('gallery_file') ? 'hide-form' : '' }}">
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
                @can('gallery_album')
                <a class="list-group-item list-group-item-action {{ !auth()->user()->hasRole('webdev|super') ? 'active' : '' }}" data-toggle="list" href="#config-album" title="@lang('gallery.album.data.name')">
                    @lang('gallery.album.data.name')
                </a>
                @endcan
                @can('gallery_file')
                <a class="list-group-item list-group-item-action {{ !auth()->user()->hasRole('webdev|super') && !auth()->user()->can('gallery_album') ? 'active' : '' }}" data-toggle="list" href="#config-file" title="@lang('gallery.file.data.name')">
                    @lang('gallery.file.data.name')
                </a>
                @endcan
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
                                <label class="form-label">@lang('content.section.data.field_name.config.show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_description" type="checkbox" name="config[show_description]" value="1" 
                                        {{ !isset($data['category']) ? (old('config.show_description') ? 'checked' : 'checked') : (old('config.show_description', $data['category']['config']['show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_cover" type="checkbox" name="config[show_cover]" value="1" 
                                        {{ !isset($data['category']) ? (old('config.show_cover') ? 'checked' : '') : (old('config.show_cover', $data['category']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_banner" type="checkbox" name="config[show_banner]" value="1" 
                                        {{ !isset($data['category']) ? (old('config.show_banner') ? 'checked' : '') : (old('config.show_banner', $data['category']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['category']) ? (old('config.show_custom_field') ? 'checked' : '') : (old('config.show_custom_field', $data['category']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
                {{-- album --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? (!auth()->user()->can('gallery_album') ? 'hide-form' : 'show active') : '' }}" id="config-album">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.category.data.field_name.config.album_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="album_paginate" type="checkbox" name="config[album_paginate]" value="1" 
                                        {{ !isset($data['category']) ? (old('config.album_paginate') ? 'checked' : 'checked') : (old('config.album_paginate', $data['category']['config']['album_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="album_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.category.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[album_limit]"
                                    value="{{ !isset($data['category']) ? old('config.album_limit', 6) : old('config.album_limit', $data['category']['config']['album_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('gallery.category.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[album_order_by]">
                                        @foreach (config('cmsConfig.module.gallery.ordering.album') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['category']) ? (old('config.album_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.album_order_by', $data['category']['config']['album_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[album_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['category']) ? (old('config.album_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.album_order_type', $data['category']['config']['album_order_type']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- file --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') && !auth()->user()->can('gallery_album') ? (auth()->user()->can('gallery_file') ? 'show active' : 'hide-form') : '' }}" id="config-file">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.category.data.field_name.config.file_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="file_paginate" type="checkbox" name="config[file_paginate]" value="1" 
                                        {{ !isset($data['category']) ? (old('config.file_paginate') ? 'checked' : 'checked') : (old('config.file_paginate', $data['category']['config']['file_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="file_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('gallery.category.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[file_limit]"
                                    value="{{ !isset($data['category']) ? old('config.file_limit', 6) : old('config.file_limit', $data['category']['config']['file_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('gallery.category.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[file_order_by]">
                                        @foreach (config('cmsConfig.module.gallery.ordering.file') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['category']) ? (old('config.file_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.file_order_by', $data['category']['config']['file_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[file_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['category']) ? (old('config.file_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.file_order_type', $data['category']['config']['file_order_type']) == ''.$key.'' ? 'selected' : '') }}>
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