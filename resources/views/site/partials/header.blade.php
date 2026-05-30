@php
    $logo = $c('logo') ?: asset('img/logo.png');
    $homeUrl = \App\Support\LocalizedUrl::to('home', $locale);
    $navLinks = [
        '#como-funciona' => $t('nav.how'),
        '#planes'        => $t('nav.pricing'),
        '#caracteristicas' => $t('nav.features'),
        '#ejemplos'      => $t('nav.examples'),
        '#opiniones'     => $t('nav.reviews'),
        '#faq'           => $t('nav.faq'),
    ];
@endphp
<header class="hdr" id="site-header">
    <div class="hdr__inner">
        <a href="{{ $homeUrl }}" class="hdr__logo" aria-label="Roomlyz">
            <img src="{{ $logo }}" alt="Roomlyz" height="34">
        </a>

        <nav class="hdr__nav" id="site-nav" aria-label="Principal">
            @foreach($navLinks as $href => $label)
                <a href="{{ $href }}" class="hdr__link">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="hdr__actions">
            <div class="langsel">
                <label for="langsel" class="visually-hidden">Idioma</label>
                <select id="langsel" class="langsel__select" aria-label="Idioma">
                    @foreach($localesMeta as $code => $meta)
                        <option value="{{ \App\Support\LocalizedUrl::to('home', $code) }}" @selected($code === $locale)>{{ $meta['native'] }}</option>
                    @endforeach
                </select>
            </div>

            <a href="#probar" class="btn-gold hdr__cta">{{ $t('nav.cta') }}</a>

            <button type="button" class="hdr__burger" id="nav-toggle" aria-label="Menú" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
