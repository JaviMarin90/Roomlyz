@extends('hotel.layouts.app', [
    'title' => 'Privacidad · Roomlyz',
    'currentRoute' => 'gdpr',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.cuenta') }}" class="topbar__back">← Cuenta</a>
            <h1>Privacidad (RGPD)</h1>
            <p class="topbar__sub">Tus derechos sobre los datos que guardamos.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <div class="panel">
        <div class="panel__head">
            <h2>Descargar mis datos</h2>
        </div>
        <p class="field__hint">
            Te descargas un archivo JSON con tu cuenta, los datos de tu hotel, las facturas y un resumen de tus estadísticas. Es tu derecho a la portabilidad (artículo 20 del RGPD).
        </p>
        <a href="{{ route('hotel.gdpr.export') }}" class="btn btn--primary">Descargar archivo JSON</a>
    </div>

    <div class="danger-zone">
        <div class="danger-zone__head">
            <h2>Eliminar mi cuenta</h2>
        </div>
        <p class="danger-zone__warn">
            Esta acción es irreversible. Tu usuario se desactiva, se programa el borrado de tus datos en 90 días y dejarás de poder acceder al panel. La web seguirá publicada hasta que finalice tu suscripción.
        </p>

        @if($errors->any())
            <div class="flash flash--error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('hotel.gdpr.delete') }}" class="danger-zone__form"
              onsubmit="return confirm('¿Seguro que quieres eliminar tu cuenta? Esta acción no se puede deshacer.');">
            @csrf
            <div class="field">
                <label for="password">Tu contraseña actual</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <div class="field">
                <label for="confirmation">Escribe <strong>BORRAR</strong> para confirmar</label>
                <input id="confirmation" name="confirmation" type="text" required autocomplete="off">
            </div>
            <button type="submit" class="btn btn--danger">Eliminar mi cuenta</button>
        </form>
    </div>
@endsection
