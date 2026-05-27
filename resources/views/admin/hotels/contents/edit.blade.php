@extends('admin.layouts.app', [
    'title' => __('admin.content_edit_title', [
        'plan' => config('roomlyz.plans.'.$plan.'.name'),
        'locale' => $locales[$idioma]['native'],
    ]),
    'currentRoute' => 'hotels',
])

@php
    $maxImages = (int) (config('roomlyz.plans.'.$plan.'.limits.images') ?? 50);
    $maxUploadMb = (int) config('roomlyz.max_upload_mb', 5);
    $gallery = $content->galeria_fotos ?? [];
    // Servicios: estructura canónica = [{nombre, descripcion}]. Compatibilidad con
    // datos antiguos guardados como strings sueltos.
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

    // Características: catálogo de iconos + listas (destacados del hero y tarjetas).
    $iconOptions = \App\Support\Icons::amenityOptions();   // key => etiqueta ES
    $iconSvgs = \App\Support\Icons::all();                  // key => SVG interno (para preview)

    $normalizeFeatures = function ($raw) {
        $out = [];
        foreach ((array) $raw as $f) {
            if (! is_array($f)) continue;
            $out[] = ['icon' => $f['icon'] ?? '', 'text' => $f['text'] ?? ''];
        }
        return $out ?: [['icon' => '', 'text' => '']];
    };
    $heroFeatures = $normalizeFeatures(old('hero_features', $content->hero_features ?? []));
    $featureCards = $normalizeFeatures(old('features', $content->features ?? []));
