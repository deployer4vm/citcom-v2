<section class="relative mt-8 overflow-clip | lg:mx-1.5">
    <div
        class="py-16 bg-gradient-to-b from-primary-50 to-transparent rounded-md overflow-x-clip | lg:pt-24 lg:pb-20 | dark:from-primary-900/50">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                    <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                        <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                        <h6 class="text-[13px] font-mono font-bold tracking-wider">{{ $widget->fieldLang()['title'] }}
                        </h6>
                    </div>
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                        {!! $widget->fieldLang()['description'] !!}</h3>
                </div>
            </div>
            <div
                class="grid gap-4 | lg:grid-cols-10 lg:[&>*:first-child]:translate-y-1/2 lg:[&>*:last-child]:-translate-y-1/2 lg:[&>*:nth-child(5)]:col-start-3">
                @foreach ($widget['module']['medias'] as $item)
                    <div class="grid-item col-span-full | lg:col-span-2">
                        <div class="flex flex-col">
                            <figure
                                class="relative isolate flex flex-col justify-end aspect-[4/3] rounded ring-1 ring-black/30 shrink-0 | dark:ring-white/30">
                                <a href="{{ $item['url'] != '' ? $item['url'] : 'javascript:void(0)' }}"
                                    @if ($item['url'] != '') target="_blank" @endif>
                                    <div class="absolute inset-0 grid place-items-center -z-[1]">
                                        <img src="{{ $item->file_src }}" alt=""
                                            class="w-32 aspect-[4/3] object-contain dark:hidden">
                                        <img src="{{ '/storage/' . $item['files']['thumbnail'] }}" alt=""
                                            class="w-32 aspect-[4/3] object-contain hidden dark:block">
                                    </div>
                                </a>
                            </figure>
                            <div class="p-4 flex flex-col text-center gap-1">
                                <h5 class="text-sm font-bold tracking-tight line-clamp-2">
                                    {{ $item->fieldLang()['title'] }}</h5>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex mt-16 justify-center | lg:mt-20">
                <a href="{{ route('page.read.child.' . $widget['module']['page']['slug']) }}"
                    class="inline-flex items-center group">
                    <div class="btn" data-hover-effect>More Partners</div>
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
