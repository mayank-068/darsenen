# Hostinger Deployment Runbook — `darsenne.co.in`

This runbook explains how to deploy the Darsenne website (`darsenne-hostinger.zip`) to Hostinger Web Hosting or Cloud Hosting using **hPanel File Manager** and **phpMyAdmin**, without SSH, Composer, Node.js, or an on-server build.

> **Important boundary:** Uploading files to a live Hostinger account, replacing an existing site, and modifying live DNS records are separate production actions. Back up any existing site and verify DNS records before making changes.

---

## 1. Archive Structure (`darsenne-hostinger.zip`)

Inside `darsenne-hostinger.zip`, files are separated into two sibling directories:

- `public_html/` — Web-accessible public root (`index.php`, `.htaccess`, `assets/` with CSS, JS, local Geist/Inter fonts, and optimized images).
- `private/` — Private application code placed **outside** `public_html` (`bootstrap.php`, `config/config.sample.php`, `config/site.php`, `config/careers.php`, `content/`, `database/schema.sql`, `src/`, `templates/`, `vendor/phpmailer/`, `storage/`).

Nothing inside `private/` should ever be placed inside `public_html/`.

---

## 2. Add `darsenne.co.in` as a Custom PHP/HTML Website in hPanel

1. Log in to **Hostinger hPanel**.
2. Go to **Websites** → **Add Website** (or **Create or migrate a website**).
3. Choose **Custom PHP/HTML website** (do **not** select WordPress or Website Builder).
4. Enter the domain name `darsenne.co.in` and finish creating the hosting space.
5. Open **Files** → **File Manager** for `darsenne.co.in` and confirm the domain root path—typically:
   - Domain root: `domains/darsenne.co.in/`
   - Public web root: `domains/darsenne.co.in/public_html/`

---

## 3. Back Up Any Existing Deployment First

If `domains/darsenne.co.in/` already hosts an active site:

1. In **File Manager**, select everything inside `domains/darsenne.co.in/public_html/` (and any existing sibling private folder) and click **Archive** (`.zip`) or **Download** a full backup to your computer.
2. If the existing site uses a database, open **Databases** → **phpMyAdmin**, select that database, and click **Export** (`Quick`, `SQL`) to save a copy locally.
3. Keep the backup off-server or in a separate backup folder outside `public_html/`.

---

## 4. Upload and Place Public and Private Files

