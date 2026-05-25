@extends('admin.layouts.app', [
    'title' => 'Contenido · '.$hotel->nombre,
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }}</a>
            <h1>Editor de contenidos</h1>
            <p class="topbar__sub">Todos los idiomas en una sola página. Premium se sincroniza automáticamente con Basic al guardar.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @php $localeMeta = config('roomlyz.locales'); @endphp

    <form method="POST" action="{{ route('admin.hotels.editor.save', $hotel) }}" id="editor-form">
        @csrf

        <div class="editor-card">
            <div class="editor-card__head">
                <h2>Contenido por idioma</h2>
                <p>Edita el contenido en cada idioma habilitado del hotel. La versión Basic toma estos mismos datos automáticamente.</p>
            </div>

            {{-- Tabs idiomas --}}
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

            {{-- Paneles por idioma --}}
            @foreach($enabled as $loc)
                @php $c = $byLocale[$loc]; @endphp
                <div class="editor-panel {{ $loc === $defaultLocale ? 'is-active' : '' }}"
                     role="tabpanel" data-panel="{{ $loc }}">

                    {{-- Card "Generar título y descripción con IA" --}}
                    @if($aiAvailable)
                        <div class="ai-card ai-card--brief">
                            <div class="ai-card__head">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 2l2 6 6 2-6 2-2 6-2-6-6-2 6-2z"/>
                                </svg>
                                <h3>Generar título y descripción con IA</h3>
                            </div>
                            <p>Escribe en 1-2 líneas las características clave (lo que destacarías a un cliente). La IA rellenará título, descripción, meta-título y meta-descripción en {{ $localeMeta[$loc]['native'] ?? $loc }}.</p>
                            <textarea
                                data-brief="{{ $loc }}"
                                rows="2"
                                placeholder="Ej: Villa con piscina privada en Calp, 8 huéspedes, 4 dormitorios, vistas al Peñón de Ifach..."
                            ></textarea>
                            <button type="button" class="btn btn--secondary ai-card__btn"
                                    data-generate-brief="{{ $loc }}">
                                ✨ Generar título y descripción
                            </button>
                        </div>
                    @endif

                    {{-- Card "Traducir a todos los idiomas" (solo en idioma default) --}}
                    @if($aiAvailable && $loc === $defaultLocale && count($enabled) > 1)
                        <div class="ai-card ai-card--translate">
                            <div>
                                <strong>Traducir a TODOS los idiomas con IA</strong>
                                <p>Rellena los 4 campos en {{ count($enabled) - 1 }} idiomas a partir del {{ $localeMeta[$defaultLocale]['native'] ?? $defaultLocale }}.</p>
                            </div>
                            <button type="button" class="btn btn--primary"
                                    data-translate-all="{{ $defaultLocale }}">
                                🌐 Traducir a todos los idiomas
                            </button>
                        </div>
                    @endif

                    {{-- Campos --}}
                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Título ({{ strtoupper($loc) }})</label>
                        </div>
                        <input type="text" name="t[{{ $loc }}][hero_titulo]"
                               data-field-hero-titulo="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.hero_titulo', $c->hero_titulo) }}"
                               maxlength="200">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Subtítulo</label>
                        </div>
                        <input type="text" name="t[{{ $loc }}][hero_subtitulo]"
                               data-field-hero-subtitulo="{{ $loc }}"
                               value="{{ old('t.'.$loc.'.hero_subtitulo', $c->hero_subtitulo) }}"
                               maxlength="300">
                    </div>

                    <div class="ed-field">
                        <div class="ed-field__head">
                            <label>Descripción</label>
                            <span class="ed-field__hint">HTML permitido: párrafos, negritas, listas, enlaces.</span>
                        </div>
                        {{-- Quill mount point + textarea espejo --}}
                        <div class="quill-wrap" data-quill-locale="{{ $loc }}"></div>
                        <textarea name="t[{{ $loc }}][descripcion]"
                                  data-field-descripcion="{{ $loc }}"
                                  hidden>{{ old('t.'.$loc.'.descripcion', $c->descripcion) }}</textarea>
                    </div>

                    <div class="ed-row">
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Meta título (SEO)</label>
                                <span class="ed-field__hint">Máx 60 caracteres</span>
                            </div>
                            <input type="text" name="t[{{ $loc }}][meta_title]"
                                   data-field-meta-title="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.meta_title', $c->meta_title) }}"
                                   maxlength="70">
                        </div>
                        <div class="ed-field">
                            <div class="ed-field__head">
                                <label>Meta description (SEO)</label>
                                <span class="ed-field__hint">Máx 160 caracteres</span>
                            </div>
                            <input type="text" name="t[{{ $loc }}][meta_description]"
                                   data-field-meta-description="{{ $loc }}"
                                   value="{{ old('t.'.$loc.'.meta_description', $c->meta_description) }}"
                                   maxlength="320">
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="form-footer">
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">Guardar todos los idiomas</button>
        </div>
    </form>

    {{-- Quill.js --}}
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

    <script @nonce>
    (function () {
        var quills = {};

        // Inicializar Quill para cada idioma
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
                        ['link'],
                        ['clean'],
                    ],
                },
            });
            if (initial) q.root.innerHTML = initial;
            q.on('text-change', function () {
                hidden.value = q.root.innerHTML;
            });
            quills[loc] = q;
        });

        // Tabs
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

        function token() {
            return document.querySelector('input[name="_token"]').value;
        }

        // Botón: Generar desde brief
        document.querySelectorAll('[data-generate-brief]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var loc = btn.dataset.generateBrief;
                var briefEl = document.querySelector('[data-brief="' + loc + '"]');
                var brief = briefEl ? briefEl.value.trim() : '';
                if (brief.length < 10) { alert('Escribe al menos 10 caracteres de descripción breve.'); return; }

                btn.disabled = true;
                var orig = btn.innerHTML;
                btn.innerHTML = 'Generando...';

                fetch(@json(route('admin.hotels.editor.generate', $hotel)), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
                    body: JSON.stringify({ brief: brief, locale: loc }),
                })
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (j.error) { alert('Error: ' + j.error); return; }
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
                .catch(function (e) { alert('Error: ' + e.message); })
                .finally(function () {
                    btn.disabled = false;
                    btn.innerHTML = orig;
                });
            });
        });

        // Botón: Traducir a todos los idiomas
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
                if (!fields.hero_titulo && !fields.descripcion) {
                    alert('Rellena al menos el título o la descripción en el idioma origen antes de traducir.');
                    return;
                }

                btn.disabled = true;
                var orig = btn.innerHTML;
                btn.innerHTML = 'Traduciendo...';

                fetch(@json(route('admin.hotels.editor.translateAll', $hotel)), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
                    body: JSON.stringify({ source_locale: src, fields: fields }),
                })
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (j.error) { alert('Error: ' + j.error); return; }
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
                    alert('✓ Traducido a ' + Object.keys(translations).length + ' idiomas.');
                })
                .catch(function (e) { alert('Error: ' + e.message); })
                .finally(function () {
                    btn.disabled = false;
                    btn.innerHTML = orig;
                });
            });
        });
    })();
    </script>
@endsection
