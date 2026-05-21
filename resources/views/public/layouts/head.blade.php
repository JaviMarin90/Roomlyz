@php
    $base = config('roomlyz.base_domain');
    $heroImageUrl = $content->imageUrl($content->heroImage())
        ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format';
    $colorPrimary = $content->color_primario ?: '#1a3c5e';
    $colorAccent = $content->color_acento ?: '#c9a84c';
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $content->meta_title ?: $content->hero_titulo.' · '.$hotel->nombre }}</title>
    <meta name="description" content="{{ $content->meta_description ?: $content->hero_subtitulo }}">
    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://{{ $plan }}.{{ $hotel->slug }}.{{ $base }}{{ request()->getRequestUri() }}">

    {{-- Hreflang para idiomas alternativos --}}
    @foreach($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $loc }}" href="https://{{ $plan }}.{{ $hotel->slug }}.{{ $base }}/?lang={{ $loc }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="https://{{ $plan }}.{{ $hotel->slug }}.{{ $base }}/">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $currentLocale }}">
    <meta property="og:site_name" content="{{ $hotel->nombre }}">
    <meta property="og:title" content="{{ $content->meta_title ?: $content->hero_titulo }}">
    <meta property="og:description" content="{{ $content->meta_description ?: $content->hero_subtitulo }}">
    <meta property="og:image" content="{{ $heroImageUrl }}">
    <meta property="og:url" content="https://{{ $plan }}.{{ $hotel->slug }}.{{ $base }}/">

    <meta name="twitter:card" content="summary_large_image">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/'.$plan.'.css') }}">

    {{-- Variables CSS por hotel --}}
    <style @nonce>
        body { --color-primary: {{ $colorPrimary }}; --color-accent: {{ $colorAccent }}; }
    </style>

    {{-- Schema.org Hotel --}}
    @if($content->schema_markup || $plan === 'premium')
        <script type="application/ld+json" @nonce>
            {!! json_encode(array_merge([
                '@context' => 'https://schema.org',
                '@type' => 'Hotel',
                'name' => $hotel->nombre,
                'description' => $content->descripcion,
                'image' => $heroImageUrl,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $content->direccion,
                    'addressLocality' => $content->ciudad,
                    'postalCode' => $content->codigo_postal,
                    'addressCountry' => $hotel->pais,
                ],
                'geo' => $content->latitud ? [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $content->latitud,
                    'longitude' => $content->longitud,
                ] : null,
            ], $content->schema_markup ?? []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif
</head>
