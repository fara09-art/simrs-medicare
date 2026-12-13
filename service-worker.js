// Service worker PWA SIMRS MediCare (Bab 41)
var CACHE = 'medicare-v1';
var ASSETS = ['./offline.html', './assets/css/app.css', './assets/js/app.js', './manifest.json'];
self.addEventListener('install', function (e) {
  e.waitUntil(caches.open(CACHE).then(function (c) { return c.addAll(ASSETS); }));
  self.skipWaiting();
});
self.addEventListener('activate', function (e) {
  e.waitUntil(caches.keys().then(function (keys) {
    return Promise.all(keys.filter(function (k) { return k !== CACHE; })
      .map(function (k) { return caches.delete(k); }));
  }));
});
self.addEventListener('fetch', function (e) {
  if (e.request.method !== 'GET') return;
  e.respondWith(
    fetch(e.request).catch(function () {
      return caches.match(e.request).then(function (r) {
        return r || caches.match('./offline.html');
      });
    })
  );
});
self.addEventListener('push', function (e) {
  var data = {};
  try { data = e.data.json(); } catch (err) {}
  e.waitUntil(self.registration.showNotification(data.title || 'SIMRS MediCare', {
    body: data.body || 'Ada notifikasi baru.'
  }));
});
