# Roomlyz · Deploy iteración del 22/05/2026

Cambios grandes desde la última iteración:

- ✅ **Standard → Premium**: el plan se llama Premium ahora (39€ Basic / 99€ Premium, **IVA incluido**)
- ✅ **Sin subdominios**: la web del hotel se sirve desde el dominio raíz (tudominio.com), no desde basic./premium.
- ✅ **Features redefinidas**:
  - Basic 39€: 1 página, 5 fotos, 2 idiomas a elegir, botón Booking, contacto
  - Premium 99€: multipágina, 5 idiomas, galería ilimitada, mapa, formulario, SEO, schema markup, email propio
- ✅ **Pricing centrado** en la landing (antes salía a la izquierda)
- ✅ **Plan "Recuperar dominio" 59€**: pago único, NO en pricing público, solo aparece en hoteles marcados por el admin con `recovery_offer_enabled`. Copy honesto explicando el cobro.
- ✅ **Panel cliente más intuitivo**: tarjetas por idioma con banderas SVG (sin matriz plan×idioma confusa), wizard inicial para elegir idiomas en Basic, upsell sutil a Premium.
- ✅ **Sistema de facturación PDF propio**:
  - Modelo `Invoice` con número correlativo legal (RYZ-2026-00001)
  - Cálculo IVA por régimen fiscal: ES (21% incluido) / UE con VIES válido (exento art.25 LIVA) / UE sin VIES / Export (exento art.21 LIVA)
  - Validación automática contra VIES vía REST (no requiere SOAP)
  - PDF generado con dompdf
  - Listado y descarga desde panel cliente
  - Sincronización automática de datos de facturación desde Stripe Customer
- ✅ **FAQ actualizada**: si te das de baja, el contenido se guarda 90 días por si vuelves; pasados 3 meses se elimina

---

## 1. Deploy en local

```bash
git add . ; git commit -m "feat: 2 planes definitivos (Basic 39 + Premium 99 IVA incl), sin subdominios, recuperar dominio 59, facturacion PDF propia con IVA-VIES, panel cliente intuitivo" ; git push origin main
```

## 2. Deploy en el servidor

```bash
cd /var/www/roomlyz && git pull origin main

# Instalar nuevas dependencias (dompdf para facturas + Stripe ya instalado)
composer require barryvdh/laravel-dompdf:^3.0

# Migrar BD (renombra standard→premium + añade campos billing + crea invoices)
php artisan migrate --force

# Re-seed Acquazzurra con las features nuevas
php artisan db:seed --class=DemoHotelSeeder --force

# Clear caches
php artisan optimize:clear
php artisan optimize

# Re-instalar el script bash de publicación (cambió: ahora emite SSL para dominio raíz + www, sin subdominios)
sudo cp /var/www/roomlyz/bin/roomlyz-publish-hotel.sh /usr/local/sbin/roomlyz-publish-hotel
sudo chmod 700 /usr/local/sbin/roomlyz-publish-hotel
```

## 3. Reconfigurar Nginx de Acquazzurra (sin subdominios)

```bash
sudo cp /var/www/roomlyz/nginx/hotel-acquazzurra.conf /etc/nginx/sites-available/roomlyz-hotel-acquazzurra.conf
sudo nginx -t && sudo systemctl reload nginx
```

Ahora la web carga en https://acquazzurraholidays.com directamente (sin basic./premium.).
Si tenías DNS de basic. y premium. apuntando, ya no se usan — puedes borrarlos en Porkbun.
Si quieres puedes pedirle a Certbot que **revoque** los certs viejos de basic./premium.:
```bash
sudo certbot delete --cert-name basic.acquazzurraholidays.com 2>/dev/null
sudo certbot delete --cert-name premium.acquazzurraholidays.com 2>/dev/null
# El cert principal de acquazzurraholidays.com SE QUEDA (es el que ahora se usa).
```

## 4. Datos fiscales en .env del servidor

Añade los datos de Roomlyz (aparecen en las facturas):

```env
ROOMLYZ_COMPANY_COUNTRY=ES
ROOMLYZ_COMPANY_VAT=ESB12345678               # tu NIF real
ROOMLYZ_COMPANY_NAME=Roomlyz
ROOMLYZ_COMPANY_ADDRESS="Calle XYZ, 1, 28000 Madrid"
ROOMLYZ_INVOICE_PREFIX=RYZ

ROOMLYZ_PLAN_BASIC_PRICE=39
ROOMLYZ_PLAN_PREMIUM_PRICE=99
ROOMLYZ_RECOVERY_PRICE=59
```

