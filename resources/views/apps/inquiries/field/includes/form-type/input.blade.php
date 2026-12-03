{{-- control --}}
<div class="form-group row">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('inquiry.field.data.field_name.data_type.form_control')
    </label>
    <div class="col-sm-10">
        <select name="data_type[form_control]" id="form_control" class="form-control text-bolder">
            @foreach ($data['field_type']['form_control'] as $key => $item)
            <option value="{{ $key }}" {{ !isset($data['field']) ? (old('data_type.form_control') == $key ? 'selected' : '') :
                    (old('data_type.form_control', $data['field']['data_type']['form_control']) == $key ? 'selected' : '') }}>
                {{ $item }}
            </option>
            @endforeach
        </select>
    </div>
</div>

{{-- type --}}
<div class="form-group row" id="form_type">
    <label class="col-form-label col-sm-2 text-sm-right">
        @lang('inquiry.field.data.field_name.data_type.form_type')
    </label>
    <div class="col-sm-10">
        <select name="data_type[form_type]" class="form-control text-bolder">
            @foreach ($data['field_type']['form_type'] as $key => $item)
            <option value="{{ $key }}" {{ !isset($data['field']) ? (old('data_type.form_type') == $key ? 'selected' : '') :
                    (old('data_type.form_type', $data['field']['data_type']['form_type']) == $key ? 'selected' : '') }}>
                {{ $item }}
            </option>
            @endforeach
        </select>
    </div>
</div>

<script>
    @if(isset($data['field']))
        @if($data['field']['data_type']['form_control'] == 'text')
            $("#form_type").show();
        @else
            $("#form_type").hide();
        @endif
    @else
        $("#form_type").show();
    @endif

    $("#form_control").change(function() {
        var val = $(this).val();
        if (val == 'text') {
            $("#form_type").show();
        } else {
            $("#form_type").hide();
        }
    });
</script>
