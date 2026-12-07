# LoveConnect (TrustHeart) — cPanel / Shared Hosting Deployment Guide

This guide deploys the **split-install** layout: Laravel lives *above* the webroot
(`~/trustheart_app/`) and `public_html/` contains only the front controller and
static assets. `app/`, `.env`, `vendor/` and `storage/` are never web-accessible.

## 1. Upload

```
cpanel-home/
├── public_html/            ← upload the repo's public_html/ here
│   ├── index.php           (front controller → ../trustheart_app/)
│   ├── .htaccess           (HTTPS, rewrites, dotfile block, security headers)
│   ├── robots.txt
│   ├── css/ js/ images/
└── trustheart_app/         ← upload the repo's trustheart_app/ here (NOT inside public_html)
    ├── app/ bootstrap/ config/ database/ resources/ routes/ storage/ tests/
    ├── composer.json .env.example artisan
    └── (vendor/ created below)
```

> If your host only allows one webroot, use the fallback mode: upload
> `trustheart_app/` contents to a folder above `public_html` and keep
> `public_html/index.php` as-is — it auto-detects both layouts.

## 2. Install dependencies (no SSH?)

**Easiest — the site installs them itself.** While the app is not yet
installed, visiting the site runs an automatic *self-provision* step: the
front controller downloads the ready-made **`vendor-no-dev.zip`** from
**GitHub → Releases → `vendor-latest`** and installs it into a durable
`trustheart_shared/` directory **outside the Git deployment tree**, so
redeploys can never delete it. Reload the page when it says to.

**Durable state (important for Git deployments):** `vendor/`, `storage/` and
`.env` live in `trustheart_shared/` next to (not inside) the deployment
directory whenever that directory exists — e.g. for a repo deployed at
`~/domains/<domain>/public_html`, the shared root is
`~/domains/<domain>/trustheart_shared/`. A `git reset`/deploy that wipes
untracked files therefore never touches dependencies, logs, sessions, uploads,
`install.lock` or the installer-written configuration.

**Manual fallbacks:**
- Upload **`vendor-no-dev.zip`** (GitHub → Releases → `vendor-latest`) into the
  `trustheart_shared/` folder shown on the installation-check page and
  **Extract** it there (create the folder first if needed).
- **cPanel → Terminal:**
  ```bash
  cd ~/domains/<domain>/public_html/trustheart_app   # your app root
  composer install --no-dev --optimize-autoloader
  mkdir -p ../trustheart_shared && mv vendor ../trustheart_shared/
  ```
- Run `composer install --no-dev` locally (PHP 8.2+) and upload the generated
  `vendor/` folder into `trustheart_shared/`.

If anything is still missing, `public_html/install-check.php` renders a live
environment check (it appears automatically while `vendor/` is unresolvable).

- **With Terminal (cPanel → Terminal):**
  ```bash
  cd ~/trustheart_app
  composer install --no-dev --optimize-autoloader
  ```
- **Without SSH and without the release zip:** run `composer install --no-dev`
  locally on your machine (PHP 8.2+), then upload the generated `vendor/`
  folder into `trustheart_app/`.

