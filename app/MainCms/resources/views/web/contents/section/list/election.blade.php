@extends('web.contents.election.show')

@section('election-overview')
    <div class="pt-[var(--space-header)]">
        @include('web.contents.election.overview', [
            'section' => $data['read'],
            'state' => $data['state'],
            'candidates' => in_array($data['state'], ['open', 'scheduled'], true) ? $data['candidates'] : collect(),
            'overviewId' => 'election-page-'.$data['read']->id,
            'pageOverview' => true,
            'ballotId' => $data['canVote'] ? 'election-ballot' : null,
        ])
    </div>
@endsection
