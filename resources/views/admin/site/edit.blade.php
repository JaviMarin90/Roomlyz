@extends('admin.layouts.app')

@php
    $t = fn ($k) => $texts[$k] ?? '';
    $c = fn ($k, $d = null) => $config[$k] ?? $d;
    $textKeys = array_keys((array) config('site-defaults.texts', []));
    $f = 'admin.site.partials.field';
@endphp

@section('topbar')
    <div class="topbar__title">
        <h1>Web Roomlyz.com</h1>
        <p>Edita la landing pública. Cada pestaña se guarda por separado.</p>
    </div>
    <a href="{{ route('home', ['locale' => 'es']) }}" target="_blank" rel="noopener" class="btn btn--ghost btn--sm">Ver web ↗</a>
@endsection

@section('content')
<input type="hidden" id="site-csrf" value="{{ csrf_token() }}">

<style>
/* ===== Editor Web Roomlyz.com (tema admin: crema / terracota / ocre) ===== */
.site-editor{max-width:1000px}
.topbar__title h1{font-size:1.3rem;margin:0}
.topbar__title p{margin:.2rem 0 0;color:var(--mute);font-size:.85rem;font-weight:500}

/* ----- Pestañas como botones (envuelven, sin scroll) ----- */
.site-editor .editor-tabs{display:flex;flex-wrap:wrap;gap:.5rem;border:none;padding:0;margin:0 0 1.6rem;overflow:visible}
.site-editor .editor-tab{margin:0;padding:.55rem 1.05rem;border:1px solid var(--line-strong);border-radius:999px;background:var(--bg-card);color:var(--ink-soft);font-size:.84rem;font-weight:600;white-space:nowrap;display:inline-flex;align-items:center;gap:.45rem;transition:all .15s ease;box-shadow:0 1px 2px rgba(13,40,64,.04)}
.site-editor .editor-tab:hover{border-color:var(--navy);color:var(--navy);transform:translateY(-1px)}
.site-editor .editor-tab.is-active{background:var(--navy);border-color:var(--navy);color:#fff;box-shadow:0 6px 16px rgba(13,40,64,.18)}
.site-editor .editor-tab img{border-radius:2px}
.site-editor .editor-tabs--sub{margin:.6rem 0 0}
.site-editor .editor-tabs--sub .editor-tab.is-active{background:var(--ochre);border-color:var(--ochre);color:var(--navy)}

/* ----- Panel = tarjeta ----- */
.site-editor .editor-panel{padding:0}
.site-editor .site-panel{background:var(--bg-card);border:1px solid var(--line);border-radius:16px;padding:1.9rem 2rem;box-shadow:0 10px 34px rgba(13,40,64,.06)}

/* ----- Subtítulos de sección ----- */
.site-h{font-size:.74rem;text-transform:uppercase;letter-spacing:.09em;color:var(--terracotta);margin:2rem 0 1rem;font-weight:800;padding-bottom:.5rem;border-bottom:1px solid var(--line)}
.site-h:first-child{margin-top:0}

/* ----- Campos ----- */
.site-editor .ed-field{margin-bottom:1.05rem}
.site-editor .ed-field__head{display:flex;justify-content:space-between;align-items:baseline;gap:.6rem;margin-bottom:.35rem}
.site-editor label{font-weight:600;color:var(--ink);font-size:.86rem}
.site-editor .ed-field__hint,.site-editor .field__hint{color:var(--mute);font-size:.77rem;font-weight:500;line-height:1.4}
.site-editor input[type=text],.site-editor input[type=email],.site-editor input[type=url],.site-editor input[type=number],.site-editor textarea,.site-editor select{
    width:100%;font:inherit;font-size:.92rem;padding:.7rem .85rem;color:var(--ink);
    background:#fff;border:1px solid var(--line-strong);border-radius:9px;
    transition:border-color .15s ease,box-shadow .15s ease}
.site-editor textarea{resize:vertical;min-height:66px;line-height:1.55}
.site-editor input:focus,.site-editor textarea:focus,.site-editor select:focus{outline:none;border-color:var(--ochre);box-shadow:0 0 0 3px rgba(200,160,74,.2)}
.site-editor input[type=number]{max-width:170px}
.site-editor input[type=color]{width:56px;height:42px;padding:4px;border:1px solid var(--line-strong);border-radius:9px;background:#fff;cursor:pointer;vertical-align:middle}

/* ----- Rejillas ----- */
.site-grid{display:grid;gap:1.1rem}
.site-grid--2{grid-template-columns:repeat(2,1fr)}
.site-grid--3{grid-template-columns:repeat(3,1fr)}

/* ----- Bloques repetidos (items, pasos, planes...) ----- */
.site-block{background:var(--bg-warm);border:1px solid var(--line);border-left:3px solid var(--ochre);border-radius:12px;padding:1.2rem 1.3rem;margin-bottom:1.1rem}
.site-block__n{display:block;font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.07em;color:var(--terracotta);margin-bottom:.8rem}

/* ----- Pie con guardar ----- */
.site-foot{display:flex;align-items:center;justify-content:flex-end;gap:1.1rem;margin-top:1.7rem;padding-top:1.3rem;border-top:1px solid var(--line)}
.site-foot__status{font-size:.86rem;color:var(--mute);font-weight:600}
.site-foot__status.is-ok{color:var(--success)}
.site-foot__status.is-err{color:var(--danger)}

/* ----- Checkbox ----- */
.site-check{display:inline-flex;align-items:center;gap:.55rem;font-weight:600;cursor:pointer;color:var(--ink)}
.site-check input{width:18px;height:18px;accent-color:var(--terracotta)}

/* ----- Imagen única ----- */
.site-img{margin-bottom:1.1rem}
.site-img__label{display:block;font-weight:600;margin-bottom:.2rem;font-size:.86rem;color:var(--ink)}
.site-img__row{display:flex;gap:1.1rem;align-items:flex-start;margin-top:.5rem}
.site-img__preview{width:170px;height:108px;border:1px dashed var(--line-strong);border-radius:12px;display:flex;align-items:center;justify-content:center;text-align:center;overflow:hidden;background:var(--bg-warm);flex-shrink:0}
.site-img__preview img{width:100%;height:100%;object-fit:contain}
.site-img__empty{font-size:.76rem;color:var(--mute);padding:0 .5rem}
.site-img__actions{display:flex;flex-direction:column;gap:.55rem}

/* ----- Lista de imágenes (logos) ----- */
.site-imglist{margin-bottom:1.1rem}
.site-imglist__grid{display:flex;flex-wrap:wrap;gap:.7rem;margin:.6rem 0}
.site-imglist__tile{position:relative;width:104px;height:60px;border:1px solid var(--line-strong);border-radius:10px;overflow:hidden;background:var(--bg-warm);display:flex;align-items:center;justify-content:center}
.site-imglist__tile img{width:100%;height:100%;object-fit:contain;padding:6px}
.site-imglist__remove{position:absolute;top:3px;right:3px;width:20px;height:20px;border-radius:50%;border:none;background:rgba(13,40,64,.75);color:#fff;cursor:pointer;line-height:1;font-size:14px;padding:0;display:flex;align-items:center;justify-content:center}
.site-imglist__remove:hover{background:var(--danger)}

/* ----- Botón pequeño ----- */
.btn--sm{padding:.45rem .8rem;font-size:.8rem;border-radius:6px}

/* ----- Nota / aviso ----- */
.site-note{padding:1.1rem 1.2rem;margin-bottom:1.3rem;background:var(--bg-warm);border:1px solid var(--line);border-radius:12px}
.site-note__list{margin:.6rem 0 0;padding-left:1.2rem;font-size:.9rem;color:var(--ink-soft)}

/* ----- Traducción ----- */
.site-translate{display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;padding:1.2rem 1.3rem;margin-bottom:1.1rem;background:var(--bg-warm);border:1px solid var(--line);border-left:3px solid var(--ochre);border-radius:12px}
.site-tprogress{display:flex;flex-wrap:wrap;gap:.55rem;margin-bottom:1.4rem}
.site-chip{display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .7rem;border-radius:999px;border:1px solid var(--line-strong);font-size:.78rem;font-weight:700;color:var(--ink-soft);background:var(--bg-card)}
.site-chip img{border-radius:2px}
.site-chip.is-running{border-color:var(--ochre);color:#8a6d1f;background:#fbf3df}
.site-chip.is-done{border-color:var(--success);color:var(--success);background:rgba(45,106,63,.1)}
.site-chip.is-err{border-color:var(--danger);color:var(--danger);background:rgba(179,38,30,.08)}

/* ----- Pestaña Textos ----- */
.site-lpanel{display:none;padding-top:1.3rem}
.site-lpanel.is-active{display:block}
.site-tfield{margin-bottom:.9rem;padding-bottom:.9rem;border-bottom:1px dashed var(--line)}
.site-tfield .ed-field__head label{font-family:var(--font-mono);font-size:.74rem;color:var(--mute);text-transform:none;letter-spacing:0}
.site-tref{margin:.25rem 0 .4rem;font-size:.8rem;color:var(--ink-soft);background:var(--bg-warm);padding:.4rem .6rem;border-radius:6px;border-left:2px solid var(--line-strong)}

@@media (max-width:820px){
    .site-editor .site-panel{padding:1.3rem}
    .site-grid--2,.site-grid--3{grid-template-columns:1fr}
}
</style>

<div class="site-editor">

    {{-- ───────── TABS ───────── --}}
    <nav class="editor-tabs" role="tablist">
        @foreach([
            'general'   => 'General',
            'subheader' => 'Sub-cabecera',
            'header'    => 'Cabecera',
            'hero'      => 'Hero',
            'solve'     => 'Qué resuelves',
            'how'       => 'Cómo funciona',
            'seo'       => 'SEO',
            'pricing'   => 'Precios',
            'features'  => 'Características',
            'examples'  => 'Ejemplos',
            'reviews'   => 'Opiniones',
            'faq'       => 'FAQ',
            'contact'   => 'Contacto',
            'footer'    => 'Banner + Footer',
            'textos'    => 'Textos',
        ] as $tab => $label)
            <button type="button" class="editor-tab {{ $loop->first ? 'is-active' : '' }}" data-tab="{{ $tab }}">{{ $label }}</button>
        @endforeach
    </nav>

    {{-- ───────── GENERAL ───────── --}}
    <form class="editor-panel site-panel is-active" data-tab-form data-tab="general">
        <input type="hidden" name="tab" value="general">

        <h2 class="site-h">Marca e iconos</h2>
        <div class="site-grid">
            @include('admin.site.partials.image', ['key' => 'logo', 'label' => 'Logo (cabecera)', 'current' => $c('logo'), 'hint' => 'PNG o SVG con fondo transparente.'])
            @include('admin.site.partials.image', ['key' => 'favicon', 'label' => 'Favicon', 'current' => $c('favicon'), 'hint' => '.ico, .png o .svg (32×32 o 48×48).'])
            @include('admin.site.partials.image', ['key' => 'icon_180', 'label' => 'Icono Apple (180×180)', 'current' => $c('icon_180')])
            @include('admin.site.partials.image', ['key' => 'icon_192', 'label' => 'Icono Android (192×192)', 'current' => $c('icon_192')])
            @include('admin.site.partials.image', ['key' => 'icon_512', 'label' => 'Icono Android (512×512)', 'current' => $c('icon_512')])
            @include('admin.site.partials.image', ['key' => 'meta.og_image', 'label' => 'Imagen para compartir (Open Graph 1200×630)', 'current' => $c('meta.og_image')])
        </div>

        <h2 class="site-h">SEO de la home</h2>
        @include($f, ['name' => 'text[meta.title]', 'label' => 'Título SEO (meta title)', 'value' => $t('meta.title'), 'maxlength' => 70, 'hint' => 'Máx 60-70 caracteres.'])
        @include($f, ['name' => 'text[meta.description]', 'label' => 'Descripción SEO (meta description)', 'value' => $t('meta.description'), 'rows' => 2, 'maxlength' => 180, 'hint' => 'Máx 160 caracteres.'])

        <h2 class="site-h">Código personalizado</h2>
        @include($f, ['name' => 'config[head_code]', 'label' => 'Código antes de </head>', 'value' => $c('head_code'), 'rows' => 5, 'hint' => 'Scripts de analítica, verificaciones, etc.'])
        @include($f, ['name' => 'config[body_code]', 'label' => 'Código antes de </body>', 'value' => $c('body_code'), 'rows' => 5, 'hint' => 'Chats, píxeles, etc.'])

        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── SUB-CABECERA ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="subheader">
        <input type="hidden" name="tab" value="subheader">

        <div class="ed-field">
            <label class="site-check">
                <input type="hidden" name="config[subheader.enabled]" value="0">
                <input type="checkbox" name="config[subheader.enabled]" value="1" @checked($c('subheader.enabled', true))>
                Mostrar la sub-cabecera azul
            </label>
        </div>

        @include($f, ['name' => 'text[subheader.text]', 'label' => 'Texto', 'value' => $t('subheader.text'), 'hint' => 'Las estrellas ⭐ se dibujan automáticamente con SVG a los lados.'])

        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'config[subheader.color]', 'label' => 'Color de fondo', 'value' => $c('subheader.color', '#003580'), 'type' => 'color'])
            @include($f, ['name' => 'config[subheader.text_color]', 'label' => 'Color del texto', 'value' => $c('subheader.text_color', '#ffffff'), 'type' => 'color'])
        </div>

        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── CABECERA (menú) ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="header">
        <input type="hidden" name="tab" value="header">
        <p class="field__hint">El logo se edita en la pestaña <strong>General</strong>. Aquí editas el menú y el botón.</p>
        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'text[nav.how]', 'label' => 'Enlace 1', 'value' => $t('nav.how')])
            @include($f, ['name' => 'text[nav.pricing]', 'label' => 'Enlace 2', 'value' => $t('nav.pricing')])
            @include($f, ['name' => 'text[nav.features]', 'label' => 'Enlace 3', 'value' => $t('nav.features')])
            @include($f, ['name' => 'text[nav.examples]', 'label' => 'Enlace 4', 'value' => $t('nav.examples')])
            @include($f, ['name' => 'text[nav.reviews]', 'label' => 'Enlace 5', 'value' => $t('nav.reviews')])
            @include($f, ['name' => 'text[nav.faq]', 'label' => 'Enlace 6', 'value' => $t('nav.faq')])
        </div>
        @include($f, ['name' => 'text[nav.cta]', 'label' => 'Botón dorado (CTA)', 'value' => $t('nav.cta')])
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── HERO ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="hero">
        <input type="hidden" name="tab" value="hero">
        @include($f, ['name' => 'text[hero.h1]', 'label' => 'Título (H1)', 'value' => $t('hero.h1'), 'rows' => 2])
        @include($f, ['name' => 'text[hero.subtitle]', 'label' => 'Subtítulo', 'value' => $t('hero.subtitle'), 'rows' => 3])
        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'config[hero.title_size]', 'label' => 'Tamaño del título (px)', 'value' => $c('hero.title_size', 54), 'type' => 'number'])
            @include($f, ['name' => 'config[hero.subtitle_size]', 'label' => 'Tamaño del subtítulo (px)', 'value' => $c('hero.subtitle_size', 19), 'type' => 'number'])
        </div>
        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'text[hero.btn_try]', 'label' => 'Botón principal (→ #probar)', 'value' => $t('hero.btn_try')])
            @include($f, ['name' => 'text[hero.btn_plans]', 'label' => 'Botón secundario (→ #planes)', 'value' => $t('hero.btn_plans')])
        </div>
        <div class="site-grid site-grid--3">
            @include($f, ['name' => 'text[hero.perk1]', 'label' => 'Ventaja 1', 'value' => $t('hero.perk1')])
            @include($f, ['name' => 'text[hero.perk2]', 'label' => 'Ventaja 2', 'value' => $t('hero.perk2')])
            @include($f, ['name' => 'text[hero.perk3]', 'label' => 'Ventaja 3', 'value' => $t('hero.perk3')])
        </div>
        @include($f, ['name' => 'text[hero.trust_text]', 'label' => 'Texto bajo los logos de confianza', 'value' => $t('hero.trust_text'), 'rows' => 2])

        <h2 class="site-h">Imágenes</h2>
        @include('admin.site.partials.image', ['key' => 'hero.image', 'label' => 'Imagen del hero (derecha)', 'current' => $c('hero.image'), 'hint' => 'Captura de una web tuya de ejemplo. Apaisada, mín. 1000px de ancho.'])
        @include('admin.site.partials.image-list', ['key' => 'hero.trust_logos', 'label' => 'Logos de confianza (Booking, Airbnb, Google…)', 'items' => $c('hero.trust_logos', []), 'hint' => 'Súbelos en PNG/SVG con fondo transparente, en gris si puede ser.'])

        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── QUÉ RESUELVES ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="solve">
        <input type="hidden" name="tab" value="solve">
        @include($f, ['name' => 'text[solve.title]', 'label' => 'Título de la sección', 'value' => $t('solve.title')])
        @include($f, ['name' => 'text[solve.subtitle]', 'label' => 'Subtítulo', 'value' => $t('solve.subtitle'), 'rows' => 2])
        @foreach([1,2,3,4] as $i)
            <div class="site-block">
                <span class="site-block__n">Bloque {{ $i }}</span>
                @include($f, ['name' => "text[solve.i{$i}.title]", 'label' => 'Título', 'value' => $t("solve.i{$i}.title")])
                @include($f, ['name' => "text[solve.i{$i}.text]", 'label' => 'Texto', 'value' => $t("solve.i{$i}.text"), 'rows' => 2])
            </div>
        @endforeach
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── CÓMO FUNCIONA ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="how">
        <input type="hidden" name="tab" value="how">
        @include($f, ['name' => 'text[how.title]', 'label' => 'Título', 'value' => $t('how.title')])
        @include($f, ['name' => 'text[how.subtitle]', 'label' => 'Subtítulo', 'value' => $t('how.subtitle'), 'rows' => 2])
        @foreach([1,2,3] as $i)
            <div class="site-block">
                <span class="site-block__n">Paso {{ $i }}</span>
                @include($f, ['name' => "text[how.step{$i}.title]", 'label' => 'Título', 'value' => $t("how.step{$i}.title")])
                @include($f, ['name' => "text[how.step{$i}.text]", 'label' => 'Texto', 'value' => $t("how.step{$i}.text"), 'rows' => 2])
            </div>
        @endforeach
        @include($f, ['name' => 'text[how.highlight]', 'label' => 'Mensaje destacado', 'value' => $t('how.highlight'), 'rows' => 2])
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── SEO ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="seo">
        <input type="hidden" name="tab" value="seo">
        @include($f, ['name' => 'text[seo.title]', 'label' => 'Título', 'value' => $t('seo.title')])
        @include($f, ['name' => 'text[seo.intro]', 'label' => 'Introducción', 'value' => $t('seo.intro'), 'rows' => 2])
        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'text[seo.point1]', 'label' => 'Punto 1', 'value' => $t('seo.point1')])
            @include($f, ['name' => 'text[seo.point2]', 'label' => 'Punto 2', 'value' => $t('seo.point2')])
            @include($f, ['name' => 'text[seo.point3]', 'label' => 'Punto 3', 'value' => $t('seo.point3')])
            @include($f, ['name' => 'text[seo.point4]', 'label' => 'Punto 4', 'value' => $t('seo.point4')])
        </div>
        @include($f, ['name' => 'text[seo.footnote]', 'label' => 'Nota inferior', 'value' => $t('seo.footnote')])
        @include('admin.site.partials.image', ['key' => 'seo.image', 'label' => 'Imagen de estadísticas', 'current' => $c('seo.image'), 'hint' => 'Captura del panel de estadísticas. Apaisada.'])
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── PRECIOS ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="pricing">
        <input type="hidden" name="tab" value="pricing">
        <div class="panel site-note">
            <strong>Precios actuales (desde Stripe)</strong>
            <p class="field__hint">Los importes se gestionan en Stripe; aquí solo editas los textos y las características.</p>
            <ul class="site-note__list">
                <li>Basic: {{ rtrim(rtrim(number_format($planPricing['basic']['monthly'],2),'0'),'.') }} €/mes · {{ rtrim(rtrim(number_format($planPricing['basic']['yearly'],2),'0'),'.') }} €/año</li>
                <li>Premium: {{ rtrim(rtrim(number_format($planPricing['premium']['monthly'],2),'0'),'.') }} €/mes · {{ rtrim(rtrim(number_format($planPricing['premium']['yearly'],2),'0'),'.') }} €/año</li>
            </ul>
        </div>
        @include($f, ['name' => 'text[pricing.title]', 'label' => 'Título', 'value' => $t('pricing.title')])
        @include($f, ['name' => 'text[pricing.subtitle]', 'label' => 'Subtítulo', 'value' => $t('pricing.subtitle'), 'rows' => 2])
        <div class="site-grid site-grid--3">
            @include($f, ['name' => 'text[pricing.monthly]', 'label' => 'Etiqueta Mensual', 'value' => $t('pricing.monthly')])
            @include($f, ['name' => 'text[pricing.yearly]', 'label' => 'Etiqueta Anual', 'value' => $t('pricing.yearly')])
            @include($f, ['name' => 'text[pricing.yearly_save]', 'label' => 'Badge ahorro (:pct = %)', 'value' => $t('pricing.yearly_save')])
            @include($f, ['name' => 'text[pricing.popular]', 'label' => 'Etiqueta destacado', 'value' => $t('pricing.popular')])
            @include($f, ['name' => 'text[pricing.vat_note]', 'label' => 'Nota IVA', 'value' => $t('pricing.vat_note')])
            @include($f, ['name' => 'text[pricing.btn]', 'label' => 'Texto del botón', 'value' => $t('pricing.btn')])
            @include($f, ['name' => 'text[pricing.per_month]', 'label' => 'Sufijo /mes', 'value' => $t('pricing.per_month')])
            @include($f, ['name' => 'text[pricing.billed_yearly]', 'label' => 'Texto facturación anual', 'value' => $t('pricing.billed_yearly')])
        </div>

        <div class="site-block">
            <span class="site-block__n">Plan Basic</span>
            @include($f, ['name' => 'text[pricing.basic.name]', 'label' => 'Nombre', 'value' => $t('pricing.basic.name')])
            @include($f, ['name' => 'text[pricing.basic.tagline]', 'label' => 'Lema', 'value' => $t('pricing.basic.tagline')])
            <div class="site-grid site-grid--2">
                @foreach([1,2,3,4,5,6] as $i)
                    @include($f, ['name' => "text[pricing.basic.feat{$i}]", 'label' => "Característica {$i}", 'value' => $t("pricing.basic.feat{$i}")])
                @endforeach
            </div>
        </div>
        <div class="site-block">
            <span class="site-block__n">Plan Premium</span>
            @include($f, ['name' => 'text[pricing.premium.name]', 'label' => 'Nombre', 'value' => $t('pricing.premium.name')])
            @include($f, ['name' => 'text[pricing.premium.tagline]', 'label' => 'Lema', 'value' => $t('pricing.premium.tagline')])
            <div class="site-grid site-grid--2">
                @foreach([1,2,3,4,5,6,7] as $i)
                    @include($f, ['name' => "text[pricing.premium.feat{$i}]", 'label' => "Característica {$i}", 'value' => $t("pricing.premium.feat{$i}")])
                @endforeach
            </div>
        </div>
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── CARACTERÍSTICAS ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="features">
        <input type="hidden" name="tab" value="features">
        @include($f, ['name' => 'text[features.title]', 'label' => 'Título', 'value' => $t('features.title')])
        @include($f, ['name' => 'text[features.subtitle]', 'label' => 'Subtítulo', 'value' => $t('features.subtitle'), 'rows' => 2])
        @foreach([1,2,3,4] as $i)
            <div class="site-block">
                <span class="site-block__n">Característica {{ $i }} ({{ $i % 2 ? 'imagen izquierda' : 'imagen derecha' }})</span>
                @include($f, ['name' => "text[features.f{$i}.title]", 'label' => 'Título', 'value' => $t("features.f{$i}.title")])
                @include($f, ['name' => "text[features.f{$i}.text]", 'label' => 'Texto', 'value' => $t("features.f{$i}.text"), 'rows' => 2])
                @include('admin.site.partials.image', ['key' => "features.f{$i}.image", 'label' => 'Imagen', 'current' => $c("features.f{$i}.image")])
            </div>
        @endforeach
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── EJEMPLOS ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="examples">
        <input type="hidden" name="tab" value="examples">
        @include($f, ['name' => 'text[examples.title]', 'label' => 'Título', 'value' => $t('examples.title')])
        @include($f, ['name' => 'text[examples.subtitle]', 'label' => 'Subtítulo', 'value' => $t('examples.subtitle'), 'rows' => 2])
        @foreach(['basic' => 'Ejemplo Basic', 'premium' => 'Ejemplo Premium'] as $k => $lbl)
            <div class="site-block">
                <span class="site-block__n">{{ $lbl }}</span>
                @include($f, ['name' => "text[examples.{$k}.title]", 'label' => 'Título', 'value' => $t("examples.{$k}.title")])
                @include($f, ['name' => "text[examples.{$k}.text]", 'label' => 'Texto', 'value' => $t("examples.{$k}.text"), 'rows' => 2])
                @include($f, ['name' => "text[examples.{$k}.btn]", 'label' => 'Texto del botón', 'value' => $t("examples.{$k}.btn")])
                @include($f, ['name' => "config[examples.{$k}.url]", 'label' => 'URL de la demo', 'value' => $c("examples.{$k}.url", '#')])
                @include('admin.site.partials.image', ['key' => "examples.{$k}.image", 'label' => 'Imagen / captura', 'current' => $c("examples.{$k}.image")])
            </div>
        @endforeach
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── OPINIONES ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="reviews">
        <input type="hidden" name="tab" value="reviews">
        @include($f, ['name' => 'text[reviews.title]', 'label' => 'Título', 'value' => $t('reviews.title')])
        @include($f, ['name' => 'text[reviews.subtitle]', 'label' => 'Subtítulo', 'value' => $t('reviews.subtitle'), 'rows' => 2])
        @foreach([1,2,3] as $i)
            <div class="site-block">
                <span class="site-block__n">Opinión {{ $i }} · siempre 5 estrellas</span>
                <div class="site-grid site-grid--2">
                    @include($f, ['name' => "text[reviews.r{$i}.name]", 'label' => 'Nombre', 'value' => $t("reviews.r{$i}.name")])
                    @include($f, ['name' => "text[reviews.r{$i}.place]", 'label' => 'Alojamiento', 'value' => $t("reviews.r{$i}.place")])
                </div>
                @include($f, ['name' => "text[reviews.r{$i}.text]", 'label' => 'Texto de la reseña', 'value' => $t("reviews.r{$i}.text"), 'rows' => 2])
                @include('admin.site.partials.image', ['key' => "reviews.r{$i}.photo", 'label' => 'Foto', 'current' => $c("reviews.r{$i}.photo"), 'hint' => 'Cuadrada, mín. 200×200.'])
            </div>
        @endforeach
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── FAQ ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="faq">
        <input type="hidden" name="tab" value="faq">
        @include($f, ['name' => 'text[faq.title]', 'label' => 'Título', 'value' => $t('faq.title')])
        @include($f, ['name' => 'text[faq.subtitle]', 'label' => 'Subtítulo', 'value' => $t('faq.subtitle'), 'rows' => 2])
        @foreach(range(1,10) as $i)
            <div class="site-block">
                <span class="site-block__n">Pregunta {{ $i }}</span>
                @include($f, ['name' => "text[faq.q{$i}]", 'label' => 'Pregunta', 'value' => $t("faq.q{$i}")])
                @include($f, ['name' => "text[faq.a{$i}]", 'label' => 'Respuesta', 'value' => $t("faq.a{$i}"), 'rows' => 3])
            </div>
        @endforeach
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── CONTACTO ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="contact">
        <input type="hidden" name="tab" value="contact">
        @include($f, ['name' => 'text[contact.title]', 'label' => 'Título', 'value' => $t('contact.title')])
        @include($f, ['name' => 'text[contact.subtitle]', 'label' => 'Subtítulo', 'value' => $t('contact.subtitle'), 'rows' => 2])
        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'text[contact.form.name]', 'label' => 'Etiqueta: nombre', 'value' => $t('contact.form.name')])
            @include($f, ['name' => 'text[contact.form.place]', 'label' => 'Etiqueta: alojamiento', 'value' => $t('contact.form.place')])
            @include($f, ['name' => 'text[contact.form.email]', 'label' => 'Etiqueta: email', 'value' => $t('contact.form.email')])
            @include($f, ['name' => 'text[contact.form.message]', 'label' => 'Etiqueta: mensaje', 'value' => $t('contact.form.message')])
        </div>
        @include($f, ['name' => 'text[contact.form.gdpr]', 'label' => 'Texto consentimiento (RGPD)', 'value' => $t('contact.form.gdpr')])
        <div class="site-grid site-grid--3">
            @include($f, ['name' => 'text[contact.form.submit]', 'label' => 'Botón enviar', 'value' => $t('contact.form.submit')])
            @include($f, ['name' => 'text[contact.whatsapp_label]', 'label' => 'Botón WhatsApp', 'value' => $t('contact.whatsapp_label')])
            @include($f, ['name' => 'text[contact.email_label]', 'label' => 'Botón email', 'value' => $t('contact.email_label')])
        </div>
        @include($f, ['name' => 'text[contact.success]', 'label' => 'Mensaje de éxito', 'value' => $t('contact.success'), 'rows' => 2])

        <h2 class="site-h">Datos de contacto</h2>
        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'config[contact.whatsapp]', 'label' => 'WhatsApp (internacional, sin +)', 'value' => $c('contact.whatsapp'), 'hint' => 'Ej: 34666555444. Vacío = usa el de Ajustes.'])
            @include($f, ['name' => 'config[contact.email]', 'label' => 'Email de contacto', 'value' => $c('contact.email'), 'hint' => 'Vacío = support@roomlyz.com.'])
        </div>

        <h2 class="site-h">Redes sociales (vacío = no se muestra)</h2>
        <div class="site-grid site-grid--2">
            @include($f, ['name' => 'config[social.instagram]', 'label' => 'Instagram (URL)', 'value' => $c('social.instagram')])
            @include($f, ['name' => 'config[social.facebook]', 'label' => 'Facebook (URL)', 'value' => $c('social.facebook')])
            @include($f, ['name' => 'config[social.x]', 'label' => 'X / Twitter (URL)', 'value' => $c('social.x')])
            @include($f, ['name' => 'config[social.tiktok]', 'label' => 'TikTok (URL)', 'value' => $c('social.tiktok')])
            @include($f, ['name' => 'config[social.linkedin]', 'label' => 'LinkedIn (URL)', 'value' => $c('social.linkedin')])
        </div>
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── BANNER + FOOTER ───────── --}}
    <form class="editor-panel site-panel" data-tab-form data-tab="footer">
        <input type="hidden" name="tab" value="footer">
        <h2 class="site-h">Banner final (antes del footer)</h2>
        @include($f, ['name' => 'text[prefooter.title]', 'label' => 'Título', 'value' => $t('prefooter.title'), 'rows' => 2])
        @include($f, ['name' => 'text[prefooter.text]', 'label' => 'Texto', 'value' => $t('prefooter.text'), 'rows' => 2])
        @include($f, ['name' => 'text[prefooter.btn]', 'label' => 'Botón', 'value' => $t('prefooter.btn')])
        @include('admin.site.partials.image', ['key' => 'prefooter.image', 'label' => 'Imagen de fondo del banner', 'current' => $c('prefooter.image'), 'hint' => 'Apaisada, oscura o se oscurece sola.'])

        <h2 class="site-h">Footer</h2>
        @include($f, ['name' => 'text[footer.tagline]', 'label' => 'Lema bajo el logo', 'value' => $t('footer.tagline'), 'rows' => 2])
        <div class="site-grid site-grid--3">
            @include($f, ['name' => 'text[footer.col_product]', 'label' => 'Columna 1 (título)', 'value' => $t('footer.col_product')])
            @include($f, ['name' => 'text[footer.col_resources]', 'label' => 'Columna 2 (título)', 'value' => $t('footer.col_resources')])
            @include($f, ['name' => 'text[footer.col_legal]', 'label' => 'Columna 3 (título)', 'value' => $t('footer.col_legal')])
            @include($f, ['name' => 'text[footer.col_access]', 'label' => 'Columna 4 (título)', 'value' => $t('footer.col_access')])
            @include($f, ['name' => 'text[footer.access_panel]', 'label' => 'Enlace acceso panel', 'value' => $t('footer.access_panel')])
            @include($f, ['name' => 'text[footer.need_help]', 'label' => 'Enlace ayuda', 'value' => $t('footer.need_help')])
            @include($f, ['name' => 'text[footer.made_in]', 'label' => 'Texto "Hecho en…"', 'value' => $t('footer.made_in')])
            @include($f, ['name' => 'text[footer.copyright]', 'label' => 'Copyright (:year = año)', 'value' => $t('footer.copyright')])
        </div>
        @include('admin.site.partials.foot')
    </form>

    {{-- ───────── TEXTOS (traducciones) ───────── --}}
    <div class="editor-panel site-panel" data-tab-pane data-tab="textos">
        <div class="panel site-translate">
            <div>
                <strong>Traducir toda la web a los demás idiomas</strong>
                <p class="field__hint">Toma los textos en español (master) y los traduce con IA al resto. Sobrescribe las traducciones anteriores. Puedes ajustarlas a mano más abajo.</p>
            </div>
            @if($aiAvailable)
                <button type="button" class="btn btn--primary" id="translate-all">🌐 Traducir todos los idiomas</button>
            @else
                <span class="field__hint">OpenAI no está configurado (OPENAI_API_KEY).</span>
            @endif
        </div>
        <div class="site-tprogress" id="translate-progress">
            @foreach($targetLocales as $loc)
                <span class="site-chip" data-chip="{{ $loc }}">
                    <img src="/img/flags/{{ $loc }}.svg" width="20" height="13" alt=""> {{ strtoupper($loc) }}
                </span>
            @endforeach
        </div>

        {{-- Sub-tabs por idioma --}}
        <nav class="editor-tabs editor-tabs--sub" role="tablist">
            @foreach($targetLocales as $i => $loc)
                <button type="button" class="editor-tab {{ $i === 0 ? 'is-active' : '' }}" data-ltab="{{ $loc }}">
                    <img src="/img/flags/{{ $loc }}.svg" width="22" height="14" alt=""> {{ $locales[$loc]['native'] ?? strtoupper($loc) }}
                </button>
            @endforeach
        </nav>

        @foreach($targetLocales as $i => $loc)
            <form class="site-lpanel {{ $i === 0 ? 'is-active' : '' }}" data-lpanel="{{ $loc }}" data-tab-form data-tab="textos">
                <input type="hidden" name="tab" value="textos">
                <input type="hidden" name="locale" value="{{ $loc }}">
                @foreach($textKeys as $key)
                    <div class="ed-field site-tfield">
                        <div class="ed-field__head"><label>{{ $key }}</label></div>
                        <p class="site-tref">ES: {{ $texts[$key] ?? '' }}</p>
                        <textarea name="text[{{ $key }}]" rows="2" data-tkey="{{ $key }}">{{ $localeTexts[$loc][$key] ?? '' }}</textarea>
                    </div>
                @endforeach
                @include('admin.site.partials.foot')
            </form>
        @endforeach
    </div>

</div>

@include('admin.site.partials.editor-js')
@endsection
