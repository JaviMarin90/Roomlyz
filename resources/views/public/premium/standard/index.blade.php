@include('public.layouts.head')
<body class="plan-standard">

    <nav class="topnav">
        <div class="brand">{{ $hotel->nombre }}</div>
        <div class="nav-links">
            <a href="#about">{{ __('roomlyz.about_hotel') }}</a>
            <a href="#services">{{ __('roomlyz.services') }}</a>
            <a href="#gallery">{{ __('roomlyz.gallery') }}</a>
            <a href="#contact">{{ __('roomlyz.location') }}</a>
        </div>
        <div class="nav-actions">
            @include('public.components.lang-switch', ['variant' => 'light'])
            @if($content->booking_url)
                <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                    {{ __('roomlyz.book_now') }}
                </a>
            @endif
        </div>
    </nav>

    <section class="hero">
        <div class="text">
            <span class="eyebrow">{{ $content->ciudad ?: $hotel->pais }}</span>
            <h1>{{ $content->hero_titulo }}</h1>
            @if($content->hero_subtitulo)
                <p class="sub">{{ $content->hero_subtitulo }}</p>
            @endif
            <div class="actions">
                @if($content->booking_url)
                    <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                        {{ __('roomlyz.book_now') }}
                    </a>
                @endif
                <a href="#gallery" class="btn btn-ghost">{{ __('roomlyz.view_gallery') }}</a>
            </div>
        </div>
        <div class="hero-img" style="background-image:url('{{ $content->imageUrl($content->heroImage()) ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80&auto=format' }}')"></div>
    </section>

    <div class="stat-strip">
        <div class="stat"><strong>4.8</strong><span>{{ __('roomlyz.reviews') }}</span></div>
        <div class="stat"><strong>{{ count($content->galeria_fotos ?? []) ?: '24' }}</strong><span>Photos</span></div>
        <div class="stat"><strong>24/7</strong><span>{{ __('roomlyz.services') }}</span></div>
        <div class="stat"><strong>{{ count($availableLocales) ?: '4' }}</strong><span>Languages</span></div>
    </div>

    @if($content->descripcion)
        <section id="about" class="editorial">
            <div class="container">
                <div class="section-header">
                    <div>
                        <span class="eyebrow">{{ __('roomlyz.about_hotel') }}</span>
                        <h2>{{ $hotel->nombre }}</h2>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:3rem">
                    <div style="color:var(--color-mute);font-size:1.05rem">{!! nl2br(e($content->descripcion)) !!}</div>
                    @if($content->heroImage())
                        <div>
                            <img src="{{ $content->imageUrl($content->heroImage()) }}"
                                 alt="{{ $hotel->nombre }}" loading="lazy"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:4px">
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if(! empty($content->servicios))
        <section id="services" class="editorial services">
            <div class="container">
                <div class="section-header">
                    <div>
                        <span class="eyebrow">{{ __('roomlyz.services') }}</span>
                        <h2>What we offer</h2>
                    </div>
                </div>
                <div class="services-grid">
                    @foreach($content->servicios as $servicio)
                        <article class="service-card">
                            <div class="ico" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
                                </svg>
                            </div>
                            <h3>{{ $servicio['nombre'] ?? $servicio }}</h3>
                            @if(! empty($servicio['descripcion']))
                                <p>{{ $servicio['descripcion'] }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if(! empty($content->galeria_fotos))
        <section id="gallery" class="editorial">
            <div class="container">
                <div class="section-header">
                    <div>
                        <span class="eyebrow">{{ __('roomlyz.gallery') }}</span>
                        <h2>Spaces &amp; details</h2>
                    </div>
                </div>
                <div class="gallery-grid">
                    @foreach(array_slice($content->galeria_fotos, 0, 6) as $foto)
                        <figure>
                            <img src="{{ $content->imageUrl(is_array($foto) ? ($foto['path'] ?? '') : $foto) }}"
                                 alt="{{ $hotel->nombre }}" loading="lazy">
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="contact" class="map-contact">
        @if($content->latitud && $content->longitud)
            <div class="map">
                <iframe loading="lazy"
                    src="https://maps.google.com/maps?q={{ $content->latitud }},{{ $content->longitud }}&z=15&output=embed"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        @else
            <div class="map" style="background:var(--color-cream)"></div>
        @endif
        <div class="info">
            <span class="eyebrow">{{ __('roomlyz.location') }}</span>
            <h2>{{ $hotel->nombre }}</h2>
            @if($content->direccion)
                <div class="row">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>
                    </svg>
                    <span>{{ $content->direccion }}{{ $content->ciudad ? ', '.$content->ciudad : '' }}</span>
                </div>
            @endif
            @if($hotel->telefono)
                <div class="row">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    <span>{{ $hotel->telefono }}</span>
                </div>
            @endif
            @if($content->booking_url)
                <div style="margin-top:1.6rem">
                    <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                        {{ __('roomlyz.book_now') }}
                    </a>
                </div>
            @endif
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="col">
                <h4>{{ $hotel->nombre }}</h4>
                <p style="margin:0;font-size:0.85rem;opacity:0.7;max-width:30ch">
                    {{ $content->meta_description ?: $content->hero_subtitulo }}
                </p>
            </div>
            <div class="col">
                <h4>{{ __('roomlyz.about_hotel') }}</h4>
                <a href="#about">{{ __('roomlyz.about_hotel') }}</a>
                <a href="#services">{{ __('roomlyz.services') }}</a>
                <a href="#gallery">{{ __('roomlyz.gallery') }}</a>
            </div>
            <div class="col">
                <h4>{{ __('roomlyz.contact_us') }}</h4>
                @if($hotel->telefono)<a>{{ $hotel->telefono }}</a>@endif
                @if($hotel->email_contacto)<a href="mailto:{{ $hotel->email_contacto }}">{{ $hotel->email_contacto }}</a>@endif
                @if($content->direccion)<a>{{ $content->direccion }}</a>@endif
            </div>
        </div>
        <div class="copyright">
            © {{ date('Y') }} {{ $hotel->nombre }} · {{ __('roomlyz.powered_by') }} Roomlyz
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
</body>
</html>
