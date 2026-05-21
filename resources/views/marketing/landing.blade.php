<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roomlyz · Websites para hoteles europeos</title>
    <meta name="description" content="Webs profesionales para hoteles y alojamientos en Italia, España y Francia. 3 planes desde 39€/mes. Sin desarrollador, sin complicaciones.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <style @nonce>
        :root { --color-primary: #1a3c5e; --color-accent: #c9a84c; }
        body { font-family: var(--font-sans); color: var(--color-ink); }
        h1, h2, h3 { font-family: var(--font-serif); font-weight: 500; letter-spacing: -0.01em; }
        nav.top { display:flex; align-items:center; justify-content:space-between; padding: 1.4rem clamp(16px, 4vw, 48px); border-bottom: 1px solid var(--color-line); }
        nav.top .brand { font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-primary); }
        .hero { padding: clamp(4rem, 12vh, 9rem) 0 clamp(3rem, 8vh, 6rem); text-align: center; }
        .hero h1 { font-size: clamp(2.8rem, 7vw, 5.4rem); line-height: 1.04; margin: 1rem auto 1.5rem; max-width: 16ch; }
        .hero h1 em { color: var(--color-accent); font-style: italic; }
        .hero p.sub { font-size: clamp(1.1rem, 1.8vw, 1.3rem); color: var(--color-mute); max-width: 56ch; margin: 0 auto 2.4rem; }
        .pricing { padding: clamp(4rem, 10vh, 7rem) 0; background: var(--color-cream); }
        .pricing .header { text-align: center; margin-bottom: 4rem; }
        .pricing .header h2 { font-size: clamp(2rem, 4vw, 3rem); margin: 0 0 1rem; }
        .price-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.4rem; }
        .price-card {
            background: #fff; padding: 2.4rem 2rem; border-radius: 6px;
            border: 1px solid var(--color-line); display: flex; flex-direction: column;
            transition: transform 200ms ease, box-shadow 200ms ease;
        }
        .price-card.featured { border-color: var(--color-accent); position: relative; transform: scale(1.02); }
        .price-card.featured::before {
            content: 'Recomendado'; position: absolute; top: -12px; left: 50%; transform: translateX(-50%);
            background: var(--color-accent); color: var(--color-primary); padding: 0.3rem 1rem;
            font-size: 0.72rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; border-radius: 100px;
        }
        .price-card h3 { font-size: 1.5rem; margin: 0; color: var(--color-primary); }
        .price-card .amount { font-family: var(--font-serif); font-size: 3rem; margin: 1rem 0 1.5rem; }
        .price-card .amount span { font-family: var(--font-sans); font-size: 1rem; color: var(--color-mute); font-weight: 400; }
        .price-card ul { list-style: none; padding: 0; margin: 0 0 2rem; }
        .price-card li { padding: 0.5rem 0; color: var(--color-mute); font-size: 0.95rem; }
        .price-card li::before { content: '— '; color: var(--color-accent); }
        .price-card .btn { margin-top: auto; }
        footer { padding: 3rem 0 2rem; text-align: center; color: var(--color-mute); font-size: 0.85rem; }
    </style>
</head>
<body>
    <nav class="top">
        <div class="brand">Roomlyz</div>
        <div class="nav-actions"><a href="#planes">Planes</a></div>
    </nav>

    <section class="hero container">
        <span class="eyebrow">SaaS · Italia · España · Francia</span>
        <h1>Webs profesionales para <em>hoteles</em> y alojamientos europeos.</h1>
        <p class="sub">Lanzamos tu web en 24h con plantillas pensadas para el sector hotelero, multiidioma, optimizadas para Google y con tu propio dominio.</p>
    </section>

    <section id="planes" class="pricing">
        <div class="container">
            <div class="header">
                <span class="eyebrow">Planes</span>
                <h2>Elige el tuyo</h2>
            </div>
            <div class="price-grid">
                @foreach($plans as $key => $plan)
                    <div class="price-card {{ $key === 'standard' ? 'featured' : '' }}">
                        <h3>{{ $plan['name'] }}</h3>
                        <div class="amount">{{ $plan['price'] }}€ <span>/mes</span></div>
                        <ul>
                            @foreach($plan['features'] as $feature)
                                <li>{{ ucwords(str_replace('_', ' ', $feature)) }}</li>
                            @endforeach
                        </ul>
                        <a href="mailto:javier@roomlyz.com?subject=Quiero el plan {{ $plan['name'] }}" class="btn btn-primary"
                           style="background:var(--color-primary);justify-content:center">
                            Empezar
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer>
        © {{ date('Y') }} Roomlyz · javier@roomlyz.com
    </footer>
</body>
</html>
