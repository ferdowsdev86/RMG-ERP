require('./bootstrap');

window.Vue = require('vue');

// register global components
/*Vue.component('base-loading', require('./components/Common/BaseLoading.vue').default);
Vue.component('base-modal', require('./components/Common/BaseModal.vue').default);*/

// const files = require.context('./', true, /\.vue$/i)
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))

Vue.component('job-card', require('./components/Hr/job_card/Index.vue').default);
Vue.component('report-menu', require('./components/Hr/common/ReportMenu.vue').default);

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

