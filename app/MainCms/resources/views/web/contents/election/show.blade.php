@extends(($data['memberArea'] ?? false) ? 'layouts.apps.layout' : 'layouts.web.layout')

@section('styles')
    @include('web.contents.election.styles')
@endsection

@section('content')
@php
    $section = $data['read'];
    $canVote = $data['canVote'];
    $memberArea = $data['memberArea'];
@endphp
@yield('election-overview')
<section class="election {{ $memberArea ? 'election--account' : 'election--details font-title' }}"
    aria-labelledby="{{ $memberArea ? 'election-title' : 'election-page-'.$section->id.'-title' }}">
    @if ($memberArea)
        <a class="btn btn-sm btn-default w-icon mb-3" href="{{ route('member.elections.index') }}">
            <i class="fi fi-rr-arrow-small-left" aria-hidden="true"></i>
            <span>Back to Elections</span>
        </a>
    <header class="election-header card">
        <div class="card-body">
        <div class="election-heading">
            <div>
                <h1 id="election-title">{{ $section->fieldLang()?->name ?? __('election.title') }}</h1>
                <p class="election-description">{{ \App\MainCms\Support\ContentText::fromHtml($section->fieldLang()?->description) }}</p>
            </div>
            <span class="election-state election-state--{{ $data['state'] }}">{{ __('election.states.'.$data['state'], [], 'en') }}</span>
        </div>
        @if ($section->election_starts_at && $section->election_ends_at)
            <dl class="election-schedule">
                <div><dt>Voting starts</dt><dd>{{ $section->election_starts_at->format('d M Y, H:i') }}</dd></div>
                <div><dt>Voting ends</dt><dd>{{ $section->election_ends_at->format('d M Y, H:i') }}</dd></div>
                <div><dt>Time zone</dt><dd>{{ config('app.timezone') }}</dd></div>
            </dl>
        @endif
        </div>
    </header>
    @else
        <p class="election-description">{{ \App\MainCms\Support\ContentText::fromHtml($section->fieldLang()?->description) }}</p>
    @endif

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
        @elseif ($memberArea || $canVote)
            <form method="POST" action="{{ route(($data['memberArea'] ?? false) ? 'member.elections.vote' : 'content.election.vote', ['section' => $section->id]) }}" id="election-ballot">
                @csrf
                @error('post_id')<p id="candidate-error" role="alert">{{ $message }}</p>@enderror
                @if ($memberArea)
                    <fieldset @error('post_id') aria-describedby="candidate-error" @enderror>
                        <legend><h2>@lang('election.candidates')</h2></legend>
                        @include('web.contents.election.list')
                    </fieldset>
                @endif
                @if ($canVote)
                    <section class="{{ $memberArea ? 'card mt-4' : 'election-confirm' }}" aria-labelledby="confirm-title">
                        @if ($memberArea)
                            <div class="card-header"><h5 class="mb-0" id="confirm-title">@lang('election.confirm_title')</h5></div>
                            <div class="card-body pt-0">
                        @else
                        <h2 id="confirm-title">@lang('election.confirm_title')</h2>
                        @endif
                        <p id="election-selection" role="status" aria-live="polite">@lang('election.select_hint')</p>
                        <label class="election-choice" for="election-confirmed">
                            <input type="checkbox" id="election-confirmed" name="confirmed" value="1" required
                                @error('confirmed') aria-invalid="true" aria-describedby="confirmation-error" @enderror>
                            <span>@lang('election.confirm_hint')</span>
                        </label>
                        @error('confirmed')<p id="confirmation-error" role="alert">{{ $message }}</p>@enderror
                        <button type="submit" class="{{ $memberArea ? 'btn btn-main w-icon mt-2' : 'election-submit' }}" id="election-submit">
                            @if ($memberArea)
                                <i class="fi fi-rr-ballot" aria-hidden="true"></i>
                            @endif
                            <span>@lang('election.submit')</span>
                        </button>
                        @if ($memberArea)
                            </div>
                        @endif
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
        const candidates = Array.from(ballot.elements).filter(input => input.name === 'post_id');
        function updateSelection() {
            const candidate = candidates.find(input => input.checked);
            selection.textContent = candidate ? @json(__('election.your_choice')) + ' ' + candidate.dataset.candidateName : @json(__('election.select_hint'));
            confirmation.checked = false;
        }
        candidates.forEach(function (input) {
            input.addEventListener('change', updateSelection);
        });
        updateSelection();
        ballot.addEventListener('submit', function () {
            const button = document.getElementById('election-submit');
            button.disabled = true;
            button.querySelector('span').textContent = @json(__('election.submitting'));
        });
        window.addEventListener('pageshow', function () {
            const button = document.getElementById('election-submit');
            button.disabled = false;
            button.querySelector('span').textContent = @json(__('election.submit'));
        });
    })();
</script>
@endsection
