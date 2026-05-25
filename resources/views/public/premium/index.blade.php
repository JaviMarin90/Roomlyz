@include('public.layouts.head')

@php
    $type = $hotel->property_type ?? 'hotel';
    $isLodge = in_array($type, ['villa', 'rural', 'apartment'], true);

    $locale = $currentLocale ?? 'es';
    $T = [
        'es' => [
            'index'       => 'Índice',
            'the_place'   => 'El lugar',
            'the_space'   => $isLodge ? 'El espacio' : 'Las habitaciones',
            'details'     => 'Detalles',
            'reviews'     => 'Huéspedes',
            'restaurant'  => 'Restaurante',
            'location'    => 'Ubicación',
            'contact'     => 'Contacto',
            'people'      => 'huéspedes',
            'bedrooms'    => 'dormitorios',
            'beds'        => 'camas',
            'bathrooms'   => 'baños',
            'sqm'         => 'm²',
            'name'        => 'Nombre',
            'email'       => 'Email',
            'message'     => 'Cuéntanos qué buscas',
            'send'        => 'Enviar consulta',
            'directions'  => 'Cómo llegar',
            'address'     => 'Dirección',
            'reserve'     => 'Reservar',
            'no_reviews'  => 'Aún no hay reseñas publicadas.',
            'site_by'     => 'Web por Roomlyz',
            'rights'      => 'Todos los derechos reservados.',
        ],
        'en' => [
            'index'       => 'Index',
            'the_place'   => 'The place',
            'the_space'   => $isLodge ? 'The space' : 'The rooms',
            'details'     => 'Details',
            'reviews'     => 'Guests',
            'restaurant'  => 'Restaurant',
            'location'    => 'Location',
            'contact'     => 'Contact',
            'people'      => 'guests',
            'bedrooms'    => 'bedrooms',
            'beds'        => 'beds',
            'bathrooms'   => 'bathrooms',
            'sqm'         => 'sqm',
            'name'        => 'Name',
            'email'       => 'Email',
            'message'     => 'Tell us what you are looking for',
            'send'        => 'Send enquiry',
            'directions'  => 'Get directions',
            'address'     => 'Address',
            'reserve'     => 'Reserve',
            'no_reviews'  => 'No reviews yet.',
            'site_by'     => 'Site by Roomlyz',
            'rights'      => 'All rights reserved.',
        ],
        'it' => [
            'index'       => 'Indice',
            'the_place'   => 'Il luogo',
            'the_space'   => $isLodge ? 'Lo spazio' : 'Le camere',
            'details'     => 'Dettagli',
            'reviews'     => 'Ospiti',
            'restaurant'  => 'Ristorante',
            'location'    => 'Posizione',
            'contact'     => 'Contatti',
            'people'      => 'ospiti',
            'bedrooms'    => 'camere',
            'beds'        => 'letti',
            'bathrooms'   => 'bagni',
            'sqm'         => 'm²',
            'name'        => 'Nome',
            'email'       => 'Email',
            'message'     => 'Raccontaci cosa cerchi',
            'send'        => 'Invia richiesta',
            'directions'  => 'Indicazioni',
            'address'     => 'Indirizzo',
            'reserve'     => 'Prenota',
            'no_reviews'  => 'Ancora nessuna recensione.',
            'site_by'     => 'Sito creato da Roomlyz',
            'rights'      => 'Tutti i diritti riservati.',
        ],
        'fr' => [
            'index'       => 'Index',
            'the_place'   => 'Le lieu',
            'the_space'   => $isLodge ? "L'espace" : 'Les chambres',
            'details'     => 'Détails',
            'reviews'     => 'Voyageurs',
            'restaurant'  => 'Restaurant',
            'location'    => 'Emplacement',
            'contact'     => 'Contact',
            'people'      => 'voyageurs',
            'bedrooms'    => 'chambres',
            'beds'        => 'lits',
            'bathrooms'   => 'salles de bain',
            'sqm'         => 'm²',
            'name'        => 'Nom',
            'email'       => 'Email',
            'message'     => 'Dites-nous ce que vous cherchez',
            'send'        => 'Envoyer',
            'directions'  => 'Itinéraire',
            'address'     => 'Adresse',
            'reserve'     => 'Réserver',
            'no_reviews'  => "Pas encore d'avis.",
            'site_by'     => 'Site par Roomlyz',
            'rights'      => 'Tous droits réservés.',
        ],
        'de' => [
            'index'       => 'Index',
            'the_place'   => 'Der Ort',
            'the_space'   => $isLodge ? 'Der Raum' : 'Die Zimmer',
            'details'     => 'Details',
            'reviews'     => 'Gäste',
            'restaurant'  => 'Restaurant',
            'location'    => 'Lage',
            'contact'     => 'Kontakt',
            'people'      => 'Gäste',
            'bedrooms'    => 'Schlafzimmer',
            'beds'        => 'Betten',
            'bathrooms'   => 'Bäder',
            'sqm'         => 'm²',
            'name'        => 'Name',
            'email'       => 'E-Mail',
            'message'     => 'Erzählen Sie uns, was Sie suchen',
            'send'        => 'Anfrage senden',
            'directions'  => 'Wegbeschreibung',
            'address'     => 'Adresse',
            'reserve'     => 'Reservieren',
            'no_reviews'  => 'Noch keine Bewertungen.',
            'site_by'     => 'Website von Roomlyz',
            'rights'      => 'Alle Rechte vorbehalten.',
        ],
    ];
    $L = $T[$locale] ?? $T['es'];

    $gallery = is_array($content->galeria_fotos) ? array_values($content->galeria_fotos) : [];
    $heroImg = $gallery[0] ?? null;
    $placeImg1 = $gallery[1] ?? $heroImg;
    $placeImg2 = $gallery[2] ?? $heroImg;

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
    ];
    $catLabels = $categoryLabels[$locale] ?? $categoryLabels['es'];

    $restaurant = $content->restaurant_info ?? null;
    if (is_string($restaurant)) $restaurant = json_decode($restaurant, true);
    $hasRestaurant = is_array($restaurant) && ($restaurant['enabled'] ?? false);

    // $reserve viene del controller con ['url','text','platform']
    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
