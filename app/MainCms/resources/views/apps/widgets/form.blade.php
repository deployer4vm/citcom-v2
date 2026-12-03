@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
<link rel="stylesheet" href="{{ asset('assets/template/vendor/libs/select2/select2.css') }}">
@endsection

@section('content')
<form action="{{ !isset($data['widget']) ? route('widget.store', array_merge(['type' => $data['type']], $queryParam)) : 
    route('widget.update', array_merge(['type' => $data['type'], 'id' => $data['widget']['id']], $queryParam)) }}"
    method="POST">
    @csrf
    @isset ($data['widget'])
            @method('PUT')
        @endisset

    <div class="row">
        <div class="col-xl-8">
            @include('apps.widgets.includes.form-default')
        </div>
        <div class="col-xl-4">
            @include('apps.widgets.includes.form-setting')
            @include('apps.widgets.includes.form-custom-field')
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
    // tab lang
    @if(isset($data['widget']) && $data['widget']['multiple_lang'])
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

    // widget set
    @if(isset($data['widget']))
        @if ($data['widget']['is_global'])
        $(".widget-set").hide();
        @else
        $(".widget-set").show();
        @endif
    @else
        $(".widget-set").show();
    @endif

    var $showLang = false;
    $("#is_global").change(function() {
        if (this.checked) {
            $(".widget-set").hide();
        } else {
            $(".widget-set").show();
        }
    });

    // select2
    $(function () {
        $('.select2').select2();
    });

    // module
    $(document).ready(function () {
        var val = "{{ str_replace('_', '/', $data['type']) }}";

        if (val != 'text' || val != 'banner') {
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
        }
    });

    // filemanager btn
    $('#button-image-clear').click(function() {
        $('#image1').val('');
    });

    // custom field
    $(function()  {

        @if(isset($data['widget']) && $data['widget']['custom_fields'])
            var no = {{ count($data['widget']['custom_fields']) }};
        @else
            var no = 1;
        @endif

        $("#add_field").click(function() {
            $("#list_field").append(`
                <div class="form-group num-list" id="delete-`+no+`">
                    <label class="form-label">Field</label>
                    <div class="input-group">
                        <input type="text" class="form-control text-bolder" name="cf_name[]" placeholder="name">
                        <span class="input-group-append">
                            <button class="btn btn-danger btn-sm" type="button" id="remove_field" data-id="`+no+`"><i class="fi fi-rr-cross"></i></button>
                        </span>
                    </div>
                    <textarea class="form-control text-bolder mt-2" name="cf_value[]" placeholder="value"></textarea>
                    <hr class="border-light">
                </div>
            `);

            var noOfColumns = $('.num-list').length;
            var maxNum = 10;
            if (noOfColumns < maxNum) {
                $("#add_field").show();
            } else {
                $("#add_field").hide();
            }

            no++;
        });

    });

    // remove custom field
    $(document).on('click', '#remove_field', function() {
        var id = $(this).attr("data-id");
        $("#delete-"+id).remove();
    });
    
    @if (!auth()->user()->hasRole('webdev|super'))
        $('.hide-form').hide();
    @endif
</script>

@include('includes.fm-button')
@include('includes.tinymce-fm')
@include('components.toastr')
@endsection