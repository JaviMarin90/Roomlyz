@extends('hotel.layouts.app', [
    'title' => __('panel.webedit_page_title'),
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
                {{-- Plan único: un solo botón "Ver web" hacia la web publicada. --}}
                <a href="{{ $premiumUrl }}" target="_blank" rel="noopener" class="btn btn--primary">@lang('panel.web_view_my_web') →</a>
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
        .we-tabs{display:flex;gap:.3rem;border-bottom:1px solid var(--line,#e6e9ef);margin-bottom:1.6rem;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:thin}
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

        /* === Footer sticky (botones Cancelar / Enviar) ===
           Desktop: sticky al final del scroll del form.
           Mobile (<900px): fixed al viewport para que SIEMPRE sea visible. */
        .we-footer{position:sticky;bottom:0;background:rgba(245,247,250,.95);backdrop-filter:blur(6px);padding:1rem 1.2rem;border-top:1px solid var(--line,#e6e9ef);display:flex;gap:.7rem;justify-content:flex-end;flex-wrap:wrap;margin:0 -1.4rem -1.4rem;z-index:5}

        /* === Responsive del panel === */
        @@media (max-width: 900px) {
            .we-footer{position:fixed;left:0;right:0;bottom:0;margin:0;padding:.7rem .85rem;border-radius:0;box-shadow:0 -6px 18px rgba(14,58,95,.10);justify-content:stretch}
            .we-footer .btn{flex:1;padding:.65rem .8rem;text-align:center;font-size:.88rem;min-width:0}
            /* Espacio debajo del form para que el ultimo contenido no quede oculto
               por el footer fixed (75px + safe-area iOS). */
            form.form{padding-bottom:calc(80px + env(safe-area-inset-bottom, 0px))}
            .we-tabs{margin-left:-1rem;margin-right:-1rem;padding:0 1rem .15rem}
            .we-section{padding:1.2rem 1.1rem}
        }
        @@media (max-width: 600px) {
            .we-section{padding:1rem .9rem;border-radius:10px}
            .we-section h3{font-size:1rem}
            .we-tab{padding:.7rem .9rem;font-size:.85rem}
            .form-grid{grid-template-columns:1fr !important}
            .field--col-2{grid-column:span 1 !important}
        }
        @@media (max-width: 480px) {
            .web-head{flex-direction:column;align-items:flex-start;gap:.7rem}
            .web-head h1{font-size:1.3rem}
            .web-head__cta{width:100%;flex-direction:column}
            .web-head__cta .btn{width:100%;padding:.6rem .9rem;font-size:.85rem;text-align:center}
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

                @php
                    $defaultLang = old('idioma_default', $hotel->idioma_default ?? 'es');
                    // Por defecto salen TODOS los idiomas marcados (la web está disponible en
                    // todos). Si el cliente ya guardó una selección, se respeta. Lo que quite,
                    // dejará de estar disponible en la web pública.
                    $enabledLangs = is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
                        ? $hotel->languages_enabled
                        : array_keys(config('roomlyz.locales'));
                    // Para basic: el segundo idioma actualmente activo (si lo hay)
                    $currentSecond = collect($enabledLangs)->first(fn($l) => $l !== $defaultLang);
                @endphp

                <style>
                    /* Card destacado del idioma principal */
                    .lang-default-card{display:flex;align-items:center;gap:1rem;padding:1.1rem 1.3rem;background:linear-gradient(135deg,rgba(14,58,95,.05) 0%,rgba(201,168,76,.08) 100%);border:1px solid rgba(14,58,95,.15);border-radius:12px;margin-bottom:1.4rem}
                    .lang-default-card__flag{width:48px;height:32px;border-radius:5px;box-shadow:0 2px 6px rgba(0,0,0,.18);flex:none;transition:transform .25s ease}
                    .lang-default-card__info{flex:1;min-width:0}
                    .lang-default-card__info label{display:block;font-size:.72rem;color:var(--ink-soft,#6b7785);font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin:0 0 .15rem}
                    .lang-default-card__info strong{display:block;font-size:1.1rem;font-weight:700;color:var(--ink,#0e3a5f)}

                    /* Dropdown custom del idioma principal — con banderas inline */
                    .lang-dd{position:relative;flex:none;min-width:180px}
                    .lang-dd__trigger{display:flex;align-items:center;gap:.55rem;width:100%;padding:.55rem .75rem;background:#fff;border:1px solid rgba(14,58,95,.18);border-radius:8px;cursor:pointer;font-family:inherit;font-size:.9rem;font-weight:600;color:var(--ink,#0e3a5f);text-align:left;transition:border-color .15s ease}
                    .lang-dd__trigger:hover{border-color:#0e3a5f}
                    .lang-dd__trigger img{width:22px;height:15px;border-radius:2px;flex:none;box-shadow:0 1px 2px rgba(0,0,0,.15)}
                    .lang-dd__trigger span{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
                    .lang-dd__trigger svg{opacity:.55;flex:none}
                    .lang-dd__menu{position:absolute;top:calc(100% + 4px);left:0;right:0;background:#fff;border:1px solid var(--line,#e6e9ef);border-radius:8px;box-shadow:0 10px 30px rgba(14,58,95,.15);overflow:hidden;z-index:20}
                    .lang-dd__menu[hidden]{display:none}
                    .lang-dd__item{display:flex;align-items:center;gap:.55rem;padding:.55rem .75rem;cursor:pointer;font-size:.9rem;font-weight:500;color:var(--ink,#0e3a5f);transition:background .12s ease}
                    .lang-dd__item:hover{background:#f8fafc}
                    .lang-dd__item img{width:22px;height:15px;border-radius:2px;flex:none;box-shadow:0 1px 2px rgba(0,0,0,.15)}
                    .lang-dd__item.is-selected{background:rgba(14,58,95,.06);font-weight:700}
                    .lang-dd__item.is-selected::after{content:'✓';margin-left:auto;color:#0e3a5f;font-weight:700}

                    /* Grid de checkboxes de idiomas adicionales */
                    .lang-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:.7rem;margin-top:.6rem}
                    .lang-card{position:relative;display:flex;align-items:center;gap:.7rem;padding:.85rem 1rem;background:#fff;border:2px solid var(--line,#e6e9ef);border-radius:10px;cursor:pointer;transition:all .15s ease;user-select:none}
                    .lang-card:hover{border-color:rgba(14,58,95,.3);background:#fafbfc}
                    .lang-card input{position:absolute;opacity:0;width:0;height:0}
                    .lang-card__flag{width:30px;height:20px;border-radius:3px;flex:none;box-shadow:0 1px 2px rgba(0,0,0,.1)}
                    .lang-card__name{flex:1;font-size:.9rem;font-weight:600;color:var(--ink,#0e3a5f)}
                    .lang-card__check{width:20px;height:20px;border:2px solid var(--line,#e6e9ef);border-radius:50%;display:flex;align-items:center;justify-content:center;flex:none;transition:all .15s ease}
                    .lang-card.is-checked{border-color:#0e3a5f;background:linear-gradient(135deg,rgba(14,58,95,.04) 0%,rgba(14,58,95,.08) 100%)}
                    .lang-card.is-checked .lang-card__check{border-color:#0e3a5f;background:#0e3a5f}
                    .lang-card.is-checked .lang-card__check svg{display:block}
                    .lang-card.is-checked .lang-card__check svg path{stroke:#fff}
                    .lang-card__check svg{display:none;width:14px;height:14px}
                    .lang-card.is-default{border-color:#c9a84c;background:linear-gradient(135deg,rgba(201,168,76,.06) 0%,rgba(201,168,76,.12) 100%);cursor:default}
                    .lang-card.is-default .lang-card__check{border-color:#c9a84c;background:#c9a84c}
                    .lang-card.is-default::after{content:'Principal';position:absolute;top:-8px;right:8px;background:#c9a84c;color:#fff;font-size:.62rem;font-weight:700;padding:2px 8px;border-radius:99px;letter-spacing:.05em;text-transform:uppercase}
                    .lang-card.is-disabled{opacity:.4;cursor:not-allowed;background:#fafbfc}
                    .lang-card.is-disabled:hover{border-color:var(--line,#e6e9ef);background:#fafbfc}
                    @@media (max-width: 600px) {
                        .lang-default-card{flex-direction:column;align-items:stretch}
                        .lang-default-card__flag{width:64px;height:42px;margin:0 auto}
                        .lang-dd{min-width:0;width:100%}
                    }
                </style>

                @php
                    $locales = config('roomlyz.locales');
                    $defaultName = $locales[$defaultLang]['native'] ?? $defaultLang;
                @endphp

                {{-- Idioma principal: card con bandera grande + dropdown custom con banderas --}}
                <div class="lang-default-card">
                    <img src="/img/flags/{{ $defaultLang }}.svg" alt="" class="lang-default-card__flag" id="lang-default-flag">
                    <div class="lang-default-card__info">
                        <label>@lang('panel.web_lang_default')</label>
                        <strong id="lang-default-name">{{ $defaultName }}</strong>
                    </div>

                    {{-- Dropdown custom con banderas dentro de las opciones --}}
                    <div class="lang-dd" id="lang-default-dd">
                        <button type="button" class="lang-dd__trigger" id="lang-default-trigger">
                            <img src="/img/flags/{{ $defaultLang }}.svg" alt="" id="lang-default-trigger-flag">
                            <span id="lang-default-trigger-name">{{ $defaultName }}</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <ul class="lang-dd__menu" id="lang-default-menu" hidden>
                            @foreach($locales as $code => $loc)
                                <li class="lang-dd__item {{ $code === $defaultLang ? 'is-selected' : '' }}" data-value="{{ $code }}" data-name="{{ $loc['native'] }}">
                                    <img src="/img/flags/{{ $code }}.svg" alt="">
                                    <span>{{ $loc['native'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Valor real que viaja en el form --}}
                    <input type="hidden" name="idioma_default" id="idioma_default" value="{{ $defaultLang }}">
                </div>

                {{-- Idiomas adicionales con checkbox + bandera --}}
                @if($isBasic)
                    <p style="margin:0 0 .8rem;font-size:.88rem;color:var(--ink-soft,#6b7785)">
                        {!! __('panel.webedit_lang_extra_basic') !!}
                    </p>
                @else
                    <p style="margin:0 0 .8rem;font-size:.88rem;color:var(--ink-soft,#6b7785)">
                        @lang('panel.webedit_lang_extra_premium')
                    </p>
                @endif

                <div class="lang-grid" id="lang-grid" data-mode="{{ $isBasic ? 'basic' : 'premium' }}">
                    @foreach($locales as $code => $loc)
                        @php
                            $isDefault = $code === $defaultLang;
                            $isEnabled = in_array($code, $enabledLangs, true);
                            $isCheckedBasic = $isBasic && $code === $currentSecond;
                            $isCheckedPremium = ! $isBasic && $isEnabled;
                            $isChecked = $isDefault || $isCheckedBasic || $isCheckedPremium;
                        @endphp
                        <label class="lang-card {{ $isDefault ? 'is-default' : '' }} {{ $isChecked ? 'is-checked' : '' }}" data-lang="{{ $code }}" data-default="{{ $isDefault ? '1' : '0' }}">
                            <input type="checkbox" name="languages_enabled[]" value="{{ $code }}" @checked($isChecked) data-lang-checkbox>
                            <img src="/img/flags/{{ $code }}.svg" alt="" class="lang-card__flag">
                            <span class="lang-card__name">{{ $loc['native'] }}</span>
                            <span class="lang-card__check">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                            </span>
                        </label>
                    @endforeach
                </div>

                @if($isBasic)
                    <div style="margin-top:1.4rem;padding:.9rem 1.1rem;background:rgba(245,180,0,0.08);border-left:3px solid #f5b400;border-radius:6px;font-size:.88rem;color:#5b4815">
                        💡 @lang('panel.web_lang_basic_hint_premium')
                    </div>
                @endif

                <script @nonce>
                (function () {
                    var grid = document.getElementById('lang-grid');
                    var hiddenInput = document.getElementById('idioma_default');
                    if (! grid || ! hiddenInput) return;

                    var mode = grid.getAttribute('data-mode'); // 'basic' o 'premium'
                    var defaultFlag = document.getElementById('lang-default-flag');
                    var defaultName = document.getElementById('lang-default-name');
                    var triggerFlag = document.getElementById('lang-default-trigger-flag');
                    var triggerName = document.getElementById('lang-default-trigger-name');

                    // ── Dropdown custom del idioma principal ──
                    var trigger = document.getElementById('lang-default-trigger');
                    var menu = document.getElementById('lang-default-menu');
                    trigger.addEventListener('click', function (e) {
                        e.stopPropagation();
                        menu.hidden = ! menu.hidden;
                    });
                    document.addEventListener('click', function (e) {
                        if (! menu.hidden && ! menu.contains(e.target) && e.target !== trigger) {
                            menu.hidden = true;
                        }
                    });

                    function setDefaultLang(code, name) {
                        hiddenInput.value = code;
                        defaultFlag.src = '/img/flags/' + code + '.svg';
                        defaultName.textContent = name;
                        triggerFlag.src = '/img/flags/' + code + '.svg';
                        triggerName.textContent = name;
                        // Marcar el item seleccionado en el menu
                        menu.querySelectorAll('.lang-dd__item').forEach(function (it) {
                            it.classList.toggle('is-selected', it.getAttribute('data-value') === code);
                        });
                        syncCards();
                    }

                    menu.querySelectorAll('.lang-dd__item').forEach(function (item) {
                        item.addEventListener('click', function () {
                            menu.hidden = true;
                            setDefaultLang(item.getAttribute('data-value'), item.getAttribute('data-name'));
                        });
                    });

                    // ── Sincronizacion de los checkbox cards ──
                    function syncCards(changed) {
                        var defaultLang = hiddenInput.value;
                        var cards = grid.querySelectorAll('.lang-card');

                        // 1) Forzar el principal siempre marcado y no clickable
                        cards.forEach(function (card) {
                            var lang = card.getAttribute('data-lang');
                            var input = card.querySelector('input[type=checkbox]');
                            var isDefault = lang === defaultLang;
                            card.setAttribute('data-default', isDefault ? '1' : '0');
                            card.classList.toggle('is-default', isDefault);
                            card.classList.remove('is-disabled');
                            if (isDefault) {
                                input.checked = true;
                                input.disabled = false; // envia con el form
                            }
                        });

                        // 2) Basic: maximo 1 extra marcado, los demas se bloquean SI YA HAY 1
                        if (mode === 'basic') {
                            var checkedExtras = [];
                            cards.forEach(function (card) {
                                var input = card.querySelector('input[type=checkbox]');
                                if (input.checked && card.getAttribute('data-default') !== '1') {
                                    checkedExtras.push(card);
                                }
                            });
                            // Si el usuario acaba de marcar un nuevo extra y ya habia otro, desmarcar el anterior
                            if (changed && changed.checked && changed.getAttribute('data-default') !== '1' && checkedExtras.length > 1) {
                                checkedExtras.forEach(function (card) {
                                    var input = card.querySelector('input[type=checkbox]');
                                    if (input !== changed) input.checked = false;
                                });
                                checkedExtras = [changed.closest('.lang-card')];
                            }
                            // Si hay 1 extra marcado, deshabilitar los DEMAS no marcados
                            var hasExtra = checkedExtras.length > 0;
                            cards.forEach(function (card) {
                                var input = card.querySelector('input[type=checkbox]');
                                var isDefault = card.getAttribute('data-default') === '1';
                                if (isDefault) return;
                                var disable = hasExtra && ! input.checked;
                                card.classList.toggle('is-disabled', disable);
                                input.disabled = disable;
                            });
                        }

                        // 3) Refrescar la clase is-checked
                        cards.forEach(function (card) {
                            var input = card.querySelector('input[type=checkbox]');
                            card.classList.toggle('is-checked', input.checked);
                        });
                    }

                    // Bind change a cada checkbox (NO inline — CSP lo bloquea)
                    grid.querySelectorAll('[data-lang-checkbox]').forEach(function (input) {
                        input.addEventListener('change', function () { syncCards(input); });
                        // Click en la card del idioma principal: no debe togglear (siempre marcado)
                        input.addEventListener('click', function (e) {
                            var card = input.closest('.lang-card');
                            if (card && card.getAttribute('data-default') === '1') {
                                e.preventDefault();
                                input.checked = true;
                            }
                        });
                    });

                    // Sincronizar al cargar
                    syncCards();
                })();
                </script>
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

                <style>
                    .rmlz-editor{border:1px solid var(--line,#e6e9ef);border-radius:8px;background:#fff;overflow:hidden}
                    .rmlz-editor__bar{display:flex;flex-wrap:wrap;gap:.15rem;padding:.4rem;background:#fafbfc;border-bottom:1px solid var(--line,#e6e9ef)}
                    .rmlz-editor__btn{display:inline-flex;align-items:center;justify-content:center;width:34px;height:32px;border:0;background:transparent;color:var(--ink,#0e3a5f);border-radius:4px;cursor:pointer;font-weight:600;font-size:.9rem;transition:background .12s ease}
                    .rmlz-editor__btn:hover{background:rgba(14,58,95,.08)}
                    .rmlz-editor__btn.is-active{background:rgba(14,58,95,.14);color:var(--ink,#0e3a5f)}
                    .rmlz-editor__btn svg{width:16px;height:16px}
                    .rmlz-editor__sep{width:1px;height:22px;background:var(--line,#e6e9ef);margin:0 .25rem;align-self:center}
                    .rmlz-editor__content{min-height:280px;padding:1rem 1.2rem;outline:none;font-size:.95rem;line-height:1.6;color:var(--ink,#0e3a5f)}
                    .rmlz-editor__content:focus{background:#fffef9}
                    .rmlz-editor__content[contenteditable=true]:empty::before{content:attr(data-placeholder);color:var(--ink-soft,#94a3b8);pointer-events:none}
                    .rmlz-editor__content h2{margin:1rem 0 .5rem;font-size:1.2rem;font-weight:700}
                    .rmlz-editor__content h3{margin:.8rem 0 .4rem;font-size:1.05rem;font-weight:700}
                    .rmlz-editor__content p{margin:0 0 .8rem}
                    .rmlz-editor__content ul,.rmlz-editor__content ol{margin:0 0 .8rem;padding-left:1.5rem}
                    .rmlz-editor__content a{color:#0e3a5f;text-decoration:underline}
                </style>

                <div class="field">
                    <label>@lang('panel.web_desc_label')</label>
                    <div class="rmlz-editor" data-editor>
                        <div class="rmlz-editor__bar" role="toolbar" aria-label="{{ __('panel.webedit_editor_toolbar') }}">
                            <button type="button" class="rmlz-editor__btn" data-cmd="bold" title="{{ __('panel.webedit_editor_bold') }}"><strong>B</strong></button>
                            <button type="button" class="rmlz-editor__btn" data-cmd="italic" title="{{ __('panel.webedit_editor_italic') }}"><em>I</em></button>
                            <button type="button" class="rmlz-editor__btn" data-cmd="underline" title="{{ __('panel.webedit_editor_underline') }}"><u>U</u></button>
                            <div class="rmlz-editor__sep"></div>
                            <button type="button" class="rmlz-editor__btn" data-cmd="formatBlock" data-arg="H2" title="{{ __('panel.webedit_editor_h2') }}">H2</button>
                            <button type="button" class="rmlz-editor__btn" data-cmd="formatBlock" data-arg="H3" title="{{ __('panel.webedit_editor_h3') }}">H3</button>
                            <button type="button" class="rmlz-editor__btn" data-cmd="formatBlock" data-arg="P" title="{{ __('panel.webedit_editor_paragraph') }}">¶</button>
                            <div class="rmlz-editor__sep"></div>
                            <button type="button" class="rmlz-editor__btn" data-cmd="insertUnorderedList" title="{{ __('panel.webedit_editor_bullet_list') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="4" cy="6" r="1" fill="currentColor"/><circle cx="4" cy="12" r="1" fill="currentColor"/><circle cx="4" cy="18" r="1" fill="currentColor"/></svg>
                            </button>
                            <button type="button" class="rmlz-editor__btn" data-cmd="insertOrderedList" title="{{ __('panel.webedit_editor_numbered_list') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4M4 10h2M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>
                            </button>
                            <div class="rmlz-editor__sep"></div>
                            <button type="button" class="rmlz-editor__btn" data-cmd="createLink" title="{{ __('panel.webedit_editor_link') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            </button>
                            <button type="button" class="rmlz-editor__btn" data-cmd="unlink" title="{{ __('panel.webedit_editor_unlink') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18.84 12.25l1.72-1.71a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M5.17 11.75l-1.71 1.71a5 5 0 0 0 7.07 7.07l1.71-1.71"/><line x1="3" y1="3" x2="21" y2="21"/></svg>
                            </button>
                            <div class="rmlz-editor__sep"></div>
                            <button type="button" class="rmlz-editor__btn" data-cmd="removeFormat" title="{{ __('panel.webedit_editor_remove_format') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7V4h16v3M5 20h6M13 4L8 20"/></svg>
                            </button>
                        </div>
                        <div class="rmlz-editor__content"
                             contenteditable="true"
                             data-placeholder="@lang('panel.web_desc_placeholder')"
                             data-target="descripcion">{!! old('descripcion', $content->descripcion ?? '') !!}</div>
                    </div>
                    <input type="hidden" name="descripcion" id="descripcion" value="{{ old('descripcion', $content->descripcion ?? '') }}">
                </div>

                <script @nonce>
                (function () {
                    var editors = document.querySelectorAll('[data-editor]');
                    editors.forEach(function (editor) {
                        var content = editor.querySelector('.rmlz-editor__content');
                        var targetId = content.getAttribute('data-target');
                        var target = document.getElementById(targetId);
                        if (!target) return;

                        // Sincronizar el hidden con el HTML del editable.
                        function sync() { target.value = content.innerHTML; }
                        content.addEventListener('input', sync);
                        content.addEventListener('blur', sync);

                        // Botones del toolbar (Bold, Italic, etc. via execCommand).
                        editor.querySelectorAll('.rmlz-editor__btn').forEach(function (btn) {
                            btn.addEventListener('click', function (e) {
                                e.preventDefault();
                                var cmd = btn.getAttribute('data-cmd');
                                var arg = btn.getAttribute('data-arg') || null;

                                if (cmd === 'createLink') {
                                    var url = prompt('URL del enlace:', 'https://');
                                    if (url) {
                                        content.focus();
                                        document.execCommand('createLink', false, url);
                                    }
                                } else {
                                    content.focus();
                                    document.execCommand(cmd, false, arg);
                                }
                                sync();
                            });
                        });

                        // Forzar que al pegar no se traiga estilos raros (texto plano + autopárrafos).
                        content.addEventListener('paste', function (e) {
                            e.preventDefault();
                            var text = (e.clipboardData || window.clipboardData).getData('text');
                            document.execCommand('insertText', false, text);
                        });
                    });
                })();
                </script>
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
                    // Galeria efectiva: pending_gallery si tiene, si no la publicada.
                    $publishedPhotos = is_array($content->galeria_fotos) ? $content->galeria_fotos : [];
                    $hasPending = is_array($hotel->pending_gallery) && ! empty($hotel->pending_gallery);
                    $photos = $hasPending ? $hotel->pending_gallery : $publishedPhotos;
                    $shown = count($photos);
                    $max = $isBasic ? 5 : 100;
                @endphp

                <style>
                    .gal-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:.7rem;margin-bottom:1rem}
                    .gal-item{position:relative;aspect-ratio:1;background:#0f172a;border-radius:8px;overflow:hidden;cursor:grab;touch-action:none}
                    .gal-item:active{cursor:grabbing}
                    .gal-item img{width:100%;height:100%;object-fit:cover;display:block;pointer-events:none}
                    .gal-item__del{position:absolute;top:.4rem;right:.4rem;width:28px;height:28px;background:rgba(0,0,0,.6);color:#fff;border:0;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .15s ease;font-size:.85rem;font-weight:700}
                    .gal-item:hover .gal-item__del{opacity:1}
                    .gal-item.is-cover::before{content:'PORTADA';position:absolute;top:.4rem;left:.4rem;background:#c9a84c;color:#0e3a5f;font-size:.6rem;font-weight:800;padding:2px 6px;border-radius:4px;letter-spacing:.05em;z-index:2}
                    .gal-item.is-dragging{opacity:.5}
                    .gal-item.is-drop{outline:2px dashed #c9a84c;outline-offset:-4px}

                    .gal-upload{aspect-ratio:1;border:2px dashed var(--line,#e6e9ef);border-radius:8px;background:#fafbfc;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;color:var(--ink-soft,#6b7785);font-size:.82rem;font-weight:600;text-align:center;padding:.6rem;transition:all .15s ease}
                    .gal-upload:hover{border-color:#0e3a5f;background:#fff;color:#0e3a5f}
                    .gal-upload svg{margin-bottom:.4rem;opacity:.6}
                    .gal-upload.is-disabled{opacity:.4;cursor:not-allowed}
                    .gal-upload input{display:none}

                    .gal-status{padding:.7rem 1rem;background:#f8f9fb;border-radius:8px;font-size:.9rem;color:var(--ink-soft);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem}
                    .gal-status .gal-counter{font-weight:600;color:var(--ink,#0e3a5f)}
                    .gal-pending{padding:.6rem .9rem;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.3);border-radius:6px;font-size:.82rem;color:#5b4815;margin-top:.6rem}
                </style>

                <div class="gal-grid" id="gal-grid" data-max="{{ $max }}">
                    @foreach($photos as $i => $photo)
                        @php $path = is_array($photo) ? ($photo['path'] ?? null) : $photo; @endphp
                        @if($path)
                            <div class="gal-item {{ $i === 0 ? 'is-cover' : '' }}" draggable="true" data-path="{{ $path }}">
                                <img src="{{ $content->imageUrl($path) }}" loading="lazy" alt="">
                                <button type="button" class="gal-item__del" title="Eliminar" aria-label="Eliminar foto">✕</button>
                            </div>
                        @endif
                    @endforeach

                    {{-- Slot para subir (se oculta si ya alcanzo el limite del plan) --}}
                    <label class="gal-upload {{ $shown >= $max ? 'is-disabled' : '' }}" id="gal-upload-slot">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                        <span>@lang('panel.webedit_gallery_add_photo')</span>
                        <input type="file" accept="image/jpeg,image/png,image/webp">
                    </label>
                </div>

                <div class="gal-status">
                    <span><span class="gal-counter" id="gal-counter">{{ $shown }}</span>/{{ $max }} @lang('panel.web_gallery_count')</span>
                    <span style="font-size:.78rem">@lang('panel.webedit_gallery_reorder_hint')</span>
                </div>

                @if($hasPending)
                    <div class="gal-pending">
                        ⏳ {!! __('panel.webedit_gallery_pending') !!}
                    </div>
                @endif

                @if($isBasic && count($publishedPhotos) > 5)
                    <div style="margin-top:.6rem;padding:.7rem 1rem;background:rgba(245,180,0,.08);border-left:3px solid #f5b400;border-radius:6px;font-size:.85rem;color:#5b4815">
                        ⚠ @lang('panel.web_gallery_basic_limit', ['n' => count($publishedPhotos) - 5])
                    </div>
                @endif

                @if($isBasic)
                    <div style="margin-top:1rem;padding:.9rem 1.1rem;background:rgba(245,180,0,0.08);border-left:3px solid #f5b400;border-radius:6px;font-size:.88rem;color:#5b4815">
                        💡 @lang('panel.web_gallery_premium_upsell')
                    </div>
                @endif

                <script @nonce>
                (function () {
                    var grid = document.getElementById('gal-grid');
                    if (!grid) return;
                    var counter = document.getElementById('gal-counter');
                    var slot = document.getElementById('gal-upload-slot');
                    var input = slot.querySelector('input[type=file]');
                    var max = parseInt(grid.getAttribute('data-max'), 10);
                    var csrf = document.querySelector('meta[name="csrf-token"]')?.content
                        || document.querySelector('input[name="_token"]')?.value;

                    // Pinta el grid de cero a partir de un array [{path,url}, ...]
                    function render(gallery) {
                        // Quitamos todos los items previos pero mantenemos el slot de upload al final
                        grid.querySelectorAll('.gal-item').forEach(function (n) { n.remove(); });
                        gallery.forEach(function (g, i) {
                            var div = document.createElement('div');
                            div.className = 'gal-item' + (i === 0 ? ' is-cover' : '');
                            div.setAttribute('draggable', 'true');
                            div.setAttribute('data-path', g.path);
                            div.innerHTML = '<img src="' + g.url + '" loading="lazy" alt="">' +
                                            '<button type="button" class="gal-item__del" title="Eliminar" aria-label="Eliminar foto">✕</button>';
                            grid.insertBefore(div, slot);
                        });
                        counter.textContent = gallery.length;
                        slot.classList.toggle('is-disabled', gallery.length >= max);
                        bind();
                    }

                    // Subida AJAX
                    input.addEventListener('change', function () {
                        var file = input.files[0];
                        if (!file) return;
                        var fd = new FormData();
                        fd.append('file', file);
                        fd.append('_token', csrf);
                        slot.style.pointerEvents = 'none';
                        fetch('{{ route('hotel.mi-web.gallery.upload') }}', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
                            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
                            .then(function (res) {
                                if (!res.ok) { alert(res.body.error || 'Error al subir la foto.'); return; }
                                render(res.body.gallery);
                            })
                            .catch(function () { alert('Error de red.'); })
                            .finally(function () { slot.style.pointerEvents = ''; input.value = ''; });
                    });

                    // Borrado AJAX
                    function deleteItem(item) {
                        if (!confirm('¿Eliminar esta foto?')) return;
                        var path = item.getAttribute('data-path');
                        var fd = new FormData();
                        fd.append('path', path);
                        fd.append('_token', csrf);
                        fd.append('_method', 'DELETE');
                        fetch('{{ route('hotel.mi-web.gallery.delete') }}', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
                            .then(function (r) { return r.json(); })
                            .then(function (j) { render(j.gallery); })
                            .catch(function () { alert('Error de red.'); });
                    }

                    // Drag & drop reordering (HTML5 nativo)
                    var dragSrc = null;
                    function reorder() {
                        var items = grid.querySelectorAll('.gal-item');
                        var paths = Array.prototype.map.call(items, function (n) { return n.getAttribute('data-path'); });
                        var fd = new FormData();
                        paths.forEach(function (p) { fd.append('paths[]', p); });
                        fd.append('_token', csrf);
                        fetch('{{ route('hotel.mi-web.gallery.reorder') }}', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
                            .then(function (r) { return r.json(); })
                            .then(function (j) { render(j.gallery); });
                    }

                    function bind() {
                        grid.querySelectorAll('.gal-item').forEach(function (item) {
                            item.querySelector('.gal-item__del').addEventListener('click', function (e) {
                                e.preventDefault(); e.stopPropagation();
                                deleteItem(item);
                            });
                            item.addEventListener('dragstart', function (e) {
                                dragSrc = item; item.classList.add('is-dragging');
                                e.dataTransfer.effectAllowed = 'move';
                                e.dataTransfer.setData('text/plain', item.getAttribute('data-path') || '');
                            });
                            item.addEventListener('dragend', function () { item.classList.remove('is-dragging'); grid.querySelectorAll('.is-drop').forEach(function (n) { n.classList.remove('is-drop'); }); });
                            item.addEventListener('dragover', function (e) { if (dragSrc && dragSrc !== item) { e.preventDefault(); item.classList.add('is-drop'); } });
                            item.addEventListener('dragleave', function () { item.classList.remove('is-drop'); });
                            item.addEventListener('drop', function (e) {
                                e.preventDefault(); item.classList.remove('is-drop');
                                if (dragSrc && dragSrc !== item) {
                                    var rect = item.getBoundingClientRect();
                                    var midpoint = rect.left + rect.width / 2;
                                    if (e.clientX < midpoint) {
                                        grid.insertBefore(dragSrc, item);
                                    } else {
                                        grid.insertBefore(dragSrc, item.nextSibling);
                                    }
                                    reorder();
                                }
                            });
                        });
                    }

                    bind();
                })();
                </script>
            </div>
        </div>

        {{-- ── PANEL: BOTÓN DE RESERVA ── --}}
        <div class="we-panel" data-panel="reserva">
            <div class="we-section">
                <h3>@lang('panel.web_booking_title')</h3>
                <p class="we-section__sub">@lang('panel.web_booking_sub_premium')</p>

                @php
                    $resMode = old('reservation_mode', $hotel->reservation_mode ?: 'modal');
                    $resLabel = old('reservation_label', $hotel->reservation_label ?: 'disponibilidad');
                @endphp

                @if($resMode === 'modal')
                    {{-- Diagrama visual del flujo con formulario de disponibilidad --}}
                    <div style="margin-bottom:1.4rem;padding:1.1rem 1.2rem;background:linear-gradient(135deg,rgba(14,58,95,.04) 0%,rgba(201,168,76,.06) 100%);border:1px solid rgba(14,58,95,.12);border-radius:10px">
                        <div style="display:flex;align-items:center;gap:.6rem;font-size:.92rem;color:var(--ink,#0e3a5f);font-weight:600;margin-bottom:.5rem">
                            <span style="background:#c9a84c;color:#0e3a5f;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.78rem">✨</span>
                            @lang('panel.webedit_booking_flow_title')
                        </div>
                        <div style="display:flex;align-items:center;gap:.4rem;font-size:.85rem;color:var(--ink-soft,#475569);flex-wrap:wrap">
                            <span style="background:#fff;padding:.3rem .6rem;border:1px solid var(--line,#e6e9ef);border-radius:6px">{!! __('panel.webedit_booking_flow_step1') !!}</span>
                            <span>→</span>
                            <span style="background:#fff;padding:.3rem .6rem;border:1px solid var(--line,#e6e9ef);border-radius:6px">{!! __('panel.webedit_booking_flow_step2') !!}</span>
                            <span>→</span>
                            <span style="background:#fff;padding:.3rem .6rem;border:1px solid var(--line,#e6e9ef);border-radius:6px">@lang('panel.webedit_booking_flow_step3')</span>
                        </div>
                        <p style="margin:.6rem 0 0;font-size:.82rem;color:var(--ink-soft,#475569)">
                            @lang('panel.webedit_booking_flow_note')
                        </p>
                    </div>
                @endif

                <div class="form-grid">
                    <div class="field">
                        <label for="reservation_mode">@lang('panel.web_booking_behavior')</label>
                        <select id="reservation_mode" name="reservation_mode">
                            <option value="modal" @selected($resMode === 'modal')>@lang('panel.web_booking_behavior_modal')</option>
                            <option value="booking" @selected($resMode === 'booking')>@lang('panel.web_booking_behavior_platform')</option>
                            <option value="whatsapp" @selected($resMode === 'whatsapp')>@lang('panel.web_booking_behavior_whatsapp')</option>
                        </select>
                        <span class="field__hint">@lang('panel.web_booking_behavior_hint')</span>
                    </div>
                    <div class="field">
                        <label for="reservation_label">@lang('panel.web_booking_label')</label>
                        <select id="reservation_label" name="reservation_label">
                            <option value="disponibilidad" @selected($resLabel === 'disponibilidad')>@lang('panel.web_booking_label_availability')</option>
                            <option value="reservar" @selected($resLabel === 'reservar')>@lang('panel.web_booking_label_book')</option>
                            <option value="custom" @selected($resLabel === 'custom')>@lang('panel.web_booking_label_custom')</option>
                        </select>
                        <span class="field__hint">@lang('panel.web_booking_label_hint')</span>
                    </div>
                    <div class="field">
                        <label for="reservation_platform">@lang('panel.web_booking_platform')</label>
                        <select id="reservation_platform" name="reservation_platform">
                            <option value="">— @lang('panel.web_booking_none') —</option>
                            @foreach(['booking' => 'Booking.com', 'airbnb' => 'Airbnb', 'hotelescom' => 'Hoteles.com', 'expedia' => 'Expedia', 'vrbo' => 'Vrbo', 'direct' => __('panel.web_booking_direct'), 'other' => __('panel.web_booking_other')] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('reservation_platform', $hotel->reservation_platform) === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <span class="field__hint">@lang('panel.webedit_booking_platform_hint')</span>
                    </div>
                    <div class="field">
                        <label for="reservation_url">@lang('panel.web_booking_url')</label>
                        <input id="reservation_url" name="reservation_url" type="url" maxlength="500" value="{{ old('reservation_url', $hotel->reservation_url) }}" placeholder="https://www.booking.com/hotel/...">
                        <span class="field__hint">@lang('panel.webedit_booking_url_hint')</span>
                    </div>
                    <div class="field field--col-2">
                        <label for="reservation_button_text">@lang('panel.web_booking_text')</label>
                        <input id="reservation_button_text" name="reservation_button_text" type="text" maxlength="80" value="{{ old('reservation_button_text', $hotel->reservation_button_text) }}" placeholder="@lang('panel.web_booking_text_placeholder')">
                        <span class="field__hint">@lang('panel.webedit_booking_text_hint')</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Secciones de contenido ── --}}

        @php
            // Items existentes para los repeaters. Misma estructura que guarda el admin
            // en hotel_content (entorno_items, restauracion_items, rooms_items, reviews).
            $entorno = is_array($content->entorno_items ?? null) ? $content->entorno_items : [];
            $reviews = is_array($content->reviews ?? null) ? $content->reviews : [];
            $restItems = is_array($content->restauracion_items ?? null) ? $content->restauracion_items : [];
            $roomsItems = is_array($content->rooms_items ?? null) ? $content->rooms_items : [];
        @endphp

        @php
            // Estilos comunes para los repeaters de items con foto.
            // Lo declaro una vez aqui para no duplicarlo en entorno, restauracion, habitaciones.
        @endphp
        <style>
            .item-row{padding:1rem 1.1rem;background:#fafbfc;border:1px solid var(--line,#e6e9ef);border-radius:10px;display:grid;grid-template-columns:140px 1fr;gap:1rem;align-items:start}
            @@media (max-width: 600px) {
                .item-row{grid-template-columns:1fr}
            }
            .item-photo{position:relative;aspect-ratio:1;background:#0f172a;border-radius:8px;overflow:hidden;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:.78rem;font-weight:600;text-align:center;padding:.6rem}
            .item-photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
            .item-photo input{display:none}
            .item-photo .item-photo__empty{position:relative;z-index:1;display:flex;flex-direction:column;align-items:center;gap:.4rem}
            .item-photo.has-img .item-photo__empty{display:none}
            .item-photo.has-img:hover::after{content:'Cambiar';position:absolute;inset:0;background:rgba(0,0,0,.55);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:.82rem}
            .item-photo.is-uploading::before{content:'Subiendo...';position:absolute;inset:0;background:rgba(0,0,0,.7);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;z-index:3}
            .item-fields{display:flex;flex-direction:column;gap:.6rem;min-width:0}
            .item-fields .field{margin:0}
            .room-meta{display:flex;gap:.8rem;align-items:center;font-size:.78rem;color:var(--ink-soft,#64748b);margin-bottom:.4rem}
            .room-meta__badge{background:#dcfce7;color:#166534;padding:1px 8px;border-radius:99px;font-size:.7rem;font-weight:600}
            .room-meta__badge--draft{background:#f1f5f9;color:#64748b}
        </style>

        {{-- HABITACIONES (Premium) — lee/escribe hotel_content.rooms_items --}}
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
                    <p class="we-section__sub">@lang('panel.webedit_rooms_sub')</p>

                    @php
                        $roomsSlots = $roomsItems;
                        $roomsExtra = max(0, 2 - count($roomsSlots));
                        for ($i = 0; $i < $roomsExtra; $i++) {
                            $roomsSlots[] = ['photos' => [], 'title' => '', 'subtitle' => ''];
                        }
                    @endphp

                    <div id="rooms-repeater" data-repeater="rooms_items">
                        @foreach($roomsSlots as $idx => $room)
                            @php
                                $photos = is_array($room['photos'] ?? null) ? $room['photos'] : [];
                                $photo1 = $photos[0] ?? '';
                                $photo2 = $photos[1] ?? '';
                                $photo3 = $photos[2] ?? '';
                            @endphp
                            <div class="item-row" data-repeater-row>
                                <div style="display:flex;flex-direction:column;gap:.4rem">
                                    @foreach([0 => $photo1, 1 => $photo2, 2 => $photo3] as $pi => $p)
                                        <label class="item-photo item-photo--small {{ $p ? 'has-img' : '' }}" data-target="room-{{ $idx }}-photo-{{ $pi }}">
                                            @if($p)
                                                <img src="{{ $content->imageUrl($p) }}" alt="">
                                            @endif
                                            <div class="item-photo__empty">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                                <span>{{ $pi === 0 ? __('panel.webedit_rooms_cover') : __('panel.webedit_rooms_photo_n', ['n' => $pi + 1]) }}</span>
                                            </div>
                                            <input type="file" accept="image/jpeg,image/png,image/webp">
                                        </label>
                                        <input type="hidden" name="rooms_items[{{ $idx }}][photos][{{ $pi }}]" id="room-{{ $idx }}-photo-{{ $pi }}" value="{{ old('rooms_items.'.$idx.'.photos.'.$pi, $p) }}">
                                    @endforeach
                                </div>
                                <div class="item-fields">
                                    <div class="field">
                                        <label>@lang('panel.webedit_rooms_title_label')</label>
                                        <input type="text" name="rooms_items[{{ $idx }}][title]" maxlength="120"
                                               value="{{ old('rooms_items.'.$idx.'.title', $room['title'] ?? '') }}"
                                               placeholder="@lang('panel.webedit_rooms_title_placeholder')">
                                    </div>
                                    <div class="field">
                                        <label>@lang('panel.webedit_rooms_subtitle_label')</label>
                                        <textarea name="rooms_items[{{ $idx }}][subtitle]" rows="3" maxlength="200"
                                                  placeholder="@lang('panel.webedit_rooms_subtitle_placeholder')">{{ old('rooms_items.'.$idx.'.subtitle', $room['subtitle'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top:1rem;display:flex;gap:.6rem;align-items:center;flex-wrap:wrap">
                        <button type="button" class="btn btn--secondary" data-add-room>@lang('panel.webedit_rooms_add')</button>
                        <span style="font-size:.82rem;color:var(--ink-soft)">@lang('panel.webedit_rooms_add_hint')</span>
                    </div>
                </div>
            @endif
        </div>

        {{-- EL ENTORNO (Premium) — lee/escribe hotel_content.entorno_items --}}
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
                    <p class="we-section__sub">@lang('panel.webedit_area_sub')</p>

                    <div class="form-grid">
                        <div class="field field--col-2">
                            <label>@lang('panel.webedit_section_title_label')</label>
                            <input type="text" name="entorno_title" maxlength="200" value="{{ old('entorno_title', $content->entorno_title ?? '') }}" placeholder="@lang('panel.webedit_area_title_placeholder')">
                        </div>
                        <div class="field field--col-2">
                            <label>@lang('panel.webedit_section_subtitle_label')</label>
                            <input type="text" name="entorno_subtitle" maxlength="400" value="{{ old('entorno_subtitle', $content->entorno_subtitle ?? '') }}" placeholder="@lang('panel.webedit_area_subtitle_placeholder')">
                        </div>
                    </div>

                    <div id="entorno-repeater" data-repeater="entorno_items" style="margin-top:.6rem">
                        @php
                            $entornoSlots = $entorno;
                            $entornoExtra = max(0, 3 - count($entornoSlots));
                            for ($i = 0; $i < $entornoExtra; $i++) { $entornoSlots[] = ['image' => '', 'title' => '', 'description' => '']; }
                        @endphp

                        @foreach($entornoSlots as $i => $item)
                            @php $img = $item['image'] ?? ''; @endphp
                            <div class="item-row" data-repeater-row>
                                <label class="item-photo {{ $img ? 'has-img' : '' }}" data-target="entorno-photo-{{ $i }}">
                                    @if($img)
                                        <img src="{{ $content->imageUrl($img) }}" alt="">
                                    @endif
                                    <div class="item-photo__empty">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        <span>@lang('panel.webedit_upload_photo')</span>
                                    </div>
                                    <input type="file" accept="image/jpeg,image/png,image/webp">
                                </label>
                                <div class="item-fields">
                                    <input type="hidden" name="entorno_items[{{ $i }}][image]" id="entorno-photo-{{ $i }}" value="{{ old('entorno_items.'.$i.'.image', $img) }}">
                                    <div class="field">
                                        <label>@lang('panel.webedit_area_item_title_label')</label>
                                        <input type="text" name="entorno_items[{{ $i }}][title]" maxlength="120"
                                               value="{{ old('entorno_items.'.$i.'.title', $item['title'] ?? '') }}"
                                               placeholder="@lang('panel.webedit_area_item_title_placeholder')">
                                    </div>
                                    <div class="field">
                                        <label>@lang('panel.webedit_area_item_desc_label')</label>
                                        <textarea name="entorno_items[{{ $i }}][description]" rows="3" maxlength="400"
                                                  placeholder="@lang('panel.webedit_area_item_desc_placeholder')">{{ old('entorno_items.'.$i.'.description', $item['description'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top:1rem;display:flex;gap:.6rem;align-items:center;flex-wrap:wrap">
                        <button type="button" class="btn btn--secondary" data-add-entorno>@lang('panel.webedit_area_add')</button>
                        <span style="font-size:.82rem;color:var(--ink-soft)">@lang('panel.webedit_area_add_hint')</span>
                    </div>
                </div>
            @endif
        </div>

        {{-- RESTAURACIÓN (Premium) — lee/escribe hotel_content.restauracion_items --}}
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
                    <p class="we-section__sub">@lang('panel.webedit_dining_sub')</p>

                    @php
                        $rpType = old('restauracion_type', $hotel->restauracion_type ?: 'nearby');
                        $rpGal = [];
                        foreach ($hotel->restauranteGaleria() as $gp) { $rpGal[] = ['path' => $gp, 'url' => $hotel->fileUrl($gp)]; }
                        $rpHor = is_array($hotel->restaurante_horario) ? $hotel->restaurante_horario : [];
                        $rpWeek = ['mon' => 'Lunes', 'tue' => 'Martes', 'wed' => 'Miércoles', 'thu' => 'Jueves', 'fri' => 'Viernes', 'sat' => 'Sábado', 'sun' => 'Domingo'];
                        $rpCartaPdf = old('restaurante_carta_pdf', $content->restaurante_carta_pdf ?? '');
                    @endphp

                    <div class="field" style="max-width:380px">
                        <label>Tipo de restauración</label>
                        <select name="restauracion_type" data-rest-type>
                            <option value="none" @selected($rpType === 'none')>Ninguna (ocultar página)</option>
                            <option value="restaurant" @selected($rpType === 'restaurant')>Restaurante propio</option>
                            <option value="nearby" @selected($rpType === 'nearby')>Recomendaciones cercanas</option>
                        </select>
                    </div>

                    {{-- ── Restaurante propio ── --}}
                    <div data-rest-mode="restaurant" @if($rpType !== 'restaurant') hidden @endif style="margin-top:1rem">
                        <div class="field">
                            <label>Descripción del restaurante</label>
                            <textarea name="restaurante_descripcion" rows="5" maxlength="30000" placeholder="Cuenta cómo es vuestro restaurante, la cocina, el ambiente…">{{ old('restaurante_descripcion', $content->restaurante_descripcion ?? '') }}</textarea>
                        </div>

                        <div class="field">
                            <label>Galería del restaurante (hasta 7 fotos · la 1ª es la principal)</label>
                            <div data-rprop-gal style="display:flex;flex-wrap:wrap;gap:.6rem;margin-top:.4rem">
                                @foreach($rpGal as $gi => $g)
                                    <div data-rprop-thumb style="position:relative;width:104px;height:78px;border-radius:8px;overflow:hidden;border:1px solid #e6e3da">
                                        <input type="hidden" name="restaurante_galeria[]" value="{{ $g['path'] }}">
                                        <img src="{{ $g['url'] }}" alt="" style="width:100%;height:100%;object-fit:cover">
                                        @if($gi === 0)<span data-rprop-main style="position:absolute;top:3px;left:3px;background:#0e3a5f;color:#fff;font-size:.6rem;padding:1px 5px;border-radius:6px">Principal</span>@endif
                                        <button type="button" data-rprop-del aria-label="quitar" style="position:absolute;top:3px;right:3px;border:0;background:rgba(0,0,0,.55);color:#fff;width:20px;height:20px;border-radius:50%;cursor:pointer;line-height:1">×</button>
                                    </div>
                                @endforeach
                            </div>
                            <label class="btn btn--secondary" style="margin-top:.6rem;cursor:pointer">
                                📷 Añadir foto<input type="file" accept="image/jpeg,image/png,image/webp" data-rprop-gal-input hidden>
                            </label>
                        </div>

                        <div class="form-grid">
                            <div class="field">
                                <label>Texto del botón de la carta</label>
                                <input type="text" name="restaurante_carta_label" maxlength="120" value="{{ old('restaurante_carta_label', $content->restaurante_carta_label ?? '') }}" placeholder="Nuestra carta">
                            </div>
                            <div class="field">
                                <label>Carta en PDF</label>
                                <div data-rprop-pdf style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap">
                                    <input type="hidden" name="restaurante_carta_pdf" data-rprop-pdf-field value="{{ $rpCartaPdf }}">
                                    <label class="btn btn--secondary" style="cursor:pointer;margin:0">📄 Subir PDF<input type="file" accept="application/pdf" data-rprop-pdf-input hidden></label>
                                    <a href="{{ $rpCartaPdf ? $hotel->fileUrl($rpCartaPdf) : '#' }}" target="_blank" rel="noopener" data-rprop-pdf-link style="font-weight:600" @unless($rpCartaPdf) hidden @endunless>Ver PDF</a>
                                    <button type="button" data-rprop-pdf-del style="border:0;background:#fde8e8;color:#b91c1c;width:24px;height:24px;border-radius:50%;cursor:pointer" @unless($rpCartaPdf) hidden @endunless>×</button>
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label>Horario del restaurante</label>
                            <p style="font-size:.82rem;color:var(--ink-soft);margin:.2rem 0 .6rem">Marca «Cerrado» o pon hasta 2 franjas por día (p. ej. 12:00–15:00 y 19:00–23:00).</p>
                            <div style="display:flex;flex-direction:column;gap:.4rem">
                                <div style="display:flex;align-items:center;gap:.7rem;flex-wrap:wrap;padding:.6rem .75rem;border-radius:8px;background:linear-gradient(180deg,#eef4fb,#e6eef8);border:1px solid #d4e0f0">
                                    <span style="flex:0 0 92px;font-weight:700;color:#0e3a5f">Predeterminado</span>
                                    <span style="display:inline-flex;align-items:center;gap:.3rem">
                                        <input type="time" data-rpdef="0">–<input type="time" data-rpdef="1">
                                    </span>
                                    <span style="display:inline-flex;align-items:center;gap:.3rem">
                                        <input type="time" data-rpdef="2">–<input type="time" data-rpdef="3">
                                    </span>
                                    <button type="button" class="btn btn--secondary" data-rpdef-apply style="margin-left:auto">Aplicar a todos</button>
                                </div>
                                @foreach($rpWeek as $dk => $dl)
                                    @php
                                        $d = is_array($rpHor[$dk] ?? null) ? $rpHor[$dk] : [];
                                        $dClosed = ! empty($d['closed']);
                                        $dR = array_values(is_array($d['ranges'] ?? null) ? $d['ranges'] : []);
                                        $r0 = $dR[0] ?? []; $r1 = $dR[1] ?? [];
                                    @endphp
                                    <div data-rprop-hday style="display:flex;align-items:center;gap:.7rem;flex-wrap:wrap;padding:.5rem .65rem;border:1px solid #e6e3da;border-radius:8px">
                                        <span style="flex:0 0 92px;font-weight:600">{{ $dl }}</span>
                                        <label style="display:inline-flex;align-items:center;gap:.3rem;font-size:.85rem;color:var(--ink-soft)">
                                            <input type="checkbox" name="restaurante_horario[{{ $dk }}][closed]" value="1" data-rprop-hclosed @checked($dClosed)> Cerrado
                                        </label>
                                        <div data-rprop-hranges style="display:flex;align-items:center;gap:.8rem;flex-wrap:wrap" @if($dClosed) hidden @endif>
                                            <span style="display:inline-flex;align-items:center;gap:.3rem">
                                                <input type="time" name="restaurante_horario[{{ $dk }}][ranges][0][from]" value="{{ $r0['from'] ?? '' }}">–<input type="time" name="restaurante_horario[{{ $dk }}][ranges][0][to]" value="{{ $r0['to'] ?? '' }}">
                                            </span>
                                            <span style="display:inline-flex;align-items:center;gap:.3rem">
                                                <input type="time" name="restaurante_horario[{{ $dk }}][ranges][1][from]" value="{{ $r1['from'] ?? '' }}">–<input type="time" name="restaurante_horario[{{ $dk }}][ranges][1][to]" value="{{ $r1['to'] ?? '' }}">
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- ── Recomendaciones cercanas ── --}}
                    <div data-rest-mode="nearby" @if($rpType !== 'nearby') hidden @endif>
                    <div class="form-grid">
                        <div class="field field--col-2">
                            <label>@lang('panel.webedit_section_title_label')</label>
                            <input type="text" name="restauracion_title" maxlength="200" value="{{ old('restauracion_title', $content->restauracion_title ?? '') }}" placeholder="@lang('panel.webedit_dining_title_placeholder')">
                        </div>
                        <div class="field field--col-2">
                            <label>@lang('panel.webedit_section_subtitle_label')</label>
                            <input type="text" name="restauracion_subtitle" maxlength="400" value="{{ old('restauracion_subtitle', $content->restauracion_subtitle ?? '') }}" placeholder="@lang('panel.webedit_dining_subtitle_placeholder')">
                        </div>
                    </div>

                    <div id="restaurant-repeater" data-repeater="restauracion_items" style="margin-top:.6rem">
                        @php
                            $restSlots = $restItems;
                            $restExtra = max(0, 3 - count($restSlots));
                            for ($i = 0; $i < $restExtra; $i++) { $restSlots[] = ['image' => '', 'title' => '', 'description' => '', 'tag' => '', 'hours' => '', 'price' => '', 'distance' => '', 'link' => '']; }
                        @endphp

                        @foreach($restSlots as $i => $item)
                            @php $img = $item['image'] ?? ''; @endphp
                            <div class="item-row" data-repeater-row>
                                <label class="item-photo {{ $img ? 'has-img' : '' }}" data-target="rest-photo-{{ $i }}">
                                    @if($img)
                                        <img src="{{ $content->imageUrl($img) }}" alt="">
                                    @endif
                                    <div class="item-photo__empty">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        <span>@lang('panel.webedit_upload_photo')</span>
                                    </div>
                                    <input type="file" accept="image/jpeg,image/png,image/webp">
                                </label>
                                <div class="item-fields">
                                    <input type="hidden" name="restauracion_items[{{ $i }}][image]" id="rest-photo-{{ $i }}" value="{{ old('restauracion_items.'.$i.'.image', $img) }}">
                                    <div class="form-grid">
                                        <div class="field">
                                            <label>@lang('panel.webedit_dining_name_label')</label>
                                            <input type="text" name="restauracion_items[{{ $i }}][title]" maxlength="120"
                                                   value="{{ old('restauracion_items.'.$i.'.title', $item['title'] ?? '') }}"
                                                   placeholder="@lang('panel.webedit_dining_name_placeholder')">
                                        </div>
                                        <div class="field">
                                            <label>@lang('panel.webedit_dining_type_label')</label>
                                            <select name="restauracion_items[{{ $i }}][tag]">
                                                @foreach([
                                                    '' => __('panel.webedit_dining_type_none'),
                                                    'breakfast' => __('panel.webedit_dining_type_breakfast'),
                                                    'lunch' => __('panel.webedit_dining_type_lunch'),
                                                    'dinner' => __('panel.webedit_dining_type_dinner'),
                                                    'recommended' => __('panel.webedit_dining_type_recommended'),
                                                ] as $tk => $tl)
                                                    <option value="{{ $tk }}" @selected(old('restauracion_items.'.$i.'.tag', $item['tag'] ?? '') === $tk)>{{ $tl }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label>@lang('panel.webedit_dining_desc_label')</label>
                                        <textarea name="restauracion_items[{{ $i }}][description]" rows="2" maxlength="400"
                                                  placeholder="@lang('panel.webedit_dining_desc_placeholder')">{{ old('restauracion_items.'.$i.'.description', $item['description'] ?? '') }}</textarea>
                                    </div>
                                    <div class="form-grid">
                                        <div class="field">
                                            <label>@lang('panel.webedit_dining_hours_label')</label>
                                            <input type="text" name="restauracion_items[{{ $i }}][hours]" maxlength="60"
                                                   value="{{ old('restauracion_items.'.$i.'.hours', $item['hours'] ?? '') }}"
                                                   placeholder="13:00 – 16:00 / 20:00 – 23:00">
                                        </div>
                                        <div class="field">
                                            <label>@lang('panel.webedit_dining_price_label')</label>
                                            <input type="text" name="restauracion_items[{{ $i }}][price]" maxlength="60"
                                                   value="{{ old('restauracion_items.'.$i.'.price', $item['price'] ?? '') }}"
                                                   placeholder="25-40 €">
                                        </div>
                                        <div class="field">
                                            <label>@lang('panel.webedit_dining_distance_label')</label>
                                            <input type="text" name="restauracion_items[{{ $i }}][distance]" maxlength="60"
                                                   value="{{ old('restauracion_items.'.$i.'.distance', $item['distance'] ?? '') }}"
                                                   placeholder="@lang('panel.webedit_dining_distance_placeholder')">
                                        </div>
                                        <div class="field">
                                            <label>@lang('panel.webedit_dining_link_label')</label>
                                            <input type="url" name="restauracion_items[{{ $i }}][link]" maxlength="500"
                                                   value="{{ old('restauracion_items.'.$i.'.link', $item['link'] ?? '') }}"
                                                   placeholder="https://maps.google.com/...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top:1rem;display:flex;gap:.6rem;align-items:center;flex-wrap:wrap">
                        <button type="button" class="btn btn--secondary" data-add-rest>@lang('panel.webedit_dining_add')</button>
                        <span style="font-size:.82rem;color:var(--ink-soft)">@lang('panel.webedit_dining_add_hint')</span>
                    </div>
                    </div>{{-- /data-rest-mode=nearby --}}
                </div>
            @endif
        </div>

        {{-- CSS extra para item-photo--small (habitaciones, 3 fotos) --}}
        <style>
            .item-photo--small{width:80px;height:60px;aspect-ratio:auto;padding:.3rem;font-size:.65rem}
            .item-photo--small .item-photo__empty svg{width:14px;height:14px}
        </style>

        {{-- JS de upload de fotos por item + repeaters dinamicos (Premium) --}}
        @if($isPremium)
        <script @nonce>
        (function () {
            var csrf = document.querySelector('meta[name="csrf-token"]')?.content
                    || document.querySelector('input[name="_token"]')?.value;

            // Sube una foto y actualiza el hidden + miniatura asociados a la label.
            function bindPhotoUpload(label) {
                var input = label.querySelector('input[type=file]');
                var targetId = label.getAttribute('data-target');
                var hidden = targetId ? document.getElementById(targetId) : null;
                if (! input || ! hidden) return;
                if (label.dataset.bound === '1') return;
                label.dataset.bound = '1';

                input.addEventListener('change', function () {
                    var file = input.files[0];
                    if (! file) return;
                    var fd = new FormData();
                    fd.append('file', file);
                    fd.append('_token', csrf);
                    label.classList.add('is-uploading');
                    fetch('{{ route('hotel.mi-web.photo.upload') }}', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
                        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
                        .then(function (res) {
                            if (! res.ok) { alert(res.body.error || 'Error al subir la foto.'); return; }
                            hidden.value = res.body.path;
                            var img = label.querySelector('img');
                            if (! img) { img = document.createElement('img'); img.alt = ''; label.insertBefore(img, label.firstChild); }
                            img.src = res.body.url;
                            label.classList.add('has-img');
                        })
                        .catch(function () { alert('Error de red.'); })
                        .finally(function () { label.classList.remove('is-uploading'); input.value = ''; });
                });
            }

            // Bind inicial de todas las fotos
            document.querySelectorAll('.item-photo[data-target]').forEach(bindPhotoUpload);

            // ── Repeaters: clonar la ULTIMA fila para añadir una nueva ──
            // Cada boton tiene data-add-X y opera sobre el repeater con data-repeater=X.
            function makeAdder(buttonAttr, repeaterKey, max) {
                document.querySelectorAll('[' + buttonAttr + ']').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var rep = document.querySelector('[data-repeater="' + repeaterKey + '"]');
                        if (! rep) return;
                        var rows = rep.querySelectorAll('[data-repeater-row]');
                        if (rows.length >= max) { alert('Has llegado al máximo de ' + max + '.'); return; }
                        var last = rows[rows.length - 1];
                        var clone = last.cloneNode(true);
                        var newIdx = rows.length;

                        // Renombrar atributos name= e id= para usar el nuevo indice
                        clone.querySelectorAll('[name]').forEach(function (el) {
                            var n = el.getAttribute('name');
                            // Sustituye solo el primer numero entre corchetes: items[N][...] -> items[newIdx][...]
                            el.setAttribute('name', n.replace(/\[(\d+)\]/, '[' + newIdx + ']'));
                            if (el.tagName === 'INPUT' && el.type !== 'file') el.value = '';
                            if (el.tagName === 'TEXTAREA') el.value = '';
                            if (el.tagName === 'SELECT') el.selectedIndex = 0;
                        });
                        clone.querySelectorAll('[id]').forEach(function (el) {
                            var i = el.getAttribute('id');
                            // Sustituye el primer numero del id: foo-N-bar -> foo-newIdx-bar
                            el.setAttribute('id', i.replace(/(-)(\d+)(-|$)/, '$1' + newIdx + '$3'));
                        });
                        clone.querySelectorAll('[data-target]').forEach(function (el) {
                            var t = el.getAttribute('data-target');
                            el.setAttribute('data-target', t.replace(/(-)(\d+)(-|$)/, '$1' + newIdx + '$3'));
                        });
                        // Limpiar foto previa y estado de bind
                        clone.querySelectorAll('img').forEach(function (img) { img.remove(); });
                        clone.querySelectorAll('.item-photo').forEach(function (l) {
                            l.classList.remove('has-img');
                            delete l.dataset.bound;
                        });

                        rep.appendChild(clone);
                        clone.querySelectorAll('.item-photo[data-target]').forEach(bindPhotoUpload);
                    });
                });
            }

            makeAdder('data-add-entorno', 'entorno_items', 6);
            makeAdder('data-add-rest', 'restauracion_items', 8);
            makeAdder('data-add-room', 'rooms_items', 12);
        })();
        </script>

        {{-- Restaurante propio: toggle de modo, galería, PDF y horario --}}
        <script @nonce>
        (function () {
            var csrf = document.querySelector('meta[name="csrf-token"]')?.content
                    || document.querySelector('input[name="_token"]')?.value;

            // Toggle de modo según el tipo de restauración.
            var typeSel = document.querySelector('[data-rest-type]');
            function applyMode(type) {
                document.querySelectorAll('[data-rest-mode]').forEach(function (el) { el.hidden = (el.dataset.restMode !== type); });
            }
            if (typeSel) { applyMode(typeSel.value); typeSel.addEventListener('change', function () { applyMode(typeSel.value); }); }

            // Galería del restaurante: añadir / quitar (la 1ª es la principal).
            var gal = document.querySelector('[data-rprop-gal]');
            var galInput = document.querySelector('[data-rprop-gal-input]');
            function markMain() {
                if (!gal) return;
                var thumbs = gal.querySelectorAll('[data-rprop-thumb]');
                thumbs.forEach(function (t, i) {
                    var badge = t.querySelector('[data-rprop-main]');
                    if (i === 0 && !badge) {
                        t.insertAdjacentHTML('afterbegin', '<span data-rprop-main style="position:absolute;top:3px;left:3px;background:#0e3a5f;color:#fff;font-size:.6rem;padding:1px 5px;border-radius:6px;z-index:1">Principal</span>');
                    } else if (i !== 0 && badge) { badge.remove(); }
                });
            }
            if (gal) {
                gal.addEventListener('click', function (e) {
                    if (!e.target.closest('[data-rprop-del]')) return;
                    var t = e.target.closest('[data-rprop-thumb]');
                    if (t) { t.remove(); markMain(); }
                });
            }
            if (galInput) {
                galInput.addEventListener('change', function () {
                    var file = galInput.files[0];
                    if (!file) return;
                    if (gal.querySelectorAll('[data-rprop-thumb]').length >= 7) { alert('Máximo 7 fotos.'); galInput.value = ''; return; }
                    var fd = new FormData(); fd.append('file', file); fd.append('_token', csrf);
                    fetch('{{ route('hotel.mi-web.photo.upload') }}', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
                        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
                        .then(function (res) {
                            if (!res.ok) { alert(res.body.error || 'Error al subir la foto.'); return; }
                            var div = document.createElement('div');
                            div.setAttribute('data-rprop-thumb', '');
                            div.style.cssText = 'position:relative;width:104px;height:78px;border-radius:8px;overflow:hidden;border:1px solid #e6e3da';
                            div.innerHTML = '<input type="hidden" name="restaurante_galeria[]" value="' + res.body.path + '">'
                                + '<img src="' + res.body.url + '" alt="" style="width:100%;height:100%;object-fit:cover">'
                                + '<button type="button" data-rprop-del aria-label="quitar" style="position:absolute;top:3px;right:3px;border:0;background:rgba(0,0,0,.55);color:#fff;width:20px;height:20px;border-radius:50%;cursor:pointer;line-height:1">×</button>';
                            gal.appendChild(div); markMain();
                        })
                        .catch(function () { alert('Error de red.'); })
                        .finally(function () { galInput.value = ''; });
                });
            }

            // PDF de la carta.
            var pdfBox = document.querySelector('[data-rprop-pdf]');
            if (pdfBox) {
                var pdfInput = pdfBox.querySelector('[data-rprop-pdf-input]');
                var pdfField = pdfBox.querySelector('[data-rprop-pdf-field]');
                var pdfLink = pdfBox.querySelector('[data-rprop-pdf-link]');
                var pdfDel = pdfBox.querySelector('[data-rprop-pdf-del]');
                if (pdfInput) pdfInput.addEventListener('change', function () {
                    var file = pdfInput.files[0]; if (!file) return;
                    var fd = new FormData(); fd.append('pdf', file); fd.append('_token', csrf);
                    fetch('{{ route('hotel.mi-web.restaurante.menu') }}', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
                        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
                        .then(function (res) {
                            if (!res.ok) { alert(res.body.error || res.body.message || 'Error al subir el PDF.'); return; }
                            pdfField.value = res.body.path;
                            if (pdfLink) { pdfLink.href = res.body.url; pdfLink.hidden = false; }
                            if (pdfDel) pdfDel.hidden = false;
                        })
                        .catch(function () { alert('Error de red.'); })
                        .finally(function () { pdfInput.value = ''; });
                });
                if (pdfDel) pdfDel.addEventListener('click', function () {
                    pdfField.value = ''; if (pdfLink) pdfLink.hidden = true; pdfDel.hidden = true;
                });
            }

            // Horario: «Cerrado» oculta las franjas del día.
            document.querySelectorAll('[data-rprop-hday]').forEach(function (day) {
                var c = day.querySelector('[data-rprop-hclosed]');
                var r = day.querySelector('[data-rprop-hranges]');
                if (c && r) c.addEventListener('change', function () { r.hidden = c.checked; });
            });

            // «Predeterminado» → rellena todos los días y los abre.
            var rpdefApply = document.querySelector('[data-rpdef-apply]');
            if (rpdefApply) rpdefApply.addEventListener('click', function () {
                var vals = [0, 1, 2, 3].map(function (i) {
                    var el = document.querySelector('[data-rpdef="' + i + '"]');
                    return el ? el.value : '';
                });
                document.querySelectorAll('[data-rprop-hday]').forEach(function (day) {
                    var c = day.querySelector('[data-rprop-hclosed]');
                    var r = day.querySelector('[data-rprop-hranges]');
                    if (c) c.checked = false;
                    if (r) {
                        r.hidden = false;
                        var ins = r.querySelectorAll('input[type="time"]');
                        vals.forEach(function (v, i) { if (ins[i]) ins[i].value = v; });
                    }
                });
            });
        })();
        </script>
        @endif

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
                    <p class="we-section__sub">@lang('panel.webedit_reviews_sub')</p>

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
                                        <label>@lang('panel.webedit_reviews_name_label')</label>
                                        <input type="text" name="reviews[{{ $i }}][name]" maxlength="120"
                                               value="{{ old('reviews.'.$i.'.name', $r['name'] ?? '') }}"
                                               placeholder="Marta R.">
                                    </div>
                                    <div class="field">
                                        <label>@lang('panel.webedit_reviews_rating_label')</label>
                                        <select name="reviews[{{ $i }}][rating]">
                                            @for($s = 5; $s >= 1; $s--)
                                                <option value="{{ $s }}" @selected(old('reviews.'.$i.'.rating', $r['rating'] ?? 5) == $s)>{{ str_repeat('★', $s).str_repeat('☆', 5 - $s) }} ({{ $s }})</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="field field--col-2">
                                        <label>@lang('panel.webedit_reviews_comment_label')</label>
                                        <textarea name="reviews[{{ $i }}][text]" rows="3" maxlength="1000"
                                                  placeholder="@lang('panel.webedit_reviews_comment_placeholder')">{{ old('reviews.'.$i.'.text', $r['text'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p style="margin-top:1rem;font-size:.85rem;color:var(--ink-soft)">
                        @lang('panel.webedit_reviews_note')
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
