{{-- Nginx vhost para un hotel publicado (HTTPS final con SSL ya emitido).
     Generado por App\Services\HotelPublisher tras Certbot. NO editar manualmente.
     Sirve el dominio raíz (tudominio.com) y www. — sin subdominios basic./premium. --}}

# ============================================================
# Roomlyz · Hotel "{{ $hotel->slug }}"
# Generado el {{ now()->toIso8601String() }}
# Dominio: {{ $domain }}
# ============================================================

# Apex y www → HTTPS (también responde el reto HTTP-01 de Let's Encrypt en HTTP)
server {
    listen 80;
    listen [::]:80;
    server_name {{ $domain }} www.{{ $domain }};

    location /.well-known/acme-challenge/ {
        root /var/www/letsencrypt;
    }

    location / {
        return 301 https://{{ $domain }}$request_uri;
    }
}

# www → apex (HTTPS)
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name www.{{ $domain }};

    ssl_certificate     /etc/letsencrypt/live/{{ $domain }}/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/{{ $domain }}/privkey.pem;

    return 301 https://{{ $domain }}$request_uri;
}

# Apex (dominio principal del hotel)
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name {{ $domain }};

    ssl_certificate     /etc/letsencrypt/live/{{ $domain }}/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/{{ $domain }}/privkey.pem;

    root /var/www/roomlyz/public;
    index index.php;

    client_max_body_size 8M;

    access_log /var/log/nginx/roomlyz.hotel-{{ $hotel->slug }}.access.log;
    error_log  /var/log/nginx/roomlyz.hotel-{{ $hotel->slug }}.error.log warn;

    include snippets/roomlyz-security-headers.conf;
    include snippets/roomlyz-php-fpm.conf;
}
