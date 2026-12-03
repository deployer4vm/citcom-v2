<div class="card overflow-hidden {{ !auth()->user()->hasRole('webdev|super') ? 'template' : '' }} {{ !auth()->user()->can('content_post') ? 'hide-form' : '' }}">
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
                @can('content_post')
                <a class="list-group-item list-group-item-action {{ !auth()->user()->hasRole('webdev|super') ? 'active' : '' }}" data-toggle="list" href="#config-post" title="@lang('content.post.data.name')">
                    @lang('content.post.data.name')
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
                                <label class="form-label">@lang('content.category.data.field_name.config.show_description')</label>
                                <div class="custom-control custom-checkbox">
                                @php
                                    $showDescription = (old('config.show_description') ? 'checked' : 
                                        ($data['section']['config']['category_show_description'] ? 'checked' : ''));
                                @endphp
                                <input class="custom-control-input" id="show_description" type="checkbox" name="config[show_description]" value="1" 
                                    {{ !isset($data['category']) ? $showDescription : (old('config.show_description', $data['category']['config']['show_description']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.category.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $showCover = (old('config.show_cover') ? 'checked' : 
                                            ($data['section']['config']['category_show_cover'] ? 'checked' : ''));
                                    @endphp
                                    <input class="custom-control-input" id="show_cover" type="checkbox" name="config[show_cover]" value="1" 
                                        {{ !isset($data['category']) ? $showCover : (old('config.show_cover', $data['category']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.category.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $showBanner = (old('config.show_banner') ? 'checked' : 
                                            ($data['section']['config']['category_show_banner'] ? 'checked' : ''));
                                    @endphp
                                    <input class="custom-control-input" id="show_banner" type="checkbox" name="config[show_banner]" value="1" 
                                        {{ !isset($data['category']) ? $showBanner : (old('config.show_banner', $data['category']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.category.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $showCustomField = (old('config.show_custom_field') ? 'checked' : 
                                            ($data['section']['config']['category_show_custom_field'] ? 'checked' : ''));
                                    @endphp
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['category']) ? $showCustomField : (old('config.show_custom_field', $data['category']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- post --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? 'show active' : '' }}" id="config-post">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.category.data.field_name.config.post_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_paginate" type="checkbox" name="config[post_paginate]" value="1" 
                                        {{ !isset($data['category']) ? (old('config.post_paginate') ? 'checked' : 'checked') : (old('config.post_paginate', $data['category']['config']['post_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-8">
                                <label class="form-label">@lang('content.category.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[post_limit]"
                                    value="{{ !isset($data['category']) ? old('config.post_limit', 6) : old('config.post_limit', $data['category']['config']['post_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('content.category.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[post_order_by]">
                                        @foreach (config('cmsConfig.module.content.ordering.post') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['category']) ? (old('config.post_order_by', 'publish_time') == ''.$key.'' ? 'selected' : '') : (old('config.post_order_by', $data['category']['config']['post_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[post_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['category']) ? (old('config.post_order_type', 'DESC') == ''.$key.'' ? 'selected' : '') : (old('config.post_order_type', $data['category']['config']['post_order_type']) == ''.$key.'' ? 'selected' : '') }}>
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