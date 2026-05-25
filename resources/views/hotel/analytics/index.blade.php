@extends('hotel.layouts.app', [
    'title' => 'Estadísticas · Roomlyz',
    'currentRoute' => 'analytics',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Estadísticas</span>
            <h1>Cómo va tu web</h1>
            <p class="topbar__sub">Visitas, conversiones y de dónde llegan tus huéspedes. Sin cookies, RGPD-friendly.</p>
        </div>
        <div class="range-selector">
            @foreach([7, 30, 90, 365] as $r)
                <a href="{{ route('hotel.analytics.index') }}?range={{ $r }}"
                   class="range-selector__btn {{ $range === $r ? 'is-active' : '' }}">
                    {{ __('admin.analytics_range_'.$r) }}
                </a>
            @endforeach
        </div>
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
