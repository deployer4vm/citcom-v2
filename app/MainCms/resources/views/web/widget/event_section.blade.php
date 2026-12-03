{{-- do not delete this file --}}
<section class="relative my-8 overflow-clip | lg:mx-1.5" data-scheme="dark">
    <div class="py-16 rounded-md bg-dark-900 | lg:py-24 | dark:bg-dark-950">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                    <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                        <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                        <h6 class="text-[13px] font-mono font-bold tracking-wider text-white">
                            {{ $widget->fieldLang()['title'] }}</h6>
                    </div>
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none text-white | max-2xl:[--font-size:52]">
                        {!! $widget->fieldLang()['description'] !!}</h3>
                </div>
            </div>
            <div class="splide group/slide" data-slide-events>
                <div class="splide__track overflow-visible">
                    <div class="splide__list">
                        @foreach ($widget['module']['posts'] as $post)
                            <div class="splide__slide">
                                <article class="relative flex flex-col group">
                                    <figure class="relative aspect-[3/3.5] rounded overflow-clip shrink-0">
                                        <a
                                            href="{{ route('content.post.read.' . $widget['module']['section']['slug'], ['slugPost' => $post['slug']]) }}">
                                            <img src="{{ $post['cover_src'] }}" alt=""
                                                class="size-full object-cover scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                                            <div class="absolute inset-0 flex flex-col justify-between p-4">
                                                <div class="flex items-start">
                                                    <div class="badge badge-dark bg-dark-900/30">
                                                        <span>{{ $post->category()[0]->fieldLang()['name'] }}</span>
                                                    </div>
                                                    <div class="inline-flex ml-auto">
                                                        <div class="btn btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                                            data-btn-square>
                                                            <svg class="icon icon-stroke icon-up-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                                                viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M11.0053 6L18 6.00024L18 12.962M6 18L17.7111 6.28912"
                                                                    stroke="#141B34" stroke-width="1.5" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </figure>
                                    <div class="relative p-4 pr-24">
                                        <a href="{{ route('content.post.read.' . $widget['module']['section']['slug'], ['slugPost' => $post['slug']]) }}"
                                            class="flex flex-col gap-2">
                                            <h5
                                                class="text-sm font-bold tracking-tight text-balance text-white line-clamp-2">
                                                {{ $post->fieldLang()['title'] }}</h5>
                                            <h6 class="text-[11px] text-dark-500 truncate">
                                                {{ isset($post['addon_fields']) ? $post['addon_fields']['Location'] : '' }}
                                            </h6>
                                        </a>
                                        <div class="absolute top-0 inset-x-0 px-4 flex justify-end pointer-events-none">
                                            <div
                                                class="aspect-square w-16 rounded bg-white grid place-items-center -translate-y-1/2">
                                                <div class="flex flex-col items-center">
                                                    <div
                                                        class="text-2xl font-title font-semibold tracking-tigh leading-none text-primary-500">
                                                        {{ $post->publish_time->format('d') }}</div>
                                                    <h6
                                                        class="text-[13px] font-mono font-bold uppercase tracking-wider text-dark-900">
                                                        {{ $post->publish_time->format('M') }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center mt-8 justify-between">
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-icon btn-outline btn-white btn-splide-prev"
                                data-hover-effect>
                                <svg class="icon icon-stroke icon-left" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 12L4.44345 12M8.99996 17L4 12L9 7" stroke="#141B34"
                                        stroke-width="1.5" />
                                </svg>
                            </button>
                            <button type="button" class="btn btn-icon btn-outline btn-white btn-splide-next"
                                data-hover-effect>
                                <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34"
                                        stroke-width="1.5" />
                                </svg>
                            </button>
                        </div>
                        <a href="{{ route('content.section.read.' . $widget['module']['section']['slug']) }}"
                            class="inline-flex items-center group">
                            <div class="btn btn-white btn-transparent" data-hover-effect>More Events</div>
                            <div class="btn btn-icon btn-primary" data-hover-effect>
                                <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34"
                                        stroke-width="1.5" />
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
