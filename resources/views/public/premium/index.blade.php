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
    $reviewsTitleDefaults = ['es' => 'Reseñas', 'en' => 'Reviews', 'it' => 'Recensioni', 'fr' => 'Avis', 'de' => 'Bewertungen', 'nl' => 'Beoordelingen', 'pt' => 'Avaliações'];
    $reviewsTitle = $content->reviews_title ?: ($reviewsTitleDefaults[$locale] ?? $reviewsTitleDefaults['es']);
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

{{-- ============================ SUB-CABECERA ============================ --}}
@if($hasSubbar)
    <div class="b-topbar">
        <div class="b-topbar__inner">
            <div class="b-topbar__group">
                @if($subPhone)
                    <a href="tel:{{ $subPhone }}" class="b-topbar__item" data-track="phone_click">{!! Icons::svg('phone') !!}<span>{{ $subPhone }}</span></a>
                @endif
                @if($subEmail)
                    <a href="mailto:{{ $subEmail }}" class="b-topbar__item" data-track="email_click">{!! Icons::svg('mail') !!}<span>{{ $subEmail }}</span></a>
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
            @if($showReviews)
                <a href="#reviews" class="b-nav__link">{{ $reviewsTitle }}</a>
            @endif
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

                <div class="b-reviews__summary">
                    <div class="b-reviews__source">
                        @if($reviewsSource === 'google')
                            <span class="b-glogo" aria-label="Google"><span style="color:#4285F4">G</span><span style="color:#EA4335">o</span><span style="color:#FBBC05">o</span><span style="color:#4285F4">g</span><span style="color:#34A853">l</span><span style="color:#EA4335">e</span></span>
                        @else
                            <span class="b-blogo" aria-label="Booking.com">Booking.com</span>
                        @endif
                    </div>
                    @if($reviewsRating !== null)
                        <div class="b-reviews__score">
                            <span class="b-reviews__num">{{ rtrim(rtrim(number_format($reviewsRating, 1), '0'), '.') }}</span>
                            {!! $starsHtml($reviewsRating) !!}
                        </div>
                    @endif
                    @if($reviewsCount)
                        <p class="b-reviews__count">{{ number_format($reviewsCount, 0, ',', '.') }} {{ $revCountWord }} {{ $revOnWord }} {{ $reviewSourceName }}</p>
                    @endif
                </div>

                <div class="b-reviews__track" data-reviews>
                    @foreach($reviews as $rv)
                        @php
                            $rvName = trim($rv['name'] ?? '');
                            $rvText = trim($rv['text'] ?? '');
                            $rvDate = trim($rv['date'] ?? '');
                            $rvPhoto = trim($rv['photo'] ?? '');
                            $rvRating = (int) ($rv['rating'] ?? 5);
                            $rvInitial = $rvName !== '' ? mb_strtoupper(mb_substr($rvName, 0, 1)) : '·';
                        @endphp
                        <article class="b-review">
                            <header class="b-review__head">
                                <span class="b-review__avatar">
                                    @if($rvPhoto !== '')
                                        <img src="{{ $rvPhoto }}" alt="{{ $rvName }}" loading="lazy" referrerpolicy="no-referrer">
                                    @else
                                        {{ $rvInitial }}
                                    @endif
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

    {{-- ===================== CONTACTO Y RESERVAS ===================== --}}
    <section class="b-contact" id="contacto">
        <div class="b-container b-container--narrow">
            <h2 class="b-section-title b-section-title--center">{{ $contactTitle }}</h2>
            <ul class="b-contact__list">
                @if($contactAddress)
                    <li class="b-contact__item">
                        <span class="b-contact__icon">{!! Icons::svg('location') !!}</span>
                        <span>{{ $contactAddress }}</span>
                    </li>
                @endif
                @if($hotel->telefono)
                    <li class="b-contact__item">
                        <span class="b-contact__icon">{!! Icons::svg('phone') !!}</span>
                        <a href="tel:{{ $hotel->telefono }}" data-track="phone_click">{{ $hotel->telefono }}</a>
                    </li>
                @endif
                @if($hotel->email_contacto)
                    <li class="b-contact__item">
                        <span class="b-contact__icon">{!! Icons::svg('mail') !!}</span>
                        <a href="mailto:{{ $hotel->email_contacto }}" data-track="email_click">{{ $hotel->email_contacto }}</a>
                    </li>
                @endif
            </ul>
            @if(! empty($reserve['url']))
                <div class="b-contact__cta">
                    <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                       data-track="booking_click" class="b-btn b-btn--primary b-btn--lg">{{ $reserveText }}</a>
                </div>
            @endif
        </div>
    </section>

</main>

{{-- ============================ FOOTER ============================ --}}
<footer class="b-footer">
    <div class="b-container b-footer__inner">
        <div class="b-footer__row">
            <span>© {{ date('Y') }} {{ $hotel->nombre }} · {{ $L['rights'] }}</span>
            <span class="b-footer__powered">
                {{ trim(str_replace('Roomlyz', '', $L['powered'])) }}
                <a href="https://roomlyz.com" target="_blank" rel="noopener"><strong>Roomlyz</strong></a>
            </span>
        </div>
        <nav class="b-footer__legal">
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'aviso-legal') }}">{{ $lglb['aviso-legal'] }}</a>
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'privacidad') }}">{{ $lglb['privacidad'] }}</a>
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'cookies') }}">{{ $lglb['cookies'] }}</a>
        </nav>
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
})();
</script>

@include('public.partials.tracking-script')
</body>
</html>
