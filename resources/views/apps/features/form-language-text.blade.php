@extends('layouts.apps.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/template/vendor/css/pages/account.css') }}">
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-10 col-md-10">

        @include('components.lang-tabs')

        <div class="card">
            <h5 class="card-header my-2">
                @lang('global.form.name_attribute', [
                    'attribute' => __('feature.language_text.name')
                ])
            </h5>
            <hr class="border-light m-0">

            <div class="tab-content">
                @foreach ($data['languages'] as $key => $item)
                <div class="tab-pane fade {{ $key == app()->getLocale() ? 'show active' : '' }}" id="{{ $key }}_tab">
                    <form action="{{ route('feature.languageText.update', ['lang' => $key]) }}" method="POST">
                        @csrf
                        @if (count($data['languages']) > 1)
                        <div class="card-header d-flex justify-content-center">
                            <h5 class="font-weight-semibold">
                                @lang('global.label.language') : <b class="text-main">{{ $item['name'] }}</b>
                            </h5>
                        </div>
                        @endif
                        <div class="card-body">
                            <hr class="border-light m-0 mb-2">
                            @foreach ($data['files'][$key] as $keyLabel => $itemLabel)
                            <h6>{{ str_replace('_', ' ', Str::upper($keyLabel)) }}</h6>
                            @foreach ($itemLabel as $keyChild => $valueChild)
                            <div class="form-group row">
                                <label class="col-form-label col-sm-2 text-sm-right">
                                    {{ str_replace('_', ' ', Str::upper($keyChild)) }}
                                </label>
                                <div class="col-sm-10">
                                    <textarea class="form-control text-bolder" name="lang[{{ $keyLabel }}][{{ $keyChild }}]" placeholder="@lang('feature.language_text.form.input_description.lang')">{{ $valueChild }}</textarea>
                                </div>
                            </div>
                            @endforeach
                            <hr class="border-light m-0 mb-2">
                            @endforeach
                        </div>

                        <div class="card-footer justify-content-center mt-0">
                            <div class="box-btn">
                                <button class="btn btn-main w-icon" type="submit" title="@lang('global.button.save_change')">
                                    <i class="fi fi-rr-disk"></i>
                                    <span>@lang('global.button.save_change')</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection

@section('jsbody')
@include('components.toastr')
@endsection