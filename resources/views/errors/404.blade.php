<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>404 · Roomlyz</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
</head>
<body style="font-family:var(--font-sans);min-height:100vh;display:grid;place-items:center;text-align:center;padding:2rem;background:var(--color-cream)">
    <div>
        <h1 style="font-family:var(--font-serif);font-size:clamp(3rem,8vw,5rem);margin:0;color:#1a3c5e">404</h1>
        <p style="color:var(--color-mute);margin:1rem 0">{{ __('roomlyz.page_not_found') }}</p>
        <a href="/" style="color:#c9a84c">← {{ __('roomlyz.learn_more') }}</a>
    </div>
</body>
</html>
