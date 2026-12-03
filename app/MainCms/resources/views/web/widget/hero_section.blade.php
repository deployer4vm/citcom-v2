{{-- do not delete this file --}}

<section id="section-hero" class="relative isolate pb-8" data-scheme="dark">
    <div class="relative isolate min-h-dvh flex flex-col | lg:p-1.5">
        <div class="relative isolate grow flex flex-col overflow-clip rounded-md | max-lg:rounded-t-none">
            <div class="absolute inset-0 -z-[1] overflow-clip">
                <video class="size-full object-cover brightness-90" muted loop autoplay data-parallax data-u-scale="1.25">
                    <source
                        src="{{ $widget['module']['files'] ? $widget['module']['files'][0]['file_src']['video'] : '' }}"
                        type="video/mp4">
                    Your browser does not support HTML video.
                </video>
            </div>
            <div class="grow flex flex-col justify-end bg-black/30 pt-[var(--space-header)]">
                <div class="w-full max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                    {{-- <div class="py-8 | 2xl:py-12">
                        <div class="grid gap-8 | lg:grid-cols-12">
                            <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                                <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                                    <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                                    <h6 class="text-[13px] font-mono font-bold tracking-wider text-white">
                                        {{ $widget->fieldLang()['title'] }}</h6>
                                </div>
                                <h1
                                    class="font-title font-semibold tracking-tight leading-[0.9] text-balance text-white uppercase [--fix-size:theme('fontSize.6xl')] [--font-size:108] | lg:[--font-size:80]">
                                    {!! $widget->fieldLang()['description'] !!}</h1>
                            </div>
                        </div>
                    </div> --}}
                    <div class="pt-8 pb-3 border-t border-white/30 | lg:pb-8 | 2xl:py-12">
                        <div class="grid gap-8 | lg:grid-cols-12 lg:items-center">
                            <div
                                class="grid-item col-span-full text-center text-white text-balance | lg:col-span-4 lg:col-start-9 lg:text-end">
                                {!! $widget['module']['banner']->fieldLang()['description'] !!}
                            </div>
                            <div class="grid-item col-span-full | lg:col-span-4 lg:-order-1">
                                <div class="flex gap-3 flex-col | lg:flex-row">
                                    <a href="{{ route('register') }}" class="btn btn-primary | max-lg:w-full"
                                        data-hover-effect>
                                        @lang('language_text.label.become_a_member')
                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34"
                                                stroke-width="1.5" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('page.read.partnerships') }}" class="btn btn-dark | max-lg:w-full"
                                        data-hover-effect>
                                        @lang('language_text.label.join_a_partner')
                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34"
                                                stroke-width="1.5" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
