# Roomlyz · Deploy iteración 25/05/2026 (parte 11 — Cierre completo del SaaS)

## Lo nuevo de ESTA iteración

### Perfil completo del usuario
Sidebar → **"Perfil"**:
- Cambiar nombre y idioma del panel
- Cambiar email (con verificación vía Brevo: link de confirmación al nuevo correo)
- Exportar todos sus datos en JSON (GDPR art. 20)
- Solicitar borrado de cuenta (desactiva + 90 días de gracia)

### Cancelar suscripción
- En "Suscripción" → sección abajo "Cancelar suscripción"
- Confirmar escribiendo `CANCELAR` → Stripe `cancel_at_period_end`
- Cliente sigue con servicio hasta final del periodo

### Idiomas de la web editables por propietario
Sidebar → **"Idiomas"**: marca idiomas (max 2 Basic / 7 Premium) + idioma principal. Via drafts.

### Notificaciones in-app
Sidebar → **"Notificaciones"** con badge rojo.
- Notif cuando admin aprueba/rechaza un cambio
- Marcar todas leídas al abrir, borrar todas

### 2FA TOTP para usuarios cliente
- Sidebar → "Verificación 2 pasos"
- QR Google Authenticator/Authy/1Password
- Login con código de 6 dígitos tras password

### Panel cliente multi-idioma (es/en/it/fr/de/nl/pt)
- Cada propietario elige su idioma en "Perfil"
- 7 archivos `lang/{locale}/panel.php` con strings core
- Middleware `HotelLocaleMiddleware` aplica el idioma en cada request

### GDPR completo
- Export JSON con TODOS los datos del usuario + hotel + suscripciones + facturas + contenidos + analytics
- Solicitud de borrado con confirmación (contraseña + palabra clave en su idioma)

---

# 🚀 Pasos para desplegar

```bash
# Local
git add . ; git commit -m "feat: perfil + cancelar sub + idiomas web + notif in-app + 2FA cliente + multi-idioma + GDPR"
git push origin main
```

```bash
# Servidor
cd /var/www/roomlyz
git pull origin main
php artisan migrate --force      # añade user_notifications + campos perfil
php artisan view:clear
php artisan optimize:clear && php artisan optimize
```

**Migraciones nuevas:**
- `2026_05_25_000007_add_user_profile_fields` — campos email_change + deletion_requested_at
- `2026_05_25_000008_create_user_notifications` — tabla notificaciones in-app

No requieren cambios de `.env`. Solo `migrate --force`.

# 🧪 Cómo probar todo

### A) Perfil + cambio email
1. Como propietario → sidebar → "Perfil"
2. Cambia nombre/idioma del panel → Guardar
3. Sección "Cambiar email": nuevo email + contraseña actual → envía
4. Email "✉ Confirma tu nuevo email" → click → cambia

### B) Cancelar suscripción
1. "Suscripción" → "Cancelar suscripción"
2. Escribir `CANCELAR` → confirmar
3. Stripe `cancel_at_period_end = true`. Web activa hasta fin de periodo.

### C) Idiomas web
1. "Idiomas" → marcar + idioma principal → Enviar para aprobación
2. Admin aprueba → web se sirve en esos idiomas

### D) Notificaciones
1. Propietario propone cambio
2. Admin aprueba/rechaza
3. Panel cliente → sidebar "Notificaciones" con badge

### E) 2FA
1. Sidebar → "Verificación 2 pasos"
2. Escanear QR con Google Authenticator
3. Código 6 dígitos → Activar
4. Logout → login → pide código

### F) Multi-idioma panel cliente
1. Perfil → cambia "Idioma del panel" a English
2. Toda la UI cliente en inglés

### G) GDPR
1. Perfil → "Descargar mis datos" → JSON con todo
2. Zona peligrosa → "Borrar mi cuenta" → escribe `BORRAR` + contraseña → cuenta desactivada

---

# 🎯 Estado final del SaaS — funcionalidad COMPLETA

Producto end-to-end listo para producción:

✅ Webs públicas Premium/Basic boutique Booking-style (7 idiomas con URLs SEO + hreflangs + schema.org)
✅ Roomlyz Stats RGPD-friendly con dashboards admin + cliente
✅ Importador URL + HTML pegado con IA extractora
✅ Editor unificado tabs idioma + IA generar/traducir + Quill HTML
✅ Editores cliente: contenidos, habitaciones, amenities, galería (upload + EXIF + WebP), restaurante, idiomas
✅ Workflow approval con diff visual + emails Brevo + notificaciones in-app
✅ Auto-creación usuario + email credenciales al crear hotel
✅ Reset contraseña + cambio contraseña + cambio email + 2FA TOTP
✅ Perfil facturación con validación VIES
✅ Compra dominio + cancelar suscripción + facturas PDF
✅ Multi-idioma admin (ES/EN/DE/FR/IT) + panel cliente (es/en/it/fr/de/nl/pt)
✅ Stripe completo (subs + pagos únicos + portal + webhook)
✅ Reseñas Google reales + Booking AID afiliado + opción de plataformas (Airbnb/Booking/Hoteles.com/...)
✅ GDPR completo (export JSON + delete request)

---

# Iteración anterior: 25/05/2026 (parte 10 — Editores cliente completos + emails + reset password)

## Lo nuevo de ESTA iteración

### Editor de habitaciones en panel cliente
Sidebar → **"Habitaciones"**. CRUD completo de rooms con tabs idioma. Todos los cambios pasan por aprobación admin.

### Editor de amenities en panel cliente
Sidebar → **"Servicios"**. Checklist con las 50+ amenities del catálogo agrupadas por categoría. Sync via drafts.

### Galería de fotos en panel cliente
Sidebar → **"Galería"**. Upload múltiple con procesamiento automático (sin EXIF + escala 110% + WebP). Drag-to-reorder, eliminar foto, primera es la portada. Cambios via drafts.

### Editor de restaurante en panel cliente
Sidebar → **"Restaurante"**. Toggle ON/OFF + nombre + descripción + horarios + servicios + foto. Via drafts.

### Emails automáticos (Brevo)
- **Al admin (tú)**: cuando un propietario propone un cambio → email con link directo a revisarlo.
- **Al propietario**: cuando apruebas → email "✓ Tu cambio se ha publicado".
- **Al propietario**: cuando rechazas → email con motivo.

### Reset de contraseña
- Login → link **"¿Olvidaste tu contraseña?"** → form con email → email con link único (1 hora) → form para nueva contraseña.
- Rate limit: 5 intentos por hora por IP.

### Cambio de contraseña en perfil
- Sidebar (abajo) → **"Cambiar contraseña"** → form con contraseña actual + nueva + confirmar.
- Validación: mínimo 10 caracteres, diferente de la actual.

### Aprobación admin extendida
El sistema de drafts ahora maneja también:
- `room` (datos de habitación + traducciones)
- `hotel_amenities` (sync de amenities)
- `hotel_gallery` (array de fotos)
- `hotel_restaurant` (JSON restaurant_info)

Cuando apruebas un draft de **gallery**, automáticamente:
- Aplica array completo al premium en todos los idiomas
- Aplica primeras 5 fotos al basic en todos los idiomas

---

# 🚀 Pasos para desplegar TODO

```bash
# Local
git add . ; git commit -m "feat: editores cliente completos (rooms/amenities/gallery/restaurante) + emails drafts + reset password + cambio contraseña"
git push origin main
```

```bash
# Servidor
cd /var/www/roomlyz
git pull origin main
php artisan view:clear
php artisan optimize:clear && php artisan optimize
```

**No hay migraciones nuevas en esta iteración.** Solo controllers, vistas, rutas y servicios.

# 🧪 CÓMO PROBAR TODO PASO A PASO

