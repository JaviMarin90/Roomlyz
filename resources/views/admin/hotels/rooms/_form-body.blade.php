@php
    /**
     * Cuerpo del formulario de una habitación (sin la etiqueta <form>, que la pone quien lo incluye).
     * Variables: $room, $translations (keyed by idioma), $locales, $iconOptions, $uid (sufijo único de IDs).
     * Usa los valores de BD (no old()) para que funcione bien con varios formularios en una misma página.
     */
    $translations = $translations ?? collect();
    $uid = $uid ?? ($room->id ?? 'new');
@endphp

<div class="form-section">
    <h2 class="form-section__title">Datos físicos</h2>
    <div class="form-grid">
        <div class="field">
            <label for="slug-{{ $uid }}">Slug (URL) <span class="req">*</span></label>
            <input id="slug-{{ $uid }}" name="slug" type="text" required maxlength="80"
                   pattern="^[a-z0-9]+(-[a-z0-9]+)*$" value="{{ $room->slug ?? '' }}">
            <span class="field__hint">Ej: doble-superior, suite-junior, villa-completa</span>
            @error('slug')<span class="field__error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="orden-{{ $uid }}">Orden</label>
            <input id="orden-{{ $uid }}" name="orden" type="number" min="0" max="255" value="{{ $room->orden }}">
            <span class="field__hint">Menor número = aparece antes</span>
        </div>
        <div class="field">
            <label for="capacity-{{ $uid }}">Huéspedes</label>
            <input id="capacity-{{ $uid }}" name="capacity" type="number" min="0" max="50" value="{{ $room->capacity }}">
        </div>
        <div class="field">
            <label for="beds-{{ $uid }}">Camas</label>
            <input id="beds-{{ $uid }}" name="beds" type="number" min="0" max="50" value="{{ $room->beds }}">
        </div>
        <div class="field">
            <label for="bathrooms-{{ $uid }}">Baños</label>
            <input id="bathrooms-{{ $uid }}" name="bathrooms" type="number" min="0" max="50" value="{{ $room->bathrooms }}">
        </div>
        <div class="field">
            <label for="area-{{ $uid }}">Superficie (m²)</label>
            <input id="area-{{ $uid }}" name="area_m2" type="number" min="0" max="10000" value="{{ $room->area_m2 }}">
        </div>
        <div class="field field--col-2">
            <label for="resurl-{{ $uid }}">URL de reserva específica (opcional)</label>
            <input id="resurl-{{ $uid }}" name="reservation_url" type="url" maxlength="500"
                   value="{{ $room->reservation_url }}" placeholder="Si está vacío, usa la URL principal del hotel">
        </div>
        <div class="field">
            <label class="check">
                <input type="checkbox" name="publicado" value="1" @checked($room->publicado ?? true)>
                <span>Publicada (visible en la web)</span>
            </label>
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section__title">Fotos <span class="field__hint" style="font-weight:400">(en la web se muestran las 3 primeras)</span></h2>
    @if(! empty($room->photos))
        <div class="room-photos-grid">
            @foreach((array) $room->photos as $url)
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
        <label for="photos-{{ $uid }}">Subir nuevas fotos</label>
        <input id="photos-{{ $uid }}" name="photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp">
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
                <label for="t-{{ $uid }}-{{ $loc }}-nombre">Nombre</label>
                <input id="t-{{ $uid }}-{{ $loc }}-nombre" name="t[{{ $loc }}][nombre]" type="text" maxlength="150"
                       value="{{ $tr?->nombre }}">
            </div>
            <div class="field">
                <label for="t-{{ $uid }}-{{ $loc }}-sub">Subtítulo</label>
                <input id="t-{{ $uid }}-{{ $loc }}-sub" name="t[{{ $loc }}][subtitulo]" type="text" maxlength="200"
                       value="{{ $tr?->subtitulo }}">
            </div>
            <div class="field field--col-2">
                <label for="t-{{ $uid }}-{{ $loc }}-desc">Descripción (HTML permitido)</label>
                <textarea id="t-{{ $uid }}-{{ $loc }}-desc" name="t[{{ $loc }}][descripcion_html]"
                          rows="5" maxlength="20000">{{ $tr?->descripcion_html }}</textarea>
                <span class="field__hint">Puedes usar &lt;p&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;br&gt;.</span>
            </div>
            <div class="field field--col-2">
                <label>Características (icono + texto)</label>
                <span class="field__hint">Hasta 12. El icono es el mismo en todos los idiomas; el texto se escribe por idioma.</span>
                @php $feats = $tr?->features ?? []; @endphp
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
