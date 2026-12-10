@php
    $electionName = $section->fieldLang()?->name ?? $section->slug;
    $heading = $pageOverview ?? false ? 'h1' : 'h3';
    $titleParts = preg_split('/(\bCITCOM\b)/i', $electionName, -1, PREG_SPLIT_DELIM_CAPTURE);
    $timeZone = config('app.timezone');
    $votingStart = $section->election_starts_at?->copy()->timezone($timeZone);
    $votingEnd = $section->election_ends_at?->copy()->timezone($timeZone);
    $zoneDate = $votingStart ?? ($votingEnd ?? now($timeZone));
    $offset = preg_replace('/^([+-])0?(\d+):00$/', '$1$2', $zoneDate->format('P'));
    $zoneLabel = $zoneDate->format('T') . ' (UTC' . $offset . ') - ' . str_replace(['/', '_'], [', ', ' '], $timeZone);
    $candidates = $candidates->map(function ($candidate) {
        $translation = $candidate->fieldLang();
        $photo = data_get($candidate->cover, 'filepath');
        $fields = $candidate->addon_fields ?? [];
        $canViewProfile = $candidate->public || auth()->check();
        $profile = [];

        foreach (['tagline', 'visi', 'misi'] as $field) {
            $value = $fields[$field] ?? null;
            $profile[$field] = ($field === 'tagline' || $canViewProfile) && is_string($value) ? trim($value) : '';
        }

        return [
            'id' => $candidate->id,
            'name' => $translation?->title ?? $candidate->slug,
            'photo' => $photo
                ? (filter_var($photo, FILTER_VALIDATE_URL)
                    ? $photo
                    : url('storage/' . ltrim($photo, '/')))
                : null,
            'profile' => $profile,
        ];
    });
@endphp

