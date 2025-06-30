require('./bootstrap');

window.Vue = require('vue');

// register global components
import vSelect from 'vue-select'

Vue.component('v-select', vSelect)
import 'vue-select/dist/vue-select.css';
import SimplePrint from "simple-print";
import VueAutosuggest from "vue-autosuggest";
Vue.use(VueAutosuggest);

import helpers from './resources/helpers'
const plugin = {
  install () {
    Vue.helpers = helpers
    Vue.prototype.$helpers = helpers
  }
}
Vue.use(plugin);
window.moment = require('moment');
Vue.use(require('vue-moment'));
Vue.component('login-qrcode', require('./components/LoginQrCode.vue').default);
import Popper from 'vue-popperjs';
import 'vue-popperjs/dist/vue-popper.css';
Vue.component('popper', Popper);

require('./resources/hr');

// Datatable Core Component
require('./resources/datatable');

const app = new Vue({
    el: '#app',
    http: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    },

});

