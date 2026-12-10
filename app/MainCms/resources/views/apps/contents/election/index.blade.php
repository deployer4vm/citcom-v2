@extends('layouts.apps.layout')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="my-2">Election List</h5>
            <div class="box-btn">
                <button type="button" class="btn btn-default w-icon" data-toggle="modal"
                    data-target="#election-filter">
                    <i class="fi fi-rr-filter" aria-hidden="true"></i>
                    <span>Filter</span>
                </button>
                @php($user = auth()->user())
                @if (config('cmsConfig.module.content.active_childs.section') && $user->can('content') && $user->can('content_section')
                    && ($user->hasBackendRole() || (!config('cmsConfig.module.user.auth.login') && !$user->can('elections'))))
                    <a href="{{ route('content.section.list') }}" class="btn btn-main w-icon">
                        <i class="fi fi-rr-folder" aria-hidden="true"></i>
                        <span>Manage Content Sections</span>
                    </a>
                @endif
            </div>

            <div class="modal modal-slide fade" id="election-filter" tabindex="-1" aria-label="Filter Elections">
                <div class="modal-dialog">
                    <form class="modal-content pb-0" action="{{ route('feature.elections') }}" method="GET">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fi fi-rr-cross-small" aria-hidden="true"></i>
                        </button>
                        <div class="modal-body mt-3">
                            <div class="form-group">
                                <label for="election-search">Search</label>
                                <input id="election-search" type="search" class="form-control" name="q"
                                    value="{{ $data['search'] }}" placeholder="Election name or slug">
                            </div>
                            <div class="form-group">
                                <label for="election-limit">Rows per page</label>
                                <select id="election-limit" class="form-control" name="limit">
                                    @foreach ($data['limits'] as $limit)
                                        <option value="{{ $limit }}" @selected($data['elections']->perPage() == $limit)>
                                            {{ $limit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="box-btn justify-content-between w-100 m-0">
                                @if (request()->hasAny(['q', 'limit']))
                                    <a href="{{ route('feature.elections') }}" class="btn btn-default w-icon w-100">
                                        <i class="fi fi-rr-refresh" aria-hidden="true"></i>
                                        <span>Clear Filter</span>
                                    </a>
                                @endif
                                <button type="submit" class="btn btn-main w-icon w-100">
                                    <i class="fi fi-rr-filter" aria-hidden="true"></i>
                                    <span>Apply Filter</span>
                                </button>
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
                            <th scope="col">Election</th>
                            <th scope="col">Voting period</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['elections'] as $item)
                            <tr>
                                <th scope="row">{{ $item->fieldLang()?->name ?? $item->slug }}</th>
                                <td>
                                    <div>Start: {{ $item->election_starts_at?->format('d M Y H:i') ?? 'Not set' }}</div>
                                    <div>End: {{ $item->election_ends_at?->format('d M Y H:i') ?? 'Not set' }}</div>
                                </td>
                                <td>
                                    <div class="box-btn justify-content-end">
                                        <a class="btn icon-btn btn-sm btn-main"
                                            href="{{ route('content.section.election.results', ['sectionId' => $item->id]) }}"
                                            title="Election Results" aria-label="Election Results">
                                            <i class="fi fi-rr-chart-histogram" aria-hidden="true"></i>
                                        </a>
                                        @if (($item['config']['post'] ?? false) && (auth()->user()->can('elections') || (auth()->user()->can('content') && auth()->user()->can('content_section') && auth()->user()->can('content_post'))))
                                            <a class="btn icon-btn btn-sm btn-primary"
                                                href="{{ route('content.section.post.list', ['sectionId' => $item->id]) }}"
                                                title="Manage Candidates" aria-label="Manage Candidates">
                                                <i class="fi fi-rr-users-alt" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                        @if (auth()->user()->can('content') && auth()->user()->can('content_section') && auth()->user()->can('content_section_update'))
                                            <a class="btn icon-btn btn-sm btn-success"
                                                href="{{ route('content.section.edit', ['id' => $item->id]) }}"
                                                title="Election Settings" aria-label="Election Settings">
                                                <i class="fi fi-rr-pencil" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    @if ($data['search'] !== '')
                                        No elections match your search.
                                    @else
                                        No elections yet. Enable election mode on a Content Section to add one.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @if ($data['elections']->total() > 0)
            <div class="card-footer justify-content-center justify-content-lg-between align-items-center flex-wrap">
                @if ($data['elections']->count() > 0)
                    <div class="small mb-3 m-lg-0">
                        @lang('pagination.showing')
                        <strong>{{ $data['elections']->firstItem() }}</strong> -
                        <strong>{{ $data['elections']->lastItem() }}</strong>
                        @lang('pagination.of')
                        <strong>{{ $data['elections']->total() }}</strong>
                        @lang('global.label.record')
                    </div>
                @endif
                {{ $data['elections']->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection
