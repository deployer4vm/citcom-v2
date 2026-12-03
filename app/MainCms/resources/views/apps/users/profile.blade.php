@extends('layouts.apps.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12 col-md-12">

        @include('apps.users.includes.two-factor-status')

            <form action="{{ route('user.profile') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card overflow-hidden">
                    <div class="row no-gutters row-bordered row-border-light">
                        <div class="col-md-3 pt-0">
                            <div class="list-group list-group-flush account-settings-links">
                                <a class="list-group-item list-group-item-action {{ empty(Request::get('tab')) ? 'active' : '' }}"
                                    href="{{ route('user.profile') }}" title="@lang('user.form.label.data')">
                                    @lang('user.form.label.data')
                                </a>
                                <a class="list-group-item list-group-item-action {{ Request::get('tab') == 'account' ? 'active' : '' }}"
                                    href="{{ route('user.profile', ['tab' => 'account']) }}" title="@lang('user.form.label.account')">
                                    @lang('user.form.label.account')
                                </a>
                                <a class="list-group-item list-group-item-action {{ Request::get('tab') == 'profile' ? 'active' : '' }}"
                                    href="{{ route('user.profile', ['tab' => 'profile']) }}" title="@lang('user.form.label.profile')">
                                    @lang('user.form.label.profile')
                                </a>
                                @if (config('cmsConfig.module.feature.active_childs.notification') && auth()->user()->can('notification'))
                                    <a class="list-group-item list-group-item-action {{ Request::get('tab') == 'notification' ? 'active' : '' }}"
                                        href="{{ route('user.profile', ['tab' => 'notification']) }}"
                                        title="@lang('user.form.label.notification')">
                                        @lang('user.form.label.notification')
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="tab-content">
                                {{-- data --}}
                                <div class="tab-pane fade {{ empty(Request::get('tab')) ? 'show active' : '' }}">
                                    <div class="card-body media align-items-center">
                                        <a href="{{ $data['user']['avatar_src'] }}" data-fancybox="gallery">
                                            <img src="{{ $data['user']['avatar_src'] }}" alt="Avatar" title="Avatar"
                                                class="d-block ui-w-80 rounded-circle box-avatar">
                                        </a>
                                        <div class="media-body ml-4">
                                            <button type="button" class="btn btn-outline-main w-icon mr-2"
                                                data-toggle="modal" data-target="#modal-change-avatar"
                                                title="@lang('global.button.change')">
                                                <i class="fi fi-rr-camera"></i> <span>@lang('global.button.change')</span>
                                            </button>
                                            @isset($data['user']['avatar']['filename'])
                                                <button type="button" class="btn btn-outline-danger w-icon swal-delete-avatar"
                                                    title="@lang('global.button.remove')">
                                                    <i class="fi fi-rr-cross-circle"></i> <span>@lang('global.button.remove')</span>
                                                </button>
                                            @endisset
                                            <div class="small mt-1">
                                                @lang('global.label.allowed') :
                                                <strong>{{ Str::upper(config('cmsConfig.system.file.avatar.mimes')) }}</strong>.
                                                @lang('global.label.pixel') :
                                                <strong>{{ config('cmsConfig.system.file.avatar.pixel') }}</strong>.
                                                @lang('global.label.max_size') : <strong class="size_avatar"></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="border-light m-0">

                                    <div class="card-body">
                                        {{-- name --}}
                                        <div class="form-group">
                                            <label class="form-label" for="name">
                                                @lang('user.data.field_name.name')
                                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                                            </label>
                                            <input type="text"
                                                class="form-control text-bolder @error('name') is-invalid @enderror"
                                                name="name" value="{{ old('name', $data['user']['name']) }}"
                                                placeholder="@lang('user.form.input_description.name')" autofocus>
                                            @include('components.field-error', ['field' => 'name'])
                                        </div>
                                        {{-- email --}}
                                        <div class="form-group">
                                            <label class="form-label" for="email">
                                                @lang('user.data.field_name.email')
                                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                                            </label>
                                            <input type="hidden" name="old_email" value="{{ $data['user']['email'] }}">
                                            <input type="text"
                                                class="form-control text-bolder @error('email') is-invalid @enderror"
                                                name="email" value="{{ old('email', $data['user']['email']) }}"
                                                placeholder="@lang('user.form.input_description.email')">
                                            @include('components.field-error', ['field' => 'email'])
                                            @if (!$data['user']['email_verified'])
                                                <div class="alert alert-warning mt-3">
                                                    {!! __('user.profile.alert.email_verification', [
                                                        'url' =>
                                                            '<a href="' .
                                                            route('user.profile.email.send', ['email' => $data['user']['email']]) .
                                                            '"><i>' .
                                                            __('user.profile.form.action.verification') .
                                                            '</i></a>',
                                                    ]) !!}
                                                </div>
                                            @endif
                                        </div>
                                        {{-- phone --}}
                                        <div class="form-group">
                                            <label class="form-label" for="phone">
                                                @lang('user.data.field_name.phone')
                                            </label>
                                            <input type="text"
                                                class="form-control text-bolder @error('phone') is-invalid @enderror"
                                                name="phone" value="{{ old('phone', $data['user']->phone) }}"
                                                placeholder="@lang('user.form.input_description.phone')">
                                            @include('components.field-error', ['field' => 'phone'])
                                        </div>
                                    </div>
                                </div>

                                {{-- account --}}
                                <div class="tab-pane fade{{ Request::get('tab') == 'account' ? ' show active' : '' }}">
                                    <div class="card-body pb-2">
                                        {{-- username --}}
                                        <div class="form-group">
                                            <label class="form-label" for="username">
                                                @lang('user.data.field_name.username')
                                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                                            </label>
                                            <input type="text"
                                                class="form-control text-bolder @error('username') is-invalid @enderror"
                                                name="username" value="{{ old('name', $data['user']['username']) }}"
                                                placeholder="@lang('user.form.input_description.username')">
                                            @include('components.field-error', ['field' => 'username'])
                                            <small class="form-text">
                                                @lang('user.data.field_description.username')
                                            </small>
                                        </div>
                                        {{-- old password --}}
                                        <div class="form-group">
                                            <label class="form-label" for="old_password">
                                                @lang('user.profile.form.input_caption.old_password')
                                            </label>
                                            <div class="input-group input-group-merge">
                                                <input id="password_old" type="password"
                                                    class="form-control @error('old_password') is-invalid @enderror"
                                                    name="old_password" placeholder="@lang('user.profile.form.input_description.old_password')">
                                                <div class="input-group-append">
                                                    <i class="input-group-text toggle-password-old fi fi-rr-eye text-main"
                                                        toggle="#password_old"></i>
                                                </div>
                                                @include('components.field-error', [
                                                    'field' => 'old_password',
                                                ])
                                            </div>
                                        </div>
                                        {{-- new password --}}
                                        <div class="form-group">
                                            <label class="form-label" for="password">
                                                @lang('user.data.field_name.password')
                                            </label>
                                            <div class="input-group input-group-merge">
                                                <input id="password" type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    name="password" placeholder="@lang('user.form.input_description.password')">
                                                <div class="input-group-append">
                                                    <i class="input-group-text toggle-password fi fi-rr-eye text-main"
                                                        toggle="#password"></i>
                                                </div>
                                                @include('components.field-error', ['field' => 'password'])
                                            </div>
                                            <small class="form-text">
                                                @lang('user.data.field_description.password')
                                            </small>
                                        </div>
                                        {{-- password confirm --}}
                                        <div class="form-group">
                                            <label class="form-label" for="password_confirmation">
                                                @lang('user.form.input_caption.password_confirmation')
                                            </label>
                                            <div class="input-group input-group-merge">
                                                <input id="password_confirmation" type="password"
                                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                                    name="password_confirmation" placeholder="@lang('user.form.input_description.password_confirmation')">
                                                <div class="input-group-append">
                                                    <i class="input-group-text toggle-password-confirmation fi fi-rr-eye text-main"
                                                        toggle="#password_confirmation"></i>
                                                </div>
                                                @include('components.field-error', [
                                                    'field' => 'password_confirmation',
                                                ])
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- profile --}}
                                <div class="tab-pane fade{{ Request::get('tab') == 'profile' ? ' show active' : '' }}">
                                    <div class="card-body pb-2">
                                        {{-- gender --}}
                                        <fieldset class="form-group">
                                            <div class="row">
                                                <label
                                                    class="col-form-label col-sm-1 text-sm-left pt-sm-0">@lang('user.profile.data.field_name.gender')</label>
                                                <div class="col-sm-11">
                                                    <div class="custom-controls-stacked">
                                                        <label class="custom-control custom-radio">
                                                            <input name="custom-radio-3" type="radio"
                                                                class="custom-control-input" name="gender"
                                                                value="1"
                                                                {{ old('gender', $data['user']['profile']['gender']) == '1' ? 'checked' : '' }}>
                                                            <span class="custom-control-label">@lang('user.profile.data.label.gender_1')</span>
                                                        </label>
                                                        <label class="custom-control custom-radio">
                                                            <input name="custom-radio-3" type="radio"
                                                                class="custom-control-input" name="gender"
                                                                value="0"
                                                                {{ old('gender', $data['user']['profile']['gender']) == '0' ? 'checked' : '' }}>
                                                            <span class="custom-control-label">@lang('user.profile.data.label.gender_0')</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                        {{-- date of birth --}}
                                        <div class="form-group">
                                            <label class="form-label" for="date_of_birth">
                                                @lang('user.profile.data.field_name.date_of_birth')
                                            </label>
                                            <div class="input-group input-group-merge">
                                                <input type="text" class="form-control datepicker"
                                                    name="date_of_birth" readonly
                                                    value="{{ old(
                                                        'date_of_birth',
                                                        $data['user']['profile']['date_of_birth'] ? $data['user']['profile']['date_of_birth']->format('Y-m-d') : '',
                                                    ) }}"
                                                    placeholder="@lang('user.profile.form.input_description.date_of_birth')" />
                                                <div class="input-group-append">
                                                    <span class="input-group-text">
                                                        <i class="fi fi-rr-calendar"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- address --}}
                                        <div class="form-group">
                                            <label class="form-label" for="address">
                                                @lang('user.profile.data.field_name.address')
                                            </label>
                                            <textarea class="form-control" name="address" placeholder="@lang('user.profile.form.input_description.address')">{{ old('address', $data['user']['profile']['address']) }}</textarea>
                                        </div>
                                        {{-- postal_code --}}
                                        <div class="form-group">
                                            <label class="form-label" for="postal_code">
                                                @lang('user.profile.data.field_name.postal_code')
                                            </label>
                                            <input class="form-control" name="postal_code"
                                                value="{{ old('postal_code', $data['user']['profile']['postal_code']) }}"
                                                placeholder="@lang('user.profile.form.input_description.postal_code')">
                                        </div>
                                        {{-- social media --}}
                                        <div class="form-group">
                                            <label class="form-label" for="social_media">
                                                @lang('user.profile.data.field_name.social_media')
                                            </label>
                                            @foreach (config('cmsConfig.module.user.profile.social_media') as $key => $item)
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="{{ $item['icon'] }}"
                                                                title="{{ $item['caption'] }}"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" class="form-control"
                                                        name="social_media[{{ $key }}]"
                                                        value="{{ old(
                                                            'social_media[' . $key . ']',
                                                            isset($data['user']['profile']['social_media'][$key]) ? $data['user']['profile']['social_media'][$key] : '',
                                                        ) }}"
                                                        placeholder="@lang('user.profile.form.input_description.social_media')">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                @if (config('cmsConfig.module.feature.active_childs.notification') && auth()->user()->can('notification'))
                                    {{-- notification --}}
                                    <div
                                        class="tab-pane fade{{ Request::get('tab') == 'notification' ? ' show active' : '' }}">
                                        <div class="card-body pb-2">
                                            <h5 class="my-2">@lang('user.form.label.apps')</h5>

                                            @if (config('cmsConfig.module.inquiry.active_childs.form') && auth()->user()->can('inquiry'))
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-lg-2 mb-1">
                                                            <label for="text-input" class="col-form-label form-label">
                                                                @lang('user.data.field_name.notif_setting.app_inquiry_form')
                                                            </label>
                                                        </div>
                                                        <div class="col-lg-10">
                                                            <label class="switcher">
                                                                <input type="checkbox" class="switcher-input"
                                                                    name="notif_setting[app_inquiry_form]" value="1"
                                                                    {{ isset($data['user']['notif_setting']['app_inquiry_form']) ? 'checked' : '' }}>
                                                                <span class="switcher-indicator">
                                                                    <span class="switcher-yes">
                                                                        <span class="ion ion-md-checkmark"></span>
                                                                    </span>
                                                                    <span class="switcher-no">
                                                                        <span class="ion ion-md-close"></span>
                                                                    </span>
                                                                </span>
                                                            </label>
                                                            <small class="form-text">
                                                                @lang('user.data.field_description.notif_setting.app_inquiry_form')
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            @if (auth()->user()->can('member'))
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-lg-2 mb-1">
                                                            <label for="text-input" class="col-form-label form-label">
                                                                Register Form
                                                            </label>
                                                        </div>
                                                        <div class="col-lg-10">
                                                            <label class="switcher">
                                                                <input type="checkbox" class="switcher-input"
                                                                    name="notif_setting[app_member_register]"
                                                                    value="1"
                                                                    {{ isset($data['user']['notif_setting']['app_member_register']) ? 'checked' : '' }}>
                                                                <span class="switcher-indicator">
                                                                    <span class="switcher-yes">
                                                                        <span class="ion ion-md-checkmark"></span>
                                                                    </span>
                                                                    <span class="switcher-no">
                                                                        <span class="ion ion-md-close"></span>
                                                                    </span>
                                                                </span>
                                                            </label>
                                                            <small class="form-text">
                                                                If a visitor submits a register form, you will get a
                                                                notification in the application
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <hr class="border-light">
                                            <h5 class="my-2">@lang('user.form.label.email')</h5>

                                            @role('webdev|super')
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-lg-2 mb-1">
                                                            <label for="text-input" class="col-form-label form-label">
                                                                @lang('user.data.field_name.notif_setting.email_login_failed')
                                                            </label>
                                                        </div>
                                                        <div class="col-lg-10">
                                                            <label class="switcher">
                                                                <input type="checkbox" class="switcher-input"
                                                                    name="notif_setting[email_login_failed]" value="1"
                                                                    {{ isset($data['user']['notif_setting']['email_login_failed']) ? 'checked' : '' }}>
                                                                <span class="switcher-indicator">
                                                                    <span class="switcher-yes">
                                                                        <span class="ion ion-md-checkmark"></span>
                                                                    </span>
                                                                    <span class="switcher-no">
                                                                        <span class="ion ion-md-close"></span>
                                                                    </span>
                                                                </span>
                                                            </label>
                                                            <small class="form-text">
                                                                @lang('user.data.field_description.notif_setting.email_login_failed')
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endrole

                                            @if (config('cmsConfig.module.inquiry.active_childs.form') && auth()->user()->can('inquiry'))
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-lg-2 mb-1">
                                                            <label for="text-input" class="col-form-label form-label">
                                                                @lang('user.data.field_name.notif_setting.email_inquiry_form')
                                                            </label>
                                                        </div>
                                                        <div class="col-lg-10">
                                                            <label class="switcher">
                                                                <input type="checkbox" class="switcher-input"
                                                                    name="notif_setting[email_inquiry_form]"
                                                                    value="1"
                                                                    {{ isset($data['user']['notif_setting']['email_inquiry_form']) ? 'checked' : '' }}>
                                                                <span class="switcher-indicator">
                                                                    <span class="switcher-yes">
                                                                        <span class="ion ion-md-checkmark"></span>
                                                                    </span>
                                                                    <span class="switcher-no">
                                                                        <span class="ion ion-md-close"></span>
                                                                    </span>
                                                                </span>
                                                            </label>
                                                            <small class="form-text">
                                                                @lang('user.data.field_description.notif_setting.email_inquiry_form')
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="border-light m-0 mb-3">
                    <div class="card-footer justify-content-center">
                        <button type="submit" class="btn btn-main w-icon" title="@lang('global.button.save_change')">
                            <i class="fi fi-rr-disk"></i> <span>@lang('global.button.save_change')</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    @include('apps.users.includes.modal-change-avatar')
