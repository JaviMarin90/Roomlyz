{{--
    Cuerpo del dashboard admin global.
    Reutilizable: si llega como petición inline (AJAX), solo se devuelve este partial.
    Recibe: $totalsHotels, $varPageviews/Uniques/Booking, $totalsMarketing,
            $seriesHotels, $seriesMarketing, $ranking, $topCountries, $range
--}}

{{-- KPIs globales (agregado de TODOS los hoteles) --}}
<section class="analytics-block">
    <h2 class="analytics-block__title">Visión global · todos los hoteles</h2>
    <div class="kpi-grid">
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_pageviews'),
            'value' => $totalsHotels['pageviews'],
            'var' => $varPageviews,
        ])
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_uniques'),
            'value' => $totalsHotels['uniques'],
            'var' => $varUniques,
        ])
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_booking_clicks'),
            'value' => $totalsHotels['booking_clicks'],
            'var' => $varBooking,
        ])
        @php
            $convGlobal = $totalsHotels['pageviews'] > 0
                ? round(($totalsHotels['booking_clicks'] / $totalsHotels['pageviews']) * 100, 2)
                : 0;
        @endphp
        @include('admin.analytics.partials.kpi', [
            'label' => __('admin.analytics_conversion'),
            'value' => $convGlobal,
            'suffix' => '%',
        ])
    </div>

    @if(! empty(array_filter(array_column($seriesHotels, 'pageviews'))))
        <div class="chart-wrap">
            <canvas id="chartHotels" height="80"></canvas>
        </div>
    @else
        <div class="panel panel--empty"><p>{{ __('admin.analytics_no_data') }}</p></div>
    @endif
</section>

{{-- Marketing roomlyz.com --}}
<section class="analytics-block">
    <h2 class="analytics-block__title">{{ __('admin.analytics_marketing_label') }}</h2>
    <div class="kpi-grid">
        @include('admin.analytics.partials.kpi', ['label' => __('admin.analytics_pageviews'), 'value' => $totalsMarketing['pageviews']])
        @include('admin.analytics.partials.kpi', ['label' => __('admin.analytics_uniques'), 'value' => $totalsMarketing['uniques']])
    </div>

    @if(! empty(array_filter(array_column($seriesMarketing, 'pageviews'))))
        <div class="chart-wrap">
            <canvas id="chartMarketing" height="80"></canvas>
        </div>
    @endif
</section>

{{-- Ranking de hoteles --}}
<section class="analytics-block">
    <div class="analytics-block__header">
        <h2 class="analytics-block__title">{{ __('admin.analytics_ranking_hotels') }}</h2>
        <a href="{{ route('admin.analytics.export', ['scope' => 'ranking', 'range' => $range]) }}"
           class="btn btn--secondary" style="padding:0.45rem 0.85rem;font-size:0.8rem">
            ⬇ Exportar CSV
        </a>
    </div>

    @if(empty($ranking))
        <div class="panel panel--empty"><p>{{ __('admin.analytics_no_data') }}</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Hotel</th>
                        <th class="text-right">{{ __('admin.analytics_pageviews') }}</th>
                        <th class="text-right">{{ __('admin.analytics_uniques') }}</th>
                        <th class="text-right">{{ __('admin.analytics_booking_clicks') }}</th>
                        <th class="text-right">{{ __('admin.analytics_conversion') }}</th>
                        <th class="table__actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ranking as $i => $row)
                        <tr>
                            <td><strong>{{ $i + 1 }}</strong></td>
                            <td>
                                <a href="{{ route('admin.analytics.hotel', $row['uuid']) }}" class="table__name">{{ $row['nombre'] }}</a>
                                @if($row['domain'])<small style="display:block;color:var(--ink-soft);margin-top:2px">{{ $row['domain'] }}</small>@endif
                            </td>
                            <td class="text-right"><strong>{{ number_format($row['pageviews'], 0, ',', '.') }}</strong></td>
                            <td class="text-right">{{ number_format($row['uniques'], 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($row['booking_clicks'], 0, ',', '.') }}</td>
                            <td class="text-right">
                                <strong style="color:{{ $row['conversion'] > 2 ? 'var(--success)' : 'var(--ink-soft)' }}">
                                    {{ $row['conversion'] }}%
                                </strong>
                            </td>
                            <td class="table__actions">
                                <a href="{{ route('admin.analytics.hotel', $row['uuid']) }}" class="btn btn--secondary" style="padding:0.4rem 0.75rem;font-size:0.8rem">
                                    {{ __('admin.analytics_view_detail') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

@if(! empty($topCountries))
    <section class="analytics-block">
        <h2 class="analytics-block__title">{{ __('admin.analytics_top_countries') }} (roomlyz.com)</h2>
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

{{-- Datos para los charts (renderizamos via JS al final) --}}
@php
    $chartHotels = [
        'labels' => array_column($seriesHotels, 'date'),
        'pageviews' => array_column($seriesHotels, 'pageviews'),
        'uniques' => array_column($seriesHotels, 'uniques'),
        'bookingClicks' => array_column($seriesHotels, 'booking_clicks'),
    ];
    $chartMarketing = [
        'labels' => array_column($seriesMarketing, 'date'),
        'pageviews' => array_column($seriesMarketing, 'pageviews'),
        'uniques' => array_column($seriesMarketing, 'uniques'),
    ];
@endphp
<script type="application/json" id="chart-data-hotels">{!! json_encode($chartHotels) !!}</script>
<script type="application/json" id="chart-data-marketing">{!! json_encode($chartMarketing) !!}</script>
