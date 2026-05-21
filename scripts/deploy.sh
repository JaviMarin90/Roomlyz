#!/bin/bash
# Roomlyz · Deploy script
# Ejecutar en el servidor: bash /var/www/roomlyz/scripts/deploy.sh
set -e

APP_DIR="/var/www/roomlyz"
cd "$APP_DIR"

echo "🚀 Roomlyz deploy iniciado · $(date '+%Y-%m-%d %H:%M:%S')"

# 1. Pull desde GitHub
echo "→ git pull origin main"
git pull origin main

# 2. Dependencias PHP
echo "→ composer install"
composer install --no-dev --optimize-autoloader --no-interaction --quiet

# 3. Migraciones (graceful: no falla si no hay nuevas)
echo "→ php artisan migrate"
php artisan migrate --force --no-interaction

# 4. Cache de Laravel (rendimiento producción)
echo "→ caches"
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 5. Asegurar storage link
if [ ! -L "$APP_DIR/public/storage" ]; then
    php artisan storage:link
fi

# 6. Permisos correctos
echo "→ permisos"
sudo chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
sudo chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"

# 7. Reload servicios
echo "→ reload php-fpm + nginx"
sudo systemctl reload php8.3-fpm
sudo nginx -t && sudo systemctl reload nginx

# 8. Restart queue workers (si los hay)
php artisan queue:restart 2>/dev/null || true

echo "✅ Deploy completado · $(date '+%Y-%m-%d %H:%M:%S')"
