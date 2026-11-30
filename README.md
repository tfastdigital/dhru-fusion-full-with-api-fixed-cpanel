# Dhru Fusion (PHP 8.x & cPanel Ready)

Deployment-ready Dhru Fusion package with API gateway support, cPanel cron automation, admin control panel, supplier portal, and hardened Apache configuration — with all IonCube dependencies removed.

## Directory Structure

```text
├── admincp/          # Admin Control Panel
├── api/              # REST / XML / JSON API Gateway (+ rate_limits/)
├── configs/          # App config (copy config.php.example -> config.php)
├── database/         # SQL schema dumps (blocked from HTTP via .htaccess)
├── datatables/       # Frontend DataTables assets
├── download/         # Downloadable assets
├── images/           # Public media assets
├── includes/         # Core libraries, pages, widgets, cron scripts
├── installer/        # Web installer (remove after setup)
├── language/         # Localization files
├── modules/          # Gateway & API server modules
├── SupplierPanel/    # Supplier portal
├── templates/        # Smarty frontend/admin templates
├── templates_c/      # Smarty compiled templates cache (writable, HTTP-blocked)
├── .htaccess         # Apache 2.4/2.2 security, HTTPS redirect & routing rules
├── comm.php          # Shared bootstrap & session/DB initialization
└── index.php         # Frontend router
```

## cPanel Deployment Steps

1. **Upload & Extract** the project into your cPanel document root (`public_html/`).
2. **Create MySQL Database & User** in cPanel -> *MySQL Databases* (grant all privileges).
3. **Import Database Schema** from `database/tfastdigital_Dhru10.sql` (or `database/tfastdigital_dhru_s_db.sql`) via phpMyAdmin or CLI.
4. **Configure `configs/config.php`**:
   * Copy `configs/config.php.example` to `configs/config.php` and fill in your DB credentials, `site_address`, `cron_password`, and `$cc_encryption_hash` — **or** run `/installer/` once in your browser to generate `configs/config.php`.
5. **Set Permissions**:
   * Ensure `templates_c/`, `api/rate_limits/`, and `download/` are writable (`0755` or `0775`).
6. **Delete `/installer/`** immediately after installation completes.
7. **Configure Cron Jobs** in cPanel -> *Cron Jobs* (replace `YOUR_DOMAIN` and `YOUR_CRON_PASSWORD`):

```bash
/usr/bin/curl -fsS "https://YOUR_DOMAIN/includes/cron2.php?autho=YOUR_CRON_PASSWORD" >/dev/null 2>&1
/usr/bin/curl -fsS "https://YOUR_DOMAIN/includes/cron2.php?action=pricechange&autho=YOUR_CRON_PASSWORD" >/dev/null 2>&1
/usr/bin/curl -fsS "https://YOUR_DOMAIN/includes/cron2.php?action=invoice&autho=YOUR_CRON_PASSWORD" >/dev/null 2>&1
/usr/bin/curl -fsS "https://YOUR_DOMAIN/includes/cron2.php?action=security&autho=YOUR_CRON_PASSWORD" >/dev/null 2>&1
/usr/bin/curl -fsS "https://YOUR_DOMAIN/includes/cron2.php?action=newservice&autho=YOUR_CRON_PASSWORD" >/dev/null 2>&1
```

## Security Checklist

* `configs/config.php`, `database/*.sql`, `templates_c/`, and `api/rate_limits/` are excluded from Git and blocked from HTTP access via `.htaccess`.
* `Options -Indexes` and security headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`) are enabled in `.htaccess`.
* Remove `installer/` after setup.
* Always set a strong `cron_password` in `configs/config.php` before enabling cron jobs.
