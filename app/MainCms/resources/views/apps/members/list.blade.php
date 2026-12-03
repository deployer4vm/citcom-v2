@extends('layouts.apps.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <style>
        .sort-icon {
            cursor: pointer;
            font-size: 0.8em;
            margin-left: 5px;
            display: inline;
        }
    </style>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12 col-md-12">
            @php
                $checkPosition =
                    auth()->user()->can('member_update') &&
                    !auth()->user()->hasRole('member') &&
                    config('cmsConfig.module.member.ordering.default.position') == 'ASC';
                $checkApproval =
                    auth()->user()->can('member_approval') &&
                    !auth()->user()->hasRole(config('cmsConfig.module.member.approval.member.role')) &&
                    config('cmsConfig.module.member.approval.member.active');
            @endphp
            <div class="card">
                <div class="card-header">
                    <h5 class="my-2">
                        @lang('member.table.name')
                    </h5>
                    <div class="box-btn">
                        <a href="javascript:;"
                            onclick="event.preventDefault(); document.getElementById('download').submit();"
                            class="btn btn-success w-icon" title="@lang('global.button.download')">
                            <i class="fi fi-rr-download"></i>
                            <span>@lang('global.button.download')</span>
                            <form id="download" action="{{ route('member.export') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                        </a>
                        <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                            data-target="#modals-slide" title="@lang('global.filter.caption')">
                            <i class="fi fi-rr-filter"></i>
                            <span>@lang('global.filter.caption')</span>
                        </button>
                        @if ($checkPosition && $data['members']->total() > 1)
                            <a href="javascript:void(0);" class="btn btn-secondary w-icon"
                                onclick="$(this).find('form').submit();" title="@lang('global.button.reset_position')">
                                <i class="fi fi-rr-refresh"></i>
                                <span>@lang('global.button.reset_position', $queryParam)</span>
                                <form action="{{ route('member.resetPosition') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                </form>
                            </a>
                        @endif
                        @can('member_create')
                            <a href="{{ route('member.create', $queryParam) }}" class="btn btn-main w-icon"
                                title="@lang('global.button.add_new_attribute', [
                                    'attribute' => __('member.name'),
                                ])">
                                <i class="fi fi-rr-add"></i>
                                <span>@lang('member.name')</span>
                            </a>
                        @endcan
                    </div>

                    <!-- Modal Filter -->
                    <div class="modal modal-slide fade" id="modals-slide">
                        <div class="modal-dialog">
                            <form class="modal-content pb-0" action="" method="GET">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                                        class="fi fi-rr-cross-small"></i></button>
                                <div class="modal-body mt-3">
                                    <div class="form-group">
                                        <label class="form-label" for="order_by">Order By</label>
                                        <select id="order_by" class="form-control" name="order_by"
                                            data-style="btn-default">
                                            <option value="created_at"
                                                {{ request()->get('order_by') == 'created_at' ? 'selected' : '' }}>
                                                Created At
                                            </option>
                                            <option value="company_name"
                                                {{ request()->get('order_by') == 'company_name' ? 'selected' : '' }}>
                                                Company Name
                                            </option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="order_type">Order Type</label>
                                        <select id="order_type" class="form-control" name="order_type"
                                            data-style="btn-default">
                                            @foreach (config('cmsConfig.system.filter.ordering') as $item)
                                                <option value="{{ $item }}"
                                                    {{ request()->get('order_type') == '' . $item . '' ? 'selected' : '' }}>
                                                    {{ $item }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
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
                                        <label class="form-label" for="category_id">@lang('member.category.name')</label>
                                        <select name="category_id" class="form-control select2">
                                            <option value=" ">-- @lang('global.label.show_all') --</option>
                                            @foreach ($data['categories'] as $item)
                                                <option value="{{ $item['id'] }}"
                                                    {{ request()->get('category_id') == $item['id'] ? 'selected' : '' }}>
                                                    {!! $item->fieldLang()['name'] !!}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="stack_id">@lang('member.stack.name')</label>
                                        <select name="stack_id" class="form-control select2">
                                            <option value=" ">-- @lang('global.label.show_all') --</option>
                                            @foreach ($data['stacks'] as $item)
                                                <option value="{{ $item['id'] }}"
                                                    {{ $item['level'] == 0 ? 'disabled' : '' }}
                                                    {{ request()->get('stack_id') == $item['id'] ? 'selected' : '' }}>
                                                    {{ $item['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="approval">@lang('global.table.column_name.approval')</label>
                                        <select name="approval" class="form-control">
                                            <option value=" ">-- @lang('global.label.show_all') --</option>
                                            @foreach ([0, 1, 2] as $item)
                                                <option value="{{ $item }}"
                                                    {{ request()->get('approval') == '' . $item . '' ? 'selected' : '' }}>
                                                    @lang('member.form.input_caption.' . $item)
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

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px;">#</th>
                                <th style="width: 30px;"></th>
                                <th>
                                    <span>@lang('member.data.field_name.company_name')</span>
                                    {{-- <i class="sort-icon asc" data-column="2" data-order="asc"
                                        style="display: inline;">&#9650;</i>
                                    <i class="sort-icon desc" data-column="2" data-order="desc"
                                        style="display: none;">&#9660;</i> --}}
                                </th>
                                <th>Username</th>
                                @if (config('cmsConfig.module.member.active_childs.company_category'))
                                    <th>@lang('member.category.name')</th>
                                @endif
                                @if ($checkApproval)
                                    <th style="width: 100px;">@lang('global.table.column_name.approval')</th>
                                @endif
                                <th style="width: 100px;">@lang('global.table.column_name.hits')</th>
                                <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                                <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                                @if ($checkPosition)
                                    <th class="text-center" style="width: 110px;"></th>
                                @endif
                                <th class="text-center" style="width: 180px;"></th>
                            </tr>
                        </thead>
                        <tbody
                            class="{{ !auth()->user()->hasRole('member') ? ($data['members']->total() > 1 ? 'drag' : '') : '' }}">
                            @forelse ($data['members'] as $item)
                                <tr {!! $checkPosition && $data['members']->total() > 1
                                    ? 'id="' . $item['id'] . '" style="cursor: move;"  title="' . __('global.label.drag_position') . '"'
                                    : '' !!}>
                                    <td>{{ $data['no']++ }} </td>
                                    <td>
                                        @can('member_selected')
                                            <a href="javascript:void(0);" type="button"
                                                onclick="$(this).find('form').submit();"
                                                class="btn icon-btn btn-sm btn-{{ $item['selected'] ? 'warning' : 'secondary' }}"
                                                title="Click to {{ __('member.data.label.selected_' . ($item['selected'] ? 0 : 1)) }}">
                                                <i class="fi fi-rr-star"></i>
                                                <form action="{{ route('member.selected', ['id' => $item['id']]) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                </form>
                                            </a>
                                        @else
                                            <button type="button"
                                                class="btn icon-btn btn-sm btn-{{ $item['selected'] ? 'warning' : 'secondary' }}"
                                                title="{{ __('member.data.label.selected_' . ($item['selected'] ? 0 : 1)) }}">
                                                <i class="fi fi-rr-star"></i>
                                            </button>
                                        @endcan
                                    </td>
                                    <td>
                                        <b>{{ $item['company_name'] }}</b>
                                        @if ($item['detail'])
                                            <a href="{{ route('member.fe.read', ['slugPost' => $item['slug']]) }}"
                                                target="_blank" title="@lang('global.label.view_detail')">
                                                <i class="fi fi-rr-link"></i>
                                            </a>
                                        @endif
                                        <br>
                                        @if ($item['file_compro'])
                                            <small class="text-muted"><a
                                                    href="{{ route('member.download', ['id' => $item['id']]) }}"
                                                    target="_blank">Company Profile</a></small>
                                        @elseif ($item['url_compro'])
                                            <small class="text-muted"><a href="{{ $item['url_compro'] }}"
                                                    target="_blank">Company
                                                    Profile</a></small>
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
                                    <td><a
                                            href="{{ route('user.detail', ['id' => $item->user_id]) }}">{{ $item->user->username }}</a>
                                    </td>
                                    @if (config('cmsConfig.module.member.active_childs.company_category'))
                                        <td>
                                            @if (!empty($item['category_id']))
                                                @foreach ($item->category() as $cat)
                                                    <span class="badge badge-secondary">{{ $cat['name'] }}</span>
                                                @endforeach
                                            @else
                                                <small><i>{{ __('global.data.field_empty', [
                                                    'attribute' => __('member.category.name'),
                                                ]) }}</i></small>
                                            @endif
                                        </td>
                                    @endif
                                    @if ($checkApproval)
                                        <td>
                                            @if ($item['approval'] == 2)
                                                <span class="badge badge-danger modal-preview-note"
                                                    title="@lang('member.form.input_caption.' . $item['approval'])" data-toggle="modal"
                                                    data-target="#modal-note" data-note="{{ $item['reject_note'] }}">
                                                    @lang('member.form.input_caption.' . $item['approval'])
                                                </span>
                                            @elseif ($item['approval'] == 1)
                                                <span class="badge badge-success" title=" @lang('member.form.input_caption.' . $item['approval'])">
                                                    @lang('member.form.input_caption.' . $item['approval'])
                                                </span>
                                            @else
                                                <span class="badge badge-warning modals-preview"
                                                    title=" @lang('member.form.input_caption.' . $item['approval'])" data-toggle="modal"
                                                    data-target="#preview-modal"
                                                    data-website="{{ $item['company_website'] }}"
                                                    data-compro="{{ $item['url_compro'] }}"
                                                    data-ceo="{{ $item['c_level_name'] }}"
                                                    data-phone="{{ $item['c_level_phone'] }}">
                                                    @lang('member.form.input_caption.' . $item['approval'])
                                                </span>
                                            @endif
                                        </td>
                                    @endif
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
                                                @if ($item->min('position') != $item['position'])
                                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                        class="btn icon-btn btn-sm btn-secondary"
                                                        title="@lang('global.label.position_up')">
                                                        <i class="fi fi-rr-caret-up"></i>
                                                        <form
                                                            action="{{ route('member.position', array_merge(['id' => $item['id'], 'position' => $item['position'] - 1, 'type' => 'up'], $queryParam)) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                    </a>
                                                @endif
                                                @if ($item->max('position') != $item['position'])
                                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                        class="btn icon-btn btn-sm btn-secondary"
                                                        title="@lang('global.label.position_down')">
                                                        <i class="fi fi-rr-caret-down"></i>
                                                        <form
                                                            action="{{ route('member.position', array_merge(['id' => $item['id'], 'position' => $item['position'] + 1, 'type' => 'down'], $queryParam)) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                    @php
                                        $checkMedia =
                                            auth()->user()->can('member_media') &&
                                            config('cmsConfig.module.member.active_childs.media') &&
                                            $item['config']['media'];
                                    @endphp
                                    <td>
                                        <div class="box-btn flex-wrap justify-content-end">
                                            @if ($checkApproval)
                                                {{-- approval --}}
                                                <div class="box-btn flex-wrap justify-content-end">
                                                    <button type="button" class="btn icon-btn btn-sm btn-dark m-0"
                                                        data-toggle="dropdown">
                                                        <i class="fi fi-br-menu-dots"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if ($item['approval'] != 2)
                                                            <a href="javascript:void(0);" class="dropdown-item"
                                                                onclick="showModalApproval('{{ route('member.approval', ['id' => $item['id'], 'approval' => 2]) }}')">
                                                                <i class="fi fi-rr-cross-small"></i>
                                                                @lang('member.form.input_caption.2')

                                                                {{-- <form
                                                                    action="{{ route('member.approval', ['id' => $item['id'], 'approval' => 2]) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                </form> --}}
                                                            </a>
                                                        @endif
                                                        @if ($item['approval'] != 1)
                                                            <a href="javascript:void(0);" class="dropdown-item"
                                                                onclick="$(this).find('form').submit();">
                                                                <i class="fi fi-rr-check"></i>
                                                                @lang('member.form.input_caption.1')
                                                                <form
                                                                    action="{{ route('member.approval', ['id' => $item['id'], 'approval' => 1]) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                </form>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            {{-- media --}}
                                            @if ($checkMedia)
                                                <a href="{{ route('member.media.listCategory', ['memberId' => $item['id']]) }}"
                                                    class="btn icon-btn btn-sm btn-primary" title="@lang('member.media.name')">
                                                    <i class="fi fi-rr-folders"></i>
                                                </a>
                                            @endif
                                            {{-- edit --}}
                                            @can('member_update')
                                                <a href="{{ route('member.edit', array_merge(['id' => $item['id']], $queryParam)) }}"
                                                    class="btn icon-btn btn-sm btn-success" title="@lang('global.button.edit_attribute', [
                                                        'attribute' => __('member.name'),
                                                    ])">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                            @endcan
                                            {{-- delete --}}
                                            @if (auth()->user()->can('member_delete') && !$item['locked'])
                                                <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete"
                                                    title="@lang('global.button.delete_attribute', [
                                                        'attribute' => __('member.name'),
                                                    ])" data-id="{{ $item['id'] }}">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" align="center">
                                        <i>
                                            <strong class="text-muted">
                                                @if ($totalQueryParam > 0)
                                                    ! @lang('global.data.not_found', [
                                                        'attribute' => __('member.name'),
                                                    ]) !
                                                @else
                                                    ! @lang('global.data.empty', [
                                                        'attribute' => __('member.name'),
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

                @if ($data['members']->total() > 0)
                    <div
                        class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                        <div class="small mb-3 m-lg-0">
                            @lang('pagination.showing')
                            <strong>{{ $data['members']->firstItem() }}</strong> -
                            <strong>{{ $data['members']->lastItem() }}</strong>
                            @lang('pagination.of')
                            <strong>{{ $data['members']->total() }}</strong>
                            @lang('global.label.record')
                        </div>
                        {{ $data['members']->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>

        </div>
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
                    <button type="button" class="btn btn-default w-icon" data-dismiss="modal"
                        title="@lang('global.button.close')">
                        <i class="fi fi-rr-cross-circle"></i> <span>@lang('global.button.close')</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Reject -->
    <div class="modal fade" id="modal-reject">
        <div class="modal-dialog modal-lg" style="max-width:60%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Note</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i class="fi fi-rr-cross-small"></i>
                    </button>
                </div>
                <form id="action-form" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                Keterangan
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-10">
                                <textarea class="form-control" name="reject_note" id="reject_note" cols="30" rows="3"></textarea>
                                @include('components.field-error', ['field' => 'reject_note'])
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success w-icon" type="submit" title="{{ __('global.button.save') }}">
                            <i class="fi fi-rr-disk"></i>
                            <span>{{ __('global.button.save') }}</span>
                        </button>
                        <button type="button" class="btn btn-default w-icon" data-dismiss="modal"
                            title="@lang('global.button.close')">
                            <i class="fi fi-rr-cross-circle"></i>
                            <span>@lang('global.button.close')</span>
                        </button>
                    </div>
                </form>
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
    <script src="{{ asset('assets/template/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/jquery-ui.js') }}"></script>
    <script>
        function showModalApproval(actionUrl) {
            var form = document.getElementById('action-form');
            form.action = actionUrl;
            $('#modal-reject').modal('show');
        }

        // select2
        $(function() {
            $('.select2').select2({
                dropdownParent: $("#modals-slide")
            });
        });

        // sort
        $(function() {
            var refreshNeeded = false;
            $(".drag").sortable({
                connectWith: '.drag',
                update: function(event, ui) {
                    var data = $(this).sortable('toArray');
                    $.ajax({
                        data: {
                            'data': data
                        },
                        url: '/admin/member/position-drag',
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
                var sectionId = $(this).attr('data-id');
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
                            url: '/admin/member/' + id +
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
                                text: "@lang('alert.text.delete_success', ['attribute' => __('member.name')])"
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
    <script>
        function sortTable(columnIndex, order) {
            const table = document.querySelector('.table');
            const rows = Array.from(table.querySelectorAll('tbody tr'));

            rows.sort((rowA, rowB) => {
                const cellA = rowA.cells[columnIndex].textContent.trim().toLowerCase();
                const cellB = rowB.cells[columnIndex].textContent.trim().toLowerCase();

                if (order === 'asc') {
                    return cellA > cellB ? 1 : -1;
                } else {
                    return cellA < cellB ? 1 : -1;
                }
            });

            const tbody = table.querySelector('tbody');
            rows.forEach(row => tbody.appendChild(row));

            // Toggle sort icons
            document.querySelectorAll('.sort-icon').forEach(icon => icon.style.display = 'none');
            document.querySelector(`.sort-icon.${order}`).style.display = 'inline';
        }
    </script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', () => {
            let currentSortColumn = 2;
            let currentSortOrder = 'asc';

            function sortTable(columnIndex, order) {
                const table = document.querySelector('.table');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));

                rows.sort((rowA, rowB) => {
                    const cellA = rowA.cells[columnIndex].textContent.trim().toLowerCase();
                    const cellB = rowB.cells[columnIndex].textContent.trim().toLowerCase();

                    if (order === 'asc') {
                        return cellA.localeCompare(cellB);
                    } else {
                        return cellB.localeCompare(cellA);
                    }
                });

                rows.forEach(row => tbody.appendChild(row));

                currentSortColumn = columnIndex;
                currentSortOrder = order;

                updateSortIcons();
            }

            function updateSortIcons() {
                document.querySelectorAll('.sort-icon').forEach(icon => {
                    icon.style.display = 'none';
                });

                const activeAscIcon = document.querySelector(
                    `.sort-icon[data-column="${currentSortColumn}"][data-order="asc"]`);
                const activeDescIcon = document.querySelector(
                    `.sort-icon[data-column="${currentSortColumn}"][data-order="desc"]`);

                if (currentSortOrder === 'asc' && activeAscIcon) {
                    activeAscIcon.style.display = 'inline';
                } else if (currentSortOrder === 'desc' && activeDescIcon) {
                    activeDescIcon.style.display = 'inline';
                }
            }

            document.querySelectorAll('.sort-icon').forEach(icon => {
                icon.addEventListener('click', (event) => {
                    const columnIndex = parseInt(event.target.getAttribute('data-column'));
                    const order = event.target.getAttribute('data-order');

                    if (currentSortColumn === columnIndex) {
                        currentSortOrder = (currentSortOrder === 'asc') ? 'desc' : 'asc';
                    } else {
                        currentSortColumn = columnIndex;
                        currentSortOrder = 'asc';
                    }

                    sortTable(currentSortColumn, currentSortOrder);
                });
            });

            sortTable(currentSortColumn, currentSortOrder);
            updateSortIcons();
        });
    </script> --}}

    @include('components.toastr')
@endsection
