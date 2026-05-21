@php
    use App\Support\LocalizedUrl;
    $locales = config('roomlyz.locales');
@endphp
<div class="lang-switch" role="navigation" aria-label="{{ __('roomlyz.change_language') }}">
    <button type="button"
            class="lang-switch__current"
            aria-expanded="false"
            aria-haspopup="listbox"
            data-lang-trigger>
        <img class="lang-switch__flag" src="{{ asset('img/flags/'.$currentLocale.'.svg') }}"
             width="22" height="15" alt=""/>
        <span class="lang-switch__code">{{ strtoupper($currentLocale) }}</span>
        <svg class="lang-switch__chevron" width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true">
            <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
    <ul class="lang-switch__menu" role="listbox" data-lang-menu hidden>
        @foreach($locales as $code => $meta)
            <li role="option" aria-selected="{{ $code === $currentLocale ? 'true' : 'false' }}">
                <a href="{{ LocalizedUrl::to($currentRoute, $code) }}"
                   class="lang-switch__item {{ $code === $currentLocale ? 'is-active' : '' }}"
                   lang="{{ $code }}" hreflang="{{ $code }}">
                    <img class="lang-switch__flag" src="{{ asset('img/flags/'.$code.'.svg') }}"
                         width="22" height="15" alt=""/>
                    <span>{{ $meta['native'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</div>