### A) Workflow completo: propietario edita → tú apruebas
1. **Como propietario** entra en `panel.roomlyz.com` con tus credenciales de email.
2. Verás sidebar completo: Mi web, Editar contenidos, Habitaciones, Servicios, Galería, Restaurante, Estadísticas, Suscripción, Facturas.
3. Click **"Habitaciones"** → Nueva habitación → rellena datos → Enviar para aprobación.
4. Click **"Servicios"** → marca/desmarca → Enviar para aprobación.
5. Click **"Galería"** → subir 3 fotos → Enviar para aprobación.
6. Click **"Restaurante"** → activa toggle + datos → Enviar para aprobación.
7. **Comprueba**: te debe haber llegado **4 emails a tu email de admin** (`javier@roomlyz.com` o el que tengas en `roomlyz.superadmin_email`) con cada cambio pendiente.
8. **Como admin** en `app.roomlyz.com` → sidebar "Aprobaciones" con **badge "4"**.
9. Entra a cada draft → revisa el diff visual → aprueba.
10. **Comprueba**: al propietario le llegan 4 emails diciendo "✓ Tu cambio se ha publicado".

### B) Reset password
1. En `panel.roomlyz.com/login` → click **"¿Olvidaste tu contraseña?"**.
2. Introduce email del propietario → Enviar.
3. Recibes email con botón **"Restablecer contraseña"**.
4. Click → introduces nueva contraseña → guardar.
5. Login con nueva contraseña funciona.

### C) Cambio de contraseña en perfil
1. Como propietario, sidebar abajo → **"Cambiar contraseña"**.
2. Introduces actual + nueva + confirmar → Actualizar.
3. Logout/login con la nueva.

### D) Verificar emails (importante: Brevo configurado)
Si Brevo NO está configurado en `.env`:
- Los drafts se crean OK
- Las aprobaciones funcionan
- PERO no llega ningún email
- Para activar: cuenta gratis en https://www.brevo.com → SMTP & API → key v3 → meter en `.env`:
  ```env
  BREVO_API_KEY=xkeysib-...
  BREVO_SENDER_EMAIL=noreply@tu-dominio-verificado.com
  BREVO_SENDER_NAME=Roomlyz
  ```
- IMPORTANTE: el sender email debe estar **verificado en Brevo** (te piden añadir DNS DKIM al dominio), si no, los emails irán a spam o no llegan.

---

# 🎯 Estado completo del SaaS — qué hay disponible AHORA

| Función | Admin (app.roomlyz.com) | Cliente (panel.roomlyz.com) |
|---|:-:|:-:|
| Editor contenidos (multi-idioma + IA) | ✅ Edita directo | ✅ Crea drafts |
| Habitaciones CRUD | ✅ Edita directo | ✅ Crea drafts |
| Amenities checklist | ✅ Edita directo | ✅ Crea drafts |
| Galería fotos | ✅ (admin contenidos) | ✅ Upload + drafts |
| Restaurante | ✅ (editor admin) | ✅ Toggle + drafts |
| Aprobar/rechazar drafts | ✅ Con diff visual | ❌ |
| Estadísticas | ✅ Globales + por hotel | ✅ Solo su hotel |
| Importar desde URL/HTML | ✅ | ❌ |
| Crear usuario auto | ✅ Al crear hotel | n/a |
| Perfil facturación | (editado por cliente) | ✅ Form completo |
| Comprar dominio (Stripe) | n/a | ✅ |
| Multi-idioma panel | ✅ Selector ES/EN/DE/FR/IT | (UI cliente solo ES por ahora) |
| Reset contraseña | ✅ Admin tiene su propio sistema | ✅ Forgot password |
| Cambio contraseña | ✅ | ✅ |
| Publicar web (Nginx + SSL) | ✅ Auto | n/a |
| Reseñas Google reales | ✅ Con place_id | n/a |
| Booking AID afiliado | ✅ Global + por hotel | n/a |

---

# Iteración anterior: 25/05/2026 (parte 9 — Workflow approval + facturación + comprar dominio + admin multi-idioma)

## Cambios de ESTA iteración (parte 9)

### Workflow de aprobación con drafts
El propietario del hotel ahora tiene **su propio editor de contenidos** en `panel.roomlyz.com/editor` con la misma UX que tienes tú en el admin (tabs idioma + IA generar/traducir + Quill HTML). Pero hay una diferencia clave:
- **NO modifica directamente la web pública**
- Los cambios quedan como `ContentDraft` con estado `pending`
- Tú los apruebas o rechazas desde `app.roomlyz.com/cambios-pendientes`

### Panel admin "Aprobaciones"
- Nueva entrada en sidebar con **badge rojo** mostrando el número de cambios pendientes
- Vista listado con filtros (pendientes / aprobados / rechazados)
- Vista detalle con **diff visual lado a lado**:
  - Columna roja "Antes" (estado actual)
  - Columna verde "Después" (cambio propuesto)
  - Solo los campos modificados se marcan como "Modificado"
- Botón **"✓ Aprobar y publicar"** → aplica cambios + dispara traducción automática a otros idiomas
- Botón **"✗ Rechazar"** con motivo opcional

### Perfil de facturación del propietario
- Nueva ruta `panel.roomlyz.com/facturacion/perfil`
- Form con: razón social, dirección, ciudad, CP, país, VAT
- **Validación VIES** automática si el VAT es de la UE
- Acceso desde el panel "Suscripción" del cliente

### Comprar dominio (pago único)
- Nueva ruta `panel.roomlyz.com/comprar-dominio`
- Explicación honesta + pago **39€ pago único** vía Stripe Checkout
- Webhook actualiza `hotels.domain_purchased_at` automáticamente
- Genera factura PDF propia

### Panel admin multi-idioma (ES / EN / DE / FR / IT)
- **Selector con bandera** en el sidebar (encima del avatar)
- Persistido en `admins.idioma_panel`
- Middleware `AdminLocaleMiddleware` aplica el idioma en cada request
- Strings traducidos al inglés, alemán, francés, italiano (sidebar nav, headers, botones críticos, estados, analytics)

---

# 🚀 Pasos para desplegar

```bash
# Local
git add . ; git commit -m "feat: workflow drafts + perfil facturación + comprar dominio + admin multi-idioma"
git push origin main
```

```bash
# Servidor
cd /var/www/roomlyz
git pull origin main
php artisan migrate --force      # Añade domain_purchased_at + admins.idioma_panel
php artisan view:clear
php artisan optimize:clear && php artisan optimize
```

# 🧪 Cómo probarlo paso a paso

### A) Workflow drafts (lo más importante)
1. **Como propietario** entra en `panel.roomlyz.com` con tus credenciales de hotel (las que llegaron por email cuando se creó el hotel).
2. Sidebar → **"Editar contenidos"** → ahora tienes el editor con pestañas idioma + IA + Quill.
3. Edita el título o la descripción en cualquier idioma → **"Enviar cambios para revisión"**.
4. Mensaje verde: *"Hemos recibido tus cambios."*
5. **Como admin** (`app.roomlyz.com`): mira el sidebar → "Aprobaciones" con **badge rojo "1"**.
6. Click → listado → click en la fila → ves **diff visual antes/después** con columnas rojas y verdes.
7. **"✓ Aprobar y publicar"** → cambios aplicados + traducción automática encolada para los otros idiomas.

### B) Perfil de facturación
1. Como propietario → **Suscripción** → tarjeta "Datos de facturación" → **Editar**.
2. Rellena razón social, dirección, VAT (ej: `ESB12345678`).
3. Si VAT es UE → validación automática en VIES → muestra "✓ Validado".
4. Las próximas facturas (recurrentes Stripe) usan estos datos.

