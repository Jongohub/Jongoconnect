const CACHE_NAME = 'jongohub-v3';

const STATIC_ASSETS = [
    '/jongohub/public/assets/css/app.css',
    '/jongohub/public/assets/js/app.js',
    '/jongohub/public/assets/img/logo.png',
    '/jongohub/public/assets/img/default.jpg',
];

// Install — cache static assets only
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

// Activate — clean up old caches
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// Fetch — only cache static assets, let everything else go to network normally
self.addEventListener('fetch', event => {
    const url = event.request.url;

    // Only handle GET requests for static assets
    if (event.request.method !== 'GET') return;
    if (!url.includes('/assets/') && !url.includes('/uploads/')) return;

    event.respondWith(
        caches.match(event.request).then(cached => {
            if (cached) return cached;
            return fetch(event.request).then(response => {
                if (response.ok) {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then(cache => cache.put(event.request, clone));
                }
                return response;
            });
        })
    );
});
