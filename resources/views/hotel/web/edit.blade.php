@extends('hotel.layouts.app', [
    'title' => 'Mi web · Roomlyz',
    'currentRoute' => 'mi-web',
])

@php
    $domain = $hotel->dominio_custom ?: ($hotel->dominio_demo ?: $hotel->dominio_original);
    $propertyTypeLabel = ucfirst($hotel->property_type ?? 'hotel');
    $premiumUrl = $domain ? 'https://'.$domain.'/' : null;
    $basicUrl = $domain ? 'https://'.$domain.'/basic/' : null;
@endphp

@section('topbar')
    <style>
        .web-head{display:flex;align-items:center;justify-content:space-between;gap:1.25rem;flex-wrap:wrap}
        .web-head__info{min-width:0;flex:1}
        .web-head h1{margin:.1rem 0 .55rem;font-size:1.7rem;line-height:1.15}
        .web-head__chips{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}
        .web-chip{display:inline-flex;align-items:center;gap:.35rem;padding:.28rem .65rem;border-radius:999px;background:rgba(14,58,95,0.06);color:var(--ink,#0e3a5f);font-size:.78rem;font-weight:600;text-decoration:none}
        .web-chip--demo{background:rgba(245,180,0,.16);color:#8b6a00}
        .web-chip--premium{background:rgba(45,106,63,.14);color:#1e5230}
        .web-chip--basic{background:rgba(107,119,133,.16);color:#4a525e}
        .web-chip--link:hover{background:rgba(14,58,95,0.12)}
        .web-head__cta{display:flex;gap:.5rem;flex-wrap:wrap}
        .web-head__cta .btn{padding:.6rem 1.05rem;font-weight:600}
    </style>

    <div class="web-head">
        <div class="web-head__info">
            <h1>@lang('panel.web_data_title')</h1>
            <div class="web-head__chips">
                @if($isDemo)
                    <span class="web-chip web-chip--demo">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        @lang('panel.web_chip_demo')
                    </span>
                @elseif($isPremium)
                    <span class="web-chip web-chip--premium">
                        <svg width="13" height="13" viewBox="0 0 24 24"><path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="#1e5230"/></svg>
                        @lang('panel.web_chip_premium')
                    </span>
                @else
                    <span class="web-chip web-chip--basic">@lang('panel.web_chip_basic')</span>
                @endif

                <span class="web-chip">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21V12h6v9"/></svg>
                    {{ $propertyTypeLabel }}
                </span>

                @if($domain)
                    <a href="{{ $premiumUrl }}" target="_blank" rel="noopener" class="web-chip web-chip--link">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                        {{ $domain }}
                    </a>
                @endif
            </div>
        </div>

        @if($domain)
            <div class="web-head__cta">
                @if($isDemo)
                    <a href="{{ $premiumUrl }}" target="_blank" rel="noopener" class="btn btn--primary">@lang('panel.web_view_premium') →</a>
                    <a href="{{ $basicUrl }}" target="_blank" rel="noopener" class="btn btn--secondary">@lang('panel.web_view_basic') →</a>
                @elseif($isPremium)
                    <a href="{{ $premiumUrl }}" target="_blank" rel="noopener" class="btn btn--primary">@lang('panel.web_view_my_web') →</a>
                @else
                    {{-- Plan basic: ve su web basic en la raíz, y puede previsualizar premium en /premium/ --}}
                    <a href="{{ $premiumUrl }}" target="_blank" rel="noopener" class="btn btn--primary">@lang('panel.web_view_my_web') →</a>
                    <a href="https://{{ $domain }}/premium/" target="_blank" rel="noopener" class="btn btn--secondary">@lang('panel.web_preview_premium') →</a>
                @endif
            </div>
        @endif
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif
    @if($errors->any())
        <div class="flash flash--error">{{ $errors->first() }}</div>
    @endif

    @if($pendingDrafts > 0)
        <div style="margin-bottom:1.4rem;padding:1rem 1.2rem;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.35);border-radius:10px;color:#5b4815;display:flex;align-items:center;gap:.8rem;flex-wrap:wrap;justify-content:space-between">
            <span><strong>@lang('panel.web_pending_review_title')</strong> — @lang('panel.web_pending_review_body', ['n' => $pendingDrafts])</span>
        </div>
    @endif

    @if($isBasic && ! $isDemo)
        {{-- Banner upgrade --}}
        <style>
            .web-upgrade{position:relative;margin-bottom:1.6rem;padding:1.4rem 1.6rem;border-radius:14px;background:linear-gradient(135deg,#0e3a5f 0%,#1a4d7a 100%);color:#fff;display:flex;align-items:center;gap:1.2rem;flex-wrap:wrap;justify-content:space-between}
            .web-upgrade__txt{flex:1;min-width:240px}
            .web-upgrade__txt strong{display:block;font-size:1.05rem;margin-bottom:.25rem;color:#fff}
            .web-upgrade__txt span{color:rgba(255,255,255,.78);font-size:.93rem;line-height:1.5}
            .web-upgrade__cta{padding:.85rem 1.4rem;background:#ffd766;color:#0e3a5f;border-radius:8px;font-weight:800;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;gap:.4rem}
            .web-upgrade__cta:hover{background:#ffcd45}
        </style>
        <div class="web-upgrade">
            <svg width="32" height="32" viewBox="0 0 24 24" style="flex:none">
                <defs><linearGradient id="up-crwn" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#ffd766"/><stop offset="100%" stop-color="#d99404"/></linearGradient></defs>
                <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#up-crwn)" stroke="#a06c00" stroke-width=".7"/>
                <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                <circle cx="12" cy="6" r="1.3" fill="#fff8dc"/>
            </svg>
            <div class="web-upgrade__txt">
                <strong>@lang('panel.web_upgrade_title')</strong>
                <span>@lang('panel.web_upgrade_sub')</span>
            </div>
            <a href="{{ route('hotel.billing.index') }}" class="web-upgrade__cta">@lang('panel.web_upgrade_cta') →</a>
        </div>
    @endif

    <style>
        .we-tabs{display:flex;gap:.3rem;border-bottom:1px solid var(--line,#e6e9ef);margin-bottom:1.6rem;overflow-x:auto;-webkit-overflow-scrolling:touch}
        .we-tab{padding:.85rem 1.1rem;border:0;background:none;font-size:.9rem;font-weight:600;color:var(--ink-soft,#6b7785);cursor:pointer;border-bottom:2px solid transparent;white-space:nowrap;display:inline-flex;align-items:center;gap:.4rem}
        .we-tab:hover{color:var(--ink,#0e3a5f)}
        .we-tab.is-active{color:var(--ink,#0e3a5f);border-bottom-color:var(--accent,#c9a25a)}
        .we-tab__lock{opacity:.7}
        .we-panel{display:none}
        .we-panel.is-active{display:block}
        .we-lock{padding:2.4rem 2rem;text-align:center;background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:12px}
        .we-lock__crown{margin:0 auto 1rem;width:54px;height:54px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:linear-gradient(135deg,rgba(245,180,0,.18) 0%,rgba(245,180,0,.06) 100%)}
        .we-lock h3{margin:0 0 .6rem;color:var(--ink,#0e3a5f);font-size:1.25rem}
        .we-lock p{margin:0 auto 1.4rem;color:var(--ink-soft,#6b7785);max-width:46ch;line-height:1.55}
        .we-section{background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:12px;padding:1.6rem 1.8rem;margin-bottom:1rem}
        .we-section h3{margin:0 0 .3rem;font-size:1.1rem;color:var(--ink,#0e3a5f)}
        .we-section__sub{margin:0 0 1.2rem;color:var(--ink-soft,#6b7785);font-size:.9rem}
        .we-field-lock{position:relative;opacity:.55;pointer-events:none}
        .we-field-lock::after{content:'🔒 @lang('panel.web_only_premium')';position:absolute;top:.5rem;right:.7rem;background:#fff;padding:.15rem .55rem;border-radius:999px;font-size:.7rem;color:#a06c00;font-weight:700;border:1px solid rgba(160,108,0,.2)}
        /* Footer sticky: en desktop se pega al final del form; en mobile pasa a fixed para
           garantizar que los botones SIEMPRE son visibles sin necesidad de scrollear. */
        .we-footer{position:sticky;bottom:0;background:rgba(245,247,250,.95);backdrop-filter:blur(6px);padding:1rem 1.2rem;border-top:1px solid var(--line,#e6e9ef);display:flex;gap:.7rem;justify-content:flex-end;flex-wrap:wrap;margin:0 -1.4rem -1.4rem;z-index:5}
        @media (max-width: 760px) {
            .we-footer{position:fixed;left:0;right:0;bottom:0;margin:0;padding:.75rem .9rem;border-radius:0;box-shadow:0 -6px 18px rgba(14,58,95,.10)}
            .we-footer .btn{flex:1;padding:.65rem .85rem;text-align:center;font-size:.88rem}
            /* Espacio extra debajo del form para que el ultimo contenido no quede
               oculto por el footer fixed (60px aprox + safe-area para iOS). */
            form.form{padding-bottom:calc(72px + env(safe-area-inset-bottom, 0px))}
            .we-tabs{padding-bottom:.2rem}
            .we-section{padding:1.2rem 1.1rem}
        }
        @media (max-width: 480px) {
            .web-head h1{font-size:1.35rem}
            .web-head__cta{width:100%}
            .web-head__cta .btn{flex:1;padding:.55rem .9rem;font-size:.85rem}
        }
    </style>

    <form method="POST" action="{{ route('hotel.mi-web.save') }}" class="form" novalidate>
        @csrf

        {{-- ── PESTAÑAS ── --}}
        <div class="we-tabs" role="tablist">
            <button type="button" class="we-tab is-active" data-tab="idioma">@lang('panel.web_tab_language')</button>
            <button type="button" class="we-tab" data-tab="cabecera">@lang('panel.web_tab_header')</button>
            <button type="button" class="we-tab" data-tab="hero">@lang('panel.web_tab_hero')</button>
            <button type="button" class="we-tab" data-tab="descripcion">@lang('panel.web_tab_description')</button>
            <button type="button" class="we-tab" data-tab="galeria">@lang('panel.web_tab_gallery')</button>
            <button type="button" class="we-tab" data-tab="reserva">@lang('panel.web_tab_booking')</button>
            <button type="button" class="we-tab @if($isBasic)we-tab__lock @endif" data-tab="habitaciones">
                @lang('panel.web_tab_rooms')
                @if($isBasic) <span style="margin-left:.25rem">👑</span> @endif
            </button>
            <button type="button" class="we-tab @if($isBasic)we-tab__lock @endif" data-tab="entorno">
                @lang('panel.web_tab_area')
                @if($isBasic) <span style="margin-left:.25rem">👑</span> @endif
            </button>
            <button type="button" class="we-tab @if($isBasic)we-tab__lock @endif" data-tab="restauracion">
                @lang('panel.web_tab_dining')
                @if($isBasic) <span style="margin-left:.25rem">👑</span> @endif
            </button>
            <button type="button" class="we-tab @if($isBasic)we-tab__lock @endif" data-tab="opiniones">
                @lang('panel.web_tab_reviews')
                @if($isBasic) <span style="margin-left:.25rem">👑</span> @endif
            </button>
        </div>

        {{-- ── PANEL: IDIOMA ── --}}
        <div class="we-panel is-active" data-panel="idioma">
            <div class="we-section">
                <h3>@lang('panel.web_lang_title')</h3>
                <p class="we-section__sub">@lang('panel.web_lang_sub')</p>

                <div class="form-grid">
                    <div class="field">
                        <label for="idioma_default">@lang('panel.web_lang_default')</label>
                        <select id="idioma_default" name="idioma_default">
                            @foreach(config('roomlyz.locales') as $code => $loc)
                                <option value="{{ $code }}" @selected(old('idioma_default', $hotel->idioma_default ?? 'es') === $code)>{{ $loc['native'] }}</option>
                            @endforeach
                        </select>
                        <span class="field__hint">@lang('panel.web_lang_default_hint')</span>
                    </div>

                    @if($isBasic)
                        <div class="field">
                            <label for="second_language">@lang('panel.web_lang_second')</label>
                            <select id="second_language" name="second_language">
                                <option value="">— @lang('panel.web_lang_second_none') —</option>
                                @foreach(config('roomlyz.locales') as $code => $loc)
                                    @php
                                        $currentSecond = is_array($hotel->languages_enabled) && count($hotel->languages_enabled) > 1
                                            ? collect($hotel->languages_enabled)->first(fn($l) => $l !== ($hotel->idioma_default ?? 'es'))
                                            : null;
                                    @endphp
                                    <option value="{{ $code }}" @selected(old('second_language', $currentSecond) === $code)>{{ $loc['native'] }}</option>
                                @endforeach
                            </select>
                            <span class="field__hint">@lang('panel.web_lang_second_hint')</span>
                        </div>
                    @else
                        <div class="field">
                            <label>@lang('panel.web_lang_premium_all')</label>
                            <div style="padding:.6rem .8rem;background:rgba(45,106,63,.06);border:1px solid rgba(45,106,63,.18);border-radius:8px;color:#2d6a3f;font-size:.9rem">
                                ✓ @lang('panel.web_lang_premium_all_msg')
                            </div>
                        </div>
                    @endif
                </div>

                @if($isBasic)
                    <div style="margin-top:1.2rem;padding:.9rem 1.1rem;background:rgba(245,180,0,0.08);border-left:3px solid #f5b400;border-radius:6px;font-size:.88rem;color:#5b4815">
                        💡 @lang('panel.web_lang_basic_hint_premium')
                    </div>
                @endif
            </div>
        </div>

        {{-- ── PANEL: SUB-CABECERA ── --}}
        <div class="we-panel" data-panel="cabecera">
            <div class="we-section">
                <h3>@lang('panel.web_header_title')</h3>
                <p class="we-section__sub">@lang('panel.web_header_sub')</p>

                <div class="form-grid">
                    <div class="field">
                        <label for="telefono">@lang('panel.web_phone')</label>
                        <input id="telefono" name="telefono" type="text" maxlength="40" value="{{ old('telefono', $hotel->telefono) }}" placeholder="+34 600 000 000">
                    </div>
                    <div class="field">
                        <label for="email_contacto">@lang('panel.web_email')</label>
                        <input id="email_contacto" name="email_contacto" type="email" maxlength="191" value="{{ old('email_contacto', $hotel->email_contacto) }}" placeholder="info@hotel.com">
                    </div>

                    <div class="field @if($isBasic) we-field-lock @endif">
                        <label for="whatsapp">@lang('panel.web_whatsapp')</label>
                        <input id="whatsapp" name="whatsapp" type="text" maxlength="40" value="{{ old('whatsapp', $hotel->whatsapp) }}" placeholder="+34 600 000 000" @if($isBasic) disabled @endif>
                    </div>
                    <div class="field @if($isBasic) we-field-lock @endif">
                        <label for="social_facebook">Facebook</label>
                        <input id="social_facebook" name="social_facebook" type="url" maxlength="255" value="{{ old('social_facebook', $hotel->social_facebook) }}" placeholder="https://facebook.com/tuhotel" @if($isBasic) disabled @endif>
                    </div>
                    <div class="field @if($isBasic) we-field-lock @endif">
                        <label for="social_instagram">Instagram</label>
                        <input id="social_instagram" name="social_instagram" type="url" maxlength="255" value="{{ old('social_instagram', $hotel->social_instagram) }}" placeholder="https://instagram.com/tuhotel" @if($isBasic) disabled @endif>
                    </div>
                    <div class="field @if($isBasic) we-field-lock @endif">
                        <label for="social_x">X / Twitter</label>
                        <input id="social_x" name="social_x" type="url" maxlength="255" value="{{ old('social_x', $hotel->social_x) }}" placeholder="https://x.com/tuhotel" @if($isBasic) disabled @endif>
                    </div>
                    <div class="field @if($isBasic) we-field-lock @endif">
                        <label for="social_tiktok">TikTok</label>
                        <input id="social_tiktok" name="social_tiktok" type="url" maxlength="255" value="{{ old('social_tiktok', $hotel->social_tiktok) }}" placeholder="https://tiktok.com/@tuhotel" @if($isBasic) disabled @endif>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── PANEL: HERO ── --}}
        <div class="we-panel" data-panel="hero">
            <div class="we-section">
                <h3>@lang('panel.web_hero_title')</h3>
                <p class="we-section__sub">@lang('panel.web_hero_sub')</p>

                <div class="form-grid">
                    <div class="field field--col-2">
                        <label for="hero_titulo">@lang('panel.web_hero_h1')</label>
                        <input id="hero_titulo" name="hero_titulo" type="text" maxlength="200" value="{{ old('hero_titulo', $content->hero_titulo) }}" placeholder="@lang('panel.web_hero_h1_placeholder')">
                    </div>
                    <div class="field field--col-2">
                        <label for="hero_subtitulo">@lang('panel.web_hero_sub_label')</label>
                        <input id="hero_subtitulo" name="hero_subtitulo" type="text" maxlength="300" value="{{ old('hero_subtitulo', $content->hero_subtitulo) }}" placeholder="@lang('panel.web_hero_sub_placeholder')">
                    </div>
                </div>
            </div>
        </div>

        {{-- ── PANEL: DESCRIPCIÓN ── --}}
        <div class="we-panel" data-panel="descripcion">
            <div class="we-section">
                <h3>@lang('panel.web_desc_title')</h3>
                <p class="we-section__sub">@lang('panel.web_desc_sub')</p>

                <div class="field">
                    <label for="descripcion">@lang('panel.web_desc_label')</label>
                    <textarea id="descripcion" name="descripcion" rows="14" maxlength="30000" placeholder="@lang('panel.web_desc_placeholder')">{{ old('descripcion', $content->descripcion) }}</textarea>
                </div>
            </div>
        </div>

        {{-- ── PANEL: GALERÍA ── --}}
        <div class="we-panel" data-panel="galeria">
            <div class="we-section">
                <h3>@lang('panel.web_gallery_title')</h3>
                <p class="we-section__sub">
                    @if($isBasic)
                        @lang('panel.web_gallery_sub_basic')
                    @else
                        @lang('panel.web_gallery_sub_premium')
                    @endif
                </p>

                @php
                    $photos = is_array($content->galeria_fotos) ? $content->galeria_fotos : [];
                    $visible = $isBasic ? array_slice($photos, 0, 5) : $photos;
                    $shown = count($visible);
                    $max = $isBasic ? 5 : 100;
                @endphp

                @if($shown === 0)
                    <p style="padding:1.4rem;background:#f8f9fb;border-radius:8px;color:var(--ink-soft);text-align:center">
                        @lang('panel.web_gallery_empty')
                    </p>
                @else
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:.6rem;margin-bottom:1rem">
                        @foreach($visible as $photo)
                            @php $url = is_array($photo) ? ($photo['path'] ?? null) : $photo; @endphp
                            @if($url)
                                <div style="aspect-ratio:1;background:#000;border-radius:8px;overflow:hidden">
                                    <img src="{{ $content->imageUrl($url) }}" style="width:100%;height:100%;object-fit:cover;display:block" loading="lazy">
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                <div style="padding:.9rem 1.1rem;background:#f8f9fb;border-radius:8px;font-size:.92rem;color:var(--ink-soft)">
                    <strong>{{ $shown }}/{{ $max }}</strong> @lang('panel.web_gallery_count')
                    @if($isBasic && count($photos) > 5)
                        <span style="display:block;margin-top:.3rem;color:#8b6a00">⚠ @lang('panel.web_gallery_basic_limit', ['n' => count($photos) - 5])</span>
                    @endif
                </div>

                @if($isBasic)
                    <div style="margin-top:1.2rem;padding:.9rem 1.1rem;background:rgba(245,180,0,0.08);border-left:3px solid #f5b400;border-radius:6px;font-size:.88rem;color:#5b4815">
                        💡 @lang('panel.web_gallery_premium_upsell')
                    </div>
                @endif

                <p style="margin-top:1rem;font-size:.85rem;color:var(--ink-soft)">
                    @lang('panel.web_gallery_upload_soon')
                </p>
            </div>
        </div>

        {{-- ── PANEL: BOTÓN DE RESERVA ── --}}
        <div class="we-panel" data-panel="reserva">
            <div class="we-section">
                <h3>@lang('panel.web_booking_title')</h3>
                <p class="we-section__sub">
                    @if($isBasic)
                        @lang('panel.web_booking_sub_basic')
                    @else
                        @lang('panel.web_booking_sub_premium')
                    @endif
                </p>

                <div class="form-grid">
                    <div class="field">
                        <label for="reservation_platform">@lang('panel.web_booking_platform')</label>
                        <select id="reservation_platform" name="reservation_platform">
                            <option value="">— @lang('panel.web_booking_none') —</option>
                            @foreach(['booking' => 'Booking.com', 'airbnb' => 'Airbnb', 'hotelescom' => 'Hoteles.com', 'expedia' => 'Expedia', 'vrbo' => 'Vrbo', 'direct' => __('panel.web_booking_direct'), 'other' => __('panel.web_booking_other')] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('reservation_platform', $hotel->reservation_platform) === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="reservation_url">@lang('panel.web_booking_url')</label>
                        <input id="reservation_url" name="reservation_url" type="url" maxlength="500" value="{{ old('reservation_url', $hotel->reservation_url) }}" placeholder="https://www.booking.com/hotel/...">
                    </div>
                    <div class="field field--col-2">
                        <label for="reservation_button_text">@lang('panel.web_booking_text')</label>
                        <input id="reservation_button_text" name="reservation_button_text" type="text" maxlength="80" value="{{ old('reservation_button_text', $hotel->reservation_button_text) }}" placeholder="@lang('panel.web_booking_text_placeholder')">
                    </div>
                </div>

                @if($isBasic)
                    <div style="margin-top:1.2rem;padding:.9rem 1.1rem;background:rgba(245,180,0,0.08);border-left:3px solid #f5b400;border-radius:6px;font-size:.88rem;color:#5b4815">
                        👑 @lang('panel.web_booking_premium_upsell')
                    </div>
                @endif
            </div>
        </div>

        {{-- ── PANELES PREMIUM (locked si Basic) ── --}}

        @php
            // Items existentes para los repeaters. Si hay menos de N, completamos con
            // huecos vacios para que el cliente vea slots editables.
            $entorno = is_array($content->entorno_items ?? null) ? $content->entorno_items : [];
            $reviews = is_array($content->reviews ?? null) ? $content->reviews : [];
            $restInfo = is_array($content->restaurant_info ?? null) ? $content->restaurant_info : [];
        @endphp

        {{-- HABITACIONES --}}
        <div class="we-panel" data-panel="habitaciones">
            @if($isBasic)
                <div class="we-lock">
                    <div class="we-lock__crown">
                        <svg width="36" height="36" viewBox="0 0 24 24"><defs><linearGradient id="lock-h" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#ffd766"/><stop offset="100%" stop-color="#d99404"/></linearGradient></defs>
                            <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#lock-h)" stroke="#a06c00" stroke-width=".7"/>
                            <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                            <circle cx="12" cy="6" r="1.3" fill="#fff8dc"/>
                        </svg>
                    </div>
                    <h3>@lang('panel.web_locked_title', ['section' => __('panel.web_tab_rooms')])</h3>
                    <p>@lang('panel.web_locked_body_habitaciones')</p>
                    <a href="{{ route('hotel.billing.index') }}" class="btn btn--primary">@lang('panel.web_locked_cta') →</a>
                </div>
            @else
                <div class="we-section">
                    <h3>@lang('panel.web_tab_rooms')</h3>
                    <p class="we-section__sub">Habitaciones publicadas en tu web. La edición detallada por habitación (fotos, capacidad, camas) requiere contactar con soporte por ahora.</p>

                    @php $rooms = $hotel->rooms()->orderBy('orden')->get(); @endphp
                    @if($rooms->isEmpty())
                        <p style="padding:1.4rem;background:#f8f9fb;border-radius:8px;color:var(--ink-soft);text-align:center">
                            Aún no tienes habitaciones publicadas. Contacta con soporte para añadirlas.
                        </p>
                    @else
                        <div style="display:flex;flex-direction:column;gap:.6rem">
                            @foreach($rooms as $room)
                                <div style="display:flex;align-items:center;gap:.8rem;padding:.7rem 1rem;background:#fafbfc;border:1px solid var(--line,#e6e9ef);border-radius:8px">
                                    <strong style="flex:1">{{ $room->nombre }}</strong>
                                    @if($room->capacidad)<span style="color:var(--ink-soft);font-size:.85rem">👤 {{ $room->capacidad }}</span>@endif
                                    @if($room->publicado)
                                        <span style="background:#dcfce7;color:#166534;padding:1px 8px;border-radius:99px;font-size:.7rem;font-weight:600">Publicada</span>
                                    @else
                                        <span style="background:#f1f5f9;color:#64748b;padding:1px 8px;border-radius:99px;font-size:.7rem;font-weight:600">Borrador</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div style="margin-top:1.2rem;padding:.9rem 1.1rem;background:#f0f9ff;border-left:3px solid #0ea5e9;border-radius:6px;font-size:.88rem;color:#075985">
                        ℹ Para añadir o modificar habitaciones (fotos, capacidad, descripción), escríbenos a <a href="mailto:support@roomlyz.com" style="color:#0284c7">support@roomlyz.com</a> y te lo configuramos en menos de 24h.
                    </div>
                </div>
            @endif
        </div>

        {{-- EL ENTORNO --}}
        <div class="we-panel" data-panel="entorno">
            @if($isBasic)
                <div class="we-lock">
                    <div class="we-lock__crown">
                        <svg width="36" height="36" viewBox="0 0 24 24"><defs><linearGradient id="lock-e" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#ffd766"/><stop offset="100%" stop-color="#d99404"/></linearGradient></defs>
                            <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#lock-e)" stroke="#a06c00" stroke-width=".7"/>
                            <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                            <circle cx="12" cy="6" r="1.3" fill="#fff8dc"/>
                        </svg>
                    </div>
                    <h3>@lang('panel.web_locked_title', ['section' => __('panel.web_tab_area')])</h3>
                    <p>@lang('panel.web_locked_body_entorno')</p>
                    <a href="{{ route('hotel.billing.index') }}" class="btn btn--primary">@lang('panel.web_locked_cta') →</a>
                </div>
            @else
                <div class="we-section">
                    <h3>@lang('panel.web_tab_area')</h3>
                    <p class="we-section__sub">Lugares de interés cerca de tu hotel: playas, monumentos, restaurantes, miradores… (hasta 8).</p>

                    <div id="entorno-repeater" style="display:flex;flex-direction:column;gap:.8rem">
                        @php
                            // Mostramos los items existentes + 2 vacios extra para que pueda anyadir
                            $entornoSlots = $entorno;
                            $entornoExtra = max(0, 3 - count($entornoSlots));
                            for ($i = 0; $i < $entornoExtra; $i++) { $entornoSlots[] = ['title' => '', 'description' => '', 'link' => '']; }
                        @endphp

                        @foreach($entornoSlots as $i => $item)
                            <div style="padding:1rem 1.1rem;background:#fafbfc;border:1px solid var(--line,#e6e9ef);border-radius:8px">
                                <div class="form-grid">
                                    <div class="field field--col-2">
                                        <label>Título</label>
                                        <input type="text" name="entorno_items[{{ $i }}][title]" maxlength="120"
                                               value="{{ old('entorno_items.'.$i.'.title', $item['title'] ?? '') }}"
                                               placeholder="Ej: Playa de las Catedrales">
                                    </div>
                                    <div class="field field--col-2">
                                        <label>Descripción corta</label>
                                        <textarea name="entorno_items[{{ $i }}][description]" rows="2" maxlength="400"
                                                  placeholder="A 10 minutos en coche, ideal al atardecer">{{ old('entorno_items.'.$i.'.description', $item['description'] ?? '') }}</textarea>
                                    </div>
                                    <div class="field field--col-2">
                                        <label>Enlace (opcional)</label>
                                        <input type="url" name="entorno_items[{{ $i }}][link]" maxlength="300"
                                               value="{{ old('entorno_items.'.$i.'.link', $item['link'] ?? '') }}"
                                               placeholder="https://maps.google.com/...">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p style="margin-top:1rem;font-size:.85rem;color:var(--ink-soft)">
                        Deja en blanco los que no uses. Los items vacíos no se publican.
                    </p>
                </div>
            @endif
        </div>

        {{-- RESTAURACIÓN --}}
        <div class="we-panel" data-panel="restauracion">
            @if($isBasic)
                <div class="we-lock">
                    <div class="we-lock__crown">
                        <svg width="36" height="36" viewBox="0 0 24 24"><defs><linearGradient id="lock-r" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#ffd766"/><stop offset="100%" stop-color="#d99404"/></linearGradient></defs>
                            <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#lock-r)" stroke="#a06c00" stroke-width=".7"/>
                            <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                            <circle cx="12" cy="6" r="1.3" fill="#fff8dc"/>
                        </svg>
                    </div>
                    <h3>@lang('panel.web_locked_title', ['section' => __('panel.web_tab_dining')])</h3>
                    <p>@lang('panel.web_locked_body_restauracion')</p>
                    <a href="{{ route('hotel.billing.index') }}" class="btn btn--primary">@lang('panel.web_locked_cta') →</a>
                </div>
            @else
                <div class="we-section">
                    <h3>@lang('panel.web_tab_dining')</h3>
                    <p class="we-section__sub">Cuenta a tus huéspedes qué ofreces de comida: desayuno, restaurante, cocina equipada, recomendaciones cercanas.</p>

                    <div class="form-grid">
                        <div class="field">
                            <label for="restauracion_type">Tipo</label>
                            <select id="restauracion_type" name="restauracion_type">
                                @foreach([
                                    'none' => 'Sin servicio de comida',
                                    'breakfast' => 'Desayuno incluido',
                                    'restaurant' => 'Restaurante propio',
                                    'kitchen' => 'Cocina equipada',
                                    'nearby' => 'Restaurantes recomendados cerca',
                                ] as $k => $lbl)
                                    <option value="{{ $k }}" @selected(old('restauracion_type', $hotel->restauracion_type ?? 'none') === $k)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field field--col-2">
                            <label for="restaurant_description">Descripción</label>
                            <textarea id="restaurant_description" name="restaurant_description" rows="6" maxlength="2000"
                                      placeholder="Nuestro desayuno incluye productos locales: pan recién horneado, embutidos, fruta de temporada...">{{ old('restaurant_description', $restInfo['description'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- OPINIONES --}}
        <div class="we-panel" data-panel="opiniones">
            @if($isBasic)
                <div class="we-lock">
                    <div class="we-lock__crown">
                        <svg width="36" height="36" viewBox="0 0 24 24"><defs><linearGradient id="lock-o" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#ffd766"/><stop offset="100%" stop-color="#d99404"/></linearGradient></defs>
                            <path d="M3 18l1.5-8.5 4.5 4.2L12 6l3 7.7 4.5-4.2L21 18z" fill="url(#lock-o)" stroke="#a06c00" stroke-width=".7"/>
                            <rect x="3" y="18" width="18" height="2.5" rx=".4" fill="#a06c00"/>
                            <circle cx="12" cy="6" r="1.3" fill="#fff8dc"/>
                        </svg>
                    </div>
                    <h3>@lang('panel.web_locked_title', ['section' => __('panel.web_tab_reviews')])</h3>
                    <p>@lang('panel.web_locked_body_opiniones')</p>
                    <a href="{{ route('hotel.billing.index') }}" class="btn btn--primary">@lang('panel.web_locked_cta') →</a>
                </div>
            @else
                <div class="we-section">
                    <h3>@lang('panel.web_tab_reviews')</h3>
                    <p class="we-section__sub">Añade opiniones reales de tus huéspedes (de Booking, Google, o cualquier comentario que te envíen). Hasta 12.</p>

                    <div id="reviews-repeater" style="display:flex;flex-direction:column;gap:.8rem">
                        @php
                            $reviewSlots = $reviews;
                            $reviewExtra = max(0, 3 - count($reviewSlots));
                            for ($i = 0; $i < $reviewExtra; $i++) { $reviewSlots[] = ['name' => '', 'rating' => 5, 'text' => '']; }
                        @endphp

                        @foreach($reviewSlots as $i => $r)
                            <div style="padding:1rem 1.1rem;background:#fafbfc;border:1px solid var(--line,#e6e9ef);border-radius:8px">
                                <div class="form-grid">
                                    <div class="field">
                                        <label>Nombre</label>
                                        <input type="text" name="reviews[{{ $i }}][name]" maxlength="120"
                                               value="{{ old('reviews.'.$i.'.name', $r['name'] ?? '') }}"
                                               placeholder="Marta R.">
                                    </div>
                                    <div class="field">
                                        <label>Puntuación</label>
                                        <select name="reviews[{{ $i }}][rating]">
                                            @for($s = 5; $s >= 1; $s--)
                                                <option value="{{ $s }}" @selected(old('reviews.'.$i.'.rating', $r['rating'] ?? 5) == $s)>{{ str_repeat('★', $s).str_repeat('☆', 5 - $s) }} ({{ $s }})</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="field field--col-2">
                                        <label>Comentario</label>
                                        <textarea name="reviews[{{ $i }}][text]" rows="3" maxlength="1000"
                                                  placeholder="Una experiencia única, volveremos sin duda">{{ old('reviews.'.$i.'.text', $r['text'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p style="margin-top:1rem;font-size:.85rem;color:var(--ink-soft)">
                        Deja en blanco las opiniones que no uses. Las vacías no se publican.
                    </p>
                </div>
            @endif
        </div>

        {{-- ── FOOTER ── --}}
        <div class="we-footer">
            <a href="{{ route('hotel.dashboard') }}" class="btn btn--secondary">@lang('panel.cancel')</a>
            <button type="submit" class="btn btn--primary" style="font-weight:700">
                @lang('panel.web_submit_review') →
            </button>
        </div>
    </form>

    <script @nonce>
    (function () {
        document.querySelectorAll('.we-tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                var name = tab.getAttribute('data-tab');
                document.querySelectorAll('.we-tab').forEach(function (t) { t.classList.toggle('is-active', t === tab); });
                document.querySelectorAll('.we-panel').forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-panel') === name); });
            });
        });
    })();
    </script>
@endsection
