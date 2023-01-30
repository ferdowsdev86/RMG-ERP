require('./bootstrap');

window.Vue = require('vue');

// register global components
import vSelect from 'vue-select'

Vue.component('v-select', vSelect)
import 'vue-select/dist/vue-select.css';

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
import kiContext from '@kiyoaki_w/vue-context'
Vue.use(kiContext)

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faArrowRight, faArrowLeft, faArrowUp, faArrowDown } from '@fortawesome/free-solid-svg-icons'
library.add(faArrowRight, faArrowLeft, faArrowUp, faArrowDown)
Vue.component('font-awesome-icon', FontAwesomeIcon)

// import  hr js components
require('./resources/hr');
require('./resources/commercial');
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

