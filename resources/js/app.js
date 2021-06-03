require('./bootstrap');

window.Vue = require('vue');

// register global components
/*Vue.component('base-loading', require('./components/Common/BaseLoading.vue').default);
Vue.component('base-modal', require('./components/Common/BaseModal.vue').default);*/

// import  hr js components
//Vue.component('create-shift', require('./components/hr/shift/ShiftCreate.vue').default);
//require('./resources/hr');


const app = new Vue({
    el: '#app',
    http: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    } 
});

