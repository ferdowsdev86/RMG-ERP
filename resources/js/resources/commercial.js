window.Vue = require('vue');

Vue.component('commercial-dashboard', require('./../components/Commercial/Dashboard.vue').default);
Vue.component('bank-type', require('./../components/Commercial/Setup/BankType.vue').default);
Vue.component('btb-from-date', require('./../components/Commercial/Setup/BtbFromDate.vue').default);
Vue.component('cash-incentive-country', require('./../components/Commercial/Setup/CashIncentiveCountry.vue').default);
Vue.component('buyer-address', require('./../components/Commercial/Setup/BuyerAddress.vue').default);
Vue.component('cnf-agent', require('./../components/Commercial/Setup/CnfAgent.vue').default);
Vue.component('cnf-agent-contact', require('./../components/Commercial/Setup/CnfAgentContact.vue').default);
Vue.component('courier-service-name', require('./../components/Commercial/Setup/CourierServiceName.vue').default);
Vue.component('currency', require('./../components/Commercial/Setup/Currency.vue').default);
Vue.component('export-hub-name', require('./../components/Commercial/Setup/ExportHubName.vue').default);
Vue.component('cm-file', require('./../components/Commercial/Setup/CMFile.vue').default);
Vue.component('garment-hs-code', require('./../components/Commercial/Setup/GarmentHSCode.vue').default);
Vue.component('inco-term', require('./../components/Commercial/Setup/IncoTerm.vue').default);
Vue.component('insurance-company-name', require('./../components/Commercial/Setup/InsuranceCompanyName.vue').default);
Vue.component('lc_payment_type', require('./../components/Commercial/Setup/LcPaymentType.vue').default);
Vue.component('lc_type', require('./../components/Commercial/Setup/LcType.vue').default);
Vue.component('passbook_volume', require('./../components/Commercial/Setup/PassbookVolume.vue').default);
Vue.component('commercial-report', require('./../components/Commercial/reports/Index.vue').default);
Vue.component('sales-contact-list', require('./../components/Commercial/export/salescontract/salescontract_list.vue').default);
Vue.component('pi-forwarding-list', require('./../components/Commercial/import/pi/pi_forwarding_list.vue').default);
Vue.component('consignment-data-entry', require('./../components/Commercial/import/consignment_data/ConsignmentDataEntry.vue').default);
Vue.component('consignment-data-edit', require('./../components/Commercial/import/consignment_data/ConsignmentDataEdit.vue').default);
Vue.component('consignment-data-view', require('./../components/Commercial/import/consignment_data/ConsignmentDataView.vue').default);
Vue.component('consignment-data-dispatch', require('./../components/Commercial/import/consignment_data/ConsignmentDataDispatch.vue').default);
Vue.component('consignment-data-list', require('./../components/Commercial/import/consignment_data/ConsignmentDataList.vue').default);
Vue.component('sales-contact-edit', require('./../components/Commercial/export/salescontract/SalesContractEdit.vue').default);
Vue.component('sales-contact-view', require('./../components/Commercial/export/salescontract/SalesContractView.vue').default);
Vue.component('commercial-import-btb', require('./../components/Commercial/import/BTB/Index.vue').default);
Vue.component('consignment-on-high-seas', require('./../components/Commercial/import/import_data_update/ConsignmentOnHighSeas.vue').default);
Vue.component('consignment-on-port', require('./../components/Commercial/import/import_data_update/ConsignmentOnPort.vue').default);
Vue.component('high-seas-port-list', require('./../components/Commercial/import/import_data_update/HighSeasPortList.vue').default);
Vue.component('high-seas-port-view', require('./../components/Commercial/import/import_data_update/HighSeasPortView.vue').default);
Vue.component('passbook-and-volume-list', require('./../components/Commercial/import/passbook_and_volume/List.vue').default);
Vue.component('ud-amend', require('./../components/Commercial/import/ud/EditUd.vue').default);
Vue.component('ud-list', require('./../components/Commercial/import/ud/UdList.vue').default);
Vue.component('document-receive-from-bank-list', require('./../components/Commercial/import/doc_receive_from_bank/List.vue').default);
Vue.component('bill-of-entry-list', require('./../components/Commercial/import/Bill_of_Entry/Index.vue').default);
Vue.component('bank-acceptance-entry', require('./../components/Commercial/import/bank-acceptance-entry/Index.vue').default);
Vue.component('import-bill-entry', require('./../components/Commercial/import/import-bill-entry/Index.vue').default);
Vue.component('shipment-schedule-list', require('./../components/Commercial/export/shipment-schedule/Index.vue').default);
Vue.component('po-list', require('./../components/Commercial/export/po/Index.vue').default);
Vue.component('export-entry', require('./../components/Commercial/export/export-entry/Index.vue').default);
Vue.component('export-document-info', require('./../components/Commercial/export/export-document/Index.vue').default);
Vue.component('export-bank-submission', require('./../components/Commercial/export/export-bank-submission/bank-submission.vue').default);
Vue.component('export-bank-doc-submission', require('./../components/Commercial/export/export-bank-submission/BankDocSubmission.vue').default);
Vue.component('vessel-setup', require('./../components/Commercial/Setup/Vessel.vue').default);
Vue.component('export-forwarder-setup', require('./../components/Commercial/Setup/ExportForwarder.vue').default);
Vue.component('shipping-company', require('./../components/Commercial/Setup/ShippingCompany.vue').default);
Vue.component('shipping-list', require('./../components/Commercial/export/shipping/Index.vue').default);
Vue.component('vessel-sail-date-approval-list', require('../components/Commercial/export/shipping/VesselSailDateApprovalList.vue').default);

