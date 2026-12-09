@extends('layouts.apps.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12 col-md-12">

            @php
                $managingCandidates = request()->attributes->getBoolean('managingElectionCandidates');
                $checkPosition =
                    auth()->user()->can('content_post_update') &&
                    ($data['section']['config']['post_order_by'] == 'position' ||
                        $data['section']['config']['post_order_by'] == 'position_category') &&
                    $data['section']['config']['post_order_type'] == 'ASC';
                $isPositionCategory = $data['section']['config']['post_order_by'] == 'position_category';
                $checkApproval = config('cmsConfig.module.content.approval.post.active');
            @endphp
            <div class="card">
                <div class="card-header">
                    <h5 class="my-2">
                        @lang('content.post.table.name')
                    </h5>
                    <div class="box-btn">
                        <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                            data-target="#modals-slide" title="@lang('global.filter.caption')">
                            <i class="fi fi-rr-filter"></i>
                            <span>@lang('global.filter.caption')</span>
                        </button>
                        @if (auth()->user()->can('content_category') && $data['section']['config']['category'])
                            <a href="{{ route('content.section.category.list', ['sectionId' => $data['section']['id']]) }}"
                                class="btn btn-primary w-icon" title="@lang('content.category.data.name')">
                                <i class="fi fi-rr-list-check"></i>
                                <span>@lang('content.category.data.name')</span>
                            </a>
                        @endif
                        @if ($checkPosition && $data['posts']->total() > 1)
                            <a href="javascript:void(0);" class="btn btn-secondary w-icon"
                                onclick="$(this).find('form').submit();" title="@lang('global.button.reset_position')">
                                <i class="fi fi-rr-refresh"></i>
                                <span>@lang('global.button.reset_position', $queryParam)</span>
                                <form
                                    action="{{ route('content.section.post.resetPosition', ['sectionId' => $data['section']['id']]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                </form>
                            </a>
                        @endif
                        @if ($managingCandidates || !auth()->user()->hasRole('member') || $data['section']['id'] != 3)
                            @if ($managingCandidates || auth()->user()->can('content_post_create'))
                                <a href="{{ route('content.section.post.create', ['sectionId' => $data['section']['id']]) }}"
                                    class="btn btn-main w-icon" title="@lang('global.button.add_new_attribute', [
                                        'attribute' => __('content.post.data.name'),
                                    ])">
                                    <i class="fi fi-rr-add"></i>
                                    <span>@lang('content.post.data.name')</span>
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
                                    @if ($data['section']['config']['category'])
                                        <div class="form-group">
                                            <label class="form-label" for="category_id">@lang('content.category.data.name')</label>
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
                                    @endif
                                    @if (!auth()->user()->hasRole('member') || $data['section']['id'] != 3)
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
                    @lang('content.section.data.name') : <b class="text-main">{!! Str::limit($data['section']->fieldLang()['name'], 20) !!}</b>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px;">#</th>
                                @if ($data['section']['config']['post_selected'])
                                    <th style="width: 30px;"></th>
                                @endif
                                <th>@lang('global.table.column_name.title')</th>
                                @if (config('cmsConfig.module.content.active_childs.category') && $data['section']['config']['category'])
                                    <th>@lang('content.category.data.name')</th>
                                @endif
                                @if (($checkApproval && !auth()->user()->hasRole('member')) || $data['section']['id'] != 3)
                                    <th style="width: 100px;">@lang('global.table.column_name.approval')</th>
                                @endif
                                @if (!auth()->user()->hasRole('member') || $data['section']['id'] != 3)
                                    <th style="width: 100px;">@lang('global.table.column_name.status')</th>
                                    <th style="width: 100px;">@lang('global.table.column_name.hits')</th>
                                @endif
                                <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                                <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                                @if ($checkPosition)
                                    <th class="text-center" style="width: 110px;"></th>
                                @endif
                                <th class="text-center" style="width: 180px;"></th>
                            </tr>
                        </thead>
                        <tbody class="{{ $data['posts']->total() > 1 ? 'drag' : '' }}">
                            @forelse ($data['posts'] as $item)
                                @php
                                    $isMinPosition = $isPositionCategory
                                        ? $item
                                                ->where('category_id', $item['category_id'])
                                                ->where('section_id', $item['section_id'])
                                                ->min('position') != $item['position']
                                        : $item->where('section_id', $item['section_id'])->min('position') !=
                                            $item['position'];
                                    $isMaxPosition = $isPositionCategory
                                        ? $item
                                                ->where('category_id', $item['category_id'])
                                                ->where('section_id', $item['section_id'])
                                                ->max('position') != $item['position']
                                        : $item->where('section_id', $item['section_id'])->max('position') !=
                                            $item['position'];
                                @endphp

                                <tr {!! $checkPosition && $data['posts']->total() > 1
                                    ? 'id="' . $item['id'] . '" style="cursor: move;"  title="' . __('global.label.drag_position') . '"'
                                    : '' !!}>
                                    <td>{{ $data['no']++ }} </td>
                                    @if ($data['section']['config']['post_selected'])
                                        <td>
                                            @can('content_post_selected')
                                                <a href="javascript:void(0);" type="button"
                                                    onclick="$(this).find('form').submit();"
                                                    class="btn icon-btn btn-sm btn-{{ $item['selected'] ? 'warning' : 'secondary' }}"
                                                    title="Click to {{ __('content.post.data.label.selected_' . ($item['selected'] ? 0 : 1)) }}">
                                                    <i class="fi fi-rr-star"></i>
                                                    <form
                                                        action="{{ route('content.section.post.selected', ['sectionId' => $item['section_id'], 'id' => $item['id']]) }}"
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
                                        <b>{!! Str::limit($item->fieldLang()['title'], 30) !!}</b>
                                        @if ($item['detail'] && $item['publish'])
                                            <a href="{{ route('content.post.read.' . $item['section']['slug'], ['slugPost' => $item['slug']]) }}"
                                                target="_blank" title="@lang('global.label.view_detail')">
                                                <i class="fi fi-rr-link"></i>
                                            </a>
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
                                    @if (config('cmsConfig.module.content.active_childs.category') && $data['section']['config']['category'])
                                        <td>
                                            @if (!empty($item['category_id']))
                                                @foreach ($item->category() as $cat)
                                                    <span
                                                        class="badge badge-secondary">{{ $cat->fieldLang()['name'] }}</span>
                                                @endforeach
                                            @else
                                                <small><i>{{ __('global.data.field_empty', [
                                                    'attribute' => __('content.category.data.name'),
                                                ]) }}</i></small>
                                            @endif
                                        </td>
                                    @endif
                                    @if (($checkApproval && !auth()->user()->hasRole('member')) || $data['section']['id'] != 3)
                                        <td>
                                            @if ($item['approval'] == 0)
                                                <span class="badge badge-danger" title="@lang('global.label.approval.' . $item['approval'])">
                                                    @lang('global.label.approval.' . $item['approval'])
                                                </span>
                                            @elseif ($item['approval'] == 1)
                                                <span class="badge badge-success" title="@lang('global.label.approval.' . $item['approval'])">
                                                    @lang('global.label.approval.' . $item['approval'])
                                                </span>
                                            @else
                                                <span class="badge badge-warning" title="@lang('global.label.approval.' . $item['approval'])">
                                                    @lang('global.label.approval.' . $item['approval'])
                                                </span>
                                            @endif
                                        </td>
                                    @endif
                                    @if (!auth()->user()->hasRole('member') || $data['section']['id'] != 3)
                                        <td>
                                            @can('content_post_update')
                                                <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                    class="badge badge-{{ $item['publish'] ? 'main' : 'warning' }}"
                                                    title="Click to {{ __('global.label.publish.' . ($item['publish'] ? 0 : 1)) }}">
                                                    {{ __('global.label.publish.' . $item['publish']) }}
                                                    <form
                                                        action="{{ route('content.section.post.publish', ['sectionId' => $item['section_id'], 'id' => $item['id']]) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                    </form>
                                                </a>
                                            @else
                                                <span class="badge badge-{{ $item['publish'] ? 'main' : 'warning' }}">
                                                    {{ __('global.label.publish.' . $item['publish']) }}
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
                                    @endif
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
                                                @if ($isMinPosition)
                                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                        class="btn icon-btn btn-sm btn-secondary"
                                                        title="@lang('global.label.position_up')">
                                                        <i class="fi fi-rr-caret-up"></i>
                                                        <form
                                                            action="{{ route('content.section.post.position', ['sectionId' => $item['section_id'], 'id' => $item['id'], 'position' => $item['position'] - 1, 'type' => 'up']) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                    </a>
                                                @endif
                                                @if ($isMaxPosition)
                                                    <a href="javascript:void(0);" onclick="$(this).find('form').submit();"
                                                        class="btn icon-btn btn-sm btn-secondary"
                                                        title="@lang('global.label.position_down')">
                                                        <i class="fi fi-rr-caret-down"></i>
                                                        <form
                                                            action="{{ route('content.section.post.position', ['sectionId' => $item['section_id'], 'id' => $item['id'], 'position' => $item['position'] + 1, 'type' => 'down']) }}"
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
                                            @if ($checkApproval)
                                                {{-- approval --}}
                                                @if (auth()->user()->can('content_post_approval') &&
                                                        !auth()->user()->hasRole(config('cmsConfig.module.content.approval.post.role')))
                                                    <div class="box-btn flex-wrap justify-content-end">
                                                        <button type="button" class="btn icon-btn btn-sm btn-dark m-0"
                                                            data-toggle="dropdown">
                                                            <i class="fi fi-br-menu-dots"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            @if ($item['approval'] != 0)
                                                                <a href="javascript:void(0);" class="dropdown-item"
                                                                    onclick="$(this).find('form').submit();">
                                                                    <i class="fi fi-rr-cross-small"></i>
                                                                    @lang('global.label.approval.0')
                                                                    <form
                                                                        action="{{ route('content.section.post.approval', ['sectionId' => $item['section_id'], 'id' => $item['id'], 'approval' => 0]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('PUT')
                                                                    </form>
                                                                </a>
                                                            @endif
                                                            @if ($item['approval'] != 1)
                                                                <a href="javascript:void(0);" class="dropdown-item"
                                                                    onclick="$(this).find('form').submit();">
                                                                    <i class="fi fi-rr-check"></i>
                                                                    @lang('global.label.approval.1')
                                                                    <form
                                                                        action="{{ route('content.section.post.approval', ['sectionId' => $item['section_id'], 'id' => $item['id'], 'approval' => 1]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('PUT')
                                                                    </form>
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (auth()->user()->hasRole(config('cmsConfig.module.content.approval.post.role')) && $item['approval'] == 0)
                                                    <div class="box-btn flex-wrap justify-content-end">
                                                        <button type="button" class="btn icon-btn btn-sm btn-dark m-0"
                                                            data-toggle="dropdown">
                                                            <i class="fi fi-br-menu-dots"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="javascript:void(0);" class="dropdown-item"
                                                                onclick="$(this).find('form').submit();">
                                                                <i class="fi fi-rs-check-circle"></i>
                                                                @lang('global.label.approval_request')
                                                                <form
                                                                    action="{{ route('content.section.post.approval', ['sectionId' => $item['section_id'], 'id' => $item['id'], 'approval' => 2]) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                </form>
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif
                                            {{-- media --}}
                                            @if (auth()->user()->can('content_post_media') && $item['config']['media'])
                                                <a href="{{ route('content.section.post.media.list', ['sectionId' => $item['section_id'], 'postId' => $item['id']]) }}"
                                                    class="btn icon-btn btn-sm btn-primary" title="@lang('content.post.data.name')">
                                                    <i class="fi fi-rr-folders"></i>
                                                </a>
                                            @endif
                                            {{-- edit --}}

                                            @if ($managingCandidates || !auth()->user()->hasRole('member') || $data['section']['id'] != 3)
                                                @if ($managingCandidates || auth()->user()->can('content_post_update'))
                                                    <a href="{{ route('content.section.post.edit', ['sectionId' => $item['section_id'], 'id' => $item['id']]) }}"
                                                        class="btn icon-btn btn-sm btn-success" title="@lang('global.button.edit_attribute', [
                                                            'attribute' => __('content.post.name'),
                                                        ])">
                                                        <i class="fi fi-rr-pencil"></i>
                                                    </a>
                                                @endif
                                                {{-- delete --}}
                                                @if (auth()->user()->can('content_post_delete') && !$item['locked'])
                                                    <button type="button"
                                                        class="btn icon-btn btn-sm btn-danger swal-delete"
                                                        title="@lang('global.button.delete_attribute', [
                                                            'attribute' => __('content.post.name'),
                                                        ])"
                                                        data-section-id="{{ $item['section_id'] }}"
                                                        data-id="{{ $item['id'] }}">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </button>
                                                @endif
                                            @endif
                                            @if ($data['section']['id'] == 3 || auth()->user()->hasRole('member'))
                                                <button type="button"
                                                    class="btn btn-primary icon-btn btn-sm modals-preview"
                                                    data-toggle="modal" data-target="#preview-{{ $item['id'] }}"
                                                    title="@lang('global.preview')">
                                                    <i class="fi fi-rr-play-alt"></i>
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
                                                        'attribute' => __('content.post.name'),
                                                    ]) !
                                                @else
                                                    ! @lang('global.data.empty', [
                                                        'attribute' => __('content.post.name'),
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

                @if ($data['posts']->total() > 0)
                    <div
                        class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                        <div class="small mb-3 m-lg-0">
                            @lang('pagination.showing')
                            <strong>{{ $data['posts']->firstItem() }}</strong> -
                            <strong>{{ $data['posts']->lastItem() }}</strong>
                            @lang('pagination.of')
                            <strong>{{ $data['posts']->total() }}</strong>
                            @lang('global.label.record')
                        </div>
                        {{ $data['posts']->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- modal preview --}}
    @foreach ($data['posts'] as $item)
        <div class="modal fade" id="preview-{{ $item['id'] }}">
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
                        {!! $item->fieldLang()['content'] !!}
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
    @endforeach
@endsection

@section('scripts')
    <script src="{{ asset('assets/template/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/jquery-ui.js') }}"></script>
    <script>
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
                        url: '/admin/content/section/{{ $data['section']['id'] }}/post/position-drag',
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
                            url: '/admin/content/section/' + sectionId + '/post/' + id +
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
                                text: "@lang('alert.text.delete_success', ['attribute' => __('content.post.name')])"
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
