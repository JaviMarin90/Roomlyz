{{-- Nginx vhost PRE-SSL: solo HTTP. Se usa para que Certbot pueda hacer el reto HTTP-01.
     Tras emitir el cert, se sustituye por hotel-vhost.blade.php (con bloques 443 ssl).
     Sirve el dominio raíz (tudominio.com) y www. --}}

# ============================================================
# Roomlyz · Hotel "{{ $hotel->slug }}" (pre-SSL)
# Generado el {{ now()->toIso8601String() }}
# Dominio: {{ $domain }}
# ============================================================

server {
    listen 80;
    listen [::]:80;
    server_name {{ $domain }} www.{{ $domain }};

    location /.well-known/acme-challenge/ {
        root /var/www/letsencrypt;
    }

    {{-- Mientras no haya SSL, servimos la app por HTTP igualmente. Tras certbot,
         este archivo se reemplaza por la versión final que fuerza HTTPS. --}}
    root /var/www/roomlyz/public;
    index index.php;
    client_max_body_size 8M;

    include snippets/roomlyz-security-headers.conf;
    include snippets/roomlyz-php-fpm.conf;
}
