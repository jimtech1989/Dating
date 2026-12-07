// ---------------------------------------------------------------------------
// Part 6 — Features 5001–5500 (§95–§101) SEO Deep — 3-digit IDs.
// Part 7 — Features 5501–6000 (§102–§113) Performance — 3-digit IDs.
// Titles transcribed verbatim from spec; acceptance appended per module.
// ---------------------------------------------------------------------------
export const perfSeoModules = [
    {
        code: 'F-SEO2', name: 'Technical SEO Foundations (§95)', pad: 3, expected: 50,
        acc: 'technical SEO requirement implemented and verifiable in page source or response headers',
        items: `Server-rendered HTML for all public pages (no JS-only content) · Canonical URL on every page · Self-referencing canonicals on paginated pages · rel=prev/next on paginated listings · Meta title 50–60 char enforced with CMS warning · Meta description 140–160 char enforced with CMS warning · Unique meta title per page template · Unique meta description per page template · Open Graph title per page · Open Graph description per page · Open Graph image 1200×630 auto-generated · Open Graph type per page · Open Graph locale EN/SW · Twitter card summary_large_image · Twitter title/description/image per page · HTML lang attribute per locale · hreflang EN alternate · hreflang SW alternate · hreflang x-default · Sitemap.xml auto-generated · Sitemap index for large sites · Sitemap news variant (blog) · Sitemap image variant · Sitemap video variant · Sitemap lastmod accurate · Sitemap priorities set · Sitemap change frequency set · robots.txt configurable via admin · robots.txt disallows private routes · robots.txt sitemap reference · Noindex on private pages · Noindex on search-result pages · Noindex on thin content pages · X-Robots-Tag headers where needed · 301 redirect manager UI · 302 temp redirect manager UI · Redirect import CSV · Redirect export CSV · Redirect chain detection · Redirect loop detection · 404 log with frequency · 404 → 301 suggestion engine (rule-based) · Broken internal link scanner · Broken external link scanner (optional) · Trailing-slash canonicalization · WWW vs non-WWW canonicalization · HTTP → HTTPS canonicalization · Uppercase → lowercase URL redirect · URL parameter canonicalization · Clean URL slugs for all content`.split(' · '),
    },
    {
        code: 'F-SEO3', name: 'On-Page SEO (§96)', pad: 3, expected: 40,
        acc: 'on-page markup present and validated (rich-results friendly)',
        items: `Single H1 per page · Logical H2–H6 hierarchy · Keyword in H1 for landing pages · Keyword in first 100 words · Semantic HTML5 landmarks · Descriptive anchor text · Internal linking strategy per page · Contextual internal links in blog · Related-posts module · Related-FAQs module · Breadcrumb navigation · BreadcrumbList schema · Table of contents on long posts · Jump links with IDs · Image alt text required on upload · Image alt text editable · Image filename descriptive · Image lazy loading · Image width/height attributes · Image responsive srcset · Image next-gen formats · Image CDN URLs · Video schema markup · Article schema markup · BlogPosting schema markup · FAQPage schema markup · HowTo schema markup · Organization schema markup · WebSite schema markup · WebPage schema markup · Person schema markup (team) · LocalBusiness schema (if applicable) · Product schema (packages) · Offer schema (pricing) · AggregateRating schema (testimonials) · Review schema (testimonials) · SoftwareApplication schema · SiteNavigationElement schema · Speakable schema (voice search) · Paywall schema (for premium preview)`.split(' · '),
    },
    {
        code: 'F-SEO4', name: 'Content SEO & Programmatic Landing Pages (§97)', pad: 3, expected: 30,
        acc: 'programmatic page generated with quality gate, dynamic meta and sitemap rules',
        items: `Country landing pages (Kenya, US, UK, CA, AU, AE…) · City landing pages (Nairobi, Mombasa, London, Toronto…) · "Kenyan singles in {city}" programmatic pages · "African dating in {country}" programmatic pages · "{Country} singles in Kenya" programmatic pages · Diaspora landing per country · Diaspora landing per city · Intent-based landing pages (serious, marriage, friendship) · Orientation-based landing pages (all inclusive) · Age-group landing pages (30+, 40+, 50+) · Language landing pages EN · Language landing pages SW · Programmatic page template with dynamic H1 · Programmatic page template with dynamic meta · Programmatic page template with dynamic content · Programmatic page quality gate (min unique content) · Programmatic page noindex threshold · Programmatic page sitemap inclusion rules · Landing page A/B test framework · Landing page CTA variants · Landing page hero variants · Landing page social proof blocks · Landing page verified-member counter · Landing page scam-protection banner · Landing page testimonial carousel · Landing page FAQ accordion · Landing page pricing preview · Landing page final CTA · Landing page exit-intent capture · Landing page UTM passthrough`.split(' · '),
    },
    {
        code: 'F-SEO5', name: 'Blog & Content Marketing (§98)', pad: 3, expected: 30,
        acc: 'blog feature works in the CMS with SEO fields and accessible output',
        items: `Blog CMS with rich editor · Draft/publish workflow · Scheduled publishing · Author profiles with bios · Author schema on posts · Categories with SEO fields · Tags with SEO fields · Category archive pages · Tag archive pages · Author archive pages · Monthly archive pages · Blog search · Blog RSS feed · Blog Atom feed · Blog JSON feed · Featured images · Inline images with captions · Embedded video support · Embedded social posts · Code block support · Table support · Callout block · CTA block · Newsletter signup block · Related-posts block · Reading-time display · Share buttons · Copy-link button · Print-friendly view · Comments (moderated, optional)`.split(' · '),
    },
    {
        code: 'F-CONTENT', name: 'Content Strategy (§99)', pad: 3, expected: 30,
        acc: 'content-ops workflow implemented in admin with tracking and reminders',
        items: `Content calendar admin · Editorial workflow (idea → draft → review → publish) · Content briefs module · Keyword tracking per article · SERP snapshot storage · Content refresh reminders · Content decay alerts · Internal-link suggestions · Top-performing content dashboard · Traffic-source breakdown per post · Conversion tracking per post · Content pillar pages · Topic cluster mapping · Glossary page with schema · Long-form guides · Comparison pages (TrustHeart vs X) · Alternative pages ("best X alternative") · "How to" guides · Safety guides · Scam-awareness guides · Diaspora dating guides per country · Kenya dating guides · Success-story interviews · Video content embeds · Podcast page · Press kit page · Brand assets page · Media mentions page · Founder story page · Trust & safety blog category`.split(' · '),
    },
    {
        code: 'F-SEO6', name: 'International SEO (§100)', pad: 3, expected: 20,
        acc: 'locale-aware SEO behaviour verified for EN and SW',
        items: `Subdirectory locale (/en, /sw) · Locale-aware hreflang · Locale-aware sitemaps · Locale-aware canonicals · Locale-aware OG tags · Locale-aware JSON-LD · Locale-aware URL slugs (translatable) · Locale-specific landing pages · Locale-specific blog content · Locale-specific meta descriptions · Locale-specific image alts · Locale auto-detect with override · Country geo-targeting hints · Currency-aware price snippets · Localized structured data · Localized FAQ content · Localized testimonials · Localized trust signals · Localized phone/address · Localized social profiles`.split(' · '),
    },
    {
        code: 'F-SEO7', name: 'Analytics & Search Console (§101)', pad: 3, expected: 30,
        acc: 'integration or dashboard configured with privacy-respecting, consent-gated tracking',
        items: `Google Search Console verification · Bing Webmaster verification · Yandex Webmaster verification · Baidu verification (opt) · GSC data import (pages, queries, clicks) · Query-position dashboard · CTR analysis per query · Impression-share tracking · Index-coverage monitoring · Crawl-error monitoring · Core Web Vitals field data · Core Web Vitals lab data · Mobile-usability monitor · Structured-data validation monitor · Manual-action alerts · Security-issue alerts · Search-console API key management · Self-hosted analytics · Plausible/Fathom-compatible script · GA4 optional integration · UTM builder tool · Campaign tracking dashboard · Attribution model (first/last) · Conversion goals setup · Funnel visualization · Landing-page performance report · Referrer report · Device report · Country report · Language report`.split(' · '),
    },
    {
        code: 'F-PERF2', name: 'Server & Infra Performance (§102)', pad: 3, expected: 20,
        acc: 'server config documented and verified in the deploy checklist',
        items: `PHP 8.2+ enforced · Opcache enabled · JIT enabled where available · Composer autoload optimized (--optimize-autoloader) · Laravel config cache · Laravel route cache · Laravel view cache · Laravel event cache · Laravel optimize command in deploy · Redis for cache · Redis for sessions · Redis for queues · Memcached optional · APCu optional · HTTP/2 enabled · HTTP/3 optional · Brotli compression · Gzip fallback · Keep-alive tuned · TCP fast open (if available)`.split(' · '),
    },
    {
        code: 'F-PERF3', name: 'Database Performance (§103)', pad: 3, expected: 20,
        acc: 'database optimisation applied and evidenced in query review',
        items: `MariaDB tuned config · InnoDB buffer pool sized · Query cache disabled (MariaDB 10.4+) · Slow query log enabled · Slow query analysis report · Missing index suggestions · Composite indexes for common filters · Covering indexes for search · FULLTEXT index on profiles · FULLTEXT index on blog · FULLTEXT index on messages (opt) · Spatial index for geo · Eager loading enforced in code review · N+1 detection in CI · Chunked exports · Cursor pagination · Read replicas (optional) · Connection pooling · Prepared statements · Transaction boundaries reviewed`.split(' · '),
    },
    {
        code: 'F-PERF4', name: 'Application Cache (§104)', pad: 3, expected: 15,
        acc: 'cache behaviour implemented with TTL, invalidation and stampede protection tested',
        items: `Route-level cache tags · View fragment caching · Model caching · Query-result caching · Cache invalidation on model events · Cache warm-up job · Cache key namespacing · Cache TTL per type · Stale-while-revalidate pattern · Cache stampede protection · Cache hit ratio monitor · Cache size monitor · Cache clear CLI command · Cache clear admin button · Cache warm after deploy`.split(' · '),
    },
    {
        code: 'F-PERF5', name: 'Frontend Performance (§105)', pad: 3, expected: 30,
        acc: 'frontend performance target met in Lighthouse CI with budget enforcement',
        items: `Critical CSS inlined · Non-critical CSS deferred · JS deferred · JS async where possible · Code splitting · Lazy-load routes · Bundle analyzer in CI · Tree-shaking · Font subsetting · Font preload · Font-display swap · System-font fallback stack · Icon sprite · SVG optimized · LCP image preload · LCP < 2.5s target · CLS < 0.1 target · INP < 200ms target · TBT < 200ms target · Lighthouse CI in pipeline · WebPageTest integration · RUM beacon self-hosted · RUM dashboard · Slow-page alerts · Regression detection · Third-party script budget · Third-party script deferral · Service worker precache (PWA) · Service worker runtime cache (PWA) · Offline fallback page (PWA)`.split(' · '),
    },
    {
        code: 'F-PERF6', name: 'Image & Media Performance (§106)', pad: 3, expected: 20,
        acc: 'media pipeline optimisation applied on upload or delivery with metrics',
        items: `CDN for images · WebP auto-generation · AVIF auto-generation · Responsive srcset · <picture> with format fallbacks · Blur-up placeholders (LQIP) · Dominant-color placeholder · Lazy-load below fold · Eager-load above fold · Image CDN transform on-the-fly · Image CDN signed URLs · Image CDN purge on delete · Avatar size variants · Thumbnail variants · Video streaming (HLS/DASH) optional · Video poster generation · Audio streaming · Compression level tuned · EXIF strip before upload to CDN · Media storage lifecycle policy`.split(' · '),
    },
    {
        code: 'F-PERF7', name: 'Chat & Realtime Performance (§107)', pad: 3, expected: 20,
        acc: 'realtime performance target met under the chat load test',
        items: `Reverb horizontal scaling docs · Redis pub/sub for Reverb · Message fanout optimization · Channel authorization caching · Presence batching · Chat history pagination · Cursor-based pagination · Message compression · Websocket connection pooling · Websocket reconnect exponential backoff · Websocket message-size limit · Websocket rate limit · Websocket auth token TTL · Fallback to long-polling · Fallback to AJAX polling · Chat read-receipt batching · Typing-indicator throttling · Presence throttle · Chat-list virtual scroll · Large-thread performance test`.split(' · '),
    },
    {
        code: 'F-PERF8', name: 'Search Performance (§108)', pad: 3, expected: 20,
        acc: 'search performance target met with caching, limits and language handling',
        items: `Search query cache · Debounced search input · Autocomplete suggestion cache · Geo-distance precomputation (grid) · Filter-facet counts cached · Search result pagination cursors · Search under load test 1000 RPS · Search explain-plan review · Search stop-words list EN · Search stop-words list SW · Search stemming EN/SW · Search synonym mapping · Search typo tolerance · Search result-blending rules · Search zero-result fallback · Search rate limit per user · Search rate limit per IP · Search slow-query log · Search index rebuild job · Search index health check`.split(' · '),
    },
    {
        code: 'F-PERF9', name: 'Background Jobs & Queue Performance (§109)', pad: 3, expected: 20,
        acc: 'queue behaviour verified: priority, retries with backoff, alerts and dead-letter store',
        items: `Queue worker pool sized · Separate queues per job type · Priority queues (OTP > marketing) · Job batching · Job chunking · Job timeouts · Job retries with backoff · Job failure alerts · Failed-job dead-letter store · Failed-job bulk retry · Job metrics dashboard · Queue backlog alerts · Queue draining on deploy · Graceful worker shutdown · Horizon (or equivalent) monitoring · Scheduled-task monitoring · Overlapping-job prevention · Job idempotency keys · Job payload size limits · Job encryption where needed`.split(' · '),
    },
    {
        code: 'F-PERF10', name: 'API Performance (§110)', pad: 3, expected: 20,
        acc: 'API behaviour verified: caching, conditional headers, versioning and SLA',
        items: `API response caching · ETag support · If-None-Match handling · Last-Modified headers · Gzip/Brotli response · JSON field pruning · API pagination defaults · API rate-limit headers · API versioning · API deprecation headers · API docs (OpenAPI) · API test suite · API load test · API stress test · API error budget · API SLA · API slow-endpoint alert · API request tracing · API response compression · API connection reuse`.split(' · '),
    },
    {
        code: 'F-PERF11', name: 'Load & Capacity Testing (§111)', pad: 3, expected: 20,
        acc: 'load-test scenario run against staging with report archived',
        items: `k6 smoke test · k6 load test 1000 VU · k6 stress test · k6 soak test 1h · k6 spike test · Test against staging · Test reports archived · Test regressions tracked · Database bottleneck analysis · Redis bottleneck analysis · Websocket bottleneck analysis · CDN hit-ratio report · Capacity forecast · Capacity-plan doc · Autoscale plan (if VPS) · CDN origin offload · Static asset long-cache · Varnish/Reverse-proxy option · HTTP cache headers audit · Performance regression gate in CI`.split(' · '),
    },
    {
        code: 'F-PERF12', name: 'Uptime & Reliability (§112)', pad: 3, expected: 15,
        acc: 'monitor in place with alerting, SLO definition and error-budget tracking',
        items: `External uptime monitor · Per-region uptime checks · SSL expiry monitor · Domain expiry monitor · DNS monitor · CDN status monitor · Provider status monitor · Incident banner toggle · Public status page (opt) · Status-page auto-update · Postmortem template · SLO definitions · Error budget tracking · SLO dashboard · SLO breach alert`.split(' · '),
    },
    {
        code: 'F-PERF13', name: 'Observability Stack (§113)', pad: 3, expected: 20,
        acc: 'observability signal shipped with PII redaction, retention tiers and alert routing',
        items: `Structured JSON logs · Log correlation ID per request · Log-level config per env · Sensitive-field redaction · Distributed tracing (opt) · APM integration (opt) · Sentry integration · Sentry release tracking · Source-map upload · Metric export (Prometheus-compatible) · Custom business metrics · Dashboard per module · Alerting rules · Alert routing (email/Slack/SMS) · Alert fatigue review · Log retention tiers · Log archive to cold storage · Trace sampling config · PII-safe tracing · On-call runbook links in alerts`.split(' · '),
    },
];
