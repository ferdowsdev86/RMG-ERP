import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
 
window.Pusher = Pusher;
 
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '34e7ed62cc836ee5ad58',
    cluster: 'ap1',
    forceTLS: true
});