@extends('hotel.layouts.app', [
    'title' => 'Restaurante · Roomlyz',
    'currentRoute' => 'restaurant',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Tu web</span>
            <h1>Restaurante</h1>
            <p class="topbar__sub">Si tu alojamiento ofrece restaurante, actívalo y rellena los datos.</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <form method="POST" action="{{ route('hotel.restaurant.update') }}" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <label class="check">
                <input type="checkbox" name="enabled" value="1" @checked($rest['enabled'] ?? false)>
                <span>Mostrar sección Restaurante en mi web</span>
            </label>
        </div>

        <div class="form-section">
            <h2 class="form-section__title">Datos del restaurante</h2>
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="name">Nombre</label>
                    <input id="name" name="name" type="text" maxlength="150"
                           value="{{ old('name', $rest['name'] ?? '') }}"
                           placeholder="Restaurante La Terraza">
                </div>
                <div class="field field--col-2">
                    <label for="description_html">Descripción (HTML)</label>
                    <textarea id="description_html" name="description_html" rows="5" maxlength="10000">{{ old('description_html', $rest['description_html'] ?? '') }}</textarea>
                </div>
                <div class="field">
                    <label for="schedule">Horarios</label>
                    <input id="schedule" name="schedule" type="text" maxlength="300"
                           value="{{ old('schedule', $rest['schedule'] ?? '') }}"
                           placeholder="Desayuno 8-10h · Cena 20-22h">
                </div>
                <div class="field">
                    <label for="photo">URL foto del restaurante</label>
                    <input id="photo" name="photo" type="url" maxlength="500"
                           value="{{ old('photo', $rest['photo'] ?? '') }}">
                </div>
                <div class="field field--col-2">
                    <label>Servicios</label>
                    @php $services = $rest['services'] ?? []; @endphp
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.5rem">
                        @foreach(['Desayuno', 'Comida', 'Cena', 'Snacks', 'Bar'] as $svc)
                            <label class="amenity-pick" style="min-width:140px">
                                <input type="checkbox" name="services[]" value="{{ $svc }}" @checked(in_array($svc, $services, true))>
                                <span class="amenity-pick__label">{{ $svc }}</span>
                                <span class="amenity-pick__check">✓</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">Enviar para aprobación</button>
        </div>
    </form>
@endsection
