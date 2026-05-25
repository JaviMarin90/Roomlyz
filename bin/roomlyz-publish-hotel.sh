#!/usr/bin/env bash
# =============================================================================
# Roomlyz · roomlyz-publish-hotel
# -----------------------------------------------------------------------------
# Publica un hotel: instala su vhost Nginx, emite SSL con Certbot y recarga.
# Diseñado para ser invocado por PHP-FPM (www-data) vía sudo NOPASSWD.
#
# Instalación en el servidor:
#   sudo cp bin/roomlyz-publish-hotel.sh /usr/local/sbin/roomlyz-publish-hotel
#   sudo chown root:root /usr/local/sbin/roomlyz-publish-hotel
#   sudo chmod 700 /usr/local/sbin/roomlyz-publish-hotel
#
# Sudoers (visudo) — añade UNA línea exacta:
#   www-data ALL=(root) NOPASSWD: /usr/local/sbin/roomlyz-publish-hotel *
#
# Uso (validado: slug solo a-z0-9-; dominio solo a-z0-9.-):
#   roomlyz-publish-hotel <slug> <dominio> <pre_ssl_conf> <full_conf> <email>
# =============================================================================
set -euo pipefail

NGINX_AVAILABLE="/etc/nginx/sites-available"
NGINX_ENABLED="/etc/nginx/sites-enabled"
NGINX_ARCHIVED="/etc/nginx/sites-available/ARCHIVED"
ACME_WEBROOT="/var/www/letsencrypt"
LOG_FILE="/var/log/roomlyz-publish.log"

log() {
    printf '[%s] %s\n' "$(date -Iseconds)" "$*" | tee -a "$LOG_FILE" >&2
}

usage_and_die() {
    log "ERROR: argumentos inválidos. Uso: $0 <slug> <dominio> <pre_ssl_conf> <full_conf> <email>"
    exit 2
}

# === Validación de argumentos ===
[ "$#" -eq 5 ] || usage_and_die

SLUG="$1"
DOMAIN="$2"
PRE_SSL_CONF="$3"
FULL_CONF="$4"
EMAIL="$5"

# Slug: solo minúsculas, números y guiones (sin guion al inicio/final ni dobles)
if [[ ! "$SLUG" =~ ^[a-z0-9]+(-[a-z0-9]+)*$ ]] || [ "${#SLUG}" -gt 60 ]; then
    log "ERROR: slug inválido: $SLUG"
    exit 3
fi

# Dominio: solo a-z0-9.- y al menos un punto. Sin protocolo.
if [[ ! "$DOMAIN" =~ ^[a-z0-9]([a-z0-9.-]*[a-z0-9])?\.[a-z]{2,}$ ]] || [ "${#DOMAIN}" -gt 253 ]; then
    log "ERROR: dominio inválido: $DOMAIN"
    exit 3
fi

# Paths de staging: deben existir dentro del directorio del proyecto
EXPECTED_PREFIX="/var/www/roomlyz/storage/app/private/roomlyz-publish/"
if [[ "$PRE_SSL_CONF" != "$EXPECTED_PREFIX"* ]] || [[ "$FULL_CONF" != "$EXPECTED_PREFIX"* ]]; then
    log "ERROR: paths de staging fuera del prefijo permitido"
    exit 3
fi
[ -f "$PRE_SSL_CONF" ] || { log "ERROR: pre_ssl_conf no existe"; exit 3; }
[ -f "$FULL_CONF"    ] || { log "ERROR: full_conf no existe"; exit 3; }

# Email: validación básica
if [[ ! "$EMAIL" =~ ^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$ ]]; then
    log "ERROR: email inválido: $EMAIL"
    exit 3
fi

# === Variables derivadas ===
TARGET_NAME="roomlyz-hotel-${SLUG}.conf"
TARGET_AVAILABLE="${NGINX_AVAILABLE}/${TARGET_NAME}"
TARGET_ENABLED="${NGINX_ENABLED}/${TARGET_NAME}"
BACKUP_PATH=""

log "Publicando hotel '$SLUG' en dominio '$DOMAIN'"

# === Paso 0: archivar vhosts antiguos del MISMO DOMINIO (excepto el nuestro) ===
# Cuando el dominio venía de otro proyecto (p.ej. 301 a otra web), tendrá ya un
# .conf en sites-enabled con server_name del mismo dominio. Lo movemos a ARCHIVED/
# para evitar colisiones de server_name y para tener red de seguridad por si
# hay que volver al estado anterior.
mkdir -p "$NGINX_ARCHIVED"
TIMESTAMP="$(date +%s)"
ARCHIVED_FILES=()

