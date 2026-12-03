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
    @endphp

    <section id="page-header" class="relative">
        <div class="relative pt-[var(--space-header)]">
            <div class="relative pt-16 | lg:pt-20">
                <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                    <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
                        <div class="grid-item col-span-full text-center | lg:col-span-2 lg:text-start">
                            <div class="inline-flex items-baseline gap-4">
                                <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                                <h6 class="text-[13px] font-mono font-bold tracking-wider">
                                    {{ $data['header']->fieldLang()['title'] }}</h6>
                            </div>
                        </div>
                        <div class="grid-item col-span-full text-center | lg:col-span-8">
                            <h1
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none [--fix-size:theme('fontSize.4xl')] | max-2xl:[--font-size:72]">
                                {!! $data['header']->fieldLang()['description'] !!}
                            </h1>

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
            <div class="flex flex-col gap-6 mb-8 | lg:mb-16 | 2xl:mb-20">
                <div class="flex items-center gap-4 py-6 border-y border-black/30 | lg:hidden | dark:border-white/30">
                    <button type="button" class="btn btn-sm btn-icon">
                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.5 17.5L22 22" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z"
                                stroke="#141B34" stroke-width="1.5" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <div class="grow flex items-baseline gap-4">
                        <form class="flex" action="{{ route('member.fe.readList') }}" method="GET">
                            <input type="search" name="q"
                                class="c-input border-none py-0 text-xl font-bold tracking-tight text-center placeholder:opacity-100"
                                placeholder="Type here and hit enter">
                        </form>

                    </div>
                    <button type="button" class="btn btn-sm btn-icon btn-primary" data-hover-effect
                        data-modal-target="modal-filter">
                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 7H6" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M3 17H9" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M18 17L21 17" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M15 7L21 7" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M6 7C6 6.06812 6 5.60218 6.15224 5.23463C6.35523 4.74458 6.74458 4.35523 7.23463 4.15224C7.60218 4 8.06812 4 9 4C9.93188 4 10.3978 4 10.7654 4.15224C11.2554 4.35523 11.6448 4.74458 11.8478 5.23463C12 5.60218 12 6.06812 12 7C12 7.93188 12 8.39782 11.8478 8.76537C11.6448 9.25542 11.2554 9.64477 10.7654 9.84776C10.3978 10 9.93188 10 9 10C8.06812 10 7.60218 10 7.23463 9.84776C6.74458 9.64477 6.35523 9.25542 6.15224 8.76537C6 8.39782 6 7.93188 6 7Z"
                                stroke="#141B34" stroke-width="1.5" />
                            <path
                                d="M12 17C12 16.0681 12 15.6022 12.1522 15.2346C12.3552 14.7446 12.7446 14.3552 13.2346 14.1522C13.6022 14 14.0681 14 15 14C15.9319 14 16.3978 14 16.7654 14.1522C17.2554 14.3552 17.6448 14.7446 17.8478 15.2346C18 15.6022 18 16.0681 18 17C18 17.9319 18 18.3978 17.8478 18.7654C17.6448 19.2554 17.2554 19.6448 16.7654 19.8478C16.3978 20 15.9319 20 15 20C14.0681 20 13.6022 20 13.2346 19.8478C12.7446 19.6448 12.3552 19.2554 12.1522 18.7654C12 18.3978 12 17.9319 12 17Z"
                                stroke="#141B34" stroke-width="1.5" />
                        </svg>
                    </button>
                </div>
                <div id="filter-search"
                    class="relative gap-4 py-6 border-y border-black/30 z-10 hidden | lg:grid-cols-12 lg:items-center lg:grid | dark:border-white/30">
                    <div class="grid-item col-span-full hidden | lg:col-span-2 lg:block">
                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit]">Filter</h6>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-8">
                        <div class="flex [.is-search_&]:hidden">
                            <ul class="w-min flex flex-nowrap whitespace-nowrap gap-6 mx-auto">
                                <li class="relative inline-flex shrink-0 group">
                                    <a href="javascript:;" data-toggle="dropdown"
                                        class="inline-flex items-center gap-2 py-2.5 text-dark-600 transition-colors duration-700 ease-custom group-hover:text-primary-500 | dark:text-white">
                                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit]"
                                            data-hover-effect>Province</h6>
                                        <svg class="icon icon-fill text-xs text-dark-400 | dark:text-dark-500"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20.002 7.5H4.00195L12.002 16.5L20.002 7.5Z" fill="#141B34" />
                                        </svg>
                                    </a>
                                    <div
                                        class="dropdown-content absolute top-full left-1/2 -translate-x-1/2 w-min drop-shadow-2xl">
                                        <div class="min-w-64 max-w-96 bg-white rounded-md whitespace-normal | dark:bg-dark-950"
                                            data-dropdown-content>
                                            <div class="p-4 !pb-0 ">
                                                <input type="search"
                                                    class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                    placeholder="Search" data-quick-search>
                                            </div>
                                            <div class="p-4 flex flex-col max-h-80 overflow-auto" data-lenis-prevent>
                                                <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                    data-search-list>
                                                    @foreach ($data['provinces'] as $kp => $province)
                                                        <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                            <label for="province-{{ $kp }}"
                                                                class="c-checkbox items-baseline gap-3">
                                                                <input type="checkbox" id="province-{{ $kp }}"
                                                                    value="{{ $province['id'] }}"
                                                                    class="province-checkbox accent-primary-500">
                                                                <div class="checkbox-icon my-0">
                                                                    <svg class="icon icon-stroke text-xs"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M5 14L8.5 17.5L19 6.5" stroke="#141B34"
                                                                            stroke-width="1.5" stroke-linecap="square" />
                                                                    </svg>
                                                                </div>
                                                                <span
                                                                    class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $province->name }}</span>
                                                            </label>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="grid p-4">
                                                <a href="javascript:;" class="btn btn-sm btn-primary submit-filter"
                                                    data-filter="province">Submit</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="relative inline-flex shrink-0 group">
                                    <a href="javascript:;" data-toggle="dropdown"
                                        class="inline-flex items-center gap-2 py-2.5 text-dark-600 transition-colors duration-700 ease-custom group-hover:text-primary-500 | dark:text-white">
                                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit]"
                                            data-hover-effect>City</h6>
                                        <svg class="icon icon-fill text-xs text-dark-400 | dark:text-dark-500"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20.002 7.5H4.00195L12.002 16.5L20.002 7.5Z" fill="#141B34" />
                                        </svg>
                                    </a>
                                    <div
                                        class="dropdown-content absolute top-full left-1/2 -translate-x-1/2 w-min drop-shadow-2xl">
                                        <div class="min-w-64 max-w-96 bg-white rounded-md whitespace-normal | dark:bg-dark-950"
                                            data-dropdown-content>
                                            <div class="p-4 !pb-0 ">
                                                <input type="search"
                                                    class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                    placeholder="Search" data-quick-search>
                                            </div>
                                            <div class="p-4 flex flex-col max-h-80 overflow-auto " data-lenis-prevent>
                                                <ul class="cities-list flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                    data-search-list>
                                                    @foreach ($data['cities'] as $kc => $city)
                                                        <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                            <label for="city-{{ $kc }}"
                                                                class="c-checkbox items-baseline gap-3">
                                                                <input type="checkbox" id="city-{{ $kc }}"
                                                                    value="{{ $city['id'] }}"
                                                                    class="city-checkbox accent-primary-500">
                                                                <div class="checkbox-icon my-0">
                                                                    <svg class="icon icon-stroke text-xs"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M5 14L8.5 17.5L19 6.5" stroke="#141B34"
                                                                            stroke-width="1.5" stroke-linecap="square" />
                                                                    </svg>
                                                                </div>
                                                                <span
                                                                    class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $city->name }}</span>
                                                            </label>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="grid p-4">
                                                <a href="javascript:;" class="btn btn-sm btn-primary submit-filter"
                                                    data-filter="city">Submit</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="relative inline-flex shrink-0 group">
                                    <a href="javascript:;" data-toggle="dropdown"
                                        class="inline-flex items-center gap-2 py-2.5 text-dark-600 transition-colors duration-700 ease-custom group-hover:text-primary-500 | dark:text-white">
                                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit]"
                                            data-hover-effect>Service Category</h6>
                                        <svg class="icon icon-fill text-xs text-dark-400 | dark:text-dark-500"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20.002 7.5H4.00195L12.002 16.5L20.002 7.5Z" fill="#141B34" />
                                        </svg>
                                    </a>
                                    <div
                                        class="dropdown-content absolute top-full left-1/2 -translate-x-1/2 w-min drop-shadow-2xl">
                                        <div class="min-w-64 max-w-96 bg-white rounded-md whitespace-normal | dark:bg-dark-950"
                                            data-dropdown-content>
                                            <div class="p-4 !pb-0 ">
                                                <input type="search"
                                                    class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                    placeholder="Search" data-quick-search>
                                            </div>
                                            <div class="p-4 flex flex-col max-h-80 overflow-auto " data-lenis-prevent>
                                                <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                    data-search-list>
                                                    @foreach ($data['categories'] as $key => $category)
                                                        <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                            <label for="category-{{ $key }}"
                                                                class="c-checkbox items-baseline gap-3">
                                                                <input type="checkbox" id="category-{{ $key }}"
                                                                    value="{{ $category['id'] }}"
                                                                    class="category-checkbox accent-primary-500">
                                                                <div class="checkbox-icon my-0">
                                                                    <svg class="icon icon-stroke text-xs"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M5 14L8.5 17.5L19 6.5" stroke="#141B34"
                                                                            stroke-width="1.5" stroke-linecap="square" />
                                                                    </svg>
                                                                </div>
                                                                <span
                                                                    class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $category->fieldLang()['name'] }}</span>
                                                            </label>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="grid p-4">
                                                <a href="javascript:;" class="btn btn-sm btn-primary submit-filter"
                                                    data-filter="category">Submit</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="relative inline-flex shrink-0 group">
                                    <a href="javascript:;" data-toggle="dropdown"
                                        class="inline-flex items-center gap-2 py-2.5 text-dark-600 transition-colors duration-700 ease-custom group-hover:text-primary-500 | dark:text-white">
                                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit]"
                                            data-hover-effect>Industry</h6>
                                        <svg class="icon icon-fill text-xs text-dark-400 | dark:text-dark-500"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20.002 7.5H4.00195L12.002 16.5L20.002 7.5Z" fill="#141B34" />
                                        </svg>
                                    </a>
                                    <div
                                        class="dropdown-content absolute top-full left-1/2 -translate-x-1/2 w-min drop-shadow-2xl">
                                        <div class="min-w-64 max-w-96 bg-white rounded-md whitespace-normal | dark:bg-dark-950"
                                            data-dropdown-content>
                                            <div class="p-4 !pb-0 ">
                                                <input type="search"
                                                    class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                    placeholder="Search" data-quick-search>
                                            </div>
                                            <div class="p-4 flex flex-col max-h-80 overflow-auto " data-lenis-prevent>
                                                <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                    data-search-list>
                                                    @foreach ($data['industries'] as $k => $industry)
                                                        <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                            <label for="industry-{{ $k }}"
                                                                class="c-checkbox items-baseline gap-3">
                                                                <input type="checkbox" id="industry-{{ $k }}"
                                                                    value="{{ $industry['id'] }}"
                                                                    class="industry-checkbox accent-primary-500">
                                                                <div class="checkbox-icon my-0">
                                                                    <svg class="icon icon-stroke text-xs"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M5 14L8.5 17.5L19 6.5" stroke="#141B34"
                                                                            stroke-width="1.5" stroke-linecap="square" />
                                                                    </svg>
                                                                </div>
                                                                <span
                                                                    class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $industry->fieldLang()['name'] }}</span>
                                                            </label>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="grid p-4">
                                                <a href="javascript:;" class="btn btn-sm btn-primary submit-filter"
                                                    data-filter="industry">Submit</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="relative inline-flex shrink-0 group">
                                    <a href="javascript:;" data-toggle="dropdown"
                                        class="inline-flex items-center gap-2 py-2.5 text-dark-600 transition-colors duration-700 ease-custom group-hover:text-primary-500 | dark:text-white">
                                        <h6 class="text-[13px] font-mono font-bold uppercase tracking-wider text-[inherit]"
                                            data-hover-effect>Expertise</h6>
                                        <svg class="icon icon-fill text-xs text-dark-400 | dark:text-dark-500"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20.002 7.5H4.00195L12.002 16.5L20.002 7.5Z" fill="#141B34" />
                                        </svg>
                                    </a>
                                    <div
                                        class="dropdown-content absolute top-full left-1/2 -translate-x-1/2 w-min drop-shadow-2xl">
                                        <div class="min-w-64 max-w-96 bg-white rounded-md whitespace-normal | dark:bg-dark-950"
                                            data-dropdown-content>
                                            <div class="p-4 !pb-0 ">
                                                <input type="search"
                                                    class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                    placeholder="Search" data-quick-search>
                                            </div>
                                            <div class="p-4 flex flex-col max-h-80 overflow-auto " data-lenis-prevent>
                                                <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                    data-search-list>
                                                    @foreach ($data['stacks'] as $ke => $stack)
                                                        <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                            <label for="stack-{{ $ke }}"
                                                                class="c-checkbox items-baseline gap-3">
                                                                <input type="checkbox" id="stack-{{ $ke }}"
                                                                    value="{{ $stack['id'] }}"
                                                                    class="stack-checkbox accent-primary-500">
                                                                <div class="checkbox-icon my-0">
                                                                    <svg class="icon icon-stroke text-xs"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M5 14L8.5 17.5L19 6.5" stroke="#141B34"
                                                                            stroke-width="1.5" stroke-linecap="square" />
                                                                    </svg>
                                                                </div>
                                                                <span
                                                                    class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $stack['name'] }}</span>
                                                            </label>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="grid p-4">
                                                <a href="javascript:;" class="btn btn-sm btn-primary submit-filter"
                                                    data-filter="stack">Submit</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="relative hidden [.is-search_&]:block">
                            <form class="flex" action="{{ route('member.fe.readList') }}" method="GET">
                                <input type="search" id="filter-search-input" name="q"
                                    class="c-input border-none px-0 py-0.5 text-2xl font-bold tracking-tight text-center placeholder:opacity-100"
                                    placeholder="Type here and hit enter">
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
                <h6 class="text-[13px] font-mono font-bold tracking-wider text-center">{{ $data['count'] }} Members
                    Registered</h6>
                <div class="flex items-baseline gap-2 justify-center flex-wrap">
                    @if (request('province_id'))
                        @php
                            $province_ids = explode(',', request('province_id'));
                            $provinces = [];

                            foreach ($province_ids as $id) {
                                foreach ($data['provinces'] as $province) {
                                    if ($province['id'] == $id) {
                                        $provinces[] = [
                                            'id' => $id,
                                            'name' => $province->name,
                                        ];
                                        break;
                                    }
                                }
                            }
                        @endphp

                        @foreach ($provinces as $item)
                            <a href="javascript:;"
                                class="badge badge-white before:absolute before:inset-y-0 before:left-0 before:w-1 before:bg-primary-500 | dark:bg-dark-950 dark:text-white"
                                data-id="{{ $item['id'] }}" data-type="province" data-remove-self>
                                <span class="text-dark-400 | dark:text-dark-500">Province</span>
                                <span>{{ $item['name'] }}</span>
                            </a>
                        @endforeach
                    @endif

                    @if (request('city_id'))
                        @php
                            $city_ids = explode(',', request('city_id'));
                            $cities = [];

                            foreach ($city_ids as $id) {
                                foreach ($data['cities'] as $city) {
                                    if ($city['id'] == $id) {
                                        $cities[] = [
                                            'id' => $id,
                                            'name' => $city->name,
                                        ];
                                        break;
                                    }
                                }
                            }
                        @endphp

                        @foreach ($cities as $item)
                            <a href="javascript:;"
                                class="badge badge-white before:absolute before:inset-y-0 before:left-0 before:w-1 before:bg-primary-500 | dark:bg-dark-950 dark:text-white"
                                data-id="{{ $item['id'] }}" data-type="city" data-remove-self>
                                <span class="text-dark-400 | dark:text-dark-500">City</span>
                                <span>{{ $item['name'] }}</span>
                            </a>
                        @endforeach
                    @endif

                    @if (request('category_id'))
                        @php
                            $category_ids = explode(',', request('category_id'));
                            $categories = [];

                            foreach ($category_ids as $id) {
                                foreach ($data['categories'] as $category) {
                                    if ($category['id'] == $id) {
                                        $categories[] = [
                                            'id' => $id,
                                            'name' => $category->fieldLang()['name'],
                                        ];
                                        break;
                                    }
                                }
                            }
                        @endphp

                        @foreach ($categories as $item)
                            <a href="javascript:;"
                                class="badge badge-white before:absolute before:inset-y-0 before:left-0 before:w-1 before:bg-primary-500 | dark:bg-dark-950 dark:text-white"
                                data-id="{{ $item['id'] }}" data-type="category" data-remove-self>
                                <span class="text-dark-400 | dark:text-dark-500">Service Category</span>
                                <span>{{ $item['name'] }}</span>
                            </a>
                        @endforeach
                    @endif

                    @if (request('industry_id'))
                        @php
                            $industry_ids = explode(',', request('industry_id'));
                            $industries = [];

                            foreach ($industry_ids as $id) {
                                foreach ($data['industries'] as $industry) {
                                    if ($industry['id'] == $id) {
                                        $industries[] = [
                                            'id' => $id,
                                            'name' => $industry->fieldLang()['name'],
                                        ];
                                        break;
                                    }
                                }
                            }
                        @endphp

                        @foreach ($industries as $item)
                            <a href="javascript:;"
                                class="badge badge-white before:absolute before:inset-y-0 before:left-0 before:w-1 before:bg-primary-500 | dark:bg-dark-950 dark:text-white"
                                data-id="{{ $item['id'] }}" data-type="industry" data-remove-self>
                                <span class="text-dark-400 | dark:text-dark-500">Industry</span>
                                <span>{{ $item['name'] }}</span>
                            </a>
                        @endforeach
                    @endif

                    @if (request('stack_id'))
                        @php
                            $stack_ids = explode(',', request('stack_id'));
                            $stacks = [];

                            foreach ($stack_ids as $id) {
                                foreach ($data['stacks'] as $stack) {
                                    if ($stack['id'] == $id) {
                                        $stacks[] = [
                                            'id' => $id,
                                            'name' => $stack['name'],
                                        ];
                                        break;
                                    }
                                }
                            }
                        @endphp

                        @foreach ($stacks as $item)
                            <a href="javascript:;"
                                class="badge badge-white before:absolute before:inset-y-0 before:left-0 before:w-1 before:bg-primary-500 | dark:bg-dark-950 dark:text-white"
                                data-id="{{ $item['id'] }}" data-type="stack" data-remove-self>
                                <span class="text-dark-400 | dark:text-dark-500">Expertise</span>
                                <span>{{ $item['name'] }}</span>
                            </a>
                        @endforeach
                    @endif

                    @if (request()->has('q'))
                        <a href="{{ route('member.fe.readList') }}"
                            class="badge badge-white before:absolute before:inset-y-0 before:left-0 before:w-1 before:bg-primary-500 | dark:bg-dark-950 dark:text-white"
                            data-remove-self>
                            <span class="text-dark-400 | dark:text-dark-500">Search</span>
                            <span>{{ request('q') }}</span>
                        </a>
                    @endif

                </div>
            </div>
            <div class="flex flex-col gap-4 | lg:gap-0 lg:divide-y lg:divide-black/30 | dark:divide-white/30">
                @forelse ($data['members'] as $key => $member)
                    <div class="grid group | lg:first:pt-0 lg:last:pb-0 lg:grid-cols-12 lg:gap-8 lg:py-8 | 2xl:gap-16">
                        <div class="grid-item col-span-full | lg:col-span-3">
                            <figure class="relative aspect-[4/3] rounded overflow-clip shrink-0 | lg:size-full">
                                <a href="{{ route('member.fe.read', ['slugPost' => $member->slug]) }}">
                                    <img src="{{ $member->banner_src }}" alt=""
                                        class="size-full object-cover grayscale brightness-75 scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                                    <div class="absolute inset-0 grid place-items-center bg-black/20">
                                        <div class="p-6 rounded bg-dark-100">
                                            <img src="{{ $member->cover_src }}" alt=""
                                                class="w-[4.5rem] aspect-square object-contain">
                                        </div>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="grid-item col-span-full | lg:col-span-7">
                            <div class="grid gap-4 gap-y-6 | lg:grid-cols-6">
                                <div class="grid-item col-span-full">
                                    <div class="relative p-4 | lg:p-0">
                                        <a href="{{ route('member.fe.read', ['slugPost' => $member->slug]) }}"
                                            class="flex flex-col gap-2">
                                            <h5 class="text-sm font-bold tracking-tight text-balance | lg:text-2xl">
                                                {{ $member['company_name'] }}</h5>
                                            <div class="inline-flex items-center gap-2">
                                                <svg class="icon icon-stroke text-primary-500" viewBox="0 0 24 24"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M15.5 11C15.5 12.933 13.933 14.5 12 14.5C10.067 14.5 8.5 12.933 8.5 11C8.5 9.067 10.067 7.5 12 7.5C13.933 7.5 15.5 9.067 15.5 11Z"
                                                        stroke="#141B34" stroke-width="1.5" />
                                                    <path
                                                        d="M21 11C21 18 12 22 12 22C12 22 3 18 3 11C3 6.02944 7.02944 2 12 2C16.9706 2 21 6.02944 21 11Z"
                                                        stroke="#141B34" stroke-width="1.5" />
                                                </svg>
                                                <h6 class="text-[11px] text-dark-500">
                                                    {{ $member['config']['show_city'] ? $member['city']['name'] : '' }} ,
                                                    {{ $member['config']['show_province'] ? $member['province']['name'] : '' }}
                                                </h6>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="grid-item col-span-full hidden | lg:block">
                                    <div class="flex flex-col gap-2 | lg:min-h-[4.5rem]">
                                        <h6 class="text-[11px] text-dark-500">Description</h6>
                                        @if ($member['config']['show_description'])
                                            <article class="text-balance line-clamp-2">
                                                <span class="[&>*]:inline [&>*]:!text-sm"> {!! Str::limit($member->fieldLang()['description'], 300, ' ...') !!}</span>
                                            </article>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif

                                    </div>
                                </div>
                                <div class="grid-item col-span-full hidden | lg:col-span-2 lg:block">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-500">Services</h6>
                                        @if ($member['config']['show_company_category'])
                                            <article class="post-entry">
                                                <ul class="font-bold tracking-tight lg:!gap-y-0" data-list-truncate="3">
                                                    @foreach ($member->category() as $item)
                                                        <li>{{ $item['name'] }}</li>
                                                    @endforeach
                                                </ul>
                                            </article>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full hidden | lg:col-span-2 lg:block">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-500">Industries</h6>
                                        @if ($member['config']['show_industry'])
                                            <article class="post-entry">
                                                <ul class="font-bold tracking-tight lg:!gap-y-0" data-list-truncate="3">
                                                    @foreach ($member->industry() as $item)
                                                        <li>{{ $item['name'] }}</li>
                                                    @endforeach
                                                </ul>
                                            </article>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid-item col-span-full hidden | lg:col-span-2 lg:block">
                                    <div class="flex flex-col gap-2">
                                        <h6 class="text-[11px] text-dark-500">Expertise</h6>
                                        @if ($member['config']['show_company_stack'])
                                            <article class="post-entry">
                                                <ul class="font-bold tracking-tight lg:!gap-y-0" data-list-truncate="3">
                                                    @foreach ($member->stack() as $item)
                                                        <li>{{ $item['name'] }}</li>
                                                    @endforeach
                                                </ul>
                                            </article>
                                        @else
                                            <p class="text-balance line-clamp-2">--</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grod-item col-span-full hidden | lg:col-span-2 lg:col-start-11 lg:block">
                            <div class="flex flex-col gap-4 rounded overflow-clip | lg:h-full lg:justify-between">
                                <a href="{{ ensureUrlScheme($member->company_website) }}" target="_blank"
                                    class="inline-flex items-center group | lg:self-end">
                                    <div class="btn" data-hover-effect>Visit Site</div>
                                    <div class="btn btn-icon btn-dark | dark:btn-white" data-hover-effect>
                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="10" stroke="#141B34"
                                                stroke-width="1.5" stroke-linecap="square" stroke-linejoin="round" />
                                            <path d="M8 12C8 18 12 22 12 22C12 22 16 18 16 12C16 6 12 2 12 2C12 2 8 6 8 12Z"
                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="square"
                                                stroke-linejoin="round" />
                                            <path d="M21 15H3" stroke="#141B34" stroke-width="1.5"
                                                stroke-linecap="square" stroke-linejoin="round" />
                                            <path d="M21 9H3" stroke="#141B34" stroke-width="1.5" stroke-linecap="square"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </a>
                                <div
                                    class="translate-y-full transition-transform duration-700 ease-custom group-hover:translate-y-0">
                                    <a href="{{ route('member.fe.read', ['slugPost' => $member->slug]) }}"
                                        class="w-full btn btn-primary" data-hover-effect>View Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-16 flex flex-col gap-8 items-center">
                        <div class="aspect-square w-full max-w-28 mx-auto shrink-0 pointer-events-none">
                            <img src="{{ asset('website/images/not-found.svg') }}" alt=""
                                class="size-full object-contain">
                        </div>
                        <div class="flex flex-col items-center text-center gap-4">
                            <h5 class="text-3xl font-title font-bold tracking-tight uppercase leading-none">Data is not
                                found!</h5>
                            <a href="{{ route('member.fe.readList') }}" class="btn leading-none p-0 text-primary-500"
                                data-hover-effect>Reset</a>
                        </div>
                    </div>
                @endforelse
            </div>

            {{ $data['members']->links('components.web.pagination') }}

        </div>
    </section>

    {{-- modal filter --}}
    <div id="modal-filter" class="fixed top-0 inset-x-0 z-[999] hidden" data-modal>
        <div class="relative w-full h-dvh flex flex-col overflow-auto pointer-events-none" data-lenis-prevent>
            <div class="pt-[var(--space-header)] shrink-0 mt-auto | lg:my-auto lg:py-16">
                <div class="max-w-screen-2xl mx-auto | lg:px-8 | xl:px-8 | 2xl:px-0">
                    <div class="grid gap-4 | lg:grid-cols-12">
                        <div class="grid-item col-span-full | lg:col-span-7 lg:col-start-4">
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
                                <div class="flex flex-col pt-4 | lg:pt-0">
                                    <div class="py-4 px-3 | lg:p-8 lg:pr-10">
                                        <div class="flex flex-col items-start gap-4">
                                            <h5
                                                class="text-3xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                                                Filter</h5>
                                        </div>
                                    </div>
                                    <div class="py-4 px-3 | lg:p-8">
                                        <div class="accordion flex flex-col divide-y divide-black/30 | dark:divide-white/30"
                                            data-parent>
                                            <div class="accordion-item grid py-4 first:pt-0 last:pb-0">
                                                <a href="javascript:;"
                                                    class="font-semibold tracking-tight text-dark-900 | dark:text-white"
                                                    data-target="filter-1">Province</a>
                                                <div id="filter-1" class="accordion-content relative overflow-clip"
                                                    aria-hidden="true">
                                                    <div class="flex flex-col">
                                                        <div class="py-4 !pb-0">
                                                            <input type="search"
                                                                class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                                placeholder="Search Province" data-quick-search>
                                                        </div>
                                                        <div class="py-4 flex flex-col max-h-80 overflow-auto"
                                                            data-lenis-prevent>
                                                            <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                                data-search-list>
                                                                @foreach ($data['provinces'] as $kp => $province)
                                                                    <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                                        <label for="modal-province-{{ $kp }}"
                                                                            class="c-checkbox items-baseline gap-3">
                                                                            <input type="checkbox"
                                                                                id="modal-province-{{ $kp }}"
                                                                                value="{{ $province->id }}"
                                                                                class="province-checkbox accent-primary-500">
                                                                            <div class="checkbox-icon my-0">
                                                                                <svg class="icon icon-stroke text-xs"
                                                                                    viewBox="0 0 24 24" fill="none"
                                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                                    <path d="M5 14L8.5 17.5L19 6.5"
                                                                                        stroke="#141B34"
                                                                                        stroke-width="1.5"
                                                                                        stroke-linecap="square" />
                                                                                </svg>
                                                                            </div>
                                                                            <span
                                                                                class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $province['name'] }}</span>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item grid py-4 first:pt-0 last:pb-0">
                                                <a href="javascript:;"
                                                    class="font-semibold tracking-tight text-dark-900 | dark:text-white"
                                                    data-target="filter-2">City</a>
                                                <div id="filter-2" class="accordion-content relative overflow-clip"
                                                    aria-hidden="true">
                                                    <div class="flex flex-col">
                                                        <div class="py-4 !pb-0">
                                                            <input type="search"
                                                                class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                                placeholder="Search City" data-quick-search>
                                                        </div>
                                                        <div class="py-4 flex flex-col max-h-80 overflow-auto"
                                                            data-lenis-prevent>
                                                            <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                                data-search-list>
                                                                @foreach ($data['cities'] as $kc => $city)
                                                                    <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                                        <label for="modal-city-{{ $kc }}"
                                                                            class="c-checkbox items-baseline gap-3">
                                                                            <input type="checkbox"
                                                                                id="modal-city-{{ $kc }}"
                                                                                value="{{ $city->id }}"
                                                                                class="city-checkbox accent-primary-500">
                                                                            <div class="checkbox-icon my-0">
                                                                                <svg class="icon icon-stroke text-xs"
                                                                                    viewBox="0 0 24 24" fill="none"
                                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                                    <path d="M5 14L8.5 17.5L19 6.5"
                                                                                        stroke="#141B34"
                                                                                        stroke-width="1.5"
                                                                                        stroke-linecap="square" />
                                                                                </svg>
                                                                            </div>
                                                                            <span
                                                                                class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $city->name }}</span>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item grid py-4 first:pt-0 last:pb-0">
                                                <a href="javascript:;"
                                                    class="font-semibold tracking-tight text-dark-900 | dark:text-white"
                                                    data-target="filter-3">Service Category</a>
                                                <div id="filter-3" class="accordion-content relative overflow-clip"
                                                    aria-hidden="true">
                                                    <div class="flex flex-col">
                                                        <div class="py-4 !pb-0">
                                                            <input type="search"
                                                                class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                                placeholder="Search Service Category" data-quick-search>
                                                        </div>
                                                        <div class="py-4 flex flex-col max-h-80 overflow-auto"
                                                            data-lenis-prevent>
                                                            <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                                data-search-list>
                                                                @foreach ($data['categories'] as $key => $category)
                                                                    <li class="py-2 first:pt-0 last:pb-0 shrink-0">
                                                                        <label for="modal-category-{{ $key }}"
                                                                            class="c-checkbox items-baseline gap-3">
                                                                            <input type="checkbox"
                                                                                id="modal-category-{{ $key }}"
                                                                                value="{{ $category['id'] }}"
                                                                                class="category-checkbox accent-primary-500">
                                                                            <div class="checkbox-icon my-0">
                                                                                <svg class="icon icon-stroke text-xs"
                                                                                    viewBox="0 0 24 24" fill="none"
                                                                                    xmlns="http://www.w3.org/2000/svg"
                                                                                    style="width: 12px; height: 12px;">
                                                                                    <path d="M5 14L8.5 17.5L19 6.5"
                                                                                        stroke="#141B34"
                                                                                        stroke-width="1.5"
                                                                                        stroke-linecap="round"
                                                                                        vector-effect="non-scaling-stroke"
                                                                                        stroke-linejoin="round"></path>
                                                                                </svg>
                                                                            </div>
                                                                            <span
                                                                                class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $category->fieldLang()['name'] }}</span>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item grid py-4 first:pt-0 last:pb-0">
                                                <a href="javascript:;"
                                                    class="font-semibold tracking-tight text-dark-900 | dark:text-white"
                                                    data-target="filter-4">Industry</a>
                                                <div id="filter-4" class="accordion-content relative overflow-clip"
                                                    aria-hidden="true">
                                                    <div class="flex flex-col">
                                                        <div class="py-4 !pb-0">
                                                            <input type="search"
                                                                class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                                placeholder="Search Industry" data-quick-search>
                                                        </div>
                                                        <div class="py-4 flex flex-col max-h-80 overflow-auto"
                                                            data-lenis-prevent>
                                                            <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                                data-search-list>
                                                                @foreach ($data['industries'] as $k => $industry)
                                                                    <li class="py-2 first:pt-0 last:pb-0">
                                                                        <label for="modal-industry-{{ $k }}"
                                                                            class="c-checkbox items-baseline gap-3">
                                                                            <input type="checkbox"
                                                                                id="modal-industry-{{ $k }}"
                                                                                value="{{ $industry['id'] }}"
                                                                                class="industry-checkbox accent-primary-500">
                                                                            <div class="checkbox-icon my-0">
                                                                                <svg class="icon icon-stroke text-xs"
                                                                                    viewBox="0 0 24 24" fill="none"
                                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                                    <path d="M5 14L8.5 17.5L19 6.5"
                                                                                        stroke="#141B34"
                                                                                        stroke-width="1.5"
                                                                                        stroke-linecap="square" />
                                                                                </svg>
                                                                            </div>
                                                                            <span
                                                                                class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $industry->fieldLang()['name'] }}</span>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item grid py-4 first:pt-0 last:pb-0">
                                                <a href="javascript:;"
                                                    class="font-semibold tracking-tight text-dark-900 | dark:text-white"
                                                    data-target="filter-5">Expertise</a>
                                                <div id="filter-5" class="accordion-content relative overflow-clip"
                                                    aria-hidden="true">
                                                    <div class="flex flex-col">
                                                        <div class="py-4 !pb-0">
                                                            <input type="search"
                                                                class="c-input text-xs pt-0 pb-3 placeholder:opacity-30"
                                                                placeholder="Search Industry" data-quick-search>
                                                        </div>
                                                        <div class="py-4 flex flex-col max-h-80 overflow-auto"
                                                            data-lenis-prevent>
                                                            <ul class="flex flex-col divide-y divide-black/10 shrink-0 | dark:divide-white/10"
                                                                data-search-list>
                                                                @foreach ($data['stacks'] as $ks => $stack)
                                                                    <li class="py-2 first:pt-0 last:pb-0">
                                                                        <label for="modal-stack-{{ $ks }}"
                                                                            class="c-checkbox items-baseline gap-3">
                                                                            <input type="checkbox"
                                                                                id="modal-stack-{{ $ks }}"
                                                                                value="{{ $stack['id'] }}"
                                                                                class="stack-checkbox accent-primary-500">
                                                                            <div class="checkbox-icon my-0">
                                                                                <svg class="icon icon-stroke text-xs"
                                                                                    viewBox="0 0 24 24" fill="none"
                                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                                    <path d="M5 14L8.5 17.5L19 6.5"
                                                                                        stroke="#141B34"
                                                                                        stroke-width="1.5"
                                                                                        stroke-linecap="square" />
                                                                                </svg>
                                                                            </div>
                                                                            <span
                                                                                class="checkbox-label text-xs leading-4 font-semibold tracking-tight">{{ $stack['name'] }}</span>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="py-4 px-3 | lg:p-8">
                                        <a href="javascript:;" class="w-full btn btn-primary submit-filter" data-hover-effect
                                            data-modal-hide>Submit</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    {{-- scripts tambahan per halaman --}}
