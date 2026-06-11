{{-- Accesos rápidos del hotel en la barra superior. Se muestra en CUALQUIER
     sección de la ficha de un hotel (ficha, editar web, marketing, editor…).
     Requiere $hotel (modelo Hotel existente). --}}
@php
    $qDomain = $hotel->dominio_custom ?: ($hotel->dominio_demo ?: $hotel->dominio_original);
    $qBooking = \App\Support\BookingUrl::resolve($hotel)['url'] ?? null;
@endphp
<div class="adminbar__actions">
    @if($qDomain)
        <a href="https://{{ $qDomain }}" target="_blank" rel="noopener" class="adminbar__act adminbar__act--web" title="Ver web pública">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
            Ver web
        </a>
    @endif
    <a href="{{ route('admin.hotels.web.show', [$hotel, 'premium']) }}" class="adminbar__act" title="Editar la web">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
        Editar web
    </a>
    <a href="{{ route('admin.hotels.marketing', $hotel) }}" class="adminbar__act" title="Marketing del hotel">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
        Marketing
    </a>
    @if($hotel->google_place_id)
        <a href="https://www.google.com/maps/place/?q=place_id:{{ $hotel->google_place_id }}" target="_blank" rel="noopener" class="adminbar__link">Ver ficha de Google</a>
    @endif
    @if($qBooking)
        <a href="{{ $qBooking }}" target="_blank" rel="noopener" class="adminbar__link">Ver ficha de Booking</a>
    @endif
</div>
