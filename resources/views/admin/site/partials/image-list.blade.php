{{-- Widget de lista de imagenes (logos). Params: $key, $label, $items (array), $hint? --}}
<div class="site-imglist" data-imglist-key="{{ $key }}">
    <label class="site-img__label">{{ $label }}</label>
    @if(!empty($hint))<span class="field__hint">{{ $hint }}</span>@endif
    <div class="site-imglist__grid" data-imglist-grid>
        @foreach(($items ?? []) as $url)
            <div class="site-imglist__tile" data-imglist-item="{{ $url }}">
                <img src="{{ $url }}" alt="">
                <button type="button" class="site-imglist__remove" data-imglist-remove aria-label="Quitar">×</button>
            </div>
        @endforeach
    </div>
    <input type="file" data-imglist-input accept="image/png,image/jpeg,image/webp,image/svg+xml,image/avif" hidden>
    <button type="button" class="btn btn--secondary btn--sm" data-imglist-pick>Añadir logo</button>
</div>
