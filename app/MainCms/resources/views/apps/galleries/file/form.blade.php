@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['file']) ? route('gallery.album.file.store', ['albumId' => $data['album']['id']]) : 
    route('gallery.album.file.update', ['albumId' => $data['album']['id'], 'id' => $data['file']['id']]) }}" 
    method="POST" enctype="multipart/form-data">
    @csrf
    @isset ($data['file'])
        @method('PUT')
        <input type="hidden" name="type" value="{{ $data['file']['type'] }}">
        <input type="hidden" name="image_type" value="{{ $data['file']['image_type'] }}">
        <input type="hidden" name="video_type" value="{{ $data['file']['video_type'] }}">
    @endisset

    <div class="row">
        <div class="col-xl-12">
            @include('components.alert-error')
        </div>
        <div class="col-xl-8">
            @include('apps.galleries.file.includes.form-default')
        </div>
        <div class="col-xl-4">
            @include('apps.galleries.file.includes.form-setting')
            @include('apps.galleries.file.includes.form-custom-field')
        </div>
    </div>
</form>
@endsection

@section('scripts')
{{-- <script src="{{ config('cmsConfig.website.package.tinymce_cdn') }}" referrerpolicy="origin"></script> --}}
<script src="{{ asset('assets/template/vendor/libs/wysiwyg/tinymce.min.js') }}"></script>
@endsection

@section('jsbody')
<script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>

@if (!isset($data['file']))
<script>
    //type
    $('#image_type_form').hide();
    $('#video_type_form').hide();
    
    $('#type').on('change', function() {
        $('#image_type').prop('selectedIndex', ' ');
        $('#video_type').prop('selectedIndex', ' ');
        if (this.value == '0') {
            $('#image_type_form').show();
            $('#video_type_form').hide();

            $('#video_upload').hide();
            $('#video_youtube').hide();
            $('#video_thumbnail').hide();
        }

        if (this.value == '1') {
            $('#image_type_form').hide();
            $('#video_type_form').show();

            $('#image_upload').hide();
            $('#image_filemanager').hide();
            $('#image_url').hide();
        }

        if (this.value == '2') {
            $('#image_type_form').hide();
            $('#video_type_form').hide();

            $('#video_upload').hide();
            $('#video_youtube').hide();
            $('#video_thumbnail').hide();

            $('#image_upload').hide();
            $('#image_filemanager').hide();
            $('#image_url').hide();
        }
    });

    //image type
    $('#image_upload').hide();
    $('#image_filemanager').hide();
    $('#image_url').hide();

    $('#image_type').on('change', function() {

        if (this.value == '0') {
            $('#image_upload').show();
            $('#image_filemanager').hide();
            $('#image_url').hide();
        }

        if (this.value == '1') {
            $('#image_upload').hide();
            $('#image_filemanager').show();
            $('#image_url').hide();
        }

        if (this.value == '2') {
            $('#image_upload').hide();
            $('#image_filemanager').hide();
            $('#image_url').show();
        }
    });

    //video type
    $('#video_upload').hide();
    $('#video_youtube').hide();
    $('#video_thumbnail').hide();

    $('#video_type').on('change', function() {

        if (this.value == '0') {
            $('#video_upload').show();
            $('#video_youtube').hide();
            $('#video_thumbnail').show();
        }

        if (this.value == '1') {
            $('#video_upload').hide();
            $('#video_youtube').show();
            $('#video_thumbnail').show();
        }
    });
</script>    
@endif

<script>
    // size file upload
    $('#size_image').html(formatBytes('{{ config('cmsConfig.system.file.gallery.size') }}'));
    $('#size_video').html(formatBytes('{{ config('cmsConfig.system.file.gallery.size') }}'));
    $('#size_thumbnail').html(formatBytes('{{ config('cmsConfig.system.file.gallery.thumbnail.size') }}'));

    // tab lang
    @if(isset($data['file']) && $data['file']['multiple_lang'])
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

    // file browse
    $(".custom-file-input").on("change", function () {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });

    // filemanager btn
    $('#button-image-clear').click(function() {
        $('#image1').val('');
    });

    // custom field
    $(function()  {

        @if(isset($data['file']) && $data['file']['custom_fields'])
            var no = {{ count($data['file']['custom_fields']) }};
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