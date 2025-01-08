
Vue.component('tracking-booking', require('../components/Bill-Booking/TrackingBooking.vue').default);
Vue.component('bill-recieve', require('../components/Bill-Booking/BillRecieve.vue').default);
Vue.component('bill-approval', require('../components/Bill-Booking/BillApproval.vue').default);
Vue.component('merchant-bill-approval', require('../components/Bill-Booking/BillApprovalMerchant.vue').default);
Vue.component('bill-audit', require('../components/Bill-Booking/BillAudit.vue').default);
Vue.component('bill-finace', require('../components/Bill-Booking/BillFinace.vue').default);
Vue.component('bill-grir-pass', require('../components/Bill-Booking/GRIRPass.vue').default);
//setup
Vue.component('bill-type-setup', require('../components/Bill-Booking/Setup/BillTypeSetup.vue').default);

Vue.component('service-support-bill-type-setup', require('../components/Bill-Booking/Setup/ServiceSupportBillTypeSetup.vue').default);

Vue.component('bill-tracking-report', require('../components/Bill-Booking/reports/Index.vue').default);
