@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/select2/select2.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['menu']) ? route('menu.store', ['categoryId' => $data['category']['id'], 'parent' => Request::get('parent')]) : 
    route('menu.update', ['categoryId' => $data['category']['id'], 'id' => $data['menu']['id']]) }}" 
    method="POST">
    @csrf
    @isset ($data['menu'])
        @method('PUT')
        <input type="hidden" name="parent" value="{{ $data['menu']['parent'] }}">
    @endisset

    <div class="row">
        <div class="col-xl-8">
            @include('apps.menu.includes.form-default')
        </div>
        <div class="col-xl-4">
            @include('apps.menu.includes.form-setting')
        </div>
    </div>
</form>
@endsection

@section('scripts')
{{-- <script src="{{ config('cmsConfig.website.package.tinymce_cdn') }}" referrerpolicy="origin"></script> --}}
<script src="{{ asset('assets/template/vendor/libs/wysiwyg/tinymce.min.js') }}"></script>
<script src="{{ asset('assets/template/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('jsbody')
<script src="{{ asset('assets/template/helper.js') }}" type="text/javascript"></script>
<script>
    // select2
    $(function () {
        $('.select2').select2();
    });

    // menuable
    var notFromModule = '';
    var module = null;
    @isset ($data['menu'])
        var notFromModule = "{{ $data['menu']['config']['not_from_module'] }}";
        var module = "{{ $data['menu']['module'] }}";
    @endisset

    if (notFromModule == 1) {
        $(".internal-link").hide();
        $(".external-link").show();
    } else {
        $(".internal-link").show();
        $(".external-link").hide();
    }

    $("#not_from_module").change(function() {
        if (this.checked) {
            $(".internal-link").hide();
            $(".external-link").show();
        } else {
            $(".internal-link").show();
            $(".external-link").hide();
        }
    });

    if (module != null) {
        $("#modules").val(module);
        $("#menuable").show();
    }

    $("#menuable_id").hide();
    $("#modules").change(function() {
        $("#menuable_id").show();
        $("#menuable").hide();
        var val = $(this).val().replace('_', '/');
        
        $('.select-autocomplete').select2({
            minimumInputLength: 1,
            ajax: {
                url: '/admin/'+val+'/autocomplete',
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (params) {
                    return {
                        q: params.term,
                        detail: 1
                    }
                },
                processResults: function (data) {
                    return {
                        results: $.map(data.data, function (item) {
                            return {
                                text: item.title,
                                id: item.id
                            }
                        })
                    };
                }
            }
        });
    });

    // tab lang
    @if(isset($data['inquiry']) && $data['inquiry']['multiple_lang'])
        $(".tab_lang").show();
    @else
        $(".tab_lang").hide();
    @endif

    $("#multiple_lang").change(function() {
        if (this.checked) {
            $(".tab_lang").show();
        } else {
            $(".tab_lang").hide();
        }
    });

    // filemanager btn
    $('#button-image-clear').click(function() {
        $('#image1').val('');
    });

    @if (!auth()->user()->hasRole('webdev|super'))
        $('.hide-form').hide();
    @endif
</script>

@include('includes.fm-button')
@include('includes.tinymce-fm')
@include('components.toastr')
@endsection