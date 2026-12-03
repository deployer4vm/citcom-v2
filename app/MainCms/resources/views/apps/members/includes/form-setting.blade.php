<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.setting')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">

        @if (config('cmsConfig.module.member.active_childs.company_category'))
            {{-- category id --}}
            <div class="form-group">
                <label class="form-label">@lang('member.category.name')
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i></label>
                <select name="category_id[]" class="form-control select2" multiple>
                    @foreach ($data['categories'] as $item)
                        <option value="{{ $item['id'] }}"
                            {{ isset($data['member']) && $data['member']['category_id']
                                ? (in_array($item['id'], $data['member']->category()->pluck('category_id')->toArray())
                                    ? 'selected'
                                    : '')
                                : (in_array($item['id'], old('category_id', []))
                                    ? 'selected'
                                    : '') }}>
                            {!! $item->fieldLang()['name'] !!}
                        </option>
                    @endforeach
                </select>
                @include('components.field-error', ['field' => 'category_id'])
            </div>
        @endif
        @if (config('cmsConfig.module.member.active_childs.company_stack'))
            {{-- stack id --}}
            <div class="form-group">
                <label class="form-label">@lang('member.stack.name')
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i></label>
                <select name="stack_id[]" class="form-control select2" multiple>
                    @foreach ($data['stacks'] as $item)
                        <option value="{{ $item['id'] }}" {{ $item['level'] == 0 ? 'disabled' : '' }}
                            {{ isset($data['member']) && $data['member']['stack_id']
                                ? (in_array($item['id'], $data['member']->stack()->pluck('id')->toArray())
                                    ? 'selected'
                                    : '')
                                : (in_array($item['id'], old('stack_id', []))
                                    ? 'selected'
                                    : '') }}>
                            {{ $item['name'] }}
                        </option>
                    @endforeach
                </select>
                @include('components.field-error', ['field' => 'stack_id'])
            </div>
        @endif
        {{-- url compro --}}
        <div class="form-group">
            <label class="form-label">@lang('member.data.field_name.url_compro')</label>
            <input type="text" class="form-control text-bolder" name="url_compro"
                value="{{ !isset($data['member']) ? old('url_compro') : old('url_compro', $data['member']['url_compro']) }}"
                placeholder="@lang('member.data.field_name.url_compro')">
        </div>
        {{-- file compro --}}
        <div class="form-group">
            <label class="form-label">@lang('member.data.field_name.file_compro')</label>
            @if (isset($data['member']['file_compro']))
                <input type="hidden" name="old_file" value="{{ $data['member']['file_compro'] }}">
            @endif
            <div class="custom-file">
                <input type="file" class="custom-file-input" id="customFile" lang="en" name="file_compro">
                <label class="custom-file-label btn-main" for="customFile">
                    @if (isset($data['member']['file_compro']))
                        {{ $data['member']['file_compro'] }}
                    @else
                        @lang('global.label.browse')
                    @endif
                </label>
                <small class="form-text">
                    Allowed : <strong>{{ Str::upper(config('cmsConfig.system.file.member.mimes')) }}</strong>.
                    Max Size : <strong id="size-file"></strong>
                </small>
                @include('components.field-error', ['field' => 'file_compro'])
            </div>
        </div>
        {{-- cover --}}
        <div
            class="form-group {{ isset($data['member']) && !$data['member']['config']['show_cover'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.cover')</label>
            @if (isset($data['member']['cover']))
                <input type="hidden" name="old_cover" value="{{ $data['member']['cover']['filepath'] }}">
            @endif
            <div class="custom-file">
                <input type="file" class="custom-file-input" id="customImage" lang="en" name="cover[file]">
                <label class="custom-file-label btn-main" for="customImage">
                    @if (isset($data['member']['cover']['filepath']))
                        {{ $data['member']['cover']['filepath'] }}
                    @else
                        @lang('global.label.browse')
                    @endif
                </label>
                <small>Size Recommendation : 144 x 144px</small>
                @include('components.field-error', ['field' => 'cover.file'])
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="cover[title]"
                    placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['member']) ? old('cover.title') : old('cover.title', $data['member']['cover']['title']) }}">
                <input type="text" class="form-control text-bolder" name="cover[alt]"
                    placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['member']) ? old('cover.alt') : old('cover.alt', $data['member']['cover']['alt']) }}">
            </div>
        </div>
        {{-- banner --}}
        <div
            class="form-group {{ isset($data['member']) && !$data['member']['config']['show_banner'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.banner')</label>
            @if (isset($data['member']['banner']['filepath']))
                <input type="hidden" name="old_banner" value="{{ $data['member']['banner']['filepath'] }}">
            @endif
            <div class="custom-file">
                <input type="file" class="custom-file-input" id="customImage2" lang="en" name="banner[file]">
                <label class="custom-file-label btn-main" for="customImage2">
                    @if (isset($data['member']['banner']['filepath']))
                        {{ $data['member']['banner']['filepath'] }}
                    @else
                        @lang('global.label.browse')
                    @endif
                </label>
                <small>Size Recommendation : 913 x 640px</small>
                @include('components.field-error', ['field' => 'banner.file'])
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="banner[title]"
                    placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['member']) ? old('banner.title') : old('banner.title', $data['member']['banner']['title']) }}">
                <input type="text" class="form-control text-bolder" name="banner[alt]"
                    placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['member']) ? old('banner.alt') : old('banner.alt', $data['member']['banner']['alt']) }}">
            </div>
        </div>
        {{-- social media --}}
        <div class="form-group">
            <label class="form-label">@lang('member.data.field_name.social_media')</label>
            @foreach (config('cmsConfig.module.member.media_social') as $item)
                <input type="text" class="form-control text-bolder" name="social_media[{{ $item }}]"
                    value="{{ !isset($data['member']) ? old('social_media.' . $item) : old('social_media.' . $item, $data['member']['social_media'][$item]) }}"
                    placeholder="{{ $item }}">
            @endforeach

        </div>
    </div>
</div>
