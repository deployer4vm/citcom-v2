@php
    $map = '#!';

    if ($widget_globals['contact']) {
        $map =
            'https://www.google.com/maps/place/' .
            $widget_globals['contact']['module']['inquiry']['config']['map_longitude'] .
            ',' .
            $widget_globals['contact']['module']['inquiry']['config']['map_latitude'] .
            '/@' .
            $widget_globals['contact']['module']['inquiry']['config']['map_longitude'] .
            ',' .
            $widget_globals['contact']['module']['inquiry']['config']['map_latitude'] .
            ',20z';
    }

@endphp
<footer id="section-footer" class="mt-8" data-scheme="dark">
    <div class="relative isolate rounded-md overflow-clip | lg:mx-1.5 lg:px-1.5 lg:pb-1.5">
        <section class="py-16 | lg:py-24">
            <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
                    <div class="grid-item col-span-full text-center | lg:col-span-8 lg:col-start-3">
                        <div class="inline-flex items-baseline gap-4 mb-6 | lg:mb-8">
                            <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                            <h6 class="text-[13px] font-mono font-bold tracking-wider text-white">
                                {{ $widget_globals['contact']->fieldLang()['title'] }}</h6>
                        </div>
                        <h1
                            class="font-title font-semibold tracking-tight uppercase text-balance leading-none text-white [--fix-size:theme('fontSize.4xl')] | max-2xl:[--font-size:72]">
                            {!! $widget_globals['contact']->fieldLang()['description'] !!}</h1>
                    </div>
                    <div class="grid-item col-span-full text-center | lg:col-span-4 lg:col-start-5">
                        <a href="{{ route('inquiry.read.' . $widget_globals['contact']['module']['inquiry']['slug']) }}"
                            class="inline-flex items-center group">
                            <div class="btn btn-white btn-transparent" data-hover-effect>@lang('language_text.label.contact_us')</div>
                            <div class="btn btn-icon btn-dark" data-hover-effect>
                                <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34"
                                        stroke-width="1.5" />
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-16 rounded-md bg-black/40 backdrop-blur | lg:py-20">
            <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
                <div class="grid gap-8 | lg:grid-cols-12 lg:gap-16">
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="flex flex-col items-start gap-6">
                            <a href="{{ route('home') }}" id="brand-footer" class="inline-flex items-center gap-12">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 aspect-square shrink-0 | lg:w-11">
                                        <svg class="size-full [&>*]:fill-white" viewBox="0 0 50 50"
                                            enable-background="new 0 0 50 50" xml:space="preserve">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M46.6,23.3h-7.3v0c-1.9,0-3.4-1.5-3.4-3.4V18c0-1-0.8-1.8-1.8-1.8
                                            H23.5c-1,0-1.8,0.8-1.8,1.8V32c0,1,0.8,1.8,1.8,1.8H34c1,0,1.8-0.8,1.8-1.8v-1.8c0-1.9,1.5-3.4,3.4-3.4h7.3c1.9,0,3.4,1.5,3.4,3.4
                                            v1.7c0,1.2-0.5,2.4-1.4,3.3c-2.1,2.1-3.9,3.9-5.7,5.7l0,0l-5,5c-1.4,1.4-3.2,2.1-5.2,2.1h-8.2c-1.9,0-3.8-0.8-5.1-2.1
                                            c-1.2-1.2-2.3-2.3-3.4-3.4c-0.5-0.5-1-1-1.6-1.6c-1.5-1.5-3-3-4.6-4.7c-1.3-1.3-1.3-3.5,0-4.9c1-1.1,2-2,3-3
                                            c0.5-0.5,0.9-0.9,1.4-1.4c1.1-1.1,1.1-2.9,0-4l-4.4-4.4c-1.3-1.3-1.3-3.5,0-4.9c1.7-1.7,3.2-3.2,4.6-4.7l5-5C20.9,2.8,22.7,2,24.6,2
                                            h8.2c1.9,0,3.8,0.8,5.2,2.1l5,5c1.3,1.3,2.7,2.6,4.1,4.1c0.5,0.5,1,1,1.6,1.6c0.9,0.9,1.4,2.1,1.4,3.3v1.7
                                            C50,21.7,48.5,23.3,46.6,23.3z M1.5,21.3c2-2,5.3-2,7.3,0c2,2,2,5.3,0,7.3c-2,2-5.3,2-7.3,0C-0.5,26.6-0.5,23.3,1.5,21.3z" />
                                        </svg>
                                    </div>
                                    <div class="h-6">
                                        <svg class="h-full w-auto [&>*]:fill-white" viewBox="0 0 246 50">
                                            <path
                                                d="M236.2,8.6c-0.8,0-1.2,0.3-1.6,1c-3.8,6.2-7.6,12.4-11.4,18.6c-0.2,0.3-0.4,0.7-0.7,1.1 c-0.3-0.5-0.5-0.8-0.7-1.1c-3.8-6.2-7.7-12.4-11.5-18.6c-0.4-0.7-0.9-1-1.7-1c-2.9,0.1-5.8,0-8.7,0h-1.5v32.8h8.2V20.8l0.8-0.2 l10.8,17.6c0.5,0.8,1.1,1.1,2.2,1c1.5-0.1,3-0.2,4.4,0c1.1,0.1,1.6-0.1,2.1-1v0l10.3-17c0.2-0.4,0.8-0.2,0.8,0.2v20.1h8.1V8.6 C242.7,8.6,239.4,8.7,236.2,8.6z" />
                                            <path
                                                d="M182.7,9.4c-2.6-0.7-5.3-1.1-8-1.3c-5.2-0.5-10.3-0.2-15.3,1.2c-5.3,1.5-9.1,4.7-9.9,10.4 c-0.4,3-0.4,6.1-0.2,9.2c0.4,6.4,4.2,10.1,10.2,11.9c3.7,1.1,7.5,1.3,11.3,1.4c3.9,0,7.8-0.3,11.6-1.4c5.3-1.6,9.1-4.8,10-10.5 c0.4-2.9,0.4-6,0.2-8.9C192.2,14.9,188.6,11.1,182.7,9.4z M184,27.3c-0.2,3.4-1.7,5.6-5,6.4c-2,0.5-4.1,0.8-6.2,1.1 c-1.2,0.2-2.5,0.2-3.8,0h0.1c-2.1-0.3-4.1-0.5-6.1-1c-3.3-0.9-4.9-3-5-6.4c-0.1-1.7-0.1-3.4,0-5.1c0.2-2.7,2-5.1,4.6-5.8 c2.2-0.6,4.5-1,6.8-1.1c3.3-0.2,6.7-0.2,9.9,1c2.7,1,4.6,3.5,4.8,6.4C184.1,24.3,184.1,25.8,184,27.3z" />
                                            <path
                                                d="M33.4,9.6c-2.8-0.9-5.8-1.3-8.7-1.5c-5.1-0.4-10.1-0.2-15,1.3c-5,1.5-8.6,4.6-9.3,10 c-0.4,3.2-0.4,6.4-0.3,9.6C0.5,35.5,4.2,39.4,10.6,41c4.6,1.2,9.2,1.3,13.9,1c3.2-0.2,6.4-0.6,9.4-1.7c4.2-1.5,6.8-4.5,7.6-8.4 L33,30c-0.8,2.7-2.8,3.7-5.6,4.3c-4.1,0.9-8.3,0.9-12.4,0.1c-3.2-0.6-5.7-2.2-6.2-5.7c-0.3-2.1-0.4-4.3-0.1-6.4 c0.4-3.8,2.2-5.6,5.9-6.5c4.5-1,9.1-0.9,13.6,0.1c3.6,0.8,5,2.5,5.3,6.2c0,0.1,0.1,0.2,0.1,0.2h8.4l0,0 C42.2,15.9,39.3,11.4,33.4,9.6z" />
                                            <path
                                                d="M135.1,9.6c-2.8-0.9-5.8-1.3-8.7-1.5c-5.1-0.4-10.1-0.2-15,1.3c-5,1.5-8.6,4.6-9.3,10 c-0.4,3.2-0.4,6.4-0.3,9.6c0.4,6.6,4.1,10.5,10.5,12.2c4.6,1.2,9.2,1.3,13.9,1c3.2-0.2,6.4-0.6,9.4-1.7c4.2-1.5,6.8-4.5,7.6-8.4 l-8.5-1.9c-0.8,2.7-2.8,3.7-5.6,4.3c-4.1,0.9-8.3,0.9-12.4,0.1c-3.2-0.6-5.7-2.2-6.2-5.7c-0.3-2.1-0.4-4.3-0.1-6.4 c0.4-3.8,2.2-5.6,5.9-6.5c4.5-1,9.1-0.9,13.6,0.1c3.6,0.8,5,2.5,5.3,6.2c0,0.1,0.1,0.2,0.1,0.2h8.4l0,0 C143.9,15.9,141,11.4,135.1,9.6z" />
                                            <rect x="47.5" y="8.6" width="8.2" height="32.8" />
                                            <path
                                                d="M61.3,8.7v7.1h13.2v25.6h8.4V21.2c0-1.8-1.2-3.5-2.9-4l-2.5-0.8c-0.4-0.1-0.3-0.6,0.1-0.6h18.5V8.7l0,0 H61.3z" />
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-8">
                        <div class="pb-6 mb-6 border-b border-white/30">
                            <h6 class="text-[13px] font-mono font-bold tracking-wider text-dark-400">Navigations</h6>
                        </div>
                        <ul class="flex flex-col gap-2 group | lg:grid lg:grid-cols-2 lg:gap-x-16">
                            @foreach ($menu['footer']['menu'] as $key => $footer)
                                <li class="inline-flex">
                                    <a href="{{ $footer['route'] }}"
                                        class="btn btn-white btn-transparent leading-none p-0 group-hover:[--text-color:theme('colors.dark.400')] hover:![--text-color:white]"
                                        data-hover-effect>{{ $footer['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4 lg:row-start-2">
                        <div class="pb-6 mb-6 border-b border-white/30">
                            <h6 class="text-[13px] font-mono font-bold tracking-wider text-dark-400">Office</h6>
                        </div>
                        <address
                            class="not-italic text-[13px] font-mono font-bold tracking-wider leading-tight text-balance mb-6 text-white | lg:pr-16">
                            {{ config('cmsConfig.website.default.address') }}
                        </address>
                        <a href="{{ $map }}" target="_blank" class="btn btn-white btn-transparent p-0"
                            data-hover-effect>Get
                            Direction</a>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4 lg:row-start-2">
                        <div class="pb-6 mb-6 border-b border-white/30">
                            <h6 class="text-[13px] font-mono font-bold tracking-wider text-dark-400">Supports</h6>
                        </div>
                        <ul class="flex flex-col gap-2 group">
                            <li class="inline-flex">
                                <a href="mailto:{{ config('cmsConfig.website.default.email') }}"
                                    class="btn btn-white btn-transparent leading-none p-0 group-hover:[--text-color:theme('colors.dark.400')] hover:![--text-color:white]"
                                    data-hover-effect>{{ config('cmsConfig.website.default.email') }}</a>
                            </li>
                            <li class="inline-flex">
                                <a href="mailto:{{ config('cmsConfig.website.default.email_2') }}"
                                    class="btn btn-white btn-transparent leading-none p-0 group-hover:[--text-color:theme('colors.dark.400')] hover:![--text-color:white]"
                                    data-hover-effect>{{ config('cmsConfig.website.default.email_2') }}</a>
                            </li>
                        </ul>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4 lg:row-start-2">
                        <div class="pb-6 mb-6 border-b border-white/30">
                            <h6 class="text-[13px] font-mono font-bold tracking-wider text-dark-400">Social Media</h6>
                        </div>
                        <ul class="flex flex-col gap-2 group">
                            <li class="inline-flex">
                                <a target="_blank" href="{{ config('cmsConfig.website.socmed.facebook') }}"
                                    class="btn btn-white btn-transparent leading-none p-0 group-hover:[--text-color:theme('colors.dark.400')] hover:![--text-color:white]"
                                    data-hover-effect>Facebook</a>
                            </li>
                            <li class="inline-flex">
                                <a target="_blank" href="{{ config('cmsConfig.website.socmed.instagram') }}"
                                    class="btn btn-white btn-transparent leading-none p-0 group-hover:[--text-color:theme('colors.dark.400')] hover:![--text-color:white]"
                                    data-hover-effect>Instagram</a>
                            </li>
                            <li class="inline-flex">
                                <a target="_blank" href="{{ config('cmsConfig.website.socmed.youtube') }}"
                                    class="btn btn-white btn-transparent leading-none p-0 group-hover:[--text-color:theme('colors.dark.400')] hover:![--text-color:white]"
                                    data-hover-effect>Youtube</a>
                            </li>
                            <li class="inline-flex">
                                <a target="_blank" href="{{ config('cmsConfig.website.socmed.linkedin') }}"
                                    class="btn btn-white btn-transparent leading-none p-0 group-hover:[--text-color:theme('colors.dark.400')] hover:![--text-color:white]"
                                    data-hover-effect>LinkedIn</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <figure class="absolute inset-0 -z-[1] overflow-clip">
            <img src="{{ $widget_globals['contact']['module']['inquiry']['cover_src'] }}" alt=""
                class="size-full object-cover grayscale" data-parallax data-u-scale="1.25">
            <div class="absolute inset-0 bg-primary-700 mix-blend-darken"></div>
        </figure>
    </div>
    <div class="py-8 text-center">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <h6 class="text-[13px] font-mono font-bold tracking-wider | dark:text-dark-500">@lang('language_text.label.copyright')</h6>
        </div>
    </div>
</footer>

<div id="floating-btn" class="fixed bottom-0 right-0 z-40 p-3 | lg:p-1.5">
    <div class="relative">
        <button type="button" class="btn btn-icon btn-whatsapp" data-hover-effect data-toggle="dropdown">
            <svg class="icon icon-fill" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M12 1.24997C6.06296 1.24997 1.25002 6.06291 1.25002 12C1.25002 13.4809 1.54989 14.8936 2.09293 16.1794C2.23539 16.5167 2.33142 16.7446 2.39557 16.9198C2.46099 17.0984 2.47018 17.1631 2.47134 17.1797C2.47783 17.2736 2.45407 17.4013 2.29192 18.0073L1.2755 21.8061C1.20627 22.0649 1.28029 22.3409 1.46969 22.5303C1.65909 22.7197 1.93512 22.7937 2.19387 22.7245L5.99264 21.7081C6.59867 21.5459 6.72635 21.5222 6.82026 21.5287C6.83692 21.5298 6.90154 21.539 7.08019 21.6044C7.25534 21.6686 7.48326 21.7646 7.82056 21.9071C9.10634 22.4501 10.5191 22.75 12 22.75C17.9371 22.75 22.75 17.937 22.75 12C22.75 6.06291 17.9371 1.24997 12 1.24997ZM8.9729 6.24999L8.88025 6.24989C8.40058 6.24908 7.95809 6.24833 7.52291 6.44711C7.20676 6.59152 6.93775 6.83687 6.74186 7.08193C6.54597 7.32698 6.3659 7.64342 6.29467 7.98363C6.19703 8.44997 6.27755 8.8048 6.36369 9.18438L6.37558 9.23688C6.8101 11.1612 7.82592 13.048 9.38873 14.6108C10.9515 16.1737 12.8384 17.1895 14.7627 17.624L14.8152 17.6359C15.1948 17.722 15.5496 17.8025 16.0159 17.7049C16.3561 17.6337 16.6726 17.4536 16.9176 17.2577C17.1627 17.0618 17.408 16.7928 17.5525 16.4767C17.7512 16.0415 17.7505 15.599 17.7497 15.1193L17.7496 15.0267C17.7496 14.8063 17.7428 14.4352 17.5998 14.0922C17.4291 13.6824 17.0773 13.3447 16.5258 13.2582L16.5201 13.2573L16.5197 13.2573C15.8364 13.1502 15.317 13.0688 14.9496 13.0154C14.7657 12.9887 14.6131 12.9679 14.4937 12.9544C14.3955 12.9432 14.2605 12.9292 14.1475 12.9358C13.6579 12.9645 13.2686 13.163 12.967 13.3697C12.7751 13.5012 12.5665 13.6774 12.4025 13.8159C12.3381 13.8703 12.2805 13.9189 12.2336 13.9567L12.1562 14.019L12.1562 14.019C11.861 14.2567 11.7133 14.3756 11.5313 14.3719C11.3493 14.3681 11.2157 14.2512 10.9486 14.0174C10.7787 13.8687 10.6121 13.7129 10.4494 13.5502C10.2866 13.3874 10.1309 13.2209 9.98214 13.0509C9.74835 12.7839 9.63146 12.6503 9.62771 12.4683C9.62397 12.2862 9.74282 12.1386 9.98054 11.8434L10.0428 11.766C10.0807 11.719 10.1293 11.6615 10.1837 11.5971L10.1837 11.5971C10.3222 11.4331 10.4983 11.2245 10.6299 11.0326C10.8365 10.731 11.0351 10.3416 11.0638 9.85207C11.0704 9.7391 11.0564 9.60404 11.0452 9.50589C11.0316 9.38648 11.0109 9.23384 10.9842 9.04993C10.9308 8.68245 10.8493 8.16297 10.7422 7.47943L10.7413 7.47374C10.6549 6.9223 10.3172 6.5705 9.90741 6.39974C9.5644 6.25679 9.19327 6.24999 8.9729 6.24999Z"
                    fill="#141B34" />
            </svg>
        </button>
        <div class="dropdown-content absolute bottom-full right-11 w-min drop-shadow-2xl">
            <div class="min-w-64 max-w-96 bg-white rounded-md whitespace-normal" data-dropdown-content>
                <div class="p-4 bg-[#00a884] text-white rounded-md">
                    <h5 class="text-sm font-bold tracking-tight text-white">Chat With</h5>
                </div>
                <div class="py-2">
                    <ul class="flex flex-col">
                        <li class="flex">
                            <a href="https://wa.me/{{ config('cmsConfig.website.default.admin_phone') }}"
                                target="_blank"
                                class="grow flex items-center gap-4 py-2 px-4 transition-colors duration-700 ease-custom hover:bg-dark-100">
                                <figure class="relative w-11 aspect-square rounded-full bg-[#dcf8c6] shrink-0">
                                    <div class="absolute inset-0 grid place-items-center rounded-full overflow-clip">
                                        <svg class="icon icon-duo text-2xl text-[#00a884]" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.4"
                                                d="M17 13.8045C17 13.4588 17 13.286 17.052 13.132C17.2032 12.6844 17.6018 12.5108 18.0011 12.3289C18.45 12.1244 18.6744 12.0222 18.8968 12.0042C19.1493 11.9838 19.4022 12.0382 19.618 12.1593C19.9041 12.3198 20.1036 12.6249 20.3079 12.873C21.2512 14.0188 21.7229 14.5918 21.8955 15.2236C22.0348 15.7334 22.0348 16.2666 21.8955 16.7764C21.6438 17.6979 20.8485 18.4704 20.2598 19.1854C19.9587 19.5511 19.8081 19.734 19.618 19.8407C19.4022 19.9618 19.1493 20.0162 18.8968 19.9958C18.6744 19.9778 18.45 19.8756 18.0011 19.6711C17.6018 19.4892 17.2032 19.3156 17.052 18.868C17 18.714 17 18.5412 17 18.1955V13.8045Z"
                                                fill="#141B34" />
                                            <path opacity="0.4"
                                                d="M7 13.8045C7 13.3693 6.98778 12.9782 6.63591 12.6722C6.50793 12.5609 6.33825 12.4836 5.99891 12.329C5.55001 12.1246 5.32556 12.0224 5.10316 12.0044C4.43591 11.9504 4.07692 12.4058 3.69213 12.8731C2.74875 14.0189 2.27706 14.5918 2.10446 15.2236C1.96518 15.7334 1.96518 16.2666 2.10446 16.7764C2.3562 17.6979 3.15152 18.4702 3.74021 19.1852C4.11129 19.6359 4.46577 20.0472 5.10316 19.9956C5.32556 19.9776 5.55001 19.8754 5.99891 19.6709C6.33825 19.5164 6.50793 19.4391 6.63591 19.3278C6.98778 19.0218 7 18.6307 7 18.1954V13.8045Z"
                                                fill="#141B34" />
                                            <path
                                                d="M17 13.8045C17 13.4588 17 13.286 17.052 13.132C17.2032 12.6844 17.6018 12.5108 18.0011 12.3289C18.45 12.1244 18.6744 12.0222 18.8968 12.0042C19.1493 11.9838 19.4022 12.0382 19.618 12.1593C19.9041 12.3198 20.1036 12.6249 20.3079 12.873C21.2512 14.0188 21.7229 14.5918 21.8955 15.2236C22.0348 15.7334 22.0348 16.2666 21.8955 16.7764C21.6438 17.6979 20.8485 18.4704 20.2598 19.1854C19.9587 19.5511 19.8081 19.734 19.618 19.8407C19.4022 19.9618 19.1493 20.0162 18.8968 19.9958C18.6744 19.9778 18.45 19.8756 18.0011 19.6711C17.6018 19.4892 17.2032 19.3156 17.052 18.868C17 18.714 17 18.5412 17 18.1955V13.8045Z"
                                                stroke="#141B34" stroke-width="1.5" />
                                            <path d="M9.5 21C10.8807 22.3333 13.1193 22.3333 14.5 21" stroke="#141B34"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M7 13.8045C7 13.3693 6.98778 12.9782 6.63591 12.6722C6.50793 12.5609 6.33825 12.4836 5.99891 12.329C5.55001 12.1246 5.32556 12.0224 5.10316 12.0044C4.43591 11.9504 4.07692 12.4058 3.69213 12.8731C2.74875 14.0189 2.27706 14.5918 2.10446 15.2236C1.96518 15.7334 1.96518 16.2666 2.10446 16.7764C2.3562 17.6979 3.15152 18.4702 3.74021 19.1852C4.11129 19.6359 4.46577 20.0472 5.10316 19.9956C5.32556 19.9776 5.55001 19.8754 5.99891 19.6709C6.33825 19.5164 6.50793 19.4391 6.63591 19.3278C6.98778 19.0218 7 18.6307 7 18.1954V13.8045Z"
                                                stroke="#141B34" stroke-width="1.5" />
                                            <path
                                                d="M2 16V12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12L22.0001 16"
                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        {{-- <img src="./assets/images/teams/team01.webp" alt="" class="size-full object-cover"> --}}
                                    </div>
                                </figure>
                                <div class="flex flex-col">
                                    <h5 class="text-sm font-bold tracking-tight text-balance truncate text-dark-900">
                                        {{ config('cmsConfig.website.default.admin_name') }}</h5>
                                    <h6 class="text-[11px] text-dark-400 truncate">Support</h6>
                                </div>
                            </a>
                        </li>
                        <li class="flex">
                            <a href="https://wa.me/{{ config('cmsConfig.website.default.admin_phone_2') }}"
                                target="_blank"
                                class="grow flex items-center gap-4 py-2 px-4 transition-colors duration-700 ease-custom hover:bg-dark-100">
                                <figure class="relative w-11 aspect-square rounded-full bg-[#dcf8c6] shrink-0">
                                    <div class="absolute inset-0 grid place-items-center rounded-full overflow-clip">
                                        <svg class="icon icon-duo text-2xl text-[#00a884]" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.4"
                                                d="M17 13.8045C17 13.4588 17 13.286 17.052 13.132C17.2032 12.6844 17.6018 12.5108 18.0011 12.3289C18.45 12.1244 18.6744 12.0222 18.8968 12.0042C19.1493 11.9838 19.4022 12.0382 19.618 12.1593C19.9041 12.3198 20.1036 12.6249 20.3079 12.873C21.2512 14.0188 21.7229 14.5918 21.8955 15.2236C22.0348 15.7334 22.0348 16.2666 21.8955 16.7764C21.6438 17.6979 20.8485 18.4704 20.2598 19.1854C19.9587 19.5511 19.8081 19.734 19.618 19.8407C19.4022 19.9618 19.1493 20.0162 18.8968 19.9958C18.6744 19.9778 18.45 19.8756 18.0011 19.6711C17.6018 19.4892 17.2032 19.3156 17.052 18.868C17 18.714 17 18.5412 17 18.1955V13.8045Z"
                                                fill="#141B34" />
                                            <path opacity="0.4"
                                                d="M7 13.8045C7 13.3693 6.98778 12.9782 6.63591 12.6722C6.50793 12.5609 6.33825 12.4836 5.99891 12.329C5.55001 12.1246 5.32556 12.0224 5.10316 12.0044C4.43591 11.9504 4.07692 12.4058 3.69213 12.8731C2.74875 14.0189 2.27706 14.5918 2.10446 15.2236C1.96518 15.7334 1.96518 16.2666 2.10446 16.7764C2.3562 17.6979 3.15152 18.4702 3.74021 19.1852C4.11129 19.6359 4.46577 20.0472 5.10316 19.9956C5.32556 19.9776 5.55001 19.8754 5.99891 19.6709C6.33825 19.5164 6.50793 19.4391 6.63591 19.3278C6.98778 19.0218 7 18.6307 7 18.1954V13.8045Z"
                                                fill="#141B34" />
                                            <path
                                                d="M17 13.8045C17 13.4588 17 13.286 17.052 13.132C17.2032 12.6844 17.6018 12.5108 18.0011 12.3289C18.45 12.1244 18.6744 12.0222 18.8968 12.0042C19.1493 11.9838 19.4022 12.0382 19.618 12.1593C19.9041 12.3198 20.1036 12.6249 20.3079 12.873C21.2512 14.0188 21.7229 14.5918 21.8955 15.2236C22.0348 15.7334 22.0348 16.2666 21.8955 16.7764C21.6438 17.6979 20.8485 18.4704 20.2598 19.1854C19.9587 19.5511 19.8081 19.734 19.618 19.8407C19.4022 19.9618 19.1493 20.0162 18.8968 19.9958C18.6744 19.9778 18.45 19.8756 18.0011 19.6711C17.6018 19.4892 17.2032 19.3156 17.052 18.868C17 18.714 17 18.5412 17 18.1955V13.8045Z"
                                                stroke="#141B34" stroke-width="1.5" />
                                            <path d="M9.5 21C10.8807 22.3333 13.1193 22.3333 14.5 21" stroke="#141B34"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M7 13.8045C7 13.3693 6.98778 12.9782 6.63591 12.6722C6.50793 12.5609 6.33825 12.4836 5.99891 12.329C5.55001 12.1246 5.32556 12.0224 5.10316 12.0044C4.43591 11.9504 4.07692 12.4058 3.69213 12.8731C2.74875 14.0189 2.27706 14.5918 2.10446 15.2236C1.96518 15.7334 1.96518 16.2666 2.10446 16.7764C2.3562 17.6979 3.15152 18.4702 3.74021 19.1852C4.11129 19.6359 4.46577 20.0472 5.10316 19.9956C5.32556 19.9776 5.55001 19.8754 5.99891 19.6709C6.33825 19.5164 6.50793 19.4391 6.63591 19.3278C6.98778 19.0218 7 18.6307 7 18.1954V13.8045Z"
                                                stroke="#141B34" stroke-width="1.5" />
                                            <path
                                                d="M2 16V12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12L22.0001 16"
                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        <!-- <img src="./assets/images/teams/team01.webp" alt="" class="size-full object-cover"> -->
                                    </div>
                                </figure>
                                <div class="flex flex-col">
                                    <h5 class="text-sm font-bold tracking-tight text-balance truncate text-dark-900">
                                        {{ config('cmsConfig.website.default.admin_name_2') }}</h5>
                                    <h6 class="text-[11px] text-dark-400 truncate">Support</h6>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
