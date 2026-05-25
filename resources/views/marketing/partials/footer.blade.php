@php use App\Support\LocalizedUrl; @endphp
<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__brand">
                <img src="{{ asset('img/logo.png') }}" alt="Roomlyz">
                <p>{{ __('marketing.footer_tagline') }}</p>
            </div>
            <div class="footer__col">
                <h4>{{ __('marketing.footer_product') }}</h4>
                <a href="{{ LocalizedUrl::to('for_hotels', $currentLocale) }}">{{ __('marketing.nav_hotels') }}</a>
                <a href="{{ LocalizedUrl::to('for_bnb', $currentLocale) }}">{{ __('marketing.nav_bnb') }}</a>
                <a href="{{ LocalizedUrl::to('for_agritourism', $currentLocale) }}">{{ __('marketing.nav_agritourism') }}</a>
                <a href="{{ LocalizedUrl::to('pricing', $currentLocale) }}">{{ __('marketing.nav_pricing') }}</a>
            </div>
            <div class="footer__col">
                <h4>{{ __('marketing.footer_company') }}</h4>
                <a href="{{ LocalizedUrl::to('advantages', $currentLocale) }}">{{ __('marketing.nav_advantages') }}</a>
                <a href="{{ LocalizedUrl::to('contact', $currentLocale) }}">{{ __('marketing.nav_contact') }}</a>
            </div>
            <div class="footer__col">
                <h4>{{ __('marketing.footer_legal') }}</h4>
                <a href="{{ LocalizedUrl::to('privacy', $currentLocale) }}">{{ __('marketing.footer_privacy') }}</a>
                <a href="{{ LocalizedUrl::to('terms', $currentLocale) }}">{{ __('marketing.footer_terms') }}</a>
                <a href="{{ LocalizedUrl::to('cookies', $currentLocale) }}">{{ __('marketing.footer_cookies') }}</a>
            </div>
        </div>
        <div class="footer__bottom">
            <span>© {{ date('Y') }} Roomlyz. {{ __('roomlyz.all_rights_reserved') }}.</span>
            <a href="{{ LocalizedUrl::to('contact', $currentLocale) }}">{{ __('marketing.nav_contact') }} →</a>
        </div>
    </div>
</footer>
