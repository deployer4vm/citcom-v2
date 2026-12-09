<nav class="layout-navbar navbar navbar-expand align-items-lg-center container-p-x" id="layout-navbar">
    <!-- Brand demo (see assets/css/demo/demo.css) -->
    <div class="navbar-brand app-brand demo d-lg-none py-0 mr-4">
        <!-- Sidenav toggle (see assets/css/demo/demo.css) -->
        <div class="layout-sidenav-toggle navbar-nav align-items-lg-center mr-auto">
            <a class="nav-item nav-link" href="javascript:void(0)">
                <i class="ion ion-md-menu align-middle"></i>
            </a>
        </div>
        <span class="app-brand-logo demo{{ config('cmsConfig.system.template.layout') != 3 ? ' square' : '' }}">
            <img src="{{ config('cmsConfig.system.template.layout') == 3 ? config('cmsConfig.website.default.logo') : config('cmsConfig.website.default.logo_small') }}"
                alt="{{ config('cmsConfig.website.default.web_name') }}"
                title="{{ config('cmsConfig.website.default.web_name') }}">
        </span>
        <!-- Divider -->
        <div class="nav-item text-big font-weight-light line-height-1 d-none d-sm-block opacity-50 mr-2 ml-3">|</div>
        <span class="app-brand-text d-none d-sm-block demo font-weight-normal ml-2">
            <a href="{{ route('home') }}" target="_blank" title="@lang('global.label.goto_web')">
                @lang('global.label.goto_web') <i class="fi fi-rr-arrow-circle-right" style="font-size: 0.8em;"></i>
            </a>
        </span>
    </div>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#layout-navbar-collapse">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="navbar-collapse collapse" id="layout-navbar-collapse">
        <!-- Divider -->
        <hr class="d-none w-100 my-2">

        <div class="navbar-nav align-items-center ml-auto">
            @if (config('cmsConfig.module.feature.active_childs.notification') && auth()->user()->can('notification'))
                @php
                    $totalNotifUnread = auth()->user()->unreadNotifications->count();
                @endphp
                <div class="demo-navbar-notifications nav-item dropdown mr-lg-2">
                    <a class="nav-link dropdown-toggle hide-arrow" href="#" data-toggle="dropdown">
                        <i class="fi fi-rr-bell"></i>
                        @if ($totalNotifUnread > 0)
                            <span class="badge badge-danger badge-dot indicator"></span>
                        @endif
                        <span class="d-none align-middle">&nbsp; @lang('feature.notification.name')</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="bg-main text-center text-white font-weight-bold p-3">
                            @if ($totalNotifUnread > 0)
                                @lang('feature.notification.label.new', [
                                    'total' => $totalNotifUnread,
                                ])
                            @else
                                @lang('feature.notification.name')
                            @endif
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse (auth()->user()->notifications()->limit(3)->get() as $notif)
                                <a href="{{ route('feature.notification.list', ['id' => $notif['id']]) }}"
                                    class="list-group-item list-group-item-action media d-flex align-items-center"
                                    title="@lang('feature.notification.label.read_more')">
                                    <div
                                        class="ui-icon ui-icon-sm {{ $notif['data']['attribute']['icon'] }} 
                                bg-{{ $notif['data']['attribute']['color'] }} border-0 text-white">
                                    </div>
                                    <div class="media-body line-height-condenced ml-3">
                                        <div class="text-body">{!! Str::limit($notif['data']['title'], 15) !!}</div>
                                        <div class="text-light small mt-1">
                                            {!! Str::limit($notif['data']['description'], 30) !!}
                                        </div>
                                        <div class="text-light small mt-1">{{ $notif['created_at']->diffForHumans() }}
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <a href="javascript:void(0)"
                                    class="list-group-item list-group-item-action media text-center">
                                    <i><strong class="text-muted">! @lang('global.data.empty', ['attribute' => __('feature.notification.name')]) !</strong></i>
                                </a>
                            @endforelse
                        </div>

                        <a href="{{ route('feature.notification.list') }}"
                            class="d-block text-center text-light small p-2 my-1" title="@lang('feature.notification.label.show_all')">
                            @lang('feature.notification.label.show_all')
                        </a>
                    </div>
                </div>
            @endif

            <!-- Divider -->
            @role('member')
                @isset($member['slug'])
                <span class="app-brand-text d-none d-sm-block demo font-weight-normal ml-2">
                    <a href="{{ route('member.fe.read', ['slugPost' => $member['slug']]) }}" target="_blank"
                        title="View Minisite">
                        <i class="fi fi-rr-arrow-circle-left" style="font-size: 0.8em;"></i> View Minisite
                    </a>
                </span>
                @endisset
            @endrole
            <div class="nav-item text-big font-weight-light line-height-1 opacity-75 mr-2 ml-1">|</div>

            <div class="demo-navbar-user nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                    <span class="d-inline-flex flex-lg-row-reverse align-items-center align-middle">
                        <div class="d-block ui-w-30 rounded-circle overflow-hidden box-avatar">
                            <img src="{{ auth()->user()['avatar_src'] }}" alt="Avatar" title="Avatar">
                        </div>
                        <div class="px-1 mr-lg-2 ml-2 ml-lg-0 d-none d-lg-block text-right line-height-1">
                            <small class="text-muted mb-0">{!! auth()->user()['roles'][0] ? auth()->user()['roles'][0]['name'] : auth()->user()['username'] !!}</small>
                            <span class="font-weight-bold d-block">{!! auth()->user()['name'] !!}</span>
                        </div>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="{{ route('two-factor.settings.show') }}" class="dropdown-item" title="Security">
                        <i class="fi fi-rr-shield-check text-primary" aria-hidden="true"></i>Security
                    </a>
                    <a href="{{ route('user.profile') }}" class="dropdown-item" title="@lang('user.profile.name')">
                        <i class="fi fi-rr-man-head text-primary"></i>@lang('user.profile.name')
                    </a>
                    @if (config('cmsConfig.module.feature.active_childs.notification') && Auth::user()->can('notification'))
                        <a href="{{ route('feature.notification.list') }}" class="dropdown-item"
                            title="@lang('feature.notification.name')">
                            <i class="fi fi-rr-bell text-warning"></i>@lang('feature.notification.name')
                        </a>
                    @endif
                    @if (config('cmsConfig.module.feature.active_childs.config') && Auth::user()->can('config'))
                        <a href="{{ route('feature.config.form', ['group' => 'default']) }}" class="dropdown-item"
                            title="@lang('feature.config.name')">
                            <i class="fi fi-rr-settings-sliders text-dark"></i>@lang('feature.config.name')
                        </a>
                    @endif
                    @role('webdev|super')
                        <a href="{{ route('optimize.clear') }}" class="dropdown-item" title="Optimize Clear">
                            <i class="fi fi-rr-rocket-lunch text-main"></i> Optimize Clear
                        </a>
                    @endrole
                    <a href="{{ route('cache.clear') }}" class="dropdown-item" title="Clear Cache">
                        <i class="fi fi-rr-cookie text-secondary"></i> Clear Cache
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="javascript:void(0)" class="dropdown-item"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        title="@lang('auth.logout.title')">
                        <i class="fi fi-rr-sign-out-alt text-danger"></i> @lang('auth.logout.name')
                    </a>
                    <form id="logout-form" action="{{ route('logout', ['is_backend' => true]) }}" method="POST"
                        style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
