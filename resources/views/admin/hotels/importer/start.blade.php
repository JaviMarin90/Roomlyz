@extends('admin.layouts.app', [
    'title' => 'Importar hotel · Roomlyz',
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.index') }}" class="topbar__back">← Hoteles</a>
            <h1>Importar hotel</h1>
            <p class="topbar__sub">Dos formas: pegar el HTML completo (recomendado, funciona siempre) o probar suerte con la URL.</p>
        </div>
    </div>
@endsection

@section('content')

    {{-- OPCIÓN A — Subir archivo HTML o pegar (recomendada) --}}
    <form method="POST" action="{{ route('admin.hotels.importer.preview.paste') }}" class="form" enctype="multipart/form-data">
        @csrf

        <div class="form-section">
            <h2 class="form-section__title">A) Importar desde HTML (recomendado)</h2>
            <p class="field__hint" style="margin-bottom:1rem;font-size:0.9rem">
                <strong>Cómo conseguir el HTML:</strong> abre la página del hotel en Booking/Airbnb/etc en tu navegador → pulsa <kbd>Ctrl+S</kbd> → elige <em>"Página web, solo HTML"</em> → te baja un archivo .html. Súbelo aquí (o pega el contenido). La IA extraerá título, descripción, fotos, capacidad, dormitorios, baños y propondrá un slug.
            </p>

            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="source_url">URL original (opcional, ayuda a la IA)</label>
                    <input id="source_url" name="source_url" type="url" maxlength="500"
                           placeholder="https://www.booking.com/hotel/es/...">
                </div>

                <div class="field field--col-2">
                    <label for="htmlFile">Subir archivo HTML</label>
                    <input id="htmlFile" type="file" accept=".html,.htm,text/html">
                    <span class="field__hint">Tamaño máximo 30 MB del archivo. Quitamos scripts, estilos, SVGs y atributos inservibles antes de enviar (reduce ~90%).</span>
                    <span id="htmlSizeInfo" style="display:block;margin-top:0.4rem;font-size:0.85rem;color:#0a8754;font-weight:600"></span>
                </div>

                <div class="field field--col-2">
                    <label for="html">… o pegar HTML directamente</label>
                    <textarea id="html" name="html" rows="10" minlength="200" maxlength="2500000"
                              placeholder="Pega aquí el HTML completo (mínimo 200 caracteres) si no subiste archivo."
                              style="font-family:monospace;font-size:0.78rem;"></textarea>
                    @error('html')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">Extraer datos con IA →</button>
        </div>
    </form>

    <script @nonce>
    (function () {
        var fileInput = document.getElementById('htmlFile');
        var textarea = document.getElementById('html');
        var sizeInfo = document.getElementById('htmlSizeInfo');
        var pasteForm = document.querySelector('form[action="{{ route('admin.hotels.importer.preview.paste') }}"]');

        // Limpia un HTML pesado en cliente: quita scripts, estilos, SVGs, comentarios,
        // links, noscript, iframes y atributos basura (data-*, style, srcset, class largo,
        // aria-*, on*). Mantiene el contenido visible y los meta/og que necesita el parser.
        // CRÍTICO: preservamos los <script type="application/ld+json"> — ahí está el oro
        // (JSON-LD de Booking/Airbnb con nombre del hotel, fotos, dirección, lat/lng…).
        function limpiarHtml(html) {
            // Quitar scripts EXCEPTO los JSON-LD (Schema.org)
            html = html.replace(/<script\b([^>]*)>([\s\S]*?)<\/script>/gi, function (match, attrs, body) {
                if (/type\s*=\s*["']application\/ld\+json["']/i.test(attrs)) {
                    return match; // preservar
                }
                return '';
            });
            html = html.replace(/<style\b[^>]*>[\s\S]*?<\/style>/gi, '');
            html = html.replace(/<noscript\b[^>]*>[\s\S]*?<\/noscript>/gi, '');
            html = html.replace(/<iframe\b[^>]*>[\s\S]*?<\/iframe>/gi, '');
            html = html.replace(/<svg\b[^>]*>[\s\S]*?<\/svg>/gi, '');
            html = html.replace(/<!--[\s\S]*?-->/g, '');
            // Tags self-closing de recursos
            html = html.replace(/<link\b[^>]*>/gi, '');
            html = html.replace(/<source\b[^>]*>/gi, '');
            // Imágenes srcset y atributos pesados (mantenemos src)
            html = html.replace(/\s(srcset|data-srcset|sizes|loading|decoding|fetchpriority)="[^"]*"/gi, '');
            // Atributos data-* y aria-* (mucho ruido)
            html = html.replace(/\sdata-[a-z0-9_\-]+="[^"]*"/gi, '');
            html = html.replace(/\saria-[a-z0-9_\-]+="[^"]*"/gi, '');
            // Atributos style="..."
            html = html.replace(/\sstyle="[^"]*"/gi, '');
            // Atributos onclick/onload/etc
            html = html.replace(/\son[a-z]+="[^"]*"/gi, '');
            // class="..." muy largos (>200 chars cada uno suele ser tailwind/booking)
            html = html.replace(/\sclass="[^"]{200,}"/gi, '');
            // role="..."
            html = html.replace(/\srole="[^"]*"/gi, '');
            // tabindex
            html = html.replace(/\stabindex="-?\d+"/gi, '');
            // Espacios en blanco repetidos
            html = html.replace(/[\t ]+/g, ' ');
            html = html.replace(/\n{3,}/g, '\n\n');
            return html.trim();
        }

        function humanSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024*1024) return (bytes/1024).toFixed(1) + ' KB';
            return (bytes/(1024*1024)).toFixed(2) + ' MB';
        }

        fileInput.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (!file) return;
            if (file.size > 30 * 1024 * 1024) {
                alert('Archivo demasiado grande (máx 30 MB en bruto)');
                e.target.value = '';
                return;
            }
            sizeInfo.textContent = 'Leyendo y limpiando ' + humanSize(file.size) + '...';
            sizeInfo.style.color = '#0071c2';

            var reader = new FileReader();
            reader.onload = function () {
                var raw = reader.result || '';
                var clean = limpiarHtml(raw);
                textarea.value = clean;

                var rawBytes = new Blob([raw]).size;
                var cleanBytes = new Blob([clean]).size;
                var pct = rawBytes > 0 ? Math.round((1 - cleanBytes/rawBytes) * 100) : 0;

                sizeInfo.style.color = cleanBytes > 8*1024*1024 ? '#c0392b' : '#0a8754';
                sizeInfo.textContent = '✓ ' + humanSize(rawBytes) + ' → ' + humanSize(cleanBytes) +
                    ' (reducido un ' + pct + '%). ' +
                    (cleanBytes > 8*1024*1024
                        ? 'Aún así supera 8 MB — recorta el textarea antes de enviar.'
                        : 'Listo para enviar.');

                textarea.style.borderColor = '#0a8754';
                setTimeout(function () { textarea.style.borderColor = ''; }, 1500);
            };
            reader.onerror = function () {
                sizeInfo.textContent = '';
                alert('No se pudo leer el archivo. Pega el contenido a mano en el textarea de abajo.');
            };
            reader.readAsText(file, 'UTF-8');
        });

        // Si el usuario pega HTML a mano directamente, también lo limpiamos al enviar
        pasteForm.addEventListener('submit', function (e) {
            var val = (textarea.value || '').trim();
            if (val.length < 200) {
                e.preventDefault();
                alert('El HTML está vacío o es demasiado corto (' + val.length + ' caracteres). Sube el archivo o pega el contenido completo.');
                return;
            }
            // Si nunca pasó por la limpieza (pegado a mano), limpiamos ahora
            if (/<script\b/i.test(val) || /<style\b/i.test(val) || /<svg\b/i.test(val)) {
                textarea.value = limpiarHtml(val);
            }
            var finalBytes = new Blob([textarea.value]).size;
            if (finalBytes > 8 * 1024 * 1024) {
                e.preventDefault();
                alert('El HTML aún pesa ' + (finalBytes/(1024*1024)).toFixed(1) + ' MB tras la limpieza. Recorta manualmente el textarea (8 MB máx).');
            }
        });
    })();
    </script>

    <hr style="margin:3rem 0;border:none;border-top:1px solid var(--line)">

    {{-- OPCIÓN B — URL (fallback, suele fallar con Booking) --}}
    <form method="POST" action="{{ route('admin.hotels.importer.preview') }}" class="form">
        @csrf

        <div class="form-section">
            <h2 class="form-section__title">B) Importar desde URL</h2>
            <p class="field__hint" style="margin-bottom:1rem">
                Booking y Airbnb suelen bloquear el fetch automático. Solo funciona con sitios que NO tengan protección anti-bot.
            </p>
            <div class="field">
                <label for="url">URL pública</label>
                <input id="url" name="url" type="url" required maxlength="500"
                       placeholder="https://www.hotel-ejemplo.com/">
                @error('url')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--secondary">Probar con URL →</button>
        </div>
    </form>
@endsection
