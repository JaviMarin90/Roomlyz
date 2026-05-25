@include('public.layouts.head')

@php
    use App\Support\TenantUrl;

    $type = $hotel->property_type ?? 'hotel';
    $isLodge = in_array($type, ['villa', 'rural', 'apartment'], true);
    $locale = $currentLocale ?? 'es';

    $T = [
        'es' => [
            'overview' => 'Resumen', 'gallery' => 'Galería', 'rooms_hotel' => 'Habitaciones', 'rooms_lodge' => 'El alojamiento',
            'amenities' => 'Servicios', 'reviews' => 'Opiniones', 'restaurant' => 'Restaurante',
            'location' => 'Ubicación', 'contact' => 'Contacto',
            'reserve' => 'Reservar',  'check_availability' => 'Reservar ahora',
            'guests' => 'huéspedes', 'bedrooms' => 'dormitorios', 'beds' => 'camas', 'bathrooms' => 'baños', 'sqm' => 'm²',
            'all_amenities' => 'Ver todos los servicios', 'less' => 'Ver menos',
            'address' => 'Dirección', 'directions' => 'Cómo llegar',
            'name' => 'Tu nombre', 'email' => 'Tu email', 'message' => '¿En qué podemos ayudarte?', 'send' => 'Enviar',
            'no_reviews' => 'Próximamente publicaremos opiniones de huéspedes.',
            'rights' => 'Todos los derechos reservados',
            'powered' => 'Web por Roomlyz',
            'breakfast' => 'Desayuno', 'lunch' => 'Comida', 'dinner' => 'Cena',
        ],
        'en' => [
            'overview' => 'Overview', 'gallery' => 'Gallery', 'rooms_hotel' => 'Rooms', 'rooms_lodge' => 'The space',
            'amenities' => 'Amenities', 'reviews' => 'Reviews', 'restaurant' => 'Restaurant',
            'location' => 'Location', 'contact' => 'Contact',
            'reserve' => 'Book now', 'check_availability' => 'Book now',
            'guests' => 'guests', 'bedrooms' => 'bedrooms', 'beds' => 'beds', 'bathrooms' => 'bathrooms', 'sqm' => 'sqm',
            'all_amenities' => 'Show all amenities', 'less' => 'Show less',
            'address' => 'Address', 'directions' => 'Get directions',
            'name' => 'Your name', 'email' => 'Your email', 'message' => 'How can we help?', 'send' => 'Send',
            'no_reviews' => 'Guest reviews coming soon.',
            'rights' => 'All rights reserved',
            'powered' => 'Site by Roomlyz',
            'breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner',
        ],
        'it' => [
            'overview' => 'Panoramica', 'gallery' => 'Galleria', 'rooms_hotel' => 'Camere', 'rooms_lodge' => 'Lo spazio',
            'amenities' => 'Servizi', 'reviews' => 'Recensioni', 'restaurant' => 'Ristorante',
            'location' => 'Posizione', 'contact' => 'Contatti',
            'reserve' => 'Prenota', 'check_availability' => 'Prenota ora',
            'guests' => 'ospiti', 'bedrooms' => 'camere', 'beds' => 'letti', 'bathrooms' => 'bagni', 'sqm' => 'm²',
            'all_amenities' => 'Mostra tutti i servizi', 'less' => 'Mostra meno',
            'address' => 'Indirizzo', 'directions' => 'Indicazioni',
            'name' => 'Nome', 'email' => 'Email', 'message' => 'Come possiamo aiutarti?', 'send' => 'Invia',
            'no_reviews' => 'Le recensioni arriveranno presto.',
            'rights' => 'Tutti i diritti riservati',
            'powered' => 'Sito da Roomlyz',
            'breakfast' => 'Colazione', 'lunch' => 'Pranzo', 'dinner' => 'Cena',
        ],
        'fr' => [
            'overview' => 'Aperçu', 'gallery' => 'Galerie', 'rooms_hotel' => 'Chambres', 'rooms_lodge' => "L'espace",
            'amenities' => 'Équipements', 'reviews' => 'Avis', 'restaurant' => 'Restaurant',
            'location' => 'Emplacement', 'contact' => 'Contact',
            'reserve' => 'Réserver', 'check_availability' => 'Réserver',
            'guests' => 'voyageurs', 'bedrooms' => 'chambres', 'beds' => 'lits', 'bathrooms' => 'salles de bain', 'sqm' => 'm²',
            'all_amenities' => 'Voir tous les équipements', 'less' => 'Voir moins',
            'address' => 'Adresse', 'directions' => 'Itinéraire',
            'name' => 'Nom', 'email' => 'Email', 'message' => 'Comment vous aider ?', 'send' => 'Envoyer',
            'no_reviews' => 'Les avis arrivent bientôt.',
            'rights' => 'Tous droits réservés',
            'powered' => 'Site par Roomlyz',
            'breakfast' => 'Petit-déjeuner', 'lunch' => 'Déjeuner', 'dinner' => 'Dîner',
        ],
        'de' => [
            'overview' => 'Überblick', 'gallery' => 'Galerie', 'rooms_hotel' => 'Zimmer', 'rooms_lodge' => 'Der Raum',
            'amenities' => 'Ausstattung', 'reviews' => 'Bewertungen', 'restaurant' => 'Restaurant',
            'location' => 'Lage', 'contact' => 'Kontakt',
            'reserve' => 'Buchen', 'check_availability' => 'Jetzt buchen',
            'guests' => 'Gäste', 'bedrooms' => 'Schlafzimmer', 'beds' => 'Betten', 'bathrooms' => 'Bäder', 'sqm' => 'm²',
            'all_amenities' => 'Alle Ausstattungen', 'less' => 'Weniger',
            'address' => 'Adresse', 'directions' => 'Wegbeschreibung',
            'name' => 'Name', 'email' => 'E-Mail', 'message' => 'Wie können wir helfen?', 'send' => 'Senden',
            'no_reviews' => 'Bewertungen folgen bald.',
            'rights' => 'Alle Rechte vorbehalten',
            'powered' => 'Website von Roomlyz',
            'breakfast' => 'Frühstück', 'lunch' => 'Mittagessen', 'dinner' => 'Abendessen',
        ],
        'nl' => [
            'overview' => 'Overzicht', 'gallery' => 'Galerij', 'rooms_hotel' => 'Kamers', 'rooms_lodge' => 'De ruimte',
            'amenities' => 'Voorzieningen', 'reviews' => 'Beoordelingen', 'restaurant' => 'Restaurant',
            'location' => 'Locatie', 'contact' => 'Contact',
            'reserve' => 'Boeken', 'check_availability' => 'Nu boeken',
            'guests' => 'gasten', 'bedrooms' => 'slaapkamers', 'beds' => 'bedden', 'bathrooms' => 'badkamers', 'sqm' => 'm²',
            'all_amenities' => 'Alle voorzieningen', 'less' => 'Minder',
            'address' => 'Adres', 'directions' => 'Routebeschrijving',
            'name' => 'Naam', 'email' => 'E-mail', 'message' => 'Hoe kunnen we helpen?', 'send' => 'Verzenden',
            'no_reviews' => 'Beoordelingen volgen binnenkort.',
            'rights' => 'Alle rechten voorbehouden',
            'powered' => 'Website door Roomlyz',
            'breakfast' => 'Ontbijt', 'lunch' => 'Lunch', 'dinner' => 'Diner',
        ],
        'pt' => [
            'overview' => 'Visão geral', 'gallery' => 'Galeria', 'rooms_hotel' => 'Quartos', 'rooms_lodge' => 'O espaço',
            'amenities' => 'Comodidades', 'reviews' => 'Avaliações', 'restaurant' => 'Restaurante',
            'location' => 'Localização', 'contact' => 'Contacto',
            'reserve' => 'Reservar', 'check_availability' => 'Reservar agora',
            'guests' => 'hóspedes', 'bedrooms' => 'quartos', 'beds' => 'camas', 'bathrooms' => 'casas de banho', 'sqm' => 'm²',
            'all_amenities' => 'Ver todas as comodidades', 'less' => 'Ver menos',
            'address' => 'Morada', 'directions' => 'Como chegar',
            'name' => 'Nome', 'email' => 'Email', 'message' => 'Como podemos ajudar?', 'send' => 'Enviar',
            'no_reviews' => 'Avaliações em breve.',
            'rights' => 'Todos os direitos reservados',
            'powered' => 'Site por Roomlyz',
            'breakfast' => 'Pequeno-almoço', 'lunch' => 'Almoço', 'dinner' => 'Jantar',
        ],
    ];
    $L = $T[$locale] ?? $T['es'];

    $gallery = is_array($content->galeria_fotos) ? array_values($content->galeria_fotos) : [];
    $heroImg = $gallery[0] ?? null;

    $rooms = $hotel->relationLoaded('rooms') ? $hotel->rooms : $hotel->rooms()->with('translations')->orderBy('orden')->get();
    $amenities = $hotel->relationLoaded('amenities') ? $hotel->amenities : $hotel->amenities()->with('translations')->orderBy('hotel_amenity.orden')->get();
    $amenitiesByCategory = $amenities->groupBy('category');

    $categoryOrder = ['views','bedroom','bathroom','kitchen','entertainment','family','heating','safety','internet_office','outdoor','parking','location','services'];
    $categoryLabels = [
        'es' => ['views'=>'Vistas','bedroom'=>'Dormitorio y lavandería','bathroom'=>'Baño','kitchen'=>'Cocina','entertainment'=>'Ocio','family'=>'Familia','heating'=>'Clima','safety'=>'Seguridad','internet_office'=>'Internet','outdoor'=>'Exterior','parking'=>'Aparcamiento','location'=>'Ubicación','services'=>'Servicios'],
        'en' => ['views'=>'Views','bedroom'=>'Bedroom & laundry','bathroom'=>'Bathroom','kitchen'=>'Kitchen','entertainment'=>'Entertainment','family'=>'Family','heating'=>'Climate','safety'=>'Safety','internet_office'=>'Internet','outdoor'=>'Outdoor','parking'=>'Parking','location'=>'Location','services'=>'Services'],
        'it' => ['views'=>'Viste','bedroom'=>'Camera e lavanderia','bathroom'=>'Bagno','kitchen'=>'Cucina','entertainment'=>'Intrattenimento','family'=>'Famiglia','heating'=>'Clima','safety'=>'Sicurezza','internet_office'=>'Internet','outdoor'=>'Esterno','parking'=>'Parcheggio','location'=>'Posizione','services'=>'Servizi'],
        'fr' => ['views'=>'Vues','bedroom'=>'Chambre','bathroom'=>'Salle de bain','kitchen'=>'Cuisine','entertainment'=>'Loisirs','family'=>'Famille','heating'=>'Climat','safety'=>'Sécurité','internet_office'=>'Internet','outdoor'=>'Extérieur','parking'=>'Parking','location'=>'Emplacement','services'=>'Services'],
        'de' => ['views'=>'Aussicht','bedroom'=>'Schlafzimmer','bathroom'=>'Badezimmer','kitchen'=>'Küche','entertainment'=>'Unterhaltung','family'=>'Familie','heating'=>'Klima','safety'=>'Sicherheit','internet_office'=>'Internet','outdoor'=>'Außenbereich','parking'=>'Parkplatz','location'=>'Lage','services'=>'Services'],
        'nl' => ['views'=>'Uitzicht','bedroom'=>'Slaapkamer','bathroom'=>'Badkamer','kitchen'=>'Keuken','entertainment'=>'Entertainment','family'=>'Familie','heating'=>'Klimaat','safety'=>'Veiligheid','internet_office'=>'Internet','outdoor'=>'Buiten','parking'=>'Parkeren','location'=>'Locatie','services'=>'Diensten'],
        'pt' => ['views'=>'Vistas','bedroom'=>'Quarto','bathroom'=>'Casa de banho','kitchen'=>'Cozinha','entertainment'=>'Lazer','family'=>'Família','heating'=>'Clima','safety'=>'Segurança','internet_office'=>'Internet','outdoor'=>'Exterior','parking'=>'Estacionamento','location'=>'Localização','services'=>'Serviços'],
    ];
    $catLabels = $categoryLabels[$locale] ?? $categoryLabels['es'];

    $restaurant = $content->restaurant_info ?? null;
    if (is_string($restaurant)) $restaurant = json_decode($restaurant, true);
    $hasRestaurant = is_array($restaurant) && ($restaurant['enabled'] ?? false);

    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
