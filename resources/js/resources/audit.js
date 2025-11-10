window.Vue = require('vue');

Vue.component('data-transfer', require('./../components/Audit/DataTransfer.vue').default);
Vue.component('get-data', require('./../components/Audit/GetData.vue').default);
Vue.component('ledger-statement', require('./../components/Audit/Report/LedgerStatement.vue').default);
Vue.component('trial-balance', require('./../components/Audit/Report/TrialBalance.vue').default);
Vue.component('audit-coa', require('./../components/Audit/Coa.vue').default);
Vue.component('ledger-report', require('./../components/Audit/Report/LedgerReport.vue').default);