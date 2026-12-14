# Aarav Enterprises — Google Maps & Live Customer Reviews Integration

This document covers the technical architecture, policy compliance, Google Cloud configuration, and verification status for Aarav Enterprises' Google Maps location integration and live Google Places customer reviews.

---

## 1. Confirmed Google Maps Business Listing

- **Website Brand Name:** Aarav Enterprises
- **Google Maps Listing Name:** `Aarav water purifier sales and services`
- **Marathi Listing Name:** `आरव वॉटर प्यूरीफायर सेल्स एंड सर्विसेज`
- **Supplied Business Profile URL:**
  `https://www.google.com/maps/place/Aarav+water+purifier+sales+and+services/@18.6727626,73.5452986,107920m/data=!3m1!1e3!4m12!1m2!2m1!1saarav+water+purifier!3m8!1s0x3bc2b994a56cd645:0xa03378e3bea36435!8m2!3d18.608072!4d73.7871603!9m1!1b1!15sChRhYXJhdiB3YXRlciBwdXJpZmllcloWIhRhYXJhdiB3YXRlciBwdXJpZmllcpIBFXdhdGVyX2ZpbHRlcl9zdXBwbGllcuABAA!16s%2Fg%2F11zh5s1f0c?entry=ttu&g_ep=EgoyMDI2MTIwOS4wIKXMDSoASAFQAw%3D%3D`
- **Encoded Place Coordinates:** `18.608072, 73.7871603` (note: `@18.6727626,73.5452986` is the map camera viewport; `!3d18.608072!4d73.7871603` are the actual business coordinates).

---

## 2. Place ID Verification Status

- **Current Status:** `GOOGLE_MAPS_PLACE_ID` is **intentionally unconfigured (`null`)** until confirmed via official Google Places API lookup with the owner's Google Cloud API key.
- Legacy Maps CID hex tokens (`0x3bc2b994a56cd645:0xa03378e3bea36435`) and Knowledge Graph `/g/` IDs (`/g/11zh5s1f0c`) are **not** used as confirmed Places API Place IDs (`ChIJ...`).
- Once you add `GOOGLE_PLACES_API_KEY` to `.env`, run the verification command from the project root:

```sh
php artisan google:verify-place
```

