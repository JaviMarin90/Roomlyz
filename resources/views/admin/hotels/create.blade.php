@extends('admin.layouts.app', [
    'title' => __('admin.hotel_create_title'),
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.index') }}" class="topbar__back">← {{ __('admin.nav_hotels') }}</a>
            <h1>{{ __('admin.hotel_create_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.hotel_create_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    <form id="hotel-create-form" method="POST" action="{{ route('admin.hotels.store') }}" class="form" novalidate>
        @csrf

        @include('admin.hotels.partials.form-fields')

        <div class="form-footer">
            <a href="{{ route('admin.hotels.index') }}" class="btn btn--ghost">
                {{ __('admin.hotel_btn_cancel') }}
            </a>
            <button type="submit" class="btn btn--primary">
                {{ __('admin.hotel_btn_create') }}
            </button>
        </div>
    </form>

    {{-- Botón flotante: envía el formulario sin tener que bajar al footer. --}}
    <button type="submit" form="hotel-create-form" class="btn btn--primary hotel-create-fab">
        {{ __('admin.hotel_btn_create') }}
    </button>

    <style>
        .hotel-create-fab{
            position:fixed;
            right:1.6rem;
            bottom:1.6rem;
            z-index:50;
            box-shadow:0 8px 24px rgba(14,58,95,.28);
            padding:.85rem 1.6rem;
            font-weight:700;
        }
        /* Deja aire bajo el footer para que el botón flotante no lo tape. */
        .form-footer{margin-bottom:4.5rem}
    </style>
@endsection
