<div class="card hide-form">
    <div class="card-header">
        <h5 class="my-2">
            @lang('content.label.addon_field')
        </h5>
        <div class="box-btn">
            <button type="button" id="add_addon_field" class="btn btn-dark btn-sm w-icon"
                title="lang('content.section.form.action.add')">
                <i class="fi fi-rr-add"></i>
                <span>@lang('content.section.form.action.add')</span>
            </button>
        </div>
    </div>
    <div class="card-body">
        <p>Checbox field caption format (JSON) : ["Field Caption",{"OPTION_VALUE1":"Option caption
            1","OPTION_VALUE2":"Option caption 2"}]</p>
    </div>
    <hr class="border-light m-0">

    <div class="table-responsive">
        <table class="table table-borderles">
            <thead>
                <tr>
                    <th>NAME</th>
                    <th>TYPE</th>
                    <th>VALUE</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="list_addon_field">
                @if (isset($data['document']) && $data['document']['addon_fields'])
                    @foreach ($data['document']['addon_fields'] as $key => $val)
                        <tr class="num-addon-list" id="delete-addon-{{ $key }}">
                            <td>
                                <div class="form-group">
                                    <input type="text" class="form-control text-bolder" name="af_name[]"
                                        placeholder="name" value="{{ $val['name'] }}"
                                        {{ !Auth::user()->hasRole('super') ? 'readonly' : '' }}>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <select class="form-control text-bolder" name="af_type[]" data-style="btn-default">
                                        @foreach (config('cmsConfig.module.content.addon_field') as $keyT => $valT)
                                            <option value="{{ $keyT }}"
                                                {{ $keyT == $val['type'] ? 'selected' : '' }}>
                                                {{ $valT }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <textarea class="form-control text-bolder" name="af_value[]" placeholder="value">{{ $val['value'] }}</textarea>
                                </div>
                            </td>
                            <td style="width: 30px;">
                                <button type="button" class="btn icon-btn btn-danger" id="remove_addon_field"
                                    data-id="{{ $key }}"><i class="fi fi-rr-cross"></i></button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <script>
        // tab lang
        @if (isset($data['document']) && $data['document']['multiple_lang'])
            $(".tab_lang").show();
        @else
            $(".tab_lang").hide();
        @endif

        $("#multiple_lang").change(function() {
            if (this.checked) {
                $(".tab_lang").show();
            } else {
                $(".tab_lang").hide();
            }
        });

        // addon field
        $(function() {
            @if (isset($data['document']) && $data['document']['addon_fields'])
                var no = {{ count($data['document']['addon_fields']) }};
            @else
                var no = 1;
            @endif
            $("#add_addon_field").click(function() {
                $("#list_addon_field").append(`
                    <tr class="num-addon-list" id="delete-addon-` + no + `">
                        <td>
                            <div class="form-group">
                                <input type="text" class="form-control text-bolder" name="af_name[]" placeholder="name">
                            </div>
                        </td>
                        <td>
                            <div class="form-group">
                                <select class="form-control text-bolder" name="af_type[]" data-style="btn-default">
                                    @foreach (config('cmsConfig.module.content.addon_field') as $keyT => $valueT)
                                        <option value="{{ $keyT }}">
                                            {{ $valueT }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </td>
                        <td>
                            <div class="form-group">
                                <textarea class="form-control text-bolder" name="af_value[]" placeholder="value"></textarea>
                            </div>
                        </td>
                        <td style="width: 30px;">
                            <button type="button" class="btn icon-btn btn-danger" id="remove_addon_field" data-id="` +
                    no + `"><i class="fi fi-rr-cross"></i></button>
                        </td>
                    </tr>
                `);

                var noOfColumns = $('.num-addon-list').length;
                var maxNum = 10;
                if (noOfColumns < maxNum) {
                    $("#add_addon_field").show();
                } else {
                    $("#add_addon_field").hide();
                }

                no++;
            });

        });

        // remove addon field
        $(document).on('click', '#remove_addon_field', function() {
            var id = $(this).attr("data-id");
            $("#delete-addon-" + id).remove();
        });

        // template
        @if (isset($data['document']))
            @if ($data['document']['detail'])
                $(".template").show();
            @else
                $(".template").hide();
            @endif
        @else
            $(".template").show();
        @endif

        $("#detail").change(function() {
            if (this.checked) {
                $(".template").show();
            } else {
                $(".template").hide();
            }
        });

        // filemanager btn
        $('#button-image-clear').click(function() {
            $('#image1').val('');
        });
        $('#button-image-clear2').click(function() {
            $('#image2').val('');
        });

        // custom field
        $(function() {

            @if (isset($data['document']) && $data['document']['custom_fields'])
                var no = {{ count($data['document']['custom_fields']) }};
            @else
                var no = 1;
            @endif

            $("#add_field").click(function() {
                $("#list_field").append(`
                    <div class="form-group num-list" id="delete-` + no + `">
                        <label class="form-label">Field</label>
                        <div class="input-group">
                            <input type="text" class="form-control text-bolder" name="cf_name[]" placeholder="name">
                            <span class="input-group-append">
                                <button class="btn btn-danger btn-sm" type="button" id="remove_field" data-id="` + no + `"><i class="fi fi-rr-cross"></i></button>
                            </span>
                        </div>
                        <textarea class="form-control text-bolder mt-2" name="cf_value[]" placeholder="value"></textarea>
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

        // remove custom field
        $(document).on('click', '#remove_field', function() {
            var id = $(this).attr("data-id");
            $("#delete-" + id).remove();
        });

        @if (!auth()->user()->hasRole('webdev|super'))
            $('.hide-form').hide();
        @endif
    </script>
</div>
