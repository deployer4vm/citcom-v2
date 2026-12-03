{{-- moduleable --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('content.section.name')
    </label>
    <div class="col-sm-10">
        @if(isset($data['widget']) && $data['widget']['type'] == 'content_section')
        <input type="hidden" name="moduleable_id" value="{{ $data['widget']['moduleable_id'] }}">
        <input id="moduleable" type="text" class="form-control text-bolder mb-1" value="{!! $data['widget']['moduleable']->fieldLang()['name'] !!}" readonly>
        @endif
        <select id="moduleable_id" class="form-control text-bolder select-autocomplete" name="moduleable_id">
            <option value="" disabled selected>-- @lang('global.label.select') --</option>
        </select>
        @include('components.field-error', ['field' => 'moduleable_id'])
    </div>
</div>

{{-- category limit --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.category_limit')
    </label>
    <div class="col-sm-10">
        <input type="number" class="form-control text-bolder" name="content[category_limit]" 
            value="{{ !isset($data['widget']) ? old('content.category_limit', 4) : old('content.category_limit', $data['widget']['content']['category_limit']) }}"
            placeholder="@lang('widget.form.input_description.content.category_limit')">
    </div>
</div>

{{-- post limit --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.post_limit')
    </label>
    <div class="col-sm-10">
        <input type="number" class="form-control text-bolder" name="content[post_limit]" 
            value="{{ !isset($data['widget']) ? old('content.post_limit', 4) : old('content.post_limit', $data['widget']['content']['post_limit']) }}"
            placeholder="@lang('widget.form.input_description.content.post_limit')">
    </div>
</div>

{{-- post selected --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.post_selected')
    </label>
    <div class="col-sm-10">
        <div class="custom-control custom-checkbox">
            <input class="custom-control-input" id="post_selected" type="checkbox" name="content[post_selected]" value="1" id="post_selected"
                {{ !isset($data['widget']) ? (old('content.post_selected') ? 'checked' : '') : (old('content.post_selected', $data['widget']['content']['post_selected']) ? 'checked' : '') }}>
            <label class="custom-control-label" for="post_selected">@lang('global.label.optional.1')</label>
        </div>
    </div>
</div>

{{-- post hits --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.post_hits')
    </label>
    <div class="col-sm-10">
        <div class="custom-control custom-checkbox">
            <input class="custom-control-input" id="post_hits" type="checkbox" name="content[post_hits]" value="1" id="post_hits"
                {{ !isset($data['widget']) ? (old('content.post_hits') ? 'checked' : '') : (old('content.post_hits', $data['widget']['content']['post_hits']) ? 'checked' : '') }}>
            <label class="custom-control-label" for="post_hits">@lang('global.label.optional.1')</label>
        </div>
    </div>
</div>