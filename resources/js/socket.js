import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
 
window.Pusher = Pusher;
 
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '601c2e481e8396f16def',
    cluster: 'ap1',
    forceTLS: true
});