require('./bootstrap');

window.Vue = require('vue');

// register global components
import vSelect from 'vue-select'

Vue.component('v-select', vSelect)
import 'vue-select/dist/vue-select.css';

import Select2 from 'v-select2-component';
Vue.component('Select2', Select2);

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

import Popper from 'vue-popperjs';
import 'vue-popperjs/dist/vue-popper.css';
Vue.component('popper', Popper);
import Vuetify from 'vuetify'
// import 'vuetify/dist/vuetify.min.css'

//import vue barcoade
import VueBarcode from '@chenfengyuan/vue-barcode';
Vue.component(VueBarcode.name, VueBarcode);

Vue.use(Vuetify)
// import mixin from './plugins/mixin'
//Vue.component('create-shift', require('./components/hr/shift/ShiftCreate.vue').default);

// import  hr js components
require('./resources/hr');
require('./resources/commercial');
require('./resources/finance');
require('./resources/store');
require('./resources/merchandising');
require('./resources/compliance');
require('./resources/globalSetting');
require('./resources/production');
require('./resources/billBooking');
require('./resources/machineInventory');
require('./resources/store_inventory');
require('./resources/indentTracking');
require('./resources/mkt');
require('./resources/industrial-engineering');

require('./resources/productionTracking');
// Datatable Core Component
require('./resources/datatable');

const app = new Vue({
    el: '#app',
    http: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    },
    vuetify: new Vuetify(),

});

