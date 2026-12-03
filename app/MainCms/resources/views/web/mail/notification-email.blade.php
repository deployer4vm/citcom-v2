@extends('layouts.mail.application')

@section('content')
    <p>Terima kasih telah bergabung dengan CITCOM.</p>
    <br>
    <p><strong>Company Name:</strong> {{ $data['company_name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Phone Number:</strong> {{ $data['phone'] }}</p>
    <br>
    <p>Data registrasi Anda sedang dalam proses moderasi oleh Departemen GA & Admin.</p>
    <p>Kami akan menghubungi Anda secepatnya.</p>
    <br>
    <p>Terima kasih.</p>
    <p>CITCOM HRGA</p>
@endsection
