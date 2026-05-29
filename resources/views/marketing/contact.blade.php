@extends('marketing.layouts.app', [
    'title' => __('marketing.contact_title'),
    'description' => __('marketing.contact_description'),
])

@php
    $whatsapp = config('roomlyz.whatsapp');
    $isThanks = request()->boolean('ok');
@endphp

@section('content')

    {{-- ───────────── HERO ───────────── --}}
    <section class="ctc-hero">
        <div class="container">
            <span class="eyebrow ctc-hero__eyebrow">{{ __('marketing.contact_eyebrow') }}</span>
            <h1 class="ctc-hero__h1">{{ __('marketing.contact_h1') }}</h1>
            <p class="ctc-hero__sub">{{ __('marketing.contact_sub') }}</p>

            <div class="ctc-hero__trust">
                <span class="ctc-trust"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> {{ __('marketing.contact_perks_1') }}</span>
                <span class="ctc-trust"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> Sin tarjeta · Sin compromiso</span>
            </div>
        </div>
    </section>

    @if($isThanks)
        {{-- ───────────── GRACIAS ───────────── --}}
        <section class="ctc-thanks">
            <div class="container">
                <div class="ctc-thanks__card">
                    <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="11"/><path d="M7 12.5l3.5 3.5L17 9"/>
                    </svg>
                    <h2>{{ __('marketing.final_form_thanks_title') }}</h2>
                    <p>{{ __('marketing.final_form_thanks_text') }}</p>
                    @if($whatsapp)
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode(__('marketing.whatsapp_preset_message')) }}"
                           target="_blank" rel="noopener" class="btn btn--primary">
                            {{ __('marketing.final_form_whatsapp_direct') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @else

        {{-- ───────────── PERKS: lo que te llevas en la prueba ───────────── --}}
        <section class="ctc-perks">
            <div class="container">
                <h2 class="ctc-perks__title">{{ __('marketing.contact_perks_title') }}</h2>
                <ul class="ctc-perks__list">
                    <li class="ctc-perk">
                        <span class="ctc-perk__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg></span>
                        <p>{{ __('marketing.contact_perks_1') }}</p>
                    </li>
                    <li class="ctc-perk">
                        <span class="ctc-perk__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg></span>
                        <p>{{ __('marketing.contact_perks_2') }}</p>
                    </li>
                    <li class="ctc-perk">
                        <span class="ctc-perk__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg></span>
                        <p>{{ __('marketing.contact_perks_3') }}</p>
                    </li>
                    <li class="ctc-perk">
                        <span class="ctc-perk__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg></span>
                        <p>{{ __('marketing.contact_perks_4') }}</p>
                    </li>
                    <li class="ctc-perk">
                        <span class="ctc-perk__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg></span>
                        <p>{{ __('marketing.contact_perks_5') }}</p>
                    </li>
                </ul>
            </div>
        </section>

        {{-- ───────────── FORM ───────────── --}}
        <section class="ctc-form-section" id="form">
            <div class="container">
                <div class="ctc-form-wrap">
                    <div class="ctc-form-intro">
                        <h2 class="ctc-form-intro__title">{{ __('marketing.contact_form_title') }}</h2>
                        <p class="ctc-form-intro__sub">{{ __('marketing.contact_form_sub') }}</p>

                        <ul class="ctc-info">
                            <li><strong>{{ __('marketing.contact_hours_label') }}</strong><span>{{ __('marketing.contact_hours_value') }}</span></li>
                            <li><strong>{{ __('marketing.contact_response_label') }}</strong><span>{{ __('marketing.contact_response_value') }}</span></li>
                            <li><strong>{{ __('marketing.contact_languages_label') }}</strong><span>{{ __('marketing.contact_languages_value') }}</span></li>
                        </ul>
                    </div>

                    <form class="ctc-form"
                          method="POST"
                          action="{{ url('/contact/send') }}"
                          data-whatsapp-number="{{ $whatsapp }}"
                          autocomplete="off">
                        @csrf
                        <input type="hidden" name="locale" value="{{ $currentLocale }}">

                        <label class="ctc-field">
                            <span>{{ __('marketing.final_form_name') }}</span>
                            <input type="text" name="nombre" required maxlength="120">
                        </label>
                        <label class="ctc-field">
                            <span>{{ __('marketing.final_form_hotel') }}</span>
                            <input type="text" name="hotel" required maxlength="120">
                        </label>
                        <label class="ctc-field">
                            <span>{{ __('marketing.final_form_email') }}</span>
                            <input type="email" name="email" required maxlength="191">
                        </label>
                        <label class="ctc-field">
                            <span>{{ __('marketing.final_form_message') }}</span>
                            <textarea name="mensaje" rows="3" maxlength="2000" placeholder="Web actual, tipo de alojamiento, dudas concretas…"></textarea>
                        </label>

                        <label class="ctc-gdpr">
                            <input type="checkbox" name="gdpr" value="1" required>
                            <span>
                                {{ __('marketing.final_form_gdpr_pre') }}
                                <a href="{{ \App\Support\LocalizedUrl::to('privacy', $currentLocale) }}"
                                   target="_blank" rel="noopener">{{ __('marketing.final_form_gdpr_link') }}</a>.
                            </span>
                        </label>

                        <button type="submit" class="ctc-submit">
                            {{ __('marketing.contact_form_submit_email') }} →
                        </button>

                        @if($whatsapp)
                            <button type="button" class="ctc-whatsapp" data-whatsapp-trigger>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M20.5 3.5A11.86 11.86 0 0 0 12 0C5.4 0 0 5.4 0 12c0 2.12.55 4.18 1.6 6L0 24l6.16-1.61A11.93 11.93 0 0 0 12 24c6.6 0 12-5.4 12-12 0-3.18-1.24-6.18-3.5-8.5zM12 22a9.93 9.93 0 0 1-5.07-1.38l-.36-.22-3.66.96.98-3.57-.24-.37A9.96 9.96 0 0 1 2 12C2 6.48 6.48 2 12 2s10 4.48 10 10-4.48 10-10 10z"/>
                                </svg>
                                {{ __('marketing.final_form_submit_whatsapp') }}
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </section>

        {{-- ───────────── FAQs / objeciones ───────────── --}}
        <section class="ctc-faqs">
            <div class="container">
                <h2 class="ctc-faqs__title">{{ __('marketing.contact_faqs_title') }}</h2>
                <div class="ctc-faqs__grid">
                    @for($i = 1; $i <= 5; $i++)
                        <details class="ctc-faq">
                            <summary>{{ __('marketing.contact_faq_'.$i.'_q') }}</summary>
                            <p>{{ __('marketing.contact_faq_'.$i.'_a') }}</p>
                        </details>
                    @endfor
                </div>
            </div>
        </section>

        {{-- ───────────── CTA final ───────────── --}}
        <section class="ctc-cta-after">
            <div class="container">
                <h2>{{ __('marketing.contact_cta_after_title') }}</h2>
                <p>{{ __('marketing.contact_cta_after_sub') }}</p>
                <a href="#form" class="btn btn--primary">{{ __('marketing.contact_form_submit_email') }} →</a>
            </div>
        </section>

    @endif

@endsection

@push('scripts')
<script type="application/json" id="whatsapp-i18n">
    {!! json_encode([
        'empty_warn' => __('marketing.whatsapp_not_configured'),
        'template' => __('marketing.whatsapp_message_template'),
    ], JSON_UNESCAPED_UNICODE) !!}
</script>
<script @nonce>
(function () {
    const i18nEl = document.getElementById('whatsapp-i18n');
    const i18n = i18nEl ? JSON.parse(i18nEl.textContent) : { empty_warn: 'WhatsApp', template: '' };
    document.querySelectorAll('[data-whatsapp-trigger]').forEach(btn => {
        btn.addEventListener('click', () => {
            const form = btn.closest('form');
            if (!form || !form.reportValidity()) return;
            const number = form.getAttribute('data-whatsapp-number');
            if (!number) { alert(i18n.empty_warn); return; }
            const fd = new FormData(form);
            let text = (i18n.template || '')
                .replace(':nombre', (fd.get('nombre') || '').toString().trim())
                .replace(':hotel', (fd.get('hotel') || '').toString().trim())
                .replace(':email', (fd.get('email') || '').toString().trim());
            const mensaje = (fd.get('mensaje') || '').toString().trim();
            if (mensaje) text += '\n\n' + mensaje;
            window.open('https://wa.me/' + number + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
        });
    });
})();
</script>
@endpush
