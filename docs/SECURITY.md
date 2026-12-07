# TrustHeart (LoveConnect) — Security & Compliance

## Application security

- **CSRF** tokens on every state-changing form/API (`VerifyCsrfToken`).
- **XSS**: Blade escapes by default; user HTML is only rendered in CMS bodies
  after sanitisation; CSP + `X-Content-Type-Options`, `X-Frame-Options`,
  `Referrer-Policy`, HSTS set in `public_html/.htaccess`.
- **SQLi**: Eloquent/Query Builder bindings only — no raw string interpolation.
- **Auth**: bcrypt (12 rounds), session rotation on login, optional TOTP 2FA +
  recovery codes, mandatory 2FA for admins, login throttling (5/min), device
  fingerprint capture + new-device email alerts.
- **Rate limits** on login, registration, OTP, checkout, messaging and
  verification attempts.
- **Uploads**: mime + size allowlist, image re-encode, stored outside the
  webroot (`storage/app/private`), served via signed expiring URLs.
- **Secrets**: all API keys and PII written through `App\Support\Secrets`
  (AES-256-CBC via Laravel's encrypter, APP_KEY-encrypted at rest).
- **Webhooks**: every gateway verifies signatures (Stripe HMAC v1, PayPal
  verify-webhook-signature, Paystack HMAC-SHA512, SnapCashPay HMAC, M-Pesa
  result-code validation + server-side status re-query for Pesapal), with
  idempotency (`webhook_events` unique gateway+event_id) and queued retries.

## Verification & anti-fraud (the product's core)

- Live head-motion liveness only — the API accepts frame *series* from the
  camera pipeline; static uploads are structurally rejected.
- Anti-spoof: screen-replay moiré/glare heuristics + Sightengine/Face++
  spoof & deepfake scores + trajectory smoothness.
- Face match vs profile photos with configurable threshold; duplicate-face
  detection across accounts; face hashes stored (privacy-preserving), raw
  frames retained ≤ 30 days and pruned.
- Device fingerprinting, IP consistency, duplicate-account detection,
  perceptual-hash photo reuse detection, reverse-image flags.
- Scam-phrase + external-payment-request detection inline before send;
  strike system warning → shadow-ban → ban with an appeal flow.

## Privacy & compliance (GDPR + Kenya Data Protection Act 2019)

- Lawful-basis consent records (type + version + timestamp + IP) at signup.
- Data export (JSON) and account deletion with 30-day grace period.
- Purpose-limited retention table (`config/trustheart.php` → `retention`).
- Privacy policy covers the AI verification processing (liveness scoring),
  data categories, retention, processors (gateways, AI, SMS, email) and
  data-subject rights; DPO contact published.
- Prohibited-countries enforcement; 18+ age gate with DOB + face-age review flag.

## Operational security

- Split-install keeps `.env`, `vendor/`, `storage/`, `app/` outside the webroot;
  `.htaccess` blocks dotfiles and sensitive filenames as defence-in-depth.
- Audit trail (`audit_logs`) for every admin/safety action with before/after.
- Sentry for error telemetry; `/up` + `/api/v1/health` for uptime probes.
- Backup encryption + quarterly restore drills (see docs/OPERATIONS.md).
- Log rotation (14 days), no secret values in logs (scrubbed in drivers).