Reload config:
```bash
php artisan config:clear && php artisan config:cache
```

## 5. Stripe (productos + precios)

Cuando estés listo (no urgente):

1. En https://dashboard.stripe.com/products crea **3 productos**:
   - **Roomlyz Basic** — 39€/mes recurrente
   - **Roomlyz Premium** — 99€/mes recurrente
   - **Recuperar dominio** — 59€ pago único
2. Copia los 3 `price_id` y ponlos en `.env` del servidor:
   ```env
   STRIPE_KEY=pk_live_...
   STRIPE_SECRET=sk_live_...
   STRIPE_WEBHOOK_SECRET=whsec_...
   STRIPE_PRICE_BASIC=price_...
   STRIPE_PRICE_PREMIUM=price_...
   STRIPE_PRICE_RECOVERY=price_...
   ```
3. Webhook endpoint: `https://app.roomlyz.com/webhooks/stripe`
   - Eventos a suscribir:
     - `checkout.session.completed`
     - `customer.subscription.created` / `updated` / `deleted`
     - `invoice.payment_succeeded` (este genera la factura PDF propia)
     - `invoice.payment_failed`
4. **Tax settings** en Stripe → configura los EU VAT rates si quieres que Stripe Checkout pida VAT al cliente automáticamente (recomendado). Lo aprovechamos para validar VIES y desgrava IVA.

---

## 6. Test del flujo completo

| URL | Qué debe verse |
|---|---|
| https://www.roomlyz.com/es/precios/ | 2 planes centrados: Basic 39€ y Premium 99€ |
| https://acquazzurraholidays.com | Web de Acquazzurra (Premium o Basic según `plan_activo`) |
| https://www.acquazzurraholidays.com | Redirige a apex |
| https://app.roomlyz.com/hoteles | Lista con dropdown Plan: solo Basic/Premium |
| https://app.roomlyz.com/hoteles/.../edit | Form admin con checkbox "Mostrar oferta de recuperación" |
| https://panel.roomlyz.com/contenidos | Tarjetas por idioma con banderas (no matriz) |
| https://panel.roomlyz.com/contenidos/configurar | Wizard de selección de 2 idiomas (si Basic) |
| https://panel.roomlyz.com/recuperar-dominio | Ficha 59€ (solo si admin habilitó el flag) |
| https://panel.roomlyz.com/facturas | Listado de facturas con botón descargar PDF |

---

## 7. Cómo activar la oferta "Recuperar dominio" para un hotel concreto

Como admin en https://app.roomlyz.com:
1. Hoteles → editar el hotel objetivo
2. Sección "Oferta Recuperar dominio" → marcar "Mostrar oferta..."
3. Guardar

A partir de ese momento, ese hotel verá en SU panel cliente:
- Un banner destacado en el dashboard
- Un enlace dorado "Recuperar dominio" en el sidebar
- La ficha completa con el copy honesto y el botón de pago de 59€

El resto de hoteles NO ven nada de esto.

---

## 8. Pendiente para próximas iteraciones

- **Stripe en producción**: crear productos, configurar webhook (sección 5 arriba)
- **Traducir landing a IT/FR/DE/EN** — las strings nuevas están solo en español
- **Job de cleanup**: borrar contenido de hoteles 90 días después de baja (ya está prometido en la FAQ)
- **Reset de contraseña cliente** vía email
- **Email propio premium** (paquete: dominio + buzón nombre@tudominio.com): hay que decidir proveedor — opciones: Brevo, Zoho Mail, Migadu, propio servidor

---

## 9. Cambios técnicos importantes

- `TenantMiddleware` ahora resuelve por dominio raíz (sin subdominios). El plan a renderizar lo decide `hotel.plan_activo`.
- El cliente NO ve el concepto "plan" en su panel — solo "tu web" e "idiomas".
- En `Basic`, el campo `hotel.languages_enabled` controla qué 2 idiomas usa el hotel.
- En `Premium`, el campo se rellena automáticamente con los 5.
- La factura se genera en el webhook `invoice.payment_succeeded` (suscripción) o en `checkout.session.completed` con `metadata.concept=recovery` (pago único).
- Los datos fiscales del cliente vienen de Stripe Customer y se cachean en `hotels.billing_*`. El VAT se valida contra VIES (cache 7 días).
- Las facturas son **inmutables**: hacen snapshot de los datos del cliente y de Roomlyz en el momento del cobro, así no cambian si el hotel actualiza después su perfil.
