<div class="col-md-6">
    <div class="card mb-4">
        <h6 class="card-header">Latest Feedback</h6>
        <div class="table-responsive">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th>@lang('suggest.data.field_name.company_name')</th>
                        <th>@lang('suggest.data.field_name.suggest')</th>
                        <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $item)
                        <tr>
                            <td class="align-middle">
                                {{ $item['member'] ? $item['member']->fieldLang()['company_name'] : '-' }}
                            </td>
                            <td class="align-middle">
                                {{ Str::limit($item['suggest'], 200, ' ...') }}
                            </td>
                            <td class="align-middle">
                                {{ $item['created_at'] }}
                                <br>
                                <small class="text-muted"><i>@lang('global.label.by') :
                                        {{ $item['user']['name'] }}</i></small>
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
            <a href="{{ route('suggest.list') }}"
                class="card-footer d-block text-center text-body small font-weight-semibold" title="@lang('global.label.show_more')">
                @lang('global.label.show_more')
            </a>
        </div>
    </div>
</div>
