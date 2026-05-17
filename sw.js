/* ================================================= */
/* SERVICE WORKER - PWA para DevSprinters Landing */
/* ================================================= */

const CACHE_VERSION = 'v2.0.1';
const CACHE_NAME = `devsprinters-${CACHE_VERSION}`;
const OFFLINE_PAGE = '/offline.html';

// Assets críticos para pre-cache (archivos de build)
const CRITICAL_ASSETS = [
  '/',
  '/index.php',
  '/assets/build/styles.min.css?v=20260402d',
  '/assets/build/app.min.js?v=20260401b',
  '/assets/logos/devsprinter_logo_bg_white.webp',
  '/assets/favicons/android-chrome-192x192.png',
  '/assets/favicons/android-chrome-512x512.png'
];

// Eventos del Service Worker

// INSTALL - Pre-cache de assets críticos
self.addEventListener('install', (event) => {
  console.log('[SW] Installing Service Worker v' + CACHE_VERSION);

  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        console.log('[SW] Pre-caching critical assets');
        return cache.addAll(CRITICAL_ASSETS);
      })
      .then(() => {
        console.log('[SW] All critical assets cached');
        return self.skipWaiting(); // Activa inmediatamente
      })
      .catch((error) => {
        console.error('[SW] Pre-cache failed:', error);
      })
  );
});

// ACTIVATE - Limpiar caches antiguos
self.addEventListener('activate', (event) => {
  console.log('[SW] Activating Service Worker v' + CACHE_VERSION);

  event.waitUntil(
    caches.keys()
      .then((cacheNames) => {
        return Promise.all(
          cacheNames.map((cacheName) => {
            if (cacheName.startsWith('devsprinters-') && cacheName !== CACHE_NAME) {
              console.log('[SW] Deleting old cache:', cacheName);
              return caches.delete(cacheName);
            }
          })
        );
      })
      .then(() => {
        console.log('[SW] Old caches cleaned');
        return self.clients.claim(); // Toma control de todas las páginas
      })
  );
});

// FETCH - Estrategias de cache
self.addEventListener('fetch', (event) => {
  const { request } = event;
  const url = new URL(request.url);

  // Solo cachear requests del mismo origen
  if (url.origin !== location.origin) {
    return;
  }

  // Estrategia según tipo de recurso
  if (request.method !== 'GET') {
    // No cachear POST/PUT/DELETE
    return;
  }

  // Páginas HTML - Network First (siempre intentar red primero)
  if (request.headers.get('accept').includes('text/html')) {
    event.respondWith(networkFirst(request));
    return;
  }

  // CSS, JS, Imágenes - Cache First (más rápido)
  if (
    request.url.match(/\.(css|js|jpg|jpeg|png|webp|svg|gif|ico|woff|woff2|ttf|otf)$/)
  ) {
    event.respondWith(cacheFirst(request));
    return;
  }

  // API calls - Network Only (no cachear)
  if (request.url.includes('/api/')) {
    event.respondWith(fetch(request));
    return;
  }

  // Default: Network First
  event.respondWith(networkFirst(request));
});

// Estrategia: Cache First
async function cacheFirst(request) {
  const cache = await caches.open(CACHE_NAME);
  const cached = await cache.match(request);

  if (cached) {
    console.log('[SW] Cache hit:', request.url);
    // Actualizar cache en background
    fetch(request).then((response) => {
      if (response && response.status === 200) {
        cache.put(request, response.clone());
      }
    });
    return cached;
  }

  console.log('[SW] Cache miss, fetching:', request.url);
  const response = await fetch(request);

  if (response && response.status === 200) {
    cache.put(request, response.clone());
  }

  return response;
}

// Estrategia: Network First
async function networkFirst(request) {
  try {
    const response = await fetch(request);

    if (response && response.status === 200) {
      const cache = await caches.open(CACHE_NAME);
      cache.put(request, response.clone());
    }

    return response;
  } catch (error) {
    console.log('[SW] Network failed, trying cache:', request.url);
    const cached = await caches.match(request);

    if (cached) {
      return cached;
    }

    // Si no hay cache, mostrar página offline para HTML
    if (request.headers.get('accept').includes('text/html')) {
      return caches.match(OFFLINE_PAGE);
    }

    throw error;
  }
}

// PUSH NOTIFICATIONS - Futuro feature
self.addEventListener('push', (event) => {
  if (!event.data) return;

  const data = event.data.json();
  const title = data.title || 'DevSprinters';
  const options = {
    body: data.body || 'Tienes una nueva notificación',
    icon: '/assets/favicons/android-chrome-192x192.png',
    badge: '/assets/favicons/android-chrome-192x192.png',
    data: data.url || '/'
  };

  event.waitUntil(
    self.registration.showNotification(title, options)
  );
});

// NOTIFICATION CLICK
self.addEventListener('notificationclick', (event) => {
  event.notification.close();

  event.waitUntil(
    clients.openWindow(event.notification.data || '/')
  );
});

// SYNC - Background Sync para formularios offline
self.addEventListener('sync', (event) => {
  if (event.tag === 'sync-lead-forms') {
    event.waitUntil(syncLeadForms());
  }
});

async function syncLeadForms() {
  // Implementar sincronización de formularios enviados offline
  console.log('[SW] Syncing offline lead forms...');
  // TODO: Recuperar formularios guardados en IndexedDB y enviarlos
}
