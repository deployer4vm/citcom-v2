{{-- do not delete this file --}}
<section class="py-16 | lg:py-20">
    <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
        <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
            <div class="grid-item col-span-full | lg:col-span-6">
                <h1
                    class="font-title font-semibold tracking-tight leading-[0.9] text-balance uppercase [--fix-size:theme('fontSize.6xl')] [--font-size:108] | lg:[--font-size:80]">
                </h1>
            </div>
        </div>
        <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
            <div class="grid-item col-span-full text-center | lg:col-span-8 lg:text-start lg:row-start-1">
                <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                    <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                    <h6 class="text-[13px] font-mono font-bold tracking-wider">{{ $widget->fieldLang()['title'] }}</h6>
                </div>
                <h3
                    class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                    {!! $widget->fieldLang()['description'] !!}</h3>
            </div>
            <div class="grid-item col-span-full | lg:col-span-4 lg:row-span-3 lg:row-start-1">
                <div class="relative isolate | lg:h-full">
                    <figure class="relative aspect-square rounded-3xl overflow-clip group | lg:size-full" data-blur-img>
                        <img src="{{ $widget['module']['page']['cover_src'] }}" alt=""
                            class="size-full object-cover" data-parallax data-u-speed="2" data-u-scale="1.2">
                        <a href="javascript:;" class="absolute inset-0 grid place-items-center">
                            <div class="inline-flex">
                                <div class="btn btn-lg btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                    data-btn-square>
                                    <svg class="icon icon-fill icon-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.62355 3.35132C4.85479 3.21713 5.13998 3.21617 5.3721 3.34882L19.3721 11.3488C19.6058 11.4824 19.75 11.7309 19.75 12C19.75 12.2691 19.6058 12.5177 19.3721 12.6512L5.3721 20.6512C5.13998 20.7838 4.85479 20.7829 4.62355 20.6487C4.39232 20.5145 4.25 20.2674 4.25 20V4C4.25 3.73265 4.39232 3.48551 4.62355 3.35132Z"
                                            fill="#141B34" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </figure>
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                        <div
                            class="w-full flex justify-between before:w-1 before:aspect-square before:shrink-0 before:bg-dark-900 after:w-1 after:aspect-square after:shrink-0 after:bg-dark-900 | dark:before:bg-white dark:after:bg-white">
                        </div>
                        <div
                            class="w-full flex justify-between before:w-1 before:aspect-square before:shrink-0 before:bg-dark-900 after:w-1 after:aspect-square after:shrink-0 after:bg-dark-900 dark:before:bg-white dark:after:bg-white">
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid-item col-span-full | lg:col-span-8">
                <article class="grid | lg:grid-cols-2 lg:gap-16">
                    {!! $widget['module']['page']->fieldLang()['intro'] !!}
                </article>
            </div>
            <div class="grid-item col-span-full text-center | lg:col-span-4 lg:col-start-5 lg:text-start">
                <!-- <a href="page-register.html" class="w-full btn btn-primary | max-lg:w-full" data-hover-effect>
                    Become a member
                    <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34" stroke-width="1.5"/>
                    </svg>
                </a> -->
                <a href="{{ route('page.read.' . $widget['module']['page']['slug']) }}"
                    class="inline-flex items-center group">
                    <div class="btn | lg:pl-0" data-hover-effect>More About Us</div>
                    <div class="btn btn-icon btn-primary" data-hover-effect>
                        <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34" stroke-width="1.5" />
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
