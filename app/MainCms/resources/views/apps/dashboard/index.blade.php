@extends('layouts.apps.layout')

@section('styles')
    @if ($showElections)
        @include('web.contents.election.styles')
    @endif
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/morris/morris.css') }}">
    <style>
        .morris-hover-point {
            color: white !important;
        }
    </style>
@endsection

@section('content')
    <h4 class="media align-items-center font-weight-bold py-3 mb-4">
        <img src="{{ auth()->user()['avatar_src'] }}" alt="{{ auth()->user()['name'] }} photo"
            class="ui-w-50 rounded-circle box-avatar">
        <div class="media-body ml-3">
            @lang('dashboard.label.welcome'), <b class="text-main">{{ auth()->user()['name'] }} !</b>
            <div class="text-muted text-tiny mt-1">
                <small class="font-weight-normal">
                    @lang('dashboard.label.today') {{ now()->isoFormat('dddd, D MMMM Y') }} (<em id="timenow"></em>)
                </small>
            </div>
        </div>
    </h4>

    @role('member')
        <div class="row">
            <div class="col-md-12">
                <div class="alert"
                    style="
                border-width: 2px;
                border-color: currentColor;
                border-style: dashed;
                margin-bottom: 2rem;
            ">
                    @lang('language_text.label.member_area_text')
                </div>
            </div>
        </div>
    @endrole

    @if (config('cmsConfig.system.maintenance.active'))
        <div class="alert alert-warning alert-dismissible fade show">
            <i class="fi fi-rr-sensor-alert"></i>
            @lang('dashboard.alert.maintenance')
        </div>
    @endif

    @if ($showElections)
        <section class="election-dashboard mb-4" id="dashboard-elections" aria-labelledby="dashboard-elections-title">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                <h2 class="h4 mb-2" id="dashboard-elections-title">Elections</h2>
                <a class="btn btn-sm btn-default mb-2" href="{{ route('member.elections.index') }}">View All Elections</a>
            </div>

            @if (session('dashboardElectionVote'))
                <p class="alert alert-success" role="status">@lang('election.vote_success')</p>
            @endif
            @if ($errors->dashboardElection->any())
                <div class="alert alert-danger" role="alert">
                    <p class="font-weight-bold mb-1">@lang('election.vote_failed')</p>
                    <ul class="mb-0">
                        @foreach ($errors->dashboardElection->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @forelse ($dashboardElections as $ballot)
                @include('web.contents.election.ballot', ['data' => ['memberArea' => true] + $ballot, 'onDashboard' => true])
            @empty
                <p class="text-muted mb-0">No elections are available.</p>
            @endforelse
        </section>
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

        @if (!auth()->user()->hasRole('member'))
            @livewire('member.latest-member')
            @livewire('suggest.latest-suggest')
        @endif

        @role('member')
            @livewire('document.latest-document-file')
        @endrole
    </div>

    <!-- Modal: Preview -->
    <div class="modal fade" id="preview-modal">
        <div class="modal-dialog modal-lg" style="max-width:60%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        @lang('global.button.preview')
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="fi fi-rr-cross-small"></i></button>
                </div>
                <div class="modal-body">
                    <!-- Content will be dynamically populated here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default w-icon" data-dismiss="modal" title="@lang('global.button.close')">
                        <i class="fi fi-rr-cross-circle"></i> <span>@lang('global.button.close')</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Note -->
    <div class="modal fade" id="modal-note">
        <div class="modal-dialog modal-lg" style="max-width:60%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        @lang('global.button.preview')
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="fi fi-rr-cross-small"></i></button>
                </div>
                <div class="modal-body">
                    <!-- Content will be dynamically populated here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default w-icon" data-dismiss="modal" title="@lang('global.button.close')">
                        <i class="fi fi-rr-cross-circle"></i> <span>@lang('global.button.close')</span>
                    </button>
                </div>
            </div>
        </div>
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
                    url: "/admin/feature/visitor/data-last-week",
                    type: "GET",
                    dataType: "json",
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

            //preview
            $('.modals-preview').click(function() {
                var website = $(this).data('website');
                var compro = $(this).data('compro');
                var ceo = $(this).data('ceo');
                var phone = $(this).data('phone');

                function isValidUrl(url) {
                    var regex = /^(ftp|http|https):\/\/[^ "]+$/;

                    if (url === null || url === "-") {
                        return url = '#';
                    }

                    if (!regex.test(url)) {
                        url = 'https://' + url;
                    }
                    return url;
                }

                var validWebsite = isValidUrl(website);
                var validCompro = isValidUrl(compro);

                var modalBody = `
                    <ul>
                        <li>Website: ${isValidUrl(website) !== '#' ? `<a href="${website}" target="_blank">${website}</a>` : website}</li>
                        <li>Link Compro: ${isValidUrl(compro) !== '#' ? `<a href="${compro}" target="_blank">${compro}</a>` : compro}</li>
                        <li>CEO: ${ceo}</li>
                        <li>CEO Phone: ${phone}</li>
                    </ul>
                `;

                // Set modal body and show modal
                $('#preview-modal .modal-body').html(modalBody);
                $('#preview-modal').modal('show');
            });

            //preview note
            $('.modal-preview-note').click(function() {
                var note = $(this).data('note');
                var modalBody = `<p>${note}</p>`;
                $('#modal-note .modal-body').html(modalBody);
                $('#modal-note').modal('show');
            });
        });
    </script>
    @include('components.toastr')
    @if ($showElections)
        @include('web.contents.election.ballot-script')
    @endif
@endsection
