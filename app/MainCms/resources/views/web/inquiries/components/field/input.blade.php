<div class="{{ $field['properties']['class'] }}">
    <div class="flex flex-col">
        <label class="form-label">
            {!! $field->fieldLang()['label'] !!}
            @if ($field['validation']['required'])
            <span class="text-red-500">*</span>
            @endif
        </label>
        @switch($field['data_type']['form_control'])
            @case('textarea')
                <textarea name="{{ $field['name'] }}" rows="3" class="form-input" placeholder="{{ $field->fieldLang()['placeholder'] }}" data-lenis-prevent>{{ old($field['name'] ) }}</textarea>
                @break
            @default
            <input type="{{ $field['data_type']['form_type'] }}" 
                name="{{ $field['name'] }}" class="form-input" value="{{ old($field['name'] ) }}"
                placeholder="{{ $field->fieldLang()['placeholder'] }}">
        @endswitch
        @if ($errors->has($field['name']))
            <div style="color: red;">
                {!! $errors->first($field['name']) !!}
            </div>
        @endif
    </div>
</div>