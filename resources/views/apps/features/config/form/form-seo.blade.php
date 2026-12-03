@extends('apps.features.config.form')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/fancybox/fancybox.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
@endsection

@section('componen-content')
<form class="m-form m-form--fit m-form--label-align-right"
    action="{{ route('feature.config.update', ['group' => 'seo']) }}" method="POST"
    enctype="multipart/form-data">
    @csrf

    <div class="card-body">
        @isset($data['config']['seo']['open_graph'])
        {{-- open_graph --}}
        <div class="form-group">
            <label class="form-label">{{ $data['config']['seo']['open_graph']['name'] }}</label>
            <div class="media align-items-center">
                <a href="{{ config('cmsConfig.website.seo.open_graph') }}" data-fancybox="gallery">
                    <img src="{{ config('cmsConfig.website.seo.open_graph') }}" alt="open_graph" title="open_graph" class="d-block ui-w-80">
                </a>
                <div class="media-body ml-3">
                    <div class="custom-file">
                        <input type="hidden" name="old_open_graph" value="{{ $data['config']['seo']['open_graph']['value'] }}">
                        <input type="file" class="custom-file-input" id="customFileImage" lang="en" name="open_graph">
                        <label class="custom-file-label btn-main" for="customFileImage">
                            @lang('global.label.browse')
                        </label>
                    </div>
                    @include('components.field-error', ['field' => 'open_graph'])
                    <small class="form-text">
                        @lang('global.label.allowed') : <strong>{{ Str::upper(config('cmsConfig.system.file.config.open_graph.mimes')) }}</strong>.
                        @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.config.open_graph.pixel') }}</strong>.
                        @lang('global.label.max_size') : <strong id="size_open_graph"></strong>. 
                    </small>
                </div>
                @if ($data['config']['seo']['open_graph']['value'])
                <button type="button" class="ml-2 btn icon-btn btn-danger mb-4 swal-delete-file"
                    title="@lang('global.button.delete_attribute', [
                        'attribute' => 'File'
                    ])"
                    data-id="{{ $data['config']['seo']['open_graph']['id'] }}">
                    <i class="fi fi-rr-cross-small"></i>
                </button>
                @endif
            </div>
        </div>
        @endisset
        @isset($data['config']['seo']['meta_title'])
        {{-- meta title --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['meta_title']['name'] }}
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <input type="text" class="form-control text-bolder is-invalid" name="meta_title" 
                value="{{ old('meta_title', $data['config']['seo']['meta_title']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'meta_title'])
        </div>
        @endisset
        @isset($data['config']['seo']['meta_description'])
        {{-- meta description --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['meta_description']['name'] }}
            </label>
            <textarea class="form-control text-bolder" name="meta_description" placeholder="@lang('feature.config.form.input_description.enter_value')">{{ old('meta_description', $data['config']['seo']['meta_description']['value']) }}</textarea>
            @include('components.field-error', ['field' => 'meta_description'])
        </div>
        @endisset
        @isset($data['config']['seo']['meta_keywords'])
        {{-- meta keywords --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['meta_keywords']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="meta_keywords" data-role="tagsinput"
                value="{{ old('meta_keywords', $data['config']['seo']['meta_keywords']['value']) }}" 
                placeholder="">
            @include('components.field-error', ['field' => 'meta_keywords'])
            <small class="form-text">@lang('global.label.separated_comma')</small>
        </div>
        @endisset
        @isset($data['config']['seo']['meta_pixel_script'])
        {{-- meta pixel --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['meta_pixel_script']['name'] }}
            </label>
            <textarea class="form-control text-bolder" name="meta_pixel_script" placeholder="@lang('feature.config.form.input_description.enter_value')">{{ old('google_analytic_script', $data['config']['seo']['google_analytic_script']['value']) }}</textarea>
            @include('components.field-error', ['field' => 'meta_pixel_script'])
        </div>
        @endisset
        @isset($data['config']['seo']['google_verification'])
        {{-- google verification --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['google_verification']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="google_verification" 
                value="{{ old('google_verification', $data['config']['seo']['google_verification']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'google_verification'])
        </div>
        @endisset
        @isset($data['config']['seo']['domain_verification'])
        {{-- domain verification --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['domain_verification']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="domain_verification" 
                value="{{ old('domain_verification', $data['config']['seo']['domain_verification']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'domain_verification'])
            <small class="form-text">{!! __('feature.config.form.input_description.seo.domain_verification') !!}</small>
        </div>
        @endisset

        <hr class="border-light">
        <h5 class="mb-0">@lang('feature.config.form.label.google_analytics')</h5>
        <small>{!! __('feature.config.form.input_description.seo.google_analytics') !!}</small>
        <br><br>

        @isset($data['config']['seo']['google_analytic_property_id'])
        {{-- google analytic property id --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['google_analytic_property_id']['name'] }}
            </label>
            <input type="text" class="form-control text-bolder" name="google_analytic_property_id" 
                value="{{ old('google_analytic_property_id', $data['config']['seo']['google_analytic_property_id']['value']) }}" 
                placeholder="@lang('feature.config.form.input_description.enter_value')">
            @include('components.field-error', ['field' => 'google_analytic_property_id'])
        </div>
        @endisset

        @isset($data['config']['seo']['google_analytic_file'])
        {{-- google analytic file --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['google_analytic_file']['name'] }}
            </label>
            <div class="custom-file">
                <input type="hidden" name="old_google_analytic_file" value="{{ $data['config']['seo']['google_analytic_file']['value'] }}">
                <input type="file" class="custom-file-input" id="customFileImage" lang="en" name="google_analytic_file">
                <label class="custom-file-label btn-main" for="customFileImage">
                    @lang('global.label.browse')
                </label>
            </div>
            @include('components.field-error', ['field' => 'google_analytic_file'])
            <small class="form-text">
                @lang('global.label.allowed') : <strong>JSON only</strong>
                @lang('global.label.max_size') : <strong>2 MB</strong>. 
            </small>
        </div>
        @endisset

        @isset($data['config']['seo']['google_analytic_script'])
        {{-- google analytic script --}}
        <div class="form-group">
            <label class="form-label">
                {{ $data['config']['seo']['google_analytic_script']['name'] }}
            </label>
            <textarea class="form-control text-bolder" name="google_analytic_script" placeholder="@lang('feature.config.form.input_description.enter_value')">{{ old('google_analytic_script', $data['config']['seo']['google_analytic_script']['value']) }}</textarea>
            @include('components.field-error', ['field' => 'google_analytic_script'])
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
<script src="{{ asset('assets/template/vendor/libs/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>
@endsection

@section('jsbody')
<script src="{{ asset('assets/template/helper.js') }}"></script>
<script>
    $('#size_open_graph').html(formatBytes('{{ config('cmsConfig.system.file.config.open_graph.size') }}'));

    // file browse
    $(".custom-file-input").on("change", function () {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });

    // delete file
    $(document).ready(function () {
        $('.swal-delete-file').on('click', function () {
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
                        url: '/admin/feature/config/'+id+'/delete-file',
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                            text: 'Error while deleting data. Error Message: ' + error.responseJSON.message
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