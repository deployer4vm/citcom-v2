@extends('layouts.errors.layout')

@section('title', __('alert.error.503.caption'))

@section('content')
<div class="container px-0" style="padding-top: 200px;">
	<h1 class="text-center font-weight-bolder pt-5">503</h1>
    <h2 class="text-center">
		@lang('alert.error.503.caption')
    </h2>
    <div class="text-center text-muted text-big mx-auto mt-3" style="max-width: 500px;">
		@lang('alert.error.503.description')

		<div class="mt-4">
			<button type="button" onClick="goBack()" class="btn btn-secondary w-icon mr-4" title="@lang('global.button.back')">
				<i class="fi fi-rr-arrow-left mr-2"></i> @lang('global.button.back')
			</button>
			<a href="{{ route('home') }}" class="btn btn-dark w-icon mr-4" title="@lang('home.name')">
				<i class="fi fi-rr-home mr-2"></i> @lang('home.name')
			</a>
		</div>
    </div>
</div>
@endsection

@section('jsbody')
<script>
    function goBack() {
      window.history.back();
    }
</script>
@endsection