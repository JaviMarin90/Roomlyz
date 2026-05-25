@extends('admin.layouts.app', [
    'title' => __('admin.settings_title'),
    'currentRoute' => 'settings',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('admin.nav_settings') }}</span>
            <h1>{{ __('admin.settings_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.settings_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="form" novalidate>
        @csrf
        @method('PUT')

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

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('admin.settings_save') }}</button>
        </div>
    </form>
@endsection
