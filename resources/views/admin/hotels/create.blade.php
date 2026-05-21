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
    <form method="POST" action="{{ route('admin.hotels.store') }}" class="form" novalidate>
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
@endsection