1. In **File Manager**, navigate to `domains/darsenne.co.in/` (one level **above** `public_html/`).
2. If you are replacing a default Hostinger placeholder (`default.php` inside `public_html/`), delete only the placeholder file after verifying your backup.
3. Upload `darsenne-hostinger.zip` into `domains/darsenne.co.in/` and click **Extract** (extract into `.` so the archive's `public_html/` merges cleanly into `domains/darsenne.co.in/public_html/` and `private/` sits beside it as `domains/darsenne.co.in/private/`).
   - **Alternative:** Extract `darsenne-hostinger.zip` locally first, upload the contents of `public_html/` into `domains/darsenne.co.in/public_html/`, and upload `private/` to `domains/darsenne.co.in/private/`.
4. Verify the final folder layout in `domains/darsenne.co.in/`:
   - `domains/darsenne.co.in/public_html/index.php`
   - `domains/darsenne.co.in/public_html/.htaccess` (enable "Show Hidden Files" in File Manager settings if you do not see `.htaccess`)
   - `domains/darsenne.co.in/public_html/assets/...`
   - `domains/darsenne.co.in/private/bootstrap.php`
   - `domains/darsenne.co.in/private/vendor/phpmailer/src/PHPMailer.php`
5. Delete `darsenne-hostinger.zip` from the server once extraction is verified.

---

## 5. Select and Confirm PHP 8.3

1. In hPanel, open **Advanced** → **PHP Configuration**.
2. Select **PHP 8.3** for `darsenne.co.in` and click **Save**.
3. Open **PHP Extensions** on the same screen (or PHP Info) and confirm these extensions are enabled (they are enabled by default on Hostinger):
   - `pdo_mysql`
   - `mbstring`
   - `openssl`
   - `json`

---

## 6. Create the Database and Import `schema.sql`

1. In hPanel, open **Databases** → **Management**.
2. Under **Create a New MySQL Database And Database User**, enter:
   - **Database name** (Hostinger prefixes it automatically, e.g., `u123456789_darsenne`)
   - **Username** (e.g., `u123456789_darsenne_u`)
   - **Strong password** (save this securely)
3. Click **Create** and note the exact database name, username, password, and host (`localhost` on standard Hostinger shared/cloud hosting).
4. Click **Enter phpMyAdmin** next to the newly created database.
5. In phpMyAdmin, select your database on the left sidebar, click the **Import** tab, choose `private/database/schema.sql` (from your local extracted copy), and click **Import**.
6. Confirm the `inquiries` table appears in the database structure.

---

## 7. Configure Private Settings, SMTP, and Inquiry Routing

1. In hPanel File Manager, open `domains/darsenne.co.in/private/config/`.
2. Duplicate `config.sample.php` and rename the copy to `config.php`.
3. Edit `private/config/config.php` carefully:
   - **App section:**
     - `'env' => 'production'` (use `'staging'` on non-public previews so search engines receive `X-Robots-Tag: noindex, nofollow` and `robots.txt` disallows crawling)
     - `'canonical_origin' => 'https://darsenne.co.in'`
     - `'enforce_https' => true`
     - `'enforce_canonical_host' => true`
     - `'debug' => false`
   - **Database section (`'db'`):**
     - `'driver' => 'mysql'`
     - `'host' => 'localhost'`
     - `'port' => 3306`
     - `'name'`, `'user'`, `'pass'` from Section 6.
   - **SMTP section (`'smtp'`):**
     - **If `darsenne.co.in` uses Hostinger Email:**
       - `'transport' => 'smtp'`
       - `'host' => 'smtp.hostinger.com'`
       - `'port' => 465` and `'encryption' => 'ssl'` (or port `587` with `'encryption' => 'tls'` for STARTTLS)
       - `'username'` and `'from_email'` set to your authorized sending mailbox (e.g., `noreply@darsenne.co.in`)
       - `'password'` set to that mailbox's password
     - **If `darsenne.co.in` uses another mail provider** (such as Google Workspace, Microsoft 365, or Zoho Mail):
       - Use that provider's authenticated SMTP host, port, TLS mode, and authorized sending mailbox/app-password credentials.
   - **Routing section (`'routing'`):**
     - `'recruiting' => ['to' => 'ananya@darsenne.co.in', ...]` (confirmed hiring contact)
     - Set `'to'` for `'project'`, `'partnership'`, and `'privacy'` to the monitored mailboxes you want to receive those inquiries.
     - Set `'support' => ['to' => '...', ...]` only if you want the Client Support fallback web form active; leave `'to' => ''` if clients should exclusively use their agreed project channel.
     - *Note:* Any route whose `'to'` address is left blank automatically renders a clear unavailable state instead of silently losing submissions.

---

## 8. Website DNS vs. Email DNS (Critical!)

Do **not** replace all DNS records blindly when connecting `darsenne.co.in` to Hostinger. Website hosting and email delivery use separate DNS records:

| Record Purpose | DNS Record Type(s) | What It Controls | Action When Launching Website |
| --- | --- | --- | --- |
| **Website** | `A`, `AAAA`, `CNAME` (`@`, `www`) | Which server serves `https://darsenne.co.in` | Update `@` (and `www` CNAME/A) to Hostinger's web IP only when authorized to cut over |
| **Email Routing** | `MX` | Where incoming emails to `ananya@darsenne.co.in` are delivered | **Preserve existing MX records** unless explicitly migrating email |
| **Email Authentication** | `TXT` (`v=spf1...`), `CNAME`/`TXT` (`_domainkey` DKIM), `TXT` (`_dmarc`) | Anti-spoofing and inbox deliverability for outbound email | **Keep your actual email provider's SPF, DKIM, and DMARC records intact** |

### Email Verification Checklist (Before & After Any Authorized DNS Change)
1. **Before touching DNS:** Record a snapshot/export of your current DNS zone (`A`, `AAAA`, `CNAME`, `MX`, and all `TXT` records). Send a test email from an external mailbox (e.g., Gmail) to `ananya@darsenne.co.in` and verify it arrives.
2. **If changing nameservers to Hostinger:** Re-create every existing `MX`, `SPF`, `DKIM`, and `DMARC` record in Hostinger's **DNS Zone Editor** *before* changing nameservers at your registrar. If your website sends SMTP via Hostinger Email (`smtp.hostinger.com`) while another provider handles mail—or vice versa—ensure your SPF `TXT` record authorizes the actual sending host without exceeding 10 DNS lookups and never publish two separate `v=spf1` records.
3. **After any authorized DNS change:** Re-verify `MX` and `TXT` records with a DNS lookup tool and send another test email from an external mailbox to `ananya@darsenne.co.in` to confirm incoming mail still delivers normally.

---

## 9. Enable HTTPS and Verify `www` Redirect

1. Once `darsenne.co.in` and `www.darsenne.co.in` point to Hostinger, open **Security** → **SSL** in hPanel and install/confirm the SSL certificate for both `darsenne.co.in` and `www.darsenne.co.in`.
2. Verify **Force HTTPS** in hPanel does not conflict with `.htaccess` (our `.htaccess` and `bootstrap.php` both check `HTTPS` and `HTTP:X-Forwarded-Proto` so Hostinger reverse proxies do not cause redirect loops).
3. Test in a browser or `curl -I`:
   - `http://darsenne.co.in/` → `301` to `https://darsenne.co.in/`
   - `https://www.darsenne.co.in/` → `301` to `https://darsenne.co.in/`
   - `https://darsenne.co.in/` → `200 OK`

---

## 10. Post-Deploy Release Verification & Privacy Checklist

Run these checks right after launch:

1. **Public routes return `200 OK`:**
   - `/`, `/services`, `/services/data-engineering`, `/services/reporting-bi`, `/services/inventory-planning`, `/services/managed-analytics`
   - `/industries`, `/industries/retail`, `/industries/consumer-goods`
   - `/work`, `/work/footwear-replenishment`, `/work/distributor-sales-reporting`
   - `/insights`, `/insights/retail-inventory-data-checklist`, `/insights/measuring-store-stockouts`, `/insights/evaluate-demand-forecasts`
   - `/about`, `/how-we-work`, `/data-handling`, `/careers`, `/careers/business-operations-intern`, `/contact`, `/client-support`, `/privacy`, `/robots.txt`, `/sitemap.xml`
2. **404 behavior:** Visit `/nonexistent-route-check` and confirm the HTTP status code is `404` (not `200`) and renders the helpful 404 recovery page.
3. **Private directory protection:** Confirm `https://darsenne.co.in/private/config/config.php` is unreachable (returns `404`).
4. **Live mail test (with designated test recipient):** Submit a test inquiry on `/contact`, confirm the confirmation receipt (`Thanks. We’ve received your inquiry.` + reference code), verify the row in phpMyAdmin `inquiries` (`submission_status = 'accepted'`, `notification_status = 'sent'`), and verify the email arrives at the designated test mailbox.
5. **Owner operational review:** Confirm your internal retention period for `inquiries` rows and recruiting emails, and schedule periodic cleanup/archival of old records in phpMyAdmin in line with your `/privacy` notice.

---

## 11. Finding & Following Up on Failed Email Notifications

Every valid form submission is saved in MySQL (`inquiries` table) **before** SMTP delivery runs. If SMTP temporarily fails, the visitor still receives a truthful confirmation and `notification_status` is recorded as `'failed'`.

To find and follow up on inquiries whose alert email failed:

1. Open **hPanel** → **Databases** → **phpMyAdmin** and select your Darsenne database.
2. Open the **SQL** tab and run:
   ```sql
   SELECT id, reference_code, inquiry_type, full_name, email, company,
          service_slug, industry_slug, project_ref, message,
          notification_recipient, notification_error, created_at
   FROM inquiries
   WHERE submission_status = 'accepted'
     AND notification_status IN ('failed', 'pending')
   ORDER BY created_at DESC;
   ```
3. Reply to the submitter from the appropriate Darsenne mailbox, and optionally mark the row handled after follow-up:
   ```sql
   UPDATE inquiries
   SET notification_status = 'sent',
       notified_at = UTC_TIMESTAMP()
   WHERE id = 123;
   ```

---

## 12. Editing the Internship or Closing Applications

All role details and open/closed status live in **one file**:
`domains/darsenne.co.in/private/config/careers.php`

- To **close applications**, edit `private/config/careers.php` in File Manager and change:
  ```php
  'is_open' => false,
  ```
- Save the file. Immediately (without any rebuild):
  - `/careers/business-operations-intern` stays live (`200 OK`), shows **Applications closed**, removes the `Apply by email` button, and links back to `/careers`.
  - `/careers` updates the internship card to **Applications closed**.
  - JobPosting structured data is automatically omitted.

---

## 13. Rollback Procedure

If an issue is discovered after release:

1. In **File Manager**, rename the current `domains/darsenne.co.in/public_html` to `public_html_failed` and `private` to `private_failed`.
2. Restore the backup folders (or extract your pre-release backup archive) back to `domains/darsenne.co.in/public_html` and `private`.
3. If database changes were made to an existing schema, restore the exported `.sql` backup in **phpMyAdmin**.
4. Clear browser cache / Hostinger LiteSpeed Cache (hPanel → **Advanced** → **Cache Manager**) and verify the previous site loads cleanly.
