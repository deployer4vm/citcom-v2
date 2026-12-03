<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('document.name')
    </label>
    <div class="col-sm-10">
        @if(isset($data['widget']) && $data['widget']['type'] == 'document')
        <input type="hidden" name="moduleable_id" value="{{ $data['widget']['moduleable_id'] }}">
        <input id="moduleable" type="text" class="form-control text-bolder mb-1" value="{!! $data['widget']['moduleable']->fieldLang()['title'] !!}" readonly>
        @endif
        <select id="moduleable_id" class="form-control text-bolder select-autocomplete" name="moduleable_id">
            <option value="" disabled selected>-- @lang('global.label.select') --</option>
        </select>
        @include('components.field-error', ['field' => 'moduleable_id'])
    </div>
</div>
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">@lang('document.file.column_name.config.limit') Limit</label>
    <div class="col-sm-10">
        <input type="number" class="form-control mb-1 @error('file_limit') is-invalid @enderror" name="file_limit"
            value="{{ !isset($data['widget']) ? old('file_limit', 6) : old('file_limit', $data['widget']['content']['file_limit']) }}"
            placeholder="">
        @include('components.field-error', ['field' => 'file_limit'])
    </div>
</div>
