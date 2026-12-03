{{-- Control --}}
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

{{-- Options Fields --}}
<div>
    <div class="d-flex justify-content-end">
        <div class="box-btn">
            <button id="add_field" type="button" class="btn btn-sm btn-dark w-icon">
                <i class="fi fi-rr-add"></i>
                <span>Add Option Field</span>
            </button>
        </div>
    </div>

    <hr class="border-light">

    <div id="list_field">
        @if (isset($data['field']) && $data['field']['options'])
        @foreach ($data['field']['options'] as $key => $val)
        <div class="form-group num-list" id="delete-{{ $key }}">
            <div class="input-group">
                <input type="text" class="form-control text-bolder" name="options[]" placeholder="Option Field"
                    value="{{ $val }}" {{ !auth()->user()->hasRole('webdev|super') ? 'readonly' : '' }}>
                <span class="input-group-append">
                    <button class="btn btn-danger" type="button" id="remove_field" data-id="{{ $key }}"><i class="fi fi-rr-cross"></i></button>
                </span>
            </div>
            <hr class="border-light">
        </div>
        @endforeach
        @endif
    </div>
</div>


<script>
    // Add custom field
    $(function()  {
        @if(isset($data['field']) && $data['field']['options'])
            var no = {{ count($data['field']['options']) }};
        @else
            var no = 1;
        @endif

        $("#add_field").click(function() {
            $("#list_field").append(`
                <div class="form-group num-list" id="delete-`+no+`">
                    <div class="input-group">
                        <input type="text" class="form-control text-bolder" name="options[]" placeholder="Option Field"
                        <span class="input-group-append">
                            <button class="btn btn-danger btn-sm" type="button" id="remove_field" data-id="`+no+`"><i class="fi fi-rr-cross"></i></button>
                        </span>
                    </div>
                    <hr class="border-light">
                </div>
            `);

            var noOfColumns = $('.num-list').length;
            var maxNum = 10;
            if (noOfColumns < maxNum) {
                $("#add_field").show();
            } else {
                $("#add_field").hide();
            }

            no++;
        });
    });

    // Remove custom field
    $(document).on('click', '#remove_field', function() {
        var id = $(this).attr("data-id");
        $("#delete-"+id).remove();
    });
</script>
