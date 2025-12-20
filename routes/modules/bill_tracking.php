<?php
Route::resource('bill-tracking', 'BillTracking\BillTrackingController');

Route::post('tracking-booking/vechile-sl', 'BillTracking\TrackingBookingController@vechileSl');
Route::post('tracking-booking/demurage-bill', 'BillTracking\TrackingBookingController@demurageBill');
Route::resource('tracking-booking', 'BillTracking\TrackingBookingController');

Route::patch('bill-receive/statusChange/{id}', 'BillTracking\BillReceiveController@statusChange');
Route::patch('bill-receive/expenseCostChange/{id}', 'BillTracking\BillReceiveController@expenseCostChange');
Route::resource('bill-receive', 'BillTracking\BillReceiveController');
Route::get('get-local-suppliers', 'BillTracking\BillReceiveController@getLocalSuppliers');

Route::get('bill-receive-list', 'BillTracking\BillReceiveController@list');
Route::get('bill-history/{id}', 'BillTracking\BillReceiveController@bill_history');
Route::get('bill-history/{id}/{approval_name}', 'BillTracking\BillReceiveController@bill_history');
Route::get('bill-approval-list', 'BillTracking\BillApprovalController@dataTable');
Route::get('bill-audit-list', 'BillTracking\BillAuditController@dataTable');
Route::get('bill-finance-list', 'BillTracking\BillFinanceController@dataTable');
Route::get('bill_tracking/bill_receive/getCategories', 'BillTracking\BillReceiveController@getCategories');
Route::get('bill_tracking/bill_receive/get-export-categories', 'BillTracking\BillReceiveController@getExportCategories');
Route::get('commercial-invoice-list', 'BillTracking\BillReceiveController@commercial_invoice_list');
Route::post('import-pi-season', 'BillTracking\BillReceiveController@pi_season_list');
Route::post('bill_tracking/bill_receive/import_cnf_bill_store', 'BillTracking\BillReceiveController@import_cnf_bill_store');
Route::post('bill_tracking/bill_receive/export_cnf_bill_store', 'BillTracking\BillReceiveController@export_cnf_bill_store');
Route::get('transport-info', 'BillTracking\BillReceiveController@transportInfo');
Route::get('bill-merchant-approval', 'BillTracking\BillApprovalController@merchantApproval');

Route::patch('bill-tracking-approval/statusChange/{id}', 'BillTracking\BillApprovalController@billRecieve');
Route::post('bill-tracking-approval/bulk-status-change', 'BillTracking\BillApprovalController@billRecieveBulk');

Route::resource('bill-tracking-approval', 'BillTracking\BillApprovalController');

Route::patch('bill-audit/statusChange/{id}', 'BillTracking\BillAuditController@billRecieve');
Route::resource('bill-audit', 'BillTracking\BillAuditController');

Route::patch('bill-finance/statusChange/{id}', 'BillTracking\BillFinanceController@billRecieve');
Route::resource('bill-finance', 'BillTracking\BillFinanceController');
Route::get('employee-iou-list/{id}', 'BillTracking\BillFinanceController@employee_iou_list');

Route::patch('bill-grir-pass/statusChange/{id}', 'BillTracking\BillGRIRPassController@billRecieve');
Route::resource('bill-grir-pass', 'BillTracking\BillGRIRPassController');

Route::get('billReceive/{type}', 'BillTracking\BillReceiveController@downloadFile');
Route::get('billReceive/jounal-report/{id}', 'BillTracking\BillReceiveController@journalReport');
Route::get('billReceive/zipDownload/{id}', 'BillTracking\BillReceiveController@downloadZipFile');

//setup
Route::resource('bill_tracking/setup/bill_type', 'BillTracking\Setup\BillTypeController');
Route::get('bill_tracking/setup/bill_type_datatable', 'BillTracking\Setup\BillTypeController@dataTable');

Route::get('bill_tracking/setup/service_support_bill_types', 'BillTracking\Setup\BillTypeController@serviceSupportBillType');
Route::post('bill_tracking/setup/service_support_bill_types', 'BillTracking\Setup\BillTypeController@storeSupportBillType');
Route::get('bill_tracking/setup/service_support_bill_types/{bill}', 'BillTracking\Setup\BillTypeController@showSupportBillType');
Route::put('bill_tracking/setup/service_support_bill_types/{bill}', 'BillTracking\Setup\BillTypeController@updateSupportBillType');
// Route::get('bill_tracking/setup/service_support_bill_types_datatable', 'BillTracking\Setup\BillTypeController@dataTable');

Route::group(['prefix' => 'bill_tracking/reports'], function () {
    Route::get('builder', 'BillTracking\Reports\ReportBuilderController@index');
    Route::group(['prefix' => 'builder'], function () {
        Route::get('data', 'BillTracking\Reports\ReportBuilderController@report_data');
    });
    Route::get('invoices', 'BillTracking\Reports\ReportBuilderController@invoice_list');
});

Route::get('bill-tracking-insurance-list', 'BillTracking\BillReceiveController@insurance_list');
Route::get('bill-finance-journals/{id}', 'BillTracking\BillFinanceController@bill_journals');
Route::get('get-cost-centers/{unit_id}', 'BillTracking\BillFinanceController@getCostCenters');

