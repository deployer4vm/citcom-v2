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
                                    {{ $data['read']->fieldLang()['name'] }}</h6>
                            </div>
                        </div>
                        <div class="grid-item col-span-full text-center | lg:col-span-8">
                            <h1
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none [--fix-size:theme('fontSize.4xl')] | max-2xl:[--font-size:72]">
                                {!! $data['read']->fieldLang()['description'] !!}</h1>
                        </div>
                    </div>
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

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div id="filter-search"
                class="grid gap-4 mb-8 py-6 border-y border-black/30 | lg:grid-cols-12 lg:items-center lg:mb-16 | 2xl:mb-20 | dark:border-white/30">
                <div class="grid-item col-span-full hidden | lg:col-span-2 lg:block">
                    <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit]">Filter</h6>
                </div>
                <div class="grid-item col-span-full | lg:col-span-8 lg:col-start-3">
                    <div class="relative [.is-search_&]:hidden" data-filters>
                        <div class="absolute inset-y-0 top-0 left-1.5 z-[2] flex flex-col justify-center">
                            <button type="button" class="btn btn-icon btn-xs btn-dark btn-scroll-backward | dark:btn-white"
                                data-hover-effect>
                                <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 6L9 12L15 18" stroke="#141B34" stroke-width="1.5" stroke-miterlimit="16" />
                                </svg>
                            </button>
                        </div>
                        <div class="absolute inset-y-0 top-0 right-1 z-[2] flex flex-col justify-center">
                            <button type="button" class="btn btn-icon btn-xs btn-dark btn-scroll-forward | dark:btn-white"
                                data-hover-effect>
                                <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.00005 6L15 12L9 18" stroke="#141B34" stroke-width="1.5"
                                        stroke-miterlimit="16" />
                                </svg>
                            </button>
                        </div>
                        <div class="flex overflow-y-clip overflow-x-auto rounded hidden-scrollbar" data-filter-content>
                            <ul class="w-min flex flex-nowrap whitespace-nowrap gap-1.5 mx-auto | lg:gap-6">
                                <li class="inline-flex shrink-0">
                                    <a href="{{ route('content.section.read.' . $data['read']['slug']) }}"
                                        class="btn btn-sm [&.is-active]:btn-primary | lg:!px-0 lg:bg-transparent lg:[&.is-active]:text-primary-500 | lg:dark:text-white {{ request('category_id') == null ? 'is-active' : '' }}"
                                        data-hover-effect data-filter-item>
                                        All
                                    </a>
                                </li>
                                @foreach ($data['categories'] as $category)
                                    <li class="inline-flex shrink-0">
                                        <a href="{{ route('content.section.read.' . $data['read']['slug']) }}?category_id={{ $category->id }}"
                                            class="btn btn-sm [&.is-active]:btn-primary {{ request('category_id') == $category->id ? 'is-active' : '' }} | lg:!px-0 lg:bg-transparent lg:[&.is-active]:text-primary-500 | lg:dark:text-white"
                                            data-hover-effect data-filter-item>
                                            {{ $category->fieldLang()['name'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="relative hidden [.is-search_&]:block">
                        <form class="flex" action="{{ route('content.section.read.' . $data['read']['slug']) }}"
                            method="GET">
                            <input type="search" name="q" id=""
                                class="c-input border-none px-0 py-0.5 text-2xl font-bold tracking-tight text-center placeholder:opacity-100"
                                placeholder="Type and hit enter">
                        </form>
                    </div>
                </div>
                <div class="grid-item col-span-full text-center | lg:col-span-2 lg:text-end">
                    <button id="btn-filter-search"
                        class="inline-flex text-dark-600 transition-colors duration-700 ease-custom hover:text-primary-500 | dark:text-white">
                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit] [.is-search_&]:hidden"
                            data-hover-effect>Search</h6>
                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit] hidden [.is-search_&]:block"
                            data-hover-effect>Close</h6>
                    </button>
                </div>
            </div>
            <div class="grid gap-4 | lg:grid-cols-12">
                @foreach ($data['posts'] as $post)
                    <div class="grid-item col-span-full | lg:col-span-3">
                        @if (Request::segment(1) == 'articles')
                            <article class="flex flex-col group">
                                <figure class="relative aspect-[4/3] rounded overflow-clip shrink-0">
                                    <a
                                        href="{{ route('content.post.read.' . $data['read']['slug'], ['slugPost' => $post['slug']]) }}">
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
                                            <div class="badge badge-dark bg-dark-900/30">
                                                <span>{{ $post->category()[0]->fieldLang()['name'] }}</span>
                                            </div>
                                        </div>
                                    </a>
                                </figure>
                                <div class="relative p-4">
                                    <a href="{{ route('content.post.read.' . $data['read']['slug'], ['slugPost' => $post['slug']]) }}"
                                        class="flex flex-col gap-2">
                                        <ul class="flex items-center justify-between">
                                            <li class="inline-flex items-center">
                                                <h6 class="text-[11px] text-dark-500 truncate">
                                                    {{ $post->publish_time->format('d M Y') }}</h6>
                                            </li>
                                            <li class="inline-flex items-center">
                                                <h6 class="text-[11px] text-dark-500 truncate">
                                                    {{ $post['posted_by_alias'] }}
                                                </h6>
                                            </li>
                                        </ul>
                                        <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                                            {{ $post->fieldLang()['title'] }}</h5>
                                    </a>
                                </div>
                            </article>
                        @else
                            <div class="grid-item col-span-full | lg:col-span-3">
                                <article class="relative flex flex-col group">
                                    <figure class="relative aspect-[3/3.5] rounded overflow-clip shrink-0">
                                        <a
                                            href="{{ route('content.post.read.' . $data['read']['slug'], ['slugPost' => $post['slug']]) }}">
                                            <img src="{{ $post->cover_src }}" alt=""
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
                                        <a href="{{ route('content.post.read.' . $data['read']['slug'], ['slugPost' => $post['slug']]) }}"
                                            class="flex flex-col gap-2">
                                            <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                                                {{ $post->fieldLang()['title'] }}</h5>
                                            <h6 class="text-[11px] text-dark-500 truncate">
                                                {{ isset($post->addon_fields) ? $post->addon_fields['Location'] : '' }}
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
                        @endif
                    </div>
                @endforeach
            </div>

            {{ $data['posts']->links('components.web.pagination') }}
        </div>
    </section>
@endsection

@section('scripts')
    {{-- scripts tambahan per halaman --}}
@endsection

@section('jsbody')
    {{-- js tambahan per halaman --}}
@endsection
