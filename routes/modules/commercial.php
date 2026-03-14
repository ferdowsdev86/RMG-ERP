<?php

use Illuminate\Support\Facades\Route;

#--------- Dashboard ------------------ #
// Route::group(['middleware' => ['role:Super Admin']], function () {
Route::group(['prefix' => 'commercial'], function () {

    // Route::get('commercial/dashboard','Commercial\DashboardController@index');
    Route::get('/', 'Commercial\DashboardController@index');

    Route::get('/export-invoice-search', 'Commercial\Export\ExportEntry\ExportEntryController@exportInvoiceSearch');

    Route::group(['prefix' => 'management-reports'], function () {
        Route::post('po_invoice_log', 'Commercial\Reports\ManagementReportBuilderController@poInvLog');
        Route::get('monthly-receivable-log-dates', 'Commercial\Reports\ManagementReportBuilderController@monthlyReceivableLogDates');
        Route::post('monthly-receivable-log-data', 'Commercial\Reports\ManagementReportBuilderController@monthlyReceivableLogData');
        Route::get('builder', 'Commercial\Reports\ManagementReportBuilderController@index');
        Route::get('monthly-received-details-report', 'Commercial\Reports\ManagementReportBuilderController@monthly_received_details_report');
        Route::get('export-challan-invoice-details-report', 'Commercial\Reports\ManagementReportBuilderController@export_challan_invoice_details');
        Route::group(['prefix' => 'builder'], function () {
            Route::get('data', 'Commercial\Reports\ManagementReportBuilderController@report_data');
        });
    });
    Route::group(['prefix' => 'reports'], function () {
        Route::get('gsp-report-download-pdf/{exprot}', 'Commercial\Reports\GSPReportController@index');
        Route::get('builder', 'Commercial\Reports\ReportBuilderController@index');
        Route::group(['prefix' => 'builder'], function () {
            Route::get('data', 'Commercial\Reports\ReportBuilderController@report_data');
            Route::get('fund_position_details_pdf', 'Commercial\Reports\ReportBuilderController@fund_position_details_pdf');
        });
        Route::get('budget-and-costing-order-report', 'Commercial\Reports\ReportBuilderController@budgeting_and_forcasting_orders_report');
        Route::get('budget-and-costing-order-report-po-search', 'Commercial\Reports\ReportBuilderController@budgeting_and_forcasting_orders_report_po_search');
        Route::post('budget-and-costing-order-report-po-code-update', 'Commercial\Reports\ReportBuilderController@budget_and_costing_order_report_po_code_update');
        // Route::get('/task', function () {
        //     return view('report');
        //  });
        Route::get('export-monitoring-details-report', 'Commercial\Reports\ReportBuilderController@export_monitoring_details_report');
        Route::get('export-elc-details-report', 'Commercial\Reports\ReportBuilderController@export_elc_monitoring_details_report');
        Route::get('supplier-list/{type}', 'Commercial\Reports\ReportBuilderController@supplier_list');
        Route::get('file-list/{type}', 'Commercial\Reports\ReportBuilderController@file_list');
        Route::get('btb-list/{file_id}', 'Commercial\Reports\ReportBuilderController@btb_list');
        Route::get('elc-list/{search_text}', 'Commercial\Reports\ReportBuilderController@elc_list');
        Route::get('canada_customs_invoice/{export_master_id}', 'Commercial\Reports\ReportBuilderController@canadaCustomsInvoiceExcel');
    });

    #--------- Import ------------------ #
    // PI Master_Fabric / Accessories file assign by commercial

	Route::get('import/pi/order-item-costing', 'Commercial\Import\PI\OrderItemCostingController@index');

    Route::get('import/pi/search/file_list', 'Commercial\Import\PI\PiForwardingController@searchFile');
    Route::get('import/pi/getBranch', 'Commercial\Import\PI\PiForwardingController@getBranch');
    Route::post('import/pi/saveFileAndBranch', 'Commercial\Import\PI\PiForwardingController@saveFileAndBranch');
    Route::get('import/pi/pi_forwarding_list', 'Commercial\Import\PI\PiForwardingController@pifowdinglist');
    Route::get('import/pi/pi_forwarding_list_data', 'Commercial\Import\PI\PiForwardingController@pifowdinglistdata');
    Route::patch('import/pi/audit/{pi}/approve', 'Commercial\Import\PI\PiForwardingController@approve');
    Route::patch('import/pi/audit/{pi}/reject', 'Commercial\Import\PI\PiForwardingController@reject');
    Route::patch('import/pi/audit/{pi}', 'Commercial\Import\PI\PiForwardingController@piAudit');
    Route::get('import/pi/btb-authorization/{pi}', 'Commercial\Import\PI\PiForwardingController@btbAuthorization');
    Route::post('import/pi/return_to_merch/', 'Commercial\Import\PI\PiForwardingController@returnToMerch');

    // BTB Entry

    Route::post('/generate-btb-certificate-docx', 'Commercial\Import\BTB\BTBCertificateExportController@generateDocx');
    Route::get('import/btb_list', 'Commercial\Import\BTB\BTBController@index');
    Route::get('import/btb_list/amendment_letter/{btb_id}', 'Commercial\Import\BTB\BTBController@amendment_letter');
    Route::get('import/btb_list/amendment_cancel_letter/{btb_id}', 'Commercial\Import\BTB\BTBController@amendment_cancel_letter');
    Route::get('import/btb_list/getFiles/{id}', 'Commercial\Import\BTB\BTBController@getFiles');
    Route::post('import/btb_list/uploadFiles', 'Commercial\Import\BTB\BTBController@uploadFiles');
    Route::get('import/btb_list/downloadFile/{id}', 'Commercial\Import\BTB\BTBController@downloadFiles');
    Route::delete('import/btb_list/deleteFile/{id}', 'Commercial\Import\BTB\BTBController@deleteFile');
    Route::get('import/btb_list/file-percentage/{file_id}', 'Commercial\Import\BTB\BTBController@filePercentage');


    Route::group(['prefix' => 'import/btb', 'namespace' => 'Commercial\Import\BTB'], function () {
        Route::get('lc_list', 'BTBController@lc_list');
        Route::get('file_list/{search_text}', 'BTBController@file_list');
        Route::get('file_information/{file_id}/{lc_type}', 'BTBController@file_information');
        Route::post('store', 'BTBController@store');
        Route::post('update', 'BTBController@update');
        Route::get('show/{id}', 'BTBController@show');
        Route::get('odcfrom-bank/{id}', 'BTBController@original_doc_collection_from_bank');
        Route::get('edit/{id}', 'BTBController@edit');
        Route::delete('delete/{id}', 'BTBController@destroy');
        Route::post('file-and-supplier-wise-pi-data', 'BTBController@file_and_supplier_wise_pi_data');
        Route::get('update-supplier-code', 'BTBController@update_supplier_code');
        Route::get('bank_terms_conditions/{id}', 'BTBController@bank_term_conditions');
    });

    Route::get('import/bill-of-entry', 'Commercial\Import\BillOfEntry\BillOfEntryController@index');
    Route::post('import/bill-of-entry/store', 'Commercial\Import\BillOfEntry\BillOfEntryController@store');
    Route::get('import/bill-of-entry/{import_id}/data', 'Commercial\Import\BillOfEntry\BillOfEntryController@import_bill_entry_data');
    Route::get('import/bill-of-entry-list', 'Commercial\Import\BillOfEntry\BillOfEntryController@dataTable');

    Route::get('import/bill-of-entry/{import_id}/get-pi-n-duty-info', 'Commercial\Import\BillOfEntry\BillOfEntryController@getPiNDutyInfo');
});

