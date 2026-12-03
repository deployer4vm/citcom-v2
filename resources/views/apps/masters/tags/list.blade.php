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
                    @lang('master.tags.table.name')
                </h5>
                <div class="box-btn">
                    <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                        data-target="#modals-slide" title="@lang('global.filter.caption')">
                        <i class="fi fi-rr-filter"></i>
                        <span>@lang('global.filter.caption')</span>
                    </button>
                    @can ('tag_create')
                    <a href="{{ route('master.tags.create', $queryParam) }}" class="btn btn-main w-icon" title="@lang('global.button.add_new_attribute', [
                            'attribute' => __('master.tags.name')
                        ])">
                        <i class="fi fi-rr-add"></i>
                        <span>@lang('master.tags.name')</span>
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
                                    <label class="form-label" for="approve">@lang('global.form.input_caption.approval')</label>
                                    <select name="approve" class="form-control">
                                        <option value=" ">-- @lang('global.label.show_all') --</option>
                                        @foreach ([0, 1] as $key => $item)
                                        <option value="{{ $key }}" {{ request()->get('approve') == ''.$key.'' ? 'selected' : '' }}>
                                            @lang('global.label.approval.'.$item)
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="standar">@lang('master.tags.data.field_name.standar')</label>
                                    <select name="standar" class="form-control">
                                        <option value=" ">-- @lang('global.label.show_all') --</option>
                                        @foreach (__('global.label.optional') as $key => $item)
                                        <option value="{{ $key }}" {{ request()->get('standar') == ''.$key.'' ? 'selected' : '' }}>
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
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 10px;">#</th>
                            <th>@lang('master.tags.data.field_name.name')</th>
                            <th>@lang('global.form.input_caption.approval')</th>
                            <th>@lang('master.tags.data.field_name.standar')</th>
                            <th>@lang('master.tags.table.column_name.used')</th>
                            <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                            <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                            <th class="text-center" style="width: 140px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['tags'] as $item)
                        <tr>
                            <td>{{ $data['no']++ }} </td>
                            <td>
                                <b>{{ $item->fieldLang()['name'] }}</b> (<code>#{{ $item['slug'] }}</code>)
                                @if ($item['multiple_lang'])
                                <br>
                                <span class="badge badge-dark">
                                    @lang('global.form.input_caption.multiple_lang')
                                </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $item['approve'] ? 'success' : 'danger' }}">
                                    @lang('global.label.approval.'.$item['approve'])
                                </span>
                            </td>
                            <td>
                                @can('tag_standar')
                                <a href="javascript:void(0);" onclick="$(this).find('form').submit();" class="badge badge-{{ $item['standar'] ? 'main' : 'secondary' }}"
                                    title="Click to {{ __('global.label.optional.'.($item['standar'] ? 0 : 1)) }}">
                                    {{ __('global.label.optional.'.$item['standar']) }}
                                    <form action="{{ route('master.tags.standar', array_merge(['id' => $item['id']], $queryParam)) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                </a>
                                @else
                                <span class="badge badge-{{ $item['standar'] ? 'main' : 'secondary' }}">
                                    @lang('global.label.optional.'.$item['standar'])
                                </span>
                                @endcan
                            </td>
                            <td>
                                <span class="badge badge-dark">
                                    {{ $item->types()->count() }}
                                </span>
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
                                    @can ('tag_approval')
                                    <button type="button" class="btn icon-btn btn-sm btn-{{ $item['approve'] ? 'danger' : 'success' }} swal-approval"
                                        title="@lang('global.button.'.($item['approve'] ? 'reject' : 'approve').'_attribute', [
                                            'attribute' => __('master.tags.name')
                                        ])"
                                        onclick="$(this).find('#form-approval').submit();" 
                                        data-id="{{ $item['id'] }}"
                                        data-confirm="@lang('global.button.'.($item['approve'] ? 'reject' : 'approve'))"
                                        >
                                        <i class="fi fi-{{ $item['approve'] ? 'rr-cross' : 'rr-check' }}"></i>
                                        <form action="{{ route('master.tags.approval', array_merge(['id' => $item['id']], $queryParam))}}" 
                                            method="POST" id="form-approval-{{ $item['id'] }}" style="display: none;">
                                            @csrf
                                            @method('PUT')
                                        </form>
                                    </button>
                                    @endcan
                                    @can ('tag_update')
                                    <a href="{{ route('master.tags.edit', array_merge(['id' => $item['id']], $queryParam)) }}" class="btn icon-btn btn-sm btn-success" 
                                        title="@lang('global.button.edit_attribute', [
                                            'attribute' => __('master.tags.data.name')
                                        ])">
                                        <i class="fi fi-rr-pencil"></i>
                                    </a>
                                    @endcan
                                    @can ('tag_delete')
                                    <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete" 
                                        title="@lang('global.button.delete_attribute', [
                                            'attribute' => __('master.tags.name')
                                        ])"
                                        data-id="{{ $item['id'] }}"
                                    >
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" align="center">
                                <i>
                                    <strong class="text-muted">
                                    @if ($totalQueryParam > 0)
                                        ! @lang('global.data.not_found', [
                                            'attribute' => __('master.tags.name')
                                        ]) !
                                    @else
                                        ! @lang('global.data.empty', [
                                            'attribute' => __('master.tags.name')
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

            @if ($data['tags']->total() > 0)
            <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                <div class="small mb-3 m-lg-0">
                    @lang('pagination.showing') 
                    <strong>{{ $data['tags']->firstItem() }}</strong> - 
                    <strong>{{ $data['tags']->lastItem() }}</strong> 
                    @lang('pagination.of')
                    <strong>{{ $data['tags']->total() }}</strong>
                    @lang('global.label.record')
                </div>
                {{ $data['tags']->onEachSide(1)->links() }}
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
                        url: '/admin/master/tags/'+id+'/force',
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
                            text: "@lang('alert.text.delete_success', ['attribute' => __('master.tags.name')])"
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

        // approval
        $('.swal-approval').click(function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var confirmBtn = $(this).attr('data-confirm');
            Swal.fire({
                title: "@lang('alert.modal.title.approval_confirm')",
                text: "@lang('alert.modal.text.approval_attribute_confirm', ['attribute' => __('master.tags.name')])",
                icon: 'warning',
                confirmButtonText: "@lang('alert.modal.action.approval_yes')",
                customClass: {
                    confirmButton: "btn btn-warning btn-lg",
                    cancelButton: "btn btn-secondary btn-lg"
                },
                showLoaderOnConfirm: true,
                showCancelButton: true,
                allowOutsideClick: () => !Swal.isLoading(),
                cancelButtonText: "@lang('alert.modal.action.no_cancel')",
            }).then((result) => {
                if (result.value) {
                    $("#form-approval-" + id).submit();
                }
            })
        });
    });
</script>
@include('components.toastr')
@endsection