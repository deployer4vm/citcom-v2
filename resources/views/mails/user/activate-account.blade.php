@extends('layouts.mail.application')

@section('content')
<p>Hi <strong>{{ $data['name'] }}</strong>,</p>
<p>@lang('auth.activate.mail.text')</p>
<table border="0" cellpadding="0" cellspacing="0" class="btn btn-primary">
    <tbody>
    <tr>
        <td align="left">
        <table border="0" cellpadding="0" cellspacing="0">
            <tbody>
            <tr>
                <td> <a href="{{ $data['link'] }}" target="_blank">@lang('auth.activate.mail.action.activate')</a> </td>
            </tr>
            </tbody>
        </table>
        </td>
    </tr>
    </tbody>
</table>
<p><i>@lang('alert.text.warning_link_expired')</i></p>
@endsection
