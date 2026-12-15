# Roomlyz — Setup Fase 1

Guía paso a paso, sin wildcards. Copia/pega los comandos.

**Resultado final:** Hotel demo real **Acquazzurra Guest House** (Tortolì, Sardegna) servido en:
- https://basic.acquazzurraholidays.com
- https://standard.acquazzurraholidays.com
- https://premium.acquazzurraholidays.com

Y la landing pública de Roomlyz en `www.roomlyz.com`.

---

## ✅ Estado de partida verificado

Ya tienes en el servidor: Git, PHP 8.3, Composer, Redis, Certbot, MariaDB. ✓

---

## 0. En tu Windows local (5 min)

Abre PowerShell en `C:\Users\javie\OneDrive\Escritorio\PROYECTOS\Roomlyz`:

```powershell
git init
git add .
git commit -m "feat: Fase 1 - estructura Laravel 11, multi-tenant sin wildcard, hotel demo Acquazzurra"
git branch -M main
git remote add origin https://github.com/JaviMarin90/Roomlyz.git
git push -u origin main
```

> Si te pide login: usuario `JaviMarin90` y como password un **Personal Access Token** que generas en https://github.com/settings/tokens (scope: `repo`).

---

## 1. Porkbun: configurar DNS de los dominios

Necesitas tocar DNS en **2 dominios** que ya tienes: `roomlyz.com` y `acquazzurraholidays.com`.

### 1.1. roomlyz.com — añadir subdominios app y panel

Entra en Porkbun → `roomlyz.com` → **DNS**:

| Type | Host | Answer | TTL |
|---|---|---|---|
| A | (vacío, raíz) | `91.99.66.164` | 600 |
| A | `www` | `91.99.66.164` | 600 |
| A | `app` | `91.99.66.164` | 600 |
| A | `panel` | `91.99.66.164` | 600 |

> Lo que ya tienes (`@` y `www`) lo dejas. **Añade `app` y `panel`** si no están.

### 1.2. acquazzurraholidays.com — añadir 3 subdominios + raíz

Porkbun → `acquazzurraholidays.com` → **DNS**:

| Type | Host | Answer | TTL |
|---|---|---|---|
| A | (vacío, raíz) | `91.99.66.164` | 600 |
| A | `basic` | `91.99.66.164` | 600 |
| A | `standard` | `91.99.66.164` | 600 |
| A | `premium` | `91.99.66.164` | 600 |

Verifica propagación (esperar 1-5 min):
```bash
dig basic.acquazzurraholidays.com +short
dig standard.acquazzurraholidays.com +short
dig premium.acquazzurraholidays.com +short
```
Debe responder `91.99.66.164`.

---

## 2. En el servidor — Preparar /var/www/roomlyz

```bash
ssh vuelivo@91.99.66.164
```

```bash
# Mover el directorio antiguo vacío
sudo mv /var/www/roomlyz.com /var/www/_old_roomlyz.com_$(date +%Y%m%d) 2>/dev/null || true

# Clonar el repo
sudo git clone https://github.com/JaviMarin90/Roomlyz.git /var/www/roomlyz
sudo chown -R vuelivo:www-data /var/www/roomlyz
sudo chmod -R g+rwX /var/www/roomlyz
```

> Si el repo es privado y `git clone` te pide credenciales, usa el HTTPS con PAT o sigue el paso 2.1 para generar SSH key.

### 2.1. (Opcional, recomendado) SSH key del servidor para GitHub

```bash
ssh-keygen -t ed25519 -C "vuelivo@hetzner-roomlyz" -N "" -f ~/.ssh/id_ed25519_roomlyz
cat ~/.ssh/id_ed25519_roomlyz.pub
```

Copia la salida y añádela en https://github.com/settings/keys → **New SSH Key**.

```bash
cat >> ~/.ssh/config <<'EOF'
Host github.com
    HostName github.com
    User git
    IdentityFile ~/.ssh/id_ed25519_roomlyz
EOF
chmod 600 ~/.ssh/config
ssh -T git@github.com   # debe responder "Hi JaviMarin90!"

cd /var/www/roomlyz
git remote set-url origin git@github.com:JaviMarin90/Roomlyz.git
```

---

## 3. Servidor — Base de datos MariaDB

```bash
# Genera y APUNTA esta contraseña
DB_PASS=$(openssl rand -base64 32 | tr -d '=+/' | cut -c1-28)
echo "DB_PASSWORD=$DB_PASS"

sudo mysql -uroot <<EOF
CREATE DATABASE IF NOT EXISTS roomlyz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'roomlyz_user'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, ALTER, INDEX, REFERENCES, EXECUTE ON roomlyz.* TO 'roomlyz_user'@'localhost';
FLUSH PRIVILEGES;
EOF
```

---

## 4. Servidor — Extensiones PHP (si faltan)

```bash
php -m | grep -iE 'mbstring|xml|curl|zip|bcmath|redis|gd|mysql|tokenizer|fileinfo|openssl|pdo|intl'
```

