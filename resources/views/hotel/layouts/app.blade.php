@php
    $user = auth('hotel')->user();
    $hotel = $user?->hotel;
    $initial = $user ? strtoupper(mb_substr($user->nombre, 0, 1)) : 'H';

    // Agrupamos las páginas internas en secciones del menú.
    $currentRoute = $currentRoute ?? '';
    $webRoutes = ['editor', 'rooms', 'amenities', 'gallery', 'restaurant', 'languages', 'contents'];
    $accountRoutes = ['profile', 'password', '2fa', 'notifications', 'gdpr'];
    $billingRoutes = ['billing', 'invoices', 'recovery', 'domain'];

    $unread = $user ? \App\Models\UserNotification::where('user_id', $user->id)->whereNull('read_at')->count() : 0;

    // Estadísticas: solo en plan premium (en demo se ven con banner; en básico bloqueado).
    $isPremium = ($hotel?->plan_activo === 'premium');
    $isTrial = ($hotel?->estado === 'demo');
    $statsRestricted = ! $isPremium;  // muestra la corona en el sidebar

    // Dominio del hotel (custom > demo > original) para mostrarlo en el footer del sidebar.
    $sidebarDomain = $hotel?->dominio_custom ?: ($hotel?->dominio_demo ?: ($hotel?->dominio_original ?: null));
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('panel.nav_default_title') }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('img/icono.png') }}">
    <meta name="theme-color" content="#061829">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;600;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="app">

        <aside class="sidebar" id="rmlz-sidebar">
            <div class="sidebar__brand">
                <a href="{{ route('hotel.dashboard') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="Roomlyz">
                </a>
                {{-- Boton hamburguesa SOLO visible en mobile (CSS oculta en >900px) --}}
                <button type="button" class="sidebar__toggle" id="rmlz-sidebar-toggle"
                        aria-controls="rmlz-sidebar" aria-label="{{ __('panel.nav_open_menu') }}">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>

            <nav class="sidebar__nav" aria-label="Panel">
                {{-- 1. Dashboard --}}
                <a href="{{ route('hotel.dashboard') }}"
                   class="sidebar__link {{ $currentRoute === 'dashboard' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="9" rx="1"/>
                        <rect x="14" y="3" width="7" height="5" rx="1"/>
                        <rect x="14" y="12" width="7" height="9" rx="1"/>
                        <rect x="3" y="16" width="7" height="5" rx="1"/>
                    </svg>
                    @lang('panel.nav_dashboard')
                </a>

                {{-- 2. Mi web --}}
                <a href="{{ route('hotel.mi-web') }}"
                   class="sidebar__link {{ in_array($currentRoute, array_merge(['mi-web'], $webRoutes)) ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>
                    </svg>
                    @lang('panel.nav_my_web')
                </a>

                {{-- 3. Estadísticas (con corona si no es premium) --}}
                <a href="{{ route('hotel.analytics.index') }}"
                   class="sidebar__link {{ $currentRoute === 'analytics' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>
                    </svg>
                    @lang('panel.nav_analytics')
                    @if($statsRestricted)
                        <svg width="16" height="16" viewBox="0 0 24 24" style="margin-left:auto" aria-label="{{ __('panel.nav_premium_only') }}">
                            <defs>
                                <linearGradient id="crwn-g" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#ffd766"/>
                                    <stop offset="100%" stop-color="#d99404"/>
                                </linearGradient>
                            </defs>
                            <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#crwn-g)" stroke="#a06c00" stroke-width=".7" stroke-linejoin="round"/>
                            <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                            <circle cx="4.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                            <circle cx="12" cy="6" r="1.3" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                            <circle cx="19.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                            <circle cx="12" cy="19.3" r=".7" fill="#c83d3d"/>
                        </svg>
                    @endif
                </a>

                {{-- 4. Suscripción --}}
                <a href="{{ route('hotel.billing.index') }}"
                   class="sidebar__link {{ in_array($currentRoute, $billingRoutes) ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>
                    </svg>
                    @lang('panel.nav_billing')
                </a>

                {{-- 5. Soporte --}}
                <a href="{{ route('hotel.tickets.index') }}"
                   class="sidebar__link {{ $currentRoute === 'tickets' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M21 12a4 4 0 0 1-4 4H8l-5 4V6a2 2 0 0 1 2-2h12a4 4 0 0 1 4 4z"/>
                    </svg>
                    @lang('panel.nav_support')
                </a>

                {{-- 6. Cuenta --}}
                <a href="{{ route('hotel.cuenta') }}"
                   class="sidebar__link {{ in_array($currentRoute, array_merge(['cuenta'], $accountRoutes)) ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    @lang('panel.nav_account')
                    @if($unread > 0)<span class="sidebar__badge">{{ $unread }}</span>@endif
                </a>

                {{-- Oferta dominio: condicional, fuera del menú principal --}}
                @if($hotel?->recovery_offer_enabled && ! $hotel?->recovery_offer_paid_at)
                    <a href="{{ route('hotel.recovery.show') }}"
                       class="sidebar__link {{ $currentRoute === 'recovery' ? 'is-active' : '' }}"
                       style="color:#d4a017;font-weight:700">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 12a9 9 0 1 0 9-9"/><path d="M3 3v6h6"/>
                        </svg>
                        @lang('panel.nav_recovery_offer')
                    </a>
                @endif
            </nav>

            <div class="sidebar__foot">
                {{-- Selector de idioma del panel cliente (mismo estilo que el admin) --}}
                @php
                    $panelLocale = $user?->panelLocale() ?? 'es';
                    $panelLangs = [
                        'es' => 'Español',
                        'en' => 'English',
                        'de' => 'Deutsch',
                        'fr' => 'Français',
                        'it' => 'Italiano',
                    ];
                @endphp
                <div class="lang-dropdown" data-lang-dropdown>
                    <button type="button" class="lang-dropdown__current" data-lang-toggle>
                        <img src="/img/flags/{{ $panelLocale }}.svg" width="22" height="14" alt="">
                        <span>{{ $panelLangs[$panelLocale] ?? 'Español' }}</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left:auto">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <ul class="lang-dropdown__menu" data-lang-menu hidden>
                        @foreach($panelLangs as $code => $name)
                            <li>
                                <form method="POST" action="{{ route('hotel.locale.update') }}">
                                    @csrf
                                    <input type="hidden" name="locale" value="{{ $code }}">
                                    <button type="submit" class="lang-dropdown__item {{ $code === $panelLocale ? 'is-active' : '' }}">
                                        <img src="/img/flags/{{ $code }}.svg" width="22" height="14" alt="">
                                        <span>{{ $name }}</span>
                                        @if($code === $panelLocale)<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-left:auto"><polyline points="20 6 9 17 4 12"/></svg>@endif
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="sidebar__user">
                    <div class="sidebar__user-avatar">{{ $initial }}</div>
                    <div class="sidebar__user-info">
                        <span class="sidebar__user-name">{{ $user?->nombre ?? '—' }}</span>
                        <span class="sidebar__user-email" title="{{ $sidebarDomain }}">{{ $sidebarDomain ?: '—' }}</span>
                    </div>
                    <a href="{{ route('hotel.cuenta') }}" class="sidebar__user-edit" title="{{ __('panel.nav_edit_profile') }}" aria-label="{{ __('panel.nav_edit_profile') }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/>
                        </svg>
                    </a>
                </div>
                <form method="POST" action="{{ route('hotel.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar__logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        </svg>
                        @lang('panel.nav_logout')
                    </button>
                </form>
            </div>
        </aside>

        <main class="content">
            @if(session('impersonated_from_admin_id'))
                <div class="impersonate-banner">
                    <span>
                        {!! __('panel.nav_impersonating', ['name' => '<strong>'.e($user?->nombre).'</strong>', 'hotel' => e($hotel?->nombre)]) !!}
                        @if(session('impersonated_admin_name'))
                            · {{ session('impersonated_admin_name') }}
                        @endif
                    </span>
                    <form method="POST" action="{{ route('hotel.impersonate.stop') }}">
                        @csrf
                        <button type="submit" class="impersonate-banner__btn">← {{ __('panel.nav_back_to_admin') }}</button>
                    </form>
                </div>
            @endif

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
    // Sidebar hamburguesa (mobile)
    (function () {
        var btn = document.getElementById('rmlz-sidebar-toggle');
        var bar = document.getElementById('rmlz-sidebar');
        if (btn && bar) {
            btn.addEventListener('click', function () { bar.classList.toggle('is-open'); });
        }
    })();

    // Dropdown idioma del panel cliente (mismo handler que el admin)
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
