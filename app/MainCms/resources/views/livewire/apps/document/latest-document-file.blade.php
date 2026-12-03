<div class="col-md-6">
    <div class="card mb-4">
        <h6 class="card-header">Latest Document</h6>
        <div class="table-responsive">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">@lang('global.table.column_name.title')</th>
                        <th style="width: 100px;">Date</th>
                        <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $item)
                        <tr>
                            <td class="align-middle">
                                <a href="{{ route('document.download', ['id' => $item['id']]) }}" target="_blank"
                                    class="text-body" title="@lang('global.download')">
                                    {!! Str::limit($item->fieldLang()['title'], 15) !!}
                                </a>
                            </td>
                            <td class="align-middle">
                                {{ $item['month'] ? $item['month'] : '' }}
                                {{ $item['year'] ? '/' . $item['year'] : '' }}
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
            <a href="{{ route('document.file.list', ['documentId' => 1]) }}"
                class="card-footer d-block text-center text-body small font-weight-semibold" title="@lang('global.label.show_more')">
                @lang('global.label.show_more')
            </a>
        </div>
    </div>
</div>
