<!DOCTYPE html>
<html lang="es">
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
                    {{ $brandTitle ?? 'Bienvenido al panel de tu hotel.' }}
                </h2>
                <p class="auth__brand-sub">
                    {{ $brandSub ?? 'Desde aquí editas los textos, las fotos y los datos de tu web sin tocar código. Si necesitas ayuda, escríbenos por WhatsApp.' }}
                </p>
            </div>
            <div class="auth__brand-foot">
                <strong>Roomlyz</strong> · Tu hotel, tu web, tu marca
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