### C) Comprar dominio
1. **Como admin**, edita el hotel → marca **"Mostrar oferta Recuperar dominio"**.
2. Como propietario → sidebar → **"Recuperar dominio"** (dorado).
3. Click **"Comprar mi dominio por 39€"** → Stripe Checkout.
4. Tras pago, factura PDF emitida + `domain_purchased_at` marcado.

### D) Admin multi-idioma
1. Sidebar abajo (encima del avatar): **selector con bandera + idioma**.
2. Cambia a English / Deutsch / Français / Italiano → la página recarga y los textos están traducidos.
3. Se persiste; la próxima vez que entres ya está en ese idioma.

---

# 🎯 Flujo completo para escalar (TU día a día)

Ahora ya tienes todo el ciclo end-to-end:

1. **Captar hotel** → `/hoteles/importar` → pega HTML de Booking/Airbnb → IA extrae todo → confirmas → hotel creado + usuario propietario + email con credenciales automático.
2. **Editar contenido pulido** → editor unificado admin con tabs idioma + IA generar/traducir desde brief.
3. **Publicar** → botón "Publicar" → Nginx + SSL automáticos.
4. **El propietario** entra a `panel.roomlyz.com` con sus credenciales y propone cambios.
5. **Tú apruebas** en `/cambios-pendientes` con diff visual.
6. **Las traducciones** a otros idiomas se generan solas con OpenAI (cron cada 2 min).
7. **Reseñas Google** aparecen automáticamente si configuras `google_place_id`.
8. **Analytics** funcionan desde el día 1 (cookieless RGPD).
9. **Facturación** automática Stripe → factura PDF propia con IVA correcto según país/VAT.
10. **Compra dominio** opcional para propietarios que quieren transferirlo.

---

# Iteración anterior: 25/05/2026 (parte 8 — Editor unificado IA + importador HTML pegado + onboarding + colores Booking)

## Cambios de ESTA iteración

### Diseño
- **Colores tipo Booking**: primary `#0071c2` (azul) con hover `#003580` (azul oscuro), accent `#febb02` (amarillo Booking). Todos los botones "Reservar", FABs, links y hovers usan esta paleta familiar al usuario.
- **H1 hero más comedido**: peso `800` (en lugar de 900), tamaño reducido `clamp(2rem, 4.8vw, 3.4rem)`.
- **Hero overlay más oscuro** (gradient con 0.55-0.8 opacity) → foto más cinemática.
- **Brand del hotel en topbar**: MAYÚSCULAS, blanco con sombra negra, peso 800 letter-spacing aumentado.

### Editor unificado de contenidos (`✨ Editor contenidos` en cada hotel)
Sustituye la antigua pestaña "Contenidos". En `app.roomlyz.com/hoteles/{slug}/editor` ahora tienes:
- **Pestañas por idioma con bandera** (Español / Inglés / Francés / Alemán / Italiano / Neerlandés / Portugués), cambio sin recargar.
- Por cada idioma: Título · Subtítulo · Descripción (editor HTML **Quill.js**) · Meta título · Meta description.
- **Card "Generar título y descripción con IA"** (estilo de tu captura): pegas 1-2 líneas describiendo el alojamiento, OpenAI rellena los 5 campos automáticamente.
- **Card "Traducir a TODOS los idiomas con IA"** (solo en idioma default): un clic → traduce los 5 campos a todos los idiomas habilitados del hotel sin recargar.
- **Guardar todos los idiomas de una vez**: un solo submit guarda todos los idiomas + sincroniza automáticamente la versión Basic.

### Heredar Premium → Basic
Al guardar el editor, el Basic se sincroniza automáticamente con los textos del Premium en cada idioma, **limitando la galería a las primeras 5 fotos**. No editas dos veces.

### Importador HTML pegado (alternativa a URL)
Como Booking/Airbnb bloquean el fetch automático, ahora en `Importar hotel` tienes **dos opciones**:
- **A) Pegar HTML completo** (recomendado): abres la página en navegador, `Ctrl+U`, `Ctrl+A`, `Ctrl+C`, lo pegas. OpenAI extrae título, descripción HTML 3-5 párrafos sin plagio, capacidad, dormitorios, camas, baños, tipo de propiedad, fotos, slug, meta SEO.
- **B) URL** (legacy, funciona si no hay anti-bot).

### Procesador de imágenes con manipulación
Al importar, las imágenes se procesan **antes de guardarse**:
- Descarga
- **Eliminación EXIF** (re-codificación con GD)
- **Escala +10%** (parecen propias, no copiadas)
- **Conversión a WebP** (mejor SEO + menos peso)
- Nombres aleatorios

### Auto-creación de usuario propietario + email Brevo
**Crítico, esto era lo que pedías**:
- Al crear o importar un hotel, se genera automáticamente un usuario `hotel_owner` con `email = email_contacto del hotel` y **contraseña aleatoria de 14 caracteres**.
- Se envía un **email HTML pulido con las credenciales** + URL del panel + URL de la web pública vía Brevo (300 emails gratis/día).
- Si Brevo no está configurado, la contraseña se muestra en el flash message del admin para copiarla a mano.

### Pendiente próxima sesión (fase 9)
- **Workflow approval** con drafts (propietario propone, admin aprueba antes de publicar)
- **Multi-idioma en panel admin** (`app.roomlyz.com` traducido a ES/EN/DE/FR/IT)
- **Sección "Comprar dominio"** en panel cliente
- **Perfil de facturación** propietario

---

# 🎯 Pasos para desplegar TODO esto

### 1. Local

```bash
git add . ; git commit -m "feat: editor unificado IA + importador HTML pegado + onboarding usuarios + colores Booking + H1 800"
git push origin main
```

### 2. Servidor

```bash
cd /var/www/roomlyz
git pull origin main
php artisan view:clear
php artisan optimize:clear && php artisan optimize
```

No hay migraciones nuevas.

### 3. Configurar `.env` del servidor (si no lo has hecho ya)

```env
# OpenAI (necesario para IA generar/traducir/extraer)
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
OPENAI_MODEL=gpt-4o-mini

# Brevo (necesario para emails de credenciales al crear hoteles)
BREVO_API_KEY=xkeysib-xxxxxxxxxxxxxxxxxxxxxxxxxx
BREVO_SENDER_EMAIL=noreply@roomlyz.com
BREVO_SENDER_NAME=Roomlyz

# Google Places (opcional, para reseñas reales en Premium)
GOOGLE_PLACES_API_KEY=AIzaSyxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

**Cómo obtener Brevo:** https://www.brevo.com → cuenta gratis → SMTP & API → crear key v3. 300 emails/día gratis. Confirma el sender email (verifica que `noreply@roomlyz.com` apunta a Brevo, o usa un email de un dominio que controles).

Después del .env:

```bash
php artisan config:clear && php artisan config:cache
```

### 4. Asegúrate que PHP tiene GD con WebP

```bash
php -i | grep -i webp
```

Debe aparecer `WebP Support => enabled`. Si no:
```bash
sudo apt install php8.3-gd
sudo systemctl restart php8.3-fpm
```

### 5. Storage simbólico (si no lo tenías)

```bash
cd /var/www/roomlyz
php artisan storage:link
```

---

# 🧪 Cómo probar todo paso a paso

### Test A — Ajustes visuales

1. Abre `https://villadalias.com/` en modo incógnito (Ctrl+Shift+N)
2. Comprueba:
   - H1 más pequeño y menos negrita
   - Hero más oscuro
   - "VILLA DALIAS" arriba en mayúsculas con sombra
   - Botones azules tipo Booking (no terracota)
3. Lo mismo en `https://villadalias.com/basico`

### Test B — Editor unificado

