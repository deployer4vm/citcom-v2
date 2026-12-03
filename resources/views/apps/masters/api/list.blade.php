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
                    @lang('master.api.table.name')
                </h5>
                <div class="box-btn">
                    <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                        data-target="#modals-slide" title="@lang('global.filter.caption')">
                        <i class="fi fi-rr-filter"></i>
                        <span>@lang('global.filter.caption')</span>
                    </button>
                    @can('api_create')
                    <a href="{{ route('master.api.create', $queryParam) }}" class="btn btn-main w-icon" title="@lang('global.button.add_new_attribute', [
                            'attribute' => __('master.api.data.name')
                        ])">
                        <i class="fi fi-rr-add"></i>
                        <span>@lang('master.api.data.name')</span>
                    </a>
                    @endcan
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
                                    <label class="form-label" for="active">@lang('global.table.column_name.status')</label>
                                    <select name="active" class="form-control">
                                        <option value=" ">-- @lang('global.label.show_all') --</option>
                                        @foreach ([1, 0] as $item)
                                        <option value="{{ $item }}" {{ request()->get('active') == ''.$item.'' ? 'selected' : '' }}>
                                            @lang('global.label.active.'.$item)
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
                            <th style="width: 10px;">#</th>
                            <th>@lang('master.api.data.field_name.name')</th>
                            <th>@lang('master.api.data.field_name.description')</th>
                            <th style="width: 80px;">@lang('master.api.data.field_name.modules')</th>
                            <th style="width: 120px;">@lang('master.api.data.field_name.ip_address')</th>
                            <th>@lang('global.table.column_name.status')</th>
                            <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                            <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                            <th class="text-center" style="width: 140px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['apis'] as $item)
                        <tr>
                            <td>{{ $data['no']++ }} </td>
                            <td>
                                <b>{{ $item['name'] }}</b>
                                @if ($item['locked'])
                                <span class="badge badge-danger"
                                    title="@lang('global.form.input_description.locked')">
                                    <i class="fi fi-rr-lock"></i> 
                                    @lang('global.form.input_caption.locked')
                                </span>
                                @endif
                                <div class="input-group mt-1">
                                    <input id="api_key" type="text" class="form-control form-control-sm"
                                        style="width: 80px;"
                                        value="{{ $item['api_key'] }}" readonly>
                                    <span class="input-group-append">
                                        <button class="btn btn-xs btn-secondary" type="button" onclick="copyKey()" title="Copy Key">
                                            <i class="fi fi-rr-copy"></i>
                                        </button>
                                    </span>
                                </div>
                                <div class="input-group mt-1">
                                    <input id="api_secret" type="text" class="form-control form-control-sm"
                                        style="width: 80px;"
                                        value="{{ $item['api_secret'] }}" readonly>
                                    <span class="input-group-append">
                                        <button class="btn btn-xs btn-secondary" type="button" onclick="copySecret()" title="Copy Secret">
                                            <i class="fi fi-rr-copy"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <small><i>{{ $item['description'] ?? __('global.data.field_empty', [
                                    'attribute' => __('master.api.data.field_name.description')
                                ]) }}</i></small>
                            </td>
                            <td>
                                @foreach ($item['modules'] as $keyMod => $valMod)
                                @if ($valMod)
                                <span class="badge badge-main">
                                    <i class="fi fi-rs-check-circle"></i>
                                    {{ $data['modules'][$keyMod] }}
                                </span>
                                @endif
                                @endforeach
                            </td>
                            <td>
                                @forelse ($item['ip_address'] as $ip)
                                <span class="badge badge-dark">{{ $ip }}</span>
                                @empty
                                <small><i>@lang('global.data.field_empty', [
                                    'attribute' => __('master.api.data.field_name.ip_address')
                                ])</i></small>
                                @endforelse
                            </td>
                            <td>
                                @can ('api_update')
                                <a href="javascript:void(0);" onclick="$(this).find('form').submit();" class="badge badge-{{ $item['active'] ? 'success' : 'secondary' }}"
                                    title="Click to {{ __('global.label.active.'.($item['active'] ? 0 : 1)) }}">
                                    {{ __('global.label.active.'.$item['active']) }}
                                    <form action="{{ route('master.api.activate', array_merge(['id' => $item['id']], $queryParam)) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                </a>
                                @else
                                <span class="badge badge-{{ $item['active'] ? 'success' : 'secondary' }}">
                                    {{ __('global.label.active.'.$item['active']) }}
                                </span>
                                @endcan
                            </td>
                            <td>
                                {{ $item['created_at']->format('d F Y (H:i A)') }}
                                @if ($item['createBy'])
                                <br>
                                <small class="text-muted"><i>@lang('global.label.by') : {{ $item['createBy']['name'] }}</i></small>
                                @endif
                            </td>
                            <td>
                                {{ $item['updated_at']->format('d F Y (H:i A)') }}
                                @if ($item['updateBy'])
                                <br>
                                <small class="text-muted"><i>@lang('global.label.by') : {{ $item['updateBy']['name'] }}</i></small>
                                @endif
                            </td>
                            <td>
                                <div class="box-btn flex-wrap justify-content-end">
                                    @can('api_update')
                                    <a href="javascript:void(0);" class="btn icon-btn btn-sm btn-main"
                                        onclick="$(this).find('#form-regenerate').submit();"
                                        title="@lang('master.api.table.action.regenerate')">
                                        <i class="fi fi-rr-refresh"></i>
                                        <form action="{{ route('master.api.regenerate', ['id' => $item['id']]) }}" method="POST" id="form-regenerate">
                                            @csrf
                                            @method('PUT')
                                        </form>
                                    </a>
                                    <a href="{{ route('master.api.edit', array_merge(['id' => $item['id']], $queryParam)) }}" class="btn icon-btn btn-sm btn-success" 
                                        title="@lang('global.button.edit_attribute', [
                                            'attribute' => __('master.api.data.name')
                                        ])">
                                        <i class="fi fi-rr-pencil"></i>
                                    </a>
                                    @endcan
                                    @if (auth()->user()->can('api_delete') && !$item['locked'])
                                    <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete" 
                                        title="@lang('global.button.delete_attribute', [
                                            'attribute' => __('master.api.data.name')
                                        ])"
                                        data-id="{{ $item['id'] }}"
                                    >
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" align="center">
                                <i>
                                    <strong class="text-muted">
                                    @if ($totalQueryParam > 0)
                                        ! @lang('global.data.not_found', [
                                            'attribute' => __('master.api.data.name')
                                        ]) !
                                    @else
                                        ! @lang('global.data.empty', [
                                            'attribute' => __('master.api.data.name')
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

            @if ($data['apis']->total() > 0)
            <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                <div class="small mb-3 m-lg-0">
                    @lang('pagination.showing') 
                    <strong>{{ $data['apis']->firstItem() }}</strong> - 
                    <strong>{{ $data['apis']->lastItem() }}</strong> 
                    @lang('pagination.of')
                    <strong>{{ $data['apis']->total() }}</strong>
                    @lang('global.label.record')
                </div>
                {{ $data['apis']->onEachSide(1)->links() }}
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
<script>
    // copy
    function copyKey() {
        var copyText = document.getElementById("api_key");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);
    } 

    function copySecret() {
        var copyText = document.getElementById("api_secret");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);
    }

    $(document).ready(function () {
        // delete
        $('.swal-delete').on('click', function () {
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
                        url: '/admin/master/api/'+id+'/force',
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
                            text: "@lang('alert.text.delete_success', ['attribute' => __('master.api.data.name')])"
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