/*----------- Import Data Entry Routes -------------------*/

Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import'], function () {
    Route::resource('insurance-charge', 'InsuranceCharge\InsuranceChargeController');
    Route::get('insurance-charge-list', 'InsuranceCharge\InsuranceChargeController@dataTable');
    Route::get('insurance-charge/btb-lc-list/{search_text}', 'InsuranceCharge\InsuranceChargeController@btb_lc_list');
});
Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import'], function () {
    Route::resource('tt-payment', 'TT\TTPaymentController');
    Route::get('tt-payment-pi-data/{id}/{type}', 'TT\TTPaymentController@pi_data');
    Route::get('tt-payment-list', 'TT\TTPaymentController@dataTable');
    Route::get('btb-lc-list', 'TT\TTPaymentController@btb_lc_list');

    //mcon tt payment module
    Route::get('mcon-tt-payment', 'TT\TTPaymentController@mcon_tt_payment');
    Route::post('mcon-trading-tt-payment', 'TT\TTPaymentController@mcon_tt_payment_save');
});
Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import'], function () {
    Route::resource('bank-acceptance-entry', 'BankAcceptanceEntry\BankAcceptanceEntryController');
    Route::get('bank-acceptance-entry-attributes', 'BankAcceptanceEntry\BankAcceptanceEntryController@attributes');
    Route::get('bank-acceptance-entry-consignments/{id}', 'BankAcceptanceEntry\BankAcceptanceEntryController@consignments');
    Route::get('bank-acceptance-entry-list', 'BankAcceptanceEntry\BankAcceptanceEntryController@dataTable');
    // Route::get('search-bank/{search_text}','BankAcceptanceEntryController@bank_list');
    Route::get('search-lc-list/{search_text}', 'BankAcceptanceEntry\BankAcceptanceEntryController@lc_list');
    Route::get('search-lc-invoice-list/{btb_master_id}', 'BankAcceptanceEntry\BankAcceptanceEntryController@lc_invoice_list');

    Route::resource('import-bill-entry', 'ImportBillEntry\ImportBillEntryController');
    Route::get('import-bill-entry-file', 'ImportBillEntry\ImportBillEntryController@file_wise_bill_list');
    Route::post('bill_payment_store', 'BankAcceptanceEntry\BankAcceptanceEntryController@bill_payment_store');
    Route::get('get_bill_payment/{bnk_acpt_id}', 'BankAcceptanceEntry\BankAcceptanceEntryController@get_bill_payment');
    Route::get('unlock-payment-due-date/{bnk_acpt_id}', 'BankAcceptanceEntry\BankAcceptanceEntryController@unlockPaymentDueDate');
});

Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import\Tracking'], function () {
    Route::resource('tracking_list', 'TrackingController');
});
Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import'], function () {
    Route::resource('foc_entry_list', 'FocEntryController');
});
/*----------- Local Chalan Data Entry Routes -------------------*/
Route::group(['prefix' => 'commercial/import/local_chalan', 'namespace' => 'Commercial\Import\ChalanData'], function () {
    Route::post('generate-local-challan-register-docx', 'ChalanController@generateLocalChallanRegisterExcel');
    Route::post('send-marine-policy-mail', 'ChalanController@sendMarinePolicyMail');

    Route::get('entry', 'ChalanController@showForm');
    Route::get('search/btb_list', 'ChalanController@searchBtb');
    Route::post('store', 'ChalanController@storeForm');
    Route::get('edit/{id}', 'ChalanController@editForm');
    Route::post('unlock/{id}', 'ChalanController@unlock');
    Route::get('view/{id}', 'ChalanController@viewForm');
    Route::get('dispatch/{id}', 'ChalanController@dispatchForm');
    Route::post('dispatch', 'ChalanController@ConsignmentDispatchSave');
    Route::post('edit/{id}', 'ChalanController@updateData');
    Route::get('getPiDataAtSuggestions', 'ChalanController@getPiData');
    Route::get('getCountryWisePortData', 'ChalanController@getCountryWisePortData');
    Route::get('getPiInformation', 'ChalanController@getPiInformation');
    Route::get('list', 'ChalanController@showList');
    Route::get('list-data-get', 'ChalanController@listDataGet');

    Route::get('export-consignment-list-csv', 'ChalanController@consignmentListExportCSV');
    Route::get('export-consignment-list-excel', 'ChalanController@consignmentListExportExcel');
    Route::get('export-consignment-list-print', 'ChalanController@consignmentListExportPDF');
    Route::get('export-consignment-list-pdf', 'ChalanController@consignmentListExportPrint');

    Route::get('sg-letter/{id}', 'ChalanController@sgLetter');
    Route::get('ib-letter/{id}', 'ChalanController@ibLetter');
    Route::get('sobg-letter/{id}', 'ChalanController@sobgLetter');
    Route::get('ifsg-letter/{id}', 'ChalanController@ifsgLetter');
    Route::get('ic-letter/{id}', 'ChalanController@icLetter');
    Route::get('fcc-letter/{id}', 'ChalanController@fccLetter');
    Route::get('cf-forwarding/{id}', 'ChalanController@cf_forwarding');
    Route::get('downloadFile/{id}/{type}', 'ChalanController@downloadFile');
});
Route::group(['prefix' => 'commercial/import/local_chalan', 'namespace' => 'Commercial\Import\ChalanData'], function () {
    Route::resource('packing', 'PackingController');
    Route::get('package_roll_list', 'PackingController@package_roll_list');
    Route::post('package_roll_store', 'PackingController@package_roll_store');
    Route::get('supplier-articles/{supplier_id}', 'PackingController@supplierArticles');
    Route::get('packing-back-to-draft/{id}', 'PackingController@backToDraft');
});
Route::group(['prefix' => 'commercial/import/local_chalan', 'namespace' => 'Commercial\Import\ChalanData'], function () {
    Route::resource('carton', 'CartonController');
    Route::get('get_carton_accessories_entry_data', 'CartonController@get_accessories_data');
    Route::post('carton_accessories_data_store', 'CartonController@acc_store');
});

Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import'], function () {
    Route::group(['prefix' => 'foc', 'namespace' => 'Foc'], function () {
        Route::resource('/', 'FocController');
        Route::get('edit/{id}', 'FocController@edit');
        Route::get('CountryWisePortData', 'FocController@CountryWisePortData');
        Route::post('update', 'FocController@update');
        Route::get('show/{id}', 'FocController@show');
        Route::get('view/{id}', 'FocController@view');
        Route::get('file-list/{search_text}', 'FocController@file_list');
        Route::get('booking-list/{search_text}', 'FocController@booking_list');
        Route::get('get_foc_items/{search_text}', 'FocController@get_foc_items');
        Route::get('file/{file_id}/sales-contract-list', 'FocController@file_wise_sales_contract_list');
        Route::get('edit/file/{foc_id}/sales-contract-list', 'FocController@edit_file_wise_sales_contract_list');
        Route::get('certificate/{id}', 'FocController@foc_certificate');
        Route::get('ud-certificate/{id}', 'FocController@foc_ud_certificate');
        Route::get('bgmea_certificate/{id}', 'FocController@foc_bgmea_certificate');
        Route::get('getFiles/{id}', 'FocController@getFiles');
        Route::post('uploadFiles', 'FocController@uploadFiles');
        Route::get('downloadFile/{id}', 'FocController@downloadFiles');
        Route::delete('deleteFile/{id}', 'FocController@deleteFile');
        // Route::get('ud-certificate-bank/{id}', 'FocController@foc_ud_certificate_bank');
        Route::get('get_booking_list/{id}', 'FocController@get_booking_list');
        Route::get('get_foc_list/{id}', 'FocController@get_foc_list');
    });
});

Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import'], function () {
    Route::group(['prefix' => 'bill-of-entry-submission', 'namespace' => 'BillOfEntrySubmission'], function () {
        Route::resource('/', 'BillOfEntrySubmissionController');
        Route::get('/{id}', 'BillOfEntrySubmissionController@show');
        Route::get('/{id}/edit', 'BillOfEntrySubmissionController@edit');
        Route::put('/{id}', 'BillOfEntrySubmissionController@update');
        Route::get('get_import_data/{unit_id}/{bank_id}', 'BillOfEntrySubmissionController@get_import_data');
        Route::post('file_upload_data', 'BillOfEntrySubmissionController@file_upload_data');
    });
    Route::group(['prefix' => 'cf_import_bill', 'namespace' => 'CFImportBill'], function () {
        Route::resource('/', 'CFImportBillController');
        Route::get('/list', 'CFImportBillController@list');
        Route::get('file_list/{search_text}', 'CFImportBillController@file_list');
        Route::get('bl_list', 'CFImportBillController@bl_list');
    });
    Route::get('cf_import_bill_show/{id}', 'CFImportBill\CFImportBillController@show');
    Route::resource('provision_charge_import', 'CFImportBill\ProvisionChargeController');
    Route::get('provision_charge_import_list', 'CFImportBill\ProvisionChargeController@dataTable');
    Route::get('provision_charge_import_file_list/{search_text}', 'CFImportBill\ProvisionChargeController@file_list');
});

