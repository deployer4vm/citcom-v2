<div class="card overflow-hidden hide-form">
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
                <a class="list-group-item list-group-item-action" data-toggle="list" href="#config-child" title="@lang('page.form.label.child')">
                    @lang('page.form.label.child')
                </a>
                <a class="list-group-item list-group-item-action" data-toggle="list" href="#config-media" title="'@lang('page.media.name')">
                    @lang('page.media.name')
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                {{-- default --}}
                <div class="tab-pane fade show active" id="config-default">
                   <div class="card-body">
                        <div class="form-row">
                            {{-- child --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.with_child')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="with_child" type="checkbox" name="config[with_child]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.with_child') ? 'checked' : '') : (old('config.with_child', $data['page']['config']['with_child']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="with_child">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- intro --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.show_intro')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $introChecked = isset($data['parent']) ? (old('config.show_intro', $data['parent']['config']['child_show_intro']) ? 'checked' : '') : 
                                            (old('config.show_intro') ? 'checked' : 'checked');
                                    @endphp
                                    <input class="custom-control-input" id="show_intro" type="checkbox" name="config[show_intro]" value="1" 
                                        {{ !isset($data['page']) ? $introChecked : (old('config.show_intro', $data['page']['config']['show_intro']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_intro">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- content --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.show_content')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $contentChecked = isset($data['parent']) ? (old('config.show_content', $data['parent']['config']['child_show_content']) ? 'checked' : '') : 
                                            (old('config.show_content') ? 'checked' : 'checked');
                                    @endphp
                                    <input class="custom-control-input" id="show_content" type="checkbox" name="config[show_content]" value="1" 
                                        {{ !isset($data['page']) ? $contentChecked : (old('config.show_content', $data['page']['config']['show_content']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_content">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- tags --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.show_tags')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $tagsChecked = isset($data['parent']) ? (old('config.show_tags', $data['parent']['config']['child_show_tags']) ? 'checked' : '') : 
                                            (old('config.show_tags') ? 'checked' : '');
                                    @endphp
                                    <input class="custom-control-input" id="show_tags" type="checkbox" name="config[show_tags]" value="1" 
                                        {{ !isset($data['page']) ? $tagsChecked : (old('config.show_tags', $data['page']['config']['show_tags']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_tags">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $coverChecked = isset($data['parent']) ? (old('config.show_cover', $data['parent']['config']['child_show_cover']) ? 'checked' : '') : 
                                            (old('config.show_cover') ? 'checked' : 'checked');
                                    @endphp
                                    <input class="custom-control-input" id="show_cover" type="checkbox" name="config[show_cover]" value="1" 
                                        {{ !isset($data['page']) ? $coverChecked : (old('config.show_cover', $data['page']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $bannerChecked = isset($data['parent']) ? (old('config.show_banner', $data['parent']['config']['child_show_banner']) ? 'checked' : '') : 
                                            (old('config.show_banner') ? 'checked' : '');
                                    @endphp
                                    <input class="custom-control-input" id="show_banner" type="checkbox" name="config[show_banner]" value="1" 
                                        {{ !isset($data['page']) ? $bannerChecked : (old('config.show_banner', $data['page']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $custFieldChecked = isset($data['parent']) ? (old('config.show_custom_field', $data['parent']['config']['child_show_custom_field']) ? 'checked' : '') : 
                                            (old('config.show_custom_field') ? 'checked' : '');
                                    @endphp
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['page']) ? $custFieldChecked : (old('config.show_custom_field', $data['page']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
                {{-- child --}}
                <div class="tab-pane fade" id="config-child">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- create --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_create')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $childCreateChecked = isset($data['parent']) ? (old('config.child_create', $data['parent']['config']['with_child']) ? 'checked' : '') : 
                                        (old('config.child_create') ? 'checked' : '');
                                    @endphp
                                    <input class="custom-control-input" id="child_create" type="checkbox" name="config[child_create]" value="1" 
                                        {{ !isset($data['page']) ? $childCreateChecked : 
                                            (old('config.child_create', $data['page']['config']['child_create']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_create">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show intro --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_show_intro')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_show_intro" type="checkbox" name="config[child_show_intro]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_show_intro') ? 'checked' : 'checked') : 
                                            (old('config.child_show_intro', $data['page']['config']['child_show_intro']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_show_intro">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show_content --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_show_content')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_show_content" type="checkbox" name="config[child_show_content]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_show_content') ? 'checked' : 'checked') : 
                                            (old('config.child_show_content', $data['page']['config']['child_show_content']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_show_content">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show tags --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_show_tags')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_show_tags" type="checkbox" name="config[child_show_tags]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_show_tags') ? 'checked' : '') : 
                                            (old('config.child_show_tags', $data['page']['config']['child_show_tags']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_show_tags">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_show_cover" type="checkbox" name="config[child_show_cover]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_show_cover') ? 'checked' : 'checked') : 
                                            (old('config.child_show_cover', $data['page']['config']['child_show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_show_banner" type="checkbox" name="config[child_show_banner]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_show_banner') ? 'checked' : '') : 
                                            (old('config.child_show_banner', $data['page']['config']['child_show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- show custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_show_custom_field" type="checkbox" name="config[child_show_custom_field]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_show_custom_field') ? 'checked' : '') : 
                                            (old('config.child_show_custom_field', $data['page']['config']['child_show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- detail --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_detail')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_detail" type="checkbox" name="config[child_detail]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_detail') ? 'checked' : 'checked') : 
                                            (old('config.child_detail', $data['page']['config']['child_detail']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_detail">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_paginate" type="checkbox" name="config[child_paginate]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_paginate') ? 'checked' : '') : 
                                            (old('config.child_paginate', $data['page']['config']['child_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- media --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.child_media')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="child_media" type="checkbox" name="config[child_media]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.child_media') ? 'checked' : '') : 
                                            (old('config.child_media', $data['page']['config']['child_media']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="child_media">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[child_limit]"
                                    value="{{ !isset($data['page']) ? old('config.child_limit', 0) : old('config.child_limit', $data['page']['config']['child_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-12">
                                <label class="form-label">@lang('page.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder" name="config[child_order_by]">
                                        @foreach (config('cmsConfig.module.page.ordering.child') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['page']) ? (old('config.child_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.child_order_by', $data['page']['config']['child_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control text-bolder" name="config[child_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['page']) ? (old('config.child_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.child_order_type', $data['page']['config']['child_order_type']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- media --}}
                <div class="tab-pane fade" id="config-media">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- media --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.media')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $withMediaChecked = isset($data['parent']) ? (old('config.media', $data['parent']['config']['child_media']) ? 'checked' : '') : 
                                        (old('config.media') ? 'checked' : '');
                                    @endphp
                                    <input class="custom-control-input" id="media" type="checkbox" name="config[media]" value="1" 
                                        {{ !isset($data['page']) ? $withMediaChecked : 
                                            (old('config.media', $data['page']['config']['media']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="media">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- full action --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.media_full_action')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="media_full_action" type="checkbox" name="config[media_full_action]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.media_full_action') ? 'checked' : '') : 
                                            (old('config.media_full_action', $data['page']['config']['media_full_action']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="media_full_action">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.media_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="media_paginate" type="checkbox" name="config[media_paginate]" value="1" 
                                        {{ !isset($data['page']) ? (old('config.media_paginate') ? 'checked' : '') : 
                                            (old('config.media_paginate', $data['page']['config']['media_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="media_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('page.data.field_name.config.limit')</label>
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[media_limit]"
                                    value="{{ !isset($data['page']) ? old('config.media_limit', 0) : old('config.media_limit', $data['page']['config']['media_limit']) }}">
                            </div>
                            {{-- ordering --}}
                            <div class="form-group col-md-8">
                                <label class="form-label">@lang('page.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control" name="config[media_order_by]">
                                        @foreach (config('cmsConfig.module.page.ordering.child') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['page']) ? (old('config.media_order_by', 'position') == ''.$key.'' ? 'selected' : '') : (old('config.media_order_by', $data['page']['config']['media_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control" name="config[media_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['page']) ? (old('config.media_order_type', 'ASC') == ''.$key.'' ? 'selected' : '') : (old('config.media_order_type', $data['page']['config']['media_order_type']) == ''.$key.'' ? 'selected' : '') }}>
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