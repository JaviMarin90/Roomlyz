{{--
    Cuerpo compartido del detalle de analytics (un solo hotel o el panel del hotel).
    Recibe: $totals, $conversion, $varPageviews, $varUniques, $varBooking,
            $series, $topCountries, $topReferrers, $topPages, $devices
--}}

<section class="analytics-block">
    <div class="kpi-grid kpi-grid--6">
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_pageviews'),
            'value' => $totals['pageviews'],
            'var' => $varPageviews,
        ])
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_uniques'),
            'value' => $totals['uniques'],
            'var' => $varUniques,
        ])
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_booking_clicks'),
            'value' => $totals['booking_clicks'],
            'var' => $varBooking,
        ])
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_phone_clicks'),
            'value' => $totals['phone_clicks'],
        ])
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_email_clicks'),
            'value' => $totals['email_clicks'],
        ])
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_whatsapp_clicks'),
            'value' => $totals['whatsapp_clicks'],
        ])
    </div>

    {{-- Embudo conversión --}}
    <div class="funnel">
        <div class="funnel__step funnel__step--1">
            <span class="funnel__label">{{ __('admin.analytics_pageviews') }}</span>
            <strong>{{ number_format($totals['pageviews'], 0, ',', '.') }}</strong>
        </div>
        <div class="funnel__arrow">→</div>
        <div class="funnel__step funnel__step--2">
            <span class="funnel__label">{{ __('admin.analytics_booking_clicks') }}</span>
            <strong>{{ number_format($totals['booking_clicks'], 0, ',', '.') }}</strong>
        </div>
        <div class="funnel__arrow">→</div>
        <div class="funnel__step funnel__step--3">
            <span class="funnel__label">{{ __('admin.analytics_conversion') }}</span>
            <strong style="color:{{ $conversion > 2 ? 'var(--success)' : 'var(--ochre)' }}">{{ $conversion }}%</strong>
        </div>
    </div>
</section>

@if(! empty(array_filter(array_column($series, 'pageviews'))))
    <section class="analytics-block">
        <h2 class="analytics-block__title">Evolución diaria</h2>
        <div class="chart-wrap">
            <canvas id="chartDetail" height="80"></canvas>
        </div>
    </section>
@else
    <div class="panel panel--empty"><p>{{ __('admin.analytics_no_data') }}</p></div>
@endif

<div class="analytics-grid">
    @if(! empty($topCountries))
        <section class="analytics-block analytics-block--half">
            <h2 class="analytics-block__title">{{ __('admin.analytics_top_countries') }}</h2>
            <div class="bars">
                @php $max = max(array_column($topCountries, 'visits')); @endphp
                @foreach($topCountries as $c)
                    <div class="bars__row">
                        <span class="bars__label">{{ $c['code'] }}</span>
                        <div class="bars__bar"><span style="width: {{ $max > 0 ? round(($c['visits'] / $max) * 100) : 0 }}%"></span></div>
                        <span class="bars__value">{{ number_format($c['visits'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if(! empty($topReferrers))
        <section class="analytics-block analytics-block--half">
            <h2 class="analytics-block__title">{{ __('admin.analytics_top_referrers') }}</h2>
            <div class="bars">
                @php $max = max(array_column($topReferrers, 'visits')); @endphp
                @foreach($topReferrers as $r)
                    <div class="bars__row">
                        <span class="bars__label" title="{{ $r['type'] }}">{{ $r['host'] }}</span>
                        <div class="bars__bar bars__bar--{{ $r['type'] }}"><span style="width: {{ $max > 0 ? round(($r['visits'] / $max) * 100) : 0 }}%"></span></div>
                        <span class="bars__value">{{ number_format($r['visits'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if(! empty($topPages))
        <section class="analytics-block analytics-block--half">
            <h2 class="analytics-block__title">{{ __('admin.analytics_top_pages') }}</h2>
            <div class="bars">
                @php $max = max(array_column($topPages, 'visits')); @endphp
                @foreach($topPages as $p)
                    <div class="bars__row">
                        <span class="bars__label" title="{{ $p['path'] }}">{{ $p['path'] }}</span>
                        <div class="bars__bar"><span style="width: {{ $max > 0 ? round(($p['visits'] / $max) * 100) : 0 }}%"></span></div>
                        <span class="bars__value">{{ number_format($p['visits'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if(! empty($devices))
        <section class="analytics-block analytics-block--half">
            <h2 class="analytics-block__title">{{ __('admin.analytics_devices') }}</h2>
            <div class="bars">
                @php $max = max(array_column($devices, 'visits')); @endphp
                @foreach($devices as $d)
                    <div class="bars__row">
                        <span class="bars__label">{{ ucfirst($d['device']) }}</span>
                        <div class="bars__bar bars__bar--device"><span style="width: {{ $max > 0 ? round(($d['visits'] / $max) * 100) : 0 }}%"></span></div>
                        <span class="bars__value">{{ number_format($d['visits'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script @nonce>
(function () {
    var labels = @json(array_column($series, 'date'));
    var pageviews = @json(array_column($series, 'pageviews'));
    var uniques = @json(array_column($series, 'uniques'));
    var bookingClicks = @json(array_column($series, 'booking_clicks'));

    var ctx = document.getElementById('chartDetail');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'Visitas',     data: pageviews,     borderColor: '#0e3a5f', backgroundColor: 'rgba(14,58,95,0.10)', fill: true, tension: 0.3 },
                { label: 'Únicos',      data: uniques,       borderColor: '#c9a84c', backgroundColor: 'rgba(201,168,76,0.10)', fill: true, tension: 0.3 },
                { label: 'Clics Booking', data: bookingClicks, borderColor: '#2d6a3f', backgroundColor: 'rgba(45,106,63,0.10)', fill: false, tension: 0.3 },
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
})();
</script>
