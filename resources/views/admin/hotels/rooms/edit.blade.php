@extends('admin.layouts.app', [
    'title' => ($isNew ? 'Nueva habitación' : 'Editar habitación').' · '.$hotel->nombre,
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="topbar__back">← Habitaciones</a>
            <h1>{{ $isNew ? 'Nueva habitación' : 'Editar habitación' }}</h1>
            <p class="topbar__sub">{{ $hotel->nombre }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST"
          action="{{ $isNew ? route('admin.hotels.rooms.store', $hotel) : route('admin.hotels.rooms.update', [$hotel, $room]) }}"
          enctype="multipart/form-data" class="form">
        @csrf
        @if(! $isNew)@method('PUT')@endif

        <div class="form-section">
            <h2 class="form-section__title">Datos físicos</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="slug">Slug (URL) <span class="req">*</span></label>
                    <input id="slug" name="slug" type="text" required maxlength="80"
                           pattern="^[a-z0-9]+(-[a-z0-9]+)*$"
                           value="{{ old('slug', $room->slug ?? '') }}">
                    <span class="field__hint">Ej: doble-superior, suite-junior, villa-completa</span>
                    @error('slug')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="orden">Orden</label>
                    <input id="orden" name="orden" type="number" min="0" max="255"
                           value="{{ old('orden', $room->orden) }}">
                    <span class="field__hint">Menor número = aparece antes</span>
                </div>
                <div class="field">
                    <label for="capacity">Huéspedes</label>
                    <input id="capacity" name="capacity" type="number" min="0" max="50"
                           value="{{ old('capacity', $room->capacity) }}">
                </div>
                <div class="field">
                    <label for="beds">Camas</label>
                    <input id="beds" name="beds" type="number" min="0" max="50"
                           value="{{ old('beds', $room->beds) }}">
                </div>
                <div class="field">
                    <label for="bathrooms">Baños</label>
                    <input id="bathrooms" name="bathrooms" type="number" min="0" max="50"
                           value="{{ old('bathrooms', $room->bathrooms) }}">
                </div>
                <div class="field">
                    <label for="area_m2">Superficie (m²)</label>
                    <input id="area_m2" name="area_m2" type="number" min="0" max="10000"
                           value="{{ old('area_m2', $room->area_m2) }}">
                </div>
                <div class="field field--col-2">
                    <label for="reservation_url">URL de reserva específica (opcional)</label>
                    <input id="reservation_url" name="reservation_url" type="url" maxlength="500"
                           value="{{ old('reservation_url', $room->reservation_url) }}"
                           placeholder="Si está vacío, usa la URL principal del hotel">
                </div>
                <div class="field">
                    <label class="check">
                        <input type="checkbox" name="publicado" value="1"
                               @checked(old('publicado', $room->publicado ?? true))>
                        <span>Publicada (visible en la web)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Fotos</h2>
            @if(! empty($room->photos))
                <div class="room-photos-grid">
                    @foreach((array) $room->photos as $i => $url)
                        <div class="room-photo">
                            <img src="{{ $url }}" alt="">
                            <label class="room-photo__remove">
                                <input type="checkbox" name="remove_photos[]" value="{{ $url }}">
                                <span>Eliminar</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="field" style="margin-top:1rem">
                <label for="photos">Subir nuevas fotos</label>
                <input id="photos" name="photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp">
                <span class="field__hint">JPG, PNG o WebP · máx 8 MB por foto · hasta 10 archivos a la vez</span>
                @error('photos.*')<span class="field__error">{{ $message }}</span>@enderror
            </div>
        </div>

        @php $iconOptions = \App\Support\Icons::amenityOptions(); @endphp
        @foreach($locales as $loc)
            @php $tr = $translations[$loc] ?? null; @endphp
            <div class="form-section">
                <h2 class="form-section__title">
                    Textos en
                    <img src="/img/flags/{{ $loc }}.svg" width="20" height="14" alt="" style="vertical-align:middle;margin:0 4px">
                    {{ config('roomlyz.locales.'.$loc.'.native') }}
                </h2>
                <div class="form-grid">
                    <div class="field">
                        <label for="t-{{$loc}}-nombre">Nombre</label>
                        <input id="t-{{$loc}}-nombre" name="t[{{$loc}}][nombre]" type="text" maxlength="150"
                               value="{{ old('t.'.$loc.'.nombre', $tr?->nombre) }}">
                    </div>
                    <div class="field">
                        <label for="t-{{$loc}}-sub">Subtítulo</label>
                        <input id="t-{{$loc}}-sub" name="t[{{$loc}}][subtitulo]" type="text" maxlength="200"
                               value="{{ old('t.'.$loc.'.subtitulo', $tr?->subtitulo) }}">
                    </div>
                    <div class="field field--col-2">
                        <label for="t-{{$loc}}-desc">Descripción (HTML permitido)</label>
                        <textarea id="t-{{$loc}}-desc" name="t[{{$loc}}][descripcion_html]"
                                  rows="6" maxlength="20000">{{ old('t.'.$loc.'.descripcion_html', $tr?->descripcion_html) }}</textarea>
                        <span class="field__hint">Puedes usar &lt;p&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;br&gt;.</span>
                    </div>
                    <div class="field field--col-2">
                        <label>Características (icono + texto)</label>
                        <span class="field__hint">Hasta 12 por habitación. El icono es el mismo en todos los idiomas; el texto se escribe por idioma.</span>
                        @php $feats = old('t.'.$loc.'.features', $tr?->features ?? []); @endphp
                        <div class="room-feats" data-rfeat-list data-rfeat-name="t[{{ $loc }}][features]">
                            @foreach(($feats ?: [['icon' => '', 'text' => '']]) as $i => $f)
                                @php $f = is_array($f) ? $f : []; @endphp
                                <div class="room-feat__row">
                                    <select data-rfeat-icon name="t[{{ $loc }}][features][{{ $i }}][icon]">
                                        <option value="">— icono —</option>
                                        @foreach($iconOptions as $key => $label)
                                            <option value="{{ $key }}" @selected(($f['icon'] ?? '') === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="t[{{ $loc }}][features][{{ $i }}][text]"
                                           value="{{ $f['text'] ?? '' }}" placeholder="Ej: Wifi gratuito" maxlength="200">
                                    <button type="button" class="room-feat__remove" aria-label="quitar">×</button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn--ghost btn--sm" data-rfeat-add>+ Añadir característica</button>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="form-footer">
            <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">{{ $isNew ? 'Crear habitación' : 'Guardar cambios' }}</button>
        </div>
    </form>

    @if(! $isNew)
        <form method="POST" action="{{ route('admin.hotels.rooms.destroy', [$hotel, $room]) }}"
              onsubmit="return confirm('¿Eliminar esta habitación? Esta acción no se puede deshacer.');"
              class="danger-zone" style="margin-top:2rem">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn--danger">Eliminar habitación</button>
        </form>
    @endif

    <style>
        .room-feats { display: flex; flex-direction: column; gap: 0.5rem; margin: 0.4rem 0 0.6rem; }
        .room-feat__row { display: flex; gap: 0.5rem; align-items: center; }
        .room-feat__row select { flex: 0 0 200px; }
        .room-feat__row input[type="text"] { flex: 1; }
        .room-feat__remove { flex: 0 0 auto; width: 32px; height: 32px; border-radius: 8px; background: #f3f0ea; color: #9a3b3b; font-size: 1.1rem; line-height: 1; border: 0; cursor: pointer; }
        .room-feat__remove:hover { background: #ecdede; }
    </style>
    <script>
    (function () {
        var lists = document.querySelectorAll('[data-rfeat-list]');
        if (!lists.length) return;
        var firstSelect = document.querySelector('[data-rfeat-icon]');
        var iconOptionsHtml = firstSelect ? firstSelect.innerHTML : '<option value=""></option>';
        var esc = function (s) { return (s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;'); };

        function buildRow(name, idx, icon, text) {
            var row = document.createElement('div');
            row.className = 'room-feat__row';
            row.innerHTML =
                '<select data-rfeat-icon name="' + name + '[' + idx + '][icon]">' + iconOptionsHtml + '</select>' +
                '<input type="text" name="' + name + '[' + idx + '][text]" value="' + esc(text) + '" placeholder="Ej: Wifi gratuito" maxlength="200">' +
                '<button type="button" class="room-feat__remove" aria-label="quitar">×</button>';
            if (icon) { var s = row.querySelector('select'); if (s) s.value = icon; }
            return row;
        }
        function rowIndex(row) { return Array.prototype.indexOf.call(row.parentNode.children, row); }
        function addAll() {
            lists.forEach(function (list) {
                var n = list.querySelectorAll('.room-feat__row').length;
                list.appendChild(buildRow(list.getAttribute('data-rfeat-name'), n, '', ''));
            });
        }
        function removeAt(i) {
            lists.forEach(function (list) {
                var rows = list.querySelectorAll('.room-feat__row');
                if (rows[i]) rows[i].remove();
                if (!list.querySelectorAll('.room-feat__row').length) list.appendChild(buildRow(list.getAttribute('data-rfeat-name'), 0, '', ''));
            });
        }
        function mirrorIcon(i, value) {
            lists.forEach(function (list) {
                var row = list.querySelectorAll('.room-feat__row')[i];
                if (row) { var s = row.querySelector('[data-rfeat-icon]'); if (s) s.value = value; }
            });
        }
        lists.forEach(function (list) {
            list.addEventListener('change', function (e) {
                if (e.target.matches('[data-rfeat-icon]')) mirrorIcon(rowIndex(e.target.closest('.room-feat__row')), e.target.value);
            });
            list.addEventListener('click', function (e) {
                if (e.target.matches('.room-feat__remove')) removeAt(rowIndex(e.target.closest('.room-feat__row')));
            });
        });
        document.querySelectorAll('[data-rfeat-add]').forEach(function (b) { b.addEventListener('click', addAll); });

        // Al cargar: iguala nº de filas e iconos al del primer idioma, conservando los textos de cada uno.
        (function () {
            var SRC = lists[0];
            var srcRows = SRC.querySelectorAll('.room-feat__row');
            var count = srcRows.length;
            var icons = Array.prototype.map.call(srcRows, function (r) { var s = r.querySelector('[data-rfeat-icon]'); return s ? s.value : ''; });
            lists.forEach(function (list) {
                if (list === SRC) return;
                var name = list.getAttribute('data-rfeat-name');
                var texts = Array.prototype.map.call(list.querySelectorAll('.room-feat__row input[type=text]'), function (i) { return i.value; });
                list.innerHTML = '';
                for (var k = 0; k < Math.max(count, 1); k++) list.appendChild(buildRow(name, k, icons[k] || '', texts[k] || ''));
            });
        })();
    })();
    </script>
@endsection
