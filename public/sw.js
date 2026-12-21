const CACHE_VERSION = 'ksp-tl-v1';
const OFFLINE_URL = new URL('offline.html', self.registration.scope).href;

const PRECACHE_URLS = [
    OFFLINE_URL,
    new URL('manifest.webmanifest', self.registration.scope).href,
    new URL('icons/icon-192x192.png', self.registration.scope).href,
    new URL('icons/icon-512x512.png', self.registration.scope).href,
    new URL('icons/apple-touch-icon.png', self.registration.scope).href,
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_VERSION)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => key !== CACHE_VERSION)
                        .map((key) => caches.delete(key))
                )
            )
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;

    // Never intercept non-GET requests (forms, deposits, withdrawals, logins)
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    // Only handle same-origin requests; let CDNs/tiles behave normally
    if (url.origin !== self.location.origin) {
        return;
    }

    // Never cache dynamic API endpoints
    if (url.pathname.includes('/api/')) {
        return;
    }

    // HTML page navigations: Network-first with branded offline fallback
    // (Never serve stale authenticated financial dashboards from cache)
    if (request.mode === 'navigate' || request.headers.get('accept')?.includes('text/html')) {
        event.respondWith(
            fetch(request).catch(async () => {
                const cachedOffline = await caches.match(OFFLINE_URL);
                return cachedOffline || new Response('Offline', { status: 503, statusText: 'Offline' });
            })
        );
        return;
    }

    // Static assets (CSS, JS, images, icons, fonts): Stale-while-revalidate
    const isStaticAsset = /\.(?:css|js|png|jpg|jpeg|webp|svg|ico|woff2?|ttf|webmanifest)$/i.test(url.pathname);
    if (isStaticAsset) {
        event.respondWith(
            caches.match(request).then((cached) => {
                const fetchPromise = fetch(request)
                    .then((networkResponse) => {
                        if (networkResponse && networkResponse.ok) {
                            const clone = networkResponse.clone();
                            caches.open(CACHE_VERSION).then((cache) => cache.put(request, clone));
                        }
                        return networkResponse;
                    })
                    .catch(() => cached);

                return cached || fetchPromise;
            })
        );
    }
});
