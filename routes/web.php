<?php

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\DocxExportController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\ProductionTracking\HourlyProductionStatusController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('store-inventory/download-aged-fabric/{days}', "\App\Http\Controllers\StoreInventory\AgedFabricController@download");

Route::group(['middleware' => 'guest'], function(){
	Route::get('/', 'HomeController@login');
});

Route::get('upload-attachment-on-requisition', 'TestABCController@getUploadAttachmentOnRequisition');
Route::post('upload-attachment-on-requisition', 'TestABCController@postUploadAttachmentOnRequisition');

Route::get('production/shipment-monitoring-data', 'Production\DashboardController@shipmentMonitoringReport');
// Route::get('direct-material-receive-mrr', function() {
// 	$receives = \App\Models\StoreInventory\StoreDirectMatetialReceive::get();

// 	$receives = $receives->groupBy('hr_unit_id', 'challan_no');

// 	return response()->json($receives);
// });

Auth::routes();

// Route::get('/generate-docx', [DocxExportController::class, 'exportWord']);

// need to modify this routes
// Route::get('hr/payroll/promotion-jobs', 'Hr\Recruitment\BenefitController@promotionJobs');
// Route::get('hr/payroll/increment-jobs', 'Hr\Recruitment\BenefitController@incrementJobs');
Route::get('journal-monitoring-report', 'ReportController@journal_monitoring');

Route::get('amendment-monitoring', 'ReportController@amendment_monitoring');
Route::get('amendment-monitoring/{from}/{to}', 'ReportController@amendment_monitoring');

Route::get('consignment-monitoring', 'ReportController@consignment_monitoring');
Route::get('consignment-monitoring/{from}/{to}', 'ReportController@consignment_monitoring');

Route::get('import-payment-monitoring', 'ReportController@import_payment_monitoring');
Route::get('import-payment-monitoring/{from}/{to}', 'ReportController@import_payment_monitoring');

Route::get('export-receivable', 'ReportController@export_receivable_monitoring');
Route::get('export-receivable/{from}/{to}', 'ReportController@export_receivable_monitoring');

Route::get('export-payment-receive', 'ReportController@export_payment_receive_monitoring');
Route::get('export-payment-receive/{from}/{to}', 'ReportController@export_payment_receive_monitoring');

Route::get('export-discount-monitoring', 'ReportController@export_discount_monitoring');
Route::get('export-discount-monitoring/{from}/{to}', 'ReportController@export_discount_monitoring');

Route::get('grn-monitoring', 'ReportController@grn_monitoring');
Route::get('grn-monitoring/{from}/{to}', 'ReportController@grn_monitoring');

Route::get('po-payment-monitoring', 'ReportController@po_payment_monitoring');
Route::get('po-payment-monitoring/{from}/{to}', 'ReportController@po_payment_monitoring');

Route::get('ait-monitoring', 'ReportController@ait_monitoring');
Route::get('ait-monitoring/{from}/{to}', 'ReportController@ait_monitoring');

Route::get('hr/payroll/earn-leave-job', 'Hr\Payroll\BenefitsCalculationController@leaveJobs');

Route::get('rtp', [HourlyProductionStatusController::class,'rtpIndex']);
Route::get('rtp-details', [HourlyProductionStatusController::class,'rtpDetails']);

Route::get('call-sse', function(Request $request) {
	$response = new \Symfony\Component\HttpFoundation\StreamedResponse(function() use ($request) {
		$initial = 0;
		while(true) {

			echo 'data: ' . json_encode(['serial' => $initial]) . "\n\n";
			ob_flush();
			flush();
			usleep(60000000);
			$initial++;
		}
	});
	$response->headers->set('Content-Type', 'text/event-stream');
	$response->headers->set('X-Accel-Buffering', 'no');
	$response->headers->set('Cach-Control', 'no-cache');

	return $response;
});

