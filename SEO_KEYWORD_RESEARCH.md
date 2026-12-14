# Aarav Enterprises — Keyword Research, Page SEO Architecture & Content Strategy

> **Business:** Aarav Enterprises (Google Maps listing: *Aarav water purifier sales and services*)  
> **Location:** Dwarka Sai, Shatantai Apartment, Sai Sagar Colony, Rahatani, Pune, Maharashtra 411017, India  
> **Core Operations:** RO water purifier sales, RO water purifier repair, RO water purifier servicing  
> **Research Integrity Notice:** No Google Keyword Planner API or live Search Console impression property is connected on this staging environment. Therefore, **zero monthly search volumes, keyword difficulty (KD) scores, CPC figures, competition scores, or ranking positions have been invented**. All keywords below are qualitatively researched candidates grounded in live web SERP observation for Rahatani/Pune RO water purifier searches and genuine customer enquiry language, paired with strict factual truth rules.

---

## 1. Root Cause Audit of Prior Empty Admin SEO Fields

An inspection of `database/database.sqlite` and the Phase 3–4 codebase identified three reasons the Admin Page SEO dashboard showed empty keywords and custom fields:

1. `PageSeo::ensureDefaultsExist()` only inserted stub rows (`page_key`, `page_label`, `is_indexable = true`), leaving `seo_title`, `meta_description`, `focus_keyword`, and `supporting_keywords` as `NULL` until manually edited.
2. No database seeder populated baseline keyword research or metadata into `page_seos`.
3. `page_seos` lacked dedicated columns and admin UI fields for `search_intent` and `target_location`, and the admin form used a raw comma-separated text box without an interactive add/edit/remove keyword tag interface.

**Resolution Implemented:**
- Migration `2026_12_12_000011_add_intent_and_location_to_page_seos_table.php` added `search_intent` and `target_location`.
- `Database\Seeders\PageSeoSeeder` and `php artisan seo:populate-pages` idempotently populate empty/null fields from the centralized defaults in `config/seo.php` while preserving any owner customizations.
- `/admin/page-seo` and `/admin/page-seo/{pageKey}/edit` now expose Primary Focus Keyword, interactive tag-based Supporting Keywords, Search Intent, Target Location, Title/Description editors, SERP snippet preview, and indexing controls.

---

## 2. Qualitative SERP Research & Scope Guardrails (Rahatani & Pune)

Web search observations for Rahatani & Pune RO water purifier queries confirm that local searchers commonly query:
- Local sales & service terms combining `"RO water purifier"`, `"sales"`, `"repair"`, `"servicing"`, `"maintenance"`, `"Rahatani"`, and `"Pune"`.
- Service-adjacent component terminology such as `"pre-filter"`, `"sediment filter"`, `"carbon filter"`, `"RO membrane"`, and `"water purifier maintenance"`.

**Intentional Exclusions (Unconfirmed Facts & Neighbourhoods):**
Competitor listings in PCMC/Pune frequently target adjacent suburbs (*Wakad, Baner, Pimple Saudagar, Hinjewadi, Pimple Nilakh*) and specific commercial packages (*AMC plans, free installation, exact ₹ service visit charges, multi-brand authorized dealer claims*). **None of these unconfirmed localities, pricing packages, or claims were added to Aarav Enterprises' keywords or public copy.** They remain configurable/expandable by the owner once verified.

---

## 3. Page-by-Page Keyword Mapping & Search Intent Separation

| Page | Route | Search Intent | Target Location | Primary Focus Keyword *(unverified volume)* | Supporting Keywords *(unverified volume)* | SEO Title *(length)* | Meta Description *(length)* |
|---|---|---|---|---|---|---|---|
| **Home** | `/` | `local` (Local & Commercial Discovery) | `Rahatani, Pune, Maharashtra` | `RO water purifier sales and service in Rahatani Pune` | `RO water purifier Rahatani`, `water purifier sales Rahatani`, `RO purifier service Rahatani`, `RO water purifier Pune`, `Aarav Enterprises Pune`, `water purifier sales and service Pune` | `RO Water Purifier Sales & Service in Rahatani, Pune | Aarav Enterprises` *(70 chars)* | `Looking for an RO water purifier in Rahatani, Pune? Contact Aarav Enterprises for water purifier sales, repair and servicing enquiries.` *(135 chars)* |
| **About Us** | `/about` | `navigational` (Brand & Local Trust) | `Rahatani, Pune, Maharashtra` | `Aarav Enterprises Rahatani Pune` | `Aarav Enterprises water purifier services`, `RO water purifier business Rahatani`, `water purifier sales and service business Pune` | `About Aarav Enterprises | RO Purifier Business in Rahatani, Pune` *(64 chars)* | `Get to know Aarav Enterprises, a Rahatani, Pune business focused on RO water purifier sales and service enquiries. Contact us directly.` *(136 chars)* |
| **RO Products** | `/products` | `commercial` (Commercial Investigation) | `Rahatani, Pune, Maharashtra` | `RO water purifier sales in Rahatani Pune` | `buy RO water purifier Pune`, `RO water purifier products`, `water purifier sales Pune`, `domestic RO water purifier`, `RO purifier price enquiry Pune` | `RO Water Purifiers for Sale in Rahatani, Pune | Aarav Enterprises` *(67 chars)* | `Explore RO water purifier options from Aarav Enterprises in Rahatani, Pune. Contact us to enquire about available products, details and pricing.` *(146 chars)* |
| **RO Services** | `/services` | `transactional` (Service Enquiry) | `Rahatani, Pune, Maharashtra` | `RO water purifier repair in Rahatani Pune` | `RO purifier service Rahatani`, `water purifier repair Pune`, `RO servicing Rahatani`, `RO water purifier maintenance Pune`, `RO purifier repair service Pune` | `RO Water Purifier Repair & Service in Rahatani, Pune | Aarav Enterprises` *(72 chars)* | `Need RO water purifier repair or servicing in Rahatani, Pune? Contact Aarav Enterprises to discuss your purifier issue and service requirements.` *(144 chars)* |
| **Blog** | `/blog` | `informational` (Guides & Tips) | *None (`null` — non-local guides)* | `RO water purifier maintenance tips and guides` | `RO water purifier maintenance`, `water purifier maintenance tips`, `RO purifier troubleshooting`, `RO purifier buying guide`, `water purification information` | `RO Water Purifier Tips & Guides | Aarav Enterprises` *(51 chars)* | `Explore useful guides on RO water purifier maintenance, common issues, product selection and water purification from Aarav Enterprises.` *(139 chars)* |

