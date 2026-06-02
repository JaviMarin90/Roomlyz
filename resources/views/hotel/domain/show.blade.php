@extends('hotel.layouts.app', [
    'title' => __('panel.domain_page_title'),
    'currentRoute' => 'domain',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.dashboard') }}" class="topbar__back">← {{ __('panel.domain_back_to_panel') }}</a>
            <h1>{{ __('panel.domain_topbar_title') }}</h1>
            <p class="topbar__sub">{{ __('panel.domain_topbar_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(request('status') === 'success')
        <div class="flash flash--success">{{ __('panel.domain_flash_success') }}</div>
    @endif
    @if(request('status') === 'cancel')
        <div class="flash flash--error">{{ __('panel.domain_flash_cancel') }}</div>
    @endif

    @if($alreadyPaid)
        <div class="panel">
            <div class="panel__head">
                <h2>{{ __('panel.domain_already_paid_title') }}</h2>
                <span class="badge badge--activo">{{ __('panel.domain_paid_badge') }}</span>
            </div>
            <p style="margin:0;color:var(--ink-soft)">
                {!! __('panel.domain_already_paid_text', ['domain' => '<strong>'.e($hotel->dominio_demo).'</strong>']) !!}
            </p>
        </div>
    @else
        <div class="recovery">
            <div class="recovery__header">
                <span class="recovery__eyebrow">{{ __('panel.domain_eyebrow') }}</span>
                <h2 class="recovery__h2">{{ __('panel.domain_buy_heading', ['domain' => $hotel->dominio_demo]) }}</h2>
                <p class="recovery__lead">
                    {!! __('panel.domain_lead', ['price' => '<strong>'.e($price).'€ '.__('panel.domain_vat_incl_short').'</strong>']) !!}
                </p>
                <div class="recovery__price">
                    <strong>{{ $price }}€</strong>
                    <span>{{ __('panel.domain_one_payment_caption') }}</span>
                </div>
            </div>

            <div class="recovery__what-includes">
                <h3>{{ __('panel.domain_includes_title') }}</h3>
                <ul>
                    <li><strong>{{ __('panel.domain_include_transfer_strong') }}</strong> {{ __('panel.domain_include_transfer_text') }}</li>
                    <li><strong>{{ __('panel.domain_include_no_commitment_strong') }}</strong> {{ __('panel.domain_include_no_commitment_text') }}</li>
                    <li><strong>{{ __('panel.domain_include_keep_plan_strong') }}</strong> {{ __('panel.domain_include_keep_plan_text') }}</li>
                    <li><strong>{{ __('panel.domain_include_cancel_strong') }}</strong> {{ __('panel.domain_include_cancel_text') }}</li>
                </ul>
            </div>

            <div class="recovery__action">
                <form method="POST" action="{{ route('hotel.domain.checkout') }}">
                    @csrf
                    <button type="submit" class="btn btn--primary recovery__btn">
                        {{ __('panel.domain_buy_button', ['price' => $price]) }}
                    </button>
                </form>
                <p class="recovery__legal">
                    {{ __('panel.domain_legal_note') }}
                </p>
            </div>
        </div>
    @endif
@endsection