Route::group(['middleware' => 'auth'], function(){

	Route::get('receive-code', function() {
		$receives = \App\Models\StoreInventory\StoreDirectMatetialReceive::get();

		foreach ($receives as $model) {
			$model->save();
		}
	});

	Route::get('reset-mrr', function() {
		DB::beginTransaction();
		$receives = \App\Models\StoreInventory\StoreDirectMatetialReceive::orderBy('id', 'asc')->get();
		// dd($receives->toArray());
		$receives = $receives->groupBy('hr_unit_id')->map(function($receivesByUnit) {
			return $receivesByUnit->groupBy('challan_no');
		});

		$mrr = [
			'MBM' => null,
			'CEIL' => null,
			'AQL' => null,
			'CEW' => null,
		];
		$receives->map(function($receivesByUnit) use (&$mrr) {
			$receivesByUnit->map(function($receive) use (&$mrr) {
				$prefix = Unit::select('hr_unit_short_name')->where('hr_unit_id', $receive[0]->hr_unit_id)->first()->hr_unit_short_name;

				if (is_null($mrr[$prefix])) {
					$mrr[$prefix] = $prefix. '-' . sprintf('%05d', 1);
				} else {
					$sl = intval(explode('-', $mrr[$prefix])[1]) + 1;
					$mrr[$prefix] = $prefix. '-' . sprintf('%05d', $sl);
				}
				$receive->map(function ($rcv) use ($mrr, $prefix) {
					$rcv->mrr = $mrr[$prefix];
					$rcv->save();
        			// dump($mrr[$prefix]);
				});
				// dump($receive);
			});
		});
		DB::commit();
		// die;
		// return $receives;
		// foreach ($receives as $model) {
		// 	$model->saveQuietly();
		// }
	});

	Route::get('/clear-cache', 'HomeController@clear');
	Route::get('/mmr-report', 'Hr\ReportController@mmr');
	Route::get('/profile', 'Hr\Recruitment\EmployeeController@show');
	// Route::get('/profile', 'Hr\ProfileController@showProfile');

	Route::get('hr/timeattendance/shift-jobs', 'Hr\TimeAttendance\ShiftRoasterController@shiftJobs');
	Route::get('hr/leave/leave_status_jobs', 'Hr\TimeAttendance\LeaveWorkerController@maternityLeaveCheck');
	Route::get('hr/leave/leave_status_update_jobs', 'Hr\TimeAttendance\LeaveWorkerController@LeaveStatusCheckAndUpdate');
	Route::get('/search-employee-result', 'SearchController@searchEmp');
	Route::get('dashboard', 'DashboardController@index');

	Route::get('user-dashboard/conversations', 'UserDashboardController@conversations');
	Route::get('user-dashboard/send-message', 'UserDashboardController@sendMessage');
	Route::get('user-dashboard/delete-message', 'UserDashboardController@deleteMessage');

  	//user dashboard
	Route::get('dashboard', 'UserDashboardController@index')->name('user-dashboard');
	Route::post('user-dashboard/events', 'UserDashboardController@eventSettings');
	Route::get('user-dashboard/conversations', 'UserDashboardController@conversations');
	Route::get('user-dashboard/send-message', 'UserDashboardController@sendMessage');
	Route::get('user-dashboard/delete-message', 'UserDashboardController@deleteMessage');

	Route::get('/user-search', 'UserDashboardController@userSearch');
	// employee search
	Route::get('/search', 'SearchController@search');
	Route::post('/search/suggestion', 'SearchController@suggestion');
	Route::get('/employee-basic-info', 'UserDashboardController@getEmployee');

	//merchandising serarch
	Route::get('/search-merchandisisng', 'MerchandisingSearchController@search');
	Route::post('/search-merchandisisng/suggestion','MerchandisingSearchController@suggestion');

	//global setting
	Route::resource('bank_account','BankController');
	Route::resource('bank-interest','BankInterestController');
	Route::get('bank-interest-list','BankInterestController@dataTable');
	Route::resource('bank-coa','BankCoaController');
	Route::get('bank-coa-list','BankCoaController@dataTable');
	Route::resource('psf','PSFController');
	Route::get('psf-list','PSFController@dataTable');
	Route::resource('bf-dad','BFDadController');
	Route::get('bf-dad-list','BFDadController@dataTable');
	Route::resource('others-withdraw','OthersWithdrawController');
	Route::get('others-withdraw-list','OthersWithdrawController@dataTable');
	Route::get('file_dad_balance/{file_no}','OthersWithdrawController@file_dad_balance');
	Route::resource('uom_convertion','UOMConversionController');
	Route::get('bank_terms_conditions/{id}','BankController@bank_terms_conditions');
	Route::post('bank_terms_conditions/store','BankController@bank_terms_conditions_store');
	Route::resource('port','PortController');
	Route::get('port_list', 'PortController@list');
	Route::resource('country_dc_code','CountryDCCodeController');

	Route::get('country_dc_code_list', 'CountryDCCodeController@list');

	// notification
	Route::get('notification-readable', 'UserDashboardController@notifyRead');

	Route::post('xhr-get-users', 'XHRController@getUsers');
	Route::post('xhr-get-pos', 'XHRController@getPos');
	Route::post('xhr-get-atricles', 'XHRController@getArticles');
	Route::post('xhr-get-colors', 'XHRController@getColors');
	Route::post('xhr-get-colors', 'XHRController@getColors');
	Route::post('xhr-get-files', 'XHRController@getFiles');
	Route::post('xhr-get-items', 'XHRController@getItems');
	Route::post('xhr-get-orders', 'XHRController@getOrders');
	Route::post('xhr-get-shades', 'XHRController@getShades');
	Route::post('xhr-get-styles', 'XHRController@getStyles');
	Route::post('xhr-get-styles/{style}', 'XHRController@getSingleStyle');
	Route::post('xhr-get-lines-by-unit-n-operation', 'XHRController@linesByUnitNOperation');


	Route::get('xhr-get-color-from-pi-data', 'XHRController@getColorFromPiData');
});

