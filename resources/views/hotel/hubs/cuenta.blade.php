@extends('hotel.layouts.app', [
    'title' => 'Mi cuenta · Roomlyz',
    'currentRoute' => 'cuenta',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ $user->nombre }}</span>
            <h1>Mi cuenta</h1>
            <p class="topbar__sub">Tu perfil, contraseña, seguridad y notificaciones.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <div class="hub-grid">
        <a href="{{ route('hotel.profile.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                </svg>
            </div>
            <h3>Mis datos</h3>
            <p>Nombre, email de contacto e idioma del panel.</p>
            <span class="hub-card__meta">{{ $user->email }}</span>
        </a>

        <a href="{{ route('hotel.password.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h3>Contraseña</h3>
            <p>Cambia la contraseña que usas para entrar al panel.</p>
        </a>

        <a href="{{ route('hotel.2fa.show') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <h3>Verificación en 2 pasos</h3>
            <p>Protege tu cuenta con un código del móvil.</p>
            <span class="hub-card__meta">
                @if($user->two_factor_enabled)
                    <span style="color:#0a8754;font-weight:700">Activada</span>
                @else
                    Desactivada
                @endif
            </span>
        </a>

        <a href="{{ route('hotel.notifications.index') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21a2 2 0 0 0 4 0"/>
                </svg>
            </div>
            <h3>Notificaciones</h3>
            <p>Avisos de cambios aprobados, rechazados, novedades...</p>
            <span class="hub-card__meta">
                @if($unread > 0)
                    <span style="color:#0071c2;font-weight:700">{{ $unread }} sin leer</span>
                @else
                    Todo al día
                @endif
            </span>
        </a>

        <a href="{{ route('hotel.gdpr.show') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
            <h3>Privacidad (RGPD)</h3>
            <p>Descarga tus datos o solicita la eliminación de tu cuenta.</p>
        </a>
    </div>
@endsection
