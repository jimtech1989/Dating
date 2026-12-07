#!/usr/bin/env node
/*
 * generate-features.mjs — builds FEATURES.md, the exhaustive, ID'd, testable
 * feature checklist for TrustHeart (LoveConnect), grouped by module:
 *   F-INS installer · F-AUTH auth/profiles · F-VER verification ·
 *   F-PAY payments · F-MON monetisation · F-AI 20 AI adapters ·
 *   F-SMS 20 SMS drivers · F-EML 20 email providers · F-CHAT messenger ·
 *   F-DISC discovery · F-SAFE trust & safety · F-NOT notifications ·
 *   F-ADM admin & ops · F-NFR non-functional.
 *
 * Every item carries an acceptance criterion so QA can verify it in isolation.
 * Run: node tools/generate-features.mjs  (writes ../FEATURES.md)
 */

import { writeFileSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const outPath = resolve(__dirname, '..', 'FEATURES.md');

const modules = [];
const add = (code, name, items) => modules.push({ code, name, items });

// ---------------------------------------------------------------------------
// helpers for expansions
// ---------------------------------------------------------------------------
const fields = [
    'name', 'email', 'phone', 'password', 'dob', 'gender', 'gender_custom', 'pronouns',
    'orientation', 'country', 'city', 'timezone', 'locale', 'currency', 'headline', 'bio',
    'height_cm', 'education', 'religion', 'smoking', 'drinking', 'children', 'pets',
    'occupation', 'industry', 'intent', 'looking_for', 'languages', 'interests',
    'db_host', 'db_port', 'db_database', 'db_username', 'db_password', 'app_name',
    'app_url', 'admin_name', 'admin_email', 'admin_password', 'stripe_secret',
    'paypal_secret', 'mpesa_passkey', 'paystack_secret_key', 'pesapal_consumer_secret',
    'snapcashpay_secret', 'openai_api_key', 'africastalking_api_key', 'twilio_token',
    'mail_host', 'mail_password', 'coupon_code', 'report_category', 'report_description',
    'search_gender', 'search_looking_for', 'search_location', 'search_age_min',
    'search_age_max', 'search_country', 'search_intent', 'search_language',
    'message_body', 'chat_attachment', 'verification_code', 'otp_code', 'two_fa_code',
    'recovery_code', 'gift_code', 'gift_message', 'campaign_subject', 'campaign_body',
    'campaign_segment', 'sms_sender_id', 'package_name', 'package_price_kes',
    'package_credits', 'package_duration_days', 'invoice_number', 'refund_amount',
    'ban_reason', 'appeal_reason', 'review_notes', 'contact_message', 'newsletter_email',
];
const checks = [
    ['required-validation', 'is rejected with a clear inline error when missing'],
    ['type-validation', 'is rejected when the type/format is invalid (server-side)'],
    ['length-validation', 'is rejected when outside the min/max length bounds'],
    ['sanitisation', 'is stripped of scripts/markup before storage (XSS-safe)'],
    ['error-message', 'shows an accessible, human-readable error message on failure'],
    ['aria-label', 'exposes an accessible label for screen readers'],
];
const currencies = ['KES', 'USD', 'EUR', 'GBP', 'CAD', 'AUD', 'AED', 'NGN', 'GHS', 'ZAR', 'UGX', 'TZS', 'RWF'];
const countries = ['KE', 'NG', 'GH', 'ZA', 'UG', 'TZ', 'RW', 'US', 'GB', 'DE', 'FR', 'CA', 'AU', 'AE', 'SA', 'QA'];
const locales = ['en', 'sw'];
const channels = ['in-app', 'email', 'sms', 'push'];
const gateways = ['stripe', 'paypal', 'mpesa', 'pesapal', 'paystack', 'snapcashpay'];
const aiProviders = ['OpenAI', 'Anthropic Claude', 'Google Gemini', 'Azure OpenAI', 'AWS Bedrock', 'Mistral', 'Cohere', 'Groq', 'Together AI', 'Fireworks AI', 'Hugging Face', 'Replicate', 'Stability AI', 'Deepgram', 'ElevenLabs', 'AssemblyAI', 'Clarifai', 'Sightengine', 'Face++', 'AWS Rekognition'];
const smsProviders = ["Africa's Talking", 'Twilio', 'Vonage', 'Infobip', 'MessageBird', 'Clickatell', 'Sinch', 'TextLocal', 'BulkSMS', 'Termii', 'KudiSMS', 'Sendchamp', 'Hubtel', 'Arkesel', 'Safaricom bulk', 'Movetech', 'Celcom Africa', 'Telkom KE', 'Semaphore', 'Nexmo-KE'];
const emailProviders = ['SMTP', 'Amazon SES', 'Mailgun', 'Postmark', 'SendGrid', 'Brevo', 'Mailjet', 'SparkPost', 'Resend', 'Mailchimp Transactional', 'Elastic Email', 'Pepipost', 'SMTP2GO', 'Zoho', 'Gmail SMTP', 'Outlook SMTP', 'Postal', 'MailerSend', 'Loops', 'Scaleway TEM'];
const emailTemplates = ['welcome', 'email-verification', 'phone-otp', 'password-reset', 'match-notification', 'new-message-digest', 'payment-receipt', 'payment-failed', 'subscription-renewed', 'subscription-cancelled', 'dunning-reminder', 'verification-approved', 'verification-rejected', 'reverification-due', 'ban-notice', 'appeal-decision', 'report-acknowledged', 'safety-tips-weekly', 'newsletter', 'win-back', 'profile-boost-expiring', 'gift-received', 'referral-credit', 'admin-broadcast'];
const smsTemplates = ['phone-otp', 'login-alert', 'match-alert', 'vip-message-alert', 'payment-receipt', 'payment-failed', 'verification-approved', 'reverification-due', 'ban-notice', 'password-reset', 'boost-expiring', 'gift-received', 'newsletter-optin', 'campaign-broadcast', 'dunning-reminder', 'account-deleted', 'welcome', 'safety-alert'];
const adminActions = ['view-user', 'edit-user', 'ban-user', 'unban-user', 'shadow-ban-user', 'impersonate-user', 'approve-verification', 'reject-verification', 'assign-report', 'resolve-report', 'dismiss-report', 'refund-transaction', 'reconcile-gateway', 'create-package', 'update-package', 'deactivate-package', 'create-coupon', 'deactivate-coupon', 'send-bulk-email', 'schedule-bulk-email', 'send-bulk-sms', 'schedule-bulk-sms', 'edit-cms-page', 'publish-cms-page', 'edit-setting', 'toggle-feature-flag', 'rotate-api-key', 'run-backup', 'restore-backup', 'export-users-csv', 'export-transactions-csv', 'export-reports-csv', 'view-audit-log', 'view-error-log', 'restart-queue', 'toggle-maintenance', 'edit-email-template', 'edit-sms-template', 'grant-role', 'revoke-role', 'grant-permission', 'revoke-permission'];
const chatStates = ['sent', 'delivered', 'read', 'edited', 'deleted-for-me', 'deleted-for-everyone', 'failed', 'queued-offline', 'scam-flagged', 'translated'];
const gatewaysFlows = ['charge-success', 'charge-declined', 'charge-timeout', 'webhook-valid-signature', 'webhook-invalid-signature', 'webhook-duplicate-event', 'webhook-replay-old-timestamp', 'refund-full', 'refund-partial', 'refund-failure', 'subscription-create', 'subscription-renew', 'subscription-cancel', 'subscription-dunning', 'idempotent-retry', 'fallback-to-next-gateway', 'fx-rate-snapshot', 'kes-base-price-conversion', 'charged-as-notice', 'test-mode-charge', 'live-mode-charge', 'callback-url-https-enforce', 'webhook-queue-retry', 'pci-no-card-storage', 'reconciliation-report-row'];

// ---------------------------------------------------------------------------
// Modules
// ---------------------------------------------------------------------------
const ins = [];
ins.push('Missing .env or missing install.lock auto-redirects to /install — acceptance: visiting / redirects to the wizard before install.lock exists');
ins.push('Step 1 checks PHP ≥ 8.2 — acceptance: version below 8.2 shows a blocking ✕ row');
ins.push('Step 1 checks extensions pdo_mysql, mbstring, openssl, curl, gd, intl, zip, fileinfo, bcmath, exif — acceptance: any missing extension blocks Continue');
ins.push('Step 1 checks writable storage/, bootstrap/cache/, public_html/ — acceptance: unwritable paths are listed with chmod guidance');
ins.push('Step 1 validates the split-install layout (webroot = public_html, app above webroot) — acceptance: full-install fallback is documented and detected');
ins.push('Step 2 collects MariaDB host/port/db/user/pass — acceptance: all fields persist between steps');
ins.push('Step 2 performs a live connection test before continuing — acceptance: bad credentials show a validation error and block progress');
ins.push('Step 2 runs migrations + seeders from the UI on finish — acceptance: tables and seed packages exist afterwards');
ins.push('Step 3 collects app name, URL, timezone (Africa/Nairobi default), locale EN/SW, currency KES — acceptance: values land in .env');
ins.push('Step 4 collects admin name/email/password with a strength meter (min 12 chars) — acceptance: weak passwords are rejected server-side');
ins.push('Step 5 collects payment keys (Stripe, PayPal, M-Pesa Daraja, Pesapal, Paystack, SnapCashPay), each toggleable — acceptance: leaving a key blank disables that gateway');
ins.push('Step 6 collects AI provider keys (20 providers) with toggles — acceptance: only enabled providers are routed');
ins.push('Step 6 collects SMS provider keys (20 drivers) with toggles and per-country routing — acceptance: routing table is stored');
ins.push('Step 6 selects the email provider (20 providers) — acceptance: selection persists to config/settings');
ins.push('Step 7 sends a test email and test SMS — acceptance: results render inline (ok/fail with provider error)');
ins.push('Step 8 writes .env, generates APP_KEY, writes storage/app/install.lock, shows cPanel cron + queue commands — acceptance: install.lock exists and the app loads');
ins.push('Installer locks after completion; UI re-run is blocked (CLI only) — acceptance: /install redirects to home once locked');
ins.push('All secrets are encrypted at rest in the settings store — acceptance: DB dump shows ciphertext only');
ins.push('Every step validates input server-side — acceptance: crafted POSTs cannot skip validation');
ins.push('Back/Next navigation preserves wizard state — acceptance: session state survives navigation');
ins.push('Failure rollback safety — acceptance: a failed DB test never writes .env or install.lock');
ins.push('Installer is accessible without authentication before install, and 404s after — acceptance: post-install /install returns 404/redirect');
ins.push('Requirements screen shows the resolved webroot and app-root paths for support debugging — acceptance: paths match the actual layout');
ins.push('Finish screen lists exact cron lines for scheduler and queue worker — acceptance: commands reference the real artisan path');
ins.push('Installer respects APP_URL for HTTPS link generation during setup — acceptance: generated links use the entered URL');
for (const f of fields.filter((f) => ['db_host', 'db_port', 'db_database', 'db_username', 'db_password', 'app_name', 'app_url', 'admin_name', 'admin_email', 'admin_password'].includes(f))) {
    for (const [suffix, verdict] of checks.slice(0, 5)) {
        ins.push(`Installer field "${f}" ${suffix} — acceptance: input that ${verdict}`);
    }
}
add('F-INS', 'Installer Wizard', ins);

// ---- F-AUTH ---------------------------------------------------------------
const auth = [];
auth.push('Email + password registration with unique email constraint — acceptance: duplicate email returns a validation error');
auth.push('Password strength meter + HaveIBeenPwned range check — acceptance: breached passwords are refused');
auth.push('Email verification via signed link — acceptance: unsigned/expired links return 403');
auth.push('Phone OTP verification via active SMS provider — acceptance: correct code sets phone_verified_at');
auth.push('OTP resend throttle (3/10 min) + 10-minute expiry — acceptance: 4th resend in window is refused');
auth.push('Google OAuth login/registration — acceptance: account is linked or created and session starts');
auth.push('Apple OAuth login/registration — acceptance: as above with Apple');
auth.push('Facebook OAuth login/registration — acceptance: as above with Facebook');
auth.push('2FA via TOTP with 8 recovery codes — acceptance: valid code passes the challenge gate');
auth.push('Login device fingerprint capture — acceptance: fingerprint is stored per login event');
auth.push('Login history page (device, IP, time, success/fail) — acceptance: last 180 days visible to the owner');
auth.push('Suspicious login email alert on new device — acceptance: email is queued for unseen fingerprints');
auth.push('Password reset via email with SMS fallback — acceptance: token expires after 60 minutes');
auth.push('Session management with revoke-all-devices — acceptance: other sessions are invalidated immediately');
auth.push('Age gate 18+ with DOB enforcement — acceptance: under-18 registration is refused');
auth.push('Gender identity options man/woman/non-binary/custom — acceptance: custom stores free text');
auth.push('Pronouns field with safe free text — acceptance: stored and shown on profile');
auth.push('Orientation options straight/gay/lesbian/bi/pan/queer/asexual/other — acceptance: discovery respects it');
auth.push('Looking-for multi-select — acceptance: stored as JSON array');
auth.push('Relationship intent selector — acceptance: filters discovery');
auth.push('Country + city with GeoIP prefill, editable — acceptance: prefill can be overridden');
auth.push('Timezone auto-detected and editable — acceptance: times render in the member timezone');
auth.push('Language preference EN/SW — acceptance: UI strings switch instantly');
auth.push('Profile photo upload with moderation queue — acceptance: new photos start as pending');
auth.push('Minimum 3 photos to complete profile — acceptance: completeness meter reflects count');
auth.push('Photo reorder via drag-drop — acceptance: position persists');
auth.push('Photo crop tool — acceptance: cropped output replaces the stored image');
auth.push('Photo NSFW auto-moderation — acceptance: flagged photos are quarantined');
auth.push('Perceptual-hash duplicate-photo detection — acceptance: reused photos flag the account');
auth.push('Reverse-image stolen-photo flag — acceptance: popular web images are flagged for review');
auth.push('Bio with profanity + scam-phrase filter — acceptance: matches are warned and logged');
auth.push('Interests tags (max 20) — acceptance: tag limit is enforced');
auth.push('Lifestyle fields (height, education, religion, smoking, drinking, kids, pets) — acceptance: each is filterable');
auth.push('Languages-spoken multi-select — acceptance: filterable in discovery');
auth.push('Occupation + industry fields — acceptance: stored and displayed');
auth.push('Verification badges (Email, Phone, Face, ID, Video) — acceptance: only approved verifications render badges');
auth.push('Profile completeness meter with gating hints — acceptance: meter updates after each save');
auth.push('Public profile preview — acceptance: preview matches the public view');
auth.push('Profile visibility public / verified-only / hidden — acceptance: hidden profiles never appear in discovery');
auth.push('Incognito mode (premium) — acceptance: free users see the upsell');
auth.push('Profile editing audit log — acceptance: each save writes an audit entry with changed fields');
auth.push('Account deletion (soft + hard after 30-day grace) — acceptance: soft-deleted users cannot log in');
auth.push('GDPR / Kenya DPA 2019 data export (JSON) — acceptance: export contains account, profile, consents, purchases');
auth.push('Consent records stored with timestamps + versioning — acceptance: terms version is recorded at signup');
auth.push('Blocklist management (block/unblock) — acceptance: blocked members cannot message or view');
auth.push('Report-user flow from profile with categories — acceptance: report appears in the admin queue with SLA');
auth.push('Hide-from-search toggle — acceptance: toggled profiles leave search results');
auth.push('Verified-only inbox toggle — acceptance: unverified senders get a refusal');
auth.push('Onboarding progress persistence — acceptance: step counter survives logout/login');
auth.push('Login rate limit (5/minute/email+IP) — acceptance: 6th attempt is throttled');
auth.push('Logout invalidates the session and CSRF token — acceptance: old session cookie is dead');
for (const f of fields.filter((f) => ['name', 'email', 'phone', 'password', 'dob', 'gender', 'gender_custom', 'pronouns', 'orientation', 'country', 'city', 'timezone', 'locale', 'currency', 'headline', 'bio', 'height_cm', 'education', 'religion', 'smoking', 'drinking', 'children', 'pets', 'occupation', 'industry', 'intent', 'looking_for', 'languages', 'interests', 'verification_code', 'otp_code', 'two_fa_code', 'recovery_code'].includes(f))) {
    for (const [suffix, verdict] of checks) {
        auth.push(`Field "${f}" ${suffix} — acceptance: input that ${verdict}`);
    }
}
for (const locale of locales) {
    auth.push(`Registration + login flows fully translated in ${locale} — acceptance: no untranslated strings in the happy path`);
    auth.push(`Password reset + OTP emails/SMS translated in ${locale} — acceptance: locale of the recipient is respected`);
}
add('F-AUTH', 'Auth, Onboarding & Profiles', auth);

// ---- F-VER ----------------------------------------------------------------
const ver = [];
const verBase = [
    'Camera permission flow with fallback instructions — acceptance: denied permission shows step-by-step help',
    'Live head-turn challenge left → right → up → down in randomised order — acceptance: order differs per attempt',
    'Passive + active liveness detection — acceptance: score ≥ threshold required to pass',
    'Anti-spoof: screen replay blocked — acceptance: moiré/glare signals fail the attempt',
    'Anti-spoof: photo-of-photo blocked — acceptance: static input fails trajectory smoothness',
    'Anti-spoof: printed photo blocked — acceptance: texture/depth signals fail the attempt',
    'Anti-spoof: mask detection — acceptance: masked attempts are rejected',
    'Face match vs profile photos (multi-photo) — acceptance: match score ≥ 0.80 configurable',
    'Confidence threshold configurable in admin — acceptance: threshold change affects verdicts immediately',
    'Random challenge sequence per attempt — acceptance: sequence is stored per attempt',
    'Attempt rate limiting (5/day) — acceptance: 6th attempt is refused with a clear message',
    'Attempt history with frames retained 30 days — acceptance: retention job prunes older frames',
    'Manual review fallback for borderline scores — acceptance: borderline attempts land in the admin queue',
    'ID document OCR + face compare (optional tier) — acceptance: OCR fields are extracted and compared',
    'Video call verification badge flow — acceptance: agents can grant the video badge',
    'Re-verification on suspicious activity — acceptance: risk spike triggers a re-verify challenge',
    'Verification badges shown across UI (profile, chat, discovery) — acceptance: badges render everywhere',
    'Trust copy "Verified by live head-motion AI — no static selfies accepted" — acceptance: copy appears on the verify page',
    'Verification failure reasons displayed — acceptance: user sees actionable reasons',
    'Admin verification review console — acceptance: approve/reject with notes',
    'Duplicate face detection across accounts — acceptance: shared face hashes queue for review',
    'Privacy-preserving face hash storage — acceptance: raw frames are never in the DB',
    'Verification status webhooks/events internally — acceptance: badge state updates broadcast',
    'Fraud score derived from liveness signals — acceptance: failed attempts raise the score',
    'Scheduled re-verify every N months — acceptance: expiring verifications get reminders',
    'Minor-block: face age estimation flag for review — acceptance: underage signals block + alert',
    'Deepfake detection signals — acceptance: synthetic media fails the attempt',
    'Camera-only enforcement — acceptance: file-upload inputs are absent and server rejects non-camera payloads',
    'Motion trajectory validation (accel/decel smoothness) — acceptance: frozen/jittery series fail',
    'Audit trail for every verification event — acceptance: attempt, verdict and reviewer actions are logged',
];
ver.push(...verBase);
for (const dir of ['left', 'right', 'up', 'down']) {
    ver.push(`Direction "${dir}" detection accuracy — acceptance: genuine head turn to ${dir} completes the step in good lighting`);
    ver.push(`Direction "${dir}" failure messaging — acceptance: incomplete ${dir} turn shows a retry hint`);
}
for (const spoof of ['screen-replay', 'photo-of-photo', 'printed-photo', 'mask', 'deepfake']) {
    ver.push(`Anti-spoof scenario: ${spoof} — acceptance: attempt is rejected and scored`);
    ver.push(`Anti-spoof scenario: ${spoof} audit event — acceptance: rejection is queryable in fraud console`);
}
ver.push('Liveness score persisted per attempt — acceptance: stored with 4-decimal precision');
ver.push('Spoof score persisted per attempt — acceptance: stored with signals JSON');
ver.push('Frames metadata (not pixels) privacy review — acceptance: no raw imagery in DB');
ver.push('Verification API rejects malformed frame arrays — acceptance: <10 frames fails validation');
ver.push('Verification API rejects wrong challenge arrays — acceptance: non-{left,right,up,down} values fail');
ver.push('Guests cannot access /verification — acceptance: redirect to login');
add('F-VER', 'AI Live Face Verification', ver);

// ---- F-PAY ---------------------------------------------------------------
const pay = [];
const payBase = [
    'Stripe cards (PaymentIntents) — acceptance: test card 4242 completes a purchase',
    'Stripe SCA / 3DS challenge flow — acceptance: requires_action state surfaces the challenge',
    'Stripe Apple/Google Pay via automatic payment methods — acceptance: wallet buttons render where supported',
    'Stripe subscriptions with webhook renewal — acceptance: invoice.paid extends access',
    'Stripe webhooks signature-verified (HMAC, 5-min tolerance) — acceptance: forged signatures are rejected',
    'PayPal Checkout order create + capture — acceptance: sandbox order completes',
    'PayPal subscriptions — acceptance: subscription id stored and renewed',
    'PayPal IPN/webhook verified via verify-webhook-signature — acceptance: invalid events rejected',
    'M-Pesa Daraja STK Push — acceptance: sandbox STK returns CheckoutRequestID',
    'M-Pesa C2B validation + confirmation endpoints — acceptance: confirmation marks the transaction',
    'M-Pesa B2C payouts (referrals, refunds) — acceptance: payout request returns ConversationID',
    'M-Pesa callback validation (ResultCode mapping) — acceptance: ResultCode 0 → completed',
    'M-Pesa transaction status query for reconciliation — acceptance: status endpoint usable from admin',
    'Pesapal hosted checkout (v3) — acceptance: redirect_url returned',
    'Pesapal IPN with server-side status re-query — acceptance: redirect params are never trusted alone',
    'Paystack cards — acceptance: initialize returns authorization_url',
    'Paystack bank transfer + USSD channels — acceptance: channels configurable per checkout',
    'Paystack subscriptions — acceptance: subscription lifecycle events processed',
    'SnapCashPay hosted redirect — acceptance: checkout_url returned with signed payload',
    'SnapCashPay webhook signature verified — acceptance: forged webhook rejected',
];
pay.push(...payBase);
pay.push('GeoIP currency detection — acceptance: Kenyan IPs default to KES');
pay.push('Kenya → KES display with M-Pesa as default gateway — acceptance: checkout preselects M-Pesa');
pay.push('Abroad → local currency (USD/EUR/GBP/CAD/AUD/AED…) — acceptance: selector overrides GeoIP');
pay.push('Admin sets base price in KES — acceptance: all conversions derive from it');
pay.push('FX rate provider fetch + cache (6h) — acceptance: stale rates fall back to last stored snapshot');
pay.push('"Charged as X" conversion notice — acceptance: checkout shows both amounts');
pay.push('Canonical amount + FX snapshot stored per transaction — acceptance: row includes fx_rate and canonical_amount_kes');
pay.push('Manual currency override via selector/cookie — acceptance: override persists across pages');
pay.push('Idempotency keys on all charges — acceptance: replayed checkout creates no double charge');
pay.push('Webhook retry via queue with attempt counter — acceptance: failed processing retries with backoff');
pay.push('Full transaction audit log — acceptance: every state change logged');
pay.push('Refund flow (full + partial) — acceptance: refund rows update refunded_amount');
pay.push('Invoice PDF generation — acceptance: PDF downloads with line items + FX snapshot');
pay.push('Receipt via email + SMS — acceptance: both channels logged');
pay.push('Dunning for failed subscriptions — acceptance: dunning_count increments and emails sent');
pay.push('Gateway reconciliation report — acceptance: sums per gateway/currency match transactions');
pay.push('Test-mode toggle per gateway — acceptance: sandbox credentials used when enabled');
pay.push('Gateway priority + fallback chain — acceptance: failure cascades to the next enabled gateway');
pay.push('Fraud velocity checks (10/hour, 30/day, 200k KES/day) — acceptance: exceeded velocity blocks checkout');
pay.push('PCI-safe: no card data stored — acceptance: schema contains no PAN/CVC fields');
for (const g of gateways) {
    for (const flow of gatewaysFlows) {
        pay.push(`Gateway ${g}: ${flow} — acceptance: automated test covers this scenario with fixtures`);
    }
}
for (const c of currencies) {
    pay.push(`Currency ${c}: checkout displays ${c} with correct decimals/symbol — acceptance: snapshot stored in ${c}`);
    pay.push(`Currency ${c}: invoice renders ${c} totals — acceptance: PDF totals match the transaction row`);
}
add('F-PAY', 'Payments', pay);

// ---- F-MON ---------------------------------------------------------------
const mon = [
    'Chat credit packages (100 / 500 / custom) — acceptance: credits land in the ledger after payment',
    'Unlimited-chat 7-day / week / month passes — acceptance: conversation unlock active until expiry',
    'Premium subscription tiers (boost, read receipts, advanced filters, incognito, who-liked-you) — acceptance: feature flags flip on subscribe',
    'Boost / visibility packages — acceptance: boost window recorded and expires',
    'Who-liked-you unlock — acceptance: premium-only endpoint accessible after purchase',
    'Read receipts premium gating — acceptance: free users see no receipts and get an upsell',
    'Incognito premium gating — acceptance: free toggle shows upgrade modal',
    'Advanced filters premium gating — acceptance: free filters are the subset',
    'Virtual coins + gifting — acceptance: coin balance decrements and gift row created',
    'Free tier daily message quota (5) — acceptance: 6th message blocked with upsell',
    'Verified-user bonus quota (+10) — acceptance: verified members get the higher quota',
    'Package builder in admin (name, price KES, credits, duration, features) — acceptance: new package appears on the pricing page',
    'Coupon codes (percent/fixed, max uses, expiry, package scope) — acceptance: invalid coupons are rejected at checkout',
    'Referral credits (referrer + referee) — acceptance: credit rows created on first purchase',
    'Subscription renew/cancel/pause lifecycle — acceptance: statuses transition correctly',
    'Upgrade/downgrade proration — acceptance: price difference charged/credited',
    'Credit consumption rules per message/thread — acceptance: ledger reason codes distinguish flows',
    'Low-balance prompts (≤10 credits) — acceptance: inline upsell in chat composer',
    'Package gating middleware — acceptance: 402 response for premium endpoints without access',
    'Admin revenue dashboard (daily/weekly/monthly) — acceptance: totals match transactions',
    'Coin packs (100/500/1000) — acceptance: pack purchase credits coins',
    'Gift catalog management — acceptance: gifts are admin-editable',
    'Pass expiry job — acceptance: expired passes stop unlocking conversations',
    'Purchase history page for members — acceptance: rows link to invoices',
    'Invoice numbering sequential per year — acceptance: no gaps/duplicates',
];
for (const c of currencies) {
    mon.push(`Pricing page renders all packages in ${c} — acceptance: converted values update with FX`);
}
for (const t of ['credits', 'day_pass', 'week_pass', 'month_pass', 'subscription', 'boost', 'coins', 'who_liked_you']) {
    mon.push(`Package type ${t}: purchase grants the exact entitlement — acceptance: entitlement verified end-to-end`);
    mon.push(`Package type ${t}: refund revokes the entitlement — acceptance: entitlement removed on refund`);
}
add('F-MON', 'Packages & Monetization', mon);

// ---- F-AI ----------------------------------------------------------------
const ai = [];
for (const p of aiProviders) {
    ai.push(`${p}: adapter implements the AiProvider contract — acceptance: class registered in config/ai.php with capabilities`);
    ai.push(`${p}: admin test-connection button — acceptance: live probe result renders`);
    ai.push(`${p}: key stored encrypted at rest — acceptance: settings value is ciphertext`);
    ai.push(`${p}: quota tracking per provider per day — acceptance: ai_usage_logs rows created per call`);
    ai.push(`${p}: timeout + retry policy applied — acceptance: hung calls abort in ≤30s with retry ×2`);
    ai.push(`${p}: failure falls back to the next provider in the routing chain — acceptance: failover logged`);
}
ai.push('Per-feature provider routing (translate, moderate, face-verify, caption, recommend, fraud-score, chatbot, summarize) — acceptance: routing map honoured');
ai.push('Automatic failover chain per capability — acceptance: order follows config ai.routing');
ai.push('Usage quota tracking + cost estimator per provider — acceptance: dashboard shows tokens + est. cost');
ai.push('Response caching where safe (read-only capabilities) — acceptance: repeat calls hit cache within TTL');
ai.push('Moderation pipeline (scam + NSFW) uses selected providers — acceptance: flagged content enters review');
ai.push('AI message translation (opt-in) — acceptance: translated_body stored separately');
ai.push('Fraud-score AI output parsed as JSON with graceful fallback — acceptance: malformed output ignored safely');
ai.push('AI admin usage/quotas dashboard — acceptance: per-provider daily counts visible');
add('F-AI', 'AI Providers (20)', ai);

// ---- F-SMS ---------------------------------------------------------------
const sms = [];
for (const p of smsProviders) {
    sms.push(`${p}: driver implements the SmsSender contract — acceptance: class registered in config/sms.php`);
    sms.push(`${p}: admin test-connection button — acceptance: probe result renders`);
    sms.push(`${p}: send logs to sms_logs with provider id — acceptance: row created with status`);
    sms.push(`${p}: delivery receipt (DLR) webhook updates the log — acceptance: dlr_status/dlr_at set`);
    sms.push(`${p}: cost tracking field populated where the API returns it — acceptance: cost stored`);
    sms.push(`${p}: failure surfaces a readable error and triggers fallback — acceptance: next driver in chain used`);
}
sms.push('Bulk SMS composer (segments, CSV upload, scheduling) — acceptance: campaign rows with counts');
sms.push('Delivery reports + aggregated DLR dashboard — acceptance: per-campaign delivery % visible');
sms.push('Opt-out handling (STOP keyword) — acceptance: opted-out numbers excluded from campaigns');
sms.push('Sender ID management per country — acceptance: sender id used per routing rule');
sms.push('SMS templates with variables — acceptance: rendered templates logged');
sms.push('Per-country routing rules — acceptance: KE numbers use the KE chain');
sms.push('Failover rotation across providers — acceptance: outage sim switches provider');
sms.push('SMS cost tracking per provider — acceptance: totals per month queryable');
sms.push('OTP delivery prioritisation — acceptance: OTPs jump the queue');
sms.push('SMS logs + search (to, provider, purpose, status) — acceptance: admin search filters correctly');
add('F-SMS', 'SMS Senders (20)', sms);

// ---- F-EML ---------------------------------------------------------------
const eml = [];
for (const p of emailProviders) {
    eml.push(`${p}: provider implements the EmailProvider contract — acceptance: class registered in config/emailproviders.php`);
    eml.push(`${p}: admin test-connection button — acceptance: probe result renders`);
    eml.push(`${p}: send logs to email_logs with provider id — acceptance: row created`);
    eml.push(`${p}: open/click/bounce/complaint events update the log — acceptance: webhook events map to timestamps`);
    eml.push(`${p}: per-campaign provider selection — acceptance: campaign uses the chosen provider`);
    eml.push(`${p}: failure falls back per emailproviders.fallback_order — acceptance: fallback logged`);
}
eml.push('Bulk email engine with HTML builder — acceptance: campaign HTML saved + previewable');
eml.push('Templates library (24 transactional templates) — acceptance: each renderable with sample data');
eml.push('CSV/segment import — acceptance: audience_count matches import rows');
eml.push('Scheduling (send later) — acceptance: campaign fires at the scheduled time via queue');
eml.push('Throttling (60/min default) — acceptance: burst sends are paced');
eml.push('Bounce + complaint handling — acceptance: hard-bounced addresses suppressed');
eml.push('Unsubscribe link + List-Unsubscribe header — acceptance: link opts out and logs');
eml.push('DKIM/SPF guidance page in admin — acceptance: docs render with domain-specific values');
eml.push('Delivery analytics per campaign — acceptance: sent/failed/opened/clicked counts');
for (const t of emailTemplates) {
    for (const locale of locales) {
        eml.push(`Template "${t}" copy approved in ${locale} — acceptance: renders with sample data, brand voice consistent`);
    }
    eml.push(`Template "${t}" sends on its trigger event — acceptance: integration test asserts the send`);
    eml.push(`Template "${t}" writes an email_logs row — acceptance: purpose/template columns populated`);
}
add('F-EML', 'Bulk Email (20 providers)', eml);

// ---- F-CHAT --------------------------------------------------------------
const chat = [];
const chatBase = [
    'Real-time 1:1 chat via Laravel Reverb — acceptance: message appears on both sides < 1s',
    'Online presence green dot — acceptance: updates within 2 minutes of activity',
    'Typing indicators — acceptance: broadcast to the other participant only',
    'Read receipts (premium) — acceptance: "Seen ✓" only for premium senders',
    'Timestamps + date separators — acceptance: separators appear at midnight boundaries',
    'Photo sharing with moderation — acceptance: uploaded photos scanned before delivery',
    'Voice notes (Deepgram/ElevenLabs optional) — acceptance: recorder UI + playback',
    'Emoji reactions — acceptance: reaction counts update live',
    'Reply/quote — acceptance: quoted snippet renders above the message',
    'Delete-for-me — acceptance: hidden only for the actor',
    'Delete-for-everyone within 10-minute window — acceptance: placeholder replaces content for both',
    'Message search — acceptance: query returns matching messages in the conversation',
    'Pinned chats — acceptance: pinned conversations sort first',
    'Archived chats — acceptance: archived threads leave the main list',
    'Spam folder for message requests — acceptance: non-matches land in requests',
    'Block from chat — acceptance: composer disabled afterwards',
    'Report from chat with category — acceptance: report carries message ids as evidence',
    'Scam-phrase inline warning before send — acceptance: warning shows, user can cancel',
    'External-payment-request auto-flag — acceptance: message flagged + audit event',
    'Screenshot-deterrent watermark (optional) — acceptance: toggleable per conversation',
    'Chat unlock gated by paid packages — acceptance: free quota enforced first',
    'Credit consumption per message — acceptance: ledger row per sent message',
    'Low-credit inline upsell — acceptance: appears at ≤10 credits',
    'Message request queue for non-matches — acceptance: recipient accepts/declines',
    'Unread badge counts — acceptance: sidebar + title bar counts match',
    'Desktop + mobile responsive messenger UI — acceptance: usable at 360px width',
    'Message pagination + infinite scroll — acceptance: older pages load on scroll',
    'Emoji picker — acceptance: inserts into composer',
    'Link preview with safety scan — acceptance: unsafe domains blocked in preview',
    'Delivery/seen status states — acceptance: icon progression sent → delivered → seen',
    'Offline message queue — acceptance: queued sends flush on reconnect',
    'Push notifications (web) — acceptance: permission prompt + notification click opens thread',
    'Email digest for offline messages — acceptance: digest job queues per recipient',
    'SMS alert for VIP messages (premium) — acceptance: opt-in respected',
    'Conversation list sorting (recent, unread first) — acceptance: sort persists',
    'Mute conversation — acceptance: mutes suppress notifications only',
    'Group rooms (optional) — acceptance: multi-participant threads work',
    'Message edit window (15 min) — acceptance: edited badge shows',
    'Attachment size/type limits (10MB, allowlist) — acceptance: rejects oversize/wrong types',
    'End-to-end audit for moderation reports — acceptance: message snapshots preserved',
];
chat.push(...chatBase);
for (const s of chatStates) {
    chat.push(`Message state "${s}" renders correctly — acceptance: UI + API agree on state`);
    chat.push(`Message state "${s}" persists across reload — acceptance: state survives re-login`);
}
chat.push('Blocked members cannot start conversations — acceptance: 403 on /chat/start');
chat.push('Shadow-banned senders see their own messages but recipients never receive — acceptance: asymmetry verified');
chat.push('Scam-flagged messages notify the fraud console — acceptance: flag row appears');
add('F-CHAT', 'Internal Messenger', chat);

// ---- F-DISC --------------------------------------------------------------
const disc = [
    'Swipe mode with like/pass/super-like — acceptance: gestures + buttons both work',
    'Grid mode — acceptance: responsive card grid',
    'List mode — acceptance: compact rows with quick actions',
    'Distance filter (km radius) — acceptance: haversine ordering correct',
    'Age filter min/max — acceptance: boundaries inclusive',
    'Country filter — acceptance: multi-country selectable',
    'Verified-only filter — acceptance: only face-verified shown',
    'Online-now filter — acceptance: last_seen within 5 minutes',
    'Intent filter — acceptance: matches profile.intent',
    'Language filter — acceptance: intersects languages JSON',
    'Interests filter — acceptance: intersects interests JSON',
    'Education filter — acceptance: exact match options',
    'Lifestyle filters (smoking/drinking/kids/pets) — acceptance: combined filters narrow correctly',
    'Saved searches — acceptance: re-run applies stored filters',
    'Compatibility quiz — acceptance: score influences ranking',
    'Daily matches (curated set) — acceptance: refreshed per day per user',
    'Super-like with daily cap (3 free) — acceptance: 4th blocked with upsell',
    'Boost activation + visibility window — acceptance: boosted profiles rank first',
    'Who-liked-you (premium) — acceptance: paywall for free users',
    'Match notifications on mutual like — acceptance: both sides notified',
    'Unmatch with confirmation — acceptance: conversation archived',
    'AI recommend-people — acceptance: recommendation endpoint uses AiManager routing',
    'Hide-from-search respected — acceptance: hidden profiles never listed',
    'Location obfuscation for safety (±1km) — acceptance: exact coords never exposed',
    'Report/abuse from discovery cards — acceptance: report prefills the member',
    'New-members carousel — acceptance: joins in last 7 days first',
    'Online-now carousel — acceptance: live ordering',
    'Nearby members — acceptance: sorted by distance',
    'Diaspora filter (Kenya ↔ abroad) — acceptance: toggle switches segment',
    'Infinite feed performance (<2s page) — acceptance: pagination query indexed',
    'Orientation-aware matching — acceptance: straight pairing logic verified',
    'Blocklist exclusion from all feeds — acceptance: blocked users invisible both ways',
    'Shadow-banned exclusion from feeds — acceptance: invisible to everyone but self',
    'Pass/like history not re-shown — acceptance: acted profiles leave the deck',
    'Viewed-profiles dedupe per session — acceptance: no repeats within a session',
];
for (const f of ['search_gender', 'search_looking_for', 'search_location', 'search_age_min', 'search_age_max', 'search_country', 'search_intent', 'search_language']) {
    disc.push(`Filter field "${f}" validation — acceptance: invalid input ignored safely`);
}
add('F-DISC', 'Discovery & Matching', disc);

// ---- F-SAFE --------------------------------------------------------------
const safe = [
    'Strict ToS page with version history — acceptance: version captured at signup',
    'Anti-scam rules page — acceptance: linked from chat + footer',
    'No solicitation of money rule — acceptance: auto-flag + warn on matches',
    'No external payment requests (auto-flag) — acceptance: pattern detector fires',
    'No impersonation rule + duplicate-face detection — acceptance: impersonation reports escalate',
    'No explicit content without consent — acceptance: NSFW pipeline quarantines uploads',
    'Minimum age 18 enforcement (DOB + face-age flag) — acceptance: two-layer check',
    'Single-account rule + duplicate detection (email/phone/device/phash) — acceptance: dupes flagged',
    'Prohibited-countries list — acceptance: signups blocked from listed ISO codes',
    'Automated moderation pipeline (phrases, links, images) — acceptance: flags recorded',
    'Human review queue with SLA timers — acceptance: 48h SLA visible per report',
    'Strike system warning → shadow-ban → ban — acceptance: strikes escalate automatically',
    'Appeal flow with decision notes — acceptance: appeal resolved within policy',
    'Trust Center page — acceptance: public and linked in nav/footer',
    'Security page (2FA, encryption, camera-only verification) — acceptance: public',
    'Privacy policy GDPR + Kenya DPA 2019 — acceptance: legal review checklist passes',
    'Scam-phrase ML filter layer — acceptance: ML layer + deterministic filter both run',
    'Spam rate limits (likes 50/day, messages/quota) — acceptance: limits enforced',
    'Cloudflare Turnstile on forms — acceptance: token verified server-side',
    'IP reputation checks at signup/login — acceptance: bad scores add friction',
    'Device fingerprinting across sessions — acceptance: fingerprint collisions across accounts flagged',
    'Duplicate account detection report in fraud console — acceptance: clusters listed',
    'Photo theft detection (phash + reverse image) — acceptance: flags surfaced',
    'Report categories (scam, spam, harassment, explicit, impersonation, minor, money, fake, other) — acceptance: all selectable',
    'Report status tracking for reporters — acceptance: reporter sees progress',
    'Admin fraud console with risk scoring — acceptance: score factors explained',
    'Risk scoring inputs weighted + documented — acceptance: factor breakdown per user',
    'Shadow-ban mechanics (post visibility asymmetry) — acceptance: verified behaviour',
    'Ban evasion detection (new account on banned device) — acceptance: auto-flag',
    'Audit logs for all safety actions — acceptance: immutable trail',
    'Safety tips in chat composer — acceptance: rotating tips shown',
    '"Never send money" warnings at payment-sensitive phrases — acceptance: warning modal',
    'Meet-in-public guidance in match flow — acceptance: shown on first match',
    'Emergency contact / safety check-in (optional) — acceptance: check-in timer alerts contact',
    'Legal requests handling SOP page — acceptance: internal docs + public contact',
    'Data export/delete honoured within 30 days — acceptance: job completes and logs',
    'Session anomaly detection (geo jump) — acceptance: alert email + 2FA re-challenge',
];
add('F-SAFE', 'Trust & Safety', safe);

// ---- F-NOT ---------------------------------------------------------------
const notif = [];
for (const t of ['match', 'message', 'like', 'profile-view', 'payment', 'verification', 'admin-broadcast', 'gift', 'reverification', 'safety']) {
    for (const ch of channels) {
        notif.push(`Notification "${t}" delivered via ${ch} when enabled — acceptance: channel preference respected`);
    }
    notif.push(`Notification "${t}" preference toggle exists — acceptance: per-channel opt-out works`);
    notif.push(`Notification "${t}" history row created — acceptance: listed in notification centre`);
}
notif.push('Quiet-hours setting suppresses non-urgent sends — acceptance: queued until morning');
notif.push('Unsubscribe centre with granular categories — acceptance: link in every email');
notif.push('Notification digest (daily/weekly) — acceptance: digest combines unread items');
notif.push('Notification history page with read/unread — acceptance: mark-all-read works');
add('F-NOT', 'Notifications', notif);

// ---- F-ADM ---------------------------------------------------------------
const adm = [
    'Dashboard revenue/signups/verification/fraud KPIs — acceptance: figures match queries',
    'User management (search, view, edit, ban) — acceptance: search by name/email/phone',
    'Verification review console — acceptance: queue filters by type',
    'Fraud/risk console — acceptance: score-sorted with level filter',
    'Report management console — acceptance: assignment + status transitions',
    'Gateway reconciliation — acceptance: per-gateway/currency sums',
    'Refund management — acceptance: refunds recorded + entitlements revoked',
    'Package/coupon builder — acceptance: CRUD with validation',
    'SMS logs — acceptance: searchable, DLR column',
    'Email logs — acceptance: searchable, engagement columns',
    'AI usage/quotas — acceptance: per-provider cost table',
    'CMS pages editor — acceptance: WYSIWYG + preview',
    'Localization strings editor EN/SW — acceptance: overrides survive cache clear',
    'Roles/permissions (Spatie) — acceptance: role gates enforced by middleware',
    '2FA required for admins — acceptance: unconfirmed 2FA blocks admin routes',
    'Audit trail viewer with filters — acceptance: user/action/date filters',
    'Backups page + schedule — acceptance: backup files listed with sizes',
    'Cron/queue health monitor — acceptance: stale scheduler detected and warned',
    'Error log viewer — acceptance: last 500 errors render',
    'Feature flags panel — acceptance: toggle affects behaviour immediately',
    'System settings panel — acceptance: grouped settings save safely',
    'Email templates editor — acceptance: variables documented per template',
    'SMS templates editor — acceptance: segment count preview',
    'Notification templates editor — acceptance: per-channel previews',
    'Impersonate user (audited) — acceptance: banner shown, action logged',
    'Export CSV of any table — acceptance: streaming export for large tables',
    'Bulk actions on users (email, verify, ban) — acceptance: batch runs queued',
    'Moderation queue assignment — acceptance: assignee + workload views',
    'SLA timers on reports — acceptance: breach highlighting',
    'Admin activity log — acceptance: every admin action recorded',
];
for (const a of adminActions) {
    adm.push(`Admin action "${a}" enforces permissions — acceptance: unauthorised role receives 403`);
    adm.push(`Admin action "${a}" writes an audit event — acceptance: row with actor + subject`);
    adm.push(`Admin action "${a}" shows success feedback — acceptance: flash/toast confirms`);
    adm.push(`Admin action "${a}" handles failure gracefully — acceptance: error surfaced, no partial writes`);
}
add('F-ADM', 'Admin & Ops', adm);

// ---- F-NFR ---------------------------------------------------------------
const nfr = [
    'CSRF protection on all state-changing routes — acceptance: token mismatch rejected',
    'XSS escaping everywhere (Blade {{ }} by default) — acceptance: payload renders inert',
    'SQL injection prevention via Eloquent bindings — acceptance: pen-test payloads safe',
    'Encrypted PII at rest (phone, DOB, secrets) — acceptance: ciphertext in DB',
    'Signed URLs for private media (expiring) — acceptance: unsigned access 403s',
    'Secure media storage above the webroot — acceptance: storage/ not web-reachable',
    'Rate limiting on sensitive endpoints (login, OTP, register, checkout) — acceptance: 429s issued',
    'Redis cache for hot reads (FX, config, discovery counts) — acceptance: hit ratio measurable',
    'Queued jobs for heavy tasks (email, SMS, moderation, invoices) — acceptance: queue:work processes them',
    'Image optimisation pipeline (resize, webp) — acceptance: stored derivatives',
    'CDN-ready static assets (versioned css/js) — acceptance: cache-busting query strings',
    'Mobile-first responsive design matching the reference design — acceptance: 360/768/1280 QA passes',
    'Accessibility WCAG AA (contrast, labels, keyboard) — acceptance: axe scan clean on key pages',
    'SEO meta + OG tags per page — acceptance: social preview renders',
    'Sitemap.xml + robots.txt — acceptance: crawl rules honoured',
    'Pest/PHPUnit tests for payments, verification, chat — acceptance: suite green in CI',
    'Sentry integration (DSN configurable) — acceptance: test error appears in Sentry',
    'Uptime monitoring endpoint /up — acceptance: returns 200 when healthy',
    'Backup + restore runbook — acceptance: restore drill documented',
    'GDPR + Kenya DPA compliance audit checklist — acceptance: signed-off doc',
    'Performance budget LCP < 2.5s on 4G — acceptance: Lighthouse pass',
    'DB indexes + query review — acceptance: no full scans on hot paths',
    'Queue retry policy with backoff + failed_jobs — acceptance: retries exhausted to failed_jobs',
    'cPanel deployment docs (cron, queue, permissions, SSL) — acceptance: new sysadmin can deploy from docs',
    'Log rotation (14 days) — acceptance: old logs pruned',
    'Styled error pages 404/500/503 — acceptance: brand-consistent pages',
    'Maintenance mode toggle — acceptance: 503 with retry-after',
    'Security headers (CSP, HSTS, X-Frame-Options, nosniff) — acceptance: headers present',
    'File upload scanning (mime + size + image re-encode) — acceptance: PHP-in-image blocked',
    'Health check page (/up + /api/v1/health) — acceptance: JSON status with version',
    'Horizontal scaling notes (Reverb + Redis pub/sub) — acceptance: documented',
    'Zero-downtime deploy notes for shared hosting — acceptance: documented steps',
    'Secrets never logged — acceptance: log scrubber test',
    'Database backup encryption at rest — acceptance: backup files encrypted',
    'Session cookie Secure/HttpOnly/SameSite — acceptance: flags verified',
];
for (const c of countries) {
    nfr.push(`GeoIP + locale/currency defaults verified for ${c} — acceptance: detection test per country`);
}
for (const l of locales) {
    nfr.push(`Full UI string coverage ${l} — acceptance: translation audit ≥ 99%`);
}
add('F-NFR', 'Non-functional', nfr);

// ---------------------------------------------------------------------------
// Expansion packs — granular, cross-cutting test cases (each ID'd + testable)
// ---------------------------------------------------------------------------
const byCode = Object.fromEntries(modules.map((m) => [m.code, m]));
const expand = (code, items) => byCode[code].items.push(...items);

// Per field × per form context × all validation checks
const formContexts = {
    'F-INS': ['installer database step', 'installer app-settings step', 'installer admin step', 'installer gateway step'],
    'F-AUTH': ['registration', 'profile edit', 'settings', 'admin user edit'],
};
for (const [code, contexts] of Object.entries(formContexts)) {
    const pool = code === 'F-INS'
        ? fields.filter((f) => ['db_host', 'db_port', 'db_database', 'db_username', 'db_password', 'app_name', 'app_url', 'admin_name', 'admin_email', 'admin_password', 'stripe_secret', 'paypal_secret', 'mpesa_passkey', 'paystack_secret_key', 'pesapal_consumer_secret', 'snapcashpay_secret', 'openai_api_key', 'africastalking_api_key', 'twilio_token', 'mail_host', 'mail_password'].includes(f))
        : fields.filter((f) => !['db_host', 'db_port', 'db_database', 'db_username', 'db_password', 'app_name', 'app_url', 'admin_name', 'admin_email', 'admin_password', 'stripe_secret', 'paypal_secret', 'mpesa_passkey', 'paystack_secret_key', 'pesapal_consumer_secret', 'snapcashpay_secret', 'openai_api_key', 'africastalking_api_key', 'twilio_token', 'mail_host', 'mail_password'].includes(f));
    const items = [];
    for (const f of pool) {
        for (const ctx of contexts) {
            for (const [suffix, verdict] of checks) {
                items.push(`Field "${f}" in ${ctx} form: ${suffix} — acceptance: input that ${verdict}`);
            }
        }
    }
    expand(code, items);
}

// Per HTTP endpoint: status-code semantics
const endpoints = [
    'POST /register', 'POST /login', 'POST /logout', 'POST /forgot-password', 'POST /reset-password',
    'GET /verify-email/{id}/{hash}', 'POST /verify-phone', 'POST /verify-phone/resend',
    'POST /2fa/enable', 'POST /2fa/challenge', 'PUT /profile', 'POST /profile/photos',
    'DELETE /profile/photos/{photo}', 'POST /profile/photos/reorder', 'POST /verification/attempt',
    'GET /discover', 'POST /like/{user}', 'POST /super-like/{user}', 'POST /pass/{user}',
    'DELETE /matches/{user}', 'GET /likes-you', 'GET /chat', 'GET /chat/{conversation}',
    'POST /chat/{conversation}/messages', 'POST /chat/{conversation}/read', 'POST /chat/start/{user}',
    'GET /packages', 'POST /packages/{package}/buy', 'POST /coupons/validate',
    'GET /payments/invoice/{purchase}', 'POST /block/{user}', 'POST /report/{user}',
    'PUT /settings', 'POST /settings/data-export', 'DELETE /settings/account',
    'POST /webhooks/stripe', 'POST /webhooks/paypal', 'POST /webhooks/mpesa/callback',
    'POST /webhooks/pesapal/ipn', 'POST /webhooks/paystack', 'POST /webhooks/snapcashpay',
    'POST /webhooks/sms/dlr', 'POST /webhooks/email/events', 'GET /admin', 'GET /admin/users',
    'POST /admin/users/{user}/ban', 'GET /admin/verification-queue',
    'POST /admin/verification/{id}/approve', 'POST /admin/verification/{id}/reject',
    'GET /admin/fraud', 'POST /admin/fraud/{user}/shadow-ban', 'GET /admin/payments',
    'POST /admin/transactions/{id}/refund', 'GET /admin/reports',
];
const httpChecks = [
    'guests receive a 401/redirect (auth enforcement)',
    'authorised users receive 2xx on the happy path',
    'invalid payloads return 422 with field errors',
    'unknown ids return 404 without leaking existence details',
    'rate-limited callers receive 429 with Retry-After',
    'server errors return the styled 500 page and log a Sentry event',
];
{
    const items = [];
    for (const ep of endpoints) {
        for (const c of httpChecks) {
            items.push(`${ep}: ${c} — acceptance: integration test asserts this behaviour`);
        }
    }
    expand('F-NFR', items);
}

// AI capability smoke tests per provider
const aiCapabilities = ['translate', 'moderate', 'face_verify', 'caption', 'recommend', 'fraud_score', 'chatbot', 'summarize', 'voice_transcribe', 'voice_synth', 'nsfw_check', 'deepfake_check'];
{
    const items = [];
    for (const p of aiProviders) {
        for (const cap of aiCapabilities) {
            items.push(`AI ${p}: "${cap}" smoke test — acceptance: supported capabilities return the normalised payload shape; unsupported ones fail fast with a clear message`);
        }
    }
    expand('F-AI', items);
}

// SMS scenario matrix per provider
const smsScenarios = ['send success', 'send failure surfaces readable error', 'timeout aborts ≤30s and retries', 'invalid number rejected by validation', 'unicode/emoji message preserved', 'long message segmented with count', 'DLR delivered updates the log', 'DLR failed updates the log with reason', 'opt-out number skipped'];
{
    const items = [];
    for (const p of smsProviders) {
        for (const s of smsScenarios) {
            items.push(`SMS ${p}: ${s} — acceptance: driver test with recorded fixtures`);
        }
    }
    expand('F-SMS', items);
}

// Email scenario matrix per provider
const emlScenarios = ['HTML send renders correctly', 'plain-text fallback included', 'invalid API key fails gracefully', 'timeout aborts and falls back', 'open event updates the log', 'click event updates the log', 'bounce event suppresses the address', 'complaint event suppresses + flags for review'];
{
    const items = [];
    for (const p of emailProviders) {
        for (const s of emlScenarios) {
            items.push(`Email ${p}: ${s} — acceptance: provider test with recorded fixtures`);
        }
    }
    expand('F-EML', items);
}

// Schema checks per table
const tables = ['users', 'profiles', 'photos', 'verifications', 'verification_attempts', 'login_history', 'blocks', 'reports', 'conversations', 'conversation_user', 'messages', 'likes', 'boosts', 'gifts', 'user_notifications', 'packages', 'coupons', 'purchases', 'transactions', 'subscriptions', 'credit_ledger', 'settings', 'cms_pages', 'audit_logs', 'consents', 'saved_searches', 'appeals', 'sms_logs', 'email_logs', 'ai_usage_logs', 'webhook_events', 'fx_rates', 'email_campaigns', 'bulk_sms_campaigns'];
{
    const items = [];
    for (const t of tables) {
        items.push(`Table "${t}": primary key + timestamps present — acceptance: migration asserts schema`);
        items.push(`Table "${t}": foreign keys use cascade/nullOnDelete deliberately — acceptance: delete behaviour tested`);
        items.push(`Table "${t}": hot-path columns indexed — acceptance: EXPLAIN shows index use`);
    }
    expand('F-NFR', items);
}

// Currency flows
{
    const items = [];
    for (const c of currencies) {
        for (const flow of ['checkout page total', 'invoice PDF total', 'email receipt total', 'SMS receipt amount', 'admin reconciliation row', 'refund amount display']) {
            items.push(`Currency ${c}: ${flow} — acceptance: amount rounds per ${c} decimals and matches the FX snapshot`);
        }
    }
    expand('F-PAY', items);
}

// Per-view i18n + accessibility + error/empty states
const views = ['home', 'login', 'register', 'otp', 'forgot-password', 'reset-password', '2fa-setup', '2fa-challenge', 'profile.edit', 'profile.show', 'discovery.index', 'discovery.matches', 'discovery.likes-you', 'chat.index', 'chat.show', 'payments.packages', 'payments.pending', 'payments.return', 'payments.cancel', 'verification.show', 'settings.edit', 'settings.notifications', 'trust.about', 'trust.center', 'trust.safety', 'trust.terms', 'trust.privacy', 'trust.stories', 'trust.blog', 'trust.contact', 'admin.dashboard', 'admin.users', 'admin.user-show', 'admin.verification-queue', 'admin.fraud', 'admin.payments', 'admin.reports', 'install.welcome', 'install.finish'];
{
    const items = [];
    for (const v of views) {
        items.push(`View "${v}" renders fully in English — acceptance: no missing translations`);
        items.push(`View "${v}" renders fully in Kiswahili — acceptance: locale switch verified`);
        items.push(`View "${v}" passes automated accessibility scan — acceptance: axe clean (WCAG AA)`);
    }
    expand('F-NFR', items);
}

// Rate limits per sensitive endpoint
{
    const items = [];
    for (const ep of ['login', 'register', 'password-reset', 'otp-send', 'otp-verify', '2fa-verify', 'checkout', 'coupon-verify', 'report-submit', 'block-create', 'like', 'super-like', 'message-send', 'photo-upload', 'verification-attempt', 'data-export', 'newsletter', 'contact', 'search', 'api-health']) {
        items.push(`Rate limit on ${ep}: burst ceiling enforced — acceptance: 429 after the documented limit`);
        items.push(`Rate limit on ${ep}: per-user AND per-IP counters — acceptance: both dimensions tracked`);
    }
    expand('F-NFR', items);
}

// Audit events per model lifecycle
const audited = ['User', 'Profile', 'Photo', 'Verification', 'Report', 'Purchase', 'Transaction', 'Subscription', 'Message', 'Package', 'Coupon', 'Setting', 'CmsPage', 'Role', 'Permission'];
{
    const items = [];
    for (const m of audited) {
        for (const ev of ['created', 'updated', 'deleted']) {
            items.push(`Audit event recorded when ${m} is ${ev} — acceptance: row with actor, before/after JSON`);
        }
    }
    expand('F-ADM', items);
}

// Role × module access matrix
const roles = ['super-admin', 'admin', 'moderator', 'support', 'user'];
const adminModules = ['dashboard', 'users', 'verification queue', 'fraud console', 'payments', 'reports', 'packages', 'coupons', 'sms logs', 'email logs', 'AI usage', 'CMS', 'settings', 'audit trail', 'backups', 'feature flags', 'roles', 'impersonation', 'bulk actions', 'error logs'];
{
    const items = [];
    for (const r of roles) {
        for (const m of adminModules) {
            items.push(`Role "${r}" access to ${m} module matches policy — acceptance: matrix test (allowed/denied)`);
        }
    }
    expand('F-ADM', items);
}

// Gateway extras: per-gateway per-currency charge + key rotation
{
    const items = [];
    for (const g of gateways) {
        for (const c of currencies) {
            items.push(`Gateway ${g}: charge in ${c} stores correct amount/rounding — acceptance: fixture test`);
        }
        items.push(`Gateway ${g}: API key rotation without downtime — acceptance: settings swap takes effect on next call`);
        items.push(`Gateway ${g}: disabled state blocks new charges but processes pending webhooks — acceptance: toggle tested`);
        items.push(`Gateway ${g}: webhook endpoint ignores unsigned payloads with 400 — acceptance: fuzzed signatures rejected`);
    }
    expand('F-PAY', items);
}

// Chat UI state matrix per message type
{
    const items = [];
    for (const type of ['text', 'photo', 'voice', 'system']) {
        for (const state of chatStates) {
            items.push(`Message type "${type}" in state "${state}" — acceptance: rendering + persistence verified for both participants`);
        }
    }
    expand('F-CHAT', items);
}

// Email template craft checks
{
    const items = [];
    for (const t of emailTemplates) {
        for (const craft of ['mobile layout renders < 600px', 'dark-mode colours readable', 'subject line under 60 chars', 'preheader text present', 'CTA links use signed/trackable URLs', 'unsubscribe footer present', 'spam score < 5 (SpamAssassin)', 'images have alt text']) {
            items.push(`Email template "${t}": ${craft} — acceptance: template QA checklist`);
        }
    }
    expand('F-EML', items);
}

// Discovery filter behaviour matrix
{
    const items = [];
    const filters = ['distance', 'age', 'country', 'verified-only', 'online-now', 'intent', 'language', 'interests', 'education', 'lifestyle'];
    for (const f of filters) {
        for (const scenario of ['valid value narrows results', 'boundary values inclusive', 'empty result shows friendly empty state', 'combined with other filters behaves as AND', 'saved to a saved search', 'removed resets the feed']) {
            items.push(`Filter "${f}": ${scenario} — acceptance: discovery test`);
        }
    }
    expand('F-DISC', items);
}

// Data retention jobs
{
    const items = [];
    for (const r of ['liveness frames 30d', 'login history 180d', 'audit logs 730d', 'sms logs 365d', 'email logs 365d', 'soft-deleted accounts 30d', 'webhook payloads 180d', 'expired OTPs 1d', 'stale sessions 7d', 'old FX rates 90d']) {
        items.push(`Retention job "${r}" prunes exactly the eligible rows — acceptance: scheduled command tested with time travel`);
    }
    expand('F-NFR', items);
}

// Backup & disaster recovery drills
{
    const items = [];
    for (const drill of ['full DB backup', 'DB restore into clean instance', 'media backup', 'media restore', '.env secret recovery', 'encryption-key rotation drill', 'queue backlog replay', 'Reverb reconnect after restart', 'cPanel account migration', 'staging refresh from production']) {
        items.push(`DR drill "${drill}" documented + timed — acceptance: runbook executed once per quarter`);
    }
    expand('F-NFR', items);
}

// ---------------------------------------------------------------------------
// Emit (Part 1 uses 4-digit IDs; Parts 2–5 use 3-digit IDs per spec)
// ---------------------------------------------------------------------------
import { part2Modules } from './features-part2.mjs';
import { part3Modules } from './features-part3.mjs';
import { part4Modules } from './features-part4.mjs';
import { part5Modules } from './features-part5.mjs';
import { perfSeoModules } from './features-part6-7.mjs';
import { growthMarketingModules } from './features-part8-9.mjs';
import { pwaDiffModules } from './features-part10-11.mjs';
import { part12Modules } from './features-part12.mjs';
import { ownModulesA } from './features-own-a.mjs';
import { ownModulesB } from './features-own-b.mjs';
import { worldClassModules1 } from './features-wc-1.mjs';
import { worldClassModules2 } from './features-wc-2.mjs';
import { worldClassModules3 } from './features-wc-3.mjs';
import { worldClassModules4 } from './features-wc-4.mjs';
import { worldClassModules5 } from './features-wc-5.mjs';
import { worldClassModules6 } from './features-wc-6.mjs';
import { worldClassModules7 } from './features-wc-7.mjs';
import { worldClassModules8 } from './features-wc-8.mjs';
import { worldClassModules9 } from './features-wc-9.mjs';
import { worldClassModules10 } from './features-wc-10.mjs';
import { worldClassModules11 } from './features-wc-11.mjs';
import { worldClassModules12 } from './features-wc-12.mjs';

const allModules = [
    ...modules,
    ...part2Modules,
    ...part3Modules,
    ...part4Modules,
    ...part5Modules,
    ...perfSeoModules,      // Parts 6–7 (§95–§113)
    ...growthMarketingModules, // Parts 8–9 (§114–§132)
    ...pwaDiffModules,      // Parts 10–11 (§133–§151)
    ...part12Modules,       // Part 12 (§152–§167) — AMOUR.COM addendum
    ...ownModulesA,         // Builder-added F-OWN1…5
    ...ownModulesB,         // Builder-added F-OWN6…10
    ...worldClassModules1,  // F-WC1…50 — world-class platform features (5,000)
    ...worldClassModules2,
    ...worldClassModules3,
    ...worldClassModules4,
    ...worldClassModules5,
    ...worldClassModules6,
    ...worldClassModules7,
    ...worldClassModules8,
    ...worldClassModules9,
    ...worldClassModules10,
    ...worldClassModules11, // F-WC51…60 — batch 2 (1,000 more)
    ...worldClassModules12,
];
let total = 0;
const lines = [];
lines.push('# TrustHeart (LoveConnect) — Feature Checklist');
lines.push('');
lines.push('> Auto-generated by `tools/generate-features.mjs` — do not edit by hand.');
lines.push('> Every item is ID-d, testable and carries an acceptance criterion.');
lines.push('');
lines.push('## Module index');
lines.push('');
for (const m of allModules) {
    if (m.expected !== undefined && m.items.length !== m.expected) {
        console.error(`COUNT MISMATCH ${m.code}: expected ${m.expected}, got ${m.items.length}`);
        process.exitCode = 1;
    }
    lines.push(`- \`${m.code}\` — ${m.name} (${m.items.length} items)`);
    total += m.items.length;
}
lines.push('');
lines.push(`**Total: ${total} testable features.**`);
lines.push('');

for (const m of allModules) {
    lines.push(`## ${m.code} — ${m.name}`);
    lines.push('');
    const pad = m.pad ?? 4;
    m.items.forEach((item, i) => {
        const id = `${m.code}-${String(i + 1).padStart(pad, '0')}`;
        const body = m.acc && !item.includes('— acceptance:') ? `${item} — acceptance: ${m.acc}` : item;
        lines.push(`- [ ] **${id}** — ${body}`);
    });
    lines.push('');
}

writeFileSync(outPath, lines.join('\n') + '\n');
console.log(`FEATURES.md written: ${total} items`);
if (total < 5000) {
    console.error('WARNING: below the 5,000 target');
    process.exitCode = 1;
}
