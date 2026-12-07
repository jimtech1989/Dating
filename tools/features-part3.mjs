// ---------------------------------------------------------------------------
// Part 3 — Features 2001–3000 (§35–§55) — 3-digit IDs.
// Titles transcribed verbatim from the Part 3 spec; acceptance appended per module.
// ---------------------------------------------------------------------------
export const part3Modules = [
    {
        code: 'F-FRM', name: 'Screen-by-Screen Form Fields (§35)', pad: 3,
        expected: 100,
        acc: 'field rendered on its screen with label, hint, validation and accessible error state',
        items: `Landing page hero fields · Registration email field · Registration password field · Registration confirm-password · Registration DOB day · DOB month · DOB year · DOB age validation · Gender select · Pronouns field · Orientation select · Looking-for multi-select · Country select · City autocomplete · Timezone field · Language select · Phone country-code select · Phone number field · OTP 6-digit input · OTP resend button · Profile display-name · Bio textarea · Height field · Education select · Occupation field · Religion select · Smoking select · Drinking select · Kids select · Pets select · Languages multi-select · Interests tag input · Photo upload input · Photo crop control · Primary-photo radio · Relationship intent select · Distance radius slider · Age-min slider · Age-max slider · Verified-only checkbox · Online-now checkbox · Search text input · Saved-search name field · Message compose textarea · Message attachment input · Voice-note record button · Emoji picker button · Report category select · Report description textarea · Block confirmation checkbox · Package select radio · Coupon code field · Currency switcher select · Card number field (hosted) · Card expiry field · Card CVC field · M-Pesa phone field · M-Pesa amount display · PayPal redirect button · Notification preference toggles · Language preference select · Theme preference select · Deletion confirmation text input · Data-export reason textarea · 2FA code input · Recovery code input · Password-change current field · Password-change new field · Email-change new field · Phone-change new field · Admin user-search field · Admin ban-reason textarea · Admin verification notes · Admin refund-amount field · Admin credit-grant field · Admin coupon code field · Admin package price field · Admin SMS composer textarea · Admin email subject field · Admin email body editor · Admin CMS title field · Admin CMS body editor · Admin template name field · Admin provider key field · Admin provider toggle · Installer DB host field · Installer DB name field · Installer DB user field · Installer DB pass field · Installer admin email field · Installer admin password field · Installer app URL field · Installer timezone select · Installer currency select · Installer gateway key fields · Installer AI key fields · Installer SMS key fields · Contact-form name field · Contact-form email field · Contact-form message textarea`.split(' · '),
    },
    {
        code: 'F-VAL', name: 'Validation Rules (§36)', pad: 3,
        expected: 100,
        acc: 'rule enforced server-side with a friendly, localised error message',
        items: `Email RFC validation · Email disposable-domain block · Email uniqueness · Password min 12 chars · Password complexity · Password HIBP check · Password match confirm · DOB valid date · Age ≥ 18 · Age ≤ 120 · Gender required · Orientation required · Country ISO-valid · City max length · Phone E.164 valid · Phone country match · OTP numeric 6-digit · OTP expiry · OTP attempt limit · Bio max 500 chars · Bio banned-words · Display-name min 2 · Display-name max 30 · Display-name no URLs · Display-name profanity · Height range · Occupation max length · Interests max tags · Photo MIME jpeg/png/webp · Photo max 8MB · Photo min dimensions · Photo NSFW flag · Photo duplicate hash · Min 3 photos to complete · Distance radius range · Age-min ≤ age-max · Search query max length · Message max 2000 chars · Message spam regex · Message URL count · Message money-request regex · Attachment MIME whitelist · Attachment max 20MB · Voice note max duration · Report description min 10 chars · Coupon code format · Coupon expiry check · Coupon max uses · Coupon per-user limit · Package exists · Currency supported · Amount > 0 · M-Pesa phone format · Card Luhn (gateway) · Admin reason required for ban · Admin reason required for refund · Admin credit positive · Admin package price positive · SMS message length limits · Email subject max length · Email body HTML sanitized · CSV import header validation · CSV row validation · Provider key format · DB connection live · App URL valid HTTPS · Timezone valid · Contact email valid · Contact message max · CSRF token present · Rate-limit check · Honeypot empty · Turnstile valid · Idempotency key present · Webhook signature valid · IP allowlisted (admin) · File size total quota · Storage quota check · Password not reused · Account not locked · Account not banned · Account email verified (where required) · Account phone verified (where required) · Face-verified (where required) · Blocklist not triggered · Location allowed country · Sanctioned-country block · Minimum profile completeness · Chat credits sufficient · Subscription active · Referral code valid · Date not in future (DOB) · Unicode normalization · XSS sanitization · SQL parameter binding · Duplicate email alias detection · Duplicate phone detection · Duplicate face hash detection · Device fingerprint duplicate limit · IP registration limit`.split(' · '),
    },
    {
        code: 'F-ERR', name: 'Error States & Empty States (§37)', pad: 3,
        expected: 50,
        acc: 'state page/modal exists with brand styling and a clear recovery action',
        items: `404 page styled · 500 page styled · 503 maintenance styled · 419 session-expired · 429 rate-limit page · Validation error summary · Field-level error messages · Network-offline banner · WebSocket reconnect banner · Payment failure page · Payment timeout page · M-Pesa cancel page · M-Pesa timeout page · Verification failure page · Camera-permission-denied page · Browser-unsupported page · Empty inbox state · Empty matches state · Empty search state · Empty notifications state · Empty credits state · Empty saved-searches state · Empty photos state · Empty reviews state (admin) · Empty reports state (admin) · Empty queue state · Installer failure page · DB-connection-failed page · Provider-down banner · Upload-failed inline · Message-send-failed inline · Blocked-user notice · Account-suspended notice · Account-shadow-banned notice · Unverified-restriction modal · 18+ gate page · Geo-blocked page · Installer-already-installed page · Session-conflict page · CSRF-mismatch friendly page · Duplicate-account warning · Insufficient-credits modal · Premium-required modal · Verified-only-to-message modal · Trial-expired modal · Coupon-invalid inline · Coupon-expired inline · Unsupported-currency notice · Idempotency-conflict notice · Provider-timeout notice`.split(' · '),
    },
    {
        code: 'F-AUD', name: 'Audit Events (§38)', pad: 3,
        expected: 100,
        acc: 'audit row written with actor, subject, action key and context (AuditEvents registry)',
        items: `User registered · Email verified · Phone verified · Login success · Login failure · Logout · Password changed · Email changed · Phone changed · 2FA enabled · 2FA disabled · Recovery code used · Device trusted · Device revoked · Face verification submitted · Face verification passed · Face verification failed · Face re-verification triggered · ID verification submitted · Profile updated · Photo uploaded · Photo deleted · Photo flagged · Profile viewed · Search performed · Match created · Match removed · Message sent · Message edited · Message deleted · Message reported · User blocked · User unblocked · User reported · Report reviewed · Report actioned · Report dismissed · Strike issued · Shadow-ban issued · Hard-ban issued · Ban appealed · Ban upheld · Ban reversed · Package purchased · Subscription started · Subscription renewed · Subscription cancelled · Refund issued · Credit granted · Credit consumed · Coupon redeemed · Referral credited · Payment initiated · Payment succeeded · Payment failed · Webhook received · Webhook signature failed · Currency converted · FX rate updated · SMS sent · SMS failed · Email sent · Email failed · Push sent · AI provider called · AI provider failed · AI provider disabled · AI global kill switch · Admin login · Admin login failure · Admin impersonation · Admin user edited · Admin user banned · Admin user unbanned · Admin refund · Admin credit grant · Admin coupon created · Admin package created · Admin CMS updated · Admin template updated · Admin provider toggled · Admin feature-flag toggled · Admin maintenance mode · Admin export performed · Admin bulk SMS sent · Admin bulk email sent · Data export requested · Data deletion requested · Data deletion completed · Consent given · Consent withdrawn · Installer run · Installer completed · Installer locked · Backup created · Restore performed · Queue retry · Cron run · Scheduler failure · Security header violation`.split(' · '),
    },
    {
        code: 'F-TEM-E', name: 'Email Templates (§39)', pad: 3,
        expected: 60,
        acc: 'template exists in EN+SW, fires at its trigger event, and lands in email_logs',
        items: `Welcome · Verify-email · Verify-email reminder · Password-reset · Password-changed notice · Login-new-device · Login-new-country · 2FA-enabled · 2FA-disabled · OTP fallback · Verification-success · Verification-failure · Re-verification reminder · Profile-incomplete nudge · First-match · New-match · New-message digest · Unread-message reminder · Like-received · Super-like-received · Who-liked-you · Profile-viewed (premium) · Saved-search-new-results · Subscription-confirmation · Subscription-renewed · Subscription-payment-failed · Subscription-cancelled · Payment-receipt · Refund-confirmation · Credit-granted · Coupon-applied · Referral-joined · Referral-credited · Abandoned-checkout · Report-received · Report-resolved · Account-strike · Account-suspended · Account-banned · Ban-appeal-received · Ban-appeal-decision · Account-reinstated · Data-export-ready · Data-deletion-confirmed · Consent-withdrawn · Broadcast-newsletter · Trust-tips · Scam-alert · Re-engagement · Birthday-greeting · Account-deletion-scheduled · Payment-disputed · Verification-needed-to-chat · Installer-test · Admin-alert-provider-down · Admin-alert-queue-failures · Admin-alert-fraud-spike · Admin-alert-cron-fail · Admin-daily-report · Admin-weekly-report`.split(' · '),
    },
    {
        code: 'F-TEM-S', name: 'SMS Templates (§40)', pad: 3,
        expected: 25,
        acc: 'SMS template exists in EN+SW, GSM-7 length-safe, and lands in sms_logs',
        items: `OTP · Phone-verified · Login-alert · Password-changed · Verification-success · Payment-success · Payment-failed · Subscription-renewed · Subscription-expiring · Refund · Credit-low · New-match · New-message · Report-received · Account-strike · Account-suspended · Ban-notice · Appeal-decision · Broadcast-general · Broadcast-promo · Trust-tip · Scam-alert · Installer-test · Admin-alert · Opt-out-confirmation`.split(' · '),
    },
    {
        code: 'F-TEM-P', name: 'Push Notification Templates (§41)', pad: 3,
        expected: 10,
        acc: 'push template exists with deep link and per-user preference gate',
        items: `New-match · New-message · Like-received · Super-like · Subscription-expiring · Payment-failed · Verification-needed · Verification-approved · Report-status · Broadcast`.split(' · '),
    },
    {
        code: 'F-CUR', name: 'Currency × Payment Method Matrix (§42)', pad: 3,
        expected: 50,
        acc: 'combination supported end-to-end: quoted price, charge, FX snapshot, receipt and reconciliation',
        items: `KES × M-Pesa · KES × Stripe · KES × Paystack · KES × Pesapal · KES × SnapCashPay · KES × PayPal · USD × Stripe · USD × PayPal · USD × Paystack · USD × Pesapal · USD × SnapCashPay · EUR × Stripe · EUR × PayPal · GBP × Stripe · GBP × PayPal · CAD × Stripe · CAD × PayPal · AUD × Stripe · AUD × PayPal · AED × Stripe · AED × PayPal · ZAR × Stripe · ZAR × Paystack · NGN × Paystack · NGN × Stripe · UGX × Pesapal · TZS × Pesapal · RWF × Pesapal · MWK × Pesapal · ZMW × Pesapal · INR × Stripe · INR × PayPal · JPY × Stripe · CHF × Stripe · SEK × Stripe · NOK × Stripe · DKK × Stripe · PLN × Stripe · BRL × Stripe · MXN × Stripe · SGD × Stripe · HKD × Stripe · NZD × Stripe · SAR × Stripe · QAR × Stripe · KWD × Stripe · BHD × Stripe · OMR × Stripe · TRY × Stripe · ILS × Stripe`.split(' · '),
    },
    {
        code: 'F-ROUTE', name: 'Country × Provider Routing (§43)', pad: 3,
        expected: 50,
        acc: 'routing resolves per country via CountryRouter with documented fallback',
        items: `Kenya → Africa's Talking SMS · Kenya → M-Pesa payment · Kenya → KES display · Nigeria → Termii SMS · Nigeria → Paystack payment · Nigeria → NGN display · Ghana → Hubtel SMS · Ghana → Paystack payment · South Africa → BulkSMS · South Africa → Stripe · Uganda → Africa's Talking · Uganda → Pesapal · Tanzania → Africa's Talking · Tanzania → Pesapal · Rwanda → Africa's Talking · Rwanda → Pesapal · USA → Twilio SMS · USA → Stripe payment · USA → USD display · UK → Vonage SMS · UK → Stripe · UK → GBP display · Canada → Twilio · Canada → Stripe · Canada → CAD display · Australia → Twilio · Australia → Stripe · Australia → AUD display · UAE → Twilio · UAE → Stripe · UAE → AED display · Saudi → Twilio · Saudi → Stripe · Saudi → SAR display · Germany → Twilio · Germany → Stripe · Germany → EUR display · France → Twilio · France → Stripe · France → EUR display · Netherlands → Twilio · Netherlands → Stripe · Netherlands → EUR display · Ireland → Twilio · Ireland → Stripe · Ireland → EUR display · India → TextLocal · India → Stripe · India → INR display · Unknown → Stripe default`.split(' · '),
    },
    {
        code: 'F-RPT', name: 'Report Types & Workflows (§44)', pad: 3,
        expected: 40,
        acc: 'report type/workflow step implemented with audit trail and SLA tracking',
        items: `Fake profile report · Catfish report · Money request report · Sextortion report · Harassment report · Hate speech report · Spam report · Underage report (urgent) · Non-consensual image report (urgent) · Impersonation report · Stolen photo report · Off-platform payment report · Crypto scam report · Visa scam report · Romance scam report · Threat report (urgent) · Drug solicitation report · Prostitution report · Extremism report · Self-harm concern report · Urgent-queue routing · SLA timer · Reviewer assignment · Reviewer notes · Escalation · Reporter acknowledgment · Reporter status updates · Reported-user notice (policy) · Evidence attachment · Message context capture · Profile snapshot capture · Actions: warn · Actions: strike · Actions: shadow-ban · Actions: hard-ban · Actions: no-action · Actions: escalate-to-human · Actions: legal-hold · Appeal link in decision email · Appeal review SLA`.split(' · '),
    },
    {
        code: 'F-SCAM', name: 'Scam-Phrase Categories (§45)', pad: 3,
        expected: 50,
        acc: 'phrase/pattern matched deterministically by SafetyRulesEngine with category weight (no AI required)',
        items: `"Send me money" · "Send airtime" · "M-Pesa number" · "Western Union" · "MoneyGram" · "Bitcoin" · "Crypto wallet" · "USDT" · "Gift card" · "iTunes card" · "Steam card" · "Bank transfer" · "Customs fee" · "Visa fee" · "Hospital bill" · "Emergency" · "Stranded" · "Flight ticket" · "Toll fee" · "Investment opportunity" · "Guaranteed returns" · "Double your money" · "Foreign prince" · "Inheritance" · "Oil rig" · "Military deployment" · "UN worker" · "Doctor abroad" · "Model agency" · "Sugar daddy" · "Sugar mummy" · "Sponsor" · "Send nudes" · "Video call on WhatsApp" · "Move to WhatsApp" · "Move to Telegram" · "Instagram DM" · "Off-platform" · "Delete this app" · "Don't tell anyone" · "I love you" too early (pattern) · "My love" too early · "My dear" too early · "Age is just a number" · "I'm 17" · "Under 18" · "Meet at my place first" · "Send location" · "Copy this link" · "Click this link"`.split(' · '),
    },
    {
        code: 'F-A11Y', name: 'Accessibility States (§46)', pad: 3,
        expected: 30,
        acc: 'accessibility criterion verified in the a11y sweep with evidence',
        items: `Semantic HTML landmarks · Skip-to-content link · Keyboard navigation · Focus visible styles · Focus order logical · ARIA labels on icons · ARIA live regions for chat · ARIA for form errors · Form labels associated · Error messages near fields · Color contrast AA · Color contrast AAA for text · Reduced motion respect · Dark mode contrast · Screen-reader test VoiceOver · Screen-reader test NVDA · Screen-reader test TalkBack · Verification audio guidance · Verification text guidance · Large-text mode · High-contrast mode · Dyslexia-friendly font toggle · Captions on videos · Alt text on images · Alt text editable by user · Photo-caption field · Voice input support · Touch target size · Zoom to 200% usable · Reflow at 320px width`.split(' · '),
    },
    {
        code: 'F-CHAT3', name: 'WhatsApp-Style Chat Extras (§47)', pad: 3,
        expected: 30,
        acc: 'chat extra works on mobile and desktop without breaking send flow',
        items: `Message delivery ticks (sent/delivered/read) · Reply-to-message swiping · Long-press context menu · Swipe-to-archive · Swipe-to-delete · Swipe-to-mute · Chat wallpaper options · Font size per-chat · Contact info sheet · Media gallery per-chat · Search-in-chat · Jump-to-message · Message forwarding · Multi-select messages · Copy-message · Share-message externally · Share-location option · Live-location temporary share · Contact card share · Poll creation · Poll voting · Event creation in chat · Event RSVP · Chat lock/biometric · Disappearing messages · Disappearing timer options · Screenshot detection · Chat backup (self) · Chat restore · Draft messages`.split(' · '),
    },
    {
        code: 'F-MEDIA', name: 'Video & Voice (§48)', pad: 3,
        expected: 20,
        acc: 'call/media feature works with consent capture and a graceful no-WebRTC fallback',
        items: `Voice call signaling · Video call signaling · WebRTC TURN/STUN config · Call accept/decline UI · Call history · Call duration display · Call quality indicator · Call recording consent · Call report abuse · Voice message record · Voice message playback · Voice message waveform · Voice message speed · Video note record · Video note playback · In-call mute · In-call camera toggle · In-call screen share (opt) · In-call blur background · In-call end call`.split(' · '),
    },
    {
        code: 'F-PROF2', name: 'Profile & Social Extras (§49)', pad: 3,
        expected: 20,
        acc: 'profile extra renders and respects privacy/visibility settings',
        items: `Profile themes (premium) · Profile music (premium) · Profile highlights · Profile story (24h) · Profile posts feed · Profile likes · Profile comments · Profile shares · Profile verification badge display · Profile online-now indicator · Profile last-active indicator · Profile photo lightbox · Profile photo zoom · Profile photo swipe · Profile report button · Profile block button · Profile share button · Profile QR code share · Profile URL slug · Profile SEO meta`.split(' · '),
    },
    {
        code: 'F-GROW', name: 'Onboarding A/B & Growth (§50)', pad: 3,
        expected: 20,
        acc: 'growth feature tracks conversion, is toggleable, and never blocks core flows',
        items: `A/B framework (database-driven) · Experiment assignment · Experiment results dashboard · Signup-conversion tracking · Verification-conversion tracking · Upgrade-conversion tracking · Referral program · Referral link tracking · Referral reward tiers · Invite-friends email · Invite-friends SMS · Social share buttons · SEO landing pages per country · SEO landing pages per city · Blog module · FAQ module · Testimonials module · Success-stories module · Newsletter signup · Exit-intent survey`.split(' · '),
    },
    {
        code: 'F-ANLY', name: 'Analytics & Tracking (§51)', pad: 3,
        expected: 20,
        acc: 'analytics event recorded consent-gated with IP anonymisation and opt-out',
        items: `Self-hosted analytics (privacy) · Optional GA4 integration · Optional Meta Pixel · Optional TikTok Pixel · Event tracking schema · Funnel tracking · Retention cohort tracking · DAU/MAU · Conversion funnels · Revenue analytics · LTV estimation · Churn analytics · Provider cost analytics · SMS cost analytics · Email deliverability analytics · Consent-gated tracking · Tracking opt-out toggle · Tracking data retention policy · IP anonymization · Cookie consent enforcement`.split(' · '),
    },
    {
        code: 'F-AISUP', name: 'AI Support Tasks (Non-Structural) (§52)', pad: 3,
        expected: 30,
        acc: 'AI assist has a disable toggle AND a non-AI fallback (F-CORE-030); site works with it off',
        items: `Moderation second-opinion · Scam-phrase confidence score · Translation assist (opt-in) · Profile-text spelling assist · Bio-suggestion assist · Photo-caption suggestion · Recommendation re-ranking assist · Chat-starter suggestion · Voice transcription (opt-in) · Voice-message summary · Search query suggestion · Onboarding guidance chatbot · Help-center search assist · Verification liveness scoring assist · Face-match scoring assist · Fraud score enrichment · Photo NSFW detection assist · Duplicate-photo detection assist · Sentiment flag (harassment) · Report severity suggestion · Admin-queue triage suggestion · Translate report for reviewer · Translate appeal for reviewer · Summarize user history (admin) · Summarize chat thread (admin, consent) · Draft admin reply · Draft trust-tip content · Draft blog outline · Generate FAQ suggestions · All AI tasks have disable toggle + non-AI fallback`.split(' · '),
    },
    {
        code: 'F-TRUSTSELL', name: 'Social Proof & Trust Sales (§53)', pad: 3,
        expected: 20,
        acc: 'trust content live on site, CMS-managed, and design-matched',
        items: `Trust Center homepage · "How we verify" explainer page · "Live face check" video explainer · Security badges above fold · SSL/HTTPS badge · "Verified members only" messaging · Verification statistics (aggregate) · Scam-prevention statistics · Moderation-team page · Report-easy CTA · Safety pledge copy · Data-protection badges (GDPR, DPA) · Secure-payment badges · Payment-provider logos · M-Pesa official logo (with permission) · Press mentions page (CMS) · Testimonials page (CMS) · Success stories with verified badges · FAQ trust section · Public incident report (transparency)`.split(' · '),
    },
    {
        code: 'F-QA2', name: 'Testing Deep (§54)', pad: 3,
        expected: 40,
        acc: 'automated test (or recorded manual/load run) green in CI checklist',
        items: `Unit: currency conversion · Unit: age calc · Unit: distance calc · Unit: phone normalization · Unit: scam-regex · Unit: coupon validation · Unit: referral credit · Feature: registration end-to-end · Feature: verification state machine · Feature: chat credit gating · Feature: M-Pesa STK success · Feature: M-Pesa STK failure · Feature: M-Pesa callback idempotency · Feature: Stripe webhook · Feature: PayPal webhook · Feature: Paystack webhook · Feature: Pesapal IPN · Feature: SnapCashPay webhook · Feature: report flow · Feature: ban flow · Feature: appeal flow · Feature: block flow · Feature: search filters · Feature: saved search alerts · Feature: notification fallback · Feature: SMS failover · Feature: email failover · Feature: AI failover · Feature: installer success path · Feature: installer failure path · Browser: onboarding mobile · Browser: onboarding desktop · Browser: chat mobile · Browser: chat desktop · Browser: verification mocked camera · Browser: payment mock · Load: 1000 concurrent chat · Load: search under load · Load: payment burst · Security: OWASP scan`.split(' · '),
    },
    {
        code: 'F-FLAG', name: 'Feature Flag & Config (§55)', pad: 3,
        expected: 30,
        acc: 'flag/setting configurable at runtime via FeatureFlags/Settings and gates its behaviour',
        items: `Global AI toggle · Global payments toggle · Global SMS toggle · Global email toggle · Global chat toggle · Global verification enforcement toggle · Country availability toggle · Premium-tier toggle · Boost toggle · Video call toggle · Voice call toggle · Stories toggle · Posts toggle · Referral program toggle · A/B experiment toggle · Maintenance mode toggle · Registration open/closed · Invite-only mode · Verified-only mode · Kenya-only mode · Diaspora-only mode · Rate-limit config · Verification threshold config · AI latency budget config · AI cost cap config · Free-message quota config · Credit consumption rate config · FX refresh interval config · Backup schedule config · Provider fallback order config`.split(' · '),
    },
];
