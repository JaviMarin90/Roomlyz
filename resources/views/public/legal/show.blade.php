@php
    use App\Support\Icons;
    use App\Support\TenantUrl;

    $locale = $currentLocale;

    // ─── Setup compartido entre los partials premium/basic ───
    // Labels i18n (anclas del nav y botones) — copia del index basic/premium.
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

    // Etiqueta de "La casa" según el tipo de alojamiento
    $HOUSE = [
        'la_casa'        => ['es' => 'La casa', 'en' => 'The house', 'it' => 'La casa', 'fr' => 'La maison', 'de' => 'Das Haus', 'nl' => 'Het huis', 'pt' => 'A casa'],
        'el_apartamento' => ['es' => 'El apartamento', 'en' => 'The apartment', 'it' => "L'appartamento", 'fr' => "L'appartement", 'de' => 'Die Wohnung', 'nl' => 'Het appartement', 'pt' => 'O apartamento'],
        'el_hotel'       => ['es' => 'El hotel', 'en' => 'The hotel', 'it' => "L'hotel", 'fr' => "L'hôtel", 'de' => 'Das Hotel', 'nl' => 'Het hotel', 'pt' => 'O hotel'],
        'la_casa_rural'  => ['es' => 'La casa rural', 'en' => 'The country house', 'it' => "L'agriturismo", 'fr' => 'Le gîte rural', 'de' => 'Das Landhaus', 'nl' => 'Het landhuis', 'pt' => 'A casa rural'],
        'el_alojamiento' => ['es' => 'El alojamiento', 'en' => 'The property', 'it' => 'La struttura', 'fr' => "L'hébergement", 'de' => 'Die Unterkunft', 'nl' => 'De accommodatie', 'pt' => 'O alojamento'],
    ];
    $houseKey = method_exists($hotel, 'navHouseLabelKey') ? $hotel->navHouseLabelKey() : 'la_casa';
    $houseLabel = $HOUSE[$houseKey][$locale] ?? $HOUSE['la_casa'][$locale] ?? 'La casa';

    // Branding del logo
    $logoUrl = $hotel->logoUrl();
    $logoIcon = $hotel->logo_icon ?: 'flower';

    // Botón reservar
    $reserveText = ($reserve['text'] ?? null) ?: $L['book'];

    // URL home según el plan (para enlazarla desde el branding/back)
    $homeUrl = $plan === 'basic'
        ? TenantUrl::basic($hotel, $locale)
        : TenantUrl::premium($hotel, $locale);
    $contactUrl = TenantUrl::contact($hotel, $locale);

    // Etiquetas legales por idioma (para el footer)
    $legalLabels = [
        'es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies'],
        'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies'],
        'it' => ['aviso-legal' => 'Note legali', 'privacidad' => 'Privacy', 'cookies' => 'Cookie'],
        'fr' => ['aviso-legal' => 'Mentions légales', 'privacidad' => 'Confidentialité', 'cookies' => 'Cookies'],
        'de' => ['aviso-legal' => 'Impressum', 'privacidad' => 'Datenschutz', 'cookies' => 'Cookies'],
        'nl' => ['aviso-legal' => 'Juridische informatie', 'privacidad' => 'Privacy', 'cookies' => 'Cookies'],
        'pt' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidade', 'cookies' => 'Cookies'],
    ];
    $lglb = $legalLabels[$locale] ?? $legalLabels['en'];

    // ── Sub-cabecera PREMIUM (teléfono + email + redes) ──
    $subPhone = $plan === 'premium' ? ($hotel->telefono ?? null) : null;
    $subEmail = $plan === 'premium' ? ($hotel->email_contacto ?? null) : null;
    $socialNets = [];
    if ($plan === 'premium') {
        foreach ([
            'facebook' => $hotel->social_facebook ?? null,
            'instagram' => $hotel->social_instagram ?? null,
            'x' => $hotel->social_x ?? null,
            'tiktok' => $hotel->social_tiktok ?? null,
        ] as $k => $u) {
            if ($u) $socialNets[$k] = $u;
        }
    }
    $hasSubbar = $plan === 'premium' && ($subPhone || $subEmail || count($socialNets));
    $socialName = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'tiktok' => 'TikTok'];
    $socialSvg = [
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H8v-2.9h2.4V9.8c0-2.4 1.4-3.7 3.6-3.7 1 0 2.1.2 2.1.2v2.3h-1.2c-1.2 0-1.5.7-1.5 1.5V12H16l-.4 2.9h-2.2v7A10 10 0 0 0 22 12z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
        'x' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2H21.5l-7.51 8.59L23 22h-7.06l-5.52-7.25L4 22H.74l8.05-9.2L1 2h7.22l4.99 6.6L18.244 2zm-2.47 18h1.96L7.32 4H5.22l10.55 16z"/></svg>',
        'tiktok' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.6 6.3a5 5 0 0 1-3.2-1.2 5 5 0 0 1-1.5-2.6h-3v13.4a2.4 2.4 0 0 1-4 1.7 2.4 2.4 0 0 1 3-3.7v-3.1a5.5 5.5 0 0 0-4.5 9.6 5.5 5.5 0 0 0 8.5-4.5V9.7a8.1 8.1 0 0 0 4.7 1.5V8.1c-0 0-0 0 0 0z"/></svg>',
    ];

    // Flags para que el footer premium pinte enlaces correctos del nav
    $showReviews = $plan === 'premium' && ($hotel->reviews_source ?? 'none') !== 'none';
