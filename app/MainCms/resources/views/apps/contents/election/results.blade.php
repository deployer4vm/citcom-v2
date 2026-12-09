@extends('layouts.apps.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <div class="my-2">
                    <h5 class="mb-1">{{ $data['read']->fieldLang()?->name ?? 'Election' }}</h5>
                    <span class="badge badge-secondary">{{ __('election.states.'.$data['state'], [], 'en') }}</span>
                    @if ($data['state'] === 'closed')
                        <p class="small mt-2 mb-0">
                            <span class="font-weight-bold">Closed at</span>
                            @if ($data['closedAt'])
                                <time datetime="{{ $data['closedAt']->toIso8601String() }}">{{ $data['closedAt']->format('d M Y, H:i:s') }}</time>
                                ({{ config('app.timezone') }})
                            @else
                                Not recorded
                            @endif
                        </p>
                    @endif
                </div>
                <div class="box-btn">
                    @if ($data['state'] === 'closed')
                        <a href="{{ route('content.section.election.results', ['sectionId' => $data['read']->id, 'export' => 1]) }}"
                            class="btn btn-main w-icon">
                            <i class="fi fi-rr-download" aria-hidden="true"></i>
                            <span>Export Results</span>
                        </a>
                    @endif
                    <a href="{{ $backUrl }}" class="btn btn-default w-icon">
                        <i class="fi fi-rr-arrow-left" aria-hidden="true"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div>
        </div>

        @if ($showChart)
            @include('apps.contents.election.includes.tally-chart')
            <p id="election-update-status" class="small" role="status" hidden>Live update unavailable. Retrying shortly.</p>
        @endif

        @if ($data['state'] === 'closed')
            <div class="card">
                <div class="card-header">
                    <h5 class="my-2" id="candidate-tally">Candidate Tally</h5>
                    <span class="my-2">Total company votes <strong>{{ $data['results']['total'] }}</strong></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped" aria-labelledby="candidate-tally">
                        <thead>
                            <tr>
                                <th scope="col">Candidate</th>
                                <th scope="col" class="text-right">Votes</th>
                                <th scope="col" class="text-right">Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data['results']['candidates'] as $row)
                                <tr>
                                    <th scope="row">{{ $row['candidate']->fieldLang()?->title ?? $row['candidate']->slug }}</th>
                                    <td class="text-right">{{ $row['votes'] }}</td>
                                    <td class="text-right">{{ number_format($data['results']['total'] ? $row['votes'] / $data['results']['total'] * 100 : 0, 1) }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No candidates to display.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif (!$showChart)
            <div class="alert alert-info" role="status">
                The candidate tally and percentages will appear after voting closes.
            </div>
        @endif
    </div>
</div>
@endsection

@if ($showChart && $data['state'] === 'open')
    @section('scripts')
        <script>
            (() => {
                const url = @json(route('content.section.election.results', ['sectionId' => $data['read']->id, 'live' => 1]));
                const status = document.getElementById('election-update-status');
                let pending = false;

                async function refreshTally() {
                    if (pending || document.hidden) return;
                    pending = true;

                    try {
                        const response = await fetch(url, { cache: 'no-store' });
                        if (response.redirected || [401, 403, 404].includes(response.status)) {
                            window.location.reload();
                            return;
                        }
                        if (!response.ok) throw new Error('Tally request failed');
                        const fragment = new DOMParser().parseFromString(await response.text(), 'text/html');
                        const chart = fragment.getElementById('election-tally-chart');
                        if (!chart) throw new Error('Tally missing from response');
                        if (chart.dataset.state !== 'open') {
                            window.location.reload();
                            return;
                        }
                        document.getElementById('election-tally-chart').replaceWith(chart);
                        status.hidden = true;
                    } catch {
                        status.hidden = false;
                    } finally {
                        pending = false;
                    }
                }

                window.setInterval(refreshTally, 10000);
                document.addEventListener('visibilitychange', refreshTally);
            })();
        </script>
    @endsection
@endif
