@php
    // Footer de la web básica. Extraído a partial para reutilizar en páginas
    // legales (aviso-legal, privacidad, cookies).
    //
    // Etiquetas legales con fallback inglés.
    $legalLabels = [
        'es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies'],
        'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies'],
        'it' => ['aviso-legal' => 'Note legali', 'privacidad' => 'Privacy', 'cookies' => 'Cookie'],
        'fr' => ['aviso-legal' => 'Mentions légales', 'privacidad' => 'Confidentialité', 'cookies' => 'Cookies'],
        'de' => ['aviso-legal' => 'Impressum', 'privacidad' => 'Datenschutz', 'cookies' => 'Cookies'],
        'nl' => ['aviso-legal' => 'Juridische informatie', 'privacidad' => 'Privacy', 'cookies' => 'Cookies'],
        'pt' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidade', 'cookies' => 'Cookies'],
    ];
    $lglb = $legalLabels[$locale ?? 'es'] ?? $legalLabels['en'];
    // Doc legal "activo" — el partial activa la clase si llamamos desde una página legal
    $activeLegal = $activeLegal ?? null;
    // Etiqueta "Número de licencia" por idioma (solo si el hotel lo tiene).
    $licenseLabel = ['es' => 'Número de licencia', 'en' => 'Licence number', 'it' => 'Numero di licenza', 'fr' => 'Numéro de licence', 'de' => 'Lizenznummer', 'nl' => 'Vergunningsnummer', 'pt' => 'Número de licença'][$locale ?? 'es'] ?? 'Número de licencia';
@endphp

<footer class="b-footer">
    <div class="b-container b-footer__inner">
        <div class="b-footer__row">
            <span>© {{ date('Y') }} {{ $hotel->nombre }} · {{ $L['rights'] }}</span>
            <span class="b-footer__powered">
                {{ trim(str_replace('Roomlyz', '', $L['powered'])) }}
                <a href="https://roomlyz.com" target="_blank" rel="noopener"><strong>Roomlyz</strong></a>
            </span>
        </div>
        @if(trim($hotel->numero_licencia ?? '') !== '')
            <p class="b-footer__license">{{ $licenseLabel }}: {{ $hotel->numero_licencia }}</p>
        @endif
        <nav class="b-footer__legal">
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale ?? 'es', 'aviso-legal') }}" @if($activeLegal === 'aviso-legal') class="is-active" aria-current="page" @endif>{{ $lglb['aviso-legal'] }}</a>
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale ?? 'es', 'privacidad') }}" @if($activeLegal === 'privacidad') class="is-active" aria-current="page" @endif>{{ $lglb['privacidad'] }}</a>
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale ?? 'es', 'cookies') }}" @if($activeLegal === 'cookies') class="is-active" aria-current="page" @endif>{{ $lglb['cookies'] }}</a>
        </nav>
    </div>
</footer>