### Keyword Cannibalization Check
- `/` owns broad dual-intent discovery (`sales and service` + Rahatani overview).
- `/about` owns brand & navigational trust queries (`Aarav Enterprises Rahatani Pune`).
- `/products` owns buying/catalogue commercial intent (`RO water purifier sales`, `buy RO water purifier`, `RO purifier price enquiry`).
- `/services` owns repair & servicing transactional intent (`RO water purifier repair`, `RO purifier service`, `servicing`).
- `/blog` owns top-of-funnel informational intent (`maintenance tips and guides`, `troubleshooting`, `buying guide`) with no forced local modifier on `/blog` itself.

> Note: Meta keywords (`<meta name="keywords">`) are **deliberately never rendered** in public HTML (`seo-head.blade.php`), as modern search engines ignore them and they expose keyword planning unnecessarily.

---

## 4. Audit of Existing Blog Article

At audit time, one owner-created published article exists in `blogs` (`id = 1`):
- **Title:** `ro folteration`
- **Slug:** `/blog/ro-folteration`
- **Status:** `published`
- **Stored SEO Fields:** `seo_title: "business"`, `focus_keyword: "business"`, `supporting_keywords: ["business", "viral"]`, `meta_description: null`, `excerpt: null`
- **Body Preview:** `"## Aarav enterprises\nHii my name is siddharth and i am the owner of this business"`

**Findings & Recommendations (Preserved Intact — Never Deleted/Altered Without Owner Approval):**
1. **Spelling & Title Clarity:** `"ro folteration"` appears to be an owner test post; rewriting as a helpful educational guide (e.g., `"How Domestic RO Water Filtration Works for Home Drinking Water"`) would improve click-through and topical relevance.
2. **Focus & Supporting Keywords:** `"business"` and `"viral"` do not match searchers looking for RO filtration knowledge. Replace with a clear informational topic keyword (e.g., `how RO water filtration works` + supporting phrases like `RO filtration stages explained`, `domestic RO water purification`).
3. **Meta Description & Excerpt:** Adding a ~140-character excerpt/meta description and structured H2/H3 sections (`>300 words`) will replace the placeholder `seo_title: "business"` in search snippets.

---

## 5. Recommended Future Editorial Blog Topics (Next 5 Guides)

| # | Working Article Title | Target Intent | Candidate Primary Keyword | Candidate Supporting Keywords | Internal Link Target |
|---|---|---|---|---|---|
| 1 | Signs Your RO Water Purifier Needs Servicing or Filter Inspection | Informational | `signs RO water purifier needs servicing` | `slow RO water flow troubleshooting`, `RO purifier taste change`, `when to service RO purifier` | `/services` |
| 2 | How to Choose a Domestic RO Water Purifier for Your Kitchen Space | Commercial / Guide | `how to choose RO water purifier` | `wall mounted vs under sink RO purifier`, `domestic RO purifier buying guide`, `home water purifier selection` | `/products` |
| 3 | Common RO Water Purifier Issues & What to Share Before Booking a Repair | Informational / Support | `common RO water purifier problems` | `RO purifier not dispensing water`, `RO purifier leaking troubleshooting`, `RO repair enquiry checklist` | `/services` |
| 4 | Everyday Water Purifier Hygiene & Pre-Filter Care Basics for Homeowners | Informational | `RO water purifier maintenance tips` | `pre filter care RO purifier`, `drinking water purifier upkeep`, `keeping RO purifier clean` | `/services` & `/products` |
| 5 | Wall-Mounted vs Countertop vs Under-Sink RO Purifier Formats Explained | Commercial Investigation | `wall mounted vs under sink RO purifier` | `countertop RO water purifier comparison`, `kitchen RO purifier placement options`, `compact RO purifier formats` | `/products` |

---

## 6. Post-Launch Verification Checklist (When Production Domain & Search Console Are Live)

1. Confirm verified HTTPS domain in `APP_URL`, set `SEO_INDEXING_ENABLED=true`, and verify `/robots.txt` + `/sitemap.xml`.
2. Connect Google Search Console (`SEARCH_CONSOLE_SETUP.md`) to observe **actual** impressions, clicks, average positions, and emerging Rahatani/Pune queries before updating or expanding supporting keywords in `/admin/page-seo`.
3. Only add suburban Pune areas or specific AMC/warranty/pricing terms to `/admin/page-seo` once confirmed in writing by the owner of Aarav Enterprises.
