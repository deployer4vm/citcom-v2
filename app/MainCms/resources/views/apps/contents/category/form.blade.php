@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['category']) ? route('content.section.category.store', ['sectionId' => $data['section']['id']]) : 
    route('content.section.category.update', ['sectionId' => $data['section']['id'], 'id' => $data['category']['id']]) }}" 
    method="POST">
    @csrf
    @isset ($data['category'])
        @method('PUT')
    @endisset

    <div class="row">
        <div class="col-md-8">
            @include('apps.contents.category.includes.form-default')
            @include('apps.contents.category.includes.form-seo')
            @include('apps.contents.category.includes.form-config')
        </div>
        <div class="col-md-4">
            @include('apps.contents.category.includes.form-setting')
            @include('apps.contents.category.includes.form-custom-field')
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
    @if(isset($data['category']) && $data['category']['multiple_lang'])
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

    // template
    @if(isset($data['category']))
        @if($data['category']['detail'])
            $(".template").show();
        @else
            $(".template").hide();
        @endif
    @else
        @if($data['section']['config']['category_detail'])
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

        @if(isset($data['category']) && $data['category']['custom_fields'])
            var no = {{ count($data['category']['custom_fields']) }};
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