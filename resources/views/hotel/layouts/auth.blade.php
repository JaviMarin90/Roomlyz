<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Acceso · Roomlyz' }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('img/icono.png') }}">
    <meta name="theme-color" content="#061829">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;600;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <main class="auth">

        <aside class="auth__brand">
            <div>
                <div class="auth__brand-logo">
                    <img src="{{ asset('img/logo.png') }}" alt="Roomlyz">
                </div>
                <h2 class="auth__brand-title">
                    {{ $brandTitle ?? __('panel.login_brand_title') }}
                </h2>
                <p class="auth__brand-sub">
                    {{ $brandSub ?? __('panel.login_brand_sub') }}
                </p>
            </div>
            <div class="auth__brand-foot">
                <strong>Roomlyz</strong> · {{ __('panel.login_brand_foot') }}
            </div>
        </aside>

        <section class="auth__form-side">
            <div class="auth__panel">
                @yield('content')
            </div>
        </section>

    </main>
</body>
</html>
