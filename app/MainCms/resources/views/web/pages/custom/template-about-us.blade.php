@extends('layouts.web.layout')

@section('body-attribute')
    {{-- attribute body jika tiap halaman memiliki attribute tag body yang berbeda, jika sama tidak dibutuhkan --}}
@endsection

@section('styles')
    {{-- css tambahan per halaman --}}
    <style>
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100dvh;
            z-index: 9999;
            background-color: #fff;
        }
    </style>
@endsection

@section('content')
    <section id="page-header" class="relative">
        <div class="relative pt-[var(--space-header)]">
            <div class="relative pt-16 | lg:pt-20">
                <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                    <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
                        <div class="grid-item col-span-full text-center | lg:col-span-2 lg:text-start">
                            <div class="inline-flex items-baseline gap-4">
                                <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                                <h6 class="text-[13px] font-mono font-bold tracking-wider">
                                    {{ $data['read']->fieldLang()['title'] }}</h6>
                            </div>
                        </div>
                        <div class="grid-item col-span-full text-center | lg:col-span-8">
                            <h1
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none [--fix-size:theme('fontSize.4xl')] | max-2xl:[--font-size:72]">
                                {{ $data['custom_fields']['title'] }}</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative my-8 | lg:px-1.5">
            <div class="grid gap-4 | lg:grid-cols-[repeat(14,minmax(0,1fr))]">
                <div class="grid-item col-span-2 self-center hidden | lg:block">
                    <figure class="relative isolate aspect-[3/4] rounded-md overflow-clip">
                        <img src="{{ isset($data['images'][3]) ? $data['images'][3]['file_src'] : '' }}" alt=""
                            class="size-full object-cover" data-parallax data-u-speed="2" data-u-scale="1.2">
                    </figure>
                </div>
                <div class="grid-item col-span-3 hidden | lg:block">
                    <figure class="relative isolate aspect-[3/4] rounded-md overflow-clip">
                        <img src="{{ $data['images'][0] ? $data['images'][0]['file_src'] : '' }}" alt=""
                            class="size-full object-cover" data-parallax data-u-speed="2" data-u-scale="1.2">
                    </figure>
                </div>
                <div class="grid-item col-span-full | lg:col-span-4">
                    <a href="javascript:;" class="group">
                        <figure class="relative isolate aspect-[3/4] rounded-md overflow-clip">
                            <img src="{{ isset($data['images'][1]) ? $data['images'][1]['file_src'] : '' }}" alt=""
                                class="size-full object-cover" data-parallax data-u-speed="2" data-u-scale="1.2">
                        </figure>
                    </a>
                </div>
                <div class="grid-item col-span-3 hidden | lg:block">
                    <figure class="relative isolate aspect-[3/4] rounded-md overflow-clip">
                        <img src="{{ isset($data['images'][2]) ? $data['images'][2]['file_src'] : '' }}" alt=""
                            class="size-full object-cover" data-parallax data-u-speed="2" data-u-scale="1.2">
                    </figure>
                </div>
                <div class="grid-item col-span-2 self-center hidden | lg:block">
                    <figure class="relative isolate aspect-[3/4] rounded-md overflow-clip">
                        <img src="{{ isset($data['images'][4]) ? $data['images'][4]['file_src'] : '' }}" alt=""
                            class="size-full object-cover" data-parallax data-u-speed="2" data-u-scale="1.2">
                    </figure>
                </div>
            </div>
        </div>
        <div class="absolute isolate inset-0 overflow-x-clip flex justify-center -z-[1] bg-dark-100 | dark:bg-dark-900">
            <div class="relative size-min -translate-y-1/2 opacity-40 shrink-0 | lg:-translate-y-2/3 lg:opacity-70">
                <div
                    class="aspect-square rounded-full w-[clamp(24rem,640/1440*100vw,640/1440*100vw)] bg-[conic-gradient(theme('colors.primary.500'),theme('colors.red.500'),theme('colors.orange.400'),theme('colors.primary.500'))] [animation-duration:5000ms] blur-3xl shrink-0 animate-spin | lg:blur-[8rem]">
                </div>
            </div>
            <div
                class="absolute inset-0 bg-noise mix-blend-overlay [mask-image:linear-gradient(black,rgba(0,0,0,0.7),transparent)]">
            </div>
        </div>
    </section>

    <section class="py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 mb-16 | lg:grid-cols-12 lg:gap-16 lg:mb-24">
                <div class="grid-item col-span-full text-center | lg:col-span-7 lg:text-start">
                    <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                        <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                        <h6 class="text-[13px] font-mono font-bold tracking-wider">C-Level IT Community</h6>
                    </div>
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                        {!! $data['read']->fieldLang()['intro'] !!}</h3>
                </div>
                <div class="grid-item col-span-full | lg:col-span-5">
                    <article class="post-entry">
                        {!! $data['read']->fieldLang()['content'] !!}
                    </article>
                </div>
            </div>
            <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
                <div class="grid-item col-span-full | lg:col-span-3">
                    <div class="flex flex-col text-center | lg:text-start">
                        <h6 class="text-[13px] font-mono font-bold tracking-wider text-primary-500">Companies</h6>
                        <hr class="my-6">
                        <div class="flex flex-col gap-4 | lg:pr-8">
                            <h3
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                                {{ $data['custom_fields']['Companies'] }}</h3>
                            {{-- <article class="text-xs leading-5">
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis, doloribus!</p>
                            </article> --}}
                        </div>
                    </div>
                </div>
                <div class="grid-item col-span-full | lg:col-span-3">
                    <div class="flex flex-col text-center | lg:text-start">
                        <h6 class="text-[13px] font-mono font-bold tracking-wider text-primary-500">C-level/Person</h6>
                        <hr class="my-6">
                        <div class="flex flex-col gap-4 | lg:pr-8">
                            <h3
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                                {{ $data['custom_fields']['C-level/Person'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="grid-item col-span-full | lg:col-span-3">
                    <div class="flex flex-col text-center | lg:text-start">
                        <h6 class="text-[13px] font-mono font-bold tracking-wider text-primary-500">Events</h6>
                        <hr class="my-6">
                        <div class="flex flex-col gap-4 | lg:pr-8">
                            <h3
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                                {{ $data['custom_fields']['Events'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="grid-item col-span-full | lg:col-span-3">
                    <div class="flex flex-col text-center | lg:text-start">
                        <h6 class="text-[13px] font-mono font-bold tracking-wider text-primary-500">Expertise</h6>
                        <hr class="my-6">
                        <div class="flex flex-col gap-4 | lg:pr-8">
                            <h3
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                                {{ $data['custom_fields']['Expertise'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
                <div class="grid-item col-span-full | lg:col-span-6">
                    <figure class="relative aspect-square rounded-md overflow-clip | lg:size-full">
                        <img src="{{ $data['read']['cover_src'] }}" alt="" class="size-full object-cover">
                    </figure>
                </div>
                <div class="grid-item col-span-full | lg:col-span-6">
                    <div class="flex flex-col | lg:justify-between lg:h-full">
                        <div
                            class="p-6 bg-primary-100 rounded-md mb-8 | lg:p-8 lg:mb-16 | 2xl:mb-20 | dark:bg-primary-950">
                            <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                                <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                                <h6 class="text-[13px] font-mono font-bold tracking-wider">Vision</h6>
                            </div>
                            <h5 class="text-2xl font-title font-bold tracking-tight uppercase leading-none">
                                {!! $data['childs'][0]->fieldLang()['content'] !!}</h5>
                        </div>
                        <div class="flex flex-col">
                            <div class="mb-8 | lg:mb-16">
                                <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                                    <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                                    <h6 class="text-[13px] font-mono font-bold tracking-wider">Mission</h6>
                                </div>
                                <h3
                                    class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                                    {{ $data['childs'][1]->fieldLang()['title'] }}</h3>
                            </div>
                            <article class="post-entry">
                                <ul>
                                    {!! $data['childs'][1]->fieldLang()['content'] !!}
                                </ul>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="relative mt-8 | lg:mx-1.5">
        <div
            class="relative py-16 bg-gradient-to-b from-primary-50 to-transparent rounded-md | lg:py-24 | dark:from-primary-950">
            <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                <div class="grid gap-8 mb-16 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                    <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                        <h3
                            class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                            {{ $data['childs'][2]->fieldLang()['title'] }}</h3>
                    </div>
                </div>
                <div class="grid gap-16 [counter-reset:numeric] | lg:grid-cols-12 lg:[&>*:nth-child(3)]:col-start-5">
                    @foreach ($data['childs'][2]['childs'] as $item)
                        <div class="grid-item col-span-full [counter-increment:numeric] | lg:col-span-4">
                            <div class="flex flex-col text-center | lg:text-start">
                                <h6
                                    class="text-[13px] font-mono font-bold tracking-wider text-primary-500 before:content-[counter(numeric,decimal-leading-zero)]">
                                </h6>
                                <hr class="my-6">
                                <div class="flex flex-col gap-6 | lg:pr-16">
                                    <h5
                                        class="text-2xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                                        {{ $item->fieldLang()['title'] }}</h5>
                                    <article>
                                        {!! $item->fieldLang()['content'] !!}
                                    </article>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 overflow-x-clip | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="splide group/slide" data-slide-about data-cursor-grab data-gallery>
                <div class="splide__track overflow-visible">
                    <div class="splide__list">
                        @foreach ($data['videos'] as $item)
                            <div class="splide__slide max-w-72 | lg:max-w-screen-lg">
                                <article class="relative flex flex-col group">
                                    <figure
                                        class="relative aspect-[3/4] rounded-md overflow-clip shrink-0 | lg:aspect-video">
                                        @if ($item['is_youtube'] == 1)
                                            <img src="https://img.youtube.com/vi/{{ $item['youtube_id'] }}/mqdefault.jpg"
                                                alt="" class="size-full object-cover" data-parallax
                                                data-u-speed="2" data-u-scale="1.2">
                                        @else
                                            <img src="{{ 'storage/' . $item['files']['thumbnail'] }}" alt=""
                                                class="size-full object-cover" data-parallax data-u-speed="2"
                                                data-u-scale="1.2">
                                        @endif

                                        <div class="absolute inset-0 grid place-items-center">
                                            <div class="inline-flex">
                                                @if ($item['is_youtube'] == 1)
                                                    <button type="button"
                                                        class="btn btn-lg btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                                        data-btn-square data-gallery-item
                                                        data-src="https://www.youtube.com/embed/{{ $item['youtube_id'] }}?rel=0;showinfo=0"
                                                        data-poster="https://img.youtube.com/vi/{{ $item['youtube_id'] }}/mqdefault.jpg"
                                                        data-sub-html="
                                                    <div class='max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0'>
                                                        <div class='grid | lg:grid-cols-12'>
                                                            <div class='grid-item col-span-full | lg:col-span-6 lg:col-start-4'>
                                                                <article class='post-entry'>
                                                                    <h5>{{ $item->fieldLang()['title'] }}</h5>
                                                                    <p>{{ $item->fieldLang()['description'] }}</p>
                                                                </article>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    ">
                                                        <svg class="icon icon-fill icon-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                                            viewBox="0 0 24 24" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M4.62355 3.35132C4.85479 3.21713 5.13998 3.21617 5.3721 3.34882L19.3721 11.3488C19.6058 11.4824 19.75 11.7309 19.75 12C19.75 12.2691 19.6058 12.5177 19.3721 12.6512L5.3721 20.6512C5.13998 20.7838 4.85479 20.7829 4.62355 20.6487C4.39232 20.5145 4.25 20.2674 4.25 20V4C4.25 3.73265 4.39232 3.48551 4.62355 3.35132Z"
                                                                fill="#141B34" />
                                                        </svg>
                                                    </button>
                                                @else
                                                    <button type="button"
                                                        class="btn btn-lg btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                                        data-btn-square data-gallery-item data-src="{{ $item->file_src }}"
                                                        data-poster="{{ 'storage/' . $item['files']['thumbnail'] }}"
                                                        data-sub-html="
                                                <div class='max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0'>
                                                    <div class='grid | lg:grid-cols-12'>
                                                        <div class='grid-item col-span-full | lg:col-span-6 lg:col-start-4'>
                                                            <article class='post-entry'>
                                                                <h5>{{ $item->fieldLang()['title'] }}</h5>
                                                                <p>Lorem.</p>
                                                            </article>
                                                        </div>
                                                    </div>
                                                </div>
                                                ">
                                                        <svg class="icon icon-fill icon-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                                            viewBox="0 0 24 24" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M4.62355 3.35132C4.85479 3.21713 5.13998 3.21617 5.3721 3.34882L19.3721 11.3488C19.6058 11.4824 19.75 11.7309 19.75 12C19.75 12.2691 19.6058 12.5177 19.3721 12.6512L5.3721 20.6512C5.13998 20.7838 4.85479 20.7829 4.62355 20.6487C4.39232 20.5145 4.25 20.2674 4.25 20V4C4.25 3.73265 4.39232 3.48551 4.62355 3.35132Z"
                                                                fill="#141B34" />
                                                        </svg>
                                                @endif
                                            </div>
                                        </div>
                                    </figure>
                                    <div class="grid | lg:grid-cols-12">
                                        <div class="grid-item col-span-full | lg:col-span-4">
                                            <div class="flex flex-col px-4 pt-4 gap-2">
                                                <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                                                    {{ $item->fieldLang()['title'] }}</h5>
                                                {{-- <ul class="flex items-center justify-between gap-6 | lg:justify-normal">
                                                <li class="inline-flex items-center">
                                                    <h6 class="text-[11px] text-dark-500 truncate">Bandung, Jawa Barat</h6>
                                                </li>
                                                <li class="inline-flex items-center">
                                                    <h6 class="text-[11px] text-dark-500 truncate">Jan 16, 2024</h6>
                                                </li>
                                            </ul> --}}
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="py-16 overflow-x-clip | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                <div class="grid-item col-span-full text-center | lg:col-span-8 lg:text-start">
                    <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                        <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                        <h6 class="text-[13px] font-mono font-bold tracking-wider">
                            {{  $data['childs'][3]->fieldLang()['title'] }}</h6>
                    </div>
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                        {!! $data['childs'][3]->fieldLang()['intro'] !!}</h3>
                </div>
                <div class="grid-item col-span-full text-center | lg:col-span-4 lg:text-start lg:self-end">
                    <article>
                        {!! $data['childs'][3]->fieldLang()['content'] !!}
                    </article>
                </div>
            </div>
            <div class="splide group/slide" data-slide-teams>
                <div class="splide__track overflow-visible">
                    <div class="splide__list [&>*:nth-child(odd)]:pt-8">
                        @foreach ($data['childs'][3]['medias'] as $team)
                            <div class="splide__slide">
                                <figure class="relative aspect-[3/4] rounded overflow-clip group">
                                    <img src="{{ $team->file_src }}" alt=""
                                        class="size-full object-cover group-hover/slide:grayscale transition-all duration-700 ease-custom group-hover:!grayscale-0">
                                </figure>
                                <div class="p-4 flex flex-col gap-1">
                                    <h5 class="text-sm font-bold tracking-tight text-balance">
                                        {{ $team->fieldLang()['title'] }}</h5>
                                    <h6 class="text-[11px] text-dark-400 truncate | dark:text-dark-500">
                                        {!! $team->fieldLang()['description'] !!}</h6>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-16 | lg:pb-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="relative isolate p-8 rounded-3xl bg-primary-50 | lg:p-16 | dark:bg-primary-950">
                <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16 lg:items-center">
                    <div class="grid-item col-span-full text-center | lg:col-span-5 lg:text-start">
                        <h5 class="text-2xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                            @lang('language_text.label.banner_about_us')</h5>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-3 lg:col-start-10">
                        <a href="{{ route('register') }}" class="w-full btn btn-lg btn-primary" data-hover-effect>
                            @lang('language_text.label.become_a_member')
                            <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34" stroke-width="1.5" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                    <div
                        class="w-full flex justify-between before:w-1 before:aspect-square before:shrink-0 before:bg-dark-900 after:w-1 after:aspect-square after:shrink-0 after:bg-dark-900 | dark:before:bg-white dark:after:bg-white">
                    </div>
                    <div
                        class="w-full flex justify-between before:w-1 before:aspect-square before:shrink-0 before:bg-dark-900 after:w-1 after:aspect-square after:shrink-0 after:bg-dark-900 dark:before:bg-white dark:after:bg-white">
                    </div>
                </div>
                <div class="absolute inset-0 overflow-clip -z-[1]">
                    <div
                        class="absolute top-0 right-0 w-[calc(12rem+16vw)] aspect-square ring-1 ring-primary-500/30 rounded-full translate-x-1/4 translate-y-1/4 | dark:ring-white/10">
                    </div>
                    <div
                        class="absolute bottom-0 right-0 w-[calc(16rem+24vw)] aspect-square ring-1 ring-primary-500/30 rounded-full translate-x-4 -translate-y-4 | dark:ring-white/10">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    {{-- scripts tambahan per halaman --}}
@endsection

@section('jsbody')
    {{-- js tambahan per halaman --}}
@endsection
