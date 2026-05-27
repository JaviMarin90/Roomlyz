{{-- Lista de características (icono + texto) con filas dinámicas.
     Variables: $name (prefijo de los name=""), $rows (array {icon,text}),
                $listId (id único), $iconOptions (key=>label) --}}
<div class="feat-list" id="{{ $listId }}" data-feat-list data-feat-name="{{ $name }}">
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
<button type="button" class="btn btn--ghost btn--sm" data-feat-add="{{ $listId }}">+ Añadir</button>
