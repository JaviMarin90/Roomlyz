@include('public.layouts.head')

@php
    use App\Support\Icons;

    $locale = $currentLocale ?? 'es';

    // Textos fijos del interfaz (nav, botones) en los 7 idiomas.
    $T = [
        'es' => ['inicio' => 'Inicio', 'galeria' => 'Galería', 'servicios' => 'Servicios', 'contacto' => 'Contacto', 'availability' => 'Consultar disponibilidad', 'book' => 'Reservar', 'menu' => 'Menú', 'rights' => 'Todos los derechos reservados', 'powered' => 'Web creada con Roomlyz'],
        'en' => ['inicio' => 'Home', 'galeria' => 'Gallery', 'servicios' => 'Amenities', 'contacto' => 'Contact', 'availability' => 'Check availability', 'book' => 'Book now', 'menu' => 'Menu', 'rights' => 'All rights reserved', 'powered' => 'Website by Roomlyz'],
        'it' => ['inicio' => 'Home', 'galeria' => 'Galleria', 'servicios' => 'Servizi', 'contacto' => 'Contatti', 'availability' => 'Verifica disponibilità', 'book' => 'Prenota', 'menu' => 'Menu', 'rights' => 'Tutti i diritti riservati', 'powered' => 'Sito creato con Roomlyz'],
        'fr' => ['inicio' => 'Accueil', 'galeria' => 'Galerie', 'servicios' => 'Services', 'contacto' => 'Contact', 'availability' => 'Vérifier la disponibilité', 'book' => 'Réserver', 'menu' => 'Menu', 'rights' => 'Tous droits réservés', 'powered' => 'Site créé avec Roomlyz'],
        'de' => ['inicio' => 'Start', 'galeria' => 'Galerie', 'servicios' => 'Ausstattung', 'contacto' => 'Kontakt', 'availability' => 'Verfügbarkeit prüfen', 'book' => 'Buchen', 'menu' => 'Menü', 'rights' => 'Alle Rechte vorbehalten', 'powered' => 'Website mit Roomlyz'],
        'nl' => ['inicio' => 'Start', 'galeria' => 'Galerij', 'servicios' => 'Voorzieningen', 'contacto' => 'Contact', 'availability' => 'Beschikbaarheid bekijken', 'book' => 'Boeken', 'menu' => 'Menu', 'rights' => 'Alle rechten voorbehouden', 'powered' => 'Website door Roomlyz'],
        'pt' => ['inicio' => 'Início', 'galeria' => 'Galeria', 'servicios' => 'Serviços', 'contacto' => 'Contacto', 'availability' => 'Ver disponibilidade', 'book' => 'Reservar', 'menu' => 'Menu', 'rights' => 'Todos os direitos reservados', 'powered' => 'Site criado com Roomlyz'],
    ];
    $L = $T[$locale] ?? $T['es'];

    // Etiqueta del nav equivalente a "La casa", según el tipo de alojamiento.
    $HOUSE = [
        'la_casa'        => ['es' => 'La casa', 'en' => 'The house', 'it' => 'La casa', 'fr' => 'La maison', 'de' => 'Das Haus', 'nl' => 'Het huis', 'pt' => 'A casa'],
        'el_apartamento' => ['es' => 'El apartamento', 'en' => 'The apartment', 'it' => "L'appartamento", 'fr' => "L'appartement", 'de' => 'Die Wohnung', 'nl' => 'Het appartement', 'pt' => 'O apartamento'],
        'el_hotel'       => ['es' => 'El hotel', 'en' => 'The hotel', 'it' => "L'hotel", 'fr' => "L'hôtel", 'de' => 'Das Hotel', 'nl' => 'Het hotel', 'pt' => 'O hotel'],
        'la_casa_rural'  => ['es' => 'La casa rural', 'en' => 'The country house', 'it' => "L'agriturismo", 'fr' => 'Le gîte rural', 'de' => 'Das Landhaus', 'nl' => 'Het landhuis', 'pt' => 'A casa rural'],
        'el_alojamiento' => ['es' => 'El alojamiento', 'en' => 'The property', 'it' => 'La struttura', 'fr' => "L'hébergement", 'de' => 'Die Unterkunft', 'nl' => 'De accommodatie', 'pt' => 'O alojamento'],
    ];
    $houseKey = $hotel->navHouseLabelKey();
    $houseLabel = $HOUSE[$houseKey][$locale] ?? $HOUSE['la_casa'][$locale] ?? 'La casa';

    // Branding del logo
    $logoUrl = $hotel->logoUrl();
    $logoIcon = $hotel->logo_icon ?: 'flower';

    // Imagen de fondo del hero (primera foto de la galería; fallback genérico)
    $heroImg = $content->imageUrl($content->heroImage())
        ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format';

    $heroFeatures = $content->heroFeatures();
    $featureCards = $content->featureCards();

    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
    $reserveText = $reserve['text'] ?: $L['book'];
@endphp

<body class="plan-basic">