Route::group(['middleware' => 'auth'], function(){
	Route::get('/', 'HomeController@index');

	Route::get('user/change-password', 'Hr\Adminstrator\UserController@password');
	Route::post('user/change-password', 'Hr\Adminstrator\UserController@changePassword');

    Route::get('fabric-usage-dashboard','FabricUsageDashboardController@index');
    Route::get('fabric-usage-dashboard-data','FabricUsageDashboardController@dashboardData');

    Route::get('cutting-reconciliation-report','CuttingReconciliationReportController@index');
    Route::get('cutting-reconciliation-report-data','CuttingReconciliationReportController@dashboardData');
    Route::get('cutting-reconciliation-requisition-history','CuttingReconciliationReportController@reqHistory');
    Route::post('cutting-reconciliation-laysheet-details','CuttingReconciliationReportController@laysheetDetails');
    Route::post('cutting-reconciliation-report/cutting-closed','CuttingReconciliationReportController@cut_complete');
    Route::post('cutting-reconciliation-report/order-color-rolls','CuttingReconciliationReportController@orderColorRolls');
    Route::post('cutting-reconciliation-report/update-part-replaced-qty','CuttingReconciliationReportController@updatePartReplacedQty');
    Route::post('cutting-reconciliation-laysheet-data-update','CuttingReconciliationReportController@updateLaysheetData');

	
    Route::get('fabric-saved-excess-report','FabricSavedExcessReportController@index');
    Route::get('fabric-saved-excess-report-data','FabricSavedExcessReportController@dashboardData');

    Route::get('order-reconciliation-report','OrderReconciliationReportController@index');
    Route::get('order-reconciliation-report-data','OrderReconciliationReportController@dashboardData');

    Route::get('po-short-cutting-monitoring-report','POShortCuttingMonitoringController@index');
    Route::get('po-short-cutting-monitoring-report-data','POShortCuttingMonitoringController@dashboardData');

    Route::get('shipment-cost-analysis-report','ShipmentCostAnalysisController@index');
    Route::get('shipment-cost-analysis-report-data','ShipmentCostAnalysisController@dashboardData');

    Route::get('po-size-breakdown-reconciliation-report','PoSizeBreakdownReconciliationReportController@index');
    Route::get('po-size-breakdown-reconciliation-report-data','PoSizeBreakdownReconciliationReportController@dashboardData');
    Route::get('po-size-breakdown-reconciliation-report/po-list','PoSizeBreakdownReconciliationReportController@poList');

    Route::get('import-export-weight-report','ImportExportWeightReportController@index');
    Route::get('import-export-weight-report-data','ImportExportWeightReportController@dashboardData');

    Route::get('export-challan-invoice-tracking-report','ExportChallanInvoiceReportController@index');
    Route::get('export-challan-invoice-tracking-report-data','ExportChallanInvoiceReportController@dashboardData');

    Route::get('erp-usage-tracking','ERPUsageTrackingController@index');
    Route::get('erp-usage-tracking-data','ERPUsageTrackingController@dashboardData');

	include('modules/hr.php');
	include('modules/merchandising.php');
	include('modules/commercial.php');
	include('modules/store_inventory.php');
	include('modules/store.php');
	include('modules/compliance.php');
	include('modules/production.php');
	include('modules/bill_tracking.php');
	include('modules/machine_inventory.php');
	include('modules/indent_tracking.php');
	include('modules/production_tracking.php');
	include('modules/finance.php');
    include('modules/pms.php');
    include('modules/my_project.php');
    include('modules/accounting.php');
    include('modules/industrial_engineering.php');
    include('modules/transport.php');
    include('modules/os.php');
    include('modules/mcontrading.php');
    include('modules/wash.php');
    include('modules/audit.php');
    // include('modules/cutting.php');


    Route::get('/department-sections', 'Hr\Adminstrator\UserController@departmentSections')->name('department-sections');

	// Administrator
	Route::group(['prefix' => 'adminstrator','namespace' => 'Hr\Adminstrator'], function(){
		Route::get('users', 'UserController@index');
		Route::post('user/list', 'UserController@getUserList');
		Route::get('user/create', 'UserController@create');

		Route::get('get_emp_as_pic', 'UserController@getEmpAsPic');
		Route::post('user/store', 'UserController@store');
		Route::get('user/edit/{id}', 'UserController@edit');
		Route::post('user/update/{id}', 'UserController@update');
		Route::get('user/delete/{id}', 'UserController@destroy');
		Route::get('user/permission-assign', 'UserController@permissionAssign');
		Route::get('user/get-permission', 'UserController@getPermission');
		Route::get('user/sync-permission', 'UserController@syncPermission');

		Route::get('employee/search', 'UserController@employeeSearch');
		Route::get('all-employee/search', 'UserController@allEmployeeSearch');
		Route::get('employee/female-associates', 'UserController@femaleSearch');
		Route::get('user/search', 'UserController@userSearch');

		Route::get('roles', 'RolesController@index');
		Route::get('role/create', 'RolesController@create');
		Route::post('role/store', 'RolesController@store');
		Route::get('role/edit/{id}', 'RolesController@edit');
		Route::post('role/edit/{id}', 'RolesController@update');
		Route::get('role/delete/{id}', 'RolesController@destroy');
		Route::get('role/sync-permission', 'RolesController@syncPermission');
	});


    Route::get('/datatable', [\App\Http\Controllers\DataTableController::class, 'datatable']);
    Route::get('/get-datatable-data', [\App\Http\Controllers\DataTableController::class, 'listData']);
    Route::get('/export-csv', [\App\Http\Controllers\DataTableController::class, 'exportCsv']);
    Route::get('/export-excel', [\App\Http\Controllers\DataTableController::class, 'exportExcel']);
    Route::get('/export-pdf', [\App\Http\Controllers\DataTableController::class, 'exportPDF']);
    Route::get('/export-print', [\App\Http\Controllers\DataTableController::class, 'exportPrint']);
});

