import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

let pusherKey = '601c2e481e8396f16def';

if (process.env.NODE_ENV == 'production') {
    pusherKey = '4d8c19fde7475cb25a28'//34e7ed62cc836ee5ad58
}

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: pusherKey,
    cluster: 'ap1',
    forceTLS: true
});