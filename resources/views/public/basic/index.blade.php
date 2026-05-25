@include('public.layouts.head')

@php
    use App\Support\TenantUrl;

    $locale = $currentLocale ?? 'es';
    $T = [
        'es' => ['book' => 'Reservar', 'about' => 'Sobre el alojamiento', 'contact' => 'Contacto', 'rights' => 'Todos los derechos reservados', 'powered' => 'Web por Roomlyz', 'see_more' => 'Más información', 'check_availability' => 'Comprueba disponibilidad'],
        'en' => ['book' => 'Book now', 'about' => 'About this place', 'contact' => 'Contact', 'rights' => 'All rights reserved', 'powered' => 'Site by Roomlyz', 'see_more' => 'Learn more', 'check_availability' => 'Check availability'],
        'it' => ['book' => 'Prenota', 'about' => 'La struttura', 'contact' => 'Contatti', 'rights' => 'Tutti i diritti riservati', 'powered' => 'Sito da Roomlyz', 'see_more' => 'Maggiori informazioni', 'check_availability' => 'Verifica disponibilità'],
        'fr' => ['book' => 'Réserver', 'about' => "L'hébergement", 'contact' => 'Contact', 'rights' => 'Tous droits réservés', 'powered' => 'Site par Roomlyz', 'see_more' => "Plus d'informations", 'check_availability' => 'Disponibilité'],
        'de' => ['book' => 'Buchen', 'about' => 'Über die Unterkunft', 'contact' => 'Kontakt', 'rights' => 'Alle Rechte vorbehalten', 'powered' => 'Website von Roomlyz', 'see_more' => 'Mehr erfahren', 'check_availability' => 'Verfügbarkeit'],
        'nl' => ['book' => 'Boeken', 'about' => 'Over de accommodatie', 'contact' => 'Contact', 'rights' => 'Alle rechten voorbehouden', 'powered' => 'Website door Roomlyz', 'see_more' => 'Meer informatie', 'check_availability' => 'Beschikbaarheid'],
        'pt' => ['book' => 'Reservar', 'about' => 'Sobre o alojamento', 'contact' => 'Contacto', 'rights' => 'Todos os direitos reservados', 'powered' => 'Site por Roomlyz', 'see_more' => 'Mais informações', 'check_availability' => 'Verificar disponibilidade'],
    ];
    $L = $T[$locale] ?? $T['es'];

    $gallery = is_array($content->galeria_fotos) ? array_values($content->galeria_fotos) : [];
    $heroImg = $gallery[0] ?? null;
    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
@endphp

<body class="plan-basic">

<header class="b-topbar">
    <div class="b-topbar__inner">
        <a href="{{ TenantUrl::premium($hotel, $currentLocale) }}" class="b-topbar__brand">{{ $hotel->nombre }}</a>
        <div class="b-topbar__right">
            @include('public.components.lang-switch', ['variant' => 'light'])
        </div>
    </div>
</header>

<main>

    {{-- HERO --}}
    <section class="b-hero">
        @if($heroImg)
            <img class="b-hero__img" src="{{ $heroImg }}" alt="{{ $hotel->nombre }}" loading="eager" fetchpriority="high">
        @endif
        <div class="b-hero__veil"></div>
        <div class="b-hero__content">
            <div class="b-container">
                @if($content->ciudad)
                    <span class="b-hero__eyebrow">{{ $content->ciudad }}, {{ $hotel->pais }}</span>
                @endif
                <h1 class="b-hero__title">{{ $content->hero_titulo ?: $hotel->nombre }}</h1>
                @if($content->hero_subtitulo)
                    <p class="b-hero__sub">{{ $content->hero_subtitulo }}</p>
                @endif
                @if(! empty($reserve['url']))
                    <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                       data-track="booking_click" class="b-btn b-btn--primary">
                        {{ $reserve['text'] ?: $L['book'] }} →
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- DESCRIPCIÓN --}}
    @if($content->descripcion)
        <section class="b-about" id="about">
            <div class="b-container b-container--narrow">
                <h2 class="b-section-title">{{ $L['about'] }}</h2>
                <div class="b-prose">
                    @foreach(preg_split('/\n\n+/', trim($content->descripcion)) as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
                @if(! empty($reserve['url']))
                    <div class="b-cta-row">
                        <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                           data-track="booking_click" class="b-btn b-btn--primary">
                            {{ $reserve['text'] ?: $L['book'] }} →
                        </a>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- GALERÍA (max 5 fotos en basic) --}}
    @if(count($gallery) > 1)
        <section class="b-gallery">
            <div class="b-container">
                <div class="b-gallery__grid">
                    @foreach(array_slice($gallery, 0, 5) as $img)
                        <figure class="b-gallery__cell">
                            <img src="{{ $img }}" alt="" loading="lazy">
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CONTACTO + CTA --}}
    <section class="b-contact" id="contact">
        <div class="b-container b-container--narrow">
            <h2 class="b-section-title b-section-title--light">{{ $L['check_availability'] }}</h2>
            <div class="b-contact__meta">
                @if($content->direccion || $content->ciudad)
                    <p>{{ trim(($content->direccion ?? '').' '.($content->ciudad ?? '')) }}, {{ $hotel->pais }}</p>
                @endif
                @if($hotel->telefono)
                    <p><a href="tel:{{ $hotel->telefono }}" data-track="phone_click">{{ $hotel->telefono }}</a></p>
                @endif
                @if($hotel->email_contacto)
                    <p><a href="mailto:{{ $hotel->email_contacto }}" data-track="email_click">{{ $hotel->email_contacto }}</a></p>
                @endif
            </div>
            @if(! empty($reserve['url']))
                <a href="{{ $reserve['url'] }}" target="_blank" rel="nofollow noopener"
                   data-track="booking_click" class="b-btn b-btn--primary b-btn--lg">
                    {{ $reserve['text'] ?: $L['book'] }} →
                </a>
            @endif
        </div>
    </section>

</main>

<footer class="b-footer">
    <div class="b-container b-footer__row">
        <span>© {{ date('Y') }} {{ $hotel->nombre }} · {{ $L['rights'] }}</span>
        <span>{{ $L['powered'] }}</span>
    </div>
</footer>

@if(! empty($reserve['url']))
    <a class="b-reserve-fab"
       href="{{ $reserve['url'] }}"
       target="_blank" rel="nofollow noopener"
       data-track="booking_click">
        {{ $reserve['text'] ?: $L['book'] }}
    </a>
@endif

<script @nonce>
document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-lang-trigger]');
    var menu = document.querySelector('[data-lang-menu]');
    if (!menu) return;
    if (trigger) {
        var open = trigger.getAttribute('aria-expanded') === 'true';
        trigger.setAttribute('aria-expanded', !open);
        menu.hidden = open;
    } else if (!menu.contains(e.target)) {
        var t = document.querySelector('[data-lang-trigger]');
        if (t) t.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
    }
});
</script>

@include('public.partials.tracking-script')
</body>
</html>
