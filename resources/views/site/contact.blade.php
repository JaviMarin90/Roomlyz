@extends('site.layouts.app')

@section('content')
<section class="sec contact" id="contact-form">
    <div class="wrap">
        <a href="{{ \App\Support\LocalizedUrl::to('home', $locale) }}" class="legal__back">← Roomlyz</a>

        <div class="sec__head">
            <h1 class="sec__title">{{ $t('contact.page.title') }}</h1>
            <p class="sec__sub">{{ $t('contact.page.intro') }}</p>
        </div>

        @if(request('ok'))
            <div class="contact__ok">{{ $t('contact.success') }}</div>
        @endif

        <div class="contact__grid">
            <form class="contact__form" method="POST" action="{{ route('contact.send') }}">
                @csrf
                <input type="hidden" name="source" value="soporte">
                <input type="hidden" name="locale" value="{{ $locale }}">
                {{-- Honeypot anti-spam (debe quedar vacío) --}}
                <input type="text" name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">

                <div class="fld">
                    <label for="c-name">{{ $t('contact.form.name') }}</label>
                    <input id="c-name" type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="120">
                    @error('nombre')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <div class="fld">
                    <label for="c-email">{{ $t('contact.form.email') }}</label>
                    <input id="c-email" type="email" name="email" value="{{ old('email') }}" required maxlength="191">
                    @error('email')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <div class="fld">
                    <label for="c-subject">{{ $t('contact.form.subject') }}</label>
                    <input id="c-subject" type="text" name="asunto" value="{{ old('asunto') }}" maxlength="120">
                    @error('asunto')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <div class="fld">
                    <label for="c-place">{{ $t('contact.form.place') }}</label>
                    <input id="c-place" type="text" name="alojamiento" value="{{ old('alojamiento') }}" maxlength="120">
                    @error('alojamiento')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <div class="fld">
                    <label for="c-msg">{{ $t('contact.form.message') }}</label>
                    <textarea id="c-msg" name="mensaje" rows="5" required maxlength="2000">{{ old('mensaje') }}</textarea>
                    @error('mensaje')<span class="fld__err">{{ $message }}</span>@enderror
                </div>
                <label class="fld__check">
                    <input type="checkbox" name="gdpr" value="1" required>
                    <span>{{ $t('contact.form.gdpr') }} <a href="{{ \App\Support\LocalizedUrl::to('privacy', $locale) }}" target="_blank" rel="noopener">{{ $t('legal.privacy.title') }}</a></span>
                </label>
                @error('gdpr')<span class="fld__err">{{ $message }}</span>@enderror
                <button type="submit" class="btn-gold btn-lg contact__submit">{{ $t('contact.form.submit_support') }}</button>
            </form>

            <aside class="contact__side">
                @if($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="contact__channel contact__channel--wa">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M.06 24l1.68-6.13A11.86 11.86 0 0 1 .16 11.9C.16 5.33 5.5 0 12.07 0a11.82 11.82 0 0 1 8.41 3.49 11.8 11.8 0 0 1 3.48 8.4c0 6.56-5.34 11.9-11.9 11.9a11.9 11.9 0 0 1-5.69-1.45L.06 24zm6.6-3.8c1.68.99 3.28 1.58 5.4 1.58 5.45 0 9.9-4.43 9.9-9.88a9.82 9.82 0 0 0-2.9-7A9.8 9.8 0 0 0 12.07 2c-5.46 0-9.9 4.44-9.9 9.9 0 2.22.65 3.88 1.74 5.62l-1 3.64 3.75-.96zm11.39-5.46c-.07-.12-.27-.2-.57-.35-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.21-.24-.58-.49-.5-.67-.51l-.57-.01c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41z"/></svg>
                        {{ $t('contact.whatsapp_label') }}
                    </a>
                @endif
                <a href="mailto:{{ $contactEmail }}" class="contact__channel contact__channel--mail">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 6 10 7L22 6"/></svg>
                    {{ $t('contact.email_label') }}
                </a>
            </aside>
        </div>
    </div>
</section>
@endsection
