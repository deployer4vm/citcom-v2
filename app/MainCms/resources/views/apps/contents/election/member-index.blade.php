@extends('layouts.apps.layout')

@section('styles')
    @include('web.contents.election.styles')
@endsection

@section('content')
<section class="election-directory" aria-labelledby="member-elections-title">
    <header class="election-directory-header">
        <h1 id="member-elections-title">Elections</h1>
        <p>Review the candidates and cast your company's vote. Each approved company has one vote per election.</p>
    </header>
    @if (!$data['company'])
        <div class="alert alert-warning" role="status">Your account must be linked to an approved company before you can vote. Contact an administrator to check your company details.</div>
    @endif
    <div class="election-directory-list">
        @forelse ($data['elections'] as $item)
            @php
                $state = app(\App\MainCms\Services\ContentElection::class)->state($item);
                $hasVoted = in_array($item->id, $data['votedIds']);
                $description = \App\MainCms\Support\ContentText::fromHtml($item->fieldLang()?->description);
            @endphp
            <article class="election-directory-item" aria-labelledby="election-name-{{ $item->id }}">
                <div>
                    <span class="election-state election-state--{{ $state }}">{{ ucfirst($state) }}</span>
                    <h2 id="election-name-{{ $item->id }}">{{ $item->fieldLang()?->name ?? $item->slug }}</h2>
                    @if ($description)<p>{{ \Illuminate\Support\Str::limit($description, 180) }}</p>@endif
                    <div class="election-directory-dates">
                        <span>Start: {{ $item->election_starts_at?->format('d M Y, H:i') ?? 'Not set' }}</span>
                        <span>End: {{ $item->election_ends_at?->format('d M Y, H:i') ?? 'Not set' }} ({{ config('app.timezone') }})</span>
                    </div>
                    @if ($hasVoted)<div class="election-directory-receipt"><i class="fi fi-rr-check" aria-hidden="true"></i> Vote recorded</div>@endif
                </div>
                <a class="election-directory-action" href="{{ route('member.elections.show', ['section' => $item->id]) }}">{{ $state === 'closed' ? 'View results' : ($state === 'open' && $data['company'] && !$hasVoted ? 'Choose candidate & vote' : 'View candidates') }}<i class="fi fi-rr-arrow-small-right" aria-hidden="true"></i></a>
            </article>
        @empty
            <div class="election-directory-empty">
                <h2>No elections yet</h2>
                <p>Check back when an election is announced.</p>
            </div>
        @endforelse
    </div>
    {{ $data['elections']->links() }}
</section>
@endsection
