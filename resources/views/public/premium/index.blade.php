@include('public.layouts.head')

@php
    use App\Support\Icons;

    $locale = $currentLocale ?? 'es';

    // Textos fijos del interfaz (nav, botones) en los 7 idiomas.
    $T = [
        'es' => ['inicio' => 'Inicio', 'galeria' => 'Galería', 'servicios' => 'Servicios', 'contacto' => 'Contacto', 'opiniones' => 'Opiniones', 'entorno' => 'El entorno', 'availability' => 'Consultar disponibilidad', 'book' => 'Reservar', 'menu' => 'Menú', 'rights' => 'Todos los derechos reservados', 'powered' => 'Web creada con Roomlyz'],
        'en' => ['inicio' => 'Home', 'galeria' => 'Gallery', 'servicios' => 'Amenities', 'contacto' => 'Contact', 'opiniones' => 'Reviews', 'entorno' => 'The area', 'availability' => 'Check availability', 'book' => 'Book now', 'menu' => 'Menu', 'rights' => 'All rights reserved', 'powered' => 'Website by Roomlyz'],
        'it' => ['inicio' => 'Home', 'galeria' => 'Galleria', 'servicios' => 'Servizi', 'contacto' => 'Contatti', 'opiniones' => 'Opinioni', 'entorno' => 'I dintorni', 'availability' => 'Verifica disponibilità', 'book' => 'Prenota', 'menu' => 'Menu', 'rights' => 'Tutti i diritti riservati', 'powered' => 'Sito creato con Roomlyz'],
        'fr' => ['inicio' => 'Accueil', 'galeria' => 'Galerie', 'servicios' => 'Services', 'contacto' => 'Contact', 'opiniones' => 'Avis', 'entorno' => 'Les alentours', 'availability' => 'Vérifier la disponibilité', 'book' => 'Réserver', 'menu' => 'Menu', 'rights' => 'Tous droits réservés', 'powered' => 'Site créé avec Roomlyz'],
        'de' => ['inicio' => 'Start', 'galeria' => 'Galerie', 'servicios' => 'Ausstattung', 'contacto' => 'Kontakt', 'opiniones' => 'Bewertungen', 'entorno' => 'Die Umgebung', 'availability' => 'Verfügbarkeit prüfen', 'book' => 'Buchen', 'menu' => 'Menü', 'rights' => 'Alle Rechte vorbehalten', 'powered' => 'Website mit Roomlyz'],
        'nl' => ['inicio' => 'Start', 'galeria' => 'Galerij', 'servicios' => 'Voorzieningen', 'contacto' => 'Contact', 'opiniones' => 'Beoordelingen', 'entorno' => 'De omgeving', 'availability' => 'Beschikbaarheid bekijken', 'book' => 'Boeken', 'menu' => 'Menu', 'rights' => 'Alle rechten voorbehouden', 'powered' => 'Website door Roomlyz'],
        'pt' => ['inicio' => 'Início', 'galeria' => 'Galeria', 'servicios' => 'Serviços', 'contacto' => 'Contacto', 'opiniones' => 'Opiniões', 'entorno' => 'Os arredores', 'availability' => 'Ver disponibilidade', 'book' => 'Reservar', 'menu' => 'Menu', 'rights' => 'Todos os direitos reservados', 'powered' => 'Site criado com Roomlyz'],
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

    // Sección "Acerca de este espacio"
    $aboutDefaults = ['es' => 'Acerca de este espacio', 'en' => 'About this place', 'it' => 'Informazioni su questo spazio', 'fr' => 'À propos de cet espace', 'de' => 'Über diese Unterkunft', 'nl' => 'Over deze plek', 'pt' => 'Sobre este espaço'];
    $aboutTitle = $content->about_title ?: ($aboutDefaults[$locale] ?? $aboutDefaults['es']);
    $aboutImg = $hotel->aboutImageUrl();
    $descHtml = trim((string) $content->descripcion);
    if ($descHtml !== '' && strip_tags($descHtml) === $descHtml) {
        // Texto plano (datos antiguos sin HTML): lo convertimos en párrafos.
        $descHtml = '<p>'.implode('</p><p>', array_filter(preg_split('/\n\n+/', $descHtml))).'</p>';
    }

    // Galería: la básica muestra las 5 primeras; premium, todas.
    $gallery = is_array($content->galeria_fotos) ? array_values($content->galeria_fotos) : [];
    $galleryShow = $plan === 'basic' ? array_slice($gallery, 0, 5) : $gallery;
    $galleryUrls = [];
    foreach ($galleryShow as $g) {
        $u = $content->imageUrl(is_array($g) ? ($g['path'] ?? null) : $g);
        if ($u) $galleryUrls[] = $u;
    }

    // Títulos de sección (editables, con default traducido)
    $servicesDefaults = ['es' => 'Alojamiento, servicios y zonas comunes', 'en' => 'The property, amenities & common areas', 'it' => 'Alloggio, servizi e aree comuni', 'fr' => 'Logement, services et espaces communs', 'de' => 'Unterkunft, Ausstattung und Gemeinschaftsbereiche', 'nl' => 'Accommodatie, voorzieningen en gemeenschappelijke ruimtes', 'pt' => 'Alojamento, serviços e áreas comuns'];
    $faqDefaults = ['es' => 'Preguntas frecuentes', 'en' => 'Frequently asked questions', 'it' => 'Domande frequenti', 'fr' => 'Questions fréquentes', 'de' => 'Häufige Fragen', 'nl' => 'Veelgestelde vragen', 'pt' => 'Perguntas frequentes'];
    $contactDefaults = ['es' => 'Contacto y reservas', 'en' => 'Contact & booking', 'it' => 'Contatti e prenotazioni', 'fr' => 'Contact et réservations', 'de' => 'Kontakt und Buchung', 'nl' => 'Contact en reserveren', 'pt' => 'Contacto e reservas'];
    $servicesTitle = $content->services_title ?: ($servicesDefaults[$locale] ?? $servicesDefaults['es']);
    $faqTitle = $content->faq_title ?: ($faqDefaults[$locale] ?? $faqDefaults['es']);
    $contactTitle = $content->contact_title ?: ($contactDefaults[$locale] ?? $contactDefaults['es']);

    $faq = is_array($content->faq)
        ? array_values(array_filter($content->faq, fn ($x) => is_array($x) && trim($x['q'] ?? '') !== ''))
        : [];

    // Reseñas (solo Premium): fuente, valoración media, nº y lista traducida.
    $reviewsSource = $hotel->reviews_source ?? 'none';
    $reviewsTitleDefaults = ['es' => 'Lo que opinan nuestros huéspedes', 'en' => 'What our guests say', 'it' => 'Cosa dicono i nostri ospiti', 'fr' => 'Ce que disent nos hôtes', 'de' => 'Was unsere Gäste sagen', 'nl' => 'Wat onze gasten zeggen', 'pt' => 'O que dizem os nossos hóspedes'];
    $reviewsTitle = $content->reviews_title ?: ($reviewsTitleDefaults[$locale] ?? $reviewsTitleDefaults['es']);
    $reviewsSubtitle = [
        'es' => 'Lee las opiniones de los huéspedes sobre su estancia en '.$hotel->nombre,
        'en' => 'Read what guests say about their stay at '.$hotel->nombre,
        'it' => 'Leggi le opinioni degli ospiti sul loro soggiorno a '.$hotel->nombre,
        'fr' => 'Découvrez les avis des voyageurs sur leur séjour à '.$hotel->nombre,
        'de' => 'Lies, was Gäste über ihren Aufenthalt in '.$hotel->nombre.' sagen',
        'nl' => 'Lees wat gasten zeggen over hun verblijf in '.$hotel->nombre,
        'pt' => 'Lê as opiniões dos hóspedes sobre a sua estadia em '.$hotel->nombre,
    ][$locale] ?? ('Opiniones · '.$hotel->nombre);
    // Badge redondo de la fuente (Google / Booking) que se superpone a la foto.
    $googleG = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.2a5.3 5.3 0 0 1-2.3 3.5v2.9h3.7c2.2-2 3.4-5 3.4-8.6z"/><path fill="#34A853" d="M12 24c3.1 0 5.7-1 7.6-2.8l-3.7-2.9c-1 .7-2.3 1.1-3.9 1.1-3 0-5.5-2-6.4-4.7H1.7v3C3.6 21.3 7.5 24 12 24z"/><path fill="#FBBC05" d="M5.6 14.7a7.2 7.2 0 0 1 0-4.6v-3H1.7a12 12 0 0 0 0 10.6l3.9-3z"/><path fill="#EA4335" d="M12 4.8c1.7 0 3.2.6 4.4 1.7l3.3-3.3C17.7 1.2 15.1 0 12 0 7.5 0 3.6 2.7 1.7 6.6l3.9 3C6.5 6.8 9 4.8 12 4.8z"/></svg>';
    $sourceBadge = function ($src) use ($googleG) {
        if ($src === 'google') return '<span class="b-review__src b-review__src--google" aria-label="Google">'.$googleG.'</span>';
        if ($src === 'booking') return '<span class="b-review__src b-review__src--booking" aria-label="Booking.com">B.</span>';
        return '';
    };
    $reviews = is_array($content->reviews)
        ? array_values(array_filter($content->reviews, fn ($x) => is_array($x) && (trim($x['name'] ?? '') !== '' || trim($x['text'] ?? '') !== '')))
        : [];
    $reviewsRating = $hotel->reviews_rating !== null ? (float) $hotel->reviews_rating : null;
    $reviewsCount = $hotel->reviews_count;
    $showReviews = $plan === 'premium' && $reviewsSource !== 'none' && count($reviews) > 0;
    $revCountWord = ['es' => 'valoraciones', 'en' => 'reviews', 'it' => 'recensioni', 'fr' => 'avis', 'de' => 'Bewertungen', 'nl' => 'beoordelingen', 'pt' => 'avaliações'][$locale] ?? 'valoraciones';
    $revOnWord = ['es' => 'en', 'en' => 'on', 'it' => 'su', 'fr' => 'sur', 'de' => 'auf', 'nl' => 'op', 'pt' => 'no'][$locale] ?? 'en';
    $reviewSourceName = $reviewsSource === 'google' ? 'Google' : 'Booking.com';
    // Estrella SVG + helper: relleno proporcional para medias (4.8 → 96%).
    $starPath = 'M12 2.6l2.6 5.9 6.4.6-4.8 4.3 1.4 6.3L12 16.9 6 19.7l1.4-6.3L2.6 9.1l6.4-.6z';
    $starsHtml = function ($rating) use ($starPath) {
        $pct = max(0, min(100, ($rating / 5) * 100));
        $five = str_repeat('<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'.$starPath.'"/></svg>', 5);
        return '<span class="b-stars" role="img" aria-label="'.number_format($rating, 1).'/5">'
            .'<span class="b-stars__bg">'.$five.'</span>'
            .'<span class="b-stars__fg" style="width:'.$pct.'%">'.$five.'</span>'
            .'</span>';
    };
    // Fecha relativa: "Hace X días/semanas/meses/años" según el idioma (unidad mayor, sin combinar).
    $relativeDate = function ($raw) use ($locale) {
        $raw = trim((string) $raw);
        if ($raw === '') return '';
        try { $d = \Illuminate\Support\Carbon::parse($raw); } catch (\Throwable $e) { return $raw; }
        if (! $d) return $raw;
        $now = \Illuminate\Support\Carbon::now();
        if ($d->greaterThan($now)) $d = $now;
        $days = (int) $d->diffInDays($now);
        $months = (int) $d->diffInMonths($now);
        $years = (int) $d->diffInYears($now);
        if ($years >= 1)      { $n = $years;  $unit = 'year'; }
        elseif ($months >= 1) { $n = $months; $unit = 'month'; }
        elseif ($days >= 7)   { $n = intdiv($days, 7); $unit = 'week'; }
        else                  { $n = max(1, $days); $unit = 'day'; }
        $forms = [
            'es' => ['day' => ['día', 'días'], 'week' => ['semana', 'semanas'], 'month' => ['mes', 'meses'], 'year' => ['año', 'años']],
            'en' => ['day' => ['day', 'days'], 'week' => ['week', 'weeks'], 'month' => ['month', 'months'], 'year' => ['year', 'years']],
            'it' => ['day' => ['giorno', 'giorni'], 'week' => ['settimana', 'settimane'], 'month' => ['mese', 'mesi'], 'year' => ['anno', 'anni']],
            'fr' => ['day' => ['jour', 'jours'], 'week' => ['semaine', 'semaines'], 'month' => ['mois', 'mois'], 'year' => ['an', 'ans']],
            'de' => ['day' => ['Tag', 'Tagen'], 'week' => ['Woche', 'Wochen'], 'month' => ['Monat', 'Monaten'], 'year' => ['Jahr', 'Jahren']],
            'nl' => ['day' => ['dag', 'dagen'], 'week' => ['week', 'weken'], 'month' => ['maand', 'maanden'], 'year' => ['jaar', 'jaar']],
            'pt' => ['day' => ['dia', 'dias'], 'week' => ['semana', 'semanas'], 'month' => ['mês', 'meses'], 'year' => ['ano', 'anos']],
        ];
        $tpl = ['es' => 'Hace %d %s', 'en' => '%d %s ago', 'it' => '%d %s fa', 'fr' => 'Il y a %d %s', 'de' => 'vor %d %s', 'nl' => '%d %s geleden', 'pt' => 'Há %d %s'];
        $f = $forms[$locale] ?? $forms['es'];
        $t = $tpl[$locale] ?? $tpl['es'];
        return sprintf($t, $n, $f[$unit][$n === 1 ? 0 : 1]);
    };
    // Etiquetas "Leer más / Leer menos" para reseñas largas (pasadas al JS).
    $reviewMoreLabels = [
        'es' => ['more' => 'Leer más', 'less' => 'Leer menos'],
        'en' => ['more' => 'Read more', 'less' => 'Read less'],
        'it' => ['more' => 'Leggi tutto', 'less' => 'Mostra meno'],
        'fr' => ['more' => 'Voir plus', 'less' => 'Voir moins'],
        'de' => ['more' => 'Mehr lesen', 'less' => 'Weniger lesen'],
        'nl' => ['more' => 'Meer lezen', 'less' => 'Minder lezen'],
        'pt' => ['more' => 'Ler mais', 'less' => 'Ler menos'],
    ][$locale] ?? ['more' => 'Leer más', 'less' => 'Leer menos'];

    // Contacto
    $contactAddress = trim(implode(', ', array_filter([
        trim((string) ($content->direccion ?? '')),
        trim(($content->codigo_postal ?? '').' '.($content->ciudad ?? '')),
        $hotel->pais,
    ])), ', ');

    // Etiquetas legales del footer (es/en con respaldo en inglés)
    $legalLabels = ['es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies'], 'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies']];
    $lglb = $legalLabels[$locale] ?? $legalLabels['en'];

    // Sub-cabecera (barra superior) — teléfono, email y redes del hotel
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
@endphp

