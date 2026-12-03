@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-material-datetimepicker/bootstrap-material-datetimepicker.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['document_file']) ? route('document.file.store', ['documentId' => $data['document']['id']]) :
    route('document.file.update', ['documentId' => $data['document']['id'], 'id' => $data['document_file']['id']]) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
    @isset ($data['document_file'])
        @method('PUT')
    @endisset

    <div class="row">
        <div class="col-md-8">
            @include('apps.documents.file.includes.form.type')
            @include('apps.documents.file.includes.form.content')
            @include('apps.documents.file.includes.form.addon-field')
            @component('apps.documents.file.includes.form.config', [
                'data' => isset($data['document_file']) ? $data['document_file'] : null,
                'default' => $data['document']['config']
            ])

            @endcomponent
        </div>
        <div class="col-md-4">
            @include('apps.documents.file.includes.form.setting')
        </div>
    </div>
</form>
@endsection

@section('scripts')
{{-- <script src="{{ config('cmsConfig.website.package.tinymce_cdn') }}" referrerpolicy="origin"></script> --}}
<script src="{{ asset('assets/template/vendor/libs/wysiwyg/tinymce.min.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/moment/moment.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/bootstrap-material-datetimepicker/bootstrap-material-datetimepicker.js') }}"></script>
@endsection

@section('jsbody')
<script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>
<script>
    // tab lang
    @if(isset($data['document_file']) && $data['document_file']['multiple_lang'])
        $(".tab_lang").show();
    @else
        $(".tab_lang").hide();
    @endif

    // datepicker
    $( ".datepicker" ).datepicker({
        format: 'yyyy-mm-dd',
        todayHighlight: true,
    });

    $("#multiple_lang").change(function() {
        if (this.checked) {
            $(".tab_lang").show();
        } else {
            $(".tab_lang").hide();
        }
    });

    // is youtube
    @if(isset($data['document_file']) && $data['document_file']['is_youtube'])
        $('#youtube_id').show();
        $('#files').hide();
    @else
        $('#youtube_id').hide();
        $('#files').show();
    @endif

    // datetime
    $('.datetime-picker').bootstrapMaterialDatePicker({
        date: true,
        shortTime: false,
        format: 'YYYY-MM-DD HH:mm'
    });

    $('#is_youtube').change(function() {
        if (this.checked) {
            $('#youtube_id').show();
            $('#files').hide();
        } else {
            $('#youtube_id').hide();
            $('#files').show();
        }
    });

    // filemanager btn
    $('#button-image-clear').click(function() {
        $('#image1').val('');
    });
    $('#button-image2-clear').click(function() {
        $('#image2').val('');
    });

    @if (!auth()->user()->hasRole('webdev|super'))
        $('.hide-form').hide();
    @endif
</script>

@include('includes.fm-button')
@include('includes.tinymce-fm')
@include('components.toastr')
@endsection
