@php
    $whatsapp = config('roomlyz.whatsapp');
    $variant = $variant ?? 'dark';      // 'dark' (final CTA navy) | 'light' (página contacto)
    $headingTag = $heading ?? ($variant === 'light' ? 'h1' : 'h2');
    $isThanks = request()->boolean('ok');
@endphp
<section class="final {{ $variant === 'light' ? 'final--light' : '' }}" id="contact-thanks">
    <div class="container">
        @if($isThanks)
            <div class="thanks">
                <svg class="thanks__icon" width="44" height="44" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <circle cx="12" cy="12" r="11"/>
                    <path d="M7 12.5l3.5 3.5L17 9"/>
                </svg>
                <h2 class="thanks__title">{{ __('marketing.final_form_thanks_title') }}</h2>
                <p class="thanks__text">{{ __('marketing.final_form_thanks_text') }}</p>
                @if($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode(__('marketing.whatsapp_preset_message')) }}"
                       target="_blank" rel="noopener" class="btn btn--primary thanks__cta">
                        {{ __('marketing.final_form_whatsapp_direct') }}
                    </a>
                @endif
            </div>
        @else
            <div class="final__grid">
                <div class="final__intro">
                    <span class="eyebrow">{{ $eyebrow ?? __('marketing.final_eyebrow') }}</span>
                    <{{ $headingTag }} class="final__h2">{{ $title ?? __('marketing.final_h2') }}</{{ $headingTag }}>
                    <p class="final__sub">{{ $subtitle ?? __('marketing.final_sub') }}</p>

                    @if($variant === 'light')
                        <ul class="contact-info">
                            <li>
                                <span class="contact-info__label">{{ __('marketing.contact_hours_label') }}</span>
                                <span class="contact-info__value">{{ __('marketing.contact_hours_value') }}</span>
                            </li>
                            <li>
                                <span class="contact-info__label">{{ __('marketing.contact_response_label') }}</span>
                                <span class="contact-info__value">{{ __('marketing.contact_response_value') }}</span>
                            </li>
                            <li>
                                <span class="contact-info__label">{{ __('marketing.contact_languages_label') }}</span>
                                <span class="contact-info__value">{{ __('marketing.contact_languages_value') }}</span>
                            </li>
                        </ul>
                    @endif
                </div>

                <form class="contact-form"
                      method="POST"
                      action="{{ url('/contact/send') }}"
                      data-whatsapp-number="{{ $whatsapp }}"
                      autocomplete="off">
                    @csrf
                    <input type="hidden" name="locale" value="{{ $currentLocale }}">

                    <label class="contact-form__field">
                        <span>{{ __('marketing.final_form_name') }}</span>
                        <input type="text" name="nombre" required maxlength="120">
                    </label>
                    <label class="contact-form__field">
                        <span>{{ __('marketing.final_form_hotel') }}</span>
                        <input type="text" name="hotel" required maxlength="120">
                    </label>
                    <label class="contact-form__field">
                        <span>{{ __('marketing.final_form_email') }}</span>
                        <input type="email" name="email" required maxlength="191">
                    </label>
                    <label class="contact-form__field">
                        <span>{{ __('marketing.final_form_message') }}</span>
                        <textarea name="mensaje" rows="3" maxlength="2000"></textarea>
                    </label>

                    <label class="contact-form__gdpr">
                        <input type="checkbox" name="gdpr" value="1" required>
                        <span>
                            {{ __('marketing.final_form_gdpr_pre') }}
                            <a href="{{ \App\Support\LocalizedUrl::to('privacy', $currentLocale) }}"
                               target="_blank" rel="noopener">{{ __('marketing.final_form_gdpr_link') }}</a>.
                        </span>
                    </label>

                    <button type="submit" class="btn btn--secondary contact-form__email">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.6" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-10 7L2 7"/>
                        </svg>
                        {{ __('marketing.final_form_submit_email') }}
                    </button>

                    <button type="button" class="btn contact-form__submit" data-whatsapp-trigger>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.5 3.5A11.86 11.86 0 0 0 12 0C5.4 0 0 5.4 0 12c0 2.12.55 4.18 1.6 6L0 24l6.16-1.61A11.93 11.93 0 0 0 12 24c6.6 0 12-5.4 12-12 0-3.18-1.24-6.18-3.5-8.5zM12 22a9.93 9.93 0 0 1-5.07-1.38l-.36-.22-3.66.96.98-3.57-.24-.37A9.96 9.96 0 0 1 2 12C2 6.48 6.48 2 12 2s10 4.48 10 10-4.48 10-10 10zm5.45-7.46c-.3-.15-1.78-.88-2.05-.98-.28-.1-.48-.15-.68.15-.2.3-.78.97-.95 1.17-.18.2-.35.22-.65.08-.3-.15-1.27-.47-2.41-1.49-.89-.79-1.49-1.77-1.66-2.07-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.64-.93-2.24-.24-.59-.49-.51-.68-.52l-.58-.01c-.2 0-.53.08-.8.38-.28.3-1.05 1.03-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.14 4.55.72.31 1.28.5 1.71.64.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.07-.13-.27-.2-.57-.35z"/>
                        </svg>
                        {{ __('marketing.final_form_submit_whatsapp') }}
                    </button>
                </form>
            </div>
        @endif
    </div>
</section>

@once
    @push('scripts')
    <script type="application/json" id="whatsapp-i18n">
        {!! json_encode([
            'empty_warn' => __('marketing.whatsapp_not_configured'),
            'template' => __('marketing.whatsapp_message_template'),
        ], JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script @nonce>
        // Botón WhatsApp: valida form nativo + abre wa.me con datos prerrellenados
        (function () {
            const i18nEl = document.getElementById('whatsapp-i18n');
            const i18n = i18nEl ? JSON.parse(i18nEl.textContent) : { empty_warn: 'WhatsApp', template: '' };

            document.querySelectorAll('[data-whatsapp-trigger]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const form = btn.closest('form');
                    if (!form) return;
                    if (!form.reportValidity()) return;

                    const number = form.getAttribute('data-whatsapp-number');
                    if (!number) {
                        alert(i18n.empty_warn);
                        return;
                    }

                    const fd = new FormData(form);
                    const nombre = (fd.get('nombre') || '').toString().trim();
                    const hotel = (fd.get('hotel') || '').toString().trim();
                    const email = (fd.get('email') || '').toString().trim();
                    const mensaje = (fd.get('mensaje') || '').toString().trim();

                    let text = (i18n.template || '')
                        .replace(':nombre', nombre)
                        .replace(':hotel', hotel)
                        .replace(':email', email);
                    if (mensaje) text += '\n\n' + mensaje;

                    window.open('https://wa.me/' + number + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
                });
            });
        })();
    </script>
    @endpush
@endonce