<body class="plan-premium">

{{-- Sub-cabecera + cabecera (parcial compartido con la página de contacto) --}}
@include('public.premium.partials.header', [
    'navBase' => '',
    'activeNav' => 'home',
    'contactUrl' => \App\Support\TenantUrl::contact($hotel, $currentLocale),
])

<main>

    {{-- ============================ HERO ============================ --}}
    <section class="b-hero" id="inicio">
        <img class="b-hero__bg" src="{{ $heroImg }}" alt="{{ $hotel->nombre }}" loading="eager" fetchpriority="high">
        <div class="b-hero__veil"></div>

        <div class="b-hero__inner">
            <h1 class="b-hero__title" @if($content->hero_title_size) style="font-size: clamp({{ (int) round($content->hero_title_size * 0.7) }}px, 6.5vw, {{ (int) $content->hero_title_size }}px)" @endif>{{ $content->hero_titulo ?: $hotel->nombre }}</h1>

            @if($content->hero_subtitulo)
                <p class="b-hero__sub" @if($content->hero_subtitle_size) style="font-size: clamp({{ (int) round($content->hero_subtitle_size * 0.85) }}px, 1.7vw, {{ (int) $content->hero_subtitle_size }}px)" @endif>{{ $content->hero_subtitulo }}</p>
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

            {{-- Botón de reserva (configurable: modal de disponibilidad, Booking directo o WhatsApp) --}}
            <div class="b-hero__cta">
                @include('public.components.reserve-cta', ['reserve' => $reserve, 'reserveText' => $reserveText, 'ctaClass' => 'b-btn b-btn--primary b-btn--lg', 'ctaStyle' => 'hero'])
            </div>
        </div>
    </section>

    {{-- ===================== ACERCA DE ESTE ESPACIO ===================== --}}
    @if($descHtml !== '' || $aboutImg)
        <section class="b-about" id="la-casa">
            <div class="b-container">
                <div class="b-about__grid {{ $aboutImg ? '' : 'b-about__grid--solo' }}">
                    <div class="b-about__text">
                        <h2 class="b-section-title">{{ $aboutTitle }}</h2>
                        <div class="b-prose">{!! $descHtml !!}</div>
                    </div>
                    @if($aboutImg)
                        <figure class="b-about__media">
                            <img src="{{ $aboutImg }}" alt="{{ $aboutTitle }}" loading="lazy">
                        </figure>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== GALERÍA ===================== --}}
    @if(count($galleryUrls))
        <section class="b-gallery" id="galeria">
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

    {{-- ===================== ALOJAMIENTO, SERVICIOS Y ZONAS COMUNES ===================== --}}
    @if(count($featureCards))
        <section class="b-services" id="servicios">
            <div class="b-container">
                <h2 class="b-section-title b-section-title--center">{{ $servicesTitle }}</h2>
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

    {{-- ===================== EL ENTORNO ===================== --}}
    @php
        $entornoItems = is_array($content->entorno_items)
            ? array_values(array_filter($content->entorno_items, fn ($x) => is_array($x) && (trim($x['title'] ?? '') !== '' || trim($x['description'] ?? '') !== '')))
            : [];
        $entornoTitleDefaults = ['es' => 'El entorno', 'en' => 'The area', 'it' => 'I dintorni', 'fr' => 'Les alentours', 'de' => 'Die Umgebung', 'nl' => 'De omgeving', 'pt' => 'Os arredores'];
        $entornoTitle = $content->entorno_title ?: ($entornoTitleDefaults[$locale] ?? $entornoTitleDefaults['es']);
        $entornoSubtitle = trim((string) ($content->entorno_subtitle ?? ''));
        $showEntorno = $plan === 'premium' && count($entornoItems) > 0;
    @endphp
    @if($showEntorno)
        <section class="b-entorno" id="entorno">
            <div class="b-container">
                <h2 class="b-section-title b-section-title--center">{{ $entornoTitle }}</h2>
                @if($entornoSubtitle !== '')
                    <p class="b-entorno__subtitle">{{ $entornoSubtitle }}</p>
                @endif
                <div class="b-entorno__grid">
                    @foreach($entornoItems as $en)
                        @php
                            $enImg = trim($en['image'] ?? '');
                            $enTitle = trim($en['title'] ?? '');
                            $enDesc = trim($en['description'] ?? '');
                        @endphp
                        <article class="b-entorno__item">
                            @if($enImg !== '')
                                <div class="b-entorno__media"><img src="{{ $enImg }}" alt="{{ $enTitle }}" loading="lazy"></div>
                            @endif
                            @if($enTitle !== '')<h3 class="b-entorno__title">{{ $enTitle }}</h3>@endif
                            @if($enDesc !== '')
                                <p class="b-entorno__text">{{ $enDesc }}</p>
                                <button type="button" class="b-entorno__more" data-entorno-more hidden>{{ $reviewMoreLabels['more'] }}</button>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== RESEÑAS ===================== --}}
    @if($showReviews)
        <section class="b-reviews" id="reviews">
            {{-- Degradado de las estrellas (definido una sola vez) --}}
            <svg width="0" height="0" class="b-stars-defs" aria-hidden="true"><defs>
                <linearGradient id="starGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#ffd95a"/>
                    <stop offset="0.55" stop-color="#ffb627"/>
                    <stop offset="1" stop-color="#ff8c1a"/>
                </linearGradient>
            </defs></svg>
            <div class="b-container">
                <h2 class="b-section-title b-section-title--center">{{ $reviewsTitle }}</h2>
                <p class="b-reviews__subtitle">{{ $reviewsSubtitle }}</p>

                <div class="b-reviews__track" data-reviews>
                    @foreach($reviews as $rv)
                        @php
                            $rvName = trim($rv['name'] ?? '');
                            $rvText = trim($rv['text'] ?? '');
                            $rvDate = trim($rv['date'] ?? '');
                            $rvPhoto = trim($rv['photo'] ?? '');
                            $rvRating = (int) ($rv['rating'] ?? 5);
                            $rvInitial = $rvName !== '' ? mb_strtoupper(mb_substr($rvName, 0, 1)) : '·';
                            $rvSource = trim($rv['source'] ?? '') ?: $reviewsSource;
                        @endphp
                        <article class="b-review">
                            <header class="b-review__head">
                                <span class="b-review__avatar">
                                    @if($rvPhoto !== '')
                                        <img src="{{ $rvPhoto }}" alt="{{ $rvName }}" loading="lazy" referrerpolicy="no-referrer">
                                    @else
                                        {{ $rvInitial }}
                                    @endif
                                    @if($rvSource === 'google' || $rvSource === 'booking'){!! $sourceBadge($rvSource) !!}@endif
                                </span>
                                <span class="b-review__meta">
                                    <span class="b-review__name">{{ $rvName }}</span>
                                    @php $rvWhen = $relativeDate($rvDate); @endphp
                                    @if($rvWhen !== '')<span class="b-review__date">{{ $rvWhen }}</span>@endif
                                </span>
                            </header>
                            {!! $starsHtml($rvRating) !!}
                            @if($rvText !== '')
                                <p class="b-review__text">{{ $rvText }}</p>
                                <button type="button" class="b-review__more" data-review-more hidden>{{ $reviewMoreLabels['more'] }}</button>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== PREGUNTAS FRECUENTES ===================== --}}
    @if(count($faq))
        <section class="b-faq" id="faq">
            <div class="b-container b-container--narrow">
                <h2 class="b-section-title b-section-title--center">{{ $faqTitle }}</h2>
                <div class="b-faq__list">
                    @foreach($faq as $item)
                        <details class="b-faq__item">
                            <summary class="b-faq__q">
                                <span>{{ $item['q'] }}</span>
                                <svg class="b-faq__chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                            </summary>
                            @if(trim($item['a'] ?? '') !== '')
                                <div class="b-faq__a">{{ $item['a'] }}</div>
                            @endif
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== CONTACTO (card flotante con mapa) ===================== --}}
    @php
        $ccLabels = [
            'es' => ['eyebrow' => 'Ubicación', 'address' => 'Dirección', 'email' => 'Email', 'phone' => 'Teléfono'],
            'en' => ['eyebrow' => 'Location', 'address' => 'Address', 'email' => 'Email', 'phone' => 'Phone'],
            'it' => ['eyebrow' => 'Posizione', 'address' => 'Indirizzo', 'email' => 'Email', 'phone' => 'Telefono'],
            'fr' => ['eyebrow' => 'Emplacement', 'address' => 'Adresse', 'email' => 'E-mail', 'phone' => 'Téléphone'],
            'de' => ['eyebrow' => 'Lage', 'address' => 'Adresse', 'email' => 'E-Mail', 'phone' => 'Telefon'],
            'nl' => ['eyebrow' => 'Locatie', 'address' => 'Adres', 'email' => 'E-mail', 'phone' => 'Telefoon'],
            'pt' => ['eyebrow' => 'Localização', 'address' => 'Endereço', 'email' => 'Email', 'phone' => 'Telefone'],
        ][$locale] ?? ['eyebrow' => 'Ubicación', 'address' => 'Dirección', 'email' => 'Email', 'phone' => 'Teléfono'];
        $contactSubtitle = trim((string) ($content->contact_subtitle ?? ''));
        $mapQuery = trim($hotel->nombre.' '.($content->ciudad ?? '').' '.($hotel->pais ?? ''));
        $mapSrc = 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=15&hl='.$locale.'&output=embed';
        $showContactCard = $contactAddress !== '' || $subEmail || $subPhone;
        $pinSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.2-6-10a6 6 0 0 1 12 0c0 4.8-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>';
    @endphp
    @if($showContactCard)
        <section class="b-contact" id="contacto">
            <div class="b-container">
                <div class="b-contact__card">
                    <div class="b-contact__info">
                        <span class="b-contact__eyebrow">{{ $ccLabels['eyebrow'] }}</span>
                        <h2 class="b-contact__title">{{ $contactTitle }}</h2>
                        @if($contactAddress !== '')
                            <div class="b-contact__row">
                                <span class="b-contact__ic">{!! $pinSvg !!}</span>
                                <div><strong>{{ $ccLabels['address'] }}</strong><span>{{ $contactAddress }}</span></div>
                            </div>
                        @endif
                        @if($subEmail)
                            <div class="b-contact__row">
                                <span class="b-contact__ic">{!! Icons::svg('mail') !!}</span>
                                <div><strong>{{ $ccLabels['email'] }}</strong><a href="mailto:{{ $subEmail }}" data-track="email_click">{{ $subEmail }}</a></div>
                            </div>
                        @endif
                        @if($subPhone)
                            <div class="b-contact__row">
                                <span class="b-contact__ic">{!! Icons::svg('phone') !!}</span>
                                <div><strong>{{ $ccLabels['phone'] }}</strong><a href="tel:{{ $subPhone }}" data-track="phone_click">{{ $subPhone }}</a></div>
                            </div>
                        @endif
                        @if($contactSubtitle !== '')
                            <p class="b-contact__note">{{ $contactSubtitle }}</p>
                        @endif
                    </div>
                    <div class="b-contact__map">
                        <iframe src="{{ $mapSrc }}" title="{{ $hotel->nombre }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </section>
    @endif

