@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['inquiry']) ? route('inquiry.store', $queryParam) : 
    route('inquiry.update', array_merge(['id' => $data['inquiry']['id']], $queryParam)) }}" 
    method="POST">
    @csrf
    @isset ($data['inquiry'])
        @method('PUT')
        <input type="hidden" name="url_id" value="{{ $data['inquiry']['indexUrl']['id'] }}">
    @endisset

    <div class="row">
        <div class="col-xl-8">
            @include('apps.inquiries.includes.form-default')
            @include('apps.inquiries.includes.form-seo')
            @include('apps.inquiries.includes.form-config')
        </div>
        <div class="col-xl-4">
            @include('apps.inquiries.includes.form-setting')
            @include('apps.inquiries.includes.form-email')
            @include('apps.inquiries.includes.form-custom-field')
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
    @if(isset($data['inquiry']) && $data['inquiry']['multiple_lang'])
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

    // filemanager btn
    $('#button-image-clear').click(function() {
        $('#image1').val('');
    });
    $('#button-image-clear2').click(function() {
        $('#image2').val('');
    });

    // mail sender
    @if(isset($data['inquiry']))
        @if($data['inquiry']['config']['send_mail_sender'])
            $(".checked-mail-sender").show();
        @else
            $(".checked-mail-sender").hide();
        @endif
    @else
        $(".checked-mail-sender").hide();
    @endif

    $("#send_mail_sender").change(function() {
        if (this.checked) {
            $(".checked-mail-sender").show();
        } else {
            $(".checked-mail-sender").hide();
        }
    });

    // form
    @if(isset($data['inquiry']))
        @if($data['inquiry']['config']['show_form'])
            $(".checked-form").show();
        @else
            $(".checked-form").hide();
        @endif
    @else
        $(".checked-form").hide();
    @endif

    $("#show_form").change(function() {
        if (this.checked) {
            $(".checked-form").show();
        } else {
            $(".checked-form").hide();
        }
    });

    // map
    @if(isset($data['inquiry']))
        @if($data['inquiry']['config']['show_map'])
            $(".checked-map").show();
        @else
            $(".checked-map").hide();
        @endif
    @else
        $(".checked-map").hide();
    @endif

    $("#show_map").change(function() {
        if (this.checked) {
            $(".checked-map").show();
        } else {
            $(".checked-map").hide();
        }
    });

    // custom field
    $(function()  {

        @if(isset($data['inquiry']) && $data['inquiry']['custom_fields'])
            var no = {{ count($data['inquiry']['custom_fields']) }};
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