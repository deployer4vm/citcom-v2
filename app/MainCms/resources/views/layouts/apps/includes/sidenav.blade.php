@php
    $dashboardRoute = \App\Http\Controllers\DashboardController::routeFor(auth()->user());
@endphp

<div id="layout-sidenav"
    class="layout-sidenav{{ config('cmsConfig.system.template.layout') == 3 ? '-horizontal' : '' }} sidenav sidenav-{{ config('cmsConfig.system.template.layout') == 3 ? 'horizontal' : 'vertical' }}">
    @if (config('cmsConfig.system.template.layout') != 3)
        <!-- Brand demo (see assets/css/demo/demo.css) -->
        <div class="app-brand demo">
            @if (config('cmsConfig.system.template.layout') == 2)
                <a href="{{ route($dashboardRoute) }}" class="app-brand-logo demo">
                    <img src="{{ config('cmsConfig.website.default.logo') }}"
                        alt="{{ config('cmsConfig.website.default.web_name') }}">
                </a>
                <a href="{{ route($dashboardRoute) }}"
                    class="app-brand-text demo sidenav-text">{{ config('cmsConfig.website.default.web_name') }}</a>
            @endif
            <a href="javascript:void(0)" class="layout-sidenav-toggle sidenav-link ml-auto">
                <i class="fi fi-rr-caret-left"></i>
            </a>
        </div>
    @endif

    @php
        $menuUserActive = Request::is('admin/user*');
        $menuMemberActive = Request::is('admin/member*');
    @endphp

    <!-- Links -->
    <ul class="sidenav-inner{{ config('cmsConfig.system.template.layout') != 3 ? ' py-1' : '' }}">
        @unless ($dashboardRoute === 'feature.elections')
        <!-- Dashboard -->
        <li class="sidenav-item {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
            <a href="{{ route($dashboardRoute) }}" class="sidenav-link" title="@lang('dashboard.name')">
                <div class="sidenav-icon">
                    <i class="fi fi-rr-dashboard"></i>
                </div>
                <div>@lang('dashboard.name')</div>
            </a>
        </li>
        @endunless

        @if (config('cmsConfig.module.user.active') && auth()->user()->can('users'))
            <!-- Users -->
            <li class="sidenav-item {{ $menuUserActive ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="sidenav-link sidenav-toggle" title="@lang('user.menu.user_management')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-users-alt"></i>
                    </div>
                    <div>@lang('user.menu.user_management')</div>
                </a>

                <ul class="sidenav-menu">
                    <li
                        class="sidenav-item {{ $menuUserActive && !in_array(Request::segment(3), ['role', 'profile', 'log', 'login-failed']) ? 'active' : '' }}">
                        <a href="{{ route('user.list') }}" class="sidenav-link" title="@lang('user.menu.user')">
                            <div>@lang('user.menu.user')</div>
                        </a>
                    </li>
                    @role('webdev|super')
                        <li class="sidenav-item {{ Request::is('admin/user/role*') ? 'active' : '' }}">
                            <a href="{{ route('user.role.list') }}" class="sidenav-link" title="@lang('user.menu.role')">
                                <div>@lang('user.menu.role')</div>
                            </a>
                        </li>
                    @endrole
                    @if (config('cmsConfig.module.user.active_childs.log'))
                        <li class="sidenav-item {{ Request::is('admin/user/log') ? 'active' : '' }}">
                            <a href="{{ route('user.log.list') }}" class="sidenav-link" title="@lang('user.menu.log')">
                                <div>@lang('user.menu.log')</div>
                            </a>
                        </li>
                    @endif
                    @if (config('cmsConfig.module.user.auth.login_lock.active') && auth()->user()->hasRole('webdev|super'))
                        <li class="sidenav-item{{ Request::is('admin/user/login-failed') ? ' active' : '' }}">
                            <a href="{{ route('user.loginFailed.list') }}" class="sidenav-link"
                                title="@lang('user.menu.login_failed')">
                                <div>@lang('user.menu.login_failed')</div>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        @if (config('cmsConfig.module.master.active') && auth()->user()->can('master'))
            {{-- master --}}
            <li class="sidenav-header small font-weight-semibold">
                <span>
                    @lang('master.menu.master')
                </span>
            </li>

            @if (config('cmsConfig.module.master.active_childs.api') && auth()->user()->can('api'))
                {{-- api --}}
                <li class="sidenav-item {{ request()->is('admin/master/api*') ? 'active' : '' }}">
                    <a href="{{ route('master.api.list') }}" class="sidenav-link" title="@lang('master.menu.api')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rs-api"></i>
                        </div>
                        <div>@lang('master.menu.api')</div>
                    </a>
                </li>
            @endif

            @if (config('cmsConfig.module.master.active_childs.url') && auth()->user()->can('url'))
                {{-- url --}}
                <li class="sidenav-item {{ request()->is('admin/master/url*') ? 'active' : '' }}">
                    <a href="{{ route('master.url.list') }}" class="sidenav-link" title="@lang('master.menu.url')">
                        <div class="sidenav-icon">
                            <i class="fi fi-br-link"></i>
                        </div>
                        <div>@lang('master.menu.url')</div>
                    </a>
                </li>
            @endif

            @role('webdev|super')
                {{-- template --}}
                <li class="sidenav-item {{ request()->is('admin/master/template*') ? 'active' : '' }}">
                    <a href="{{ route('master.template.list') }}" class="sidenav-link" title="@lang('master.menu.template')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rs-template"></i>
                        </div>
                        <div>@lang('master.menu.template')</div>
                    </a>
                </li>
            @endrole

            @if (config('cmsConfig.module.master.active_childs.tags') && auth()->user()->can('tags'))
                {{-- tags --}}
                <li class="sidenav-item {{ request()->is('admin/master/tags*') ? 'active' : '' }}">
                    <a href="{{ route('master.tags.list') }}" class="sidenav-link" title="@lang('master.menu.tags')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rr-tags"></i>
                        </div>
                        <div>@lang('master.menu.tags')</div>
                    </a>
                </li>
            @endif
        @endif

        {{-- modules --}}
        <li class="sidenav-header small font-weight-semibold">
            <span>
                @if (auth()->user()->hasRole('member'))
                    Main Menu
                @else
                    @lang('global.menu.modules')
                @endif

            </span>
        </li>

        @if (config('cmsConfig.module.page.active') && auth()->user()->can('page'))
            {{-- page --}}
            <li class="sidenav-item {{ request()->is('admin/page*') ? 'active' : '' }}">
                <a href="{{ route('page.list') }}" class="sidenav-link" title="@lang('page.menu.page')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-browser"></i>
                    </div>
                    <div>@lang('page.menu.page')</div>
                </a>
            </li>
        @endif

        @if (config('cmsConfig.module.content.active') && auth()->user()->can('content'))
            @if (!auth()->user()->hasRole('member'))
                {{-- content --}}
                <li class="sidenav-item {{ request()->is('admin/content*') ? 'active' : '' }}">
                    <a href="{{ route('content.section.list') }}" class="sidenav-link" title="@lang('content.menu.content')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rr-edit"></i>
                        </div>
                        <div>@lang('content.menu.content')</div>
                    </a>
                </li>
            @endif
        @endif

        @if (config('cmsConfig.module.banner.active') && auth()->user()->can('banner'))
            {{-- banner --}}
            <li class="sidenav-item {{ request()->is('admin/banner*') ? 'active' : '' }}">
                <a href="{{ route('banner.list') }}" class="sidenav-link" title="@lang('banner.menu.banner')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-picture"></i>
                    </div>
                    <div>@lang('banner.menu.banner')</div>
                </a>
            </li>
        @endif

        @if (config('cmsConfig.module.inquiry.active') && auth()->user()->can('document'))
            @if (!auth()->user()->hasRole('member'))
                {{-- document --}}
                <li class="sidenav-item {{ request()->is('admin/document*') ? 'active' : '' }}">
                    <a href="{{ route('document.list') }}" class="sidenav-link" title="@lang('document.menu.document')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rr-folder-download"></i>
                        </div>
                        <div>@lang('document.menu.document')</div>
                    </a>
                </li>
            @endif
        @endif

        @if (config('cmsConfig.module.gallery.active') && auth()->user()->can('gallery'))
            {{-- gallery --}}
            <li class="sidenav-item {{ request()->is('admin/gallery*') ? 'active' : '' }}">
                <a href="{{ route('gallery.album.list') }}" class="sidenav-link" title="@lang('gallery.menu.gallery')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-photo-video"></i>
                    </div>
                    <div>@lang('gallery.menu.gallery')</div>
                </a>
            </li>
        @endif

        @if (config('cmsConfig.module.inquiry.active') && auth()->user()->can('inquiry'))
            {{-- inquiry --}}
            <li class="sidenav-item {{ request()->is('admin/inquiry*') ? 'active' : '' }}">
                <a href="{{ route('inquiry.list') }}" class="sidenav-link" title="@lang('inquiry.menu.inquiry')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-envelope"></i>
                    </div>
                    <div>@lang('inquiry.menu.inquiry')</div>
                    @livewire('inquiry.total-form-unread')
                </a>
            </li>
        @endif

        @include('layouts.apps.includes.member-election-menu')

        @role('member')
            @isset($memberId)
            {{-- member --}}
            <li class="sidenav-item {{ Request::segment(4) == 'edit' ? 'active' : '' }}">
                <a href="{{ route('member.edit', ['id' => $memberId]) }}" class="sidenav-link"
                    title="@lang('member.menu.profile')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-building"></i>
                    </div>
                    <div>@lang('member.menu.profile')</div>
                </a>
            </li>
            {{-- products --}}
            <li class="sidenav-item {{ Request::get('category') == 1 ? 'active' : '' }}">
                <a href="{{ route('member.media.list', ['memberId' => $memberId, 'category' => 1]) }}"
                    class="sidenav-link" title="@lang('member.menu.product')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-edit"></i>
                    </div>
                    <div>@lang('member.menu.product')</div>
                </a>
            </li>
            {{-- portofolios --}}
            <li class="sidenav-item {{ Request::get('category') == 2 ? 'active' : '' }}">
                <a href="{{ route('member.media.list', ['memberId' => $memberId, 'category' => 2]) }}"
                    class="sidenav-link" title="@lang('member.menu.portofolios')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-edit"></i>
                    </div>
                    <div>@lang('member.menu.portofolios')</div>
                </a>
            </li>
            @endisset
            {{-- articles --}}
            <li class="sidenav-item {{ request()->is('admin/content/section/1/post') ? 'active' : '' }}">
                <a href="{{ route('content.section.post.list', ['sectionId' => 1]) }}" class="sidenav-link"
                    title="Article">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-edit"></i>
                    </div>
                    <div>Article</div>
                </a>
            </li>
            {{-- financial statements --}}
            <li class="sidenav-item {{ request()->is('admin/document*') ? 'active' : '' }}">
                <a href="{{ route('document.file.list', ['documentId' => 1]) }}" class="sidenav-link"
                    title="Financial Statements">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-edit"></i>
                    </div>
                    <div>Financial Statements</div>
                </a>
            </li>
            {{-- Announcement --}}
            <li class="sidenav-item {{ request()->is('admin/content/section/3/post') ? 'active' : '' }}">
                <a href="{{ route('content.section.post.list', ['sectionId' => 3]) }}" class="sidenav-link"
                    title="Announcement">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-edit"></i>
                    </div>
                    <div>Announcement</div>
                </a>
            </li>
            {{-- suggestion --}}
            <li class="sidenav-item {{ request()->is('suggest/create') ? 'active' : '' }}">
                <a href="{{ route('suggest.create') }}" class="sidenav-link" title="Suggestion">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-edit"></i>
                    </div>
                    <div>@lang('suggest.name')</div>
                </a>
            </li>
        @endrole

        @if (config('cmsConfig.module.member.active') && auth()->user()->can('member'))
            @if (!auth()->user()->hasRole('member'))
                <!-- Members -->
                <li class="sidenav-item {{ $menuMemberActive ? 'active open' : '' }}">
                    <a href="javascript:void(0)" class="sidenav-link sidenav-toggle" title="@lang('member.menu.member')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rr-users-alt"></i>
                        </div>
                        <div>@lang('member.menu.member')</div>
                    </a>

                    <ul class="sidenav-menu">
                        <li
                            class="sidenav-item {{ $menuMemberActive && !in_array(Request::segment(3), ['company_category', 'company_stack', 'company_industry']) ? 'active' : '' }}">
                            <a href="{{ route('member.list') }}" class="sidenav-link" title="@lang('member.menu.member')">
                                <div>@lang('member.menu.member')</div>
                            </a>
                        </li>
                        @if (config('cmsConfig.module.member.active_childs.company_industry'))
                            <li
                                class="sidenav-item {{ Request::is('admin/member/company_industry') ? 'active' : '' }}">
                                <a href="{{ route('member.company_industry.list') }}" class="sidenav-link"
                                    title="@lang('member.menu.company_industry')">
                                    <div>@lang('member.menu.company_industry')</div>
                                </a>
                            </li>
                        @endif
                        @if (config('cmsConfig.module.member.active_childs.company_category'))
                            <li
                                class="sidenav-item {{ Request::is('admin/member/company_category') ? 'active' : '' }}">
                                <a href="{{ route('member.company_category.list') }}" class="sidenav-link"
                                    title="@lang('member.menu.company_category')">
                                    <div>@lang('member.menu.company_category')</div>
                                </a>
                            </li>
                        @endif
                        @if (config('cmsConfig.module.member.active_childs.company_stack'))
                            <li class="sidenav-item {{ Request::is('admin/member/company_stack') ? 'active' : '' }}">
                                <a href="{{ route('member.company_stack.list') }}" class="sidenav-link"
                                    title="@lang('member.menu.company_stack')">
                                    <div>@lang('member.menu.company_stack')</div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
        @endif

        @if (config('cmsConfig.module.menu.active') && auth()->user()->can('menu'))
            {{-- menu --}}
            <li class="sidenav-item {{ request()->is('admin/menu*') ? 'active' : '' }}">
                <a href="{{ route('menu.category.list') }}" class="sidenav-link" title="@lang('menu.menu.manage')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-menu-burger"></i>
                    </div>
                    <div>@lang('menu.menu.manage')</div>
                </a>
            </li>
        @endif

        @if (config('cmsConfig.module.widget.active') && auth()->user()->can('widget'))
            {{-- widget --}}
            <li class="sidenav-item {{ request()->is('admin/widget*') ? 'active' : '' }}">
                <a href="{{ route('widget.list') }}" class="sidenav-link" title="@lang('widget.menu.widget')">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-apps"></i>
                    </div>
                    <div>@lang('widget.menu.widget')</div>
                </a>
            </li>
        @endif

        @if (config('cmsConfig.module.feature.active') && auth()->user()->can('feature'))
            {{-- feature --}}
            <li class="sidenav-header small font-weight-semibold">
                <span>
                    @lang('feature.menu.feature')
                </span>
            </li>

            {{-- suggestion --}}
            <li class="sidenav-item {{ request()->is('suggest') ? 'active' : '' }}">
                <a href="{{ route('suggest.list') }}" class="sidenav-link" title="Suggestion">
                    <div class="sidenav-icon">
                        <i class="fi fi-rr-edit"></i>
                    </div>
                    <div>@lang('suggest.name')</div>
                </a>
            </li>

            @include('layouts.apps.includes.election-menu')

            @if (config('cmsConfig.module.feature.active_childs.visitor') && auth()->user()->can('visitor'))
                {{-- visitor --}}
                <li class="sidenav-item {{ request()->is('admin/feature/visitor') ? 'active' : '' }}">
                    <a href="{{ route('feature.visitor') }}" class="sidenav-link" title="@lang('feature.menu.visitor')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rr-id-badge"></i>
                        </div>
                        <div>@lang('feature.menu.visitor')</div>
                    </a>
                </li>
            @endif

            @if (config('cmsConfig.module.feature.active_childs.language_text') && auth()->user()->can('language_text'))
                {{-- language text --}}
                <li class="sidenav-item {{ request()->is('admin/feature/language-text') ? 'active' : '' }}">
                    <a href="{{ route('feature.languageText.form') }}" class="sidenav-link"
                        title="@lang('feature.menu.language_text')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rs-language"></i>
                        </div>
                        <div>@lang('feature.menu.language_text')</div>
                    </a>
                </li>
            @endif

            @if (config('cmsConfig.module.feature.active_childs.filemanager') && auth()->user()->can('filemanager'))
                {{-- filemanager --}}
                <li class="sidenav-item {{ request()->is('admin/feature/filemanager') ? 'active' : '' }}">
                    <a href="{{ route('feature.filemanager') }}" class="sidenav-link" title="@lang('feature.menu.filemanager')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rr-folder"></i>
                        </div>
                        <div>@lang('feature.menu.filemanager')</div>
                    </a>
                </li>
            @endif

            @if (config('cmsConfig.module.feature.active_childs.config') && auth()->user()->can('config'))
                {{-- config --}}
                <li class="sidenav-item {{ request()->is('admin/feature/config*') ? 'active' : '' }}">
                    <a href="{{ route('feature.config.form', ['group' => 'default']) }}" class="sidenav-link"
                        title="@lang('feature.menu.config')">
                        <div class="sidenav-icon">
                            <i class="fi fi-rr-settings-sliders"></i>
                        </div>
                        <div>@lang('feature.menu.config')</div>
                    </a>
                </li>
            @endif
        @else
            @include('layouts.apps.includes.election-menu')
        @endif
    </ul>

    @if (config('cmsConfig.system.template.layout') != 3)
        <!-- Switcer -->
        <div class="box-sw">
            <div id="my_switcher" class="btn-sw">
                <ul class="list-sw">
                    <li class="item-sw">
                        <div data-theme="light" class="setColor light">
                            <div class="spin-sw">
                                <span><span></span></span>
                            </div>
                            <div class="text-sw">Dark Mode</div>
                        </div>
                    </li>
                    <li class="item-sw">
                        <div data-theme="dark" class="setColor dark">
                            <div class="spin-sw">
                                <span><span></span></span>
                            </div>
                            <div class="text-sw">Light Mode</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    @endif
</div>
