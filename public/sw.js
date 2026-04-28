const CACHE_NAME = 'gpstracker-v1';
const ASSETS_TO_CACHE = [
    '/tracker',
    // We can't easily guess Vite filenames here, so we rely on runtime caching
];

self.addEventListener('install', (event) => {
    self.skipWaiting();
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(ASSETS_TO_CACHE).catch(err => console.log('Accidental mismatch in precache', err));
        })
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    // Only handle GET requests for navigation or assets
    if (event.request.method !== 'GET') return;

    // Check if it's an API call - let browser handle or fail (logic handled in app)
    // But actually, we want the APP to load. The API calls inside will fail and be handled by our JS.
    const url = new URL(event.request.url);
    if (url.pathname.startsWith('/api/')) return;

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                // If valid response, clone and cache
                // cache 'basic' (same-origin) and 'cors' (external assets like fonts/vite)
                if (response && response.status === 200 && (response.type === 'basic' || response.type === 'cors')) {
                    const responseToCache = response.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, responseToCache);
                    });
                }
                return response;
            })
            .catch(() => {
                // If offline, try cache
                return caches.match(event.request).then((response) => {
                    if (response) {
                        return response;
                    }
                    // Fallback not found?
                    // Could return a custom offline page here if we had one.
                    return Promise.reject('no-match');
                });
            })
    );
});
