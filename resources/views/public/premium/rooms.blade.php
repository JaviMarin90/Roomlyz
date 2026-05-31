@php
    use App\Support\Icons;
    use App\Support\TenantUrl;

    $locale = $currentLocale ?? 'es';

    // --- Cadenas de interfaz (las usan los parciales header/footer) ---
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

    $HOUSE = [
        'la_casa'        => ['es' => 'La casa', 'en' => 'The house', 'it' => 'La casa', 'fr' => 'La maison', 'de' => 'Das Haus', 'nl' => 'Het huis', 'pt' => 'A casa'],
        'el_apartamento' => ['es' => 'El apartamento', 'en' => 'The apartment', 'it' => "L'appartamento", 'fr' => "L'appartement", 'de' => 'Die Wohnung', 'nl' => 'Het appartement', 'pt' => 'O apartamento'],
        'el_hotel'       => ['es' => 'El hotel', 'en' => 'The hotel', 'it' => "L'hotel", 'fr' => "L'hôtel", 'de' => 'Das Hotel', 'nl' => 'Het hotel', 'pt' => 'O hotel'],
        'la_casa_rural'  => ['es' => 'La casa rural', 'en' => 'The country house', 'it' => "L'agriturismo", 'fr' => 'Le gîte rural', 'de' => 'Das Landhaus', 'nl' => 'Het landhuis', 'pt' => 'A casa rural'],
        'el_alojamiento' => ['es' => 'El alojamiento', 'en' => 'The property', 'it' => 'La struttura', 'fr' => "L'hébergement", 'de' => 'Die Unterkunft', 'nl' => 'De accommodatie', 'pt' => 'O alojamento'],
    ];
    $houseKey = $hotel->navHouseLabelKey();
    $houseLabel = $HOUSE[$houseKey][$locale] ?? $HOUSE['la_casa'][$locale] ?? 'La casa';

    $logoUrl = $hotel->logoUrl();
    $logoIcon = $hotel->logo_icon ?: 'flower';

    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
    $reserveText = $reserve['text'] ?: $L['book'];

    // Reseñas (para el enlace del nav)
    $reviewsTitleDefaults = ['es' => 'Reseñas', 'en' => 'Reviews', 'it' => 'Recensioni', 'fr' => 'Avis', 'de' => 'Bewertungen', 'nl' => 'Beoordelingen', 'pt' => 'Avaliações'];
    $reviewsTitle = $content->reviews_title ?: ($reviewsTitleDefaults[$locale] ?? $reviewsTitleDefaults['es']);
    $reviewsList = is_array($content->reviews)
        ? array_filter($content->reviews, fn ($x) => is_array($x) && (trim($x['name'] ?? '') !== '' || trim($x['text'] ?? '') !== ''))
        : [];
    $showReviews = ($hotel->reviews_source ?? 'none') !== 'none' && count($reviewsList) > 0;

    // Sub-cabecera
    $subPhone = $hotel->telefono;
    $subEmail = $hotel->email_contacto;
    $socialNets = array_filter([
        'facebook' => $hotel->social_facebook,
        'instagram' => $hotel->social_instagram,
        'x' => $hotel->social_x,
        'tiktok' => $hotel->social_tiktok,
    ]);
    $socialName = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'tiktok' => 'TikTok'];
    $socialSvg = [
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.8 3.7-3.8 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.5V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>',
        'x' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 3h2.7l-5.9 6.7L21 21h-5.4l-4.2-5.5L6.4 21H3.7l6.3-7.2L3 3h5.5l3.8 5L17.5 3zm-1 16.4h1.5L7.5 4.5H5.9l10.6 14.9z"/></svg>',
        'tiktok' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 3c.3 2.1 1.5 3.4 3.5 3.5v2.6c-1.2.1-2.3-.3-3.5-1v5.7a5.4 5.4 0 1 1-5.4-5.4c.3 0 .6 0 .9.1v2.7c-.3-.1-.6-.1-.9-.1a2.7 2.7 0 1 0 2.7 2.7V3h2.7z"/></svg>',
    ];
    $hasSubbar = $subPhone || $subEmail || count($socialNets);

    $legalLabels = ['es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies'], 'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies']];
    $lglb = $legalLabels[$locale] ?? $legalLabels['en'];

    // --- Contenido de la página de habitaciones ---
    $roomsTitleDefaults = ['es' => 'Habitaciones', 'en' => 'Rooms', 'it' => 'Camere', 'fr' => 'Chambres', 'de' => 'Zimmer', 'nl' => 'Kamers', 'pt' => 'Quartos'];
    $roomsTitle = $content->rooms_title ?: ($roomsTitleDefaults[$locale] ?? $roomsTitleDefaults['es']);
    $roomsSubtitle = $content->rooms_subtitle;
    $roomsHero = $hotel->roomsHeroImageUrl();

    // URLs por idioma (canonical / hreflang / selector → página de habitaciones)
    $roomsLocaleUrls = [];
    foreach ($availableLocales as $loc) {
        $roomsLocaleUrls[$loc] = TenantUrl::rooms($hotel, $loc);
    }
    $pageUrl = TenantUrl::rooms($hotel, $locale);
    $navBase = TenantUrl::premium($hotel, $locale);
    $pageTitle = $roomsTitle.' · '.$hotel->nombre;
    $pageDescription = $roomsSubtitle ?: $roomsTitle;
