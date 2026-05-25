@extends('hotel.layouts.app', [
    'title' => __('panel.2fa_title').' · Roomlyz',
    'currentRoute' => '2fa',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.your_account') }}</span>
            <h1>{{ __('panel.2fa_title') }}</h1>
            <p class="topbar__sub">{{ __('panel.2fa_sub') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @if($user->two_factor_enabled)
        <div class="panel">
            <div class="panel__head">
                <h2>{{ __('panel.2fa_active') }}</h2>
                <span class="badge badge--activo">{{ __('panel.active') }}</span>
            </div>
            <p style="color:var(--ink-soft);font-size:0.93rem">{{ __('panel.2fa_active_sub') }}</p>
        </div>

        <div class="danger-zone" style="margin-top:1.5rem">
            <div class="danger-zone__head">
                <h2>{{ __('panel.2fa_deactivate') }}</h2>
            </div>
            <p class="danger-zone__warn">{{ __('panel.2fa_deactivate_warn') }}</p>
            <form method="POST" action="{{ route('hotel.2fa.deactivate') }}" class="danger-zone__form">
                @csrf
                <div class="field">
                    <label for="password">{{ __('panel.current_password') }}</label>
                    <input id="password" name="password" type="password" required>
                    @error('password')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--danger">{{ __('panel.2fa_deactivate_btn') }}</button>
            </form>
        </div>
    @else
        <div class="panel">
            <h2 style="margin:0 0 1rem">{{ __('panel.2fa_setup_h2') }}</h2>
            <ol style="padding-left:1.4rem;color:var(--ink-soft);line-height:1.7;font-size:0.95rem">
                <li>{{ __('panel.2fa_step_1') }}</li>
                <li>{{ __('panel.2fa_step_2') }}</li>
                <li>{{ __('panel.2fa_step_3') }}</li>
            </ol>

            <div style="margin:1.5rem 0;text-align:center">
                {!! $qrSvg !!}
                <p style="margin:0.8rem 0 0;font-size:0.85rem;color:var(--ink-mute)">
                    {{ __('panel.2fa_manual_code') }}: <code style="background:var(--bg-warm);padding:4px 8px;border-radius:4px;font-size:0.9rem">{{ chunk_split($secret, 4, ' ') }}</code>
                </p>
            </div>

            <form method="POST" action="{{ route('hotel.2fa.activate') }}">
                @csrf
                <div class="field">
                    <label for="code">{{ __('panel.2fa_enter_code') }}</label>
                    <input id="code" name="code" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required autofocus
                           style="font-size:1.4rem;letter-spacing:0.4em;text-align:center;font-family:monospace">
                    @error('code')<span class="field__error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--primary" style="width:100%;margin-top:0.8rem">{{ __('panel.2fa_activate_btn') }}</button>
            </form>
        </div>
    @endif
@endsection
