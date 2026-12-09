@php
    $headerUser = auth()->user();
    $dashboardUrl = $headerUser
        ? route($headerUser->hasRole(config('cmsConfig.module.user.auth.role_backend')) ? 'dashboard' : 'dashboard.fe')
        : null;
@endphp
<header id="section-header" class="fixed top-0 inset-x-0 z-50">
    <nav id="nav-header" class="py-3 | lg:py-6 | 2xl:py-8">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <div class="relative flex items-center justify-between z-10">
                <div class="inline-flex items-center gap-3 | lg:gap-6">
                    <a href="{{ route('home') }}" id="brand-header" class="flex items-center gap-12">
                        <div class="flex items-center gap-3">
                            <div class="w-9 aspect-square shrink-0 | lg:w-11">
                                <svg class="size-full" viewBox="0 0 50 50" enable-background="new 0 0 50 50"
                                    xml:space="preserve">
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#BA53D3"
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
                                <svg class="h-full w-auto [&>*]:fill-dark-900 [.is-dark_&>*]:fill-white [&>*]:transition-colors [&>*]:duration-700 [&>*]:ease-custom [.is-open-menu_&>*]:fill-dark-900 | dark:[&>*]:!fill-white"
                                    viewBox="0 0 246 50">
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
                    <button id="toggle-scheme" type="button" class="w-7 aspect-square dark:-rotate-180">
                        <div class="size-full bg-dark-100 rounded-full p-1 | dark:bg-dark-900">
                            <div class="relative isolate size-full rounded-full overflow-clip p-1">
                                <div class="absolute w-1/2 left-0 inset-y-0 bg-dark-100 -z-[1] | dark:bg-dark-900">
                                </div>
                                <div class="absolute w-1/2 right-0 inset-y-0 bg-dark-900 -z-[1] | dark:bg-dark-100">
                                </div>
                                <div class="relative isolate size-full rounded-full overflow-clip">
                                    <div class="absolute w-1/2 left-0 inset-y-0 bg-dark-900 -z-[1] | dark:bg-dark-100">
                                    </div>
                                    <div class="absolute w-1/2 right-0 inset-y-0 bg-dark-100 -z-[1] | dark:bg-dark-900">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </button>
                </div>
                <div class="absolute inset-0 size-min m-auto hidden | lg:block">
                    <div class="p-1 rounded-md bg-dark-900/50 backdrop-blur">
                        <ul id="nav-header-menu" class="flex flex-nowrap items-center group">
                            @foreach ($menu['header']['menu'] as $header)
                                <li
                                    class="nav-header-item relative inline-flex items-center {{ $header['active'] == true ? 'is-active' : '' }}">
                                    <a href="{{ $header['route'] }}"
                                        class="btn btn-white btn-transparent group-hover:[--text-color:theme('colors.white/0.5')] hover:![--text-color:white] [.is-active_&]:![--text-color:white]"
                                        data-hover-effect>{{ $header['title'] }}</a>
                                </li>
                            @endforeach
                            <li id="nav-line-marker" class="absolute bottom-0 w-12 h-0.5 bg-primary-500"></li>
                        </ul>
                    </div>
                </div>
                <div class="p-1 rounded-md bg-dark-900/50 backdrop-blur items-center hidden | lg:flex">
                    <div class="flex items-center px-5 gap-4 border-r border-white/30">
                        @foreach ($languages as $lang)
                            <a href="{{ $lang['url_switcher'] }}"
                                class="text-[13px] font-mono font-bold tracking-wider text-white/50 [&.is-active]:text-white {{ $lang['locale'] == App::getLocale() ? 'is-active' : '' }}"
                                data-hover-effect>{{ $lang['name_short'] }}</a>
                        @endforeach
                    </div>
                    @if ($headerUser)
                    <a href="{{ $dashboardUrl }}" class="btn btn-primary" title="{{ $headerUser->name }}" aria-label="Dashboard for {{ $headerUser->name }}">
                        <span class="truncate" style="max-width: clamp(6rem, 12vw, 14rem);">{{ $headerUser->name }}</span>
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-white btn-transparent" data-hover-effect>Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary" data-hover-effect>
                        Register
                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.98267 13.059L5 17.0295L8.98267 21M19 3V16.9102C19 16.9655 18.955 17.0295 18.8995 17.0295H5.35254"
                                stroke="#141B34" stroke-width="1.5" />
                        </svg>
                    </a>
                    @endif
                </div>
                <div class="p-1 rounded-md bg-dark-900/50 backdrop-blur flex items-center gap-1 | lg:hidden">
                    @if ($headerUser)
                    <a href="{{ $dashboardUrl }}" class="btn btn-sm btn-white btn-transparent" title="{{ $headerUser->name }}" aria-label="Dashboard for {{ $headerUser->name }}" style="padding-inline: .5rem;">
                        <span class="truncate" style="max-width: clamp(3rem, 20vw, 8rem);">{{ $headerUser->name }}</span>
                    </a>
                    @else
                    <a href="{{ route('register') }}" class="btn btn-sm btn-icon btn-white btn-transparent"
                        data-hover-effect>
                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.78256 17.1112C6.68218 17.743 3.79706 19.0331 5.55429 20.6474C6.41269 21.436 7.36872 22 8.57068 22H15.4293C16.6313 22 17.5873 21.436 18.4457 20.6474C20.2029 19.0331 17.3178 17.743 16.2174 17.1112C13.6371 15.6296 10.3629 15.6296 7.78256 17.1112Z"
                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M15.5 10C15.5 11.933 13.933 13.5 12 13.5C10.067 13.5 8.5 11.933 8.5 10C8.5 8.067 10.067 6.5 12 6.5C13.933 6.5 15.5 8.067 15.5 10Z"
                                stroke="#141B34" stroke-width="1.5" />
                            <path
                                d="M2.854 16C2.30501 14.7664 2 13.401 2 11.9646C2 6.46129 6.47715 2 12 2C17.5228 2 22 6.46129 22 11.9646C22 13.401 21.695 14.7664 21.146 16"
                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </a>
                    @endif
                    <button type="button" id="burger-menu" class="btn btn-sm btn-icon btn-primary">
                        <div
                            class="w-full grid space-y-1 px-2.5 transition-all duration-700 ease-custom [.is-open-menu_&]:-space-y-px">
                            <div
                                class="h-px bg-white origin-center transition-transform duration-700 ease-custom [.is-open-menu_&]:rotate-45">
                            </div>
                            <div
                                class="h-px bg-white origin-center transition-transform duration-700 ease-custom [.is-open-menu_&]:-rotate-45">
                            </div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    <nav id="mobile-menu"
        class="fixed inset-0 bg-dark-100 flex flex-col pt-[var(--space-header)] | lg:hidden | dark:bg-dark-900">
        <div class="grow flex flex-col px-3 overflow-auto">
            <div class="grow flex flex-col justify-end py-6 shrink-0">
                <div class="inline-flex items-baseline gap-4 mb-8">
                    <div class="w-1.5 aspect-square bg-primary-500 shrink-0"></div>
                    <h6 class="text-[13px] font-mono font-bold tracking-wider">Menu</h6>
                </div>
                <ul class="flex flex-col gap-1">
                    @foreach ($menu['header']['menu'] as $header)
                        <li class="inline-flex">
                            <a href="{{ $header['route'] }}"
                                class="inline-flex items-center [&.is-active]:text-primary-500 {{ $header['active'] == true ? 'is-active' : '' }}">
                                <span
                                    class="text-5xl font-title font-semibold tracking-tight leading-[0.9] text-balance uppercase">{{ $header['title'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="flex flex-col justify-end py-6 shrink-0">
                <ul class="flex flex-col gap-1">
                    @if ($headerUser)
                    <li class="inline-flex">
                        <a href="{{ $dashboardUrl }}" class="inline-flex items-center" aria-label="Dashboard for {{ $headerUser->name }}">
                            <span class="text-5xl font-title font-semibold tracking-tight leading-[0.9] break-words" style="min-width: 0;">{{ $headerUser->name }}</span>
                        </a>
                    </li>
                    @else
                    <li class="inline-flex">
                        <a href="{{ route('login') }}" class="inline-flex items-center [&.is-active]:text-primary-500">
                            <span
                                class="text-5xl font-title font-semibold tracking-tight leading-[0.9] text-balance uppercase">Login</span>
                        </a>
                    </li>
                    <li class="inline-flex">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center [&.is-active]:text-primary-500">
                            <span
                                class="text-5xl font-title font-semibold tracking-tight leading-[0.9] text-balance uppercase">Register</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
            <div
                class="flex items-center justify-between py-4 my-2 border-y border-black/30 shrink-0 | dark:border-white/30">
                <h6 class="font-mono font-bold tracking-wider text-balance">Language</h6>
                <div class="flex gap-1.5">
                    @foreach ($languages as $lang)
                        <a href="{{ $lang['url_switcher'] }}"
                            class="btn btn-sm btn-icon btn-dark btn-outline !text-xs [&.is-active]:!btn-primary [&.is-active]:ring-transparent [&.is-active]:[--bg-hover:transparent] | dark:btn-white {{ $lang['locale'] == App::getLocale() ? 'is-active' : '' }}"
                            data-hover-effect>{{ $lang['name_short'] }}</a>
                    @endforeach

                </div>
            </div>
            <div class="pt-6 pb-3 shrink-0">
                <div class="grid gap-4 grid-cols-2">
                    <div class="grid-item">
                        <h6 class="font-mono font-bold tracking-wider text-balance">@lang('language_text.label.copyright')</h6>
                    </div>
                    <div class="grid-item text-end">
                        <a href="{{ route('inquiry.read.' . $widget_globals['contact']['module']['inquiry']['slug']) }}"
                            class="inline-flex items-center group">
                            <div class="btn btn-sm | dark:[--text-color:white]" data-hover-effect>@lang('language_text.label.contact_us')
                            </div>
                            <div class="btn btn-sm btn-icon btn-primary" data-hover-effect>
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
        </div>
    </nav>
</header>