Si falta alguna:
```bash
sudo apt update
sudo apt install -y php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath php8.3-redis php8.3-gd php8.3-mysql php8.3-intl
sudo systemctl restart php8.3-fpm
```

---

## 5. Servidor — Instalar Laravel y configurar

```bash
cd /var/www/roomlyz
cp .env.example .env
nano .env
```

Edita estos valores en `.env`:
```
APP_KEY=                  ← se rellena solo en el siguiente paso
DB_PASSWORD=              ← la contraseña generada en el paso 3
```

> El resto (Stripe, Mail, Porkbun) lo dejas vacío; lo configuramos en fases siguientes.

Guardar y proteger:
```bash
chmod 600 .env
```

Instalar dependencias y generar app key:
```bash
composer install --no-dev --optimize-autoloader --no-interaction
php artisan key:generate
```

Migrar y poblar:
```bash
php artisan migrate --force
php artisan db:seed --force
```

Deberías ver:
```
  Admin creado: javier@roomlyz.com  (password temporal: la que te indique el seeder)
  ⚠ CAMBIA LA CONTRASEÑA EN EL PRIMER LOGIN Y ACTIVA 2FA.
  Hotel demo: Acquazzurra Guest House  (acquazzurraholidays.com)
  → https://basic.acquazzurraholidays.com
  → https://standard.acquazzurraholidays.com
  → https://premium.acquazzurraholidays.com
```

Storage link y permisos:
```bash
php artisan storage:link
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

Cache producción:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 6. Servidor — Configurar Nginx

### 6.1. Copiar los snippets

```bash
sudo cp /var/www/roomlyz/nginx/snippets/security-headers.conf /etc/nginx/snippets/roomlyz-security-headers.conf
sudo cp /var/www/roomlyz/nginx/snippets/php-fpm.conf /etc/nginx/snippets/roomlyz-php-fpm.conf

# Webroot para Let's Encrypt
sudo mkdir -p /var/www/letsencrypt
sudo chown -R www-data:www-data /var/www/letsencrypt
```

### 6.2. (Importante) Comentar `more_clear_headers` si no tienes ese módulo

```bash
nginx -V 2>&1 | grep -q headers-more || sudo sed -i 's|^more_clear_headers|#more_clear_headers|' /etc/nginx/snippets/roomlyz-security-headers.conf
```

### 6.3. Desactivar el .conf antiguo de roomlyz.com

```bash
ls /etc/nginx/sites-enabled/
```

Si ves un archivo tipo `roomlyz.com.conf` o `roomlyz`, lo desactivas:
```bash
sudo rm -f /etc/nginx/sites-enabled/roomlyz.com.conf
sudo rm -f /etc/nginx/sites-enabled/roomlyz
```

### 6.4. Activar los nuevos servers

```bash
# Server principal (roomlyz.com + app + panel)
sudo cp /var/www/roomlyz/nginx/roomlyz.conf /etc/nginx/sites-available/roomlyz.conf
sudo ln -sf /etc/nginx/sites-available/roomlyz.conf /etc/nginx/sites-enabled/roomlyz.conf

# Server del hotel demo Acquazzurra
sudo cp /var/www/roomlyz/nginx/hotel-acquazzurra.conf /etc/nginx/sites-available/roomlyz-hotel-acquazzurra.conf
sudo ln -sf /etc/nginx/sites-available/roomlyz-hotel-acquazzurra.conf /etc/nginx/sites-enabled/roomlyz-hotel-acquazzurra.conf
```

### 6.5. Comentar temporalmente las líneas SSL del hotel demo

Como aún no tenemos el cert de `acquazzurraholidays.com`, Nginx fallará al cargar el server HTTPS. Lo dejamos solo HTTP por ahora:

```bash
sudo sed -i 's|^    listen 443 ssl http2;|#    listen 443 ssl http2;|' /etc/nginx/sites-available/roomlyz-hotel-acquazzurra.conf
sudo sed -i 's|^    listen \[::\]:443 ssl http2;|#    listen [::]:443 ssl http2;|' /etc/nginx/sites-available/roomlyz-hotel-acquazzurra.conf
sudo sed -i 's|^    server_name basic.acquazzurraholidays.com standard.acquazzurraholidays.com premium.acquazzurraholidays.com;$|#    server_name basic.acquazzurraholidays.com standard.acquazzurraholidays.com premium.acquazzurraholidays.com;|' /etc/nginx/sites-available/roomlyz-hotel-acquazzurra.conf
```

> Más fácil: edita a mano el archivo y comenta el segundo bloque `server { listen 443 ... }` entero antes de probar. Lo descomentas en el paso 7 después de generar el cert.

### 6.6. Test y reload

```bash
sudo nginx -t
sudo systemctl reload nginx
```

Si `nginx -t` da error, léelo: normalmente es porque el cert SSL referenciado no existe todavía. Pasa al paso 7 para generarlo.

---

## 7. Servidor — Generar SSL (HTTP-01, sin wildcards)

### 7.1. Ampliar el cert de roomlyz.com (añadir app + panel)

Tu cert actual cubre `roomlyz.com` y `www.roomlyz.com`. Hay que ampliarlo a `app` y `panel`:

```bash
sudo certbot certonly --webroot \
    -w /var/www/letsencrypt \
    -d roomlyz.com -d www.roomlyz.com -d app.roomlyz.com -d panel.roomlyz.com \
    --cert-name roomlyz.com \
    --expand \
    --email javier@roomlyz.com \
    --agree-tos --no-eff-email
