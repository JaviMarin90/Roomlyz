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

    // Branding
    $logoUrl = $hotel->logoUrl();
    $logoIcon = $hotel->logo_icon ?: 'flower';

    // Botón de reserva (lo pasa el controlador)
    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
    $reserveText = $reserve['text'] ?: $L['book'];

    // Reseñas (para el enlace "Opiniones" del nav)
    $reviewsTitleDefaults = ['es' => 'Opiniones', 'en' => 'Reviews', 'it' => 'Opinioni', 'fr' => 'Avis', 'de' => 'Bewertungen', 'nl' => 'Beoordelingen', 'pt' => 'Opiniões'];
    $reviewsTitle = $content->reviews_title ?: ($reviewsTitleDefaults[$locale] ?? $reviewsTitleDefaults['es']);
    $reviewsList = is_array($content->reviews)
        ? array_filter($content->reviews, fn ($x) => is_array($x) && (trim($x['name'] ?? '') !== '' || trim($x['text'] ?? '') !== ''))
        : [];
    $showReviews = count($reviewsList) > 0;

    // Sub-cabecera (teléfono, email, redes)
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

    // Etiquetas legales del footer
    $legalLabels = ['es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies'], 'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies']];
    $lglb = $legalLabels[$locale] ?? $legalLabels['en'];

    // --- Contenido de "La casa" ---
    $aboutDefaults = ['es' => 'Acerca de este espacio', 'en' => 'About this place', 'it' => 'Informazioni su questo spazio', 'fr' => 'À propos de cet espace', 'de' => 'Über diese Unterkunft', 'nl' => 'Over deze plek', 'pt' => 'Sobre este espaço'];
    $aboutTitle = $content->about_title ?: ($aboutDefaults[$locale] ?? $aboutDefaults['es']);
    $heroSub = trim((string) ($content->hero_subtitulo ?? ''));
    $featureCards = $content->featureCards(); // servicios y zonas comunes

    $descHtml = trim((string) $content->descripcion);
    if ($descHtml !== '' && strip_tags($descHtml) === $descHtml) {
        $descHtml = '<p>'.implode('</p><p>', array_filter(preg_split('/\n\n+/', $descHtml))).'</p>';
    }

    // Imagen de cabecera: la de "Acerca de este espacio"; si no, la portada de la galería.
    $heroImg = $hotel->aboutImageUrl()
        ?? $content->imageUrl($content->heroImage())
        ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format';

    // Galería (premium: todas)
    $gallery = is_array($content->galeria_fotos) ? array_values($content->galeria_fotos) : [];
    $galleryUrls = [];
    foreach ($gallery as $g) {
        $u = $content->imageUrl(is_array($g) ? ($g['path'] ?? null) : $g);
        if ($u) $galleryUrls[] = $u;
    }

    // Habitaciones (resumen): fotos (1-3) + nombre + subtítulo, desde el contenido.
    $roomCards = [];
    foreach ((array) ($content->rooms_items ?? []) as $rm) {
        if (! is_array($rm)) continue;
        $rName = trim((string) ($rm['title'] ?? ''));
        $photos = array_slice(array_values(array_filter(array_map(fn ($p) => trim((string) $p), (array) ($rm['photos'] ?? [])))), 0, 3);
        if ($rName === '' && empty($photos)) continue;
        $roomCards[] = [
            'name' => $rName,
            'sub' => trim((string) ($rm['subtitle'] ?? '')),
            'photos' => $photos,
        ];
    }

    // Etiquetas de la tabla de contenidos
    $tocAlojamiento = ['es' => 'El alojamiento', 'en' => 'The property', 'it' => 'La struttura', 'fr' => 'Le logement', 'de' => 'Die Unterkunft', 'nl' => 'De accommodatie', 'pt' => 'O alojamento'][$locale] ?? 'El alojamiento';
    $roomsLabel = ['es' => 'Habitaciones', 'en' => 'Rooms', 'it' => 'Camere', 'fr' => 'Chambres', 'de' => 'Zimmer', 'nl' => 'Kamers', 'pt' => 'Quartos'][$locale] ?? 'Habitaciones';
    $lcMore = ['es' => ['more' => 'Leer más', 'less' => 'Leer menos'], 'en' => ['more' => 'Read more', 'less' => 'Read less'], 'it' => ['more' => 'Leggi tutto', 'less' => 'Mostra meno'], 'fr' => ['more' => 'Voir plus', 'less' => 'Voir moins'], 'de' => ['more' => 'Mehr lesen', 'less' => 'Weniger lesen'], 'nl' => ['more' => 'Meer lezen', 'less' => 'Minder lezen'], 'pt' => ['more' => 'Ler mais', 'less' => 'Ler menos']][$locale] ?? ['more' => 'Leer más', 'less' => 'Leer menos'];

    // URLs por idioma (canonical, hreflang y selector apuntan a esta página)
    $laCasaLocaleUrls = [];
    foreach ($availableLocales as $loc) {
        $laCasaLocaleUrls[$loc] = TenantUrl::laCasa($hotel, $loc);
    }
    $pageUrl = TenantUrl::laCasa($hotel, $locale);
    $navBase = TenantUrl::premium($hotel, $locale);
    $pageTitle = $aboutTitle.' · '.$hotel->nombre;
    $pageDescription = $heroSub ?: ($content->meta_description ?: $aboutTitle);
