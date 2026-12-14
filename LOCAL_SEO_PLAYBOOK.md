# Local SEO Playbook — Aarav Enterprises (Rahatani, Pune)

This document governs authentic local search readiness for **Aarav Enterprises**. Local visibility depends on real-world business verification, proximity, prominence, and accurate information—it cannot be forced through keyword repetition or fabricated details.

---

## 1. Approved NAP (Name, Address, Phone) Standard

Use the exact values stored in `config/business.php` consistently across the website and legitimate citations:

- **Website Business Name:** `Aarav Enterprises`
- **Category:** `RO Water Purifier Sales and Services`
- **Telephone:** `+91 97306 02146` (`tel:+919730602146`)
- **Email:** `aaraventerprises02015@gmail.com`
- **Supplied Address:** `Dwarka Sai, Shatantai Apartment, Sai Sagar Colony, Rahatani, Pune, Maharashtra 411017, India`

---

## 2. Critical Owner Verifications Required Before Production Schema Updates

1. **Operating Model Classification (`BUSINESS_OPERATING_MODEL`):**
   - Currently set to `unverified` (`BUSINESS_LOCAL_SCHEMA_VERIFIED=false`).
   - Confirm whether the Rahatani address is:
     - **Storefront** (staffed, open to walk-in customers during posted hours),
     - **Service-Area Business** (residential/base address where customers do not visit—address should be hidden from `LocalBusiness` JSON-LD), or
     - **Hybrid** (staffed storefront + off-site service).
   - Until confirmed, JSON-LD emits `Organization` with verified contact details and `areaServed` (`Rahatani, Pune, Maharashtra`) without exposing an unverified storefront `PostalAddress`.
2. **Google Maps Listing Name Discrepancy:**
   - Supplied Google Maps listing name: `Aarav water purifier sales and services` (Marathi: `आरव वॉटर प्यूरीफायर सेल्स एंड सर्विसेज`).
   - Website brand name: `Aarav Enterprises`.
   - Do not automatically rename the Google Business Profile or insert `alternateName` into structured data. Verify real-world signage/registration compliance separately with the owner.
3. **Unverified Operating Hours & Coordinates:**
   - The 24-hour status observed on the Maps listing is unverified and is NOT published on the website or in JSON-LD.
   - Coordinates (`latitude`, `longitude`) remain `null` until verified.
4. **Confirmed Service Areas:**
   - Only `Rahatani, Pune, Maharashtra` is active. Add nearby localities (e.g., via `config/business.php`) only after explicit owner confirmation.

---

## 3. Google Business Profile (GBP) Readiness Checklist

*(Status: Pending owner verification — do not automate GBP changes or assume profile verification.)*

- [ ] Confirm ownership and verification status of the Google Business Profile.
- [ ] Verify real-world business name matches signage and registration documents.
- [ ] Confirm accurate primary category (`Water purification company` / `Water filter supplier` or closest official GBP category) and relevant secondary categories.
- [ ] Set correct storefront vs. service-area classification and address visibility.
- [ ] Add genuine operating hours once confirmed by the owner.
- [ ] Verify primary telephone (`+91 97306 02146`) and add the verified production website URL once deployed.
- [ ] Add clear, accurate service descriptions reflecting only confirmed services.
- [ ] Upload real, high-resolution business photographs (exterior signage if storefront, interior/workbench, genuine product photos).
- [ ] Respond politely and promptly to all genuine customer reviews.
- [ ] Keep NAP consistent across legitimate Indian local directories (without spammy directory submissions).

---

## 4. Ethical Customer Review Policy

- Ask satisfied customers naturally after genuine completed sales or service interactions using the verified GBP review link.
- **Never:** buy reviews, generate fake reviews, offer discounts/incentives for positive reviews, filter out unhappy customers ("review gating"), or post staff/owner-written testimonials.
- Only publish customer testimonials on the website once genuine, owner-approved feedback is supplied.

---

## 5. Local Prominence & Citation Checklist

- [ ] Ensure consistent listing details on legitimate local business directories once production domain and operating model are confirmed.
- [ ] Explore legitimate supplier, manufacturer, or local Rahatani/Pune community references when genuine partnerships exist.
- [ ] Publish genuinely useful educational articles on `/blog` for local RO water purifier owners.
- [ ] Avoid paid link schemes, automated backlink tools, and doorway locality pages.
