@if (auth()->user()->hasRole('member') && config('cmsConfig.module.content.active_childs.section'))
    <li class="sidenav-item {{ request()->routeIs('member.elections.*') ? 'active' : '' }}">
        <a href="{{ route('member.elections.index') }}" class="sidenav-link" title="Elections">
            <div class="sidenav-icon"><i class="fi fi-rr-list-check"></i></div>
            <div>Elections</div>
        </a>
    </li>
@endif
