require('./bootstrap');

window.Vue = require('vue');

// register global components
import vSelect from 'vue-select'

Vue.component('v-select', vSelect)
import 'vue-select/dist/vue-select.css';

import VueAutosuggest from "vue-autosuggest";
Vue.use(VueAutosuggest);
/*
import helpers from './resources/helpers'
const plugin = {
  install () {
    Vue.helpers = helpers
    Vue.prototype.$helpers = helpers
  }
}
Vue.use(plugin);*/

window.moment = require('moment');
Vue.use(require('vue-moment'));

import Popper from 'vue-popperjs';
import 'vue-popperjs/dist/vue-popper.css';
Vue.component('popper', Popper);

import Vuetify from 'vuetify'
// import 'vuetify/dist/vuetify.min.css'
Vue.use(Vuetify)

//import vue barcoade
/*import VueBarcode from '@chenfengyuan/vue-barcode';
Vue.component(VueBarcode.name, VueBarcode);*/
Vue.component('login-qrcode', '')
Vue.component('login-qrcode', require('./components/LoginQrCode.vue').default);
// import mixin from './plugins/mixin'

// require('./resources/hr');
// require('./resources/commercial');
// require('./resources/finance');
// require('./resources/merchandising');
// require('./resources/store');
// require('./resources/store_inventory');
// require('./resources/compliance');
require('./resources/globalSetting');
// require('./resources/production');
// require('./resources/billBooking');
// require('./resources/machineInventory');
// require('./resources/indentTracking');
// require('./resources/mkt');
// require('./resources/industrial-engineering');
// require('./resources/productionTracking');

// Data table Core Component
// require('./resources/datatable');
// import { xhrReq } from './http';
// Vue.use(xhrReq);

const app = new Vue({
    el: '#app',
    http: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    },
    // xhrReq: xhrReq,
    vuetify: new Vuetify(),
});

