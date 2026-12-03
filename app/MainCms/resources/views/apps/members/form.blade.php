@extends('layouts.apps.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/select2/select2.css') }}">
@endsection

@section('content')
    <form
        action="{{ !isset($data['member'])
            ? route('member.store', $queryParam)
            : route('member.update', ['id' => $data['member']['id']], $queryParam) }}"
        method="POST" enctype="multipart/form-data">
        @csrf
        @isset($data['member'])
            @method('PUT')
        @endisset

        <div class="row">
            <div class="col-md-8">
                @include('apps.members.includes.form-default')
                @include('apps.members.includes.form-person')
                @include('apps.members.includes.form-seo')
            </div>
            <div class="col-md-4">
                @if (!isset($data['member']))
                    @include('apps.members.includes.form-account')
                @endif
                @include('apps.members.includes.form-config')
                @include('apps.members.includes.form-setting')
                @include('apps.members.includes.form-custom-field')
            </div>
        </div>
        <div class="d-flex justify-content-center" style="position: sticky; bottom: 0;">
            @include('apps.members.includes.form-save')
        </div>
    </form>
@endsection

@section('scripts')
    {{-- <script src="{{ config('cmsConfig.website.package.tinymce_cdn') }}" referrerpolicy="origin"></script> --}}
    <script src="{{ asset('assets/template/vendor/libs/wysiwyg/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>
    <script>
        // tab lang
        @if (isset($data['member']) && $data['member']['multiple_lang'])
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

        // toggle password
        $(".toggle-password, .toggle-password-confirmation").click(function() {
            $(this).toggleClass("fi-rr-eye fi-rr-eye-crossed");

            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
                input.attr("type", "text");
                $(this).attr('title', '@lang('user.label.hide_password')');
            } else {
                input.attr("type", "password");
                $(this).attr('title', '@lang('user.label.show_password')');
            }
        });

        // file browse
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        // size file upload
        $('#size-file').html(formatBytes('{{ config('cmsConfig.system.file.member.size') }}'));

        // select2
        $(function() {
            $('.select2').select2();
        });

        // custom field
        $(function() {

            @if (isset($data['member']) && $data['member']['custom_fields'])
                var no = {{ count($data['member']['custom_fields']) }};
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

        // person
        $(document).ready(function() {
            const maxNum = 2;
            let no = $('.num-list-person').length + 1;

            function updateAddButtonVisibility() {
                $('#add_person').toggle($('.num-list-person').length < maxNum);
            }

            function renumberPersons() {
                $('.num-list-person').each(function(index) {
                    const newIndex = index + 1;
                    $(this).attr('id', 'delete-' + newIndex);
                    $(this).find('label').text('Person ' + newIndex);
                    $(this).find('input, button').each(function() { // Updated selector to include button
                        if ($(this).attr('name')) {
                            const name = $(this).attr('name');
                            const newName = name.replace(/\d+/, newIndex);
                            $(this).attr('name', newName);
                        }
                        if ($(this).hasClass('remove-person')) { // Updated class check
                            $(this).data('id', newIndex);
                        }
                    });
                });
                no = $('.num-list-person').length + 1;
            }

            $('#add_person').click(function() {
                if ($('.num-list-person').length < maxNum) {
                    $('#list_person').append(`
            <div class="form-group num-list-person" id="delete-${no}">
                <label class="form-label">Person ${no}</label>
                <div class="input-group">
                    <input type="text" class="form-control text-bolder" name="c_level_others[${no}][name]" placeholder="C-Level Name">
                    <span class="input-group-append">
                        <button class="btn btn-danger btn-sm remove-person" type="button" data-id="${no}"><i class="fi fi-rr-cross"></i></button>
                    </span>
                </div>
                <input type="text" class="form-control text-bolder" name="c_level_others[${no}][position]" placeholder="C-Level Position">
                <input type="text" class="form-control text-bolder" name="c_level_others[${no}][email]" placeholder="C-Level Email">
                <input type="text" class="form-control text-bolder" name="c_level_others[${no}][phone]" placeholder="C-Level Phone">
            </div>
        `);
                    no++;
                    updateAddButtonVisibility();
                }
            });

            $(document).on('click', '.btn-danger', function() { // Updated selector to .btn-danger
                const id = $(this).closest('.num-list-person').attr('id').replace('delete-',
                    ''); // Get the id and extract the number
                $('#delete-' + id).remove();
                renumberPersons();
                updateAddButtonVisibility();
            });

            updateAddButtonVisibility();


            // Province and City handling
            function fetchCities(provinceId, selectedCityId = null) {
                $.ajax({
                    url: `/city/${provinceId}`,
                    method: "GET",
                    success: function(data) {
                        let cityOptions = '<option value="">-- Select --</option>';
                        $.map(data, function(value) {
                            cityOptions +=
                                `<option value="${value.id}" ${selectedCityId == value.id ? 'selected' : ''}>${value.name}</option>`;
                        });
                        $("#city_id").html(cityOptions);
                    },
                });
            }

            $('#province_id').change(function() {
                const provinceId = $(this).val();
                if (provinceId) {
                    fetchCities(provinceId);
                } else {
                    $("#city_id").html('<option value="">-- Select --</option>');
                }
            });

            @if (isset($data['member']) && $data['member']['province_id'])
                fetchCities({{ $data['member']['province_id'] }}, {{ $data['member']['city_id'] }});
            @elseif (old('province_id'))
                fetchCities({{ old('province_id') }}, {{ old('city_id') }});
            @endif
        });

        @if (!auth()->user()->hasRole('webdev|super'))
            $('.hide-form').hide();
        @endif
    </script>

    {{-- @include('includes.tinymce-fm') --}}
    @include('components.toastr')
@endsection
