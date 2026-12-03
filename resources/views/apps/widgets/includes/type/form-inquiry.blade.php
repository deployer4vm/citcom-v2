{{-- moduleable --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('inquiry.name')
    </label>
    <div class="col-sm-10">
        @if(isset($data['widget']) && $data['widget']['type'] == 'inquiry')
        <input type="hidden" name="moduleable_id" value="{{ $data['widget']['moduleable_id'] }}">
        <input id="moduleable" type="text" class="form-control text-bolder mb-1" value="{!! $data['widget']['moduleable']->fieldLang()['name'] !!}" readonly>
        @endif
        <select id="moduleable_id" class="form-control text-bolder select-autocomplete" name="moduleable_id">
            <option value="" disabled selected>-- @lang('global.label.select') --</option>
        </select>
        @include('components.field-error', ['field' => 'moduleable_id'])
    </div>
</div>