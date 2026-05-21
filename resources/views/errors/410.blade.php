<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>Demo expired · Roomlyz</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
</head>
<body style="font-family:var(--font-sans);min-height:100vh;display:grid;place-items:center;text-align:center;padding:2rem;background:#0a0a0a;color:#fff">
    <div>
        <h1 style="font-family:var(--font-serif);font-size:clamp(2.4rem,6vw,4rem);margin:0">{{ __('roomlyz.demo_expired') }}</h1>
        <p style="opacity:0.7;margin:1.5rem auto;max-width:50ch">This preview is no longer available. To activate this site, contact us at <a href="https://www.roomlyz.com" style="color:#c9a84c">www.roomlyz.com</a>.</p>
    </div>
</body>
</html>
