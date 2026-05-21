@include('public.layouts.head')
<body class="plan-premium">

    <nav class="topnav">
        <div class="brand">{{ $hotel->nombre }}</div>
        <div class="nav-links">
            <a href="#about">{{ __('roomlyz.about_hotel') }}</a>
            <a href="#rooms">{{ __('roomlyz.rooms') }}</a>
            <a href="#gallery">{{ __('roomlyz.gallery') }}</a>
            <a href="#contact">{{ __('roomlyz.location') }}</a>
        </div>
        <div class="nav-actions">
            @include('public.components.lang-switch')
            @if($content->booking_url)
                <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary"
                   style="background:#fff;color:var(--color-primary)">
                    {{ __('roomlyz.book_now') }}
                </a>
            @endif
        </div>
    </nav>

    <section class="hero">
        <img class="hero-bg"
             src="{{ $content->imageUrl($content->heroImage()) ?? 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=2400&q=85&auto=format' }}"
             alt="{{ $hotel->nombre }}" loading="eager" fetchpriority="high">
        <div class="hero-content">
            <span class="eyebrow" style="color:var(--color-accent)">
                {{ $content->ciudad ?: $hotel->pais }} ·
                {{ \Carbon\Carbon::now()->isoFormat('YYYY') }}
            </span>
            <h1>{!! str_replace([' & ', ' e ', ' y ', ' et '], [' <em>&amp;</em> ', ' <em>e</em> ', ' <em>y</em> ', ' <em>et</em> '], e($content->hero_titulo)) !!}</h1>
            @if($content->hero_subtitulo)
                <p class="sub">{{ $content->hero_subtitulo }}</p>
            @endif
            <div class="actions">
                @if($content->booking_url)
                    <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary"
                       style="background:var(--color-accent);color:var(--color-primary)">
                        {{ __('roomlyz.book_now') }}
                    </a>
                @endif
                <a href="#about" class="btn btn-ghost" style="color:#fff;border-color:#fff">
                    {{ __('roomlyz.learn_more') }}
                </a>
            </div>
        </div>
        <div class="scroll-cue" aria-hidden="true"></div>
    </section>

    @if($content->descripcion)
        <section id="about" class="container intro">
            <div>
                <span class="eyebrow">{{ __('roomlyz.about_hotel') }}</span>
                <h2>{!! str_replace([' & ', ' e ', ' y ', ' et '], [' <em>&amp;</em> ', ' <em>e</em> ', ' <em>y</em> ', ' <em>et</em> '], e($hotel->nombre)) !!}</h2>
                <p>{!! nl2br(e($content->descripcion)) !!}</p>
            </div>
            <div class="right">
                @if($content->heroImage())
                    <img src="{{ $content->imageUrl($content->heroImage()) }}"
                         alt="{{ $hotel->nombre }}" loading="lazy"
                         style="width:100%;aspect-ratio:4/5;object-fit:cover">
                @endif
                <div class="quote">
                    "{{ $content->hero_subtitulo ?: $content->hero_titulo }}"
                </div>
            </div>
        </section>
    @endif

    @if(! empty($content->servicios))
        <section id="rooms" class="container services">
            <div style="margin-bottom:3rem">
                <span class="eyebrow">{{ __('roomlyz.services') }}</span>
                <h2 style="font-size:clamp(2rem,4vw,3.4rem);margin:1rem 0 0">An attentive stay</h2>
            </div>
            <div class="services-grid">
                @foreach($content->servicios as $i => $servicio)
                    <article class="service-card" style="{{ $i % 4 === 3 ? 'border-right:0' : '' }}">
                        <div class="ico" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                                <path d="M12 2 4 7v10l8 5 8-5V7l-8-5z"/>
                                <path d="M12 22V12"/><path d="M4 7l8 5 8-5"/>
                            </svg>
                        </div>
                        <h3>{{ $servicio['nombre'] ?? $servicio }}</h3>
                        @if(! empty($servicio['descripcion']))
                            <p>{{ $servicio['descripcion'] }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if(! empty($content->galeria_fotos) && count($content->galeria_fotos) >= 2)
        @php $fotos = $content->galeria_fotos; @endphp
        <section class="split">
            <div class="text">
                <span class="eyebrow">{{ __('roomlyz.location') }}</span>
                <h3>{{ $content->ciudad ?: $hotel->pais }}</h3>
                <p>{{ $content->meta_description ?: 'A timeless stay surrounded by local craftsmanship and quiet luxury.' }}</p>
                @if($content->booking_url)
                    <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary"
                       style="background:var(--color-primary);color:#fff;align-self:flex-start">
                        {{ __('roomlyz.check_availability') }}
                    </a>
                @endif
            </div>
            <div class="img" style="background-image:url('{{ $content->imageUrl(is_array($fotos[1]) ? ($fotos[1]['path'] ?? '') : $fotos[1]) }}')"></div>
        </section>
    @endif

    @if(! empty($content->galeria_fotos))
        <section id="gallery" class="container" style="padding:clamp(5rem,12vh,9rem) 0">
            <div style="margin-bottom:3rem;display:flex;justify-content:space-between;align-items:flex-end;gap:2rem">
                <div>
                    <span class="eyebrow">{{ __('roomlyz.gallery') }}</span>
                    <h2 style="font-size:clamp(2rem,4vw,3.4rem);margin:1rem 0 0">{{ __('roomlyz.gallery') }}</h2>
                </div>
            </div>
            <div class="cinema-gallery">
                @foreach(array_slice($content->galeria_fotos, 0, 7) as $foto)
                    <figure>
                        <img src="{{ $content->imageUrl(is_array($foto) ? ($foto['path'] ?? '') : $foto) }}"
                             alt="{{ $hotel->nombre }}" loading="lazy">
                    </figure>
                @endforeach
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
            <div class="map" style="background:#111"></div>
        @endif
        <div class="info">
            <span class="eyebrow" style="color:var(--color-accent)">{{ __('roomlyz.contact_us') }}</span>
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
            @if($hotel->email_contacto)
                <div class="row">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/>
                    </svg>
                    <a href="mailto:{{ $hotel->email_contacto }}">{{ $hotel->email_contacto }}</a>
                </div>
            @endif
            @if($content->booking_url)
                <div style="margin-top:2rem">
                    <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary"
                       style="background:var(--color-accent);color:var(--color-primary)">
                        {{ __('roomlyz.book_now') }}
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section class="booking-final container">
        <span class="eyebrow">{{ __('roomlyz.check_availability') }}</span>
        <h2>{!! str_replace([' & ', ' e ', ' y '], [' <em>&amp;</em> ', ' <em>e</em> ', ' <em>y</em> '], e($content->hero_titulo)) !!}</h2>
        <p>{{ $content->hero_subtitulo ?: $content->meta_description }}</p>
        @if($content->booking_url)
            <a href="{{ $content->booking_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                {{ __('roomlyz.book_now') }} →
            </a>
        @endif
    </section>

    <footer>
        <div class="container">
            <div class="col">
                <h4>{{ $hotel->nombre }}</h4>
                <p style="margin:0.5rem 0 0;font-size:0.85rem;opacity:0.7;max-width:32ch">
                    {{ $content->meta_description ?: $content->hero_subtitulo }}
                </p>
            </div>
            <div class="col">
                <h4>{{ __('roomlyz.about_hotel') }}</h4>
                <a href="#about">{{ __('roomlyz.about_hotel') }}</a>
                <a href="#rooms">{{ __('roomlyz.rooms') }}</a>
                <a href="#gallery">{{ __('roomlyz.gallery') }}</a>
            </div>
            <div class="col">
                <h4>{{ __('roomlyz.contact_us') }}</h4>
                @if($hotel->telefono)<a>{{ $hotel->telefono }}</a>@endif
                @if($hotel->email_contacto)<a href="mailto:{{ $hotel->email_contacto }}">{{ $hotel->email_contacto }}</a>@endif
                @if($content->direccion)<a>{{ $content->direccion }}</a>@endif
            </div>
            <div class="col">
                <h4>Languages</h4>
                @foreach($availableLocales as $loc)
                    <a href="?lang={{ $loc }}">{{ config('roomlyz.locales.'.$loc.'.native', strtoupper($loc)) }}</a>
                @endforeach
            </div>
            <div class="copyright">
                <div>© {{ date('Y') }} {{ $hotel->nombre }} · {{ __('roomlyz.all_rights_reserved') }}</div>
                <div>{{ __('roomlyz.powered_by') }} <a href="https://www.roomlyz.com" style="color:var(--color-accent)">Roomlyz</a></div>
            </div>
        </div>
    </footer>

    <script @nonce>
        // Scroll-aware navbar
        const nav = document.querySelector('nav.topnav');
        if (nav) {
            const onScroll = () => {
                nav.classList.toggle('scrolled', window.scrollY > 60);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }
        // Lang switch toggle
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
