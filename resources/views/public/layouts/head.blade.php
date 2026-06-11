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
    <meta name="robots" content="{{ (($plan ?? 'premium') === 'basic' || request()->attributes->get('preview_premium')) ? 'noindex, nofollow' : 'index, follow, max-snippet:-1, max-image-preview:large' }}">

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

    {{-- Favicons: el propio del hotel si lo tiene; si no, el de Roomlyz --}}
    @php $faviconUrl = $hotel->faviconUrl(); @endphp
    @if($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}" sizes="any">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @else
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="/img/icono.png">
    @endif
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

    {{-- Schema.org: ficha de alojamiento (por idioma) + breadcrumb en subpáginas --}}
    @php
        $ldType = match ($hotel->property_type ?? 'hotel') {
            'villa' => 'House', 'apartment' => 'Apartment', 'rural' => 'Campground', default => 'Hotel',
        };
        // Imágenes (galería; si no hay, la del hero)
        $ldImages = [];
        foreach ((array) ($content->galeria_fotos ?? []) as $g) {
            $u = $content->imageUrl(is_array($g) ? ($g['path'] ?? null) : $g);
            if ($u) { $ldImages[] = $u; }
            if (count($ldImages) >= 12) { break; }
        }
        if (empty($ldImages)) { $ldImages = [$heroImageUrl]; }
        // Redes sociales
        $ldSameAs = array_values(array_filter([$hotel->social_facebook, $hotel->social_instagram, $hotel->social_x, $hotel->social_tiktok]));
        // Reseñas → review[] + aggregateRating
        $ldReviews = []; $ldRatingSum = 0; $ldRatingN = 0;
        foreach ((array) ($content->reviews ?? []) as $rv) {
            if (! is_array($rv)) { continue; }
            $rN = trim($rv['name'] ?? ''); $rT = trim($rv['text'] ?? ''); $rR = (int) ($rv['rating'] ?? 0);
            if ($rN === '' && $rT === '') { continue; }
            if ($rR >= 1) { $ldRatingSum += $rR; $ldRatingN++; }
            $ldReviews[] = array_filter([
                '@type' => 'Review',
                'author' => $rN !== '' ? ['@type' => 'Person', 'name' => $rN] : null,
                'reviewRating' => $rR >= 1 ? ['@type' => 'Rating', 'ratingValue' => $rR, 'bestRating' => 5, 'worstRating' => 1] : null,
                'reviewBody' => $rT !== '' ? $rT : null,
                'datePublished' => ! empty($rv['date']) ? $rv['date'] : null,
            ]);
            if (count($ldReviews) >= 12) { break; }
        }
        $ldAggregate = $ldRatingN > 0 ? ['@type' => 'AggregateRating', 'ratingValue' => round($ldRatingSum / $ldRatingN, 1), 'reviewCount' => $ldRatingN, 'bestRating' => 5, 'worstRating' => 1] : null;
        // Servicios / amenities
        $ldAmenities = [];
        foreach ($content->featureCards() as $f) {
            $t = trim($f['text'] ?? '');
            if ($t !== '') { $ldAmenities[] = ['@type' => 'LocationFeatureSpecification', 'name' => $t, 'value' => true]; }
        }
        $ldRoomsCount = $hotel->relationLoaded('rooms') ? $hotel->rooms->count() : $hotel->rooms()->where('publicado', true)->count();
        $ldMapQuery = trim($hotel->nombre.' '.($content->ciudad ?? '').' '.($hotel->pais ?? ''));
        $ldDesc = $content->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $content->descripcion)), 300);

        $ldSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => $ldType,
            'name' => $hotel->nombre,
            'description' => $ldDesc,
            'image' => $ldImages,
            'url' => $currentUrl,
            'telephone' => $hotel->telefono,
            'email' => $hotel->email_contacto,
            'priceRange' => '€€',
            'inLanguage' => $iso,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $content->direccion,
                'addressLocality' => $content->ciudad,
                'postalCode' => $content->codigo_postal,
                'addressCountry' => $hotel->pais,
            ]),
            'geo' => $content->latitud ? ['@type' => 'GeoCoordinates', 'latitude' => (float) $content->latitud, 'longitude' => (float) $content->longitud] : null,
            'hasMap' => $ldMapQuery !== '' ? 'https://maps.google.com/maps?q='.urlencode($ldMapQuery) : null,
            'sameAs' => $ldSameAs ?: null,
            'aggregateRating' => $ldAggregate,
            'review' => $ldReviews ?: null,
            'amenityFeature' => $ldAmenities ?: null,
            'numberOfRooms' => $ldRoomsCount > 0 ? $ldRoomsCount : null,
        ], fn ($v) => $v !== null && $v !== [] && $v !== '');
        $ldSchema = $ldSchema + ($content->schema_markup ?? []);

        // Breadcrumb solo en subpáginas (contacto, la casa…)
        $ldBreadcrumb = null;
        if (($pageUrl ?? null)) {
            $ldHomeName = ['es' => 'Inicio', 'en' => 'Home', 'it' => 'Home', 'fr' => 'Accueil', 'de' => 'Start', 'nl' => 'Start', 'pt' => 'Início'][$currentLocale] ?? 'Inicio';
            $ldBreadcrumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $ldHomeName, 'item' => $homeUrl],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $pageTitle ?: $hotel->nombre, 'item' => $currentUrl],
            ]];
        }

        // FAQPage solo en la home (donde se muestra la sección de preguntas frecuentes).
        $ldFaq = null;
        if (! ($pageUrl ?? null)) {
            $faqEntities = [];
            foreach ((array) ($content->faq ?? []) as $fq) {
                if (! is_array($fq)) { continue; }
                $fqQ = trim($fq['q'] ?? ''); $fqA = trim(strip_tags((string) ($fq['a'] ?? '')));
                if ($fqQ === '' || $fqA === '') { continue; }
                $faqEntities[] = ['@type' => 'Question', 'name' => $fqQ, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $fqA]];
            }
            if ($faqEntities) {
                $ldFaq = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqEntities];
            }
        }
    @endphp
    <script type="application/ld+json" @nonce>
    {!! json_encode($ldSchema, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
    @if($ldBreadcrumb)
    <script type="application/ld+json" @nonce>
    {!! json_encode($ldBreadcrumb, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
    @endif
    @if($ldFaq)
    <script type="application/ld+json" @nonce>
    {!! json_encode($ldFaq, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
    @endif

    {{-- Código personalizado del hotel (configurado por el admin en «Head/Body»). --}}
    @if(! empty($hotel->custom_head))
        {!! \App\Support\CustomCode::prepare($hotel->custom_head) !!}
    @endif
</head>
