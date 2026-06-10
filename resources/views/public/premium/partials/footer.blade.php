{{-- ============================ FOOTER ============================ --}}
@php
    use App\Support\Icons;
    use App\Support\TenantUrl;

    // Variables que pueden no estar definidas si esta partial se incluye desde
    // una página premium que NO use el header (todos los $fLinks dependen de ellas).
    // Tomamos defaults seguros calculados desde $hotel + $locale + $L.
    $navBase = $navBase ?? '';
    $contactUrl = $contactUrl ?? TenantUrl::contact($hotel, $locale);
    $laCasaUrl = $laCasaUrl ?? TenantUrl::laCasa($hotel, $locale);
    $restauracionUrl = $restauracionUrl ?? TenantUrl::restauracion($hotel, $locale);
    // Ancla (#fragmento) traducida al idioma actual.
    $anc = fn ($k) => '#'.TenantUrl::anchor($k, $locale);

    // Etiqueta de "La casa" según el tipo de propiedad (mismo mapa que header).
    if (! isset($houseLabel)) {
        $_houseMap = [
            'la_casa'        => ['es' => 'La casa', 'en' => 'The house', 'it' => 'La casa', 'fr' => 'La maison', 'de' => 'Das Haus', 'nl' => 'Het huis', 'pt' => 'A casa'],
            'el_apartamento' => ['es' => 'El apartamento', 'en' => 'The apartment', 'it' => "L'appartamento", 'fr' => "L'appartement", 'de' => 'Die Wohnung', 'nl' => 'Het appartement', 'pt' => 'O apartamento'],
            'el_hotel'       => ['es' => 'El hotel', 'en' => 'The hotel', 'it' => "L'hotel", 'fr' => "L'hôtel", 'de' => 'Das Hotel', 'nl' => 'Het hotel', 'pt' => 'O hotel'],
            'la_casa_rural' => ['es' => 'La casa rural', 'en' => 'The country house', 'it' => "L'agriturismo", 'fr' => 'Le gîte rural', 'de' => 'Das Landhaus', 'nl' => 'Het landhuis', 'pt' => 'A casa rural'],
            'el_alojamiento' => ['es' => 'El alojamiento', 'en' => 'The property', 'it' => 'La struttura', 'fr' => "L'hébergement", 'de' => 'Die Unterkunft', 'nl' => 'De accommodatie', 'pt' => 'O alojamento'],
        ];
        $_hkey = method_exists($hotel, 'navHouseLabelKey') ? $hotel->navHouseLabelKey() : 'la_casa';
        $houseLabel = $_houseMap[$_hkey][$locale] ?? ($_houseMap['la_casa'][$locale] ?? 'La casa');
    }

    // Labels de nav (también se calculan en header; aquí defaults si no existen).
    $entornoNav = $entornoNav ?? (['es' => 'El entorno', 'en' => 'The area', 'it' => 'I dintorni', 'fr' => 'Les alentours', 'de' => 'Die Umgebung', 'nl' => 'De omgeving', 'pt' => 'Os arredores'][$locale] ?? 'El entorno');
    $restauracionNav = $restauracionNav ?? (['es' => 'Restauración', 'en' => 'Dining', 'it' => 'Ristorazione', 'fr' => 'Restauration', 'de' => 'Gastronomie', 'nl' => 'Eten & drinken', 'pt' => 'Restauração'][$locale] ?? 'Restauración');
    $opinionesLabel = $opinionesLabel ?? (['es' => 'Opiniones', 'en' => 'Reviews', 'it' => 'Opinioni', 'fr' => 'Avis', 'de' => 'Bewertungen', 'nl' => 'Beoordelingen', 'pt' => 'Opiniões'][$locale] ?? 'Opiniones');

    // Flags de existencia (se calculan si no se pasaron).
    $hasEntorno = $hasEntorno ?? (
        ($plan ?? 'premium') === 'premium'
        && is_array($content->entorno_items ?? null)
        && count(array_filter((array) $content->entorno_items, fn ($x) => is_array($x) && (trim($x['title'] ?? '') !== '' || trim($x['description'] ?? '') !== ''))) > 0
    );
    $hasRestauracion = $hasRestauracion ?? (
        ($plan ?? 'premium') === 'premium' && ($hotel->restauracion_type ?? 'none') !== 'none'
    );
    $showReviews = $showReviews ?? (
        ($plan ?? 'premium') === 'premium'
        && is_array($content->reviews ?? null)
        && count(array_filter((array) $content->reviews, fn ($x) => is_array($x) && (trim($x['name'] ?? '') !== '' || trim($x['text'] ?? '') !== ''))) > 0
    );

    // Datos de contacto / dirección con fallbacks.
    $fAddress = trim(implode(' ', array_filter([
        $content->direccion ?? null,
        trim(($content->codigo_postal ?? '').' '.($content->ciudad ?? '')),
    ])));
    $fPhone = $hotel->telefono ?? null;
    $fEmail = $hotel->email_contacto ?? null;
    $fWhatsapp = $hotel->whatsappLink();

    // Redes sociales que existan.
    $fSocials = array_filter([
        'facebook' => $hotel->social_facebook ?? null,
        'instagram' => $hotel->social_instagram ?? null,
        'x' => $hotel->social_x ?? null,
        'tiktok' => $hotel->social_tiktok ?? null,
    ]);

    // Enlaces de exploración (los visibles en la nav, sin duplicar Inicio).
    $fLinks = [];
    $fLinks[] = ['url' => $laCasaUrl, 'label' => $houseLabel];
    if ($hasEntorno)      $fLinks[] = ['url' => ($navBase ?: '').$anc('entorno'), 'label' => $entornoNav];
    if ($hasRestauracion) $fLinks[] = ['url' => $restauracionUrl, 'label' => $restauracionNav];
    if ($showReviews)     $fLinks[] = ['url' => ($navBase ?: '').$anc('reviews'), 'label' => $opinionesLabel];
    $fLinks[] = ['url' => $contactUrl, 'label' => $L['contacto']];

    // Etiquetas i18n para títulos de columnas y "Web creada con".
    $T_FOOTER = [
        'es' => ['contact' => 'Contacto', 'explore' => 'Explorar', 'follow' => 'Síguenos'],
        'en' => ['contact' => 'Contact', 'explore' => 'Explore', 'follow' => 'Follow us'],
        'it' => ['contact' => 'Contatti', 'explore' => 'Esplora', 'follow' => 'Seguici'],
        'fr' => ['contact' => 'Contact', 'explore' => 'Explorer', 'follow' => 'Suivez-nous'],
        'de' => ['contact' => 'Kontakt', 'explore' => 'Entdecken', 'follow' => 'Folge uns'],
        'nl' => ['contact' => 'Contact', 'explore' => 'Ontdek', 'follow' => 'Volg ons'],
        'pt' => ['contact' => 'Contacto', 'explore' => 'Explorar', 'follow' => 'Segue-nos'],
    ];
    $fT = $T_FOOTER[$locale] ?? $T_FOOTER['es'];

    // Etiqueta "Número de licencia" por idioma (solo se muestra si el hotel lo tiene).
    $licenseLabel = ['es' => 'Número de licencia', 'en' => 'Licence number', 'it' => 'Numero di licenza', 'fr' => 'Numéro de licence', 'de' => 'Lizenznummer', 'nl' => 'Vergunningsnummer', 'pt' => 'Número de licença'][$locale] ?? 'Número de licencia';

    // SVG de redes (compactos, neutros, sobre fondo navy).
    $fSocialSvg = [
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H8v-2.9h2.4V9.8c0-2.4 1.4-3.7 3.6-3.7 1 0 2.1.2 2.1.2v2.3h-1.2c-1.2 0-1.5.7-1.5 1.5V12H16l-.4 2.9h-2.2v7A10 10 0 0 0 22 12z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
        'x' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2H21.5l-7.51 8.59L23 22h-7.06l-5.52-7.25L4 22H.74l8.05-9.2L1 2h7.22l4.99 6.6L18.244 2zm-2.47 18h1.96L7.32 4H5.22l10.55 16z"/></svg>',
        'tiktok' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.6 6.3a5 5 0 0 1-3.2-1.2 5 5 0 0 1-1.5-2.6h-3v13.4a2.4 2.4 0 0 1-4 1.7 2.4 2.4 0 0 1 3-3.7v-3.1a5.5 5.5 0 0 0-4.5 9.6 5.5 5.5 0 0 0 8.5-4.5V9.7a8.1 8.1 0 0 0 4.7 1.5V8.1c-0 0-0 0 0 0z"/></svg>',
    ];
