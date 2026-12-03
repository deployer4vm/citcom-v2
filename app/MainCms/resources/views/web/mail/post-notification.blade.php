@extends('layouts.mail.application')

@section('content')
    @if ($data['approval'] == 2)
        <p>Article dengan judul "<strong>{{ $data['title_article'] }}</strong>" baru saja di publish dan menunggu approval anda. Silahkan
            cek pada link berikut <a
                href="{{ route('content.section.post.list', ['sectionId' => 1]) }}">{{ route('content.section.post.list', ['sectionId' => 1]) }}</a>
        </p>
    @elseif($data['approval'] == 1)
        <p>Article anda dengan judul "<strong>{{ $data['title_article'] }}</strong>" telah di approve admin. Silahkan cek pada link
            berikut <a
                href="{{ route('content.post.read.articles', ['slugPost' => $data['slug']]) }}">{{ route('content.post.read.articles', ['slugPost' => $data['slug']]) }}</a>
        </p>
    @else
    @endif
@endsection