{{-- ============================ HEADER ============================ --}}
<header class="b-header" data-header>
    <div class="b-header__inner">

        {{-- Marca: logo subido o icono SVG + nombre --}}
        <a href="#inicio" class="b-brand" aria-label="{{ $hotel->nombre }}">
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

        {{-- Navegación (anclas a las secciones de la landing) --}}
        <nav class="b-nav" data-nav aria-label="{{ $L['menu'] }}">
            <a href="#inicio" class="b-nav__link is-active">{{ $L['inicio'] }}</a>
            <a href="#la-casa" class="b-nav__link">{{ $houseLabel }}</a>
            <a href="#galeria" class="b-nav__link">{{ $L['galeria'] }}</a>
            <a href="#servicios" class="b-nav__link">{{ $L['servicios'] }}</a>
            <a href="#contacto" class="b-nav__link">{{ $L['contacto'] }}</a>
        </nav>

        {{-- Acciones derecha: botón reservar + selector de idioma --}}
        <div class="b-header__actions">
            @if(! empty($reserve['url']))
                <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                   data-track="booking_click" class="b-btn b-btn--book">{{ $reserveText }}</a>
            @endif

            @include('public.components.lang-switch', ['variant' => 'light'])

            <button type="button" class="b-burger" data-burger aria-expanded="false" aria-label="{{ $L['menu'] }}">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main>

    {{-- ============================ HERO ============================ --}}
    <section class="b-hero" id="inicio">
        <img class="b-hero__bg" src="{{ $heroImg }}" alt="{{ $hotel->nombre }}" loading="eager" fetchpriority="high">
        <div class="b-hero__veil"></div>

        <div class="b-hero__inner">
            <h1 class="b-hero__title" @if($content->hero_title_size) style="--hero-title-size: {{ (int) $content->hero_title_size }}px" @endif>{{ $content->hero_titulo ?: $hotel->nombre }}</h1>

            @if($content->hero_subtitulo)
                <p class="b-hero__sub" @if($content->hero_subtitle_size) style="--hero-sub-size: {{ (int) $content->hero_subtitle_size }}px" @endif>{{ $content->hero_subtitulo }}</p>
            @endif

            {{-- Destacados del hero (3-5) --}}
            @if(count($heroFeatures))
                <ul class="b-highlights">
                    @foreach($heroFeatures as $f)
                        <li class="b-highlight">
                            @if($f['icon'])
                                <span class="b-highlight__icon">{!! Icons::svg($f['icon']) !!}</span>
                            @endif
                            <span class="b-highlight__text">{{ $f['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            {{-- Botones --}}
            <div class="b-hero__cta">
                @if(! empty($reserve['url']))
                    <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                       data-track="booking_click" class="b-btn b-btn--primary b-btn--lg">{{ $reserveText }}</a>
                @endif
                <a href="#contacto" class="b-btn b-btn--outline b-btn--lg">{{ $L['availability'] }}</a>
            </div>
        </div>
    </section>

    {{-- ===================== CARACTERÍSTICAS (tarjetas) ===================== --}}
    @if(count($featureCards))
        <section class="b-features" id="caracteristicas">
            <div class="b-container">
                <ul class="b-features__grid">
                    @foreach($featureCards as $f)
                        <li class="b-feature-card">
                            @if($f['icon'])
                                <span class="b-feature-card__icon">{!! Icons::svg($f['icon']) !!}</span>
                            @endif
                            <span class="b-feature-card__text">{{ $f['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- El resto de secciones (La casa, Galería, Servicios, Contacto) se irán
         construyendo en los siguientes pasos. --}}

</main>

{{-- ============================ FOOTER (provisional) ============================ --}}
<footer class="b-footer">
    <div class="b-container b-footer__row">
        <span>© {{ date('Y') }} {{ $hotel->nombre }} · {{ $L['rights'] }}</span>
        <span class="b-footer__powered">{{ $L['powered'] }}</span>
    </div>
</footer>

<script @nonce>
(function () {
    // Selector de idioma (desplegable con bandera)
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-lang-trigger]');
        var menu = document.querySelector('[data-lang-menu]');
        if (menu) {
            if (trigger) {
                var open = trigger.getAttribute('aria-expanded') === 'true';
                trigger.setAttribute('aria-expanded', String(!open));
                menu.hidden = open;
            } else if (!menu.contains(e.target)) {
                var t = document.querySelector('[data-lang-trigger]');
                if (t) t.setAttribute('aria-expanded', 'false');
                menu.hidden = true;
            }
        }
    });

    // Menú móvil (hamburguesa)
    var burger = document.querySelector('[data-burger]');
    var header = document.querySelector('[data-header]');
    if (burger && header) {
        burger.addEventListener('click', function () {
            var open = header.classList.toggle('is-nav-open');
            burger.setAttribute('aria-expanded', String(open));
        });
        document.querySelectorAll('[data-nav] a').forEach(function (a) {
            a.addEventListener('click', function () {
                header.classList.remove('is-nav-open');
                burger.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Sombra del header al hacer scroll
    if (header) {
        var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
})();
</script>

@include('public.partials.tracking-script')
</body>
</html>
