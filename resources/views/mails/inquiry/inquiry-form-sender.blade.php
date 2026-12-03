@extends('layouts.mail.application')

@section('content')
<h4>{!! config('cmsConfig.website.default.web_name') !!}</h4>
<p>
    @lang('inquiry.mail.inquiry_form_sender.name', [
        'attribute' => config('cmsConfig.website.default.web_name')
    ])
</p>
<table border="0" cellpadding="0" cellspacing="0">
    <tbody>
    <tr>
        <td align="left">
        <table border="0" cellpadding="0" cellspacing="0">
            <tbody>
                {!! $inquiry['mail_sender_template'] !!}
            </tbody>
        </table>
        </td>
    </tr>
    </tbody>
</table>
@endsection
