@php
    use App\Support\Icons;
    use App\Support\TenantUrl;

    $locale = $currentLocale ?? 'es';

    // --- Cadenas de interfaz (mismas que la home; las usan los parciales header/footer) ---
    $T = [
        'es' => ['inicio' => 'Inicio', 'galeria' => 'Galería', 'servicios' => 'Servicios', 'contacto' => 'Contacto', 'availability' => 'Consultar disponibilidad', 'book' => 'Reservar', 'menu' => 'Menú', 'rights' => 'Todos los derechos reservados', 'powered' => 'Web creada con Roomlyz'],
        'en' => ['inicio' => 'Home', 'galeria' => 'Gallery', 'servicios' => 'Amenities', 'contacto' => 'Contact', 'availability' => 'Check availability', 'book' => 'Book now', 'menu' => 'Menu', 'rights' => 'All rights reserved', 'powered' => 'Website by Roomlyz'],
        'it' => ['inicio' => 'Home', 'galeria' => 'Galleria', 'servicios' => 'Servizi', 'contacto' => 'Contatti', 'availability' => 'Verifica disponibilità', 'book' => 'Prenota', 'menu' => 'Menu', 'rights' => 'Tutti i diritti riservati', 'powered' => 'Sito creato con Roomlyz'],
        'fr' => ['inicio' => 'Accueil', 'galeria' => 'Galerie', 'servicios' => 'Services', 'contacto' => 'Contact', 'availability' => 'Vérifier la disponibilité', 'book' => 'Réserver', 'menu' => 'Menu', 'rights' => 'Tous droits réservés', 'powered' => 'Site créé avec Roomlyz'],
        'de' => ['inicio' => 'Start', 'galeria' => 'Galerie', 'servicios' => 'Ausstattung', 'contacto' => 'Kontakt', 'availability' => 'Verfügbarkeit prüfen', 'book' => 'Buchen', 'menu' => 'Menü', 'rights' => 'Alle Rechte vorbehalten', 'powered' => 'Website mit Roomlyz'],
        'nl' => ['inicio' => 'Start', 'galeria' => 'Galerij', 'servicios' => 'Voorzieningen', 'contacto' => 'Contact', 'availability' => 'Beschikbaarheid bekijken', 'book' => 'Boeken', 'menu' => 'Menu', 'rights' => 'Alle rechten voorbehouden', 'powered' => 'Website door Roomlyz'],
        'pt' => ['inicio' => 'Início', 'galeria' => 'Galeria', 'servicios' => 'Serviços', 'contacto' => 'Contacto', 'availability' => 'Ver disponibilidade', 'book' => 'Reservar', 'menu' => 'Menu', 'rights' => 'Todos os direitos reservados', 'powered' => 'Site criado com Roomlyz'],
    ];
    $L = $T[$locale] ?? $T['es'];

    $HOUSE = [
        'la_casa'        => ['es' => 'La casa', 'en' => 'The house', 'it' => 'La casa', 'fr' => 'La maison', 'de' => 'Das Haus', 'nl' => 'Het huis', 'pt' => 'A casa'],
        'el_apartamento' => ['es' => 'El apartamento', 'en' => 'The apartment', 'it' => "L'appartamento", 'fr' => "L'appartement", 'de' => 'Die Wohnung', 'nl' => 'Het appartement', 'pt' => 'O apartamento'],
        'el_hotel'       => ['es' => 'El hotel', 'en' => 'The hotel', 'it' => "L'hotel", 'fr' => "L'hôtel", 'de' => 'Das Hotel', 'nl' => 'Het hotel', 'pt' => 'O hotel'],
        'la_casa_rural'  => ['es' => 'La casa rural', 'en' => 'The country house', 'it' => "L'agriturismo", 'fr' => 'Le gîte rural', 'de' => 'Das Landhaus', 'nl' => 'Het landhuis', 'pt' => 'A casa rural'],
        'el_alojamiento' => ['es' => 'El alojamiento', 'en' => 'The property', 'it' => 'La struttura', 'fr' => "L'hébergement", 'de' => 'Die Unterkunft', 'nl' => 'De accommodatie', 'pt' => 'O alojamento'],
    ];
    $houseKey = $hotel->navHouseLabelKey();
    $houseLabel = $HOUSE[$houseKey][$locale] ?? $HOUSE['la_casa'][$locale] ?? 'La casa';

    // Branding
    $logoUrl = $hotel->logoUrl();
    $logoIcon = $hotel->logo_icon ?: 'flower';

    // Botón de reserva (lo pasa el controlador)
    $reserve = $reserve ?? ['url' => null, 'text' => null, 'platform' => null];
    $reserveText = $reserve['text'] ?: $L['book'];

    // Reseñas (para el enlace "Reseñas" del nav)
    $reviewsTitleDefaults = ['es' => 'Reseñas', 'en' => 'Reviews', 'it' => 'Recensioni', 'fr' => 'Avis', 'de' => 'Bewertungen', 'nl' => 'Beoordelingen', 'pt' => 'Avaliações'];
    $reviewsTitle = $content->reviews_title ?: ($reviewsTitleDefaults[$locale] ?? $reviewsTitleDefaults['es']);
    $reviewsList = is_array($content->reviews)
        ? array_filter($content->reviews, fn ($x) => is_array($x) && (trim($x['name'] ?? '') !== '' || trim($x['text'] ?? '') !== ''))
        : [];
    $showReviews = ($hotel->reviews_source ?? 'none') !== 'none' && count($reviewsList) > 0;

    // Sub-cabecera (teléfono, email, redes)
    $subPhone = $hotel->telefono;
    $subEmail = $hotel->email_contacto;
    $socialNets = array_filter([
        'facebook' => $hotel->social_facebook,
        'instagram' => $hotel->social_instagram,
        'x' => $hotel->social_x,
        'tiktok' => $hotel->social_tiktok,
    ]);
    $socialName = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'tiktok' => 'TikTok'];
    $socialSvg = [
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.8 3.7-3.8 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.5V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>',
        'x' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 3h2.7l-5.9 6.7L21 21h-5.4l-4.2-5.5L6.4 21H3.7l6.3-7.2L3 3h5.5l3.8 5L17.5 3zm-1 16.4h1.5L7.5 4.5H5.9l10.6 14.9z"/></svg>',
        'tiktok' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 3c.3 2.1 1.5 3.4 3.5 3.5v2.6c-1.2.1-2.3-.3-3.5-1v5.7a5.4 5.4 0 1 1-5.4-5.4c.3 0 .6 0 .9.1v2.7c-.3-.1-.6-.1-.9-.1a2.7 2.7 0 1 0 2.7 2.7V3h2.7z"/></svg>',
    ];
    $hasSubbar = $subPhone || $subEmail || count($socialNets);

    // Etiquetas legales del footer
    $legalLabels = ['es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies'], 'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies']];
    $lglb = $legalLabels[$locale] ?? $legalLabels['en'];

    // --- Contenido de la página de contacto ---
    $contactDefaults = ['es' => 'Contacto y reservas', 'en' => 'Contact & booking', 'it' => 'Contatti e prenotazioni', 'fr' => 'Contact et réservations', 'de' => 'Kontakt und Buchung', 'nl' => 'Contact en reserveren', 'pt' => 'Contacto e reservas'];
    $contactTitle = $content->contact_title ?: ($contactDefaults[$locale] ?? $contactDefaults['es']);

    $contactAddress = trim(implode(', ', array_filter([
        trim((string) ($content->direccion ?? '')),
        trim(($content->codigo_postal ?? '').' '.($content->ciudad ?? '')),
        $hotel->pais,
    ])), ', ');

    // Mapa de Google sin API key (embed por lat/long o por dirección)
    $mapQuery = ($content->latitud && $content->longitud)
        ? $content->latitud.','.$content->longitud
        : ($contactAddress !== '' ? $contactAddress : null);
    $mapUrl = $mapQuery
        ? 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=15&hl='.$locale.'&output=embed'
        : null;
    // Prioriza el embed que el hotel pega de Google Maps; si no, intenta el keyless por dirección.
    $mapSrc = $hotel->mapEmbedSrc() ?: $mapUrl;

    // Foto de cabecera del hero: la 2ª de la galería (o la 1ª si solo hay una)
    $gallery = is_array($content->galeria_fotos) ? array_values($content->galeria_fotos) : [];
    $heroPick = $gallery[1] ?? $gallery[0] ?? null;
    $contactHero = $heroPick ? $content->imageUrl(is_array($heroPick) ? ($heroPick['path'] ?? null) : $heroPick) : null;

    // Subtítulo "Redes sociales" por idioma
    $socialHeads = ['es' => 'Redes sociales', 'en' => 'Social media', 'it' => 'Social', 'fr' => 'Réseaux sociaux', 'de' => 'Soziale Netzwerke', 'nl' => 'Sociale media', 'pt' => 'Redes sociais'];
    $socialHead = $socialHeads[$locale] ?? $socialHeads['es'];

    // Textos del formulario en los 7 idiomas
    $CF = [
        'es' => ['intro' => '¿Tienes una pregunta o quieres reservar? Escríbenos y te respondemos lo antes posible.', 'info' => 'Datos de contacto', 'form' => 'Escríbenos', 'name' => 'Nombre', 'email' => 'Email', 'subject' => 'Asunto', 'message' => 'Mensaje', 'p_pre' => 'He leído y acepto la', 'p_link' => 'política de privacidad', 'p_post' => '.', 'send' => 'Enviar mensaje', 'map' => 'Cómo llegar', 'sent' => '¡Mensaje enviado! Te responderemos lo antes posible.', 'error' => 'No se pudo enviar el mensaje. Inténtalo de nuevo en unos minutos.'],
        'en' => ['intro' => 'Have a question or want to book? Send us a message and we’ll reply as soon as possible.', 'info' => 'Contact details', 'form' => 'Write to us', 'name' => 'Name', 'email' => 'Email', 'subject' => 'Subject', 'message' => 'Message', 'p_pre' => 'I have read and accept the', 'p_link' => 'privacy policy', 'p_post' => '.', 'send' => 'Send message', 'map' => 'How to find us', 'sent' => 'Message sent! We’ll get back to you as soon as possible.', 'error' => 'The message could not be sent. Please try again in a few minutes.'],
        'it' => ['intro' => 'Hai una domanda o vuoi prenotare? Scrivici e ti risponderemo il prima possibile.', 'info' => 'Dati di contatto', 'form' => 'Scrivici', 'name' => 'Nome', 'email' => 'Email', 'subject' => 'Oggetto', 'message' => 'Messaggio', 'p_pre' => 'Ho letto e accetto l’', 'p_link' => 'informativa sulla privacy', 'p_post' => '.', 'send' => 'Invia messaggio', 'map' => 'Come arrivare', 'sent' => 'Messaggio inviato! Ti risponderemo il prima possibile.', 'error' => 'Impossibile inviare il messaggio. Riprova tra qualche minuto.'],
        'fr' => ['intro' => 'Une question ou envie de réserver ? Écrivez-nous et nous vous répondrons dans les plus brefs délais.', 'info' => 'Coordonnées', 'form' => 'Écrivez-nous', 'name' => 'Nom', 'email' => 'Email', 'subject' => 'Objet', 'message' => 'Message', 'p_pre' => 'J’ai lu et j’accepte la', 'p_link' => 'politique de confidentialité', 'p_post' => '.', 'send' => 'Envoyer le message', 'map' => 'Comment nous trouver', 'sent' => 'Message envoyé ! Nous vous répondrons dans les plus brefs délais.', 'error' => 'Le message n’a pas pu être envoyé. Réessayez dans quelques minutes.'],
        'de' => ['intro' => 'Haben Sie eine Frage oder möchten Sie buchen? Schreiben Sie uns und wir antworten so schnell wie möglich.', 'info' => 'Kontaktdaten', 'form' => 'Schreiben Sie uns', 'name' => 'Name', 'email' => 'E-Mail', 'subject' => 'Betreff', 'message' => 'Nachricht', 'p_pre' => 'Ich habe die', 'p_link' => 'Datenschutzerklärung', 'p_post' => ' gelesen und akzeptiere sie.', 'send' => 'Nachricht senden', 'map' => 'Anfahrt', 'sent' => 'Nachricht gesendet! Wir melden uns so schnell wie möglich.', 'error' => 'Die Nachricht konnte nicht gesendet werden. Bitte versuchen Sie es in einigen Minuten erneut.'],
        'nl' => ['intro' => 'Heb je een vraag of wil je reserveren? Stuur ons een bericht en we reageren zo snel mogelijk.', 'info' => 'Contactgegevens', 'form' => 'Schrijf ons', 'name' => 'Naam', 'email' => 'E-mail', 'subject' => 'Onderwerp', 'message' => 'Bericht', 'p_pre' => 'Ik heb het', 'p_link' => 'privacybeleid', 'p_post' => ' gelezen en ga ermee akkoord.', 'send' => 'Bericht versturen', 'map' => 'Routebeschrijving', 'sent' => 'Bericht verzonden! We nemen zo snel mogelijk contact met je op.', 'error' => 'Het bericht kon niet worden verzonden. Probeer het over enkele minuten opnieuw.'],
        'pt' => ['intro' => 'Tens uma pergunta ou queres reservar? Escreve-nos e respondemos o mais rápido possível.', 'info' => 'Dados de contacto', 'form' => 'Escreve-nos', 'name' => 'Nome', 'email' => 'Email', 'subject' => 'Assunto', 'message' => 'Mensagem', 'p_pre' => 'Li e aceito a', 'p_link' => 'política de privacidade', 'p_post' => '.', 'send' => 'Enviar mensagem', 'map' => 'Como chegar', 'sent' => 'Mensagem enviada! Responderemos o mais rápido possível.', 'error' => 'Não foi possível enviar a mensagem. Tenta novamente dentro de alguns minutos.'],
    ];
    $C = $CF[$locale] ?? $CF['es'];

    // URLs por idioma (canonical, hreflang y selector apuntan a la página de contacto)
    $contactLocaleUrls = [];
    foreach ($availableLocales as $loc) {
        $contactLocaleUrls[$loc] = TenantUrl::contact($hotel, $loc);
    }
    $pageUrl = TenantUrl::contact($hotel, $locale);
    $navBase = TenantUrl::premium($hotel, $locale);
    $pageTitle = $contactTitle.' · '.$hotel->nombre;
    $pageDescription = $C['intro'];
