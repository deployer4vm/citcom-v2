<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.setting')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- posted by alias --}}
        <div class="form-group">
            <label class="form-label">@lang('content.post.data.field_name.posted_by_alias')</label>
            <input type="text" class="form-control text-bolder" name="posted_by_alias"
                value="{{ !isset($data['post']) ? old('posted_by_alias', auth()->user()->name) : old('posted_by_alias', $data['post']['posted_by_alias']) }}"
                placeholder="@lang('content.post.form.input_description.posted_by_alias')">
        </div>
        @if (config('cmsConfig.module.content.active_childs.category') && $data['section']['config']['category'])
            {{-- category id --}}
            <div class="form-group">
                <label class="form-label">@lang('content.category.data.name')</label>
                <select name="category_id[]" class="form-control select2"
                    {{ $data['section']['config']['category_multiple'] ? 'multiple' : '' }}>
                    @if (!$data['section']['config']['category_multiple'])
                        <option value="" selected>-- @lang('global.label.select') --</option>
                    @endif
                    @foreach ($data['categories'] as $item)
                        <option value="{{ $item['id'] }}"
                            {{ isset($data['post']) && $data['post']['category_id']
                                ? (in_array($item['id'], $data['post']->category()->pluck('id')->toArray())
                                    ? 'selected'
                                    : '')
                                : ($data['section']['id'] == 1
                                    ? ($item['id'] == 4
                                        ? 'selected'
                                        : '')
                                    : '') }}>
                            {!! $item->fieldLang()['name'] !!}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        @if ($data['section']['config']['post_tags'])
            {{-- tags --}}
            <div class="form-group">
                <label class="form-label">@lang('master.tags.name')</label>
                <input class="form-control" data-role="tagsinput" name="tags"
                    value="{{ !isset($data['tags']) ? old('tags') : old('tags', $data['tags']) }}" placeholder="">
                <small class="form-text">@lang('global.label.separated_comma')</small>
            </div>
        @endif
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
                        {{ !isset($data['post']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['post']['publish']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="publish">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        {{-- publish time --}}
        <div class="form-group publish_time">
            <label class="form-label">@lang('content.post.data.field_name.publish_time')</label>
            <div class="input-group input-group-merge">
                <input id="publish_time" type="text" class="form-control datetime-picker" name="publish_time"
                    value="{{ !isset($data['post'])
                        ? old('publish_time', now()->format('Y-m-d H:i'))
                        : (!empty($data['post']['publish_time'])
                            ? old('publish_time', $data['post']['publish_time']->format('Y-m-d H:i'))
                            : old('publish_time')) }}"
                    readonly>
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="fi fi-rr-calendar"></i>
                    </span>
                </div>
            </div>
        </div>
        {{-- publish end --}}
        <div class="form-group publish_time">
            <label class="form-label">@lang('content.post.data.field_name.publish_end')</label>
            <div class="input-group input-group-merge">
                <input id="publish_end" type="text" class="form-control datetime-picker" name="publish_end"
                    value="{{ !isset($data['post'])
                        ? old('publish_end')
                        : (!empty($data['post']['publish_end'])
                            ? old('publish_end', $data['post']['publish_end']->format('Y-m-d H:i'))
                            : old('publish_end')) }}">
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="fi fi-rr-calendar"></i>
                    </span>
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
                            {{ !isset($data['post']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['post']['public']) ? 'checked' : '') }}>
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
                            {{ !isset($data['post']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['post']['locked']) ? 'checked' : '') }}>
                        <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                    </div>
                    <small class="form-text">@lang('global.form.input_description.locked')</small>
                </div>
            </div>
        @else
            <input type="hidden" name="locked" value="{{ !isset($data['post']) ? 0 : $data['post']['locked'] }}">
        @endrole
        {{-- detail --}}
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.form.input_caption.detail')
                </label>
            </div>
            <div class="col-md-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="detail" type="checkbox" name="detail" value="1"
                        {{ !isset($data['post'])
                            ? (old('detail', $data['section']['config']['post_detail'])
                                ? 'checked'
                                : '')
                            : (old('detail', $data['post']['detail'])
                                ? 'checked'
                                : '') }}>
                    <label class="custom-control-label" for="detail">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.detail')</small>
            </div>
        </div>
        @if (config('cmsConfig.module.master.active_childs.template'))
            {{-- template --}}
            <div class="form-group template">
                <label class="form-label">@lang('master.template.name')</label>
                <select name="template_id" class="form-control text-bolder" data-style="btn-default">
                    <option value="" selected>-- @lang('global.label.select') --</option>
                    @foreach ($data['templates'] as $key => $item)
                        <option value="{{ $item['id'] }}"
                            {{ !isset($data['post'])
                                ? (old('template_id') == $item['id']
                                    ? 'selected'
                                    : '')
                                : (old('template_id', $data['post']['template_id']) == $item['id']
                                    ? 'selected'
                                    : '') }}>
                            {{ $item['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        {{-- cover --}}
        @php
            $showCover =
                !$data['section']['config']['post_show_cover'] ||
                (isset($data['post']) && !$data['post']['config']['show_cover']);
            $showBanner =
                !$data['section']['config']['post_show_banner'] ||
                (isset($data['post']) && !$data['post']['config']['show_banner']);
        @endphp
        <div class="form-group {{ $showCover ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.cover')</label>
            @if (!auth()->user()->hasRole('member'))
                <div class="input-group">
                    <input type="text" class="form-control  text-bolder" id="image1" aria-label="Image"
                        aria-describedby="button-image" name="cover[file]" placeholder="@lang('global.label.browse')"
                        value="{{ !isset($data['post']) ? old('cover.file') : old('cover.file', $data['post']['cover']['filepath']) }}"
                        readonly>
                    <span class="input-group-append">
                        <button class="btn btn-main" type="button" id="button-image"><i
                                class="fi fi-rr-folder"></i></button>
                        <button class="btn btn-danger" type="button" id="button-image-clear"
                            title="@lang('global.button.clear')">
                            <i class="fi fi-rs-trash-xmark"></i>
                        </button>
                    </span>
                </div>
            @else
                @if (isset($data['post']['cover']))
                    <input type="hidden" name="old_cover" value="{{ $data['post']['cover']['filepath'] }}">
                @endif
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customImage" lang="en"
                        name="cover[file]">
                    <label class="custom-file-label btn-main" for="customImage">
                        @if (isset($data['post']['cover']['filepath']))
                            {{ $data['post']['cover']['filepath'] }}
                        @else
                            @lang('global.label.browse')
                        @endif
                    </label>
                    <small>Size Recommendation : 144 x 144px</small>
                </div>
            @endif
            @include('components.field-error', ['field' => 'cover.file'])
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="cover[title]"
                    placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['post']) ? old('cover.title') : old('cover.title', $data['post']['cover']['title']) }}">
                <input type="text" class="form-control text-bolder" name="cover[alt]"
                    placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['post']) ? old('cover.alt') : old('cover.alt', $data['post']['cover']['alt']) }}">
            </div>
        </div>
        {{-- banner --}}
        <div class="form-group {{ $showBanner ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.banner')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image2" aria-label="Image2"
                    aria-describedby="button-image2" name="banner[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['post']) ? old('banner.file') : old('banner.file', $data['post']['banner']['filepath']) }}"
                    readonly>
                <span class="input-group-append">
                    <button class="btn btn-main" type="button" id="button-image2"><i
                            class="fi fi-rr-folder"></i></button>
                    <button class="btn btn-danger" type="button" id="button-image-clear2"
                        title="@lang('global.button.clear')">
                        <i class="fi fi-rs-trash-xmark"></i>
                    </button>
                </span>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="banner[title]"
                    placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['post']) ? old('banner.title') : old('banner.title', $data['post']['banner']['title']) }}">
                <input type="text" class="form-control text-bolder" name="banner[alt]"
                    placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['post']) ? old('banner.alt') : old('banner.alt', $data['post']['banner']['alt']) }}">
            </div>
        </div>
    </div>
</div>
