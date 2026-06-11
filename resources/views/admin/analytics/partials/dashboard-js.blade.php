{{--
    JS del dashboard de analytics:
      1) Lee los <script type="application/json"> con los datos y dibuja los charts.
      2) Intercepta clics en .range-selector__btn y hace fetch del partial
         con header X-Inline=1 → reemplaza solo el body sin recargar la página.
      3) Actualiza la URL con history.pushState.
--}}
<script @nonce>
(function () {
    'use strict';

    var bodyEl = document.getElementById('analytics-body');
    if (!bodyEl) return;

    var charts = {}; // referencia a charts vivos para destruirlos al re-renderizar

    function renderCharts() {
        // Destruir charts viejos antes de redibujar (importante para el AJAX)
        Object.keys(charts).forEach(function (k) {
            try { charts[k].destroy(); } catch (e) {}
            delete charts[k];
        });

        // === Chart hoteles agregados ===
        var hData = readJson('chart-data-hotels');
        if (hData && document.getElementById('chartHotels') && hData.labels && hData.labels.length) {
            charts.hotels = new Chart(document.getElementById('chartHotels'), {
                type: 'line',
                data: {
                    labels: hData.labels,
                    datasets: [
                        { label: @json(__('admin.analytics_pageviews')),       data: hData.pageviews,     borderColor: '#0e3a5f', backgroundColor: 'rgba(14,58,95,0.10)',  fill: true, tension: 0.3 },
                        { label: @json(__('admin.analytics_uniques')),        data: hData.uniques,       borderColor: '#c9a84c', backgroundColor: 'rgba(201,168,76,0.10)', fill: true, tension: 0.3 },
                        { label: @json(__('admin.analytics_booking_clicks')), data: hData.bookingClicks, borderColor: '#2d6a3f', backgroundColor: 'rgba(45,106,63,0.10)',  fill: false, tension: 0.3 },
                    ]
                },
                options: chartOptions()
            });
        }

        // === Chart marketing roomlyz.com ===
        var mData = readJson('chart-data-marketing');
        if (mData && document.getElementById('chartMarketing') && mData.labels && mData.labels.length) {
            charts.marketing = new Chart(document.getElementById('chartMarketing'), {
                type: 'line',
                data: {
                    labels: mData.labels,
                    datasets: [
                        { label: @json(__('admin.analytics_pageviews')), data: mData.pageviews, borderColor: '#0e3a5f', backgroundColor: 'rgba(14,58,95,0.10)',  fill: true, tension: 0.3 },
                        { label: @json(__('admin.analytics_uniques')),  data: mData.uniques,   borderColor: '#c9a84c', backgroundColor: 'rgba(201,168,76,0.10)', fill: true, tension: 0.3 },
                    ]
                },
                options: chartOptions()
            });
        }

        // === Chart detalle (vista detail-body) ===
        var dData = readJson('chart-data-detail');
        if (dData && document.getElementById('chartDetail') && dData.labels && dData.labels.length) {
            charts.detail = new Chart(document.getElementById('chartDetail'), {
                type: 'line',
                data: {
                    labels: dData.labels,
                    datasets: [
                        { label: @json(__('admin.analytics_pageviews')),       data: dData.pageviews,     borderColor: '#0e3a5f', backgroundColor: 'rgba(14,58,95,0.10)',  fill: true, tension: 0.3 },
                        { label: @json(__('admin.analytics_uniques')),        data: dData.uniques,       borderColor: '#c9a84c', backgroundColor: 'rgba(201,168,76,0.10)', fill: true, tension: 0.3 },
                        { label: @json(__('admin.analytics_booking_clicks')), data: dData.bookingClicks, borderColor: '#2d6a3f', backgroundColor: 'rgba(45,106,63,0.10)',  fill: false, tension: 0.3 },
                    ]
                },
                options: chartOptions()
            });
        }
    }

    function chartOptions() {
        return {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        };
    }

    function readJson(id) {
        var el = document.getElementById(id);
        if (!el) return null;
        try { return JSON.parse(el.textContent); } catch (e) { return null; }
    }

    // === AJAX: cambio de rango sin recargar ===
    document.addEventListener('click', function (e) {
        var btn = e.target.closest && e.target.closest('.range-selector__btn');
        if (!btn) return;

        // Si la URL del botón es de otro dominio o tipo, ignorar
        var url;
        try { url = new URL(btn.href, window.location.href); }
        catch (err) { return; }
        if (url.origin !== window.location.origin) return;

        e.preventDefault();

        // Loading state
        bodyEl.style.opacity = '0.5';
        bodyEl.style.pointerEvents = 'none';

        fetch(url.toString(), {
            headers: { 'X-Inline': '1', 'Accept': 'text/html' },
            credentials: 'same-origin',
        })
        .then(function (r) {
            if (!r.ok) throw new Error('HTTP '+r.status);
            return r.text();
        })
        .then(function (html) {
            bodyEl.innerHTML = html;
            // Update botones activos del selector
            document.querySelectorAll('.range-selector__btn').forEach(function (a) {
                a.classList.toggle('is-active', a.href === btn.href);
            });
            // History
            window.history.pushState({}, '', url.toString());
            // Re-render charts
            renderCharts();
            // Restore
            bodyEl.style.opacity = '';
            bodyEl.style.pointerEvents = '';
            // Scroll suave arriba
            window.scrollTo({ top: 0, behavior: 'smooth' });
        })
        .catch(function () {
            // En caso de error, recarga normal como fallback
            window.location.href = url.toString();
        });
    });

    // Botón "atrás" del navegador: recarga normal (más simple que mantener history complejo)
    window.addEventListener('popstate', function () {
        window.location.reload();
    });

    // Render inicial
    if (typeof Chart !== 'undefined') {
        renderCharts();
    } else {
        // Si Chart.js aún no cargó, esperamos al evento load
        window.addEventListener('load', renderCharts);
    }
})();
</script>
