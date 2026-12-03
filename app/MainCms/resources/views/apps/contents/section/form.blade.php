@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['section']) ? route('content.section.store', $queryParam) : 
    route('content.section.update', array_merge(['id' => $data['section']['id']], $queryParam)) }}" 
    method="POST">
    @csrf
    @isset ($data['section'])
        @method('PUT')
        <input type="hidden" name="url_id" value="{{ $data['section']['indexUrl']['id'] }}">
    @endisset

    <div class="row">
        <div class="col-md-8">
            @include('apps.contents.section.includes.form-default')
            @include('apps.contents.section.includes.form-election')
            @include('apps.contents.section.includes.form-addon-field')
            @include('apps.contents.section.includes.form-seo')
            @include('apps.contents.section.includes.form-config')
        </div>
        <div class="col-md-4">
            @include('apps.contents.section.includes.form-setting')
            @include('apps.contents.section.includes.form-custom-field')
        </div>
    </div>
</form>
@endsection

@section('scripts')
{{-- <script src="{{ config('cmsConfig.website.package.tinymce_cdn') }}" referrerpolicy="origin"></script> --}}
<script src="{{ asset('assets/template/vendor/libs/wysiwyg/tinymce.min.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
@endsection

@section('jsbody')
<script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>
<script>
    // tab lang
    @if(isset($data['section']) && $data['section']['multiple_lang'])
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
    $(function()  {

        @if(isset($data['section']) && $data['section']['addon_fields'])
            var no = {{ count($data['section']['addon_fields']) }};
        @else
            var no = 1;
        @endif
        $("#add_addon_field").click(function() {
            $("#list_addon_field").append(`
                <tr class="num-addon-list" id="delete-addon-`+no+`">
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
                        <button type="button" class="btn icon-btn btn-danger" id="remove_addon_field" data-id="`+no+`"><i class="fi fi-rr-cross"></i></button>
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
        $("#delete-addon-"+id).remove();
    });

    // template
    @if(isset($data['section']))
        @if($data['section']['detail'])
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
    $(function()  {

        @if(isset($data['section']) && $data['section']['custom_fields'])
            var no = {{ count($data['section']['custom_fields']) }};
        @else
            var no = 1;
        @endif

        $("#add_field").click(function() {
            $("#list_field").append(`
                <div class="form-group num-list" id="delete-`+no+`">
                    <label class="form-label">Field</label>
                    <div class="input-group">
                        <input type="text" class="form-control text-bolder" name="cf_name[]" placeholder="name">
                        <span class="input-group-append">
                            <button class="btn btn-danger btn-sm" type="button" id="remove_field" data-id="`+no+`"><i class="fi fi-rr-cross"></i></button>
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
        $("#delete-"+id).remove();
    });
    
    @if (!auth()->user()->hasRole('webdev|super'))
        $('.hide-form').hide();
    @endif
</script>

@include('includes.fm-button')
@include('includes.tinymce-fm')
@include('components.toastr')
@endsection
