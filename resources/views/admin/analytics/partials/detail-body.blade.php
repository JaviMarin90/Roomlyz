{{--
    Cuerpo compartido del detalle de analytics (un solo hotel o el panel del hotel).
    Recibe: $totals, $conversion, $varPageviews, $varUniques, $varBooking,
            $series, $topCountries, $topReferrers, $topPages, $devices
--}}

@php $clientView = $clientView ?? false; @endphp
<section class="analytics-block">
    <div class="kpi-grid {{ $clientView ? 'kpi-grid--3' : 'kpi-grid--6' }}">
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
        @unless($clientView)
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
        @endunless
    </div>

    {{-- Embudo conversión (solo en el panel admin, no en el del cliente) --}}
    @unless($clientView)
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
    @endunless
</section>

@if(! empty(array_filter(array_column($series, 'pageviews'))))
    <section class="analytics-block">
        <div class="analytics-block__header">
            <h2 class="analytics-block__title">Evolución diaria</h2>
            @if(isset($hotel))
                <a href="{{ route('admin.analytics.export', ['scope' => 'hotel', 'hotel' => $hotel->id, 'range' => $range]) }}"
                   class="btn btn--secondary" style="padding:0.45rem 0.85rem;font-size:0.8rem">⬇ Exportar CSV</a>
            @endif
        </div>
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
                        <span class="bars__label" title="{{ $r['host'] }} · {{ $r['type'] }}">{{ $r['host'] }}</span>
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

{{-- Datos para el chart (lo renderiza dashboard-js.blade.php) --}}
@php
    $chartDetail = [
        'labels' => array_column($series, 'date'),
        'pageviews' => array_column($series, 'pageviews'),
        'uniques' => array_column($series, 'uniques'),
        'bookingClicks' => array_column($series, 'booking_clicks'),
    ];
@endphp
<script type="application/json" id="chart-data-detail">{!! json_encode($chartDetail) !!}</script>
