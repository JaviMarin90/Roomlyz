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
    $showReviews = count($reviewsList) > 0;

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
        'restaurant' => ['es' => 'Restaurante', 'en' => 'Restaurant', 'it' => 'Ristorante', 'fr' => 'Restaurant', 'de' => 'Restaurant', 'nl' => 'Restaurant', 'pt' => 'Restaurante'],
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

    // --- Restaurante propio (ficha completa) ---
    $rpYear = (int) date('Y');
    $rpDesc = trim((string) ($content->restaurante_descripcion ?? ''));
    // Galería: la 1ª foto es la principal; el resto (hasta 6) van a la galería.
    $rpGallery = $hotel->restauranteGaleria();
    $rpMainImg = ! empty($rpGallery) ? $hotel->fileUrl($rpGallery[0]) : null;
    $rpGalleryRest = [];
    foreach (array_slice($rpGallery, 1, 6) as $gp) { $rpGalleryRest[] = $hotel->fileUrl($gp); }
    // Carta en PDF: la del idioma actual o, si no hay, la del idioma por defecto.
    $rpPdf = trim((string) ($content->restaurante_carta_pdf ?? ''));
    if ($rpPdf === '' && $locale !== ($defaultLocale ?? 'es')) {
        $rpPdf = trim((string) optional($hotel->content('premium', $defaultLocale ?? 'es'))->restaurante_carta_pdf);
    }
    $rpPdfUrl = $rpPdf !== '' ? $hotel->fileUrl($rpPdf) : null;
    // Texto del botón de la carta: el del idioma o «Nuestra carta» traducido.
    $rpMenuLabelDefaults = ['es' => 'Nuestra carta', 'en' => 'Our menu', 'it' => 'Il nostro menù', 'fr' => 'Notre carte', 'de' => 'Unsere Karte', 'nl' => 'Ons menu', 'pt' => 'A nossa carta'];
    $rpMenuLabel = trim((string) ($content->restaurante_carta_label ?? '')) ?: ($rpMenuLabelDefaults[$locale] ?? $rpMenuLabelDefaults['es']);
    // Encabezados fijos traducidos.
    $rpGalleryHeading = ['es' => 'Galería de imágenes', 'en' => 'Photo gallery', 'it' => 'Galleria di immagini', 'fr' => 'Galerie de photos', 'de' => 'Bildergalerie', 'nl' => 'Fotogalerij', 'pt' => 'Galeria de imagens'][$locale] ?? 'Galería de imágenes';
    $rpMenuHeading = ['es' => 'Nuestra carta '.$rpYear, 'en' => 'Our '.$rpYear.' menu', 'it' => 'Il nostro menù '.$rpYear, 'fr' => 'Notre carte '.$rpYear, 'de' => 'Unsere Karte '.$rpYear, 'nl' => 'Ons menu '.$rpYear, 'pt' => 'A nossa carta '.$rpYear][$locale] ?? 'Nuestra carta '.$rpYear;
    $rpMenuIntroTpl = [
        'es' => 'A continuación puedes ver la carta '.$rpYear.' de :hotel.',
        'en' => 'Below you can view the '.$rpYear.' menu of :hotel.',
        'it' => 'Qui sotto puoi consultare il menù '.$rpYear.' di :hotel.',
        'fr' => 'Vous pouvez consulter ci-dessous la carte '.$rpYear.' de :hotel.',
        'de' => 'Nachfolgend können Sie die Karte '.$rpYear.' von :hotel ansehen.',
        'nl' => 'Hieronder kun je het menu '.$rpYear.' van :hotel bekijken.',
        'pt' => 'A seguir podes ver a carta '.$rpYear.' de :hotel.',
    ][$locale] ?? 'A continuación puedes ver la carta '.$rpYear.' de :hotel.';
    $rpMenuIntro = str_replace(':hotel', $hotel->nombre, $rpMenuIntroTpl);
    // Horario.
    $rpHorario = is_array($hotel->restaurante_horario) ? $hotel->restaurante_horario : [];
    $rpHoursHeading = ['es' => 'Horario', 'en' => 'Opening hours', 'it' => 'Orari', 'fr' => 'Horaires', 'de' => 'Öffnungszeiten', 'nl' => 'Openingstijden', 'pt' => 'Horário'][$locale] ?? 'Horario';
    $rpClosedLabel = ['es' => 'Cerrado', 'en' => 'Closed', 'it' => 'Chiuso', 'fr' => 'Fermé', 'de' => 'Geschlossen', 'nl' => 'Gesloten', 'pt' => 'Fechado'][$locale] ?? 'Cerrado';
    $rpDayNames = [
        'mon' => ['es' => 'Lunes', 'en' => 'Monday', 'it' => 'Lunedì', 'fr' => 'Lundi', 'de' => 'Montag', 'nl' => 'Maandag', 'pt' => 'Segunda'],
        'tue' => ['es' => 'Martes', 'en' => 'Tuesday', 'it' => 'Martedì', 'fr' => 'Mardi', 'de' => 'Dienstag', 'nl' => 'Dinsdag', 'pt' => 'Terça'],
        'wed' => ['es' => 'Miércoles', 'en' => 'Wednesday', 'it' => 'Mercoledì', 'fr' => 'Mercredi', 'de' => 'Mittwoch', 'nl' => 'Woensdag', 'pt' => 'Quarta'],
        'thu' => ['es' => 'Jueves', 'en' => 'Thursday', 'it' => 'Giovedì', 'fr' => 'Jeudi', 'de' => 'Donnerstag', 'nl' => 'Donderdag', 'pt' => 'Quinta'],
        'fri' => ['es' => 'Viernes', 'en' => 'Friday', 'it' => 'Venerdì', 'fr' => 'Vendredi', 'de' => 'Freitag', 'nl' => 'Vrijdag', 'pt' => 'Sexta'],
        'sat' => ['es' => 'Sábado', 'en' => 'Saturday', 'it' => 'Sabato', 'fr' => 'Samedi', 'de' => 'Samstag', 'nl' => 'Zaterdag', 'pt' => 'Sábado'],
        'sun' => ['es' => 'Domingo', 'en' => 'Sunday', 'it' => 'Domenica', 'fr' => 'Dimanche', 'de' => 'Sonntag', 'nl' => 'Zondag', 'pt' => 'Domingo'],
    ];
    $rpPdfIcon = '<svg class="b-rprop-menu__ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v5h5"/><path d="M7 3h7l5 5v11a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/><path d="M9.5 13.5h1a1.3 1.3 0 0 1 0 2.6h-1V13.5zm0 0V18M14 13.5V18m0-2.2h1.6M14 13.5h1.8"/></svg>';
    $rpHasHorario = false;
    foreach ($rpHorario as $hd) { if (is_array($hd) && (! empty($hd['closed']) || ! empty($hd['ranges']))) { $rpHasHorario = true; break; } }

    // SEO específico del restaurante propio: título + meta description con gancho.
    if ($restType === 'restaurant') {
        $rpDescPlain = trim(html_entity_decode(strip_tags($rpDesc), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $pageTitle = $restTitle.' · '.$hotel->nombre;
        $pageDescription = $rpDescPlain !== ''
            ? \Illuminate\Support\Str::limit($rpDescPlain, 155)
            : trim($restTitle.' de '.$hotel->nombre.($content->ciudad ? ' en '.$content->ciudad : '').'. '.$rpMenuHeading.'.');
    }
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
    if ($restType === 'restaurant') {
        // Imágenes: la principal + las de la galería.
        $rImgs = array_values(array_filter(array_merge([$rpMainImg], $rpGalleryRest)));

        // Horario semanal → openingHoursSpecification (nombres de día de Schema.org).
        $schemaDays = ['mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday'];
        $ohs = [];
        foreach ($schemaDays as $dk => $dn) {
            $hd = is_array($rpHorario[$dk] ?? null) ? $rpHorario[$dk] : null;
            if (! $hd || ! empty($hd['closed'])) { continue; }
            foreach (($hd['ranges'] ?? []) as $rg) {
                $from = $rg['from'] ?? ''; $to = $rg['to'] ?? '';
                if ($from !== '' && $to !== '') {
                    $ohs[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'https://schema.org/'.$dn, 'opens' => $from, 'closes' => $to];
                }
            }
        }

        $ldRest = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Restaurant',
            'name' => $restTitle.' · '.$hotel->nombre,
            'description' => ($rpDescPlain ?? '') !== '' ? \Illuminate\Support\Str::limit($rpDescPlain, 300) : null,
            'image' => $rImgs ?: null,
            'url' => $pageUrl,
            'telephone' => $hotel->telefono,
            'email' => $hotel->email_contacto,
            'menu' => $rpPdfUrl ?: null,
            'hasMenu' => $rpPdfUrl ?: null,
            'acceptsReservations' => ! empty($reserve['url']) || ! empty($reserve['bookingBase']) ? 'True' : null,
            'openingHoursSpecification' => $ohs ?: null,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $content->direccion,
                'addressLocality' => $content->ciudad,
                'postalCode' => $content->codigo_postal,
                'addressCountry' => $hotel->pais,
            ]),
            'geo' => ($content->latitud && $content->longitud)
                ? ['@type' => 'GeoCoordinates', 'latitude' => (string) $content->latitud, 'longitude' => (string) $content->longitud]
                : null,
            'parentOrganization' => ['@type' => 'LodgingBusiness', 'name' => $hotel->nombre],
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
    @if($restType === 'restaurant')
        {{-- ===== Ficha del restaurante propio ===== --}}
        <section class="b-rprop">
            <div class="b-container">
                <h1 class="b-rprop__title">{{ $restTitle }}</h1>

                <div class="b-rprop-intro {{ $rpMainImg ? '' : 'b-rprop-intro--solo' }}">
                    @if($rpMainImg)
                        <div class="b-rprop-intro__media"><img src="{{ $rpMainImg }}" alt="{{ $restTitle }} · {{ $hotel->nombre }}"></div>
                    @endif
                    @if($rpDesc !== '')
                        <div class="b-rprop-intro__text">{!! \App\Support\Html::clean($rpDesc) !!}</div>
                    @endif
                </div>

                <span class="b-resthead__sep" aria-hidden="true"></span>

                @if(count($rpGalleryRest))
                    <h2 class="b-rprop__h2">{{ $rpGalleryHeading }}</h2>
                    <div class="b-rprop-gallery" data-rprop-gallery>
                        @foreach($rpGalleryRest as $idx => $gurl)
                            <button type="button" class="b-rprop-gallery__item" data-rprop-open="{{ $idx }}" aria-label="Ampliar imagen {{ $idx + 1 }}">
                                <img src="{{ $gurl }}" alt="{{ $restTitle }} {{ $idx + 1 }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                @if($rpPdfUrl)
                    <h2 class="b-rprop__h2">{{ $rpMenuHeading }}</h2>
                    <p class="b-rprop__lead">{{ $rpMenuIntro }}</p>
                    <div class="b-rprop-menu">
                        <a href="{{ $rpPdfUrl }}" target="_blank" rel="noopener" class="b-rprop-menu__btn">{!! $rpPdfIcon !!}<span>{{ $rpMenuLabel }}</span></a>
                    </div>
                @endif

                @if($rpHasHorario)
                    <h2 class="b-rprop__h2">{{ $rpHoursHeading }}</h2>
                    <div class="b-rprop-hours">
                        @foreach($rpDayNames as $dk => $dn)
                            @php $hd = is_array($rpHorario[$dk] ?? null) ? $rpHorario[$dk] : null; @endphp
                            @if($hd && (! empty($hd['closed']) || ! empty($hd['ranges'])))
                                <div class="b-rprop-hours__row">
                                    <span class="b-rprop-hours__day">{{ $dn[$locale] ?? $dn['es'] }}</span>
                                    <span class="b-rprop-hours__time">
                                        @if(! empty($hd['closed']))
                                            <span class="b-rprop-hours__closed">{{ $rpClosedLabel }}</span>
                                        @else
                                            @foreach($hd['ranges'] as $rg)
                                                <span class="b-rprop-hours__slot">{{ $rg['from'] ?? '' }}–{{ $rg['to'] ?? '' }}</span>
                                            @endforeach
                                        @endif
                                    </span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Lightbox de la galería (flechas ← →, cerrar con X o Esc) --}}
        @if(count($rpGalleryRest))
            <div class="b-rprop-lb" data-rprop-lb hidden>
                <button type="button" class="b-rprop-lb__close" data-rprop-lb-close aria-label="Cerrar">&times;</button>
                <button type="button" class="b-rprop-lb__nav b-rprop-lb__nav--prev" data-rprop-lb-prev aria-label="Anterior">&#8249;</button>
                <img src="" alt="" class="b-rprop-lb__img" data-rprop-lb-img>
                <button type="button" class="b-rprop-lb__nav b-rprop-lb__nav--next" data-rprop-lb-next aria-label="Siguiente">&#8250;</button>
            </div>
            <script type="application/json" data-rprop-images>{!! json_encode($rpGalleryRest, JSON_UNESCAPED_SLASHES) !!}</script>
        @endif
    @else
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
                            $reTagLabel = $reTag !== '' ? ($tagLabels[$reTag][$locale] ?? $reTag) : '';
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
                                @if($reDesc !== '')<p class="b-rest__text">{!! \App\Support\Html::onlyStrong($reDesc) !!}</p>@endif
                                @if($reLink !== '' && \Illuminate\Support\Str::startsWith($reLink, ['http://', 'https://']))<a href="{{ $reLink }}" target="_blank" rel="nofollow noopener" class="b-rest__link">{{ $seeMoreLabel }} →</a>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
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

