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

- **With Terminal (cPanel → Terminal):**
  ```bash
  cd ~/trustheart_app
  composer install --no-dev --optimize-autoloader
  ```
- **Without SSH:** run `composer install` locally on your machine (PHP 8.2+),
  then upload the generated `vendor/` folder into `trustheart_app/`.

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