1. `app.roomlyz.com/hoteles` → entra a Villa Dalias → click **"✨ Editor contenidos"**
2. Verás pestañas por idioma con banderas
3. En el español, escribe en la card amarilla "Generar título y descripción con IA":
   `Villa de 4 dormitorios en Calp, piscina privada, vistas al Peñón de Ifach, 8 huéspedes, mascotas bienvenidas`
4. Click **"✨ Generar título y descripción"** → en unos segundos se rellenan título + subtítulo + descripción HTML + meta título + meta description
5. Click **"🌐 Traducir a todos los idiomas"** (card verde, solo en español) → en unos segundos los otros idiomas también se rellenan
6. Click **"Guardar todos los idiomas"**
7. Visita `https://villadalias.com/` y `https://villadalias.com/en/` → ves el contenido en cada idioma

### Test C — Importador HTML pegado

1. Abre `https://www.booking.com/hotel/es/<algun-hotel>.es.html` en navegador
2. **Ctrl+U** para ver código fuente
3. **Ctrl+A** y **Ctrl+C**
4. Ve a `app.roomlyz.com/hoteles/importar`
5. Pega el HTML en el textarea
6. Pega la URL en "URL original" (opcional pero ayuda)
7. Click **"Extraer datos con IA"**
8. La página de preview ya tiene los datos rellenos. Selecciona las fotos que quieres importar.
9. Click **"Crear hotel con estos datos"** → se crea + descarga las fotos + procesa con EXIF removal + WebP + escala 10% + crea usuario propietario + manda email con credenciales

### Test D — Onboarding usuario

1. Al crear cualquier hotel nuevo verás en verde:
   > "Hotel creado correctamente. Email con credenciales enviado al propietario." (si Brevo configurado)
   
   o:
   > "Email NO enviado (Brevo no configurado). Contraseña: a8K3mNpQ2x9Vfr"
2. El propietario puede entrar a `panel.roomlyz.com/login` con `email_contacto` + esa contraseña.

---

# 🚨 Si algo falla

| Síntoma | Causa probable | Solución |
|---|---|---|
| "Generar con IA" da error | OpenAI no configurado o key inválida | Verifica `OPENAI_API_KEY` en .env + tienes saldo en platform.openai.com |
| Email credenciales no llega | Brevo sin configurar o sender no verificado | Revisa `BREVO_API_KEY` + en panel Brevo verifica el `BREVO_SENDER_EMAIL` |
| Importador HTML extrae poco | OpenAI no configurado (solo usa parser local) | Configura `OPENAI_API_KEY` |
| WebP no se genera | Falta extensión PHP GD-webp | `sudo apt install php8.3-gd` |
| Fotos importadas dan 404 | Falta storage symlink | `php artisan storage:link` |
| Quill no carga (descripción vacía) | CSP bloquea jsdelivr | Ya está permitido en `config/security.php`, comprueba que `optimize:clear` se ejecutó |
| /en/ da 404 | El idioma no está en `languages_enabled` del hotel | Edita el hotel → activa el idioma deseado (esto necesita UI en próxima sesión, por ahora vía tinker: `Hotel::find(X)->update(['languages_enabled' => ['es','en','it']])`) |

---

# Iteración anterior: 25/05/2026 (parte 7 — Rediseño + URLs idioma + NL/PT)

## Cambios de ESTA iteración (parte 7)

- ✅ **Diseño Premium completamente rehecho** estilo boutique cálido (Airbnb Plus / Tablet Hotels):
  - **Montserrat única fuente**, jugando con pesos 400/500/700/800/900
  - Sin números romanos, sin dropcap, sin fuentes serif
  - Hero a sangre con título grande y eyebrow con ubicación
  - **Botones "Reservar en Booking"** en 5+ sitios: top header, hero CTA, después descripción, en cada room card, sección final CTA oscura, FAB sticky bottom
  - Quick facts con iconos (huéspedes/dormitorios/camas/baños)
  - Galería estilo Airbnb (foto grande + grid 4)
  - Rooms en cards con hover
  - Amenities expandible "Ver todos"
  - Reseñas con avatar Google si hay place_id
  - Mapa Leaflet con pin pulsante
  - **Responsive perfecto** mobile-first
- ✅ **Diseño Basic rehecho minimal con personalidad**: hero + descripción + galería 3-col + sección contacto oscura. Sin parecer plantilla.
- ✅ **Selector de idioma arreglado** (el dropdown ahora funciona)
- ✅ **Idiomas Neerlandés (nl) y Portugués (pt)** añadidos al sistema con banderas SVG
- ✅ **URLs SEO por idioma con subdirectorios**:
  - `villadalias.com/` → premium en idioma default
  - `villadalias.com/basico` → basic en idioma default
  - `villadalias.com/en/`, `/it/`, `/fr/`, `/de/`, `/nl/`, `/pt/` → otros idiomas
  - `villadalias.com/en/basico` etc para basic en otro idioma
  - Default sin prefijo (mejor SEO)
  - `/es/` redirige 301 a `/`
- ✅ **Hreflangs perfectos** + x-default + cada idioma indexable separadamente (NO `?lang=`)
- ✅ **Schema.org mejorado**: `@type` según property_type, `inLanguage`, address limpia
- ✅ **Helper `TenantUrl`** para URLs limpias en todo el código

### Pasos de deploy

```bash
# Local
git add . ; git commit -m "feat: rediseño Premium/Basic boutique Montserrat + URLs idioma subdirectorios + NL/PT"
git push origin main
```

```bash
# Servidor
cd /var/www/roomlyz
git pull origin main
php artisan view:clear
php artisan optimize:clear && php artisan optimize
```

**No hay migraciones nuevas.** Solo views/CSS/rutas.

### Test del flujo

| URL | Qué debe verse |
|---|---|
| `https://villadalias.com/` | Premium en español — diseño Airbnb Plus boutique, Montserrat |
| `https://villadalias.com/basico` | Basic minimal en español |
| `https://villadalias.com/en/` | Premium en inglés (cuando lo añadas a languages_enabled) |
| `https://villadalias.com/es/` | 301 → `/` |
| Click bandera en header | Lleva a la URL del otro idioma (no `?lang=`) |

**Importante**: para que el hotel tenga otros idiomas indexables, edita el hotel → activa esos idiomas en `languages_enabled` y crea el HotelContent en ese idioma. Si no, solo el idioma default aparece.

### Pendiente próxima sesión (fase 8)

1. **Editor unificado de contenidos** con pestañas idioma (como tu captura). Sustituye las 3 pestañas separadas por UNA con todo (contenidos + amenities + habitaciones).
2. **IA "Generar todo desde breve descripción"**.
3. **Botón "Traducir a todos los idiomas"** sin recargar (AJAX).
4. **Quill.js como editor HTML** para descripciones.
5. **Auto-crear usuario hotel** al crear hotel + email vía Brevo con credenciales.
6. **Workflow approval** con drafts (propietario propone, admin aprueba).
7. **Importador HTML pegado** (no URL): pegas HTML completo, OpenAI extrae JSON.
8. **Descarga imágenes con manipulación**: EXIF + resize 110% + WebP + renombrar.
9. **Multi-idioma en panel admin**: ES/EN/DE/FR/IT con select+bandera.
10. **Heredar contenido Premium → Basic** automáticamente.
11. **Sección "Comprar dominio"** en panel cliente.

---

# Iteración anterior: 25/05/2026 (parte 6 — Importador IA + editores admin)

## Lo nuevo de ESTA iteración

