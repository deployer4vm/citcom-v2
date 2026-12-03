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

@section('jshead')
    {!! $recaptcha ? htmlScriptTagJsApi() : '' !!}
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
                                    {{ $widget_globals['contact']->fieldLang()['title'] }}</h6>
                            </div>
                        </div>
                        <div class="grid-item col-span-full text-center | lg:col-span-8">
                            @if (session('success'))
                                <div class="max-w-screen-sm mx-auto mb-8">
                                    <div class="alert alert-primary">
                                        <div class="alert-content">
                                            <h5 class="alert-title"></h5>
                                            {!! $data['read']->fieldLang()['after_body'] !!}
                                        </div>
                                        <div class="alert-icon">
                                            <svg class="icon icon-fill" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.4"
                                                    d="M12 22.75C6.06294 22.75 1.25 17.9371 1.25 12C1.25 6.06294 6.06294 1.25 12 1.25C17.9371 1.25 22.75 6.06294 22.75 12C22.75 17.9371 17.9371 22.75 12 22.75Z"
                                                    fill="#141B34" />
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M16.7372 9.67573C17.1103 9.26861 17.0828 8.63604 16.6757 8.26285C16.2686 7.88966 15.636 7.91716 15.2628 8.32428L10.4686 13.5544L8.70711 11.7929C8.31658 11.4024 7.68342 11.4024 7.29289 11.7929C6.90237 12.1834 6.90237 12.8166 7.29289 13.2071L9.79289 15.7071C9.98576 15.9 10.249 16.0057 10.5217 15.9998C10.7944 15.9938 11.0528 15.8768 11.2372 15.6757L16.7372 9.67573Z"
                                                    fill="#141B34" />
                                            </svg>
                                        </div>
                                        <div class="alert-close">
                                            <button type="button" class="btn btn-xs btn-icon btn-dark | dark:btn-white"
                                                id="closeButton" data-nav-hover>
                                                <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M19.0005 4.99988L5.00045 18.9999M5.00045 4.99988L19.0005 18.9999"
                                                        stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <h1
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none [--fix-size:theme('fontSize.4xl')] | max-2xl:[--font-size:72]">
                                {!! $widget_globals['contact']->fieldLang()['description'] !!}</h1>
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
            <div class="grid gap-16 | lg:grid-cols-12">
                <div class="grid-item col-span-full text-center | lg:col-span-3 lg:text-start">
                    <p class="text-balance mb-8 | lg:mb-16">{!! $data['read']->fieldLang()['body'] !!}</p>
                    <div class="flex flex-col gap-2">
                        <h4 class="m-0 font-title font-semibold"><a
                                href="tel:{{ config('cmsConfig.website.default.phone') }}"
                                class="">{{ config('cmsConfig.website.default.phone') }}</a></h4>
                        <h4 class="m-0 font-title font-semibold text-primary-500"><a
                                href="mailto:{{ config('cmsConfig.website.default.email') }}"
                                class="">{{ config('cmsConfig.website.default.email') }}</a></h4>
                    </div>
                </div>
                <div class="grid-item col-span-full | lg:col-span-8 lg:col-start-5">
                    <form class="inquiry" action="{{ route('inquiry.submit', ['id' => $data['read']['id']]) }}"
                        method="POST">
                        @csrf
                        <div class="grid gap-y-8 gap-4 | lg:grid-cols-8">
                            @foreach ($data['fields'] as $field)
                                <div
                                    class="grid-item col-span-full {{ $field->data_type['form_control'] == 'text' ? ' | lg:col-span-4' : '' }}">
                                    <div class="relative pt-2">
                                        <label class="c-label"
                                            for="{{ $field->name }}">{{ $field->fieldLang()['label'] }}</label>
                                        @if ($field->data_type['form_control'] == 'text')
                                            <input class="c-input @error($field->name) is-invalid @enderror"
                                                id="{{ $field->name }}" name="{{ $field->name }}"
                                                {{ $field->properties['attribute'] }}
                                                type="{{ $field->data_type['form_type'] }}"
                                                value="{{ old($field->name) }}"
                                                placeholder="{{ $field->fieldLang()['placeholder'] }}">
                                        @else
                                            <textarea id="{{ $field->name }}" name="{{ $field->name }}"
                                                class="c-textarea @error($field->name) is-invalid @enderror" type="text" rows="3"
                                                value="{{ old($field->name) }}" placeholder="{{ $field->fieldLang()['placeholder'] }}"></textarea>
                                        @endif
                                        @error($field->name)
                                            <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div
                            class="flex flex-col gap-4 mt-16 text-center | lg:flex-row lg:items-center lg:justify-between lg:text-start">
                            <p class="mb-0">By submitting this form I accept the <a
                                    href="{{ route('page.read.privacy-policy') }}" target="_blank" class="link">Privacy
                                    Policy</a> of this site.</p>
                            <button type="submit" class="btn btn-dark | dark:btn-white" data-hover-effect>
                                Send a Message
                                <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34" stroke-width="1.5" />
                                </svg>
                            </button>
                        </div>
                    </form>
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
    <script>
        var closeButton = document.getElementById('closeButton');

        closeButton.addEventListener('click', function() {
            var alertDiv = closeButton.closest('.alert');
            alertDiv.style.display = 'none';
        });
    </script>
@endsection
