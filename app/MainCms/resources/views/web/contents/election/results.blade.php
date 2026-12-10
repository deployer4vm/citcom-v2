<section class="election-results" aria-labelledby="election-results-title">
    <h2 id="election-results-title">@lang('election.results')</h2>
    <p>{{ __('election.total_votes', ['total' => $results['total']]) }}</p>
    @if ($results['candidates']->isNotEmpty())
        <dl>
            @foreach ($results['candidates'] as $row)
                <div class="election-result">
                    <dt>{{ $row['candidate']->fieldLang()?->title ?? $row['candidate']->slug }}</dt>
                    <dd>
                        {{ __('election.vote_count', ['total' => $row['votes']]) }}
                        ({{ number_format($results['total'] ? ($row['votes'] / $results['total']) * 100 : 0, 1) }}%)
                    </dd>
                </div>
            @endforeach
        </dl>
    @endif
</section>
