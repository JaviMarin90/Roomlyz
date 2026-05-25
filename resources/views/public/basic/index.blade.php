@include('public.layouts.head')
<body class="plan-basic">

    <header class="topbar">
        <div class="brand">{{ $hotel->nombre }}</div>
        @include('public.components.lang-switch')
    </header>

    <section class="hero">
        <img class="hero-bg"
             src="{{ $content->imageUrl($content->heroImage()) ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format' }}"
             alt="{{ $hotel->nombre }}" loading="eager" fetchpriority="high">
        <div class="hero-content">
            <span class="eyebrow" style="color:var(--color-accent)">{{ $content->ciudad ?: $hotel->pais }}</span>
            <h1>{{ $content->hero_titulo }}</h1>
            @if($content->hero_subtitulo)
                <p class="sub">{{ $content->hero_subtitulo }}</p>
            @endif
            <div class="actions">
                @if($bookingUrl)
                    <a href="{{ $bookingUrl }}" target="_blank" rel="noopener" class="btn btn-primary">
                        {{ __('roomlyz.book_now') }}
                    </a>
                @endif
                <a href="#about" class="btn btn-ghost" style="color:#fff;border-color:#fff">
                    {{ __('roomlyz.learn_more') }}
                </a>
            </div>
        </div>
    </section>

    @if($content->descripcion)
        <section id="about" class="intro">
            <div class="container">
                <span class="eyebrow">{{ __('roomlyz.about_hotel') }}</span>
                <h2>{{ $hotel->nombre }}</h2>
                <p>{!! nl2br(e($content->descripcion)) !!}</p>
            </div>
        </section>
    @endif

    @if(! empty($content->servicios))
        <section class="services">
            <div class="container">
                <div style="text-align:center">
                    <span class="eyebrow">{{ __('roomlyz.services') }}</span>
                </div>
                <div class="services-grid">
                    @foreach($content->servicios as $servicio)
                        <div class="service-item">
                            <div class="ico" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                            </div>
                            <h3>{{ $servicio['nombre'] ?? $servicio }}</h3>
                            @if(! empty($servicio['descripcion']))
                                <p>{{ $servicio['descripcion'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($bookingUrl)
        <section class="booking-cta">
            <div class="container">
                <span class="eyebrow" style="color:var(--color-accent)">{{ __('roomlyz.check_availability') }}</span>
                <h2>{{ $content->hero_subtitulo ?: $content->hero_titulo }}</h2>
                <p>{{ $content->ciudad ? $content->ciudad.' · '.$hotel->pais : $hotel->pais }}</p>
                <a href="{{ $bookingUrl }}" target="_blank" rel="noopener" class="btn btn-primary">
                    {{ __('roomlyz.book_now') }}
                </a>
            </div>
        </section>
    @endif

    <footer>
        <div class="container">
            <div>© {{ date('Y') }} {{ $hotel->nombre }} · {{ __('roomlyz.all_rights_reserved') }}</div>
            <div style="font-size:0.78rem;opacity:0.6">{{ __('roomlyz.powered_by') }} Roomlyz</div>
        </div>
    </footer>

    <script @nonce>
        document.addEventListener('click', (e) => {
            const t = document.querySelector('[data-lang-trigger]');
            const m = document.querySelector('[data-lang-menu]');
            if (!t || !m) return;
            if (t.contains(e.target)) {
                const open = t.getAttribute('aria-expanded') === 'true';
                t.setAttribute('aria-expanded', !open);
                m.hidden = open;
            } else if (!m.contains(e.target)) {
                t.setAttribute('aria-expanded', 'false');
                m.hidden = true;
            }
        });
    </script>

    @include('public.partials.tracking-script')
</body>
</html>
