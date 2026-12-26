self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('push', (event) => {
    let payload = {};

    try {
        payload = event.data ? event.data.json() : {};
    } catch {
        payload = {
            title: 'Studio',
            body: event.data ? event.data.text() : 'A new book is ready for review.',
        };
    }

    const title = payload.title || 'Studio';
    const options = {
        body: payload.body || 'A narration has been submitted for verification.',
        icon: payload.icon || '/icon-192.png',
        badge: payload.icon || '/icon-192.png',
        tag: payload.tag || 'studio-review',
        renotify: true,
        data: {
            url: payload.url || '/admin/reviews',
        },
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const targetUrl = (event.notification.data && event.notification.data.url) || '/admin/reviews';

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clients) => {
            for (const client of clients) {
                if (client.url.startsWith(self.location.origin) && 'focus' in client) {
                    if ('navigate' in client) {
                        return client.navigate(targetUrl).then((navigated) => (navigated || client).focus());
                    }
                    return client.focus();
                }
            }

            if (self.clients.openWindow) {
                return self.clients.openWindow(targetUrl);
            }

            return undefined;
        })
    );
});
