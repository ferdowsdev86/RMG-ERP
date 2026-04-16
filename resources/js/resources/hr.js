window.Vue = require('vue');
// common
// Vue.component('bar-chart', require('./../components/Hr/BarChart.vue').default);
// report
Vue.component('cross-analysis', require('./../components/Hr/cross_analysis/Index.vue').default);
Vue.component('hr-adv-report', require('./../components/Hr/reports/Index.vue').default);

Vue.component('job-card', require('./../components/Hr/job_card/Index.vue').default);
Vue.component('bill-announce', require('./../components/Hr/reports/Bill.vue').default);
Vue.component('incentive-bonus', require('./../components/Hr/payroll/Incentive.vue').default);
Vue.component('salary-disburse', require('./../components/Hr/operation/SalaryDisbursed.vue').default);
Vue.component('shift-edit', require('./../components/Hr/shift/ShiftEdit.vue').default);
Vue.component('add-permission', require('./../components/Hr/Adminstrator/PermissionList.vue').default);
Vue.component('bill-initial', require('./../components/Hr/bill/Initial.vue').default);
Vue.component('complain-list', require('./../components/Hr/operation/complain.vue').default);
Vue.component('complain-list-top', require('./../components/Hr/operation/complain_top.vue').default);
Vue.component('announcement-list', require('./../components/Hr/operation/announcement.vue').default);
Vue.component('leave-list', require('./../components/Hr/operation/Leave.vue').default);
Vue.component('hr-dashboard', require('./../components/Hr/Dashboard/Index.vue').default);
Vue.component('att-re-generate', require('./../components/Hr/operation/AttReGenerate.vue').default);

Vue.component('employee-relocation', require('./../components/Hr/operation/EmployeeRelocation.vue').default);
Vue.component('employee-budget', require('./../components/Hr/operation/EmployeeBudget.vue').default);