@endphp
@include('public.layouts.head', [
    'pageTitle' => $pageTitle,
    'pageDescription' => $pageDescription,
    'pageUrl' => $pageUrl,
    'localeUrls' => $roomsLocaleUrls,
])

<body class="plan-premium">

@include('public.premium.partials.header', [
    'navBase' => $navBase,
    'activeNav' => 'rooms',
    'contactUrl' => TenantUrl::contact($hotel, $locale),
    'localeUrls' => $roomsLocaleUrls,
])

<main>
    {{-- Hero: imagen configurable + título + subtítulo --}}
    <section class="b-pagehero">
        @if($roomsHero)
            <img class="b-pagehero__bg" src="{{ $roomsHero }}" alt="" loading="eager">
        @endif
        <div class="b-pagehero__inner">
            <h1 class="b-pagehero__title">{{ $roomsTitle }}</h1>
            @if($roomsSubtitle)
                <p class="b-pagehero__sub">{{ $roomsSubtitle }}</p>
            @endif
        </div>
    </section>

    <section class="b-rooms">
        <div class="b-container">
            @foreach($rooms as $room)
                @php
                    $rt = $room->translation($locale) ?? $room->translation($defaultLocale) ?? $room->translations->first();
                    $roomName = $rt?->nombre ?: '';
                    $roomSub = $rt?->subtitulo;
                    $features = $rt ? $rt->featureList() : [];
                    $photos = array_slice(array_values((array) $room->photos), 0, 3);
                    $roomDesc = trim((string) ($rt?->descripcion_html));
                @endphp
                @if($roomName !== '' || count($features) || count($photos) || $roomDesc !== '')
                    <article class="b-room">
                        <h2 class="b-room__name">{{ $roomName ?: $L['inicio'] }}</h2>
                        @if($roomSub)
                            <p class="b-room__sub">{{ $roomSub }}</p>
                        @endif
                        <div class="b-room__grid">
                            <ul class="b-room__features">
                                @foreach($features as $f)
                                    <li class="b-room__feature">
                                        <span class="b-room__icon">{!! Icons::svg($f['icon'] ?: 'check') !!}</span>
                                        <span>{{ $f['text'] }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if(count($photos))
                                <div class="b-room__gallery" data-room-gallery>
                                    <div class="b-room__slides">
                                        @foreach($photos as $pi => $photo)
                                            <div class="b-room__slide {{ $pi === 0 ? 'is-active' : '' }}">
                                                <img src="{{ $photo }}" alt="{{ $roomName }}" loading="lazy">
                                            </div>
                                        @endforeach
                                    </div>
                                    @if(count($photos) > 1)
                                        <button type="button" class="b-room__nav b-room__nav--prev" data-room-prev aria-label="‹">‹</button>
                                        <button type="button" class="b-room__nav b-room__nav--next" data-room-next aria-label="›">›</button>
                                        <div class="b-room__dots">
                                            @foreach($photos as $pi => $photo)
                                                <button type="button" class="b-room__dot {{ $pi === 0 ? 'is-active' : '' }}" data-room-dot="{{ $pi }}" aria-label="{{ $pi + 1 }}"></button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                        @if($roomDesc !== '')
                            <div class="b-room__desc">{!! \App\Support\Html::clean($roomDesc) !!}</div>
                        @endif
                    </article>
                @endif
            @endforeach
        </div>
    </section>
</main>

@include('public.premium.partials.footer')

<script @nonce>
(function () {
    // Selector de idioma
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-lang-trigger]');
        var menu = document.querySelector('[data-lang-menu]');
        if (!menu) return;
        if (trigger) {
            var open = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(!open));
            menu.hidden = open;
        } else if (!menu.contains(e.target)) {
            var t = document.querySelector('[data-lang-trigger]');
            if (t) t.setAttribute('aria-expanded', 'false');
            menu.hidden = true;
        }
    });
    // Menú móvil
    var burger = document.querySelector('[data-burger]');
    var header = document.querySelector('[data-header]');
    if (burger && header) {
        burger.addEventListener('click', function () {
            var open = header.classList.toggle('is-nav-open');
            burger.setAttribute('aria-expanded', String(open));
        });
        document.querySelectorAll('[data-nav] a').forEach(function (a) {
            a.addEventListener('click', function () { header.classList.remove('is-nav-open'); burger.setAttribute('aria-expanded', 'false'); });
        });
    }
    if (header) {
        var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
    // Carrusel de fotos por habitación (flechas + puntos)
    document.querySelectorAll('[data-room-gallery]').forEach(function (g) {
        var slides = g.querySelectorAll('.b-room__slide');
        var dots = g.querySelectorAll('.b-room__dot');
        if (slides.length < 2) return;
        var idx = 0;
        function show(i) {
            idx = (i + slides.length) % slides.length;
            slides.forEach(function (s, k) { s.classList.toggle('is-active', k === idx); });
            dots.forEach(function (d, k) { d.classList.toggle('is-active', k === idx); });
        }
        var prev = g.querySelector('[data-room-prev]');
        var next = g.querySelector('[data-room-next]');
        if (prev) prev.addEventListener('click', function () { show(idx - 1); });
        if (next) next.addEventListener('click', function () { show(idx + 1); });
        dots.forEach(function (d) { d.addEventListener('click', function () { show(parseInt(d.getAttribute('data-room-dot'), 10) || 0); }); });
    });
})();
</script>

@include('public.premium.partials.whatsapp')

@include('public.partials.tracking-script')
</body>
</html>
