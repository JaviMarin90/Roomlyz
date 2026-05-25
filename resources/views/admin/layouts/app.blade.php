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
                <a href="{{ route('admin.users.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'admins' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    Administradores
                </a>
                <a href="#" class="sidebar__link" style="opacity:0.5;cursor:not-allowed" aria-disabled="true"
                   title="Disponible cuando integremos Stripe (Fase 4)">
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
                <a href="{{ route('admin.audit.index') }}"
                   class="sidebar__link {{ ($currentRoute ?? '') === 'audit' ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    {{ __('admin.nav_audit') }}
                </a>
            </nav>

            <div class="sidebar__foot">
                {{-- Selector de idioma del panel admin --}}
                @php
                    $adminLocale = $admin?->idioma_panel ?? 'es';
                    $adminLangs = [
                        'es' => ['name' => 'Español', 'flag' => 'es'],
                        'en' => ['name' => 'English', 'flag' => 'en'],
                        'de' => ['name' => 'Deutsch', 'flag' => 'de'],
                        'fr' => ['name' => 'Français', 'flag' => 'fr'],
                        'it' => ['name' => 'Italiano', 'flag' => 'it'],
                    ];
                @endphp
                <div class="admin-lang">
                    <form method="POST" action="{{ route('admin.locale.update') }}" id="adminLangForm">
                        @csrf
                        <label for="adminLangSelect" class="admin-lang__label">
                            <img src="/img/flags/{{ $adminLangs[$adminLocale]['flag'] ?? 'es' }}.svg" width="22" height="14" alt="">
                        </label>
                        <select id="adminLangSelect" name="locale" onchange="this.form.submit()" class="admin-lang__select">
                            @foreach($adminLangs as $code => $info)
                                <option value="{{ $code }}" @selected($adminLocale === $code)>{{ $info['name'] }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="sidebar__user">
                    <div class="sidebar__user-avatar">{{ $initial }}</div>
                    <div class="sidebar__user-info">
                        <span class="sidebar__user-name">{{ $admin?->nombre ?? '—' }}</span>
                        <span class="sidebar__user-email">{{ $admin?->email ?? '' }}</span>
                    </div>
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
