@php
    use App\Support\Icons;
    // Parámetros de página (con valores por defecto para la home):
    //   $navBase   → prefijo de los enlaces del nav ('' en home; URL de la home en otras páginas)
    //   $contactUrl→ destino del enlace "Contacto" (página de contacto)
    //   $activeNav → 'home' | 'contact' (marca el enlace activo)
    //   $localeUrls→ URLs por idioma para el selector (vacío = home por defecto)
    $navBase = $navBase ?? '';
    // Ancla (#fragmento) traducida al idioma actual de cada sección.
    $anc = fn ($k) => '#'.\App\Support\TenantUrl::anchor($k, $currentLocale);
    $contactUrl = $contactUrl ?? ($navBase.$anc('contacto'));
    $activeNav = $activeNav ?? 'home';
    $localeUrls = $localeUrls ?? [];
    // "La casa" es ahora una página propia (incluye habitaciones y galería).
    $laCasaUrl = \App\Support\TenantUrl::laCasa($hotel, $currentLocale);
    $opinionesLabel = ['es' => 'Opiniones', 'en' => 'Reviews', 'it' => 'Opinioni', 'fr' => 'Avis', 'de' => 'Bewertungen', 'nl' => 'Beoordelingen', 'pt' => 'Opiniões'][$currentLocale] ?? 'Opiniones';
    $entornoNav = ['es' => 'El entorno', 'en' => 'The area', 'it' => 'I dintorni', 'fr' => 'Les alentours', 'de' => 'Die Umgebung', 'nl' => 'De omgeving', 'pt' => 'Os arredores'][$currentLocale] ?? 'El entorno';
    $hasEntorno = ($plan ?? 'premium') === 'premium' && is_array($content->entorno_items ?? null)
        && count(array_filter((array) $content->entorno_items, fn ($x) => is_array($x) && (trim($x['title'] ?? '') !== '' || trim($x['description'] ?? '') !== ''))) > 0;
    $restauracionUrl = \App\Support\TenantUrl::restauracion($hotel, $currentLocale);
    $hasRestauracion = ($plan ?? 'premium') === 'premium' && ($hotel->restauracion_type ?? 'none') !== 'none';
    $restauracionNav = ['es' => 'Restauración', 'en' => 'Dining', 'it' => 'Ristorazione', 'fr' => 'Restauration', 'de' => 'Gastronomie', 'nl' => 'Eten & drinken', 'pt' => 'Restauração'][$currentLocale] ?? 'Restauración';

    // Submenú de "La casa": enlaces ancla a las secciones que existan en /la-casa.
    $lcAlojamientoLabel = ['es' => 'El alojamiento', 'en' => 'The property', 'it' => 'La struttura', 'fr' => 'Le logement', 'de' => 'Die Unterkunft', 'nl' => 'De accommodatie', 'pt' => 'O alojamento'][$currentLocale] ?? 'El alojamiento';
    $lcRoomsLabel = ['es' => 'Habitaciones', 'en' => 'Rooms', 'it' => 'Camere', 'fr' => 'Chambres', 'de' => 'Zimmer', 'nl' => 'Kamers', 'pt' => 'Quartos'][$currentLocale] ?? 'Habitaciones';
    $laCasaSub = [];
    if (trim((string) ($content->descripcion ?? '')) !== '') $laCasaSub[] = [$anc('alojamiento'), $lcAlojamientoLabel];
    if (count($content->featureCards()) > 0) $laCasaSub[] = [$anc('servicios'), $L['servicios']];
    if (is_array($content->rooms_items ?? null) && count(array_filter((array) $content->rooms_items, fn ($x) => is_array($x) && (trim($x['title'] ?? '') !== '' || ! empty($x['photos'])))) > 0) $laCasaSub[] = [$anc('habitaciones'), $lcRoomsLabel];
    if (is_array($content->galeria_fotos ?? null) && count($content->galeria_fotos) > 0) $laCasaSub[] = [$anc('galeria'), $L['galeria']];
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
                    <a href="mailto:{{ $subEmail }}" class="b-topbar__item b-topbar__item--email" data-track="email_click">{!! Icons::svg('mail') !!}<span>{{ $subEmail }}</span></a>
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
        <a href="{{ $navBase ?: $anc('inicio') }}" class="b-brand" aria-label="{{ $hotel->nombre }}">
            @if($logoUrl)
                <img class="b-brand__img" src="{{ $logoUrl }}" alt="{{ $hotel->nombre }}"
                     @if($hotel->logo_width) style="width: {{ (int) $hotel->logo_width }}px; height: auto; max-height: none;" @endif>
            @else
                <span class="b-brand__icon" @if($hotel->logo_icon_color) style="color: {{ $hotel->logo_icon_color }}" @endif>
                    {!! Icons::svg($logoIcon) !!}
                </span>
                <span class="b-brand__name" @if($hotel->logo_text_color) style="color: {{ $hotel->logo_text_color }}" @endif>{{ $hotel->nombre }}</span>
            @endif
        </a>

        {{-- Navegación (anclas a las secciones de la home; en otras páginas llevan a la home) --}}
        <nav class="b-nav" data-nav aria-label="{{ $L['menu'] }}">
            <a href="{{ $navBase ?: $anc('inicio') }}" class="b-nav__link {{ $activeNav === 'home' ? 'is-active' : '' }}">{{ $L['inicio'] }}</a>
            <div class="b-nav__item{{ count($laCasaSub) ? ' b-nav__item--has-sub' : '' }}">
                <a href="{{ $laCasaUrl }}" class="b-nav__link {{ $activeNav === 'lacasa' ? 'is-active' : '' }}">{{ $houseLabel }}</a>
                @if(count($laCasaSub))
                    <div class="b-nav__sub">
                        @foreach($laCasaSub as $s)
                            <a href="{{ $laCasaUrl }}{{ $s[0] }}" class="b-nav__sublink">{{ $s[1] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
            @if($hasEntorno)
                <a href="{{ $navBase }}{{ $anc('entorno') }}" class="b-nav__link">{{ $entornoNav }}</a>
            @endif
            @if($hasRestauracion)
                <a href="{{ $restauracionUrl }}" class="b-nav__link {{ $activeNav === 'restauracion' ? 'is-active' : '' }}">{{ $restauracionNav }}</a>
            @endif
            @if($showReviews)
                <a href="{{ $navBase }}{{ $anc('reviews') }}" class="b-nav__link">{{ $opinionesLabel }}</a>
            @endif
            <a href="{{ $contactUrl }}" class="b-nav__link {{ $activeNav === 'contact' ? 'is-active' : '' }}">{{ $L['contacto'] }}</a>
        </nav>

        {{-- Acciones derecha: botón reservar + selector de idioma --}}
        <div class="b-header__actions">
            @include('public.components.reserve-cta', ['reserve' => $reserve, 'reserveText' => $reserveText, 'ctaClass' => 'b-btn b-btn--book', 'ctaStyle' => 'header'])

            @include('public.components.lang-switch', ['variant' => 'light', 'localeUrls' => $localeUrls])

            <button type="button" class="b-burger" data-burger aria-expanded="false" aria-label="{{ $L['menu'] }}">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

@include('public.premium.partials.availability-modal', ['reserve' => $reserve])