{{-- Lightbox de la galería del restaurante propio --}}
<script @nonce>
(function () {
    var lb = document.querySelector('[data-rprop-lb]');
    var data = document.querySelector('[data-rprop-images]');
    if (!lb || !data) return;
    var images = [];
    try { images = JSON.parse(data.textContent) || []; } catch (e) { images = []; }
    if (!images.length) return;

    var imgEl = lb.querySelector('[data-rprop-lb-img]');
    var idx = 0;
    var show = function (i) {
        idx = (i + images.length) % images.length;
        imgEl.src = images[idx];
    };
    var open = function (i) { show(i); lb.hidden = false; document.body.style.overflow = 'hidden'; };
    var close = function () { lb.hidden = true; imgEl.src = ''; document.body.style.overflow = ''; };

    document.querySelectorAll('[data-rprop-open]').forEach(function (btn) {
        btn.addEventListener('click', function () { open(parseInt(btn.getAttribute('data-rprop-open'), 10) || 0); });
    });
    lb.querySelector('[data-rprop-lb-close]').addEventListener('click', close);
    lb.querySelector('[data-rprop-lb-prev]').addEventListener('click', function (e) { e.stopPropagation(); show(idx - 1); });
    lb.querySelector('[data-rprop-lb-next]').addEventListener('click', function (e) { e.stopPropagation(); show(idx + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
        if (lb.hidden) return;
        if (e.key === 'Escape') close();
        else if (e.key === 'ArrowLeft') show(idx - 1);
        else if (e.key === 'ArrowRight') show(idx + 1);
    });
})();
</script>

@include('public.premium.partials.whatsapp')

@include('public.partials.tracking-script')
@include('public.partials.custom-body')
</body>
</html>
