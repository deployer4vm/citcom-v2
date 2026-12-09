@if (config('cmsConfig.module.content.active') && config('cmsConfig.module.content.active_childs.section')
    && (auth()->user()->can('elections') || (config('cmsConfig.module.feature.active')
        && auth()->user()->can('feature') && auth()->user()->can('content') && auth()->user()->can('content_section'))))
    <li class="sidenav-item {{ request()->routeIs('feature.elections', 'content.section.election.results') ? 'active' : '' }}">
        <a href="{{ route('feature.elections') }}" class="sidenav-link" title="Elections">
            <div class="sidenav-icon"><i class="fi fi-rr-list-check"></i></div>
            <div>Elections</div>
        </a>
    </li>
@endif
