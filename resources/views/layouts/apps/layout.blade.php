@extends('layouts.apps.application')

@section('layout-content')
<!-- Layout wrapper -->
<div class="layout-wrapper layout-{{ config('cmsConfig.system.template.layout') == 3 ? '1 layout-without-sidenav' : config('cmsConfig.system.template.layout') }}">
    <div class="layout-inner">
        @if (config('cmsConfig.system.template.layout') == 2)
        <!-- Layout sidenav -->
        @include('layouts.apps.includes.sidenav')
        <!-- / Layout sidenav -->
        @else
        <!-- Layout navbar -->
        @include('layouts.apps.includes.navbar')
        <!-- / Layout navbar -->
        @endif

        <!-- Layout container -->
        <div class="layout-container">
            @if (config('cmsConfig.system.template.layout') == 1)
            <!-- Layout navbar -->
            @include('layouts.apps.includes.sidenav')
            <!-- / Layout navbar -->
            @endif

            @if (config('cmsConfig.system.template.layout') == 2)
            <!-- Layout navbar -->
            @include('layouts.apps.includes.navbar')
            <!-- / Layout navbar -->
            @endif

            <!-- Layout content -->
            <div class="layout-content">

                @if (config('cmsConfig.system.template.layout') == 3)
                <!-- Layout sidenav -->
                @include('layouts.apps.includes.sidenav')
                <!-- / Layout sidenav -->
                @endif

                <!-- Content -->
                <div class="container-fluid flex-grow-1 container-p-y pb-0">
                    @include('components.breadcrumbs')
                    
                    @yield('content')
                </div>

                <!-- Layout footer -->
                @include('layouts.apps.includes.footer')
                <!-- / Layout footer -->
            </div>
            <!-- Layout content -->
        </div>
        <!-- / Layout container -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-sidenav-toggle"></div>
</div>
@endsection