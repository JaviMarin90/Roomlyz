{{-- Campos del form de hotel. Compartido por create.blade y edit.blade. --}}

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_basic') }}</h2>

    <div class="form-grid">
        <div class="field field--col-2">
            <label for="nombre">{{ __('admin.hotel_f_nombre') }} <span class="req">*</span></label>
            <input id="nombre" name="nombre" type="text" required maxlength="150"
                   value="{{ old('nombre', $hotel->nombre) }}">
            @error('nombre')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="slug">{{ __('admin.hotel_f_slug') }} <span class="req">*</span></label>
            <input id="slug" name="slug" type="text" required maxlength="60"
                   pattern="^[a-z0-9]+(-[a-z0-9]+)*$"
                   value="{{ old('slug', $hotel->slug) }}">
            <span class="field__hint">{{ __('admin.hotel_f_slug_hint') }}</span>
            @error('slug')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="email_contacto">{{ __('admin.hotel_f_email') }}</label>
            <input id="email_contacto" name="email_contacto" type="email" maxlength="255"
                   value="{{ old('email_contacto', $hotel->email_contacto) }}">
            @error('email_contacto')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="telefono">{{ __('admin.hotel_f_telefono') }}</label>
            <input id="telefono" name="telefono" type="text" maxlength="40"
                   value="{{ old('telefono', $hotel->telefono) }}">
            @error('telefono')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_domains') }}</h2>

    <div class="form-grid">
        <div class="field">
            <label for="dominio_original">{{ __('admin.hotel_f_dominio_original') }}</label>
            <input id="dominio_original" name="dominio_original" type="text" maxlength="255"
                   placeholder="hotelvistamar.com"
                   value="{{ old('dominio_original', $hotel->dominio_original) }}">
            <span class="field__hint">{{ __('admin.hotel_f_dominio_original_hint') }}</span>
            @error('dominio_original')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="dominio_demo">{{ __('admin.hotel_f_dominio_demo') }}</label>
            <input id="dominio_demo" name="dominio_demo" type="text" maxlength="255"
                   placeholder="acquazzurraholidays.com"
                   value="{{ old('dominio_demo', $hotel->dominio_demo) }}">
            <span class="field__hint">{{ __('admin.hotel_f_dominio_demo_hint') }}</span>
            @error('dominio_demo')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field field--col-2">
            <label for="dominio_custom">{{ __('admin.hotel_f_dominio_custom') }}</label>
            <input id="dominio_custom" name="dominio_custom" type="text" maxlength="255"
                   placeholder="hotelvistamar.com"
                   value="{{ old('dominio_custom', $hotel->dominio_custom) }}">
            <span class="field__hint">{{ __('admin.hotel_f_dominio_custom_hint') }}</span>
            @error('dominio_custom')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_plan') }}</h2>

    <div class="form-grid">
        <div class="field">
            <label for="plan_activo">{{ __('admin.hotel_f_plan') }} <span class="req">*</span></label>
            <select id="plan_activo" name="plan_activo" required>
                <option value="none" @selected(old('plan_activo', $hotel->plan_activo) === 'none')>
                    {{ __('admin.plan_none') }}
                </option>
                @foreach(['basic','premium'] as $plan)
                    <option value="{{ $plan }}" @selected(old('plan_activo', $hotel->plan_activo) === $plan)>
                        {{ config('roomlyz.plans.'.$plan.'.name') }} · {{ config('roomlyz.plans.'.$plan.'.price') }}€/mes
                    </option>
                @endforeach
            </select>
            @error('plan_activo')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="estado">{{ __('admin.hotel_f_estado') }} <span class="req">*</span></label>
            <select id="estado" name="estado" required>
                @foreach(['demo','activo','suspendido','inactivo'] as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', $hotel->estado) === $estado)>
                        {{ __('admin.hotel_status_'.$estado) }}
                    </option>
                @endforeach
            </select>
            @error('estado')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="demo_expires_at">{{ __('admin.hotel_f_demo_expires') }}</label>
            <input id="demo_expires_at" name="demo_expires_at" type="date"
                   value="{{ old('demo_expires_at', $hotel->demo_expires_at?->format('Y-m-d')) }}">
            <span class="field__hint">{{ __('admin.hotel_f_demo_expires_hint') }}</span>
            @error('demo_expires_at')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_meta') }}</h2>

    <div class="form-grid">
        <div class="field">
            <label for="idioma_default">{{ __('admin.hotel_f_idioma') }} <span class="req">*</span></label>
            <select id="idioma_default" name="idioma_default" required>
                @foreach(config('roomlyz.locales') as $code => $locale)
                    <option value="{{ $code }}" @selected(old('idioma_default', $hotel->idioma_default) === $code)>
                        {{ $locale['native'] }}
                    </option>
                @endforeach
            </select>
            @error('idioma_default')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="pais">{{ __('admin.hotel_f_pais') }} <span class="req">*</span></label>
            <input id="pais" name="pais" type="text" maxlength="2" minlength="2" required
                   value="{{ old('pais', $hotel->pais) }}" style="text-transform:uppercase">
            @error('pais')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.recovery_admin_section') }}</h2>
    <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.recovery_admin_hint') }}</p>

    <label class="check">
        <input type="checkbox" name="recovery_offer_enabled" value="1"
               @checked(old('recovery_offer_enabled', $hotel->recovery_offer_enabled))>
        <span>{{ __('admin.recovery_admin_enabled') }}</span>
    </label>

    @if($hotel->recovery_offer_paid_at)
        <p class="field__hint" style="margin-top:0.8rem;color:var(--success);font-weight:600">
            ✓ {{ __('admin.recovery_admin_paid', ['date' => $hotel->recovery_offer_paid_at->format('d/m/Y H:i')]) }}
        </p>
    @endif
</div>

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.tracking_section_title') }}</h2>
    <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.tracking_section_hint') }}</p>

    <div class="form-grid">
        <div class="field">
            <label for="booking_affiliate_id">{{ __('admin.tracking_aid_label') }}</label>
            <input id="booking_affiliate_id" name="booking_affiliate_id" type="text" maxlength="20"
                   placeholder="1234567"
                   value="{{ old('booking_affiliate_id', $hotel->booking_affiliate_id) }}">
            <span class="field__hint">{{ __('admin.tracking_aid_hint') }}</span>
            @error('booking_affiliate_id')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.outreach_section_title') }}</h2>
    <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.outreach_section_hint') }}</p>

    <div class="form-grid">
        <div class="field">
            <label for="outreach_status">{{ __('admin.outreach_label') }}</label>
            <select id="outreach_status" name="outreach_status">
                @foreach(['sin_contactar','email_enviado','whatsapp_enviado','demo_activa','negociando','cliente','descartado'] as $st)
                    <option value="{{ $st }}" @selected(old('outreach_status', $hotel->outreach_status ?? 'sin_contactar') === $st)>
                        {{ __('admin.outreach_status_'.$st) }}
                    </option>
                @endforeach
            </select>
            @error('outreach_status')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="last_contact_at">{{ __('admin.outreach_last_contact') }}</label>
            <input id="last_contact_at" name="last_contact_at" type="date"
                   value="{{ old('last_contact_at', $hotel->last_contact_at?->format('Y-m-d')) }}">
            @error('last_contact_at')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="contact_email">{{ __('admin.outreach_contact_email') }}</label>
            <input id="contact_email" name="contact_email" type="email" maxlength="255"
                   placeholder="info@hotel.com"
                   value="{{ old('contact_email', $hotel->contact_email) }}">
            @error('contact_email')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="contact_phone">{{ __('admin.outreach_contact_phone') }}</label>
            <input id="contact_phone" name="contact_phone" type="text" maxlength="40"
                   placeholder="+34 600 000 000"
                   value="{{ old('contact_phone', $hotel->contact_phone) }}">
            @error('contact_phone')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="field field--col-2">
            <label for="outreach_notes">{{ __('admin.outreach_notes') }}</label>
            <textarea id="outreach_notes" name="outreach_notes" rows="4" maxlength="5000"
                      placeholder="{{ __('admin.outreach_notes_placeholder') }}">{{ old('outreach_notes', $hotel->outreach_notes) }}</textarea>
            @error('outreach_notes')<span class="field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section__title">{{ __('admin.hotel_section_internal') }}</h2>

    <div class="field">
        <label for="notas_internas">{{ __('admin.hotel_f_notas') }}</label>
        <textarea id="notas_internas" name="notas_internas" rows="4" maxlength="2000">{{ old('notas_internas', $hotel->notas_internas) }}</textarea>
        <span class="field__hint">{{ __('admin.hotel_f_notas_hint') }}</span>
        @error('notas_internas')<span class="field__error">{{ $message }}</span>@enderror
    </div>
</div>