<section class="font-title py-16 overflow-x-clip border-b border-white/10 | lg:py-20"
    aria-labelledby="{{ $overviewId }}-title">
    <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
        <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20 lg:items-end">
            <div class="grid-item col-span-full text-center | lg:col-span-6 lg:col-start-4">
                <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                    <div @class([
                        'w-1.5 aspect-square bg-primary-500 shrink-0',
                        'animate-blink' => $state === 'open',
                    ])></div>
                    <h6 class="text-[13px] font-bold tracking-wider">{{ __('election.states.' . $state, [], 'en') }}</h6>
                </div>
                <{{ $heading }} id="{{ $overviewId }}-title"
                    class="font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                    @foreach ($titleParts as $part)
                        @if (strcasecmp($part, 'CITCOM') === 0)
                            <span class="text-primary-500">{{ $part }}</span>
                        @else
                            {{ $part }}
                        @endif
                    @endforeach
                    </{{ $heading }}>
            </div>
            <div class="grid-item col-span-full">
                <div class="grid gap-4 grid-cols-2 | lg:grid-cols-3">
                    <div class="col-span-1">
                        <div class="flex flex-col gap-1 items-center text-center">
                            <h6 class="text-[13px] font-bold tracking-wider" style="opacity:.75">Voting Start</h6>
                            <div class="font-bold tracking-tight text-balance | dark:text-white">
                                @if ($votingStart)
                                    <time
                                        datetime="{{ $votingStart->toIso8601String() }}">{{ $votingStart->format('d M Y, H:i') }}</time>
                                @else
                                    Not set
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-span-1">
                        <div class="flex flex-col gap-1 items-center text-center">
                            <h6 class="text-[13px] font-bold tracking-wider" style="opacity:.75">Voting End</h6>
                            <div class="font-bold tracking-tight text-balance | dark:text-white">
                                @if ($votingEnd)
                                    <time
                                        datetime="{{ $votingEnd->toIso8601String() }}">{{ $votingEnd->format('d M Y, H:i') }}</time>
                                @else
                                    Not set
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-span-full | lg:col-span-1">
                        <div class="flex flex-col gap-1 items-center text-center">
                            <h6 class="text-[13px] font-bold tracking-wider" style="opacity:.75">Time Zone</h6>
                            <div class="font-bold tracking-tight text-balance | dark:text-white">{{ $zoneLabel }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if ($candidates->isNotEmpty())
            <div class="splide group/slide" data-slide-vote aria-label="Candidates">
                <div class="splide__track overflow-visible">
                    <div class="splide__list">

                        @foreach ($candidates as $candidate)
                            <div class="splide__slide flex flex-col rounded bg-white | dark:bg-dark-950">
                                <button type="button" class="flex flex-col group w-full grow cursor-pointer"
                                    data-candidate-modal-target="{{ $overviewId }}-candidate-{{ $candidate['id'] }}"
                                    aria-haspopup="dialog"
                                    aria-controls="{{ $overviewId }}-candidate-{{ $candidate['id'] }}">
                                    <span class="flex flex-col items-center text-center gap-2 px-4 py-6 self-stretch">
                                        <span
                                            class="text-[13px] font-bold tracking-wider text-primary-500">#{{ sprintf('%02d', $loop->iteration) }}</span>
                                        <span
                                            class="text-xl font-semibold tracking-tight uppercase leading-none">{{ $candidate['name'] }}</span>
                                    </span>
                                    <span class="relative rounded overflow-clip mx-2 self-stretch" data-candidate-photo>
                                        @if ($candidate['photo'])
                                            <img src="{{ $candidate['photo'] }}" alt="" loading="lazy"
                                                class="size-full object-cover scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                                        @else
                                            <span
                                                class="flex size-full items-center justify-center bg-dark-100 text-dark-950">Photo
                                                unavailable</span>
                                        @endif
                                        <span class="absolute top-4 right-4" aria-hidden="true">
                                            <span
                                                class="btn btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                                data-btn-square>
                                                <svg class="icon icon-stroke icon-up-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                                    viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M11.0053 6L18 6.00024L18 12.962M6 18L17.7111 6.28912"
                                                        stroke="#141B34" stroke-width="1.5" />
                                                </svg>
                                            </span>
                                        </span>
                                    </span>
                                    @if ($candidate['profile']['tagline'] !== '')
                                        <span
                                            class="block px-4 py-6 text-[13px] font-bold tracking-wider text-center uppercase">&quot;{{ $candidate['profile']['tagline'] }}&quot;</span>
                                    @endif
                                </button>
                            </div>
                        @endforeach

                    </div>
                </div>
                <div @class([
                    'mt-12 items-center justify-center',
                    'flex' => $candidates->count() > 1,
                    'hidden' => $candidates->count() === 1,
                ])>
                    <div class="flex gap-2">
                        <button type="button"
                            class="btn btn-icon btn-outline btn-dark btn-splide-prev | dark:btn-white"
                            aria-label="Previous candidate" data-hover-effect>
                            <svg class="icon icon-stroke icon-left" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 12L4.44345 12M8.99996 17L4 12L9 7" stroke="currentColor"
                                    stroke-width="1.5" />
                            </svg>
                        </button>
                        <button type="button"
                            class="btn btn-icon btn-outline btn-dark btn-splide-next | dark:btn-white"
                            aria-label="Next candidate" data-hover-effect>
                            <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="currentColor"
                                    stroke-width="1.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @elseif (($showElectionLink ?? false) && $state !== 'draft')
            <p class="text-center">No candidates have been published yet.</p>
        @endif
        {{-- @php($sectionRoute = 'content.section.read.' . $section->slug)
        @if (($showElectionLink ?? false) && \Illuminate\Support\Facades\Route::has($sectionRoute))
            <div class="flex justify-center mt-8">
                <a class="btn btn-primary" style="font-family: inherit" href="{{ route($sectionRoute) }}">
                    {{ match ($state) {
                        'open' => 'View Candidates & Vote',
                        'closed' => 'View Election Results',
                        default => 'View Election',
                    } }}
                </a>
            </div>
        @endif --}}
    </div>
</section>

@foreach ($candidates as $candidate)
    <div id="{{ $overviewId }}-candidate-{{ $candidate['id'] }}"
        class="fixed top-0 inset-x-0 z-[999] hidden pointer-events-none" role="dialog" aria-modal="true"
        aria-labelledby="{{ $overviewId }}-name-{{ $candidate['id'] }}" data-candidate-modal>
        <div class="relative w-full h-dvh flex flex-col overflow-auto pointer-events-none" data-lenis-prevent>
            <div class="pt-[var(--space-header)] shrink-0 mt-auto | lg:my-auto lg:py-16">
                <div class="max-w-screen-2xl mx-auto | lg:px-8 | xl:px-8 | 2xl:px-0">
                    <div class="grid gap-4 | lg:grid-cols-12">
                        <div class="grid-item col-span-full | lg:col-span-8 lg:col-start-3">
                            <div class="relative bg-dark-100 text-dark-900 rounded-t-md pointer-events-auto | lg:rounded-md lg:pt-0 | dark:bg-dark-900 dark:text-white"
                                data-modal-content>
                                <div class="absolute top-0 right-0 p-1 z-10">
                                    <button type="button" aria-label="Close modal"
                                        class="btn btn-sm btn-icon btn-dark" data-candidate-modal-hide>
                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M19.0005 4.99988L5.00045 18.9999M5.00045 4.99988L19.0005 18.9999"
                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="grid | lg:grid-cols-8">
                                    <div class="grid-item col-span-full | lg:col-span-3">
                                        <div class="relative isolate p-2 | lg:h-full">
                                            <figure
                                                class="bg-dark-100 relative aspect-square rounded overflow-clip shrink-0 | lg:aspect-[3/4]">
                                                @if ($candidate['photo'])
                                                    <img src="{{ $candidate['photo'] }}" alt=""
                                                        loading="lazy" class="size-full object-cover">
                                                @else
                                                    <div
                                                        class="flex size-full items-center justify-center text-dark-950">
                                                        Photo unavailable</div>
                                                @endif
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="grid-item col-span-full | lg:col-span-5">
                                        <div class="flex flex-col py-4 | lg:h-full lg:py-0">
                                            <div class="p-4 lg:grow lg:flex-[1_1_0] lg:overflow-auto lg:p-12">
                                                <div class="flex flex-col | lg:min-h-full">
                                                    <div class="py-6 first:pt-0 last:pb-0">
                                                        <div class="flex flex-col gap-2">
                                                            <h6
                                                                class="text-[13px] font-mono font-bold tracking-wider text-primary-500">
                                                                #{{ sprintf('%02d', $loop->iteration) }}</h6>
                                                            <h4 id="{{ $overviewId }}-name-{{ $candidate['id'] }}"
                                                                class="font-title font-semibold tracking-tight leading-none uppercase text-balance">
                                                                {{ $candidate['name'] }}</h4>
                                                        </div>
                                                    </div>
                                                    @if ($candidate['profile']['tagline'] !== '')
                                                        <p
                                                            class="py-6 first:pt-0 last:pb-0 text-xl font-bold text-balance">
                                                            <q>{{ $candidate['profile']['tagline'] }}</q></p>
                                                    @endif
                                                    @if ($candidate['profile']['visi'] !== '' || $candidate['profile']['misi'] !== '')
                                                        <dl class="grid gap-4 pt-6 mt-auto | lg:grid-cols-2">
                                                            @foreach (['visi' => 'Visi', 'misi' => 'Misi'] as $field => $label)
                                                                @if ($candidate['profile'][$field] !== '')
                                                                    <div class="flex flex-col gap-1">
                                                                        <dt class="text-[13px] font-mono uppercase tracking-wider"
                                                                            style="opacity:.75">{{ $label }}
                                                                        </dt>
                                                                        <dd
                                                                            class="font-bold tracking-tight whitespace-pre-line">
                                                                            {{ $candidate['profile'][$field] }}</dd>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </dl>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
