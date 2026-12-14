# Performance Engineering Report — Aarav Enterprises

**Measurement Date:** 2026-12-11  
**Important Distinction:** Measurements below represent build-time asset sizes and server-side query benchmarks observed locally. Live **Lighthouse laboratory scores** and **75th-percentile field Core Web Vitals (LCP, INP, CLS)** could not be measured locally because neither Chrome/Chromium, Lighthouse CLI, nor Node `>=20.19.0` (required by `chrome-devtools-mcp`) is installed in this environment. Field Core Web Vitals can only be measured after production deployment via Google Search Console / CrUX.

---

## 1. Compiled Asset Sizes (Vite `6.4.6` Production Build)

| Asset Entry | Raw Size | Gzipped Size | Loaded On |
| :--- | :--- | :--- | :--- |
| `public/build/assets/app-D0IxDlYR.css` | `32.46 kB` | `5.48 kB` | Public pages only |
| `public/build/assets/app-C1xxvcfi.js` | `0.67 kB` | `0.34 kB` | Public pages only |
| `public/build/assets/admin-CgU4l1ZJ.css` | `30.29 kB` | `5.22 kB` | Admin panel only |
| `public/build/assets/admin-Dxr6QoTX.js` | `5.70 kB` | `2.06 kB` | Admin panel only |

- **Total Public CSS + JS Transfer:** `5.82 kB` gzipped (`33.13 kB` uncompressed).
- **Asset Isolation:** Admin CSS and admin JS (`admin.js`) are never loaded on public pages.

---

## 2. Optimization Decisions Implemented

- **Zero Framework Bloat:** Custom CSS + minimal Vanilla JS (`0.34 kB` gzipped) instead of Tailwind/React/animation libraries.
- **Zero External Font Network Overhead:** Uses system-native humanist sans stacks (`--font-heading`, `--font-body`) for immediate text paint with zero FOIT and zero font-swap CLS.
- **Image Performance:** Explicit `width` and `height` attributes on content images, `loading="lazy"` and `decoding="async"` on below-the-fold images, lightweight inline SVGs where owner photography is pending, and automatic WebP conversion/resizing (`<=1600px`) in `BlogImageService` when `php-gd` with WebP is installed on the host.
- **Database Query Efficiency (Verified by `ProductionHardeningTest`):**
  - Eager loading (`with(['category', 'author'])`) prevents N+1 queries on `/blog` (`<= 8` queries total with 10 posts) and `/admin/blogs` (`<= 7` queries total).
  - Composite index `['status', 'published_at']` on `blogs`.
  - `sitemap.xml` cached under `aarav.seo.sitemap.entries` and invalidated automatically via `Blog` and `PageSeo` model events.
- **HTTP Caching (`public/.htaccess` & `SecurityHeaders`):**
  - Fingerprinted `/build/assets/*.css` and `*.js` configured for `Cache-Control: public, max-age=31536000, immutable`.
  - Authenticated `/admin*` responses enforce `Cache-Control: no-store, no-cache, must-revalidate, private`.

---

## 3. Pending Field & Lab Measurements (Post-Deployment)

1. Run **PageSpeed Insights** (Mobile & Desktop) against the live HTTPS URLs (`/`, `/products`, `/services`, `/blog`, and a published `/blog/{slug}`).
2. Confirm laboratory LCP `<= 2.5s`, TBT/INP proxy responsiveness, and CLS `< 0.1`.
3. Monitor the **Core Web Vitals** report in Google Search Console once sufficient real-user traffic accumulates.
