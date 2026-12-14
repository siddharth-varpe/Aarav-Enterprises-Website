# Google Search Console & External Validation Setup — Aarav Enterprises

This guide explains how to prepare the production deployment for Google Search Console and verify structured data and crawlability once the verified production domain and HTTPS are live.

*(Note: No verification tokens or verification files are fabricated in the codebase. This website has not yet been verified or indexed on Google Search Console.)*

---

## 1. Pre-Submission Production Environment Checklist

Before connecting Google Search Console, verify all of the following in the production `.env`:

1. Set `APP_ENV=production` and `APP_DEBUG=false`.
2. Set `APP_URL=https://your-verified-domain.com` (actual production HTTPS URL, never `localhost`).
3. Enable search indexing:
   ```env
   SEO_INDEXING_ENABLED=true
   SEO_ENFORCE_CANONICAL_REDIRECTS=true
   ```
4. If the owner has confirmed the Rahatani operating model and storefront address eligibility, update `BUSINESS_OPERATING_MODEL` and `BUSINESS_LOCAL_SCHEMA_VERIFIED` accordingly in `.env` / `config/business.php`.
5. Clear cached config if used (`php artisan config:cache`) and verify manually in a browser:
   - Public pages show `<meta name="robots" content="index, follow">` and clean `https://...` `<link rel="canonical">` tags.
   - `/robots.txt` returns `200`, allows crawling, and references `Sitemap: https://your-verified-domain.com/sitemap.xml`.
   - `/sitemap.xml` returns valid XML listing the eligible public pages and published indexable blog URLs.
   - `/admin/login` and admin views remain `noindex, nofollow` and password-protected.

---

## 2. Adding & Verifying the Property in Google Search Console

1. Sign in to [Google Search Console](https://search.google.com/search-console).
2. Click **Add property**.
3. Choose **Domain** verification (preferred because it covers `http`, `https`, `www`, and non-`www` together):
   - Enter your root domain (without `https://`).
   - Copy the DNS `TXT` record provided by Search Console.
   - Add that `TXT` record in your domain registrar/DNS panel and click **Verify**.
4. *(Alternative if DNS access is unavailable)*: Choose **URL prefix** (`https://your-verified-domain.com`) and verify via the HTML file upload or DNS method provided inside your Search Console account.

---

## 3. Submitting the XML Sitemap

1. Open your verified property in Search Console.
2. Go to **Indexing → Sitemaps**.
3. Enter `sitemap.xml` and click **Submit**.
4. Check the **Sitemaps** status table to verify Google reads the sitemap cleanly with status **Success** and zero XML parsing errors.

---

## 4. URL Inspection & Ongoing Search Console Monitoring

- **URL Inspection Tool:** Inspect `/`, `/about`, `/products`, `/services`, `/blog`, and newly published `/blog/{slug}` URLs to verify:
  - Google-selected canonical matches your user-declared canonical URL.
  - Crawl status is allowed and page renders cleanly on mobile.
  - Use **Request Indexing** selectively after publishing important new articles or updating key pages.
- **Page Indexing Report:** Review excluded/not-indexed reasons (e.g., verify `301` slug redirects, intentional `noindex` pages, and `404` for removed URLs behave as expected).
- **Core Web Vitals Report:** Monitor real-user LCP, INP, and CLS thresholds after traffic accumulates.
- **Manual Actions & Security Issues:** Confirm both remain clean with zero warnings.

---

## 5. External Structured Data & HTML Validation Steps

After deploying to an accessible HTTPS URL (or inspecting rendered source HTML in a browser):

1. View page source (`Ctrl+U`) on `/`, `/about`, `/products`, `/services`, and a published `/blog/{slug}` page to confirm titles, descriptions, canonicals, and `<script type="application/ld+json">` exist in the initial HTML without JavaScript.
2. Validate JSON-LD using:
   - **Schema Markup Validator:** `https://validator.schema.org/`
   - **Google Rich Results Test:** `https://search.google.com/test/rich-results`
3. Note: Valid structured data makes pages *eligible* for search features where supported, but does not guarantee rich results or specific search rankings.
