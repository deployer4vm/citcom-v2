<div class="card mb-4" id="election-tally-chart" data-state="{{ $data['state'] }}">
    <div class="card-header flex-wrap">
        <div class="my-2">
            <h5 class="mb-1">Votes by Candidate</h5>
            <p class="small mb-0">
                @if ($data['state'] === 'open')
                    Provisional results · Updated {{ now()->format('H:i:s') }} ({{ config('app.timezone') }})
                @else
                    Final results
                @endif
            </p>
        </div>
        <span class="my-2">Total company votes <strong>{{ $data['results']['total'] }}</strong></span>
    </div>
    <div class="card-body pt-0">
        @forelse ($data['results']['candidates'] as $row)
            @php($share = $data['results']['total'] ? round(100 * $row['votes'] / $data['results']['total'], 1) : 0)
            <div class="mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-baseline mb-1">
                    <span class="font-weight-bold mr-3">{{ $row['candidate']->fieldLang()?->title ?? $row['candidate']->slug }}</span>
                    <span class="small">{{ $row['votes'] }} {{ Str::plural('vote', $row['votes']) }} · {{ number_format($share, 1) }}%</span>
                </div>
                <div class="progress" aria-hidden="true">
                    <div class="progress-bar bg-main" style="width: {{ $share }}%"></div>
                </div>
            </div>
        @empty
            <p class="mb-0">No candidates to display.</p>
        @endforelse
    </div>
</div>