@endsection

@section('jsbody')
    {{-- js tambahan per halaman --}}
    <script>
        $(document).ready(function() {
            const checkboxTypes = ['category', 'industry', 'province', 'city', 'stack'];

            // Initialize checked values from localStorage
            const checkedValues = checkboxTypes.reduce((acc, type) => {
                acc[type] = JSON.parse(localStorage.getItem(
                    `checked${type.charAt(0).toUpperCase() + type.slice(1)}`)) || [];
                return acc;
            }, {});

            // Function to handle checkbox changes
            function handleCheckboxChange(event) {
                const checkbox = event.target;
                const checkboxClass = checkbox.classList[0];
                const type = checkboxClass.split('-')[0];

                if (checkbox.checked) {
                    if (!checkedValues[type].includes(checkbox.value)) {
                        checkedValues[type].push(checkbox.value);
                    }
                } else {
                    const index = checkedValues[type].indexOf(checkbox.value);
                    if (index > -1) {
                        checkedValues[type].splice(index, 1);
                    }
                }

                localStorage.setItem(`checked${type.charAt(0).toUpperCase() + type.slice(1)}`, JSON.stringify(
                    checkedValues[type]));
            }

            // Attach change event to checkboxes
            checkboxTypes.forEach(type => {
                $(`.${type}-checkbox`).on('change', handleCheckboxChange);
            });

            // Initialize checkbox states based on localStorage
            checkboxTypes.forEach(type => {
                const values = checkedValues[type];
                values.forEach(value => {
                    $(`.${type}-checkbox[value="${value}"]`).prop('checked', true);
                });
            });

            // Handle filter submission
            $('.submit-filter').on('click', function() {
                const filterType = $(this).data('filter');
                const selectedValues = checkedValues[filterType];

                let url = '{{ route('member.fe.readList') }}';
                let isFirstParam = true;

                const addQueryParam = (paramName, paramValues) => {
                    if (paramValues.length > 0) {
                        url += (isFirstParam ? '?' : '&') + paramName + '=' + paramValues.join(',');
                        isFirstParam = false;
                    }
                };

                checkboxTypes.forEach(type => {
                    addQueryParam(`${type}_id`, checkedValues[type]);
                });

                window.location.href = url;
            });

            // Handle filter removal
            $('a[data-remove-self]').on('click', function() {
                const typeId = $(this).data('id');
                const type = $(this).data('type');

                // Remove checkbox state
                const checkbox = $(`.${type}-checkbox[value="${typeId}"]`);
                if (checkbox.length) {
                    checkbox.prop('checked', false).trigger('change');
                }

                // Update checkedValues array
                const index = checkedValues[type].indexOf(typeId);
                if (index > -1) {
                    checkedValues[type].splice(index, 1);
                }

                localStorage.setItem(`checked${type.charAt(0).toUpperCase() + type.slice(1)}`, JSON
                    .stringify(
                        checkedValues[type]));

                let url = '{{ route('member.fe.readList') }}';
                let isFirstParam = true;

                const addQueryParam = (paramName, paramValues) => {
                    if (paramValues.length > 0) {
                        url += (isFirstParam ? '?' : '&') + paramName + '=' + paramValues.join(',');
                        isFirstParam = false;
                    }
                };

                checkboxTypes.forEach(type => {
                    addQueryParam(`${type}_id`, checkedValues[type]);
                });

                window.location.href = url;

                $(this).remove();
            });
        });
    </script>
@endsection
