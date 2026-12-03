@extends('layouts.apps.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12 col-md-12">

            @php
                $checkPosition =
                    auth()->user()->can('member_media_update') &&
                    $data['member']['config']['media_order_by'] == 'position' &&
                    $data['member']['config']['media_order_type'] == 'ASC';
                $checkCreate =
                    auth()->user()->hasRole('webdev|super') ||
                    (auth()->user()->can('member_media_create') && $data['member']['config']['media_full_action']);
            @endphp

            <div class="card">
                <div class="card-header">
                    <h5 class="my-2">
                        @lang('member.media.table.name')
                    </h5>
                    <div class="box-btn">
                        <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                            data-target="#modals-slide" title="@lang('global.filter.caption')">
                            <i class="fi fi-rr-filter"></i>
                            <span>@lang('global.filter.caption')</span>
                        </button>

                        @if ($checkPosition && $data['medias']->total() > 1)
                            <a href="javascript:void(0);" class="btn btn-secondary w-icon"
                                onclick="$(this).find('form').submit();" title="@lang('global.button.reset_position')">
                                <i class="fi fi-rr-refresh"></i>
                                <span>@lang('global.button.reset_position')</span>
                                <form
                                    action="{{ route('member.media.resetPosition', ['memberId' => $data['member']['id']]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                </form>
                            </a>
                        @endif
                        @if ($checkCreate)
                            <a href="{{ route('member.media.create', ['memberId' => $data['member']['id'], 'category' => $data['category_id']]) }}"
                                class="btn btn-main w-icon" title="@lang('global.button.add_new_attribute', [
                                    'attribute' => __('member.media.name'),
                                ])">
                                <i class="fi fi-rr-add"></i>
                                <span>@lang('member.media.name')</span>
                            </a>
                        @endif
                    </div>

                    <!-- Modal Filter -->
                    <div class="modal modal-slide fade" id="modals-slide">
                        <div class="modal-dialog">
                            <form class="modal-content pb-0" action="" method="GET">
                                <input type="hidden" name="category" value="{{ $data['category_id'] }}">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                                        class="fi fi-rr-cross-small"></i></button>
                                <div class="modal-body mt-3">
                                    <div class="form-group">
                                        <label class="form-label" for="limit">@lang('global.filter.limit')</label>
                                        <select id="limit" class="form-control" name="limit" data-style="btn-default">
                                            @foreach (config('cmsConfig.system.filter.limit') as $item)
                                                <option value="{{ $item }}"
                                                    {{ request()->get('limit') == '' . $item . '' ? 'selected' : '' }}>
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
                                                <option value="{{ $item }}"
                                                    {{ request()->get('publish') == '' . $item . '' ? 'selected' : '' }}>
                                                    @lang('global.label.publish.' . $item)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="" for="search-filter">@lang('global.filter.search')</label>
                                        <input id="search-filter" type="text" class="form-control" name="q"
                                            value="{{ request()->get('q') }}" placeholder="@lang('global.filter.search_keyword')">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="box-btn justify-content-between w-100 m-0">
                                        @if ($totalQueryParam > 0)
                                            <a href="{{ url()->current() }}?category={{ $data['category_id'] }}"
                                                class="btn btn-default w-100 text-bolder">Clear @lang('global.filter.caption')</a>
                                        @endif
                                        <button type="submit" class="btn btn-main w-100">@lang('global.filter.caption')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @lang('member.name') : <b class="text-main">{{ $data['member']['company_name'] }}</b>
                    <br>
                    category : <b class="text-main">{{ isset($data['category_name']) ? $data['category_name'] : '' }}</b>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px;">#</th>
                                <th>@lang('global.table.column_name.title')</th>
                                <th style="width: 120px;"></th>
                                <th style="width: 100px;">@lang('global.table.column_name.status')</th>
                                <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                                <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                                @if ($checkPosition)
                                    <th class="text-center" style="width: 110px;"></th>
                                @endif
                                <th class="text-center" style="width: 110px;"></th>
                            </tr>
                        </thead>
                        <tbody class="{{ $data['medias']->total() > 1 ? 'drag' : '' }}">
                            @forelse ($data['medias'] as $item)
                                <tr {!! $checkPosition && $data['medias']->total() > 1
                                    ? 'id="' . $item['id'] . '" style="cursor: move;"  title="' . __('global.label.drag_position') . '"'
                                    : '' !!}>
                                    <td>{{ $data['no']++ }}</td>

                                    <td>
                                        @if (!empty($item->fieldLang()['title']))
                                            {!! $item->fieldLang()['title'] !!}
                                        @else
                                            <small><i>@lang('global.data.field_empty', [
                                                'attribute' => __('global.table.column_name.title'),
                                            ])</i></small>
                                        @endif
                                        <br>
                                        @if ($item['locked'])
                                            <span class="badge badge-danger" title="@lang('global.form.input_description.locked')">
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
                                    <td class="text-center">

                                        @if ($item['category'] == 3)
                                            <a href="{{ route('member.media.download', ['id' => $item->id, 'memberId' => $data['member']['id']]) }}"
                                                class="btn btn-sm btn-main w-icon">
                                                <i class="las la-download"></i>
                                                <span>Download</span>
                                            </a>
                                        @else
                                            @if ($item['files']['file'] != null)
                                                <a href="{{ $item['file_src'] }}" class="img-thumbnail"
                                                    data-fancybox="gallery">
                                                    <div class="thumbnail-img">
                                                        <img src="{{ $item['file_src'] }}" alt=""
                                                            class="img-fluid">
                                                    </div>
                                                </a>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if (auth()->user()->hasRole('webdev|super') ||
                                                (auth()->user()->can('member_media_update') && $data['member']['config']['media_full_action']))
                                            <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                class="badge badge-{{ $item['publish'] ? 'main' : 'warning' }}"
                                                title="Click to {{ __('global.label.publish.' . ($item['publish'] ? 0 : 1)) }}">
                                                {{ __('global.label.publish.' . $item['publish']) }}
                                                <form
                                                    action="{{ route('member.media.publish', ['memberId' => $item['member_id'], 'id' => $item['id']]) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                </form>
                                            </a>
                                        @else
                                            <span class="badge badge-{{ $item['publish'] ? 'main' : 'warning' }}">
                                                {{ __('global.label.publish.' . $item['publish']) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $item['created_at']->format('d F Y (H:i A)') }}
                                        @if ($item['createBy'])
                                            <br>
                                            <small class="text-muted"><i>@lang('global.label.by') :
                                                    {{ $item['createBy']['name'] }}</i></small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $item['updated_at']->format('d F Y (H:i A)') }}
                                        @if ($item['updateBy'])
                                            <br>
                                            <small class="text-muted"><i>@lang('global.label.by') :
                                                    {{ $item['updateBy']['name'] }}</i></small>
                                        @endif
                                    </td>
                                    @if ($checkPosition)
                                        <td>
                                            <div class="box-btn flex-wrap justify-content-end change-position">
                                                {{-- position --}}
                                                @if ($item->where('member_id', $item['member_id'])->min('position') != $item['position'])
                                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                        class="btn icon-btn btn-sm btn-secondary"
                                                        title="@lang('global.label.position_up')">
                                                        <i class="fi fi-rr-caret-up"></i>
                                                        <form
                                                            action="{{ route('member.media.position', ['memberId' => $item['member_id'], 'id' => $item['id'], 'position' => $item['position'] - 1, 'type' => 'up']) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                    </a>
                                                @endif
                                                @if ($item->where('member_id', $item['member_id'])->max('position') != $item['position'])
                                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                        class="btn icon-btn btn-sm btn-secondary"
                                                        title="@lang('global.label.position_down')">
                                                        <i class="fi fi-rr-caret-down"></i>
                                                        <form
                                                            action="{{ route('member.media.position', ['memberId' => $item['member_id'], 'id' => $item['id'], 'position' => $item['position'] + 1, 'type' => 'down']) }}"
                                                            method="POST">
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
                                            {{-- edit --}}
                                            @can('member_media_update')
                                                <a href="{{ route('member.media.edit', ['memberId' => $item['member_id'], 'id' => $item['id'], 'category' => $item['category']]) }}"
                                                    class="btn icon-btn btn-sm btn-success" title="@lang('global.button.edit_attribute', [
                                                        'attribute' => __('member.media.name'),
                                                    ])">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                            @endcan
                                            {{-- delete --}}
                                            @if (auth()->user()->hasRole('webdev|super') ||
                                                    (auth()->user()->can('member_media_delete') && $data['member']['config']['media_full_action']))
                                                @if (!$item['locked'])
                                                    <button type="button"
                                                        class="btn icon-btn btn-sm btn-danger swal-delete"
                                                        title="@lang('global.button.delete_attribute', [
                                                            'attribute' => __('member.media.name'),
                                                        ])"
                                                        data-member-id="{{ $item['member_id'] }}"
                                                        data-id="{{ $item['id'] }}">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </button>
                                                @endif
                                            @endif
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
                                                        'attribute' => __('member.media.name'),
                                                    ]) !
                                                @else
                                                    ! @lang('global.data.empty', [
                                                        'attribute' => __('member.media.name'),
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

                @if ($data['medias']->total() > 0)
                    <div
                        class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                        <div class="small mb-3 m-lg-0">
                            @lang('pagination.showing')
                            <strong>{{ $data['medias']->firstItem() }}</strong> -
                            <strong>{{ $data['medias']->lastItem() }}</strong>
                            @lang('pagination.of')
                            <strong>{{ $data['medias']->total() }}</strong>
                            @lang('global.label.record')
                        </div>
                        {{ $data['medias']->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/jquery-ui.js') }}"></script>
    <script>
        // sort
        $(function() {
            var refreshNeeded = false;
            $(".drag").sortable({
                connectWith: '.drag',
                update: function(event, ui) {
                    var data = $(this).sortable('toArray');
                    var memberId = '{{ $data['member']['id'] }}';
                    $.ajax({
                        data: {
                            'data': data
                        },
                        url: '/admin/member/' + memberId + '/media/position-drag',
                        type: 'POST',
                        dataType: 'json',
                        success: function() {
                            refreshNeeded = true;
                        },
                        error: function(argument, error) {
                            refreshNeeded = true;
                        },
                    });
                },
            }).disableSelection();

            $(document).ajaxStop(function() {
                if (refreshNeeded) {
                    $('.change-position').hide();
                }
            });
        });

        $(document).ready(function() {
            // delete
            $('.swal-delete').on('click', function() {
                var memberId = $(this).attr('data-member-id');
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
                            url: '/admin/member/' + memberId + '/media/' + id +
                                '/force',
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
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
                                text: 'Error while deleting data. Error Message: ' +
                                    error.responseJSON.message
                            })
                        });
                    }
                }).then(response => {
                    if (response.value) {
                        if (response.value.status == 200) {
                            Swal.fire({
                                icon: 'success',
                                text: "@lang('alert.text.delete_success', ['attribute' => __('member.media.name')])"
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
