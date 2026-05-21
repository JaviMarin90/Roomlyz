#!/bin/bash
# Roomlyz · Backup diario de BD y storage
# Programar via cron: 0 3 * * * /var/www/roomlyz/scripts/backup.sh >> /var/log/roomlyz-backup.log 2>&1
set -e

BACKUP_DIR="/var/backups/roomlyz"
APP_DIR="/var/www/roomlyz"
DATE=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=30

mkdir -p "$BACKUP_DIR/db" "$BACKUP_DIR/storage"

# Cargar credenciales del .env
source <(grep -E '^(DB_DATABASE|DB_USERNAME|DB_PASSWORD)=' "$APP_DIR/.env" | sed 's/=\(.*\)/=\"\1\"/')

echo "📦 Backup iniciado · $(date '+%Y-%m-%d %H:%M:%S')"

# 1. BD MariaDB
echo "→ mysqldump $DB_DATABASE"
mysqldump \
    --user="$DB_USERNAME" \
    --password="$DB_PASSWORD" \
    --single-transaction \
    --quick \
    --routines \
    --triggers \
    "$DB_DATABASE" | gzip -9 > "$BACKUP_DIR/db/db_$DATE.sql.gz"

# 2. Storage de hoteles (imágenes)
echo "→ storage/hotels"
if [ -d "$APP_DIR/storage/hotels" ]; then
    tar -czf "$BACKUP_DIR/storage/hotels_$DATE.tar.gz" -C "$APP_DIR/storage" hotels
fi

# 3. Limpieza retención
echo "→ purge >$RETENTION_DAYS días"
find "$BACKUP_DIR/db" -name "*.sql.gz" -mtime +$RETENTION_DAYS -delete
find "$BACKUP_DIR/storage" -name "*.tar.gz" -mtime +$RETENTION_DAYS -delete

# 4. Reportar tamaño
SIZE=$(du -sh "$BACKUP_DIR" | cut -f1)
echo "✅ Backup completado · total: $SIZE"
