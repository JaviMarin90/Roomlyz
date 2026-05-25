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
@endsection