# server_name puede ser "dominio.com", "www.dominio.com", o "dominio.com www.dominio.com".
# Regex aceptamos: aparición de DOMAIN como palabra completa, con espacio o ; antes/después.
SAFE_DOMAIN_REGEX="$(printf '%s' "$DOMAIN" | sed 's/[.]/\\./g')"

for f in "$NGINX_ENABLED"/*.conf "$NGINX_ENABLED"/*; do
    [ -e "$f" ] || continue
    # Saltamos el nuestro propio si existe
    [ "$(basename "$f")" = "$TARGET_NAME" ] && continue
    # Buscar líneas server_name con ese dominio (palabra completa, no como substring)
    if grep -E "^\s*server_name\s+(.*\s)?(${SAFE_DOMAIN_REGEX}|www\.${SAFE_DOMAIN_REGEX})(\s|;)" "$f" >/dev/null 2>&1; then
        # Resolver el path real (puede ser un symlink desde sites-enabled a sites-available)
        REAL_PATH="$(readlink -f "$f")"
        ARCHIVE_NAME="$(basename "$REAL_PATH").pre-roomlyz-${TIMESTAMP}.bak"
        log "Archivando vhost previo del dominio '$DOMAIN': $REAL_PATH -> $NGINX_ARCHIVED/$ARCHIVE_NAME"
        cp -p "$REAL_PATH" "$NGINX_ARCHIVED/$ARCHIVE_NAME"
        # Quitar el enlace de sites-enabled (no borramos el original aún)
        rm -f "$f"
        # Si el real_path está en sites-available, lo dejamos pero deshabilitado.
        # No lo borramos: el archivo ya está en ARCHIVED/ con timestamp.
        if [ -f "$REAL_PATH" ] && [[ "$REAL_PATH" == "$NGINX_AVAILABLE"/* ]]; then
            mv "$REAL_PATH" "$NGINX_ARCHIVED/$(basename "$REAL_PATH").disabled-${TIMESTAMP}"
        fi
        ARCHIVED_FILES+=("$REAL_PATH")
    fi
done

# === Backup si ya existe nuestro propio vhost ===
if [ -f "$TARGET_AVAILABLE" ]; then
    BACKUP_PATH="${TARGET_AVAILABLE}.bak-${TIMESTAMP}"
    cp -p "$TARGET_AVAILABLE" "$BACKUP_PATH"
    log "Backup existente guardado en $BACKUP_PATH"
fi

rollback() {
    log "ROLLBACK: restaurando estado anterior"
    if [ -n "$BACKUP_PATH" ] && [ -f "$BACKUP_PATH" ]; then
        cp -p "$BACKUP_PATH" "$TARGET_AVAILABLE"
    else
        rm -f "$TARGET_AVAILABLE" "$TARGET_ENABLED"
    fi
    nginx -t >/dev/null 2>&1 && systemctl reload nginx || true
}

# === Paso 1: instalar config pre-SSL y testar ===
mkdir -p "$ACME_WEBROOT"
install -m 0644 -o root -g root "$PRE_SSL_CONF" "$TARGET_AVAILABLE"
ln -sf "$TARGET_AVAILABLE" "$TARGET_ENABLED"

if ! nginx -t 2>&1 | tee -a "$LOG_FILE"; then
    log "ERROR: nginx -t falló con config pre-SSL"
    rollback
    exit 10
fi

systemctl reload nginx
log "Nginx recargado con config pre-SSL"

# === Paso 2: emitir certificado SSL para dominio raíz + www ===
DOMAINS_ARGS=(-d "${DOMAIN}" -d "www.${DOMAIN}")

set +e
certbot certonly \
    --webroot -w "$ACME_WEBROOT" \
    "${DOMAINS_ARGS[@]}" \
    --non-interactive --agree-tos \
    --email "$EMAIL" \
    --expand \
    --cert-name "$DOMAIN" \
    >> "$LOG_FILE" 2>&1
CERTBOT_EXIT=$?
set -e

if [ "$CERTBOT_EXIT" -ne 0 ]; then
    log "ERROR: certbot falló (exit=$CERTBOT_EXIT). Revisa $LOG_FILE"
    rollback
    exit 20
fi
log "Certificado SSL emitido para $DOMAIN"

# === Paso 3: instalar config full con SSL y testar ===
install -m 0644 -o root -g root "$FULL_CONF" "$TARGET_AVAILABLE"

if ! nginx -t 2>&1 | tee -a "$LOG_FILE"; then
    log "ERROR: nginx -t falló con config full"
    rollback
    exit 30
fi

systemctl reload nginx
log "Hotel '$SLUG' publicado correctamente en https://*.${DOMAIN}"

echo "OK · Hotel publicado en https://${DOMAIN} (con https://www.${DOMAIN} redirigiendo al apex)"
exit 0
