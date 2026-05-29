@extends('hotel.layouts.app', ['title' => 'Nuevo ticket', 'currentRoute' => 'tickets'])

@section('topbar')
    <a href="{{ route('hotel.tickets.index') }}" class="topbar__back">← Soporte</a>
    <h1>Abrir nuevo ticket</h1>
    <p class="topbar__sub">Cuéntanos qué necesitas y te respondemos por aquí y por email.</p>
@endsection

@section('content')
    <form method="POST" action="{{ route('hotel.tickets.store') }}" class="form" novalidate>
        @csrf
        <div class="form-section">
            <div class="form-grid">
                <div class="field field--col-2">
                    <label for="subject">Asunto <span class="req">*</span></label>
                    <input id="subject" name="subject" type="text" required maxlength="200"
                           value="{{ old('subject') }}"
                           placeholder="Ej: No puedo cambiar el dominio de mi web">
                    @error('subject')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <div class="field field--col-2">
                    <label for="body">Cuéntanos qué pasa <span class="req">*</span></label>
                    <textarea id="body" name="body" rows="8" required maxlength="10000"
                              placeholder="Describe el problema o duda con todo el detalle posible. Cuantos más datos nos des, antes podremos ayudarte.">{{ old('body') }}</textarea>
                    @error('body')<span class="field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="form-footer">
            <a href="{{ route('hotel.tickets.index') }}" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn btn--primary">Enviar ticket</button>
        </div>
    </form>
@endsection
