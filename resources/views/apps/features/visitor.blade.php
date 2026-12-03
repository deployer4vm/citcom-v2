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
<div class="row justify-content-center">
    <div class="col-xl-12 col-lg-12 col-md-12">

        @isset($data['error'])
        <div class="alert alert-warning alert-dismissible fade show">
            {{ $data['error'] }}
        </div>
        @endisset

        @if(config('cmsConfig.website.seo.google_analytic_property_id'))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="my-2">
                    @lang('feature.visitor.name')
                </h5>
                <div class="box-btn">
                    <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                        data-target="#modals-slide" title="@lang('global.filter.caption')">
                        <i class="fi fi-rr-filter"></i>
                        <span>@lang('global.filter.caption')</span>
                    </button>
                </div>
                <!-- Modal Filter -->
                <div class="modal modal-slide fade" id="modals-slide">
                    <div class="modal-dialog">
                        <form class="modal-content pb-0" action="" method="GET">
                            <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close"><i class="fi fi-rr-cross-small"></i></button>
                            <div class="modal-body mt-3">
                                <div class="form-group">
                                    <label class="form-label" for="periode">@lang('feature.visitor.label.periode')</label>
                                    <select id="periode" class="form-control" name="periode" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.visitor') as $key => $item)
                                        <option value="{{ $key }}" {{ request()->get('periode') == $key ? 'selected' : '' }}>
                                            {{ $item }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mb-4 loading-visitor">
            <h5 class="loading-visitor"><i>Loading...</i></h5>
        </div>

        <div class="row">
            {{-- uset type --}}
            <div class="col-xl-6 data-visitor">
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('feature.visitor.label.user_type')
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="user_type_data" style="height:300px;"></div>
                    </div>
                </div>
            </div>

            {{-- top browser --}}
            <div class="col-xl-6 data-visitor">
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('feature.visitor.label.top_browser')
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="top_browser_data" style="height:300px;"></div>
                    </div>
                </div>
            </div>

            {{-- visitor view --}}
            <div class="col-xl-12 data-visitor">
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('feature.visitor.label.visitor_view')
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="visitor_view_data" style="height:300px;"></div>
                    </div>
                </div>
            </div>

            {{-- visitor page --}}
            <div class="col-xl-6 data-visitor">
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('feature.visitor.label.visitor_page')
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>@lang('feature.visitor.table.column_name.title')</th>
                                    <th style="width: 160px;" class="text-right">@lang('feature.visitor.table.column_name.active_user')</th>
                                    <th style="width: 160px;" class="text-right">@lang('feature.visitor.table.column_name.screen_page_view')</th>
                                </tr>
                            </thead>
                            <tbody id="visitor_page_data">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- most visited page --}}
            <div class="col-xl-6 data-visitor">
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('feature.visitor.label.most_visited_page')
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>@lang('feature.visitor.table.column_name.title')</th>
                                    <th>@lang('feature.visitor.table.column_name.full_page_url')</th>
                                    <th style="width: 160px;" class="text-right">@lang('feature.visitor.table.column_name.screen_page_view')</th>
                                </tr>
                            </thead>
                            <tbody id="most_visited_page_data">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/template/vendor/libs/eve/eve.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/raphael/raphael.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/morris/morris.js') }}"></script>
@endsection

@section('jsbody')
<script>
    // load api
    $(document).ready(function () {
        $('.loading-visitor').show();
        $('.data-visitor').hide();

        dataVisitor();

        $('#periode').on('change', function () {

            // user type
            $('#user_type_data').html('');
            // top browser
            $('#top_browser_data').html('');
            // visitor & view
            $('#visitor_view_data').html('');

            // visitor page
            $('#visitor_page_data').html('');
            $('#visitor_page_data').append(`
                <tr>
                    <td colspan="3" class="text-center">Loading...</td>
                </tr>
            `);

            // most visited page
            $('#most_visited_page_data').html('');
            $('#most_visited_page_data').append(`
                <tr>
                    <td colspan="3" class="text-center">Loading...</td>
                </tr>
            `);
            dataVisitor($(this).val());
        });
    });

    function dataVisitor(periode = '') {
        var setPeriode = periode !=  '' ? '?periode='+periode : '';
        $.ajax({
            url : "/admin/feature/visitor/data"+setPeriode,
            type : "GET",
            dataType : "json",
        }).then(response => {
            $('.loading-visitor').hide();
            $('.data-visitor').show();

            // user type
            new Morris.Donut({
                element: 'user_type_data',
                data: response.data.user_type,
                resize: true
            });

            // top browser
            new Morris.Bar({
                element: 'top_browser_data',
                data: response.data.top_browser,
                xkey: 'x',
                ykeys: ['y'],
                labels: ['View'],
                resize: true,
            });

            // visitor & view
            new Morris.Line({
                element: 'visitor_view_data',
                data: response.data.visitor_view,
                xkey: 'date',
                ykeys: ['value'],
                labels: ['@lang('feature.visitor.name')']
            });

            // visitor page
            $('#visitor_page_data').html(' ');
            if (response.status != 200) {
                $('#visitor_page_data').append(`
                    <tr>
                        <td colspan="3" class="text-center text-danger">Error when set google analytics. Please contact developer or try to refresh again</td>
                    </tr>
                `);
            }

            $.each(response.data.visitor_page ,function(index, value) {
                $('#visitor_page_data').append(`
                    <tr>
                        <td title="`+value.pageTitle+`">`+value.pageTitle.substring(0, 40) + '.....'+`</td>
                        <td class="text-right"><b>`+value.activeUsers+`</b></td>
                        <td class="text-right"><b>`+value.screenPageViews+`</b></td>
                    </tr>
                `);
            });

            // most visited page
            $('#most_visited_page_data').html(' ');
            if (response.status != 200) {
                $('#most_visited_page_data').append(`
                    <tr>
                        <td colspan="3" class="text-center text-danger">Error when set google analytics. Please contact developer or try to refresh again</td>
                    </tr>
                `);
            }

            $.each(response.data.most_visited_page ,function(index, value) {
                $('#most_visited_page_data').append(`
                    <tr>
                        <td title="`+value.pageTitle+`">`+value.pageTitle.substring(0, 50) + '.....'+`</td>
                        <td title="`+value.fullPageUrl+`">
                            <a href="https://`+value.fullPageUrl+`" target="blank">
                                `+value.fullPageUrl.substring(0, 15)+`
                            </a>
                        </td>
                        <td class="text-right"><b>`+value.screenPageViews+`</b></td>
                    </tr>
                `);
            });

        }).catch(error => {
            console.log(error);
            $('.loading-visitor').hide();
            $('.data-visitor').show();

            // visitor page
            $('#visitor_page_data').append(`
                <tr>
                    <td colspan="3" class="text-center text-danger">Error when set google analytics. Please contact developer or support</td>
                </tr>
            `);

            // most visited page
            $('#most_visited_page_data').append(`
                <tr>
                    <td colspan="3" class="text-center text-danger">Error when set google analytics. Please contact developer or support</td>
                </tr>
            `);
        });
    }
    // end load api
</script>
@endsection