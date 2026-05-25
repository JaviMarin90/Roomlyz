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

    {{-- OPCIÓN A — HTML pegado (recomendada, funciona siempre) --}}
    <form method="POST" action="{{ route('admin.hotels.importer.preview.paste') }}" class="form">
        @csrf

        <div class="form-section">
            <h2 class="form-section__title">A) Pegar HTML (recomendado)</h2>
            <p class="field__hint" style="margin-bottom:1rem;font-size:0.9rem">
                Abre la URL del hotel en tu navegador (Booking, Airbnb, Hoteles.com...), pulsa <strong>Ctrl+U</strong> para ver el código fuente, copia TODO con <strong>Ctrl+A → Ctrl+C</strong> y pégalo aquí. La IA extraerá el título, descripción, fotos, capacidad, dormitorios, baños, etc.
            </p>

            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="source_url">URL original (opcional, ayuda a la IA)</label>
                    <input id="source_url" name="source_url" type="url" maxlength="500"
                           placeholder="https://www.booking.com/hotel/es/...">
                </div>
                <div class="field field--col-2">
                    <label for="html">HTML completo de la página <span class="req">*</span></label>
                    <textarea id="html" name="html" rows="14" required minlength="200" maxlength="2500000"
                              placeholder="Pega aquí todo el HTML (Ctrl+A en la pestaña Ctrl+U y luego Ctrl+C). Mínimo 200 caracteres."
                              style="font-family:monospace;font-size:0.78rem;"></textarea>
                    @error('html')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">Extraer datos con IA →</button>
        </div>
    </form>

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
