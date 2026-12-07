/*
 * LoveConnect PWA runtime (F-PWA-025…030, F-PWA2-027…028, F-PWA5-016/017).
 * Deterministic client behaviour: SW registration, install prompt with
 * deferral/suppression, update flow, offline banner. No AI involvement.
 */
(function () {
    'use strict';

    // --- Service worker registration (F-PWA2-001) -------------------------
    if (!('serviceWorker' in navigator)) {
        return;
    }

    var deferredPrompt = null;
    var INSTALL_DISMISS_KEY = 'lc_install_dismissed_at';
    var INSTALL_DISMISS_DAYS = 30;

    // --- Install prompt UX with deferral + suppression (F-PWA-026…028) ----
    function recentlyDismissed() {
        try {
            var at = localStorage.getItem(INSTALL_DISMISS_KEY);
            return at && (Date.now() - Number(at)) < INSTALL_DISMISS_DAYS * 86400000;
        } catch (e) { return false; }
    }

    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        if (recentlyDismissed()) {
            return; // F-PWA-028 — suppression
        }
        deferredPrompt = event;
        var bar = document.getElementById('lc-install-bar');
        if (bar) {
            bar.hidden = false; // F-PWA-026 — prompt UX
        }
    });

    document.addEventListener('click', function (event) {
        var target = event.target.closest ? event.target.closest('[data-lc-install]') : null;
        if (!target) {
            return;
        }
        event.preventDefault();

        if (target.hasAttribute('data-lc-install-dismiss')) {
            try { localStorage.setItem(INSTALL_DISMISS_KEY, String(Date.now())); } catch (e) {}
            var bar = document.getElementById('lc-install-bar');
            if (bar) { bar.hidden = true; }
            return;
        }

        if (deferredPrompt) {
            deferredPrompt.prompt();
            deferredPrompt.userChoice.finally(function () {
                deferredPrompt = null;
                var b = document.getElementById('lc-install-bar');
                if (b) { b.hidden = true; }
            });
        }
    });

    window.addEventListener('appinstalled', function () {
        var bar = document.getElementById('lc-install-bar');
        if (bar) { bar.hidden = true; }
    });

    // --- Offline / online banner (F-PWA5-017, F-PWA9-001/002) -------------
    function updateOnlineState() {
        var banner = document.getElementById('lc-offline-banner');
        if (!banner) {
            return;
        }
        banner.hidden = navigator.onLine !== false;
    }

    window.addEventListener('online', updateOnlineState);
    window.addEventListener('offline', updateOnlineState);
    document.addEventListener('DOMContentLoaded', updateOnlineState);

    // --- Registration + update flow (F-PWA2-027…028) ---------------------
    navigator.serviceWorker.register('/sw.js').then(function (registration) {
        registration.addEventListener('updatefound', function () {
            var worker = registration.installing;
            if (!worker) { return; }
            worker.addEventListener('statechange', function () {
                if (worker.state === 'installed' && navigator.serviceWorker.controller) {
                    var prompt = document.getElementById('lc-update-prompt');
                    if (prompt) {
                        prompt.hidden = false; // F-PWA2-028 — "Update available"
                        prompt.addEventListener('click', function (e) {
                            if (e.target && e.target.hasAttribute('data-lc-update-apply')) {
                                worker.postMessage('skip-waiting'); // F-PWA2-029
                                window.location.reload();
                            }
                        });
                    }
                }
            });
        });
    }).catch(function (err) {
        // F-PWA2-030 — error logging without breaking the page.
        if (window.console && console.warn) {
            console.warn('[LoveConnect] service worker registration failed:', err);
        }
    });
})();
