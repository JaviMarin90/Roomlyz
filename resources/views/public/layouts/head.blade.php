@php
    $heroImageUrl = $content->imageUrl($content->heroImage())
        ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format';
    $colorPrimary = $content->color_primario ?: '#0e3a5f';
    $colorAccent = $content->color_acento ?: '#c9a84c';
    $localeMeta = config('roomlyz.locales');
    $iso = $localeMeta[$currentLocale]['iso'] ?? 'it-IT';
    $pageUrl = $hotel->dominio_demo
        ? 'https://'.$plan.'.'.$hotel->dominio_demo.request()->getRequestUri()
        : config('app.url').request()->getRequestUri();
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $content->meta_title ?: $content->hero_titulo.' · '.$hotel->nombre }}</title>
    <meta name="description" content="{{ $content->meta_description ?: $content->hero_subtitulo }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">

    <link rel="canonical" href="{{ $pageUrl }}">

    {{-- Hreflang --}}
    @foreach($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $localeMeta[$loc]['iso'] ?? $loc }}"
              href="https://{{ $plan }}.{{ $hotel->dominio_demo }}/?lang={{ $loc }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="https://{{ $plan }}.{{ $hotel->dominio_demo }}/">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $iso }}">
    <meta property="og:site_name" content="{{ $hotel->nombre }}">
    <meta property="og:title" content="{{ $content->meta_title ?: $content->hero_titulo }}">
    <meta property="og:description" content="{{ $content->meta_description ?: $content->hero_subtitulo }}">
    <meta property="og:image" content="{{ $heroImageUrl }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Favicons (compartidos con roomlyz.com) --}}
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="/img/icono.png">
    <meta name="theme-color" content="{{ $colorPrimary }}">

    {{-- Montserrat --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;600;700;900&display=swap" rel="stylesheet">

    {{-- CSS --}}
    <link rel="stylesheet" href="/css/base.css">
    <link rel="stylesheet" href="/css/{{ $plan }}.css">

    {{-- Tokens del hotel inyectados como variables CSS --}}
    <style @nonce>
        body { --color-primary: {{ $colorPrimary }}; --color-accent: {{ $colorAccent }}; }
    </style>

    {{-- Schema.org Hotel COMPLETO --}}
    <script type="application/ld+json" @nonce>
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Hotel',
        'name' => $hotel->nombre,
        'description' => $content->descripcion,
        'image' => $heroImageUrl,
        'url' => 'https://'.$plan.'.'.$hotel->dominio_demo.'/',
        'priceRange' => '€€',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $content->direccion,
            'addressLocality' => $content->ciudad,
            'postalCode' => $content->codigo_postal,
            'addressCountry' => $hotel->pais,
        ],
        'geo' => $content->latitud ? [
            '@type' => 'GeoCoordinates',
            'latitude' => (float) $content->latitud,
            'longitude' => (float) $content->longitud,
        ] : null,
        'telephone' => $hotel->telefono,
        'email' => $hotel->email_contacto,
    ] + ($content->schema_markup ?? []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
</head>
