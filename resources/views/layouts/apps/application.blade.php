<!DOCTYPE html>

<html lang="{{ App::getLocale() }}" class="light-style{{ config('cmsConfig.system.template.layout_fixed') == 1 ? ' layout-navbar-fixed layout-fixed' : '' }}">

<head>

    <!-- Meta default -->
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="title" content="{!! isset($title) ? $title.' | ' : '' !!} @yield('title') {!! strip_tags(config('cmsConfig.website.seo.meta_title')) !!}">
    <meta name="description" content="Backend Panel Content Management System">
    <meta content="{{ config('cmsConfig.client.name') }}" name="author">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{!! isset($title) ? $title.' |' : '' !!} @yield('title'){!! strip_tags(config('cmsConfig.website.seo.meta_title')) !!}</title>

    <!-- Open graph -->
    <meta property="og:locale" content="{{ App::getLocale().'_'.Str::upper(App::getLocale()) }}" />
    <meta property="og:url" name="url" content="{{ url()->full() }}">
    <meta property="og:site_name" content="{{ route('login') }}">
    <meta property="og:title" content="{!! isset($title) ? $title.' | ' : '' !!} @yield('title'){!! strip_tags(config('cmsConfig.website.seo.meta_title')) !!}"/>
    <meta property="og:description" content="Backend Panel Content Management System"/>
    <meta property="og:image" content="{{ config('cmsConfig.website.seo.open_graph') }}"/>
    <meta property="og:image:width" content="650" />
    <meta property="og:image:height" content="366" />
    <meta property="og:type" content="website" />

    <link rel="shortcut icon" href="{{ asset('website/favicon/favicon.ico') }}" />
    <meta name="msapplication-TileColor" content="{{ config('cmsConfig.system.template.color') }}">

    <!-- Main font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,700;0,900;1,300;1,400;1,500;1,700&display=swap"
		rel="stylesheet">

    <!-- Icon fonts -->
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/fonts/fontawesome.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/fonts/ionicons.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/fonts/linearicons.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/fonts/open-iconic.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/fonts/pe-icon-7-stroke.css') }}">

	<!-- Core stylesheets -->
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/rtl/bootstrap.css') }}" class="theme-settings-bootstrap-css">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/rtl/appwork.css') }}" class="theme-settings-appwork-css">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/rtl/theme-corporate.css') }}" class="theme-settings-theme-css">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/rtl/colors.css') }}" class="theme-settings-colors-css">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/rtl/uikit.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/template/css/demo.css') }}">

    <!-- Load polyfills -->
	<script src="{{ asset('assets/template/vendor/js/polyfills.js') }}"></script>
	<script>
		document['documentMode'] === 10 && document.write(
			'<script src="https://polyfill.io/v3/polyfill.min.js?features=Intl.~locale.en"><\/script>')
	</script>

	<script src="{{ asset('assets/template/vendor/js/material-ripple.js') }}"></script>
	<script src="{{ asset('assets/template/vendor/js/layout-helpers.js') }}"></script>

    @if (config('cmsConfig.system.template.setting'))
	<!-- Theme settings -->
	<!-- This file MUST be included after core stylesheets and layout-helpers.js in the <head> section -->
	<script src="{{ asset('assets/backend/vendor/js/theme-settings.js') }}"></script>
	<script>
		window.themeSettings = new ThemeSettings({
			cssPath: '../assets/backend/vendor/css/rtl/',
			themesPath: '../assets/backend/vendor/css/rtl/'
		});
	</script>
	@endif

    <!-- Core scripts -->
	<script src="{{ asset('assets/template/vendor/js/pace.js') }}"></script>
	<script src="{{ asset('assets/template/jquery.min.js') }}"></script>
    @yield('jshead')
    @livewireScripts

    <!-- Libs -->
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">

	<!-- Custome Css -->
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/custom/custom.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/fonts/uicons-all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/toastr/toastr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/spinkit/spinkit.css') }}">
    @yield('styles')
    @livewireStyles

</head>

<body @yield('body-attribute')>
    @include('components.impersonation-banner')

    <div class="page-loader">
        <div class="bg-{{ request()->segment(1) == 'admin' ? 'main' : 'primary' }}"></div>
    </div>

    @yield('layout-content')

    <!-- Core scripts -->
	<script src="{{ asset('assets/template/vendor/libs/popper/popper.js') }}"></script>
	<script src="{{ asset('assets/template/vendor/js/bootstrap.js') }}"></script>
	<script src="{{ asset('assets/template/vendor/js/sidenav.js') }}"></script>

	<!-- Libs -->
	<script src="{{ asset('assets/template/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/toastr/toastr.js') }}"></script>
    @yield('scripts')

	<!-- Demo -->
	<script src="{{ asset('assets/template/js/demo.js') }}"></script>

	<!-- switcher -->
	<script src="{{ asset('assets/template/vendor/js/custom/jquery.style.switcher.js') }}"></script>
	<script src="{{ asset('assets/template/vendor/js/custom/js.cookie.js') }}"></script>

    <script>
        // CSRF
        $.ajaxSetup({
           headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           }
        });
    </script>

    @yield('jsbody')
</body>
</html>
