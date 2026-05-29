@php
    use App\Support\TenantUrl;

    $heroImageUrl = $content->imageUrl($content->heroImage())
        ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format';
    $colorPrimary = $content->color_primario ?: '#0e3a5f';
    $colorAccent = $content->color_acento ?: '#c9a84c';
    $localeMeta = config('roomlyz.locales');
    $iso = $localeMeta[$currentLocale]['iso'] ?? 'es-ES';
    $defaultLocale = $defaultLocale ?? ($hotel->idioma_default ?? 'es');

    // Overrides opcionales para páginas que no son la home (p. ej. contacto).
    $pageTitle = $pageTitle ?? null;
    $pageDescription = $pageDescription ?? null;
    $localeUrls = $localeUrls ?? [];

    $currentUrl = $pageUrl ?? TenantUrl::forPlanLocale($hotel, $plan, $currentLocale);
    $homeUrl = TenantUrl::premium($hotel, $defaultLocale);

    $metaTitle = $pageTitle ?: ($content->meta_title ?: $content->hero_titulo.' · '.$hotel->nombre);
    $metaDescription = $pageDescription ?: ($content->meta_description ?: $content->hero_subtitulo);
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">

    <link rel="canonical" href="{{ $currentUrl }}">

    {{-- Hreflangs por idioma habilitado (código de idioma simple: es, en, it…).
         El idioma por defecto va sin prefijo; el resto con su prefijo. x-default = home. --}}
    @foreach($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $loc }}"
              href="{{ $localeUrls[$loc] ?? \App\Support\TenantUrl::forPlanLocale($hotel, $plan, $loc) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $homeUrl }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $iso }}">
    <meta property="og:site_name" content="{{ $hotel->nombre }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $heroImageUrl }}">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Favicons --}}
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="/img/icono.png">
    <meta name="theme-color" content="{{ $colorPrimary }}">

    {{-- Tipografías: Montserrat (texto) + Playfair Display (títulos/logo) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS (con cache-busting por fecha de modificación del archivo) --}}
    <link rel="stylesheet" href="/css/base.css?v={{ @filemtime(public_path('css/base.css')) ?: 1 }}">
    <link rel="stylesheet" href="/css/{{ $plan }}.css?v={{ @filemtime(public_path('css/'.$plan.'.css')) ?: 1 }}">

    {{-- Tokens del hotel inyectados como variables CSS --}}
    <style @nonce>
        body { --color-primary: {{ $colorPrimary }}; --color-accent: {{ $colorAccent }}; }
    </style>

    {{-- Schema.org Hotel/LodgingBusiness --}}
    <script type="application/ld+json" @nonce>
    {!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => match($hotel->property_type ?? 'hotel') {
            'villa' => 'House',
            'apartment' => 'Apartment',
            'rural' => 'Campground',
            default => 'Hotel',
        },
        'name' => $hotel->nombre,
        'description' => $content->descripcion,
        'image' => $heroImageUrl,
        'url' => $currentUrl,
        'priceRange' => '€€',
        'inLanguage' => $iso,
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $content->direccion,
            'addressLocality' => $content->ciudad,
            'postalCode' => $content->codigo_postal,
            'addressCountry' => $hotel->pais,
        ]),
        'geo' => $content->latitud ? [
            '@type' => 'GeoCoordinates',
            'latitude' => (float) $content->latitud,
            'longitude' => (float) $content->longitud,
        ] : null,
        'telephone' => $hotel->telefono,
        'email' => $hotel->email_contacto,
    ]) + ($content->schema_markup ?? []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
</head>
