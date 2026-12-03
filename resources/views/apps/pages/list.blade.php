@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-12 col-lg-12 col-md-12">

        @php
            $isWebdev = auth()->user()->hasRole('webdev|super');
            $checkPosition = config('cmsConfig.module.page.ordering.default.position') == 'ASC';
            $checkApproval = config('cmsConfig.module.page.approval.active');
        @endphp
        <div class="card">
            <div class="card-header">
                <h5 class="my-2">
                    @lang('page.table.name')
                </h5>
                <div class="box-btn">
                    <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                        data-target="#modals-slide" title="@lang('global.filter.caption')">
                        <i class="fi fi-rr-filter"></i>
                        <span>@lang('global.filter.caption')</span>
                    </button>
                    @role('webdev|super')
                    @if ($checkPosition && $data['pages']->total() > 1)
                    <a href="javascript:void(0);" class="btn btn-secondary w-icon" onclick="$(this).find('form').submit();"
                        title="@lang('global.button.reset_position')">
                        <i class="fi fi-rr-refresh"></i>
                        <span>@lang('global.button.reset_position')</span>
                        <form action="{{ route('page.resetPosition') }}" method="POST">
                            @csrf
                            @method('PUT')
                        </form>
                    </a>
                    @endif
                    <a href="{{ route('page.create') }}" class="btn btn-main w-icon" title="@lang('global.button.add_new_attribute', [
                            'attribute' => __('page.name')
                        ])">
                        <i class="fi fi-rr-add"></i>
                        <span>@lang('page.name')</span>
                    </a>
                    @endrole
                </div>

                <!-- Modal Filter -->
                <div class="modal modal-slide fade" id="modals-slide">
                    <div class="modal-dialog">
                        <form class="modal-content pb-0" action="" method="GET">
                            <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close"><i class="fi fi-rr-cross-small"></i></button>
                            <div class="modal-body mt-3">
                                <div class="form-group">
                                    <label class="" for="search-filter">@lang('global.filter.search')</label>
                                    <input id="search-filter" type="text" class="form-control" name="q" value="{{ request()->get('q') }}"
                                        placeholder="@lang('global.filter.search_keyword')">
                                </div>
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
                                    <label class="form-label" for="publish">@lang('global.table.column_name.status')</label>
                                    <select name="publish" class="form-control">
                                        <option value=" ">-- @lang('global.label.show_all') --</option>
                                        @foreach ([1, 0] as $item)
                                        <option value="{{ $item }}" {{ request()->get('publish') == ''.$item.'' ? 'selected' : '' }}>
                                            @lang('global.label.publish.'.$item)
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="" for="only_direct_children">@lang('page.table.filter.is_only_parent')</label>
                                    <select name="only_direct_children" class="form-control">
                                        <option value=" ">-- @lang('global.label.show_all') --</option>
                                        <option value="1" {{ request()->get('only_direct_children') == ''.$item.'' ? 'selected' : '' }}>
                                            @lang('page.table.filter.is_only_parent_option.yes')
                                        </option>
                                        <option value="0" {{ request()->get('only_direct_children') == ''.$item.'' ? 'selected' : '' }}>
                                            @lang('page.table.filter.is_only_parent_option.no')
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="" for="detail">@lang('page.table.filter.has_detail')</label>
                                    <select name="detail" class="form-control">
                                        <option value=" ">-- @lang('global.label.show_all') --</option>
                                        <option value="1" {{ request()->get('detail') == ''.$item.'' ? 'selected' : '' }}>
                                            @lang('page.table.filter.has_detail_option.yes')
                                        </option>
                                        <option value="0" {{ request()->get('detail') == ''.$item.'' ? 'selected' : '' }}>
                                            @lang('page.table.filter.has_detail_option.no')
                                        </option>
                                    </select>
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
                            <th>@lang('global.table.column_name.title')</th>
                            @if ($checkApproval)
                            <th style="width: 100px;">@lang('global.table.column_name.approval')</th>
                            @endif
                            <th style="width: 100px;">@lang('global.table.column_name.status')</th>
                            <th style="width: 100px;">@lang('global.table.column_name.hits')</th>
                            <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                            <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                            @if ($isWebdev && $checkPosition)
                            <th class="text-center" style="width: 100px;"></th>
                            @endif
                            <th class="text-center" style="width: 210px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['pages'] as $item)
                        <tr>
                            <td>{{ $data['no']++ }} </td>
                            <td>
                                @if (!$item['level'])
                                <b>{!! Str::limit($item->fieldLang()['title'], 30) !!}</b>
                                @else
                                <i>{{ str_repeat('---', $item['level']) }} {{ Str::limit($item->fieldLang()['title'], 30) }}</i>
                                @endif
                                @if ($item['detail'] && $item['publish'])
                                <a href="{{ !$item['level'] ? route('page.read.'.$item['slug']) : route('page.read.child.'.$item['slug']) }}"
                                    target="_blank" title="@lang('global.label.view_detail')">
                                    <i class="fi fi-rr-link"></i>
                                </a>
                                @endif
                                <br>
                                @if ($item['locked'])
                                <span class="badge badge-danger"
                                    title="@lang('global.form.input_description.locked')">
                                    <i class="fi fi-rr-lock"></i>
                                    @lang('global.form.input_caption.locked')
                                </span>
                                @endif
                                @if ($item['multiple_lang'])
                                <span class="badge badge-dark">
                                    @lang('global.form.input_caption.multiple_lang')
                                </span>
                                @endif
                            </td>
                            @if ($checkApproval)
                            <td>
                                <span class="badge badge-{{ $item['approval'] == 1 ? 'success' : ($item['approval'] == 2 ? 'secondary' : 'danger') }}">
                                    @lang('global.label.approval.'.$item['approval'])
                                </span>
                            </td>
                            @endif
                            <td>
                                @can ('page_update')
                                <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                    class="badge badge-{{ $item['publish'] ? 'main' : 'warning' }}"
                                    title="Click to {{ __('global.label.publish.'.($item['publish'] ? 0 : 1)) }}">
                                    {{ __('global.label.publish.'.$item['publish']) }}
                                    <form action="{{ route('page.publish', ['id' => $item['id']]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                </a>
                                @else
                                <span class="badge badge-{{ $item['publish'] ? 'main' : 'warning' }}">
                                    {{ __('global.label.publish.'.$item['publish']) }}
                                </span>
                                @endcan
                            </td>
                            <td>
                                @if ($item['detail'])
                                <span class="badge badge-dark">{{ $item['hits'] }}</span>
                                @else
                                <small><i>@lang('global.label.no_page')</i></small>
                                @endif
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
                            @php
                                $checkMedia = (auth()->user()->can('page_media') &&
                                    config('cmsConfig.module.page.active_childs.media') &&
                                    $item['config']['media']
                                );
                                $checkChild = $isWebdev || (
                                    auth()->user()->can('page_create') &&
                                    $item['config']['child_create']
                                );
                            @endphp
                            @if ($isWebdev && $checkPosition)
                            <td>
                                <div class="box-btn flex-wrap justify-content-end">
                                    {{-- position --}}
                                    @if ($item->where('parent', $item['parent'])->min('position') != $item['position'])
                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                        class="btn icon-btn btn-sm btn-secondary" title="@lang('global.label.position_up')">
                                        <i class="fi fi-rr-caret-up"></i>
                                        <form action="{{ route('page.position', ['id' => $item['id'], 'position' => 'up']) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                        </form>
                                    </a>
                                    @endif
                                    @if ($item->where('parent', $item['parent'])->max('position') != $item['position'])
                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                        class="btn icon-btn btn-sm btn-secondary" title="@lang('global.label.position_down')">
                                        <i class="fi fi-rr-caret-down"></i>
                                        <form action="{{ route('page.position', ['id' => $item['id'], 'position' => 'down']) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                        </form>
                                    </a>
                                    @endif
                                </div>
                            </td>
                            @endif
                            <td>
                                <div class="box-btn flex-wrap justify-content-end">
                                    @if ($checkApproval)
                                    {{-- approval --}}
                                    @if (auth()->user()->can('page_approval') && !auth()->user()->hasRole(config('cmsConfig.module.page.approval.role')))
                                    <div class="box-btn flex-wrap justify-content-end">
                                        <button type="button"
                                            class="btn icon-btn btn-sm btn-dark m-0"
                                            data-toggle="dropdown">
                                            <i class="fi fi-br-menu-dots"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @if ($item['approval'] != 0)
                                            <a href="javascript:void(0);" class="dropdown-item" onclick="$(this).find('form').submit();">
                                                <i class="fi fi-rr-cross-small"></i>
                                                @lang('global.label.approval.0')
                                                <form action="{{ route('page.approval', ['id' => $item['id'], 'approval' => 0]) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                </form>
                                            </a>
                                            @endif
                                            @if ($item['approval'] != 1)
                                            <a href="javascript:void(0);" class="dropdown-item" onclick="$(this).find('form').submit();">
                                                <i class="fi fi-rr-check"></i>
                                                @lang('global.label.approval.1')
                                                <form action="{{ route('page.approval', ['id' => $item['id'], 'approval' => 1]) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                </form>
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                    @if (auth()->user()->hasRole(config('cmsConfig.module.page.approval.role')) && $item['approval'] == 0)
                                    <div class="box-btn flex-wrap justify-content-end">
                                        <button type="button"
                                            class="btn icon-btn btn-sm btn-dark m-0"
                                            data-toggle="dropdown">
                                            <i class="fi fi-br-menu-dots"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a href="javascript:void(0);" class="dropdown-item" onclick="$(this).find('form').submit();">
                                                <i class="fi fi-rs-check-circle"></i>
                                                @lang('global.label.approval_request')
                                                <form action="{{ route('page.approval', ['id' => $item['id'], 'approval' => 2]) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                </form>
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                    {{-- create child --}}
                                    @if ($checkChild)
                                    <a href="{{ route('page.create', ['parent' => $item['id']]) }}"
                                        class="btn icon-btn btn-sm btn-main"
                                        title="@lang('page.table.column_name.action.add_child')">
                                        <i class="fi fi-rr-add"></i>
                                    </a>
                                    @endif
                                    {{-- media --}}
                                    @if ($checkMedia)
                                    <a href="{{route('page.media.list', ['pageId' => $item['id']])}}"
                                        class="btn icon-btn btn-sm btn-primary"
                                        title="@lang('page.media.name')">
                                        <i class="fi fi-rr-folders"></i>
                                    </a>
                                    @endif
                                    @can('page_update')
                                    {{-- edit --}}
                                    <a href="{{ route('page.edit', ['id' => $item['id']]) }}"
                                        class="btn icon-btn btn-sm btn-success"
                                        title="@lang('global.button.edit_attribute', [
                                            'attribute' => __('page.name')
                                        ])">
                                        <i class="fi fi-rr-pencil"></i>
                                    </a>
                                    @endcan
                                    {{-- delete --}}
                                    @if (auth()->user()->can('page_delete') && !$item['locked'])
                                    <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete"
                                        title="@lang('global.button.delete_attribute', [
                                            'attribute' => __('page.name')
                                        ])"
                                        data-id="{{ $item['id'] }}"
                                        >
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                    @endif
                                    {{-- Filter Child By This ID --}}
                                    <a type="button" class="btn icon-btn btn-sm btn-dark"
                                        title="@lang('global.filter.caption') @lang('page.name')"
                                        href="{{ route('page.list', ['parent_id' => $item['id']]) }}">
                                        <i class="fi fi-rr-filter"></i>
                                    </a>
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
                                            'attribute' => __('page.name')
                                        ]) !
                                    @else
                                        ! @lang('global.data.empty', [
                                            'attribute' => __('page.name')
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

            @if ($data['pages']->total() > 0)
            <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                <div class="small mb-3 m-lg-0">
                    @lang('pagination.showing')
                    <strong>{{ $data['pages']->firstItem() }}</strong> -
                    <strong>{{ $data['pages']->lastItem() }}</strong>
                    @lang('pagination.of')
                    <strong>{{ $data['pages']->total() }}</strong>
                    @lang('global.label.record')
                </div>
                {{ $data['pages']->onEachSide(1)->links() }}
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
                        url: '/admin/page/'+id+'/force',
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
                            text: "@lang('alert.text.delete_success', ['attribute' => __('page.name')])"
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
