@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/select2/select2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-material-datetimepicker/bootstrap-material-datetimepicker.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['post']) ? route('content.section.post.store', ['sectionId' => $data['section']['id']]) : 
    route('content.section.post.update', ['sectionId' => $data['section']['id'], 'id' => $data['post']['id']]) }}" 
    method="POST" enctype="multipart/form-data">
    @csrf
    @isset ($data['post'])
        @method('PUT')
    @endisset

    <div class="row">
        <div class="col-md-8">
            @include('apps.contents.post.includes.form-default')
            @include('apps.contents.post.includes.form-addon-field')
            @include('apps.contents.post.includes.form-seo')
            @include('apps.contents.post.includes.form-config')
        </div>
        <div class="col-md-4">
            @include('apps.contents.post.includes.form-setting')
            @include('apps.contents.post.includes.form-custom-field')
        </div>
    </div>
</form>
@endsection

@section('scripts')
{{-- <script src="{{ config('cmsConfig.website.package.tinymce_cdn') }}" referrerpolicy="origin"></script> --}}
<script src="{{ asset('assets/template/vendor/libs/wysiwyg/tinymce.min.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/moment/moment.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/bootstrap-material-datetimepicker/bootstrap-material-datetimepicker.js') }}"></script>
@endsection

@section('jsbody')
<script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>
<script>
    // tab lang
    @if(isset($data['post']) && $data['post']['multiple_lang'])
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

    // select2
    $(function () {
        $('.select2').select2();
    });

    // datepicker
    $( ".datepicker" ).datepicker({
        format: 'yyyy-mm-dd',
        todayHighlight: true,
    });

    // datetime
    $('.datetime-picker').bootstrapMaterialDatePicker({
        date: true,
        shortTime: false,
        format: 'YYYY-MM-DD HH:mm'
    });

    // publish
    @if(isset($data['post']))
        @if($data['post']['publish'])
            $(".publish_time").show();
        @else
            $(".publish_time").hide();
        @endif
    @else
        $(".publish_time").show();
    @endif

    $("#publish").change(function() {
        if (this.checked) {
            $(".publish_time").show();
        } else {
            $(".publish_time").hide();
        }
    });

     // file browse
     $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });

    // template
    @if(isset($data['post']))
        @if($data['post']['detail'])
            $(".template").show();
        @else
            $(".template").hide();
        @endif
    @else
        @if($data['section']['config']['post_detail'])
            $(".template").show();
        @else
            $(".template").hide();
        @endif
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

        @if(isset($data['post']) && $data['post']['custom_fields'])
            var no = {{ count($data['post']['custom_fields']) }};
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
@role('webdev|super|admin')
    @include('includes.tinymce-fm')
@else
    @include('includes.tinymce')
@endrole
@include('components.toastr')
@endsection