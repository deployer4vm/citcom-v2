{{-- default halaman, sesuaikan berdasarkan kebutuhan (frontend) --}}
@extends('layouts.web.layout')

@section('styles')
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

    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/select2/select2.css') }}">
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
                                <h6 class="text-[13px] font-mono font-bold tracking-wider">@lang('auth.register.name')</h6>
                            </div>
                        </div>
                        <div class="grid-item col-span-full text-center | lg:col-span-8">
                            <!--ALERT-->
                            @if (session()->has('success'))
                                <div class="max-w-screen-sm mx-auto mb-8">
                                    <div class="alert alert-primary">
                                        <div class="alert-content">
                                            <h5 class="alert-title">Register Successfull</h5>
                                            @lang('language_text.alert.register_success')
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
                            @if ($errors->any())
                                <div class="max-w-screen-sm mx-auto mb-8">
                                    <div class="alert alert-danger">
                                        <div class="alert-content">
                                            <h5 class="alert-title">Failed</h5>
                                            @lang('language_text.alert.register_failed')
                                        </div>
                                        <div class="alert-icon">
                                            <svg class="icon icon-fill" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.4"
                                                    d="M2 12C2 17.9371 6.81294 22.75 12.75 22.75C18.6871 22.75 23.5 17.9371 23.5 12C23.5 6.06294 18.6871 1.25 12.75 1.25C6.81294 1.25 2 6.06294 2 12Z"
                                                    fill="#141B34" />
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M16.4571 8.29292C16.8476 8.68345 16.8476 9.31662 16.4571 9.70713L14.1641 12L16.4571 14.2929C16.8476 14.6834 16.8476 15.3165 16.4571 15.7071C16.0666 16.0976 15.4335 16.0976 15.0429 15.7071L12.7498 13.4142L10.4571 15.7067C10.0665 16.0972 9.43338 16.0972 9.04287 15.7067C8.65236 15.3162 8.65238 14.683 9.04292 14.2925L11.3355 12L9.04292 9.70752C8.65238 9.31701 8.65236 8.68385 9.04287 8.29331C9.43338 7.90277 10.0665 7.90275 10.4571 8.29326L12.7498 10.5858L15.0429 8.29287C15.4335 7.90236 16.0666 7.90238 16.4571 8.29292Z"
                                                    fill="#141B34" />
                                            </svg>
                                        </div>
                                        <div class="alert-close">
                                            <button type="button" class="btn btn-xs btn-icon btn-dark | dark:btn-white"
                                                data-nav-hover id="closeButton">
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
                                @lang('auth.register.description')</h1>
                        </div>
                        <div class="grid-item col-span-full text-center | lg:col-span-6 lg:col-start-4">
                            <article class="text-balance">
                                @lang('language_text.label.short_message_register')
                            </article>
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

    {{-- @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <form class="form-box" action="{{ route('register') }}" method="POST">
                @csrf
                <div class="grid gap-y-8 gap-4 | lg:grid-cols-12">
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.company_name')*</label>
                            <input type="text" name="company_name" value="{{ old('company_name') }}"
                                class="c-input @error('company_name') is-invalid @enderror" placeholder="@lang('member.form.input_description.company_name')">
                            @error('company_name')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.company_type')*</label>
                            <select name="company_type" class="js-select @error('company_type') is-invalid @enderror">
                                <option value="" selected disabled>-- Select --
                                </option>
                                @foreach (config('cmsConfig.module.member.company_type') as $item)
                                    <option value="{{ $item }}"
                                        {{ old('company_type') == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_type')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.business_cores')*</label>
                            <select name="industry_id" class="js-select @error('industry_id') is-invalid @enderror">
                                <option value="" selected disabled>-- Select --
                                </option>
                                @foreach ($data['industries'] as $item)
                                    <option value="{{ $item['id'] }}"
                                        {{ old('industry_id') == $item['id'] ? 'selected' : '' }}>
                                        {!! $item->fieldLang()['name'] !!}
                                    </option>
                                @endforeach
                            </select>
                            @error('industry_id')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.province_id')*</label>
                            <select name="province_id" id="province_id"
                                class="js-select @error('province_id') is-invalid @enderror">
                                <option value="" selected disabled>-- Select --
                                </option>
                                @foreach ($data['provinces'] as $item)
                                    <option value="{{ $item['id'] }}" data-id={{ $item['id'] }}
                                        {{ old('province_id') == $item['id'] ? 'selected' : '' }}>
                                        {!! $item['name'] !!}
                                    </option>
                                @endforeach
                            </select>
                            @error('province_id')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.city_id')*</label>
                            <select name="city_id" id="city_id"
                                class="js-select @error('city_id') is-invalid @enderror">
                                <option value="">-- Select City --</option>
                            </select>
                            @error('city_id')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.company_address')</label>
                            <textarea class="c-textarea" rows="2" placeholder="Enter your Company Address" name="company_address">{{ old('company_address') }}</textarea>
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.company_website')*</label>
                            <input type="text" name="company_website" value="{{ old('company_website') }}"
                                class="c-input @error('company_website') is-invalid @enderror"
                                placeholder="@lang('member.form.input_description.company_website')">
                            @error('company_website')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.year_start')*</label>
                            <input type="text" name="year_start" value="{{ old('year_start') }}"
                                class="c-input @error('year_start') is-invalid @enderror"
                                placeholder="@lang('member.form.input_description.year_start')">
                            @error('year_start')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.number_of_employees')</label>
                            <select name="number_of_employees" class="js-select">
                                <option value="" selected>-- @lang('global.label.select') --</option>
                                @foreach (config('cmsConfig.module.member.employees_count') as $key => $item)
                                    <option value="{{ $key }}"
                                        {{ !isset($data['member']) ? (old('number_of_employees') == $key ? 'selected' : '') : (old('number_of_employees', $data['member']['number_of_employees']) == $key ? 'selected' : '') }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.url_compro')</label>
                            <input type="text" name="url_compro" value="{{ old('url_compro') }}" class="c-input"
                                placeholder="@lang('member.form.input_description.url_compro')">
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.c_level_name')*</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="c-input @error('name') is-invalid @enderror" placeholder="@lang('member.form.input_description.c_level_name')">
                            @error('name')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.c_level_email')*</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="c-input @error('email') is-invalid @enderror" placeholder="@lang('member.form.input_description.c_level_email')">
                            @error('email')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('member.data.field_name.c_level_phone')*</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="c-input @error('phone') is-invalid @enderror" placeholder="@lang('member.form.input_description.c_level_phone')">
                            @error('phone')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('auth.register.form.input_caption.username')*</label>
                            <input type="text" name="username" value="{{ old('username') }}"
                                class="c-input @error('username') is-invalid @enderror" placeholder="@lang('auth.register.form.input_caption.username')">
                            <div class="text-xs text-dark-400  mt-2">Username Min 5 character</div>
                            @error('username')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('auth.register.form.input_caption.password')*</label>
                            <input type="password" class="c-input @error('password') is-invalid @enderror"
                                name="password" value="{{ old('password') }}" placeholder="@lang('auth.register.form.input_description.password')">
                            <button type="button"
                                class="toggle-pass btn btn-transparent p-0 absolute top-6 right-0">Show</button>
                            <div class="text-xs text-dark-400  mt-2">Password must contain at least 1 uppercase & lowercase
                                letters, numbers & characters(!@$#%). Min 6 character. Example: adMin123#</div>
                            @error('password')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('auth.register.form.input_caption.password_confirmation')*</label>
                            <input type="password" class="c-input @error('password_confirmation') is-invalid @enderror"
                                name="password_confirmation" placeholder="@lang('auth.register.form.input_description.password_confirmation')">
                            <button type="button"
                                class="toggle-pass btn btn-transparent p-0 absolute top-6 right-0">Show</button>
                            @error('password_confirmation')
                                <div class="text-xs text-red-500 mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- recaptcha -->
                @if ($recaptcha)
                    <div class="form-group">
                        {!! htmlFormSnippet() !!}
                        @error('g-recaptcha-response')
                            <label class="error jquery-validation-error small form-text invalid-feedback">
                                {!! $message !!}
                            </label>
                        @enderror
                    </div>
                @endif

                <div
                    class="flex flex-col gap-4 mt-16 text-center | lg:flex-row lg:items-center lg:justify-between lg:text-start">
                    <p class="mb-0">By Clicking Register, you agree to our <a
                            href="{{ route('page.read.terms-conditions') }}" target="_blank" class="link">Terms &
                            Conditions</a> and <a href="{{ route('page.read.privacy-policy') }}" target="_blank"
                            class="link">Privacy Policy</a>.</p>
                    <button type="submit" class="btn btn-dark | dark:btn-white" data-hover-effect>
                        Register Now
                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12L19.5715 12M15.0001 17L20 12L15 7" stroke="#141B34" stroke-width="1.5" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/template/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>
    <script>
        $(window).on('load', function() {
            $('.js-select').each(function() {
                $(this).select2({
                    placeholder: '',
                    minimumResultsForSearch: Infinity,
                    dropdownParent: $(this).parent()
                })

                $(this).on('select2:select', () => {
                    $(this).parent().addClass('is-focus');
                })

                $(this).on('select2:unselect', () => {
                    $(this).parent().removeClass('is-focus');
                })

                // Optionally add attribute when the dropdown is opened
                $(this).on('select2:open', function() {
                    setTimeout(function() {
                        $('.select2-results__option').attr('data-lenis-prevent', 'true')
                    }, 0)
                })

                setTimeout(() => {
                    var selec2tVal = $(this).find('option:selected').val().length
                    if (selec2tVal > 0) {
                        $(this).parent().addClass('is-focus')
                    }
                }, 300)
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            const oldCity =
                "{{ old('city_id') }}";

            $("#province_id").change(function() {
                const provinceId = $(this).val();
                const oldDataId = localStorage.getItem("oldIdProvince");

                localStorage.setItem("oldIdProvince", provinceId);

                if (provinceId) {
                    $.ajax({
                        url: "/city/" + provinceId,
                        method: "GET",
                        success: function(data) {
                            let cityOptions = '<option value="">-- Select City --</option>';

                            $.each(data, function(index, value) {
                                cityOptions +=
                                    `<option value="${value.id}" data-id="${value.id}">${value.name}</option>`;
                            });

                            $("#city_id").html(cityOptions).val(oldCity).trigger(
                                'change');

                            $("#city_id").select2({
                                placeholder: '',
                                minimumResultsForSearch: Infinity,
                                dropdownParent: $("#city_id").parent()
                            });

                            if (oldCity) {
                                $("#city_id").val(oldCity).trigger(
                                    'change.select2');
                            }
                        }
                    });
                } else {
                    $("#city_id").html('<option value="">-- Select City --</option>');
                    $("#city_id").val(null).trigger('change');
                }
            });

            if (oldCity) {
                const selectedProvince = $("#province_id").val();
                if (selectedProvince) {
                    $("#province_id").trigger("change");
                }
            }
        });

        var closeButton = document.getElementById('closeButton');

        closeButton.addEventListener('click', function() {
            var alertDiv = closeButton.closest('.alert');
            alertDiv.style.display = 'none';
        });
    </script>

    @include('components.toastr')
@endsection
