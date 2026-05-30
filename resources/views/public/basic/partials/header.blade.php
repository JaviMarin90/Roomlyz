@php
    use App\Support\Icons;
    // Header de la web básica. Lo extraemos a un partial para poder
    // reutilizarlo en las páginas legales (aviso-legal, privacidad, cookies)
    // y mantener una sola fuente de verdad.
    //
    // Parámetros (con defaults seguros para que funcione sin argumentos en home):
    //   $navBase    → prefijo de enlaces del nav ('' = home con anchors)
    //   $hideNav    → bool, true para ocultar la nav (paginas legales)
    //   $localeUrls → URLs por idioma del selector (vacío = home por defecto)
    $navBase = $navBase ?? '';
    $hideNav = $hideNav ?? false;
    $localeUrls = $localeUrls ?? [];
@endphp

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

        {{-- Navegación: anclas en la home; oculta en páginas legales --}}
        @if(! $hideNav)
            <nav class="b-nav" data-nav aria-label="{{ $L['menu'] }}">
                <a href="{{ $navBase ?: '#inicio' }}" class="b-nav__link is-active">{{ $L['inicio'] }}</a>
                <a href="{{ $navBase }}#la-casa" class="b-nav__link">{{ $houseLabel }}</a>
                <a href="{{ $navBase }}#galeria" class="b-nav__link">{{ $L['galeria'] }}</a>
                <a href="{{ $navBase }}#servicios" class="b-nav__link">{{ $L['servicios'] }}</a>
                <a href="{{ $navBase }}#contacto" class="b-nav__link">{{ $L['contacto'] }}</a>
            </nav>
        @endif

        {{-- Acciones derecha: botón reservar + selector de idioma --}}
        <div class="b-header__actions">
            @if(! empty($reserve['url'] ?? null))
                <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                   data-track="booking_click" class="b-btn b-btn--book">{{ $reserveText }}</a>
            @endif

            @include('public.components.lang-switch', ['variant' => 'light', 'localeUrls' => $localeUrls])

            @if(! $hideNav)
                <button type="button" class="b-burger" data-burger aria-expanded="false" aria-label="{{ $L['menu'] }}">
                    <span></span><span></span><span></span>
                </button>
            @endif
        </div>
    </div>
</header>
