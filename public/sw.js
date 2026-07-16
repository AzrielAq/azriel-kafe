// Service Worker minimal untuk PWA JakBar Cafe Hub
// Fungsi utama: cache shell app agar bisa di-launch saat offline
// (meskipun sebagian besar fitur butuh internet, shell app cache memastikan UI tidak blank)

const CACHE = 'jakbar-cafe-v1';
const SHELL = ['/mobile.html', '/manifest.json'];

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(CACHE).then((c) => c.addAll(SHELL).catch(() => {})));
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then((keys) => Promise.all(
      keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))
    )).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (e) => {
  const url = new URL(e.request.url);

  // Hanya cache GET request method
  if (e.request.method !== 'GET') return;

  // Untuk API request: network first
  if (url.pathname.startsWith('/api/') || url.host.includes('railway.app')) {
    e.respondWith(
      fetch(e.request).catch(() => new Response(JSON.stringify({ offline: true }), { headers: { 'Content-Type': 'application/json' } }))
    );
    return;
  }

  // Untuk shell/static: cache first
  e.respondWith(
    caches.match(e.request).then((cached) => cached || fetch(e.request))
  );
});
