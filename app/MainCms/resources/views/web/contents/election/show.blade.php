@extends(($data['memberArea'] ?? false) ? 'layouts.apps.layout' : 'layouts.web.layout')

@section('styles')
    @include('web.contents.election.styles')
@endsection

@section('content')
    @yield('election-overview')
    @include('web.contents.election.ballot')
@endsection

@section('jsbody')
    @include('web.contents.election.ballot-script')
@endsection
