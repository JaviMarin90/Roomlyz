@extends('admin.layouts.app', [
    'title' => __('admin.settings_title'),
    'currentRoute' => 'settings',
])

@section('topbar')
    <div class="topbar__row" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
        <div>
            <span class="eyebrow">{{ __('admin.nav_settings') }}</span>
            <h1>{{ __('admin.settings_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.settings_sub') }}</p>
        </div>
        <a href="{{ route('admin.settings.email') }}" class="btn btn--secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="vertical-align:-3px;margin-right:.35rem"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
            Diagnóstico de email
        </a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="form" novalidate enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- ─────── Tracking / Booking afiliados ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.settings_section_tracking') }}</h2>
            <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.settings_section_tracking_hint') }}</p>

            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="booking_affiliate_id">{{ __('admin.settings_aid_label') }}</label>
                    <input id="booking_affiliate_id" name="booking_affiliate_id" type="text" maxlength="20"
                           placeholder="1234567"
                           value="{{ old('booking_affiliate_id', $values['booking_affiliate_id']) }}">
                    <span class="field__hint">{{ __('admin.settings_aid_hint') }}</span>
                    @error('booking_affiliate_id')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- ─────── Homepage — Hotel demo ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">🏨 Hotel demo de la homepage</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                Configura el caso de éxito que sale en roomlyz.com. La imagen, el nombre, la URL y las valoraciones son editables.
            </p>

            <div class="form-grid">
                <div class="field">
                    <label for="home_demo_hotel_name">Nombre del hotel demo</label>
                    <input id="home_demo_hotel_name" name="home_demo_hotel_name" type="text" maxlength="120"
                           value="{{ old('home_demo_hotel_name', $values['home_demo_hotel_name']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_url">URL pública del hotel demo (clicable)</label>
                    <input id="home_demo_hotel_url" name="home_demo_hotel_url" type="url" maxlength="255"
                           placeholder="https://acquazzurraholidays.com"
                           value="{{ old('home_demo_hotel_url', $values['home_demo_hotel_url']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_rating">Valoración Booking (ej: 8.8)</label>
                    <input id="home_demo_hotel_rating" name="home_demo_hotel_rating" type="text" maxlength="8"
                           value="{{ old('home_demo_hotel_rating', $values['home_demo_hotel_rating']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_rooms">Nº habitaciones</label>
                    <input id="home_demo_hotel_rooms" name="home_demo_hotel_rooms" type="text" maxlength="16"
                           value="{{ old('home_demo_hotel_rooms', $values['home_demo_hotel_rooms']) }}">
                </div>

                <div class="field">
                    <label for="home_demo_hotel_reviews">Nº reseñas</label>
                    <input id="home_demo_hotel_reviews" name="home_demo_hotel_reviews" type="text" maxlength="16"
                           value="{{ old('home_demo_hotel_reviews', $values['home_demo_hotel_reviews']) }}">
                </div>

                <div class="field field--col-2">
                    <label for="home_demo_hotel_image_upload">Imagen del hotel demo (JPG/PNG/WebP, máx 5MB)</label>
                    <input id="home_demo_hotel_image_upload" name="home_demo_hotel_image_upload" type="file" accept="image/jpeg,image/png,image/webp">
                    @if($values['home_demo_hotel_image'])
                        <p style="margin-top:0.5rem;font-size:0.85rem;color:var(--ink-mute)">
                            Actual: <a href="{{ $values['home_demo_hotel_image'] }}" target="_blank">{{ $values['home_demo_hotel_image'] }}</a>
                        </p>
                    @else
                        <p style="margin-top:0.5rem;font-size:0.85rem;color:var(--ink-mute)">
                            Si no subes nada, se usa la imagen actual de Unsplash.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ─────── Demos clicables Basic/Premium ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">🎯 Demos públicas de los planes</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                URLs que se enlazan desde los botones "Ver demo de plan…" en la homepage. Mete enlaces a webs reales que ejemplifiquen cada plan.
            </p>
            <div class="form-grid">
                <div class="field">
                    <label for="home_demo_basic_url">URL demo plan Basic</label>
                    <input id="home_demo_basic_url" name="home_demo_basic_url" type="url" maxlength="255"
                           placeholder="https://demo-basic.roomlyz.com"
                           value="{{ old('home_demo_basic_url', $values['home_demo_basic_url']) }}">
                </div>
                <div class="field">
                    <label for="home_demo_premium_url">URL demo plan Premium</label>
                    <input id="home_demo_premium_url" name="home_demo_premium_url" type="url" maxlength="255"
                           placeholder="https://acquazzurraholidays.com"
                           value="{{ old('home_demo_premium_url', $values['home_demo_premium_url']) }}">
                </div>
            </div>
        </div>

        {{-- ─────── Contador y WhatsApp ─────── --}}
        <div class="form-section">
            <h2 class="form-section__title">📊 Contador y contacto</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="home_hotel_counter_base">Base del contador de hoteles</label>
                    <input id="home_hotel_counter_base" name="home_hotel_counter_base" type="number" min="0" max="99999"
                           value="{{ old('home_hotel_counter_base', $values['home_hotel_counter_base']) }}">
                    <span class="field__hint">Se suma a los hoteles activos reales. Pon 143 para empezar.</span>
                </div>

                <div class="field">
                    <label for="home_whatsapp_number">WhatsApp (sin espacios, con prefijo)</label>
                    <input id="home_whatsapp_number" name="home_whatsapp_number" type="text" maxlength="32"
                           placeholder="34868048819"
                           value="{{ old('home_whatsapp_number', $values['home_whatsapp_number']) }}">
                    <span class="field__hint">El número al que se enlaza el botón WhatsApp del homepage.</span>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('admin.settings_save') }}</button>
        </div>
    </form>
@endsection
