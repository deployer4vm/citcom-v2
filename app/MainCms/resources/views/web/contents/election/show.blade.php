@extends(($data['memberArea'] ?? false) ? 'layouts.apps.layout' : 'layouts.web.layout')

@section('styles')
    @include('web.contents.election.styles')
@endsection

@section('content')
@php
    $section = $data['read'];
    $canVote = $data['state'] === 'open' && $data['company'] && !$data['hasVoted'];
@endphp
<section class="election {{ ($data['memberArea'] ?? false) ? 'election--account' : '' }}" aria-labelledby="election-title">
    @if ($data['memberArea'] ?? false)
        <a class="election-back" href="{{ route('member.elections.index') }}"><i class="fi fi-rr-arrow-small-left" aria-hidden="true"></i> Back to Elections</a>
    @endif
    <header class="election-header">
        <div class="election-heading">
            <div>
                <h1 id="election-title">{{ $section->fieldLang()?->name ?? __('election.title') }}</h1>
                <p class="election-description">{{ \App\MainCms\Support\ContentText::fromHtml($section->fieldLang()?->description) }}</p>
            </div>
            <span class="election-state election-state--{{ $data['state'] }}">{{ ucfirst($data['state']) }}</span>
        </div>
        @if ($section->election_starts_at && $section->election_ends_at)
            <dl class="election-schedule">
                <div><dt>Voting starts</dt><dd>{{ $section->election_starts_at->format('d M Y, H:i') }}</dd></div>
                <div><dt>Voting ends</dt><dd>{{ $section->election_ends_at->format('d M Y, H:i') }}</dd></div>
                <div><dt>Time zone</dt><dd>{{ config('app.timezone') }}</dd></div>
            </dl>
        @endif
        <p class="election-rule">@lang('election.one_company')</p>
    </header>

    @if (session('success'))
        <p class="election-notice" role="status">{{ session('success') }}</p>
    @endif
    @if ($errors->any())
        <div class="election-notice" role="alert">
            <p><strong>@lang('election.vote_failed')</strong></p>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($data['state'] === 'draft')
        <p class="election-notice">@lang('election.draft_hint')</p>
    @elseif ($data['state'] === 'closed')
        @include('web.contents.election.results', ['results' => $data['results']])
    @else
        @if ($data['state'] === 'scheduled')
            <p class="election-notice">@lang('election.scheduled_hint')</p>
        @elseif ($data['hasVoted'])
            <p class="election-notice" role="status">@lang('election.already_voted')</p>
        @elseif (!auth()->check())
            <p class="election-notice">
                @lang('election.login_hint')
                <a href="{{ route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login') }}">@lang('election.login')</a>
            </p>
        @elseif (!$data['company'])
            <p class="election-notice">@lang('election.not_eligible')</p>
        @endif

        @if ($data['candidates']->isEmpty())
            <p class="election-notice">@lang('election.no_candidates')</p>
        @else
            <form method="POST" action="{{ route(($data['memberArea'] ?? false) ? 'member.elections.vote' : 'content.election.vote', ['section' => $section->id]) }}" id="election-ballot">
                @csrf
                <fieldset @disabled(!$canVote) @error('post_id') aria-describedby="candidate-error" @enderror>
                    <legend><h2>@lang('election.candidates')</h2></legend>
                    @error('post_id')<p id="candidate-error" role="alert">{{ $message }}</p>@enderror
                    @include('web.contents.election.list')
                </fieldset>
                @if ($canVote)
                    <section class="election-confirm" aria-labelledby="confirm-title">
                        <h2 id="confirm-title">@lang('election.confirm_title')</h2>
                        <p id="election-selection" role="status" aria-live="polite">@lang('election.select_hint')</p>
                        <label class="election-choice" for="election-confirmed">
                            <input type="checkbox" id="election-confirmed" name="confirmed" value="1" required
                                @error('confirmed') aria-invalid="true" aria-describedby="confirmation-error" @enderror>
                            <span>@lang('election.confirm_hint')</span>
                        </label>
                        @error('confirmed')<p id="confirmation-error" role="alert">{{ $message }}</p>@enderror
                        <button type="submit" class="election-submit" id="election-submit">@lang('election.submit')</button>
                    </section>
                @endif
            </form>
        @endif
        <p class="election-footnote">@lang('election.results_hidden')</p>
    @endif
</section>
@endsection

@section('jsbody')
<script>
    (function () {
        const ballot = document.getElementById('election-ballot');
        if (!ballot || !document.getElementById('election-submit')) return;
        const selection = document.getElementById('election-selection');
        const confirmation = document.getElementById('election-confirmed');
        function updateSelection() {
            const candidate = ballot.querySelector('input[name="post_id"]:checked');
            selection.textContent = candidate ? @json(__('election.your_choice')) + ' ' + candidate.dataset.candidateName : @json(__('election.select_hint'));
            confirmation.checked = false;
        }
        ballot.querySelectorAll('input[name="post_id"]').forEach(function (input) {
            input.addEventListener('change', updateSelection);
        });
        updateSelection();
        ballot.addEventListener('submit', function () {
            const button = document.getElementById('election-submit');
            button.disabled = true;
            button.textContent = @json(__('election.submitting'));
        });
        window.addEventListener('pageshow', function () {
            const button = document.getElementById('election-submit');
            button.disabled = false;
            button.textContent = @json(__('election.submit'));
        });
    })();
</script>
@endsection
