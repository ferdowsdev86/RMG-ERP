window.Vue = require('vue');

Vue.component("gate-in",require("../components/Store-Inventory/GateIn/Index.vue").default);
//setup
Vue.component('store-inventory-defect-point', require('./../components/Store-Inventory/Setup/DefectPoint.vue').default);
Vue.component('store-inventory-bin-setup', require('./../components/Store-Inventory/Setup/Bin.vue').default);
Vue.component('store-inventory-warehouse-setup', require('./../components/Store-Inventory/Setup/Warehouse.vue').default);