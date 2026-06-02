@extends('admin.layouts.app', [
    'title' => __('admin.dashboard_title'),
    'currentRoute' => 'dashboard',
])

@php
    $admin = auth('admin')->user();
@endphp

@section('topbar')
    <span class="eyebrow">{{ __('admin.nav_dashboard') }}</span>
    <h1>{{ __('admin.dashboard_welcome', ['name' => $admin?->nombre ?? '']) }}</h1>
    <p class="topbar__sub">{{ __('admin.dashboard_subtitle') }}</p>
@endsection

@section('content')

    <style>
        .kpi--accent { border-left: 3px solid var(--accent, #c9a84c); background: linear-gradient(180deg, rgba(201,168,76,0.06), transparent); }
        .kpi--accent .kpi__value { color: var(--ink, #0e3a5f); }
        .kpis + .kpis { margin-top: 0.75rem; }
        .kpi__change { display:block; margin-top:4px; font-size:.78rem; font-weight:600 }
    </style>

    @php
        $renderChange = function ($var) {
            if (! $var || ! ($var['has_data'] ?? false)) return '<span class="kpi__change" style="color:#9aa3b0">Sin datos mes anterior</span>';
            $sign = $var['sign']; $pct = $var['pct']; $color = $var['color'];
            return '<span class="kpi__change" style="color:'.$color.'">'.$sign.$pct.'% que el mes anterior</span>';
        };
    @endphp

    {{-- KPIs de negocio (ganancias y conversión) --}}
    <div class="kpis">
        <div class="kpi kpi--accent">
            <span class="kpi__label">{{ __('admin.kpi_mrr') }}</span>
            <span class="kpi__value"><strong>{{ number_format($kpis['mrr'], 0, ',', '.') }}€</strong></span>
            <span class="kpi__hint">Ingresos recurrentes / mes</span>
            {!! $renderChange($variations['mrr'] ?? null) !!}
        </div>
        <div class="kpi kpi--accent">
            <span class="kpi__label">Conversiones este mes</span>
            <span class="kpi__value"><strong>{{ number_format($kpis['conversions_month'], 0, ',', '.') }}</strong></span>
            <span class="kpi__hint">Hoteles que se han suscrito por primera vez este mes</span>
            {!! $renderChange($variations['conversions'] ?? null) !!}
        </div>
        <div class="kpi kpi--accent">
            <span class="kpi__label">Cancelaciones este mes</span>
            <span class="kpi__value"><strong>{{ number_format($kpis['cancelations_month'] ?? 0, 0, ',', '.') }}</strong></span>
            <span class="kpi__hint">Suscripciones que han pedido cancelar este mes</span>
            {!! $renderChange($variations['cancelations'] ?? null) !!}
        </div>
        <div class="kpi">
            <span class="kpi__label">Webs en básico</span>
            <span class="kpi__value">{{ $kpis['hotels_basic'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">Webs en premium</span>
            <span class="kpi__value">{{ $kpis['hotels_premium'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">Dominios recuperados</span>
            <span class="kpi__value">{{ $kpis['domains_recovered'] }}</span>
        </div>
    </div>

    {{-- KPIs de hoteles --}}
    <div class="kpis">
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_hotels_total') }}</span>
            <span class="kpi__value">{{ $kpis['hotels_total'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_hotels_active') }}</span>
            <span class="kpi__value"><strong>{{ $kpis['hotels_active'] }}</strong></span>
        </div>
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_hotels_demo') }}</span>
            <span class="kpi__value">{{ $kpis['hotels_demo'] }}</span>
        </div>
        <div class="kpi">
            <span class="kpi__label">{{ __('admin.kpi_demos_expiring') }}</span>
            <span class="kpi__value">{{ $kpis['demos_expiring'] }}</span>
            <span class="kpi__hint">Próximos 7 días</span>
        </div>
    </div>

    {{-- Gráfica visión global últimos 30 días --}}
    <div class="panel">
        <div class="panel__head" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
            <h2>Visitas · últimos 30 días <small style="color:var(--ink-soft);font-weight:500">todos los hoteles</small></h2>
            <a href="{{ route('admin.analytics.index') }}" class="btn btn--primary" style="color:#fff">
                Ver estadísticas detalladas →
            </a>
        </div>
        @if(! empty(array_filter(array_column($series, 'pageviews'))))
            <div class="chart-wrap"><canvas id="chartDash" height="80"></canvas></div>
        @else
            <p class="audit-empty">Aún no hay visitas registradas en los últimos 30 días.</p>
        @endif
    </div>

    {{-- Acciones rápidas --}}
    <div class="panel">
        <div class="panel__head">
            <h2>{{ __('admin.quick_actions') }}</h2>
        </div>
        <div class="quick-actions">
            <a href="{{ route('admin.hotels.create') }}" class="quick-action">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                {{ __('admin.quick_add_hotel') }}
            </a>
            <a href="{{ route('admin.hotels.index') }}" class="quick-action">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 21V8l9-5 9 5v13"/><path d="M9 21V12h6v9"/>
                </svg>
                {{ __('admin.quick_view_hotels') }}
            </a>
            <a href="{{ route('admin.analytics.index') }}" class="quick-action">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 3v18h18"/><path d="M7 15l3-4 3 2 4-6"/>
                </svg>
                Ver estadísticas
            </a>
            <a href="{{ route('admin.audit.index') }}" class="quick-action">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                {{ __('admin.quick_audit') }}
            </a>
        </div>
    </div>

    {{-- Audit reciente --}}
    <div class="panel">
        <div class="panel__head">
            <h2>{{ __('admin.recent_actions') }}</h2>
        </div>
        @if($recent->count() === 0)
            <p class="audit-empty">{{ __('admin.recent_actions_empty') }}</p>
        @else
            <ul class="audit-list">
                @foreach($recent as $entry)
                    <li>
                        <span class="audit-action">{{ $entry->accion }}</span>
                        <span class="audit-meta">
                            {{ $entry->user_type }}{{ $entry->ip ? ' · '.$entry->ip : '' }}
                        </span>
                        <span class="audit-date">{{ $entry->created_at?->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Gráfica: datos + Chart.js --}}
    @php
        $chartDash = [
            'labels' => array_map(fn ($r) => \Illuminate\Support\Carbon::parse($r['date'])->format('d/m'), $series),
            'pageviews' => array_column($series, 'pageviews'),
            'uniques' => array_column($series, 'uniques'),
            'bookingClicks' => array_column($series, 'booking_clicks'),
        ];
    @endphp
    <script type="application/json" id="chart-data-dash">{!! json_encode($chartDash) !!}</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    <script @nonce>
    (function () {
        function readJson(id) { var el = document.getElementById(id); if (!el) return null; try { return JSON.parse(el.textContent); } catch (e) { return null; } }
        function init() {
            var d = readJson('chart-data-dash'); var c = document.getElementById('chartDash');
            if (!d || !c || !d.labels || !d.labels.length || typeof Chart === 'undefined') return;
            new Chart(c, {
                type: 'line',
                data: { labels: d.labels, datasets: [
                    { label: 'Visitas', data: d.pageviews, borderColor: '#0e3a5f', backgroundColor: 'rgba(14,58,95,0.10)', fill: true, tension: 0.3 },
                    { label: 'Únicos', data: d.uniques, borderColor: '#c9a84c', backgroundColor: 'rgba(201,168,76,0.10)', fill: true, tension: 0.3 },
                    { label: 'Clics Booking', data: d.bookingClicks, borderColor: '#2d6a3f', backgroundColor: 'rgba(45,106,63,0.10)', fill: false, tension: 0.3 },
                ] },
                options: { responsive: true, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
            });
        }
        if (typeof Chart !== 'undefined') { init(); } else { window.addEventListener('load', init); }
    })();
    </script>

@endsection
