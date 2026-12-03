@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['field']) ? route('inquiry.field.store', ['inquiryId' => $data['inquiry']['id'], 'type' => $data['type']]) :
    route('inquiry.field.update', ['inquiryId' => $data['inquiry']['id'], 'type' => $data['type'], 'id' => $data['field']['id']]) }}"
    method="POST">
    @csrf
    @isset ($data['field'])
        @method('PUT')
    @endisset

    <div class="row">
        <div class="col-xl-8">
            @include('apps.inquiries.field.includes.form-default')
        </div>
        <div class="col-xl-4">
            @include('apps.inquiries.field.includes.form-setting')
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
<script>
    // tab lang
    @if(isset($data['field']) && $data['field']['multiple_lang'])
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

    @if (!auth()->user()->hasRole('webdev|super'))
        $('.hide-form').hide();
    @endif
</script>

@include('includes.tinymce-fm')
@include('components.toastr')
@endsection
