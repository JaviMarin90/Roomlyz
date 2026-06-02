@extends('hotel.layouts.app', [
    'title' => __('panel.an_title'),
    'currentRoute' => 'analytics',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.an_eyebrow') }}</span>
            <h1>{{ __('panel.an_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.an_subtitle') }}</p>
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
    @php
        $isPremium = ($hotel->plan_activo ?? null) === 'premium';
        $isTrial = ($hotel->estado ?? null) === 'demo';
        // Bloqueamos solo cuando NO es premium Y NO está en demo (trial puede mirar todo).
        $isLocked = ! $isPremium && ! $isTrial;
    @endphp

    @if($isLocked)
        {{-- ── BLOQUEO LIMPIO: plan basic sin demo activa ── --}}
        <style>
            .stats-lock { max-width: 620px; margin: 3rem auto; padding: 3rem 2.4rem; text-align: center; background: #fff; border: 1px solid var(--line, #e6e9ef); border-radius: 16px; box-shadow: 0 4px 18px rgba(14,58,95,.06); }
            .stats-lock__crown { width: 64px; height: 64px; margin: 0 auto 1.2rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: linear-gradient(135deg, rgba(245,180,0,.18) 0%, rgba(245,180,0,.06) 100%); }
            .stats-lock h2 { font-size: 1.55rem; color: var(--ink, #0e3a5f); margin: 0 0 .8rem; font-weight: 800; }
            .stats-lock p { color: var(--ink-soft, #6b7785); line-height: 1.6; margin: 0 auto 2rem; max-width: 44ch; }
            .stats-lock__perks { text-align: left; display: grid; gap: .65rem; max-width: 380px; margin: 0 auto 2rem; }
            .stats-lock__perks li { list-style: none; display: flex; gap: .65rem; align-items: flex-start; color: var(--ink, #0e3a5f); font-size: .95rem; }
            .stats-lock__perks svg { flex: none; color: #2d6a3f; margin-top: 2px; }
            .stats-lock .btn { padding: .95rem 1.7rem; font-weight: 700; }
        </style>
        <div class="stats-lock">
            <div class="stats-lock__crown">
                <svg width="40" height="40" viewBox="0 0 24 24">
                    <defs>
                        <linearGradient id="crwn-big" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#ffd766"/>
                            <stop offset="100%" stop-color="#d99404"/>
                        </linearGradient>
                    </defs>
                    <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#crwn-big)" stroke="#a06c00" stroke-width=".7" stroke-linejoin="round"/>
                    <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                    <circle cx="4.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                    <circle cx="12" cy="6" r="1.3" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                    <circle cx="19.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                    <circle cx="12" cy="19.3" r=".7" fill="#c83d3d"/>
                </svg>
            </div>
            <h2>{{ __('panel.an_lock_title') }}</h2>
            <p>{!! __('panel.an_lock_desc') !!}</p>
            <ul class="stats-lock__perks">
                <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> {{ __('panel.an_perk_visits') }}</li>
                <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> {{ __('panel.an_perk_clicks') }}</li>
                <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> {{ __('panel.an_perk_top_pages') }}</li>
                <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> {{ __('panel.an_perk_compare') }}</li>
                <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> {{ __('panel.an_perk_csv') }}</li>
            </ul>
            <a href="{{ route('hotel.billing.index') }}" class="btn btn--primary">{{ __('panel.an_upgrade_arrow') }}</a>
        </div>
    @else
        @if($isTrial)
            {{-- ── BANNER DEMO/TRIAL: ve todo, pero con aviso ── --}}
            <div style="margin: 0 0 1.5rem; padding: 1rem 1.4rem; background: linear-gradient(135deg, rgba(245,180,0,.10) 0%, rgba(245,180,0,.03) 100%); border: 1px solid rgba(245,180,0,.35); border-radius: 12px; display: flex; gap: .9rem; align-items: center; flex-wrap: wrap; justify-content: space-between">
                <div style="display:flex;align-items:center;gap:.7rem;min-width:0;flex:1">
                    <svg width="30" height="30" viewBox="0 0 24 24" style="flex:none">
                        <defs>
                            <linearGradient id="crwn-mid" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#ffd766"/>
                                <stop offset="100%" stop-color="#d99404"/>
                            </linearGradient>
                        </defs>
                        <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#crwn-mid)" stroke="#a06c00" stroke-width=".7" stroke-linejoin="round"/>
                        <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                        <circle cx="4.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                        <circle cx="12" cy="6" r="1.3" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                        <circle cx="19.5" cy="9.5" r="1.1" fill="#fff8dc" stroke="#a06c00" stroke-width=".4"/>
                        <circle cx="12" cy="19.3" r=".7" fill="#c83d3d"/>
                    </svg>
                    <div style="min-width:0">
                        <strong style="color:var(--ink,#0e3a5f);display:block">{{ __('panel.an_demo_title') }}</strong>
                        <span style="color:var(--ink-soft,#6b7785);font-size:.9rem">{{ __('panel.an_demo_desc') }}</span>
                    </div>
                </div>
                <a href="{{ route('hotel.billing.index') }}" class="btn btn--primary" style="white-space:nowrap">{{ __('panel.an_upgrade') }}</a>
            </div>
        @endif

        <div id="analytics-body" data-base-url="{{ route('hotel.analytics.index') }}">
            @include('admin.analytics.partials.detail-body')

            <div style="margin-top:1rem">
                <a href="{{ route('hotel.analytics.export', ['range' => $range]) }}"
                   class="btn btn--secondary" style="padding:0.5rem 0.9rem;font-size:0.85rem">
                    {{ __('panel.an_export_csv') }}
                </a>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
        @include('admin.analytics.partials.dashboard-js')
    @endif
@endsection