@endphp

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.contents.index', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }} · {{ __('admin.content_btn_back') }}</a>
            <h1>{{ __('admin.content_edit_h1', [
                'plan' => config('roomlyz.plans.'.$plan.'.name'),
                'locale' => $locales[$idioma]['native'],
            ]) }}</h1>
            <p class="topbar__sub">{{ __('admin.content_edit_sub') }}</p>
        </div>
        <div class="topbar__actions">
            @if($content->exists)
                <span class="badge badge--{{ $content->publicado ? 'activo' : 'demo' }}">
                    {{ $content->publicado ? __('admin.contents_matrix_status_published') : __('admin.contents_matrix_status_draft') }}
                </span>
            @endif
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    {{-- ===== Formulario principal ===== --}}
    <form method="POST" action="{{ route('admin.hotels.contents.update', [$hotel, $plan, $idioma]) }}" class="form" novalidate>
        @csrf
        @method('PUT')

        {{-- Hero --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_hero') }}</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="hero_titulo">{{ __('admin.content_f_hero_titulo') }} <span class="req">*</span></label>
                    <input id="hero_titulo" name="hero_titulo" type="text" required maxlength="200"
                           value="{{ old('hero_titulo', $content->hero_titulo) }}">
                    @error('hero_titulo')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="hero_subtitulo">{{ __('admin.content_f_hero_subtitulo') }}</label>
                    <input id="hero_subtitulo" name="hero_subtitulo" type="text" maxlength="300"
                           value="{{ old('hero_subtitulo', $content->hero_subtitulo) }}">
                    @error('hero_subtitulo')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- Destacados del hero (3-5) --}}
        <div class="form-section">
            <h2 class="form-section__title">Destacados del hero</h2>
            <p class="field__hint" style="margin-bottom:1rem">De 3 a 5 destacados con icono. Aparecen debajo del subtítulo, sobre la imagen del hero. (Plantilla Básica)</p>
            <div class="feat-list" id="hero-features-list" data-feat-list data-feat-name="hero_features">
                @foreach($heroFeatures as $i => $f)
                    <div class="feat__row">
                        <span class="feat__preview" data-feat-preview>{!! \App\Support\Icons::svg($f['icon']) !!}</span>
                        <select name="hero_features[{{ $i }}][icon]" data-feat-icon>
                            <option value="">— icono —</option>
                            @foreach($iconOptions as $key => $label)
                                <option value="{{ $key }}" @selected($f['icon'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="hero_features[{{ $i }}][text]" value="{{ $f['text'] }}"
                               placeholder="Ej: Piscina climatizada" maxlength="60">
                        <button type="button" class="feat__remove" aria-label="quitar">×</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn--ghost" data-feat-add="hero-features-list">+ Añadir destacado</button>
            @error('hero_features.*.text')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        {{-- Características en tarjetas (4-8) --}}
        <div class="form-section">
            <h2 class="form-section__title">Características</h2>
            <p class="field__hint" style="margin-bottom:1rem">De 4 a 8 características con icono. Aparecen en tarjetas justo debajo del hero. (Plantilla Básica)</p>
            <div class="feat-list" id="features-list" data-feat-list data-feat-name="features">
                @foreach($featureCards as $i => $f)
                    <div class="feat__row">
                        <span class="feat__preview" data-feat-preview>{!! \App\Support\Icons::svg($f['icon']) !!}</span>
                        <select name="features[{{ $i }}][icon]" data-feat-icon>
                            <option value="">— icono —</option>
                            @foreach($iconOptions as $key => $label)
                                <option value="{{ $key }}" @selected($f['icon'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="features[{{ $i }}][text]" value="{{ $f['text'] }}"
                               placeholder="Ej: 6 habitaciones dobles" maxlength="60">
                        <button type="button" class="feat__remove" aria-label="quitar">×</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn--ghost" data-feat-add="features-list">+ Añadir característica</button>
            @error('features.*.text')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        {{-- Descripción --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_description') }}</h2>
            <div class="field">
                <label for="descripcion">{{ __('admin.content_f_descripcion') }}</label>
                <textarea id="descripcion" name="descripcion" rows="8" maxlength="5000">{{ old('descripcion', $content->descripcion) }}</textarea>
                <span class="field__hint">{{ __('admin.content_f_descripcion_hint') }}</span>
                @error('descripcion')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        {{-- Booking --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_booking') }}</h2>
            <div class="field">
                <label for="booking_url">{{ __('admin.content_f_booking_url') }}</label>
                <input id="booking_url" name="booking_url" type="url" maxlength="500"
                       placeholder="https://www.booking.com/hotel/..."
                       value="{{ old('booking_url', $content->booking_url) }}">
                <span class="field__hint">{{ __('admin.content_f_booking_url_hint') }}</span>
                @error('booking_url')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        {{-- Servicios --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_services') }}</h2>
            <div class="services" id="services-list">
                @foreach(old('servicios', $servicios) as $i => $servicio)
                    @php
                        $nombre = is_array($servicio) ? ($servicio['nombre'] ?? '') : (string) $servicio;
                        $descripcion = is_array($servicio) ? ($servicio['descripcion'] ?? '') : '';
                    @endphp
                    <div class="services__row">
                        <input type="text" name="servicios[{{ $i }}][nombre]" value="{{ $nombre }}"
                               placeholder="{{ __('admin.content_services_placeholder') }}" maxlength="80">
                        <input type="text" name="servicios[{{ $i }}][descripcion]" value="{{ $descripcion }}"
                               placeholder="{{ __('admin.content_services_desc_placeholder') }}" maxlength="300">
                        <button type="button" class="services__remove" aria-label="quitar">×</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn--ghost" id="services-add">+ {{ __('admin.content_services_add') }}</button>
            @error('servicios')<span class="field__error">{{ $message }}</span>@enderror
            @error('servicios.*.nombre')<span class="field__error">{{ $message }}</span>@enderror
            @error('servicios.*.descripcion')<span class="field__error">{{ $message }}</span>@enderror
        </div>

        {{-- SEO --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_seo') }}</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="meta_title">{{ __('admin.content_f_meta_title') }}</label>
                    <input id="meta_title" name="meta_title" type="text" maxlength="70"
                           value="{{ old('meta_title', $content->meta_title) }}">
                    <span class="field__hint">{{ __('admin.content_f_meta_title_hint') }}</span>
                    @error('meta_title')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="meta_description">{{ __('admin.content_f_meta_description') }}</label>
                    <textarea id="meta_description" name="meta_description" rows="3" maxlength="160">{{ old('meta_description', $content->meta_description) }}</textarea>
                    <span class="field__hint">{{ __('admin.content_f_meta_description_hint') }}</span>
                    @error('meta_description')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- Ubicación --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_location') }}</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="direccion">{{ __('admin.content_f_direccion') }}</label>
                    <input id="direccion" name="direccion" type="text" maxlength="255"
                           value="{{ old('direccion', $content->direccion) }}">
                    @error('direccion')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="ciudad">{{ __('admin.content_f_ciudad') }}</label>
                    <input id="ciudad" name="ciudad" type="text" maxlength="100"
                           value="{{ old('ciudad', $content->ciudad) }}">
                    @error('ciudad')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="codigo_postal">{{ __('admin.content_f_cp') }}</label>
                    <input id="codigo_postal" name="codigo_postal" type="text" maxlength="20"
                           value="{{ old('codigo_postal', $content->codigo_postal) }}">
                    @error('codigo_postal')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="latitud">{{ __('admin.content_f_lat') }}</label>
                    <input id="latitud" name="latitud" type="number" step="0.0000001" min="-90" max="90"
                           value="{{ old('latitud', $content->latitud) }}">
                    @error('latitud')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="longitud">{{ __('admin.content_f_lng') }}</label>
                    <input id="longitud" name="longitud" type="number" step="0.0000001" min="-180" max="180"
                           value="{{ old('longitud', $content->longitud) }}">
                    @error('longitud')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- Colores --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_colors') }}</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="color_primario">{{ __('admin.content_f_color_primario') }}</label>
                    <div class="color-row">
                        <input id="color_primario" name="color_primario" type="color"
                               value="{{ old('color_primario', $content->color_primario ?: '#1a3c5e') }}">
                        <input type="text" name="color_primario_text"
                               value="{{ old('color_primario', $content->color_primario ?: '#1a3c5e') }}"
                               data-mirror="color_primario" maxlength="7">
                    </div>
                    @error('color_primario')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="color_acento">{{ __('admin.content_f_color_acento') }}</label>
                    <div class="color-row">
                        <input id="color_acento" name="color_acento" type="color"
                               value="{{ old('color_acento', $content->color_acento ?: '#c9a84c') }}">
                        <input type="text" name="color_acento_text"
                               value="{{ old('color_acento', $content->color_acento ?: '#c9a84c') }}"
                               data-mirror="color_acento" maxlength="7">
                    </div>
                    @error('color_acento')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- Restaurante (opcional, solo Premium) --}}
        @php $rest = is_array($content->restaurant_info) ? $content->restaurant_info : []; @endphp
        <div class="form-section">
            <h2 class="form-section__title">Restaurante (opcional)</h2>
            <label class="check">
                <input type="checkbox" name="restaurant_enabled" value="1"
                       @checked(old('restaurant_enabled', $rest['enabled'] ?? false))>
                <span>Mostrar sección Restaurante en la web</span>
            </label>
            <p class="field__hint" style="margin-top:0.5rem;margin-bottom:1rem">Si lo marcas, aparece una sección dedicada en la web Premium con foto, descripción y horarios.</p>

            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="restaurant_name">Nombre del restaurante</label>
                    <input id="restaurant_name" name="restaurant_name" type="text" maxlength="150"
                           value="{{ old('restaurant_name', $rest['name'] ?? '') }}"
                           placeholder="Ej: Restaurante La Terraza">
                </div>
                <div class="field field--col-2">
                    <label for="restaurant_description_html">Descripción (HTML simple)</label>
                    <textarea id="restaurant_description_html" name="restaurant_description_html"
                              rows="4" maxlength="10000">{{ old('restaurant_description_html', $rest['description_html'] ?? '') }}</textarea>
                </div>
                <div class="field">
                    <label for="restaurant_schedule">Horarios</label>
                    <input id="restaurant_schedule" name="restaurant_schedule" type="text" maxlength="300"
                           value="{{ old('restaurant_schedule', $rest['schedule'] ?? '') }}"
                           placeholder="Desayuno 8-10h · Cena 20-22h">
                </div>
                <div class="field">
                    <label for="restaurant_photo">URL de foto</label>
                    <input id="restaurant_photo" name="restaurant_photo" type="url" maxlength="500"
                           value="{{ old('restaurant_photo', $rest['photo'] ?? '') }}">
                </div>
                <div class="field field--col-2">
                    <label>Servicios ofrecidos</label>
                    @php $services = $rest['services'] ?? []; @endphp
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
                        @foreach(['Desayuno', 'Comida', 'Cena', 'Snacks', 'Bar'] as $svc)
                            <label class="amenity-pick" style="min-width:140px">
                                <input type="checkbox" name="restaurant_services[]" value="{{ $svc }}"
                                       @checked(in_array($svc, $services, true))>
                                <span class="amenity-pick__label">{{ $svc }}</span>
                                <span class="amenity-pick__check">✓</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Publicar --}}
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_publish') }}</h2>
            <label class="check">
                <input type="checkbox" name="publicado" value="1"
                       @checked(old('publicado', $content->publicado))>
                <span>{{ __('admin.content_f_publicado') }}</span>
            </label>
            <p class="field__hint" style="margin-top:0.5rem">{{ __('admin.content_f_publicado_hint') }}</p>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.hotels.contents.index', $hotel) }}" class="btn btn--ghost">
                {{ __('admin.hotel_btn_cancel') }}
            </a>
            <button type="submit" class="btn btn--primary">
                {{ __('admin.content_btn_save') }}
            </button>
        </div>
    </form>

    {{-- Traducir a otros idiomas con OpenAI (botón separado) --}}
    @if(! empty(config('services.openai.key')))
        <form method="POST" action="{{ route('admin.hotels.contents.translate', [$hotel, $plan, $idioma]) }}"
              class="panel" style="margin-top:1.5rem;padding:1.2rem"
              onsubmit="return confirm('¿Encolar traducciones a los demás idiomas habilitados? Se procesan en los próximos minutos.');">
            @csrf
            <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
                <div>
                    <strong>Traducir este contenido a los demás idiomas</strong>
                    <p class="field__hint" style="margin:0.3rem 0 0">Genera traducciones automáticas desde {{ strtoupper($idioma) }} usando OpenAI. Se sobrescriben los textos en los otros idiomas.</p>
                </div>
                <button type="submit" class="btn btn--secondary">✨ Traducir con IA</button>
            </div>
        </form>
    @endif

    {{-- ===== Galería (form separado para subir / borrar imágenes) ===== --}}
    <div class="form-section">
        <h2 class="form-section__title">{{ __('admin.content_section_gallery') }}</h2>
        <p class="field__hint" style="margin-bottom:1rem">
            {{ __('admin.content_gallery_hint', ['max' => $maxUploadMb, 'limit' => $maxImages]) }}
            · {{ count($gallery) }}/{{ $maxImages }}
        </p>

        <form method="POST" action="{{ route('admin.hotels.contents.images.upload', [$hotel, $plan, $idioma]) }}"
              enctype="multipart/form-data" class="gallery-upload">
            @csrf
            <label class="gallery-upload__drop">
                <input type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp" required>
                <span>📷 {{ __('admin.content_gallery_upload') }}</span>
            </label>
            <button type="submit" class="btn btn--secondary">{{ __('admin.content_gallery_upload') }}</button>
            @error('file')<span class="field__error">{{ $message }}</span>@enderror
            @error('files')<span class="field__error">{{ $message }}</span>@enderror
            @error('files.*')<span class="field__error">{{ $message }}</span>@enderror
        </form>

        @if(count($gallery) === 0)
            <p class="gallery__empty">{{ __('admin.content_gallery_empty') }}</p>
        @else
            <div class="gallery">
                @foreach($gallery as $item)
                    @php
                        $path = is_array($item) ? ($item['path'] ?? null) : $item;
                    @endphp
                    @if($path)
                        <div class="gallery__tile">
                            <img src="{{ $content->imageUrl($path) }}" alt="" loading="lazy">
                            <form method="POST" action="{{ route('admin.hotels.contents.images.delete', [$hotel, $plan, $idioma]) }}"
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

    {{-- ===== Duplicar a otros idiomas ===== --}}
    @if($content->exists)
        <div class="form-section">
            <h2 class="form-section__title">{{ __('admin.content_section_duplicate') }}</h2>
            <p class="field__hint" style="margin-bottom:1rem">{{ __('admin.content_duplicate_hint') }}</p>
            <form method="POST" action="{{ route('admin.hotels.contents.duplicate', [$hotel, $plan, $idioma]) }}"
                  class="duplicate">
                @csrf
                <div class="duplicate__targets">
                    @foreach($locales as $code => $locale)
                        @if($code !== $idioma)
                            <label class="check">
                                <input type="checkbox" name="destinos[]" value="{{ $code }}">
                                <span>{{ $locale['native'] }} ({{ strtoupper($code) }})</span>
                            </label>
                        @endif
                    @endforeach
                </div>
                <button type="submit" class="btn btn--secondary">{{ __('admin.content_duplicate_submit') }}</button>
            </form>
        </div>
    @endif

    <script>
        // Servicios: añadir/quitar filas dinámicas (nombre + descripción)
        (function () {
            const list = document.getElementById('services-list');
            const addBtn = document.getElementById('services-add');
            if (!list || !addBtn) return;

            const placeholderNombre = @json(__('admin.content_services_placeholder'));
            const placeholderDesc = @json(__('admin.content_services_desc_placeholder'));

            const buildRow = (idx) => {
                const row = document.createElement('div');
                row.className = 'services__row';
                row.innerHTML =
                    '<input type="text" name="servicios[' + idx + '][nombre]" placeholder="' + placeholderNombre + '" maxlength="80">' +
                    '<input type="text" name="servicios[' + idx + '][descripcion]" placeholder="' + placeholderDesc + '" maxlength="300">' +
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

        // Color pickers: espejo entre color y texto hex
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

    <style>
        .feat-list { display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1rem; }
        .feat__row { display: flex; align-items: center; gap: 0.6rem; }
        .feat__preview {
            display: inline-flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; flex: 0 0 40px;
            border: 1px solid #e6e3da; border-radius: 8px;
            color: #6d7b43; background: #fafaf7;
        }
        .feat__preview svg { width: 22px; height: 22px; }
        .feat__row select { flex: 0 0 210px; max-width: 210px; }
        .feat__row input[type="text"] { flex: 1 1 auto; }
        .feat__remove {
            flex: 0 0 auto; width: 36px; height: 36px; border-radius: 8px;
            background: #f3f0ea; color: #9a3b3b; font-size: 1.2rem; line-height: 1;
        }
        .feat__remove:hover { background: #ecdede; }
        @media (max-width: 640px) {
            .feat__row { flex-wrap: wrap; }
            .feat__row select, .feat__row input[type="text"] { flex: 1 1 100%; max-width: none; }
        }
    </style>

    <script>
        // Características (destacados del hero + tarjetas): filas dinámicas icono+texto
        (function () {
            const ICON_SVGS = @json($iconSvgs);
            const ICON_OPTIONS = @json($iconOptions);

            const wrap = (inner) => inner
                ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + inner + '</svg>'
                : '';

            const optionsHtml = () => {
                let h = '<option value="">— icono —</option>';
                Object.keys(ICON_OPTIONS).forEach((k) => {
                    h += '<option value="' + k + '">' + ICON_OPTIONS[k] + '</option>';
                });
                return h;
            };

            const buildRow = (name, idx) => {
                const row = document.createElement('div');
                row.className = 'feat__row';
                row.innerHTML =
                    '<span class="feat__preview" data-feat-preview></span>' +
                    '<select name="' + name + '[' + idx + '][icon]" data-feat-icon>' + optionsHtml() + '</select>' +
                    '<input type="text" name="' + name + '[' + idx + '][text]" placeholder="Texto a mostrar" maxlength="60">' +
                    '<button type="button" class="feat__remove" aria-label="quitar">×</button>';
                return row;
            };

            document.querySelectorAll('[data-feat-list]').forEach((list) => {
                // Preview al cambiar el icono
                list.addEventListener('change', (e) => {
                    if (!e.target.matches('[data-feat-icon]')) return;
                    const prev = e.target.closest('.feat__row').querySelector('[data-feat-preview]');
                    prev.innerHTML = wrap(ICON_SVGS[e.target.value] || '');
                });
                // Quitar fila (deja siempre al menos una vacía)
                list.addEventListener('click', (e) => {
                    if (!e.target.matches('.feat__remove')) return;
                    const rows = list.querySelectorAll('.feat__row');
                    if (rows.length > 1) {
                        e.target.closest('.feat__row').remove();
                    } else {
                        const row = e.target.closest('.feat__row');
                        row.querySelectorAll('input, select').forEach((i) => { i.value = ''; });
                        row.querySelector('[data-feat-preview]').innerHTML = '';
                    }
                });
            });

            document.querySelectorAll('[data-feat-add]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const list = document.getElementById(btn.getAttribute('data-feat-add'));
                    const name = list.getAttribute('data-feat-name');
                    const idx = list.querySelectorAll('.feat__row').length;
                    list.appendChild(buildRow(name, idx));
                });
            });
        })();
    </script>
@endsection
