{{-- do not delete this file --}}
<section class="relative py-16 | lg:py-20">
    <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
        <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
            <div class="grid-item col-span-full text-center | lg:col-span-8 lg:text-start">
                <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                    <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                    <h6 class="text-[13px] font-mono font-bold tracking-wider">{{ $widget->fieldLang()['title'] }}</h6>
                </div>
                <h3
                    class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                    {!! $widget->fieldLang()['description'] !!}</h3>
            </div>
            <div class="grid-item col-span-full text-center | lg:col-span-4 lg:self-end lg:text-end">
                <a href="{{ route('content.section.read.' . $widget['module']['section']['slug']) }}"
                    class="inline-flex items-center group">
                    <div class="btn" data-hover-effect>More articles</div>
                    <div class="btn btn-icon btn-primary" data-hover-effect>
                        <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34" stroke-width="1.5" />
                        </svg>
                    </div>
                </a>
            </div>
        </div>
        <div class="grid gap-4 | lg:grid-cols-12">
            @foreach ($widget['module']['posts'] as $post)
                <div class="grid-item col-span-full | lg:col-span-3">
                    <article class="flex flex-col group">
                        <figure class="relative aspect-[4/3] rounded overflow-clip shrink-0">
                            <a
                                href="{{ route('content.post.read.' . $widget['module']['section']['slug'], ['slugPost' => $post['slug']]) }}">
                                <img src="{{ $post['cover_src'] }}" alt=""
                                    class="size-full object-cover scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                                <div class="absolute inset-0 flex flex-col items-start justify-between p-4">
                                    <div class="inline-flex ml-auto">
                                        <div class="btn btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                            data-btn-square>
                                            <svg class="icon icon-stroke icon-up-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                                viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11.0053 6L18 6.00024L18 12.962M6 18L17.7111 6.28912"
                                                    stroke="#141B34" stroke-width="1.5" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="badge badge-dark bg-dark-900/30">
                                        <span>{{ $post->category()[0]->fieldLang()['name'] }}</span>
                                    </div>
                                </div>
                            </a>
                        </figure>
                        <div class="relative p-4">
                            <a href="{{ route('content.post.read.' . $widget['module']['section']['slug'], ['slugPost' => $post['slug']]) }}"
                                class="flex flex-col gap-2">
                                <ul class="flex items-center justify-between">
                                    <li class="inline-flex items-center">
                                        <h6 class="text-[11px] text-dark-500 truncate">
                                            {{ $post->publish_time->format('d M Y') }}</h6>
                                    </li>
                                    <li class="inline-flex items-center">
                                        <h6 class="text-[11px] text-dark-500 truncate">{{ $post['posted_by_alias'] }}
                                        </h6>
                                    </li>
                                </ul>
                                <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                                    {{ $post->fieldLang()['title'] }}</h5>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