@endphp
@include('public.layouts.head', [
    'pageTitle' => $pageTitle,
    'pageDescription' => $pageDescription,
    'pageUrl' => $pageUrl,
    'localeUrls' => $laCasaLocaleUrls,
])

<body class="plan-premium">

{{-- Datos estructurados de las habitaciones (Room) --}}
@php
    $ldRoomList = [];
    $ldRoomPos = 1;
    foreach ($roomCards as $rc) {
        if (trim((string) $rc['name']) === '') { continue; }
        $rImgs = [];
        foreach (($rc['photos'] ?? []) as $p) { $u = $content->imageUrl($p); if ($u) { $rImgs[] = $u; } }
        $room = array_filter([
            '@type' => 'Room',
            'name' => $rc['name'],
            'description' => $rc['sub'] ?: null,
            'image' => $rImgs ?: null,
        ], fn ($v) => $v !== null && $v !== []);
        $ldRoomList[] = ['@type' => 'ListItem', 'position' => $ldRoomPos++, 'item' => $room];
    }
@endphp
@if($ldRoomList)
<script type="application/ld+json" @nonce>
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => $roomsLabel, 'itemListElement' => $ldRoomList], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

@include('public.premium.partials.preview-banner')

@include('public.premium.partials.header', [
    'navBase' => $navBase,
    'activeNav' => 'lacasa',
    'contactUrl' => \App\Support\TenantUrl::contact($hotel, $locale),
    'localeUrls' => $laCasaLocaleUrls,
])

