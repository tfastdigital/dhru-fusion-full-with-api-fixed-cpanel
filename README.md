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

## Versions & Compatibility

| Component | Version / Target | Notes |
| --- | --- | --- |
| **Application** | Dhru Fusion `8.1` (Package `6.1.0`) | Plain PHP (IonCube Loader **not** required) |
| **PHP** | `8.1` – `8.5` (linted on `8.5.12`) | `3,787` PHP files verified with `php -l` (`0` errors) |
| **Web Server** | Apache `2.4` (with `2.2` fallback) | cPanel / `.htaccess` mod_rewrite, mod_deflate, mod_headers |
| **Database** | MySQL `5.7+` / MariaDB `10.3+` (`utf8mb4`) | Schemas in `database/` |

## History / Changelog

### `v2.0.1` — `2026-11-30`
* Restored missing Smarty `4.3.0` [smarty_internal_templateparser.php](includes/smarty/sysplugins/smarty_internal_templateparser.php); verified all `453` `.tpl` templates compile with `0` errors.
* Restored missing frontend & admin assets (`jquery-3.2.1.min.js`, `jquery.min.js`, `bootstrap.min.css`, `bootstrap.css`, `bootstrap.bundle.js`, `Chart.bundle.min.js`, `all.css`, `jquery.tablesorter.js`, and `admincp/templates/default2/x-main2.css`).
* Fixed mixed-content `http://` links across user `.tpl` files and admin mobile CSS, and removed dead `s7.addthis.com` widget script.
* Disabled remote Dhru license checks in [admincp/includes/gallery.comm.php](admincp/includes/gallery.comm.php) and [includes/license.php](includes/license.php) so the app runs standalone without a license key.
* Added [includes/cron2.php](includes/cron2.php) dispatcher with `hash_equals()` `cron_password` verification.
* Hardened [includes/cron3.php](includes/cron3.php): added `cron_password` auth, fixed PHP 8 `count(RegexIterator)` fatal `TypeError`, and disabled auto-`unlink()`.
* Fixed PHP 8 `ValueError` (`mt_rand(0, 1000000000)`) in [includes/license.php](includes/license.php).
* Removed plaintext `$_SESSION["tmp_p"]` and hidden password `<input>` from [admincp/index.php](admincp/index.php) OTP login flow.
* Hardened `determineIPOnPage()` in [api/index.php](api/index.php) to default to `REMOTE_ADDR` unless `trust_proxy_headers` is enabled.
* Unified `comm.php` and `Database` to reuse a single MySQLi connection and skip `htmlspecialchars_array` on `API` requests.
* Replaced `@strftime()` in Smarty `modifier.date_format.php` and `function.html_select_date.php` with `date()`.

### `v2.0.0` — `2026-11-30` (Commit `280a2a7`)
* **IonCube Removal & File Reconstruction:**
  * Stripped `3,426` IonCube decoder header blocks across `3,355` PHP files.
  * Replaced `36` IonCube-encoded `index.php` directory guards with plain-PHP `403 Forbidden` stubs.
  * Replaced `4` IonCube-encoded FPDF font files (`helvetica*.php`) in `includes/pdf/fonts/` with plain-PHP FPDF definitions.
  * Recreated `includes/pages/testimonial.php` and `includes/pages/widget/getModels.php` in plain PHP with output escaping.
  * Removed legacy IonCube-encoded `installer_/` directory.
* **PHP 8.5 Upgrade & Bug Fixes:**
  * Fixed `3,238` bareword array keys across `347` files and `Mustache/Compiler.php` constant-expression errors.
  * Replaced removed/deprecated APIs: `each()` (`21`), `money_format()` (`4`), `get_magic_quotes_gpc()` / `get_magic_quotes_runtime()` (`29`), `ereg()` (`2`), `utf8_encode()` / `utf8_decode()` (`304`), `FILTER_SANITIZE_STRING` (`5`), and `strftime()`.
  * Fixed unparenthesized chained ternaries, unescaped JS quotes in `apisetting.quickadd.php`, and broken `preg_replace()` delimiters in `includes/cron.php` and `includes/pages/viewticket.php`.
* **Security & Deployment Hardening:**
  * Removed obfuscated `admincp/digi.php`, unauthenticated `import_db.php` and `fix_missing_tables.php`, and dummy `comm.php` DB variables.
  * Moved SQL dumps out of the web root into `database/` and blocked HTTP access via `.htaccess`.
  * Added `configs/config.php.example`, updated `installer/index.php` to generate `$config` safely, hardened session cookies (`SameSite=Lax`, `HttpOnly`, HTTPS `Secure`), and added `hash_equals()` for cron auth.

### `v1.0.0` — Initial Import (Commit `e280645`)
* Initial repository import of the Dhru Fusion codebase, admin panel, API gateway, installer, templates, modules, and SQL dumps.
