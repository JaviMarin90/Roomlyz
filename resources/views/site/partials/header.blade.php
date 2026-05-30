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
            <img src="{{ $logo }}" alt="Roomlyz" height="55">
        </a>

        <nav class="hdr__nav" id="site-nav" aria-label="Principal">
            @foreach($navLinks as $href => $label)
                <a href="{{ $href }}" class="hdr__link">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="hdr__actions">
            <div class="langsel" data-langsel>
                <button type="button" class="langsel__btn" data-langsel-trigger aria-expanded="false" aria-haspopup="listbox" aria-label="Idioma">
                    <img class="langsel__flag" src="/img/flags/{{ $locale }}.svg" width="22" height="15" alt="">
                    <span>{{ strtoupper($locale) }}</span>
                    <svg class="langsel__chev" width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <ul class="langsel__menu" data-langsel-menu role="listbox" hidden>
                    @foreach($localesMeta as $code => $meta)
                        <li role="option" aria-selected="{{ $code === $locale ? 'true' : 'false' }}">
                            <a href="{{ \App\Support\LocalizedUrl::to('home', $code) }}" class="langsel__item {{ $code === $locale ? 'is-active' : '' }}" hreflang="{{ $code }}">
                                <img class="langsel__flag" src="/img/flags/{{ $code }}.svg" width="22" height="15" alt="">
                                <span>{{ $meta['native'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <a href="#probar" class="btn-gold hdr__cta">{{ $t('nav.cta') }}</a>

            <button type="button" class="hdr__burger" id="nav-toggle" aria-label="Menú" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
