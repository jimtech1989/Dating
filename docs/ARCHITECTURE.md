# TrustHeart (LoveConnect) — Architecture

## Stack

| Layer | Technology |
| --- | --- |
| Framework | Laravel 11 (PHP 8.2+) |
| UI | Blade + Livewire 3 + Alpine.js + Tailwind CSS |
| Real-time | Laravel Reverb (WebSockets) + polling fallback |
| Database | MariaDB 10.6+ (InnoDB, utf8mb4) |
| Cache/Queue | Redis (falls back to database driver on shared hosting) |
| Tests | Pest / PHPUnit |

## Split-install layout

```
public_html/          webroot: index.php, .htaccess, css/js/images only
trustheart_app/       Laravel app: app/, config/, database/, storage/, vendor/, .env
```

`public_html/index.php` resolves `../trustheart_app/` first and falls back to a
full-install layout. Media lives in `storage/app/private` and is served only via
signed, expiring URLs (never a public symlink).

## Module map

```
app/
├── Enums/                 Gender, Orientation, Intent, VerificationType/Status,
│                          TransactionStatus, PackageType, ReportStatus
├── Events/                MessageSent, UserTyping (broadcast on Reverb)
├── Http/
│   ├── Controllers/       Install, Home, Trust, Auth/*, Profile, Discovery,
│   │                      Chat, Payment, Webhook, Settings, Verification,
│   │                      Admin/{Dashboard,Users,VerificationReview,Fraud,Payments}
│   └── Middleware/        EnsureInstalled, EnsureUserIsAdmin, EnsureTwoFactorPassed,
│                          Localization, TrackLoginDevice
├── Livewire/              Chat/Messenger, Verification/FaceLivenessCapture
├── Models/                33 Eloquent models (see database/migrations)
├── Notifications/         ReverificationRequired + channel notifications
├── Providers/             AppServiceProvider (managers, HTTPS forcing)
├── Services/
│   ├── Ai/                AiManager + 20 adapters behind Contracts\AiProvider
│   ├── Sms/               SmsManager + 20 drivers behind Contracts\SmsSender
│   ├── Email/             EmailManager + 20 providers behind Contracts\EmailProvider
│   ├── Payment/           PaymentManager + 6 gateways behind Contracts\PaymentGateway
│   ├── Verification/      FaceVerificationService, LivenessAnalyzer, AntiSpoofGuard
│   ├── Fraud/             FraudScorer, ScamPhraseFilter
│   ├── Chat/              ChatService, MessageGate (pay-to-chat rules)
│   ├── Billing/           CreditLedgerService
│   ├── Fx/                FxRateService (KES base + snapshots)
│   └── Geo/               GeoIpService (currency/timezone prefill)
└── Support/               Secrets (encryption at rest), AwsSigV4
```

## Key flows

### Live head-motion verification
Camera capture (Alpine `livenessCapture`) → randomised challenge (left/right/up/down)
→ frame series (yaw/pitch/t) → `FaceVerificationService::processAttempt()` →
`LivenessAnalyzer` (trajectory smoothness) + `AntiSpoofGuard` (moiré/glare,
Sightengine/Face++ spoof scores) → face match vs profile photos → approved /
in-review verdict + audit trail. **No static selfie upload path exists.**

### Payments
`PaymentController::checkout()` creates a `Purchase` (canonical KES + FX
snapshot + idempotency key) → `PaymentManager` charges the chosen gateway (or
fallback chain) → gateway redirects/STK → `WebhookController` →
`WebhookProcessor` (signature verify, `webhook_events` idempotency) →
transaction reconciliation → fulfilment (credits via `CreditLedgerService`,
pass/subscription activation) → receipt (email + SMS + PDF invoice).

### Pay-to-chat
`MessageGate` enforces, in order: blocks → verified-only inbox → scam-phrase
warning → unlocked conversation → credits → free daily quota (verified bonus).
Consumption writes to `credit_ledger`; low balance triggers the upsell.

## Data model (34 tables)

users · profiles · photos · verifications · verification_attempts ·
login_history · blocks · reports · conversations · conversation_user · messages ·
likes · boosts · gifts · user_notifications · packages · coupons · purchases ·
transactions · subscriptions · credit_ledger · settings · cms_pages · audit_logs ·
consents · saved_searches · appeals · sms_logs · email_logs · ai_usage_logs ·
webhook_events · fx_rates · email_campaigns · bulk_sms_campaigns (+ Spatie
permission tables, cache/jobs/sessions).

## Extensibility

- **Gateways/AI/SMS/email** are config-driven driver maps — add a class, register
  it in the matching config file, done.
- Events/listeners decouple fulfilment from payment webhooks.
- `settings` table (optionally encrypted values) holds runtime configuration so
  most admin toggles never need a deploy.
