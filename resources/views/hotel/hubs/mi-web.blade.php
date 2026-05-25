@extends('hotel.layouts.app', [
    'title' => 'Mi web · Roomlyz',
    'currentRoute' => 'mi-web',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ $hotel->nombre }}</span>
            <h1>Mi web</h1>
            <p class="topbar__sub">Edita aquí todo lo que ven tus huéspedes en {{ $hotel->dominio_custom ?: $hotel->dominio_demo }}.</p>
        </div>
        @if($hotel->dominio_custom || $hotel->dominio_demo)
            <a href="https://{{ $hotel->dominio_custom ?: $hotel->dominio_demo }}" target="_blank" rel="noopener" class="btn btn--secondary">
                Ver mi web →
            </a>
        @endif
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <p class="field__hint" style="margin-bottom:1.5rem">
        Tus cambios se revisan brevemente antes de publicarse para evitar errores. Te avisamos cuando estén online.
    </p>

    <div class="hub-grid">
        <a href="{{ route('hotel.editor.show') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M4 4h16v16H4z"/><path d="M4 9h16M9 4v16"/>
                </svg>
            </div>
            <h3>Textos y portada</h3>
            <p>Cambia el título, la descripción, los datos de contacto y la traducción a otros idiomas.</p>
        </a>

        <a href="{{ route('hotel.rooms.index') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 18V8h10a4 4 0 0 1 4 4v6"/><path d="M3 14h18"/>
                </svg>
            </div>
            <h3>Habitaciones</h3>
            <p>Añade habitaciones, capacidades, camas, baños y descripción.</p>
        </a>

        <a href="{{ route('hotel.amenities.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </div>
            <h3>Servicios</h3>
            <p>WiFi, piscina, parking, aire acondicionado... lo que ofreces a tus huéspedes.</p>
        </a>

        <a href="{{ route('hotel.gallery.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/>
                </svg>
            </div>
            <h3>Galería</h3>
            <p>Sube y ordena las fotos de tu hotel. Las procesamos automáticamente.</p>
        </a>

        <a href="{{ route('hotel.restaurant.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 2v7a3 3 0 0 0 6 0V2M6 9v13M16 2c0 5 1 7 5 8v12M16 2v10"/>
                </svg>
            </div>
            <h3>Restaurante</h3>
            <p>Información sobre tu restaurante o desayuno (opcional).</p>
        </a>

        <a href="{{ route('hotel.languages.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>
                </svg>
            </div>
            <h3>Idiomas</h3>
            <p>Activa los idiomas a los que quieres traducir tu web (hasta 7).</p>
        </a>

        <a href="{{ route('hotel.analytics.index') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/>
                </svg>
            </div>
            <h3>Estadísticas</h3>
            <p>Cuántas visitas tiene tu web, de qué países vienen y cuántos pinchan "Reservar".</p>
        </a>
    </div>
@endsection
