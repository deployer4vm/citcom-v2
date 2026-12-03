@extends('layouts.apps.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12 col-md-12">

            @if ($data['latest'])
                <div class="card">
                    <iframe src="{{ $data['latest'] ? $data['latest']['file_src'] : '' }}" width="100%" height="750"
                        frameborder="0" scrolling="auto"></iframe>
                </div>
            @endif

            @php
                $checkPosition =
                    auth()->user()->can('document_file_update') &&
                    $data['document']['config']['file_order_by'] == 'position' &&
                    $data['document']['config']['file_order_type'] == 'ASC';
                $checkCreate = auth()->user()->hasRole('webdev|super') || auth()->user()->can('document_file_create');
            @endphp

            <div class="card">
                <div class="card-header">
                    <h5 class="my-2">
                        @lang('document.file.table.name')
                    </h5>
                    <div class="box-btn">
                        <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                            data-target="#modals-slide" title="@lang('global.filter.caption')">
                            <i class="fi fi-rr-filter"></i>
                            <span>@lang('global.filter.caption')</span>
                        </button>

                        @if ($checkPosition && $data['document_files']->total() > 1)
                            <a href="javascript:void(0);" class="btn btn-secondary w-icon"
                                onclick="$(this).find('form').submit();" title="@lang('global.button.reset_position')">
                                <i class="fi fi-rr-refresh"></i>
                                <span>@lang('global.button.reset_position')</span>
                                <form
                                    action="{{ route('document.file.resetPosition', ['documentId' => $data['document']['id']]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                </form>
                            </a>
                        @endif
                        @if ($checkCreate)
                            @if (!auth()->user()->hasRole('member'))
                                <a href="{{ route('document.file.create', ['documentId' => $data['document']['id']]) }}"
                                    class="btn btn-main w-icon" title="@lang('global.button.add_new_attribute', [
                                        'attribute' => __('document.file.name'),
                                    ])">
                                    <i class="fi fi-rr-add"></i>
                                    <span>@lang('document.file.name')</span>
                                </a>
                            @endif
                        @endif
                    </div>

                    <!-- Modal Filter -->
                    <div class="modal modal-slide fade" id="modals-slide">
                        <div class="modal-dialog">
                            <form class="modal-content pb-0" action="" method="GET">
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
                                    @if (!auth()->user()->hasRole('member'))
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
                                    @endif
                                    <div class="form-group">
                                        <label class="" for="search-filter">@lang('global.filter.search')</label>
                                        <input id="search-filter" type="text" class="form-control" name="q"
                                            value="{{ request()->get('q') }}" placeholder="@lang('global.filter.search_keyword')">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="box-btn justify-content-between w-100 m-0">
                                        @if ($totalQueryParam > 0)
                                            <a href="{{ url()->current() }}"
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
                    @lang('document.name') : <b class="text-main">{!! Str::limit($data['document']->fieldLang()['name'], 20) !!}</b>
                </div>

                <div class="table-responsive">
                    @role('member')
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 10px;" @if ($data['document']['config']['file_selected']) colspan="2" @endif>#</th>
                                    <th>@lang('document.file.column_name.title')</th>
                                    <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                                    <th>@lang('document.file.column_name.download')</th>
                                    <th>@lang('document.file.column_name.file')</th>
                                    <th class="text-center" style="width: 110px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['document_files'] as $key => $item)
                                    <tr>
                                        <td>{{ $data['no']++ }}</td>
                                        <td>
                                            {!! !empty($item->fieldLang()->title)
                                                ? Str::limit($item->fieldLang()->title, 30)
                                                : __('global.data.empty', [
                                                    'attribute' => __('document.file.name'),
                                                ]) !!}
                                            @if (!empty($item->fieldLang()->description))
                                                <br>
                                                <small class="text-muted">{!! Str::limit($item->fieldLang()->description, 45) !!}</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $item['created_at']->format('d F Y (H:i A)') }}
                                            @if (!empty($item['created_by']))
                                                <br>
                                                <span class="text-muted"> @lang('global.label.by') :
                                                    {{ $item['createBy'] != null ? $item['createBy']['name'] : 'User Deleted' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">{{ $item['download'] }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('document.download', ['id' => $item['id']]) }}" target="_blank"
                                                title="@lang('global.download')">
                                                {{ $item['file'] }}
                                            </a>
                                            @if ($item['approved'] != 1)
                                                <br>
                                                <small class="form-text text-danger">@lang('global.approval_info')</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="box-btn flex-wrap justify-content-end">
                                                {{-- preview --}}
                                                <button type="button" class="btn btn-primary icon-btn btn-sm modals-preview"
                                                    data-toggle="modal" data-target="#preview-doc"
                                                    data-doc="{{ $item['file_src'] }}" title="@lang('global.preview')">
                                                    <i class="fi fi-rr-play-alt"></i>
                                                </button>
                                                @if (!auth()->user()->hasRole('member'))
                                                    @can('document_file_update')
                                                        <a href="{{ route('document.file.edit', array_merge(['documentId' => $item['document_id'], 'id' => $item['id']], $queryParam)) }}"
                                                            class="btn icon-btn btn-sm btn-success" title="@lang('global.edit_attr', [
                                                                'attribute' => __('document.file.name'),
                                                            ])">
                                                            <i class="fi fi-rr-pencil"></i>
                                                        </a>
                                                    @endcan
                                                    @can('document_file_delete')
                                                        @if ($item['locked'] == 0)
                                                            <button type="button"
                                                                class="btn btn-danger icon-btn btn-sm swal-delete"
                                                                title="@lang('global.delete_attr', [
                                                                    'attribute' => __('document.file.name'),
                                                                ])"
                                                                data-document-id="{{ $item['document_id'] }}"
                                                                data-id="{{ $item['id'] }}">
                                                                <i class="fi fi-rr-trash"></i>
                                                            </button>
                                                        @endif
                                                    @endcan
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 10px;" @if ($data['document']['config']['file_selected']) colspan="2" @endif>#</th>
                                    <th>@lang('document.file.column_name.file')</th>
                                    <th>@lang('document.file.column_name.title')</th>
                                    <th>@lang('document.file.column_name.type')</th>
                                    <th>@lang('document.file.column_name.download')</th>
                                    <th style="width: 100px;">@lang('global.table.column_name.status')</th>
                                    <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                                    <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                                    @if ($checkPosition)
                                        <th class="text-center" style="width: 110px;"></th>
                                    @endif
                                    <th class="text-center" style="width: 110px;"></th>
                                </tr>
                            </thead>
                            <tbody class="{{ $data['document_files']->total() > 1 ? 'drag' : '' }}">
                                @foreach ($data['document_files'] as $key => $item)
                                    <tr id="{{ $item['id'] }}" style="cursor: move;">
                                        <td>{{ $data['no']++ }}</td>
                                        @if ($data['document']['config']['file_selected'])
                                            <td>
                                                @can('file_selected')
                                                    <a href="javascript:void(0);" type="button"
                                                        onclick="$(this).find('form').submit();"
                                                        class="btn icon-btn btn-sm btn-{{ $item['selected'] ? 'warning' : 'secondary' }}"
                                                        title="Click to {{ __('content.post.data.label.selected_' . ($item['selected'] ? 0 : 1)) }}">
                                                        <i class="fi fi-rr-star"></i>
                                                        <form
                                                            action="{{ route('document.file.selected', ['documentId' => $item['document_id'], 'id' => $item['id']]) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                    </a>
                                                @else
                                                    <button type="button"
                                                        class="btn icon-btn btn-sm btn-{{ $item['selected'] ? 'warning' : 'secondary' }}"
                                                        title="{{ __('content.post.data.label.selected_' . ($item['selected'] ? 0 : 1)) }}">
                                                        <i class="fi fi-rr-star"></i>
                                                    </button>
                                                @endcan
                                            </td>
                                        @endif
                                        <td>
                                            <a href="{{ route('document.download', ['id' => $item['id']]) }}" target="_blank"
                                                title="@lang('global.download')">
                                                {{ $item['file'] }}
                                            </a>
                                            @if ($item['approved'] != 1)
                                                <br>
                                                <small class="form-text text-danger">@lang('global.approval_info')</small>
                                            @endif
                                        </td>
                                        <td>
                                            {!! !empty($item->fieldLang()->title)
                                                ? Str::limit($item->fieldLang()->title, 30)
                                                : __('global.data.empty', [
                                                    'attribute' => __('document.file.name'),
                                                ]) !!}
                                            @if (!empty($item->fieldLang()->description))
                                                <br>
                                                <small class="text-muted">{!! Str::limit($item->fieldLang()->description, 45) !!}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($item['type'])
                                                @case(1)
                                                    <span
                                                        class="badge badge-danger">{{ config('cmsConfig.module.document.file.type.' . $item['type']) }}</span>
                                                @break

                                                @case(2)
                                                    <span
                                                        class="badge badge-secondary">{{ config('cmsConfig.module.document.file.type.' . $item['type']) }}</span>
                                                @break

                                                @default
                                                    <span
                                                        class="badge badge-success">{{ config('cmsConfig.module.document.file.type.' . $item['type']) }}</span>
                                            @endswitch
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">{{ $item['download'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            @can('document_file_update')
                                                <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                    class="badge badge-{{ $item['publish'] == 1 ? 'main' : 'warning' }}"
                                                    title="{{ __('global.label.publish.' . $item['publish']) }}">
                                                    {{ __('global.label.publish.' . $item['publish']) }}
                                                    <form
                                                        action="{{ route('document.file.publish', ['documentId' => $item['document_id'], 'id' => $item['id']]) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                    </form>
                                                </a>
                                            @else
                                                <span
                                                    class="badge badge-{{ $item['publish'] == 1 ? 'main' : 'warning' }}">{{ __('global.label.publish.' . $item['publish']) }}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            {{ $item['created_at']->format('d F Y (H:i A)') }}
                                            @if (!empty($item['created_by']))
                                                <br>
                                                <span class="text-muted"> @lang('global.label.by') :
                                                    {{ $item['createBy'] != null ? $item['createBy']['name'] : 'User Deleted' }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $item['updated_at']->format('d F Y (H:i A)') }}
                                            @if (!empty($item['updated_by']))
                                                <br>
                                                <span class="text-muted"> @lang('global.label.by') :
                                                    {{ $item['updateBy'] != null ? $item['updateBy']['name'] : 'User Deleted' }}</span>
                                            @endif
                                        </td>
                                        @if ($data['document']['config']['file_order_by'] == 'position')
                                            <td>
                                                <div class="box-btn flex-wrap justify-content-center">
                                                    @if (Auth::user()->can('document_file_update') &&
                                                            $item->where('document_id', $item['document_id'])->min('position') != $item['position']
                                                    )
                                                        <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                            class="btn icon-btn btn-sm btn-dark" title="@lang('global.position')">
                                                            <i class="fi fi-rr-arrow-small-up"></i>
                                                            <form
                                                                action="{{ route('document.file.position', ['documentId' => $item['document_id'], 'id' => $item['id'], 'position' => $item['position'] - 1]) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                            </form>
                                                        </a>
                                                    @else
                                                        <button type="button" class="btn icon-btn btn-sm btn-secondary"
                                                            title="@lang('global.position')" disabled>
                                                            <i class="fi fi-rr-arrow-small-up"></i>
                                                        </button>
                                                    @endif
                                                    @if (Auth::user()->can('document_file_update') &&
                                                            $item->where('document_id', $item['document_id'])->max('position') != $item['position']
                                                    )
                                                        <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                            class="btn icon-btn btn-sm btn-dark" title="@lang('global.position')">
                                                            <i class="fi fi-rr-arrow-small-down"></i>
                                                            <form
                                                                action="{{ route('document.file.position', ['documentId' => $item['document_id'], 'id' => $item['id'], 'position' => $item['position'] + 1]) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                            </form>
                                                        </a>
                                                    @else
                                                        <button type="button" class="btn icon-btn btn-sm btn-secondary"
                                                            title="@lang('global.position')" disabled>
                                                            <i class="fi fi-rr-arrow-small-down"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        @endif
                                        <td>
                                            <div class="box-btn flex-wrap justify-content-end">
                                                {{-- preview --}}
                                                <button type="button" class="btn btn-primary icon-btn btn-sm modals-preview"
                                                    data-toggle="modal" data-target="#preview-doc"
                                                    data-doc="{{ $item['file_src'] }}" title="@lang('global.preview')">
                                                    <i class="fi fi-rr-play-alt"></i>
                                                </button>
                                                @can('document_file_update')
                                                    <a href="{{ route('document.file.edit', array_merge(['documentId' => $item['document_id'], 'id' => $item['id']], $queryParam)) }}"
                                                        class="btn icon-btn btn-sm btn-success" title="@lang('global.edit_attr', [
                                                            'attribute' => __('document.file.name'),
                                                        ])">
                                                        <i class="fi fi-rr-pencil"></i>
                                                    </a>
                                                @endcan
                                                @can('document_file_delete')
                                                    @if ($item['locked'] == 0)
                                                        <button type="button" class="btn btn-danger icon-btn btn-sm swal-delete"
                                                            title="@lang('global.delete_attr', [
                                                                'attribute' => __('document.file.name'),
                                                            ])"
                                                            data-document-id="{{ $item['document_id'] }}"
                                                            data-id="{{ $item['id'] }}">
                                                            <i class="fi fi-rr-trash"></i>
                                                        </button>
                                                    @endif
                                                @endcan
                                                <a href="{{ route('document.log.list', array_merge(['documentId' => $item['document_id'], 'id' => $item['id']], $queryParam)) }}"
                                                    class="btn icon-btn btn-sm btn-warning" title="@lang('global.edit_attr', [
                                                        'attribute' => __('document.file.name'),
                                                    ])">
                                                    <i class="fi fi-rr-time-past"></i>
                                                </a>
                                                @if (Auth::user()->hasRole('developer|super|support|admin') && config('cms.module.document.file.approval') == true)
                                                    <a href="javascript:void(0);"
                                                        onclick="$(this).find('#form-approval').submit();"
                                                        class="btn icon-btn btn-sm btn-default"
                                                        title="{{ $item['approved'] == 1 ? __('global.label.flags.0') : __('global.label.flags.1') }}">
                                                        <i
                                                            class="fi fi-rr-{{ $item['approved'] == 1 ? 'ban text-danger' : 'check text-success' }}"></i>
                                                        <form
                                                            action="{{ route('document.file.approved', ['documentId' => $item['document_id'], 'id' => $item['id']]) }}"
                                                            method="POST" id="form-approval">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endrole

                </div>

                @if ($data['document_files']->total() > 0)
                    <div
                        class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                        <div class="small mb-3 m-lg-0">
                            @lang('pagination.showing')
                            <strong>{{ $data['document_files']->firstItem() }}</strong> -
                            <strong>{{ $data['document_files']->lastItem() }}</strong>
                            @lang('pagination.of')
                            <strong>{{ $data['document_files']->total() }}</strong>
                            @lang('global.label.record')
                        </div>
                        {{ $data['document_files']->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- modal preview --}}
    <div class="modal fade" id="preview-doc">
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

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default w-icon" data-dismiss="modal"
                        title="@lang('global.button.close')">
                        <i class="fi fi-rr-cross-circle"></i> <span>@lang('global.button.close')</span>
                    </button>
                </div>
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
                    var documentId = '{{ $data['document']['id'] }}';
                    $.ajax({
                        data: {
                            'data': data
                        },
                        url: '/admin/document/' + documentId + '/file/position-drag',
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

        // modals preview
        $('.modals-preview').click(function() {
            var doc = $(this).data('doc');

            $('.modal-body').html(`
             <iframe src="` + doc + `" width="100%" height="400"
                frameborder="0" scrolling="auto"></iframe>
            `);
        });

        $(document).ready(function() {
            // delete
            $('.swal-delete').on('click', function() {
                var documentId = $(this).attr('data-document-id');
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
                            url: '/admin/document/' + documentId + '/file/' + id +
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
                                text: "@lang('alert.text.delete_success', ['attribute' => __('document.file.name')])"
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