Route::group(['prefix' => 'commercial/bank', 'namespace' => 'Commercial\Bank'], function () {
    Route::group(['prefix' => 'discounting', 'namespace' => 'Discounting'], function () {
        Route::resource('/', 'DiscountingController');
        Route::delete('{id}', 'DiscountingController@destroy');
        Route::get('{id}/edit', 'DiscountingController@edit');
        Route::put('{id}', 'DiscountingController@update');
        Route::get('get_export_info/{unit_id}/{buyer_id}/{file_id}/{lc_open_bank_id}/{lc_bank_branch_id}', 'DiscountingController@get_export_info');
        Route::get('get_file_wise_export_info/{file_id}', 'DiscountingController@get_file_wise_export_info');
        Route::get('get_bank_wise_branch/{bank_id}', 'DiscountingController@get_bank_wise_branch');
        Route::get('letter/{discounting_master_id}', 'DiscountingController@letter');
    });

    Route::group(['prefix' => 'payment_planning', 'namespace' => 'PaymentPlanning'], function () {
        Route::resource('/', 'PaymentPlanningController');
        Route::delete('{id}', 'PaymentPlanningController@destroy');
        Route::get('{id}/edit', 'PaymentPlanningController@edit');
        Route::put('{id}', 'PaymentPlanningController@update');
        Route::get('get_export_info/{unit_id}/{buyer_id}/{file_id}/{lc_open_bank_id}/{lc_bank_branch_id}', 'PaymentPlanningController@get_export_info');
        Route::get('get_file_wise_export_info/{file_id}', 'PaymentPlanningController@get_file_wise_export_info');
        Route::get('get_bank_wise_branch/{bank_id}', 'PaymentPlanningController@get_bank_wise_branch');
        Route::get('letter/{payment_master_id}', 'PaymentPlanningController@letter');
        Route::get('payment-invoice-list/{id}', 'PaymentPlanningController@payment_invoice_list');
        Route::get('bank-noc', 'PaymentPlanningController@bank_noc');
    });

    Route::resource('bank-advice', 'BankAdviceController');
    Route::get('search-bank-advice-no/{search_text}', 'BankAdviceController@search_bank_advice_no');
    Route::get('bank-advice-invoice-list/{bl_no}', 'BankAdviceController@bank_advice_invoice_list');

    Route::resource('rtgs', 'RTGSController');
    Route::get('rtgs-list', 'RTGSController@list');
    Route::get('rtgs-bank-invoice-list/{bank_id}', 'RTGSController@bank_invoice_list');

    Route::resource('apparel-invoice', 'ApparelInvoiceController');
    Route::get('apparel-invoice-datatable', 'ApparelInvoiceController@dataTable');
    Route::get('apparel-invoice-list', 'ApparelInvoiceController@invoice_list');
    Route::post('apparel-invoice-payment-received', 'ApparelInvoiceController@apparel_payment_received');
    Route::get('apparel-invoice-payment-received-details/{id}', 'ApparelInvoiceController@apparel_payment_received_details');

    Route::resource('apparel-payment-release', 'ApparelPaymentReleaseController');
    Route::get('apparel-payment-release-datatable', 'ApparelPaymentReleaseController@dataTable');
    Route::get('apparel-payment-release-invoice-list', 'ApparelPaymentReleaseController@invoice_list');
});

Route::group(['prefix' => 'commercial/cash-incentive', 'namespace' => 'Commercial\CashIncentive'], function () {
    Route::get('entry', 'CashIncentiveController@create');
    Route::post('store', 'CashIncentiveController@store');
    Route::get('show/{id}', 'CashIncentiveController@show');
    Route::get('edit/{id}', 'CashIncentiveController@edit');
    Route::post('update', 'CashIncentiveController@update');
    Route::get('invoice-list/{file_no}/{incentive_type}', 'CashIncentiveController@invoice_list');
    Route::get('percentage-list', 'CashIncentiveController@incentive_percentage_list');
    Route::get('percentage-list-data', 'CashIncentiveController@dataTable');
    Route::get('report-data/{id}', 'CashIncentiveController@report_data');
    Route::get('download-excel', 'CashIncentiveController@download_excel');
    Route::get('others-report', 'CashIncentiveController@others_report');
    Route::get('line-forwarding-report', 'CashIncentiveController@line_forwarding_report');
    Route::get('pending-invoice-list', 'CashIncentiveController@pendingInvoiceList');
});

