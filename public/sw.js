const APP_SCOPE = self.registration.scope;
const APP_BASE = new URL(APP_SCOPE).pathname.replace(/\/$/, '');
const SHELL_CACHE = 'kingdom-connect-shell-v3';
const shellUrl = (path) => new URL(path, APP_SCOPE).href;
const SHELL_ASSETS = [
    shellUrl('manifest.webmanifest'),
    shellUrl('favicon.ico'),
    shellUrl('icons/icon.svg'),
    shellUrl('icons/favicon-16.png'),
    shellUrl('icons/favicon-32.png'),
    shellUrl('icons/favicon-48.png'),
    shellUrl('icons/apple-touch-icon.png'),
    shellUrl('icons/icon-192.png'),
    shellUrl('icons/icon-512.png'),
    shellUrl('icons/icon-maskable-512.png'),
    shellUrl('icons/icon-192.svg'),
    shellUrl('icons/icon-512.svg'),
    shellUrl('icons/icon-maskable.svg'),
];
const API_PREFIX = `${APP_BASE}/api/`;
const APP_SHELL = shellUrl('app');

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(SHELL_CACHE)
            .then((cache) => cache.addAll(SHELL_ASSETS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys
                    .filter((key) => key.startsWith('kingdom-connect-shell-') && key !== SHELL_CACHE)
                    .map((key) => caches.delete(key)),
            ))
            .then(() => self.clients.claim()),
    );
});

async function handleNavigation(request) {
    const cache = await caches.open(SHELL_CACHE);
    const cached = await cache.match(request, { ignoreSearch: true });
    if (cached) return cached;

    try {
        const response = await fetch(request);
        if (response.ok && response.type === 'basic') {
            await cache.put(request, response.clone());
        }
        return response;
    } catch {
        const shell = await cache.match(APP_SHELL);
        if (shell) return shell;

        return new Response(
            '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>KINGDOM CONNECT — Offline</title></head><body style="font-family:Georgia,serif;background:#f8f5ee;color:#0b1f3a;padding:3rem"><h1>KINGDOM CONNECT</h1><p>The workspace is offline. Please reconnect to continue.</p></body></html>',
            { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } },
        );
    }
}

async function handleAsset(request) {
    const cached = await caches.match(request, { ignoreSearch: true });
    if (cached) return cached;

    const response = await fetch(request);
    if (response.ok && response.type === 'basic') {
        const cache = await caches.open(SHELL_CACHE);
        await cache.put(request, response.clone());
    }
    return response;
}

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    if (url.pathname.startsWith(API_PREFIX) || request.headers.has('Authorization')) {
        event.respondWith(fetch(request));
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(handleNavigation(request));
        return;
    }

    event.respondWith(handleAsset(request));
});
