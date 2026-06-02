@extends('hotel.layouts.app', [
    'title' => __('panel.editor_page_title'),
    'currentRoute' => 'editor',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.editor_eyebrow') }}</span>
            <h1>{{ __('panel.editor_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.editor_subtitle') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @if($pendingCount > 0)
        <div class="flash flash--info" style="background:#fef6e1;border:1px solid #f5d390;color:#7c5e16;border-radius:8px;padding:0.9rem 1.1rem;margin-bottom:1rem">
            @if($pendingCount > 1)
                {!! __('panel.editor_pending_changes_plural', ['count' => '<strong>'.$pendingCount.'</strong>']) !!}
            @else
                {!! __('panel.editor_pending_changes_singular', ['count' => '<strong>'.$pendingCount.'</strong>']) !!}
            @endif
        </div>
    @endif

    @php $localeMeta = config('roomlyz.locales'); @endphp

    <form method="POST" action="{{ route('hotel.editor.save') }}" id="editor-form">
        @csrf

        <div class="editor-card">
            <div class="editor-card__head">
                <h2>{{ __('panel.editor_content_by_language') }}</h2>
                <p>{{ __('panel.editor_content_by_language_hint') }}</p>
            </div>

            <nav class="editor-tabs" role="tablist">
                @foreach($enabled as $loc)
                    <button type="button" role="tab"
                            class="editor-tab {{ $loc === $defaultLocale ? 'is-active' : '' }}"
                            data-tab="{{ $loc }}"
                            aria-selected="{{ $loc === $defaultLocale ? 'true' : 'false' }}">
                        <img src="/img/flags/{{ $loc }}.svg" alt="" width="22" height="14">
                        <span>{{ $localeMeta[$loc]['native'] ?? strtoupper($loc) }}</span>
                    </button>
                @endforeach
            </nav>

            @foreach($enabled as $loc)
                @php $c = $byLocale[$loc]; @endphp
                <div class="editor-panel {{ $loc === $defaultLocale ? 'is-active' : '' }}"
                     role="tabpanel" data-panel="{{ $loc }}">

                    @if($aiAvailable)
                        <div class="ai-card ai-card--brief">
                            <div class="ai-card__head">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 2l2 6 6 2-6 2-2 6-2-6-6-2 6-2z"/>
                                </svg>
                                <h3>{{ __('panel.editor_ai_generate_title') }}</h3>
                            </div>
                            <p>{{ __('panel.editor_ai_generate_hint', ['language' => $localeMeta[$loc]['native'] ?? $loc]) }}</p>
                            <textarea data-brief="{{ $loc }}" rows="2"
                                placeholder="{{ __('panel.editor_ai_brief_placeholder') }}"></textarea>
                            <button type="button" class="btn btn--secondary ai-card__btn" data-generate-brief="{{ $loc }}">
                                ✨ {{ __('panel.editor_ai_generate_button') }}
                            </button>
                        </div>
                    @endif

                    @if($aiAvailable && $loc === $defaultLocale && count($enabled) > 1)
                        <div class="ai-card ai-card--translate">
                            <div>
                                <strong>{{ __('panel.editor_translate_all_title') }}</strong>
                                <p>{{ __('panel.editor_translate_all_hint', ['count' => count($enabled) - 1, 'language' => $localeMeta[$defaultLocale]['native'] ?? $defaultLocale]) }}</p>
                            </div>
                            <button type="button" class="btn btn--primary" data-translate-all="{{ $defaultLocale }}">
                                🌐 {{ __('panel.editor_translate_all_button') }}
                            </button>
                        </div>
                    @endif

                    <div class="ed-field">
                        <div class="ed-field__head"><label>{{ __('panel.editor_label_title', ['locale' => strtoupper($loc)]) }}</label></div>
                        <input type="text" name="t[{{ $loc }}][hero_titulo]"
                               data-field-hero-titulo="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.hero_titulo', $c->hero_titulo) }}" maxlength="200">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head"><label>{{ __('panel.editor_label_subtitle') }}</label></div>
                        <input type="text" name="t[{{ $loc }}][hero_subtitulo]"
                               data-field-hero-subtitulo="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.hero_subtitulo', $c->hero_subtitulo) }}" maxlength="300">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>{{ __('panel.editor_label_description') }}</label>
                            <span class="ed-field__hint">{{ __('panel.editor_description_hint') }}</span>
                        </div>
                        <div class="quill-wrap" data-quill-locale="{{ $loc }}"></div>
                        <textarea name="t[{{ $loc }}][descripcion]" data-field-descripcion="{{ $loc }}" hidden>{{ old('t.'.$loc.'.descripcion', $c->descripcion) }}</textarea>
                    </div>

                    <div class="ed-row">
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>{{ __('panel.editor_label_meta_title') }}</label>
                                <span class="ed-field__hint">{{ __('panel.editor_meta_title_hint') }}</span>
                            </div>
                            <input type="text" name="t[{{ $loc }}][meta_title]"
                                   data-field-meta-title="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.meta_title', $c->meta_title) }}" maxlength="70">
                        </div>
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>{{ __('panel.editor_label_meta_description') }}</label>
                                <span class="ed-field__hint">{{ __('panel.editor_meta_description_hint') }}</span>
                            </div>
                            <input type="text" name="t[{{ $loc }}][meta_description]"
                                   data-field-meta-description="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.meta_description', $c->meta_description) }}" maxlength="320">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">{{ __('panel.editor_submit_for_review') }}</button>
        </div>
    </form>

    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

    <script @nonce>
    (function () {
        var quills = {};
        document.querySelectorAll('[data-quill-locale]').forEach(function (el) {
            var loc = el.dataset.quillLocale;
            var hidden = document.querySelector('[data-field-descripcion="' + loc + '"]');
            var initial = hidden ? hidden.value : '';
            var q = new Quill(el, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [2, 3, false] }],
                        ['bold', 'italic'],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        ['link'], ['clean'],
                    ],
                },
            });
            if (initial) q.root.innerHTML = initial;
            q.on('text-change', function () { hidden.value = q.root.innerHTML; });
            quills[loc] = q;
        });

        document.querySelectorAll('.editor-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var tab = btn.dataset.tab;
                document.querySelectorAll('.editor-tab').forEach(function (b) {
                    var on = b.dataset.tab === tab;
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                document.querySelectorAll('.editor-panel').forEach(function (p) {
                    p.classList.toggle('is-active', p.dataset.panel === tab);
                });
            });
        });

        function token() { return document.querySelector('input[name="_token"]').value; }

        document.querySelectorAll('[data-generate-brief]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var loc = btn.dataset.generateBrief;
                var brief = (document.querySelector('[data-brief="' + loc + '"]')?.value || '').trim();
                if (brief.length < 10) { alert(@json(__('panel.editor_js_min_chars'))); return; }
                btn.disabled = true; var orig = btn.innerHTML; btn.innerHTML = @json(__('panel.editor_js_generating'));
                fetch(@json(route('hotel.editor.generate')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token() },
                    body: JSON.stringify({ brief: brief, locale: loc }),
                })
                .then(r => r.json())
                .then(j => {
                    if (j.error) { alert(@json(__('panel.editor_js_error_prefix')) + j.error); return; }
                    var f = j.fields || {};
                    if (f.hero_titulo) document.querySelector('[data-field-hero-titulo="' + loc + '"]').value = f.hero_titulo;
                    if (f.hero_subtitulo) document.querySelector('[data-field-hero-subtitulo="' + loc + '"]').value = f.hero_subtitulo;
                    if (f.meta_title) document.querySelector('[data-field-meta-title="' + loc + '"]').value = f.meta_title;
                    if (f.meta_description) document.querySelector('[data-field-meta-description="' + loc + '"]').value = f.meta_description;
                    if (f.descripcion && quills[loc]) {
                        quills[loc].root.innerHTML = f.descripcion;
                        document.querySelector('[data-field-descripcion="' + loc + '"]').value = f.descripcion;
                    }
                })
                .catch(e => alert(@json(__('panel.editor_js_error_prefix')) + e.message))
                .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
            });
        });

        document.querySelectorAll('[data-translate-all]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var src = btn.dataset.translateAll;
                var fields = {
                    hero_titulo: document.querySelector('[data-field-hero-titulo="' + src + '"]').value,
                    hero_subtitulo: document.querySelector('[data-field-hero-subtitulo="' + src + '"]').value,
                    descripcion: document.querySelector('[data-field-descripcion="' + src + '"]').value,
                    meta_title: document.querySelector('[data-field-meta-title="' + src + '"]').value,
                    meta_description: document.querySelector('[data-field-meta-description="' + src + '"]').value,
                };
                if (!fields.hero_titulo && !fields.descripcion) { alert(@json(__('panel.editor_js_fill_title_or_desc'))); return; }
                btn.disabled = true; var orig = btn.innerHTML; btn.innerHTML = @json(__('panel.editor_js_translating'));
                fetch(@json(route('hotel.editor.translateAll')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token() },
                    body: JSON.stringify({ source_locale: src, fields: fields }),
                })
                .then(r => r.json())
                .then(j => {
                    if (j.error) { alert(@json(__('panel.editor_js_error_prefix')) + j.error); return; }
                    var translations = j.translations || {};
                    Object.keys(translations).forEach(function (target) {
                        var t = translations[target];
                        if (t.hero_titulo) document.querySelector('[data-field-hero-titulo="' + target + '"]').value = t.hero_titulo;
                        if (t.hero_subtitulo) document.querySelector('[data-field-hero-subtitulo="' + target + '"]').value = t.hero_subtitulo;
                        if (t.meta_title) document.querySelector('[data-field-meta-title="' + target + '"]').value = t.meta_title;
                        if (t.meta_description) document.querySelector('[data-field-meta-description="' + target + '"]').value = t.meta_description;
                        if (t.descripcion && quills[target]) {
                            quills[target].root.innerHTML = t.descripcion;
                            document.querySelector('[data-field-descripcion="' + target + '"]').value = t.descripcion;
                        }
                    });
                    alert('✓ ' + @json(__('panel.editor_js_translated_prefix')) + ' ' + Object.keys(translations).length + ' ' + @json(__('panel.editor_js_translated_suffix')));
                })
                .catch(e => alert(@json(__('panel.editor_js_error_prefix')) + e.message))
                .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
            });
        });
    })();
    </script>
@endsection
