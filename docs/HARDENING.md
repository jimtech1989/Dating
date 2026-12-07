# AMOUR.COM — Security Hardening Guide (Part 13)

> Defence-in-depth checklist for cPanel split-install deployments. Every layer
> is implemented in the repo; this document explains how to verify and operate
> them. Applies to `public_html/` (webroot) + `trustheart_app/` (app root).

## 1. Web server (Apache / cPanel)

| Layer | File | What it does |
|---|---|---|
| Front door | `public_html/.htaccess` | HTTPS redirect, scanner-probe 403/404, SQLi/XSS query-string blocks, sensitive-file denial, method restrictions (GET/POST/HEAD/OPTIONS only), CSP + HSTS + COOP/CORP headers, bad-bot blocking, PHP hardening flags, cache headers |
| Images | `public_html/images/.htaccess` | `php_flag engine off`, handler removal, script-file 403 — uploaded media can never execute |
| App root | `trustheart_app/.htaccess` | `Require all denied` (defence-in-depth if the vhost is ever misconfigured) |
| Storage | `trustheart_app/storage/.htaccess` | `Require all denied` |
| Caches | `trustheart_app/bootstrap/cache/.htaccess` | `Require all denied` |

**cPanel checks**
- Document root of the domain = `public_html` (never `trustheart_app`).
- PHP version 8.2+ with `expose_php = Off`, `display_errors = Off`, `allow_url_include = Off`.
- `MultiViews` and `Indexes` disabled (handled in `.htaccess`).
- Enable **ModSecurity** with the OWASP Core Rule Set in cPanel (recommended).
- AutoSSL enabled; HSTS header ships in `.htaccess` once HTTPS is live.

## 2. Application middleware (Laravel)

Every request passes the hardening stack registered in `bootstrap/app.php`:

1. **BlockExploitProbes** — scanner paths → 404, bad user-agents → 403,
   admin-banned IPs (`ip_blocks` table) → 403.
2. **SecurityHeaders** — CSP, HSTS, X-Frame-Options, nosniff, Referrer-Policy,
   Permissions-Policy, COOP/CORP; `no-store` on login/register/checkout/admin.
3. **InputSanitizer** (appended) — strips `<script>`, `on*=` handlers,
   `javascript:`/`vbscript:`/`data:text/html` vectors from all POST input.
4. **Throttle limits** — named limiters (`throttle:login`, `throttle:register`,
   `throttle:reset`, `throttle:otp`, …) configured from `config/security.php`.

Additional guarantees:
- **CSRF** on all web forms (Laravel middleware).
- **Blade auto-escaping** — `{{ }}` everywhere; the few `{!! !!}` uses render
  admin-managed CMS HTML only.
- **Eloquent/Query Builder only** — no string-interpolated SQL in the app.
- **Mass-assignment** — all models use `$fillable` allowlists.
- **Sessions**: `SESSION_DRIVER=database`, `http_only`, `same_site=lax`,
  `secure` (HTTPS forced via `URL::forceScheme`).
- **Passwords**: bcrypt 12+ rounds, history-5, lockout 15/4h.

## 3. Database

- Use a **dedicated MySQL/MariaDB user** for the app — grant only
  `SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, DROP` on the app
  database. **Never** use `root`.
- Sensitive columns are **encrypted at rest** (Laravel `Crypt::`):
  integration provider credentials, date-checkin emergency contacts.
- Financial + message ledgers are **append-only** (wallet entries, chat
  retention guard `Message::deleting → false`).
- Migration `2024_03_02_000001_security_hardening_and_world_class_tables`
  adds `ip_blocks` + `security_settings` (admin-editable hardening knobs).
- Run the `SecurityHardeningSeeder` — 24 security settings as DB rows.
- Take **encrypted backups** (cPanel backups → GPG/7z with a strong key,
  stored off-server). Verify a restore quarterly (see docs/OPERATIONS.md).

## 4. Environment (`.env`)

- `.env` lives in `trustheart_app/` — **outside the webroot**; `.htaccess`
  denies it anyway. File permissions `640` (owner + group read).
- `APP_ENV=production`, `APP_DEBUG=false` (the Hardening admin panel flags
  both if they drift), `APP_KEY` 32-byte base64 from `php artisan key:generate`.
- `TRUSTHEART_INSTALLED=false` until the installer completes; the installer
  writes `install.lock` and refuses to re-run.
- Provider keys (Stripe, M-Pesa, AI, SMS…) belong in the admin UI — they are
  stored **encrypted in the database**, not in `.env` (zero-hardcode policy).

## 5. Admin surface

- **Security Hardening** tab in the admin console runs a live audit
  (`HardeningService::audit()` → score /100 + findings) and manages IP blocks.
- Destructive admin actions (`admin.users.ban`, refunds, tenant updates) are
  listed in `config/security.php` `step_up_routes` for fresh re-auth.
- All admin actions are audit-logged (`AuditEvents`).

## 6. Verification (after deploy)

```bash
# 1. Lint (dev machine): node tools/lint-php.mjs   → 0 syntax errors
# 2. Security headers live:
curl -sI https://your-domain.com/ | grep -Ei 'content-security|strict-transport|x-frame|x-content'
# 3. Probe blocking:
curl -s -o /dev/null -w '%{http_code}\n' https://your-domain.com/phpmyadmin   # expect 404
curl -s -o /dev/null -w '%{http_code}\n' https://your-domain.com/.env         # expect 404
# 4. php artisan test --filter=SecurityHardening   → all green
# 5. Admin → Security Hardening panel → score ≥ 90
```

## 7. Response to compromise

1. Block the IP(s) in Admin → Security Hardening.
2. Rotate `APP_KEY` only with a maintenance window (session invalidation),
   rotate all provider keys in Admin → Settings (they re-encrypt on save).
3. Review `audit_logs` + `ip_blocks` + `webhook_deliveries` for the window.
4. Follow `docs/OPERATIONS.md` incident runbook and notify affected members
   within 72h when personal data is involved (GDPR + Kenya DPA 2019).
