<div class="col-md-6">
    <div class="card mb-4">
        <h6 class="card-header">Latest Member</h6>
        <div class="table-responsive">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th>@lang('member.data.field_name.company_name')</th>
                        <th>@lang('global.table.column_name.approval')</th>
                        <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $item)
                        <tr>
                            <td class="align-middle">
                                @if ($item['detail'])
                                    <a href="{{ route('member.fe.read', ['slugPost' => $item['slug']]) }}"
                                        class="text-body" title="@lang('global.label.view_detail')">
                                        {!! Str::limit($item->fieldLang()['company_name'], 30) !!}
                                    </a>
                                @else
                                    {!! Str::limit($item->fieldLang()['company_name'], 30) !!}
                                @endif
                            </td>
                            <td>
                                @if ($item['approval'] == 2)
                                    <span class="badge badge-danger modal-preview-note" title="@lang('member.form.input_caption.' . $item['approval'])"
                                        data-toggle="modal" data-target="#modal-note"
                                        data-note="{{ $item['reject_note'] }}">
                                        @lang('member.form.input_caption.' . $item['approval'])
                                    </span>
                                @elseif ($item['approval'] == 1)
                                    <span class="badge badge-success" title=" @lang('member.form.input_caption.' . $item['approval'])">
                                        @lang('member.form.input_caption.' . $item['approval'])
                                    </span>
                                @else
                                    <span class="badge badge-warning modals-preview" title=" @lang('member.form.input_caption.' . $item['approval'])"
                                        data-toggle="modal" data-target="#preview-modal"
                                        data-website="{{ $item['company_website'] }}"
                                        data-compro="{{ $item['url_compro'] }}" data-ceo="{{ $item['c_level_name'] }}"
                                        data-phone="{{ $item['c_level_phone'] }}">
                                        @lang('member.form.input_caption.' . $item['approval'])
                                    </span>
                                @endif
                            </td>
                            <td class="align-middle">
                                {{ $item['created_at']->format('d F Y (H:i A)') }}
                                @if ($item['createBy'])
                                    <br>
                                    <small class="text-muted"><i>@lang('global.label.by') :
                                            {{ $item['createBy']['name'] }}</i></small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" align="center">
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
            <a href="{{ route('member.list') }}"
                class="card-footer d-block text-center text-body small font-weight-semibold" title="@lang('global.label.show_more')">
                @lang('global.label.show_more')
            </a>
        </div>
    </div>
</div>