@endphp
<footer class="b-footer">
    <div class="b-container b-footer__inner">

        {{-- ─── 3 columnas: marca · explorar · contacto ─── --}}
        <div class="b-footer__cols">
            <div class="b-footer__col b-footer__col--brand">
                <div class="b-footer__brand">{{ $hotel->nombre }}</div>
                @if($fAddress !== '')
                    <p class="b-footer__address">{{ $fAddress }}</p>
                @endif
                @if(count($fSocials))
                    <div class="b-footer__socials" aria-label="{{ $fT['follow'] }}">
                        @foreach($fSocials as $net => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener nofollow" aria-label="{{ ucfirst($net) }}" class="b-footer__social">
                                {!! $fSocialSvg[$net] ?? '' !!}
                            </a>
                        @endforeach
                    </div>
                @endif
                @if(trim($hotel->numero_licencia ?? '') !== '')
                    <p class="b-footer__license">{{ $licenseLabel }}: {{ $hotel->numero_licencia }}</p>
                @endif
            </div>

            <div class="b-footer__col">
                <p class="b-footer__title">{{ $fT['explore'] }}</p>
                <ul class="b-footer__list">
                    <li><a href="{{ $navBase ?: $anc('inicio') }}">{{ $L['inicio'] }}</a></li>
                    @foreach($fLinks as $link)
                        <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="b-footer__col">
                <p class="b-footer__title">{{ $fT['contact'] }}</p>
                <ul class="b-footer__list b-footer__list--contact">
                    @if($fPhone)
                        <li><a href="tel:{{ $fPhone }}" data-track="phone_click">{!! Icons::svg('phone') !!}<span>{{ $fPhone }}</span></a></li>
                    @endif
                    @if($fEmail)
                        <li><a href="mailto:{{ $fEmail }}" data-track="email_click">{!! Icons::svg('mail') !!}<span>{{ $fEmail }}</span></a></li>
                    @endif
                    @if($fWhatsapp)
                        <li><a href="{{ $fWhatsapp }}" target="_blank" rel="noopener" data-track="whatsapp_click">{!! Icons::svg('whatsapp') !!}<span>WhatsApp</span></a></li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="b-footer__divider" aria-hidden="true"></div>

        {{-- ─── Pie: "Web creada con Roomlyz" a la IZQUIERDA, copyright+legal a la derecha ─── --}}
        <div class="b-footer__bottom">
            <span class="b-footer__credit">
                {{ trim(str_replace('Roomlyz', '', $L['powered'])) }}
                <a href="https://roomlyz.com" target="_blank" rel="noopener">Roomlyz</a>
            </span>
            <div class="b-footer__bottom-right">
                <span class="b-footer__copy">© {{ date('Y') }} {{ $hotel->nombre }} · {{ $L['rights'] }}</span>
                <nav class="b-footer__legal" aria-label="legal">
                    <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'aviso-legal') }}">{{ $lglb['aviso-legal'] }}</a>
                    <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'privacidad') }}">{{ $lglb['privacidad'] }}</a>
                    <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'cookies') }}">{{ $lglb['cookies'] }}</a>
                </nav>
            </div>
        </div>
    </div>
</footer>
