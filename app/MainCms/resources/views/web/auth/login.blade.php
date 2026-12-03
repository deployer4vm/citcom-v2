@extends('layouts.web.layout')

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
                                <h6 class="text-[13px] font-mono font-bold tracking-wider"> @lang('auth.login.name')</h6>
                            </div>
                        </div>
                        <div class="grid-item col-span-full text-center | lg:col-span-8">
                            <h1
                                class="font-title font-semibold tracking-tight uppercase text-balance leading-none [--fix-size:theme('fontSize.4xl')] | max-2xl:[--font-size:72]">
                                Login to C-Level IT Community.</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute isolate inset-0 overflow-x-clip -z-[1] bg-dark-100 | dark:bg-dark-900">
            <div class="absolute inset-0 !flex justify-center !overflow-visible" data-parallax data-u-speed="3"
                data-u-wrapper-class="!overflow-visible">
                <div class="relative size-min -translate-y-1/2 opacity-40 shrink-0 | lg:-translate-y-2/3 lg:opacity-70">
                    <div
                        class="aspect-square rounded-full w-[clamp(24rem,640/1440*100vw,640/1440*100vw)] bg-[conic-gradient(theme('colors.primary.500'),theme('colors.red.500'),theme('colors.orange.400'),theme('colors.primary.500'))] [animation-duration:5000ms] blur-3xl shrink-0 animate-spin | lg:blur-[8rem]">
                    </div>
                </div>
            </div>
            <div
                class="absolute inset-0 bg-noise mix-blend-overlay [mask-image:linear-gradient(black,rgba(0,0,0,0.7),transparent)]">
            </div>
        </div>
        <!-- <div class="relative isolate -z-[1] | lg:mx-1.5" data-scheme="dark">
                            <figure class="relative isolate aspect-square rounded-md overflow-clip | lg:aspect-[21/8]">
                                <img src="./assets/images/thumbnails/img07.webp" alt="" class="size-full object-cover" data-parallax data-u-scale="1.25">
                            </figure>
                        </div> -->
    </section>

    <section class="relative py-16 | lg:py-20">
        <div class="max-w-screen-2xl mx-auto px-3 | lg:px-8 | 2xl:px-0">
            <form action="{{ route('login.fe') }}" method="POST">
                @csrf

                @if ($data['faileds'] >= config('cmsConfig.module.user.auth.login_lock.total_warning'))
                    <!-- alert failed -->
                    <div class="alert alert-warning alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        @lang('auth.alert.lock_warning', [
                            'attr_failed' => $data['faileds'],
                            'attr_failed_def' => config('cmsConfig.module.user.auth.login_lock.total'),
                            'attr_hour' => config('cmsConfig.module.user.auth.login_lock.time'),
                        ])
                    </div>
                @endif

                <div class="grid gap-y-8 gap-4 | lg:grid-cols-12">
                    <div class="grid-item col-span-full | lg:col-span-4 lg:col-start-3">
                        <div class="relative pt-2">
                            <label class="c-label">@lang('auth.login.form.input_caption.username')</label>
                            <input type="text" class="c-input @error('username') is-invalid @enderror" name="username"
                                value="{{ old('username') }}" placeholder="@lang('auth.login.form.input_description.username')">
                            <!-- <div class="text-xs text-dark-400 mt-2">Please fill out this field</div> -->
                        </div>
                        @include('components.field-error', ['field' => 'username'])
                    </div>
                    <div class="grid-item col-span-full | lg:col-span-4">
                        <div class="relative pt-2">
                            <label class="c-label"> @lang('auth.login.form.input_caption.password')</label>
                            <input type="password" class="c-input pr-12 @error('password') is-invalid @enderror"
                                name="password" placeholder="@lang('auth.login.form.input_description.password')">
                            <button type="button"
                                class="toggle-pass btn btn-transparent p-0 absolute top-6 right-0">Show</button>
                            <!-- <div class="text-xs text-dark-400 mt-2">Please fill out this field</div> -->
                        </div>
                        @include('components.field-error', ['field' => 'password'])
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

                    {{-- <div class="form-group row">
                        @if (config('cmsConfig.module.user.auth.remember_me'))
                            <div class="col-md-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input form-check-input" name="remember"
                                        id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="custom-control-label form-check-label" for="remember">
                                        @lang('auth.login.form.input_caption.remember_me')
                                    </label>
                                </div>
                            </div>
                        @endif
                    </div> --}}

                    <div class="grid-item col-span-full text-center | lg:col-span-4 lg:col-start-5">
                        <button type="submit" class="w-full btn btn-dark | lg:mt-8 | dark:btn-white" data-hover-effect>
                            @lang('auth.login.form.action.signin')
                        </button>
                    </div>
                    @if (config('cmsConfig.module.user.auth.forgot_password'))
                        <div class="grid-item col-span-full | lg:col-span-4 lg:col-start-5">
                            <div class="flex justify-center">
                                <a href="{{ route('password.email') }}" class="link"> @lang('auth.login.label.forgot_password')</a>
                            </div>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </section>
@endsection

@section('jsbody')
    <script>
        // toggle password
        $(".toggle-pass").click(function() {
            $(".toggle-pass").toggleClass("looked");

            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
                input.attr("type", "text");
                $(this).attr('title', '@lang('user.label.hide_password')');
            } else {
                input.attr("type", "password");
                $(this).attr('title', '@lang('user.label.show_password')');
            }
        });
    </script>

    @include('components.toastr')
@endsection
