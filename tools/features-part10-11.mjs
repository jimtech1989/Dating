// ---------------------------------------------------------------------------
// Part 10 — Features 7001–7500 (§133–§142) Mobile PWA & App — 3-digit IDs.
// Part 11 — Features 7501–8000 (§143–§151) Competitive Edge — 3-digit IDs.
// Titles transcribed verbatim from spec; acceptance appended per module.
// ---------------------------------------------------------------------------
export const pwaDiffModules = [
    {
        code: 'F-PWA', name: 'PWA Foundations (§133)', pad: 3, expected: 30,
        acc: 'manifest/installability requirement verified by the Lighthouse PWA audit',
        items: `manifest.json complete · App name short + long · App icons 192, 256, 384, 512 · Maskable icon · Apple touch icon · Splash screens iOS · Splash screens Android · Theme color · Background color · Display: standalone · Display: fullscreen fallback · Orientation: portrait · Start URL · Scope · Scope extension · Categories · Screenshots (narrow/wide) · Description · Share target · File handlers · Protocol handlers · URL handlers · Related applications · Prefer_related_applications: false · Installability criteria met · Install prompt UX · Install prompt deferral · Install prompt suppression · Install tracking · Post-install onboarding`.split(' · '),
    },
    {
        code: 'F-PWA2', name: 'Service Worker (§134)', pad: 3, expected: 30,
        acc: 'service-worker behaviour implemented and tested offline and online',
        items: `Service worker registration · Precache app shell · Runtime cache for assets · Runtime cache for API · Offline fallback page · Cache versioning · Cache rotation · Cache purge on deploy · Background sync for messages · Background sync for uploads · Background sync for payments · Periodic background sync (opt) · Push subscription · Push notification handler · Notification actions · Notification badges · Notification images · Notification icons · Notification vibrate · Notification silent option · Notification grouping · Notification renotify · Notification requireInteraction · Notification click handling · Notification deep-link to chat · Notification deep-link to profile · Service worker update flow · "Update available" prompt · Skip-waiting flow · Service worker error logging`.split(' · '),
    },
    {
        code: 'F-PWA3', name: 'PWA Performance (§135)', pad: 3, expected: 20,
        acc: 'PWA performance target met on a mid-range mobile device',
        items: `App-shell architecture · Route-based code splitting · PRPL pattern · Preload critical assets · Prefetch next routes · Preconnect to APIs · Preconnect to CDN · DNS-prefetch providers · Web Worker for heavy work · IndexedDB cache for chat · IndexedDB cache for profiles · IndexedDB cache for images · Storage quota management · Storage eviction handling · Low-data mode · Slow-network detection · Adaptive image quality · Adaptive video quality · Save-data header support · PWA Lighthouse audit score ≥ 90`.split(' · '),
    },
    {
        code: 'F-PWA4', name: 'Mobile App Wrappers (§136)', pad: 3, expected: 20,
        acc: 'wrapper or store guidance documented with scripts and privacy forms where applicable',
        items: `TWA wrapper (Android) doc · TWA package build script · TWA Digital Asset Links · iOS PWA install guide · Capacitor wrapper (opt) · Capacitor plugin for camera · Capacitor plugin for push · Capacitor plugin for biometrics · Capacitor plugin for deep links · Capacitor build pipeline doc · App-store asset generator · App-store screenshots generator · App-store description generator · App-store privacy labels · App-store review checklist · Google Play data-safety form · Apple privacy manifest · Apple tracking-transparency handling · Deep-link universal configuration · App versioning strategy`.split(' · '),
    },
    {
        code: 'F-PWA5', name: 'Mobile UX Essentials (§137)', pad: 3, expected: 30,
        acc: 'mobile UX behaviour verified on a small-viewport touch device',
        items: `Bottom tab navigation · Safe-area insets · Dynamic viewport handling · Keyboard-avoidance layout · Pull-to-refresh · Swipe gestures · Long-press menus · Haptic feedback · Native share sheet · Camera capture native · Media picker native · File picker native · Contacts picker (invite) · Location picker · Push notification opt-in · Add-to-home-screen prompt · Offline indicator · Network-quality indicator · Battery-saver mode · Dark mode auto · Reduce-motion auto · Font-size preference · Screen-reader support · Voice-control support · Thumb-friendly layout · Tap-target sizing · Orientation lock per page · Scroll restoration · Back-button handling · Android back gesture`.split(' · '),
    },
    {
        code: 'F-PWA6', name: 'Device & Sync (§138)', pad: 3, expected: 20,
        acc: 'cross-device sync behaviour conflict-safe (last-write-wins) and tested',
        items: `Cross-device session sync · Cross-device read-state sync · Cross-device draft sync · Cross-device notification sync · Cross-device chat sync · Cross-device settings sync · Cross-device theme sync · Cross-device language sync · Cross-device currency sync · Conflict resolution rules · Last-write-wins with timestamps · Offline-merge rules · Device list view · Device revoke · Device rename · Device notification preference · Device biometric-unlock (opt) · Biometric-unlock per device · Passcode-lock per device · Screenshot-protect per device`.split(' · '),
    },
    {
        code: 'F-PWA7', name: 'Push Notification Deep (§139)', pad: 3, expected: 20,
        acc: 'push behaviour implemented with VAPID keys, tracking and email/SMS fallbacks',
        items: `Web Push API setup · VAPID keys · VAPID rotation · Push subscription storage · Push subscription refresh · Push subscription cleanup · Push delivery tracking · Push open tracking · Push click tracking · Push dismiss tracking · Push A/B test · Push frequency cap · Push quiet hours · Push topic-based subscriptions · Push unsubscribe · Push resubscribe · Push error handling · Push fallback to email · Push fallback to SMS · Push personalization tokens`.split(' · '),
    },
    {
        code: 'F-PWA8', name: 'Native-Feel Enhancements (§140)', pad: 3, expected: 20,
        acc: 'native-feel enhancement implemented with reduced-motion and accessibility support',
        items: `Page-transition animations · Skeleton loaders · Pull-to-refresh animation · Toast animations · Modal slide-up · Bottom-sheet UI · Snap-to-point scroll · Momentum scroll · Gesture-driven swipe cards · Gesture-driven image viewer · Gesture-driven chat swipe · Keyboard-shortcut parity · App-like status bar color · App-like splash experience · App-like navigation transitions · App-like haptics · App-like bottom-sheet pickers · App-like action sheets · App-like empty states · App-like error states`.split(' · '),
    },
    {
        code: 'F-PWA9', name: 'Offline Mode Deep (§141)', pad: 3, expected: 20,
        acc: 'offline behaviour implemented with queue visibility and safe blocks for payments/verification',
        items: `Offline detect · Offline banner · Offline chat reading · Offline chat drafting · Offline chat send queue · Offline photo cache · Offline profile cache · Offline matches cache · Offline inbox cache · Offline notification cache · Offline settings cache · Offline queue visibility · Offline queue retry · Offline queue conflict UI · Offline queue failure UI · Offline payment block · Offline verification block · Offline login block · Offline error UI · Reconnection auto-sync`.split(' · '),
    },
    {
        code: 'F-PWA10', name: 'App-Store Assets & ASO (§142)', pad: 3, expected: 20,
        acc: 'ASO asset produced, keyword-tracked and store-compliant',
        items: `Android title optimization · Android short description · Android long description · Android keyword list · Android screenshots · Android feature graphic · Android promo video · iOS title optimization · iOS subtitle · iOS keyword list · iOS promotional text · iOS description · iOS screenshots · iOS app preview · App-store rating prompt · App-store review response workflow · ASO keyword tracking · ASO A/B testing (Play) · App-store conversion tracking · App-store analytics integration`.split(' · '),
    },
    {
        code: 'F-DIFF', name: 'Unique Differentiators (§143)', pad: 3, expected: 50,
        acc: 'differentiator implemented and provable — never fabricating engagement, matches or likes',
        items: `Live head-motion verification (never static selfies) — flagship differentiator · Verification badge prominently shown across UI · Diaspora-first positioning (Kenya ↔ abroad) · KES + local-currency pricing with M-Pesa default · Full Swahili UI · Kenyan DPA 2019 compliance · GDPR compliance · "AI assists, humans decide" moderation philosophy · All-orientation inclusivity · Pay-to-chat without subscription lock-in · Chat unlocked by packages (no forced subscription) · No fake-match bots — never fabricate engagement · No dark-pattern auto-renew (explicit opt-in) · Cancel anytime in-app · Transparent pricing in user's currency · No hidden fees · No forced photo uploads for basic use (but verification required to be visible) · Photo privacy (blur for non-matches) · Two-way consent to reveal photos (opt) · No selling data (stated policy) · No third-party ad networks · Self-hosted analytics by default · In-app safety check-in · Trusted-contact date-share · Emergency panic-button (opt) · Scam-phrase live detector in chat · Money-request inline warning · Off-platform-move warning · Public fraud console stats (aggregate) · Public Trust Center · Verified-only filters · Verified-only inbox · Verification re-check on suspicious activity · Duplicate-face detection across accounts · Duplicate-photo detection · Stolen-photo detection · Manual review queue with SLA · Appeal flow with SLA · Transparency report · Incident reporting · Responsive real humans in moderation · Localized moderation (English + Swahili + Sheng) · Kenya-specific scam patterns detected · Diaspora-specific scam patterns detected · Real-time chat (Facebook-style, no delays) · Voice/video calls (premium) · Group chats · Events (online + offline) · Success-story program · Ambassador program`.split(' · '),
    },
    {
        code: 'F-DIFF2', name: 'Trust Sales Page (§144)', pad: 3, expected: 30,
        acc: 'trust-sales content live on the Trust Center with real, aggregate statistics only',
        items: `Hero: "Verified real people. No fake profiles." · Hero sub: "Live head-motion verification — no static selfies accepted." · "How liveness works" visual · "What we do when you're scammed" policy · "How we ban scammers" policy · "How we protect your money" policy · "How we protect your data" policy · "Your rights" summary · Verification statistics · Moderation statistics · Reports resolved statistic · Bans issued statistic · Scam-prevention statistic · Payment security summary · Provider logo strip · Encryption summary · 2FA availability · Biometric-consent summary · Data-export summary · Data-deletion summary · Safety pledge · Safety tips list · Safety quiz CTA · Contact safety team · Report a scammer CTA · Report a bug CTA · Security disclosure contact · Transparency report link · Trust-center blog · Trust-center FAQ`.split(' · '),
    },
    {
        code: 'F-DIFF3', name: 'Onboarding Trust Proof (§145)', pad: 3, expected: 20,
        acc: 'trust proof shown at signup honestly, without dark patterns or inflated claims',
        items: `Show verified badge promise at signup · Show liveness-check demo at signup · Show privacy promise at signup · Show human-moderation promise at signup · Show scam-prevention promise at signup · Show payment-security promise at signup · Show pricing transparency at signup · Show currency transparency at signup · Show cancel-anytime promise at signup · Show data-ownership promise at signup · Show inclusivity promise at signup · Show Kenya-community promise at signup · Show diaspora-community promise at signup · Show moderation SLA promise at signup · Show appeal promise at signup · Show transparency-report promise at signup · Show Swahili availability at signup · Show M-Pesa availability at signup · Show local-currency availability at signup · Show offline-PWA promise at signup`.split(' · '),
    },
    {
        code: 'F-DIFF4', name: 'Localization for Inclusivity (§146)', pad: 3, expected: 20,
        acc: 'inclusivity requirement verified in copy, flows and accessibility tests',
        items: `Gender-inclusive copy everywhere · Orientation-inclusive copy everywhere · Non-binary pronouns respected · Custom pronoun support · Trans-inclusive verification flow · Disability-inclusive accessibility · WCAG AA target · Screen-reader parity · Voice-control support · Large-text mode · High-contrast mode · Dyslexia-friendly font option · Sign-language video support (opt) · Multi-language support · Cultural sensitivity review · Religious sensitivity review · Country-specific dating norms doc · Kenya cultural nuance doc · Diaspora cultural nuance doc · Indigenous-language support plan (future)`.split(' · '),
    },
    {
        code: 'F-DIFF5', name: 'Premium Feature Edge (§147)', pad: 3, expected: 20,
        acc: 'fair-premium policy enforced in code and published in policy pages',
        items: `No forced subscription to chat · Pay-as-you-go chat · No fake-match bots · No algorithmic dark patterns · No hidden "who liked you" paywall on verified users (fair policy) · No "you missed a match" fake urgency · No fake online-status · No fake-view counters · No fake-like notifications · No forced contact import · No forced social login · No forced email disclosure · No selling data · No third-party ad networks · No hidden auto-renew · No hard-to-cancel flow · One-click cancel in settings · Refund policy clearly stated · Invoice downloadable · Support contact in every email`.split(' · '),
    },
    {
        code: 'F-DIFF6', name: 'Mobile-First PWA Edge (§148)', pad: 3, expected: 20,
        acc: 'mobile-first advantage verified under Kenya network and device conditions',
        items: `One-tap install prompt · Low-data mode for Kenya · 2G/3G-friendly image sizes · Offline reading of matches · Offline drafting of messages · Background-sync messages · Background-sync verification queue · Background-sync payments · Local-first chat storage · Cross-device sync · Low-battery mode · Battery-friendly realtime · WiFi-only mode · Cellular-data warning · Push-token refresh · Notification coalescing · Silent-hours reminder · Per-app language · Per-app theme · Install tracking`.split(' · '),
    },
    {
        code: 'F-DIFF7', name: 'Safety-First Positioning (§149)', pad: 3, expected: 20,
        acc: 'safety-first UX implemented with deterministic rules — works with AI disabled',
        items: `"Verified-only messaging" mode · "Verified-only search" mode · "Verified-only inbox" mode · Unverified-profile warning banner · Scam-warning overlay on first message · Scam-warning overlay on money-request keywords · Scam-warning overlay on off-platform move · Scam-warning overlay on suspicious links · Screenshot-warning overlay · Money-request warning with instructions · Off-platform warning with instructions · Block button always visible · Report button always visible · One-tap report from chat · One-tap block from chat · Report-success feedback · Reporter anonymity option · Trusted-contact share with location · Emergency safety check-in · Public safety pledge`.split(' · '),
    },
    {
        code: 'F-DIFF8', name: 'Competitive Monitoring (§150)', pad: 3, expected: 20,
        acc: 'competitive review artefact produced on schedule and stored in the strategy area',
        items: `Competitor landing-page tracker · Competitor pricing tracker · Competitor feature tracker · Competitor app-store tracker · Competitor social-media tracker · Competitor SEO tracker · Competitor review tracker · Competitor press tracker · Competitor ad tracker · Competitor-status dashboard · Feature-gap analysis · Pricing-gap analysis · SEO-gap analysis · ASO-gap analysis · UX-gap analysis · Trust-gap analysis · Diaspora-coverage analysis · Kenya-coverage analysis · Quarterly competitor review · Board-ready competitor brief`.split(' · '),
    },
    {
        code: 'F-DIFF9', name: 'Final Launch Playbook (§151)', pad: 3, expected: 30,
        acc: 'launch playbook step ready with owner, checklist and success metric',
        items: `Pre-launch landing page · Waitlist signup · Waitlist referral rewards · Beta-invite system · Beta feedback form · Beta bug tracker · Beta NPS survey · Private beta (Kenya) · Private beta (diaspora UK) · Private beta (diaspora US) · Private beta (diaspora CA) · Private beta (diaspora AE) · Public launch plan · Launch-day checklist · Launch-week PR outreach · Launch-week influencer outreach · Launch-week ads · Launch-week email · Launch-week SMS · Launch-week push · Launch-week community events · Launch-week partner co-marketing · Launch-week webinar · Launch-week podcast · Launch-week press release · Launch-week blog post · Launch-week success-story push · Launch-week review-request push · Launch-retrospective · 90-day growth plan`.split(' · '),
    },
];
