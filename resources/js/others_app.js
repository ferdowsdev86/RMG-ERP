require('./bootstrap');

window.Vue = require('vue');

// import vue barcoade
import VueBarcode from '@chenfengyuan/vue-barcode';
Vue.component(VueBarcode.name, VueBarcode);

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

import SimplePrint from "simple-print";

import Vuetify from 'vuetify'
Vue.use(Vuetify)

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

require('./resources/compliance');
require('./resources/billBooking');
require('./resources/monitoring');
require('./resources/machineInventory');
require('./resources/indentTracking');
require('./resources/industrial-engineering');
require('./resources/mcontrading');
// require('./resources/finance');
// import mixin from "./plugins/mixin.js";

Vue.component('cpms', require('./components/industrial_engineering/Cpms.vue').default);

// Vue.mixin({
//     methods: {
//         numberFormat(number, decimals, decPoint, thousandsSep) {
//             number = (number + '').replace(/[^0-9+\-Ee.]/g, '')
//             const n = !isFinite(+number) ? 0 : +number
//             const prec = !isFinite(+decimals) ? 0 : Math.abs(decimals)
//             const sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep
//             const dec = (typeof decPoint === 'undefined') ? '.' : decPoint
//             let s = ''
//             const toFixedFix = function (n, prec) {
//                 if (('' + n).indexOf('e') === -1) {
//                     return +(Math.round(n + 'e+' + prec) + 'e-' + prec)
//                 } else {
//                     const arr = ('' + n).split('e')
//                     let sig = ''
//                     if (+arr[1] + prec > 0) {
//                         sig = '+'
//                     }
//                     return (+(Math.round(+arr[0] + 'e' + sig + (+arr[1] + prec)) + 'e-' + prec)).toFixed(prec)
//                 }
//             }
//             // @todo: for IE parseFloat(0.55).toFixed(0) = 0;
//             s = (prec ? toFixedFix(n, prec).toString() : '' + Math.round(n)).split('.')
//             if (s[0].length > 3) {
//                 s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep)
//             }
//             if ((s[1] || '').length < prec) {
//                 s[1] = s[1] || ''
//                 s[1] += new Array(prec - s[1].length + 1).join('0')
//             }
//             return s.join(dec)
//         },
//         currencyFormat(number, currency = 'USD', locale) {
//             if (locale == undefined) {
//                 switch (currency) {
//                     case 'USD':
//                         locale = 'en-US';
//                         break;
//                     case 'BDT':
//                         locale = 'bn-BD';
//                         break;
//                     case 'EUR':
//                         locale = 'en-GB'
//                         break;
//                     case 'CNY':
//                         locale = 'zh-CN'
//                         break;
//                     case 'JPY':
//                         locale = 'ja-JP'
//                         break;
//                     case 'HKD':
//                         locale = 'zh-HK'
//                         break;
//                     default:
//                         locale = 'en-US';
//                         break;
//                 }
//             }
//             return new Intl.NumberFormat(locale, { style: 'currency', currency: currency, currencySign: 'accounting' }).format(number);
//         },
//         floating2Point(number) {
//             return Math.round((number + Number.EPSILON) * 100) / 100;
//         },
//     }
// });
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

