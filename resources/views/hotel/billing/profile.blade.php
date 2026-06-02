@extends('hotel.layouts.app', [
    'title' => __('panel.billprof_title'),
    'currentRoute' => 'billing',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.billing.index') }}" class="topbar__back">← {{ __('panel.billprof_back_subscription') }}</a>
            <h1>{{ __('panel.billprof_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.billprof_subtitle') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.billing.profile.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">{{ __('panel.billprof_fiscal_data') }}</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="billing_name">{{ __('panel.billprof_legal_name') }} <span class="req">*</span></label>
                    <input id="billing_name" name="billing_name" type="text" required maxlength="191"
                           value="{{ old('billing_name', $hotel->billing_name) }}">
                    @error('billing_name')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="billing_address">{{ __('panel.billprof_address') }} <span class="req">*</span></label>
                    <input id="billing_address" name="billing_address" type="text" required maxlength="255"
                           value="{{ old('billing_address', $hotel->billing_address) }}">
                    @error('billing_address')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_city">{{ __('panel.billprof_city') }} <span class="req">*</span></label>
                    <input id="billing_city" name="billing_city" type="text" required maxlength="100"
                           value="{{ old('billing_city', $hotel->billing_city) }}">
                    @error('billing_city')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_postal_code">{{ __('panel.billprof_postal_code') }} <span class="req">*</span></label>
                    <input id="billing_postal_code" name="billing_postal_code" type="text" required maxlength="20"
                           value="{{ old('billing_postal_code', $hotel->billing_postal_code) }}">
                    @error('billing_postal_code')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_country">{{ __('panel.billprof_country') }} <span class="req">*</span></label>
                    <input id="billing_country" name="billing_country" type="text" required size="2" maxlength="2" minlength="2"
                           style="text-transform:uppercase"
                           value="{{ old('billing_country', $hotel->billing_country ?: $hotel->pais) }}">
                    <span class="field__hint">{{ __('panel.billprof_country_hint') }}</span>
                    @error('billing_country')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_vat">{{ __('panel.billprof_vat_number') }}</label>
                    <input id="billing_vat" name="billing_vat" type="text" maxlength="32"
                           placeholder="ESB12345678"
                           value="{{ old('billing_vat', $hotel->billing_vat) }}">
                    <span class="field__hint">{{ __('panel.billprof_vat_hint') }}</span>
                    @if($hotel->billing_vat && $hotel->billing_vat_checked_at)
                        @if($hotel->billing_vat_vies_valid)
                            <span class="field__hint" style="color:var(--success)">{{ __('panel.billprof_vat_validated', ['date' => $hotel->billing_vat_checked_at->format('d/m/Y')]) }}</span>
                        @else
                            <span class="field__hint" style="color:var(--danger)">{{ __('panel.billprof_vat_not_validated') }}</span>
                        @endif
                    @endif
                    @error('billing_vat')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('hotel.billing.index') }}" class="btn btn--ghost">{{ __('panel.billprof_cancel') }}</a>
            <button type="submit" class="btn btn--primary">{{ __('panel.billprof_save') }}</button>
        </div>
    </form>
@endsection
