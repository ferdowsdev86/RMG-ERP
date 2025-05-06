require('./bootstrap');

window.Vue = require('vue');

// register global components
import vSelect from 'vue-select'

Vue.component('v-select', vSelect)
import 'vue-select/dist/vue-select.css';

import VueAutosuggest from "vue-autosuggest";
Vue.use(VueAutosuggest);

window.moment = require('moment');
Vue.use(require('vue-moment'));

import Popper from 'vue-popperjs';
import 'vue-popperjs/dist/vue-popper.css';
Vue.component('popper', Popper);

import Vuetify from 'vuetify'
Vue.use(Vuetify)

require('./resources/production');
require('./resources/productionTracking');

// Datatable Core Component
require('./resources/datatable');

import mixin from "./plugins/mixin.js";

Vue.mixin(mixin);


// role and permissions
let permissionsMetaContent = document.querySelector('meta[name="permissions"]');
if (permissionsMetaContent != undefined) {
    window.permissions = JSON.parse(permissionsMetaContent.getAttribute('content'));

}
let rolesMetaContent = document.querySelector('meta[name="roles"]');
if (rolesMetaContent != undefined) {
    window.roles = JSON.parse(rolesMetaContent.getAttribute('content'));
}

//import vue barcoade
import VueBarcode from '@chenfengyuan/vue-barcode';
Vue.component(VueBarcode.name, VueBarcode);

Vue.component('roll-details', require('./components/Store-Inventory/RollDetails.vue').default);

const app = new Vue({
    el: '#app',
    http: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    },
    vuetify: new Vuetify(),
});