```

> `--expand` añade los dominios nuevos al cert existente. Te preguntará si quieres "expand". Di **E** (Expand).

### 7.2. Cert nuevo para acquazzurraholidays.com (1 cert, 3 SANs)

```bash
sudo certbot certonly --webroot \
    -w /var/www/letsencrypt \
    -d acquazzurraholidays.com -d basic.acquazzurraholidays.com -d standard.acquazzurraholidays.com -d premium.acquazzurraholidays.com \
    --cert-name acquazzurraholidays.com \
    --email javier@roomlyz.com \
    --agree-tos --no-eff-email
```

Deberías ver `Successfully received certificate.`

### 7.3. Descomentar las líneas SSL del hotel demo

```bash
sudo nano /etc/nginx/sites-available/roomlyz-hotel-acquazzurra.conf
```

Quita los `#` que pusiste antes en el bloque `server { listen 443 ... }`. Guarda.

### 7.4. Reload final

```bash
sudo nginx -t
sudo systemctl reload nginx
```

---

## 8. Servidor — Backups automáticos

```bash
sudo chmod +x /var/www/roomlyz/scripts/*.sh
sudo crontab -e
```

Añade:
```
0 3 * * * /var/www/roomlyz/scripts/backup.sh >> /var/log/roomlyz-backup.log 2>&1
```

---

## 9. Probar 🎉

Abre en el navegador:

| URL | Qué debe mostrar |
|---|---|
| https://www.roomlyz.com | Landing de Roomlyz con los 3 planes (39€/99€/199€) |
| https://basic.acquazzurraholidays.com | Acquazzurra plan Basic (italiano) |
| https://standard.acquazzurraholidays.com | Acquazzurra plan Standard |
| https://premium.acquazzurraholidays.com | Acquazzurra plan Premium |
| https://basic.acquazzurraholidays.com/?lang=en | Inglés |
| https://basic.acquazzurraholidays.com/?lang=es | Español |
| https://basic.acquazzurraholidays.com/?lang=fr | Francés |

---

## 10. Workflow de aquí en adelante

```bash
# En local Windows
git add .
git commit -m "feat: descripción"
git push origin main

# En el servidor
ssh vuelivo@91.99.66.164 'bash /var/www/roomlyz/scripts/deploy.sh'
```

---

## 🆘 Troubleshooting

**`nginx -t` falla por cert SSL inexistente:** salta al paso 7, genera el cert y luego reload nginx.

**`certbot` falla con "challenge failed":** el DNS aún no propagó o el webroot `/var/www/letsencrypt` no es accesible desde `http://dominio/.well-known/acme-challenge/...`. Comprueba con:
```bash
curl -I http://basic.acquazzurraholidays.com/.well-known/acme-challenge/test
```
Debe devolver 404 (NO 403 ni timeout).

**`migrate` da error de acceso denegado a BD:** revisa que `.env` tiene la contraseña correcta del paso 3.

**El hotel no carga (404):** verifica que el TenantMiddleware está alias-eado en `bootstrap/app.php` y que existe el registro en BD con `dominio_demo = acquazzurraholidays.com`. Puedes comprobarlo:
```bash
cd /var/www/roomlyz
php artisan tinker
> App\Models\Hotel::where('dominio_demo', 'acquazzurraholidays.com')->first()
```

**Headers de seguridad ausentes:** instala `headers-more-nginx-module` o el sed del paso 6.2 ya los habrá comentado (cosa que también funciona).

---

## ✅ Checklist final Fase 1

- [ ] DNS de `roomlyz.com` con A `app` y A `panel` añadidos en Porkbun
- [ ] DNS de `acquazzurraholidays.com` con A raíz + A `basic/standard/premium` apuntando a `91.99.66.164`
- [ ] BD `roomlyz` creada con usuario propio
- [ ] `/var/www/roomlyz` clonado desde GitHub
- [ ] `.env` configurado (APP_KEY + DB_PASSWORD)
- [ ] `php artisan migrate && db:seed` OK
- [ ] Cert SSL `roomlyz.com` ampliado con `app` y `panel`
- [ ] Cert SSL `acquazzurraholidays.com` generado con sus 3 SANs
- [ ] `nginx -t` OK + reload
- [ ] Cron de backups activo
- [ ] Las 3 URLs del hotel cargan en navegador con HTTPS válido
- [ ] Cambio de idioma `?lang=en|es|fr` funciona

Cuando termines, dime y arrancamos la **Fase 2** (panel superadmin).
