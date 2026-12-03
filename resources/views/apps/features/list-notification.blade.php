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
                    @lang('feature.notification.table.name')
                </h5>
                <div class="box-btn">
                    <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                        data-target="#modals-slide" title="@lang('global.filter.caption')">
                        <i class="fi fi-rr-filter"></i>
                        <span>@lang('global.filter.caption')</span>
                    </button>
                    @if ($data['count_unread'] > 0)
                    <a href="javascript:;" class="btn btn-main w-icon" onclick="event.preventDefault(); document.getElementById('mark-as-read').submit();"
                        title="@lang('feature.notification.table.header.action.mark_as_read')">
                        <i class="fi fi-rs-check-double"></i>
                        <span>@lang('feature.notification.table.header.action.mark_as_read')</span>
                    </a>
                    <form id="mark-as-read" action="{{ route('feature.notification.read.all') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    @endif
                </div>
                <!-- Modal Filter -->
                <div class="modal modal-slide fade" id="modals-slide">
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
                                    <label class="form-label">@lang('global.table.column_name.status')</label>
                                    <select class="form-control" name="status">
                                        <option value=" ">-- @lang('global.label.show_all') --</option>
                                        @foreach ([1, 0] as $item)
                                        <option value="{{ $item }}" {{ request()->get('status') == ''.$item.'' ? 'selected' : '' }}>
                                            @lang('global.label.read.'.$item)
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
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th colspan="4">@lang('feature.notification.data.field_name.from')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['notifications'] as $item)
                        <tr>
                            <td style="width: 180px;"><b>{{ $item['data']['from'] }}</b></td>
                            <td>
                                <a href="{{ $item['read_at'] ? $item['data']['link'] : route('feature.notification.read', ['id' => $item['id']]) }}">
                                    <b>{!! $item['data']['title'] !!}</b>
                                </a>
                                <br>
                                <small><i>{!! $item['data']['description'] !!}</i></small>
                            </td>
                            <td>
                                {{ $item['created_at']->diffForHumans() }}
                                @if ($item['read_at'])
                                <br>
                                <small class="text-muted">
                                    @lang('feature.notification.data.field_name.read_at') :  {{ $item['read_at']->format('d F Y (H:i)') }}
                                </small>
                                @endif
                            </td>
                            <td>
                                <div class="badge badge-{{ $item['read_at'] ? 'success' : 'danger' }}">
                                    @lang('global.label.read.'.($item['read_at'] ? 1 : 0))
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" align="center">
                                <i>
                                    <strong class="text-muted">
                                    @if ($totalQueryParam > 0)
                                        ! @lang('global.data.not_found', [
                                            'attribute' => __('feature.notification.name')
                                        ]) !
                                    @else
                                        ! @lang('global.data.empty', [
                                            'attribute' => __('feature.notification.name')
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

            @if ($data['notifications']->total() > 0)
            <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                <div class="small mb-3 m-lg-0">
                    @lang('pagination.showing') 
                    <strong>{{ $data['notifications']->firstItem() }}</strong> - 
                    <strong>{{ $data['notifications']->lastItem() }}</strong> 
                    @lang('pagination.of')
                    <strong>{{ $data['notifications']->total() }}</strong>
                    @lang('global.label.record')
                </div>
                {{ $data['notifications']->onEachSide(1)->links() }}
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