/*-------shipment status--------*/

/*----------- Asset Data Entry Routes -------------------*/

// Export bill
Route::get('commercial/import/pi/pi-forwarding-list', 'Commercial\Import\PI\PiForwardingController@showList');
Route::post('commercial/import/pi-tt-no-update', 'Commercial\Import\PI\PiForwardingController@piPostTTNoUpdate');
// Route::get('commercial/import/pi/view/{pi_id}', 'Commercial\Import\PI\PiForwardingController@view');
Route::get('commercial/import/pi/view/{pi_id}', 'Merch\ProformaInvoice\ProformaInvoiceController@pIReport');
Route::get('commercial/import/tracking_view/{booking_no}', "Merch\OrderBooking\OrderPoBookingController@bookingReport");
Route::get('commercial/import/pi/pi_download/{id}', 'Commercial\Import\PI\PiForwardingController@download');
// pi revision
Route::get('commercial/import/pi-revision/{id}', 'Commercial\Import\PI\RevisionController@index');
Route::post('commercial/import/pi-revision', 'Commercial\Import\PI\RevisionController@store');
Route::get('commercial/import/pi-revision/downloadFile/{id}', 'Commercial\Import\PI\RevisionController@downloadFile');
Route::delete('commercial/import/pi-revision/deleteFile/{id}', 'Commercial\Import\PI\RevisionController@deleteFile');

Route::get('commercial/export/po-list', 'Commercial\Export\PO\POController@index');
Route::post('commercial/export/po/return_to_merch/', 'Commercial\Export\PO\POController@returnToMerch');
Route::post('commercial/export/po-list/data', 'Commercial\Export\PO\POController@report_data');
Route::get('commercial/export/po-download/{id}', 'Commercial\Export\PO\POController@download_po');

Route::get('commercial/export/shipment_schedule', 'Commercial\Export\ShipmentSchedule\ShipmentScheduleController@index');
Route::get('commercial/export/shipment_schedule_data', 'Commercial\Export\ShipmentSchedule\ShipmentScheduleController@report_data');
Route::post('commercial/export/shipment_schedule_data/return_to_merch/', 'Commercial\Export\ShipmentSchedule\ShipmentScheduleController@returnToMerch');
Route::post('commercial/export/shipment_schedule_data/po_download/', 'Commercial\Export\ShipmentSchedule\ShipmentScheduleController@po_download');

Route::get('commercial/export/sales_contract/sales_contract_list', 'Commercial\Export\Salescontract\SalesContractController@salesContractList');
Route::get('commercial/export/sales_contract/excel/{search?}', 'Commercial\Export\Salescontract\SalesContractController@excel_download')->where('search', '(.*)');
Route::get('commercial/export/sales_contract/scbg-letter/{id}', 'Commercial\Export\Salescontract\SalesContractController@scbg_letter');
Route::get('commercial/export/sales_contract/datatable', 'Commercial\Export\Salescontract\SalesContractController@dataTable');

Route::get('commercial/export/sales_contract/sales_contract_entry', 'Commercial\Export\Salescontract\SalesContractController@entryForm');
Route::get('commercial/export/sales_contract/getcontractlist', 'Commercial\Export\Salescontract\SalesContractController@getContractList');
Route::post('commercial/export/sales_contract/sales_contract_store', 'Commercial\Export\Salescontract\SalesContractController@salesStore');
Route::get('commercial/export/sales_contract/getorderlist', 'Commercial\Export\Salescontract\SalesContractController@getOrderList');
Route::get('commercial/export/sales_contract/getorderlist_for_amend', 'Commercial\Export\Salescontract\SalesContractController@getOrderListForAmendment');

Route::get('commercial/export/sales_contract/sales_contract_get_data', 'Commercial\Export\Salescontract\SalesContractController@getData');
Route::get('commercial/export/sales_contract/sales_contract_edit/{id}', 'Commercial\Export\Salescontract\SalesContractController@edit');
Route::get('commercial/export/sales_contract/sales_contract_download/{id}', 'Commercial\Export\Salescontract\SalesContractController@download');

Route::post('commercial/export/sales_contract/insert_bank_and_file_data/', 'Commercial\Export\Salescontract\SalesContractController@insert_bank_and_file_data');
// Route::post('commercial/export/sales_contract/return_to_merch/', 'Commercial\Export\Salescontract\SalesContractController@returnToMerch');
Route::post('commercial/export/sales_contract/return_amend_to_merch/', 'Commercial\Export\Salescontract\SalesContractController@returnAmendToMerch');
Route::post('commercial/export/sales_contract/sales_contract_update', 'Commercial\Export\Salescontract\SalesContractController@salesUpdate');

Route::get('commercial/export/sales_contract/sales_contract_delete/{id}', 'Commercial\Export\Salescontract\SalesContractController@salesDelete');
Route::get('commercial/export/sales_contract/sales_contract_view/{id}', 'Commercial\Export\Salescontract\SalesContractController@viewSalesContract');

Route::get('commercial/export/sales_contract/branch/{id}', 'Commercial\Export\Salescontract\SalesContractController@branch');
Route::get('commercial/export/sales_contract/lc_forwarding/{id}', 'Commercial\Export\Salescontract\SalesContractController@lc_forwarding');
Route::get('commercial/export/sales_contract/amend_list/{id}', 'Commercial\Export\Salescontract\SalesContractController@amend_list');
Route::post('commercial/export/sales_contract/lc_amendment_forwarding', 'Commercial\Export\Salescontract\SalesContractController@lc_amendment_forwarding');

Route::resource('commercial/export/bank_submission', 'Commercial\Export\BankSubmission\BankSubmissionController');
Route::get('commercial/export/bank_submission_datatable', 'Commercial\Export\BankSubmission\BankSubmissionController@dataTable');

Route::group(['prefix' => 'commercial/export/sample-courier', 'namespace' => 'Commercial\Export\SampleCourier'], function () {
    Route::resource('payment-collection', 'PaymentCollectionController');
    Route::get('payment-collection-data', 'PaymentCollectionController@getData');
    Route::get('payment-collection-data/get-info', 'PaymentCollectionController@getInfo');
});
//--EXPORT-LC Entry

//Contract PI
Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export\ContractPI'], function () {
    Route::resource('elc', 'ElcController');
    Route::get('elc-list', 'ElcController@getList');
    Route::get('elc-file-list/{search_text}', 'ElcController@file_list');
    Route::get('elc-contract-list/{file_id}', 'ElcController@contract_list');
    Route::post('elc-contract-po-list', 'ElcController@contract_po_list');
    Route::post('elc-amend-contract-list', 'ElcController@amend_contract_pi_list');
    Route::get('elc-amend-po-list', 'ElcController@elc_amend_po_list');
    Route::get('elc-forwarding-report', 'ElcController@elc_forwarding_report');
    Route::get('elc-amend-list/{id}', 'ElcController@amend_list');

});

