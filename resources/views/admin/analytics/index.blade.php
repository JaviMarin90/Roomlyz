@extends('admin.layouts.app', [
    'title' => __('admin.analytics_title'),
    'currentRoute' => 'analytics',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('admin.nav_analytics') }}</span>
            <h1>{{ __('admin.analytics_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.analytics_sub_admin') }}</p>
        </div>
        @include('admin.analytics.partials.range-selector', [
            'range' => $range,
            'route' => route('admin.analytics.index'),
        ])
    </div>
@endsection

@section('content')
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
    </section>

    {{-- Marketing roomlyz.com --}}
    <section class="analytics-block">
        <h2 class="analytics-block__title">{{ __('admin.analytics_marketing_label') }}</h2>
        <div class="kpi-grid">
            @include('admin.analytics.partials.kpi', ['label' => __('admin.analytics_pageviews'), 'value' => $totalsMarketing['pageviews']])
            @include('admin.analytics.partials.kpi', ['label' => __('admin.analytics_uniques'), 'value' => $totalsMarketing['uniques']])
        </div>

        @if(! empty(array_filter(array_column($series, 'pageviews'))))
            <div class="chart-wrap">
                <canvas id="chartMarketing" height="80"></canvas>
            </div>
        @endif
    </section>

    {{-- Ranking de hoteles --}}
    <section class="analytics-block">
        <h2 class="analytics-block__title">{{ __('admin.analytics_ranking_hotels') }}</h2>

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
                                    <a href="{{ route('admin.analytics.hotel', $row['id']) }}" class="table__name">{{ $row['nombre'] }}</a>
                                    @if($row['domain'])<br><small style="color:var(--ink-soft)">{{ $row['domain'] }}</small>@endif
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
                                    <a href="{{ route('admin.analytics.hotel', $row['id']) }}" class="btn btn--secondary" style="padding:0.4rem 0.75rem;font-size:0.8rem">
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

    {{-- Chart.js (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    <script @nonce>
        (function () {
            var labels = @json(array_column($series, 'date'));
            var pageviews = @json(array_column($series, 'pageviews'));
            var uniques = @json(array_column($series, 'uniques'));

            var ctx = document.getElementById('chartMarketing');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Visitas', data: pageviews, borderColor: '#0e3a5f', backgroundColor: 'rgba(14,58,95,0.10)', fill: true, tension: 0.3 },
                        { label: 'Únicos',  data: uniques,   borderColor: '#c9a84c', backgroundColor: 'rgba(201,168,76,0.10)', fill: true, tension: 0.3 },
                    ]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        })();
    </script>
@endsection