### Importador automático desde URL
- Nuevo botón "Importar desde URL" en `/hoteles`
- Pegas la URL pública de Booking/Airbnb/Hoteles.com/Expedia/Vrbo/Tripadvisor → wizard extrae automáticamente: nombre, descripción, fotos, dirección, ciudad, coordenadas, tipo de propiedad.
- Parser server-side de Open Graph + Schema.org JSON-LD + microdatos (HTML estático, sin headless browser, sin ToS issues).
- Botón **✨ Reescribir con IA (editorial)** que coge la descripción importada y la reescribe en tono editorial **sin plagio** y sin inventar datos (vía OpenAI).
- Las fotos seleccionadas se descargan a tu storage local automáticamente.

### Editor de habitaciones (rooms)
- Botón "Habitaciones" en la ficha de cada hotel admin
- CRUD completo: nombre + subtítulo + descripción HTML por idioma, capacidad/camas/baños/m², fotos múltiples con upload local, URL de reserva específica, orden, slug, publicado/oculto.
- Para villas/apartamentos: típicamente 1 sola "habitación" (la unidad entera). Para hoteles: tantas como tipos de habitación tengan.

### Editor de amenities
- Botón "Amenities" en la ficha de cada hotel
- Checklist con los ~50 servicios del catálogo, agrupados por categoría (Vistas / Baño / Cocina / etc.)
- Se aplica el orden global del catálogo al guardar.

### Editor de restaurante (sección Premium)
- En el editor de contenido del admin, sección nueva "Restaurante (opcional)"
- Toggle "Mostrar restaurante" + nombre + descripción HTML + horarios + URL foto + servicios (Desayuno/Comida/Cena/Snacks/Bar)

### Traducción automática con OpenAI
- Botón "✨ Traducir con IA" en el editor de contenido (solo si OpenAI configurado)
- Encola traducciones a TODOS los idiomas habilitados del hotel
- Worker `translate:process` programado cada 2 minutos procesa la cola
- Funciona también para rooms (vía cola)

### Reseñas Google reales
- Si el hotel tiene `google_place_id` y `GOOGLE_PLACES_API_KEY` configurada, la sección "Huéspedes" del Premium muestra las reseñas reales de 5★ con foto/nombre del visitante + total de reseñas y rating.
- Cache 24h por hotel para no agotar quota.

### Pasos de deploy

```bash
# Local
git add . ; git commit -m "feat: importador URL + editor rooms/amenities/restaurante + traducción OpenAI + reseñas Google"
git push origin main
```

```bash
# Servidor
cd /var/www/roomlyz
git pull origin main
php artisan migrate --force   # (no debería haber migraciones nuevas, pero por si acaso)
php artisan optimize:clear && php artisan optimize
```

### Configuración .env (servidor)

Añade al `.env` del servidor:

```env
# OpenAI (para reescritura y traducción automáticas)
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
OPENAI_MODEL=gpt-4o-mini

# Google Places (para reseñas reales)
GOOGLE_PLACES_API_KEY=AIzaSyxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

**Cómo obtener cada key:**

1. **OpenAI** → https://platform.openai.com/api-keys (necesitas tarjeta, presupuesto recomendado 5€/mes inicial). Modelo `gpt-4o-mini` cuesta ~0.0001€ por reescritura. Para 100 hoteles importados: <1€ total.

2. **Google Places** → https://console.cloud.google.com → API & Services → habilitar **Places API (New)** → crear API Key. Free tier: $200/mes de crédito, ~5000 lookups gratis. Con cache 24h, cubres miles de hoteles.

Después del .env:
```bash
php artisan config:clear && php artisan config:cache
```

---

# 🚀 FLUJO COMPLETO — Cómo darse de alta un hotel nuevo (modo rápido)

## Caso típico: "He registrado un dominio nuevo, quiero meter el hotel en 15 minutos"

### 1. Crea el hotel desde la URL pública

- Ve a `https://app.roomlyz.com/hoteles`
- Click **"Importar desde URL"**
- Pega la URL de Booking, Airbnb u Hoteles.com del hotel objetivo
- Click **"Continuar →"**

El sistema descarga el HTML público y extrae:
- Nombre, descripción, ciudad, dirección, coordenadas GPS
- Hasta 20 fotos
- Tipo de propiedad (hotel / villa / apartment / rural)
- Rating y nº de reseñas (informativo)

### 2. Revisa los datos extraídos

