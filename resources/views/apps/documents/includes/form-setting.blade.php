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
                        {{ !isset($data['document']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['document']['publish']) ? 'checked' : '') }}>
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
                        {{ !isset($data['document']) ? (old('public') ? 'checked' : 'checked') : (old('public', $data['document']['public']) ? 'checked' : '') }}>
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
                        {{ !isset($data['document']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['document']['locked']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.locked')</small>
            </div>
        </div>
        @else
        <input type="hidden" name="locked" value="{{ !isset($data['document']) ? 0 : $data['document']['locked'] }}">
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
                        {{ !isset($data['document']) ? (old('detail', (isset($data['parent']) ? $data['parent']['config']['child_detail'] : 1)) ? 'checked' : '') :
                            (old('detail', $data['document']['detail']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="detail">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.detail')</small>
            </div>
        </div>
        {{-- roles --}}
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="col-form-label text-sm-right">
                    Roles
                </label>
            </div>
            <div class="col-md-10">
                <table class="table table-striped" style="width: 100%;">
                    <tbody>
                        @forelse ($data['roles'] as $item)
                        <tr>
                            <th>{{ $item['name'] }}</th>
                            <td class="text-center">
                                <label class="switcher switcher-success">
                                    <input type="checkbox" class="switcher-input check-parent" data-id="{{ $item['id'] }}" name="roles[]" value="{{ $item['id'] }}"
                                        {{ isset($data['document']) && !empty($data['document']->roles) ?
                                            (in_array($item['id'], $data['document']['roles']) ? 'checked' : '') : '' }}>
                                    <span class="switcher-indicator">
                                    <span class="switcher-yes">
                                        <span class="ion ion-md-checkmark"></span>
                                    </span>
                                    <span class="switcher-no">
                                        <span class="ion ion-md-close"></span>
                                    </span>
                                    </span>
                                </label>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td>
                                <i>@lang('global.data.empty', [
                                    'attribute' => 'roles'
                                ])</i>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        {{-- template --}}
        <div class="form-group template">
            <label class="form-label">@lang('master.template.name')</label>
            <select name="template_id" class="form-control text-bolder"  data-style="btn-default">
                <option value="" selected>-- @lang('global.label.select') --</option>
                @foreach ($data['templates'] as $key => $item)
                <option value="{{ $item['id'] }}" {{ !isset($data['document']) ? (old('template_id') == $item['id'] ? 'selected' : '') :
                        (old('template_id', $data['document']['template_id']) == $item['id'] ? 'selected' : '') }}>
                    {{ $item['name'] }}
                </option>
                @endforeach
            </select>
        </div>
        {{-- cover --}}
        <div class="form-group {{ isset($data['document']) && !$data['document']['config']['show_cover'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.cover')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image1" aria-label="Image" aria-describedby="button-image"
                    name="cover[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['document']) ? old('cover.file') : old('cover.file', $data['document']['cover']['filepath']) }}"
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
                    value="{{ !isset($data['document']) ? old('cover.title') : old('cover.title', $data['document']['cover']['title']) }}">
                <input type="text" class="form-control text-bolder" name="cover[alt]" placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['document']) ? old('cover.alt') : old('cover.alt', $data['document']['cover']['alt']) }}">
            </div>
        </div>
        {{-- banner --}}
        <div class="form-group {{ isset($data['document']) && !$data['document']['config']['show_banner'] ? 'hide-form' : '' }}">
            <label class="form-label">@lang('global.form.input_caption.banner')</label>
            <div class="input-group">
                <input type="text" class="form-control  text-bolder" id="image2" aria-label="Image2" aria-describedby="button-image2"
                    name="banner[file]" placeholder="@lang('global.label.browse')"
                    value="{{ !isset($data['document']) ? old('banner.file') : old('banner.file', $data['document']['banner']['filepath']) }}"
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
                    value="{{ !isset($data['document']) ? old('banner.title') : old('banner.title', $data['document']['banner']['title']) }}">
                <input type="text" class="form-control text-bolder" name="banner[alt]" placeholder="@lang('global.form.input_caption.alt')"
                    value="{{ !isset($data['document']) ? old('banner.alt') : old('banner.alt', $data['document']['banner']['alt']) }}">
            </div>
        </div>
    </div>
</div>
