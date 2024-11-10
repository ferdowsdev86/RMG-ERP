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

//import vue barcoade
import VueBarcode from '@chenfengyuan/vue-barcode';
Vue.component(VueBarcode.name, VueBarcode);

import mixin from "./plugins/mixin.js";

window.eventBus = new Vue()


// role and permissions
let permissionsMetaContent = document.querySelector('meta[name="permissions"]');
if (permissionsMetaContent != undefined) {
    window.permissions = JSON.parse(permissionsMetaContent.getAttribute('content'));

}
let rolesMetaContent = document.querySelector('meta[name="roles"]');
if (rolesMetaContent != undefined) {
    window.roles = JSON.parse(rolesMetaContent.getAttribute('content'));
}

const appData = window.App || {};
Vue.prototype.$user = appData.user || null;
Vue.prototype.$employee = appData.employee || null;
Vue.prototype.$employeeImage = appData.employeeImage || '/assets/images/user/09.jpg'; // Fallback image path

Vue.mixin(mixin);

require('./resources/store');
require('./resources/store_inventory');

// Datatable Core Component
require('./resources/datatable');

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

