/*
 * LoveConnect service worker (F-PWA2-001…030, F-PERF5-028…030).
 *
 * Deterministic behaviour only — no AI involvement. Precaches the app shell,
 * serves assets cache-first (stale-while-revalidate), pages network-first with
 * an offline fallback, supports skip-waiting updates and a push handler.
 */

const CACHE_VERSION = 'lc-v1';
const PRECACHE = [
    '/',
    '/offline.html',
    '/css/app.css',
    '/js/app.js',
    '/js/pwa.js',
    '/images/favicon.svg',
    '/manifest.json',
];

// F-PWA2-002 — precache app shell on install.
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_VERSION)
            .then((cache) => cache.addAll(PRECACHE))
            .then(() => self.skipWaiting()) // F-PWA2-029
    );
});

// F-PWA2-006/007/008 — cache versioning + rotation: drop old caches on activate.
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys.filter((key) => key !== CACHE_VERSION).map((key) => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    // Never cache private/API/payments surfaces (F-SEO2-029 spirit: private stays private).
    if (['/api', '/payments', '/webhooks', '/admin', '/install'].some((p) => url.pathname.startsWith(p))) {
        return;
    }

    // Static assets: cache-first with background refresh (F-PWA2-003, F-PERF4-009).
    if (url.pathname.startsWith('/css/') || url.pathname.startsWith('/js/') || url.pathname.startsWith('/images/')) {
        event.respondWith(
            caches.open(CACHE_VERSION).then(async (cache) => {
                const cached = await cache.match(request);
                const network = fetch(request).then((response) => {
                    if (response.ok) {
                        cache.put(request, response.clone());
                    }
                    return response;
                }).catch(() => cached);

                return cached || network;
            })
        );
        return;
    }

    // Pages: network-first with offline fallback (F-PWA2-004/005).
    event.respondWith(
        fetch(request)
            .then((response) => {
                const copy = response.clone();
                caches.open(CACHE_VERSION).then((cache) => cache.put(request, copy)).catch(() => {});
                return response;
            })
            .catch(async () => (await caches.match(request)) || caches.match('/offline.html'))
    );
});

// F-PWA2-013…026 — web push: show notification, deep-link on click.
self.addEventListener('push', (event) => {
    let payload = { title: 'LoveConnect', body: 'You have a new notification.', url: '/' };

    try {
        payload = { ...payload, ...(event.data ? event.data.json() : {}) };
    } catch (_) {
        if (event.data) {
            payload.body = event.data.text();
        }
    }

    event.waitUntil(self.registration.showNotification(payload.title, {
        body: payload.body,
        icon: '/images/app-icon.png',
        badge: '/images/favicon.svg',
        data: { url: payload.url },
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const target = (event.notification.data && event.notification.data.url) || '/';

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clients) => {
            for (const client of clients) {
                if ('focus' in client) {
                    client.navigate(target);
                    return client.focus();
                }
            }
            return self.clients.openWindow(target);
        })
    );
});

// F-PWA2-028 — "Update available" prompt support via message.
self.addEventListener('message', (event) => {
    if (event.data === 'skip-waiting') {
        self.skipWaiting();
    }
});