</main>

{{-- Footer (parcial compartido con la página de contacto) --}}
@include('public.premium.partials.footer')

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

    // Lightbox de la galería (ampliar + flechas + teclado)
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

    // Carrusel de reseñas: avanza una "página" (3 visibles) cada 5s, en bucle.
    (function () {
        var track = document.querySelector('[data-reviews]');
        if (!track) return;
        var cards = track.querySelectorAll('.b-review');
        var timer = null;
        var down = false, startX = 0, startScroll = 0, moved = false;
        function advance() {
            // Si todas caben a la vista, no hay nada que rotar.
            if (track.scrollWidth <= track.clientWidth + 8) return;
            var max = track.scrollWidth - track.clientWidth - 8;
            if (track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
            else track.scrollBy({ left: track.clientWidth, behavior: 'smooth' });
        }
        function start() { stop(); if (cards.length > 1) timer = setInterval(advance, 5000); }
        function stop() { if (timer) { clearInterval(timer); timer = null; } }
        start();
        track.addEventListener('mouseenter', stop);
        track.addEventListener('mouseleave', function () { if (!down) start(); });
        track.addEventListener('touchstart', stop, { passive: true });
        track.addEventListener('touchend', start);

        // Arrastrar con el ratón (desktop). En móvil ya funciona el deslizar con el dedo.
        track.addEventListener('mousedown', function (e) {
            if (e.button !== 0 || e.target.closest('button, a')) return;
            down = true; moved = false;
            startX = e.pageX; startScroll = track.scrollLeft;
            track.classList.add('is-dragging');
            stop();
        });
        window.addEventListener('mousemove', function (e) {
            if (!down) return;
            var dx = e.pageX - startX;
            if (Math.abs(dx) > 3) moved = true;
            track.scrollLeft = startScroll - dx;
            e.preventDefault();
        });
        window.addEventListener('mouseup', function () {
            if (!down) return;
            down = false;
            track.classList.remove('is-dragging');
            start();
        });
        // Si hubo arrastre, anula el clic para no abrir "Leer más" sin querer.
        track.addEventListener('click', function (e) {
            if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; }
        }, true);
    })();

    // "Leer más / Leer menos" en reseñas largas (expandir/colapsar como Google).
    (function () {
        var labels = @json($reviewMoreLabels);
        document.querySelectorAll('.b-review').forEach(function (card) {
            var text = card.querySelector('.b-review__text');
            var more = card.querySelector('[data-review-more]');
            if (!text || !more) return;
            // Solo muestra el botón si el texto está recortado por el max-height.
            if (text.scrollHeight - text.clientHeight > 4) more.hidden = false;
            more.addEventListener('click', function () {
                var open = card.classList.toggle('is-expanded');
                more.textContent = open ? labels.less : labels.more;
            });
        });
    })();

    // "Leer más / Leer menos" en los lugares de El entorno.
    (function () {
        var labels = @json($reviewMoreLabels);
        document.querySelectorAll('.b-entorno__item').forEach(function (card) {
            var text = card.querySelector('.b-entorno__text');
            var more = card.querySelector('[data-entorno-more]');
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
</body>
</html>
