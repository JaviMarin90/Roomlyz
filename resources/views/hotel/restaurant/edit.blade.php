@extends('hotel.layouts.app', [
    'title' => __('panel.rest_page_title'),
    'currentRoute' => 'restaurant',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.rest_eyebrow') }}</span>
            <h1>{{ __('panel.rest_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.rest_subtitle') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.restaurant.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <label class="check">
                <input type="checkbox" name="enabled" value="1" @checked($rest['enabled'] ?? false)>
                <span>{{ __('panel.rest_show_section') }}</span>
            </label>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">{{ __('panel.rest_data_title') }}</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="name">{{ __('panel.rest_name_label') }}</label>
                    <input id="name" name="name" type="text" maxlength="150"
                           value="{{ old('name', $rest['name'] ?? '') }}"
                           placeholder="{{ __('panel.rest_name_placeholder') }}">
                </div>
                <div class="field field--col-2">
                    <label for="description_html">{{ __('panel.rest_description_label') }}</label>
                    <textarea id="description_html" name="description_html" rows="5" maxlength="10000">{{ old('description_html', $rest['description_html'] ?? '') }}</textarea>
                </div>
                <div class="field">
                    <label for="schedule">{{ __('panel.rest_schedule_label') }}</label>
                    <input id="schedule" name="schedule" type="text" maxlength="300"
                           value="{{ old('schedule', $rest['schedule'] ?? '') }}"
                           placeholder="{{ __('panel.rest_schedule_placeholder') }}">
                </div>
                <div class="field">
                    <label for="photo">{{ __('panel.rest_photo_label') }}</label>
                    <input id="photo" name="photo" type="url" maxlength="500"
                           value="{{ old('photo', $rest['photo'] ?? '') }}">
                </div>
                <div class="field field--col-2">
                    <label>{{ __('panel.rest_services_label') }}</label>
                    @php
                        $services = $rest['services'] ?? [];
                        $serviceLabels = [
                            'Desayuno' => __('panel.rest_service_breakfast'),
                            'Comida'   => __('panel.rest_service_lunch'),
                            'Cena'     => __('panel.rest_service_dinner'),
                            'Snacks'   => __('panel.rest_service_snacks'),
                            'Bar'      => __('panel.rest_service_bar'),
                        ];
                    @endphp
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.5rem">
                        @foreach(['Desayuno', 'Comida', 'Cena', 'Snacks', 'Bar'] as $svc)
                            <label class="amenity-pick" style="min-width:140px">
                                <input type="checkbox" name="services[]" value="{{ $svc }}" @checked(in_array($svc, $services, true))>
                                <span class="amenity-pick__label">{{ $serviceLabels[$svc] ?? $svc }}</span>
                                <span class="amenity-pick__check">✓</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('panel.rest_submit') }}</button>
        </div>
    </form>
@endsection
