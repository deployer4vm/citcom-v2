@php
    $section = $data['read'];
    $canVote = $data['canVote'];
    $memberArea = $data['memberArea'];
    $onDashboard = $onDashboard ?? false;
    $ballotId = $onDashboard ? 'election-ballot-' . $section->id : 'election-ballot';
    $titleId = $onDashboard ? $ballotId . '-title' : 'election-title';
    $candidateErrorId = $onDashboard ? $ballotId . '-candidate-error' : 'candidate-error';
    $voteRoute = $onDashboard ? 'member.dashboard.elections.vote' : 'member.elections.vote';
@endphp
<section class="election {{ $memberArea ? 'election--account' : 'election--details font-title' }}"
    aria-labelledby="{{ $memberArea ? $titleId : 'election-page-' . $section->id . '-title' }}">
    @if ($memberArea)
        @unless ($onDashboard)
            <a class="btn btn-sm btn-default w-icon mb-3" href="{{ route('member.elections.index') }}">
                <i class="fi fi-rr-arrow-small-left" aria-hidden="true"></i>
                <span>Back to Elections</span>
            </a>
        @endunless
        <header class="election-header card">
            <div class="card-body">
                <div class="election-heading">
                    <div>
                        @if ($onDashboard)
                            <h3 class="election-title" id="{{ $titleId }}">
                                {{ $section->fieldLang()?->name ?? __('election.title') }}</h3>
                        @else
                            <h1 id="{{ $titleId }}">{{ $section->fieldLang()?->name ?? __('election.title') }}</h1>
                        @endif
                        <p class="election-description">
                            {{ \App\MainCms\Support\ContentText::fromHtml($section->fieldLang()?->description) }}</p>
                    </div>
                    <span
                        class="election-state election-state--{{ $data['state'] }}">{{ __('election.states.' . $data['state'], [], 'en') }}</span>
                </div>
                @if ($section->election_starts_at && $section->election_ends_at)
                    <dl class="election-schedule">
                        <div>
                            <dt>Voting starts</dt>
                            <dd>{{ $section->election_starts_at->format('d M Y, H:i') }}</dd>
                        </div>
                        <div>
                            <dt>Voting ends</dt>
                            <dd>{{ $section->election_ends_at->format('d M Y, H:i') }}</dd>
                        </div>
                        <div>
                            <dt>Time zone</dt>
                            <dd>{{ config('app.timezone') }}</dd>
                        </div>
                    </dl>
                @endif
            </div>
        </header>
    @else
        <p class="election-description">
            {{ \App\MainCms\Support\ContentText::fromHtml($section->fieldLang()?->description) }}</p>
    @endif

    @if (!$onDashboard && session('success'))
        <p class="election-notice" role="status">{{ session('success') }}</p>
    @endif
    @if (!$onDashboard && $errors->any())
        <div class="election-notice" role="alert">
            <p><strong>@lang('election.vote_failed')</strong></p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
                <a
                    href="{{ route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login') }}">@lang('election.login')</a>
            </p>
        @elseif (!$data['company'])
            <p class="election-notice">@lang('election.not_eligible')</p>
        @endif

        @if ($data['candidates']->isEmpty())
            <p class="election-notice">@lang('election.no_candidates')</p>
        @elseif ($canVote)
            <form method="POST" action="{{ route($voteRoute, ['section' => $section->id]) }}"
                id="{{ $ballotId }}" data-election-ballot>
                @csrf
                @error('post_id')
                    <p id="{{ $candidateErrorId }}" role="alert">{{ $message }}</p>
                @enderror
                @if ($memberArea)
                    <fieldset @error('post_id') aria-describedby="{{ $candidateErrorId }}" @enderror>
                        <legend>
                            <h2>@lang('election.candidates')</h2>
                        </legend>
                        @include('web.contents.election.list')
                    </fieldset>
                @endif
                <section class="{{ $memberArea ? 'card mt-4' : 'election-confirm' }}"
                    aria-labelledby="{{ $ballotId }}-confirm-title">
                    @if ($memberArea)
                        <div class="card-header">
                            <h5 class="mb-0" id="{{ $ballotId }}-confirm-title">@lang('election.confirm_title')</h5>
                        </div>
                        <div class="card-body pt-0">
                        @else
                            <h2 id="{{ $ballotId }}-confirm-title">@lang('election.confirm_title')</h2>
                    @endif
                    <p data-election-selection role="status" aria-live="polite">@lang('election.select_hint')</p>
                    <label class="election-choice" for="{{ $ballotId }}-confirmed">
                        <input type="checkbox" id="{{ $ballotId }}-confirmed" name="confirmed" value="1"
                            required
                            @error('confirmed') aria-invalid="true" aria-describedby="{{ $ballotId }}-confirmation-error" @enderror>
                        <span>@lang('election.confirm_hint')</span>
                    </label>
                    @error('confirmed')
                        <p id="{{ $ballotId }}-confirmation-error" role="alert">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="{{ $memberArea ? 'btn btn-main w-icon mt-2' : 'election-submit' }}"
                        data-election-submit>
                        @if ($memberArea)
                            <i class="fi fi-rr-ballot" aria-hidden="true"></i>
                        @endif
                        <span>@lang('election.submit')</span>
                    </button>
                    @if ($memberArea)
                        </div>
                    @endif
                </section>
            </form>
        @elseif ($memberArea)
            <h2>@lang('election.candidates')</h2>
            @include('web.contents.election.list')
        @endif
        <p class="election-footnote">@lang('election.results_hidden')</p>
    @endif
</section>
