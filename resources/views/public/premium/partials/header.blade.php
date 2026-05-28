@php
    use App\Support\Icons;
    // Parámetros de página (con valores por defecto para la home):
    //   $navBase   → prefijo de los enlaces del nav ('' en home; URL de la home en otras páginas)
    //   $contactUrl→ destino del enlace "Contacto" (página de contacto)
    //   $activeNav → 'home' | 'contact' (marca el enlace activo)
    //   $localeUrls→ URLs por idioma para el selector (vacío = home por defecto)
    $navBase = $navBase ?? '';
    $contactUrl = $contactUrl ?? ($navBase.'#contacto');
    $activeNav = $activeNav ?? 'home';
    $localeUrls = $localeUrls ?? [];
    // Enlace a la página de Habitaciones (solo si el hotel tiene habitaciones publicadas)
    $roomsUrl = \App\Support\TenantUrl::rooms($hotel, $currentLocale);
    $hasRooms = $hotel->rooms()->where('publicado', true)->exists();
    $roomsLabel = ['es' => 'Habitaciones', 'en' => 'Rooms', 'it' => 'Camere', 'fr' => 'Chambres', 'de' => 'Zimmer', 'nl' => 'Kamers', 'pt' => 'Quartos'][$currentLocale] ?? 'Habitaciones';
@endphp

{{-- ============================ SUB-CABECERA ============================ --}}
@if($hasSubbar)
    <div class="b-topbar">
        <div class="b-topbar__inner">
            <div class="b-topbar__group">
                @if($subPhone)
                    <a href="tel:{{ $subPhone }}" class="b-topbar__item" data-track="phone_click">{!! Icons::svg('phone') !!}<span>{{ $subPhone }}</span></a>
                @endif
                @if($subEmail)
                    <a href="mailto:{{ $subEmail }}" class="b-topbar__item" data-track="email_click">{!! Icons::svg('mail') !!}<span>{{ $subEmail }}</span></a>
                @endif
            </div>
            @if(count($socialNets))
                <div class="b-topbar__group b-topbar__social">
                    @foreach($socialNets as $key => $url)
                        <a href="{{ $url }}" target="_blank" rel="nofollow noopener" class="b-topbar__item" aria-label="{{ $socialName[$key] }}">
                            {!! $socialSvg[$key] !!}<span>{{ $socialName[$key] }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endif

{{-- ============================ HEADER ============================ --}}
<header class="b-header" data-header>
    <div class="b-header__inner">

        {{-- Marca: logo subido o icono SVG + nombre --}}
        <a href="{{ $navBase ?: '#inicio' }}" class="b-brand" aria-label="{{ $hotel->nombre }}">
            @if($logoUrl)
                <img class="b-brand__img" src="{{ $logoUrl }}" alt="{{ $hotel->nombre }}"
                     @if($hotel->logo_width) style="width: {{ (int) $hotel->logo_width }}px" @endif>
            @else
                <span class="b-brand__icon" @if($hotel->logo_icon_color) style="color: {{ $hotel->logo_icon_color }}" @endif>
                    {!! Icons::svg($logoIcon) !!}
                </span>
                <span class="b-brand__name" @if($hotel->logo_text_color) style="color: {{ $hotel->logo_text_color }}" @endif>{{ $hotel->nombre }}</span>
            @endif
        </a>

        {{-- Navegación (anclas a las secciones de la home; en otras páginas llevan a la home) --}}
        <nav class="b-nav" data-nav aria-label="{{ $L['menu'] }}">
            <a href="{{ $navBase ?: '#inicio' }}" class="b-nav__link {{ $activeNav === 'home' ? 'is-active' : '' }}">{{ $L['inicio'] }}</a>
            <a href="{{ $navBase }}#la-casa" class="b-nav__link">{{ $houseLabel }}</a>
            @if($hasRooms)
                <a href="{{ $roomsUrl }}" class="b-nav__link {{ $activeNav === 'rooms' ? 'is-active' : '' }}">{{ $roomsLabel }}</a>
            @endif
            <a href="{{ $navBase }}#galeria" class="b-nav__link">{{ $L['galeria'] }}</a>
            <a href="{{ $navBase }}#servicios" class="b-nav__link">{{ $L['servicios'] }}</a>
            @if($showReviews)
                <a href="{{ $navBase }}#reviews" class="b-nav__link">{{ $reviewsTitle }}</a>
            @endif
            <a href="{{ $contactUrl }}" class="b-nav__link {{ $activeNav === 'contact' ? 'is-active' : '' }}">{{ $L['contacto'] }}</a>
        </nav>

        {{-- Acciones derecha: botón reservar + selector de idioma --}}
        <div class="b-header__actions">
            @if(! empty($reserve['url']))
                <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                   data-track="booking_click" class="b-btn b-btn--book">
                    <span class="b-btn--book__text">{{ $reserveText }}</span>
                    <svg class="b-btn--book__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="17" rx="2"/><path d="M16 2.5v4M8 2.5v4M3 9.5h18"/></svg>
                </a>
            @endif

            @include('public.components.lang-switch', ['variant' => 'light', 'localeUrls' => $localeUrls])

            <button type="button" class="b-burger" data-burger aria-expanded="false" aria-label="{{ $L['menu'] }}">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
