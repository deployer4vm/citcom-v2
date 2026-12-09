@extends('layouts.apps.layout')

@section('content')
    @if (!$data['company'])
        <div class="alert alert-warning" role="status">
            <i class="fi fi-rr-info mr-2" aria-hidden="true"></i>
            Your account must be linked to an approved company before you can vote. Contact an administrator to check your company details.
        </div>
    @endif

    <div class="card">
        <div class="card-header flex-wrap">
            <div class="my-2">
                <h5 class="mb-1" id="member-elections-list">Election List</h5>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped" aria-labelledby="member-elections-list">
                <thead>
                    <tr>
                        <th scope="col">Election</th>
                        <th scope="col">Status</th>
                        <th scope="col">Voting Period</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data['elections'] as $item)
                        @php
                            $state = app(\App\MainCms\Services\ContentElection::class)->state($item);
                            $hasVoted = in_array($item->id, $data['votedIds']);
                            $canVote = $state === 'open' && $data['company'] && !$hasVoted;
                            $action = $state === 'closed' ? 'View results' : ($canVote ? 'Choose candidate & vote' : 'View candidates');
                            $icon = $state === 'closed' ? 'fi-rr-chart-histogram' : ($canVote ? 'fi-rr-ballot' : 'fi-rr-eye');
                            $translation = $item->fieldLang();
                            $description = \App\MainCms\Support\ContentText::fromHtml($translation?->description);
                        @endphp
                        <tr>
                            <th scope="row" class="align-middle">
                                <span class="font-weight-bold">{{ $translation?->name ?? $item->slug }}</span>
                                @if ($description !== '')
                                    <div class="small font-weight-normal mt-1">{{ \Illuminate\Support\Str::limit($description, 180) }}</div>
                                @endif
                            </th>
                            <td class="align-middle text-nowrap">
                                <span class="badge badge-{{ $state === 'open' ? 'success' : 'secondary' }}">
                                    {{ __('election.states.'.$state, [], 'en') }}
                                </span>
                                @if ($hasVoted)
                                    <div class="small mt-1">
                                        <i class="fi fi-rr-check text-success mr-1" aria-hidden="true"></i>Vote recorded
                                    </div>
                                @endif
                            </td>
                            <td class="align-middle text-nowrap">
                                <div><span class="font-weight-bold">Start</span> {{ $item->election_starts_at?->format('d M Y, H:i') ?? 'Not set' }}</div>
                                <div class="mt-1"><span class="font-weight-bold">End</span> {{ $item->election_ends_at?->format('d M Y, H:i') ?? 'Not set' }}</div>
                            </td>
                            <td class="align-middle text-right text-nowrap">
                                <a class="btn icon-btn btn-sm {{ $canVote ? 'btn-main' : 'btn-default' }}"
                                    href="{{ route('member.elections.show', ['section' => $item->id]) }}"
                                    title="{{ $action }}" aria-label="{{ $action }}">
                                    <i class="fi {{ $icon }}" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="font-weight-bold mb-1">No elections yet</div>
                                <div class="small">Check back when an election is announced.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($data['elections']->count() > 0 || $data['elections']->hasPages())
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
