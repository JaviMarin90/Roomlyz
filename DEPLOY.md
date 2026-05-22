# Roomlyz · Deploy nocturno — Fase 2 + Fase 3 + Fase 4 (skeleton)

Buenos días Javi. Mientras dormías terminé:

- ✅ Fix del 500 del editor de contenidos
- ✅ Simplificación a **2 planes**: Basic 49€/mes + Standard 99€/mes (adiós Premium)
- ✅ Bloque 2.6 — Auditoría con filtros completos
- ✅ Bloque 2.7 — CRUD de administradores (con validación de contraseña fuerte + reset 2FA)
- ✅ Fase 3 — Portal del cliente (panel.roomlyz.com): login, dashboard, editor de contenidos limitado a su hotel
- ✅ Fase 4 — Skeleton Stripe: checkout, webhook, billing portal

Todo siguiendo las reglas de seguridad de CLAUDE.md: prepared statements, hash bcrypt cost 12/14, validación estricta, sanitización en logs, CSRF + firma HMAC en webhook, no exposición de IDs autoincrementales en URLs públicas (UUID en rutas admin), confirmación textual en operaciones destructivas, protección anti-self-lock/self-delete.

---

## 1. Deploy en tu Windows local

```bash
git add .
git commit -m "feat: panel completo Fase 2-3 + skeleton Stripe Fase 4 + simplificacion a 2 planes"
git push origin main
```

---

## 2. Deploy en el servidor (SSH)

```bash
ssh vuelivo@91.99.66.164
cd /var/www/roomlyz
git pull origin main

# Instalar Stripe SDK (necesario para Fase 4)
composer require stripe/stripe-php:^14.0

# Re-cargar autoload + clear caches
composer dump-autoload -o
php artisan route:clear && php artisan route:cache
php artisan config:clear && php artisan config:cache
php artisan view:clear
php artisan optimize

# Re-seed Acquazzurra (regenera contenidos con 2 planes en lugar de 3)
php artisan db:seed --class=DemoHotelSeeder --force
```

---

## 3. Crear el primer usuario para el portal cliente (Acquazzurra)

He hecho un comando para no pelearte con tinker. Ejecuta en el servidor:

```bash
cd /var/www/roomlyz
php artisan hotel:create-user acquazzurra-holidays \
    fabiola@acquazzurraholidays.com \
    "Fabiola" \
    --rol=hotel_owner \
    --idioma=it
```

Te devolverá una contraseña aleatoria fuerte. **Apúntala** — solo se muestra una vez. Cuando esté lista, prueba el login en:

🔗 **https://panel.roomlyz.com/login**

---

## 4. Setup del botón "Publicar hotel" (UNA SOLA VEZ, como root)

Para que el botón "Publicar" funcione, hay que instalar el script bash y configurar sudoers. Sigue estos pasos como root:

```bash
# 1) Instalar el script
sudo cp /var/www/roomlyz/bin/roomlyz-publish-hotel.sh /usr/local/sbin/roomlyz-publish-hotel
sudo chown root:root /usr/local/sbin/roomlyz-publish-hotel
sudo chmod 700 /usr/local/sbin/roomlyz-publish-hotel

# 2) Webroot Certbot (si no existe)
sudo mkdir -p /var/www/letsencrypt
sudo chown root:root /var/www/letsencrypt

# 3) Log file
sudo touch /var/log/roomlyz-publish.log
sudo chmod 644 /var/log/roomlyz-publish.log

# 4) Sudoers
sudo visudo -f /etc/sudoers.d/roomlyz
```

Pega EXACTAMENTE esta línea en el visudo:
```
www-data ALL=(root) NOPASSWD: /usr/local/sbin/roomlyz-publish-hotel *
```

Verifica:
```bash
sudo -u www-data sudo -n /usr/local/sbin/roomlyz-publish-hotel 2>&1 | head -3
```
Debe responder `ERROR: argumentos inválidos` (es lo correcto — significa que sudo le dejó ejecutarlo).

---

## 5. Setup de Stripe (UNA SOLA VEZ)

Para que la Fase 4 (suscripciones) funcione, configura Stripe:

### 5.1. Crear productos en Stripe Dashboard

1. Entra en https://dashboard.stripe.com/products
2. Crea **Producto 1: Roomlyz Basic**
   - Precio recurrente: 49€/mes
   - Copia el `price_id` (algo como `price_1AbC...`)
3. Crea **Producto 2: Roomlyz Standard**
   - Precio recurrente: 99€/mes
   - Copia el `price_id`

### 5.2. Crear el webhook endpoint

1. Entra en https://dashboard.stripe.com/webhooks
2. **Add endpoint**
3. URL: `https://app.roomlyz.com/webhooks/stripe`
4. Eventos a escuchar (selecciona estos 5):
   - `checkout.session.completed`
   - `customer.subscription.created`
   - `customer.subscription.updated`
   - `customer.subscription.deleted`
   - `invoice.payment_failed`
5. Copia el **Signing secret** (algo como `whsec_...`)

### 5.3. Añadir al `.env` del servidor

```bash
nano /var/www/roomlyz/.env
```

Añade/actualiza:
```env
STRIPE_KEY=pk_live_...
STRIPE_SECRET=sk_live_...
STRIPE_WEBHOOK_SECRET=whsec_...
STRIPE_PRICE_BASIC=price_...
STRIPE_PRICE_STANDARD=price_...
```

Reload config:
```bash
php artisan config:clear && php artisan config:cache
```

### 5.4. Configurar Billing Portal (en Stripe Dashboard)

Vete a https://dashboard.stripe.com/settings/billing/portal y activa:
- Permitir cancelar suscripción
- Permitir actualizar método de pago
- Permitir descargar facturas

