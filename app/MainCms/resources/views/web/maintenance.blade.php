@extends('layouts.errors.layout')

@section('title', __('home.maintenance.name').' | ')

@section('content')
<div class="container px-0" style="padding-top: 200px;">
	<h1 class="text-center font-weight-bolder pt-5">@lang('home.maintenance.name')</h1>
    <h2 class="text-center">
		@lang('home.maintenance.title')
    </h2>
    <div class="text-center text-muted text-big mx-auto mt-3" style="max-width: 500px;">
        @lang('home.maintenance.description')
    </div>
</div>
@endsection