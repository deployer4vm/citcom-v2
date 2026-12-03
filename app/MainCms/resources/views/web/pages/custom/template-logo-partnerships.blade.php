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
    </section>

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-4 | lg:grid-cols-10">
                @foreach ($data['medias'] as $item)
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
                                <h5 class="text-sm font-bold tracking-tight line-clamp-2">{{ $item->fieldLang()['title'] }}
                                </h5>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            {{ $data['medias']->links('components.web.pagination') }}
        </div>
    </section>
@endsection

@section('scripts')
    {{-- scripts tambahan per halaman --}}
@endsection

@section('jsbody')
    {{-- js tambahan per halaman --}}
@endsection
