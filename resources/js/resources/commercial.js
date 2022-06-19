window.Vue = require('vue');

Vue.component('aminul', require('./../components/Commercial/Dashboard.vue').default);
Vue.component('bank-type', require('./../components/Commercial/Setup/BankType.vue').default);
Vue.component('btb-from-date', require('./../components/Commercial/Setup/BtbFromDate.vue').default);
Vue.component('cash-incentive-country', require('./../components/Commercial/Setup/CashIncentiveCountry.vue').default);
Vue.component('buyer-address', require('./../components/Commercial/Setup/BuyerAddress.vue').default);
Vue.component('cnf-agent', require('./../components/Commercial/Setup/CnfAgent.vue').default);
Vue.component('cnf-agent-contact', require('./../components/Commercial/Setup/CnfAgentContact.vue').default);
Vue.component('courier-service-name', require('./../components/Commercial/Setup/CourierServiceName.vue').default);
Vue.component('currency', require('./../components/Commercial/Setup/Currency.vue').default);
Vue.component('export-hub-name', require('./../components/Commercial/Setup/ExportHubName.vue').default);
Vue.component('inco-term', require('./../components/Commercial/Setup/IncoTerm.vue').default);
Vue.component('insurance-company-name', require('./../components/Commercial/Setup/InsuranceCompanyName.vue').default);
Vue.component('lc_payment_type', require('./../components/Commercial/Setup/LcPaymentType.vue').default);
Vue.component('lc_type', require('./../components/Commercial/Setup/LcType.vue').default);
Vue.component('passbook_volume', require('./../components/Commercial/Setup/PassbookVolume.vue').default);
Vue.component('commercial-report', require('./../components/Commercial/reports/Index.vue').default);
Vue.component('import-due-monitoring', require('./../components/Commercial/Report/ImportDueMonitoring.vue').default);