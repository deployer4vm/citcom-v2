@extends('layouts.web.layout')

@section('body-attribute')
{{-- attribute body jika tiap halaman memiliki attribute tag body yang berbeda, jika sama tidak dibutuhkan --}}

@endsection

@section('styles')
{{-- css tambahan per halaman --}}

@endsection

@section('jshead')
{!! $recaptcha ? htmlScriptTagJsApi() : '' !!}
@endsection

@section('content')

@endsection

@section('scripts')
{{-- scripts tambahan per halaman --}}

@endsection

@section('jsbody')
{{-- js tambahan per halaman --}}

@endsection