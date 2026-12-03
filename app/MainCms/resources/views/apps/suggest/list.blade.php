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
                        @lang('suggest.name')
                    </h5>
                    <div class="box-btn">
                        @role('member')
                            {{-- <a href="{{ route('member.create', $queryParam) }}" class="btn btn-main w-icon"
                                title="@lang('global.button.add_new_attribute', [
                                    'attribute' => __('member.name'),
                                ])">
                                <i class="fi fi-rr-add"></i>
                                <span>@lang('member.name')</span>
                            </a> --}}
                        @endrole
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px;">#</th>
                                <th>@lang('suggest.data.field_name.name')</th>
                                <th>@lang('suggest.data.field_name.company_name')</th>
                                <th>@lang('suggest.data.field_name.suggest')</th>
                                <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                                <th class="text-center" style="width: 140px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data['suggests'] as $item)
                                <tr>
                                    <td>{{ $data['no']++ }} </td>
                                    <td>{{ $item['user']['name'] }}</td>
                                    <td>{{ $item['member'] ? $item['member']['company_name'] : '-' }}</td>
                                    <td> {{ Str::limit($item['suggest'], 200, ' ...') }}</td>
                                    <td>
                                        {{ $item['created_at'] }}
                                    </td>
                                    <td>
                                        <div class="box-btn flex-wrap justify-content-end"><button type="button"
                                                class="btn btn-primary icon-btn btn-sm modals-preview" data-toggle="modal"
                                                data-target="#preview-{{ $item['id'] }}"
                                                data-doc="{{ $item['file_src'] }}" title="@lang('global.preview')">
                                                <i class="fi fi-rr-play-alt"></i>
                                            </button></div>
                                    </td>
                                    {{-- <td>
                                        <div class="box-btn flex-wrap justify-content-end">
                                            <a href="{{ route('member.company_stack.edit', ['id' => $item['id']]) }}"
                                                class="btn icon-btn btn-sm btn-success" title="@lang('global.button.edit_attribute', [
                                                    'attribute' => __('member.stack.name'),
                                                ])">
                                                <i class="fi fi-rr-pencil"></i>
                                            </a>
                                            <button type="button" class="btn icon-btn btn-sm btn-danger swal-delete"
                                                title="@lang('global.button.delete_attribute', [
                                                    'attribute' => __('member.stack.name'),
                                                ])" data-id="{{ $item['id'] }}">
                                                <i class="fi fi-rr-trash"></i>
                                            </button>
                                        </div>
                                    </td> --}}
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

                @if ($data['suggests']->total() > 0)
                    <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                        <div class="small mb-3 m-lg-0">
                            @lang('pagination.showing')
                            <strong>{{ $data['suggests']->firstItem() }}</strong> -
                            <strong>{{ $data['suggests']->lastItem() }}</strong>
                            @lang('pagination.of')
                            <strong>{{ $data['suggests']->total() }}</strong>
                            @lang('global.label.record')
                        </div>
                        {{ $data['suggests']->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- modal preview --}}
    @foreach ($data['suggests'] as $item)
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
                        {{ $item->suggest }}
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
                            url: '/admin/suggest/' + id + '/force',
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
