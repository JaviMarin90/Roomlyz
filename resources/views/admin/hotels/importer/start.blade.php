@extends('admin.layouts.app', [
    'title' => 'Importar hotel · Roomlyz',
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.index') }}" class="topbar__back">← Hoteles</a>
            <h1>Importar hotel desde URL</h1>
            <p class="topbar__sub">Pega la URL pública del hotel (Booking, Airbnb, Hoteles.com, Expedia…) y extraeremos los datos automáticamente.</p>
        </div>
    </div>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.hotels.importer.preview') }}" class="form">
        @csrf

        <div class="form-section">
            <h2 class="form-section__title">URL del alojamiento</h2>
            <div class="field">
                <label for="url">URL pública</label>
                <input id="url" name="url" type="url" required maxlength="500" autofocus
                       placeholder="https://www.booking.com/hotel/es/villa-dalias.html"
                       value="{{ old('url') }}">
                <span class="field__hint">
                    Funciona con: Booking, Airbnb, Hoteles.com, Expedia, Vrbo, Tripadvisor, o cualquier web que tenga metadatos Open Graph / Schema.org.
                </span>
                @error('url')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.hotels.index') }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">Continuar →</button>
        </div>
    </form>

    <div class="panel" style="margin-top:2rem">
        <h3 style="margin-top:0;font-size:1rem">¿Cómo funciona?</h3>
        <ol style="margin:0;padding-left:1.5rem;line-height:1.8;color:var(--ink-soft)">
            <li>Pega la URL → descargamos el HTML público.</li>
            <li>Extraemos nombre, descripción, fotos, dirección, coordenadas, calificación…</li>
            <li>Te enseñamos los datos. Puedes editar todo y reescribir la descripción con IA (sin plagio).</li>
            <li>Confirmas → se crea el hotel con todo importado + fotos guardadas localmente.</li>
        </ol>
        <p style="color:var(--mute);font-size:0.85rem;margin-bottom:0">
            <strong>Nota:</strong> Booking y Airbnb a veces bloquean fetchs externos. Si el resultado viene vacío,
            puedes rellenar los campos a mano en el siguiente paso.
        </p>
    </div>
@endsection
