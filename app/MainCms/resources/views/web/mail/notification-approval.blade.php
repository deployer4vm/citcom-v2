@extends('layouts.mail.application')

@section('content')
    @if ($data['approval'] == 1)
        <p>Selamat <strong>{{ $data['name'] }}</strong> telah aktif menjadi member. Silakan login ke <a target="_blank"
                href="{{ route('login') }}"><strong>portal member CITCOM.</strong></a></p>
    @else
        <p>Mohon Maaf <strong>{{ $data['name'] }}</strong> sudah tidak aktif menjadi member dengan alasan
            {{ $data['reject_note'] }}. Terimakasih telah menjadi bagian dari CITCOM.</p>
    @endif
@endsection
