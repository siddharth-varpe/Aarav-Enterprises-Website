# Aarav Enterprises — Image Assets Inventory

All website visual assets are optimized to WebP, hosted locally under `public/assets/images/`, and configured with explicit `width`, `height`, responsive `srcset` / `sizes`, and proper loading priority (`loading="eager"` + `fetchpriority="high"` above the fold; `loading="lazy"` + `decoding="async"` below the fold). Source originals are preserved separately in `resources/assets/images/originals/`.

> **Authenticity & Replacement Notice:** Because unbranded high-resolution domestic RO purifier and technician inspection stock photography free of third-party logos, dish-rack clutter, and industrial hazards was unavailable in public free stock libraries, the five commercial assets below were purpose-created specifically for Aarav Enterprises (`Nano Banana` studio generation, Priority 4 of the Image Sourcing Strategy). They serve strictly as unbranded category visuals—not real Aarav Enterprises installations, technician staff, or finished customer projects—and should be replaced with genuine business photographs once supplied by the owner.

---

## Replaced / Removed Low-Quality Assets (2026-12-12 Audit)

1. **`hero/ro-water-purifier-hero.webp`** *(Removed — replaced)*: Industrial-looking backyard tanks (`1200×800`) with white masking tape and tangled tubing; lacked residential RO focal clarity and source resolution.
2. **`products/ro-purifier-product.webp`** *(Removed — replaced)*: Cluttered sink shot (`1400×933`) showing dirty dish rack, towel, and faded label.
3. **`services/ro-water-purifier-repair.webp`** *(Removed — replaced)*: Tightly cropped portrait (`1400×2488`) of an outdoor orange garden pump (`900`) rather than a residential RO water purifier.
4. **`services/ro-purifier-servicing.webp`** *(Removed — replaced)*: Industrial Tyvek-suit heavy stainless pipework (`1400×933`) unrelated to domestic purifier servicing.
5. **`services/ro-filtration-equipment.webp`** *(Removed — replaced)*: Flash-lit yellow-taped dissected membrane close-up (`1280×1054`) incompatible with brand colour system.

---

## Active Commercial Asset Registry

| Delivery Filename (`public/assets/images/...`) | Mobile `srcset` Variant | Preserved Original (`resources/assets/images/originals/...`) | Provider & Licence | Original Dimensions | Delivery Dimensions | Website Placement | Alt Text |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `hero/aarav-ro-purifier-hero.webp` | `hero/aarav-ro-purifier-hero-640.webp` (`640×360`, 18,022 B); `hero/aarav-ro-purifier-hero-mobile.webp` (`760×570` `4:3` crop, 42,548 B) | `aarav-ro-purifier-hero-original.jpg` | Purpose-created visual asset (`image-generator` / Nano Banana; full project usage rights) | `1344×756` (`16:9`) | `1344×756` (WebP q88, 67,104 B) | Homepage (`/`) Full-Bleed Atmospheric Hero | `Wall-mounted white and navy domestic RO water purifier dispensing clean drinking water into a glass tumbler` |
| `products/domestic-ro-water-purifier.webp` | `products/domestic-ro-water-purifier-640.webp` (`640×480`, 13,264 B) | `domestic-ro-water-purifier-original.jpg` | Purpose-created visual asset (`image-generator` / Nano Banana; full project usage rights) | `1152×864` (`4:3`) | `1152×864` (WebP q88, 37,782 B) | Homepage (`/`) Category Showroom preview; Products (`/products`) Hero | `Wall-mounted white domestic RO water purifier with water-blue accent strip and clean glass carafe in a bright kitchen` |
| `services/ro-purifier-repair-technician.webp` | `services/ro-purifier-repair-technician-640.webp` (`640×480`, 27,840 B) | `ro-purifier-repair-technician-original.jpg` | Purpose-created visual asset (`image-generator` / Nano Banana; full project usage rights) | `1152×864` (`4:3`) | `1152×864` (WebP q88, 81,734 B) | Homepage (`/`) Service Mosaic; Services (`/services`) RO Purifier Repair row | `Technician inspecting tubing and internal booster pump assembly inside an open wall-mounted domestic RO water purifier` |
| `services/ro-servicing-process.webp` | `services/ro-servicing-process-640.webp` (`640×480`, 22,292 B) | `ro-servicing-process-original.jpg` | Purpose-created visual asset (`image-generator` / Nano Banana; full project usage rights) | `1152×864` (`4:3`) | `1152×864` (WebP q88, 59,346 B) | Homepage (`/`) Service Mosaic; Services (`/services`) RO Purifier Servicing row | `Gloved technician placing a sediment filter cartridge into a clean blue pre-filter housing bowl beside RO tubing` |
| `services/water-filtration-equipment.webp` | `services/water-filtration-equipment-640.webp` (`640×480`, 18,326 B) | `water-filtration-equipment-original.jpg` | Purpose-created visual asset (`image-generator` / Nano Banana; full project usage rights) | `1152×864` (`4:3`) | `1152×864` (WebP q88, 54,988 B) | Homepage (`/`) Service Mosaic; About (`/about`) narrative split; Products (`/products`) category overview; Services (`/services`) Hero | `Internal reverse osmosis membrane cylinder, carbon filter cartridges, blue filter housing, fittings, and white tubing` |

---

## Outstanding Real Business Photography Pending Owner Supply

- **Shopfront / Rahatani Location Photo:** Location block on `/about` & `/services` (`resources/views/components/location-block.blade.php`) awaits a verified real photo of the business premises.
- **Actual Product Catalogue Photographs:** Admin Product Management (`/admin/products`) supports owner uploads (`main_image` + up to `8` additional photos per purifier, auto-optimized to WebP when GD is active on hosting).
- **Published Blog Featured Images:** Admin Blog CMS (`/admin/blogs`) manages topic-specific featured images per article; `/blog` avoids repetitive placeholder photos until real articles are published.