Vue.component('buyer-payment-terms', require('./../components/Commercial/Setup/BuyerPaymentTerms.vue').default);
Vue.component('lc-charge-setup', require('./../components/Commercial/Setup/LCCharge.vue').default);
Vue.component('vessel-booking', require('./../components/Commercial/export/vessel-booking/index.vue').default);
Vue.component('epz-setup', require('./../components/Commercial/Setup/EPZ.vue').default);
Vue.component('payment-planning-list', require('./../components/Commercial/Bank/PaymentPlanning/List.vue').default);
Vue.component('discounting-payment-planning-list', require('./../components/Commercial/Bank/Discounting/List.vue').default);
Vue.component('bank-advice', require('./../components/Commercial/Bank/BankAdvice/Index.vue').default);
Vue.component('warehouse-setup', require('./../components/Commercial/Setup/Warehouse.vue').default);
Vue.component('shipping-documents', require('./../components/Commercial/Setup/ShippingDocument.vue').default);
Vue.component('unit-setup', require('./../components/Commercial/Setup/UnitSetup.vue').default);
Vue.component('declaration-setup', require('./../components/Commercial/Setup/DeclarationSetup.vue').default);
Vue.component('export-delivery-address', require('./../components/Commercial/Setup/ExportDeliveryAddress.vue').default);
Vue.component('foc-list', require('./../components/Commercial/import/foc/index.vue').default);
Vue.component('foc-details', require('./../components/Commercial/import/foc/details.vue').default);
Vue.component('bill-of-entry-submission-list', require('./../components/Commercial/import/Bill_of_Entry_submission/index.vue').default);
Vue.component('cash-incentive-entry', require('./../components/Commercial/CashIncentive/CashIncentiveEntry.vue').default);
Vue.component('cash-incentive', require('./../components/Commercial/CashIncentive/CashIncentive.vue').default);
Vue.component('cash-incentive-edit', require('./../components/Commercial/CashIncentive/CashIncentiveEdit.vue').default);
Vue.component('ud-view', require('./../components/Commercial/import/ud/UdView.vue').default);
Vue.component('po-vessel-booking', require('./../components/Commercial/export/vessel-booking/poWiseVesselBooking.vue').default);
Vue.component('export-stuffing-location', require('./../components/Commercial/Setup/ExportStuffingLocation.vue').default);
Vue.component('cf-import-bill', require('./../components/Commercial/import/CFImportBill/Index.vue').default);
Vue.component('bank-rtgs', require('./../components/Commercial/Bank/RTGS/Index.vue').default);
//Consignment
Vue.component('consignment-action', require('./../components/Commercial/import/consignment_data/partials/ConsignmentAction.vue').default);
//Cif_Cpt
Vue.component('cif-cpt', require('./../components/Commercial/export/cif-cpt/index.vue').default);
Vue.component('cf-certificate', require('./../components/Commercial/export/cf-certificate/index.vue').default);
//Export Shipping Document
Vue.component('export-shipping-document', require('./../components/Commercial/export/export-shipping-document/index.vue').default);
Vue.component('cf-export-bill', require('./../components/Commercial/export/CFExportBill/Index.vue').default);
//bl surrender
Vue.component('bl-surrender', require('./../components/Commercial/export/bl-surrender/index.vue').default);
//audit submission
Vue.component('audit-submission', require('./../components/Commercial/export/audit-submission/index.vue').default);
//insurance submission
Vue.component('insurance-submission', require('./../components/Commercial/export/insurance_submission/Index.vue').default);
Vue.component('export-elc', require('./../components/Commercial/export/elc/Index.vue').default);
Vue.component('commercial-tracking-list', require('./../components/Commercial/import/tracking/index.vue').default);
Vue.component('foc-entry-list', require('./../components/Commercial/import/foc_entry/index.vue').default);
Vue.component('tt-payment', require('./../components/Commercial/import/tt-payment/Index.vue').default);
Vue.component('mcontrading-tt-payment', require('./../components/Commercial/import/tt-payment/MConTrading.vue').default);
Vue.component('insurance-charge', require('./../components/Commercial/import/insurance-charge/Index.vue').default);
Vue.component('daily-bank-lc-charge', require('./../components/Commercial/Setup/DailyBankLcCharge.vue').default);
Vue.component('provision-charges-coa', require('./../components/Commercial/Setup/ProvisionChargesCOA.vue').default);
Vue.component('import-provision-charge', require('./../components/Commercial/import/provision-charge/Index.vue').default);
Vue.component('commercial-management-report', require('./../components/Commercial/management-reports/Index.vue').default);
Vue.component('buyer-notify-contact', require('./../components/Merch/setup/BuyerNotifyContacts.vue').default);
Vue.component('buyer-notify-party', require('./../components/Merch/setup/BuyerNotifyParty.vue').default);
Vue.component('country-dc-code', require('../components/Global-Setting/CountryDCCode.vue').default);
Vue.component('globalsetting-port', require('../components/Global-Setting/Port.vue').default);

