require('./bootstrap');

window.Vue = require('vue');

// register global components
import vSelect from 'vue-select'

Vue.component('v-select', vSelect)
import 'vue-select/dist/vue-select.css'; 
/*Vue.component('base-loading', require('./components/Common/BaseLoading.vue').default);
Vue.component('base-modal', require('./components/Common/BaseModal.vue').default);*/


//Vue.component('create-shift', require('./components/hr/shift/ShiftCreate.vue').default);


// import  hr js components
require('./resources/hr');

const app = new Vue({
    el: '#app',
    http: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    } 
});

