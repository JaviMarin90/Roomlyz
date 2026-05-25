# Roomlyz · Deploy iteración del 25/05/2026 (parte 7 — Rediseño + URLs idioma + NL/PT)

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
