# Security Audit & Checklist — Aarav Enterprises

Verified against actual Phase 5 implementation and `tests/Feature/ProductionHardeningTest.php` / `AdminCmsTest.php`.

---

## 1. Authentication & Provisioning
- [x] **No Public Registration:** `/register` does not exist (`404`).
- [x] **Secure CLI Provisioning:** `php artisan admin:create` prompts interactively with hidden password input, requires >=8 characters + confirmation, hashes password, sets `is_admin = true` outside `$fillable` mass assignment, and never logs/prints secrets.
- [x] **Login Rate Limiting:** `Admin\AuthController@login` throttles via `RateLimiter` (`5` attempts/minute per `email|ip`).
- [x] **Session Lifecycle:** Session ID regenerated on login (`$request->session()->regenerate()`); session invalidated and CSRF token regenerated on logout.

## 2. Authorization & Private Content Protection
- [x] **Middleware & FormRequest Enforcement:** All `/admin/*` management routes require `['auth', 'admin']` (`EnsureUserIsAdmin`) and FormRequests (`StoreBlogRequest`, `UpdateBlogRequest`, `UpdatePageSeoRequest`) check `$this->user()?->isAdmin() === true`.
- [x] **Draft & Future-Post Isolation:** `Blog::scopePublished()` gates public queries server-side; drafts, future-dated posts, and draft redirects return HTTP `404` publicly.
- [x] **Admin Preview Protection:** `/admin/blogs/{id}/preview` requires admin authentication and forces `noindex, nofollow`.

## 3. Input Validation, XSS & SQL Injection
- [x] **CSRF Protection:** Enabled on all `POST`/`PUT`/`PATCH`/`DELETE` routes via Laravel `web` middleware and `@csrf` tokens.
- [x] **Markdown & HTML Sanitization:** `App\Services\MarkdownSanitizerService` uses `CommonMarkConverter` (`html_input => 'strip'`, `allow_unsafe_links => false`) plus a server-side `DOMDocument` allowlist stripping `<script>`, `<iframe>`, `<style>`, `on*` event attributes, and `javascript:`/`data:` URLs.
- [x] **Zero Inline JS Handlers:** All Blade views avoid inline `onclick`/`onsubmit` JS handlers (`data-confirm` handled in `resources/js/admin.js`).
- [x] **Parameterized Queries:** All database reads/writes use Eloquent ORM or bound parameters (`CASE WHEN category_id = ?`).

## 4. File Upload Security
- [x] **Strict Image Validation:** `BlogImageService` + FormRequests validate `file|image|mimes:jpg,jpeg,png,webp|max:5120`, reject SVG uploads, and verify binary image headers via `getimagesize()`.
- [x] **Safe Filenames & Paths:** Stored under `storage/app/public/` using `Str::uuid()` filenames (never trusting client filenames).
- [x] **Safe Deletion:** `BlogImageService::deleteIfUnused()` verifies no other `blogs` or `page_seos` rows reference an image before deleting it.

## 5. HTTP Security Headers, Cookies & Environment
- [x] **Security Headers (`SecurityHeaders` middleware):**
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
  - `Content-Security-Policy` (`script-src 'self'`, `object-src 'none'`, `base-uri 'self'`, `frame-ancestors 'self'`, `form-action 'self'`)
  - `Strict-Transport-Security: max-age=31536000; includeSubDomains` (active automatically when `$request->isSecure()` in production)
  - `Cache-Control: no-store, no-cache, must-revalidate, private` + `X-Robots-Tag: noindex, nofollow` on all `/admin*` responses
- [x] **Session Cookies:** `http_only = true`, `same_site = lax`, `serialization = json`, `SESSION_SECURE_COOKIE=true` documented for HTTPS production.
- [x] **Environment & Secrets:** `.env` gitignored; `.env.example` contains zero secrets; `APP_DEBUG=false` required in production; branded `404`/`500` error pages hide stack traces.

## 6. Dependency Audit Results (Observed 2026-12-11)
- `composer audit`: **0 known security vulnerability advisories**.
- `npm audit`: **0 vulnerabilities**.
