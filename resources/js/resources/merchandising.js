window.Vue = require('vue');

// store index
Vue.component('merchandising-index', require('../components/Merch/Index.vue').default);

Vue.component('merch-report', require('./../components/Merch/reports/Index.vue').default);
Vue.component('quick-costing', require('./../components/Merch/quick_costing/Index.vue').default);
Vue.component('style-costing', require('./../components/Merch/style_costing/Index.vue').default);
Vue.component('order-costing', require('./../components/Merch/order_costing/Report.vue').default);
Vue.component('po-costing', require('./../components/Merch/po_costing/Report.vue').default);
Vue.component('po-list', require('./../components/Merch/po_list.vue').default);
Vue.component('pi-list', require('./../components/Merch/pi_list.vue').default);
Vue.component('pi-management-approval', require('./../components/Merch/pi/ManagementApproval.vue').default);
Vue.component('order-create', require('./../components/Merch/order/create.vue').default);
Vue.component('order-list', require('./../components/Merch/order/list.vue').default);
Vue.component('style-list', require('./../components/Merch/style_list.vue').default);
Vue.component('salescontract-list', require('./../components/Merch/salescontract_list.vue').default);
Vue.component('merch-team', require('./../components/Merch/setup/Team.vue').default);
Vue.component('merch-factory-capacity', require('./../components/Merch/setup/FactoryCapacity.vue').default);

Vue.component('proforma-invoice', require('./../components/Merch/proforma_invoice/Index.vue').default);
Vue.component('merch-buyer', require('./../components/Merch/setup/Buyer/Index.vue').default);
Vue.component('merch-supplier', require('./../components/Merch/setup/supplier/Index.vue').default);

Vue.component('pi-create', require('./../components/Merch/pi/Create.vue').default);
Vue.component('pi-edit', require('./../components/Merch/pi/Edit.vue').default);

Vue.component('manual-pi-create', require('./../components/Merch/pi/ManualCreate.vue').default);

Vue.component('pi-copy', require('./../components/Merch/pi/Copy.vue').default);

Vue.component('pi-partial-booking', require('./../components/Merch/pi/partial/PartialPIBooking.vue').default);


Vue.component('transfer-shipment-schedule', require('./../components/Merch/transfer-shipment-schedule/Index.vue').default);

// booking
Vue.component('ord-booking-create', require('./../components/Merch/booking/Create.vue').default);
Vue.component('ord-assort-booking', require('./../components/Merch/booking/AssortCreate.vue').default);
Vue.component('ord-booking-edit', require('./../components/Merch/booking/Edit.vue').default);
Vue.component('partial-booking', require('./../components/Merch/booking/PartialBooking.vue').default);
Vue.component('order-po-booking-list', require('./../components/Merch/order_po_booking_list.vue').default);
Vue.component('new-booking-report', require('./../components/Merch/new-booking/NewBookingReport').default);

//setup
Vue.component('tex-count', require('./../components/Merch/setup/TexCount.vue').default);
Vue.component('supplier-shade', require('./../components/Merch/setup/SupplierShade.vue').default);
Vue.component('size-measurement', require('./../components/Merch/setup/SizeMeasurement.vue').default);
Vue.component('tape-color', require('./../components/Merch/setup/TapeColor.vue').default);
Vue.component('thread-brand', require('./../components/Merch/setup/ThreadBrand.vue').default);
Vue.component('buyer_wise_item', require('./../components/Merch/setup/BuyerWiseItem.vue').default);
Vue.component('zipper_standard_size', require('./../components/Merch/setup/ZipperStandardSize.vue').default);
Vue.component('thread_tex_consumption', require('./../components/Merch/setup/ThreadTexConsumption.vue').default);
Vue.component('mr-country-setup', require('./../components/Merch/setup/Country.vue').default);
Vue.component('brand-setup', require('./../components/Merch/setup/Brand.vue').default);
Vue.component('buyer_wise_supplier', require('./../components/Merch/setup/BuyerWiseSupplier.vue').default);
Vue.component('colors', require('./../components/Merch/setup/Colors.vue').default);
Vue.component('items', require('./../components/Merch/setup/item.vue').default);
Vue.component('articles', require('./../components/Merch/setup/Article.vue').default);




