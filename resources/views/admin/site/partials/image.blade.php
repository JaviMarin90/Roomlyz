{{-- Widget de imagen unica (sube/borra por AJAX). Params: $key, $label, $current, $hint? --}}
<div class="site-img" data-img-key="{{ $key }}">
    <label class="site-img__label">{{ $label }}</label>
    @if(!empty($hint))<span class="field__hint">{{ $hint }}</span>@endif
    <div class="site-img__row">
        <div class="site-img__preview" data-img-preview>
            @if(!empty($current))
                <img src="{{ $current }}" alt="">
            @else
                <span class="site-img__empty">Sin imagen</span>
            @endif
        </div>
        <div class="site-img__actions">
            <input type="file" data-img-input accept="image/png,image/jpeg,image/webp,image/svg+xml,image/avif,image/x-icon" hidden>
            <button type="button" class="btn btn--secondary btn--sm" data-img-pick>Subir imagen</button>
            <button type="button" class="btn btn--ghost btn--sm" data-img-remove @if(empty($current)) hidden @endif>Quitar</button>
        </div>
    </div>
</div>
