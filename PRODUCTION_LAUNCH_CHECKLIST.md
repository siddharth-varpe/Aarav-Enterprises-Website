# Production Launch Checklist — Aarav Enterprises

Use this step-by-step checklist when transitioning from development/staging to the live production server.

---

## Part A: Owner Confirmations & Content Inputs (Pending)
- [ ] Confirm production domain name and HTTPS hosting provider.
- [ ] Confirm Rahatani operating model (`storefront`, `service_area`, or `hybrid`) and whether the Rahatani address should appear in `LocalBusiness` JSON-LD (`BUSINESS_OPERATING_MODEL`, `BUSINESS_LOCAL_SCHEMA_VERIFIED`).
- [ ] Supply official Aarav Enterprises logo assets (`logo_light`, `logo_dark`) and configure `config/business.php`.
- [ ] Supply verified business details if desired (operating hours, coordinates, nearby Pune service localities, product models/pricing, genuine testimonials, real business photos).
- [ ] Verify Google Maps listing name compliance (`Aarav water purifier sales and services`) separately in Google Business Profile.

## Part B: Server & Production Deployment
- [ ] Provision PHP `^8.3` (with `pdo_mysql`, `gd` + WebP, `mbstring`, `openssl`, `fileinfo`, `xml`, `curl`) and MySQL `8.0+`.
- [ ] Point web server document root strictly to `public/` and enable valid HTTPS/TLS certificate.
- [ ] Configure `.env` with `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, MySQL credentials, `SESSION_SECURE_COOKIE=true`, and `LOG_CHANNEL=daily`.
- [ ] Run `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `php artisan migrate --force`, `php artisan storage:link`, and `php artisan optimize`.
- [ ] Provision initial administrator via `php artisan admin:create`.
- [ ] Configure automated daily MySQL + `storage/app/public` backups and test restore on an isolated database (`BACKUP_RECOVERY_GUIDE.md`).

## Part C: Post-Deploy Verification & Search Console Launch
- [ ] Verify `/`, `/about`, `/products`, `/services`, `/blog`, and `/admin/login` load over HTTPS with zero console errors or 404 assets.
- [ ] Test Call (`tel:+919730602146`), WhatsApp (`https://wa.me/919730602146`), Email, and mobile sticky bar on an actual smartphone.
- [ ] Test creating, previewing, publishing, editing, and unpublishing a blog post in `/admin`.
- [ ] Enable `SEO_INDEXING_ENABLED=true` and `SEO_ENFORCE_CANONICAL_REDIRECTS=true` in `.env`, then run `php artisan config:cache`.
- [ ] Confirm `/robots.txt` references the HTTPS `Sitemap:` and `/sitemap.xml` returns valid XML with production URLs (zero `localhost` URLs).
- [ ] Validate JSON-LD on Schema Markup Validator (`https://validator.schema.org/`) and Google Rich Results Test.
- [ ] Add & verify domain property in Google Search Console, submit `sitemap.xml`, and inspect `/` (`SEARCH_CONSOLE_SETUP.md`).
- [ ] Run PageSpeed Insights on mobile and desktop and record baseline metrics.
