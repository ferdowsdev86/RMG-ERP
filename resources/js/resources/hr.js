window.Vue = require('vue');
// common

// report
Vue.component('job-card', require('./../components/Hr/job_card/Index.vue').default);
Vue.component('bill-announce', require('./../components/Hr/reports/Bill.vue').default);
Vue.component('incentive-bonus', require('./../components/Hr/payroll/Incentive.vue').default);
Vue.component('salary-disburse', require('./../components/Hr/operation/SalaryDisbursed.vue').default);
Vue.component('shift-edit', require('./../components/Hr/shift/ShiftEdit.vue').default);