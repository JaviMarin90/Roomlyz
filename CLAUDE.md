# 🏨 Roomlyz — Contexto del proyecto

Este archivo lo lee Claude al abrir el repo para entender de qué va el producto sin tener que reconstruir todo desde cero. Léelo entero **antes** de tocar nada.

---

## 1. Qué es Roomlyz

SaaS multi-tenant en Laravel 11 que vende **webs profesionales para alojamientos** (hoteles, villas, apartamentos, casas rurales). El cliente contrata un plan, sube sus contenidos desde un panel y su web sale publicada en su propio dominio con SEO multi-idioma, sin tener que tocar código.

- **Dueño / admin:** Javier Marín (Javi). Es el único superadmin.
- **Marca pública:** [roomlyz.com](https://roomlyz.com)
- **Lo que vende:**
  - **Basic** — landing de una sola página, multi-idioma limitado, sin estadísticas, sin habitaciones detalladas.
  - **Premium** — web multi-página (Home, La casa, Restauración, Contacto), 7 idiomas con traducción automática, habitaciones detalladas, galería 100 fotos, estadísticas, sub-cabecera con redes sociales.
  - **Demo** — periodo de prueba con la web premium publicada como "ancla" para que el outreach frío decida pagar.

---

## 2. Reglas del usuario (Javi) — **respetar siempre**

- **Habla siempre en español.** Sin excepción.
- **Explica paso a paso** como si no supiera del tema. Dile qué archivo, qué línea, qué tiene que hacer él a continuación.
- Sé **conciso y directo**, sin saludos ni despedidas ni rellenos.
- Antes de proponer una solución, **explica brevemente el plan** (2-3 líneas) — qué vas a hacer y por qué.
- Si algo no queda claro, **pregunta antes de empezar**. Nunca asumas.
- **Edita, no reescribas.** Modifica solo las líneas necesarias. Nunca sobreescribas un archivo sin haberlo leído antes.
- **Código limpio:** nada de funciones sin usar, comentarios obvios, imports innecesarios. Cada línea con propósito.
- **Variables y funciones en inglés**, **comentarios en español**.
- **Seguridad es prioridad #1:**
  - API keys SOLO en `.env`. Nunca en el código fuente.
  - SQL siempre con prepared statements (Eloquent ya lo hace).
  - Nunca loguear datos sensibles (passwords, tokens, datos personales).
  - HTTPS forzado, autenticación con expiración + brute force protection.

### Commits

- Mensaje en español, sin acentos en el subject (pero sí en el body).
- **Siempre terminar con:**
  ```
  Co-Authored-By: Claude Opus 4.7 (1M context) <noreply@anthropic.com>
  ```
- Usar heredoc `git commit -F-` para multilínea, **sin comillas dobles internas** (Windows PowerShell se vuelve loco).
- Push a `main` autorizado (no hay ramas de feature en este flujo).

### Despliegue

Tras cada commit relevante explicar a Javi exactamente qué tiene que ejecutar:
```powershell
cd /var/www/roomlyz/
git pull origin main
php artisan migrate          # si hay migración
php artisan optimize:clear
php artisan view:clear       # si tocaste blades
sudo systemctl reload php8.3-fpm
```

---

## 3. Arquitectura — multi-tenant por host

Una sola instalación de Laravel sirve **tres tipos de hosts**:

| Host | Routes file | Función |
|------|------------|---------|
| `app.roomlyz.com` | `routes/admin.php` | Panel superadmin (Javi) |
| `panel.roomlyz.com` | `routes/panel.php` | Panel del propietario del hotel |
| dominios externos del hotel | `routes/tenant.php` | Webs públicas (basic y premium) |

El **orden de carga importa** (`bootstrap/app.php`): admin y panel ANTES que tenant, porque tenant captura cualquier dominio.

### Resolución de tenant

`app/Http/Middleware/TenantMiddleware.php` resuelve el hotel a partir del host:
- Normaliza `www.X` → `X`.
- Busca por `dominio_custom` o `dominio_demo`.
- Cachea el resultado 60s. **El modelo Hotel invalida ese caché automáticamente** en cualquier `updated/saved/deleted` para que los cambios del admin se reflejen al instante en el dominio público.
- Aborta 410 si la demo expiró o el estado es `suspendido`/`inactivo` (salvo redirect 301 con `expired_redirect_url`).
- Excepción: si `estado_set_by_admin = true` (Javi forzó "Activo" sin plan, p. ej. para webs gratuitas de sorteos), **se ignora la expiración automática**.

### Planes y rutas tenant

- `/` → renderiza según `hotel->plan_activo`:
  - `basic` → web basic
  - `premium` o `none` (demo) → web premium (efecto ancla)
- `/basic` → preview de la basic solo si plan_activo es `none` (404 si ya es basic/premium).
- `/premium/*` → preview de la premium solo si plan_activo es `basic`. Las URLs internas mantienen el prefijo `/premium` para que el cliente no se "salga" del preview.
- `/{locale}/...` → idioma forzado en URL. El idioma por defecto del hotel va sin prefijo (canonical SEO).
- `/{contact|la-casa|restauracion|aviso-legal|privacidad|cookies}` → cuelgan de la raíz. Los slugs (excepto las legales) están traducidos por idioma vía `TenantUrl::CONTACT_SLUGS` etc.

---

## 4. Modelos clave

| Modelo | Tabla | Notas |
|--------|-------|-------|
| `Hotel` | `hotels` | UUID como `routeKey`. Tiene `plan_activo`, `estado`, `idioma_default`, `languages_enabled` (array), `pending_gallery` (buffer galería sin aprobar), `estado_set_by_admin`. |
| `HotelContent` | `hotel_contents` | Una fila por **(hotel, plan, idioma)**. Contiene textos editoriales, galería, items de entorno/restauración/habitaciones, reviews. Campos array clave: `entorno_items`, `restauracion_items`, `rooms_items`, `reviews`, `galeria_fotos`. |
| `Room` + `RoomTranslation` | `rooms`, `room_translations` | Modelo legacy. **NO se usa desde el cliente** — el editor del cliente usa `hotel_content.rooms_items`. Solo está aquí para compat. |
| `User` | `users` | Propietario del hotel. Login en `panel.roomlyz.com`. Tiene `idioma_panel` (es/en/de/fr/it). |
| `Admin` | `admins` | Solo Javi. Login en `app.roomlyz.com`. |
| `ContentDraft` | `content_drafts` | Cambios propuestos por el cliente desde "Mi web", pendientes de aprobación de Javi. Tipos: `hotel_content`, `hotel`, `hotel_gallery`, `hotel_amenities`, `hotel_restaurant`, `room`. |
| `Subscription` | `subscriptions` | Stripe es la fuente de verdad. Webhooks sincronizan `plan_activo` y `estado`. |
| `Invoice` | `invoices` | PDF generado con `InvoiceService`. Régimen IVA: `es_iva`, `eu_reverse`, `eu_no_vat`, `export`. |
| `Setting` | `settings` | Clave/valor para datos fiscales del emisor (configurables desde `/ajustes`). |

---

## 5. Flujo "Mi web" del cliente — **draft + aprobación**

El cliente edita su web desde `panel.roomlyz.com/mi-web`. **Nada se publica al instante.**

1. Cliente envía cambios → controlador `ClientWebEditorController::save` crea un `ContentDraft` por cada bloque (hotel_content, hotel, hotel_gallery, room…).
2. `ContentDraft::booted::created` dispara `DraftService::notifyAdminNewDraft` → email a Javi (Mailable `DraftPendingAdminMail`).
3. Javi entra en `app.roomlyz.com/cambios-pendientes` y ve los drafts **agrupados por hotel**. Puede aprobar uno por uno o "✓ Aprobar todo" del hotel completo.
4. Aprobar → `DraftService::approve` aplica el cambio según `subject_type`. Si era hotel_content en idioma default, dispara la **cola de traducción automática** a los demás idiomas.
5. Owner recibe email (Mailable `DraftDecisionOwnerMail`) en su idioma de panel.

Endpoints AJAX del editor cliente:
- `POST /mi-web/galeria/subir` — sube foto a `hotels.pending_gallery` (buffer hasta aprobación).
- `DELETE /mi-web/galeria` — quita del buffer.
- `POST /mi-web/galeria/orden` — reordena.
- `POST /mi-web/foto/subir` — upload genérico para fotos de items (entorno/restauración/habitaciones). Devuelve `{path, url}`.

---

## 6. Stripe (billing)

- Stripe es la **fuente de verdad** del estado de suscripción y del plan.
- Webhooks en `app/Http/Controllers/StripeWebhookController.php`: `checkout.session.completed`, `customer.subscription.created/updated/deleted`, `invoice.payment_succeeded/failed`.
- Cuando webhook recibe sub activa → `hotel.plan_activo = basic|premium`, `hotel.estado = activo`.
- Mensual (29€/49€) y Anual (299€/499€) — toggle en `/precios` y en el panel cliente.
- Customer Portal: **CSP form-action** debe permitir `billing.stripe.com` además de `checkout.stripe.com` (ver `config/security.php`).

---

## 7. Páginas legales públicas

`/aviso-legal/`, `/privacidad/`, `/cookies/` en raíz del dominio del hotel. Idiomas:

- **Premium / Demo:** los 7 idiomas (es/en/it/fr/de/nl/pt).
- **Basic:** solo los `languages_enabled` del hotel.

Textos en `lang/{locale}/legal.php` con placeholders `:hotel`, `:domain`, `:email`, `:vat`, `:address`, `:year`. Si no hay dato, se sustituye por `[información no disponible]` (en el idioma).

Las vistas usan **los mismos partials de header y footer que el resto de la web del hotel** (`public.premium.partials.header/footer` o `public.basic.partials.header/footer`). Para Javi es importante: no debe parecer que se sale de la web.

---

## 8. Sistema de emails

- SMTP por **Brevo**. `MAIL_SCHEME` válido en Laravel 11 es `smtp` o `smtps` (NO `tls`).
- Diagnóstico en `/ajustes/email` (admin) con prueba de envío.
- Layout común: `resources/views/emails/_layout.blade.php` (responsive + dark mode).
- Mailables clave: `InvoicePaidMail`, `PaymentFailedMail`, `SubscriptionCanceledMail`, `DraftPendingAdminMail`, `DraftDecisionOwnerMail`, `DomainPublishedMail`, `OwnerCredentialsMail`, `TicketOpenedAdminMail`, `TicketRepliedOwnerMail`, `TrialReminderMail`, `ContactFormMail`, `PasswordChangedMail`.

---

## 9. CSP (Content Security Policy) — **ojo con esto**

`SecurityHeadersMiddleware` aplica CSP con nonce. Implica:

- **Inline handlers (`onclick="..."`, `onchange="..."`, `onsubmit="..."`) están bloqueados silenciosamente** (sin error en consola si no se mira). Si pones un `onclick` inline en un blade nuevo y "no pasa nada al hacer click", **es esto**.
- Solución: usar `<script @nonce>` con `addEventListener`.
- form-action debe incluir `checkout.stripe.com` Y `billing.stripe.com`.

### Trampa de Blade que ya nos comimos

**`@media (...)` dentro de `<style>` en un blade rompe la compilación** con `unexpected token endif`. Hay que escapar como `@@media`. Lo mismo con cualquier `@palabra(...)` que pueda parecer directiva Blade pero no lo sea. **Escapa siempre con `@@`.**

---

## 10. Estado del backend al cierre de la sesión anterior

Todo terminado y desplegado. El usuario considera el backend "perfecto":

✅ Sistema de emails completo con Brevo y plantillas multidioma
✅ Stripe en modo LIVE con sub mensual/anual, Customer Portal
✅ Facturas con datos fiscales editables desde Settings
✅ Cancelaciones, conversiones, MRR en dashboard admin
✅ Editor cliente "Mi web" con workflow de drafts (galería upload, drag&drop, repeaters de entorno/restauración/habitaciones leyendo los mismos campos del admin)
✅ Aprobaciones agrupadas por hotel + "Aprobar todo"
✅ Preview `/premium/` con prefijo en TODAS las URLs internas
✅ Hotel admin override (`estado_set_by_admin`) para webs gratis de por vida
✅ Páginas legales en 7 idiomas con placeholders del hotel, header y footer reales según plan
✅ Panel cliente traducido a es/en/de/fr/it (+ nl/pt parciales)
✅ Selector de idioma en sidebar del panel cliente
✅ Editor WYSIWYG para descripción (toolbar con B/I/U/H2/H3/listas/enlace)
✅ Pestaña Idioma con custom dropdown + tarjetas-checkbox por idioma
✅ Responsive del editor (footer fixed en <900px, sidebar hamburguesa)
✅ Vista admin de drafts rediseñada (cards comparativas Antes/Después)
✅ Truncado defensivo de traducciones largas (no más errores 422 al guardar)

---

## 11. Lo que viene ahora (próxima sesión)

**Frontend completo de `roomlyz.com`** — la web pública de Roomlyz, desde cero.

NO confundir con las webs de los hoteles (eso ya está). Esto es la **landing comercial** que vende el producto a propietarios de alojamientos.

Aún no se ha empezado. La próxima sesión arrancará por aquí. Pregúntale a Javi qué secciones quiere, qué tono, qué referencias visuales, en cuántos idiomas.

---

## 12. Stack y comandos útiles

- **Laravel 11** + **PHP 8.3** + **MySQL** + **Brevo SMTP** + **Stripe** + **OpenAI** (traducción automática).
- Hosting: VPS Ubuntu, nginx + php-fpm.
- Frontend público actual: HTML/CSS/JS vanilla, fuentes Montserrat + Playfair Display.
- Panel admin/cliente: Blade + CSS custom (`public/css/admin.css` y `public/css/base.css`).

Comandos útiles del proyecto:
```bash
php artisan trial:expire          # cron que suspende demos vencidas
php artisan translations:process  # procesa cola de traducción
php artisan tinker
```

---

## 13. Cosas que NO hay que hacer

- **No tocar las webs públicas de los hoteles** sin avisar — son lo que ven sus huéspedes y se rompe el SEO si cambias slugs.
- **No cambiar slugs de las legales** (`aviso-legal`, `privacidad`, `cookies`) — están indexados.
- **No quitar el `Co-Authored-By`** en commits.
- **No hacer push** si Javi no lo ha autorizado o el cambio no está terminado.
- **No usar inline event handlers** en blades nuevos (CSP los bloquea).
- **No olvidar escapar `@@media`** y similares en CSS dentro de `<style>` en blades.
