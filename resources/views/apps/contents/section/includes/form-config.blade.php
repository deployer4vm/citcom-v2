<div class="card overflow-hidden {{ !auth()->user()->hasRole('webdev|super') ? 'template' : '' }} {{ !auth()->user()->can('content_category') && !auth()->user()->can('content_post') ? 'hide-form' : '' }}">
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
                @can('content_category')
                <a class="list-group-item list-group-item-action {{ !auth()->user()->hasRole('webdev|super') ? 'active' : '' }}" data-toggle="list" href="#config-category" title="@lang('content.category.data.name')">
                    @lang('content.category.data.name')
                </a>
                @endcan
                @can('content_post')
                <a class="list-group-item list-group-item-action {{ !auth()->user()->hasRole('webdev|super') && !auth()->user()->can('content_category') ? 'active' : '' }}" data-toggle="list" href="#config-post" title="@lang('content.post.data.name')">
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
                                <label class="form-label">@lang('content.section.data.field_name.config.show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_description" type="checkbox" name="config[show_description]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.show_description') ? 'checked' : 'checked') : (old('config.show_description', $data['section']['config']['show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_cover" type="checkbox" name="config[show_cover]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.show_cover') ? 'checked' : '') : (old('config.show_cover', $data['section']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_banner" type="checkbox" name="config[show_banner]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.show_banner') ? 'checked' : '') : (old('config.show_banner', $data['section']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.show_custom_field') ? 'checked' : '') : (old('config.show_custom_field', $data['section']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
                {{-- category --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? (!auth()->user()->can('content_category') ? 'hide-form' : 'show active') : '' }}" id="config-category">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- category --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.category')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category" type="checkbox" name="config[category]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category') ? 'checked' : 'checked') : (old('config.category', $data['section']['config']['category']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show description --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.category_show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category_show_description" type="checkbox" name="config[category_show_description]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category_show_description') ? 'checked' : 'checked') : (old('config.category_show_description', $data['section']['config']['category_show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category_show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show cover --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.category_show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category_show_cover" type="checkbox" name="config[category_show_cover]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category_show_cover') ? 'checked' : '') : (old('config.category_show_cover', $data['section']['config']['category_show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category_show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show banner --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.category_show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category_show_banner" type="checkbox" name="config[category_show_banner]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category_show_banner') ? 'checked' : '') : (old('config.category_show_banner', $data['section']['config']['category_show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category_show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show custom field --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.category_show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category_show_custom_field" type="checkbox" name="config[category_show_custom_field]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category_show_custom_field') ? 'checked' : '') : (old('config.category_show_custom_field', $data['section']['config']['category_show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category_show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- multiple --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.category_multiple')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category_multiple" type="checkbox" name="config[category_multiple]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category_multiple') ? 'checked' : '') : (old('config.category_multiple', $data['section']['config']['category_multiple']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category_multiple">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- detail --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.category_detail')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category_detail" type="checkbox" name="config[category_detail]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category_detail') ? 'checked' : '') : (old('config.category_detail', $data['section']['config']['category_detail']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category_detail">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.category_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="category_paginate" type="checkbox" name="config[category_paginate]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.category_paginate') ? 'checked' : 'checked') : (old('config.category_paginate', $data['section']['config']['category_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="category_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[category_limit]"
                                    value="{{ !isset($data['section']) ? old('config.category_limit', 6) : old('config.category_limit', $data['section']['config']['category_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('content.section.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[category_order_by]">
                                        @foreach (config('cmsConfig.module.content.ordering.category') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['section']) ? (old('config.category_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.category_order_by', $data['section']['config']['category_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[category_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['section']) ? (old('config.category_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.category_order_type', $data['section']['config']['category_order_type']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- post --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') && !auth()->user()->can('content_category') ? (auth()->user()->can('content_post') ? 'show active' : 'hide-form') : '' }}" id="config-post">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- post --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.post')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post" type="checkbox" name="config[post]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post') ? 'checked' : 'checked') : (old('config.post', $data['section']['config']['post']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show intro --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_show_intro')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_show_intro" type="checkbox" name="config[post_show_intro]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_show_intro') ? 'checked' : 'checked') : (old('config.post_show_intro', $data['section']['config']['post_show_intro']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_show_intro">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show content --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_show_content')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_show_content" type="checkbox" name="config[post_show_content]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_show_content') ? 'checked' : 'checked') : (old('config.post_show_content', $data['section']['config']['post_show_content']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_show_content">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show cover --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_show_cover" type="checkbox" name="config[post_show_cover]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_show_cover') ? 'checked' : 'checked') : (old('config.post_show_cover', $data['section']['config']['post_show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show banner --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_show_banner" type="checkbox" name="config[post_show_banner]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_show_banner') ? 'checked' : '') : (old('config.post_show_banner', $data['section']['config']['post_show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show custom field --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_show_custom_field" type="checkbox" name="config[post_show_custom_field]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_show_custom_field') ? 'checked' : '') : (old('config.post_show_custom_field', $data['section']['config']['post_show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- selected --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_selected')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_selected" type="checkbox" name="config[post_selected]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_selected') ? 'checked' : '') : (old('config.post_selected', $data['section']['config']['post_selected']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_selected">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- tags --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_tags')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_tags" type="checkbox" name="config[post_tags]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_tags') ? 'checked' : '') : (old('config.post_tags', $data['section']['config']['post_tags']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_tags">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- detail --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_detail')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_detail" type="checkbox" name="config[post_detail]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_detail') ? 'checked' : 'checked') : (old('config.post_detail', $data['section']['config']['post_detail']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_detail">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_paginate" type="checkbox" name="config[post_paginate]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_paginate') ? 'checked' : 'checked') : (old('config.post_paginate', $data['section']['config']['post_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-8">
                                <label class="form-label">@lang('content.section.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[post_limit]"
                                    value="{{ !isset($data['section']) ? old('config.post_limit', 6) : old('config.post_limit', $data['section']['config']['post_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('content.section.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[post_order_by]">
                                        @foreach (config('cmsConfig.module.content.ordering.post') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['section']) ? (old('config.post_order_by', 'publish_time') == ''.$key.'' ? 'selected' : '') : (old('config.post_order_by', $data['section']['config']['post_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[post_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['section']) ? (old('config.post_order_type', 'DESC') == ''.$key.'' ? 'selected' : '') : (old('config.post_order_type', $data['section']['config']['post_order_type']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- latest --}}
                            <div class="form-group col-md-4 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_latest')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="post_latest" type="checkbox" name="config[post_latest]" value="1" 
                                        {{ !isset($data['section']) ? (old('config.post_latest') ? 'checked' : '') : (old('config.post_latest', $data['section']['config']['post_latest']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="post_latest">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- latest limit --}}
                            <div class="form-group col-md-6 {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                                <label class="form-label">@lang('content.section.data.field_name.config.post_latest_limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[post_latest_limit]"
                                    value="{{ !isset($data['section']) ? old('config.post_latest_limit', 3) : old('config.post_latest_limit', $data['section']['config']['post_latest_limit']) }}">
                            </div>
                            
                        </div>
  
                        <div class="{{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'' }}">
                            <hr class="border-light">
                            <h4>@lang('content.post_media.name')</h4>
                            <div class="form-row">
                                {{-- media --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.section.data.field_name.config.post_media')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="post_media" type="checkbox" name="config[post_media]" value="1" 
                                            {{ !isset($data['section']) ? (old('config.post_media') ? 'checked' : '') : (old('config.post_media', $data['section']['config']['post_media']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="post_media">@lang('global.label.optional.1')</label>
                                    </div>
                                </div>
                                {{-- media full action --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.section.data.field_name.config.post_media_full_action')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="post_media_full_action" type="checkbox" name="config[post_media_full_action]" value="1" 
                                            {{ !isset($data['section']) ? (old('config.post_media_full_action') ? 'checked' : 'checked') : (old('config.post_media_full_action', $data['section']['config']['post_media_full_action']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="post_media_full_action">@lang('global.label.optional.1')</label>
                                    </div>
                                </div>
                                {{-- media paginate --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.section.data.field_name.config.post_media_paginate')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="post_media_paginate" type="checkbox" name="config[post_media_paginate]" value="1" 
                                            {{ !isset($data['section']) ? (old('config.post_media_paginate') ? 'checked' : 'checked') : (old('config.post_media_paginate', $data['section']['config']['post_media_paginate']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="post_media_paginate">@lang('global.label.optional.1')</label>
                                    </div>
                                </div>
                                {{-- media limit --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.section.data.field_name.config.limit')</label>
                                    <input type="number" class="form-control form-control-sm text-bolder" name="config[post_media_limit]"
                                        value="{{ !isset($data['section']) ? old('config.post_media_limit', 6) : old('config.post_media_limit', $data['section']['config']['post_media_limit']) }}">
                                </div>
                                {{-- media ordering --}}
                                <div class="form-group col-md-8">
                                    <label class="form-label">@lang('content.section.data.field_name.config.ordering')</label>
                                    <div class="input-group">
                                        <select class="form-control form-control-sm m-input" name="config[post_media_order_by]">
                                            @foreach (config('cmsConfig.module.content.ordering.post_media') as $key => $value)
                                            <option value="{{ $key }}" {{ !isset($data['section']) ? (old('config.post_media_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.post_media_order_by', $data['section']['config']['post_media_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                                {{ $value }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <select class="form-control form-control-sm m-input" name="config[post_media_order_type]" data-style="btn-default">
                                            @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                            <option value="{{ $key }}" {{ !isset($data['section']) ? (old('config.post_media_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.post_media_order_type', $data['section']['config']['post_media_order_type']) == ''.$key.'' ? 'selected' : '') }}>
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
</div>