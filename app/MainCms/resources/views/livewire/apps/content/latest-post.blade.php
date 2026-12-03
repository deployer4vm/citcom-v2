<div class="col-md-6">
    <div class="card mb-4">
        <h6 class="card-header">@lang('content.label.latest_post')</h6>
        <div class="table-responsive">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th colspan="2">@lang('global.table.column_name.title')</th>
                        <th style="width: 100px;">@lang('global.table.column_name.hits')</th>
                        <th style="width: 230px;">@lang('global.table.column_name.created')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $item)
                        <tr>
                            <td class="align-middle" style="width: 75px">
                                <img class="ui-w-40" src="{{ $item['cover_src'] }}"
                                    title="{{ $item['cover']['title'] }}" alt="{{ $item['cover']['alt'] }}">
                            </td>
                            <td class="align-middle">
                                @if ($item['detail'])
                                    <a href="{{ route('content.post.read.' . $item['section']['slug'], ['slugPost' => $item['slug']]) }}"
                                        class="text-body" title="@lang('global.label.view_detail')">
                                        {!! Str::limit($item->fieldLang()['title'], 15) !!}
                                    </a>
                                @else
                                    {!! Str::limit($item->fieldLang()['title'], 15) !!}
                                @endif
                            </td>
                            <td class="align-middle">
                                @if ($item['detail'])
                                    <span class="badge badge-dark">{{ $item['hits'] }}</span>
                                @else
                                    <small><i>@lang('global.label.no_page')</i></small>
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
            @role('member')
                <a href="{{ route('content.section.post.list', ['sectionId' => 1]) }}"
                    class="card-footer d-block text-center text-body small font-weight-semibold" title="@lang('global.label.show_more')">
                    @lang('global.label.show_more')
                </a>
            @else
                <a href="{{ route('content.section.list') }}"
                    class="card-footer d-block text-center text-body small font-weight-semibold" title="@lang('global.label.show_more')">
                    @lang('global.label.show_more')
                </a>
            @endrole

        </div>
    </div>
</div>
