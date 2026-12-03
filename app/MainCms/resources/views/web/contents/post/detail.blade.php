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
    @if (Request::segment(1) == 'articles')
        <section id="page-header" class="relative">
            <div class="relative pt-[var(--space-header)]">
                <div class="relative pt-16 | lg:pt-20">
                    <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                        <div class="grid gap-8 grid-cols-12">
                            <div class="grid-item col-span-12 | lg:col-span-8">
                                <a href="{{ route('content.section.read.' . $data['section']['slug']) }}"
                                    class="btn btn-dark btn-transparent p-0 mb-6 | lg:mb-8 | dark:btn-white"
                                    data-hover-effect>
                                    <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M20 12L4.44345 12M8.99996 17L4 12L9 7" stroke="#141B34"
                                            stroke-width="1.5" />
                                    </svg>
                                    Back to {{ $data['section']->fieldLang()['name'] }}
                                </a>
                                <h3
                                    class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                                    {{ $data['read']->fieldLang()['title'] }}</h3>
                            </div>
                            <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                <div class="flex flex-col gap-2 | lg:mt-6">
                                    <h6 class="text-[11px] text-dark-400 truncate">Category</h6>
                                    <h5 class="text-sm font-bold tracking-tight text-balance text-primary-500">
                                        {{ $data['read']->category()[0]->fieldLang()['name'] }}</h5>
                                </div>
                            </div>
                            <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                <div class="flex flex-col gap-2 | lg:mt-6">
                                    <h6 class="text-[11px] text-dark-400 truncate">Published</h6>
                                    <h5 class="text-sm font-bold tracking-tight text-balance">
                                        {{ $data['read']['publish_time']->format('d M Y') }}</h5>
                                </div>
                            </div>
                            <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                <div class="flex flex-col gap-2 | lg:mt-6">
                                    <h6 class="text-[11px] text-dark-400 truncate">Posted By</h6>
                                    <h5 class="text-sm font-bold tracking-tight text-balance">
                                        {{ $data['read']['posted_by_alias'] }}</h5>
                                </div>
                            </div>
                            <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                <div class="flex flex-col gap-2 | lg:mt-6">
                                    <h6 class="text-[11px] text-dark-400 truncate">Hits</h6>
                                    <h5 class="text-sm font-bold tracking-tight text-balance">
                                        {{ $data['read']['hits'] }}</h5>
                                </div>
                            </div>
                            {{-- <div
                                class="grid-item col-span-6 text-end hidden | lg:col-span-3 lg:row-start-2 lg:self-end lg:block">
                                <h6 class="font-mono font-bold uppercase tracking-wider">Scroll to content</h6>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative isolate my-8 overflow-x-clip | lg:px-1.5" data-scheme="dark">
                <figure class="relative isolate aspect-square rounded-md overflow-clip | lg:aspect-[21/8]" data-blur-img>
                    <img src="{{ $data['read']['cover_src'] }}" alt="" class="size-full object-cover" data-parallax
                        data-u-scale="1.25">
                </figure>
            </div>
        </section>
    @else
        <section id="page-header" class="relative isolate pb-8" data-scheme="dark">
            <div class="relative isolate min-h-dvh flex flex-col | lg:p-1.5">
                <div class="relative isolate grow flex flex-col overflow-clip rounded-md | max-lg:rounded-t-none">
                    <div class="absolute inset-0 -z-[1] overflow-clip">
                        <figure class="size-full">
                            <img src="{{ $data['read']['cover_src'] }}" alt="" class="size-full object-cover"
                                data-parallax data-u-scale="1.25">
                        </figure>
                    </div>
                    <div
                        class="grow flex flex-col justify-end bg-gradient-to-b from-transparent via-black/50 to-dark-900 to-90% pt-[var(--space-header)] | lg:to-100%">
                        <div class="w-full max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                            <div class="py-8 | 2xl:py-12">
                                <div class="grid gap-8 grid-cols-12">
                                    <div class="grid-item col-span-full | lg:col-span-8">
                                        <a href="{{ route('content.section.read.' . $data['section']['slug']) }}"
                                            class="btn btn-white btn-transparent p-0 mb-6 | lg:mb-8" data-hover-effect>
                                            <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M20 12L4.44345 12M8.99996 17L4 12L9 7" stroke="#141B34"
                                                    stroke-width="1.5" />
                                            </svg>
                                            Back to {{ $data['section']->fieldLang()['name'] }}
                                        </a>
                                        <h3
                                            class="font-title font-semibold tracking-tight uppercase text-balance leading-none text-white | max-2xl:[--font-size:52]">
                                            {{ $data['read']->fieldLang()['title'] }}</h3>
                                    </div>
                                    <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                        <div class="flex flex-col gap-2 | lg:mt-6">
                                            <h6 class="text-[11px] text-dark-400 truncate">Category</h6>
                                            <h5 class="text-sm font-bold tracking-tight text-balance text-primary-500">
                                                {{ $data['read']->category()[0]->fieldLang()['name'] }}</h5>
                                        </div>
                                    </div>
                                    <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                        <div class="flex flex-col gap-2 | lg:mt-6">
                                            <h6 class="text-[11px] text-dark-400 truncate">Published</h6>
                                            <h5 class="text-sm font-bold tracking-tight text-balance text-white">
                                                {{ $data['read']['publish_time']->format('d M Y') }}</h5>
                                        </div>
                                    </div>
                                    <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                        <div class="flex flex-col gap-2 | lg:mt-6">
                                            <h6 class="text-[11px] text-dark-400 truncate">Location</h6>
                                            <h5 class="text-sm font-bold tracking-tight text-balance text-white">
                                                {{ isset($data['read']['addon_fields']) ? $data['read']['addon_fields']['Location'] : '' }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="grid-item col-span-6 | lg:col-span-3 lg:row-start-2">
                                        <div class="flex flex-col gap-2 | lg:mt-6">
                                            <h6 class="text-[11px] text-dark-400 truncate">Hits</h6>
                                            <h5 class="text-sm font-bold tracking-tight text-balance text-white">
                                                {{ $data['read']['hits'] }}
                                            </h5>
                                        </div>
                                    </div>
                                    {{-- <div
                                        class="grid-item col-span-6 text-end hidden | lg:col-span-3 lg:row-start-2 lg:self-end lg:block">
                                        <h6 class="font-mono font-bold uppercase tracking-wider text-white">Scroll to
                                            content</h6>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 | lg:grid-cols-12 lg:gap-4">
                <div class="grid-item col-span-full | lg:col-span-1">
                    <div
                        class="py-4 border-y border-black/30 pointer-events-none | lg:sticky lg:top-8 lg:pt-[var(--space-header)] lg:-mt-[var(--space-header)] lg:py-0 lg:border-none | dark:border-white/30">
                        <div
                            class="flex flex-row gap-4 items-center pointer-events-auto justify-between lg:w-min lg:gap-8 lg:flex-col lg:justify-start">
                            <h6
                                class="font-mono font-bold uppercase tracking-wider text-dark-400 | lg:[writing-mode:vertical-lr] | dark:text-dark-500">
                                Share</h6>
                            <div class="flex items-center | lg:flex-col">
                                <a href="{{ $data['share_facebook'] }}"
                                    class="btn btn-icon btn-transparent [--icon-hover:theme('colors.primary.500')]"
                                    data-hover-effect>
                                    <svg class="icon icon-fill icon-up" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.9217 6.75158C15.0461 6.7515 14.2675 6.75144 13.6389 6.83598C12.9557 6.92787 12.2658 7.13975 11.7019 7.70378C11.138 8.26782 10.9262 8.95794 10.8344 9.64139C10.7499 10.2702 10.7499 11.0491 10.75 11.9249L10.75 12.7535H10C9.30964 12.7535 8.75 13.3133 8.75 14.0039C8.75 14.6944 9.30964 15.2543 10 15.2543H10.75V21.2517C10.75 21.726 10.75 21.9631 10.6013 22.11C10.4526 22.2569 10.2173 22.2539 9.7467 22.2479C8.55726 22.2329 7.54575 22.1912 6.68802 22.0758C5.31137 21.8907 4.21911 21.5035 3.36091 20.645C2.50272 19.7866 2.11568 18.694 1.93059 17.3169C1.74998 15.973 1.74999 14.2518 1.75 12.0604V11.946C1.74999 9.75465 1.74998 8.03341 1.93059 6.68958C2.11568 5.31249 2.50272 4.21989 3.36091 3.36142C4.21911 2.50295 5.31137 2.1158 6.68802 1.93065C8.03143 1.74998 9.75214 1.74999 11.9428 1.75H12.0572C14.2479 1.74999 15.9686 1.74998 17.312 1.93065C18.6886 2.1158 19.7809 2.50295 20.6391 3.36142C21.4973 4.21989 21.8843 5.31249 22.0694 6.68958C22.25 8.03341 22.25 9.75466 22.25 11.946V12.0604C22.25 14.2518 22.25 15.973 22.0694 17.3169C21.8843 18.694 21.4973 19.7866 20.6391 20.645C19.7809 21.5035 18.6886 21.8907 17.312 22.0758C16.4543 22.1912 15.4427 22.2329 14.2533 22.2479C13.7827 22.2539 13.5474 22.2569 13.3987 22.11C13.25 21.9631 13.25 21.726 13.25 21.2517V15.2543H15C15.6904 15.2543 16.25 14.6944 16.25 14.0039C16.25 13.3133 15.6904 12.7535 15 12.7535H13.25V12.0032C13.25 11.0248 13.2527 10.4167 13.3121 9.97461C13.3657 9.57558 13.4449 9.49675 13.4685 9.47331L13.4697 9.47211L13.4709 9.4709C13.4943 9.44734 13.5731 9.36811 13.972 9.31447C14.414 9.25502 15.0219 9.25237 16 9.25237H17C17.6904 9.25237 18.25 8.69255 18.25 8.00198C18.25 7.3114 17.6904 6.75158 17 6.75158L15.9217 6.75158Z"
                                            fill="#141B34" />
                                    </svg>
                                </a>
                                <a href="{{ $data['share_twitter'] }}"
                                    class="btn btn-icon btn-transparent [--icon-hover:theme('colors.primary.500')]"
                                    data-hover-effect>
                                    <svg class="icon icon-fill icon-up" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M17.3121 1.93059C15.9687 1.74998 14.248 1.74999 12.0573 1.75H11.9429C9.75224 1.74999 8.03156 1.74998 6.68815 1.93059C5.31149 2.11568 4.21923 2.50271 3.36104 3.36091C2.50284 4.21911 2.1158 5.31137 1.93072 6.68802C1.7501 8.03144 1.75011 9.75212 1.75012 11.9428V12.0572C1.75011 14.2479 1.7501 15.9686 1.93072 17.312C2.1158 18.6886 2.50284 19.7809 3.36104 20.6391C4.21923 21.4973 5.31149 21.8843 6.68815 22.0694C8.03156 22.25 9.75223 22.25 11.9429 22.25H11.943H12.0573H12.0573C14.248 22.25 15.9687 22.25 17.3121 22.0694C18.6888 21.8843 19.781 21.4973 20.6392 20.6391C21.4974 19.7809 21.8844 18.6886 22.0695 17.312C22.2501 15.9686 22.2501 14.2479 22.2501 12.0572V12.0572V11.9428V11.9428C22.2501 9.7521 22.2501 8.03144 22.0695 6.68802C21.8844 5.31137 21.4974 4.21911 20.6392 3.36091C19.781 2.50271 18.6888 2.11568 17.3121 1.93059ZM7.00012 6.25C6.71848 6.25 6.46057 6.40779 6.33235 6.65856C6.20413 6.90933 6.22721 7.21079 6.39212 7.43912L10.2117 12.7278L6.4698 16.4697C6.1769 16.7626 6.1769 17.2374 6.4698 17.5303C6.76269 17.8232 7.23756 17.8232 7.53046 17.5303L11.1013 13.9595L13.6143 17.4391C13.7553 17.6344 13.9815 17.75 14.2223 17.75H17.0001C17.2818 17.75 17.5397 17.5922 17.6679 17.3414C17.7961 17.0907 17.773 16.7892 17.6081 16.5609L13.7886 11.2722L17.5305 7.53033C17.8233 7.23744 17.8233 6.76256 17.5305 6.46967C17.2376 6.17678 16.7627 6.17678 16.4698 6.46967L12.899 10.0405L10.3859 6.56088C10.2449 6.36565 10.0187 6.25 9.7779 6.25H7.00012Z"
                                            fill="#141B34" />
                                    </svg>
                                </a>
                                <a href="{{ $data['share_whatsapp'] }}"
                                    class="btn btn-icon btn-transparent [--icon-hover:theme('colors.primary.500')]"
                                    data-hover-effect>
                                    <svg class="icon icon-fill icon-up" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M12 1.24997C6.06296 1.24997 1.25002 6.06291 1.25002 12C1.25002 13.4809 1.54989 14.8936 2.09293 16.1794C2.23539 16.5167 2.33142 16.7446 2.39557 16.9198C2.46099 17.0984 2.47018 17.1631 2.47134 17.1797C2.47783 17.2736 2.45407 17.4013 2.29192 18.0073L1.2755 21.8061C1.20627 22.0649 1.28029 22.3409 1.46969 22.5303C1.65909 22.7197 1.93512 22.7937 2.19387 22.7245L5.99264 21.7081C6.59867 21.5459 6.72635 21.5222 6.82026 21.5287C6.83692 21.5298 6.90154 21.539 7.08019 21.6044C7.25534 21.6686 7.48326 21.7646 7.82056 21.9071C9.10634 22.4501 10.5191 22.75 12 22.75C17.9371 22.75 22.75 17.937 22.75 12C22.75 6.06291 17.9371 1.24997 12 1.24997ZM8.9729 6.24999L8.88025 6.24989C8.40058 6.24908 7.95809 6.24833 7.52291 6.44711C7.20676 6.59152 6.93775 6.83687 6.74186 7.08193C6.54597 7.32698 6.3659 7.64342 6.29467 7.98363C6.19703 8.44997 6.27755 8.8048 6.36369 9.18438L6.37558 9.23688C6.8101 11.1612 7.82592 13.048 9.38873 14.6108C10.9515 16.1737 12.8384 17.1895 14.7627 17.624L14.8152 17.6359C15.1948 17.722 15.5496 17.8025 16.0159 17.7049C16.3561 17.6337 16.6726 17.4536 16.9176 17.2577C17.1627 17.0618 17.408 16.7928 17.5525 16.4767C17.7512 16.0415 17.7505 15.599 17.7497 15.1193L17.7496 15.0267C17.7496 14.8063 17.7428 14.4352 17.5998 14.0922C17.4291 13.6824 17.0773 13.3447 16.5258 13.2582L16.5201 13.2573L16.5197 13.2573C15.8364 13.1502 15.317 13.0688 14.9496 13.0154C14.7657 12.9887 14.6131 12.9679 14.4937 12.9544C14.3955 12.9432 14.2605 12.9292 14.1475 12.9358C13.6579 12.9645 13.2686 13.163 12.967 13.3697C12.7751 13.5012 12.5665 13.6774 12.4025 13.8159C12.3381 13.8703 12.2805 13.9189 12.2336 13.9567L12.1562 14.019L12.1562 14.019C11.861 14.2567 11.7133 14.3756 11.5313 14.3719C11.3493 14.3681 11.2157 14.2512 10.9486 14.0174C10.7787 13.8687 10.6121 13.7129 10.4494 13.5502C10.2866 13.3874 10.1309 13.2209 9.98214 13.0509C9.74835 12.7839 9.63146 12.6503 9.62771 12.4683C9.62397 12.2862 9.74282 12.1386 9.98054 11.8434L10.0428 11.766C10.0807 11.719 10.1293 11.6615 10.1837 11.5971L10.1837 11.5971C10.3222 11.4331 10.4983 11.2245 10.6299 11.0326C10.8365 10.731 11.0351 10.3416 11.0638 9.85207C11.0704 9.7391 11.0564 9.60404 11.0452 9.50589C11.0316 9.38648 11.0109 9.23384 10.9842 9.04993C10.9308 8.68245 10.8493 8.16297 10.7422 7.47943L10.7413 7.47374C10.6549 6.9223 10.3172 6.5705 9.90741 6.39974C9.5644 6.25679 9.19327 6.24999 8.9729 6.24999Z"
                                            fill="#141B34" />
                                    </svg>
                                </a>
                                <a href="{{ $data['share_linkedin'] }}"
                                    class="btn btn-icon btn-transparent [--icon-hover:theme('colors.primary.500')]"
                                    data-hover-effect>
                                    <svg class="icon icon-fill icon-up" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M11.9428 1.75H12.0572C14.2479 1.74999 15.9686 1.74998 17.312 1.93059C18.6886 2.11568 19.7809 2.50271 20.6391 3.36091C21.4973 4.21911 21.8843 5.31137 22.0694 6.68802C22.25 8.03144 22.25 9.75214 22.25 11.9428V12.0572C22.25 14.2479 22.25 15.9686 22.0694 17.312C21.8843 18.6886 21.4973 19.7809 20.6391 20.6391C19.7809 21.4973 18.6886 21.8843 17.312 22.0694C15.9686 22.25 14.2479 22.25 12.0572 22.25H11.9428C9.7521 22.25 8.03144 22.25 6.68802 22.0694C5.31137 21.8843 4.21911 21.4973 3.36091 20.6391C2.50272 19.7809 2.11568 18.6886 1.93059 17.312C1.74998 15.9686 1.74999 14.2479 1.75 12.0572V12.0572V11.9428V11.9428C1.74999 9.75211 1.74998 8.03144 1.93059 6.68802C2.11568 5.31137 2.50272 4.21911 3.36091 3.36091C4.21911 2.50271 5.31137 2.11568 6.68802 1.93059C8.03143 1.74998 9.75214 1.74999 11.9428 1.75ZM8.00195 10.5C8.00195 9.94771 7.55424 9.5 7.00195 9.5C6.44967 9.5 6.00195 9.94771 6.00195 10.5L6.00195 17C6.00195 17.5523 6.44967 18 7.00195 18C7.55424 18 8.00195 17.5523 8.00195 17L8.00195 10.5ZM11.002 9C11.4073 9 11.7564 9.2412 11.9134 9.58791C12.5213 9.215 13.2365 9 14.002 9C16.2111 9 18.002 10.7909 18.002 13V17C18.002 17.5523 17.5542 18 17.002 18C16.4497 18 16.002 17.5523 16.002 17V13C16.002 11.8954 15.1065 11 14.002 11C12.8974 11 12.002 11.8954 12.002 13L12.002 17C12.002 17.5523 11.5542 18 11.002 18C10.4497 18 10.002 17.5523 10.002 17L10.002 10C10.002 9.44771 10.4497 9 11.002 9ZM8.25977 7C8.25977 7.69036 7.70012 8.25 7.00977 8.25H7.00078C6.31043 8.25 5.75078 7.69036 5.75078 7C5.75078 6.30964 6.31043 5.75 7.00078 5.75H7.00977C7.70012 5.75 8.25977 6.30964 8.25977 7Z"
                                            fill="#141B34" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid-item col-span-full | lg:col-span-10">
                    <article
                        class="post-entry lg:grid lg:grid-cols-[[breakout-start]_calc(calc(100vw-100%)/4)_[content-start]_1fr_[content-end]_calc(calc(100vw-100%)/4)_[breakout-end]] lg:[&>*]:[grid-column:content] lg:[&>img]:[grid-column:breakout] lg:[&>.figure-img]:[grid-column:breakout] {{ Request::segment(1) == 'events' ? 'lg:[&>iframe]:[grid-column:breakout] lg:[&>hr]:[grid-column:breakout]' : '' }}  lg:[&>hr]:[grid-column:breakout]">
                        {!! $data['read']->fieldLang()['content'] !!}
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="grid gap-8 mb-8 | lg:grid-cols-12 lg:gap-16 lg:mb-20">
                <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                    <h3
                        class="font-title font-semibold tracking-tight uppercase text-balance leading-none | max-2xl:[--font-size:52]">
                        Related {{ $data['section']->fieldLang()['name'] }}.</h3>
                </div>
            </div>
            <div class="grid gap-4 | lg:grid-cols-12">
                @foreach ($data['related'] as $item)
                    <div class="grid-item col-span-full | lg:col-span-3">
                        @if (Request::segment(1) == 'articles')
                            <article class="flex flex-col group">
                                <figure class="relative aspect-[4/3] rounded overflow-clip shrink-0">
                                    <a
                                        href="{{ route('content.post.read.' . $data['section']['slug'], ['slugPost' => $item['slug']]) }}">
                                        <img src="{{ $item->cover_src }}" alt=""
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
                                                <span>{{ $item->category()[0]->fieldLang()['name'] }}</span>
                                            </div>
                                        </div>
                                    </a>
                                </figure>
                                <div class="relative p-4">
                                    <a href="{{ route('content.post.read.' . $data['section']['slug'], ['slugPost' => $item['slug']]) }}"
                                        class="flex flex-col gap-2">
                                        <ul class="flex items-center justify-between">
                                            <li class="inline-flex items-center">
                                                <h6 class="text-[11px] text-dark-500 truncate">
                                                    {{ $item['publish_time']->format('d M Y') }}</h6>
                                            </li>
                                            <li class="inline-flex items-center">
                                                <h6 class="text-[11px] text-dark-500 truncate">
                                                    {{ $item->posted_by_alias }}</h6>
                                            </li>
                                        </ul>
                                        <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                                            {{ $item->fieldLang()['title'] }}</h5>
                                    </a>
                                </div>
                            </article>
                        @else
                            <article class="relative flex flex-col group">
                                <figure class="relative aspect-[3/3.5] rounded overflow-clip shrink-0">
                                    <a
                                        href="{{ route('content.post.read.' . $data['section']['slug'], ['slugPost' => $item['slug']]) }}">
                                        <img src="{{ $item->cover_src }}" alt=""
                                            class="size-full object-cover scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                                        <div class="absolute inset-0 flex flex-col justify-between p-4">
                                            <div class="flex items-start">
                                                <div class="badge badge-dark bg-dark-900/30">
                                                    <span>{{ $item->category()[0]->fieldLang()['name'] }}</span>
                                                </div>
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
                                            </div>
                                        </div>
                                    </a>
                                </figure>
                                <div class="relative p-4 pr-24">
                                    <a href="{{ route('content.post.read.' . $data['section']['slug'], ['slugPost' => $item['slug']]) }}"
                                        class="flex flex-col gap-2">
                                        <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                                            {{ $item->fieldLang()['title'] }}</h5>
                                        <h6 class="text-[11px] text-dark-500 truncate">
                                            {{ isset($item->addon_fields) ? $item->addon_fields['Location'] : '' }}</h6>
                                    </a>
                                    <div class="absolute top-0 inset-x-0 px-4 flex justify-end pointer-events-none">
                                        <div
                                            class="aspect-square w-16 rounded bg-white grid place-items-center -translate-y-1/2">
                                            <div class="flex flex-col items-center">
                                                <div
                                                    class="text-2xl font-title font-semibold tracking-tigh leading-none text-primary-500">
                                                    {{ $item['publish_time']->format('d') }}</div>
                                                <h6
                                                    class="text-[13px] font-mono font-bold uppercase tracking-wider text-dark-900">
                                                    {{ $item['publish_time']->format('M') }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endif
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
