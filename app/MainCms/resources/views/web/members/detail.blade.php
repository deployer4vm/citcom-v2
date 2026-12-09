@extends('layouts.web.layout')

@section('body-attribute')
    {{-- attribute body jika tiap halaman memiliki attribute tag body yang berbeda, jika sama tidak dibutuhkan --}}
@endsection

@section('styles')
    <link href="https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.css" rel="stylesheet">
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
    @php
        if (!function_exists('ensureUrlScheme')) {
            function ensureUrlScheme($url)
            {
                if (!preg_match('~^(?:f|ht)tps?://~i', $url)) {
                    $url = 'https://' . $url;
                }
                return $url;
            }
        }

        $website = $data['read']['company_website']
            ? ensureUrlScheme($data['read']['company_website'])
            : 'javascript:void(0)';
        $url_compro = $data['read']['url_compro'] ? ensureUrlScheme($data['read']['url_compro']) : 'javascript:void(0)';

    @endphp

    <section class="relative isolate mb-8 | lg:mb-16 | 2xl:mb-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="relative isolate grid | lg:min-h-dvh lg:grid-cols-12 lg:gap-8 | 2xl:gap-16">
                <div class="grid-item col-span-full | lg:col-span-6" data-scheme="dark">
                    <div class="flex flex-col | lg:sticky lg:top-0 lg:min-h-dvh lg:p-1.5">
                        <div class="relative isolate grow flex flex-col min-h-dvh | lg:pt-0 lg:min-h-0">
                            <figure
                                class="absolute inset-y-0 -z-[1] rounded-b-md overflow-clip -inset-x-3 | lg:rounded-md lg:-left-8 lg:right-0 | 2xl:-left-[calc(calc(100vw-theme('screens.2xl'))/2-calc(0.375rem/2))] 2xl:right-0">
                                <img src="{{ $data['banner'] }}" alt="" class="size-full object-cover" data-parallax
                                    data-u-scale="1.2">
                                <div
                                    class="absolute inset-0 bg-gradient-to-b from-transparent via-black/50 to-dark-900 to-90% | lg:to-100%">
                                </div>
                            </figure>
                            <div class="grow flex flex-col pt-[var(--space-header)] | lg:pr-8 | 2xl:pr-20">
                                <div class="flex justify-center py-6 | lg:py-8 lg:justify-start">
                                    <a href="{{ route('member.fe.readList') }}"
                                        class="btn btn-white btn-transparent p-0 mb-6 | lg:mb-8" data-hover-effect>
                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 12L4.44345 12M8.99996 17L4 12L9 7" stroke="#141B34"
                                                stroke-width="1.5" />
                                        </svg>
                                        Back to Members
                                    </a>
                                </div>
                                <div class="mt-auto">
                                    <div class="flex flex-col items-center py-3 | lg:py-8 lg:items-start">
                                        <div class="w-fit p-6 rounded bg-dark-100 shrink-0 mb-8">
                                            <img src="{{ $data['cover'] }}" alt=""
                                                class="w-[4.5rem] aspect-square object-contain">
                                        </div>
                                        <div class="w-full flex flex-col gap-8">
                                            <div class="flex items-start gap-8 text-center | lg:text-start">
                                                <h3
                                                    class="grow font-title font-semibold tracking-tight uppercase text-balance leading-none text-white | max-2xl:[--font-size:52]">
                                                    {{ $data['read']['company_name'] }}</h3>
                                                @if ($data['read']['company_website'])
                                                    <a href="{{ $website }}"
                                                        @if ($data['read']['company_website']) target="_blank" @endif
                                                        class="btn btn-icon btn-primary hidden | lg:inline-flex"
                                                        data-hover-effect>
                                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="12" cy="12" r="10" stroke="#141B34"
                                                                stroke-width="1.5" stroke-linecap="square"
                                                                stroke-linejoin="round" />
                                                            <path
                                                                d="M8 12C8 18 12 22 12 22C12 22 16 18 16 12C16 6 12 2 12 2C12 2 8 6 8 12Z"
                                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="square"
                                                                stroke-linejoin="round" />
                                                            <path d="M21 15H3" stroke="#141B34" stroke-width="1.5"
                                                                stroke-linecap="square" stroke-linejoin="round" />
                                                            <path d="M21 9H3" stroke="#141B34" stroke-width="1.5"
                                                                stroke-linecap="square" stroke-linejoin="round" />
                                                        </svg>
                                                    </a>
                                                @endif
                                            </div>
                                            <div
                                                class="flex flex-col items-center gap-8 | lg:flex-row lg:justify-between lg:gap-0">
                                                @if ($data['read']['config']['show_social_media'])
                                                    <ul class="flex items-center gap-2">
                                                        <li class="inline-flex">
                                                            <a href="{{ $data['read']['social_media']['facebook'] ? ensureUrlScheme($data['read']['social_media']['facebook']) : 'javascript:void(0)' }}"
                                                                @if ($data['read']['social_media']['facebook']) target="_blank" @endif
                                                                class="btn btn-icon btn-white btn-transparent"
                                                                data-hover-effect>
                                                                <svg class="icon icon-fill icon-up [--icon-hover:theme('colors.primary.500')]"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M5.55869 10.2083C4.47617 10.2083 4.25024 10.4146 4.25024 11.4028V13.1944C4.25024 14.1826 4.47617 14.3889 5.55869 14.3889H8.17557V21.5556C8.17557 22.5438 8.40149 22.75 9.48401 22.75H12.1009C13.1834 22.75 13.4093 22.5438 13.4093 21.5556V14.3889H16.3477C17.1687 14.3889 17.3803 14.2432 17.6058 13.5226L18.1666 11.7309C18.5529 10.4965 18.3148 10.2083 16.9085 10.2083H13.4093V7.22222C13.4093 6.56255 13.9951 6.02778 14.7178 6.02778H18.4418C19.5243 6.02778 19.7502 5.82154 19.7502 4.83333V2.44444C19.7502 1.45624 19.5243 1.25 18.4418 1.25H14.7178C11.1046 1.25 8.17557 3.92386 8.17557 7.22222V10.2083H5.55869Z"
                                                                        fill="#141B34" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="inline-flex">
                                                            <a href="{{ $data['read']['social_media']['instagram'] ? ensureUrlScheme($data['read']['social_media']['instagram']) : 'javascript:void(0)' }}"
                                                                @if ($data['read']['social_media']['instagram']) target="_blank" @endif
                                                                class="btn btn-icon btn-white btn-transparent"
                                                                data-hover-effect>
                                                                <svg class="icon icon-stroke icon-up [--icon-hover:theme('colors.primary.500')]"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z"
                                                                        stroke="#141B34" stroke-width="1.5"
                                                                        stroke-linejoin="round" />
                                                                    <path
                                                                        d="M16.5 12C16.5 14.4853 14.4853 16.5 12 16.5C9.51472 16.5 7.5 14.4853 7.5 12C7.5 9.51472 9.51472 7.5 12 7.5C14.4853 7.5 16.5 9.51472 16.5 12Z"
                                                                        stroke="#141B34" stroke-width="1.5" />
                                                                    <path d="M17.5078 6.5L17.4988 6.5" stroke="#141B34"
                                                                        stroke-width="2" stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="inline-flex">
                                                            <a href="{{ $data['read']['social_media']['linkedin'] ? ensureUrlScheme($data['read']['social_media']['linkedin']) : 'javascript:void(0)' }}"
                                                                @if ($data['read']['social_media']['linkedin']) target="_blank" @endif
                                                                class="btn btn-icon btn-white btn-transparent"
                                                                data-hover-effect>
                                                                <svg class="icon icon-fill icon-up [--icon-hover:theme('colors.primary.500')]"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M5 9H4.5C3.55719 9 3.08579 9 2.79289 9.29289C2.5 9.58579 2.5 10.0572 2.5 11V19.5C2.5 20.4428 2.5 20.9142 2.79289 21.2071C3.08579 21.5 3.55719 21.5 4.5 21.5H5C5.94281 21.5 6.41421 21.5 6.70711 21.2071C7 20.9142 7 20.4428 7 19.5V11C7 10.0572 7 9.58579 6.70711 9.29289C6.41421 9 5.94281 9 5 9Z"
                                                                        fill="#141B34" />
                                                                    <path
                                                                        d="M7 4.75C7 5.99264 5.99264 7 4.75 7C3.50736 7 2.5 5.99264 2.5 4.75C2.5 3.50736 3.50736 2.5 4.75 2.5C5.99264 2.5 7 3.50736 7 4.75Z"
                                                                        fill="#141B34" />
                                                                    <path
                                                                        d="M11.826 9H11C10.0572 9 9.58579 9 9.29289 9.29289C9 9.58579 9 10.0572 9 11V19.5C9 20.4428 9 20.9142 9.29289 21.2071C9.58579 21.5 10.0572 21.5 11 21.5H11.5C12.4428 21.5 12.9142 21.5 13.2071 21.2071C13.5 20.9142 13.5 20.4428 13.5 19.5L13.5001 16.0001C13.5001 14.3433 14.0281 13.0001 15.5879 13.0001C16.3677 13.0001 17 13.6717 17 14.5001V19.0001C17 19.9429 17 20.4143 17.2929 20.7072C17.5857 21.0001 18.0572 21.0001 19 21.0001H19.4987C20.4413 21.0001 20.9126 21.0001 21.2055 20.7073C21.4984 20.4145 21.4985 19.9432 21.4987 19.0006L21.5001 13.5002C21.5001 11.015 19.1364 9.00024 16.7968 9.00024C15.4649 9.00024 14.2767 9.65309 13.5001 10.674C13.5 10.0439 13.5 9.72893 13.3632 9.495C13.2765 9.34686 13.1531 9.22353 13.005 9.13687C12.7711 9 12.4561 9 11.826 9Z"
                                                                        fill="#141B34" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                        <li class="inline-flex">
                                                            <a href="{{ $data['read']['social_media']['youtube'] ? ensureUrlScheme($data['read']['social_media']['youtube']) : 'javascript:void(0)' }}"
                                                                @if ($data['read']['social_media']['youtube']) target="_blank" @endif
                                                                class="btn btn-icon btn-white btn-transparent"
                                                                data-hover-effect>
                                                                <svg class="icon icon-fill icon-up [--icon-hover:theme('colors.primary.500')]"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M6.69674 3.27174C8.35573 2.93356 10.1414 2.75 12 2.75C13.8586 2.75 15.6443 2.93356 17.3032 3.27174L17.4305 3.29766C19.3251 3.68329 20.5875 3.94024 21.6754 5.33892C22.7516 6.72258 22.751 8.3272 22.75 10.8124V13.1876C22.751 15.6728 22.7516 17.2774 21.6754 18.6611C20.5875 20.0598 19.3251 20.3167 17.4305 20.7023L17.3032 20.7283C15.6443 21.0664 13.8586 21.25 12 21.25C10.1414 21.25 8.35573 21.0664 6.69674 20.7283L6.56946 20.7023C4.67483 20.3167 3.41243 20.0598 2.32458 18.6611C1.2484 17.2774 1.249 15.6728 1.24993 13.1876L1.24993 10.8124C1.249 8.3272 1.2484 6.72258 2.32458 5.33892C3.41243 3.94024 4.67483 3.68329 6.56946 3.29766L6.69674 3.27174ZM11.2945 8.25224C11.813 8.46986 12.4429 8.82163 13.213 9.25173C13.3144 9.30834 13.4163 9.36458 13.5183 9.42088C14.0217 9.69878 14.528 9.9783 14.9949 10.314C15.4145 10.6157 15.8126 10.9896 15.9444 11.5349C16.0184 11.841 16.0184 12.159 15.9444 12.4651C15.8126 13.0104 15.4145 13.3843 14.9949 13.686C14.528 14.0217 14.0216 14.3013 13.5182 14.5792C13.4162 14.6355 13.3144 14.6917 13.213 14.7483C12.4429 15.1784 11.8131 15.5301 11.2945 15.7478C10.4515 16.1015 9.55759 16.1302 8.82288 15.5282C8.36304 15.1514 8.20049 14.6119 8.12917 14.0683C7.95682 12.7544 7.95674 11.2462 8.12917 9.93172C8.20049 9.38806 8.36304 8.84858 8.82288 8.47181C9.55759 7.86983 10.4515 7.89845 11.2945 8.25224Z"
                                                                        fill="#141B34" />
                                                                </svg>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                @endif
                                                @if ($data['read']['config']['show_file_compro'] && $data['read']['file_compro'])
                                                    <ul class="hidden items-center gap-6 lg:flex">
                                                        <li class="inline-flex"><a href="javascript:;"
                                                                class="relative inline-flex py-2.5 text-[13px] leading-4 font-mono font-bold uppercase tracking-wider text-white/50 transition-colors duration-700 ease-custom hover:text-white"
                                                                data-hover-effect
                                                                data-modal-target="modal-company-profile">Download Company
                                                                Profile</a>
                                                        </li>
                                                    </ul>
                                                    <a href="javascript:;" class="w-full btn btn-primary lg:hidden"
                                                        data-hover-effect
                                                        data-modal-target="modal-company-profile">Download
                                                        Company
                                                        Profile</a>
                                                @else
                                                    @if ($data['read']['config']['show_url_compro'])
                                                        <ul class="hidden items-center gap-6 lg:flex">
                                                            <li class="inline-flex"><a href="{{ $url_compro }}"
                                                                    @if ($data['read']['url_compro']) target="_blank" @endif
                                                                    class="relative inline-flex py-2.5 text-[13px] leading-4 font-mono font-bold uppercase tracking-wider text-white/50 transition-colors duration-700 ease-custom hover:text-white"
                                                                    data-hover-effect> Company
                                                                    Profile</a>
                                                            </li>
                                                        </ul>
                                                        <a href="{{ $url_compro }}"
                                                            @if ($data['read']['url_compro']) target="_blank" @endif
                                                            class="w-full btn btn-primary lg:hidden" data-hover-effect>
                                                            Company
                                                            Profile</a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid-item col-span-full | lg:col-span-6">
                    <div
                        class="flex flex-col divide-y divide-black/30 | lg:pt-[var(--space-header)] | dark:divide-white/30">
                        <div class="py-16 last:pb-0">

                            <h3
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none mb-8 | lg:mb-16 | max-2xl:[--font-size:52]">
                                @if ($data['read']['config']['show_intro'] && $data['read']->fieldLang()['intro'])
                                    {{ $data['read']->fieldLang()['intro'] }}
                                @else
                                    {{ $data['read']['company_name'] }}
                                @endif
                            </h3>

                            <div class="grid gap-6 gap-y-8 | lg:grid-cols-12">
                                <div class="grid-item col-span-full">
                                    <article class="post-entry">
                                        @if ($data['read']['config']['show_description'])
                                            {!! $data['read']->fieldLang()['description'] !!}
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </article>
                                </div>
                                <div class="grid-item col-span-full">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-500">Services.</h6>
                                        <article class="post-entry">
                                            @if ($data['read']['config']['show_company_category'])
                                                <ul
                                                    class="!grid grid-cols-2 font-bold tracking-tight gap-x-4 | lg:!gap-y-0">
                                                    @foreach ($data['category'] as $item)
                                                        <li>{{ $item['name'] }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-balance line-clamp-2">--</p>
                                            @endif
                                        </article>
                                    </div>
                                </div>
                                <div class="grid-item col-span-full">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-500">Industries.</h6>
                                        <article class="post-entry">
                                            @if ($data['read']['config']['show_industry'])
                                                <ul
                                                    class="!grid grid-cols-2 font-bold tracking-tight gap-x-4 | lg:!gap-y-0">
                                                    @foreach ($data['industry'] as $item)
                                                        <li>{{ $item['name'] }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-balance line-clamp-2">--</p>
                                            @endif
                                        </article>
                                    </div>
                                </div>
                                {{-- <div class="grid-item col-span-full">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-500">Expertise.</h6>
                                        <article class="post-entry">
                                            @if ($data['read']['config']['show_company_stack'])
                                                <ul
                                                    class="!grid grid-cols-2 font-bold tracking-tight gap-x-4 | lg:!gap-y-0">
                                                    @foreach ($data['stack'] as $item)
                                                        <li>{{ $item['name'] }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-balance line-clamp-2">--</p>
                                            @endif
                                        </article>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div class="py-16 last:pb-0">
                            <h5 class="w-min text-3xl font-title font-bold tracking-tight uppercase leading-none mb-8">
                                Expertise.</h5>
                            <div class="grid gap-6 gap-y-8 | lg:grid-cols-12">
                                @foreach ($data['stack'] as $key => $items)
                                    {{-- {{ dd($item) }} --}}
                                    <div class="grid-item col-span-full | lg:col-span-6">
                                        <div class="flex flex-col gap-2">
                                            <h6 class="text-[11px] text-dark-500">{{ $key }}</h6>
                                            <article class="post-entry">
                                                <ul class="font-bold tracking-tight gap-x-4 !gap-y-0">
                                                    @foreach ($items as $item)
                                                        <li>{{ $item->name }}</li>
                                                    @endforeach
                                                </ul>
                                            </article>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="py-16 last:pb-0">
                            <h5 class="w-min text-3xl font-title font-bold tracking-tight uppercase leading-none mb-8">
                                Information.</h5>
                            @if ($data['read']['config']['show_company_address'] && ($data['read']['lat'] != null && $data['read']['long'] != null))
                                <div class="relative isolate mb-8">
                                    <div id="mapId" class="relative aspect-video rounded-3xl overflow-clip"></div>
                                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                                        <div
                                            class="w-full flex justify-between before:w-1 before:aspect-square before:shrink-0 before:bg-dark-900 after:w-1 after:aspect-square after:shrink-0 after:bg-dark-900 | dark:before:bg-white dark:after:bg-white">
                                        </div>
                                        <div
                                            class="w-full flex justify-between before:w-1 before:aspect-square before:shrink-0 before:bg-dark-900 after:w-1 after:aspect-square after:shrink-0 after:bg-dark-900 dark:before:bg-white dark:after:bg-white">
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="grid gap-6 gap-y-8 | lg:grid-cols-12">
                                <div class="grid-item col-span-full">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-400 truncate">Address.</h6>
                                        @if ($data['read']['config']['show_company_address'])
                                            <address class="not-italic font-bold tracking-tight text-balance | lg:pr-16">
                                                {{ $data['read']['company_address'] }}
                                            </address>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full | lg:col-span-6">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-400 truncate">Phone.</h6>
                                        @if ($data['read']['config']['show_company_phone'])
                                            <h5 class="text-sm font-bold tracking-tight text-balance">
                                                {{ $data['read']['company_phone'] }}</h5>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full | lg:col-span-6">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-400 truncate">Email.</h6>
                                        @if ($data['read']['config']['show_company_email'])
                                            <h5 class="text-sm font-bold tracking-tight text-balance">
                                                {{ $data['read']['company_email'] }}</h5>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full | lg:col-span-6">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-400 truncate">Website.</h6>
                                        @if ($data['read']['config']['show_company_website'])
                                            <h5 class="text-sm font-bold tracking-tight text-balance"><a class="link"
                                                    href="{{ $website }}"
                                                    @if ($data['read']['company_website']) target="_blank" @endif>
                                                    {{ $website }}</a></h5>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full | lg:col-span-6">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-dark-400">Employees</h6>
                                        @if ($data['read']['config']['show_number_of_employees'])
                                            <h5 class="text-sm font-bold tracking-tight text-balance">
                                                @lang('member.data.label.employees_count.' . $data['read']['number_of_employees'])</h5>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full | lg:col-span-6">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-dark-400">Establishment</h6>
                                        @if ($data['read']['config']['show_year_start'])
                                            <h5 class="text-sm font-bold tracking-tight text-balance">
                                                {{ $data['read']['year_start'] }}</h5>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full | lg:col-span-6">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-dark-400">C-Level Person</h6>
                                        <article class="post-entry">
                                            @if ($data['read']['config']['show_c_level_person'])
                                                <ul class="font-bold tracking-tight | lg:!gap-0">
                                                    <li>{{ $data['read']['c_level_name'] . ' - ' . $data['read']['c_level_position'] }}
                                                    </li>
                                                    @if ($data['read']['c_level_others'])
                                                        @foreach ($data['read']['c_level_others'] as $item)
                                                            <li>{{ $item['name'] . ' - ' . $item['position'] }}</li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            @else
                                                <p class="text-balance line-clamp-2">--</p>
                                            @endif
                                        </article>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="py-16 last:pb-0">
                            <h5 class="w-min text-3xl font-title font-bold tracking-tight uppercase leading-none mb-8">
                                Products.</h5>

                            @if ($data['products']->count() > 0 && $data['read']['config']['show_product'])
                                <div class="accordion flex flex-col divide-y divide-black/30 | dark:divide-white/30"
                                    data-parent>
                                    @foreach ($data['products'] as $key => $product)
                                        <div class="accordion-item grid py-6 first:pt-0 last:pb-0">
                                            <a href="javascript:;" class="flex items-center gap-6"
                                                data-target="member-product-{{ $key }}">
                                                <div class="grow flex items-center gap-6">
                                                    @if ($product['files']['file'])
                                                        <figure
                                                            class="relative w-20 p-2 aspect-square bg-dark-100 rounded shrink-0">
                                                            <div class="absolute inset-0">
                                                                <img src="{{ $product->file_src }}" alt=""
                                                                    class="size-full object-contain">
                                                            </div>
                                                        </figure>
                                                    @else
                                                        <figure
                                                            class="relative w-20 p-2 aspect-square bg-dark-100 rounded">
                                                            <div
                                                                class="absolute -inset-px grid place-items-center rounded | dark:bg-dark-950">
                                                                <svg class="icon icon-duo text-4xl text-primary-500"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z"
                                                                        stroke="#141B34" stroke-width="1.5" />
                                                                    <circle cx="16.5" cy="7.5" r="1.5"
                                                                        stroke="#141B34" stroke-width="1.5" />
                                                                    <path opacity="0.4" fill-rule="evenodd"
                                                                        clip-rule="evenodd"
                                                                        d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 14.0017 21.5 15.5561 21.3758 16.7873C20.3187 16.2356 19.2279 15.9559 18.1313 15.9571C16.5568 15.9504 14.9969 16.5163 13.5312 17.6229L11.8762 16.3342C9.65727 14.7729 6.87129 13.9466 4.01535 14.0027C3.67624 14.0019 3.33742 14.0127 2.99966 14.0351H2.5062C2.5 13.4132 2.5 12.7369 2.5 12ZM16.5 9C17.3284 9 18 8.32843 18 7.5C18 6.67157 17.3284 6 16.5 6C15.6716 6 15 6.67157 15 7.5C15 8.32843 15.6716 9 16.5 9Z"
                                                                        fill="#141B34" />
                                                                    <path
                                                                        d="M16 22C15.3805 19.7749 13.9345 17.7821 11.8765 16.3342C9.65761 14.7729 6.87163 13.9466 4.01569 14.0027C3.67658 14.0019 3.33776 14.0127 3 14.0351"
                                                                        stroke="#141B34" stroke-width="1.5"
                                                                        stroke-linejoin="round" />
                                                                    <path
                                                                        d="M13 18C14.7015 16.6733 16.5345 15.9928 18.3862 16.0001C19.4362 15.999 20.4812 16.2216 21.5 16.6617"
                                                                        stroke="#141B34" stroke-width="1.5"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </div>
                                                        </figure>
                                                    @endif
                                                    <div class="grow flex flex-col">
                                                        <h5 class="text-lg font-bold tracking-tight">
                                                            {{ $product->fieldLang()['title'] }}</h5>
                                                        <h6 class="text-[11px] text-dark-500 truncate">
                                                            {{ $product->fieldLang()['category'] }}</h6>
                                                    </div>
                                                </div>
                                                <div class="inline-flex">
                                                    <svg class="icon icon-stroke text-base [.is-active_&]:hidden text-dark-900 | dark:text-white"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12 4V20M20 12H4" stroke="#141B34" stroke-width="1.5"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    <svg class="icon icon-stroke text-base hidden [.is-active_&]:inline-flex text-dark-900 | dark:text-white"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M20 12L4 12" stroke="#141B34" stroke-width="1.5"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                            </a>
                                            <div id="member-product-{{ $key }}"
                                                class="accordion-content relative overflow-clip" aria-hidden="true">
                                                <div class="py-6 flex flex-col gap-6">
                                                    <article class="post-entry">
                                                        {!! $product->fieldLang()['description'] !!}
                                                    </article>
                                                    <div class="grid | lg:grid-cols-12 lg:items-center">
                                                        <div class="grid-item col-span-full lg:col-span-6">
                                                            <div class="flex flex-col gap-2">
                                                                <h6 class="text-[11px] text-dark-400 truncate">Website.
                                                                </h6>
                                                                <h5 class="text-sm font-bold tracking-tight text-balance">
                                                                    <a class="link" href="{{ $product->url }}"
                                                                        @if ($product->url) target="_blank" @endif>{{ $product->url }}</a>
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class="grid-item col-span-full | lg:col-span-6 lg:text-end">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="flex items-center gap-6">
                                    <figure class="relative w-20 p-2 aspect-square bg-dark-100 rounded">
                                        <div class="absolute -inset-px grid place-items-center rounded | dark:bg-dark-950">
                                            <svg class="icon icon-duo text-4xl text-primary-500" viewBox="0 0 24 24"
                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.4"
                                                    d="M3.89124 20.1081C5.28249 21.4994 7.52166 21.4994 12 21.4994C16.4783 21.4994 18.7175 21.4994 20.1088 20.1081L3.89124 3.89062C2.5 5.28187 2.5 7.52104 2.5 11.9994C2.5 16.4777 2.5 18.7169 3.89124 20.1081Z"
                                                    fill="#141B34" />
                                                <circle cx="16.5" cy="7.5" r="1.5" stroke="#141B34"
                                                    stroke-width="1.5" />
                                                <path
                                                    d="M2 14.1354C2.66663 14.0455 3.3406 14.0011 4.01569 14.0027C6.87163 13.9466 9.65761 14.7729 11.8765 16.3342C13.9345 17.7821 15.3805 19.7749 16 22"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linejoin="round" />
                                                <path d="M13.5 17.5C14.5 16.5 15.1772 16.2768 16 16" stroke="#141B34"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                    d="M20 20.2132C18.6012 21.5001 16.3635 21.5001 12 21.5001C7.52166 21.5001 5.28249 21.5001 3.89124 20.1089C2.5 18.7176 2.5 16.4785 2.5 12.0001C2.5 7.63653 2.5 5.39882 3.78701 4"
                                                    stroke="#141B34" stroke-width="1.5" />
                                                <path
                                                    d="M20.0002 16C20.5427 16 21.048 16.2945 21.3967 16.5638C21.5 15.3693 21.5 13.8825 21.5 12C21.5 7.52166 21.5 5.28249 20.1088 3.89124C18.7175 2.5 16.4783 2.5 12 2.5C9.59086 2.5 7.82972 2.5 6.5 2.71659"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M2 2L22 22" stroke="#141B34" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </figure>
                                    <div class="grow flex flex-col">
                                        <h5 class="text-sm font-bold tracking-tight text-balance">No product available
                                        </h5>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="py-16 last:pb-0">
                        <h5 class="w-min text-3xl font-title font-bold tracking-tight uppercase leading-none mb-8">
                            Portofolios.</h5>

                        @if ($data['services']->total() > 0 && $data['read']['config']['show_portofolio'])
                            <div class="grid gap-4 | lg:grid-cols-12" id="data-wrapper">
                                @include('web.members.includes.portfolios')
                            </div>
                            @if ($data['services']->total() >= 4)
                                <div class="flex justify-center mt-8">
                                    <button type="button" id="btn-load-more"
                                        class="btn btn-outline btn-dark | dark:btn-white load-more-data" data-hover-effect>
                                        Load more
                                    </button>
                                </div>
                            @endif
                        @else
                            <div class="flex items-center gap-6">
                                <figure class="relative w-20 p-2 aspect-square bg-dark-100 rounded">
                                    <div class="absolute -inset-px grid place-items-center rounded | dark:bg-dark-950">
                                        <svg class="icon icon-duo text-4xl text-primary-500" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.4"
                                                d="M3.89124 20.1081C5.28249 21.4994 7.52166 21.4994 12 21.4994C16.4783 21.4994 18.7175 21.4994 20.1088 20.1081L3.89124 3.89062C2.5 5.28187 2.5 7.52104 2.5 11.9994C2.5 16.4777 2.5 18.7169 3.89124 20.1081Z"
                                                fill="#141B34" />
                                            <circle cx="16.5" cy="7.5" r="1.5" stroke="#141B34"
                                                stroke-width="1.5" />
                                            <path
                                                d="M2 14.1354C2.66663 14.0455 3.3406 14.0011 4.01569 14.0027C6.87163 13.9466 9.65761 14.7729 11.8765 16.3342C13.9345 17.7821 15.3805 19.7749 16 22"
                                                stroke="#141B34" stroke-width="1.5" stroke-linejoin="round" />
                                            <path d="M13.5 17.5C14.5 16.5 15.1772 16.2768 16 16" stroke="#141B34"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M20 20.2132C18.6012 21.5001 16.3635 21.5001 12 21.5001C7.52166 21.5001 5.28249 21.5001 3.89124 20.1089C2.5 18.7176 2.5 16.4785 2.5 12.0001C2.5 7.63653 2.5 5.39882 3.78701 4"
                                                stroke="#141B34" stroke-width="1.5" />
                                            <path
                                                d="M20.0002 16C20.5427 16 21.048 16.2945 21.3967 16.5638C21.5 15.3693 21.5 13.8825 21.5 12C21.5 7.52166 21.5 5.28249 20.1088 3.89124C18.7175 2.5 16.4783 2.5 12 2.5C9.59086 2.5 7.82972 2.5 6.5 2.71659"
                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M2 2L22 22" stroke="#141B34" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </figure>
                                <div class="grow flex flex-col">
                                    <h5 class="text-sm font-bold tracking-tight text-balance">No portfolio available</h5>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- modal portfolio --}}
    @foreach ($data['services'] as $k => $item)
        <div id="modal-portofolio-{{ $item['id'] }}" class="fixed top-0 inset-x-0 z-[999] hidden" data-modal>
            <div class="relative w-full h-dvh flex flex-col pointer-events-none">
                <div class="max-h-full flex flex-col pt-[var(--space-header)] mt-auto shrink-0 | lg:py-16 lg:my-auto">
                    <div class="grow flex flex-col max-w-screen-2xl mx-auto | lg:px-8 | xl:px-8 | 2xl:px-0">
                        <div class="max-h-full grid gap-4 | lg:grid-cols-12">
                            <div class="max-h-full grid-item col-span-full | lg:col-span-6 lg:col-start-4">
                                <div class="max-h-full flex flex-col relative bg-dark-100 rounded-t-md pointer-events-auto | lg:rounded-md lg:pt-0 | dark:bg-dark-900"
                                    data-modal-content>
                                    <div class="absolute top-0 right-0 p-1.5 z-10">
                                        <button type="button" class="btn btn-xs btn-icon btn-dark | dark:btn-white"
                                            data-nav-hover data-modal-hide>
                                            <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M19.0005 4.99988L5.00045 18.9999M5.00045 4.99988L19.0005 18.9999"
                                                    stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="flex flex-col pt-4 shrink-0 | lg:pt-0">
                                        <div class="py-4 px-3 | lg:p-8 lg:pr-10">
                                            <div class="flex flex-col items-start gap-4">
                                                @if ($item->fieldLang()['category'])
                                                    <div class="badge badge-dark | dark:badge-white">
                                                        <span>{{ $item->fieldLang()['category'] }}</span>
                                                    </div>
                                                @endif
                                                <h5
                                                    class="text-3xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                                                    {{ $item->fieldLang()['title'] }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grow max-h-full overflow-auto" data-lenis-prevent>
                                        <div class="py-4 px-3 | lg:p-8">
                                            <div class="grid gap-6 gap-y-8 | lg:grid-cols-12">
                                                <div class="grid-item col-span-full | lg:col-span-6">
                                                    <div class="flex flex-col gap-2">
                                                        <h6 class="text-[11px] text-dark-400 truncate"> @lang('member.media.data.field_name.client')
                                                        </h6>
                                                        <h5 class="text-sm font-bold tracking-tight text-balance">
                                                            {{ $item->fieldLang()['client'] }}</h5>
                                                    </div>
                                                </div>
                                                <div class="grid-item col-span-full | lg:col-span-6">
                                                    <div class="flex flex-col gap-2">
                                                        <h6 class="text-[11px] text-dark-400 truncate"> @lang('member.media.data.field_name.project_schedule')
                                                        </h6>
                                                        <h5 class="text-sm font-bold tracking-tight text-balance">
                                                            {{ $item->fieldLang()['project_schedule'] }}</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="py-4 px-3 | lg:p-8">
                                            <article class="post-entry">
                                                <img src="{{ $item['file_src'] }}" alt="">
                                                {!! $item->fieldLang()['description'] !!}
                                            </article>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @include('web.members.includes.portfolios-modal')

    {{-- modal download compro --}}
    <div id="modal-company-profile" class="fixed top-0 inset-x-0 z-[999] hidden" data-modal>
        <div class="relative w-full h-dvh flex flex-col overflow-auto pointer-events-none" data-lenis-prevent>
            <div class="pt-[var(--space-header)] shrink-0 mt-auto | lg:my-auto lg:py-16">
                <div class="max-w-screen-2xl mx-auto | lg:px-8 | xl:px-8 | 2xl:px-0">
                    <div class="grid gap-4 | lg:grid-cols-12">
                        <div
                            class="grid-item col-span-full | lg:col-span-6 lg:col-start-4 | 2xl:col-span-4 2xl:col-start-5">
                            <div class="relative bg-dark-100 rounded-t-md pointer-events-auto | lg:rounded-md lg:pt-0 | dark:bg-dark-900"
                                data-modal-content>
                                <div class="absolute top-0 right-0 p-1.5 z-10">
                                    <button type="button" class="btn btn-xs btn-icon btn-dark | dark:btn-white"
                                        data-nav-hover data-modal-hide>
                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M19.0005 4.99988L5.00045 18.9999M5.00045 4.99988L19.0005 18.9999"
                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                                <form action="{{ route('compro.download') }}" method="POST">
                                    @csrf
                                    <div class="flex flex-col pt-4 | lg:pt-0">
                                        <div class="py-4 px-3 | lg:p-8 lg:pr-10">
                                            <div class="flex flex-col items-start gap-4">
                                                <h5
                                                    class="text-3xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                                                    Please fill out the form below.</h5>
                                            </div>
                                        </div>
                                        <div class="py-4 px-3 | lg:p-8">
                                            <article class="text-xs leading-5 mb-8">

                                            </article>
                                            <input type="hidden" name="member_id" value="{{ $data['read']['id'] }}">
                                            <div class="grid gap-4 gap-y-8">
                                                <div class="relative pt-2">
                                                    <label class="c-label">Full Name</label>
                                                    <input type="text"
                                                        class="c-input @error('name') is-invalid @enderror"
                                                        placeholder="Enter your Full Name" name="name">
                                                    @if ($errors->has('name'))
                                                        <div id="{{ 'name-error' }}" class="text-xs text-dark-400 mt-2"
                                                            for="{{ 'name' }}">
                                                            {!! $errors->first('name') !!}
                                                        </div>
                                                    @endif

                                                </div>
                                                <div class="relative pt-2">
                                                    <label class="c-label">Email</label>
                                                    <input type="email"
                                                        class="c-input @error('email') is-invalid @enderror"
                                                        placeholder="Enter your Email" name="email">
                                                    @if ($errors->has('email'))
                                                        <div id="{{ 'email-error' }}" class="text-xs text-dark-400 mt-2"
                                                            for="{{ 'email' }}">
                                                            {!! $errors->first('email') !!}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="relative pt-2">
                                                    <label class="c-label">Phone</label>
                                                    <input type="number" inputmode="numeric"
                                                        class="c-input @error('phone') is-invalid @enderror"
                                                        name="phone" placeholder="Enter your Phone number">
                                                    @if ($errors->has('phone'))
                                                        <div id="{{ 'phone-error' }}" class="text-xs text-dark-400 mt-2"
                                                            for="{{ 'phone' }}">
                                                            {!! $errors->first('phone') !!}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="py-4 px-3 | lg:p-8">
                                            <div class="flex justify-end">
                                                <button type="submit" class="btn btn-primary" data-hover-effect>
                                                    Download
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.js"></script>
@endsection

@section('jsbody')
    {{-- js tambahan per halaman --}}
    <script>
        mapboxgl.accessToken =
            (document.querySelector('meta[name="mapbox-access-token"]')?.content || '');

        function initMap() {
            document.querySelectorAll('#mapId').forEach((mapEl) => {
                if (!mapboxgl.accessToken) {
                    mapEl.textContent = 'Map unavailable. Please use the listed address.';
                    return;
                }
                var long = {!! json_encode($data['read']['long']) !!}
                var lat = {!! json_encode($data['read']['lat']) !!}
                var longlat = [long, lat]
                const map = new mapboxgl.Map({
                    container: mapEl,
                    // style: 'mapbox://styles/mapbox/light-v9',
                    style: 'mapbox://styles/shandysven/clx1f669101l801pn0qsm6qk5',
                    center: longlat,
                    zoom: 8,
                    minZoom: 8,
                    maxZoom: 20,
                    pitch: 56,
                    scrollZoom: false,
                })
                map.addControl(new mapboxgl.NavigationControl());

                // Custom marker
                const markerEl = document.createElement('div')
                markerEl.className = 'marker'
                markerEl.style.backgroundImage = 'url("' + "{{ asset('website/images/marker.svg') }}" + '")';
                markerEl.style.backgroundRepeat = 'no-repeat'
                markerEl.style.backgroundSize = 'contain'
                markerEl.style.width = '5rem'
                markerEl.style.height = '5rem'
                markerEl.style.zIndex = '99'
                markerEl.style.pointerEvents = 'auto'
                markerEl.style.cursor = 'pointer'

                const marker = new mapboxgl.Marker(markerEl)
                    .setLngLat(longlat)
                    .addTo(map)

                // map.on('click', 'marker', (e) => {
                //     ;
                // });

                marker.getElement().addEventListener('click', () => {
                    map.flyTo({
                        center: longlat,
                        zoom: 16,
                    })
                })

                mapEl.querySelector('.mapboxgl-ctrl-bottom-right').style.display = 'none'
            })
        }

        window.addEventListener('load', () => {
            setTimeout(() => {
                initMap()
            }, 500)
        })
    </script>
    <script type="module">
        import {
            i as initializeModals,
            s as setupPostEntry,
            a as setupComputedSVG
        } from "{{ asset('website/js/main.js') }}?v={{ filemtime(public_path('website/js/main.js')) }}";

        var slug = {!! json_encode($data['read']['slug']) !!};
        var ENDPOINT = "{{ route('member.fe.read', ['slugPost' => ':slug']) }}";
        ENDPOINT = ENDPOINT.replace(':slug', slug);
        var page = 1;
        var totalPages = {{ $data['services']->lastPage() }};

        const btnLoadMore = document.querySelector('#btn-load-more');
        btnLoadMore.addEventListener('click', () => {
            page++;
            infiniteLoadMore(page);
        });

        function infiniteLoadMore(page) {
            console.log('Loading page ' + page);
            $.ajax({
                url: ENDPOINT + "?page=" + page + "&category=2",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    // console.log(response);
                    if (response) {
                        $("#data-wrapper").append(response.item);
                        $("#app").append(response.modal);

                        initializeModals();
                        setupPostEntry();
                        setupComputedSVG();

                        if (page >= totalPages) {
                            btnLoadMore.style.display = 'none';
                        }

                    } else {
                        console.log('No more data to load.');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('Error loading more data:', errorThrown);
                }
            });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('form-download');

            form.addEventListener('submit', function(event) {
                event.preventDefault();

                var formData = new FormData(form);

                fetch(form.action, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            throw new Error('Network response was not ok.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            });
        });
    </script>
@endsection
