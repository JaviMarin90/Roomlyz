@extends('hotel.layouts.app', [
    'title' => $hotel->nombre.' · '.$locales[$idioma]['native'],
    'currentRoute' => 'contents',
])

@php
    $maxImagesRaw = (int) (config('roomlyz.plans.'.$plan.'.limits.images') ?? 50);
    $maxImages = $maxImagesRaw === 0 ? PHP_INT_MAX : $maxImagesRaw;
    $maxImagesDisplay = $maxImagesRaw === 0 ? '∞' : (string) $maxImagesRaw;
    $maxUploadMb = (int) config('roomlyz.max_upload_mb', 5);
    $gallery = $content->galeria_fotos ?? [];
    $serviciosRaw = (array) ($content->servicios ?? []);
    $servicios = [];
    foreach ($serviciosRaw as $s) {
        if (is_string($s)) {
            $servicios[] = ['nombre' => $s, 'descripcion' => ''];
        } elseif (is_array($s)) {
            $servicios[] = [
                'nombre' => $s['nombre'] ?? '',
                'descripcion' => $s['descripcion'] ?? '',
            ];
        }
    }
    if (empty($servicios)) {
        $servicios = [['nombre' => '', 'descripcion' => '']];
    }
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.contents.index') }}" class="topbar__back">← Volver a idiomas</a>
            <h1>Tu web en {{ $locales[$idioma]['native'] }}</h1>
            <p class="topbar__sub">Edita los textos, las fotos y los datos de esta versión.</p>
        </div>
        <div class="topbar__actions">
            @if($content->exists)
                <span class="badge badge--{{ $content->publicado ? 'activo' : 'demo' }}">
                    {{ $content->publicado ? 'Publicado' : 'Borrador' }}
                </span>
            @endif
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.contents.update', $idioma) }}" class="form" novalidate>
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2 class="form-section__title">Cabecera</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="hero_titulo">Título principal (H1) <span class="req">*</span></label>
                    <input id="hero_titulo" name="hero_titulo" type="text" required maxlength="200"
                           value="{{ old('hero_titulo', $content->hero_titulo) }}">
                    @error('hero_titulo')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="hero_subtitulo">Subtítulo</label>
                    <input id="hero_subtitulo" name="hero_subtitulo" type="text" maxlength="300"
                           value="{{ old('hero_subtitulo', $content->hero_subtitulo) }}">
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Descripción</h2>
            <div class="field">
                <label for="descripcion">Descripción de tu hotel</label>
                <textarea id="descripcion" name="descripcion" rows="8" maxlength="5000">{{ old('descripcion', $content->descripcion) }}</textarea>
                @error('descripcion')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Reservas</h2>
            <div class="field">
                <label for="booking_url">Tu enlace de Booking</label>
                <input id="booking_url" name="booking_url" type="url" maxlength="500"
                       placeholder="https://www.booking.com/hotel/..."
                       value="{{ old('booking_url', $content->booking_url) }}">
                <span class="field__hint">El botón "Reservar" de tu web apuntará aquí.</span>
                @error('booking_url')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Servicios</h2>
            <div class="services" id="services-list">
                @foreach(old('servicios', $servicios) as $i => $servicio)
                    @php
                        $nombre = is_array($servicio) ? ($servicio['nombre'] ?? '') : (string) $servicio;
                        $descripcion = is_array($servicio) ? ($servicio['descripcion'] ?? '') : '';
                    @endphp
                    <div class="services__row">
                        <input type="text" name="servicios[{{ $i }}][nombre]" value="{{ $nombre }}"
                               placeholder="Ej: Piscina exterior" maxlength="80">
                        <input type="text" name="servicios[{{ $i }}][descripcion]" value="{{ $descripcion }}"
                               placeholder="Descripción breve (opcional)" maxlength="300">
                        <button type="button" class="services__remove" aria-label="quitar">×</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn--ghost" id="services-add">+ Añadir servicio</button>
            @error('servicios.*.nombre')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        <div class="form-section">
            <h2 class="form-section__title">SEO y metadatos</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="meta_title">Meta title</label>
                    <input id="meta_title" name="meta_title" type="text" maxlength="70"
                           value="{{ old('meta_title', $content->meta_title) }}">
                    <span class="field__hint">Máx. 70 caracteres. Aparece en pestañas y resultados de Google.</span>
                </div>
                <div class="field field--col-2">
                    <label for="meta_description">Meta description</label>
                    <textarea id="meta_description" name="meta_description" rows="3" maxlength="160">{{ old('meta_description', $content->meta_description) }}</textarea>
                    <span class="field__hint">Máx. 160 caracteres.</span>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Ubicación</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="direccion">Dirección</label>
                    <input id="direccion" name="direccion" type="text" maxlength="255"
                           value="{{ old('direccion', $content->direccion) }}">
                </div>
                <div class="field">
                    <label for="ciudad">Ciudad</label>
                    <input id="ciudad" name="ciudad" type="text" maxlength="100"
                           value="{{ old('ciudad', $content->ciudad) }}">
                </div>
                <div class="field">
                    <label for="codigo_postal">Código postal</label>
                    <input id="codigo_postal" name="codigo_postal" type="text" maxlength="20"
                           value="{{ old('codigo_postal', $content->codigo_postal) }}">
                </div>
                <div class="field">
                    <label for="latitud">Latitud</label>
                    <input id="latitud" name="latitud" type="number" step="0.0000001" min="-90" max="90"
                           value="{{ old('latitud', $content->latitud) }}">
                </div>
                <div class="field">
                    <label for="longitud">Longitud</label>
                    <input id="longitud" name="longitud" type="number" step="0.0000001" min="-180" max="180"
                           value="{{ old('longitud', $content->longitud) }}">
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Colores de marca</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="color_primario">Color primario</label>
                    <div class="color-row">
                        <input id="color_primario" name="color_primario" type="color"
                               value="{{ old('color_primario', $content->color_primario ?: '#1a3c5e') }}">
                        <input type="text" name="color_primario_text"
                               value="{{ old('color_primario', $content->color_primario ?: '#1a3c5e') }}"
                               data-mirror="color_primario" maxlength="7">
                    </div>
                </div>
                <div class="field">
                    <label for="color_acento">Color de acento</label>
                    <div class="color-row">
                        <input id="color_acento" name="color_acento" type="color"
                               value="{{ old('color_acento', $content->color_acento ?: '#c9a84c') }}">
                        <input type="text" name="color_acento_text"
                               value="{{ old('color_acento', $content->color_acento ?: '#c9a84c') }}"
                               data-mirror="color_acento" maxlength="7">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Publicación</h2>
            <label class="check">
                <input type="checkbox" name="publicado" value="1" @checked(old('publicado', $content->publicado))>
                <span>Hacer visible esta versión en mi web</span>
            </label>
            <p class="field__hint" style="margin-top:0.5rem">Si está desmarcado, no se ve en tu web pública.</p>
        </div>

        <div class="form-footer">
            <a href="{{ route('hotel.contents.index') }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">Guardar contenido</button>
        </div>
    </form>

    {{-- Galería --}}
    <div class="form-section">
        <h2 class="form-section__title">Galería de fotos</h2>
        <p class="field__hint" style="margin-bottom:1rem">
            JPG, PNG o WebP. Máximo {{ $maxUploadMb }} MB por imagen. Hasta {{ $maxImagesDisplay }} fotos en este plan.
            · {{ count($gallery) }}/{{ $maxImagesDisplay }}
        </p>

        <form method="POST" action="{{ route('hotel.contents.images.upload', $idioma) }}"
              enctype="multipart/form-data" class="gallery-upload">
            @csrf
            <label class="gallery-upload__drop">
                <input type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp" required>
                <span>📷 Subir imágenes</span>
            </label>
            <button type="submit" class="btn btn--secondary">Subir</button>
            @error('file')<span class="field__error">{{ $message }}</span>@enderror
            @error('files')<span class="field__error">{{ $message }}</span>@enderror
            @error('files.*')<span class="field__error">{{ $message }}</span>@enderror
        </form>

        @if(count($gallery) === 0)
            <p class="gallery__empty">Aún no hay imágenes.</p>
        @else
            <div class="gallery">
                @foreach($gallery as $item)
                    @php $path = is_array($item) ? ($item['path'] ?? null) : $item; @endphp
                    @if($path)
                        <div class="gallery__tile">
                            <img src="{{ $content->imageUrl($path) }}" alt="" loading="lazy">
                            <form method="POST" action="{{ route('hotel.contents.images.delete', $idioma) }}"
                                  onsubmit="return confirm('¿Eliminar imagen?');">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="path" value="{{ $path }}">
                                <button type="submit" class="gallery__remove" aria-label="eliminar">×</button>
                            </form>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    <script>
        (function () {
            const list = document.getElementById('services-list');
            const addBtn = document.getElementById('services-add');
            if (!list || !addBtn) return;

            const buildRow = (idx) => {
                const row = document.createElement('div');
                row.className = 'services__row';
                row.innerHTML =
                    '<input type="text" name="servicios[' + idx + '][nombre]" placeholder="Ej: Piscina exterior" maxlength="80">' +
                    '<input type="text" name="servicios[' + idx + '][descripcion]" placeholder="Descripción breve (opcional)" maxlength="300">' +
                    '<button type="button" class="services__remove" aria-label="quitar">×</button>';
                return row;
            };

            addBtn.addEventListener('click', () => {
                const idx = list.querySelectorAll('.services__row').length;
                const row = buildRow(idx);
                list.appendChild(row);
                row.querySelector('input').focus();
            });

            list.addEventListener('click', (e) => {
                if (e.target.matches('.services__remove')) {
                    const row = e.target.closest('.services__row');
                    if (list.querySelectorAll('.services__row').length > 1) {
                        row.remove();
                    } else {
                        row.querySelectorAll('input').forEach((i) => i.value = '');
                    }
                }
            });
        })();

        document.querySelectorAll('input[type="color"]').forEach((color) => {
            const text = document.querySelector('input[data-mirror="' + color.name + '"]');
            if (!text) return;
            color.addEventListener('input', () => { text.value = color.value; });
            text.addEventListener('input', () => {
                if (/^#[0-9a-fA-F]{6}$/.test(text.value)) color.value = text.value;
            });
            text.addEventListener('blur', () => { text.value = color.value; });
        });
    </script>
@endsection
