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
    <div id="analytics-body" data-base-url="{{ route('admin.analytics.index') }}">
        @include('admin.analytics.partials.index-body')
    </div>

    {{-- Chart.js (CDN) — se carga una sola vez --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    @include('admin.analytics.partials.dashboard-js')
@endsection
