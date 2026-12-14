# Aarav Enterprises — Administrator Guide

This guide explains how to manage blog articles and page SEO settings on the Aarav Enterprises website without editing any code.

---

## 1. Creating the First Administrator Account

Administrator accounts are created from the server command line (there is no public sign-up page for security).

1. Open a terminal in the website project folder.
2. Run:
   ```bash
   php artisan admin:create
   ```
3. Enter the administrator's full name, email address, and a strong password (minimum 8 characters), then confirm the password.
4. Once created, you can use that email and password to sign in.

---

## 2. Signing In to the Admin Panel

1. Open `/admin/login` in your web browser (for example, `https://yourdomain.com/admin/login`).
2. Enter your administrator email address and password.
3. Click **Sign In to Admin Panel**.
4. You will arrive at the **Admin Dashboard** (`/admin/dashboard`), where you can view article counts, recent activity, and quick links.
5. Always click **Log Out** in the left sidebar when finished on a shared computer.

---

## 3. Creating a Blog Article

1. In the left sidebar, click **Create New Blog** (or go to `/admin/blogs/create`).
2. Enter a clear **Article Title** (the **URL Slug** is created automatically from your title).
3. Write a 1–2 sentence summary in **Short Excerpt / Introduction**.
4. Write the main article in **Main Article Content (Markdown)**:
   - Use the toolbar buttons (**H2**, **H3**, **Bold**, **Italic**, **Bullets**, **Numbered**, **Link**) or standard Markdown (`## Heading`, `- Bullet`, `1. Step`).
5. Choose a **Category** (you can add new categories under **Manage Blogs**) and confirm the **Author Name**.

---

## 4. Uploading a Featured Image

1. On the right-hand side of the article editor, find **Featured Image**.
2. Click the file picker and select a JPG, PNG, or WebP photograph (maximum 5 MB).
3. A preview of the image will appear immediately.
4. Fill in **Featured Image Alt Text** with a short, honest description of what the photograph shows (for accessibility and search engines).

---

## 5. Saving a Draft

1. Keep **Publication Status** set to **Draft (Hidden from public)**.
2. Click **Save as Draft**.
3. Draft articles are visible only inside the admin panel—customers and search engines cannot view them.

---

## 6. Previewing a Draft Before Publishing

1. Inside the article editor, you have two ways to preview:
   - Click the **Preview** tab above the content box to check heading and list formatting live.
   - Click **Save & Preview** (or **Open Admin Preview**) to see the full article page exactly as it will appear on the public website.
2. Preview pages carry a banner at the top and are hidden from search engines.

---

## 7. Publishing an Article

1. Review your title, content, featured image alt text, and the **Editorial SEO Guidance** checklist on the right side.
2. Optional: Set a **Publication Date & Time**.
   - Leave it blank to publish immediately.
   - Set a future date and time if you want the article to appear publicly only after that date/time.
3. Click **Publish Article**.
4. Published articles automatically appear on `/blog` and at `/blog/your-article-slug`.

---

## 8. Editing or Unpublishing an Article

1. Go to **Manage Blogs** (`/admin/blogs`).
2. Use the search box or **Status** / **Category** filters to locate an article.
3. Click **Edit** to update text, images, or SEO fields, then click **Update & Keep Published** (or **Save as Draft**).
4. To remove a published article from public view without deleting it, click **Unpublish** on the Manage Blogs table—it immediately becomes a draft again.
5. To remove an article permanently, click **Delete** and confirm.

---

## 9. Managing Page-Level SEO (5 Main Pages)

1. Click **Page SEO Settings** (`/admin/page-seo`) in the left sidebar.
2. You will see the five main pages: **Home**, **About Us**, **RO Products**, **RO Services**, and **Blog**.
3. Click **Edit SEO** beside any page.
4. Update:
   - **SEO Title** (aim for roughly 50–60 characters; leave blank to use the default page title)
   - **Meta Description** (aim for roughly 120–160 characters)
   - **Focus Keyword** and **Supporting Keywords** (editorial notes to keep your copy focused)
   - **Canonical URL Override** (normally leave blank)
   - **Social Sharing Image** (optional image shown when sharing the page link)
5. Check the **Metadata Snippet Preview** on the right, then click **Save Page SEO**.
6. Keep **Search Engine Indexing** set to **Indexable** unless you intentionally need to hide a page from search engines (changing to **Noindex** requires ticking a confirmation box).

---

## 10. Safely Changing an Article URL Slug

1. When editing an already-published article, edit the **URL Slug** field carefully (lowercase letters, numbers, and hyphens only).
2. A notice will appear confirming that the previous URL will be preserved.
3. When you save, the system automatically records a permanent `301` redirect from the old `/blog/old-slug` URL to the new `/blog/new-slug` URL so previously shared links and bookmarks continue to work without breaking.
