@extends('admin.layouts.app', [
    'title' => 'Estadísticas · '.$hotel->nombre,
    'currentRoute' => 'analytics',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.analytics.index') }}" class="topbar__back">← {{ __('admin.nav_analytics') }}</a>
            <h1>{{ $hotel->nombre }}</h1>
            <p class="topbar__sub">{{ $hotel->dominio_custom ?: $hotel->dominio_demo ?? '' }}</p>
        </div>
        @include('admin.analytics.partials.range-selector', [
            'range' => $range,
            'route' => route('admin.analytics.hotel', $hotel),
        ])
    </div>
@endsection

@section('content')
    @include('admin.analytics.partials.detail-body', [
        'totals' => $totals,
        'conversion' => $conversion,
        'varPageviews' => $varPageviews,
        'varUniques' => $varUniques,
        'varBooking' => $varBooking,
        'series' => $series,
        'topCountries' => $topCountries,
        'topReferrers' => $topReferrers,
        'topPages' => $topPages,
        'devices' => $devices,
    ])
@endsection
