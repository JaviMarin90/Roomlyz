# Roomlyz · Deploy iteración del 24/05/2026

Esta es la iteración que mete la estrategia de outreach en frío que vamos a usar para captar hoteles.

## Cambios de esta iteración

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
