@extends('hotel.layouts.app', [
    'title' => 'Datos de facturación · Roomlyz',
    'currentRoute' => 'billing',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.billing.index') }}" class="topbar__back">← Suscripción</a>
            <h1>Datos de facturación</h1>
            <p class="topbar__sub">Estos datos aparecerán en todas tus facturas. Si tu empresa está en la UE y tiene VAT válido, se aplica la inversión del sujeto pasivo (exento IVA).</p>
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
            <h2 class="form-section__title">Datos fiscales</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="billing_name">Nombre fiscal / Razón social <span class="req">*</span></label>
                    <input id="billing_name" name="billing_name" type="text" required maxlength="191"
                           value="{{ old('billing_name', $hotel->billing_name) }}">
                    @error('billing_name')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="billing_address">Dirección <span class="req">*</span></label>
                    <input id="billing_address" name="billing_address" type="text" required maxlength="255"
                           value="{{ old('billing_address', $hotel->billing_address) }}">
                    @error('billing_address')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_city">Ciudad <span class="req">*</span></label>
                    <input id="billing_city" name="billing_city" type="text" required maxlength="100"
                           value="{{ old('billing_city', $hotel->billing_city) }}">
                    @error('billing_city')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_postal_code">Código postal <span class="req">*</span></label>
                    <input id="billing_postal_code" name="billing_postal_code" type="text" required maxlength="20"
                           value="{{ old('billing_postal_code', $hotel->billing_postal_code) }}">
                    @error('billing_postal_code')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_country">País (ISO 2) <span class="req">*</span></label>
                    <input id="billing_country" name="billing_country" type="text" required size="2" maxlength="2" minlength="2"
                           style="text-transform:uppercase"
                           value="{{ old('billing_country', $hotel->billing_country ?: $hotel->pais) }}">
                    <span class="field__hint">ES, IT, FR, DE, PT...</span>
                    @error('billing_country')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="billing_vat">Número de IVA/VAT</label>
                    <input id="billing_vat" name="billing_vat" type="text" maxlength="32"
                           placeholder="ESB12345678"
                           value="{{ old('billing_vat', $hotel->billing_vat) }}">
                    <span class="field__hint">Opcional. Si es VAT EU válido, exento IVA.</span>
                    @if($hotel->billing_vat && $hotel->billing_vat_checked_at)
                        @if($hotel->billing_vat_vies_valid)
                            <span class="field__hint" style="color:var(--success)">✓ Validado en VIES el {{ $hotel->billing_vat_checked_at->format('d/m/Y') }}</span>
                        @else
                            <span class="field__hint" style="color:var(--danger)">⚠ No validado por VIES (se aplicará IVA español)</span>
                        @endif
                    @endif
                    @error('billing_vat')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('hotel.billing.index') }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">Guardar datos</button>
        </div>
    </form>
@endsection
