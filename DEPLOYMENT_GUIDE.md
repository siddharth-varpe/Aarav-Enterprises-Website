# Production Deployment Guide — Aarav Enterprises

**Deployment Status:** Ready after owner-provided configuration (hosting provider, verified production domain, HTTPS SSL, MySQL credentials, and operating-model confirmation remain pending).

---

## 1. Hosting & Runtime Requirements

Do **not** deploy to static-only hosting. Use a VPS, PaaS, or managed PHP/Laravel host supporting:

- **PHP:** `^8.3` (developed and tested on PHP `8.5.4`)
- **Required PHP Extensions:** `ctype`, `curl`, `dom`, `exif`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_mysql`, `session`, `tokenizer`, `xml`, `zlib`
- **Recommended PHP Extension:** `gd` (with WebP support) or `imagick` so uploaded blog/SEO images automatically convert and resize to WebP
- **Database:** MySQL `8.0+` (or MariaDB `10.6+`) with `utf8mb4_unicode_ci`
- **Node.js / npm (for asset builds):** Node `^20.19.0 || >=22.12.0` recommended (or Node `20.18+` with pinned Vite `6.4.6`)
- **Web Server:** Nginx or Apache with document root pointed strictly to the `public/` directory (never the project root)
- **HTTPS:** Valid TLS/SSL certificate (Let's Encrypt or managed SSL) with HTTP-to-HTTPS redirect

---

## 2. Production Environment Configuration (`.env`)

Copy `.env.example` to `.env` on the server and configure real values (never commit `.env` to Git):

```env
APP_NAME="Aarav Enterprises"
APP_ENV=production
APP_KEY=base64:...   # Generated via php artisan key:generate
APP_DEBUG=false
APP_URL=https://your-verified-domain.com
APP_TIMEZONE=Asia/Kolkata

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aarav_enterprises
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_strong_mysql_password

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

# Enable only after verifying domain, HTTPS, and content readiness:
SEO_INDEXING_ENABLED=true
SEO_ENFORCE_CANONICAL_REDIRECTS=true
SEO_TRAILING_SLASH=false

# Set according to owner-confirmed business operating model:
BUSINESS_OPERATING_MODEL=unverified
BUSINESS_LOCAL_SCHEMA_VERIFIED=false
```

---

## 3. Initial Production Release Steps

1. **Upload / Pull Application Code** onto the server outside the web root (e.g., `/var/www/aarav-enterprises`).
2. **Install Backend Dependencies (No Dev Packages):**
   ```bash
   composer install --no-dev --optimize-autoloader --no-interaction
   ```
3. **Generate Application Key (First Install Only):**
   ```bash
   php artisan key:generate --force
   ```
4. **Build Production Vite Assets:**
   ```bash
   npm ci && npm run build
   ```
5. **Run Database Migrations Safely (Never use `migrate:fresh` or `migrate:reset`):**
   ```bash
   php artisan migrate --force
   ```
6. **Link Public Storage & Set Safe Permissions:**
   ```bash
   php artisan storage:link
   chmod -R 775 storage bootstrap/cache
   ```
   Ensure the web server user (`www-data` or equivalent) owns `storage/` and `bootstrap/cache/`.
7. **Create the First Administrator Account:**
   ```bash
   php artisan admin:create
   ```
8. **Cache Configuration, Routes, Views & Events:**
   ```bash
   php artisan optimize
   ```
9. **Configure Web Server Document Root** to `/var/www/aarav-enterprises/public`. Ensure `.env`, `storage/`, `vendor/`, and `database/` are inaccessible over HTTP.

---

## 4. Subsequent Zero-Downtime / Standard Updates

1. Take a MySQL and `storage/app/public/` backup before applying updates.
2. Put site briefly in maintenance mode if running schema changes: `php artisan down`
3. Pull updated code, run `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `php artisan migrate --force`, and `php artisan optimize`.
4. Exit maintenance mode: `php artisan up`
5. Verify `/`, `/about`, `/products`, `/services`, `/blog`, `/sitemap.xml`, `/robots.txt`, and `/admin/login`.

---

## 5. Rollback Considerations

- Keep the previous release artifact/Git commit tagged before deploying.
- Always back up MySQL before running new migrations; schema down-migrations may drop newly added columns/tables, so restoring the pre-release SQL dump is the safest rollback path if a migration causes issues.
- Re-run `php artisan optimize:clear && php artisan optimize` after rolling back code.
