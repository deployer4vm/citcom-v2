<div class="card overflow-hidden">
    <h5 class="card-header my-2">
        @lang('global.label.config')
    </h5>
    <hr class="border-light m-0">

    <div class="row no-gutters row-bordered row-border-light">
        <div class="col-md-3 pt-0">
            <div class="list-group list-group-flush account-settings-links">
                <a class="list-group-item list-group-item-action active" data-toggle="list" href="#config-default"
                    title="Default">
                    Default
                </a>
                @role('webdev|super')
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#config-media"
                        title="'@lang('page.media.name')">
                        @lang('page.media.name')
                    </a>
                @endrole
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                {{-- default --}}
                <div class="tab-pane fade show active" id="config-default">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- category --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('member.data.field_name.config.show_category')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_company_category" type="checkbox"
                                        name="config[show_company_category]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_company_category') ? 'checked' : 'checked') : (old('config.show_company_category', $data['member']['config']['show_company_category']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_company_category"></label>
                                </div>
                            </div>
                            {{-- stack --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('member.data.field_name.config.show_stack')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_company_stack" type="checkbox"
                                        name="config[show_company_stack]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_company_stack') ? 'checked' : 'checked') : (old('config.show_company_stack', $data['member']['config']['show_company_stack']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_company_stack"></label>
                                </div>
                            </div>
                            {{-- url compro --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('member.data.field_name.config.show_url_compro')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_url_compro" type="checkbox"
                                        name="config[show_url_compro]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_url_compro') ? 'checked' : 'checked') : (old('config.show_url_compro', $data['member']['config']['show_url_compro']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_url_compro"></label>
                                </div>
                            </div>
                            {{-- file compro --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('member.data.field_name.config.show_file_compro')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_file_compro" type="checkbox"
                                        name="config[show_file_compro]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_file_compro') ? 'checked' : 'checked') : (old('config.show_file_compro', $data['member']['config']['show_file_compro']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_file_compro"></label>
                                </div>
                            </div>
                            {{-- socmed --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('member.data.field_name.config.show_social_media')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_social_media" type="checkbox"
                                        name="config[show_social_media]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_social_media') ? 'checked' : 'checked') : (old('config.show_social_media', $data['member']['config']['show_social_media']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_social_media"></label>
                                </div>
                            </div>
                            {{-- product --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('member.data.field_name.config.show_product')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_product" type="checkbox"
                                        name="config[show_product]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_product') ? 'checked' : 'checked') : (old('config.show_product', $data['member']['config']['show_product']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_product"></label>
                                </div>
                            </div>
                            {{-- portfolio --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('member.data.field_name.config.show_portofolio')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_portofolio" type="checkbox"
                                        name="config[show_portofolio]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_portofolio') ? 'checked' : 'checked') : (old('config.show_portofolio', $data['member']['config']['show_portofolio']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_portofolio"></label>
                                </div>
                            </div>
                            @role('webdev|super')
                                {{-- cover --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('member.data.field_name.config.show_cover')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="show_cover" type="checkbox"
                                            name="config[show_cover]" value="1"
                                            {{ !isset($data['member']) ? (old('config.show_cover') ? 'checked' : 'checked') : (old('config.show_cover', $data['member']['config']['show_cover']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="show_cover"></label>
                                    </div>
                                </div>
                                {{-- banner --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('member.data.field_name.config.show_banner')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="show_banner" type="checkbox"
                                            name="config[show_banner]" value="1"
                                            {{ !isset($data['member']) ? (old('config.show_banner') ? 'checked' : 'checked') : (old('config.show_banner', $data['member']['config']['show_banner']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="show_banner"></label>
                                    </div>
                                </div>
                                {{-- custom field --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('member.data.field_name.config.show_custom_field')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="show_custom_field" type="checkbox"
                                            name="config[show_custom_field]" value="1"
                                            {{ !isset($data['member']) ? (old('config.show_custom_field') ? 'checked' : '') : (old('config.show_custom_field', $data['member']['config']['show_custom_field']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="show_custom_field"></label>
                                    </div>
                                </div>
                                {{-- detail --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label"> @lang('global.form.input_caption.detail')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="detail" type="checkbox"
                                            name="detail" value="1"
                                            {{ !isset($data['member'])
                                                ? (old('detail')
                                                    ? 'checked'
                                                    : 'checked')
                                                : (old('detail', $data['member']['detail'])
                                                    ? 'checked'
                                                    : 'checked') }}>
                                        <label class="custom-control-label" for="detail"></label>
                                    </div>
                                    <small class="form-text">@lang('global.form.input_description.detail')</small>
                                </div>
                                {{-- locked --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label"> @lang('global.form.input_caption.locked')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="locked" type="checkbox"
                                            name="locked" value="1"
                                            {{ !isset($data['member']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['member']['locked']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="locked"></label>
                                    </div>
                                    <small class="form-text">@lang('global.form.input_description.locked')</small>
                                </div>
                            @else
                                <input type="hidden" name="locked"
                                    value="{{ !isset($data['member']) ? 0 : $data['member']['locked'] }}">
                            @endrole
                        </div>
                    </div>
                </div>
                @role('webdev|super')
                    {{-- media --}}
                    <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? 'show active' : '' }}"
                        id="config-media">
                        <div class="card-body">
                            <div class="form-row">
                                {{-- media --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.post.data.field_name.config.media')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="media" type="checkbox"
                                            name="config[media]" value="1"
                                            {{ !isset($data['member']) ? (old('config.media') ? 'checked' : 'checked') : (old('config.media', $data['member']['config']['media']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="media"></label>
                                    </div>
                                </div>
                                {{-- media full action --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.post.data.field_name.config.media_full_action')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="media_full_action" type="checkbox"
                                            name="config[media_full_action]" value="1"
                                            {{ !isset($data['member']) ? (old('config.media_full_action') ? 'checked' : 'checked') : (old('config.media_full_action', $data['member']['config']['media_full_action']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="media_full_action"></label>
                                    </div>
                                </div>
                                {{-- media paginate --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.post.data.field_name.config.media_paginate')</label>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" id="media_paginate" type="checkbox"
                                            name="config[media_paginate]" value="1"
                                            {{ !isset($data['member']) ? (old('config.media_paginate') ? 'checked' : '') : (old('config.media_paginate', $data['member']['config']['media_paginate']) ? 'checked' : '') }}>
                                        <label class="custom-control-label" for="media_paginate"></label>
                                    </div>
                                </div>
                                {{-- media limit --}}
                                <div class="form-group col-md-4">
                                    <label class="form-label">@lang('content.section.data.field_name.config.limit')</label>
                                    <input type="number" class="form-control form-control-sm text-bolder"
                                        name="config[media_limit]"
                                        value="{{ !isset($data['member'])
                                            ? old('config.media_limit', 0)
                                            : old('config.media_limit', $data['member']['config']['media_limit']) }}">
                                </div>
                                {{-- media ordering --}}
                                <div class="form-group col-md-8">
                                    <label class="form-label">@lang('content.section.data.field_name.config.ordering')</label>
                                    <div class="input-group">
                                        <select class="form-control form-control-sm m-input"
                                            name="config[media_order_by]">
                                            @foreach (config('cmsConfig.module.member.ordering.media') as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ !isset($data['member']) ? (old('config.media_order_by') == '' . $key . '' ? 'selected' : '') : (old('config.media_order_by', $data['member']['config']['media_order_by']) == '' . $key . '' ? 'selected' : '') }}>
                                                    {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <select class="form-control form-control-sm m-input"
                                            name="config[media_order_type]" data-style="btn-default">
                                            @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ !isset($data['member']) ? (old('config.media_order_type') == '' . $key . '' ? 'selected' : '') : (old('config.media_order_type', $data['member']['config']['media_order_type']) == '' . $key . '' ? 'selected' : '') }}>
                                                    {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endrole
            </div>
        </div>
    </div>
</div>
