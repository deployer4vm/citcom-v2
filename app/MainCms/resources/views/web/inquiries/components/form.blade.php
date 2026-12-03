@if (session('failed'))
{!! session('failed') !!}
@endif

@if ($data['read']['config']['show_form'])
    @if (session('success') || $data['cookie'])
    <div class="text-center">
        {!! $data['read']->fieldLang()['after_body'] !!}
    </div>
    @else
    <form action="{{ route('inquiry.submit', ['id' => $data['read']['id']]) }}" method="POST">
        @csrf
        <div>
            {{-- field --}}
            @foreach ($data['fields'] as $field)
                @include('web.inquiries.components.field.'.$field['type'], ['field' => $field])
            @endforeach
            {{-- recaptcha --}}
            @if ($recaptcha)
                {!! htmlFormSnippet() !!}
                @if ($errors->has('g-recaptcha-response'))
                {!! $errors->first('g-recaptcha-response') !!}
                @endif
            @endif
            {{-- button submit --}}
            <button type="submit">Send</button>
        </div>
    </form>
    @endif
@endif