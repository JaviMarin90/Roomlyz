@extends('hotel.layouts.app', [
    'title' => __('panel.gdpr_page_title'),
    'currentRoute' => 'gdpr',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.cuenta') }}" class="topbar__back">← {{ __('panel.gdpr_back_account') }}</a>
            <h1>{{ __('panel.gdpr_title') }}</h1>
            <p class="topbar__sub">{{ __('panel.gdpr_subtitle') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <div class="panel">
        <div class="panel__head">
            <h2>{{ __('panel.gdpr_export_heading') }}</h2>
        </div>
        <p class="field__hint">
            {{ __('panel.gdpr_export_hint') }}
        </p>
        <a href="{{ route('hotel.gdpr.export') }}" class="btn btn--primary">{{ __('panel.gdpr_export_btn') }}</a>
    </div>

    <div class="danger-zone">
        <div class="danger-zone__head">
            <h2>{{ __('panel.gdpr_delete_heading') }}</h2>
        </div>
        <p class="danger-zone__warn">
            {{ __('panel.gdpr_delete_warn') }}
        </p>

        @if($errors->any())
            <div class="flash flash--error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('hotel.gdpr.delete') }}" class="danger-zone__form"
              onsubmit="return confirm('{{ __('panel.gdpr_delete_confirm') }}');">
            @csrf
            <div class="field">
                <label for="password">{{ __('panel.gdpr_current_password') }}</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <div class="field">
                <label for="confirmation">{!! __('panel.gdpr_type_confirm') !!}</label>
                <input id="confirmation" name="confirmation" type="text" required autocomplete="off">
            </div>
            <button type="submit" class="btn btn--danger">{{ __('panel.gdpr_delete_btn') }}</button>
        </form>
    </div>
@endsection
