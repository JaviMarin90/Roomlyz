@php
    use App\Support\LocalizedUrl;
    $panelLoginUrl = 'https://panel.'.config('roomlyz.base_domain', 'roomlyz.com').'/login';
@endphp
<footer class="footer">
    <div class="container">

        {{-- ─── CTA final: empujón antes del footer ─── --}}
        <div class="footer__cta">
            <div class="footer__cta-text">
                <strong>{{ __('marketing.footer_cta_title') }}</strong>
                <span>{{ __('marketing.footer_cta_sub') }}</span>
            </div>
            <a href="{{ LocalizedUrl::to('contact', $currentLocale) }}" class="footer__cta-btn">
                {{ __('marketing.footer_cta_btn') }} →
            </a>
        </div>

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
                <a href="{{ $panelLoginUrl }}" rel="nofollow">{{ __('marketing.footer_pro_access') }}</a>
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
        </div>
    </div>
</footer>
