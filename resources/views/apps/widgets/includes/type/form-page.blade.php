{{-- moduleable --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('page.name')
    </label>
    <div class="col-sm-10">
        @if(isset($data['widget']) && $data['widget']['type'] == 'page')
        <input type="hidden" name="moduleable_id" value="{{ $data['widget']['moduleable_id'] }}">
        <input id="moduleable" type="text" class="form-control text-bolder mb-1" value="{!! $data['widget']['moduleable']->fieldLang()['title'] !!}" readonly>
        @endif
        <select id="moduleable_id" class="form-control text-bolder select-autocomplete" name="moduleable_id">
            <option value="" disabled selected>-- @lang('global.label.select') --</option>
        </select>
        @include('components.field-error', ['field' => 'moduleable_id'])
    </div>
</div>

{{-- child limit --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.child_limit')
    </label>
    <div class="col-sm-10">
        <input type="number" class="form-control text-bolder" name="content[child_limit]" 
            value="{{ !isset($data['widget']) ? old('content.child_limit', 4) : old('content.child_limit', $data['widget']['content']['child_limit']) }}"
            placeholder="@lang('widget.form.input_description.content.child_limit')">
    </div>
</div>

{{-- with media --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.with_media')
    </label>
    <div class="col-sm-10">
        <div class="custom-control custom-checkbox">
            <input class="custom-control-input" id="with_media" type="checkbox" name="content[with_media]" value="1" id="with_media"
                {{ !isset($data['widget']) ? (old('content.with_media') ? 'checked' : '') : (old('content.with_media', $data['widget']['content']['with_media']) ? 'checked' : '') }}>
            <label class="custom-control-label" for="with_media">@lang('global.label.optional.1')</label>
        </div>
    </div>
</div>