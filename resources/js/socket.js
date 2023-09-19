import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
 
window.Pusher = Pusher;
 
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '4d8c19fde7475cb25a28',
    cluster: 'ap1',
    forceTLS: true
});