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

    // Contacto
    $contactAddress = trim(implode(', ', array_filter([
        trim((string) ($content->direccion ?? '')),
        trim(($content->codigo_postal ?? '').' '.($content->ciudad ?? '')),
        $hotel->pais,
    ])), ', ');

    // Etiquetas legales del footer (es/en con respaldo en inglés)
    $legalLabels = ['es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies'], 'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies']];
    $lglb = $legalLabels[$locale] ?? $legalLabels['en'];

    // Banner promocional de Roomlyz (solo en la web básica)
    $promoT = [
        'es' => ['eyebrow' => 'Hecho con Roomlyz', 'title' => '¿Tienes un alojamiento? Tu web puede verse así', 'text' => 'Esta página está creada con Roomlyz: webs profesionales para hoteles, villas, apartamentos y casas rurales, multiidioma, optimizadas para Google y listas en minutos. Este es el diseño Básico; también tenemos diseños Premium con mucho más.', 'cta' => 'Descubre Roomlyz'],
        'en' => ['eyebrow' => 'Made with Roomlyz', 'title' => 'Got a place to rent? Your website could look like this', 'text' => 'This page was built with Roomlyz: professional websites for hotels, villas, apartments and country houses, multilingual, SEO-ready and live in minutes. This is the Basic design; we also have Premium designs with much more.', 'cta' => 'Discover Roomlyz'],
        'it' => ['eyebrow' => 'Creato con Roomlyz', 'title' => 'Hai una struttura? Il tuo sito potrebbe essere così', 'text' => 'Questa pagina è creata con Roomlyz: siti professionali per hotel, ville, appartamenti e case di campagna, multilingua, ottimizzati per Google e online in pochi minuti. Questo è il design Base; abbiamo anche design Premium con molto di più.', 'cta' => 'Scopri Roomlyz'],
        'fr' => ['eyebrow' => 'Créé avec Roomlyz', 'title' => 'Vous avez un hébergement ? Votre site pourrait ressembler à ça', 'text' => 'Cette page est créée avec Roomlyz : des sites professionnels pour hôtels, villas, appartements et gîtes, multilingues, optimisés pour Google et en ligne en quelques minutes. Voici le design Basique ; nous avons aussi des designs Premium avec bien plus.', 'cta' => 'Découvrir Roomlyz'],
        'de' => ['eyebrow' => 'Erstellt mit Roomlyz', 'title' => 'Vermieten Sie eine Unterkunft? So könnte Ihre Website aussehen', 'text' => 'Diese Seite wurde mit Roomlyz erstellt: professionelle Websites für Hotels, Villen, Apartments und Landhäuser, mehrsprachig, SEO-optimiert und in Minuten online. Das ist das Basic-Design; es gibt auch Premium-Designs mit noch mehr.', 'cta' => 'Roomlyz entdecken'],
        'nl' => ['eyebrow' => 'Gemaakt met Roomlyz', 'title' => 'Heb je een accommodatie? Zo kan jouw website eruitzien', 'text' => 'Deze pagina is gemaakt met Roomlyz: professionele websites voor hotels, villa\'s, appartementen en vakantiehuizen, meertalig, SEO-klaar en binnen enkele minuten online. Dit is het Basic-ontwerp; we hebben ook Premium-ontwerpen met nog veel meer.', 'cta' => 'Ontdek Roomlyz'],
        'pt' => ['eyebrow' => 'Criado com Roomlyz', 'title' => 'Tem um alojamento? O seu site pode ficar assim', 'text' => 'Esta página foi criada com Roomlyz: sites profissionais para hotéis, villas, apartamentos e casas de campo, multilíngue, otimizados para Google e online em minutos. Este é o design Básico; também temos designs Premium com muito mais.', 'cta' => 'Descobrir Roomlyz'],
    ];
    $promo = $promoT[$locale] ?? $promoT['es'];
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
                        <div class="b-prose">{!! \App\Support\Html::clean($descHtml) !!}</div>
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

    {{-- ===================== BANNER ROOMLYZ (solo plan básico) ===================== --}}
    <section class="b-promo" aria-label="Roomlyz">
        <div class="b-container b-promo__inner">
            <span class="b-promo__eyebrow">{!! Icons::svg('star') !!} {{ $promo['eyebrow'] }}</span>
            <h2 class="b-promo__title">{{ $promo['title'] }}</h2>
            <p class="b-promo__text">{{ $promo['text'] }}</p>
            <a href="https://roomlyz.com" target="_blank" rel="noopener" class="b-promo__btn">{{ $promo['cta'] }} →</a>
        </div>
    </section>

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
})();
</script>

@include('public.partials.tracking-script')
</body>
</html>