> **Autoloader note (Part 22):** the in-tree `trustheart_app/vendor/` shipped
> in the repo is preferred; a vendor copy in `trustheart_shared/` is used only
> as a fallback and is automatically re-pointed at the real app root at load
> time (Composer resolves `App\` relative to the vendor parent directory).

## 3. Permissions

```bash
chmod -R 755 ~/trustheart_app/storage ~/trustheart_app/bootstrap/cache
# some hosts need group-writable:
chmod -R 775 ~/trustheart_app/storage ~/trustheart_app/bootstrap/cache
```

`public_html/` needs no write permissions (media is stored *above* the webroot
and served via signed, expiring URLs).

## 4. PHP version & extensions

In cPanel **MultiPHP Manager** select **PHP 8.2+** and in **PHP Extensions**
enable: `pdo_mysql, mbstring, openssl, curl, gd, intl, zip, fileinfo, bcmath, exif`.

## 5. Run the installer

Visit `https://yourdomain.com/install` and follow the 8 steps:

1. Requirements check (validates the split-install layout)
2. Database (create a MariaDB DB + user in cPanel → MySQL® Databases)
3. App settings (name, URL, `Africa/Nairobi`, EN/SW, KES)
4. Admin account (12+ char password)
5. Payment keys (Stripe, PayPal, M-Pesa Daraja, Pesapal, Paystack, SnapCashPay — all optional)
6. AI / SMS / email keys (20 + 20 + 20 providers — all optional)
7. Test email + test SMS
8. Finish → writes `.env`, `APP_KEY`, migrations + seeders, `storage/app/install.lock`

The installer locks itself afterwards (re-run only via CLI).

## 6. Cron jobs (cPanel → Cron Jobs)

```
* * * * * php /home/CPANELUSER/trustheart_app/artisan schedule:run >> /dev/null 2>&1
* * * * * php /home/CPANELUSER/trustheart_app/artisan queue:work --stop-when-empty >> /dev/null 2>&1
0 3 * * * php /home/CPANELUSER/trustheart_app/artisan backup:run >> /dev/null 2>&1
```

Replace `CPANELUSER` with your cPanel username. Run `queue:work` every minute
with `--stop-when-empty` (shared-hosting friendly), or keep a persistent worker
if your host allows it.

## 7. SSL

Use cPanel **AutoSSL** (or Cloudflare). The `.htaccess` force-redirects HTTP →
HTTPS and honours `X-Forwarded-Proto` behind proxies. Set `APP_URL` to the
`https://` URL.

## 8. Real-time chat (Reverb) — optional on shared hosting

Laravel Reverb needs a long-running process (WebSocket server). Options:

1. **VPS subdomain** (recommended): run `php artisan reverb:start` on a small
   VPS and point `REVERB_HOST` at it, or
2. **Polling fallback:** with no WebSocket server, the chat UI still works via
   the queued message endpoints (`/chat/{conversation}/messages`) polled by the
   UI every 5 s (already built in).

## 9. Email deliverability

Add **SPF**, **DKIM** and **DMARC** records for your sending domain
(cPanel → Email Deliverability shows the exact records). Use the admin
bulk-email provider picker to send through SMTP/SES/Mailgun/etc.

## 10. Post-deploy checklist

- [ ] `/up` returns 200
- [ ] `/install` redirects to `/` (installer locked)
- [ ] Login + OTP + face verification work
- [ ] Test purchase on a gateway in test mode clears
- [ ] Cron entries visible in `storage/logs/laravel.log` (`schedule:run` heartbeat)
- [ ] Backups appearing daily

## 11. Troubleshooting: 403 Forbidden on `/`

A 403 on the site root (while the host, domain and WAF are fine) is always one
of four things: **wrong deploy directory**, **missing entry file**,
**permissions**, or **an access rule**. Run these probes in order:

```bash
curl -sI https://pal.2bd.net/robots.txt      # 1. static file in webroot
curl -sI https://pal.2bd.net/index.php       # 2. front controller directly
curl -sI https://pal.2bd.net/public_html/    # 3. wrong-dir probe
curl -sI https://pal.2bd.net/                # 4. the failing request
```

| robots.txt | index.php | /public_html/ | Diagnosis | Fix |
|---|---|---|---|---|
| 200 | 200 | 404 | `index.php` missing/unreadable at webroot | `chmod 644 ~/public_html/index.php`; re-upload it |
| 404 | 404 | **200** | Repo root is the webroot (Git cloned into `~/public_html`) | Either let the shipped root shim absorb it (pull latest — `/.htaccess` + `/index.php` at repo root route into `public_html/`), or re-point the Git deploy one level up |
| 404 | 404 | 404 | Deploy landed in a nested folder (e.g. `~/public_html/Dating/`) | Re-point the Git **installation directory** to the folder whose contents must become the webroot, or move files up |
| 403 | 403 | 403 | Directory permissions or a host-level deny | `chmod 755 ~/public_html` (dirs) / `644` (files); check cPanel → Directory Privacy is off for `/` |
| 200 | **500** | 404 | Webserver fine, app boot failing | `tail ~/trustheart_app/storage/logs/laravel.log`; verify `../trustheart_app` sits next to `public_html` and `vendor/` exists |

Expected Hostinger paths (Business hosting, primary domain):

```
/home/CPANELUSER/                ← parent of the webroot
├── public_html/                 ← document root (fixed by cPanel)
│   ├── index.php  .htaccess  robots.txt  css/ js/ images/
└── trustheart_app/              ← Laravel app (sibling of public_html)
```

For **addon/subdomains** the document root is usually
`/home/CPANELUSER/domains/<domain>/public_html` — the same rule applies:
`trustheart_app/` sits *beside* that `public_html`, and the repo root is the
folder that contains both.

Quick permission repair (cPanel → Terminal):

```bash
find ~/public_html -type d -exec chmod 755 {} \;
find ~/public_html -type f -exec chmod 644 {} \;
chmod 644 ~/public_html/index.php
chmod -R 775 ~/trustheart_app/storage ~/trustheart_app/bootstrap/cache
```

Note: `public_html/.htaccess` deliberately allows `/.well-known/acme-challenge/`
through the dotfile block so AutoSSL renewals succeed. If you trimmed rules,
never drop that exception — an expired cert turns the whole site into errors.
