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
        <!-- <div class="relative isolate -z-[1] | lg:mx-1.5" data-scheme="dark">
                <figure class="relative isolate aspect-square rounded-md overflow-clip | lg:aspect-[21/8]">
                    <img src="./assets/images/thumbnails/img08.webp" alt="" class="size-full object-cover" data-parallax data-u-scale="1.2">
                </figure>
            </div> -->
    </section>

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="accordion flex flex-col divide-y divide-black/30 | dark:divide-white/30" data-parent>
                @foreach ($data['childs'] as $key => $item)
                    <div class="accordion-item grid py-6 first:pt-0 last:pb-0 | lg:py-8">
                        <a href="javascript:;" class="grid gap-4 | lg:grid-cols-12 lg:gap-8 lg:items-baseline"
                            data-target="faq-{{ $key }}">
                            <div class="grid-item col-span-full | lg:col-span-3">
                                <h6
                                    class="text-[13px] font-mono font-bold tracking-wider text-dark-400 | dark:text-dark-500">
                                    Asked</h6>
                            </div>
                            <div class="grid-item col-span-full | lg:col-span-6">
                                <h5 class="text-xl font-bold tracking-tight">{{ $item->fieldLang()['title'] }}</h5>
                            </div>
                            <div class="grid-item col-span-full text-end hidden | lg:col-span-3 lg:block">
                                <svg class="icon icon-stroke text-xl [.is-active_&]:hidden text-dark-900 | dark:text-white"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4V20M20 12H4" stroke="#141B34" stroke-width="1.5"
                                        stroke-linejoin="round" />
                                </svg>
                                <svg class="icon icon-stroke text-xl hidden [.is-active_&]:inline-flex text-dark-900 | dark:text-white"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 12L4 12" stroke="#141B34" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </a>
                        <div id="faq-{{ $key }}" class="accordion-content relative overflow-clip"
                            aria-hidden="true">
                            <div class="grid gap-4 | lg:grid-cols-12 lg:gap-8 lg:items-baseline py-6 | lg:py-8">
                                <div class="grid-item col-span-full | lg:col-span-3">
                                    <h6 class="text-[13px] font-mono font-bold tracking-wider text-primary-500">Answered
                                    </h6>
                                </div>
                                <div class="grid-item col-span-full | lg:col-span-6">
                                    <article class="post-entry">
                                        {!! $item->fieldLang()['content'] !!}
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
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