@endphp

@include('public.layouts.head', [
    'pageTitle' => $pageTitle,
    'pageDescription' => $pageDescription,
    'pageUrl' => $pageUrl,
    'localeUrls' => $localeUrls,
])

<body class="plan-{{ $plan }} l-body">

{{-- ============================ HEADER (REAL DE LA WEB) ============================ --}}
@if($plan === 'premium')
    @include('public.premium.partials.preview-banner')
    @include('public.premium.partials.header', [
        'navBase' => $homeUrl,
        'activeNav' => 'legal',
        'contactUrl' => $contactUrl,
        'localeUrls' => $localeUrls,
    ])
@else
    @include('public.basic.partials.header', [
        'navBase' => $homeUrl,
        'hideNav' => false,
        'localeUrls' => $localeUrls,
    ])
@endif

{{-- ============================ CONTENIDO LEGAL ============================ --}}
<main class="l-main">

    {{-- Hero compacto (consistente con las paginas internas premium) --}}
    @if($plan === 'premium')
        @php $heroImg = $content->imageUrl($content->heroImage()) ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format'; @endphp
        <section class="b-pagehero l-pagehero">
            <img class="b-pagehero__bg" src="{{ $heroImg }}" alt="{{ $h1 }}" loading="eager">
            <div class="b-pagehero__inner">
                <h1 class="b-pagehero__title">{{ $h1 }}</h1>
                @if($intro)<p class="b-pagehero__sub">{!! $intro !!}</p>@endif
            </div>
        </section>
    @else
        <section class="l-pagehero l-pagehero--basic">
            <div class="b-container">
                <h1>{{ $h1 }}</h1>
                @if($intro)<p>{!! $intro !!}</p>@endif
            </div>
        </section>
    @endif

    <div class="b-container l-wrap">

        {{-- Indice lateral con anclas a cada seccion (scroll-spy) --}}
        <aside class="l-toc">
            <div class="l-toc__title">{{ $h1 }}</div>
            <ul>
                @foreach($sections as $i => $s)
                    <li><a href="#s{{ $i + 1 }}">{{ $s['h'] }}</a></li>
                @endforeach
            </ul>
        </aside>

        <article class="l-doc">
            <span class="l-doc__date">{{ $lastUpdated }}</span>

            @foreach($sections as $i => $s)
                <section class="l-section" id="s{{ $i + 1 }}">
                    <h2>{{ $s['h'] }}</h2>
                    {!! $s['body'] !!}
                </section>
            @endforeach
        </article>
    </div>

</main>

{{-- ============================ FOOTER (REAL DE LA WEB) ============================ --}}
@if($plan === 'premium')
    @include('public.premium.partials.footer')
@else
    @include('public.basic.partials.footer', ['activeLegal' => $doc])
@endif