//--EXPORT-Data Entry
Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export\BankSubmission'], function () {
    Route::get('bank_document_submission', 'BankDocSubmissionController@index');
    Route::get('bank_document_submission/list', 'BankDocSubmissionController@dataTable');
    Route::get('bank_document_submission/invoice_list/{search_text}', 'BankDocSubmissionController@invoice_list');
    Route::post('bank_document_submission/store', 'BankDocSubmissionController@store');
    Route::post('bank_document_submission/update', 'BankDocSubmissionController@update');
    Route::get('bank_document_submission/view/{id}', 'BankDocSubmissionController@view');
    Route::get('bank_document_submission/edit/{id}', 'BankDocSubmissionController@edit');
});
//cf certificate
Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export\CfCertificate'], function () {
    Route::get('cf_certificate', 'CfCertificateController@index');
    Route::get('cf_certificate/invoice_list/{search_text}', 'CfCertificateController@invoice_list');
    Route::post('cf_certificate/store', 'CfCertificateController@store');
    Route::post('cf_certificate/update', 'CfCertificateController@update');
    Route::get('cf_certificate/view/{id}', 'CfCertificateController@view');
    Route::get('cf_certificate/edit/{id}', 'CfCertificateController@edit');
});
//cif cpt certificate
Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export\CifCpt'], function () {
    Route::get('cif_cpt_certificate', 'CifCptController@index');
    Route::get('cif_cpt_certificate/invoice_list/{search_text}', 'CifCptController@invoice_list');
    Route::post('cif_cpt_certificate/store', 'CifCptController@store');
    Route::post('cif_cpt_certificate/update', 'CifCptController@update');
    Route::get('cif_cpt_certificate/view/{id}', 'CifCptController@view');
    Route::get('cif_cpt_certificate/edit/{id}', 'CifCptController@edit');
});

//bl_surrender
Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export\BlSurrender'], function () {
    Route::get('bl_surrender', 'BlSurrenderController@index');
    Route::get('bl_surrender/invoice_list/{search_text}', 'BlSurrenderController@invoice_list');
    Route::post('bl_surrender/store', 'BlSurrenderController@store');
    Route::post('bl_surrender/update', 'BlSurrenderController@update');
    Route::get('bl_surrender/view/{id}', 'BlSurrenderController@view');
    Route::get('bl_surrender/edit/{id}', 'BlSurrenderController@edit');
});

//audit_submission
Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export\AuditSubmission'], function () {
    Route::get('audit_submission', 'AuditSubmissionController@index');
    Route::get('audit_submission/invoice_list/{search_text}', 'AuditSubmissionController@invoice_list');
    Route::post('audit_submission/store', 'AuditSubmissionController@store');
    Route::post('audit_submission/update', 'AuditSubmissionController@update');
    Route::get('audit_submission/view/{id}', 'AuditSubmissionController@view');
    Route::get('audit_submission/edit/{id}', 'AuditSubmissionController@edit');
});

//insurance_submission
Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export\InsuranceSubmission'], function () {
    Route::get('insurance_submission', 'InsuranceSubmissionController@index');
    Route::get('insurance_submission/invoice_list/{search_text}', 'InsuranceSubmissionController@invoice_list');
    Route::post('insurance_submission/store', 'InsuranceSubmissionController@store');
    Route::post('insurance_submission/update', 'InsuranceSubmissionController@update');
    Route::get('insurance_submission/view/{id}', 'InsuranceSubmissionController@view');
    Route::get('insurance_submission/edit/{id}', 'InsuranceSubmissionController@edit');
});

//Import Insurance Submission
Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import\InsuranceSubmission'], function () {
    Route::get('insurance_submission', 'InsuranceSubmissionController@index');
    Route::get('insurance_submission/invoice_list', 'InsuranceSubmissionController@invoice_list');
    Route::post('insurance_submission/store', 'InsuranceSubmissionController@store');
    Route::post('insurance_submission/update', 'InsuranceSubmissionController@update');
    Route::get('insurance_submission/view/{id}', 'InsuranceSubmissionController@view');
    Route::get('insurance_submission/edit/{id}', 'InsuranceSubmissionController@edit');
    Route::get('insurance_submission_list','InsuranceSubmissionController@dataTable');
    Route::post('insurance_submission_send','InsuranceSubmissionController@sendToFinance');
});

// Calculate Fob / EXW Shipment 

Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import\FobExwShipment'], function () {
    Route::get('calculate_fob_exw_shipment', 'CalculateFobExwShipmentController@index');    
    Route::get('calculate_fob_exw_shipment_list','CalculateFobExwShipmentController@dataTable');
});