Implemented in [VerifyGooglePlaceId.php](file:///home/siddharth/Desktop/Aarav-Enterprises_website/app/Console/Commands/VerifyGooglePlaceId.php), this command queries Google Places API (New) Text Search biased within 1 km of `18.608072, 73.7871603`, checks distance and business name against `Aarav water purifier sales and services`, and outputs the verified `ChIJ...` Place ID to place into `.env`.

---

## 3. Environment Variables & Google Cloud Setup

Add and configure these variables in your server `.env` (already documented in `.env.example`):

```env
GOOGLE_MAPS_PROFILE_URL="https://www.google.com/maps/place/Aarav+water+purifier+sales+and+services/..."
GOOGLE_MAPS_PLACE_ID=
GOOGLE_MAPS_EMBED_API_KEY=
GOOGLE_PLACES_API_KEY=
GOOGLE_PLACES_REVIEWS_ENABLED=false
```

### Required Google Cloud APIs & Key Separation

Use **two separate restricted API keys** inside Google Cloud Console (with billing enabled on the project):

1. **Browser-Side Map Key (`GOOGLE_MAPS_EMBED_API_KEY`):**
   - **Enable API:** `Maps Embed API`
   - **Application Restriction:** `HTTP referrers (websites)` -> allow only your production domain patterns (e.g. `https://yourdomain.com/*`, `https://www.yourdomain.com/*`).
   - **API Restriction:** Restrict strictly to `Maps Embed API`.
   - **Pricing Note:** Google Maps Embed API requires an active billing account even though Embed API place-mode requests carry no per-request charge under standard usage.

2. **Server-Side Places Key (`GOOGLE_PLACES_API_KEY`):**
   - **Enable API:** `Places API (New)`
   - **Application Restriction:** `IP addresses (web servers, cron jobs, etc.)` -> allow only your production server's public IPv4/IPv6 addresses. Never use this key in browser HTML, JS, or `GOOGLE_MAPS_EMBED_API_KEY`.
   - **API Restriction:** Restrict strictly to `Places API (New)`.
   - **Billing Warning:** Calling `Place Details (New)` with `reviews` in the FieldMask bills under Google's **Enterprise + Atmosphere SKU**. Review Google Cloud budget alerts before setting `GOOGLE_PLACES_REVIEWS_ENABLED=true`.

---

## 4. Technical Architecture & Policy Compliance

- **Map Embed Component** ([google-map-embed.blade.php](file:///home/siddharth/Desktop/Aarav-Enterprises_website/resources/views/components/google-map-embed.blade.php)):
  - Uses official Embed API place mode (`https://www.google.com/maps/embed/v1/place?key=...&q=place_id:...`) when both key and verified Place ID are set.
  - Attributes: `loading="lazy"`, `referrerpolicy="strict-origin-when-cross-origin"`, `allowfullscreen`, accessible `title`, minimum `20rem` height, responsive `16:10` container.
  - CSP in [SecurityHeaders.php](file:///home/siddharth/Desktop/Aarav-Enterprises_website/app/Http/Middleware/SecurityHeaders.php) explicitly permits `frame-src 'self' https://www.google.com;`.
  - When unconfigured, renders a clean branded navy fallback panel with **Open in Google Maps** and **Get Directions** buttons (no broken iframe).

- **Live Reviews Service** ([GooglePlaceReviewsService.php](file:///home/siddharth/Desktop/Aarav-Enterprises_website/app/Services/GooglePlaceReviewsService.php)):
  - Calls `GET https://places.googleapis.com/v1/places/{PLACE_ID}` with `X-Goog-FieldMask: id,rating,userRatingCount,reviews`.
  - Reads Place ID strictly from server config (cannot be overridden by query parameters).
  - Returns up to 5 reviews ordered as provided by Google without altering or truncating text.
  - **No Scraping & No Review Persistence:** Never scrapes Maps HTML and **never stores or caches** Google review text, reviewer profiles, or rating figures in MySQL, files, `localStorage`, or Laravel cache. Only non-content operational health (`ok`, `http_status`, `checked_at`) is stored for Admin Dashboard diagnostics.
  - **Lazy Loading** ([GoogleReviewsController.php](file:///home/siddharth/Desktop/Aarav-Enterprises_website/app/Http/Controllers/Public/GoogleReviewsController.php) + [app.js](file:///home/siddharth/Desktop/Aarav-Enterprises_website/resources/js/app.js)): Homepage `#customer-reviews` triggers `GET /google-reviews/fragment` (`Cache-Control: no-store`, `X-Robots-Tag: noindex, nofollow`) via `IntersectionObserver` only when a visitor scrolls toward the reviews section and `GOOGLE_PLACES_REVIEWS_ENABLED=true`.
  - **Attribution & SEO Compliance:** Displays **Google Maps** attribution, reviewer name, avatar/profile link, original review link (when supplied), translation indicator (when supplied), relevance ordering notice, and **does not** emit self-serving `AggregateRating` or `Review` structured data in JSON-LD ([StructuredDataService.php](file:///home/siddharth/Desktop/Aarav-Enterprises_website/app/Services/StructuredDataService.php)).

---

## 5. Fallback Behavior Summary

| Scenario | Behaviour | Outbound Places API Call? |
| :--- | :--- | :--- |
| `GOOGLE_PLACES_REVIEWS_ENABLED=false` | Displays *"Read customer reviews directly on Google Maps."* + **Read All Reviews** / **Review Us on Google Maps** | **No** |
| Missing `GOOGLE_PLACES_API_KEY` or `GOOGLE_MAPS_PLACE_ID` | Displays *"Read customer reviews directly on Google Maps."* + listing actions | **No** |
| Google API error / timeout | Displays clean temporary unavailability fallback preserving listing actions (no keys or errors leaked) | Attempted (4s timeout + 1 retry) |
| Live API returns reviews | Displays actual rating, count, star graphic, up to 5 attributed review cards, and Google Maps links | Yes (lazy on scroll) |

---

## 6. Verification Scope

- Verified automated unit/feature tests with Laravel `Http::fake()` mocks and unconfigured defaults (`GoogleMapsAndReviewsTest.php`).
- Live external responses from Google Cloud have **not** been tested yet because Google Cloud API keys and verified `GOOGLE_MAPS_PLACE_ID` are not configured in this local workspace.
