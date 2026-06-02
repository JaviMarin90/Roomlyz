@extends('hotel.layouts.app', [
    'title' => __('panel.contidx_title', ['name' => $hotel->nombre]),
    'currentRoute' => 'contents',
])

@php
    // Mapa de bandera SVG por código de idioma
    $flagSvg = [
        'es' => '<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="3" height="2" fill="#c60b1e"/><rect y="0.5" width="3" height="1" fill="#ffc400"/></svg>',
        'it' => '<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="1" height="2" fill="#009246"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ce2b37"/></svg>',
        'fr' => '<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="1" height="2" fill="#002654"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ed2939"/></svg>',
        'de' => '<svg viewBox="0 0 5 3" preserveAspectRatio="xMidYMid slice"><rect width="5" height="1" fill="#000"/><rect y="1" width="5" height="1" fill="#dd0000"/><rect y="2" width="5" height="1" fill="#ffce00"/></svg>',
        'en' => '<svg viewBox="0 0 60 30" preserveAspectRatio="xMidYMid slice"><clipPath id="t"><path d="M30,15 h30 v15 z v15 h-30 z h-30 v-15 z v-15 h30 z"/></clipPath><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t)" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></svg>',
    ];
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.contidx_eyebrow') }}</span>
            <h1>{{ __('panel.contidx_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.contidx_subheading') }}</p>
        </div>
        @if($plan === 'basic')
            <div class="topbar__actions">
                <a href="{{ route('hotel.contents.setup') }}" class="btn btn--secondary">
                    {{ __('panel.contidx_change_languages') }}
                </a>
            </div>
        @endif
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <div class="lang-cards">
        @foreach($locales as $code => $locale)
            @php
                $content = $contents->get($code);
                $hasContent = $content !== null;
                $isPublished = $content && $content->publicado;
            @endphp
            <a href="{{ route('hotel.contents.edit', $code) }}" class="lang-card">
                <div class="lang-card__flag">{!! $flagSvg[$code] ?? '' !!}</div>
                <div class="lang-card__info">
                    <strong>{{ $locale['native'] }}</strong>
                    <span class="lang-card__code">{{ strtoupper($code) }}</span>
                </div>
                <div class="lang-card__status">
                    @if($isPublished)
                        <span class="badge badge--activo">{{ __('panel.contidx_status_published') }}</span>
                    @elseif($hasContent)
                        <span class="badge badge--demo">{{ __('panel.contidx_status_draft') }}</span>
                    @else
                        <span class="badge badge--mute">{{ __('panel.contidx_status_pending') }}</span>
                    @endif
                    @if($hasContent)
                        <span class="lang-card__time">{{ __('panel.contidx_updated', ['time' => $content->updated_at->diffForHumans()]) }}</span>
                    @endif
                </div>
                <svg class="lang-card__arrow" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M5 12h14M13 5l7 7-7 7"/>
                </svg>
            </a>
        @endforeach
    </div>

    @if($plan === 'basic')
        <div class="upsell">
            <div class="upsell__icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M5 12l14 0M13 5l7 7-7 7"/>
                </svg>
            </div>
            <div class="upsell__text">
                <strong>{{ __('panel.contidx_upsell_title') }}</strong>
                <span>{{ __('panel.contidx_upsell_text') }}</span>
            </div>
            <a href="{{ route('hotel.billing.index') }}" class="btn btn--secondary">{{ __('panel.contidx_upsell_cta') }}</a>
        </div>
    @endif
@endsection