Route::group(['prefix' => 'commercial/export', 'namespace' => 'Commercial\Export'], function () {

    //bill of exchange
    Route::group(['namespace' => 'BillOfExchange'], function () {
        Route::get('bill_of_exchanges', 'BillOfExchangeController@index');
        Route::get('bill_of_exchanges/search', 'BillOfExchangeController@search');
        Route::get('bill_of_exchanges/invoice_list/{search_text}', 'BillOfExchangeController@invoice_list');
        Route::post('bill_of_exchanges/store', 'BillOfExchangeController@store');
        Route::post('bill_of_exchanges/update', 'BillOfExchangeController@update');
        Route::get('bill_of_exchanges/view/{id}', 'BillOfExchangeController@view');
        Route::get('bill_of_exchanges/edit/{id}', 'BillOfExchangeController@edit');
    });

    Route::get("factoring-discounting","FactoringDiscounting\InvoiceFactoringDiscountingController@index");
    Route::get("factoring-discounting-list","FactoringDiscounting\InvoiceFactoringDiscountingController@dataTable");
    Route::post("factoring-discounting-update","FactoringDiscounting\InvoiceFactoringDiscountingController@update");

    Route::group(['prefix' => 'cf_export_bill', 'namespace' => 'CFExportBill'], function () {
        Route::resource('/', 'CFExportBillController');
        Route::get('/list', 'CFExportBillController@list');
        Route::get('invoice_list/{search_text}', 'CFExportBillController@invoice_list');
    });
    Route::get('cf_export_bill_show/{id}', 'CFExportBill\CFExportBillController@show');

    Route::get('export-entry', 'ExportEntry\ExportEntryController@index');
    Route::group(['namespace' => 'Shipping'], function () {
        Route::get('shipping_info/{id}/view', 'ShippingController@view');
        Route::resource('shipping_info', ShippingController::class);
        Route::get('shipping_info_list','ShippingController@dataTable');
        Route::get('unlock-ex-fty-date/{id}', 'ShippingController@unlock_ex_fty_date');
        Route::get('unlock-vessel-sail-date/{id}', 'ShippingController@unlock_vessel_sail_date');
        Route::get('air-freight-authorization-data/{id}', 'ShippingController@air_freight_authorization_data');
        Route::get('merchant-user-list', 'ShippingController@merchant_user_list');
        Route::post('store-air-freight-authorization', 'ShippingController@store_air_freight_authorization');
        Route::get('vessel-sail-date-approval-list', 'ShippingController@get_vessel_sail_date_approval_list');
        Route::get('vessel-sail-date-approval-list-dataTable', 'ShippingController@vessel_sail_date_approval_list_dataTable');
        Route::put('approve-vessel-sail-date/{export_master_id}', 'ShippingController@approve_vessel_sail_date');
        Route::post('approve-multi-vessel-sail-date', 'ShippingController@approve_multi_vessel_sail_date');

        Route::get('vessel-sail-finance-approval-list', 'ShippingController@get_vessel_sail_finance_approval_list');
        Route::get('vessel-sail-finance-approval-list-dataTable', 'ShippingController@vessel_sail_finance_approval_list_dataTable');
        Route::post('vessel-sail-finance-approve-data', 'ShippingController@vessel_sail_finance_approve');
    });
    Route::group(['prefix' => 'export-entry'], function () {
        Route::get('invoice-list', 'ExportEntry\ExportEntryController@dataTable');
        Route::get('buyer-address/{buyer_id}/{country_id}', 'ExportEntry\ExportEntryController@buyer_address');
        Route::get('po_list/{type}/{search_text}', 'ExportEntry\ExportEntryController@po_list');
        Route::get('file_list/{search_text}', 'ExportEntry\ExportEntryController@file_list');
        Route::get('invoice_list/{file_id}/{type}/{search_text}', 'ExportEntry\ExportEntryController@invoice_list');
        Route::get('file_information/{type}/{file_id}', 'ExportEntry\ExportEntryController@file_information');
        Route::get('po-size-gender/{po_id}', 'ExportEntry\ExportEntryController@poSizeGender');
        Route::get('remove-invoice-po/{id}', 'ExportEntry\ExportEntryController@remove_invoice_po');
        Route::post('apparel-invoice-update', 'ExportEntry\ExportEntryController@apparel_invoice_update');
        // Route::post('transfer-po-to-other-invoice', 'ExportEntry\ExportEntryController@transferPoToOtherInvoice');
        // Route::post('transfer-po-to-hub-invoicee', 'ExportEntry\ExportEntryController@transferPoToHubInvoice');
        Route::post('create-hub-invoice', 'ExportEntry\ExportEntryController@createHubInvoice');

        Route::post('move-or-transfer-po', 'ExportEntry\ExportEntryController@moveOrTransferPo');

        Route::get('po_information/{type}/{contract_id}', 'ExportEntry\ExportEntryController@po_information');
        Route::get('invoice_info/{type}/{contract_id}', 'ExportEntry\ExportEntryController@invoice_info');
        Route::get('air_noc/{id}', 'ExportEntry\ExportEntryController@air_noc');

        Route::get('notify-party-list/{country_id}/{buyer_id}', 'ExportEntry\ExportEntryController@notify_party_list');
        Route::post('store', 'ExportEntry\ExportEntryController@store');
        Route::get('edit/{id}', 'ExportEntry\ExportEntryController@edit');
        Route::put('update/{id}', 'ExportEntry\ExportEntryController@update');
        Route::get('show/{id}', 'ExportEntry\ExportEntryController@show');
        Route::post('save-pci-details/{id}', 'ExportEntry\ExportEntryController@savePciDetails');
        Route::get('weight-list-report/{id}', 'ExportEntry\ExportEntryController@weight_list_report');
        Route::post('file-upload', 'ExportEntry\ExportEntryController@upload_file');
        Route::post('loding-advice-file-upload', 'ExportEntry\ExportEntryController@loding_advice_upload_file');
        Route::get('packaging-files-download/{id}', 'ExportEntry\ExportEntryController@packaging_files_download');
        Route::post('type-wise-file-show', 'ExportEntry\ExportEntryController@type_wise_file_show');
        Route::get('export-file-delete/{id}', 'ExportEntry\ExportEntryController@export_file_delete');
        Route::get('download-invoice/{id}/{type}', 'ExportEntry\ExportEntryController@download_invoice');
        Route::get('export-file-lock/{id}', 'ExportEntry\ExportEntryController@export_file_lock');
        Route::get('export-child-po-unlock/{exp_po_child_id}', 'ExportEntry\ExportEntryController@exp_po_child_unlock');
        Route::post('update-sanmar-cwd-data', 'ExportEntry\ExportEntryController@update_sanmar_cwd_data');
        Route::post('number-to-word', 'ExportEntry\ExportEntryController@number_to_word');
        Route::post('update-transcation-cost-data', 'ExportEntry\ExportEntryController@update_transcation_cost_data');
        //Report
        Route::get('azo-free-certificate/{id}', 'ExportEntry\ExportEntryController@azo_free_certificate');
        Route::get('beneficiarys-statement-data/{id}', 'ExportEntry\ExportEntryController@beneficiarys_statement');
        Route::get('beneficiarys-certificate-one/{id}', 'ExportEntry\ExportEntryController@beneficiarys_certificate_one');
        Route::get('beneficiarys-certificate-two/{id}', 'ExportEntry\ExportEntryController@beneficiarys_certificate_two');
        Route::get('beneficiarys-certificate-three/{id}', 'ExportEntry\ExportEntryController@beneficiarys_certificate_three');
        Route::get('producer-certificate/{id}', 'ExportEntry\ExportEntryController@producer_certificate');
        Route::get('loding-advice/{id}', 'ExportEntry\ExportEntryController@loding_advice');
        Route::get('anti-mold-bags-statement/{id}', 'ExportEntry\ExportEntryController@anti_mold_bags_statement');
        Route::get('statement-of-acceptance/{id}', 'ExportEntry\ExportEntryController@statement_of_acceptance');

        //export-entry datatable
        Route::get('list-data-get', 'ExportEntry\ExportEntryController@listDataGet');
        Route::get('list-data-report', 'ExportEntry\ExportEntryController@entryExportList');

        Route::get('sc-balance-check/{id}/{type}', 'ExportEntry\ExportEntryController@sales_contract_balance_check');
    });

    // Route::resource('export-document', 'ExportDocument\ExportDocumentController');
    Route::group(['prefix' => 'export-document', 'namespace' => 'ExportDocument'], function () {
        Route::resource('/', 'ExportDocumentController');
        Route::get('/benificiary-attestation/{id}', 'ExportDocumentController@beneficiaryAttestation');
        Route::get('/mena-coc/{id}', 'ExportDocumentController@menaCoc');
        Route::get('/invoice-list', 'ExportDocumentController@dataTable');
        Route::get('/bill-of-lading/{id}', 'ExportDocumentController@billOfLading');
        Route::post('/update-booking-no', 'ExportDocumentController@updateBookingNo');
        Route::get('/bill-of-lading-dsv/{id}', 'ExportDocumentController@billOfLadingDsv');
        Route::get('/bill-of-lading-hellmann/{id}', 'ExportDocumentController@billOfLadingHellmann');
        Route::get('/vgm-download/{id}', 'ExportDocumentController@verifiedGrossMassDownload');
        Route::post('/forwarding-data-store', 'ExportDocumentController@forwarding_data_store');

    });

    Route::group(['namespace' => 'ExportShippingDocument'], function () {
        Route::get('export_shipping_document/{id}/view', 'ExportShippingDocumentController@view');
        Route::get('export_shipping_document/get_data', 'ExportShippingDocumentController@getData');
        Route::get('export_shipping_document/view_data', 'ExportShippingDocumentController@viewData');
        Route::resource('export_shipping_document', ExportShippingDocumentController::class);
    });

    Route::post('export-document-update/{id}', 'ExportDocument\ExportDocumentController@update');
    // Route::group(['namespace' => 'Packing'], function(){
    //     Route::resource('packing', PackingController::class);
    //   Route::get('getPackingPoData', 'PackingController@getPoData');
    // });

    Route::group(['namespace' => 'VesselBooking'], function () {
        Route::resource('vessel_booking', VesselBookingController::class);
        Route::get('vessel_booking_list','VesselBookingController@dataTable');
        Route::get('get_po_data', 'VesselBookingController@getPoData');
        Route::get('po_data_filter', 'VesselBookingController@getPoDataFilter');
        Route::get('po_wise_booking', 'VesselBookingController@poWiseBooking');
        Route::patch('po_wise_booking/{id}', 'VesselBookingController@poWiseBookingUpdate');
        Route::get('/{type}', 'VesselBookingController@downloadFile');

    });
});