@endphp
@include('public.layouts.head', [
    'pageTitle' => $pageTitle,
    'pageDescription' => $pageDescription,
    'pageUrl' => $pageUrl,
    'localeUrls' => $contactLocaleUrls,
])

<body class="plan-premium">

@include('public.premium.partials.header', [
    'navBase' => $navBase,
    'activeNav' => 'contact',
    'contactUrl' => $pageUrl,
    'localeUrls' => $contactLocaleUrls,
])

<main>
    {{-- Hero de cabecera: 2ª foto de la galería al 50% con el título y el subtítulo --}}
    <section class="b-pagehero">
        @if($contactHero)
            <img class="b-pagehero__bg" src="{{ $contactHero }}" alt="" loading="eager">
        @endif
        <div class="b-pagehero__inner">
            <h1 class="b-pagehero__title">{{ $contactTitle }}</h1>
            <p class="b-pagehero__sub">{{ $C['intro'] }}</p>
        </div>
    </section>

    <section class="b-contactpage">
        <div class="b-container">
            @if(session('contact_sent'))
                <div class="b-cform__alert b-cform__alert--ok">{{ $C['sent'] }}</div>
            @elseif(session('contact_error'))
                <div class="b-cform__alert b-cform__alert--err">{{ $C['error'] }}</div>
            @endif

            <div class="b-contactpage__grid">
                {{-- Columna izquierda: datos + redes + mapa --}}
                <div class="b-contactpage__info">
                    <h2 class="b-contactpage__subtitle">{{ $C['info'] }}</h2>
                    <ul class="b-contact__list b-contact__list--left">
                        @if($contactAddress)
                            <li class="b-contact__item">
                                <span class="b-contact__icon">{!! Icons::svg('location') !!}</span>
                                <span>{{ $contactAddress }}</span>
                            </li>
                        @endif
                        @if($hotel->telefono)
                            <li class="b-contact__item">
                                <span class="b-contact__icon">{!! Icons::svg('phone') !!}</span>
                                <a href="tel:{{ $hotel->telefono }}" data-track="phone_click">{{ $hotel->telefono }}</a>
                            </li>
                        @endif
                        @if($hotel->email_contacto)
                            <li class="b-contact__item">
                                <span class="b-contact__icon">{!! Icons::svg('mail') !!}</span>
                                <a href="mailto:{{ $hotel->email_contacto }}" data-track="email_click">{{ $hotel->email_contacto }}</a>
                            </li>
                        @endif
                    </ul>

                    @if(count($socialNets))
                        <p class="b-contactpage__socialhead">{{ $socialHead }}</p>
                        <div class="b-contactpage__social">
                            @foreach($socialNets as $key => $url)
                                <a href="{{ $url }}" target="_blank" rel="nofollow noopener" aria-label="{{ $socialName[$key] }}">{!! $socialSvg[$key] !!}</a>
                            @endforeach
                        </div>
                    @endif

                    @if($mapSrc)
                        <div class="b-cmap">
                            <iframe src="{{ $mapSrc }}" width="100%" height="320" style="border:0;" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="{{ $C['map'] }}"></iframe>
                        </div>
                    @endif
                </div>

                {{-- Columna derecha: formulario --}}
                <div class="b-contactpage__form">
                    <h2 class="b-contactpage__subtitle">{{ $C['form'] }}</h2>
                    <form class="b-cform" method="POST" action="{{ $pageUrl }}">
                        @csrf
                        {{-- Honeypot anti-spam (debe quedar vacío) --}}
                        <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="b-cform__hp">

                        <div class="b-cform__row">
                            <label class="b-cform__field">
                                <span>{{ $C['name'] }}</span>
                                <input type="text" name="name" value="{{ old('name') }}" required maxlength="120">
                                @error('name')<em class="b-cform__err">{{ $message }}</em>@enderror
                            </label>
                            <label class="b-cform__field">
                                <span>{{ $C['email'] }}</span>
                                <input type="email" name="email" value="{{ old('email') }}" required maxlength="190">
                                @error('email')<em class="b-cform__err">{{ $message }}</em>@enderror
                            </label>
                        </div>

                        <label class="b-cform__field">
                            <span>{{ $C['subject'] }}</span>
                            <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="160">
                            @error('subject')<em class="b-cform__err">{{ $message }}</em>@enderror
                        </label>

                        <label class="b-cform__field">
                            <span>{{ $C['message'] }}</span>
                            <textarea name="message" rows="6" required maxlength="4000">{{ old('message') }}</textarea>
                            @error('message')<em class="b-cform__err">{{ $message }}</em>@enderror
                        </label>

                        <label class="b-cform__check">
                            <input type="checkbox" name="privacy" value="1" required>
                            <span>{{ $C['p_pre'] }}
                                <a href="{{ TenantUrl::legal($hotel, $locale, 'privacidad') }}" target="_blank" rel="noopener">{{ $C['p_link'] }}</a>{{ $C['p_post'] }}</span>
                        </label>
                        @error('privacy')<em class="b-cform__err">{{ $message }}</em>@enderror

                        <button type="submit" class="b-btn b-btn--primary b-btn--lg">{{ $C['send'] }}</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

@include('public.premium.partials.footer')

<script @nonce>
(function () {
    // Selector de idioma (desplegable)
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-lang-trigger]');
        var menu = document.querySelector('[data-lang-menu]');
        if (!menu) return;
        if (trigger) {
            var open = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(!open));
            menu.hidden = open;
        } else if (!menu.contains(e.target)) {
            var t = document.querySelector('[data-lang-trigger]');
            if (t) t.setAttribute('aria-expanded', 'false');
            menu.hidden = true;
        }
    });
    // Menú móvil (hamburguesa)
    var burger = document.querySelector('[data-burger]');
    var header = document.querySelector('[data-header]');
    if (burger && header) {
        burger.addEventListener('click', function () {
            var open = header.classList.toggle('is-nav-open');
            burger.setAttribute('aria-expanded', String(open));
        });
        document.querySelectorAll('[data-nav] a').forEach(function (a) {
            a.addEventListener('click', function () { header.classList.remove('is-nav-open'); burger.setAttribute('aria-expanded', 'false'); });
        });
    }
    // Sombra del header al hacer scroll
    if (header) {
        var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
})();
</script>

@include('public.premium.partials.whatsapp')

@include('public.partials.tracking-script')
</body>
</html>
