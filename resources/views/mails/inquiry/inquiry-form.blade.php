@extends('layouts.mail.application')

@section('content')
<h4>{!! $inquiry->fieldLang()['name'] !!}</h4>
<p>
    @lang('inquiry.mail.inquiry_form.name', [
        'attribute' => $inquiry->fieldLang()['name']
    ])
</p>
<table border="0" cellpadding="0" cellspacing="0">
    <tbody>
    <tr>
        <td align="left">
        <table border="0" cellpadding="0" cellspacing="0">
            <tbody>
                @foreach ($data['fields'] as $key => $value) 
                <tr>
                    <th style="width: 200px;">{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                    <td>
                        {{ $value != null ? $value : '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </td>
    </tr>
    @isset($data['fields']['email'])   
    <tr>
        <td align="left">
        <table border="0" cellpadding="0" cellspacing="0">
            <tbody>
            <tr>
                <td> <a href="mailto:{{ $data['fields']['email'] }}?subject={{ $inquiry->fieldLang()['name'] }}" target="_blank">@lang('global.button.reply')</a> </td>
            </tr>
            </tbody>
        </table>
        </td>
    </tr>
    @endisset
    </tbody>
</table>
@endsection
