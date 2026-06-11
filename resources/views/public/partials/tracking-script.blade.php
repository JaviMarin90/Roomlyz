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

    // Con barra final A PROPÓSITO: las webs fuerzan trailing slash, y un POST a
    // "/rlz-c" se redirige (301) a "/rlz-c/" convirtiéndose en GET (405). Apuntando
    // directo a "/rlz-c/" no hay redirección y el POST llega bien.
    var ENDPOINT = '/rlz-c/';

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
            var ok = navigator.sendBeacon(ENDPOINT, blob);
            // Fallback: si sendBeacon falla (cola llena), reintenta con fetch keepalive.
            if (! ok && window.fetch) {
                fetch(ENDPOINT, { method: 'POST', body: payload, headers: { 'Content-Type': 'application/json' }, keepalive: true, credentials: 'same-origin' });
            }
        } catch (e) { /* nunca rompemos UX por analytics */ }
    }

    document.addEventListener('click', function (e) {
        // Captura enlaces <a> y también <button> u otros con data-track.
        var el = e.target.closest && e.target.closest('a, [data-track]');
        if (!el) return;
        // El botón de reservar tiene su propio manejador dedicado (abajo).
        if (el.closest('[data-reserve]')) return;
        var name = detectEvent(el);
        if (name) send(name);
    }, { capture: true, passive: true });

    // Botón de reservar (modal, Booking, WhatsApp o personalizado): SIEMPRE cuenta
    // como booking_click, sin depender del destino. Manejador dedicado y explícito
    // para que no se escape ningún clic.
    document.addEventListener('click', function (e) {
        if (e.target.closest && e.target.closest('[data-reserve]')) send('booking_click');
    }, { capture: true, passive: true });
})();
</script>
