<script @nonce>
(function () {
    var SAVE_URL      = @json(route('admin.site.save'));
    var UPLOAD_URL    = @json(route('admin.site.image.upload'));
    var DELETE_URL    = @json(route('admin.site.image.delete'));
    var TRANSLATE_URL = @json(route('admin.site.translate'));
    var csrf = document.getElementById('site-csrf').value;

    function headers(json) {
        var h = { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' };
        if (json) h['Content-Type'] = 'application/json';
        return h;
    }

    // ── Tabs principales ────────────────────────────────────────────────
    document.querySelectorAll('.editor-tabs:not(.editor-tabs--sub) > .editor-tab[data-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tab = btn.dataset.tab;
            document.querySelectorAll('.editor-tabs:not(.editor-tabs--sub) > .editor-tab').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            document.querySelectorAll('.site-editor > .editor-panel').forEach(function (p) {
                p.classList.toggle('is-active', p.dataset.tab === tab);
            });
        });
    });

    // ── Sub-tabs de idioma (pestana Textos) ─────────────────────────────
    document.querySelectorAll('.editor-tab[data-ltab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var loc = btn.dataset.ltab;
            document.querySelectorAll('.editor-tab[data-ltab]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            document.querySelectorAll('.site-lpanel').forEach(function (p) {
                p.classList.toggle('is-active', p.dataset.lpanel === loc);
            });
        });
    });

    // ── Guardado AJAX de cada formulario ────────────────────────────────
    document.querySelectorAll('[data-tab-form]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var status = form.querySelector('[data-save-status]');
            var btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;
            if (status) { status.textContent = 'Guardando…'; status.className = 'site-foot__status'; }

            fetch(SAVE_URL, { method: 'POST', headers: headers(false), body: new FormData(form) })
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (status) {
                        status.textContent = j.ok ? 'Guardado ✓' : (j.error || 'Error al guardar');
                        status.classList.add(j.ok ? 'is-ok' : 'is-err');
                    }
                })
                .catch(function () {
                    if (status) { status.textContent = 'Error de red'; status.classList.add('is-err'); }
                })
                .finally(function () {
                    if (btn) btn.disabled = false;
                    setTimeout(function () { if (status) { status.textContent = ''; status.className = 'site-foot__status'; } }, 2600);
                });
        });
    });

    // ── Imagen unica ────────────────────────────────────────────────────
    document.querySelectorAll('[data-img-key]').forEach(function (widget) {
        var key = widget.dataset.imgKey;
        var input = widget.querySelector('[data-img-input]');
        var preview = widget.querySelector('[data-img-preview]');
        var pick = widget.querySelector('[data-img-pick]');
        var remove = widget.querySelector('[data-img-remove]');

        pick.addEventListener('click', function () { input.click(); });

        input.addEventListener('change', function () {
            if (!input.files || !input.files[0]) return;
            var fd = new FormData();
            fd.append('key', key);
            fd.append('file', input.files[0]);
            pick.disabled = true;
            fetch(UPLOAD_URL, { method: 'POST', headers: headers(false), body: fd })
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (j.url) {
                        preview.innerHTML = '<img src="' + j.url + '?v=' + Date.now() + '" alt="">';
                        remove.hidden = false;
                    } else if (j.error) { alert(j.error); }
                })
                .catch(function () { alert('Error al subir la imagen.'); })
                .finally(function () { pick.disabled = false; input.value = ''; });
        });

        remove.addEventListener('click', function () {
            if (!confirm('¿Quitar esta imagen?')) return;
            fetch(DELETE_URL, { method: 'DELETE', headers: headers(true), body: JSON.stringify({ key: key }) })
                .then(function (r) { return r.json(); })
                .then(function () {
                    preview.innerHTML = '<span class="site-img__empty">Sin imagen</span>';
                    remove.hidden = true;
                })
                .catch(function () { alert('Error al quitar la imagen.'); });
        });
    });

    // ── Lista de imagenes (logos) ───────────────────────────────────────
    document.querySelectorAll('[data-imglist-key]').forEach(function (widget) {
        var key = widget.dataset.imglistKey;
        var input = widget.querySelector('[data-imglist-input]');
        var grid = widget.querySelector('[data-imglist-grid]');
        var pick = widget.querySelector('[data-imglist-pick]');

        function tile(url) {
            var div = document.createElement('div');
            div.className = 'site-imglist__tile';
            div.setAttribute('data-imglist-item', url);
            div.innerHTML = '<img src="' + url + '" alt=""><button type="button" class="site-imglist__remove" data-imglist-remove aria-label="Quitar">×</button>';
            return div;
        }

        pick.addEventListener('click', function () { input.click(); });

        input.addEventListener('change', function () {
            if (!input.files || !input.files[0]) return;
            var fd = new FormData();
            fd.append('key', key);
            fd.append('file', input.files[0]);
            pick.disabled = true;
            fetch(UPLOAD_URL, { method: 'POST', headers: headers(false), body: fd })
                .then(function (r) { return r.json(); })
                .then(function (j) { if (j.url) grid.appendChild(tile(j.url)); else if (j.error) alert(j.error); })
                .catch(function () { alert('Error al subir el logo.'); })
                .finally(function () { pick.disabled = false; input.value = ''; });
        });

        grid.addEventListener('click', function (e) {
            var rm = e.target.closest('[data-imglist-remove]');
            if (!rm) return;
            var item = rm.closest('[data-imglist-item]');
            var url = item.getAttribute('data-imglist-item');
            fetch(DELETE_URL, { method: 'DELETE', headers: headers(true), body: JSON.stringify({ key: key, value: url }) })
                .then(function (r) { return r.json(); })
                .then(function () { item.remove(); })
                .catch(function () { alert('Error al quitar el logo.'); });
        });
    });

    // ── Traducir todos los idiomas (por bloques, con reintentos) ─────────
    var translateBtn = document.getElementById('translate-all');
    if (translateBtn) {
        function fillTexts(panel, texts) {
            if (!panel || !texts) return;
            Object.keys(texts).forEach(function (k) {
                var ta = panel.querySelector('[data-tkey="' + CSS.escape(k) + '"]');
                if (ta) ta.value = texts[k];
            });
        }

        // Devuelve las claves cuyo textarea está vacío en ese panel de idioma.
        function emptyKeys(panel) {
            var keys = [];
            if (!panel) return keys;
            panel.querySelectorAll('[data-tkey]').forEach(function (ta) {
                if ((ta.value || '').trim() === '') keys.push(ta.dataset.tkey);
            });
            return keys;
        }

        translateBtn.addEventListener('click', async function () {
            if (!confirm('Se traducirán desde el español SOLO los campos que estén vacíos en cada idioma. Los que ya tienen texto (traducidos o ajustados a mano) no se tocan. ¿Continuar?')) return;

            var chips = document.querySelectorAll('#translate-progress [data-chip]');
            var locales = Array.prototype.map.call(chips, function (c) { return c.dataset.chip; });
            translateBtn.disabled = true;
            var orig = translateBtn.textContent;

            for (var li = 0; li < locales.length; li++) {
                var loc = locales[li];
                var chip = document.querySelector('[data-chip="' + loc + '"]');
                var panel = document.querySelector('.site-lpanel[data-lpanel="' + loc + '"]');
                chip.className = 'site-chip is-running';

                // Solo las claves vacías de este idioma; si no hay ninguna, no se traduce nada.
                var keys = emptyKeys(panel);
                if (keys.length === 0) { chip.className = 'site-chip is-done'; continue; }

                var offset = 0, done = false, failed = false;
                while (!done && !failed) {
                    var j = null;
                    for (var attempt = 0; attempt < 3; attempt++) {
                        try {
                            var r = await fetch(TRANSLATE_URL, { method: 'POST', headers: headers(true), body: JSON.stringify({ locale: loc, offset: offset, keys: keys }) });
                            j = await r.json();
                            if (r.ok && j && j.ok) break;
                            j = null;
                        } catch (e) { j = null; }
                        await new Promise(function (res) { setTimeout(res, 1500); });
                    }
                    if (!j) { failed = true; break; }

                    fillTexts(panel, j.texts);
                    if (j.total) {
                        translateBtn.textContent = 'Traduciendo ' + loc.toUpperCase() + ' ' + (j.progress || 0) + '/' + j.total + '…';
                    }
                    done = !!j.done;
                    offset = j.next;
                }

                chip.className = failed ? 'site-chip is-err' : 'site-chip is-done';
            }

            translateBtn.disabled = false;
            translateBtn.textContent = orig;
        });
    }
})();
</script>
