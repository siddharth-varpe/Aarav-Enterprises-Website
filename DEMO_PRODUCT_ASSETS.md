# Aarav Enterprises — Demo Product Assets Inventory (Nano Banana)

Six individual `1:1` (`1024×1024`) studio product images were generated individually using Antigravity's **Nano Banana** (`image-generator`) pipeline for the sample RO water purifier catalogue.

> **Illustrative Status Notice:** These six images depict clean, unbranded RO purifier product concepts for sample showcase layout verification (`is_demo = true`). They are **not** real models stocked by Aarav Enterprises and must be replaced with owner-supplied or manufacturer-authorized photographs when converting demo records into live inventory.

---

## Asset Registry & Dimensions

| # | Sample Product Record | Category | Full Asset (`1024×1024` WebP q88) | Grid Thumbnail (`480×480` WebP q84) | Preserved Original (`1024×1024` JPEG) |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 1 | Wall-Mounted RO Purifier — Classic White | Wall-Mounted | `public/assets/images/products/demo/ro-purifier-white.webp` (`10,378 B`) | `public/assets/images/products/demo/ro-purifier-white-480.webp` (`2,614 B`) | `resources/assets/images/originals/products/demo/ro-purifier-white-original.jpg` |
| 2 | Wall-Mounted RO Purifier — Dark Glass | Wall-Mounted | `public/assets/images/products/demo/ro-purifier-dark-glass.webp` (`14,364 B`) | `public/assets/images/products/demo/ro-purifier-dark-glass-480.webp` (`3,638 B`) | `resources/assets/images/originals/products/demo/ro-purifier-dark-glass-original.jpg` |
| 3 | Compact RO Water Purifier | Wall-Mounted | `public/assets/images/products/demo/ro-purifier-compact.webp` (`10,666 B`) | `public/assets/images/products/demo/ro-purifier-compact-480.webp` (`2,524 B`) | `resources/assets/images/originals/products/demo/ro-purifier-compact-original.jpg` |
| 4 | Premium RO Purifier — White & Silver | Wall-Mounted | `public/assets/images/products/demo/ro-purifier-silver.webp` (`13,278 B`) | `public/assets/images/products/demo/ro-purifier-silver-480.webp` (`3,204 B`) | `resources/assets/images/originals/products/demo/ro-purifier-silver-original.jpg` |
| 5 | Under-Sink RO Purification System | Under-Sink | `public/assets/images/products/demo/ro-purifier-undersink.webp` (`25,436 B`) | `public/assets/images/products/demo/ro-purifier-undersink-480.webp` (`6,956 B`) | `resources/assets/images/originals/products/demo/ro-purifier-undersink-original.jpg` |
| 6 | Countertop RO Water Purifier | Countertop | `public/assets/images/products/demo/ro-purifier-countertop.webp` (`26,436 B`) | `public/assets/images/products/demo/ro-purifier-countertop-480.webp` (`7,166 B`) | `resources/assets/images/originals/products/demo/ro-purifier-countertop-original.jpg` |

---

## Visual Inspection & Quality Notes

- **Generation Method:** 6 independent `image-generator` (Nano Banana) runs, inspected one by one.
- **Compliance Verification:** Zero watermarks, zero third-party brand logos, zero Aarav Enterprises monogram marks on sample appliances, zero fabricated specification stickers or unreadable display text, and distinct physical geometry across all 6 units.
- **Performance Architecture:** `/products` cards load lightweight `480×480` WebP thumbnails (`2.5–7.1 KB`), while opening **View Details** loads the `1024×1024` WebP file (`10.3–26.4 KB`).
