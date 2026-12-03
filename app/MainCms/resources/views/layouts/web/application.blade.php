<!DOCTYPE html>
<html lang="{{ App::getLocale() }}">

<head>

    <meta charset="utf-8">
    <!-- Chrome for Android theme color -->
    <meta name="theme-color" content="{{ config('cmsConfig.system.template.color') }}" />
    <meta name="title" content="{!! isset($data['meta_title'])
        ? strip_tags($data['meta_title'])
        : strip_tags(config('cmsConfig.website.seo.meta_title')) !!}">
    <meta name="description" content="{!! isset($data['meta_description'])
        ? strip_tags($data['meta_description'])
        : strip_tags(config('cmsConfig.website.seo.meta_description')) !!}">
    <meta name="keywords" content="{!! isset($data['meta_keywords'])
        ? strip_tags($data['meta_keywords'])
        : strip_tags(config('cmsConfig.website.seo.meta_keywords')) !!}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts.web.assets.mapbox-token')

    <title>{{ isset($title) ? $title . ' |' : '' }}
        @yield('title'){{ strip_tags(config('cmsConfig.website.seo.meta_title')) }}</title>

    <!-- Meta -->
    @include('layouts.web.assets.meta-data')
    <!-- Icon -->
    @include('layouts.web.assets.icon')
    <!-- Css -->
    @include('layouts.web.assets.css')
    @yield('styles')
    <!-- jsHead -->
    @include('layouts.web.assets.js-head')
    @yield('jshead')

    {!! config('cmsConfig.website.seo.google_analytic_script') !!}

    {!! config('cmsConfig.website.seo.meta_pixel_script') !!}
</head>

<body @yield('body-attribute')>

    <div id="app">
        @include('layouts.web.components.preload')

        @yield('layout-content')

        <!-- jS -->
        @include('layouts.web.assets.js')
        @yield('scripts')
        <!-- Fonts -->
        @include('layouts.web.assets.font')
        <!-- jsbody-->
        @yield('jsbody')
    </div>

</body>

</html>
