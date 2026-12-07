// ---------------------------------------------------------------------------
// Part 8 — Features 6001–6500 (§114–§123) Marketing & Growth — 3-digit IDs.
// Part 9 — Features 6501–7000 (§124–§132) Growth & Community — 3-digit IDs.
// Note: spec prints §122 items as F-MKT-901…930; module code is F-MKT9 per its
// heading, emitted as F-MKT9-001…030 for scheme consistency.
// ---------------------------------------------------------------------------
export const growthMarketingModules = [
    {
        code: 'F-MKT', name: 'Acquisition Channels (§114)', pad: 3, expected: 30,
        acc: 'channel tracker configured with UTM attribution and consent-gated analytics',
        items: `SEO organic (see §95–§101) · Google Ads integration ready · Meta Ads integration ready · TikTok Ads integration ready · X (Twitter) Ads ready · LinkedIn Ads ready · YouTube Ads ready · Snapchat Ads ready · Apple Search Ads ready · Google Play Ads ready · Pinterest Ads ready · Reddit Ads ready · Quora Ads ready · Bing Ads ready · Influencer campaign tracking · Affiliate network integration · Referral program · Creator program · PR outreach tracker · Podcast sponsorship tracker · Content partnership tracker · Cross-promotion tracker · Community partnerships (diaspora orgs, Kenyan associations) · Church/community outreach module · University outreach module · Radio partnership tracker · TV partnership tracker · Billboard/offline campaign tracker · Event sponsorship tracker · QR-code campaign tracker`.split(' · '),
    },
    {
        code: 'F-MKT2', name: 'Landing Page & Funnel (§115)', pad: 3, expected: 30,
        acc: 'funnel element implemented on the landing template and A/B-testable',
        items: `High-converting landing page template · Hero with verified badge proof · Social-proof counter (verified members) · Video explainer above fold · Trust badges above fold · Benefit-led headline · Pain-point sub-headline · Three-benefit grid · How-it-works 3-step · Testimonials section · Success stories carousel · Pricing preview · FAQ section · Sticky CTA bar · Exit-intent capture · Scroll-progress CTA · Countdown offer (optional) · Mobile-first hero · Low-friction signup (email or phone) · Friction-removed signup (no card) · Progressive-profiling form · Signup social-proof toast · Signup trust microcopy · Signup success micro-animation · First-step reward preview · A/B test variants infrastructure · Multivariate test infrastructure · Personalization by country · Personalization by referrer · Personalization by device`.split(' · '),
    },
    {
        code: 'F-MKT3', name: 'Email Marketing (§116)', pad: 3, expected: 30,
        acc: 'email-marketing behaviour implemented with consent, unsubscribe and deliverability compliance',
        items: `Newsletter signup (footer) · Newsletter signup (popup) · Newsletter signup (landing) · Newsletter signup (exit-intent) · Double opt-in · Single opt-in (configurable) · Welcome email sequence · Onboarding sequence (see §75) · Re-engagement sequence · Win-back sequence · Newsletter templates · Newsletter CMS · Newsletter send scheduler · Newsletter A/B subject test · Newsletter A/B body test · Newsletter performance report · Newsletter unsubscribe handling · Newsletter suppression list · Newsletter spam-score check · Newsletter SPF/DKIM/DMARC · Newsletter seed-list testing · Newsletter inbox-placement monitor · Broadcast audience segmentation · Dynamic content by country · Dynamic content by currency · Dynamic content by language · Dynamic content by behavior · Triggered emails (behavior-based) · Transactional email priority · Email preference center`.split(' · '),
    },
    {
        code: 'F-MKT4', name: 'SMS & Push Marketing (§117)', pad: 3, expected: 20,
        acc: 'campaign behaviour implemented with opt-in, quiet hours, frequency caps and STOP handling',
        items: `SMS opt-in flow · SMS double opt-in (Kenya compliance) · SMS promo templates · SMS campaign scheduler · SMS audience segmentation · SMS frequency cap · SMS quiet hours · SMS STOP handling · SMS HELP handling · SMS delivery reports · Push opt-in flow (PWA) · Push campaign scheduler · Push audience segmentation · Push frequency cap · Push quiet hours · Push rich content · Push deep links · Push A/B test · Push performance report · Web push permission prompt UX`.split(' · '),
    },
    {
        code: 'F-MKT5', name: 'Referral & Virality (§118)', pad: 3, expected: 30,
        acc: 'referral behaviour implemented with fraud prevention, terms and tracked rewards',
        items: `Referral link generator · Referral code personalization · Referral landing page · Referral attribution (30-day cookie) · Referral reward tiers · Referral reward: credits · Referral reward: premium days · Referral reward: cash (if allowed) · Referral reward: charity donation (opt) · Referral tracking dashboard for user · Referral leaderboard · Referral fraud prevention · Self-referral block · Same-device block · Same-IP block · Referral email template · Referral SMS template · Referral WhatsApp template · Referral share card image · Referral QR code · Invite-contacts importer (opt) · Invite-contacts privacy notice · Invite-contacts opt-in · Referral program terms page · Referral program FAQ · Ambassador program · Ambassador dashboard · Ambassador content kit · Ambassador performance report · Ambassador commission tracking`.split(' · '),
    },
    {
        code: 'F-MKT6', name: 'Affiliate & Partnerships (§119)', pad: 3, expected: 20,
        acc: 'affiliate/partner behaviour implemented with tracked conversions and payouts',
        items: `Affiliate signup flow · Affiliate unique links · Affiliate dashboard · Affiliate conversion tracking · Affiliate commission rules · Affiliate payout schedule · Affiliate payout methods · Affiliate payout tax forms · Affiliate terms page · Affiliate marketing assets · Affiliate fraud detection · Affiliate cookie duration · Affiliate sub-IDs · Affiliate coupon codes · Affiliate performance report · Affiliate leaderboard · Partner integration (diaspora orgs) · Partner-branded landing pages · Partner QR codes · Partner revenue-share report`.split(' · '),
    },
    {
        code: 'F-MKT7', name: 'Social Media Integration (§120)', pad: 3, expected: 20,
        acc: 'social integration consent-gated, deferred-loaded and never blocks core flows',
        items: `Share buttons for profiles · Share buttons for blog posts · Share buttons for success stories · OG image generator per page · Twitter card auto-tagging · Facebook pixel · TikTok pixel · LinkedIn insight tag · Pinterest tag · Snapchat pixel · X pixel · Google Tag Manager · Conversion API (Meta) · Conversion API (TikTok) · Hashtag strategy doc · Social content calendar · Social post scheduler · Social analytics dashboard · User-generated content gallery · Social login (see F-AUTH-006…8)`.split(' · '),
    },
    {
        code: 'F-MKT8', name: 'Conversion Optimization (§121)', pad: 3, expected: 30,
        acc: 'optimisation experiment instrumented with conversion tracking and significance testing',
        items: `Funnel analytics · Drop-off analysis · Heatmap integration (Clarity/Hotjar) · Session recording (consent) · A/B testing framework · Multivariate testing · Feature flags as experiments · Experiment statistical significance · Experiment reporting · Experiment velocity tracker · Personalized CTA by segment · Personalized hero by country · Personalized pricing display · Personalized onboarding · Exit-intent offer · Cart-abandonment email · Cart-abandonment SMS · Cart-abandonment push · Upsell after checkout · Cross-sell in chat · Downgrade save offer · Cancellation save offer · Churn-prediction playbook · Trial-to-paid conversion tracking · Free-to-premium conversion tracking · Coupon-driven conversion tracking · Referral-driven conversion tracking · Landing-page conversion tracking · Signup-step conversion tracking · Verification-completion tracking`.split(' · '),
    },
    {
        code: 'F-MKT9', name: 'PR & Reputation (§122)', pad: 3, expected: 30,
        acc: 'PR asset or workflow exists, is maintained, and is linked from the brand area',
        items: `Press kit page · Press release archive · Media contact form · Media mention tracking · Founder bio page · Founder interview media · Company timeline · Brand story page · Awards page · Trust certifications page · Security certifications page · Review-site monitoring (Trustpilot, etc.) · Review-site response workflow · Review-request automation · NPS survey · CSAT survey · Churn survey · Feature-request portal · Public roadmap · Changelog page · Status page · Public bug bounty page · Transparency report · Community guidelines outreach · Influencer kit · Creator brief templates · Crisis communication plan · Reputation monitoring tool · Google Alerts setup guide · Social listening integration`.split(' · '),
    },
    {
        code: 'F-MKT10', name: 'Pricing Strategy & Testing (§123)', pad: 3, expected: 20,
        acc: 'pricing tactic implemented, tested, transparent and policy-compliant (no dark patterns)',
        items: `Pricing page A/B test · Price-point testing · Currency-localized pricing · PPP-adjusted pricing per country · Student pricing · Senior pricing · Annual discount · Quarterly discount · Bundle pricing · Trial pricing · Intro pricing · Win-back pricing · Loyalty pricing · Enterprise pricing (partners) · Refund policy · Money-back guarantee page · Price-comparison block · Value-stack display · Anchoring display · Decoy pricing option`.split(' · '),
    },
    {
        code: 'F-GROW2', name: 'Growth Loops (§124)', pad: 3, expected: 20,
        acc: 'growth loop instrumented with tracking at each step and privacy-compliant',
        items: `Referral loop · Content loop (SEO → signup) · Social loop (share → signup) · Chat loop (invite to chat) · Event loop (host events) · Success-story loop (testimonials → signup) · Ambassador loop · Affiliate loop · Creator loop · Press loop · Programmatic-SEO loop · Programmatic-landing loop per city · Programmatic-landing loop per country · Programmatic-landing loop per language · Notification loop (re-engagement) · Email loop (digest) · Push loop (daily matches) · SMS loop (VIP alerts) · Paid-loop tracking · Organic-loop tracking`.split(' · '),
    },
    {
        code: 'F-GROW3', name: 'Onboarding Growth (§125)', pad: 3, expected: 20,
        acc: 'onboarding growth feature lifts completion without dark patterns or fake engagement',
        items: `Welcome video · Progress animations · Micro-rewards per step · Streak counter · Daily login reward · First-photo reward · First-verification reward · First-match reward · First-message reward · First-subscription discount · Profile-completion checklist · Profile-completion nudges · Smart onboarding per country · Smart onboarding per device · Smart onboarding per referrer · A/B onboarding variants · Mobile-first onboarding · One-tap onboarding (social login) · Progressive onboarding · Onboarding SMS reminder`.split(' · '),
    },
    {
        code: 'F-GROW4', name: 'Retention & Engagement (§126)', pad: 3, expected: 30,
        acc: 'retention campaign scheduled, consent-respecting and frequency-capped',
        items: `Daily-match digest · Weekly-match digest · New-members email · Online-now notification · Profile-view notification · Who-liked-you notification · Re-engagement campaign Day 7 · Re-engagement campaign Day 14 · Re-engagement campaign Day 30 · Re-engagement campaign Day 60 · Win-back offer Day 30 · Win-back offer Day 60 · Reactivation email · Reactivation SMS · Reactivation push · Birthday campaign · Anniversary campaign · Seasonal campaign (Valentine's) · Seasonal campaign (Christmas) · Seasonal campaign (New Year) · Seasonal campaign (Ramadan) · Seasonal campaign (Easter) · Seasonal campaign (Kenyan holidays) · Seasonal campaign (Diaspora holidays) · Personalized recommendations email · Personalized match digest · Streak rewards · Gamification badges · Gamification levels · Gamification leaderboards (opt)`.split(' · '),
    },
    {
        code: 'F-GROW5', name: 'Community Features (§127)', pad: 3, expected: 30,
        acc: 'community feature moderated with safety tools and the same rule-first safety engine',
        items: `Community forum (moderated) · Forum categories · Forum threads · Forum moderation · Forum spam filters · Forum reputation system · Forum badges · Community guidelines enforcement · Events listing · Event detail page · Event RSVP · Event reminders · Event check-in · Virtual events (Zoom/Meet) · In-person events (Kenya) · In-person events (diaspora) · Event safety rules · Event feedback form · Event photo gallery (consent) · Event partner co-branding · Groups module (opt) · Group creation · Group moderation · Group invite · Group discovery · Group chat · Group events · Group analytics · Group performance in feed · Group safety tools`.split(' · '),
    },
    {
        code: 'F-GROW6', name: 'Gamification & Rewards (§128)', pad: 3, expected: 20,
        acc: 'gamification feature fair, transparent and protected against gaming',
        items: `Points system · Points per action · Points redemption · Levels system · Level-up notifications · Level rewards · Badges system · Badge types (verified, active, helpful, ambassador) · Badge display on profile · Badge filter · Streaks (daily login) · Streak rewards · Missions/quests · Mission progress · Mission rewards · Leaderboards (opt-in) · Leaderboard anti-gaming · Achievements · Achievement sharing · Reward terms page`.split(' · '),
    },
    {
        code: 'F-GROW7', name: 'Content & Growth Experiments (§129)', pad: 3, expected: 20,
        acc: 'experiment defined with hypothesis, metric, guardrails and governance doc',
        items: `Landing headline experiments · Hero image experiments · CTA copy experiments · Social-proof experiments · Pricing-copy experiments · Signup-form experiments · Onboarding-step experiments · Verification-prompt experiments · Email-subject experiments · Push-copy experiments · SMS-copy experiments · Chat-starter experiments · Match-card experiments · Notification-frequency experiments · Premium-prompt experiments · Referral-message experiments · Share-card experiments · Paid-ad copy experiments · Paid-ad landing-page experiments · Experiment governance doc`.split(' · '),
    },
    {
        code: 'F-GROW8', name: 'Paid Media Ops (§130)', pad: 3, expected: 20,
        acc: 'paid-media dashboard computed from tracked spend, conversions and fraud signals',
        items: `Campaign tracking parameters · UTM template library · Attribution dashboard · Cost-per-signup dashboard · Cost-per-verified dashboard · Cost-per-paid dashboard · ROAS dashboard · CAC dashboard · LTV dashboard · LTV/CAC dashboard · Channel-mix report · Creative performance report · Audience performance report · Geo performance report · Device performance report · Time-of-day performance · Day-of-week performance · Budget pacing · Budget alerts · Fraud-traffic detection`.split(' · '),
    },
    {
        code: 'F-GROW9', name: 'Market Expansion Playbook (§131)', pad: 3, expected: 20,
        acc: 'market playbook documented with localisation, provider routing and compliance notes',
        items: `Kenya market playbook · Uganda market playbook · Tanzania market playbook · Rwanda market playbook · Nigeria market playbook · Ghana market playbook · South Africa market playbook · USA diaspora playbook · UK diaspora playbook · Canada diaspora playbook · Australia diaspora playbook · UAE diaspora playbook · Saudi diaspora playbook · Germany diaspora playbook · France diaspora playbook · Netherlands diaspora playbook · Ireland diaspora playbook · Qatar diaspora playbook · Kuwait diaspora playbook · Oman diaspora playbook`.split(' · '),
    },
    {
        code: 'F-GROW10', name: 'Trust-Based Marketing Assets (§132)', pad: 3, expected: 30,
        acc: 'marketing asset produced in brand style (photoreal imagery, no cartoons) and maintained',
        items: `"How we verify" PDF · "How we protect you" PDF · "Scam checklist" PDF · "Safe dating guide" PDF · "Diaspora guide" PDF · "Kenya dating guide" PDF · Trust-center video · Verification explainer video · Scam-detection explainer video · Founding story video · Trust-center podcast episode · Blog series on safety · Blog series on diaspora · Blog series on Kenya dating · Infographic: verification stats · Infographic: scam-prevention stats · Infographic: member demographics · Infographic: match success · Interactive safety quiz · Shareable success-story cards · PR press release template · Media kit images · Founder headshots · Brand guidelines PDF · Logo variants · Brand color swatches · Brand typography · Photography guidelines · Tone-of-voice doc · Messaging pillars doc`.split(' · '),
    },
];
