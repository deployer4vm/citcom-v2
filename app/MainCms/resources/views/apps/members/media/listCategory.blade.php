@extends('layouts.apps.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12 col-md-12">

            <div class="card">
                <div class="card-header">
                    <h5 class="my-2">
                        @lang('member.media.table.name')
                    </h5>
                </div>
                <div class="card-body">
                    @lang('member.name') : <b class="text-main">{!! Str::limit($data['member']->fieldLang()['company_name'], 20) !!}</b>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px;">#</th>
                                <th style="width: 120px;">Name</th>
                                <th class="text-center" style="width: 110px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (config('cmsConfig.module.member.media_category') as $key => $item)
                                <tr>
                                    <td>{{ $key }}</td>
                                    <td>{{ $item }}</td>
                                    <td>
                                        <a href="{{ route('member.media.list', ['memberId' => $data['member']['id'], 'category' => $key]) }}"
                                            class="btn icon-btn btn-sm btn-primary" title="@lang('member.media.name')">
                                            <i class="fi fi-rr-folders"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