// export lc entry update screen

/*-----------------------------------------------------------------------------------------

UD Routes
------------------------------------------------------------------------------------------*/
Route::group(['prefix' => 'commercial/import/ud', 'namespace' => 'Commercial\Import\UD'], function () {
    Route::get('get-amendment-list/{ud}', 'UDController@getAmendmentList');
    Route::post('/generate-main-ud-forwarding-docx', 'UDController@generateMainUdForwardingDocx');
    Route::post('/generate-ud-amendment-certificate-docx', 'UDController@generateUdAmendmentCertificateDocx');

    Route::resource('/', 'UDController');
    Route::post('report/{udMaster}', 'UDController@report');
    Route::get('edit/{id}', 'UDController@edit');

    Route::post('get_pi_info', 'UDController@piInfo');
    Route::post('get_ud_summary', 'UDController@get_ud_summary');
    Route::post('get_ud_amend_summary', 'UDController@get_ud_amend_summary');
    // Route::post('get_pi_info_amend', 'UDController@piInfoForAmend');
    Route::post('get_foc_info', 'UDController@focInfo');
    Route::post('get_child_foc_info', 'UDController@focChildInfo');
    Route::get('filter/{id}', 'UDController@filterLc');
    // Route::get('amendment/{id}', 'UDController@amendmentForm');
    // Route::get('amendment/view/{id}', 'UDController@udView');
    // Route::get('amendment/amendment_view/{id}', 'UDController@amendmentView');
    // Route::get('amendment/foc_view/{id}', 'UDController@focView');
    // Route::post('amendment', 'UDController@amendmentStore');
    // Route::get('amendment/delete/{id}', 'UDController@destroy');
    // // Route::post('amendment','UDController@amendmentStore');

});
Route::post('commercial/import/ud-update', 'Commercial\Import\UD\UDController@update');
Route::get('commercial/import/ud-view/{id}', 'Commercial\Import\UD\UDController@show');
//----------------------------------UD Routes End---------------------------------------------

//.........
///---IMPORT =>FOC Entry And Update
//.........

///---IMPORT =>FOC Entry And Update...end

/*--------------------Import data entry------------*/

/*--------------------Import data entry end------------*/

/*----------------------LOcal chalan entry screen-----------*/

/*----------------------LOcal chalan entry screen  end-----------*/

//----Asset and other data entry screen------------------*/

// ----------- Asset data and chalan data Routes END -------------------------------

/*------------------New Import Data Entry Route*/
/*---------------------New Import Data Entry Routes --------------------------*/

/*-------------------  Import Data Edit Routes by MATI -------------------------*/

/*---------------------New Chalan Data Entry Routes---------------------------*/

/*---------------------New Asset and Other Entry Routes-----------------------*/

/*-------------------------------------------
// Doc Receive From Bank
----------------------------------------------*/

Route::resource('commercial/import/doc_receive_from_bank', 'Commercial\Import\DocReceiveFromBank\DocRecvFromBankController');

// Doc Receive From Bank end----------------------------------------

// route file
Route::group(['prefix' => 'comm/import', 'namespace' => 'Commercial\SeasOrPort\Import'], function () {

    //pass book and volume number entry section

    // import data update section
    Route::group(['prefix' => 'import-data-update'], function () {
        Route::get('consignment/list', 'ImportDataUpdateController@list');
        Route::get('consignment/seas/{id}', 'ImportDataUpdateController@index');
        Route::post('consignment/seas/{id}', 'ImportDataUpdateController@saveData');
        Route::get('consignment/port/{id}', 'ImportDataUpdateController@portInfo');
        Route::post('consignment/port/{id}', 'ImportDataUpdateController@savePortData');
        Route::get('consignment/view/{id}', 'ImportDataUpdateController@viewInfo');
        Route::get('high_seas_port_list','ImportDataUpdateController@dataTable');
    });

    //asset/others pi entry section
});

Route::group(['prefix' => 'commercial/import', 'namespace' => 'Commercial\Import'], function () {
    //pass book and volume number entry section
    Route::group(['namespace' => 'PassbookAndVolume'], function () {
        Route::resource('passbook_and_volume', PassbookAndVolumeController::class);
    });
});

//-------------SETUP--------------------------//

Route::resource('commercial/setup/bank_account_type', 'Commercial\Setup\BankAccountTypeController');
Route::get('commercial/setup/bank_account_type_list', 'Commercial\Setup\BankAccountTypeController@list');
Route::resource('commercial/setup/btb_from_date', 'Commercial\Setup\BtbFromDateController');
Route::get('commercial/setup/btb_from_date_list', 'Commercial\Setup\BtbFromDateController@list');
Route::resource('commercial/setup/buyer_address', 'Commercial\Setup\BuyerAddressController');
Route::resource('commercial/setup/cash_incentive_country', 'Commercial\Setup\CashIncentiveCountryController');
Route::resource('commercial/setup/cnf_agent', 'Commercial\Setup\CnfAgentController');
Route::get('commercial/setup/cnf_agent_list', 'Commercial\Setup\CnfAgentController@list');
Route::resource('commercial/setup/cnf_agent_contact', 'Commercial\Setup\CnfAgentContactController');
Route::get('commercial/setup/cnf_agent_contact_list', 'Commercial\Setup\CnfAgentContactController@list');
Route::resource('commercial/setup/courier_service_name', 'Commercial\Setup\CourierServiceNameController');
Route::get('commercial/setup/courier_service_name_list', 'Commercial\Setup\CourierServiceNameController@list');

