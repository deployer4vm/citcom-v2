{{-- @php($electionState = app(\App\MainCms\Services\ContentElection::class)->state($item))
<div class="mt-2">
    <span class="badge badge-{{ $electionState === 'open' ? 'success' : 'secondary' }}">{{ ucfirst($electionState) }}</span>
    <div class="d-flex flex-wrap mt-2">
        @if ($item->publish && (int) $item->approval === 1 && $item->detail)
            <a class="btn btn-sm btn-outline-main mr-2 mb-2" href="{{ route('content.election.show', ['section' => $item->id]) }}">View candidates &amp; vote</a>
        @endif
        <a class="btn btn-sm btn-outline-main mb-2" href="{{ route('content.section.election.results', ['sectionId' => $item->id]) }}">Election results</a>
    </div>
    <small class="d-block">Voting requires an account linked to an approved company.</small>
    @if ($electionState !== 'closed')
        <small class="d-block">Results are available after voting closes.</small>
    @endif
</div> --}}
