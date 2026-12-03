@extends('apps.features.config.form')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('componen-content')
    <form class="m-form m-form--fit m-form--label-align-right"
        action="{{ route('feature.config.update', ['group' => 'default']) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-body">
            @isset($data['config']['default']['logo'])
                {{-- logo --}}
                <div class="form-group">
                    <label class="form-label">{{ $data['config']['default']['logo']['name'] }}</label>
                    <div class="media align-items-center">
                        <a href="{{ config('cmsConfig.website.default.logo') }}" data-fancybox="gallery">
                            <img src="{{ config('cmsConfig.website.default.logo') }}" alt="Logo" title="Logo"
                                class="d-block ui-w-80">
                        </a>
                        <div class="media-body ml-3">
                            <div class="custom-file">
                                <input type="hidden" name="old_logo" value="{{ $data['config']['default']['logo']['value'] }}">
                                <input type="file" class="custom-file-input" id="customFileImage" lang="en"
                                    name="logo">
                                <label class="custom-file-label btn-main" for="customFileImage">
                                    @lang('global.label.browse')
                                </label>
                            </div>
                            @include('components.field-error', ['field' => 'logo'])
                            <small class="form-text">
                                @lang('global.label.allowed') :
                                <strong>{{ Str::upper(config('cmsConfig.system.file.config.logo.mimes')) }}</strong>.
                                @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.config.logo.pixel') }}</strong>.
                                @lang('global.label.max_size') : <strong id="size_logo"></strong>.
                            </small>
                        </div>
                        @if ($data['config']['default']['logo']['value'])
                            <button type="button" class="ml-2 btn icon-btn btn-danger mb-4 swal-delete-file"
                                title="@lang('global.button.delete_attribute', [
                                    'attribute' => 'File',
                                ])" data-id="{{ $data['config']['default']['logo']['id'] }}">
                                <i class="fi fi-rr-cross-small"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endisset
            @isset($data['config']['default']['logo_small'])
                {{-- logo small --}}
                <div class="form-group">
                    <label class="form-label">{{ $data['config']['default']['logo_small']['name'] }}</label>
                    <div class="media align-items-center">
                        <a href="{{ config('cmsConfig.website.default.logo_small') }}" data-fancybox="gallery">
                            <img src="{{ config('cmsConfig.website.default.logo_small') }}" alt="Logo_small" title="Logo_small"
                                class="d-block ui-w-80">
                        </a>
                        <div class="media-body ml-3">
                            <div class="custom-file">
                                <input type="hidden" name="old_logo_small"
                                    value="{{ $data['config']['default']['logo_small']['value'] }}">
                                <input type="file" class="custom-file-input" id="customFileImage" lang="en"
                                    name="logo_small">
                                <label class="custom-file-label btn-main" for="customFileImage">
                                    @lang('global.label.browse')
                                </label>
                            </div>
                            @include('components.field-error', ['field' => 'logo_small'])
                            <small class="form-text">
                                @lang('global.label.allowed') :
                                <strong>{{ Str::upper(config('cmsConfig.system.file.config.logo_small.mimes')) }}</strong>.
                                @lang('global.label.pixel') :
                                <strong>{{ config('cmsConfig.system.file.config.logo_small.pixel') }}</strong>.
                                @lang('global.label.max_size') : <strong id="size_logo_small"></strong>.
                            </small>
                        </div>
                        @if ($data['config']['default']['logo_small']['value'])
                            <button type="button" class="ml-2 btn icon-btn btn-danger mb-4 swal-delete-file"
                                title="@lang('global.button.delete_attribute', [
                                    'attribute' => 'File',
                                ])" data-id="{{ $data['config']['default']['logo_small']['id'] }}">
                                <i class="fi fi-rr-cross-small"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endisset
            @isset($data['config']['default']['web_name'])
                {{-- web name --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['web_name']['name'] }}
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                    </label>
                    <input type="text" class="form-control text-bolder is-invalid" name="web_name"
                        value="{{ old('web_name', $data['config']['default']['web_name']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'web_name'])
                </div>
            @endisset
            @isset($data['config']['default']['web_name_short'])
                {{-- web name short --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['web_name_short']['name'] }}
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                    </label>
                    <input type="text" class="form-control text-bolder" name="web_name_short"
                        value="{{ old('web_name_short', $data['config']['default']['web_name_short']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'web_name_short'])
                </div>
            @endisset
            @isset($data['config']['default']['web_description'])
                {{-- web description --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['web_description']['name'] }}
                    </label>
                    <textarea class="form-control text-bolder" name="web_description" placeholder="@lang('feature.config.form.input_description.enter_value')">{{ old('web_description', $data['config']['default']['web_description']['value']) }}</textarea>
                    @include('components.field-error', ['field' => 'web_description'])
                </div>
            @endisset

            <hr class="border-light">
            <h5>@lang('feature.config.form.label.location_contact')</h5>

            @isset($data['config']['default']['address'])
                {{-- address --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['address']['name'] }}
                    </label>
                    <textarea class="form-control text-bolder" name="address" placeholder="@lang('feature.config.form.input_description.enter_value')">{{ old('address', $data['config']['default']['address']['value']) }}</textarea>
                    @include('components.field-error', ['field' => 'address'])
                </div>
            @endisset
            @isset($data['config']['default']['address_2'])
                {{-- address 2 --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['address_2']['name'] }}
                    </label>
                    <textarea class="form-control text-bolder" name="address_2" placeholder="@lang('feature.config.form.input_description.enter_value')">{{ old('address_2', $data['config']['default']['address_2']['value']) }}</textarea>
                    @include('components.field-error', ['field' => 'address_2'])
                </div>
            @endisset
            @isset($data['config']['default']['email'])
                {{-- email --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['email']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="email"
                        value="{{ old('email', $data['config']['default']['email']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'email'])
                </div>
            @endisset
            @isset($data['config']['default']['email_2'])
                {{-- email_2 --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['email_2']['name'] }}
                    </label>
                    <input type="text" class="form-control" name="email_2"
                        value="{{ old('email_2', $data['config']['default']['email_2']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'email_2'])
                </div>
            @endisset
            @isset($data['config']['default']['fax'])
                {{-- fax --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['fax']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="fax"
                        value="{{ old('fax', $data['config']['default']['fax']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'fax'])
                </div>
            @endisset
            @isset($data['config']['default']['phone'])
                {{-- phone --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['phone']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="phone"
                        value="{{ old('phone', $data['config']['default']['phone']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'phone'])
                </div>
            @endisset
            @isset($data['config']['default']['phone_2'])
                {{-- phone 2 --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['phone_2']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="phone_2"
                        value="{{ old('phone_2', $data['config']['default']['phone_2']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'phone_2'])
                </div>
            @endisset
            @isset($data['config']['default']['phone_whatsapp'])
                {{-- phone whatsapp --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['phone_whatsapp']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="phone_whatsapp"
                        value="{{ old('phone_whatsapp', $data['config']['default']['phone_whatsapp']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'phone_whatsapp'])
                </div>
            @endisset
            @isset($data['config']['default']['admin_name'])
                {{-- admin name --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['admin_name']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="admin_name"
                        value="{{ old('admin_name', $data['config']['default']['admin_name']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'admin_name'])

                </div>
            @endisset
            @isset($data['config']['default']['admin_phone'])
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['admin_phone']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="admin_phone"
                        value="{{ old('admin_phone', $data['config']['default']['admin_phone']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'admin_phone'])
                </div>
            @endisset

            @isset($data['config']['default']['admin_name_2'])
                {{-- admin name --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['admin_name_2']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="admin_name_2"
                        value="{{ old('admin_name_2', $data['config']['default']['admin_name_2']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'admin_name_2'])

                </div>
            @endisset
            @isset($data['config']['default']['admin_phone_2'])
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['admin_phone_2']['name'] }}
                    </label>
                    <input type="text" class="form-control text-bolder" name="admin_phone_2"
                        value="{{ old('admin_phone_2', $data['config']['default']['admin_phone_2']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'admin_phone_2'])
                </div>
            @endisset
            @isset($data['config']['default']['email_cc'])
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['email_cc']['name'] }}
                    </label>
                    <textarea class="form-control text-bolder" name="email_cc" id="" cols="30" rows="3">{{ old('email_cc', $data['config']['default']['email_cc']['value']) }}</textarea>
                    <small class="form-text">Separated by comma (,) Exp: admin@gmail.com, admin2@gmail.com</small>
                    @include('components.field-error', ['field' => 'email_cc'])
                </div>
            @endisset


            <hr class="border-light">
            <h5>@lang('feature.config.form.label.content')</h5>

            @isset($data['config']['default']['content_cover'])
                {{-- content_cover --}}
                <div class="form-group">
                    <label class="form-label">{{ $data['config']['default']['content_cover']['name'] }}</label>
                    <div class="media align-items-center">
                        <a href="{{ config('cmsConfig.website.default.content_cover') }}" data-fancybox="gallery">
                            <img src="{{ config('cmsConfig.website.default.content_cover') }}" alt="content_cover"
                                title="content_cover" class="d-block ui-w-80">
                        </a>
                        <div class="media-body ml-3">
                            <div class="custom-file">
                                <input type="hidden" name="old_content_cover"
                                    value="{{ $data['config']['default']['content_cover']['value'] }}">
                                <input type="file" class="custom-file-input" id="customFileImage" lang="en"
                                    name="content_cover">
                                <label class="custom-file-label btn-main" for="customFileImage">
                                    @lang('global.label.browse')
                                </label>
                            </div>
                            @include('components.field-error', ['field' => 'content_cover'])
                            <small class="form-text">
                                @lang('global.label.allowed') :
                                <strong>{{ Str::upper(config('cmsConfig.system.file.config.content_cover.mimes')) }}</strong>.
                                @lang('global.label.pixel') :
                                <strong>{{ config('cmsConfig.system.file.config.content_cover.pixel') }}</strong>.
                                @lang('global.label.max_size') : <strong id="size_content_cover"></strong>.
                            </small>
                        </div>
                        @if ($data['config']['default']['content_cover']['value'])
                            <button type="button" class="ml-2 btn icon-btn btn-danger mb-4 swal-delete-file"
                                title="@lang('global.button.delete_attribute', [
                                    'attribute' => 'File',
                                ])" data-id="{{ $data['config']['default']['content_cover']['id'] }}">
                                <i class="fi fi-rr-cross-small"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endisset
            @isset($data['config']['default']['content_banner'])
                {{-- content_banner --}}
                <div class="form-group">
                    <label class="form-label">{{ $data['config']['default']['content_banner']['name'] }}</label>
                    <div class="media align-items-center">
                        <a href="{{ config('cmsConfig.website.default.content_banner') }}" data-fancybox="gallery">
                            <img src="{{ config('cmsConfig.website.default.content_banner') }}" alt="content_banner"
                                title="content_banner" class="d-block ui-w-80">
                        </a>
                        <div class="media-body ml-3">
                            <div class="custom-file">
                                <input type="hidden" name="old_content_banner"
                                    value="{{ $data['config']['default']['content_banner']['value'] }}">
                                <input type="file" class="custom-file-input" id="customFileImage" lang="en"
                                    name="content_banner">
                                <label class="custom-file-label btn-main" for="customFileImage">
                                    @lang('global.label.browse')
                                </label>
                            </div>
                            @include('components.field-error', ['field' => 'content_banner'])
                            <small class="form-text">
                                @lang('global.label.allowed') :
                                <strong>{{ Str::upper(config('cmsConfig.system.file.config.content_banner.mimes')) }}</strong>.
                                @lang('global.label.pixel') :
                                <strong>{{ config('cmsConfig.system.file.config.content_banner.pixel') }}</strong>.
                                @lang('global.label.max_size') : <strong id="size_content_banner"></strong>.
                            </small>
                        </div>
                        @if ($data['config']['default']['content_banner']['value'])
                            <button type="button" class="ml-2 btn icon-btn btn-danger mb-4 swal-delete-file"
                                title="@lang('global.button.delete_attribute', [
                                    'attribute' => 'File',
                                ])"
                                data-id="{{ $data['config']['default']['content_banner']['id'] }}">
                                <i class="fi fi-rr-cross-small"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endisset
            @isset($data['config']['default']['content_limit'])
                {{-- content limit --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $data['config']['default']['content_limit']['name'] }}
                    </label>
                    <input type="number" class="form-control text-bolder" name="content_limit"
                        value="{{ old('content_limit', $data['config']['default']['content_limit']['value']) }}"
                        placeholder="@lang('feature.config.form.input_description.enter_value')">
                    @include('components.field-error', ['field' => 'content_limit'])
                </div>
            @endisset
        </div>

        <hr class="border-light m-0 mb-3">
        <div class="card-footer justify-content-center">
            <button type="submit" class="btn btn-main w-icon" title="@lang('global.button.save_change')">
                <i class="fi fi-rr-disk"></i> <span>@lang('global.button.save_change')</span>
            </button>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/helper.js') }}"></script>
    <script>
        // size file upload
        $('#size_logo').html(formatBytes('{{ config('cmsConfig.system.file.config.logo.size') }}'));
        $('#size_logo_small').html(formatBytes('{{ config('cmsConfig.system.file.config.logo_small.size') }}'));
        $('#size_content_cover').html(formatBytes('{{ config('cmsConfig.system.file.config.content_cover.size') }}'));
        $('#size_content_banner').html(formatBytes('{{ config('cmsConfig.system.file.config.content_banner.size') }}'));

        // file browse
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        // delete file
        $(document).ready(function() {
            $('.swal-delete-file').on('click', function() {
                var id = $(this).attr('data-id');
                Swal.fire({
                    title: "@lang('alert.modal.title.delete_confirm')",
                    text: "@lang('alert.modal.text.confirm')",
                    icon: 'warning',
                    confirmButtonText: "@lang('alert.modal.action.delete_yes')",
                    customClass: {
                        confirmButton: "btn btn-danger btn-lg",
                        cancelButton: "btn btn-secondary btn-lg"
                    },
                    showLoaderOnConfirm: true,
                    showCancelButton: true,
                    allowOutsideClick: () => !Swal.isLoading(),
                    cancelButtonText: "@lang('alert.modal.action.no_cancel')",
                    preConfirm: () => {
                        return $.ajax({
                            url: '/admin/feature/config/' + id + '/delete-file',
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            dataType: 'json'
                        }).then(response => {
                            if (response.status != 200) {
                                return new Error(response.message);
                            }
                            return response;
                        }).catch(error => {
                            Swal.fire({
                                icon: 'error',
                                text: 'Error while deleting data. Error Message: ' +
                                    error.responseJSON.message
                            })
                        });
                    }
                }).then(response => {
                    if (response.value) {
                        if (response.value.status == 200) {
                            Swal.fire({
                                icon: 'success',
                                text: "@lang('alert.text.delete_success', ['attribute' => 'File'])"
                            }).then(() => {
                                window.location.reload();
                            })
                        } else {
                            Swal.fire({
                                icon: 'error',
                                text: response.value.message
                            }).then(() => {
                                window.location.reload();
                            })
                        }
                    }
                });
            });
        });
    </script>

    @include('components.toastr')
@endsection
