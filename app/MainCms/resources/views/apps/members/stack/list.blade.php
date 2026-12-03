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
                        @lang('member.stack.table.name')
                    </h5>
                    <div class="box-btn">
                        <button type="button" class="btn btn-default w-icon" data-toggle="modal" data-target="#modals-slide"
                            title="@lang('global.filter.caption')">
                            <i class="fi fi-rr-filter"></i>
                            <span>@lang('global.filter.caption')</span>
                        </button>
                        @can('company_stack_create')
                            <a href="{{ route('member.company_stack.create', $queryParam) }}" class="btn btn-main w-icon"
                                title="@lang('global.button.add_new_attribute', [
                                    'attribute' => __('member.stack.name'),
                                ])">
                                <i class="fi fi-rr-add"></i>
                                <span>@lang('member.stack.name')</span>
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
                                        <label class="" for="search-filter">@lang('global.filter.search')</label>
                                        <input id="search-filter" type="text" class="form-control" name="q"
                                            value="{{ request()->get('q') }}" placeholder="@lang('global.filter.search_keyword')">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="box-btn justify-content-between w-100 m-0">
                                        @if ($totalQueryParam > 0)
                                            <a href="{{ url()->current() }}" class="btn btn-default w-100 text-bolder">Clear
                                                @lang('global.filter.caption')</a>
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
                                <th>@lang('member.stack.data.field_name.name')</th>
                                <th style="width: 230px;">Member</th>
                                <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                                <th style="width: 230px;">@lang('global.table.column_name.updated')</th>
                                <th class="text-center" style="width: 140px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data['stacks'] as $item)
                                <tr>
                                    <td>{{ $data['no']++ }} </td>
                                    <td>
                                        @if (!$item['level'])
                                            <b>{{ $item['name'] }}</b>
                                        @else
                                            <i>{{ str_repeat('---', $item['level']) }}
                                                {{ $item['name'] }}</i>
                                        @endif
                                        <br>
                                        @if ($item['locked'])
                                            <span class="badge badge-danger" title="@lang('global.form.input_description.locked')">
                                                <i class="fi fi-rr-lock"></i>
                                                @lang('global.form.input_caption.locked')
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $item['hits'] }}</td>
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

                                    @php
                                        $isWebdev = auth()->user()->hasRole('webdev|super');
                                        $checkChild =
                                            $isWebdev ||
                                            (auth()->user()->can('company_stack_create') && $item['with_child']);
                                    @endphp

                                    <td>
                                        <div class="box-btn flex-wrap justify-content-end">
                                            {{-- create child --}}
                                            @if ($checkChild)
                                                <a href="{{ route('member.company_stack.create', ['parent' => $item['id']]) }}"
                                                    class="btn icon-btn btn-sm btn-main" title="@lang('page.table.column_name.action.add_child')">
                                                    <i class="fi fi-rr-add"></i>
                                                </a>
                                            @endif
                                            @can('company_stack_update')
                                                {{-- edit --}}
                                                <a href="{{ route('member.company_stack.edit', ['id' => $item['id']]) }}"
                                                    class="btn icon-btn btn-sm btn-success" title="@lang('global.button.edit_attribute', [
                                                        'attribute' => __('member.stack.name'),
                                                    ])">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                            @endcan
                                            {{-- delete --}}
                                            @if (auth()->user()->can('member.company_stack_delete') && !$item['locked'])
                                                <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete"
                                                    title="@lang('global.button.delete_attribute', [
                                                        'attribute' => __('member.stack.name'),
                                                    ])" data-id="{{ $item['id'] }}">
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
                                                        'attribute' => __('member.stack.name'),
                                                    ]) !
                                                @else
                                                    ! @lang('global.data.empty', [
                                                        'attribute' => __('member.stack.name'),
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

                @if ($data['stacks']->total() > 0)
                    <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                        <div class="small mb-3 m-lg-0">
                            @lang('pagination.showing')
                            <strong>{{ $data['stacks']->firstItem() }}</strong> -
                            <strong>{{ $data['stacks']->lastItem() }}</strong>
                            @lang('pagination.of')
                            <strong>{{ $data['stacks']->total() }}</strong>
                            @lang('global.label.record')
                        </div>
                        {{ $data['stacks']->onEachSide(1)->links() }}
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
        $(document).ready(function() {
            // delete
            $('.swal-delete').on('click', function() {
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
                            url: '/admin/member/company_stack/' + id + '/force',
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
                                text: "@lang('alert.text.delete_success', ['attribute' => __('member.stack.name')])"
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
