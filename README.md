# Roomlyz

SaaS multi-tenant de websites para hoteles y alojamientos europeos.

**Dominio:** https://www.roomlyz.com
**Stack:** PHP 8.3 · Laravel 11 · MariaDB · Redis · Nginx · Hetzner

---

## Estructura del proyecto

```
roomlyz/
├── app/               Código de aplicación Laravel
├── bootstrap/         Bootstrap de Laravel 11
├── config/            Configuración (incluye roomlyz.php y security.php)
├── database/          Migraciones, seeders y factories
├── nginx/             Configuración Nginx (servers fijos roomlyz.com + uno por hotel demo)
├── public/            Front controller + assets públicos
├── resources/         Vistas Blade + lang/{it,en,es,fr}
├── routes/            web.php, tenant.php, api.php, console.php
├── scripts/           deploy.sh, backup.sh, setup-server.sh
└── storage/           Logs, cache, sesiones (no se versiona)
```

---

## Fase 1 — Setup inicial

Sigue paso a paso `SETUP.md` desde el servidor Hetzner.

## Deploy

```bash
# Local
git add .
git commit -m "feat: descripción"
git push origin main

# Servidor
ssh vuelivo@91.99.66.164 "cd /var/www/roomlyz && bash scripts/deploy.sh"
```

---

## Licencia

Proprietary — © Javier Marín
