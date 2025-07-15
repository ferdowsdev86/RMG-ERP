window.Vue = require('vue');

Vue.component('booking', require('./../components/Wash/Booking/Index.vue').default);
Vue.component('booking-create', require('./../components/Wash/Booking/Create.vue').default);
Vue.component('booking-edit', require('./../components/Wash/Booking/Edit.vue').default);
Vue.component('booking-view', require('./../components/Wash/Booking/View.vue').default);
Vue.component('booking-parking-list', require('./../components/Wash/Booking/ParkingList.vue').default);
Vue.component('pi-list', require('./../components/Wash/PI/Index.vue').default);
Vue.component('pi-create', require('./../components/Wash/PI/Create.vue').default);
Vue.component('pi-view', require('./../components/Wash/PI/View.vue').default);