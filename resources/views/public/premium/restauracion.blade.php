@php
    use App\Support\Icons;
    use App\Support\TenantUrl;

    $locale = $currentLocale ?? 'es';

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
    $houseLabel = $HOUSE[$hotel->navHouseLabelKey()][$locale] ?? $HOUSE['la_casa'][$locale] ?? 'La casa';

    $logoUrl = $hotel->logoUrl();
    $logoIcon = $hotel->logo_icon ?: 'flower';

    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
    $reserveText = $reserve['text'] ?: $L['book'];

    $reviewsList = is_array($content->reviews)
        ? array_filter($content->reviews, fn ($x) => is_array($x) && (trim($x['name'] ?? '') !== '' || trim($x['text'] ?? '') !== ''))
        : [];
    $showReviews = ($hotel->reviews_source ?? 'none') !== 'none' && count($reviewsList) > 0;

    $subPhone = $hotel->telefono;
    $subEmail = $hotel->email_contacto;
    $socialNets = array_filter([
        'facebook' => $hotel->social_facebook, 'instagram' => $hotel->social_instagram,
        'x' => $hotel->social_x, 'tiktok' => $hotel->social_tiktok,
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

    // --- Contenido de "Restauración" ---
    $restType = $hotel->restauracion_type ?: 'none';
    $restTypeTitles = [
        'breakfast'  => ['es' => 'Desayunos', 'en' => 'Breakfast', 'it' => 'Colazione', 'fr' => 'Petits-déjeuners', 'de' => 'Frühstück', 'nl' => 'Ontbijt', 'pt' => 'Pequenos-almoços'],
        'restaurant' => ['es' => 'Restaurante', 'en' => 'Restaurant', 'it' => 'Ristorante', 'fr' => 'Restaurant', 'de' => 'Restaurant', 'nl' => 'Restaurant', 'pt' => 'Restaurante'],
        'kitchen'    => ['es' => 'Cocina', 'en' => 'Kitchen', 'it' => 'Cucina', 'fr' => 'Cuisine', 'de' => 'Küche', 'nl' => 'Keuken', 'pt' => 'Cozinha'],
        'nearby'     => ['es' => 'Dónde comer cerca', 'en' => 'Where to eat nearby', 'it' => 'Dove mangiare nei dintorni', 'fr' => 'Où manger à proximité', 'de' => 'Essen in der Nähe', 'nl' => 'Eten in de buurt', 'pt' => 'Onde comer perto'],
    ];
    $defaultRestTitle = $restTypeTitles[$restType][$locale] ?? ($restTypeTitles['restaurant'][$locale] ?? 'Restauración');
    $restTitle = $content->restauracion_title ?: $defaultRestTitle;
    $restSubtitle = trim((string) ($content->restauracion_subtitle ?? ''));

    $tagLabels = [
        'breakfast'   => ['es' => 'Desayuno', 'en' => 'Breakfast', 'it' => 'Colazione', 'fr' => 'Petit-déjeuner', 'de' => 'Frühstück', 'nl' => 'Ontbijt', 'pt' => 'Pequeno-almoço'],
        'lunch'       => ['es' => 'Comida', 'en' => 'Lunch', 'it' => 'Pranzo', 'fr' => 'Déjeuner', 'de' => 'Mittagessen', 'nl' => 'Lunch', 'pt' => 'Almoço'],
        'dinner'      => ['es' => 'Cena', 'en' => 'Dinner', 'it' => 'Cena', 'fr' => 'Dîner', 'de' => 'Abendessen', 'nl' => 'Diner', 'pt' => 'Jantar'],
        'recommended' => ['es' => 'Recomendado', 'en' => 'Recommended', 'it' => 'Consigliato', 'fr' => 'Recommandé', 'de' => 'Empfohlen', 'nl' => 'Aanbevolen', 'pt' => 'Recomendado'],
    ];
    $restItems = is_array($content->restauracion_items)
        ? array_values(array_filter($content->restauracion_items, fn ($x) => is_array($x) && (trim($x['title'] ?? '') !== '' || trim($x['description'] ?? '') !== '' || trim($x['image'] ?? '') !== '')))
        : [];

    $seeMoreLabel = ['es' => 'Ver más', 'en' => 'See more', 'it' => 'Scopri di più', 'fr' => 'Voir plus', 'de' => 'Mehr ansehen', 'nl' => 'Meer bekijken', 'pt' => 'Ver mais'][$locale] ?? 'Ver más';

    $restLocaleUrls = [];
    foreach ($availableLocales as $loc) { $restLocaleUrls[$loc] = TenantUrl::restauracion($hotel, $loc); }
    $pageUrl = TenantUrl::restauracion($hotel, $locale);
    $navBase = TenantUrl::premium($hotel, $locale);
    $pageTitle = $restTitle.' · '.$hotel->nombre;
    $pageDescription = $restSubtitle ?: ($content->meta_description ?: $restTitle);

    $clockSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';
    $pinSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.2-6-10a6 6 0 0 1 12 0c0 4.8-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>';
    $coinSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M14.5 9.5a2.5 2.5 0 0 0-2.5-1.5c-1.4 0-2.5.9-2.5 2s1.1 2 2.5 2 2.5.9 2.5 2-1.1 2-2.5 2a2.5 2.5 0 0 1-2.5-1.5M12 6.5v11"/></svg>';
@endphp
@include('public.layouts.head', [
    'pageTitle' => $pageTitle,
    'pageDescription' => $pageDescription,
    'pageUrl' => $pageUrl,
    'localeUrls' => $restLocaleUrls,
])

<body class="plan-premium">

{{-- Datos estructurados del servicio de comidas (Restaurant / FoodEstablishment) --}}
@php
    $ldRest = null;
    if (in_array($restType, ['restaurant', 'breakfast', 'kitchen'], true)) {
        $rImg = null;
        foreach ($restItems as $ri) {
            if (trim((string) ($ri['image'] ?? '')) !== '') { $u = $content->imageUrl($ri['image']); if ($u) { $rImg = $u; break; } }
        }
        $ldRest = array_filter([
            '@context' => 'https://schema.org',
            '@type' => $restType === 'restaurant' ? 'Restaurant' : 'FoodEstablishment',
            'name' => $restTitle.' · '.$hotel->nombre,
            'description' => $restSubtitle ?: null,
            'image' => $rImg,
            'url' => $pageUrl,
            'telephone' => $hotel->telefono,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $content->direccion,
                'addressLocality' => $content->ciudad,
                'postalCode' => $content->codigo_postal,
                'addressCountry' => $hotel->pais,
            ]),
        ], fn ($v) => $v !== null && $v !== []);
    }
