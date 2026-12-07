// ---------------------------------------------------------------------------
// Part 5 — Features 4001–5000 (§81–§94) — 3-digit IDs.
// Titles transcribed verbatim from the Part 5 spec; acceptance appended per module.
// ---------------------------------------------------------------------------
export const part5Modules = [
    {
        code: 'F-PAGE', name: 'Page Inventory (§81)', pad: 3,
        expected: 100,
        acc: 'page route + view exist, design-matched to the reference, and smoke-tested',
        items: `Home/landing · About · How it works · Pricing · Trust Center · Verification explainer · Safety · Scam awareness · Blog index · Blog post · Blog category · Blog tag · FAQ · Contact · Testimonials · Success stories · ToS · Privacy Policy · Cookie Policy · Community guidelines · Refund policy · Chargeback policy · Accessibility statement · Security disclosure · DPA contact · Abuse contact · Processors list · Sign up · Log in · Forgot password · Reset password · Verify email · Verify phone · 2FA challenge · Onboarding step 1 · Onboarding step 2 · Onboarding step 3 · Onboarding step 4 · Onboarding step 5 · Verification intro · Verification camera · Verification processing · Verification result · Discover swipe · Discover grid · Discover list · Discover filters · Discover saved-searches · Profile self · Profile other · Profile edit · Photo manager · Verification status · Matches · Likes · Who-liked-you · Inbox · Conversation · Chat search · Notifications · Settings · Account settings · Privacy settings · Notification settings · Language settings · Blocked list · Data export · Delete account · Packages · Checkout · Payment success · Payment failed · Subscription manage · Credits history · Invoices · Referrals · Report user · Block user · Report status · Appeal ban · Admin login · Admin dashboard · Admin users · Admin user 360 · Admin verification queue · Admin fraud console · Admin reports queue · Admin appeals queue · Admin moderation rules · Admin scam phrases · Admin packages · Admin coupons · Admin transactions · Admin refunds · Admin providers · Admin AI providers · Admin SMS providers · Admin email providers · Admin payment providers · Admin feature flags`.split(' · '),
    },
    {
        code: 'F-PAGE2', name: 'Admin Pages Part 2 (§82)', pad: 3,
        expected: 50,
        acc: 'admin page exists with RBAC gate, audit trail and CSV export where applicable',
        items: `Admin experiments · Admin CMS pages · Admin CMS revisions · Admin blog posts · Admin FAQs · Admin testimonials · Admin email templates · Admin SMS templates · Admin push templates · Admin bulk email · Admin bulk SMS · Admin notification broadcasts · Admin audit log · Admin admin actions · Admin roles · Admin permissions · Admin queue dashboard · Admin failed jobs · Admin scheduler monitor · Admin cron docs · Admin storage monitor · Admin DB monitor · Admin logs viewer · Admin backup page · Admin restore page · Admin provider health · Admin cost dashboard · Admin revenue dashboard · Admin analytics dashboard · Admin reports dashboard · Admin install status · Admin env overview · Admin country settings · Admin currency settings · Admin FX rates · Admin timezone settings · Admin locale settings · Admin translation editor · Admin SEO settings · Admin redirects · Admin 404 log · Admin sitemap ping · Admin cookie consent log · Admin GDPR requests · Admin deletion requests · Admin export requests · Admin consent log · Admin install lock · Admin system health · Admin support tickets (opt)`.split(' · '),
    },
    {
        code: 'F-UI', name: 'UI States Per Component (§83)', pad: 3,
        expected: 50,
        acc: 'component state implemented in the design system (tokens, no ad-hoc CSS)',
        items: `Buttons: default · Buttons: hover · Buttons: active · Buttons: disabled · Buttons: loading · Buttons: destructive · Inputs: default · Inputs: focus · Inputs: error · Inputs: disabled · Inputs: read-only · Inputs: with-icon · Select: default · Select: open · Select: search · Select: empty · Checkbox states · Radio states · Toggle states · Textarea counter · Card default · Card hover · Card skeleton · Card error · Modal default · Modal confirm · Modal destructive · Modal loading · Toast success · Toast error · Toast info · Toast warning · Banner info · Banner warning · Banner error · Badge default · Badge verified · Badge premium · Badge online · Avatar with fallback · Avatar verified overlay · Tabs · Accordion · Stepper · Pagination · Breadcrumbs · Empty state · Error state · Loading spinner · Skeleton screens`.split(' · '),
    },
    {
        code: 'F-MOB', name: 'Mobile UX (§84)', pad: 3,
        expected: 20,
        acc: 'mobile behaviour verified on a small viewport (320–430px)',
        items: `Bottom tab nav · Swipe gestures · Pull-to-refresh · Safe-area insets · Keyboard avoidance · Sticky header · Back gesture · Deep links · Universal links · Share sheet · Native camera for photos · Native camera for verification · Push notifications · Install prompt · Offline page · Low-data mode · Haptic feedback · Long-press menus · Swipe-between-tabs · Auto-play suppress data`.split(' · '),
    },
    {
        code: 'F-FLT', name: 'Search & Filter Combos (§85)', pad: 3,
        expected: 30,
        acc: 'filter combo returns correct, deduplicated, block-respecting results',
        items: `Age + country · Age + city · Age + distance · Age + verified · Age + online · Distance + verified · Distance + online · Distance + intent · Intent + verified · Intent + online · Language + country · Language + verified · Interests + country · Interests + age · Education + country · Education + age · Lifestyle + country · Lifestyle + age · Kids + intent · Religion + country · Diaspora-only + country · Same-country + verified · Cross-country + verified · New-users-only · Recently-active-only · Has-photos-only · Face-verified-only · ID-verified-only · Premium-only · Any-combo cache`.split(' · '),
    },
    {
        code: 'F-GEN', name: 'Gender & Orientation Matrix (§86)', pad: 3,
        expected: 20,
        acc: 'matrix behaviour inclusive, mutual-interest respecting, and tested',
        items: `Man ↔ Woman · Man ↔ Man · Woman ↔ Woman · Non-binary ↔ any · Bi preference · Pan preference · Queer preference · Custom-identity preference · Prefer-not-to-say · Mutual-interest matching rule · One-way-visible toggle · Orientation privacy · Gender privacy · Pronoun display · Pronoun filter (opt) · Inclusive-language strings · Country-specific inclusion rules · Trans-inclusive onboarding · Verification inclusive flow · Support resources link`.split(' · '),
    },
    {
        code: 'F-KE', name: 'Kenya-Specific (§87)', pad: 3,
        expected: 30,
        acc: 'Kenya-specific behaviour implemented and covered by a routing/locale test',
        items: `Swahili UI complete · Kenyan county list · Kenyan city list · Kenyan phone validation · Kenyan timezone default · M-Pesa primary checkout · M-Pesa STK UX copy · M-Pesa failure copy · KES display default · KES rounding · Kenyan holidays in campaigns · Kenyan scam patterns (M-Pesa-specific) · Kenyan support email · Kenyan WhatsApp support link · Kenyan bank transfer option · Kenyan ID format validation · Kenyan passport format validation · Kenyan DPA notice · Kenyan data-residency option · Kenyan content moderation language (Swahili + Sheng) · Kenyan city landing pages · Kenyan referral campaign · Kenyan SMS sender-ID registration · Kenyan payment receipts with M-Pesa code · Kenyan VAT placeholder · Kenyan support hours · Kenyan press page · Kenyan partnership page · Kenyan success stories · Kenyan legal contact`.split(' · '),
    },
    {
        code: 'F-DIA', name: 'Diaspora-Specific (§88)', pad: 3,
        expected: 30,
        acc: 'diaspora-specific behaviour implemented with timezone/currency awareness',
        items: `Diaspora country selection · Diaspora city selection · Time-zone overlap filter · Distance-open preference · Long-distance intent · Visa-status-neutral policy · Green-card-scam detection phrases · Visa-scam detection phrases · Money-transfer scam detection · Remittance-scam detection · US holiday campaigns · UK holiday campaigns · Canada holiday campaigns · Gulf holiday campaigns · Local-currency display default · Local payment default · USD/EUR/GBP/CAD/AUD/AED display · Diaspora support email · Diaspora onboarding copy · Diaspora landing pages per country · Diaspora testimonials · Diaspora content moderation language · Diaspora timezone-aware reminders · Diaspora payment retry UX · Diaspora fraud patterns · Diaspora account-recovery options (SMS to international) · Diaspora verification international ID · Diaspora referral program · Diaspora press page · Diaspora legal contact`.split(' · '),
    },
    {
        code: 'F-OBS', name: 'Reliability & Observability (§89)', pad: 3,
        expected: 20,
        acc: 'observability signal collected, retained per policy, and alertable',
        items: `Request logging · Slow-request logging · Error aggregation · Error alerting · Health endpoint · Health UI for admin · Queue latency monitor · Provider latency monitor · DB latency monitor · Cache hit-rate monitor · External provider error-rate monitor · Uptime check external · Uptime status page (public, opt) · Incident banner toggle · Maintenance-mode scheduler · Rate-limit breach logging · Security event log · Log retention policy · Log redaction for PII · Log export to external service (opt)`.split(' · '),
    },
    {
        code: 'F-PRM', name: 'Prompt Operations (§90)', pad: 3,
        expected: 20,
        acc: 'prompt-ops control implemented per F-CORE rules with tested fallback',
        items: `Fallback content when AI disabled for every AI-supported feature · UI copy clarifies "AI helps, humans decide" for moderation · UI copy clarifies "AI assists verification" · UI copy clarifies "AI translates" · AI provider budget cap · AI provider rate limiter · AI provider response sanitizer · AI provider prompt-injection defense (strip user text) · AI provider PII redaction · AI provider opt-out control for users · AI provider log retention policy · AI provider kill switch tested weekly · AI provider contract notes page · AI provider data-processing notes · AI provider cost-per-call display · AI provider monthly spend · AI provider quota exhaustion alert · AI provider graceful-degradation banner (admin) · AI provider confidence threshold config · AI provider output-fallback path tests`.split(' · '),
    },
    {
        code: 'F-MISC', name: 'Remaining UX & Micro-Features (§91)', pad: 3,
        expected: 40,
        acc: 'micro-feature works unobtrusively and respects user preferences',
        items: `Copy-link share · QR share · Print profile · Keyboard shortcuts · Command palette · Dark mode · System theme sync · Font-size preference · Contrast preference · Motion-reduction preference · Language switcher · Currency switcher · Timezone switcher · Cookie banner · Cookie preferences page · Consent re-prompt on version change · Footer version · Footer build date · Footer support link · Footer status link · Footer social links · Footer app-store links (if PWA) · Scroll-to-top button · Page-progress bar · Autosave indicator · Unsaved-changes warning · Keyboard focus trap in modals · ESC closes modal · Click-outside closes · Toast queue · Toast auto-dismiss · Toast persist option · Network-offline banner · Slow-network skeleton · Retry button on error · Error-code display · Error-report mailto link · Support-chat link · Help center link · Inline help tooltips`.split(' · '),
    },
    {
        code: 'F-SLA', name: 'SLA & Support (§92)', pad: 3,
        expected: 20,
        acc: 'SLA tracked with timer, breach alerting and weekly reporting',
        items: `Report response SLA · Urgent report SLA · Appeal SLA · Data-export SLA · Data-deletion SLA · Verification manual-review SLA · Support-email SLA · Support-hours display · Support-hours auto-responder · SLA breach alert · SLA dashboard · SLA weekly report · Escalation matrix · On-call rotation doc · Critical-incident playbook · Communication templates · Status page update procedure · Post-incident review template · Support macros · Support CSAT survey`.split(' · '),
    },
    {
        code: 'F-FIN', name: 'Final Compliance & Safety Checklist (§93)', pad: 3,
        expected: 30,
        acc: 'compliance item evidenced, scheduled for review, and signed off',
        items: `Age gate before signup · Age verified against DOB · Age verified against face estimation flag · All AI-assisted features have humans-in-the-loop · All moderation decisions auditable · All bans appealable · All appeals auditable · All payments reconcilable · All refunds auditable · All provider toggles auditable · All AI calls logged with user consent · All PII encrypted at rest · All PII access logged · All exports tracked · All deletions tracked · Consent recorded · Consent withdrawable · Biometric consent separate · Biometric retention minimal · Scam phrase library reviewed monthly · Moderation rules reviewed monthly · Provider contracts reviewed quarterly · Dependency audit monthly · Penetration test annually · Security training annually · Trust Center updated quarterly · Privacy policy updated quarterly · ToS updated quarterly · Legal counsel review quarterly · Public transparency report annually`.split(' · '),
    },
    {
        code: 'F-GO', name: 'Launch & Go-Live (§94)', pad: 3,
        expected: 30,
        acc: 'launch step verified against the go-live checklist and signed off',
        items: `Domain configured · SSL configured · HTTPS forced · Production .env · APP_DEBUG off · APP_ENV production · Database migrated · Seeders run · Admin created · Providers configured · Gateway sandbox tests pass · Gateway live tests pass · SMS live tests pass · Email live tests pass · AI live tests pass · Cron configured · Queue worker configured · Reverb configured · Storage symlink created · Backups running · Monitoring running · Error tracking running · Uptime monitoring running · Trust pages live · Legal pages live · Support channels live · Moderation team trained · Fraud team trained · Go-live checklist signed · Soft launch → public launch plan`.split(' · '),
    },
];
