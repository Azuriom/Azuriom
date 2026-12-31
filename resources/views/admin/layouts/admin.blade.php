<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @stack('meta')

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') | {{ site_name() }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ favicon() }}">

    <!-- Scripts -->
    @vite('resources/js/admin/admin.js')
    @stack('scripts')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Inter:300,400,600,800&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <!-- Styles -->
    @vite('resources/sass/admin/admin.scss')
    @stack('styles')

</head>
<body @if(dark_theme()) data-bs-theme="dark" @endif>
    <!-- Page Wrapper -->
    <div class="wrapper">

        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar js-sidebar">
            <div class="sidebar-content js-simplebar">

                <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('home') }}">
                    <div class="sidebar-brand-text mx-3">
                        <img src="{{ asset('svg/azuriom-text-white.svg') }}" alt="Azuriom">

                        <small class="d-block text-center font-weight-bold">
                            {{ game()->name() }} - v{{ Azuriom::version() }}
                        </small>
                    </div>
                </a>

                <ul class="sidebar-nav">
                    <li class="sidebar-item {{ add_active('admin.dashboard') }}">
                        <a class="sidebar-link" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer"></i> {{ trans('admin.nav.dashboard') }}
                        </a>
                    </li>

                    @canany(['admin.settings', 'admin.navbar', 'admin.servers'])
                        <li class="sidebar-header">
                            {{ trans('admin.nav.settings.heading') }}
                        </li>
                    @endcanany

                    @can('admin.settings')
                        <li class="sidebar-item {{ add_active('admin.settings.*', 'admin.social-links.*') }}">
                            <a class="sidebar-link {{ Route::is('admin.settings.*', 'admin.social-links.*') ? '' : 'collapsed'}}" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSettings" aria-expanded="true" aria-controls="collapseSettings">
                                <i class="bi bi-gear"></i>
                                <span>{{ trans('admin.nav.settings.heading') }}</span>
                            </a>
                            <ul id="collapseSettings" class="sidebar-dropdown list-unstyled collapse {{ Route::is('admin.settings.*', 'admin.social-links.*') ? 'show' : ''}}" data-bs-parent="#accordionSidebar">
                                <li class="sidebar-item {{ add_active('admin.settings.index') }}">
                                    <a class="sidebar-link" href="{{ route('admin.settings.index') }}">
                                        {{ trans('admin.nav.settings.global') }}
                                    </a>
                                </li>
                                <li class="sidebar-item {{ add_active('admin.settings.home') }}">
                                    <a class="sidebar-link" href="{{ route('admin.settings.home') }}">
                                        {{ trans('admin.nav.settings.home') }}
                                    </a>
                                </li>
                                @if(! oauth_login())
                                    <li class="sidebar-item {{ add_active('admin.settings.auth') }}">
                                        <a class="sidebar-link" href="{{ route('admin.settings.auth') }}">
                                            {{ trans('admin.nav.settings.auth') }}
                                        </a>
                                    </li>
                                @endif
                                <li class="sidebar-item {{ add_active('admin.settings.registration-commands') }}">
                                    <a class="sidebar-link" href="{{ route('admin.settings.registration-commands') }}">
                                        {{ trans('admin.nav.settings.registration_commands') }}
                                    </a>
                                </li>
                                <li class="sidebar-item {{ add_active('admin.settings.mail') }}">
                                    <a class="sidebar-link" href="{{ route('admin.settings.mail') }}">
                                        {{ trans('admin.nav.settings.mail') }}
                                    </a>
                                </li>
                                <li class="sidebar-item {{ add_active('admin.settings.performance') }}">
                                    <a class="sidebar-link" href="{{ route('admin.settings.performance') }}">
                                        {{ trans('admin.nav.settings.performances') }}
                                    </a>
                                </li>
                                <li class="sidebar-item {{ add_active('admin.settings.maintenance') }}">
                                    <a class="sidebar-link" href="{{ route('admin.settings.maintenance') }}">
                                        {{ trans('admin.nav.settings.maintenance') }}
                                    </a>
                                <li class="sidebar-item {{ add_active('admin.social-links.*') }}">
                                    <a class="sidebar-link" href="{{ route('admin.social-links.index') }}">
                                        {{ trans('admin.nav.settings.social') }}
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    @can('admin.navbar')
                        <li class="sidebar-item {{ add_active('admin.navbar-elements.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.navbar-elements.index') }}">
                                <i class="bi bi-list"></i>
                                <span>{{ trans('admin.nav.settings.navbar') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('admin.servers')
                        <li class="sidebar-item {{ add_active('admin.servers.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.servers.index') }}">
                                <i class="bi bi-hdd-network"></i>
                                <span>{{ trans('admin.nav.settings.servers') }}</span>
                            </a>
                        </li>
                    @endcan

                    @canany(['admin.users', 'admin.roles'])
                        <!-- Heading -->
                        <li class="sidebar-header">{{ trans('admin.nav.users.heading') }}</li>
                    @endcanany

                    @can('admin.users')
                        <li class="sidebar-item {{ add_active('admin.users.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people"></i>
                                <span>{{ trans('admin.nav.users.users') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('admin.roles')
                        <li class="sidebar-item {{ add_active('admin.roles.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.roles.index') }}">
                                <i class="bi bi-person-badge"></i>
                                <span>{{ trans('admin.nav.users.roles') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('admin.users')
                        <li class="sidebar-item {{ add_active('admin.bans.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.bans.index') }}">
                                <i class="bi bi-person-x"></i>
                                <span>{{ trans('admin.nav.users.bans') }}</span>
                            </a>
                        </li>
                    @endcan

                    @canany(['admin.pages', 'admin.posts', 'admin.images', 'admin.redirects'])
                        <li class="sidebar-header">{{ trans('admin.nav.content.heading') }}</li>
                    @endcanany

                    @can('admin.pages')
                        <li class="sidebar-item {{ add_active('admin.pages.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.pages.index') }}">
                                <i class="bi bi-file-earmark"></i>
                                <span>{{ trans('admin.nav.content.pages') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('admin.posts')
                        <li class="sidebar-item {{ add_active('admin.posts.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.posts.index') }}">
                                <i class="bi bi-newspaper"></i>
                                <span>{{ trans('admin.nav.content.posts') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('admin.images')
                        <li class="sidebar-item {{ add_active('admin.images.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.images.index') }}">
                                <i class="bi bi-image"></i>
                                <span>{{ trans('admin.nav.content.images') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('admin.redirects')
                        <li class="sidebar-item {{ add_active('admin.redirects.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.redirects.index') }}">
                                <i class="bi bi-signpost"></i>
                                <span>{{ trans('admin.nav.content.redirects') }}</span>
                            </a>
                        </li>
                    @endcan

                    @canany(['admin.plugins', 'admin.themes'])
                        <li class="sidebar-header">{{ trans('admin.nav.extensions.heading') }}</li>
                    @endcan

                    @can('admin.plugins')
                        <li class="sidebar-item {{ add_active('admin.plugins.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.plugins.index') }}">
                                <i class="bi bi-puzzle"></i>
                                <span>{{ trans('admin.nav.extensions.plugins') }}</span>
                                @if(($pluginsUpdates ?? 0) > 0)
                                    <span class="sidebar-badge badge bg-danger">
                                        {{ $pluginsUpdates }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endcan

                    @can('admin.themes')
                        <li class="sidebar-item {{ add_active('admin.themes.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.themes.index') }}">
                                <i class="bi bi-brush"></i>
                                <span>{{ trans('admin.nav.extensions.themes') }}</span>
                                @if(($themesUpdates ?? 0) > 0)
                                    <span class="sidebar-badge badge bg-danger">
                                        {{ $themesUpdates }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endcan

                    @if(! plugins()->getAdminNavItems()->isEmpty())
                        <li class="sidebar-header">Plugins</li>
                    @endif

                    @foreach(plugins()->getAdminNavItems() as $navId => $navItem)
                        @if(! isset($navItem['permission']) || Gate::any($navItem['permission']))
                            @if(($navItem['type'] ?? '') !== 'dropdown')
                                <li class="sidebar-item {{ add_active($navItem['route']) }}">
                                    <a class="sidebar-link" href="{{ route($navItem['route']) }}">
                                        <i class="{{ $navItem['icon'] }}"></i>
                                        <span>{{ $navItem['name'] }}</span>
                                    </a>
                                </li>
                            @elseif(Arr::first($navItem['items'] ?? [], fn ($item) => ! isset($item['permission']) || Gate::check($item['permission'])))
                                <li class="sidebar-item @isset($navItem['route']) {{ add_active($navItem['route']) }} @endisset">
                                    <a class="sidebar-link @if(! isset($navItem['route']) || ! Route::is($navItem['route'])) collapsed @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapse{{ ucfirst($navId) }}" aria-expanded="true" aria-controls="collapse{{ ucfirst($navId) }}">
                                        <i class="{{ $navItem['icon'] }}"></i>
                                        <span>{{ $navItem['name'] }}</span>
                                    </a>
                                    <ul id="collapse{{ ucfirst($navId) }}" class="sidebar-dropdown list-unstyled collapse @if(isset($navItem['route']) && Route::is($navItem['route'])) show @endif" data-bs-parent="#accordionSidebar">
                                        @foreach($navItem['items'] ?? [] as $route => $subItem)
                                            @if(! isset($subItem['permission']) || Gate::check($subItem['permission']))
                                                <li class="sidebar-item {{ add_active($route) }}">
                                                    <a class="sidebar-link" href="{{ route($route) }}">
                                                        <span>{{ is_array($subItem) ? $subItem['name'] : $subItem }}</span>
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>
                            @endif
                        @endif
                    @endforeach

                    @canany(['admin.update', 'admin.logs'])
                        <li class="sidebar-header">{{ trans('admin.nav.other.heading') }}</li>
                    @endcanany

                    @can('admin.update')
                        <li class="sidebar-item {{ add_active('admin.update.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.update.index') }}">
                                <i class="bi bi-cloud-download"></i>
                                <span>{{ trans('admin.nav.other.update') }}</span>
                                @if($hasUpdate)
                                    <span class="sidebar-badge badge bg-danger">
                                        1
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endcan

                    @can('admin.logs')
                        <li class="sidebar-item {{ add_active('admin.logs.*') }}">
                            <a class="sidebar-link" href="{{ route('admin.logs.index') }}">
                                <i class="bi bi-clock-history"></i>
                                <span>{{ trans('admin.nav.other.logs') }}</span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </div>
        </nav>

        <!-- Content Wrapper -->
        <div class="main">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-bg">
                <a class="sidebar-toggle js-sidebar-toggle">
                    <i class="hamburger align-self-center"></i>
                </a>

                <div class="navbar-collapse collapse">
                    <div class="d-none d-sm-inline-block">
                        <a href="https://azuriom.com/discord" class="btn btn-outline-primary mx-1" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-question-circle"></i>
                            {{ trans('admin.nav.support') }}
                        </a>

                        <a href="https://azuriom.com/docs" class="btn btn-outline-secondary mx-1" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-journals"></i>
                            {{ trans('admin.nav.documentation') }}
                        </a>
                    </div>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav navbar-align">
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="position-relative">
                                    <!-- Counter - Notifications -->
                                    <i class="bi bi-bell small"></i>
                                    @if(! $notifications->isEmpty())
                                        <span class="indicator" id="notificationsCounter">{{ $notifications->count() }}</span>
                                    @endif
                                </div>
                            </a>

                            <!-- Dropdown - Notifications -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="notificationsDropdown">
                                <div class="dropdown-menu-header">
                                    {{ trans('messages.notifications.notifications') }}
                                </div>

                                @if(! $notifications->isEmpty())
                                    <div id="notifications" class="list-group">
                                        @foreach($notifications as $notification)
                                            <a href="{{ $notification->link ? url($notification->link) : '#' }}" class="list-group-item">
                                                <div class="row g-0 align-items-center">
                                                    <div class="col-2 text-{{ $notification->level }}">
                                                        <span class="d-inline-block rounded-circle p-1 border border-{{ $notification->level }}">
                                                            <i class="bi bi-{{ $notification->icon() }} mx-1"></i>
                                                        </span>
                                                    </div>
                                                    <div class="col-10">
                                                        <p>
                                                            {{ $notification->content }}
                                                        </p>
                                                        <small class="text-body-secondary">
                                                            {{ format_date($notification->created_at, true) }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach

                                        <div class="dropdown-menu-footer">
                                            <a href="{{ route('notifications.read.all') }}" id="readNotifications" class="text-body-secondary">
                                                <span class="d-none spinner-border spinner-border-sm loader" role="status"></span>
                                                {{ trans('messages.notifications.read') }}
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                <div id="noNotificationsLabel" class="dropdown-menu-footer text-success @if(! $notifications->isEmpty()) d-none @endif">
                                    <i class="bi bi-check-lg"></i> {{ trans('messages.notifications.empty') }}
                                </div>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('profile.theme') }}" class="nav-icon @if(! dark_theme()) d-none @endif" data-theme-value="light">
                                <i class="bi bi-sun small" title="{{ trans('messages.theme.light') }}" data-bs-toggle="tooltip"></i>
                            </a>
                            <a href="{{ route('profile.theme') }}" class="nav-icon @if(dark_theme()) d-none @endif" data-theme-value="dark">
                                <i class="bi bi-moon-stars small" title="{{ trans('messages.theme.dark') }}" data-bs-toggle="tooltip"></i>
                            </a>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                <img class="avatar img-fluid rounded me-1" src="{{ auth()->user()->getAvatar() }}" alt="Avatar">
                                <span class="me-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('admin.users.edit', Auth::user()) }}">
                                    <i class="bi bi-person-circle me-1"></i>
                                    {{ trans('admin.nav.profile.profile') }}
                                </a>
                                <a class="dropdown-item" href="{{ route('home') }}">
                                    <i class="bi bi-house me-1"></i>
                                    {{ trans('admin.nav.back') }}
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('logout') }}" data-route="logout">
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    {{ trans('auth.logout') }}
                                </a>
                            </div>
                        </li>

                    </ul>
                </div>

            </nav>

            <main class="content">
                <div class="container-fluid p-0">

                    <h1 class="h3 mb-3">@yield('title', 'Admin')</h1>

                    @include('admin.elements.session-alerts')

                    @yield('content')
                </div>

                <!-- Delete confirm modal -->
                <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title" id="confirmDeleteLabel">{{ trans('admin.delete.title') }}</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">{{ trans('admin.delete.description') }}</div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">
                                    <i class="bi bi-x-lg"></i> {{ trans('messages.actions.cancel') }}
                                </button>
                                <form id="confirmDeleteForm" method="POST">
                                    @method('DELETE')
                                    @csrf

                                    <button class="btn btn-danger" type="submit">
                                        <i class="bi bi-exclamation-triangle"></i> {{ trans('messages.actions.delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="footer">
                <div class="container-fluid">
                    <p class="mb-0 py-2 text-center text-body-secondary">
                        @lang('admin.footer', [
                            'year' => '2019-'.now()->year,
                            'azuriom' => '<a href="https://azuriom.com" target="_blank" rel="noopener noreferrer">Azuriom</a>',
                            'startbootstrap' => '<a href="https://adminkit.io/" target="_blank" rel="noopener noreferrer">AdminKit</a>'
                        ])
                    </p>
                </div>
            </footer>
        </div>
    </div>

<form id="logoutForm" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

@stack('footer-scripts')

</body>
</html>