// tracking
Vue.component('ord-tracking-create', require('./../components/Merch/tracking/Create.vue').default);
Vue.component('ord-assort-tracking', require('./../components/Merch/tracking/AssortCreate.vue').default);
Vue.component('ord-tracking-edit', require('./../components/Merch/tracking/Edit.vue').default);

// direct pi
Vue.component('direct-pi-create', require('./../components/Merch/pi/DirectCreate.vue').default);

// PI
Vue.component('pi-view', require('./../components/Merch/new-pi/view/Index.vue').default);

//send to commercial
Vue.component('transfer-shipment-schedule-sent-commercial', require('./../components/Merch/transfer-shipment-schedule/SentCommercial.vue').default);
Vue.component('contract-pi', require('./../components/Merch/contract_pi/Index.vue').default);

// Vue.component('merchandising-foc-tracking', require('./../components/Merch/Foc_Tracking/index.vue').default);
Vue.component('merchandising-foc-tracking', require('./../components/Merch/Foc_Tracking/index_old.vue').default);
Vue.component('merchandising-foc-tracking-new', require('./../components/Merch/Foc_Tracking/index.vue').default);
Vue.component('foc-list', require('./../components/Merch/Foc_Tracking/list.vue').default);

//others order
Vue.component('merchandising-others-order', require('./../components/Merch/Others_Order/index.vue').default);
Vue.component('merchandising-block-pi', require('./../components/Merch/pi/BlockPi/index.vue').default);
Vue.component('merchandising-block-pi-edit', require('./../components/Merch/pi/BlockPi/edit.vue').default);
Vue.component('merch-dashboard', require('./../components/Merch/dashboard/Index.vue').default);

// Support BOM
Vue.component('support_bom', require('./../components/Merch/support/Bom.vue').default);
Vue.component('merch_po_check', require('./../components/Merch/support/MerchPoChcek.vue').default);

// po modify
Vue.component('po-modify', require('./../components/Merch/po/Modify.vue').default);
Vue.component('sub-contract', require('./../components/Merch/SubContract/Index.vue').default);
Vue.component('approval-list', require('./../components/Merch/SubContract/ApprovalList.vue').default);
Vue.component('invoice-list', require('./../components/Merch/SubContract/InvoiceList.vue').default);
Vue.component('sample-shipment', require('./../components/Merch/SampleShipment/Index.vue').default);
Vue.component('debit-note', require('./../components/Merch/DebitNote/Index.vue').default);

// order reconciliation
Vue.component('order-reconciliation', require('./../components/Merch/reconciliation/Index.vue').default);

//courier sample document
Vue.component('sample-courier-document', require('./../components/Merch/SampleCourier/DocumentList.vue').default);
//sample requisition
Vue.component('sample-dashboard', require('../components/Merch/Requisition/Dashboard.vue').default);
Vue.component('sample-new-dashboard', require('../components/Merch/Sample/NewDashboard.vue').default);
Vue.component('sample-production-dashboard', require('../components/Merch/Sample/Dashboard/Index.vue').default);
Vue.component('sample-daily-target', require('../components/Merch/Requisition/DailyTarget.vue').default);
Vue.component('sample-tracking-report', require('../components/Merch/Requisition/SampleTrackingReport.vue').default);
Vue.component('sample-requisition-list', require('./../components/Merch/Requisition/SampleRequisitionList.vue').default);
Vue.component('sample-requisition-create', require('./../components/Merch/Requisition/SampleRequisitionCreate.vue').default);
Vue.component('sample-requisition-edit', require('./../components/Merch/Requisition/SampleRequisitionEdit.vue').default);
Vue.component('sample-requisition-split', require('./../components/Merch/Requisition/SampleRequisitionSplit.vue').default);
// reservation
Vue.component('reservation-list', require('./../components/Merch/Reservation/Index.vue').default);
// os information
Vue.component('os-information', require('./../components/Merch/OsInformation/Index.vue').default);
//stone setup
Vue.component('stone-setup', require('./../components/Merch/setup/StoneSetup.vue').default);

Vue.component('new-booking-create', require('./../components/Merch/new-booking/Create.vue').default);
Vue.component('new-booking-edit', require('./../components/Merch/new-booking/Edit.vue').default);
Vue.component('new-pi-create', require('./../components/Merch/new-pi/Create.vue').default);
Vue.component('new-pi-edit', require('./../components/Merch/new-pi/Edit.vue').default);
Vue.component('new-pi-revise', require('./../components/Merch/new-pi/Revise.vue').default);
