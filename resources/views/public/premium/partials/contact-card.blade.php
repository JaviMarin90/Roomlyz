{{-- Card de contacto con mapa + botón de reserva. Compartida por home y "La casa".
     Requiere: $hotel, $content, $currentLocale, $reserve. --}}
@php
    $ccLocale = $currentLocale ?? 'es';
    $ccLabels = [
        'es' => ['eyebrow' => 'Ubicación', 'address' => 'Dirección', 'email' => 'Email', 'phone' => 'Teléfono'],
        'en' => ['eyebrow' => 'Location', 'address' => 'Address', 'email' => 'Email', 'phone' => 'Phone'],
        'it' => ['eyebrow' => 'Posizione', 'address' => 'Indirizzo', 'email' => 'Email', 'phone' => 'Telefono'],
        'fr' => ['eyebrow' => 'Emplacement', 'address' => 'Adresse', 'email' => 'E-mail', 'phone' => 'Téléphone'],
        'de' => ['eyebrow' => 'Lage', 'address' => 'Adresse', 'email' => 'E-Mail', 'phone' => 'Telefon'],
        'nl' => ['eyebrow' => 'Locatie', 'address' => 'Adres', 'email' => 'E-mail', 'phone' => 'Telefoon'],
        'pt' => ['eyebrow' => 'Localização', 'address' => 'Endereço', 'email' => 'Email', 'phone' => 'Telefone'],
    ][$ccLocale] ?? ['eyebrow' => 'Ubicación', 'address' => 'Dirección', 'email' => 'Email', 'phone' => 'Teléfono'];

    $ccTitleDefaults = ['es' => 'Contacto y reservas', 'en' => 'Contact & booking', 'it' => 'Contatti e prenotazioni', 'fr' => 'Contact et réservations', 'de' => 'Kontakt und Buchung', 'nl' => 'Contact en reserveren', 'pt' => 'Contacto e reservas'];
    $ccTitle = $content->contact_title ?: ($ccTitleDefaults[$ccLocale] ?? $ccTitleDefaults['es']);
    $ccSubtitle = trim((string) ($content->contact_subtitle ?? ''));

    $ccAddress = trim(implode(', ', array_filter([
        trim((string) ($content->direccion ?? '')),
        trim(($content->codigo_postal ?? '').' '.($content->ciudad ?? '')),
        $hotel->pais,
    ])), ', ');
    $ccPhone = $hotel->telefono;
    $ccEmail = $hotel->email_contacto;

    $ccMapQuery = trim($hotel->nombre.' '.($content->ciudad ?? '').' '.($hotel->pais ?? ''));
    $ccMapSrc = 'https://maps.google.com/maps?q='.urlencode($ccMapQuery).'&z=15&hl='.$ccLocale.'&output=embed';
    $ccShow = $ccAddress !== '' || $ccEmail || $ccPhone;
    $ccPin = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.2-6-10a6 6 0 0 1 12 0c0 4.8-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>';
@endphp
@if($ccShow)
    <section class="b-contact" id="{{ \App\Support\TenantUrl::anchor('contacto', $ccLocale) }}">
        <div class="b-container">
            <div class="b-contact__card">
                <div class="b-contact__info">
                    <span class="b-contact__eyebrow">{{ $ccLabels['eyebrow'] }}</span>
                    <h2 class="b-contact__title">{{ $ccTitle }}</h2>
                    @if($ccAddress !== '')
                        <div class="b-contact__row">
                            <span class="b-contact__ic">{!! $ccPin !!}</span>
                            <div><strong>{{ $ccLabels['address'] }}</strong><span>{{ $ccAddress }}</span></div>
                        </div>
                    @endif
                    @if($ccEmail)
                        <div class="b-contact__row">
                            <span class="b-contact__ic">{!! \App\Support\Icons::svg('mail') !!}</span>
                            <div><strong>{{ $ccLabels['email'] }}</strong><a href="mailto:{{ $ccEmail }}" data-track="email_click">{{ $ccEmail }}</a></div>
                        </div>
                    @endif
                    @if($ccPhone)
                        <div class="b-contact__row">
                            <span class="b-contact__ic">{!! \App\Support\Icons::svg('phone') !!}</span>
                            <div><strong>{{ $ccLabels['phone'] }}</strong><a href="tel:{{ $ccPhone }}" data-track="phone_click">{{ $ccPhone }}</a></div>
                        </div>
                    @endif

                    {{-- Botón de reserva, centrado, debajo del teléfono --}}
                    <div class="b-contact__cta">
                        @include('public.components.reserve-cta', [
                            'reserve' => $reserve,
                            'reserveText' => $reserve['text'] ?? null,
                            'ctaClass' => 'b-btn b-btn--primary b-btn--lg',
                            'ctaStyle' => 'hero',
                        ])
                    </div>

                    @if($ccSubtitle !== '')
                        <p class="b-contact__note">{{ $ccSubtitle }}</p>
                    @endif
                </div>
                <div class="b-contact__map">
                    <iframe src="{{ $ccMapSrc }}" title="{{ $hotel->nombre }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>
@endif
