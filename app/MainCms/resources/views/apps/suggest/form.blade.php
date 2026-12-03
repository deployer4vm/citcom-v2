@extends('layouts.apps.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-8 col-md-8">
            <form action="{{ route('suggest.store') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h5 class="my-2">
                            @lang('global.form.name_attribute', [
                                'attribute' => __('suggest.name'),
                            ])
                        </h5>
                    </div>
                    <hr class="border-light m-0">

                    <div class="card-body">
                        {{-- name --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('suggest.data.field_name.name')
                            </label>
                            <div class="col-sm-10">
                                <input type="hidden" name="member_id" value="{{ $memberId }}">
                                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                <input class="form-control text-bolder" type="text" value="{{ auth()->user()->name }}"
                                    readonly>
                            </div>
                        </div>
                        {{-- suggest --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('suggest.data.field_name.suggest')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-10">
                                <textarea class="form-control" name="suggest" id="" cols="30" rows="5"></textarea>
                                @include('components.field-error', ['field' => 'suggest'])
                            </div>
                        </div>
                    </div>

                    <hr class="border-light m-0 mb-2">
                    <div class="card-footer justify-content-center">
                        <div class="box-btn">
                            <button class="btn btn-main w-icon" type="submit" title="{{ __('global.button.save') }}">
                                <i class="fi fi-rr-disk"></i>
                                <span>{{ __('global.button.save') }}</span>
                            </button>
                            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                                <i class="fi fi-rr-refresh"></i>
                                <span>{{ __('global.button.reset') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="card">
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
@endsection

@section('jsbody')
    @include('components.toastr')
@endsection
