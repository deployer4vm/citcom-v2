{{-- do not delete this file --}}

<section class="py-16 overflow-x-clip | lg:py-20">
    <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
        <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
            <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                <h3
                    class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                    {!! $widget->fieldLang()['description'] !!}</h3>
            </div>
        </div>
        <div class="splide group/slide" data-slide-categories>
            <div class="splide__track overflow-visible">
                <div class="splide__list">
                    @foreach ($widget['module']['categories'] as $category)
                        <div class="splide__slide">
                            <a href="{{ route('member.fe.readList') }}?category_id={{ $category['id'] }}"
                                class="relative isolate flex flex-col p-6 aspect-square rounded bg-white overflow-clip ring-inset ring-1 ring-transparent shadow-2xl shadow-transparent transition-shadow duration-700 ease-custom group hover:ring-primary-500 hover:shadow-primary-500/30 | lg:p-8 | dark:bg-dark-950">
                                <div class="self-end">
                                    {!! $category->icon !!}
                                    {{-- <svg class="icon icon-duo text-3xl text-primary-500" viewBox="0 0 24 24"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.4"
                                            d="M10 2H14C14.6791 2 15.2879 2 15.8366 2.00723C14.6977 2.03128 14.0362 2.13536 13.5858 2.58579C13 3.17157 13 4.11438 13 6V10C13 11.8856 13 12.8284 13.5858 13.4142C14.1716 14 15.1144 14 17 14H18C19.8856 14 20.8284 14 21.4142 13.4142C22 12.8284 22 11.8856 22 10C22 13.2792 22 14.9188 21.1862 16.0811C20.8851 16.5111 20.5111 16.8851 20.0811 17.1862C18.9188 18 17.2792 18 14 18H10C6.72077 18 5.08116 18 3.91891 17.1862C3.48891 16.8851 3.1149 16.5111 2.81382 16.0811C2 14.9188 2 13.2792 2 10C2 6.72077 2 5.08116 2.81382 3.91891C3.1149 3.48891 3.48891 3.1149 3.91891 2.81382C5.08116 2 6.72077 2 10 2Z"
                                            fill="#141B34" />
                                        <path
                                            d="M20 17.1862C18.843 18 17.2107 18 13.9462 18H9.96412C6.6996 18 5.06734 18 3.9103 17.1862C3.48223 16.8851 3.1099 16.5111 2.81017 16.0811C2 14.9188 2 13.2792 2 10C2 6.72077 2 5.08116 2.81017 3.91891C3.1099 3.48891 3.48223 3.1149 3.9103 2.81382C5.06734 2 6.6996 2 9.96412 2"
                                            stroke="#141B34" stroke-width="1.5" stroke-linecap="round" />
                                        <path d="M12 18V22" stroke="#141B34" stroke-width="1.5" />
                                        <path d="M8 22H16" stroke="#141B34" stroke-width="1.5" stroke-linecap="round" />
                                        <path
                                            d="M18 2C19.8856 2 20.8284 2 21.4142 2.58579C22 3.17157 22 4.11438 22 6V10C22 11.8856 22 12.8284 21.4142 13.4142C20.8284 14 19.8856 14 18 14H17C15.1144 14 14.1716 14 13.5858 13.4142C13 12.8284 13 11.8856 13 10L13 6C13 4.11438 13 3.17157 13.5858 2.58579C14.1716 2 15.1144 2 17 2L18 2Z"
                                            stroke="#141B34" stroke-width="1.5" stroke-linecap="round" />
                                        <path d="M17.5 11.5H17.509" stroke="#141B34" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg> --}}
                                </div>
                                <div class="flex flex-col gap-4 mt-auto">
                                    <h5 class="text-2xl font-title font-semibold tracking-tight uppercase leading-none">
                                        {{ $category->fieldLang()['name'] }}</h5>
                                    <h6
                                        class="text-[13px] font-mono font-bold tracking-wider text-dark-400 | dark:text-dark-500">
                                        {{ $category->members()->count() }} Companies</h6>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="flex mt-16 justify-center | lg:mt-20">
            <a href="{{ route('member.fe.readList') }}" class="inline-flex items-center group">
                <div class="btn" data-hover-effect>More Categories</div>
                <div class="btn btn-icon btn-primary" data-hover-effect>
                    <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34" stroke-width="1.5" />
                    </svg>
                </div>
            </a>
        </div>
    </div>
</section>
