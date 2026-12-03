{{-- moduleable --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('gallery.category.name')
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

{{-- album limit --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('widget.data.field_name.content.album_limit')
    </label>
    <div class="col-sm-10">
        <input type="number" class="form-control text-bolder" name="content[album_limit]" 
            value="{{ !isset($data['widget']) ? old('content.album_limit', 4) : old('content.album_limit', $data['widget']['content']['album_limit']) }}"
            placeholder="@lang('widget.form.input_description.content.album_limit')">
    </div>
</div>