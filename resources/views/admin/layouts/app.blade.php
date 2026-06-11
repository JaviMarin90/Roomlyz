@php
    $admin = auth('admin')->user();
    $initial = $admin ? strtoupper(mb_substr($admin->nombre, 0, 1)) : 'R';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Panel · Roomlyz' }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('img/icono.png') }}">
    <meta name="theme-color" content="#061829">

    {{-- PWA: permite "Añadir a pantalla de inicio" y abrir como app a pantalla completa --}}
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Roomlyz">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;600;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="app">

        {{-- ============ SIDEBAR ============ --}}
        <aside class="sidebar">
            <div class="sidebar__brand">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="Roomlyz">
                </a>
                <button type="button" class="sidebar__toggle" data-sidebar-toggle aria-label="Abrir menú" aria-expanded="false">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>

            <nav class="sidebar__nav" aria-label="Panel">
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'dashboard' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="9" rx="1"/>
                        <rect x="14" y="3" width="7" height="5" rx="1"/>
                        <rect x="14" y="12" width="7" height="9" rx="1"/>
                        <rect x="3" y="16" width="7" height="5" rx="1"/>
                    </svg>
                    {{ __('admin.nav_dashboard') }}
                </a>
                <a href="{{ route('admin.site.edit') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'site' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M2 12h20"/>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                    </svg>
                    Web Roomlyz.com
                </a>
                <a href="{{ route('admin.hotels.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'hotels' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 21V8l9-5 9 5v13"/><path d="M9 21V12h6v9"/>
                    </svg>
                    {{ __('admin.nav_hotels') }}
                </a>
                <a href="{{ route('admin.analytics.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'analytics' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/>
                    </svg>
                    {{ __('admin.nav_analytics') }}
                </a>
                @php
                    $pendingDrafts = \App\Models\ContentDraft::where('status', 'pending')->count();
                @endphp
                <a href="{{ route('admin.drafts.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'drafts' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    Aprobaciones
                    @if($pendingDrafts > 0)
                        <span class="sidebar__badge">{{ $pendingDrafts }}</span>
                    @endif
                </a>
                @php
                    $openTickets = \App\Models\Ticket::where('estado', 'abierto')->count();
                @endphp
                <a href="{{ route('admin.tickets.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'tickets' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M21 12a4 4 0 0 1-4 4H8l-5 4V6a2 2 0 0 1 2-2h12a4 4 0 0 1 4 4z"/>
                    </svg>
                    Tickets de soporte
                    @if($openTickets > 0)
                        <span class="sidebar__badge" style="background:#d92d20;color:#fff;border-radius:999px;padding:1px 8px;font-weight:700">{{ $openTickets }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'admins' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    Administradores
                </a>
                <a href="{{ route('admin.subscriptions.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'subscriptions' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>
                    </svg>
                    {{ __('admin.nav_subscriptions') }}
                </a>
                <a href="{{ route('admin.settings.edit') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'settings' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    {{ __('admin.nav_settings') }}
                </a>
                @php
                    $unreadNotifications = \App\Models\AdminNotification::unread()->active()->count();
                @endphp
                <a href="{{ route('admin.notifications.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'notifications' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    {{ __('admin.nav_notifications') }}
                    @if($unreadNotifications > 0)
                        <span class="sidebar__badge" style="background:#d92d20;color:#fff;border-radius:999px;padding:1px 8px;font-weight:700">{{ $unreadNotifications }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.audit.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'audit' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    {{ __('admin.nav_audit') }}
                </a>
            </nav>

            <div class="sidebar__foot">
                {{-- Selector idioma admin (dropdown custom con banderas) --}}
                @php
                    $adminLocale = $admin?->idioma_panel ?? 'es';
                    $adminLangs = [
                        'es' => 'Español',
                        'en' => 'English',
                        'de' => 'Deutsch',
                        'fr' => 'Français',
                        'it' => 'Italiano',
                    ];
                @endphp
                <div class="lang-dropdown" data-lang-dropdown>
                    <button type="button" class="lang-dropdown__current" data-lang-toggle>
                        <img src="/img/flags/{{ $adminLocale }}.svg" width="22" height="14" alt="">
                        <span>{{ $adminLangs[$adminLocale] ?? 'Español' }}</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left:auto">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <ul class="lang-dropdown__menu" data-lang-menu hidden>
                        @foreach($adminLangs as $code => $name)
                            <li>
                                <form method="POST" action="{{ route('admin.locale.update') }}">
                                    @csrf
                                    <input type="hidden" name="locale" value="{{ $code }}">
                                    <button type="submit" class="lang-dropdown__item {{ $code === $adminLocale ? 'is-active' : '' }}">
                                        <img src="/img/flags/{{ $code }}.svg" width="22" height="14" alt="">
                                        <span>{{ $name }}</span>
                                        @if($code === $adminLocale)<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-left:auto"><polyline points="20 6 9 17 4 12"/></svg>@endif
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="sidebar__user">
                    <div class="sidebar__user-avatar">{{ $initial }}</div>
                    <div class="sidebar__user-info">
                        <span class="sidebar__user-name">{{ $admin?->nombre ?? '—' }}</span>
                        <span class="sidebar__user-email">{{ $admin?->email ?? '' }}</span>
                    </div>
                    <a href="{{ route('admin.profile.edit') }}" class="sidebar__user-edit" title="Editar perfil">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/>
                        </svg>
                    </a>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar__logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        </svg>
                        {{ __('admin.nav_logout') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- ============ CONTENT ============ --}}
        <main class="content">
            {{-- Barra superior pegajosa con acceso rapido (estilo admin bar de WordPress) --}}
            <div class="adminbar">
                <a href="{{ route('admin.hotels.create') }}" class="adminbar__new">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Nuevo hotel
                </a>
                {{-- Accesos rápidos visibles en cualquier sección de la ficha de un hotel. --}}
                @if(isset($hotel) && $hotel instanceof \App\Models\Hotel && $hotel->exists)
                    @include('admin.partials.hotel-quickbar')
                @endif
            </div>

            @hasSection('topbar')
                <header class="topbar">
                    @yield('topbar')
                </header>
            @endif

            <div class="content-body">
                @yield('content')
            </div>
        </main>

    </div>

    <script @nonce>
    // Menú lateral en móvil: el botón hamburguesa abre/cierra el drawer.
    (function () {
        var sidebar = document.querySelector('.sidebar');
        var toggle = document.querySelector('[data-sidebar-toggle]');
        if (!sidebar || !toggle) return;
        toggle.addEventListener('click', function () {
            var open = sidebar.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        // Al pulsar un enlace del menú, lo cerramos (en móvil navega a otra página).
        sidebar.querySelectorAll('.sidebar__nav a').forEach(function (a) {
            a.addEventListener('click', function () {
                sidebar.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    })();

    // Dropdown idioma admin
    document.addEventListener('click', function (e) {
        var toggle = e.target.closest('[data-lang-toggle]');
        var dropdown = document.querySelector('[data-lang-dropdown]');
        var menu = document.querySelector('[data-lang-menu]');
        if (!dropdown || !menu) return;
        if (toggle && dropdown.contains(toggle)) {
            menu.hidden = !menu.hidden;
            return;
        }
        if (!menu.hidden && !dropdown.contains(e.target)) {
            menu.hidden = true;
        }
    });
    </script>
</body>
</html>