{{-- Estilos especificos de las paginas legales (cohabitan con base.css + plan.css) --}}
<style @nonce>
    .l-main { padding-bottom: 2rem; }

    /* Pagehero compacto (basic — el premium ya viene de b-pagehero) */
    .l-pagehero--basic { padding: 4rem 1.2rem 2rem; background: linear-gradient(135deg, rgba(14,58,95,.04), rgba(201,168,76,.07)); border-bottom: 1px solid rgba(14,58,95,.08); }
    .l-pagehero--basic h1 { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 4vw, 2.6rem); color: var(--color-primary, #0e3a5f); margin: 0 0 .6rem; line-height: 1.15; letter-spacing: -.02em; }
    .l-pagehero--basic p { color: #475569; font-size: 1rem; max-width: 70ch; margin: 0; line-height: 1.6; }

    /* Wrap general: indice lateral + contenido */
    .l-wrap { display: grid; grid-template-columns: 240px 1fr; gap: 2.5rem; padding: 2.5rem 0 3rem; max-width: 1100px; }
    @@media (max-width: 860px) { .l-wrap { grid-template-columns: 1fr; gap: 1.2rem; padding: 1.6rem 0 2rem; } }

    /* Indice lateral con scroll-spy */
    .l-toc { position: sticky; top: 6rem; align-self: start; padding: 1.1rem 1.2rem; background: #fafbfc; border: 1px solid #e6e9ef; border-radius: 12px; }
    .l-toc__title { font-size: .68rem; font-weight: 800; letter-spacing: .13em; color: #6b7785; text-transform: uppercase; margin: 0 0 .65rem; }
    .l-toc ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: .15rem; }
    .l-toc a { display: block; padding: .4rem .6rem; font-size: .85rem; font-weight: 500; color: #6b7785; text-decoration: none; border-radius: 7px; transition: all .15s ease; line-height: 1.35; }
    .l-toc a:hover { color: var(--color-primary, #0e3a5f); background: rgba(14,58,95,.06); }
    .l-toc a.is-active { color: var(--color-primary, #0e3a5f); font-weight: 700; background: rgba(201,168,76,.16); }
    @@media (max-width: 860px) { .l-toc { position: static; padding: .85rem 1rem; } }

    /* Contenido del documento */
    .l-doc { font-family: 'Montserrat', system-ui, -apple-system, sans-serif; color: #1a2330; line-height: 1.65; }
    .l-doc__date { display: inline-block; padding: .35rem .85rem; background: rgba(201,168,76,.16); color: #6b4a05; border-radius: 99px; font-size: .76rem; font-weight: 600; margin-bottom: 1.6rem; }
    .l-doc h2 { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--color-primary, #0e3a5f); margin: 2.4rem 0 .9rem; line-height: 1.25; letter-spacing: -.01em; }
    .l-doc h2:first-of-type { margin-top: 0; }
    .l-doc p { margin: 0 0 1.05rem; font-size: 1rem; color: #1f2937; }
    .l-doc ul, .l-doc ol { margin: 0 0 1.3rem; padding-left: 1.5rem; }
    .l-doc li { margin-bottom: .5rem; font-size: 1rem; }
    .l-doc strong { font-weight: 700; color: var(--color-primary, #0e3a5f); }
    .l-doc a { color: var(--color-primary, #0e3a5f); text-decoration: underline; text-underline-offset: 2px; }
    .l-doc a:hover { color: var(--color-accent, #c9a84c); }
    .l-section { padding-top: .5rem; scroll-margin-top: 6rem; }
</style>

{{-- Comportamiento de la web pública: dropdown idiomas + menu movil + sombra header --}}
<script @nonce>
(function () {
    // 1) Dropdown del selector de idioma (mismo que en index basic/premium)
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-lang-trigger]');
        var menu = document.querySelector('[data-lang-menu]');
        if (! menu) return;
        if (trigger) {
            var open = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(! open));
            menu.hidden = open;
        } else if (! menu.contains(e.target)) {
            var t = document.querySelector('[data-lang-trigger]');
            if (t) t.setAttribute('aria-expanded', 'false');
            menu.hidden = true;
        }
    });

    // 2) Menu movil (hamburguesa)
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

    // 3) Sombra del header al hacer scroll
    if (header) {
        var onHeaderScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
        onHeaderScroll();
        window.addEventListener('scroll', onHeaderScroll, { passive: true });
    }

    // 4) Scroll-spy del indice lateral de las legales
    var toc = document.querySelectorAll('.l-toc a');
    var sections = document.querySelectorAll('.l-section');
    if (toc.length && sections.length) {
        var onScroll = function () {
            var fromTop = window.scrollY + 130;
            var current = sections[0];
            sections.forEach(function (s) { if (s.offsetTop <= fromTop) current = s; });
            toc.forEach(function (a) {
                a.classList.toggle('is-active', a.getAttribute('href') === '#' + current.id);
            });
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }
})();
</script>

@include('public.partials.tracking-script')
@include('public.partials.custom-body')

</body>
</html>
