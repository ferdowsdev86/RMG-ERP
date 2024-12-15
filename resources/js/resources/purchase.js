window.Vue = require('vue');
Vue.component('pms-report', require('./../components/Purchase/Reports/Index.vue').default);
Vue.component('iou-monitoring', require('./../components/Purchase/IOU-Monitoring/Index.vue').default);
Vue.component('supplier-payments', require('./../components/Purchase/SupplierPayments/Index.vue').default);
Vue.component('requistion-delivery', require('./../components/Purchase/RequistionDelivery/Index.vue').default);
Vue.component('pms-stock-update', require('./../components/Purchase/StockUpdate/Index.vue').default);
Vue.component('pms-po-amend', require('./../components/Purchase/Amend/Index.vue').default);
Vue.component('supplier-aging-report', require('./../components/Purchase/Reports/SupplierAgingReport.vue').default);
Vue.component('custom-expense-process', require('../components/Bill-Booking/CustomExpenseProcess.vue').default);