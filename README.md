# Darsenne Website (`darsenne.co.in`)

Custom PHP 8.3 / HTML website for **Darsenne**, a B2B data and analytics consulting firm for retailers and consumer goods companies. Built for standard **Hostinger Web Hosting / Cloud Hosting (hPanel)** with zero on-server build steps.

## Project Structure

```text
├── public_html/            # Web root uploaded to domains/darsenne.co.in/public_html/
│   ├── index.php           # Single front controller
│   ├── .htaccess           # Clean URLs, HTTPS/www redirect, security & caching headers
│   └── assets/             # CSS, progressive JS, local Geist/Inter fonts, optimized WebP/JPEG images
├── private/                # Sibling private directory placed OUTSIDE public_html/
│   ├── bootstrap.php       # Safe config loading, HTTPS proxy checks, session/CSRF setup
│   ├── config/
│   │   ├── config.sample.php   # Copy to config.php on Hostinger with real DB/SMTP credentials
│   │   ├── site.php            # Navigation and global metadata
│   │   └── careers.php         # Single source of truth for hiring contact & open/closed role status
│   ├── content/            # File-based page copy, services, industries, examples, and articles
│   ├── database/schema.sql # MySQL/MariaDB table schema for Hostinger phpMyAdmin import
│   ├── src/                # Router, View, Seo, Database, Mailer, InquiryService
│   ├── templates/          # Layout, partials, and page views
│   └── vendor/             # Zero-Composer autoloader + bundled PHPMailer v7.4.1
├── tests/                  # Local route, journey, and headless browser checks
├── build-release.py        # Packages clean Hostinger archive (darsenne-hostinger.zip)
├── preview-router.php      # Local PHP dev server router mirroring .htaccess
├── HOSTINGER-DEPLOY.md     # Step-by-step Hostinger hPanel deployment runbook
└── darsenne-hostinger.zip  # Pre-built Hostinger deployment archive
```

## Local Preview

Requires PHP 8.3 (with `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`):

```bash
php -S 127.0.0.1:8080 -t public_html preview-router.php
```

Open `http://127.0.0.1:8080` in your browser.

## Deployment

Follow [HOSTINGER-DEPLOY.md](HOSTINGER-DEPLOY.md) to upload `darsenne-hostinger.zip`, import `private/database/schema.sql` in phpMyAdmin, configure `private/config/config.php`, and verify DNS and HTTPS.
