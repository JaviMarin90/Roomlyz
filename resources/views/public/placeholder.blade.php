<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $hotel->nombre }} · Coming soon</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <style @nonce>
        body { font-family: var(--font-sans); display: grid; place-items: center; min-height: 100vh; padding: 2rem; text-align: center; background: var(--color-cream); }
        h1 { font-family: var(--font-serif); font-weight: 400; font-size: clamp(2rem, 5vw, 3.6rem); margin: 0 0 1rem; }
        p { color: var(--color-mute); max-width: 50ch; margin: 0 auto; }
    </style>
</head>
<body>
    <main>
        <h1>{{ $hotel->nombre }}</h1>
        <p>This page is being prepared. Please come back soon.</p>
        <p style="margin-top:2rem;font-size:0.78rem;opacity:0.6">Plan: {{ $plan }}</p>
    </main>
</body>
</html>
