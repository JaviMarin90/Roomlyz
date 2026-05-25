{{-- Banner de cookies RGPD modal. Se muestra hasta que el usuario acepta/rechaza.
     Almacenamos la decisión en localStorage para no volver a mostrarlo. --}}
<div id="cookieBanner" class="cookie-banner" hidden role="dialog" aria-modal="true" aria-labelledby="cookieTitle">
    <div class="cookie-banner__backdrop" data-cookie-close></div>
    <div class="cookie-banner__modal">
        <div class="cookie-banner__icon" aria-hidden="true">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5z"/>
                <circle cx="8.5" cy="10.5" r="1" fill="currentColor"/>
                <circle cx="15" cy="14" r="1" fill="currentColor"/>
                <circle cx="11" cy="16" r="1" fill="currentColor"/>
                <circle cx="14" cy="9" r="0.5" fill="currentColor"/>
                <circle cx="9" cy="14" r="0.5" fill="currentColor"/>
            </svg>
        </div>

        <h2 id="cookieTitle" class="cookie-banner__title">{{ __('marketing.cookies_title') }}</h2>

        <p class="cookie-banner__intro">{{ __('marketing.cookies_intro') }}</p>

        <div class="cookie-banner__group">
            <div class="cookie-banner__row">
                <div>
                    <strong>{{ __('marketing.cookies_essential_title') }}</strong>
                    <p>{{ __('marketing.cookies_essential_text') }}</p>
                </div>
                <span class="cookie-banner__pill cookie-banner__pill--required">{{ __('marketing.cookies_required') }}</span>
            </div>

            <div class="cookie-banner__row">
                <div>
                    <strong>{{ __('marketing.cookies_analytics_title') }}</strong>
                    <p>{{ __('marketing.cookies_analytics_text') }}</p>
                </div>
                <label class="cookie-banner__toggle">
                    <input type="checkbox" id="cookieAnalytics" checked>
                    <span></span>
                </label>
            </div>
        </div>

        <p class="cookie-banner__footer-text">
            {{ __('marketing.cookies_footer_text') }}
            <a href="{{ \App\Support\LocalizedUrl::to('cookies', $currentLocale) }}" target="_blank" rel="noopener">{{ __('marketing.cookies_policy_link') }}</a>.
        </p>

        <div class="cookie-banner__actions">
            <button type="button" class="cookie-banner__btn cookie-banner__btn--ghost" data-cookie-reject>
                {{ __('marketing.cookies_reject_all') }}
            </button>
            <button type="button" class="cookie-banner__btn cookie-banner__btn--save" data-cookie-save>
                {{ __('marketing.cookies_save_choice') }}
            </button>
            <button type="button" class="cookie-banner__btn cookie-banner__btn--primary" data-cookie-accept>
                {{ __('marketing.cookies_accept_all') }}
            </button>
        </div>
    </div>
</div>

<script @nonce>
(function () {
    var KEY = 'roomlyz_cookie_consent_v2';
    var banner = document.getElementById('cookieBanner');
    if (!banner) return;

    function loadConsent() {
        try { return JSON.parse(localStorage.getItem(KEY) || 'null'); } catch (e) { return null; }
    }
    function saveConsent(value) {
        try { localStorage.setItem(KEY, JSON.stringify(value)); } catch (e) {}
    }
    function show() { banner.hidden = false; document.body.style.overflow = 'hidden'; }
    function hide() { banner.hidden = true; document.body.style.overflow = ''; }

    var current = loadConsent();
    if (!current) {
        show();
    } else {
        applyConsent(current);
    }

    function applyConsent(c) {
        // Si analytics aceptado, marca un global para que el tracking-script lo lea
        window.__cookieConsent = { analytics: !!c.analytics, ts: c.ts || Date.now() };
        document.documentElement.setAttribute('data-cookie-analytics', c.analytics ? '1' : '0');
    }

    banner.addEventListener('click', function (e) {
        if (e.target.closest('[data-cookie-accept]')) {
            var c = { analytics: true, ts: Date.now() };
            saveConsent(c); applyConsent(c); hide();
        } else if (e.target.closest('[data-cookie-reject]')) {
            var c = { analytics: false, ts: Date.now() };
            saveConsent(c); applyConsent(c); hide();
        } else if (e.target.closest('[data-cookie-save]')) {
            var checked = document.getElementById('cookieAnalytics').checked;
            var c = { analytics: !!checked, ts: Date.now() };
            saveConsent(c); applyConsent(c); hide();
        }
    });
})();
</script>
