@extends('admin.layouts.app', [
    'title' => ($notification->exists ? 'Editar recordatorio' : 'Crear notificación').' · Roomlyz',
    'currentRoute' => 'notifications',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <h1>{{ $notification->exists ? 'Editar recordatorio' : 'Crear notificación' }}</h1>
            <p class="topbar__sub">Prográmala para una fecha y hora; saltará a «Sin leer» en ese momento.</p>
        </div>
        <div class="topbar__actions">
            <a href="{{ route('admin.notifications.index') }}" class="btn btn--secondary">← Volver</a>
        </div>
    </div>
@endsection

@section('content')
    @php
        $action = $notification->exists
            ? route('admin.notifications.update', $notification)
            : route('admin.notifications.store');
        $scheduledValue = old('scheduled_for', optional($notification->scheduled_for)->format('Y-m-d\TH:i'));
    @endphp

    <form method="POST" action="{{ $action }}" class="form" novalidate>
        @csrf
        @if($notification->exists) @method('PUT') @endif

        <div class="form-section">
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="title">Título *</label>
                    <input id="title" name="title" type="text" maxlength="150" required
                           value="{{ old('title', $notification->title) }}"
                           placeholder="Ej: Llamar a la clienta del Hotel Mar">
                    @error('title')<span class="field__error">{{ $message }}</span>@enderror
                </div>

                <div class="field field--col-2">
                    <label for="body">Nota (opcional)</label>
                    <textarea id="body" name="body" rows="3" maxlength="2000"
                              placeholder="Le interesa la web, le viene mejor hablar el lunes por la tarde.">{{ old('body', $notification->body) }}</textarea>
                    @error('body')<span class="field__error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="scheduled_for">Fecha y hora *</label>
                    <input id="scheduled_for" name="scheduled_for" type="datetime-local" required
                           value="{{ $scheduledValue }}">
                    <span class="field__hint">Cuando llegue este momento, la notificación aparecerá en «Sin leer».</span>
                    @error('scheduled_for')<span class="field__error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="hotel_id">Hotel relacionado (opcional)</label>
                    <select id="hotel_id" name="hotel_id">
                        <option value="">— Ninguno —</option>
                        @foreach($hotels as $hotel)
                            <option value="{{ $hotel->id }}" @selected((int) old('hotel_id', $notification->hotel_id) === $hotel->id)>{{ $hotel->nombre }}</option>
                        @endforeach
                    </select>
                    <span class="field__hint">Si lo eliges, la notificación incluirá un enlace a su ficha.</span>
                    @error('hotel_id')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn--primary">
                {{ $notification->exists ? 'Guardar cambios' : 'Programar recordatorio' }}
            </button>
        </div>
    </form>
@endsection
