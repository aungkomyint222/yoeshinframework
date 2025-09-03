const CACHE_NAME = 'image-cache-v1';
const IMAGES_TO_CACHE = [
  'https://picsum.photos/id/1/400/300.webp?quality=80',
  'https://picsum.photos/id/2/400/300.webp?quality=80',
  'https://picsum.photos/id/3/400/300.webp?quality=80'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        return Promise.all(
          IMAGES_TO_CACHE.map(url => {
            return cache.add(url).catch(err => {
              console.log('Failed to cache', url, err);
            });
          })
        );
      })
  );
});

self.addEventListener('fetch', (event) => {
  if (event.request.url.includes('picsum.photos')) {
    event.respondWith(
      caches.match(event.request)
        .then((cachedResponse) => cachedResponse || fetch(event.request))
    );
  }
});
