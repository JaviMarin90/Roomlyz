{{-- ============================ FOOTER ============================ --}}
<footer class="b-footer">
    <div class="b-container b-footer__inner">
        <div class="b-footer__row">
            <span>© {{ date('Y') }} {{ $hotel->nombre }} · {{ $L['rights'] }}</span>
            <span class="b-footer__powered">
                {{ trim(str_replace('Roomlyz', '', $L['powered'])) }}
                <a href="https://roomlyz.com" target="_blank" rel="noopener"><strong>Roomlyz</strong></a>
            </span>
        </div>
        <nav class="b-footer__legal">
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'aviso-legal') }}">{{ $lglb['aviso-legal'] }}</a>
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'privacidad') }}">{{ $lglb['privacidad'] }}</a>
            <a href="{{ \App\Support\TenantUrl::legal($hotel, $locale, 'cookies') }}">{{ $lglb['cookies'] }}</a>
        </nav>
    </div>
</footer>
