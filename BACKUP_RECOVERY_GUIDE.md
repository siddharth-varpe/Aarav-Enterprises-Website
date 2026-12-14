# Backup and Recovery Guide — Aarav Enterprises

Follow this procedure to protect the MySQL database and uploaded blog/SEO media assets. Never store database passwords inside shell scripts committed to version control, and never store backups inside `public/`.

---

## 1. What Must Be Backed Up

1. **MySQL Database (`aarav_enterprises`):** Stores `users`, `blogs`, `blog_categories`, `blog_slug_redirects`, `page_seos`, and `sessions`.
2. **Uploaded Media (`storage/app/public/`):** Stores featured blog images and social sharing (`og:image`) uploads.
3. **Environment Configuration (`.env`):** Stored securely in an encrypted password/secret vault (not inside public backups).

---

## 2. Backup Storage, Frequency & Retention Policy

- **Storage Location:** Secure off-server / private object storage or restricted backup directory outside the web root (e.g., `/var/backups/aarav-enterprises/`, `chmod 700`).
- **Frequency:**
  - Automated daily MySQL dump + daily incremental sync of `storage/app/public/`.
  - Mandatory manual pre-deployment backup before every code or migration release.
- **Retention:** Keep 14 daily backups, 4 weekly backups, and 3 monthly backups.

---

## 3. MySQL Backup Procedure

Use a restricted MySQL options file (`~/.my.cnf` with `chmod 600`) so credentials are never passed on the command line:

```ini
# ~/.my.cnf (chmod 600)
[mysqldump]
user=your_backup_user
password=your_backup_password
host=127.0.0.1
```

Run a consistent backup:

```bash
DATE=$(date +%F_%H%M)
mkdir -p /var/backups/aarav-enterprises
mysqldump --single-transaction --routines --triggers aarav_enterprises \
  | gzip > "/var/backups/aarav-enterprises/db_${DATE}.sql.gz"
```

---

## 4. Uploaded Assets Backup Procedure

```bash
DATE=$(date +%F_%H%M)
tar -czf "/var/backups/aarav-enterprises/media_${DATE}.tar.gz" \
  -C /var/www/aarav-enterprises/storage/app public
```

---

## 5. Database & Media Restoration Procedure

**Warning:** Never run restore commands against a live production database without first putting the app in maintenance mode (`php artisan down`) and taking a snapshot of the current state.

### Test Restoration on an Isolated Database First
A backup is verified only after testing restoration on an isolated database:

```bash
mysql -e "CREATE DATABASE IF NOT EXISTS aarav_restore_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
gunzip -c /var/backups/aarav-enterprises/db_YYYY-MM-DD_HHMM.sql.gz | mysql aarav_restore_test
mysql -e "SELECT COUNT(*) FROM aarav_restore_test.blogs; SELECT COUNT(*) FROM aarav_restore_test.page_seos;"
mysql -e "DROP DATABASE aarav_restore_test;"
```

### Production Recovery Steps
1. Enable maintenance mode: `php artisan down`
2. Restore MySQL dump:
   ```bash
   gunzip -c /var/backups/aarav-enterprises/db_YYYY-MM-DD_HHMM.sql.gz | mysql aarav_enterprises
   ```
3. Restore `storage/app/public/`:
   ```bash
   tar -xzf /var/backups/aarav-enterprises/media_YYYY-MM-DD_HHMM.tar.gz \
     -C /var/www/aarav-enterprises/storage/app
   ```
4. Verify `php artisan storage:link` and file permissions (`storage/` writable by web server).
5. Clear caches (`php artisan optimize:clear && php artisan optimize`), test key routes, and run `php artisan up`.
