@php
    $logo = $c('logo') ?: asset('img/logo.png');
    $panelUrl = 'https://panel.'.config('roomlyz.base_domain', 'roomlyz.com');
    $year = now()->year;
    $socialIcons = [
        'instagram' => 'M12 2.2c3.2 0 3.6 0 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s0 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58 0-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.42-.36-1.06-.41-2.23C2.21 15.6 2.2 15.2 2.2 12s0-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.41C8.4 2.21 8.8 2.2 12 2.2zm0 3.05A6.75 6.75 0 1 0 18.75 12 6.75 6.75 0 0 0 12 5.25zm0 11.14A4.39 4.39 0 1 1 16.39 12 4.39 4.39 0 0 1 12 16.39zm6.96-11.45a1.58 1.58 0 1 1-1.58-1.58 1.58 1.58 0 0 1 1.58 1.58z',
        'facebook'  => 'M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z',
        'x'         => 'M18.9 2H22l-7.2 8.2L23 22h-6.6l-5.2-6.8L5.3 22H2.2l7.7-8.8L1.6 2h6.8l4.7 6.2zm-1.15 18h1.7L7.3 3.7H5.5z',
        'tiktok'    => 'M16.6 5.8a4.3 4.3 0 0 1-1-2.8h-3v12.1a2.5 2.5 0 1 1-2.5-2.5c.26 0 .5.04.74.11V9.6a5.6 5.6 0 1 0 4.76 5.5V9.3a7.2 7.2 0 0 0 4 1.2V7.5a4.3 4.3 0 0 1-3-1.7z',
        'linkedin'  => 'M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.36V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.22.79 24 1.77 24h20.45c.98 0 1.78-.78 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z',
    ];
@endphp
<footer class="ft">
    <div class="ft__inner">
        <div class="ft__brand">
            <img src="{{ $logo }}" alt="Roomlyz" height="30" class="ft__logo">
            <p class="ft__tagline">{{ $t('footer.tagline') }}</p>
            <span class="ft__made"><img src="/img/flags/es.svg" width="20" height="13" alt="" class="ft__made-flag">{{ $t('footer.made_in') }}</span>
            @if(count($social))
                <div class="ft__social">
                    @foreach($social as $net => $url)
                        @if(isset($socialIcons[$net]))
                            <a href="{{ $url }}" target="_blank" rel="noopener nofollow" aria-label="{{ ucfirst($net) }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="{{ $socialIcons[$net] }}"/></svg>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <nav class="ft__col" aria-label="{{ $t('footer.col_product') }}">
            <h3>{{ $t('footer.col_product') }}</h3>
            <a href="#planes">{{ $t('nav.pricing') }}</a>
            <a href="#caracteristicas">{{ $t('nav.features') }}</a>
            <a href="#ejemplos">{{ $t('nav.examples') }}</a>
        </nav>

        <nav class="ft__col" aria-label="{{ $t('footer.col_resources') }}">
            <h3>{{ $t('footer.col_resources') }}</h3>
            <a href="#como-funciona">{{ $t('nav.how') }}</a>
            <a href="#opiniones">{{ $t('nav.reviews') }}</a>
            <a href="#faq">{{ $t('nav.faq') }}</a>
        </nav>

        <nav class="ft__col" aria-label="{{ $t('footer.col_legal') }}">
            <h3>{{ $t('footer.col_legal') }}</h3>
            <a href="{{ \App\Support\LocalizedUrl::to('legal', $locale) }}">{{ $t('legal.notice.title') }}</a>
            <a href="{{ \App\Support\LocalizedUrl::to('privacy', $locale) }}">{{ $t('legal.privacy.title') }}</a>
            <a href="{{ \App\Support\LocalizedUrl::to('cookies', $locale) }}">{{ $t('legal.cookies.title') }}</a>
            <a href="{{ \App\Support\LocalizedUrl::to('terms', $locale) }}">{{ $t('legal.terms.title') }}</a>
        </nav>

        <nav class="ft__col" aria-label="{{ $t('footer.col_access') }}">
            <h3>{{ $t('footer.col_access') }}</h3>
            <a href="{{ $panelUrl }}">{{ $t('footer.access_panel') }}</a>
            <a href="{{ \App\Support\LocalizedUrl::to('contact', $locale) }}">{{ $t('footer.need_help') }}</a>
            <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
        </nav>
    </div>

    <div class="ft__bottom">
        <span>{{ str_replace(':year', $year, $t('footer.copyright')) }}</span>
    </div>
</footer>
