@extends('layouts.web.application')

@section('layout-content')
    @include('layouts.web.includes.header')
    <main id="section-main">
        @yield('content')
    </main>
    @include('layouts.web.includes.footer')
@endsection
