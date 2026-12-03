@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-12 col-lg-12 col-md-12">

        <div class="card">
            <div class="card-header">
                <h5 class="my-2">
                    @lang('user.log.table.name')
                </h5>
                {{-- <div class="box-btn">
                    <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                        data-target="#modals-slide" title="@lang('global.filter.caption')">
                        <i class="fi fi-rr-filter"></i>
                        <span>@lang('global.filter.caption')</span>
                    </button>
                    @role('webdev|super')
                    <button type="button" class="btn btn-danger w-icon swal-reset" title="@lang('global.button.reset')">
                        <i class="fi fi-rr-refresh"></i> <span>@lang('global.button.reset')</span>
                    </button>
                    @endrole
                </div> --}}
                <!-- Modal Filter -->
                {{-- <div class="modal modal-slide fade" id="modals-slide">
                    <div class="modal-dialog">
                        <form class="modal-content pb-0" action="" method="GET">
                            <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close"><i class="fi fi-rr-cross-small"></i></button>
                            <div class="modal-body mt-3">
                                <div class="form-group">
                                    <label class="form-label" for="limit">@lang('global.filter.limit')</label>
                                    <select id="limit" class="form-control" name="limit" data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.limit') as $item)
                                        <option value="{{ $item }}" {{ request()->get('limit') == ''.$item.'' ? 'selected' : '' }}>
                                            {{ $item }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="" for="search-filter">@lang('global.filter.search')</label>
                                    <input id="search-filter" type="text" class="form-control" name="q" value="{{ request()->get('q') }}" 
                                        placeholder="@lang('global.filter.search_keyword')">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="box-btn justify-content-between w-100 m-0">
                                    @if ($totalQueryParam > 0)
                                    <a href="{{ url()->current() }}" class="btn btn-default w-100 text-bolder">Clear @lang('global.filter.caption')</a>
                                    @endif
                                    <button type="submit" class="btn btn-main w-100">@lang('global.filter.caption')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> --}}
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 10px;">#</th>
                            <th style="width: 140px;">File</th>
                            <th style="width: 140px;">@lang('user.log.data.field_name.user_id')</th>
                            <th style="width: 140px;">Member</th>
                            <th style="width: 140px;">@lang('user.log.data.field_name.created_at')</th>
                            {{-- @role ('webdev|super')
                            <th style="width: 80px;" class="text-center"></th>
                            @endrole --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['logs'] as $key => $item)
                        <tr>
                            <td>{{ $data['no']++ }}</td>
                            <td>{{ $item['document']->fieldLang()['title'] }}</td>
                            <td>
                                {{ $item['user']['name'] }}
                            </td>
                            <td>
                                {{ $item['member'] ? $item['member']->fieldLang()['company_name'] : '-' }}
                            </td>
                            <td>{{ $item['created_at']->isoFormat('DD MMMM Y (H:M a)') }}</td>
                            {{-- @role ('webdev|super')
                            <td>
                                <div class="box-btn flex-wrap justify-content-end">
                                    <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete"
                                        data-id="{{ $item['id'] }}"
                                        title="@lang('global.button.delete_attribute', [
                                        'attribute' => __('user.log.name')
                                        ])">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                </div>
                            </td>
                            @endrole --}}
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" align="center">
                                <i>
                                    <strong class="text-muted">
                                    @if ($totalQueryParam > 0)
                                        ! @lang('global.data.not_found', [
                                            'attribute' => __('user.log.name')
                                        ]) !
                                    @else
                                        ! @lang('global.data.empty', [
                                            'attribute' => __('user.log.name')
                                        ]) !
                                    @endif
                                    </strong>
                                </i>    
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($data['logs']->total() > 0)
            <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                <div class="small mb-3 m-lg-0">
                    @lang('pagination.showing') 
                    <strong>{{ $data['logs']->firstItem() }}</strong> - 
                    <strong>{{ $data['logs']->lastItem() }}</strong> 
                    @lang('pagination.of')
                    <strong>{{ $data['logs']->total() }}</strong>
                    @lang('global.label.record')
                </div>
                {{ $data['logs']->onEachSide(1)->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('jsbody')
@include('components.toastr')
@endsection