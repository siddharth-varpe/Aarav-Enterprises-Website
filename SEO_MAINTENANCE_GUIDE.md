# SEO Maintenance Guide — Aarav Enterprises

Practical guide for maintaining healthy technical and content SEO through the Aarav Enterprises admin panel without modifying source code.

---

## 1. Managing Page SEO (`/admin/page-seo`)

1. Sign in at `/admin/login` and open **Page SEO Settings**.
2. Select **Edit SEO** for any of the five primary pages (`Home`, `About Us`, `RO Products`, `RO Services`, `Blog`).
3. Keep each page focused on its own distinct purpose:
   - **SEO Title:** Write a natural, clear title roughly **50–60 characters** long. Avoid repeating the exact same title across multiple pages.
   - **Meta Description:** Summarize what a customer actually finds on that page in roughly **120–160 characters**.
   - **Focus Keyword & Supporting Keywords:** Use these as editorial reminders to stay on topic. Do not force phrases unnaturally into sentences ("keyword stuffing").
   - **Search Engine Indexing:** Keep all five main pages set to **Indexable** unless you have a deliberate reason to hide a page.

---

## 2. Writing Useful Blog Content & Image Alt Text

- Write articles that genuinely help RO water purifier customers (e.g., maintenance awareness, preparing for a service visit, questions to ask before buying).
- Use clear Markdown headings (`##`, `###`) and short paragraphs.
- Always add descriptive **Featured Image Alt Text** explaining what is actually visible in the photograph (without stuffing location keywords).
- When publishing an article:
  - Published indexable articles automatically appear in `/sitemap.xml` and on `/blog`.
  - Unpublishing or deleting an article immediately removes it from `/blog` and `/sitemap.xml`.
  - Scheduled future-dated articles stay hidden until their publication date/time arrives.

---

## 3. How Slug Redirects Work

- Every blog article has a unique URL `/blog/{slug}`.
- If you edit an already-published article's URL slug, the CMS automatically saves a permanent `301` redirect from `/blog/old-slug` to `/blog/new-slug`.
- Change slugs only when genuinely needed for clarity; avoid changing slugs repeatedly.

---

## 4. Monitoring Indexing & Performance (Realistic Expectations)

- **Technical SEO vs. Rankings:** Clean metadata, valid sitemaps, and structured data help search engines crawl and understand your pages accurately. They **cannot guarantee** first-page Google rankings or specific traffic numbers.
- **Avoid Frequent Tweaks:** Do not rewrite SEO titles or focus keywords every week without real Search Console data—give pages time to be crawled and evaluated.

---

## 5. Monthly SEO & Local Accuracy Checklist

- [ ] Verify business phone (`+91 97306 02146`), email, address, and any newly confirmed operating hours or service areas are up to date across the website and Google Business Profile.
- [ ] Review `/admin/page-seo` to confirm all intended pages remain **Indexable** and have no unintended `noindex` flags.
- [ ] Review draft blog articles in `/admin/blogs` and publish any completed, owner-reviewed guides.
- [ ] Check Google Search Console (**Sitemaps**, **Page Indexing**, **Performance**, and **Core Web Vitals**) for crawl errors or unexpected drops.
- [ ] Check for broken links or missing images on recently published blog posts.
