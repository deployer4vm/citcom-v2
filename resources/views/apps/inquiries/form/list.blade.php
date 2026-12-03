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
                    @lang('inquiry.inquiry_form.table.name')
                </h5>
                <div class="box-btn">
                    <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                        data-target="#modals-slide" title="@lang('global.filter.caption')">
                        <i class="fi fi-rr-filter"></i>
                        <span>@lang('global.filter.caption')</span>
                    </button>
                    @if ($data['forms']->total() > 0)
                    <button type="button" class="btn btn-danger w-icon swal-reset" title="@lang('global.button.reset')"
                        data-inquiry-id="{{ $data['inquiry']['id'] }}">
                        <i class="fi fi-rr-refresh"></i>
                        <span>@lang('global.button.reset')</span>
                    </button>
                    <a href="javascript:;"  onclick="event.preventDefault(); document.getElementById('download').submit();"
                        class="btn btn-success w-icon" title="@lang('global.button.download')"
                        data-inquiry-id="{{ $data['inquiry']['id'] }}">
                        <i class="fi fi-rr-download"></i>
                        <span>@lang('global.button.download')</span>
                        <form id="download" action="{{ route('inquiry.form.export', array_merge(['inquiryId' => $data['inquiry']['id']], $queryParam)) }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </a>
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
                                    <label class="form-label" for="status">@lang('global.table.column_name.status')</label>
                                    <select name="status" class="form-control">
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
            <div class="card-body">
                @lang('inquiry.name') : <b class="text-main">{!! $data['inquiry']->fieldLang()['name'] !!}</b>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 10px;">#</th>
                            <th>@lang('inquiry.inquiry_form.data.field_name.ip_address')</th>
                            @foreach ($data['fields']->take(3) as $item)
                                <th>{{ $item->fieldLang()['label'] }}</th>
                            @endforeach
                            <th class="text-center" style="width: 230px;">@lang('global.table.column_name.status')</th>
                            <th style="width: 230px;">@lang('inquiry.inquiry_form.data.field_name.submit_time')</th>
                            <th class="text-center" style="width: 110px;">@lang('global.table.column_name.action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['forms'] as $item)
                        <tr>
                            <td>{{ $data['no']++ }}</td>
                            <td><strong>{{ $item['ip_address'] }}</strong></td>
                            @foreach ($data['fields']->take(3) as $keyF => $field)
                            <td>
                                {!! isset($item['fields'][$field['name']]) ? $item['fields'][$field['name']] : '-' !!}
                            </td>
                            @endforeach
                            <td class="text-center">
                                <span class="badge badge-{{ $item['read_at'] ? 'success' : 'danger' }}"> 
                                    @lang('global.label.read.'.($item['read_at'] ? 1 : 0))
                                </span>
                                @if ($item['readBy'])
                                <br>
                                @lang('global.label.by') : <strong>{{ $item['readBy']['name'] }}</strong>
                                @endif
                            </td>
                            <td>
                                {{ $item['submit_time']->format('d F Y (H:i A)') }}
                            </td>
                            <td>
                                <div class="box-btn flex-wrap justify-content-end">
                                    <button type="button" class="btn icon-btn btn-sm btn-main read-form"
                                        title="@lang('global.button.detail')"
                                        data-toggle="modal" data-target="#modal-detail-{{ $item['id'] }}"
                                        data-inquiry-id="{{ $item['inquiry_id'] }}"
                                        data-id="{{ $item['id'] }}"
                                        data-status="{{ $item['read_at'] }}"
                                    >
                                        <i class="fi fi-rr-eye"></i>
                                    </button>
                                    <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete"
                                        title="@lang('global.button.delete_attribute', [
                                            'attribute' => __('inquiry.inquiry_form.data.name')
                                        ])"
                                        data-inquiry-id="{{ $item['inquiry_id'] }}"
                                        data-id="{{ $item['id'] }}"
                                        >
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ 5+$data['fields']->count() }}" align="center">
                                <i>
                                    <strong class="text-muted">
                                    @if ($totalQueryParam > 0)
                                        ! @lang('global.data.not_found', [
                                            'attribute' => __('inquiry.inquiry_form.name')
                                        ]) !
                                    @else
                                        ! @lang('global.data.empty', [
                                            'attribute' => __('inquiry.inquiry_form.name')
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

            @if ($data['forms']->total() > 0)
            <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                <div class="small mb-3 m-lg-0">
                    @lang('pagination.showing') 
                    <strong>{{ $data['forms']->firstItem() }}</strong> - 
                    <strong>{{ $data['forms']->lastItem() }}</strong> 
                    @lang('pagination.of')
                    <strong>{{ $data['forms']->total() }}</strong>
                    @lang('global.label.record')
                </div>
                {{ $data['forms']->onEachSide(1)->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@include('apps.inquiries.form.includes.modal-detail')
@endsection

@section('scripts')
<script src="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('jsbody')
<script>
    // read
    $('.read-form').on('click', function () {
        var inquiryId = $(this).attr('data-inquiry-id');
        var id = $(this).attr('data-id');
        var status = $(this).attr('data-status');
        if (!status) {
            $.ajax({
                url: '/admin/inquiry/' + inquiryId + '/form/' + id + '/read',
                type: 'PUT',
            });
        }
    });

    $(document).ready(function () {
        // reset
        $('.swal-reset').on('click', function () {
            var inquiryId = $(this).attr('data-inquiry-id');
            Swal.fire({
                title: "@lang('alert.modal.title.reset_confirm')",
                text: "@lang('alert.modal.text.confirm')",
                icon: 'warning',
                confirmButtonText: "@lang('alert.modal.action.reset_yes')",
                customClass: {
                    confirmButton: "btn btn-danger btn-lg",
                    cancelButton: "btn btn-secondary btn-lg"
                },
                showLoaderOnConfirm: true,
                showCancelButton: true,
                allowOutsideClick: () => !Swal.isLoading(),
                cancelButtonText: "@lang('alert.modal.action.no_cancel')",
                preConfirm: () => {
                    return $.ajax({
                        url: '/admin/inquiry/'+inquiryId+'/form/reset',
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json'
                    }).then(response => {
                        if (response.status != 200) {
                            return new Error(response.message);
                        }
                        return response;
                    }).catch(error => {
                        Swal.fire({
                            icon: 'error',
                            text: 'Error while deleting data. Error Message: ' + error.responseJSON.message
                        })
                    });
                }
            }).then(response => {
                if (response.value) {
                    if (response.value.status == 200) {
                        Swal.fire({
                            icon: 'success',
                            text: "@lang('alert.text.reset_success', ['attribute' => __('inquiry.inquiry_form.data.name')])"
                        }).then(() => {
                            window.location.reload();
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            text: response.value.message
                        }).then(() => {
                            window.location.reload();
                        })
                    }
                }
            });
        });

        // delete
        $('.swal-delete').on('click', function () {
            var inquiryId = $(this).attr('data-inquiry-id');
            var id = $(this).attr('data-id');
            Swal.fire({
                title: "@lang('alert.modal.title.delete_confirm')",
                text: "@lang('alert.modal.text.confirm')",
                icon: 'warning',
                confirmButtonText: "@lang('alert.modal.action.delete_yes')",
                customClass: {
                    confirmButton: "btn btn-danger btn-lg",
                    cancelButton: "btn btn-secondary btn-lg"
                },
                showLoaderOnConfirm: true,
                showCancelButton: true,
                allowOutsideClick: () => !Swal.isLoading(),
                cancelButtonText: "@lang('alert.modal.action.no_cancel')",
                preConfirm: () => {
                    return $.ajax({
                        url: '/admin/inquiry/'+inquiryId+'/form/'+id,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json'
                    }).then(response => {
                        if (response.status != 200) {
                            return new Error(response.message);
                        }
                        return response;
                    }).catch(error => {
                        swal({
                            icon: 'error',
                            text: 'Error while deleting data. Error Message: ' + error.responseJSON.message
                        })
                    });
                }
            }).then(response => {
                if (response.value) {
                    if (response.value.status == 200) {
                        Swal.fire({
                            icon: 'success',
                            text: "@lang('alert.text.delete_success', ['attribute' => __('inquiry.inquiry_form.data.name')])"
                        }).then(() => {
                            window.location.reload();
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            text: response.value.message
                        }).then(() => {
                            window.location.reload();
                        })
                    }
                }
            });
        });
    });
</script>
@include('components.toastr')
@endsection