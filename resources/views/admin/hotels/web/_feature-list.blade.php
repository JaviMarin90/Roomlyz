{{-- Lista de características (icono + texto) con filas dinámicas.
     Variables: $name (prefijo de los name=""), $rows (array {icon,text}),
                $listId (id único), $type (hero_features|features), $iconOptions.
     El icono y la estructura (nº de filas) se reflejan en todos los idiomas;
     solo el texto es por idioma. --}}

@once
    {{-- CSS + JS del icon-picker custom: se inserta solo la primera vez que se renderiza el partial. --}}
    <style>
        /* Wrapper del select custom de icono */
        .ed-iconsel { position: relative; min-width: 170px; flex: 0 0 200px; max-width: 200px; }
        @media (max-width: 640px) { .ed-iconsel { flex: 1 1 100%; max-width: none; } }
        .ed-iconsel__native { position: absolute; opacity: 0; pointer-events: none; height: 0; width: 0; }
        .ed-iconsel__btn {
            display: flex; align-items: center; gap: 8px;
            width: 100%;
            padding: 6px 10px 6px 8px;
            background: #fff;
            border: 1px solid var(--line, #d4d8de);
            border-radius: 7px;
            font: inherit;
            font-size: 0.88rem;
            color: var(--ink, #0e3a5f);
            cursor: pointer;
            transition: border-color .15s ease, box-shadow .15s ease;
            text-align: left;
        }
        .ed-iconsel__btn:hover, .ed-iconsel__btn:focus {
            border-color: var(--accent, #c9a25a);
            outline: none;
            box-shadow: 0 0 0 3px rgba(201,162,90,0.15);
        }
        .ed-iconsel__btn svg { width: 18px; height: 18px; flex: none; color: var(--ink, #0e3a5f); }
        .ed-iconsel__btn-label { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .ed-iconsel__btn-caret { width: 12px; height: 12px; flex: none; opacity: 0.55; }

        .ed-iconsel__menu {
            position: absolute; top: calc(100% + 4px); left: 0;
            min-width: 100%;
            max-height: 280px; overflow: auto;
            background: #fff;
            border: 1px solid var(--line, #d4d8de);
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(14,58,95,0.12);
            padding: 6px;
            display: none;
            z-index: 50;
        }
        .ed-iconsel.is-open .ed-iconsel__menu { display: block; }
        .ed-iconsel__item {
            display: flex; align-items: center; gap: 10px;
            padding: 7px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.88rem;
            color: var(--ink, #0e3a5f);
            transition: background .12s ease;
        }
        .ed-iconsel__item:hover { background: rgba(14,58,95,0.06); }
        .ed-iconsel__item.is-active { background: rgba(201,162,90,0.16); font-weight: 600; }
        .ed-iconsel__item svg { width: 18px; height: 18px; flex: none; color: var(--ink, #0e3a5f); }
    </style>
    <script @nonce>
    (function () {
        // Comportamiento global del dropdown de icono (delegación a documento).
        function closeAll(except) {
            document.querySelectorAll('.ed-iconsel.is-open').forEach(function (el) {
                if (el !== except) el.classList.remove('is-open');
            });
        }
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-iconsel-toggle]');
            var sel = btn ? btn.closest('.ed-iconsel') : null;
            if (btn && sel) {
                var willOpen = ! sel.classList.contains('is-open');
                closeAll(sel);
                sel.classList.toggle('is-open', willOpen);
                return;
            }
            var item = e.target.closest('[data-iconsel-item]');
            if (item) {
                var wrap = item.closest('.ed-iconsel');
                if (! wrap) return;
                var value = item.getAttribute('data-value') || '';
                var native = wrap.querySelector('.ed-iconsel__native');
                if (native) {
                    native.value = value;
                    native.dispatchEvent(new Event('change', { bubbles: true }));
                }
                // Actualizar botón visible.
                var btnEl = wrap.querySelector('[data-iconsel-toggle]');
                if (btnEl) {
                    var iconHtml = item.querySelector('svg') ? item.querySelector('svg').outerHTML : '';
                    var label = item.querySelector('[data-iconsel-label]') ? item.querySelector('[data-iconsel-label]').textContent : '';
                    var lblEl = btnEl.querySelector('[data-iconsel-btn-label]');
                    var iconEl = btnEl.querySelector('[data-iconsel-btn-icon]');
                    if (iconEl) iconEl.innerHTML = iconHtml;
                    if (lblEl) lblEl.textContent = label || '— icono —';
                }
                // Marcar el item como activo.
                wrap.querySelectorAll('.ed-iconsel__item').forEach(function (it) { it.classList.remove('is-active'); });
                item.classList.add('is-active');
                wrap.classList.remove('is-open');
                return;
            }
            // Clic fuera: cerrar todos.
            if (! e.target.closest('.ed-iconsel')) closeAll(null);
        });
        // Cerrar con ESC.
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAll(null);
        });
        // Sincronizar botón visible cuando el <select> nativo cambia programáticamente
        // (sucede al espejar el icono entre idiomas o al rebuildear las filas).
        document.addEventListener('change', function (e) {
            var nat = e.target;
            if (! nat.classList || ! nat.classList.contains('ed-iconsel__native')) return;
            var wrap = nat.closest('.ed-iconsel');
            if (! wrap) return;
            var value = nat.value || '';
            var item = wrap.querySelector('[data-iconsel-item][data-value="' + value.replace(/"/g, '\\"') + '"]');
            if (! item) return;
            // Botón visible
            var btnEl = wrap.querySelector('[data-iconsel-toggle]');
            if (btnEl) {
                var iconHtml = item.querySelector('svg') ? item.querySelector('svg').outerHTML : '';
                var label = item.querySelector('[data-iconsel-label]') ? item.querySelector('[data-iconsel-label]').textContent : '';
                var lblEl = btnEl.querySelector('[data-iconsel-btn-label]');
                var iconEl = btnEl.querySelector('[data-iconsel-btn-icon]');
                if (iconEl) iconEl.innerHTML = iconHtml;
                if (lblEl) lblEl.textContent = label || '— icono —';
            }
            // Item activo
            wrap.querySelectorAll('.ed-iconsel__item').forEach(function (it) { it.classList.remove('is-active'); });
            item.classList.add('is-active');
        }, true);
    })();
    </script>
@endonce

<div class="feat-list" id="{{ $listId }}" data-feat-list data-feat-name="{{ $name }}" data-feat-type="{{ $type }}">
    @foreach($rows as $i => $f)
        @php
            $currentLabel = $iconOptions[$f['icon']] ?? '— icono —';
        @endphp
        <div class="feat__row">
            <span class="feat__preview" data-feat-preview>{!! \App\Support\Icons::svg($f['icon']) !!}</span>

            {{-- Dropdown visual + select nativo escondido (sigue siendo el source-of-truth del form). --}}
            <div class="ed-iconsel" data-icon-select>
                <select name="{{ $name }}[{{ $i }}][icon]" data-feat-icon class="ed-iconsel__native">
                    <option value="">— icono —</option>
                    @foreach($iconOptions as $key => $label)
                        <option value="{{ $key }}" @selected($f['icon'] === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="button" class="ed-iconsel__btn" data-iconsel-toggle>
                    <span data-iconsel-btn-icon>{!! \App\Support\Icons::svg($f['icon']) !!}</span>
                    <span class="ed-iconsel__btn-label" data-iconsel-btn-label>{{ $currentLabel }}</span>
                    <svg class="ed-iconsel__btn-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div class="ed-iconsel__menu" role="listbox">
                    <div class="ed-iconsel__item {{ $f['icon'] === '' ? 'is-active' : '' }}" data-iconsel-item data-value="" role="option">
                        <span data-iconsel-label>— icono —</span>
                    </div>
                    @foreach($iconOptions as $key => $label)
                        <div class="ed-iconsel__item {{ $f['icon'] === $key ? 'is-active' : '' }}" data-iconsel-item data-value="{{ $key }}" role="option">
                            {!! \App\Support\Icons::svg($key) !!}
                            <span data-iconsel-label>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <input type="text" name="{{ $name }}[{{ $i }}][text]" value="{{ $f['text'] }}"
                   placeholder="Texto a mostrar" maxlength="60">
            <button type="button" class="feat__remove" aria-label="quitar">×</button>
        </div>
    @endforeach
</div>
<div style="display:flex;gap:0.5rem;flex-wrap:wrap">
    <button type="button" class="btn btn--ghost btn--sm" data-feat-add-type="{{ $type }}">+ Añadir</button>
    <button type="button" class="btn btn--ghost btn--sm" data-feat-import="{{ $listId }}" data-feat-import-type="{{ $type }}">Importar JSON</button>
</div>
