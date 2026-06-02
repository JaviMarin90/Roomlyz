@extends('hotel.layouts.app', [
    'title' => __('panel.miweb_title'),
    'currentRoute' => 'mi-web',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ $hotel->nombre }}</span>
            <h1>{{ __('panel.miweb_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.miweb_subtitle', ['domain' => $hotel->dominio_custom ?: $hotel->dominio_demo]) }}</p>
        </div>
        @if($hotel->dominio_custom || $hotel->dominio_demo)
            <a href="https://{{ $hotel->dominio_custom ?: $hotel->dominio_demo }}" target="_blank" rel="noopener" class="btn btn--secondary">
                {{ __('panel.miweb_view_site') }} →
            </a>
        @endif
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <p class="field__hint" style="margin-bottom:1.5rem">
        {{ __('panel.miweb_review_hint') }}
    </p>

    <div class="hub-grid">
        <a href="{{ route('hotel.editor.show') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M4 4h16v16H4z"/><path d="M4 9h16M9 4v16"/>
                </svg>
            </div>
            <h3>{{ __('panel.miweb_card_texts_title') }}</h3>
            <p>{{ __('panel.miweb_card_texts_desc') }}</p>
        </a>

        <a href="{{ route('hotel.rooms.index') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 18V8h10a4 4 0 0 1 4 4v6"/><path d="M3 14h18"/>
                </svg>
            </div>
            <h3>{{ __('panel.miweb_card_rooms_title') }}</h3>
            <p>{{ __('panel.miweb_card_rooms_desc') }}</p>
        </a>

        <a href="{{ route('hotel.amenities.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </div>
            <h3>{{ __('panel.miweb_card_amenities_title') }}</h3>
            <p>{{ __('panel.miweb_card_amenities_desc') }}</p>
        </a>

        <a href="{{ route('hotel.gallery.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/>
                </svg>
            </div>
            <h3>{{ __('panel.miweb_card_gallery_title') }}</h3>
            <p>{{ __('panel.miweb_card_gallery_desc') }}</p>
        </a>

        <a href="{{ route('hotel.restaurant.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 2v7a3 3 0 0 0 6 0V2M6 9v13M16 2c0 5 1 7 5 8v12M16 2v10"/>
                </svg>
            </div>
            <h3>{{ __('panel.miweb_card_restaurant_title') }}</h3>
            <p>{{ __('panel.miweb_card_restaurant_desc') }}</p>
        </a>

        <a href="{{ route('hotel.languages.edit') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>
                </svg>
            </div>
            <h3>{{ __('panel.miweb_card_languages_title') }}</h3>
            <p>{{ __('panel.miweb_card_languages_desc') }}</p>
        </a>

        <a href="{{ route('hotel.analytics.index') }}" class="hub-card">
            <div class="hub-card__icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/>
                </svg>
            </div>
            <h3>{{ __('panel.miweb_card_analytics_title') }}</h3>
            <p>{{ __('panel.miweb_card_analytics_desc') }}</p>
        </a>
    </div>
@endsection
