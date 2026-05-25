# GeoLite2 — Auto-actualización automática

## ¿Por qué hace falta?

El archivo `GeoLite2-City.mmdb` que MaxMind regala mapea cada rango de IPs a un
país y una ciudad. Pero **internet cambia constantemente**: los operadores
re-asignan rangos de IPs, se crean redes nuevas, se mueven entre países.

Si tu archivo `.mmdb` lleva 6 meses sin actualizar, empezarás a ver visitas
asignadas a países equivocados o sin geolocalizar (porque el rango de IP
todavía no existía cuando lo descargaste).

MaxMind publica una versión nueva del archivo **2 veces por semana** (martes y
viernes). Para mantenerlo al día se usa la utilidad oficial `geoipupdate`
con cron.

## Instalación en el servidor (Ubuntu/Debian)

### 1. Crea tu license key gratuita

1. Crea cuenta gratis en https://www.maxmind.com/en/geolite2/signup
2. Una vez dentro: **Account → Manage License Keys → Generate new license key**
3. Cuando te pregunte "Will this key be used for geoipupdate?" → **Yes**
4. Apunta el `Account ID` y la `License key` (la verás solo una vez)

### 2. Instala el cliente oficial

```bash
sudo apt-get update
sudo apt-get install -y geoipupdate
```

### 3. Configura tus credenciales

```bash
sudo nano /etc/GeoIP.conf
```

Pega esto (sustituye los valores reales):

```conf
AccountID YOUR_ACCOUNT_ID
LicenseKey YOUR_LICENSE_KEY
EditionIDs GeoLite2-City
DatabaseDirectory /var/www/roomlyz/storage/app/geoip
```

Permisos del archivo (contiene secreto):

```bash
sudo chmod 600 /etc/GeoIP.conf
sudo chown root:root /etc/GeoIP.conf

# Aseguramos que el directorio existe y que www-data puede leer
sudo mkdir -p /var/www/roomlyz/storage/app/geoip
sudo chown -R www-data:www-data /var/www/roomlyz/storage/app/geoip
sudo chmod 755 /var/www/roomlyz/storage/app/geoip
```

### 4. Primera descarga (verifica que funciona)

```bash
sudo geoipupdate -v
```

Salida esperada:
```
Downloading database for edition 'GeoLite2-City'
Database successfully updated: /var/www/roomlyz/storage/app/geoip/GeoLite2-City.mmdb
```

Y comprueba que está y se lee:
```bash
ls -lh /var/www/roomlyz/storage/app/geoip/
# Debe verse algo como -rw-r--r-- ... 70M GeoLite2-City.mmdb
```

### 5. Programa la actualización automática

Como root, añade un cron semanal (martes y viernes a las 04:00):

```bash
sudo crontab -e
```

Añade esta línea:

```cron
# GeoLite2: actualización semanal (MaxMind publica martes y viernes)
0 4 * * 2,5 /usr/bin/geoipupdate
```

Guarda y sal. A partir de ahora se mantendrá actualizado solo.

Para verificar que el cron está activo:
```bash
sudo crontab -l | grep geoipupdate
```

## Notas

- **No necesitas reload de PHP-FPM** después de cada actualización: el
  `GeoIp2\Database\Reader` lee el archivo en cada lookup (cacheado 24h por IP
  en Redis/cache).
- Si la actualización falla por cualquier motivo (red, MaxMind down), el
  archivo viejo sigue funcionando hasta que vuelva a actualizar.
- Si quieres también ASN (operador de la IP — p.ej. "Telefónica", "Vodafone"),
  añade `GeoLite2-ASN` a `EditionIDs`.
- Los logs del geoipupdate van a syslog: `journalctl -u cron | grep geoipupdate`.