<main>
    {{-- Hero --}}
    <section class="b-pagehero">
        <img class="b-pagehero__bg" src="{{ $heroImg }}" alt="{{ $aboutTitle }}" loading="eager">
        <div class="b-pagehero__inner">
            <h1 class="b-pagehero__title">{{ $aboutTitle }}</h1>
            @if($heroSub !== '')<p class="b-pagehero__sub">{{ $heroSub }}</p>@endif
        </div>
    </section>

    {{-- Tabla de contenidos (anclas a las secciones de abajo) --}}
    <nav class="b-lctoc" aria-label="{{ $aboutTitle }}">
        <div class="b-container b-lctoc__inner">
            <a href="#{{ \App\Support\TenantUrl::anchor('alojamiento', $currentLocale) }}" class="b-lctoc__btn">{{ $tocAlojamiento }}</a>
            @if(count($featureCards))<a href="#{{ \App\Support\TenantUrl::anchor('servicios', $currentLocale) }}" class="b-lctoc__btn">{{ $L['servicios'] }}</a>@endif
            @if(count($roomCards))<a href="#{{ \App\Support\TenantUrl::anchor('habitaciones', $currentLocale) }}" class="b-lctoc__btn">{{ $roomsLabel }}</a>@endif
            @if(count($galleryUrls))<a href="#{{ \App\Support\TenantUrl::anchor('galeria', $currentLocale) }}" class="b-lctoc__btn">{{ $L['galeria'] }}</a>@endif
        </div>
    </nav>

    {{-- El alojamiento (descripción completa) --}}
    @if($descHtml !== '')
        <section class="b-lcsection" id="{{ \App\Support\TenantUrl::anchor('alojamiento', $currentLocale) }}">
            <div class="b-container b-container--narrow">
                <h2 class="b-section-title b-section-title--center">{{ $tocAlojamiento }}</h2>
                <div class="b-prose">{!! \App\Support\Html::clean($descHtml) !!}</div>
            </div>
        </section>
    @endif

    {{-- Servicios y zonas comunes (sin título, fondo verdoso; va justo tras la descripción) --}}
    @if(count($featureCards))
        <section class="b-services" id="{{ \App\Support\TenantUrl::anchor('servicios', $currentLocale) }}">
            <div class="b-container">
                <ul class="b-amenities">
                    @foreach($featureCards as $f)
                        <li class="b-amenity">
                            <span class="b-amenity__icon">{!! Icons::svg($f['icon'] ?: 'star') !!}</span>
                            <span class="b-amenity__text">{{ $f['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Habitaciones (resumen: imagen + nombre + descripción breve) --}}
    @if(count($roomCards))
        <section class="b-lcsection b-lcsection--alt" id="{{ \App\Support\TenantUrl::anchor('habitaciones', $currentLocale) }}">
            <div class="b-container">
                <h2 class="b-section-title b-section-title--center">{{ $roomsLabel }}</h2>
                <div class="b-lcrooms">
                    @foreach($roomCards as $rc)
                        <article class="b-lcroom">
                            @if(count($rc['photos']))
                                <div class="b-lcroom__media" data-room-gallery>
                                    @foreach($rc['photos'] as $pi => $ph)
                                        <img src="{{ $ph }}" alt="{{ $rc['name'] }}" loading="lazy" class="b-lcroom__slide {{ $pi === 0 ? 'is-active' : '' }}" data-room-slide>
                                    @endforeach
                                    @if(count($rc['photos']) > 1)
                                        <button type="button" class="b-lcroom__nav b-lcroom__nav--prev" data-room-prev aria-label="Anterior">‹</button>
                                        <button type="button" class="b-lcroom__nav b-lcroom__nav--next" data-room-next aria-label="Siguiente">›</button>
                                        <div class="b-lcroom__dots">
                                            @foreach($rc['photos'] as $pi => $ph)<span class="b-lcroom__dot {{ $pi === 0 ? 'is-active' : '' }}" data-room-dot></span>@endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif
                            <div class="b-lcroom__body">
                                <h3 class="b-lcroom__name">{{ $rc['name'] }}</h3>
                                @if($rc['sub'] !== '')
                                    <p class="b-lcroom__sub">{{ $rc['sub'] }}</p>
                                    <button type="button" class="b-lcroom__more" data-room-more hidden>{{ $lcMore['more'] }}</button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Galería --}}
    @if(count($galleryUrls))
        <section class="b-gallery" id="{{ \App\Support\TenantUrl::anchor('galeria', $currentLocale) }}">
            <div class="b-container">
                <h2 class="b-section-title b-section-title--center">{{ $L['galeria'] }}</h2>
                <div class="b-gallery__grid">
                    @foreach($galleryUrls as $i => $url)
                        <button type="button" class="b-gallery__item" data-lightbox-open="{{ $i }}">
                            <img src="{{ $url }}" alt="" loading="lazy">
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="b-lightbox" data-lightbox hidden>
            <button class="b-lightbox__close" data-lightbox-close aria-label="Cerrar">×</button>
            <button class="b-lightbox__nav b-lightbox__nav--prev" data-lightbox-prev aria-label="Anterior">‹</button>
            <img class="b-lightbox__img" data-lightbox-img src="" alt="">
            <button class="b-lightbox__nav b-lightbox__nav--next" data-lightbox-next aria-label="Siguiente">›</button>
        </div>
    @endif

    {{-- Contacto y reservas (misma card que en la home) --}}
    @include('public.premium.partials.contact-card')
</main>

@include('public.premium.partials.footer')

<script @nonce>
(function () {
    // Selector de idioma (desplegable)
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
    // Menú móvil (hamburguesa)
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
    // Sombra del header al hacer scroll
    if (header) {
        var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Lightbox de la galería
    (function () {
        var modal = document.querySelector('[data-lightbox]');
        if (!modal) return;
        var imgEl = modal.querySelector('[data-lightbox-img]');
        var items = Array.prototype.map.call(
            document.querySelectorAll('[data-lightbox-open] img'),
            function (im) { return im.getAttribute('src'); }
        );
        var idx = 0;
        function show(i) { idx = (i + items.length) % items.length; imgEl.src = items[idx]; }
        function open(i) { show(i); modal.hidden = false; document.body.style.overflow = 'hidden'; }
        function close() { modal.hidden = true; imgEl.src = ''; document.body.style.overflow = ''; }
        document.querySelectorAll('[data-lightbox-open]').forEach(function (btn) {
            btn.addEventListener('click', function () { open(parseInt(btn.getAttribute('data-lightbox-open'), 10) || 0); });
        });
        modal.querySelector('[data-lightbox-next]').addEventListener('click', function (e) { e.stopPropagation(); show(idx + 1); });
        modal.querySelector('[data-lightbox-prev]').addEventListener('click', function (e) { e.stopPropagation(); show(idx - 1); });
        modal.querySelector('[data-lightbox-close]').addEventListener('click', close);
        modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
        document.addEventListener('keydown', function (e) {
            if (modal.hidden) return;
            if (e.key === 'Escape') close();
            else if (e.key === 'ArrowRight') show(idx + 1);
            else if (e.key === 'ArrowLeft') show(idx - 1);
        });
    })();

    // Carrusel de fotos por habitación (flechas + puntos).
    document.querySelectorAll('[data-room-gallery]').forEach(function (gal) {
        var slides = gal.querySelectorAll('[data-room-slide]');
        if (slides.length < 2) return;
        var dots = gal.querySelectorAll('[data-room-dot]');
        var cur = 0;
        function go(n) {
            cur = (n + slides.length) % slides.length;
            slides.forEach(function (s, i) { s.classList.toggle('is-active', i === cur); });
            dots.forEach(function (d, i) { d.classList.toggle('is-active', i === cur); });
        }
        var prev = gal.querySelector('[data-room-prev]');
        var next = gal.querySelector('[data-room-next]');
        if (prev) prev.addEventListener('click', function () { go(cur - 1); });
        if (next) next.addEventListener('click', function () { go(cur + 1); });
        dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); }); });
    });

    // "Leer más / Leer menos" en la descripción de las habitaciones.
    (function () {
        var labels = @json($lcMore);
        document.querySelectorAll('.b-lcroom').forEach(function (card) {
            var text = card.querySelector('.b-lcroom__sub');
            var more = card.querySelector('[data-room-more]');
            if (!text || !more) return;
            if (text.scrollHeight - text.clientHeight > 4) more.hidden = false;
            more.addEventListener('click', function () {
                var open = card.classList.toggle('is-expanded');
                more.textContent = open ? labels.less : labels.more;
            });
        });
    })();
})();
</script>

@include('public.premium.partials.whatsapp')

@include('public.partials.tracking-script')
@include('public.partials.custom-body')
</body>
</html>
