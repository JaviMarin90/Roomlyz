@php
    $user = auth('hotel')->user();
    $hotel = $user?->hotel;
    $initial = $user ? strtoupper(mb_substr($user->nombre, 0, 1)) : 'H';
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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;600;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="app">

        <aside class="sidebar">
            <div class="sidebar__brand">
                <a href="{{ route('hotel.dashboard') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="Roomlyz">
                </a>
            </div>

            <nav class="sidebar__nav" aria-label="Panel">
                <a href="{{ route('hotel.dashboard') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'dashboard' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="9" rx="1"/>
                        <rect x="14" y="3" width="7" height="5" rx="1"/>
                        <rect x="14" y="12" width="7" height="9" rx="1"/>
                        <rect x="3" y="16" width="7" height="5" rx="1"/>
                    </svg>
                    Mi web
                </a>
                <a href="{{ route('hotel.editor.show') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'editor' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 4h16v16H4z"/><path d="M4 9h16M9 4v16"/>
                    </svg>
                    Editar contenidos
                </a>
                <a href="{{ route('hotel.rooms.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'rooms' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 18V8h10a4 4 0 0 1 4 4v6"/><path d="M3 14h18"/>
                    </svg>
                    Habitaciones
                </a>
                <a href="{{ route('hotel.amenities.edit') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'amenities' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                    Servicios
                </a>
                <a href="{{ route('hotel.gallery.edit') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'gallery' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/>
                    </svg>
                    Galería
                </a>
                <a href="{{ route('hotel.restaurant.edit') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'restaurant' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 2v7a3 3 0 0 0 6 0V2M6 9v13M16 2c0 5 1 7 5 8v12M16 2v10"/>
                    </svg>
                    Restaurante
                </a>
                <a href="{{ route('hotel.analytics.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'analytics' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/>
                    </svg>
                    Estadísticas
                </a>
                <a href="{{ route('hotel.billing.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'billing' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>
                    </svg>
                    Suscripción
                </a>
                <a href="{{ route('hotel.invoices.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'invoices' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    Facturas
                </a>
                <a href="{{ route('hotel.languages.edit') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'languages' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>
                    </svg>
                    {{ __('panel.nav_languages') }}
                </a>
                @if($hotel?->recovery_offer_enabled)
                    <a href="{{ route('hotel.recovery.show') }}"
                       class="sidebar__link {{ ($currentRoute ?? '') === 'recovery' ? 'is-active' : '' }}"
                       style="color:var(--ochre)">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 12a9 9 0 1 0 9-9"/><path d="M3 3v6h6"/>
                        </svg>
                        Recuperar dominio
                    </a>
                @endif
                @php
                    $unread = \App\Models\UserNotification::where('user_id', $user?->id)->whereNull('read_at')->count();
                @endphp
                <a href="{{ route('hotel.notifications.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'notifications' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21a2 2 0 0 0 4 0"/>
                    </svg>
                    {{ __('panel.nav_notifications') }}
                    @if($unread > 0)<span class="sidebar__badge">{{ $unread }}</span>@endif
                </a>
            </nav>

            <div class="sidebar__foot">
                <div class="sidebar__user">
                    <div class="sidebar__user-avatar">{{ $initial }}</div>
                    <div class="sidebar__user-info">
                        <span class="sidebar__user-name">{{ $user?->nombre ?? '—' }}</span>
                        <span class="sidebar__user-email">{{ $hotel?->nombre ?? '' }}</span>
                    </div>
                </div>
                <a href="{{ route('hotel.profile.edit') }}" class="sidebar__logout" style="text-decoration:none;display:flex;align-items:center;gap:0.5rem">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    {{ __('panel.nav_profile') }}
                </a>
                <a href="{{ route('hotel.2fa.show') }}" class="sidebar__logout" style="text-decoration:none;display:flex;align-items:center;gap:0.5rem">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    {{ __('panel.nav_2fa') }}
                </a>
                <a href="{{ route('hotel.password.edit') }}" class="sidebar__logout" style="text-decoration:none;display:flex;align-items:center;gap:0.5rem">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Cambiar contraseña
                </a>
                <form method="POST" action="{{ route('hotel.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar__logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        </svg>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <main class="content">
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
</body>
</html>