//shipping charges start
Route::get('commercial/setup/courier_charges', 'Commercial\Setup\CourierServiceNameController@courier_charge_list');
Route::get('commercial/setup/courier_charges/create', 'Commercial\Setup\CourierServiceNameController@courier_charge_create');
Route::get('commercial/setup/courier_charges/edit/{id}', 'Commercial\Setup\CourierServiceNameController@courier_charge_create');
Route::get('get-country-wise-cities/{id}', 'Commercial\Setup\CourierServiceNameController@get_cities');
Route::post('commercial/setup/courier_charges/store', 'Commercial\Setup\CourierServiceNameController@courier_charge_store');
Route::get('get-courier-countries/{id}', 'Commercial\Setup\CourierServiceNameController@get_courier_countries');
Route::get('get-courier-rate', 'Commercial\Setup\CourierServiceNameController@get_courier_rate');
//shipping charges end

Route::resource('commercial/setup/currency', 'Commercial\Setup\CurrencyController');
Route::get('commercial/setup/currency_list', 'Commercial\Setup\CurrencyController@list');
Route::resource('commercial/setup/export_hub_name', 'Commercial\Setup\ExportHubNameController');
Route::get('commercial/setup/export_hub_name_list', 'Commercial\Setup\ExportHubNameController@list');
Route::resource('commercial/setup/inco_term', 'Commercial\Setup\IncoTermController');
Route::get('commercial/setup/inco_term_list', 'Commercial\Setup\IncoTermController@list');
Route::resource('commercial/setup/insurance_company_name', 'Commercial\Setup\InsuranceCompanyNameController');
Route::get('commercial/setup/insurance_company_name_list', 'Commercial\Setup\InsuranceCompanyNameController@list');
Route::resource('commercial/setup/lc_payment_type', 'Commercial\Setup\LcPaymentTypeController');
Route::get('commercial/setup/lc_payment_type_list', 'Commercial\Setup\LcPaymentTypeController@list');
Route::resource('commercial/setup/lc_type', 'Commercial\Setup\LcTypeController');
Route::get('commercial/setup/lc_type_list', 'Commercial\Setup\LcTypeController@list');
Route::resource('commercial/setup/passbook_volume', 'Commercial\Setup\PassbookVolumeController');
Route::get('commercial/setup/passbook_volume_list', 'Commercial\Setup\PassbookVolumeController@list');
Route::resource('commercial/setup/file', 'Commercial\Setup\CMFileController');
Route::get('commercial/setup/previous_file_check/{id}', 'Commercial\Setup\CMFileController@PreviousFileCheck');
Route::get('commercial/setup/file_list', 'Commercial\Setup\CMFileController@list');
Route::resource('commercial/setup/garment_hs_code', 'Commercial\Setup\GarmentHSCodeController');
Route::get('commercial/setup/garment_hs_code_list', 'Commercial\Setup\GarmentHSCodeController@list');
Route::resource('commercial/setup/vessel', 'Commercial\Setup\VesselController');
Route::get('commercial/setup/vessel_list', 'Commercial\Setup\VesselController@list');
Route::resource('commercial/setup/shipping_company', 'Commercial\Setup\ShppingCompanyController');
Route::get('commercial/setup/shipping_company_list', 'Commercial\Setup\ShppingCompanyController@list');
Route::resource('commercial/setup/lc_charge', 'Commercial\Setup\LCChargeController');
Route::get('commercial/setup/lc_charge_list', 'Commercial\Setup\LCChargeController@list');
Route::resource('commercial/setup/epz', 'Commercial\Setup\EPZController');
Route::get('commercial/setup/epz_list', 'Commercial\Setup\EPZController@list');
Route::resource('commercial/setup/warehouse_address', 'Commercial\Setup\WarehouseAddressController');
Route::get('commercial/setup/warehouse_address_list', 'Commercial\Setup\WarehouseAddressController@list');
Route::post('commercial/setup/warehouse_address/invoice_count', 'Commercial\Setup\WarehouseAddressController@invoiceCount');
Route::post('commercial/setup/warehouse_address/update_check', 'Commercial\Setup\WarehouseAddressController@updateCheck');
Route::resource('commercial/setup/shipping_document', 'Commercial\Setup\ShippingDocumentController');
Route::get('commercial/setup/shipping_document_list', 'Commercial\Setup\ShippingDocumentController@list');
Route::post('commercial/setup/shipping_document/invoice_count', 'Commercial\Setup\ShippingDocumentController@invoiceCount');
Route::post('commercial/setup/shipping_document/update_check', 'Commercial\Setup\ShippingDocumentController@updateCheck');
Route::resource('commercial/setup/unit_setup', 'Commercial\Setup\UnitSetupController');
Route::get('commercial/setup/unit_setup_list', 'Commercial\Setup\UnitSetupController@list');
Route::resource('commercial/setup/declaration_setup', 'Commercial\Setup\DeclarationController');
Route::get('commercial/setup/declaration_setup_list', 'Commercial\Setup\DeclarationController@list');
Route::resource('commercial/setup/export_delivery_address', 'Commercial\Setup\ExportDeliveryAddressController');
Route::get('commercial/setup/export_delivery_list', 'Commercial\Setup\ExportDeliveryAddressController@list');
Route::post('commercial/setup/export_delivery_address/invoice_count', 'Commercial\Setup\ExportDeliveryAddressController@invoiceCount');
Route::post('commercial/setup/export_delivery_address/update_check', 'Commercial\Setup\ExportDeliveryAddressController@updateCheck');
Route::resource('commercial/setup/stuffing-location', 'Commercial\Setup\ExportStuffingLocationController');
Route::get('commercial/setup/stuffing-location-list', 'Commercial\Setup\ExportStuffingLocationController@list');
// Route::resource('commercial/setup/incentive-port', 'Commercial\Setup\IncentivePortController');
Route::resource('commercial/setup/export_forwarder', 'Commercial\Setup\ExportForwarderController');
Route::get('commercial/setup/export_forwarder_list', 'Commercial\Setup\ExportForwarderController@list');
Route::resource('commercial/setup/daily_bank_lc_charge', 'Commercial\Setup\BankLcChargeController');
Route::get('commercial/setup/daily_bank_lc_charge_list', 'Commercial\Setup\BankLcChargeController@dataTable');
Route::resource('commercial/setup/provision-charges-coa', 'Commercial\Setup\ProvisionChargesCOAController');
Route::get('commercial/setup/provision-charges-coa-list', 'Commercial\Setup\ProvisionChargesCOAController@dataTable');

Route::get('commercial/setup/buyer-payment-terms', 'Commercial\Setup\BuyerPaymentTermsController@index');
Route::get('commercial/setup/buyer-payment-terms-data', 'Commercial\Setup\BuyerPaymentTermsController@dataTable');
Route::get('commercial/setup/buyer-payment-terms-attributes', 'Commercial\Setup\BuyerPaymentTermsController@attributes');
Route::get('commercial/setup/buyer-payment-terms-country-wise/{buyer_id}', 'Commercial\Setup\BuyerPaymentTermsController@countryWiseAgeingData');
Route::post('commercial/setup/buyer-payment-terms-update', 'Commercial\Setup\BuyerPaymentTermsController@update');
Route::get('commercial/export/fcr-data/{id}', 'Commercial\Export\Shipping\ShippingController@fcrData');
// });