Vue.component('bill-of-exchange', require('./../components/Commercial/export/BillOfExchange/index.vue').default);
Vue.component('pi-revision', require('./../components/Commercial/import/pi/Revision.vue').default);

//import insurance submission
Vue.component('import-insurance-submission', require('./../components/Commercial/import/insurance_submission/Index.vue').default);

// import Fob exw shipment
Vue.component('import-fob-exw-shipment', require('./../components/Commercial/import/calculate-fob-exw-shipment/Index.vue').default);

Vue.component('apparel-invoice', require('./../components/Commercial/Bank/ApparelInvoice/Index.vue').default);
Vue.component('factoring-discounting', require('./../components/Commercial/export/factoring-discounting/Index.vue').default);
Vue.component('apparel-payment-release', require('./../components/Commercial/Bank/ApparelPaymentRelease/Index.vue').default);
Vue.component('sample-courier-payment-collection', require('./../components/Commercial/Courier/PaymentCollection.vue').default); 
Vue.component('buyer-country-wise-ageing', require('./../components/Commercial/Setup/BuyerCountryWiseAgeing.vue').default); 
Vue.component('buyer-ageing', require('./../components/Commercial/Setup/BuyerAgeing.vue').default); 
Vue.component('vessel-sail-finance-approval-list', require('../components/Commercial/export/shipping/VesselSailFinanceApprovalList.vue').default);