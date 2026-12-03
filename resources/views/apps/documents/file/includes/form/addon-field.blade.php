@if ($data['document']['addon_fields'])
<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('content.label.addon_field')
        </h5>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        @foreach ($data['document']['addon_fields'] as $key => $val)
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                {{
                    $val['type'] == 'checkbox' || $val['type'] == 'radio' || $val['type'] == 'select'
                        ? json_decode($val['value'], true)[0]
                        : $val['value']
                }}
            </label>
            <div class="col-sm-10">
                @switch($val['type'])
                    @case('textarea')
                        <textarea class="form-control text-bolder" name="af_{{ $val['name'] }}" placeholder="{{ $val['value'] }}">{{ isset($data['document_file']) && isset($data['document_file']['addon_fields'][$val['name']]) ? old($val['name'], $data['document_file']['addon_fields'][$val['name']]) : old($val['name']) }}</textarea>
                        @break
                    @case('date')
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control datepicker" name="af_{{ $val['name'] }}"
                                value="{{ isset($data['document_file']) && isset($data['document_file']['addon_fields'][$val['name']]) ? old($val['name'], $data['document_file']['addon_fields'][$val['name']]) : old($val['name'])}}"
                                placeholder="{{ $val['value'] }}"
                            />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fi fi-rr-calendar"></i>
                                </span>
                            </div>
                        </div>
                        @break
                    @case('checkbox')
                        @php
                            $checkbox = json_decode($val['value'], true);
                        @endphp
                        <div class="custom-controls-stacked">
                            @foreach ($checkbox[1] as $keyC => $valC)
                            <label class="custom-control custom-radio">
                                <input type="checkbox" class="custom-control-input"
                                    name="af_{{ $val['name'] }}[{{ $keyC }}]" value="{{ $keyC }}"
                                    {{ isset($data['document_file']) && isset($data['document_file']['addon_fields'][$val['name']][$keyC]) ? ($keyC == $data['document_file']['addon_fields'][$val['name']][$keyC] ? 'checked' : '') : '' }}>
                                <span class="custom-control-label">{{ $valC }}</span>
                            </label>
                            @endforeach
                        </div>
                        @break
                    @case('select')
                        @php
                            $select = json_decode($val['value'], true);
                        @endphp
                        <select class="form-select form-control text-bolder" name="af_{{ $val['name'] }}">
                            <option value="">@lang('global.label.select')</option>
                            @foreach ($select[1] as $keyS => $valS)
                            <option value="{{ $keyS }}"
                                {{ isset($data['document_file']) && isset($data['document_file']['addon_fields'][$val['name']]) ? ($keyS == $data['document_file']['addon_fields'][$val['name']] ? 'selected' : '') : '' }}>
                                {{ $valS }}
                            </option>
                            @endforeach
                        </select>
                        @break
                    @case('radio')
                        @php
                            $radio = json_decode($val['value'], true);
                        @endphp
                        <div class="custom-controls-stacked">
                            @foreach ($radio[1] as $keyR => $valR)
                            <label class="custom-control custom-radio">
                                <input type="radio" class="custom-control-input"
                                    name="af_{{ $val['name'] }}" value="{{ $keyR }}"
                                    {{ isset($data['document_file']) && isset($data['document_file']['addon_fields'][$val['name']]) ? ($keyR == $data['document_file']['addon_fields'][$val['name']] ? 'checked' : '') : '' }}>
                                <span class="custom-control-label">{{ $valR }}</span>
                            </label>
                            @endforeach
                        </div>
                        @break
                    @default
                        <input type="text" class="form-control text-bolder" name="af_{{ $val['name'] }}"
                            value="{{ isset($data['document_file']) && isset($data['document_file']['addon_fields'][$val['name']]) ? old($val['name'], $data['document_file']['addon_fields'][$val['name']]) : old($val['name']) }}"
                            placeholder="{{ $val['value'] }}">
                @endswitch
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
