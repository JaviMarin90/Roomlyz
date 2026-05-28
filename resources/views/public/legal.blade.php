@php
    use App\Support\TenantUrl;
    $labels = [
        'es' => ['aviso-legal' => 'Aviso legal', 'privacidad' => 'Privacidad', 'cookies' => 'Cookies', 'back' => 'Volver al inicio'],
        'en' => ['aviso-legal' => 'Legal notice', 'privacidad' => 'Privacy', 'cookies' => 'Cookies', 'back' => 'Back to home'],
    ];
    $lb = $labels[$currentLocale] ?? $labels['en'];
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} · {{ $hotel->nombre }}</title>
    <meta name="robots" content="noindex, follow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/base.css">
    <link rel="stylesheet" href="/css/basic.css">
</head>
<body class="plan-basic">

<header class="b-legal__top">
    <div class="b-container b-legal__topinner">
        <a href="{{ TenantUrl::basic($hotel, $currentLocale) }}" class="b-legal__brand">{{ $hotel->nombre }}</a>
        <a href="{{ TenantUrl::basic($hotel, $currentLocale) }}" class="b-legal__back">← {{ $lb['back'] }}</a>
    </div>
</header>

<main class="b-legal">
    <div class="b-container b-container--narrow">
        <h1 class="b-section-title">{{ $title }}</h1>
        <div class="b-prose b-legal__body">{!! $html !!}</div>
    </div>
</main>

<footer class="b-footer">
    <div class="b-container b-footer__row">
        <span>© {{ date('Y') }} {{ $hotel->nombre }}</span>
        <nav class="b-footer__legal">
            <a href="{{ TenantUrl::legal($hotel, $currentLocale, 'aviso-legal') }}">{{ $lb['aviso-legal'] }}</a>
            <a href="{{ TenantUrl::legal($hotel, $currentLocale, 'privacidad') }}">{{ $lb['privacidad'] }}</a>
            <a href="{{ TenantUrl::legal($hotel, $currentLocale, 'cookies') }}">{{ $lb['cookies'] }}</a>
        </nav>
    </div>
</footer>

</body>
</html>
