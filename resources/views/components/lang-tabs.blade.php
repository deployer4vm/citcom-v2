@if (config('cmsConfig.system.language.multiple'))
<ul class="nav nav-tabs mb-4 tab_lang">
    @foreach (config('cmsConfig.system.language.list') as $key => $item)
    <li class="nav-item">
        <a class="nav-link {{ $key == app()->getLocale() ? 'active' : '' }}" data-toggle="tab" href="#{{ $key }}_tab">
            {{ $item['name'] }}
        </a>
    </li>
    @endforeach
</ul>
@endif