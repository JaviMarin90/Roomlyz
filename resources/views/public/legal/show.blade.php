@php
    use App\Support\TenantUrl;

    $logoUrl = method_exists($hotel, 'logoUrl') ? $hotel->logoUrl() : null;
    $colorPrimary = '#0e3a5f';
    $colorAccent  = '#c9a84c';

    // Si tenemos HotelContent del idioma, leemos sus colores para alinear el branding.
    $content = $hotel->content('premium', $currentLocale)
        ?? $hotel->content('premium', $hotel->idioma_default ?? 'es')
        ?? $hotel->content('basic', $currentLocale)
        ?? $hotel->content('basic', $hotel->idioma_default ?? 'es');
    if ($content) {
        $colorPrimary = $content->color_primario ?: $colorPrimary;
        $colorAccent  = $content->color_acento  ?: $colorAccent;
    }

    $isoMeta = config('roomlyz.locales');
    $iso = $isoMeta[$currentLocale]['iso'] ?? 'es-ES';
    $homeUrl = $plan === 'basic'
        ? TenantUrl::basic($hotel, $currentLocale)
        : TenantUrl::premium($hotel, $currentLocale);
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $h1 }} · {{ $hotel->nombre }}</title>
    <meta name="description" content="{{ $h1 }} · {{ $hotel->nombre }}">
    {{-- Las paginas legales se indexan: son contenido publico, real, util para SEO general. --}}
    <meta name="robots" content="index, follow">

    {{-- Canonical + hreflang multi-idioma para las legales --}}
    <link rel="canonical" href="{{ TenantUrl::legal($hotel, $currentLocale, $doc) }}">
    @foreach($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $loc }}" href="{{ TenantUrl::legal($hotel, $loc, $doc) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ TenantUrl::legal($hotel, $defaultLocale, $doc) }}">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <meta name="theme-color" content="{{ $colorPrimary }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style @nonce>
        :root { --c-primary: {{ $colorPrimary }}; --c-accent: {{ $colorAccent }}; --line: #e5e7eb; --ink: #0f172a; --mute: #64748b; --bg: #fafbfc; }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body { font-family: 'Montserrat', system-ui, -apple-system, sans-serif; color: var(--ink); background: #fff; line-height: 1.65; -webkit-font-smoothing: antialiased; }

        /* === Header del documento legal === */
        .l-top { background: #fff; border-bottom: 1px solid var(--line); padding: 1rem 1.2rem; position: sticky; top: 0; z-index: 5; backdrop-filter: blur(6px); background: rgba(255,255,255,.95); }
        .l-top__row { max-width: 920px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .l-top__brand { display: inline-flex; align-items: center; gap: .7rem; text-decoration: none; color: var(--c-primary); font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 700; letter-spacing: -.01em; }
        .l-top__brand img { height: 32px; width: auto; display: block; }
        .l-top__actions { display: inline-flex; align-items: center; gap: .8rem; flex-wrap: wrap; }

        /* Selector de idioma (banderas) */
        .l-lang { display: inline-flex; gap: .25rem; flex-wrap: wrap; }
        .l-lang a { display: inline-flex; align-items: center; padding: .3rem; border-radius: 4px; opacity: .55; transition: opacity .15s ease, background .15s ease; }
        .l-lang a:hover { opacity: 1; background: rgba(14,58,95,.06); }
        .l-lang a.is-active { opacity: 1; background: rgba(201,168,76,.18); }
        .l-lang a img { width: 22px; height: 14px; border-radius: 2px; box-shadow: 0 1px 2px rgba(0,0,0,.12); display: block; }

        .l-back { display: inline-flex; align-items: center; gap: .35rem; padding: .45rem .9rem; border: 1px solid var(--line); border-radius: 99px; color: var(--c-primary); text-decoration: none; font-size: .82rem; font-weight: 600; transition: all .15s ease; }
        .l-back:hover { background: var(--c-primary); color: #fff; border-color: var(--c-primary); }

        /* === Layout del cuerpo === */
        .l-wrap { max-width: 920px; margin: 0 auto; padding: 2.5rem 1.4rem 3rem; display: grid; grid-template-columns: 220px 1fr; gap: 2.2rem; }
        @@media (max-width: 760px) { .l-wrap { grid-template-columns: 1fr; padding: 1.6rem 1rem 2.5rem; gap: 1.2rem; } }

        /* === Índice lateral === */
        .l-toc { position: sticky; top: 5rem; align-self: start; padding: 1rem 1.1rem; background: var(--bg); border: 1px solid var(--line); border-radius: 10px; }
        .l-toc__title { font-size: .72rem; font-weight: 800; letter-spacing: .12em; color: var(--mute); text-transform: uppercase; margin: 0 0 .55rem; }
        .l-toc ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: .15rem; }
        .l-toc a { display: block; padding: .35rem .55rem; font-size: .82rem; font-weight: 500; color: var(--mute); text-decoration: none; border-radius: 6px; transition: all .15s ease; }
        .l-toc a:hover { color: var(--c-primary); background: rgba(14,58,95,.06); }
        .l-toc a.is-active { color: var(--c-primary); font-weight: 700; background: rgba(201,168,76,.14); }
        @@media (max-width: 760px) { .l-toc { position: static; padding: .8rem 1rem; } }

        /* === Contenido del documento === */
        .l-doc h1 { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3.5vw, 2.4rem); color: var(--c-primary); margin: 0 0 .3rem; letter-spacing: -.02em; line-height: 1.15; }
        .l-doc__intro { color: var(--mute); font-size: 1rem; margin: 0 0 2rem; max-width: 60ch; }
        .l-doc__date { display: inline-block; padding: .3rem .8rem; background: rgba(201,168,76,.14); color: #6b4a05; border-radius: 99px; font-size: .76rem; font-weight: 600; margin-bottom: 1.4rem; }
        .l-doc h2 { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--c-primary); margin: 2.2rem 0 .8rem; line-height: 1.25; }
        .l-doc h2:first-child { margin-top: 0; }
        .l-doc p { margin: 0 0 1rem; font-size: .98rem; color: var(--ink); }
        .l-doc ul, .l-doc ol { margin: 0 0 1.2rem; padding-left: 1.4rem; }
        .l-doc li { margin-bottom: .45rem; font-size: .98rem; }
        .l-doc strong { font-weight: 700; color: var(--c-primary); }
        .l-doc a { color: var(--c-primary); text-decoration: underline; text-underline-offset: 2px; }
        .l-doc a:hover { color: var(--c-accent); }

        .l-section { padding-top: .5rem; margin-bottom: .5rem; scroll-margin-top: 5rem; }

        /* === Footer === */
        .l-foot { background: var(--c-primary); color: rgba(255,255,255,.78); padding: 2rem 1.2rem; margin-top: 3rem; }
        .l-foot__row { max-width: 920px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; font-size: .85rem; }
        .l-foot a { color: rgba(255,255,255,.85); text-decoration: none; }
        .l-foot a:hover { color: #fff; text-decoration: underline; }
        .l-foot__legal { display: flex; gap: 1rem; flex-wrap: wrap; }
        .l-foot__legal a.is-active { color: var(--c-accent); font-weight: 700; }
        @@media (max-width: 600px) { .l-foot__row { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>

{{-- ====== HEADER ====== --}}
<header class="l-top">
    <div class="l-top__row">
        <a href="{{ $homeUrl }}" class="l-top__brand">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $hotel->nombre }}">
            @else
                {{ $hotel->nombre }}
            @endif
        </a>
        <div class="l-top__actions">
            @if(count($availableLocales) > 1)
                <div class="l-lang" role="navigation" aria-label="Languages">
                    @foreach($availableLocales as $loc)
                        <a href="{{ TenantUrl::legal($hotel, $loc, $doc) }}"
                           class="{{ $loc === $currentLocale ? 'is-active' : '' }}"
                           hreflang="{{ $loc }}"
                           title="{{ strtoupper($loc) }}">
                            <img src="/img/flags/{{ $loc }}.svg" alt="{{ strtoupper($loc) }}">
                        </a>
                    @endforeach
                </div>
            @endif
            <a href="{{ $homeUrl }}" class="l-back">← {{ $backLabel }}</a>
        </div>
    </div>
</header>

{{-- ====== CUERPO ====== --}}
<main class="l-wrap">

    {{-- Índice lateral con links a cada sección --}}
    <aside class="l-toc">
        <div class="l-toc__title">{{ $h1 }}</div>
        <ul>
            @foreach($sections as $i => $s)
                <li><a href="#s{{ $i + 1 }}">{{ $s['h'] }}</a></li>
            @endforeach
        </ul>
    </aside>

    <article class="l-doc">
        <h1>{{ $h1 }}</h1>
        @if($intro)
            <p class="l-doc__intro">{!! $intro !!}</p>
        @endif
        <span class="l-doc__date">{{ $lastUpdated }}</span>

        @foreach($sections as $i => $s)
            <section class="l-section" id="s{{ $i + 1 }}">
                <h2>{{ $s['h'] }}</h2>
                {!! $s['body'] !!}
            </section>
        @endforeach
    </article>
</main>

{{-- ====== FOOTER ====== --}}
<footer class="l-foot">
    <div class="l-foot__row">
        <span>© {{ date('Y') }} {{ $hotel->nombre }}</span>
        <nav class="l-foot__legal" aria-label="Legal">
            <a href="{{ TenantUrl::legal($hotel, $currentLocale, 'aviso-legal') }}" class="{{ $doc === 'aviso-legal' ? 'is-active' : '' }}">{{ $idxAviso }}</a>
            <a href="{{ TenantUrl::legal($hotel, $currentLocale, 'privacidad') }}" class="{{ $doc === 'privacidad' ? 'is-active' : '' }}">{{ $idxPrivacy }}</a>
            <a href="{{ TenantUrl::legal($hotel, $currentLocale, 'cookies') }}" class="{{ $doc === 'cookies' ? 'is-active' : '' }}">{{ $idxCookies }}</a>
        </nav>
    </div>
</footer>

{{-- Resalta la sección activa al hacer scroll --}}
<script @nonce>
(function () {
    var toc = document.querySelectorAll('.l-toc a');
    var sections = document.querySelectorAll('.l-section');
    if (! toc.length || ! sections.length) return;

    function onScroll() {
        var fromTop = window.scrollY + 110;
        var current = sections[0];
        sections.forEach(function (s) {
            if (s.offsetTop <= fromTop) current = s;
        });
        toc.forEach(function (a) {
            a.classList.toggle('is-active', a.getAttribute('href') === '#' + current.id);
        });
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();
</script>

</body>
</html>