Route::get('alpha-check', 'TestABCController@index');

Route::get('test-check', 'TestXYZController@rfidUpdate');
Route::get('test-php-info', 'TestXYZController@phpInfoCheck');
Route::get('test-mail', 'TestController@testMail');
Route::get('update-auto-line/{date}', 'TestXYZController@lineManHourUpdate');

Route::group(['prefix' => 'mkt/style-sample','namespace' => 'MKT'], function(){
    Route::get('/list', 'StyleInfoSampleController@index');
	Route::get('/get', 'StyleInfoSampleController@getStyleSample');
    Route::group(['middleware' => 'auth'], function(){
	    Route::get('/create', 'StyleInfoSampleController@create');
	    Route::post('/store', 'StyleInfoSampleController@store');
	    Route::post('/update/{id}', 'StyleInfoSampleController@update');
	    Route::post('/update-image/{id}', 'StyleInfoSampleController@updateImage');
	    Route::delete('/delete/{id}', 'StyleInfoSampleController@delete');
	});
});

Route::get('oracle-style-order-syn', 'OracleDataSynController@stlOrd');
Route::get('oracle-po-syn', 'OracleDataSynController@po');

// login access
Route::post('login-qr-code', 'UserDashboardController@scanQr');

// id card demo access
Route::get('id-card-access', 'HomeController@outside');
Route::post('id-card-access-search', 'HomeController@idCardSearch');

