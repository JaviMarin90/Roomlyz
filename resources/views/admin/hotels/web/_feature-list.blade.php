{{-- Lista de características (icono + texto) con filas dinámicas.
     Variables: $name (prefijo de los name=""), $rows (array {icon,text}),
                $listId (id único), $type (hero_features|features), $iconOptions.
     El icono y la estructura (nº de filas) se reflejan en todos los idiomas;
     solo el texto es por idioma. --}}
<div class="feat-list" id="{{ $listId }}" data-feat-list data-feat-name="{{ $name }}" data-feat-type="{{ $type }}">
    @foreach($rows as $i => $f)
        <div class="feat__row">
            <span class="feat__preview" data-feat-preview>{!! \App\Support\Icons::svg($f['icon']) !!}</span>
            <select name="{{ $name }}[{{ $i }}][icon]" data-feat-icon>
                <option value="">— icono —</option>
                @foreach($iconOptions as $key => $label)
                    <option value="{{ $key }}" @selected($f['icon'] === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" name="{{ $name }}[{{ $i }}][text]" value="{{ $f['text'] }}"
                   placeholder="Texto a mostrar" maxlength="60">
            <button type="button" class="feat__remove" aria-label="quitar">×</button>
        </div>
    @endforeach
</div>
<div style="display:flex;gap:0.5rem;flex-wrap:wrap">
    <button type="button" class="btn btn--ghost btn--sm" data-feat-add-type="{{ $type }}">+ Añadir</button>
    <button type="button" class="btn btn--ghost btn--sm" data-feat-import="{{ $listId }}" data-feat-import-type="{{ $type }}">Importar JSON</button>
</div>
