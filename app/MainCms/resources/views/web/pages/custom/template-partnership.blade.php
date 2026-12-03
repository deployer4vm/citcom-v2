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
                                {!! $data['read']->fieldLang()['intro'] !!}</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative isolate my-8 overflow-x-clip | lg:px-1.5" data-scheme="dark">
            <figure class="relative isolate aspect-square rounded-md overflow-clip | lg:aspect-[21/8]" data-blur-img>
                <img src="{{ $data['read']['cover_src'] }}" alt="" class="size-full object-cover" data-parallax
                    data-u-scale="1.2">
            </figure>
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

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16 lg:grid-rows-2 lg:items-start">
                <div class="grid-item col-span-full | lg:col-span-5 lg:row-span-2">
                    <div class="relative pr-[20%] pb-[20%]">
                        <figure class="relative aspect-square rounded-md overflow-clip">
                            <img src="{{ $data['read']['childs'][0]['cover_src'] }}" alt=""
                                class="size-full object-cover">
                        </figure>
                        <div class="absolute w-1/2 right-0 bottom-0">
                            <figure class="relative aspect-square rounded-md overflow-clip">
                                <img src="{{ $data['read']['childs'][0]['banner_src'] }}" alt=""
                                    class="size-full object-cover">
                            </figure>
                        </div>
                    </div>
                </div>
                <div class="grid-item col-span-full text-center | lg:col-span-5 lg:col-start-6 lg:text-start">
                    <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                        <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                        <h6 class="text-[13px] font-mono font-bold tracking-wider">
                            {{ $data['read']['childs'][0]->fieldLang()['title'] }}</h6>
                    </div>
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                        {!! $data['read']['childs'][0]->fieldLang()['intro'] !!}</h3>
                </div>
                <div class="grid-item col-span-full text-center | lg:col-span-5 lg:col-start-7 lg:text-start">
                    <article class="post-entry">
                        {!! $data['read']['childs'][0]->fieldLang()['content'] !!}
                    </article>
                    <div class="mt-8 | lg:mt-16">
                        <a href="{{ route('inquiry.read.' . $widget_globals['contact']['module']['inquiry']['slug']) }}"
                            class="inline-flex items-center group">
                            <div class="btn pl-0" data-hover-effect>Contact Us</div>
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
        </div>
    </section>

    <section class="relative mt-8 | lg:mx-1.5">
        <div
            class="relative py-16 bg-gradient-to-b from-primary-50 to-transparent rounded-md | lg:py-24 | dark:from-primary-950">
            <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                <div class="grid gap-8 mb-16 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                    <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                        <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                            <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                            <h6 class="text-[13px] font-mono font-bold tracking-wider">
                                {{ $data['read']['childs'][1]->fieldLang()['title'] }}</h6>
                        </div>
                        <h3
                            class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                            {!! $data['read']['childs'][1]->fieldLang()['intro'] !!}</h3>
                    </div>
                </div>
                <div class="grid gap-16 [counter-reset:numeric] | lg:grid-cols-12">
                    @foreach ($data['read']['childs'][1]['childs'] as $child)
                        <div class="grid-item col-span-full [counter-increment:numeric] | lg:col-span-4">
                            <div class="flex flex-col text-center | lg:text-start">
                                <h6
                                    class="text-[13px] font-mono font-bold tracking-wider text-primary-500 before:content-[counter(numeric,decimal-leading-zero)]">
                                </h6>
                                <hr class="my-6">
                                <div class="flex flex-col gap-6 | lg:pr-16">
                                    <h5
                                        class="text-2xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                                        {{ $child->fieldLang()['title'] }}</h5>
                                    <article>
                                        {!! $child->fieldLang()['content'] !!}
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
            <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                <div class="grid-item col-span-full text-center | lg:col-span-8 lg:text-start">
                    <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                        <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                        <h6 class="text-[13px] font-mono font-bold tracking-wider">
                            {{ $data['read']['childs'][2]->fieldLang()['title'] }}</h6>
                    </div>
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                        {!! $data['read']['childs'][1]->fieldLang()['intro'] !!}</h3>
                </div>
                <div class="grid-item col-span-full text-center | lg:col-span-4 lg:text-start lg:self-end">
                    <article>
                        {!! $data['read']['childs'][1]->fieldLang()['content'] !!}
                    </article>
                </div>
            </div>
            <div class="splide group/slide" data-slide-teams>
                <div class="splide__track overflow-visible">
                    <div class="splide__list [&>*:nth-child(odd)]:pt-8">
                        @foreach ($data['childs'][2]['medias'] as $team)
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

    <section class="relative mt-8 overflow-clip | lg:mx-1.5">
        <div
            class="py-16 bg-gradient-to-b from-primary-50 to-transparent rounded-md overflow-x-clip | lg:pt-24 lg:pb-20 | dark:from-primary-900/50">
            <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                    <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                        <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                            <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                            <h6 class="text-[13px] font-mono font-bold tracking-wider">
                                {{ $data['widget']['partnerships']->fieldLang()['title'] }}</h6>
                        </div>
                        <h3
                            class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                            {!! $data['widget']['partnerships']->fieldLang()['description'] !!}</h3>
                    </div>
                </div>
                <div
                    class="grid gap-4 | lg:grid-cols-10 lg:[&>*:first-child]:translate-y-1/2 lg:[&>*:last-child]:-translate-y-1/2 lg:[&>*:nth-child(5)]:col-start-3">
                    @foreach ($data['childs'][3]['medias'] as $item)
                        <div class="grid-item col-span-full | lg:col-span-2">
                            <div class="flex flex-col">
                                <figure
                                    class="relative isolate flex flex-col justify-end aspect-[4/3] rounded ring-1 ring-black/30 shrink-0 | dark:ring-white/30">
                                    <a href="{{ $item['url'] != '' ? $item['url'] : 'javascript:void(0)' }}"
                                        @if ($item['url'] != '') target="_blank" @endif>
                                        <div class="absolute inset-0 grid place-items-center -z-[1]">
                                            <img src="{{ $item['file_src'] }}" alt=""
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
                    <a href="{{ route('page.read.child.logo-partnerships') }}" class="inline-flex items-center group">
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

    <section class="pb-16 | lg:pb-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="relative isolate p-8 rounded-3xl bg-primary-50 | lg:p-16 | dark:bg-primary-950">
                <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16 lg:items-center">
                    <div class="grid-item col-span-full text-center | lg:col-span-5 lg:text-start">
                        <h5 class="text-2xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                            @lang('language_text.label.banner_partnership')</h5>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-3 lg:col-start-10">
                        <a href="https://wa.me/{{ config('cmsConfig.website.default.phone_whatsapp') }}" target="_blank"
                            class="w-full btn btn-lg btn-primary" data-hover-effect>
                            @lang('language_text.label.join_a_partner')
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

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                <div class="grid-item col-span-full text-center | lg:col-span-8 lg:text-start">
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                        Explore Our Blog for the Latest News.</h3>
                </div>
                <div class="grid-item col-span-full text-center | lg:col-span-4 lg:self-end lg:text-end">
                    <a href="{{ route('content.section.read.' . $data['widgets']['article_page']['module']['section']['slug']) }}"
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
                @foreach ($data['widgets']['article_page']['module']['posts'] as $post)
                    <div class="grid-item col-span-full | lg:col-span-3">
                        <article class="flex flex-col group">
                            <figure class="relative aspect-[4/3] rounded overflow-clip shrink-0">
                                <a
                                    href="{{ route('content.post.read.' . $data['widgets']['article_page']['module']['section']['slug'], ['slugPost' => $post['slug']]) }}">
                                    <img src="{{ $post['cover_src'] }}" alt=""
                                        class="size-full object-cover scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                                    <div class="absolute inset-0 flex flex-col items-start justify-between p-4">
                                        <div class="inline-flex ml-auto">
                                            <div class="btn btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                                data-btn-square>
                                                <svg class="icon icon-stroke icon-up-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                                    viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M11.0053 6L18 6.00024L18 12.962M6 18L17.7111 6.28912"
                                                        stroke="#141B34" stroke-width="1.5" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="badge badge-dark bg-black/30">
                                            <span>{{ $post->category()[0]->fieldLang()['name'] }}</span>
                                        </div>
                                    </div>
                                </a>
                            </figure>
                            <div class="relative p-4">
                                <a href="{{ route('content.post.read.' . $data['widgets']['article_page']['module']['section']['slug'], ['slugPost' => $post['slug']]) }}"
                                    class="flex flex-col gap-2">
                                    <ul class="flex items-center justify-between">
                                        <li class="inline-flex items-center">
                                            <h6 class="text-[11px] text-dark-500 truncate">
                                                {{ $post->publish_time->format('d M Y') }}</h6>
                                        </li>
                                        <li class="inline-flex items-center">
                                            <h6 class="text-[11px] text-dark-500 truncate">
                                                {{ $post['posted_by_alias'] }}</h6>
                                        </li>
                                    </ul>
                                    <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                                        {{ $post->fieldLang()['title'] }}
                                    </h5>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-16 flex justify-center">
                <div class="flex items-center flex-col gap-4">
                    <!-- <h5 class="text-2xl font-title font-bold tracking-tight uppercase leading-none text-balance">As Seen on</h5> -->
                    <h6 class="text-[13px] font-mono font-bold tracking-wider">As Seen On:</h6>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($data['childs'][4]['medias'] as $item)
                            <a href="{{ $item['url'] }}" target="_blank"
                                class="relative aspect-video w-40 grayscale opacity-60 transition-opacity duration-700 ease-custom hover:opacity-100">
                                <img src="{{ $item->file_src }}" alt=""
                                    class="size-full object-contain dark:hidden">
                                <img src="{{ '/storage/' . $item['files']['thumbnail'] }}" alt=""
                                    class="size-full object-contain hidden dark:block">
                            </a>
                        @endforeach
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
