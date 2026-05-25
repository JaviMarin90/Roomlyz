@php
    use App\Support\LocalizedUrl;
    $localeMeta = config('roomlyz.locales');
    $iso = $localeMeta[$currentLocale]['iso'] ?? 'es-ES';
    $hreflangs = LocalizedUrl::hreflangs($currentRoute);
    $canonical = LocalizedUrl::url($currentRoute, $currentLocale);
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? __('marketing.default_title') }}</title>
    <meta name="description" content="{{ $description ?? __('marketing.default_description') }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">

    <link rel="canonical" href="{{ $canonical }}">

    @foreach($hreflangs as $loc => $url)
        <link rel="alternate" hreflang="{{ $localeMeta[$loc]['iso'] ?? $loc }}" href="{{ $url }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ LocalizedUrl::url($currentRoute, config('roomlyz.default_locale')) }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $iso }}">
    <meta property="og:site_name" content="Roomlyz">
    <meta property="og:title" content="{{ $title ?? __('marketing.default_title') }}">
    <meta property="og:description" content="{{ $description ?? __('marketing.default_description') }}">
    <meta property="og:image" content="{{ asset('img/logo.png') }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Favicons --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('img/icono.png') }}" type="image/png" sizes="128x128">
    <link rel="apple-touch-icon" href="{{ asset('img/icono.png') }}">
    <meta name="theme-color" content="#1f3a5f">

    {{-- Fonts: Montserrat --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;600;700;900&display=swap" rel="stylesheet">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}">
    @stack('styles')

    {{-- Schema.org base (Organization) --}}
    <script type="application/ld+json" @nonce>
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => rtrim(config('app.url'), '/').'/#organization',
                'name' => 'Roomlyz',
                'url' => config('app.url'),
                'logo' => asset('img/logo.png'),
                'sameAs' => [],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'url' => \App\Support\LocalizedUrl::url('contact', $currentLocale),
                    'contactType' => 'customer support',
                    'availableLanguage' => ['Spanish', 'Italian', 'French', 'German', 'English'],
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => rtrim(config('app.url'), '/').'/#website',
                'url' => config('app.url'),
                'name' => 'Roomlyz',
                'publisher' => ['@id' => rtrim(config('app.url'), '/').'/#organization'],
                'inLanguage' => array_keys($localeMeta),
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @stack('schema')
</head>
<body>

    <header class="nav">
        <div class="nav__inner">
            <a href="{{ LocalizedUrl::to('home', $currentLocale) }}" class="nav__brand" aria-label="Roomlyz">
                <img src="{{ asset('img/logo.png') }}" alt="Roomlyz" width="195" height="52">
            </a>
            <nav class="nav__links" aria-label="Principal">
                <a href="{{ LocalizedUrl::to('for_hotels', $currentLocale) }}"
                   class="{{ $currentRoute === 'for_hotels' ? 'is-active' : '' }}">
                    {{ __('marketing.nav_hotels') }}
                </a>
                <a href="{{ LocalizedUrl::to('for_bnb', $currentLocale) }}"
                   class="{{ $currentRoute === 'for_bnb' ? 'is-active' : '' }}">
                    {{ __('marketing.nav_bnb') }}
                </a>
                <a href="{{ LocalizedUrl::to('pricing', $currentLocale) }}"
                   class="{{ $currentRoute === 'pricing' ? 'is-active' : '' }}">
                    {{ __('marketing.nav_pricing') }}
                </a>
                <a href="{{ LocalizedUrl::to('advantages', $currentLocale) }}"
                   class="{{ $currentRoute === 'advantages' ? 'is-active' : '' }}">
                    {{ __('marketing.nav_advantages') }}
                </a>
            </nav>
            <div class="nav__actions">
                @include('marketing.partials.lang-switch')
                <a href="{{ LocalizedUrl::to('contact', $currentLocale) }}"
                   class="btn btn--primary nav__cta">
                    {{ __('marketing.nav_contact') }}
                </a>
            </div>
        </div>
    </header>

    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @include('marketing.partials.footer')

    @include('marketing.partials.cookie-banner')

    <script @nonce>
        // Lang switch toggle
        document.addEventListener('click', (e) => {
            const trigger = document.querySelector('[data-lang-trigger]');
            const menu = document.querySelector('[data-lang-menu]');
            if (!trigger || !menu) return;
            if (trigger.contains(e.target)) {
                const open = trigger.getAttribute('aria-expanded') === 'true';
                trigger.setAttribute('aria-expanded', !open);
                menu.hidden = open;
            } else if (!menu.contains(e.target)) {
                trigger.setAttribute('aria-expanded', 'false');
                menu.hidden = true;
            }
        });
    </script>
    @stack('scripts')

    @include('public.partials.tracking-script')
</body>
</html>
