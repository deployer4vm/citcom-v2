<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}" class="">

<head>

    <!-- Meta default -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge,chrome=1">
    <meta name="title" content="{{ isset($title) ? $title : config('cmsConfig.client.name') }}">
    <meta name="description" content="website error">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ config('cmsConfig.client.name') }}</title>

    <meta name="robots" content="index,follow" />
    <meta name="googlebot" content="index,follow" />
    <meta name="revisit-after" content="2 days" />
    <meta name="author" content="{{ config('cmsConfig.system.developer.name') }}">
    <meta name="expires" content="never" />

    <meta name="google-site-verification" content="{!! config('cmsConfig.website.seo.google_verification') !!}" />
    <meta name="p:domain_verify" content="{!! config('cmsConfig.website.seo.domain_verification') !!}"/>

    <!-- Open Graph -->
    <meta property="og:locale" content="{{ config('app.faker_locale') }}" />
    <meta property="og:site_name" content="{{ route('home') }}">
    <meta property="og:title" content="{!! isset($data['meta_title']) ? strip_tags($data['meta_title']) : strip_tags(config('cmsConfig.website.seo.meta_title')) !!}"/>
    <meta property="og:url" name="url" content="{{ url()->full() }}">
    <meta property="og:description" content="{!! isset($data['meta_description']) ? $data['meta_description'] : config('cmsConfig.website.seo.meta_description') !!}"/>
    <meta property="og:image" content="{!! isset($data['cover']) ? asset($data['cover']) : config('cmsConfig.website.seo.open_graph') !!}"/>
    <meta property="og:type" content="website" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{!! isset($data['meta_title']) ? strip_tags($data['meta_title']) : strip_tags(config('cmsConfig.website.seo.meta_title')) !!}">
    <meta name="twitter:site" content="{{ url()->full() }}">
    <meta name="twitter:creator" content="{!! isset($data['creator']) ? $data['creator'] : 'Administrator Web' !!}">
    <meta name="twitter:description" content="{!! isset($data['meta_description']) ? strip_tags($data['meta_description']) : strip_tags(config('cmsConfig.website.seo.meta_description')) !!}">
    <meta name="twitter:image" content="{!! isset($data['cover']) ? asset($data['cover']) : config('cmsConfig.website.seo.open_graph') !!}">

    <link rel="canonical" href="{{ url()->full() }}" />
    
    <!-- Web Application Manifest -->
    <link rel="manifest" href="{{ asset('website/favicon/manifest.json') }}">

    <!-- Icon -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('website/favicon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('website/favicon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('website/favicon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('website/favicon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('website/favicon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('website/favicon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('website/favicon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('website/favicon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('website/favicon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('website/favicon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('website/favicon/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('website/favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('website/favicon/favicon-16x16.png') }}">

    <!-- Tile for Win8 -->
    <meta name="msapplication-TileImage" content="{{ asset('website/favicon/ms-icon-144x144.png') }}">
    <meta name="msapplication-TileColor" content="{{ config('cmsConfig.system.template.color') }}">

    <!-- Main font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900" rel="stylesheet">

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
    <script>document['documentMode']===10&&document.write('<script src="https://polyfill.io/v3/polyfill.min.js?features=Intl.~locale.en"><\/script>')</script>

    <!-- Layout helpers -->
    <script src="{{ asset('assets/template/vendor/js/layout-helpers.js') }}"></script>

    <!-- Core scripts -->
    <script src="{{ asset('assets/template/vendor/js/pace.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <!-- `perfect-scrollbar` library required by SideNav plugin -->
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/css/custom/custom.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/template/vendor/fonts/uicons-all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/errors/css/error.css') }}">
    @yield('styles')

    {!! config('cmsConfig.website.seo.google_analytic_script') !!}

    {!! config('cmsConfig.website.seo.meta_pixel_script') !!}
</head>

<body>

    @yield('layout-content')

    <!-- Core scripts -->
    <script src="{{ asset('assets/template/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/js/sidenav.js') }}"></script>

    <!-- `perfect-scrollbar` library required by SideNav plugin -->
    <script src="{{ asset('assets/template/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    @yield('scripts')
    <script src="{{ asset('assets/template/js/demo.js') }}"></script>
    @yield('jsbody')

</body>