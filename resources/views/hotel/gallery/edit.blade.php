@extends('hotel.layouts.app', [
    'title' => 'Galería · Roomlyz',
    'currentRoute' => 'gallery',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Tu web</span>
            <h1>Galería de fotos</h1>
            <p class="topbar__sub">La primera foto es la portada. Sube fotos, ordénalas arrastrando, y elimina las que no quieras.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <div class="panel" style="margin-bottom:1rem">
        <h3 style="margin:0 0 0.5rem;font-size:1rem">Cómo funciona</h3>
        <p style="margin:0;color:var(--ink-soft);font-size:0.9rem">Las fotos se procesan automáticamente: se elimina EXIF, se escalan 10% y se convierten a WebP. Los cambios se publican tras aprobación.</p>
    </div>

    <div class="panel" style="margin-bottom:1rem">
        <label class="gallery-drop">
            <input type="file" id="upload" accept="image/jpeg,image/png,image/webp" multiple style="display:none">
            <div class="gallery-drop__inner">
                <strong>📷 Subir fotos</strong>
                <span>JPG, PNG o WebP · máx 8 MB cada una</span>
            </div>
        </label>
        <div id="upload-status" style="margin-top:0.6rem;color:var(--ink-soft);font-size:0.9rem"></div>
    </div>

    <form method="POST" action="{{ route('hotel.gallery.save') }}" id="gallery-form">
        @csrf
        <div class="gallery-grid" id="gallery-grid">
            @foreach($gallery as $url)
                <div class="gallery-item" data-url="{{ $url }}">
                    <img src="{{ $url }}" alt="">
                    <input type="hidden" name="gallery[]" value="{{ $url }}">
                    <button type="button" class="gallery-item__del" data-del>×</button>
                </div>
            @endforeach
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">Enviar para aprobación</button>
        </div>
    </form>

    <script @nonce>
    (function () {
        var grid = document.getElementById('gallery-grid');
        var status = document.getElementById('upload-status');

        document.getElementById('upload').addEventListener('change', function (e) {
            var files = Array.from(e.target.files || []);
            if (! files.length) return;
            status.textContent = 'Subiendo '+files.length+' foto(s)...';
            var promises = files.map(function (f) {
                var fd = new FormData();
                fd.append('file', f);
                fd.append('_token', document.querySelector('input[name="_token"]').value);
                return fetch(@json(route('hotel.gallery.upload')), { method: 'POST', body: fd })
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        if (j.url) addToGrid(j.url);
                        else if (j.error) console.warn(j.error);
                    });
            });
            Promise.all(promises).then(function () {
                status.textContent = '✓ Subidas. Pulsa "Enviar para aprobación" cuando termines.';
                e.target.value = '';
            });
        });

        function addToGrid(url) {
            var div = document.createElement('div');
            div.className = 'gallery-item';
            div.dataset.url = url;
            div.innerHTML =
                '<img src="' + url + '" alt="">' +
                '<input type="hidden" name="gallery[]" value="' + url + '">' +
                '<button type="button" class="gallery-item__del" data-del>×</button>';
            grid.appendChild(div);
        }

        grid.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-del]');
            if (! btn) return;
            var item = btn.closest('.gallery-item');
            if (item) item.remove();
        });
    })();
    </script>
@endsection
