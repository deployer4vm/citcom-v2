<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.setting')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">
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
                        {{ !isset($data['section']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['section']['publish']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="publish">@lang('global.label.optional.1')</label>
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
                        {{ !isset($data['section']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['section']['public']) ? 'checked' : '') }}>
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
                        {{ !isset($data['section']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['section']['locked']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.locked')</small>
            </div>
        </div>
        @else
        <input type="hidden" name="locked" value="{{ !isset($data['section']) ? 0 : $data['section']['locked'] }}">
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
                        {{ !isset($data['section']) ? (old('detail') ? 'checked' : 'checked') : 
                            (old('detail', $data['section']['detail']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="detail">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.detail')</small>
            </div>
        </div>
        @if (config('cmsConfig.module.master.active_childs.template'))
        {{-- template list --}}
        <div class="form-group template">
            <label class="form-label">@lang('content.section.form.input_caption.template_list')</label>
            <select name="template_list_id" class="form-control text-bolder"  data-style="btn-default">
                <option value="" selected>-- @lang('global.label.select') --</option>
                @foreach ($data['templates']['section'] as $key => $item)
                <option value="{{ $item['id'] }}" {{ !isset($data['section']) ? (old('template_list_id') == $item['id'] ? 'selected' : '') : 
                        (old('template_list_id', $data['section']['template_list_id']) == $item['id'] ? 'selected' : '') }}>
                    {{ $item['name'] }}
                </option>
                @endforeach
            </select>
        </div>
        {{-- template detail category --}}
        <div class="form-group">
            <label class="form-label">@lang('content.section.form.input_caption.template_detail_category')</label>
            <select name="template_detail_category_id" class="form-control text-bolder"  data-style="btn-default">
                <option value="" selected>-- @lang('global.label.select') --</option>
                @foreach ($data['templates']['category'] as $key => $item)
                <option value="{{ $item['id'] }}" {{ !isset($data['section']) ? (old('template_detail_category_id') == $item['id'] ? 'selected' : '') : 
                        (old('template_detail_category_id', $data['section']['template_detail_category_id']) == $item['id'] ? 'selected' : '') }}>
                    {{ $item['name'] }}
                </option>
                @endforeach
            </select>
        </div>
        {{-- template detail post --}}
        <div class="form-group">
            <label class="form-label">@lang('content.section.form.input_caption.template_detail_post')</label>
            <select name="template_detail_post_id" class="form-control text-bolder"  data-style="btn-default">
                <option value="" selected>-- @lang('global.label.select') --</option>
                @foreach ($data['templates']['post'] as $key => $item)
                <option value="{{ $item['id'] }}" {{ !isset($data['section']) ? (old('template_detail_post_id') == $item['id'] ? 'selected' : '') : 
                        (old('template_detail_post_id', $data['section']['template_detail_post_id']) == $item['id'] ? 'selected' : '') }}>
                    {{ $item['name'] }}
                </option>
                @endforeach
            </select>
        </div>
        @endif
        {{-- cover --}}
        <div class="form-group {{ isset($data['section']) && !$data['section']['config']['show_cover'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.cover')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image1" aria-label="Image" aria-describedby="button-image" 
                    name="cover[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['section']) ? old('cover.file') : old('cover.file', $data['section']['cover']['filepath']) }}"
                    readonly>
                <span class="input-group-append">
                    <button class="btn btn-main" type="button" id="button-image"><i class="fi fi-rr-folder"></i></button>
                    <button class="btn btn-danger" type="button" id="button-image-clear" title="@lang('global.button.clear')">
                        <i class="fi fi-rs-trash-xmark"></i>
                    </button>
                </span>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="cover[title]" placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['section']) ? old('cover.title') : old('cover.title', $data['section']['cover']['title']) }}">
                <input type="text" class="form-control text-bolder" name="cover[alt]" placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['section']) ? old('cover.alt') : old('cover.alt', $data['section']['cover']['alt']) }}">
            </div>
        </div>
        {{-- banner --}}
        <div class="form-group {{ isset($data['section']) && !$data['section']['config']['show_banner'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.banner')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image2" aria-label="Image2" aria-describedby="button-image2" 
                    name="banner[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['section']) ? old('banner.file') : old('banner.file', $data['section']['banner']['filepath']) }}"
                    readonly>
                <span class="input-group-append">
                    <button class="btn btn-main" type="button" id="button-image2"><i class="fi fi-rr-folder"></i></button>
                    <button class="btn btn-danger" type="button" id="button-image-clear2" title="@lang('global.button.clear')">
                        <i class="fi fi-rs-trash-xmark"></i>
                    </button>
                </span>
            </div>
            <div class="input-group mt-2">
                <input type="text" class="form-control text-bolder mr-2" name="banner[title]" placeholder="@lang('global.form.input_caption.title')"
                    value="{{ !isset($data['section']) ? old('banner.title') : old('banner.title', $data['section']['banner']['title']) }}">
                <input type="text" class="form-control text-bolder" name="banner[alt]" placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['section']) ? old('banner.alt') : old('banner.alt', $data['section']['banner']['alt']) }}">
            </div>
        </div>
    </div>
</div>