@endsection

@section('scripts')
    <script src="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/template/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
@endsection

@section('jsbody')
    <script src="{{ asset('assets/template/helper.js') }}"></script>
    <script>
        // size file upload
        $('.size_avatar').html(formatBytes('{{ config('cmsConfig.system.file.avatar.size') }}'));

        // file browse
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        // delete avatar
        $(document).ready(function() {
            $('.swal-delete-avatar').on('click', function() {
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
                            url: '/admin/user/profile/avatar/remove',
                            method: 'PUT',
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
                            swal({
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
                                text: "@lang('alert.text.delete_success', ['attribute' => __('user.data.field_name.avatar')])"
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

        // toggle password
        $(".toggle-password-old, .toggle-password, .toggle-password-confirmation").click(function() {
            $(this).toggleClass("fi-rr-eye fi-rr-eye-crossed");

            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
                input.attr("type", "text");
                $(this).attr('title', '@lang('user.label.hide_password')');
            } else {
                input.attr("type", "password");
                $(this).attr('title', '@lang('user.label.show_password')');
            }
        });

        // datepicker
        $(".datepicker").datepicker({
            format: 'yyyy-mm-dd',
            endDate: new Date(),
            todayHighlight: true
        });
    </script>
    @error('avatar')
        @include('components.toastr-error')
    @enderror
    @include('components.toastr')
@endsection
