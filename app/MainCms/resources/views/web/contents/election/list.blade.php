                    <div class="election-candidates">
                        @foreach ($data['candidates'] as $candidate)
                            @php
                                $name = $candidate->fieldLang()?->title ?? $candidate->slug;
                                $photo = data_get($candidate->cover, 'filepath');
                                $photo = $photo ? (filter_var($photo, FILTER_VALIDATE_URL) ? $photo : url('storage/'.ltrim($photo, '/'))) : null;
                            @endphp
                            <article class="election-candidate" aria-labelledby="candidate-name-{{ $candidate->id }}" id="candidate-{{ $candidate->id }}">
                                @if ($photo)
                                    <img class="election-photo" src="{{ $photo }}" alt="{{ $name }}" loading="lazy" width="480" height="360">
                                @else
                                    <div class="election-photo election-photo-empty">Photo unavailable</div>
                                @endif
                                <div class="election-candidate-body">
                                    <h3 id="candidate-name-{{ $candidate->id }}">{{ $name }}</h3>
                                    <p class="election-description">{{ \App\MainCms\Support\ContentText::fromHtml($candidate->fieldLang()?->intro) }}</p>
                                    @if ($candidate->fieldLang()?->content && ($candidate->public || auth()->check()))
                                        <details>
                                            <summary>@lang('election.profile')</summary>
                                            <div class="election-profile">{{ \App\MainCms\Support\ContentText::fromHtml($candidate->fieldLang()->content) }}</div>
                                        </details>
                                    @endif
                                    @if ($canVote)
                                        <label class="election-choice" for="choice-{{ $candidate->id }}">
                                            <input id="choice-{{ $candidate->id }}" type="radio" name="post_id" value="{{ $candidate->id }}"
                                                data-candidate-name="{{ $name }}" required @checked((string) old('post_id') === (string) $candidate->id)>
                                            <span>{{ __('election.choose', ['name' => $name]) }}</span>
                                        </label>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
