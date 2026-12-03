@extends('layouts.errors.application')

@section('layout-content')
<div class="layout-wrapper layout-1 layout-without-sidenav">
    <div class="layout-inner">
        <!-- Layout navbar -->
        <nav class="layout-navbar navbar navbar-expand align-items-lg-center container-p-x" id="layout-navbar">
            <div class="navbar-brand app-brand demo d-lg-none py-0 mr-4">
                <div class="layout-sidenav-toggle navbar-nav align-items-lg-center mr-auto">
                    <a class="nav-item nav-link" href="javascript:void(0)">
                        <i class="ion ion-md-menu align-middle"></i>
                    </a>
                </div>
                <span class="app-brand-logo demo">
                    <img src="{{ asset(config('cmsConfig.system.file.config.logo.file')) }}" alt="">
                </span>
            </div>
        </nav>
        <!-- / Layout navbar -->

        <!-- Layout container -->
        <div class="layout-container">
            <!-- Layout content -->
            <div class="layout-content">
                <!-- Content -->
                <div class="container-fluid flex-grow-1 container-p-y px-0 pb-0">
                    @yield('content')
                </div>
                <!-- / Content -->

                <!-- Layout footer -->
                <nav class="layout-footer footer bg-footer-theme">
                    <div class="container-fluid d-flex flex-wrap justify-content-between text-center container-p-x pb-3">
                        <div class="pt-3">
                            <span class="footer-text font-weight-bolder">{!! config('cmsConfig.client.name') !!}</span> © {{ now()->format('Y') }}
                        </div>
                    </div>
                </nav>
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