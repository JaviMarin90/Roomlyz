{{-- Nginx vhost para un hotel publicado (HTTPS final con SSL ya emitido).
     Generado por App\Services\HotelPublisher tras Certbot. NO editar manualmente. --}}

# ============================================================
# Roomlyz · Hotel "{{ $hotel->slug }}"
# Generado el {{ now()->toIso8601String() }}
# Dominio: {{ $domain }}
# ============================================================

server {
    listen 80;
    listen [::]:80;
    server_name basic.{{ $domain }} standard.{{ $domain }} premium.{{ $domain }};

    location /.well-known/acme-challenge/ {
        root /var/www/letsencrypt;
    }

    location / {
        return 301 https://$host$request_uri;
    }
}

@foreach(['basic', 'standard', 'premium'] as $plan)
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name {{ $plan }}.{{ $domain }};

    ssl_certificate     /etc/letsencrypt/live/{{ $domain }}/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/{{ $domain }}/privkey.pem;

    root /var/www/roomlyz/public;
    index index.php;

    client_max_body_size 8M;

    access_log /var/log/nginx/roomlyz.hotel-{{ $hotel->slug }}.{{ $plan }}.access.log;
    error_log  /var/log/nginx/roomlyz.hotel-{{ $hotel->slug }}.{{ $plan }}.error.log warn;

    include snippets/roomlyz-security-headers.conf;
    include snippets/roomlyz-php-fpm.conf;
}

@endforeach