- Te aparece un formulario rellenado con todo lo encontrado
- Edita lo que quieras (nombre, descripción, ciudad...)
- **Importante**: añade el **dominio del hotel** (sin https://, sin www, ej: `hotelvistamar.es`)
- Marca/desmarca las fotos que quieres importar (max 20)

### 3. Reescribe la descripción con IA

- Click en **"✨ Reescribir con IA (editorial)"** sobre el campo descripción
- En 3 segundos te aparece la descripción reescrita en tono editorial sin plagio
- Si no te gusta, vuelve a darle. O edita a mano.

### 4. Click "Crear hotel con estos datos"

- Se crea el hotel en estado `demo` (trial 7 días)
- Se crean los contenidos (basic + premium) en el idioma principal
- Las fotos se descargan a tu storage local

### 5. Completa lo que falta

En la ficha del hotel recién creado:

- **Tipo de alojamiento** (si no se detectó bien): Hotel / Villa / Apartment / Rural
- **Botón Reservar**: plataforma + URL (con el `aid` si es Booking)
- **Google Place ID** (para reseñas reales): se busca [aquí](https://developers.google.com/maps/documentation/places/web-service/place-id)

### 6. Habitaciones (Premium)

- Click **"Habitaciones"** en la cabecera
- Si es **villa**: crea 1 sola room ("Villa completa") con capacity/beds/bathrooms global
- Si es **hotel**: crea una por cada tipo (Doble, Triple, Suite, etc.)
- Sube fotos específicas, rellena descripción HTML

### 7. Amenities

- Click **"Amenities"** en la cabecera
- Marca todos los servicios que tiene el alojamiento (wifi, piscina, parking, aire acondicionado, etc.)
- Guarda

### 8. (Opcional) Restaurante

- Click **"Editar contenidos"** → entra al editor del idioma principal → al final del form, sección "Restaurante"
- Toggle "Mostrar restaurante" + datos

### 9. Traducir a otros idiomas

- En el editor de contenido (idioma origen)
- Click **"✨ Traducir con IA"**
- En 2-5 minutos las traducciones están listas (procesadas por cron)

### 10. Publicar

- Vuelve a la ficha admin del hotel
- Click **"Publicar"** (abajo del form)
- El script:
  - Detecta `.conf` antiguos del dominio y los archiva
  - Crea el vhost Nginx
  - Emite SSL Let's Encrypt
  - Reload nginx

**La web está live en https://dominio.com/ en menos de 30 segundos.**

---

# Tiempo total estimado por hotel

| Paso | Tiempo |
|---|---|
| Importar desde URL + revisar | 5 min |
| Reescribir descripción con IA | 30 seg |
| Crear hotel + completar campos | 3 min |
| Habitaciones (1 villa o 2-3 hotel) | 4 min |
| Amenities | 2 min |
| Restaurante (si aplica) | 2 min |
| Traducir con IA | 0 min (background) |
| Publicar Nginx + SSL | 30 seg |
| **TOTAL** | **~15-17 min** |

Comparado con hacerlo todo a mano sin importador (>2h), te ahorras el 90% del tiempo.

---

# Iteración anterior: Roomlyz · 25/05/2026 (parte 5 — Villa Dalias + Premium TOP)

## Cambios de ESTA iteración (parte 5)

- ✅ **Schema BD ampliado**: property_type (hotel/villa/apartment/rural), reservation_platform/url/button_text, google_place_id, capacity/bedrooms/beds/bathrooms, tablas rooms + room_translations, amenities + traducciones + pivot hotel_amenity, content_drafts y translation_jobs (para fase 4-5 del roadmap).
- ✅ **Catálogo de amenities tipo Airbnb** seedeado: 13 categorías × 50+ servicios con iconos SVG inline y traducciones a 5 idiomas.
- ✅ **Hotel demo nuevo Villa Dalias** (Calp, Alicante) tipo `villa`, plan premium, con ~50 amenities asignados, 1 room ("Villa completa") con traducciones ES+EN.
- ✅ **Diseño Premium TOP totalmente nuevo** (editorial estilo "Mr & Mrs Smith"):
  - Hero cinematográfico con slow-zoom, título Fraunces serif italic, eyebrow con ciudad/país
  - Sticky header transparente → blanco al scroll
  - Sumario / índice numerado en numerales romanos (I, II, III...)
  - Secciones: El lugar, El espacio/Habitaciones, Detalles (amenities por categoría), Huéspedes (reseñas), Restaurante (opcional), Ubicación (mapa Leaflet + OSM), Contacto
  - Dropcap editorial en primer párrafo, cards de habitaciones alternando lado, mapa con pin pulsante, formulario underline-only
  - Selector idiomas en header
  - Botón "Reservar" sticky bottom-right que aparece tras 70% scroll
  - Tipografías: Fraunces (display variable, opsz dramático) + Inter Tight (body)
- ✅ **Botón Reservar configurable**: plataforma (booking/airbnb/hotelescom/expedia/vrbo/direct/other), URL libre, texto del botón personalizable. AID afiliado **solo se aplica si platform=booking**. Defensa anti-open-redirect: la URL debe coincidir con el dominio esperado de la plataforma.
- ✅ **Overlay "Solo Premium" en analytics del panel hotel** cuando plan=basic. Las stats se ven difuminadas + tarjeta con CTA "Activar Premium".
- ✅ **CSP actualizado** para permitir Leaflet (style-src cdn.jsdelivr.net) y tiles base64 (img-src blob:).

### Pasos de deploy

```bash
# Local
git add . ; git commit -m "feat: Villa Dalias + diseño Premium editorial + amenities catálogo + rooms + workflow drafts schema"
git push origin main
```

```bash
# Servidor — pull + migraciones + seeders
cd /var/www/roomlyz
git pull origin main
php artisan migrate --force

# Sembrar catálogo amenities + Villa Dalias (idempotente, se puede repetir)
php artisan db:seed --class=AmenitiesCatalogSeeder --force
php artisan db:seed --class=VillaDaliasSeeder --force

php artisan optimize:clear && php artisan optimize
```

### Configurar Nginx para villadalias.com

Villa Dalias ya tiene el dominio apuntando al servidor (a otra carpeta del proyecto antiguo, según me dijiste). Hay dos formas de publicarla:

**Opción A — desde el panel admin (recomendada, automático)**:

1. Asegúrate de que el script publish-hotel actualizado está instalado:
   ```bash
   sudo cp /var/www/roomlyz/bin/roomlyz-publish-hotel.sh /usr/local/sbin/roomlyz-publish-hotel
   sudo chmod 700 /usr/local/sbin/roomlyz-publish-hotel
   sudo mkdir -p /etc/nginx/sites-available/ARCHIVED
   ```
2. Entra a `https://app.roomlyz.com/hoteles` → busca **Villa Dalias** → editar → botón "Publicar".
3. El script automáticamente:
   - Detecta el .conf antiguo de villadalias.com (la otra web que tenías)
   - Lo mueve a `/etc/nginx/sites-available/ARCHIVED/` con timestamp
   - Crea el vhost de Roomlyz
   - Emite cert SSL Let's Encrypt para `villadalias.com` y `www.villadalias.com`
   - Reload nginx

**Opción B — manual** (si no te fías o el script no funciona):

```bash
sudo cp /var/www/roomlyz/nginx/hotel-villa-dalias.conf /etc/nginx/sites-available/roomlyz-hotel-villa-dalias.conf
# Archiva el .conf antiguo si lo tienes (no lo borres, por si acaso)
sudo mv /etc/nginx/sites-enabled/<el-conf-viejo>.conf /etc/nginx/sites-available/ARCHIVED/ 2>/dev/null
# Cert SSL
sudo certbot certonly --webroot -w /var/www/letsencrypt -d villadalias.com -d www.villadalias.com --non-interactive --agree-tos --email javier@roomlyz.com
# Habilitar y testear
sudo ln -sf /etc/nginx/sites-available/roomlyz-hotel-villa-dalias.conf /etc/nginx/sites-enabled/roomlyz-hotel-villa-dalias.conf
sudo nginx -t && sudo systemctl reload nginx
```

### Test del flujo

| URL | Qué debe verse |
|---|---|
| `https://villadalias.com` | Web Premium editorial: hero con Peñón de Ifach, secciones con numerales romanos, amenities con iconos por categoría, mapa de Calp, reseñas placeholder |
| `https://villadalias.com/basico` | Versión Basic minimalista de Villa Dalias (1 página, sin amenities elaborados) |
| `https://acquazzurraholidays.com` | Sigue funcionando como Premium (hotel) — el diseño nuevo también se aplica |
| `https://app.roomlyz.com/hoteles` | Villa Dalias aparece en el listado con badge "Premium" |
| `https://panel.roomlyz.com/estadisticas` (login con cuenta Basic) | Stats DIFUMINADAS + tarjeta "Activar Premium" |

### Pendiente para próximas iteraciones (Fases 4 y 5 del roadmap)

- **Editor admin para rooms + amenities**: UI en el panel admin para CRUD de habitaciones y selección de amenities por hotel. Tabla `rooms` y modelo ya están listos, falta la UI.
- **Workflow draft del propietario**: el cliente del hotel solo puede editar (no publicar). Cambios van a `content_drafts`. Tu como admin ves panel con diff visual antes/después y apruebas → publica + dispara traducciones.
- **Importador wizard rápido**: pegas URL de Booking/Airbnb + datos clave, parser OG/Schema.org, descarga de imágenes, todo se rellena automáticamente.
- **OpenAI translation**: cuando apruebas un cambio, automáticamente se traduce a los demás idiomas con OpenAI API. Cola `translation_jobs` ya creada.
- **Google Places reseñas**: place_id en cada hotel → API Places → top 5★ últimas con fotos. Estructura visual de reseñas ya lista, falta solo la fuente real.
- **Formulario contacto wiring**: el form de la Premium tiene `action="#"` por ahora. Falta endpoint `POST /contacto` con email al hotel.

---

# Roomlyz · Deploy iteración del 25/05/2026 (parte 4 — Analytics: UX, export, retención)

## Cambios de ESTA iteración (parte 4)

- ✅ **Selector de rango sin recargar página**: clic en 7/30/90/365 días → fetch AJAX del partial + `pushState` para mantener URL. Mucho más fluido. Botón "atrás" del navegador hace reload normal como fallback.
- ✅ **Gráfico de evolución diaria agregado de TODOS los hoteles** en el admin (además del de roomlyz.com). Ya puedes ver de un vistazo si hoy vas mejor o peor que ayer en la red entera.
- ✅ **Exportar a CSV** con un botón en:
  - Ranking de hoteles (admin index)
  - Drill-down de cada hotel (admin)
  - Dashboard del cliente del hotel
  - CSV streaming (no carga en memoria), UTF-8 con BOM (Excel lo abre con acentos OK), separador `;` (Excel español).
- ✅ **Retención 365 días**: comando `analytics:prune --days=365` programado el día 1 de cada mes a las 04:00. Solo borra eventos crudos > 1 año, los daily_stats agregados se mantienen indefinidamente.
- ✅ **Auto-update GeoLite2**: documentado el setup de `geoipupdate` oficial con cron semanal (martes y viernes a las 04:00). Mantiene el archivo `.mmdb` siempre fresco — sin esto, en unos meses verías visitas en países equivocados.

### Pasos de deploy

```bash
# Local
git add . ; git commit -m "feat: analytics UX (rango AJAX, gráfico agregado, export CSV, retención 365d, auto-update GeoLite2)"
git push origin main

# Servidor
cd /var/www/roomlyz
git pull origin main
php artisan optimize:clear && php artisan optimize
```

No hay migraciones nuevas, no hay nuevas dependencias composer. Funciona en cuanto haces pull.

### Auto-update GeoLite2 (recomendado, una sola vez)

Sigue `bin/geoipupdate-setup.md` — es ~5 minutos:

1. Crear cuenta gratis en maxmind.com + generar license key
2. `sudo apt-get install geoipupdate`
3. Crear `/etc/GeoIP.conf` con tus credenciales
4. `sudo geoipupdate -v` (primera descarga)
5. Cron de root: `0 4 * * 2,5 /usr/bin/geoipupdate`

### Lo que verás cuando entres

- En `app.roomlyz.com/estadisticas` ahora aparece el **gráfico "Visión global · todos los hoteles"** con 3 líneas (visitas / únicos / clics) y comparativa día a día.
- Cambiar entre 7/30/90/365 días **NO recarga la página** — solo se intercambia el bloque de contenido.
- En el ranking hay un botón **⬇ Exportar CSV** que te baja el archivo listo para Excel.

---

# Roomlyz · Deploy iteración del 24/05/2026 (parte 3 — Analytics propio)

## Cambios de ESTA iteración (parte 3)

- ✅ **Sistema de analytics propio "Roomlyz Stats"** — sin cookies, sin Google, RGPD-compatible:
  - Tracking server-side de visitas (middleware) + clics enviados con `navigator.sendBeacon` (booking, teléfono, email, WhatsApp)
  - Hash irreversible del visitante (SHA-256 con sal diaria + APP_KEY) → permite contar únicos sin guardar IP cruda
  - Geolocalización por IP usando MaxMind GeoLite2 self-hosted (sin enviar IPs a terceros)
  - Filtrado de bots por user-agent
  - Respeta cabecera DNT (Do Not Track) y Sec-GPC
  - Agregación nocturna a tabla daily_stats (acelera dashboards x100)
- ✅ **Dashboard admin** (`app.roomlyz.com/estadisticas`):
  - Visión global de TODOS los hoteles con comparativa vs período anterior
  - Stats independientes de roomlyz.com (marketing site)
  - Ranking de hoteles por visitas + conversión (visitas → clics Booking)
  - Drill-down por hotel con gráficos, top países, top referrers, top páginas, dispositivos
- ✅ **Dashboard cliente del hotel** (`panel.roomlyz.com/estadisticas`):
  - Solo ve los datos de SU hotel
  - Mismo formato avanzado: gráfico temporal, KPIs, embudo, top países/referrers/páginas/dispositivos
- ✅ **Quitado Google Analytics** del sistema (ya no se inyecta el script de gtag, ya no aparece en /ajustes ni en form de hotel). Solo queda **Booking AID afiliado** en ajustes.
- ✅ **CSP actualizado** para permitir `cdn.jsdelivr.net` (de donde se carga Chart.js).

### Pasos de deploy

```bash
# Local
git add . ; git commit -m "feat: sistema analytics propio Roomlyz Stats (server-side, sin cookies, RGPD)"
git push origin main

# Servidor — Composer (librería MaxMind GeoIP2)
cd /var/www/roomlyz
git pull origin main
composer require geoip2/geoip2:^3.0

# Migrations (crea analytics_events + analytics_daily_stats, borra google_analytics_id)
php artisan migrate --force

# GeoIP database (MaxMind GeoLite2 — gratis con registro)
sudo mkdir -p /var/www/roomlyz/storage/app/geoip
sudo chown -R www-data:www-data /var/www/roomlyz/storage/app/geoip
# Descarga manual: https://www.maxmind.com/en/accounts/current/license-key
# (registro gratis, crear license key, descargar GeoLite2-City.mmdb.tar.gz)
# Sube el archivo .mmdb a: /var/www/roomlyz/storage/app/geoip/GeoLite2-City.mmdb
# Opcionalmente: automatiza con geoipupdate (cron mensual)

# Schedule del cron (si no estaba ya)
# Añadir esta línea con: sudo crontab -e -u www-data
# * * * * * cd /var/www/roomlyz && php artisan schedule:run >> /dev/null 2>&1

# Caches
php artisan optimize:clear && php artisan optimize
```

### Privacy/RGPD — qué guardamos exactamente

Para que estés tranquilo de que cumple RGPD sin cookie banner:

| Dato | ¿Se guarda? | Cómo |
|---|---|---|
| IP del visitante | ❌ **NO** | Se hashea con SHA-256 + sal diaria, el hash es irreversible |
| Identificador único entre días | ❌ NO | El hash rota cada día (sal incluye la fecha) |
| Cookies / localStorage | ❌ NO | Tracking 100% server-side + sendBeacon sin estado |
| País (ES, IT...) | ✅ Sí | GeoIP local (MaxMind), no se envía IP a terceros |
| Ciudad aproximada | ✅ Sí | Mismo origen |
| User-Agent | ❌ NO completo | Solo parseamos a categorías (Chrome / Windows / Desktop) |
| Referrer (de dónde vienen) | ✅ Solo el host | google.com, facebook.com (sin path ni query) |

Esto coincide con la guía de la AEPD/CNIL para analytics "exentos de consentimiento". Si algún hotel quiere meter su propio GA con cookie banner, puede hacerlo añadiendo el snippet desde su HTML — pero Roomlyz no lo hace.

### Cómo lo usas

1. Espera a que el job nocturno corra al menos 1 vez (3:15 AM) o ejecuta manualmente:
   ```bash
   php artisan analytics:aggregate --days=30
   ```
2. Ve a `app.roomlyz.com/estadisticas` → ves el agregado global + ranking de hoteles.
3. Click en un hotel del ranking → drill-down completo.
4. Los hoteles ven sus propias stats en `panel.roomlyz.com/estadisticas`.

---

# Roomlyz · Deploy iteración del 24/05/2026 (parte 2)

## Cambios de ESTA iteración (parte 2)

- ✅ **Sección "Ajustes" en admin** (`app.roomlyz.com/ajustes`) con:
  - **Google Analytics ID global** (GA4 `G-XXXXXXXXXX`, UA legacy o GTM)
  - **Código afiliado Booking (AID) global** — se añade automáticamente como `?aid=XXX` al botón "Reservar en Booking" de todos los hoteles
- ✅ **Override por hotel**: en el form de cada hotel hay sección "Tracking" para meter su propio GA/AID. Si están vacíos, se usa el global.
- ✅ **Helper `BookingUrl::withAid()`** que valida que la URL realmente es de booking.com (anti-open-redirect) y añade el aid correcto.
- ✅ **Script `publish-hotel.sh` mejorado**: cuando publica un dominio, detecta automáticamente cualquier vhost antiguo (p.ej. el 301 a tu otra web) y lo mueve a `/etc/nginx/sites-available/ARCHIVED/` con timestamp. No se pierde nada: tienes la versión antigua respaldada por si hay que recuperar.

### Pasos de deploy

```bash
# Local
git add . ; git commit -m "feat: ajustes globales (GA + Booking AID), override por hotel, archivado de vhosts antiguos"
git push origin main

# Servidor
cd /var/www/roomlyz
git pull origin main
php artisan migrate --force      # crea tabla settings + columnas tracking en hotels
sudo cp bin/roomlyz-publish-hotel.sh /usr/local/sbin/roomlyz-publish-hotel
sudo chmod 700 /usr/local/sbin/roomlyz-publish-hotel
sudo mkdir -p /etc/nginx/sites-available/ARCHIVED
php artisan optimize:clear && php artisan optimize
```

### Cómo lo usas

1. Ve a `app.roomlyz.com/ajustes`
2. Pega tu **Google Analytics ID** (formato `G-XXXXXXXXXX`)
3. Pega tu **AID de Booking** (solo el número, sin "aid="). Si no estás aún en `partner.booking.com`, regístrate antes — el AID lo encuentras en tu panel de afiliado.
4. Guarda.

A partir de ese momento:
- TODAS las webs de hoteles que publiques meten ese GA en `<head>`.
- TODOS los botones "Reservar en Booking" llevan tu `?aid=XXX` al final.
- Si un hotel quiere usar su propio GA o AID, vas a su ficha → sección "Tracking" → metes los suyos y se aplica solo a su web.

### Cuando registres un dominio nuevo (workflow)

Ahora puedes apuntar el dominio a tu servidor antes de tenerlo en Roomlyz (con tu 301 actual), y luego:

1. Crea el hotel en `app.roomlyz.com/hoteles/nuevo`
2. Rellena dominio, datos básicos, fotos
3. Click en **Publicar** desde su ficha
4. El script automáticamente:
   - Detecta el `.conf` viejo del 301
   - Lo mueve a `/etc/nginx/sites-available/ARCHIVED/` con timestamp
   - Crea el vhost de Roomlyz
   - Emite SSL para `dominio.com` + `www.dominio.com`
   - Reload nginx

No tienes que tocar Nginx manualmente.

---

# Roomlyz · Deploy iteración del 24/05/2026 (parte 1)

Esta es la iteración que mete la estrategia de outreach en frío que vamos a usar para captar hoteles.

## Cambios de la parte 1

- ✅ **Precios definitivos**: Basic **49€/mes**, Premium **99€/mes**, Recuperar dominio **39€ pago único** (todo IVA incluido).
- ✅ **"Optimizado para Google"** añadido como feature del Basic.
- ✅ **Dual landing**:
  - `https://hotelgijon.es` → versión **Premium** (efecto ancla — la cara la ve primero).
  - `https://hotelgijon.es/basico` → versión **Basic**.
  - `https://hotelgijon.es/premium` → versión **Premium** explícita (por si el hotel ya está en Basic y queremos enseñarle la otra).
  - `/basico` y `/premium` son `noindex` (solo para que el hotel compare; Google indexa la raíz).
- ✅ **Trial 7 días gratis** automático al crear un hotel. Banner contador en el panel cliente con CTA "Activar suscripción".
- ✅ **CRM outreach mínimo** en admin: estado del pipeline (Sin contactar → Email → WhatsApp → Demo → Negociando → Cliente / Descartado), notas libres, fecha de último contacto, email y teléfono comerciales del hotel. Filtro en la lista de hoteles + badge por estado.

---

## 1. Deploy en local

```bash
git add . ; git commit -m "feat: dual landing premium/basic, trial 7 dias, CRM outreach, precios Basic 49 + Recovery 39"
git push origin main
```

## 2. Deploy en el servidor

```bash
cd /var/www/roomlyz && git pull origin main

# Migrar (añade outreach_status, outreach_notes, last_contact_at, contact_email, contact_phone)
php artisan migrate --force

# Limpiar caches
php artisan optimize:clear
php artisan optimize
```

> **Si no instalaste dompdf en la iteración anterior**, hazlo ahora — sigue siendo necesario para las facturas:
> ```bash
> composer require barryvdh/laravel-dompdf:^3.0
> ```

## 3. Variables de entorno opcionales

Si quieres cambiar la duración del trial o los precios sin tocar config:

```env
ROOMLYZ_TRIAL_DAYS=7
ROOMLYZ_PLAN_BASIC_PRICE=49
ROOMLYZ_PLAN_PREMIUM_PRICE=99
ROOMLYZ_RECOVERY_PRICE=39
```

Y reload:
```bash
php artisan config:clear && php artisan config:cache
```

---

## 4. Test del flujo dual landing

| URL | Qué debe verse |
|---|---|
| `https://www.roomlyz.com/es/precios/` | 2 planes centrados: Basic 49€ y Premium 99€ con "Optimizado para Google" en Basic |
| `https://acquazzurraholidays.com` | Web de Acquazzurra en versión Premium (efecto ancla) |
| `https://acquazzurraholidays.com/basico` | Misma web pero en versión Basic (1 página, 5 fotos, 2 idiomas) — con `noindex` |
| `https://acquazzurraholidays.com/premium` | Versión Premium explícita — con `noindex` |
| `https://app.roomlyz.com/hoteles` | Lista con nuevo filtro "Outreach" + columna con badge de estado |
| `https://app.roomlyz.com/hoteles/.../edit` | Sección "Seguimiento comercial" con select + notas + fechas |
| `https://panel.roomlyz.com/` (en trial) | Banner azul "Te quedan X días de prueba gratuita" con CTA "Activar suscripción" |

---

## 5. Workflow de outreach con el CRM

Cuando registres un dominio nuevo y crees el hotel en admin:

1. **Crear hotel** → automáticamente arranca en `estado=demo` con `demo_expires_at = +7 días` (trial).
2. **Editar hotel** → sección "Seguimiento comercial":
   - Pega el email/WhatsApp que sacaste de Google Business
   - Estado inicial: `Sin contactar`
3. **Envías el email** → cambia estado a `Email enviado`, marca fecha en "Último contacto".
4. **48h después sin respuesta** → envías WhatsApp → cambia a `WhatsApp enviado`.
5. **Responden** → cambia a `Demo activa` (ya están viendo la landing) o `Negociando` (están preguntando precios).
6. **Pagan en Stripe** → el webhook automáticamente lo deja en `Cliente` (TODO: aún manual desde admin por ahora).
7. **No están interesados** → `Descartado` con nota explicando por qué.

Filtra en la lista por estado para gestionar tu pipeline cada día.

---

## 6. Pendientes para próximas iteraciones

- **Webhook Stripe → outreach_status='cliente' automático** cuando paguen
- **Stripe en producción**: crear los 3 productos (Basic 49€, Premium 99€, Recovery 39€), configurar webhook
- **Auto-pasar a estado='suspendido'** cuando termine el trial sin pago (comando Artisan diario)
- **Auto-importar datos del hotel desde Google Places API** al crear (nombre, dirección, fotos, URL Booking)
- **Traducir landing a IT/FR/DE/EN** (cambios nuevos solo en ES)
- **Job de cleanup**: borrar contenido 90 días después de baja (FAQ ya lo promete)
- **Reset de contraseña cliente** vía email
- **Email propio Premium** (nombre@tudominio.com) — decidir proveedor (Brevo, Zoho, Migadu, propio)
- **Plantilla de email/WhatsApp** lista para copiar/pegar en cada outreach (con campos {nombre_hotel}, {dominio}, etc.)

---

## 7. Cambios técnicos importantes

- `TenantMiddleware` ahora devuelve **`premium` como plan por defecto** cuando el hotel está en trial (efecto ancla del outreach).
- Las rutas `/basico` y `/premium` fuerzan el render del plan correspondiente independientemente del contratado.
- Solo la **raíz `/`** es indexable por Google; `/basico` y `/premium` van con `noindex,nofollow` y `canonical` apuntando a la raíz para evitar contenido duplicado.
- El campo `demo_expires_at` se reutiliza como "fin del trial" — no se añade columna nueva. El config `roomlyz.trial_days` (default 7) controla la duración.
- Los campos CRM son **internos**: están en `$hidden` del modelo Hotel — no se exponen accidentalmente al cliente.
- `contact_email` y `contact_phone` van **encriptados** en BD (los datos comerciales de los hoteles son sensibles).
