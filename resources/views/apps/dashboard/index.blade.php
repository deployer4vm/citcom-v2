@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/morris/morris.css') }}">
<style>
    .morris-hover-point {
        color: white !important;
    }
</style>
@endsection

@section('content')
<h4 class="media align-items-center font-weight-bold py-3 mb-4">
    <img src="{{ auth()->user()['avatar_src'] }}" alt="{{ auth()->user()['name'] }} photo" class="ui-w-50 rounded-circle box-avatar">
    <div class="media-body ml-3">
        @lang('dashboard.label.welcome'), <b class="text-main">{{ auth()->user()['name'] }} !</b>
        <div class="text-muted text-tiny mt-1">
            <small class="font-weight-normal">
                @lang('dashboard.label.today') {{ now()->isoFormat('dddd, D MMMM Y') }} (<em id="timenow"></em>)
            </small>
        </div>
    </div>
</h4>

@if (config('cmsConfig.system.maintenance.active'))
<div class="alert alert-warning alert-dismissible fade show">
    <i class="fi fi-rr-sensor-alert"></i>
    @lang('dashboard.alert.maintenance')
</div>
@endif

<div class="row">
    @can('visitor')
    {{-- visitor view --}}
    <div class="col-md-12" id="visitor_view">
        <div class="card">
            <div class="card-header">
                <h5 class="my-2">
                    @lang('dashboard.label.visitor_last_week')
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center loading-visitor">
                    <h5 class="loading-visitor">Loading...</h5>
                </div>
                <div id="visitor_view_data" class="text-center" style="height:300px;"></div>
            </div>
        </div>
    </div>
    @endcan


    @if (auth()->user()->can('content_post') && config('cmsConfig.module.content.active_childs.post'))
        @livewire('content.latest-post')
    @endif
    @if (auth()->user()->can('inquiry') && config('cmsConfig.module.inquiry.active_childs.form'))
        @livewire('inquiry.latest-form')
    @endif
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/template/vendor/libs/moment/moment.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/eve/eve.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/raphael/raphael.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/morris/morris.js') }}"></script>
@endsection

@section('jsbody')
<script>
    $(document).ready(function() {
        // time
        var interval = setInterval(function() {
            var momentNow = moment();
            $('#timenow').html(momentNow.format('hh:mm:ss A'));
        }, 100);

        @can('visitor')
        $('.loading-visitor').show();
        $('#visitor_view_data').hide();
        // visitor
        $.ajax({
            url : "/admin/feature/visitor/data-last-week",
            type : "GET",
            dataType : "json",
        }).then(response => {
            $('.loading-visitor').hide();
            $('#visitor_view_data').show();
            $('#visitor_view_data').html('');

            if (response.status != 200) {
                $('#visitor_view').hide();
            }

            // visitor & view
            new Morris.Line({
                element: 'visitor_view_data',
                data: response.data.visitor_view,
                xkey: 'date',
                ykeys: ['value'],
                labels: ['@lang('feature.visitor.name')'],
            });

        }).catch(error => {
            $('#visitor_view').hide();
        }); 
        @endcan
    });
</script>
@include('components.toastr')
@endsection