@endphp
@if($ldRest)
<script type="application/ld+json" @nonce>
{!! json_encode($ldRest, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

@include('public.premium.partials.preview-banner')

@include('public.premium.partials.header', [
    'navBase' => $navBase,
    'activeNav' => 'restauracion',
    'contactUrl' => \App\Support\TenantUrl::contact($hotel, $locale),
    'localeUrls' => $restLocaleUrls,
])

<main>
    <section class="b-resthead">
        <div class="b-container">
            <h1 class="b-resthead__title">{{ $restTitle }}</h1>
            @if($restSubtitle !== '')<p class="b-resthead__sub">{{ $restSubtitle }}</p>@endif
            <span class="b-resthead__sep" aria-hidden="true"></span>
        </div>
    </section>

    @if(count($restItems))
        <section class="b-rest">
            <div class="b-container">
                <div class="b-rest__grid">
                    @foreach($restItems as $re)
                        @php
                            $reImg = trim($re['image'] ?? '');
                            $reTitle = trim($re['title'] ?? '');
                            $reDesc = trim($re['description'] ?? '');
                            $reTag = $re['tag'] ?? '';
                            $reHours = trim($re['hours'] ?? '');
                            $rePrice = trim($re['price'] ?? '');
                            $reDist = trim($re['distance'] ?? '');
                            $reLink = trim($re['link'] ?? '');
                            $reTagLabel = $reTag !== '' ? ($tagLabels[$reTag][$locale] ?? '') : '';
                            $hasMeta = $reHours !== '' || $rePrice !== '' || $reDist !== '';
                        @endphp
                        <article class="b-rest__item">
                            @if($reImg !== '')
                                <div class="b-rest__media">
                                    <img src="{{ $reImg }}" alt="{{ $reTitle }}" loading="lazy">
                                    @if($reTagLabel !== '')<span class="b-rest__tag">{{ $reTagLabel }}</span>@endif
                                </div>
                            @endif
                            <div class="b-rest__body">
                                @if($reTitle !== '')<h3 class="b-rest__title">{{ $reTitle }}</h3>@endif
                                @if($hasMeta)
                                    <div class="b-rest__meta">
                                        @if($reHours !== '')<span class="b-rest__metaitem">{!! $clockSvg !!}{{ $reHours }}</span>@endif
                                        @if($rePrice !== '')<span class="b-rest__metaitem">{!! $coinSvg !!}{{ $rePrice }}</span>@endif
                                        @if($reDist !== '')<span class="b-rest__metaitem">{!! $pinSvg !!}{{ $reDist }}</span>@endif
                                    </div>
                                @endif
                                @if($reDesc !== '')<p class="b-rest__text">{{ $reDesc }}</p>@endif
                                @if($reLink !== '' && \Illuminate\Support\Str::startsWith($reLink, ['http://', 'https://']))<a href="{{ $reLink }}" target="_blank" rel="nofollow noopener" class="b-rest__link">{{ $seeMoreLabel }} →</a>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Contacto y reservas (misma card que en la home) --}}
    @include('public.premium.partials.contact-card')
</main>

@include('public.premium.partials.footer')

<script @nonce>
(function () {
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-lang-trigger]');
        var menu = document.querySelector('[data-lang-menu]');
        if (!menu) return;
        if (trigger) { var open = trigger.getAttribute('aria-expanded') === 'true'; trigger.setAttribute('aria-expanded', String(!open)); menu.hidden = open; }
        else if (!menu.contains(e.target)) { var t = document.querySelector('[data-lang-trigger]'); if (t) t.setAttribute('aria-expanded', 'false'); menu.hidden = true; }
    });
    var burger = document.querySelector('[data-burger]');
    var header = document.querySelector('[data-header]');
    if (burger && header) {
        burger.addEventListener('click', function () { var open = header.classList.toggle('is-nav-open'); burger.setAttribute('aria-expanded', String(open)); });
        document.querySelectorAll('[data-nav] a').forEach(function (a) { a.addEventListener('click', function () { header.classList.remove('is-nav-open'); burger.setAttribute('aria-expanded', 'false'); }); });
    }
    if (header) { var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); }; onScroll(); window.addEventListener('scroll', onScroll, { passive: true }); }
})();
</script>

@include('public.premium.partials.whatsapp')

@include('public.partials.tracking-script')
</body>
</html>
