# Aarav Enterprises — Product Catalogue Management Guide

This guide explains how to add, organize, update, and publish RO water purifier products on the Aarav Enterprises website without modifying any source code.

---

## 1. Logging Into the Admin Panel

1. Open your browser and go to `/admin/login`.
2. Enter your administrator email and password.
3. After signing in, use the left navigation menu to open **Manage Products** or **Product Categories**.

---

## 2. Managing Product Categories

Product categories help customers filter purifiers on the **RO Products** page (`/products`).

1. Click **Product Categories** in the admin sidebar.
2. Click **Add Product Category**.
3. Enter the **Category Name** (for example, *Wall-Mounted RO Purifiers* or *Domestic Purifiers*).
4. The **Category URL Identifier (Slug)** fills in automatically.
5. Optionally add a **Description** and upload a **Category Image** with clear **Image Alt Text**.
6. Keep **Active Category** checked so customers can filter by this category once published products are assigned to it. Uncheck it if you want to hide a category temporarily.
7. Set **Display Order** (`0` appears first) and click **Create Category**.

> **Note:** Deleting a category does not delete any products assigned to it. Those products stay safe in your catalogue as **Uncategorized** until you assign another category.

---

## 3. Adding a New RO Product

1. Click **Manage Products** in the admin sidebar, then click **Add New Product**.
2. Fill in **Section 1 — Basic Information**:
   - **Product Name** (required)
   - **Unique Identifier (Slug)** (auto-generated from the name)
   - **Brand Name** and **Model Number** (optional — leave blank if not needed)
   - **Product Category**
   - **Short Description** (brief summary displayed on catalogue cards)
   - **Full Description** (detailed product information displayed when customers click **View Details**)
3. Upload **Section 2 — Product Photographs**:
   - Upload the **Main Image** (JPG, PNG, or WebP, max 5 MB) and enter clear **Main Image Alt Text** (for example, *Compact wall-mounted white RO water purifier*).
   - Optionally select multiple **Additional Photographs** to display a gallery inside **View Details**, and enter alt text for each image.
   - Always use genuine product photographs supplied by your business or authorized manufacturers.
4. Add **Section 3 — Product Specifications**:
   - Click **+ Add Specification** to add rows such as **Specification:** *Purifier Type* and **Value:** *RO* (only enter verified specifications).
   - Click **Remove** next to any row you want to delete.
5. Configure **Section 4 — Pricing (Optional)**:
   - Choose your **Price Display Preference**:
     - **Display "Contact for Price"** (recommended when prices vary by installation or quotation)
     - **Display Actual Price** (shows your entered Display Price and optional lower Offer Price in ₹)
     - **Hide Price Entirely** (no price or price note appears on the card or detail popup)
6. Set **Section 5 — Availability**:
   - **Enquire for Availability**
   - **Available**
   - **Out of Stock**
7. Set **Section 6 — Publishing**:
   - Choose **Save as Draft** to keep the item hidden while editing, **Save & Preview** to inspect how it looks privately, or **Save & Publish Product** to make it live on `/products`.
   - Optionally check **Featured Product** and adjust **Display Order** (`0` appears first).

---

## 4. Editing, Replacing Photos, Unpublishing & Deleting

- Open **Manage Products** to search by name, brand, or model, or filter by category, publication status, or availability.
- Click **Edit** on any product to update details, replace or remove its main or extra photographs, edit specifications, or change pricing visibility.
- Click **Unpublish** in the product list (or switch Publication Status to **Draft**) to hide a product from visitors without deleting it.
- Click **Delete** and confirm to permanently remove a product and clean up its unused uploaded photographs.

---

## 5. Sample / Demo Catalogue Mode & Converting to Real Products

The catalogue supports illustrative demo entries (`is_demo = true`) governed by `.env`:

- **Production Safety Default:** `PRODUCT_DEMO_MODE=false` hides all `is_demo` entries from `/` and `/products` unless explicitly enabled. Never expose unverified sample items in live production.
- **Seeding Sample Data (Local / Staging Only):**
  ```sh
  php artisan products:seed-demo
  ```
  Refuses to run when `APP_ENV=production` unless `--force` is passed explicitly, is idempotent, and never overwrites products that have been converted to real entries (`is_demo = false`).
- **Admin Sample Image Gallery:** Inside **Section 2 — Product Photographs**, an admin can view all 6 generated sample images and identify which visual belongs to a sample item—or replace it immediately by uploading a verified owner photograph.
- **Converting a Sample Product Into a Real Product:**
  1. Open **Manage Products** (`/admin/products`), filter by **Sample / Demo Only** if helpful, and click **Edit** on a sample record.
  2. Replace the **Product Name** and optional **Brand Name / Model Number** with confirmed manufacturer details.
  3. Upload your genuine business product photograph in **Main Product Photograph** (this automatically replaces the selected sample visual).
  4. Add confirmed details in **Full Description** and **Section 3 — Product Specifications**.
  5. Configure real pricing in **Section 4** (or keep **Contact for Price**) and set verified availability in **Section 5**.
  6. Uncheck **Sample / Illustrative Product (`is_demo`)** under **Section 6 — Publishing** and click **Save Product Changes**.
  7. Once saved with `is_demo` unchecked, the public **Sample** badge and illustrative disclaimer disappear automatically, and WhatsApp enquiry messages switch to requesting details for that confirmed product.

---

## 6. How Customer WhatsApp Enquiries Work

Every published product on `/products` shows:
- A **View Details** button opening full descriptions, specifications, and extra photographs.
- A **WhatsApp Enquiry** button (`+91 97306 02146`) with an appropriately worded prefilled message: real products reference their confirmed name/brand/model, while illustrative sample items explicitly ask whether a *similar* purifier is currently available.
