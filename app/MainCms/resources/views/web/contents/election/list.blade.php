                    <div class="election-candidates">
                        @foreach ($data['candidates'] as $candidate)
                            @php
                                $name = $candidate->fieldLang()?->title ?? $candidate->slug;
                                $photo = data_get($candidate->cover, 'filepath');
                                $photo = $photo
                                    ? (filter_var($photo, FILTER_VALIDATE_URL)
                                        ? $photo
                                        : url('storage/' . ltrim($photo, '/')))
                                    : null;
                                $fields = $candidate->addon_fields ?? [];
                                $tagline = is_string($fields['tagline'] ?? null) ? trim($fields['tagline']) : '';
                                $pt = is_string($fields['pt'] ?? null) ? trim($fields['pt']) : '';
                                $profile = array_filter(
                                    array_intersect_key($fields, ['visi' => true, 'misi' => true]),
                                    fn($value) => is_string($value) && trim($value) !== '',
                                );
                            @endphp
                            <article class="election-candidate" aria-labelledby="candidate-name-{{ $candidate->id }}"
                                id="candidate-{{ $candidate->id }}">
                                @if ($canVote)
                                    <input class="sr-only election-card-radio" id="choice-{{ $candidate->id }}"
                                        type="radio" name="post_id" value="{{ $candidate->id }}"
                                        aria-label="{{ __('election.choose', ['name' => $name]) }}"
                                        data-candidate-name="{{ $name }}" required @checked((string) old('post_id') === (string) $candidate->id)>
                                    <label class="election-card-hit-area" for="choice-{{ $candidate->id }}"
                                        aria-hidden="true">
                                        <span class="election-card-indicator"><i class="fi fi-rr-check"></i></span>
                                    </label>
                                @endif
                                <div class="election-candidate-heading">
                                    <span
                                        class="small font-weight-bold text-primary">#{{ sprintf('%02d', $loop->iteration) }}</span>
                                    <h3 id="candidate-name-{{ $candidate->id }}">{{ $name }}</h3>
                                </div>
                                @if ($photo)
                                    <div class="election-photo">
                                        <img src="{{ $photo }}" alt="" loading="lazy" width="360"
                                            height="420">
                                    </div>
                                @else
                                    <div class="election-photo election-photo-empty">Photo unavailable</div>
                                @endif
                                <div class="election-candidate-body">
                                    @if ($tagline !== '')
                                        <p class="election-card-tagline">{{ $tagline }}</p>
                                    @endif
                                    @if ($profile && ($candidate->public || auth()->check()))
                                        <button type="button"
                                            class="btn btn-sm btn-default w-icon election-card-profile"
                                            data-toggle="modal" data-target="#candidate-profile-{{ $candidate->id }}">
                                            <i class="fi fi-rr-user" aria-hidden="true"></i>
                                            <span>View Profile</span>
                                        </button>
                                    @endif
                                </div>
                            </article>
                            @if ($profile && ($candidate->public || auth()->check()))
                                <div class="modal fade" id="candidate-profile-{{ $candidate->id }}" tabindex="-1"
                                    aria-labelledby="candidate-profile-title-{{ $candidate->id }}">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="candidate-profile-title-{{ $candidate->id }}">
                                                    {{ $name }} ({{ $pt }})</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <i class="fi fi-rr-cross-small" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row align-items-start">
                                                    @if ($photo)
                                                        <div class="col-sm-4 mb-3 mb-sm-0">
                                                            <img class="election-profile-photo"
                                                                src="{{ $photo }}" alt=""
                                                                loading="lazy">
                                                        </div>
                                                    @endif
                                                    <div class="{{ $photo ? 'col-sm-8' : 'col-12' }}">
                                                        @if ($tagline !== '')
                                                            <p class="font-weight-bold mb-3"><q>{{ $tagline }}</q>
                                                            </p>
                                                        @endif
                                                        <dl class="mb-0">
                                                            @foreach (['visi' => 'Visi', 'misi' => 'Misi'] as $field => $label)
                                                                @isset($profile[$field])
                                                                    <dt>{{ $label }}</dt>
                                                                    <dd class="election-profile">{{ $profile[$field] }}
                                                                    </dd>
                                                                @endisset
                                                            @endforeach
                                                        </dl>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