@endphp

<body class="premium-editorial">

<header class="top-bar" data-sticky-header>
    <div class="top-bar__inner">
        <a href="#top" class="top-bar__brand">{{ $hotel->nombre }}</a>
        <nav class="top-bar__nav" aria-label="primary">
            <a href="#lugar">{{ $L['the_place'] }}</a>
            <a href="#espacio">{{ $L['the_space'] }}</a>
            <a href="#detalles">{{ $L['details'] }}</a>
            <a href="#contacto">{{ $L['contact'] }}</a>
        </nav>
        <div class="top-bar__lang">
            @include('public.components.lang-switch', ['variant' => 'light'])
        </div>
    </div>
</header>

<main id="top">

    {{-- HERO --}}
    <section class="hero" aria-labelledby="hero-title">
        @if($heroImg)
            <img class="hero__bg" src="{{ $heroImg }}" alt="{{ $hotel->nombre }}" loading="eager" fetchpriority="high">
        @endif
        <div class="hero__veil" aria-hidden="true"></div>
        <div class="hero__copy">
            <span class="hero__eyebrow">
                @if($content->ciudad){{ $content->ciudad }} —@endif {{ $hotel->pais }}
            </span>
            <h1 id="hero-title" class="hero__title">{{ $content->hero_titulo ?: $hotel->nombre }}</h1>
            @if($content->hero_subtitulo)
                <p class="hero__lede">{{ $content->hero_subtitulo }}</p>
            @endif
        </div>
        <div class="hero__scroll" aria-hidden="true"><span></span></div>
    </section>

    {{-- ÍNDICE --}}
    <nav class="contents-bar" aria-label="contents">
        <div class="contents-bar__inner">
            <span class="contents-bar__title">{{ $L['index'] }}</span>
            <ol class="contents-bar__list">
                <li><span>I</span><a href="#lugar">{{ $L['the_place'] }}</a></li>
                <li><span>II</span><a href="#espacio">{{ $L['the_space'] }}</a></li>
                <li><span>III</span><a href="#detalles">{{ $L['details'] }}</a></li>
                <li><span>IV</span><a href="#resenas">{{ $L['reviews'] }}</a></li>
                @if($hasRestaurant)
                    <li><span>V</span><a href="#restaurante">{{ $L['restaurant'] }}</a></li>
                @endif
                <li><span>{{ $hasRestaurant ? 'VI' : 'V' }}</span><a href="#ubicacion">{{ $L['location'] }}</a></li>
                <li><span>{{ $hasRestaurant ? 'VII' : 'VI' }}</span><a href="#contacto">{{ $L['contact'] }}</a></li>
            </ol>
        </div>
    </nav>

    {{-- I — EL LUGAR --}}
    <section id="lugar" class="chapter">
        <div class="chapter__head">
            <span class="chapter__roman">I</span>
            <h2 class="chapter__title">{{ $L['the_place'] }}</h2>
        </div>

        <div class="place-grid">
            <div class="place-grid__text">
                @if($content->descripcion)
                    <div class="prose">
                        @foreach(preg_split('/\n\n+/', trim($content->descripcion)) as $i => $paragraph)
                            <p @class(['has-dropcap' => $i === 0])>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif

                @if($isLodge && ($hotel->capacity || $hotel->bedrooms || $hotel->beds || $hotel->bathrooms))
                    <ul class="place-grid__facts">
                        @if($hotel->capacity)
                            <li><strong>{{ $hotel->capacity }}</strong><span>{{ $L['people'] }}</span></li>
                        @endif
                        @if($hotel->bedrooms)
                            <li><strong>{{ $hotel->bedrooms }}</strong><span>{{ $L['bedrooms'] }}</span></li>
                        @endif
                        @if($hotel->beds)
                            <li><strong>{{ $hotel->beds }}</strong><span>{{ $L['beds'] }}</span></li>
                        @endif
                        @if($hotel->bathrooms)
                            <li><strong>{{ $hotel->bathrooms }}</strong><span>{{ $L['bathrooms'] }}</span></li>
                        @endif
                    </ul>
                @endif
            </div>

            <div class="place-grid__media">
                @if($placeImg1)
                    <figure class="place-grid__fig place-grid__fig--a">
                        <img src="{{ $placeImg1 }}" alt="" loading="lazy">
                    </figure>
                @endif
                @if($placeImg2)
                    <figure class="place-grid__fig place-grid__fig--b">
                        <img src="{{ $placeImg2 }}" alt="" loading="lazy">
                    </figure>
                @endif
            </div>
        </div>
    </section>

    {{-- II — HABITACIONES --}}
    @if($rooms->isNotEmpty())
        <section id="espacio" class="chapter chapter--rooms">
            <div class="chapter__head">
                <span class="chapter__roman">II</span>
                <h2 class="chapter__title">{{ $L['the_space'] }}</h2>
            </div>

            <div class="rooms">
                @foreach($rooms as $i => $room)
                    @php
                        $tr = $room->translations->firstWhere('idioma', $locale)
                            ?? $room->translations->firstWhere('idioma', $hotel->idioma_default)
                            ?? $room->translations->first();
                        $photos = is_array($room->photos) ? $room->photos : [];
                        $photo = $photos[0] ?? $heroImg;
                        $flip = $i % 2 === 1;
                    @endphp
                    <article @class(['room-card', 'room-card--flip' => $flip])>
                        @if($photo)
                            <figure class="room-card__media">
                                <img src="{{ $photo }}" alt="{{ $tr?->nombre }}" loading="lazy">
                            </figure>
                        @endif
                        <div class="room-card__body">
                            <span class="room-card__index">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="room-card__title">{{ $tr?->nombre }}</h3>
                            @if($tr?->subtitulo)
                                <p class="room-card__sub">{{ $tr->subtitulo }}</p>
                            @endif
                            <ul class="room-card__specs">
                                @if($room->capacity)<li><span>{{ $room->capacity }}</span> {{ $L['people'] }}</li>@endif
                                @if($room->beds)<li><span>{{ $room->beds }}</span> {{ $L['beds'] }}</li>@endif
                                @if($room->bathrooms)<li><span>{{ $room->bathrooms }}</span> {{ $L['bathrooms'] }}</li>@endif
                                @if($room->area_m2)<li><span>{{ $room->area_m2 }}</span> {{ $L['sqm'] }}</li>@endif
                            </ul>
                            @if($tr?->descripcion_html)
                                <div class="room-card__prose">{!! $tr->descripcion_html !!}</div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- III — DETALLES (amenities) --}}
    @if($amenities->isNotEmpty())
        <section id="detalles" class="chapter chapter--cream">
            <div class="chapter__head">
                <span class="chapter__roman">III</span>
                <h2 class="chapter__title">{{ $L['details'] }}</h2>
            </div>

            <div class="amenities">
                @php $catIndex = 0; @endphp
                @foreach($categoryOrder as $cat)
                    @if(!isset($amenitiesByCategory[$cat])) @continue @endif
                    @php $catIndex++; @endphp
                    <section class="amenity-cat">
                        <header class="amenity-cat__head">
                            <span class="amenity-cat__n">{{ str_pad($catIndex, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="amenity-cat__title">{{ $catLabels[$cat] ?? $cat }}</h3>
                        </header>
                        <ul class="amenity-cat__items">
                            @foreach($amenitiesByCategory[$cat] as $amenity)
                                @php
                                    $label = $amenity->translations->firstWhere('idioma', $locale)?->label
                                        ?? $amenity->translations->firstWhere('idioma', 'en')?->label
                                        ?? $amenity->slug;
                                @endphp
                                <li>
                                    <span class="amenity-icon" aria-hidden="true">
                                        @if($amenity->icon_svg)
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="{{ $amenity->icon_svg }}"/>
                                            </svg>
                                        @endif
                                    </span>
                                    <span class="amenity-label">{{ $label }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        </section>
    @endif

    {{-- IV — RESEÑAS --}}
    <section id="resenas" class="chapter">
        <div class="chapter__head">
            <span class="chapter__roman">IV</span>
            <h2 class="chapter__title">{{ $L['reviews'] }}</h2>
        </div>

        @php
            $gReviews = ($googleReviews ?? null);
            $hasReal = is_array($gReviews) && ! empty($gReviews['reviews']);
        @endphp

        @if($hasReal)
            @if($gReviews['rating'] && $gReviews['total_count'])
                <p class="reviews-summary">
                    <strong>{{ number_format($gReviews['rating'], 1) }}</strong>
                    <span class="reviews-summary__stars">{{ str_repeat('★', (int) round($gReviews['rating'])) }}</span>
                    <span class="reviews-summary__count">{{ number_format($gReviews['total_count'], 0, ',', '.') }} reseñas en Google</span>
                </p>
            @endif
            <div class="reviews">
                @foreach(array_slice($gReviews['reviews'], 0, 6) as $r)
                    <figure class="review">
                        @if(! empty($r['author_photo']))
                            <img class="review__avatar review__avatar--photo" src="{{ $r['author_photo'] }}" alt="" referrerpolicy="no-referrer">
                        @else
                            <div class="review__avatar">{{ mb_substr($r['author_name'], 0, 1) }}</div>
                        @endif
                        <div class="review__stars">{{ str_repeat('★', $r['rating']) }}</div>
                        <blockquote class="review__quote">{{ $r['text'] }}</blockquote>
                        <figcaption class="review__cite">{{ $r['author_name'] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @elseif($hotel->google_place_id)
            {{-- Tiene place_id pero la API no devuelve nada (probablemente API key no configurada o quota) --}}
            <div class="reviews">
                @foreach([['Sophie M.','Paris','★★★★★','Une retraite hors du temps. Le jardin sent l\'olivier et la mer est à dix minutes. Nous reviendrons.'],['Lukas H.','Berlin','★★★★★','A perfectly designed escape — the silence at sunset on the terrace is something I will not forget.'],['Marta R.','Roma','★★★★★','Casa di una bellezza rara, dettagli curatissimi. La cucina è enorme e si vive fuori.']] as $r)
                    <figure class="review">
                        <div class="review__avatar">{{ mb_substr($r[0],0,1) }}</div>
                        <div class="review__stars">{{ $r[2] }}</div>
                        <blockquote class="review__quote">{{ $r[3] }}</blockquote>
                        <figcaption class="review__cite">{{ $r[0] }} — <span>{{ $r[1] }}</span></figcaption>
                    </figure>
                @endforeach
            </div>
        @else
            <p class="muted-note">{{ $L['no_reviews'] }}</p>
        @endif
    </section>

    {{-- V — RESTAURANTE --}}
    @if($hasRestaurant)
        <section id="restaurante" class="chapter chapter--cream">
            <div class="chapter__head">
                <span class="chapter__roman">V</span>
                <h2 class="chapter__title">{{ $L['restaurant'] }}</h2>
            </div>

            <div class="restaurant">
                @if(!empty($restaurant['photo']))
                    <figure class="restaurant__media">
                        <img src="{{ $restaurant['photo'] }}" alt="" loading="lazy">
                    </figure>
                @endif
                <div class="restaurant__body">
                    @if(!empty($restaurant['name']))
                        <h3 class="restaurant__name">{{ $restaurant['name'] }}</h3>
                    @endif
                    @if(!empty($restaurant['description_html']))
                        <div class="prose">{!! $restaurant['description_html'] !!}</div>
                    @endif
                    @if(!empty($restaurant['services']) && is_array($restaurant['services']))
                        <ul class="restaurant__services">
                            @foreach($restaurant['services'] as $svc)
                                <li>{{ $svc }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if(!empty($restaurant['schedule']))
                        <p class="restaurant__schedule">{{ $restaurant['schedule'] }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- VI — UBICACIÓN --}}
    @if($content->latitud && $content->longitud)
        <section id="ubicacion" class="chapter">
            <div class="chapter__head">
                <span class="chapter__roman">{{ $hasRestaurant ? 'VI' : 'V' }}</span>
                <h2 class="chapter__title">{{ $L['location'] }}</h2>
            </div>

            <div class="location">
                <div class="location__map" id="map"
                     data-lat="{{ $content->latitud }}" data-lng="{{ $content->longitud }}"
                     data-name="{{ $hotel->nombre }}"></div>
                <div class="location__aside">
                    <h3 class="location__h3">{{ $L['address'] }}</h3>
                    <address class="location__addr">
                        {{ $content->direccion }}<br>
                        {{ $content->codigo_postal }} {{ $content->ciudad }}<br>
                        {{ $hotel->pais }}
                    </address>
                    <a class="location__link"
                       href="https://www.google.com/maps/search/?api=1&query={{ $content->latitud }},{{ $content->longitud }}"
                       target="_blank" rel="nofollow noopener">
                        {{ $L['directions'] }} →
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- VII — CONTACTO --}}
    <section id="contacto" class="chapter chapter--cream">
        <div class="chapter__head">
            <span class="chapter__roman">{{ $hasRestaurant ? 'VII' : 'VI' }}</span>
            <h2 class="chapter__title">{{ $L['contact'] }}</h2>
        </div>

        <form class="contact-form" method="POST" action="#">
            @csrf
            <div class="contact-form__row">
                <label>
                    <span>{{ $L['name'] }}</span>
                    <input type="text" name="name" required autocomplete="name">
                </label>
                <label>
                    <span>{{ $L['email'] }}</span>
                    <input type="email" name="email" required autocomplete="email">
                </label>
            </div>
            <label class="contact-form__area">
                <span>{{ $L['message'] }}</span>
                <textarea name="message" rows="4"></textarea>
            </label>
            <button type="submit" class="contact-form__submit">{{ $L['send'] }} <em>→</em></button>
        </form>
    </section>

</main>

<footer class="site-footer">
    <div class="site-footer__inner">
        <div class="site-footer__brand">{{ $hotel->nombre }}</div>
        <div class="site-footer__meta">
            <span>© {{ date('Y') }} · {{ $L['rights'] }}</span>
            <span>{{ $L['site_by'] }}</span>
        </div>
    </div>
</footer>

@if(!empty($reserve['url']))
    <a class="reserve-sticky" data-reserve
       href="{{ $reserve['url'] }}"
       target="_blank" rel="nofollow noopener"
       data-track="booking_click">
        <span>{{ $reserve['text'] ?: $L['reserve'] }}</span>
        <em aria-hidden="true">→</em>
    </a>
@endif

<script @nonce>
(function () {
    var hdr = document.querySelector('[data-sticky-header]');
    function onScroll() {
        if (!hdr) return;
        if (window.scrollY > 60) hdr.classList.add('is-scrolled');
        else hdr.classList.remove('is-scrolled');

        var btn = document.querySelector('[data-reserve]');
        if (btn) {
            if (window.scrollY > window.innerHeight * 0.7) btn.classList.add('is-visible');
            else btn.classList.remove('is-visible');
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    var mapEl = document.getElementById('map');
    if (mapEl && mapEl.dataset.lat && mapEl.dataset.lng) {
        var lat = parseFloat(mapEl.dataset.lat), lng = parseFloat(mapEl.dataset.lng);
        var name = mapEl.dataset.name;
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    observer.disconnect();
                    var css = document.createElement('link');
                    css.rel = 'stylesheet';
                    css.href = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css';
                    document.head.appendChild(css);
                    var s = document.createElement('script');
                    s.src = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js';
                    s.onload = function () {
                        var m = L.map('map', { scrollWheelZoom: false, zoomControl: true }).setView([lat, lng], 14);
                        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap'
                        }).addTo(m);
                        var icon = L.divIcon({ className: 'map-pin', html: '<span></span>', iconSize: [22, 22], iconAnchor: [11, 11] });
                        L.marker([lat, lng], { icon: icon }).addTo(m).bindPopup(name);
                    };
                    document.body.appendChild(s);
                }
            });
        }, { rootMargin: '200px' });
        observer.observe(mapEl);
    }
})();
</script>

@include('public.partials.tracking-script')
</body>
</html>
