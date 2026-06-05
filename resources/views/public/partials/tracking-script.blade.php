{{--
    Roomlyz Stats — tracking de clics RGPD-friendly (sin cookies).
    Detecta clics en:
        [data-track]                 → event = data-track value (a o button)
        a[href^="tel:"]              → phone_click
        a[href^="mailto:"]           → email_click
        a[href*="wa.me"], a[href*="whatsapp"]  → whatsapp_click
        a[href*="booking.com"]       → booking_click
    Y los manda con navigator.sendBeacon — async, no bloquea la navegación.
--}}
<script @nonce>
(function () {
    'use strict';
    if (typeof navigator === 'undefined' || !navigator.sendBeacon) return;

    var ENDPOINT = '/track';

    function detectEvent(el) {
        if (el.dataset && el.dataset.track) return el.dataset.track;
        var href = (el.getAttribute('href') || '').toLowerCase();
        if (href.indexOf('tel:') === 0) return 'phone_click';
        if (href.indexOf('mailto:') === 0) return 'email_click';
        if (href.indexOf('wa.me') >= 0 || href.indexOf('whatsapp') >= 0) return 'whatsapp_click';
        if (href.indexOf('booking.com') >= 0) return 'booking_click';
        return null;
    }

    function send(eventName) {
        try {
            var payload = JSON.stringify({
                event: eventName,
                path: window.location.pathname,
                locale: document.documentElement.lang || null,
            });
            var blob = new Blob([payload], { type: 'application/json' });
            navigator.sendBeacon(ENDPOINT, blob);
        } catch (e) { /* nunca rompemos UX por analytics */ }
    }

    document.addEventListener('click', function (e) {
        // Captura enlaces <a> y también <button> u otros con data-track (botón de
        // reservar en modo modal, que no es un enlace).
        var el = e.target.closest && e.target.closest('a, [data-track]');
        if (!el) return;
        var name = detectEvent(el);
        if (name) send(name);
    }, { capture: true, passive: true });
})();
</script>