// load production report
// group status
Route::get('/production/overall-group-status', 'Production\GroupStatusController@index');
Route::get('/production/overall-load-data', 'Production\GroupStatusController@loadData');
Route::get('/production/overall-prod-data', 'Production\GroupStatusController@prodLoadData');
Route::get('/production/overall-eff-data', 'Production\GroupStatusController@effData');
Route::get('/production/overall-hr-data', 'Production\GroupStatusController@hrData');
Route::get('/production/overall-ot-details-report', 'Production\GroupStatusController@otDetailsData');
Route::get('/production/overall-hr-absent-data', 'Production\GroupStatusController@hrAbsentData');

Route::get('/production/overall-target-achieve-data', 'Production\GroupStatusController@shipData');
Route::get('/production/buyer-wise-po-list', 'Production\GroupStatusController@byrData');
Route::get('/production/target-shipment-details', 'Production\GroupStatusController@targetShipDetails');
Route::get('/production/production-report', 'Production\ProductionReportController@index');
Route::get('global-hourly-production-status', 'ProductionTracking\HourlyProductionStatusController@getHourlyProductionData');

// hr dashboard report
Route::get('/hr/dashboard-report', 'Hr\DashboardReportController@index');
Route::get('/hr/hr-all-summary-data', 'Hr\DashboardReportController@summaryData');
Route::get('/hr/department-breakdown-data', 'Hr\DashboardReportController@departmentBreakdown');
Route::get('/hr/employee-by-subsection', 'Hr\DashboardReportController@employees');
Route::post('/hr/employee-by-summary-details', 'Hr\DashboardReportController@employeesDetails');
Route::get('/hr/subsection-breakdown-data', 'Hr\DashboardReportController@subsectionBreakdown');

Route::post('/hr/absent-chart-category-wise', 'Hr\DashboardReportController@hrAbsentChart');

Route::get('/production/hr-report-absent-details', 'Hr\DashboardReportController@hrAbsentDetailsData');

Route::get('ind_eng/top_sheet_data', 'MachineInventory\TopSheetController@getTopSheetData');
Route::get('ind_eng/top_sheet_pdf_download', 'MachineInventory\TopSheetController@pdfDownload');
Route::post('ind_eng/top_sheet_pdf_download', 'MachineInventory\TopSheetController@pdfDownload');


Route::group(['middleware' => 'auth'], function(){

	Route::get('/support/sync-order', [SupportController::class, 'index'])->name('support.sync-order');
	Route::get('/support/sync-order/list', [SupportController::class, 'list']);
	Route::post('/support/sync-order/process', [SupportController::class, 'processSelected']);


});

