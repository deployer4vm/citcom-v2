@extends('layouts.web.layout')

@section('styles')
    @include('web.contents.election.styles')
@endsection

@section('content')
    <div class="pt-[var(--space-header)]">
        @include('web.contents.election.overview', [
            'section' => $data['read'],
            'state' => $data['state'],
            'candidates' => in_array($data['state'], ['open', 'scheduled'], true) ? $data['candidates'] : collect(),
            'overviewId' => 'election-page-'.$data['read']->id,
            'pageOverview' => true,
        ])
    </div>
    <section class="election election--details font-title" aria-labelledby="election-page-{{ $data['read']->id }}-title">
        <p class="election-description">
            {{ \App\MainCms\Support\ContentText::fromHtml($data['read']->fieldLang()?->description) }}
        </p>
        @if ($data['state'] === 'closed')
            @include('web.contents.election.results', ['results' => $data['results']])
        @elseif ($data['state'] === 'draft')
            <p class="election-notice">@lang('election.draft_hint')</p>
        @else
            <p class="election-footnote">@lang('election.results_hidden')</p>
        @endif
    </section>
@endsection
