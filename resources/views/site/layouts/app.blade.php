@php
    $routeForUrls = $currentRoute === 'legal' ? 'legal' : ($currentRoute === 'home' ? 'home' : $currentRoute);
    $canonical = \App\Support\LocalizedUrl::url($routeForUrls, $locale);
    $hreflangs = \App\Support\LocalizedUrl::hreflangs($routeForUrls);
    $favicon = $c('favicon') ?: asset('favicon.ico');
    $appleIcon = $c('icon_180') ?: asset('img/icono.png');
    $ogImage = $c('meta.og_image');
    // Cache-busting: la version cambia cuando cambia el archivo (evita CSS/JS cacheado viejo).
    $cssVer = @filemtime(public_path('css/site.css')) ?: 1;
    $jsVer = @filemtime(public_path('js/site.js')) ?: 1;
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $t('meta.title') }}</title>
    <meta name="description" content="{{ $t('meta.description') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonical }}">
    @foreach($hreflangs as $hl => $url)
        <link rel="alternate" hreflang="{{ $hl }}" href="{{ $url }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $hreflangs[config('roomlyz.default_locale','es')] ?? $canonical }}">

    <link rel="icon" href="{{ $favicon }}" sizes="any">
    @if($c('favicon'))<link rel="icon" type="image/png" href="{{ $c('favicon') }}">@endif
    <link rel="apple-touch-icon" href="{{ $appleIcon }}">
    <meta name="theme-color" content="#0e3a5f">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Roomlyz">
    <meta property="og:title" content="{{ $t('meta.title') }}">
    <meta property="og:description" content="{{ $t('meta.description') }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if($ogImage)<meta property="og:image" content="{{ url($ogImage) }}">@endif
    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ $cssVer }}">

    {{-- Codigo personalizado antes de </head> --}}
    @if($c('head_code')){!! $c('head_code') !!}@endif
</head>
<body class="site" data-locale="{{ $locale }}">

    @include('site.partials.subheader')
    @include('site.partials.header')

    <main id="top">
        @yield('content')
    </main>

    @include('site.partials.footer')

    {{-- Codigo personalizado antes de </body> --}}
    @if($c('body_code')){!! $c('body_code') !!}@endif

    <script src="{{ asset('js/site.js') }}?v={{ $jsVer }}" defer></script>
</body>
</html>