@endphp

<body class="plan-premium">

<header class="topbar" data-sticky-header>
    <div class="topbar__inner">
        <a href="{{ TenantUrl::premium($hotel, $currentLocale) }}" class="topbar__brand">{{ $hotel->nombre }}</a>
        <nav class="topbar__nav" aria-label="primary">
            <a href="#overview">{{ $L['overview'] }}</a>
            <a href="#gallery">{{ $L['gallery'] }}</a>
            @if($rooms->isNotEmpty())<a href="#rooms">{{ $isLodge ? $L['rooms_lodge'] : $L['rooms_hotel'] }}</a>@endif
            @if($amenities->isNotEmpty())<a href="#amenities">{{ $L['amenities'] }}</a>@endif
            <a href="#location">{{ $L['location'] }}</a>
            <a href="#contact">{{ $L['contact'] }}</a>
        </nav>
        <div class="topbar__right">
            @include('public.components.lang-switch', ['variant' => 'light'])
            @if(! empty($reserve['url']))
                <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                   data-track="booking_click"
                   class="topbar__cta">{{ $reserve['text'] ?: $L['reserve'] }}</a>
            @endif
        </div>
    </div>
</header>

<main>

    {{-- ========= HERO ========= --}}
    <section class="hero" id="overview">
        @if($heroImg)
            <img class="hero__img" src="{{ $heroImg }}" alt="{{ $hotel->nombre }}" loading="eager" fetchpriority="high">
        @endif
        <div class="hero__veil"></div>
        <div class="hero__content">
            <div class="hero__container">
                <span class="hero__eyebrow">
                    @if($content->ciudad){{ $content->ciudad }}, @endif{{ $hotel->pais }}
                </span>
                <h1 class="hero__title">{{ $content->hero_titulo ?: $hotel->nombre }}</h1>
                @if($content->hero_subtitulo)
                    <p class="hero__sub">{{ $content->hero_subtitulo }}</p>
                @endif
                @if(! empty($reserve['url']))
                    <div class="hero__actions">
                        <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                           data-track="booking_click" class="btn btn--primary btn--lg">
                            {{ $reserve['text'] ?: $L['reserve'] }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ========= QUICK FACTS (capacidad para villas/apartamentos) ========= --}}
    @if($isLodge && ($hotel->capacity || $hotel->bedrooms || $hotel->beds || $hotel->bathrooms))
        <section class="quick-facts">
            <div class="container">
                <ul class="quick-facts__list">
                    @if($hotel->capacity)
                        <li>
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                            <div><strong>{{ $hotel->capacity }}</strong><span>{{ $L['guests'] }}</span></div>
                        </li>
                    @endif
                    @if($hotel->bedrooms)
                        <li>
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 18V8h10a4 4 0 0 1 4 4v6 M3 14h18"/></svg>
                            <div><strong>{{ $hotel->bedrooms }}</strong><span>{{ $L['bedrooms'] }}</span></div>
                        </li>
                    @endif
                    @if($hotel->beds)
                        <li>
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 12h20 M4 18V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10"/></svg>
                            <div><strong>{{ $hotel->beds }}</strong><span>{{ $L['beds'] }}</span></div>
                        </li>
                    @endif
                    @if($hotel->bathrooms)
                        <li>
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 6a3 3 0 0 1 6 0v4 M5 10h14 M5 10v4a4 4 0 0 0 4 4h6a4 4 0 0 0 4-4v-4"/></svg>
                            <div><strong>{{ $hotel->bathrooms }}</strong><span>{{ $L['bathrooms'] }}</span></div>
                        </li>
                    @endif
                </ul>
            </div>
        </section>
    @endif

    {{-- ========= DESCRIPCIÓN ========= --}}
    @if($content->descripcion)
        <section class="overview-text">
            <div class="container container--narrow">
                <div class="rich-text">
                    @foreach(preg_split('/\n\n+/', trim($content->descripcion)) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                @if(! empty($reserve['url']))
                    <div class="overview-text__cta">
                        <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                           data-track="booking_click" class="btn btn--primary">{{ $L['check_availability'] }} →</a>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ========= GALERÍA ========= --}}
    @if(count($gallery) > 1)
        <section class="gallery" id="gallery">
            <div class="container">
                <header class="section-head">
                    <h2>{{ $L['gallery'] }}</h2>
                </header>
                <div class="gallery__grid">
                    @foreach(array_slice($gallery, 0, 9) as $i => $img)
                        <figure class="gallery__cell gallery__cell--{{ $i }}">
                            <img src="{{ $img }}" alt="" loading="lazy">
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========= ROOMS ========= --}}
    @if($rooms->isNotEmpty())
        <section class="rooms" id="rooms">
            <div class="container">
                <header class="section-head">
                    <h2>{{ $isLodge ? $L['rooms_lodge'] : $L['rooms_hotel'] }}</h2>
                </header>
                <div class="rooms__grid">
                    @foreach($rooms as $room)
                        @php
                            $tr = $room->translations->firstWhere('idioma', $locale)
                                ?? $room->translations->firstWhere('idioma', $hotel->idioma_default)
                                ?? $room->translations->first();
                            $photos = is_array($room->photos) ? $room->photos : [];
                            $photo = $photos[0] ?? $heroImg;
                        @endphp
                        <article class="room-card">
                            @if($photo)
                                <figure class="room-card__media">
                                    <img src="{{ $photo }}" alt="{{ $tr?->nombre }}" loading="lazy">
                                </figure>
                            @endif
                            <div class="room-card__body">
                                <h3 class="room-card__title">{{ $tr?->nombre }}</h3>
                                @if($tr?->subtitulo)
                                    <p class="room-card__sub">{{ $tr->subtitulo }}</p>
                                @endif
                                <ul class="room-card__specs">
                                    @if($room->capacity)<li><strong>{{ $room->capacity }}</strong> {{ $L['guests'] }}</li>@endif
                                    @if($room->beds)<li><strong>{{ $room->beds }}</strong> {{ $L['beds'] }}</li>@endif
                                    @if($room->bathrooms)<li><strong>{{ $room->bathrooms }}</strong> {{ $L['bathrooms'] }}</li>@endif
                                    @if($room->area_m2)<li><strong>{{ $room->area_m2 }}</strong> {{ $L['sqm'] }}</li>@endif
                                </ul>
                                @if($tr?->descripcion_html)
                                    <div class="room-card__desc">{!! $tr->descripcion_html !!}</div>
                                @endif
                                @if(! empty($reserve['url']))
                                    <a href="{{ $room->reservation_url ?: $reserve['url'] }}"
                                       target="_blank" rel="nofollow noopener"
                                       data-track="booking_click"
                                       class="btn btn--primary btn--block">{{ $reserve['text'] ?: $L['reserve'] }}</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========= AMENITIES ========= --}}
    @if($amenities->isNotEmpty())
        <section class="amenities" id="amenities">
            <div class="container">
                <header class="section-head">
                    <h2>{{ $L['amenities'] }}</h2>
                </header>
                <div class="amenities__grid" data-amenities-grid>
                    @php $catIndex = 0; @endphp
                    @foreach($categoryOrder as $cat)
                        @if(!isset($amenitiesByCategory[$cat])) @continue @endif
                        @php $catIndex++; @endphp
                        <div @class(['amenity-cat', 'is-collapsed' => $catIndex > 4])>
                            <h3 class="amenity-cat__title">{{ $catLabels[$cat] ?? $cat }}</h3>
                            <ul class="amenity-cat__items">
                                @foreach($amenitiesByCategory[$cat] as $amenity)
                                    @php
                                        $label = $amenity->translations->firstWhere('idioma', $locale)?->label
                                            ?? $amenity->translations->firstWhere('idioma', 'en')?->label
                                            ?? $amenity->slug;
                                    @endphp
                                    <li>
                                        @if($amenity->icon_svg)
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="{{ $amenity->icon_svg }}"/>
                                            </svg>
                                        @endif
                                        <span>{{ $label }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
                @if($amenities->count() > 12)
                    <button type="button" class="btn btn--outline amenities__toggle" data-amenities-toggle>
                        {{ $L['all_amenities'] }}
                    </button>
                @endif
            </div>
        </section>
    @endif

    {{-- ========= REVIEWS ========= --}}
    <section class="reviews" id="reviews">
        <div class="container">
            <header class="section-head">
                <h2>{{ $L['reviews'] }}</h2>
            </header>
            @php
                $gReviews = $googleReviews ?? null;
                $hasReal = is_array($gReviews) && ! empty($gReviews['reviews']);
            @endphp
            @if($hasReal)
                @if($gReviews['rating'] && $gReviews['total_count'])
                    <div class="reviews__summary">
                        <strong>{{ number_format($gReviews['rating'], 1) }}</strong>
                        <span class="reviews__stars">{{ str_repeat('★', (int) round($gReviews['rating'])) }}</span>
                        <span class="reviews__count">{{ number_format($gReviews['total_count'], 0, ',', '.') }} {{ $L['reviews'] }}</span>
                    </div>
                @endif
                <div class="reviews__grid">
                    @foreach(array_slice($gReviews['reviews'], 0, 6) as $r)
                        <figure class="review">
                            <div class="review__top">
                                @if(! empty($r['author_photo']))
                                    <img class="review__avatar" src="{{ $r['author_photo'] }}" alt="" referrerpolicy="no-referrer">
                                @else
                                    <div class="review__avatar review__avatar--text">{{ mb_substr($r['author_name'], 0, 1) }}</div>
                                @endif
                                <div>
                                    <strong class="review__author">{{ $r['author_name'] }}</strong>
                                    <span class="review__stars">{{ str_repeat('★', $r['rating']) }}</span>
                                </div>
                            </div>
                            <blockquote class="review__quote">{{ $r['text'] }}</blockquote>
                        </figure>
                    @endforeach
                </div>
            @else
                <p class="muted">{{ $L['no_reviews'] }}</p>
            @endif
        </div>
    </section>

    {{-- ========= RESTAURANTE ========= --}}
    @if($hasRestaurant)
        <section class="restaurant" id="restaurant">
            <div class="container">
                <header class="section-head">
                    <h2>{{ $L['restaurant'] }}</h2>
                </header>
                <div class="restaurant__grid">
                    @if(! empty($restaurant['photo']))
                        <figure class="restaurant__media">
                            <img src="{{ $restaurant['photo'] }}" alt="" loading="lazy">
                        </figure>
                    @endif
                    <div class="restaurant__body">
                        @if(! empty($restaurant['name']))
                            <h3>{{ $restaurant['name'] }}</h3>
                        @endif
                        @if(! empty($restaurant['description_html']))
                            <div class="rich-text">{!! $restaurant['description_html'] !!}</div>
                        @endif
                        @if(! empty($restaurant['services']) && is_array($restaurant['services']))
                            <ul class="restaurant__services">
                                @foreach($restaurant['services'] as $svc)
                                    <li>{{ $svc }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if(! empty($restaurant['schedule']))
                            <p class="muted">{{ $restaurant['schedule'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ========= LOCATION ========= --}}
    @if($content->latitud && $content->longitud)
        <section class="location" id="location">
            <div class="container">
                <header class="section-head">
                    <h2>{{ $L['location'] }}</h2>
                </header>
                <div class="location__grid">
                    <div class="location__map" id="map"
                         data-lat="{{ $content->latitud }}" data-lng="{{ $content->longitud }}"
                         data-name="{{ $hotel->nombre }}"></div>
                    <aside class="location__aside">
                        <h3>{{ $L['address'] }}</h3>
                        <address>
                            {{ $content->direccion }}<br>
                            {{ $content->codigo_postal }} {{ $content->ciudad }}<br>
                            {{ $hotel->pais }}
                        </address>
                        <a class="location__link"
                           href="https://www.google.com/maps/search/?api=1&query={{ $content->latitud }},{{ $content->longitud }}"
                           target="_blank" rel="nofollow noopener">{{ $L['directions'] }} →</a>
                    </aside>
                </div>
            </div>
        </section>
    @endif

    {{-- ========= FINAL CTA BOOKING ========= --}}
    @if(! empty($reserve['url']))
        <section class="final-cta">
            <div class="container">
                <h2>{{ $L['check_availability'] }}</h2>
                <p class="muted">{{ $content->hero_subtitulo ?: $content->ciudad }}</p>
                <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                   data-track="booking_click" class="btn btn--primary btn--lg">
                    {{ $reserve['text'] ?: $L['reserve'] }} →
                </a>
            </div>
        </section>
    @endif

    {{-- ========= CONTACTO ========= --}}
    <section class="contact" id="contact">
        <div class="container container--narrow">
            <header class="section-head">
                <h2>{{ $L['contact'] }}</h2>
            </header>
            <form class="contact__form" method="POST" action="#">
                @csrf
                <div class="contact__row">
                    <label>
                        <span>{{ $L['name'] }}</span>
                        <input type="text" name="name" required autocomplete="name">
                    </label>
                    <label>
                        <span>{{ $L['email'] }}</span>
                        <input type="email" name="email" required autocomplete="email">
                    </label>
                </div>
                <label class="contact__textarea">
                    <span>{{ $L['message'] }}</span>
                    <textarea name="message" rows="4"></textarea>
                </label>
                <button type="submit" class="btn btn--primary">{{ $L['send'] }}</button>
            </form>
        </div>
    </section>

</main>

<footer class="site-footer">
    <div class="container">
        <div class="site-footer__row">
            <strong>{{ $hotel->nombre }}</strong>
            <span>© {{ date('Y') }} · {{ $L['rights'] }}</span>
            <span>{{ $L['powered'] }}</span>
        </div>
    </div>
</footer>

@if(! empty($reserve['url']))
    <a class="reserve-fab" data-reserve
       href="{{ $reserve['url'] }}"
       target="_blank" rel="nofollow noopener"
       data-track="booking_click">
        {{ $reserve['text'] ?: $L['reserve'] }}
    </a>
@endif

<script @nonce>
(function () {
    var hdr = document.querySelector('[data-sticky-header]');
    function onScroll() {
        if (!hdr) return;
        hdr.classList.toggle('is-scrolled', window.scrollY > 60);
        var fab = document.querySelector('[data-reserve]');
        if (fab) fab.classList.toggle('is-visible', window.scrollY > window.innerHeight * 0.6);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Lang switcher dropdown
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-lang-trigger]');
        var menu = document.querySelector('[data-lang-menu]');
        if (!menu) return;
        if (trigger) {
            var open = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', !open);
            menu.hidden = open;
        } else if (!menu.contains(e.target)) {
            var t = document.querySelector('[data-lang-trigger]');
            if (t) t.setAttribute('aria-expanded', 'false');
            menu.hidden = true;
        }
    });

    // Amenities expand/collapse
    var ameToggle = document.querySelector('[data-amenities-toggle]');
    if (ameToggle) {
        ameToggle.addEventListener('click', function () {
            var grid = document.querySelector('[data-amenities-grid]');
            var expanded = grid.classList.toggle('is-expanded');
            ameToggle.textContent = expanded ? @json($L['less']) : @json($L['all_amenities']);
        });
    }

    // Mapa (lazy load Leaflet)
    var mapEl = document.getElementById('map');
    if (mapEl && mapEl.dataset.lat && mapEl.dataset.lng) {
        var lat = parseFloat(mapEl.dataset.lat), lng = parseFloat(mapEl.dataset.lng);
        var name = mapEl.dataset.name;
        var obs = new IntersectionObserver(function (es) {
            es.forEach(function (e) {
                if (!e.isIntersecting) return;
                obs.disconnect();
                var css = document.createElement('link');
                css.rel = 'stylesheet';
                css.href = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css';
                document.head.appendChild(css);
                var s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js';
                s.onload = function () {
                    var m = L.map('map', { scrollWheelZoom: false }).setView([lat, lng], 14);
                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(m);
                    var ic = L.divIcon({ className: 'map-pin', html: '<span></span>', iconSize: [22,22], iconAnchor: [11,11] });
                    L.marker([lat, lng], { icon: ic }).addTo(m).bindPopup(name);
                };
                document.body.appendChild(s);
            });
        }, { rootMargin: '200px' });
        obs.observe(mapEl);
    }
})();
</script>

@include('public.partials.tracking-script')
</body>
</html>