---

## 6. Pruebas

Una vez todo desplegado:

| URL | Debe mostrar |
|---|---|
| https://www.roomlyz.com | Landing con 2 planes (Basic 49€ + Standard 99€), sin Premium |
| https://app.roomlyz.com/ | Dashboard admin (con tus credenciales y 2FA) |
| https://app.roomlyz.com/hoteles | Listado de hoteles, click en Acquazzurra → editar |
| https://app.roomlyz.com/hoteles/acquazzurra-holidays/contenidos | Matriz 2×5 (planes × idiomas). Click en celda → editor SIN error 500 |
| https://app.roomlyz.com/auditoria | Registro de actividad con filtros |
| https://app.roomlyz.com/admins | Lista de administradores, crear nuevos |
| https://panel.roomlyz.com/login | Login del cliente con `fabiola@acquazzurraholidays.com` y la pass del paso 3 |
| https://panel.roomlyz.com/ | Dashboard cliente con enlaces a sus dos webs |
| https://panel.roomlyz.com/contenidos | Editor de contenidos limitado a SU hotel |
| https://panel.roomlyz.com/suscripcion | Página de suscripción con botones a Stripe Checkout |

---

## 7. Lo que tienes que decidir tú (decisiones de producto)

**Traducciones marketing IT/FR/DE/EN:** sigue siendo pendiente. Los strings nuevos del landing redesign (`paths_*`, `case_*`, etc.) están solo en español. Los otros idiomas mostrarán las claves literales. Cuando lo necesites, te ayudo a traducir.

**Branding de Acquazzurra:** ¿quieres pre-cargar a Fabiola con un usuario activo? Si sí, paso 3 ya lo cubre. Si prefieres que ella no tenga acceso aún (estás todavía pulsando demos), simplemente no ejecutes el paso 3.

**Servidor email (Brevo):** sigue desactivado en `.env`. Cuando lo configures (`MAIL_USERNAME` + `MAIL_PASSWORD`), podemos enviar emails desde el sistema (confirmaciones, recordatorios demo expirando, etc.).

---

## 8. Lo que está pendiente para futuras sesiones (no urgente)

- **Traducir marketing** a IT/FR/DE/EN (todos los strings nuevos del landing)
- **Pasarela de suscripción más fina:** prorrateos, downgrades en mitad de mes, trial automático
- **Reset de contraseña** vía email para `hotel_users` (ahora solo se cambia desde admin)
- **Edición del propio perfil** del admin (ahora se ve en /admins/{id} pero no hay "Mi perfil")
- **Página de subscriptions activas** en el panel admin (ya hay link en sidebar, deshabilitado de momento)
- **Tests automatizados** (PHPUnit / Pest) — fundamentales antes de escalar a producción real
- **Backups Stripe + storage/hotels** automáticos
- **Eliminar carpetas `public/css/premium.css` y `resources/views/public/premium/`** si confirmas que no las quieres ni como referencia

---

## 9. Esquema de seguridad implementado

- **Bcrypt cost 14** para admins, **cost 12** para hotel_users (config/security.php + comentado en código)
- **Validación de contraseña** con `Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised()` en admin (rechaza pwds filtradas vía HIBP)
- **CSRF** en todos los forms; webhook Stripe excluido pero **validado por HMAC** (firma del header `Stripe-Signature`)
- **Rate limit** en logins (5 intentos / 15 min, configurable en `config/security.php`)
- **2FA TOTP obligatorio** para admins, opcional para hotel_users (pendiente activar UI para cliente)
- **CSP con nonce por request**, HSTS, X-Frame-Options, X-Content-Type-Options
- **Sesiones cifradas** vía Redis, `SESSION_DOMAIN=.roomlyz.com` para SSO entre subdominios cuando aplique
- **Auditoría de TODA acción admin** con sanitización automática de campos sensibles (passwords, tokens, secrets, email/teléfono de hoteles)
- **Eloquent / prepared statements** en todas las queries — cero string concat
- **Confirmación textual** (slug del hotel, email del admin) para operaciones destructivas
- **Anti-self-lock** (no puedes desactivarte) y **anti-self-delete** (no puedes borrarte)
- **Upload de imágenes**: solo JPG/PNG/WebP, valida MIME real (no extensión), nombre aleatorio en disco (cero path traversal), límite por plan, max 5MB
- **Script bash de publicación** con validación regex de slug y dominio antes de tocar Nginx; rollback automático si falla; logging completo en `/var/log/roomlyz-publish.log`
- **Permisos sudoers** ESPECÍFICOS al script (no acceso a otros comandos)

---

## 10. Commit con todo lo de esta noche

```
feat: panel admin completo Fase 2 + portal cliente Fase 3 + skeleton Stripe Fase 4

Fase 2:
- 2.6 Audit log con filtros completos (fecha, usuario, hotel, búsqueda)
- 2.7 CRUD admins con validación de contraseña fuerte (HIBP),
  reset 2FA, anti-self-lock, anti-self-delete

Fase 3 (portal cliente — panel.roomlyz.com):
- Login con rate limit y guard separado del admin
- Dashboard con estado del hotel y enlaces a webs
- Editor de contenidos limitado a su hotel (sin opciones de
  plan/estado/dominio que solo controla el admin)

Fase 4 (Stripe):
- Checkout para suscripciones
- Webhook con validación HMAC
- Billing portal para gestión del cliente
- Modelos Subscription actualizados desde eventos Stripe

Otros:
- Fix 500 editor de contenidos (servicios objeto vs string)
- Simplificación a 2 planes: Basic 49€ + Standard 99€ (Premium fuera)
- Comando hotel:create-user para crear hotel_users vía CLI
```
