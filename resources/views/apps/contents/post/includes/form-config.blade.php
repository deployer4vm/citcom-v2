<div class="card overflow-hidden {{ !auth()->user()->hasRole('webdev|super') ? 'template' : '' }} {{ !auth()->user()->can('content_post_media') && !$data['section']['config']['post_media'] ? 'hide-form' : '' }}">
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
                @if (auth()->user()->can('content_post_media') && $data['section']['config']['post_media'])
                <a class="list-group-item list-group-item-action {{ !auth()->user()->hasRole('webdev|super') ? 'active' : '' }}" data-toggle="list" href="#config-media" title="@lang('content.post_media.name')">
                    @lang('content.post_media.name')
                </a>
                @endif
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                {{-- default --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'show active' }}" id="config-default">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- intro --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.show_intro')</label>
                                <div class="custom-control custom-checkbox">
                                @php
                                    $showDescription = (old('config.show_intro') ? 'checked' : 
                                        ($data['section']['config']['post_show_intro'] ? 'checked' : ''));
                                @endphp
                                <input class="custom-control-input" id="show_intro" type="checkbox" name="config[show_intro]" value="1" 
                                    {{ !isset($data['post']) ? $showDescription : (old('config.show_intro', $data['post']['config']['show_intro']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_intro">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- content --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.show_content')</label>
                                <div class="custom-control custom-checkbox">
                                @php
                                    $showDescription = (old('config.show_content') ? 'checked' : 
                                        ($data['section']['config']['post_show_content'] ? 'checked' : ''));
                                @endphp
                                <input class="custom-control-input" id="show_content" type="checkbox" name="config[show_content]" value="1" 
                                    {{ !isset($data['post']) ? $showDescription : (old('config.show_content', $data['post']['config']['show_content']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_content">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $showCover = (old('config.show_cover') ? 'checked' : 
                                            ($data['section']['config']['post_show_cover'] ? 'checked' : ''));
                                    @endphp
                                    <input class="custom-control-input" id="show_cover" type="checkbox" name="config[show_cover]" value="1" 
                                        {{ !isset($data['post']) ? $showCover : (old('config.show_cover', $data['post']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $showBanner = (old('config.show_banner') ? 'checked' : 
                                            ($data['section']['config']['post_show_banner'] ? 'checked' : ''));
                                    @endphp
                                    <input class="custom-control-input" id="show_banner" type="checkbox" name="config[show_banner]" value="1" 
                                        {{ !isset($data['post']) ? $showBanner : (old('config.show_banner', $data['post']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $showCustomField = (old('config.show_custom_field') ? 'checked' : 
                                            ($data['section']['config']['post_show_custom_field'] ? 'checked' : ''));
                                    @endphp
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['post']) ? $showCustomField : (old('config.show_custom_field', $data['post']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- media --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? 'show active' : '' }}" id="config-media">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- media --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.media')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $mediaChecked = (old('config.media', $data['section']['config']['post_media']) ? 'checked' : '');
                                    @endphp
                                    <input class="custom-control-input" id="media" type="checkbox" name="config[media]" value="1" 
                                        {{ !isset($data['post']) ? $mediaChecked : (old('config.media', $data['post']['config']['media']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="media">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- media full action --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.media_full_action')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $mediaFullActionChecked = (old('config.media_full_action', $data['section']['config']['post_media_full_action']) ? 'checked' : 'checked');
                                    @endphp
                                    <input class="custom-control-input" id="media_full_action" type="checkbox" name="config[media_full_action]" value="1" 
                                        {{ !isset($data['post']) ? ($mediaFullActionChecked ? 'checked' : '') : (old('config.media_full_action', $data['post']['config']['media_full_action']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="media_full_action">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- media paginate --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.post.data.field_name.config.media_paginate')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $mediaPaginate = (old('config.media_paginate', $data['section']['config']['post_media_paginate']) ? 'checked' : 'checked');
                                    @endphp
                                    <input class="custom-control-input" id="media_paginate" type="checkbox" name="config[media_paginate]" value="1" 
                                        {{ !isset($data['post']) ? $mediaPaginate : (old('config.media_paginate', $data['post']['config']['media_paginate']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="media_paginate">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- media limit --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('content.section.data.field_name.config.limit')</label>
                                @php
                                    $mediaLimit = old('config.media_limit', $data['section']['config']['post_media_limit']);
                                @endphp
                                <input type="number" class="form-control form-control-sm text-bolder" name="config[media_limit]"
                                    value="{{ !isset($data['post']) ? $mediaLimit : old('config.media_limit', $data['post']['config']['media_limit']) }}">
                            </div>
                            {{-- media ordering --}}
                            <div class="form-group col-md-8">
                                <label class="form-label">@lang('content.section.data.field_name.config.ordering')</label>
                                <div class="input-group">
                                    <select class="form-control form-control-sm m-input" name="config[media_order_by]">
                                        @foreach (config('cmsConfig.module.content.ordering.post_media') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['post']) ? (old('config.media_order_by', $data['section']['config']['post_media_order_by']) == ''.$key.'' ? 'selected' : '') : (old('config.media_order_by', $data['post']['config']['media_order_by']) == ''.$key.'' ? 'selected' : '') }}>
                                            {{ $value }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control form-control-sm m-input" name="config[media_order_type]" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                        <option value="{{ $key }}" {{ !isset($data['post']) ? (old('config.media_order_type', $data['section']['config']['post_media_order_type']) == ''.$key.'' ? 'selected' : '') : (old('config.media_order_type', $data['post']['config']['media_order_type']) == ''.$key.'' ? 'selected' : '') }}>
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