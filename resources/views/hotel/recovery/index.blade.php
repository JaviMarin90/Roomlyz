@extends('hotel.layouts.app', [
    'title' => __('panel.recov_page_title'),
    'currentRoute' => 'recovery',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.dashboard') }}" class="topbar__back">← {{ __('panel.recov_back_panel') }}</a>
            <h1>{{ __('panel.recov_topbar_title') }}</h1>
            <p class="topbar__sub">{{ __('panel.recov_topbar_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(request('status') === 'success')
        <div class="flash flash--success">{{ __('panel.recov_flash_success') }}</div>
    @endif
    @if(request('status') === 'cancel')
        <div class="flash flash--error">{{ __('panel.recov_flash_cancel') }}</div>
    @endif

    @if($paid)
        <div class="panel">
            <div class="panel__head">
                <h2>{{ __('panel.recov_paid_title') }}</h2>
                <span class="badge badge--activo">{{ __('panel.recov_paid_badge', ['date' => $hotel->recovery_offer_paid_at->format('d/m/Y')]) }}</span>
            </div>
            <p class="field__hint">
                {{ __('panel.recov_paid_intro') }} <strong>{{ $hotel->email_contacto ?? __('panel.recov_your_email') }}</strong>
                {{ __('panel.recov_paid_steps_before') }} <strong>{{ $hotel->dominio_demo }}</strong> {{ __('panel.recov_paid_steps_after') }}
            </p>
        </div>
    @else
        {{-- Cabecera de la oferta --}}
        <div class="recovery">
            <div class="recovery__header">
                <span class="recovery__eyebrow">{{ __('panel.recov_eyebrow') }}</span>
                <h2 class="recovery__h2">{{ __('panel.recov_offer_h2', ['domain' => $hotel->dominio_demo]) }}</h2>
                <p class="recovery__lead">
                    {{ __('panel.recov_offer_lead') }}
                </p>
                <div class="recovery__price">
                    <strong>{{ $price }}€</strong>
                    <span>{{ __('panel.recov_price_note') }}</span>
                </div>
            </div>

            <div class="recovery__what-includes">
                <h3>{{ __('panel.recov_includes_title') }}</h3>
                <ul>
                    <li>
                        <strong>{{ __('panel.recov_includes_1_title') }}</strong>
                        {{ __('panel.recov_includes_1_body') }}
                    </li>
                    <li>
                        <strong>{{ __('panel.recov_includes_2_title') }}</strong>
                        {{ __('panel.recov_includes_2_body') }}
                    </li>
                    <li>
                        <strong>{{ __('panel.recov_includes_3_title') }}</strong>
                        {{ __('panel.recov_includes_3_body') }}
                    </li>
                    <li>
                        <strong>{{ __('panel.recov_includes_4_title') }}</strong>
                        {{ __('panel.recov_includes_4_body') }}
                    </li>
                </ul>
            </div>

            {{-- Explicación honesta del precio --}}
            <div class="recovery__why-price">
                <h3>{{ __('panel.recov_why_price_title', ['price' => $price]) }}</h3>
                <p>
                    {{ __('panel.recov_why_price_intro') }}
                </p>
                <ul>
                    <li>{{ __('panel.recov_why_1_before') }} <strong>{{ $hotel->dominio_demo }}</strong> {{ __('panel.recov_why_1_after') }}</li>
                    <li>{{ __('panel.recov_why_2') }}</li>
                    <li>{{ __('panel.recov_why_3') }}</li>
                    <li>{{ __('panel.recov_why_4') }}</li>
                    <li>{{ __('panel.recov_why_5') }}</li>
                </ul>
                <p>
                    {{ __('panel.recov_why_outro') }}
                </p>
            </div>

            {{-- Comparativa con la suscripción --}}
            <div class="recovery__alt">
                <h3>{{ __('panel.recov_alt_title') }}</h3>
                <p>
                    {{ __('panel.recov_alt_before') }}
                    <a href="{{ route('hotel.billing.index') }}">{{ __('panel.recov_alt_link', ['price' => config('roomlyz.plans.basic.price')]) }}</a>
                    {{ __('panel.recov_alt_after') }}
                </p>
            </div>

            {{-- Botón de pago --}}
            <div class="recovery__action">
                <form method="POST" action="{{ route('hotel.recovery.checkout') }}">
                    @csrf
                    <button type="submit" class="btn btn--primary recovery__btn">
                        {{ __('panel.recov_cta_button', ['price' => $price]) }}
                    </button>
                </form>
                <p class="recovery__legal">
                    {{ __('panel.recov_legal_note') }}
                </p>
            </div>
        </div>
    @endif
@endsection
