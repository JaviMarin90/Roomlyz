# Roomlyz · scripts de servidor

Estos scripts viven en el repo pero se instalan **en el servidor** porque tocan Nginx, Certbot y systemd. PHP-FPM (que corre como `www-data`) NO puede ejecutar esto directamente, por seguridad.

El flujo es:
1. PHP genera la config Nginx en `storage/app/private/roomlyz-publish/{slug}/`
2. PHP llama vía `sudo` al script `roomlyz-publish-hotel` con argumentos
3. El script (con permisos de root) instala la config, emite SSL y recarga Nginx
4. PHP recibe el resultado (stdout) o el error (stderr)

## Instalación en el servidor (UNA SOLA VEZ)

Como root en el servidor:

```bash
# 1) Copiar el script
sudo cp /var/www/roomlyz/bin/roomlyz-publish-hotel.sh /usr/local/sbin/roomlyz-publish-hotel
sudo chown root:root /usr/local/sbin/roomlyz-publish-hotel
sudo chmod 700 /usr/local/sbin/roomlyz-publish-hotel

# 2) Crear el webroot para los desafíos ACME (si no existe)
sudo mkdir -p /var/www/letsencrypt
sudo chown root:root /var/www/letsencrypt

# 3) Crear el log file
sudo touch /var/log/roomlyz-publish.log
sudo chmod 644 /var/log/roomlyz-publish.log

# 4) Permitir a www-data ejecutar SOLO ese script vía sudo sin contraseña
sudo visudo -f /etc/sudoers.d/roomlyz
# Pegar EXACTAMENTE esta línea:
#   www-data ALL=(root) NOPASSWD: /usr/local/sbin/roomlyz-publish-hotel *
# Guardar (Ctrl+O, Enter, Ctrl+X).

# 5) Verificar que funciona
sudo -u www-data sudo -n /usr/local/sbin/roomlyz-publish-hotel 2>&1 | head -5
# Debe responder "ERROR: argumentos inválidos" (significa que sudo le dejó ejecutarlo).
# Si dice "a password is required" → el sudoers no está bien.
```

## Re-deploy del script

Cada vez que cambie `roomlyz-publish-hotel.sh` en el repo, hay que re-copiarlo:

```bash
sudo cp /var/www/roomlyz/bin/roomlyz-publish-hotel.sh /usr/local/sbin/roomlyz-publish-hotel
sudo chmod 700 /usr/local/sbin/roomlyz-publish-hotel
```

(Idealmente esto se automatiza en el deploy.)

## Logs

Cualquier intento de publicación deja rastro en `/var/log/roomlyz-publish.log`. Si algo falla, ahí está la salida de `nginx -t` y `certbot`.

## Probar desde CLI

```bash
cd /var/www/roomlyz
sudo -u www-data php artisan hotel:publish acquazzurra
```

Esto ejecuta el mismo flujo que el botón del panel, pero desde consola.

## Seguridad

- El sudoers solo permite ejecutar **ese script específico** con argumentos. No permite ningún otro comando.
- El script valida con regex el slug y el dominio antes de hacer nada (protege contra path traversal / command injection).
- Los paths de las configs en staging deben empezar exactamente por `/var/www/roomlyz/storage/app/private/roomlyz-publish/` — el script rechaza cualquier otro.
- Si Nginx falla el `nginx -t` o Certbot devuelve error, el script hace rollback automático.
