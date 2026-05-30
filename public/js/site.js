/* Roomlyz · landing pública — interacciones */
(function () {
    'use strict';

    // ── Sombra de cabecera al hacer scroll ──
    var header = document.getElementById('site-header');
    function onScroll() {
        if (!header) return;
        header.classList.toggle('is-stuck', window.scrollY > 8);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // ── Menú móvil ──
    var toggle = document.getElementById('nav-toggle');
    var nav = document.getElementById('site-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = document.body.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.addEventListener('click', function (e) {
            if (e.target.closest('a')) {
                document.body.classList.remove('nav-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // ── Selector de idioma ──
    var lang = document.getElementById('langsel');
    if (lang) {
        lang.addEventListener('change', function () {
            if (lang.value) window.location.href = lang.value;
        });
    }

    // ── Toggle de precios (mensual / anual) ──
    var pricing = document.querySelector('[data-pricing]');
    var pswitch = document.getElementById('price-switch');
    if (pricing && pswitch) {
        function setYearly(yearly) {
            pricing.classList.toggle('is-yearly', yearly);
            pswitch.setAttribute('aria-checked', yearly ? 'true' : 'false');
        }
        pswitch.addEventListener('click', function () {
            setYearly(!pricing.classList.contains('is-yearly'));
        });
        // Clic en las etiquetas también cambia
        document.querySelectorAll('.pricing__toglabel').forEach(function (lbl) {
            lbl.addEventListener('click', function () {
                setYearly(lbl.getAttribute('data-tog') === 'yearly');
            });
        });
    }

    // ── FAQ: abrir una cierra las demás ──
    var faq = document.querySelector('[data-faq]');
    if (faq) {
        faq.addEventListener('toggle', function (e) {
            var item = e.target;
            if (item.tagName === 'DETAILS' && item.open) {
                faq.querySelectorAll('details[open]').forEach(function (d) {
                    if (d !== item) d.open = false;
                });
            }
        }, true);
    }
})();
