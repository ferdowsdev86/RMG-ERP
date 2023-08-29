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

// helper mixins
Vue.mixin({
    methods: {
        currencyFormat(number, currency = 'USD', locale) {
            if (locale == undefined) {
                switch (currency) {
                    case 'USD':
                        locale = 'en-US';
                        break;
                    case 'BDT':
                        locale = 'bn-BD';
                        break;
                    case 'EUR':
                        locale = 'en-GB'
                        break;
                    case 'CNY':
                        locale = 'zh-CN'
                        break;
                    case 'JPY':
                        locale = 'ja-JP'
                        break;
                    case 'HKD':
                        locale = 'zh-HK'
                        break;
                    default:
                        locale = 'en-US';
                        break;
                }
            }
            return new Intl.NumberFormat(locale, { style: 'currency', currency: currency, currencySign: 'accounting' }).format(number);
        }
    }
});

require('./resources/store');
require('./resources/store_inventory');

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

