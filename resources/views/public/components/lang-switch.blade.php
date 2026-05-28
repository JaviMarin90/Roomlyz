@php
    use App\Support\TenantUrl;
    $localeMeta = config('roomlyz.locales');
    $variant = $variant ?? 'dark';
    // Permite forzar las URLs por idioma (p. ej. la página de contacto en cada idioma).
    $localeUrls = $localeUrls ?? [];
@endphp
@if(count($availableLocales) > 1)
    <div class="lang-switch {{ $variant === 'light' ? 'lang-switch--light' : '' }}"
         role="navigation" aria-label="Cambiar idioma">
        <button type="button" class="lang-switch__current"
                aria-expanded="false" aria-haspopup="listbox" data-lang-trigger>
            <img class="lang-switch__flag" src="/img/flags/{{ $currentLocale }}.svg"
                 width="22" height="15" alt="">
            <span>{{ strtoupper($currentLocale) }}</span>
            <svg class="lang-switch__chevron" width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true">
                <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <ul class="lang-switch__menu" role="listbox" data-lang-menu hidden>
            @foreach($availableLocales as $loc)
                @php
                    $url = $localeUrls[$loc] ?? TenantUrl::forPlanLocale($hotel, $plan, $loc);
                @endphp
                <li role="option" aria-selected="{{ $loc === $currentLocale ? 'true' : 'false' }}">
                    <a href="{{ $url }}"
                       class="lang-switch__item {{ $loc === $currentLocale ? 'is-active' : '' }}"
                       lang="{{ $loc }}" hreflang="{{ $loc }}">
                        <img class="lang-switch__flag" src="/img/flags/{{ $loc }}.svg" width="22" height="15" alt="">
                        <span>{{ $localeMeta[$loc]['native'] ?? strtoupper($loc) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
