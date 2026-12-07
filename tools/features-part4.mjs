// ---------------------------------------------------------------------------
// Part 4 — Features 3001–4000 (§56–§80) — 3-digit IDs.
// Titles transcribed verbatim from the Part 4 spec; acceptance appended per module.
// ---------------------------------------------------------------------------
export const part4Modules = [
    {
        code: 'F-DB', name: 'Database Schema (§56)', pad: 3,
        expected: 100,
        acc: 'table exists with columns, indexes on FKs/hot filters, and model casts documented',
        items: `users · profiles · profile_photos · profile_interests · profile_languages · verification_attempts · verification_frames · face_hashes · id_documents · devices · sessions · login_history · trusted_devices · 2fa_secrets · recovery_codes · consents · data_requests · deletion_requests · blocks · matches · likes · super_likes · profile_views · conversations · conversation_participants · messages · message_reactions · message_attachments · message_edits · message_deletions · voice_notes · calls · call_events · packages · package_versions · subscriptions · subscription_events · credits · credit_transactions · coupons · coupon_redemptions · referrals · referral_rewards · transactions · payment_methods · payment_attempts · webhook_events · invoices · refunds · disputes · currency_rates · countries · cities · timezones · locales · translation_keys · translations · notifications · notification_preferences · email_logs · sms_logs · push_logs · email_templates · sms_templates · push_templates · reports · report_evidence · report_actions · strikes · bans · ban_appeals · shadow_bans · scam_phrases · moderation_rules · moderation_rule_versions · moderation_queue · moderation_notes · ai_providers · ai_usage_logs · ai_fallbacks · sms_providers · sms_routes · email_providers · payment_providers · payment_provider_countries · feature_flags · feature_flag_overrides · experiments · experiment_assignments · audit_logs · admin_users · admin_notes · admin_tags · admin_actions · cms_pages · cms_revisions · blog_posts · faqs · testimonials · success_stories`.split(' · '),
    },
    {
        code: 'F-MIG', name: 'Migrations & Seeders (§57)', pad: 3,
        expected: 30,
        acc: 'migration/seeder runs clean up and down with deterministic data',
        items: `users migration · profiles migration · photos migration · verification migration · payments migration · subscriptions migration · credits migration · coupons migration · transactions migration · webhooks migration · chat migration · calls migration · reports migration · bans migration · appeals migration · moderation migration · ai migration · sms migration · email migration · audit migration · cms migration · countries seeder · currencies seeder · scam_phrases seeder · moderation_rules seeder · packages seeder · email_templates seeder · sms_templates seeder · ai_providers seeder · sms_providers seeder`.split(' · '),
    },
    {
        code: 'F-API', name: 'API Routes (§58)', pad: 3,
        expected: 50,
        acc: 'endpoint responds per OpenAPI contract with Sanctum auth, validation and rate limit',
        items: `POST /api/auth/register · POST /api/auth/login · POST /api/auth/refresh · POST /api/auth/logout · GET /api/me · PATCH /api/me · POST /api/me/photos · DELETE /api/me/photos/{id} · POST /api/me/verify-face · GET /api/me/verification-status · POST /api/me/devices · DELETE /api/me/devices/{id} · GET /api/discover · POST /api/likes · POST /api/super-likes · POST /api/matches/{id}/unmatch · GET /api/matches · GET /api/conversations · POST /api/conversations · GET /api/conversations/{id}/messages · POST /api/conversations/{id}/messages · PATCH /api/messages/{id} · DELETE /api/messages/{id} · POST /api/messages/{id}/reactions · POST /api/conversations/{id}/read · POST /api/reports · POST /api/blocks · DELETE /api/blocks/{id} · GET /api/packages · POST /api/checkout/stripe · POST /api/checkout/paypal · POST /api/checkout/mpesa · POST /api/checkout/paystack · POST /api/checkout/pesapal · POST /api/checkout/snapcash · POST /api/webhooks/stripe · POST /api/webhooks/paypal · POST /api/webhooks/mpesa · POST /api/webhooks/paystack · POST /api/webhooks/pesapal · POST /api/webhooks/snapcash · GET /api/me/credits · GET /api/me/subscriptions · POST /api/me/data-export · POST /api/me/delete · GET /api/countries · GET /api/currencies · GET /api/faqs · POST /api/contact · GET /api/health`.split(' · '),
    },
    {
        code: 'F-MW', name: 'Middleware (§59)', pad: 3,
        expected: 40,
        acc: 'middleware enforced on matching routes with a friendly redirect/403',
        items: `Auth · Guest · Verified email · Verified phone · Face-verified · Age 18+ · Country allowlist · Shadow-ban hide · Hard-ban block · Rate-limit auth · Rate-limit chat · Rate-limit search · Rate-limit report · Rate-limit payment · CSRF · Turnstile · Admin role · Admin 2FA · Admin IP allowlist · Installer-lock · Maintenance allowlist · Locale detect · Currency detect · Timezone detect · Security headers · Signed URL · Idempotency · Webhook signature · Feature-flag check · Subscription active · Credits sufficient · Verified-only messaging · Blocklist check · Session idle timeout · Force password change · Force verification · Force consent · Force profile complete · Geo-block · API throttle`.split(' · '),
    },
    {
        code: 'F-POL', name: 'Policies (§60)', pad: 3,
        expected: 30,
        acc: 'policy gates the action with deny-by-default and is covered by a test',
        items: `UserPolicy view · UserPolicy update · UserPolicy delete · ProfilePolicy view · ProfilePolicy update · PhotoPolicy update · PhotoPolicy delete · MessagePolicy view · MessagePolicy create · MessagePolicy update · MessagePolicy delete · ConversationPolicy view · ConversationPolicy create · ReportPolicy view · ReportPolicy create · ReportPolicy manage · BanPolicy manage · AppealPolicy create · AppealPolicy manage · PackagePolicy manage · CouponPolicy manage · TransactionPolicy view · RefundPolicy manage · ProviderPolicy manage · FeatureFlagPolicy manage · CmsPagePolicy manage · AuditLogPolicy view · ExportPolicy create · DeletionPolicy create · InstallerPolicy`.split(' · '),
    },
    {
        code: 'F-EVT', name: 'Events & Listeners (§61)', pad: 3,
        expected: 50,
        acc: 'event dispatched at its trigger and listeners run queued/idempotently',
        items: `UserRegistered · UserVerifiedEmail · UserVerifiedPhone · UserFaceVerified · UserFaceVerificationFailed · UserLoggedIn · UserLoggedInNewDevice · UserPasswordChanged · UserProfileUpdated · UserPhotoUploaded · MatchCreated · MatchRemoved · LikeSent · SuperLikeSent · MessageSent · MessageRead · MessageReported · UserBlocked · ReportCreated · ReportActioned · StrikeIssued · UserBanned · UserShadowBanned · BanAppealed · BanReversed · PaymentInitiated · PaymentSucceeded · PaymentFailed · SubscriptionStarted · SubscriptionCancelled · RefundIssued · CreditsConsumed · CreditsGranted · CouponRedeemed · ReferralCredited · SmsSendRequested · SmsDelivered · SmsFailed · EmailSendRequested · EmailDelivered · EmailBounced · PushSendRequested · AiCallFailed · ProviderDisabled · DataExportRequested · DataDeletionRequested · AdminActionPerformed · FeatureFlagChanged · QueueJobFailed · SchedulerFailed`.split(' · '),
    },
    {
        code: 'F-JOB', name: 'Jobs & Queues (§62)', pad: 3,
        expected: 50,
        acc: 'job queued (not inline), idempotent, retry-safe, with failure logging',
        items: `SendEmailJob · SendSmsJob · SendPushJob · SendBulkEmailJob · SendBulkSmsJob · ProcessPhotoUploadJob · ProcessPhotoVariantsJob · ProcessPhotoNsfwJob · ProcessPhotoDuplicateHashJob · ProcessVerificationFramesJob · ProcessIdOcrJob · ProcessScamScanJob · ProcessTranslationJob · ProcessAiModerationJob · ProcessFraudScoreJob · ProcessPaymentWebhookJob · ProcessMpesaCallbackJob · ProcessStripeWebhookJob · ProcessPaypalWebhookJob · ProcessPaystackWebhookJob · ProcessPesapalIpnJob · ProcessSnapcashWebhookJob · SendReceiptJob · SendInvoiceJob · GenerateReportPdfJob · ExportUserDataJob · DeleteUserDataJob · SyncCurrencyRatesJob · RecalculateMatchScoresJob · SendSavedSearchAlertsJob · SendNotificationDigestJob · SendReengagementJob · VerifyDnsJob · RotateSecretsJob · BackupDatabaseJob · PruneOldLogsJob · PruneOldSessionsJob · PruneOldNotificationsJob · PruneOldVerificationFramesJob · PruneOldAuditLogsJob · HealthCheckProvidersJob · RetryFailedWebhooksJob · ReconcilePaymentsJob · ReconcileSubscriptionsJob · DetectDuplicateAccountsJob · DetectPhotoReuseJob · DetectFaceReuseJob · FlagInactiveUsersJob · SendAdminDailyReportJob · SendAdminWeeklyReportJob`.split(' · '),
    },
    {
        code: 'F-CRON', name: 'Scheduled Tasks (§63)', pad: 3,
        expected: 30,
        acc: 'task scheduled on its cadence with logging and failure alerting',
        items: `Every minute: queue health check · Every minute: retry webhooks · Every 5 min: provider health check · Every 10 min: currency rate sync · Every 15 min: new-match digest · Every 30 min: unread-message digest · Every hour: saved-search alerts · Every hour: session cleanup · Every hour: queue restart · Every 6 hours: photo-hash recompute · Every 6 hours: face-hash recompute · Every 12 hours: duplicate-account scan · Every 12 hours: photo-reuse scan · Daily: admin report · Daily: payment reconciliation · Daily: subscription reconciliation · Daily: re-verification reminders · Daily: re-engagement emails · Daily: prune old logs · Daily: backup DB · Daily: backup files · Daily: verify backups · Daily: send scam-awareness tips · Daily: flag inactive users · Weekly: admin report · Weekly: backup rotate · Weekly: secret rotation check · Weekly: dependency audit · Monthly: retention purge · Monthly: financial export`.split(' · '),
    },
    {
        code: 'F-NOT3', name: 'Notifications Deep (§64)', pad: 3,
        expected: 20,
        acc: 'notification behaviour works with per-channel/per-type preferences and audit',
        items: `In-app notification center · Mark one read · Mark all read · Filter by type · Clear all · Pagination · Real-time push via Reverb · Badge counts · Mute type · Snooze type · Notification preference per channel · Notification preference per type · Notification audit log · Admin broadcast in-app · Admin broadcast scheduling · A/B test notification copy · Send-time optimization · Quiet hours respects timezone · Push permission prompt · Push token refresh handling`.split(' · '),
    },
    {
        code: 'F-RPTADM', name: 'Reporting & Analytics Admin (§65)', pad: 3,
        expected: 30,
        acc: 'admin metric computed from real data with CSV export',
        items: `Revenue by day · Revenue by country · Revenue by gateway · Revenue by package · Signups by day · Signups by country · Verification rate · Verification failure rate · Churn by tier · LTV estimates · Messages per user · Credits consumed · Reports per day · Report-action rate · Fraud blocks per day · SMS cost · Email cost · AI cost · Payment failure rate · Refund rate · Chargeback rate · Provider uptime · Provider latency · Queue backlog · Cron success rate · Error rate · Active users DAU/MAU · Retention D1/D7/D30 · Funnel completion · CSV export all`.split(' · '),
    },
    {
        code: 'F-GDPR', name: 'GDPR / DPA Deep (§66)', pad: 3,
        expected: 30,
        acc: 'right honoured end-to-end with consent/audit evidence',
        items: `Right to access flow · Right to rectification flow · Right to erasure flow · Right to restrict processing · Right to data portability · Right to object · Automated-decision transparency notice · Biometric consent separate · Biometric consent withdrawal · Processor list page · Data-retention per category · Data-minimization review · Privacy-impact assessment doc · Breach response plan · Breach 72h notification workflow · Consent log · Consent version log · DPO contact · Supervisory-authority contact · Kenya ODPC contact · Data-transfer mechanism doc (SCCs) · Third-country transfer map · Anonymization of analytics · Pseudonymization of logs · Encryption-at-rest evidence · Access log for PII · Deletion certificate · Export format JSON/CSV · Export bundle ZIP · Export delivery secure link`.split(' · '),
    },
    {
        code: 'F-SEO', name: 'Search Engine Extras (§67)', pad: 3,
        expected: 30,
        acc: 'markup/URL generated per page and validated (rich-results friendly)',
        items: `Meta title per page · Meta description per page · OG tags per page · Twitter card tags · Canonical URLs · Sitemap XML generated · Robots.txt · Structured data JSON-LD · Breadcrumbs · Hreflang tags EN/SW · Country landing pages · City landing pages · Blog CMS · Blog categories · Blog tags · Blog RSS feed · FAQ schema · Review schema · 301 redirect manager · 404 log viewer · 404 → 301 suggestions · Broken-link scan · Image alt text audit · Core Web Vitals page · Google Search Console verification · Bing verification · Yandex verification · Slug editable · Slug history redirects · Sitemap auto-ping`.split(' · '),
    },
    {
        code: 'F-MEDIA2', name: 'Media Pipeline (§68)', pad: 3,
        expected: 30,
        acc: 'pipeline step applied on upload with audit and secure storage',
        items: `Image upload temp storage · MIME sniffing · Extension whitelist · Virus scan optional · EXIF strip · GPS strip · Orientation correct · Resize to max 2000px · Generate thumb 200px · Generate medium 800px · WebP variant · AVIF variant · Blur placeholder generate · CDN push · Signed URL access · Private storage above webroot · Storage quota per user · Storage quota per tier · Video upload limits · Video transcode optional · Video thumbnails · Audio upload limits · Audio transcode optional · Attachment virus scan · Attachment MIME whitelist · Attachment auto-expire · Delete from CDN on remove · Delete from storage on remove · Audit media accesses · Retention purge job`.split(' · '),
    },
    {
        code: 'F-TEN', name: 'Multi-Tenancy Ready (§69)', pad: 3,
        expected: 10,
        acc: 'country scoping applied at data and UI level with a single-tenant default',
        items: `Single-tenant default · Country-based content separation · Country-based provider routing · Country-based pricing · Country-based legal docs (opt) · Country-based feature flags · Country-based moderation queue · Country-based admin scope · Country-based analytics · Country-based email templates (opt)`.split(' · '),
    },
    {
        code: 'F-INS2', name: 'Installer Deep (§70)', pad: 3,
        expected: 40,
        acc: 'installer step validates, reports clearly, and self-locks correctly',
        items: `Layout validator checks storage above webroot · Layout validator checks vendor above webroot · Layout validator checks .env above webroot · Layout validator checks public_html/index.php · Layout validator checks autoload path · Permissions checker per folder · Fix-permissions instructions page · DB connection test with details · Migration run output live · Migration failure with rollback · Seeder optional checkboxes · Admin creation with strength check · APP_KEY generation · APP_URL validation · Reverb config step · Queue driver config step · Redis config step · Storage link creation · Storage link existence validation · Cron docs generation · Queue-worker docs generation · Supervisor docs (if VPS) · Gateway key testing per gateway · AI key testing per provider · SMS key testing per provider · Email key testing per provider · Test email delivery · Test SMS delivery · Test push delivery · .env write confirmation · .env backup if exists · install.lock write · Installer route disabled after lock · CLI installer for locked re-run · Safe re-run detection · Environment detection (local/staging/prod) · Production safety warnings · Debug mode default off in prod · Log channel configuration · Health check post-install`.split(' · '),
    },
    {
        code: 'F-ANTI', name: 'Chat & Notification Anti-Spam (§71)', pad: 3,
        expected: 30,
        acc: 'anti-spam rule triggers deterministically, logs the trigger, and degrades gracefully',
        items: `Messages-per-minute limit · Messages-per-recipient limit · New-recipient limit per day · Link-only message block · Link-per-message limit · Phone number detection · Email-address detection · Social-handle detection · Crypto-wallet detection · Bank-account detection · M-Pesa number detection · URL shortener block · Repeated-message detection · Copy-paste mass-send detection · Generic greeting bot pattern · Rapid profile-view pattern · Rapid-like pattern · New-account gating · Unverified-account gating · IP-change pattern · Device-change pattern · Duplicate-device pattern · IP-velocity check · Chat-rate summary email to user · User self-lock cool-down · Admin spam-flag queue · Auto-disable suspicious · Strike for spam · Whitelist trusted accounts · Log all anti-spam triggers`.split(' · '),
    },
    {
        code: 'F-MOD', name: 'Moderation Console Deep (§72)', pad: 3,
        expected: 30,
        acc: 'moderation console action works end-to-end with audit and reporter feedback',
        items: `Unified moderation queue · Filters by type/severity/country · Sort by SLA · Auto-assign round-robin · Auto-assign by language · Auto-assign by country · Bulk actions · Side-by-side profile view · Side-by-side chat view · Evidence thumbnails · Evidence full-screen · Message-jump from report · Prior-reports view for user · Prior-actions view for user · Notes composer · Internal notes · Reviewer checklist · Decision form · Decision templates · Decision history · Overturn previous decision · Escalate to senior · Legal-hold flag · Notify reporter · Notify reported user · Ban + reason · Shadow-ban toggle · Strike + reason · Warning + reason · Download evidence ZIP (audited)`.split(' · '),
    },
    {
        code: 'F-PROV', name: 'Provider Health & Failover (§73)', pad: 3,
        expected: 20,
        acc: 'health/failover behaviour verified with circuit-breaker and audit log',
        items: `Health-check per AI provider · Health-check per SMS provider · Health-check per email provider · Health-check per payment gateway · Latency measurement · Error-rate measurement · Auto-disable failing provider · Auto-failover to next in chain · Alert admin on failure · Alert admin on recovery · Dashboard per provider · Per-country provider status · Test-send button per provider · Test-charge button per gateway (sandbox) · Failover audit log · Circuit-breaker pattern · Retry-backoff config · Timeout config per provider · Quota-tracking per provider · Cost-tracking per provider`.split(' · '),
    },
    {
        code: 'F-COPY', name: 'Trust Sales UX Copy (§74)', pad: 3,
        expected: 30,
        acc: 'copy rendered on its page per design, localised EN/SW',
        items: `Landing hero headline · Landing hero subhead · Landing CTA button text · Verification explainer headline · Verification explainer body · "Why we verify" FAQ · "How liveness works" FAQ · "How we protect you" FAQ · "How to report" FAQ · "How to block" FAQ · "How to cancel" FAQ · "How refunds work" FAQ · "How pricing works" FAQ · "How currency works" FAQ · "Is my data safe" FAQ · "Who sees my photos" FAQ · "What is biometric data" FAQ · "Is 2FA available" FAQ · Pricing page headline · Pricing page hero · Pricing KES table · Pricing USD table · Pricing conversion notice · Trust badges bar · Footer safety links · Footer legal links · Footer provider logos · Checkout trust microcopy · Verification badge tooltip · Report success copy`.split(' · '),
    },
    {
        code: 'F-NURTURE', name: 'Onboarding Emails & SMS Deep (§75)', pad: 3,
        expected: 20,
        acc: 'message scheduled at its milestone, consent-respecting, frequency-capped',
        items: `Day-0 welcome · Day-1 verification reminder · Day-2 profile-photo tips · Day-3 first-match push · Day-5 trust-tips email · Day-7 upgrade-offer email · Day-10 re-engagement if inactive · Day-14 survey email · Day-30 loyalty offer · Day-60 win-back · Day-90 win-back · New-match SMS · New-message SMS · Verification-needed SMS · Subscription-expiring SMS · Birthday greeting · Anniversary of signup · Seasonal campaigns · Country-targeted campaigns · Referral reminder`.split(' · '),
    },
    {
        code: 'F-CHAT4', name: 'Chat Performance (§76)', pad: 3,
        expected: 20,
        acc: 'performance target met in chat under the load checklist',
        items: `Message pagination cursor · Virtualized list · Debounced scroll · Optimistic send · Retry on failure · Offline queue · Background sync · Push-to-foreground sync · Typing throttle 2s · Presence heartbeat 30s · Presence-away 5min · Reconnect backoff · Channel authorization · Message size limit enforced · Attachment progress · Attachment resume · Attachment thumbnail prefetch · Image lazy-load · Conversation list lazy-load · Cursor-based search`.split(' · '),
    },
    {
        code: 'F-SEC2', name: 'Provider Keys & Secrets (§77)', pad: 3,
        expected: 20,
        acc: 'key handling verified: encrypted at rest, masked in UI, rotation audited',
        items: `Provider keys encrypted (Laravel Crypt) · Keys never logged · Keys masked in UI · Key rotation from admin · Rotation audit log · Rotation reminder · Key test on save · Key test on rotation · Key scopes documented · Key sharing warnings · Separate keys per environment · Dev sandbox keys · Production live keys · Sandbox/live toggle · Sandbox badge in UI · Live-charge warning · Webhook secret rotation · Webhook secret verification · APP_KEY rotation runbook · Passphrase-protected backups`.split(' · '),
    },
    {
        code: 'F-BK', name: 'Data Backup & Restore (§78)', pad: 3,
        expected: 20,
        acc: 'backup/restore path tested with verification job and audit log',
        items: `Daily DB backup · Daily file backup · Encrypted backups · Off-site backup · Backup retention 30 days · Weekly archive 90 days · Monthly archive 1 year · Backup verification job · Restore test monthly · Restore UI in admin · Restore dry-run · Restore from off-site · Backup status dashboard · Backup failure alert · Manual backup button · Backup download (encrypted) · Restore audit log · Media backup · Log backup · Backup key management`.split(' · '),
    },
    {
        code: 'F-DOC', name: 'Developer Docs & Handover (§79)', pad: 3,
        expected: 30,
        acc: 'doc exists, accurate, and linked from README/docs index',
        items: `README · Architecture overview · Folder structure doc · public_html deployment doc · Environment variables doc · Provider integration doc · AI provider config doc · SMS provider config doc · Email provider config doc · Payment gateway config doc · Webhook setup doc · Cron setup doc · Queue setup doc · Reverb setup doc · Media storage doc · Backup/restore doc · Installer doc · Feature flag doc · Moderation console doc · Fraud console doc · API doc (OpenAPI) · Webhooks doc · GDPR doc · Kenya DPA doc · Testing doc · Deployment checklist · Rollback checklist · On-call runbook · Incident response doc · Changelog`.split(' · '),
    },
    {
        code: 'F-BRAND', name: 'Cosmetic & Brand (§80)', pad: 3,
        expected: 20,
        acc: 'asset exists in brand style (photoreal imagery, no cartoons) and is referenced correctly',
        items: `Logo SVG · Favicon set · Apple touch icon · PWA manifest · PWA service worker · Install banner · Splash screen · Email logo · Email footer brand · Email color palette · Social OG image · Social card design · Loading spinner · Skeleton loaders · Empty-state illustrations (realistic photo style, not cartoon) · Error-state illustrations · Success illustrations · Badge icons · Trust badge icons · Country flags set`.split(' · '),
    },
];
