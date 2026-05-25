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
                    <span class="field__hint">Tamaño máximo 5 MB. Al elegir el archivo se cargará automáticamente en el textarea de abajo.</span>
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
        var pasteForm = document.querySelector('form[action="{{ route('admin.hotels.importer.preview.paste') }}"]');

        fileInput.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                alert('Archivo demasiado grande (máx 5 MB)');
                e.target.value = '';
                return;
            }
            var reader = new FileReader();
            reader.onload = function () {
                textarea.value = reader.result || '';
                // Aviso visual rápido
                textarea.style.borderColor = '#0a8754';
                setTimeout(function () { textarea.style.borderColor = ''; }, 1500);
            };
            reader.onerror = function () {
                alert('No se pudo leer el archivo. Pega el contenido a mano en el textarea de abajo.');
            };
            reader.readAsText(file, 'UTF-8');
        });

        // Evitar submit si el textarea no tiene HTML suficiente (mínimo 200 chars)
        pasteForm.addEventListener('submit', function (e) {
            var len = (textarea.value || '').trim().length;
            if (len < 200) {
                e.preventDefault();
                alert('El HTML está vacío o es demasiado corto (' + len + ' caracteres). Sube el archivo o pega el contenido completo.');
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
