@extends('admin.layouts.app', [
    'title' => 'Revisar importación · Roomlyz',
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.importer.start') }}" class="topbar__back">← Volver</a>
            <h1>Revisar datos importados</h1>
            <p class="topbar__sub">
                Origen: <a href="{{ $data['url'] }}" target="_blank" rel="noopener">{{ $data['url'] }}</a>
                · Fuente: <strong>{{ ucfirst($data['source']) }}</strong>
            </p>
        </div>
    </div>
@endsection

@section('content')
    @if(! empty($data['error']))
        <div class="flash flash--error">
            No pudimos descargar la URL ({{ $data['error'] }}). Rellena los campos a mano abajo.
        </div>
    @elseif(empty($data['title']) && empty($data['description']))
        <div class="flash flash--error">
            La página no expone metadatos públicos en su HTML (Open Graph / Schema.org). Probablemente requiere JavaScript para mostrar la info. Rellena a mano abajo.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.hotels.importer.store') }}" class="form">
        @csrf

        <div class="form-section">
            <h2 class="form-section__title">Identificación</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="nombre">Nombre del alojamiento <span class="req">*</span></label>
                    <input id="nombre" name="nombre" type="text" required maxlength="150"
                           value="{{ old('nombre', $data['title']) }}">
                    @error('nombre')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug (URL interna) <span class="req">*</span></label>
                    <input id="slug" name="slug" type="text" required maxlength="60"
                           pattern="^[a-z0-9]+(-[a-z0-9]+)*$"
                           value="{{ old('slug', \Illuminate\Support\Str::slug($data['title'] ?? '')) }}">
                    <span class="field__hint">Solo minúsculas, números y guiones.</span>
                    @error('slug')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="dominio">Dominio del hotel <span class="req">*</span></label>
                    <input id="dominio" name="dominio" type="text" required maxlength="255"
                           placeholder="villadalias.com"
                           value="{{ old('dominio') }}">
                    <span class="field__hint">Sin https://, sin www. Por ejemplo: villadalias.com</span>
                    @error('dominio')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="property_type">Tipo</label>
                    <select id="property_type" name="property_type">
                        @foreach(['hotel' => 'Hotel', 'villa' => 'Villa', 'apartment' => 'Apartamento', 'rural' => 'Casa rural'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('property_type', $data['property_type'] ?? 'hotel') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="plan_activo">Plan inicial</label>
                    <select id="plan_activo" name="plan_activo">
                        <option value="none">— sin plan (trial 7 días) —</option>
                        <option value="basic" @selected(old('plan_activo') === 'basic')>Basic 49€/mes</option>
                        <option value="premium" @selected(old('plan_activo', 'premium') === 'premium')>Premium 99€/mes</option>
                    </select>
                </div>
                <div class="field">
                    <label for="idioma_default">Idioma principal</label>
                    <select id="idioma_default" name="idioma_default">
                        @foreach(config('roomlyz.locales') as $code => $loc)
                            <option value="{{ $code }}" @selected(old('idioma_default', 'es') === $code)>{{ $loc['native'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="pais">País (ISO 2)</label>
                    <input id="pais" name="pais" type="text" maxlength="2" minlength="2"
                           style="text-transform:uppercase"
                           value="{{ old('pais', $data['country'] ? mb_substr($data['country'], 0, 2) : 'ES') }}">
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Ubicación</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="direccion">Dirección</label>
                    <input id="direccion" name="direccion" type="text" maxlength="255"
                           value="{{ old('direccion', $data['address']) }}">
                </div>
                <div class="field">
                    <label for="ciudad">Ciudad</label>
                    <input id="ciudad" name="ciudad" type="text" maxlength="150"
                           value="{{ old('ciudad', $data['city']) }}">
                </div>
                <div class="field">
                    <label for="latitud">Latitud</label>
                    <input id="latitud" name="latitud" type="number" step="0.000001"
                           value="{{ old('latitud', $data['latitude']) }}">
                </div>
                <div class="field">
                    <label for="longitud">Longitud</label>
                    <input id="longitud" name="longitud" type="number" step="0.000001"
                           value="{{ old('longitud', $data['longitude']) }}">
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Capacidad</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="capacity">Huéspedes</label>
                    <input id="capacity" name="capacity" type="number" min="1" max="200" value="{{ old('capacity') }}">
                </div>
                <div class="field">
                    <label for="bedrooms">Dormitorios</label>
                    <input id="bedrooms" name="bedrooms" type="number" min="0" max="50" value="{{ old('bedrooms') }}">
                </div>
                <div class="field">
                    <label for="beds">Camas</label>
                    <input id="beds" name="beds" type="number" min="0" max="100" value="{{ old('beds') }}">
                </div>
                <div class="field">
                    <label for="bathrooms">Baños</label>
                    <input id="bathrooms" name="bathrooms" type="number" min="0" max="50" value="{{ old('bathrooms') }}">
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Textos</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="hero_titulo">Título principal (hero)</label>
                    <input id="hero_titulo" name="hero_titulo" type="text" maxlength="200"
                           value="{{ old('hero_titulo', $data['title']) }}">
                </div>
                <div class="field field--col-2">
                    <label for="hero_subtitulo">Subtítulo (lede)</label>
                    <input id="hero_subtitulo" name="hero_subtitulo" type="text" maxlength="300"
                           value="{{ old('hero_subtitulo') }}">
                </div>
                <div class="field field--col-2">
                    <label for="descripcion">Descripción larga</label>
                    <textarea id="descripcion" name="descripcion" rows="6" maxlength="5000">{{ old('descripcion', $data['description']) }}</textarea>
                    @if($aiAvailable)
                        <div style="margin-top:0.6rem;display:flex;gap:0.5rem;align-items:center">
                            <button type="button" class="btn btn--secondary" data-rewrite-btn style="padding:0.4rem 0.85rem;font-size:0.8rem">
                                ✨ Reescribir con IA (editorial)
                            </button>
                            <span style="font-size:0.78rem;color:var(--ink-soft)">Sin plagio, mismo idioma, sin inventar datos.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Reserva online</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="reservation_platform">Plataforma</label>
                    <select id="reservation_platform" name="reservation_platform">
                        <option value="">— sin reserva online —</option>
                        @foreach(['booking' => 'Booking.com', 'airbnb' => 'Airbnb', 'hotelescom' => 'Hoteles.com', 'expedia' => 'Expedia', 'vrbo' => 'Vrbo', 'direct' => 'Reserva directa', 'other' => 'Otra'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('reservation_platform', $data['source']) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="reservation_url">URL de reserva</label>
                    <input id="reservation_url" name="reservation_url" type="url" maxlength="500"
                           value="{{ old('reservation_url', $data['url']) }}">
                </div>
                <div class="field field--col-2">
                    <label for="reservation_button_text">Texto del botón (opcional)</label>
                    <input id="reservation_button_text" name="reservation_button_text" type="text" maxlength="80"
                           value="{{ old('reservation_button_text') }}"
                           placeholder="Si lo dejas vacío, usamos 'Reservar en [Plataforma]'">
                </div>
                <div class="field field--col-2">
                    <label for="google_place_id">Google Place ID (para reseñas)</label>
                    <input id="google_place_id" name="google_place_id" type="text" maxlength="191"
                           value="{{ old('google_place_id') }}"
                           placeholder="ChIJN1t_tDeuEmsRUsoyG83frY4">
                </div>
            </div>
        </div>

        @if(! empty($data['images']))
            <div class="form-section">
                <h2 class="form-section__title">Fotos detectadas ({{ count($data['images']) }})</h2>
                <p class="field__hint" style="margin-bottom:1rem">Desmarca las que no quieras importar. Máximo 20 fotos.</p>
                <div class="import-images">
                    @foreach($data['images'] as $i => $img)
                        <label class="import-image">
                            <input type="checkbox" name="images[]" value="{{ $img }}" @checked($i < 12)>
                            <img src="{{ $img }}" alt="" loading="lazy" referrerpolicy="no-referrer">
                            <span class="import-image__check">✓</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="form-footer">
            <a href="{{ route('admin.hotels.importer.start') }}" class="btn btn--ghost">Volver</a>
            <button type="submit" class="btn btn--primary">Crear hotel con estos datos</button>
        </div>
    </form>

    @if($aiAvailable)
    <script @nonce>
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-rewrite-btn]');
            if (!btn) return;
            e.preventDefault();
            var ta = document.getElementById('descripcion');
            var locale = document.getElementById('idioma_default').value;
            if (!ta.value.trim()) { alert('Escribe algo primero, o pega la descripción original de Booking.'); return; }

            var orig = btn.textContent;
            btn.textContent = 'Reescribiendo...';
            btn.disabled = true;

            var token = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value || '';

            fetch('{{ route('admin.hotels.importer.rewrite') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ text: ta.value, locale: locale, tone: 'editorial' }),
            })
            .then(r => r.json())
            .then(j => {
                if (j.rewritten) { ta.value = j.rewritten; }
                else { alert('Error: ' + (j.error || 'desconocido')); }
            })
            .catch(err => alert('Error: ' + err.message))
            .finally(() => { btn.textContent = orig; btn.disabled = false; });
        });
    </script>
    @endif
@endsection
