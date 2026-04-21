<?php

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

Route::get('production-tracking', 'ProductionTracking\ProductionTrackingDashboardController@dashboard')
    ->name('production-tracking.dashboard');

Route::prefix('production-tracking')->namespace('ProductionTracking')->group(function (Router $router) {
    $router->post('get-floors-by-opr-id', 'DailyLineTargetSetupController@getFloorsByOprId');
    $router->post('get-available-lines-for-target', 'DailyLineTargetSetupController@getAvailableLinesForTarget');
    $router->post('generate-available-lines-for-target', 'DailyLineTargetSetupController@generateAvailableLinesForTarget');
    $router->resource('daily-line-target-setup', 'DailyLineTargetSetupController');
    $router->post('daily-line-target-style-setup', 'DailyLineTargetSetupController@storeStyle');
    $router->get('floors', 'DailyLineTargetSetupController@floors');
    $router->get('floor-lines', 'DailyLineTargetSetupController@floorLines');

    $router->get('date-wise-floors', 'DailyLineTargetSetupController@getDateWiseFloors');
    $router->get('date-and-floor-wise-lines', 'HourlyProductionController@getDateNFloorWiseLines');

    $router->get('style-wise-color/{id}', 'DailyLineTargetSetupController@styleWiseColorInfo');
    $router->get('style/{id}', 'DailyLineTargetSetupController@getStyles');
    $router->post('colors-qty', 'DailyLineTargetSetupController@getPoQtyColorWise');
    $router->get('daily-line-target-list', 'DailyLineTargetSetupController@dailyLineTargetSetupList');

    $router->get('daily-production-list', 'DailyProductionListController@index');
    $router->delete('daily-production-list/{id}', 'DailyProductionListController@destroy');
    $router->get('daily-production-list-data', 'DailyProductionListController@getDailyProductionData');
    $router->get('daily-production-list-report', 'DailyProductionListController@getDailyProductionReport');
    $router->get('daily-production-list-export-excel', 'DailyProductionListController@getDailyProductionExcelExport');

    // PO Closing
    // $router->get('xhr-get-po-for-closing', 'POClosingController@xhrGetPoForClosing');
    $router->get('po-closing', 'POClosingController@index');
    $router->post('po-closing', 'POClosingController@store');
    $router->get('po-closing/list', 'POClosingController@list');

    // daily production entry
    $router->post('individual-prod-save', 'DailyProductionController@individualProdSave');
    $router->resource('daily-production', 'DailyProductionController');
    $router->post('daily-production/delete-pos', 'DailyProductionController@deletePos');
    $router->post('daily-production/dps', 'DailyProductionController@deleteDailyProductions');
    $router->post('daily-production-po', 'DailyProductionController@getPo');
    $router->post('daily-production-size-qty', 'DailyProductionListController@getDailyProductionSizeQty');
    $router->post('daily-outside-production', 'DailyProductionController@storeDailyOutsideProduction');

    $router->post('out-status-change', 'DailyProductionController@outStatusChange');
    $router->post('total-out-quantity', 'DailyProductionController@totalOutQuantity');
    // check line loading
    $router->get('production-line-loading-check', 'DailyProductionController@lineLoadCheck');

    $router->get('get-exchange-data', 'DailyProductionController@getExchangeData');
    $router->post('save-exchange-data', 'DailyProductionController@saveExchangeData');
    //Sample Daily Production
    // Sample Daily Production
    $router->prefix('sample')->group(function (Router $sampleRouter) {
        $sampleRouter->resource('daily-production', 'SampleDailyProductionController');
        $sampleRouter->post('daily-production/delete-pos', 'SampleDailyProductionController@deletePos');
        $sampleRouter->post('daily-production/dps', 'SampleDailyProductionController@deleteDailyProductions');
        $sampleRouter->post('daily-production-po', 'SampleDailyProductionController@getPo');
        $sampleRouter->post('daily-production-size-qty', 'DailyProductionListController@getDailyProductionSizeQty');
        $sampleRouter->post('daily-outside-production', 'SampleDailyProductionController@storeDailyOutsideProduction');
        $sampleRouter->post('out-status-change', 'SampleDailyProductionController@outStatusChange');
        $sampleRouter->post('total-out-quantity', 'SampleDailyProductionController@totalOutQuantity');
        $sampleRouter->get('production-line-loading-check', 'SampleDailyProductionController@lineLoadCheck');
        $sampleRouter->get('get-exchange-data', 'SampleDailyProductionController@getExchangeData');
        $sampleRouter->post('save-exchange-data', 'SampleDailyProductionController@saveExchangeData');
    });



    // Finish production entry
    $router->resource('finish-hourly-production', 'FinishHourlyProductionController');
    $router->get('get-finish-hourly-productions', 'FinishHourlyProductionController@getHroulyProductions');
    $router->post('save-finish-hourly-productions', 'FinishHourlyProductionController@saveHroulyProductions');

    $router->post('complete-finish-productions', 'FinishHourlyProductionController@completeProduction');

    // Finish production entry
    $router->get('style-wise-finish-hourly-production', 'StyleWiseFinishHourlyProductionController@index');
    $router->get('style-wise-finish-hourly-production/create', 'StyleWiseFinishHourlyProductionController@create');
    $router->get('style-wise-finish-hourly-production/create-list', 'StyleWiseFinishHourlyProductionController@styleListGet');
    $router->get('swg-finish-hourly-productions', 'StyleWiseFinishHourlyProductionController@getHroulyProductions'); // get
    $router->post('sws-finish-hourly-productions', 'StyleWiseFinishHourlyProductionController@saveHroulyProductions'); // saving

    $router->get('get-po-closing-records', 'StyleWiseFinishHourlyProductionController@getPoClosingRecord');
    $router->get('get-po-modify-records', 'StyleWiseFinishHourlyProductionController@getPoModifyRecord');
    $router->post('save-po-closeing-record', 'StyleWiseFinishHourlyProductionController@savePoClosingRecord');
    $router->post('save-po-modifying-record', 'StyleWiseFinishHourlyProductionController@savePoModifyingRecord');

    $router->get('/get-po-operation-list', 'PoOperationCloseController@index');

    $router->get('/get-po-operation-closes', 'PoOperationCloseController@getPoOperationCloses');
    $router->get('/get-po-operation-closes/{poNo}', 'PoOperationCloseController@getSpecificPoOperationCloses');
    $router->post('save-single-po-operation-closes', 'PoOperationCloseController@saveSinglePoOperationCloses');
    $router->patch('/save-po-operation-closes', 'PoOperationCloseController@savePoOperationCloses');
    $router->post('style-wise-finish-hourly-production/style-search', 'StyleWiseFinishHourlyProductionController@styleSearch');

    // hourly production entry
    $router->resource('hourly-production', 'HourlyProductionEntryController')->middleware('role:Super Admin|Developer');

    // hourly production
    $router->post('hourly-production-outputs/increment', 'HourlyProductionController@increment');
    $router->post('hourly-production-outputs/decrement', 'HourlyProductionController@decrement');
    $router->get('hourly-production-outputs/get-line-targets', 'HourlyProductionController@getLineTargets');
    $router->get('hourly-production-outputs', 'HourlyProductionController@index');
    $router->post('hourly-production-outputs', 'HourlyProductionController@showByDailyProductionId');
    $router->post('hourly-production-outputs/new', 'HourlyProductionController@store');
    $router->put('hourly-production-outputs/{id}', 'HourlyProductionController@update');
    $router->post('hourly-production-outputs/defect', 'HourlyProductionController@defect');

    // hourly production report
    $router->get('hourly-production-status', 'HourlyProductionStatusController@index');
    $router->get('hourly-production-status-real-time', 'HourlyProductionStatusController@indexForTV');
    $router->post('hourly-production-status', 'HourlyProductionStatusController@getHourlyProductionData');

    // $router->get('finish-hourly-production-status-real-time', 'StyleWiseFinishHourlyProductionController@realTimeProduction');
    // $router->post('finish-hourly-production-status', 'StyleWiseFinishHourlyProductionController@getHourlyProductionData');

    //Cut Plan
    // $router->get('cut-plan-statement', 'CutPlanStatementController@index');
    $router->get('style-wise-order-data/{stl_id}', 'CutPlanStatementController@stlOrdList');

    // daily production report
    $router->get('daily-production-status', 'DailyProductionStatusController@index');
    $router->post('daily-production-status', 'DailyProductionStatusController@getDailyProductionData');
    $router->get('daily-production-status-new', 'DailyProductionStatusController@getDailyProductionDataNew');
    $router->post('daily-production-status-new', 'DailyProductionStatusController@getDailyProductionDataNew');
    $router->get('daily-production-status/report-data-excel', 'DailyProductionStatusController@dailyProductionStatusExcel');

    // sewing wip report
    $router->get('sewing_wip_report', 'SewingWIPReportController@index');
    $router->post('sewing_wip_report', 'SewingWIPReportController@getDailyProductionData');
    $router->get('sewing_wip_report_new', 'SewingWIPReportController@getDailyProductionDataNew');
    // $router->post('sewing_wip_report_new', 'SewingWIPReportController@getDailyProductionDataNew');
    $router->post('sewing_wip_report_new', 'SewingWIPReportController@sewingReport');
    $router->get('sewing_wip_projection_report_excel', 'SewingWIPReportController@projectionReport');
    $router->get('sewing_wip_report_download', 'SewingWIPReportController@download');
    $router->get('sewing_wip_report/report-data-excel', 'SewingWIPReportController@sewingWIPReportExcel');
    $router->get('shipment_status_report_new', 'SewingWIPReportController@getShipmentStatusDataNew');
    $router->get('shipment_status_report_new/report-data-excel', 'SewingWIPReportController@shipmentStatuReportExcel');

    $router->get('monthly_shipment_status_report_new', 'SewingWIPReportController@getMonthlyShipmentStatusDataNew');
    $router->get('monthly_shipment_status_report_new/report-data-excel', 'SewingWIPReportController@MonthlyShipmentStatusReportExcel');



    $router->get('sewing_wip_report_prod', 'SewingWIPReportController@getDailyProductionDataProd');
    $router->post('sewing_wip_report_prod', 'SewingWIPReportController@getDailyProductionDataProd');

    //color wise report
    $router->get('color_wise_report', 'DailyProductionListController@colorWiseReport');

    //cutting production report
    $router->resource('cutting_production_report', 'CuttingProductionReportController');
    $router->get('cutting_production_excel_report', 'CuttingProductionReportController@excelReport');

    //wash production report
    $router->get('wash_production_report', 'WashProductionReportController@index');
    $router->post('wash_production_report', 'WashProductionReportController@getDailyProductionData');
    $router->get('wash_production_report/report-data-excel', 'WashProductionReportController@dailyProductionStatusExcel');

    //wash send receive status report
    $router->resource('wash_send_receive_status','WashSendReceiveStatusController');
    $router->get('wash_send_receive_excel_report','WashSendReceiveStatusController@excelReport');

    //daily finishing report
    $router->resource('daily_finishing_report','FinishingProductionStatusController');
    $router->get('daily_finishing_excel_report','FinishingProductionStatusController@store');

    // finishing wip report
    $router->get('finishing_wip_report', 'FinishingWIPReportController@index');
    $router->get('finishing_wip_report_excel', 'FinishingWIPReportController@report');
    $router->get('finishing_wip_report_excel2', 'FinishingWIPReportController@report2');
    $router->get('finishing_wip_projection_report_excel', 'FinishingWIPReportController@projectionReport');
    $router->post('finishing_wip_report', 'FinishingWIPReportController@report');
    $router->post('finishing_wip_report2', 'FinishingWIPReportController@report2');
    $router->get('finishing_wip_report_download', 'FinishingWIPReportController@download');

    // line loading plan
    $router->resource('line-loading-plan', 'LineLoadingPlanController');
    $router->post('line-loading-plan-import', 'LineLoadingPlanController@uploadNew');

    $router->post('line-loading-plan-delete', 'LineLoadingPlanController@deletePlan');

    // line loading hour plan edge
    $router->resource('line-loading-hour-plan-edge', 'LineLoadingHourPlanEdgeController');
    $router->post('line-loading-hour-plan-edge-import', 'LineLoadingHourPlanEdgeController@uploadNew');
    $router->get('line-loading-hour-plan-edge-download-template', 'LineLoadingHourPlanEdgeController@downloadPlanTemplate');

     //style po filter
    $router->get('get-style-po-list', 'CuttingProductionReportController@getStylePO');

    // defect report
    $router->get('reports/defect-production', 'DailyProductionListController@defectIndex');
    $router->get('reports/defect-production-report', 'DailyProductionListController@defectReport');

    // daily quality report
    $router->get('reports/daily-quality', 'DailyProductionListController@dailyQuality');
    $router->get('reports/daily-quality-report', 'DailyProductionListController@dailyQualityReport');
    $router->get('reports/cut-plan-report', 'DailyProductionListController@cutPlanReport');

    // floor attendance report
    $router->get('reports/floor-attendance', 'DailyProductionStatusController@floorAtt');
    $router->get('reports/floor-attendance-data', 'DailyProductionStatusController@floorAttReport');

    $router->get('reports/quality', 'ProductionQualityReportController@index');
    $router->post('quality-reports-data', 'ProductionQualityReportController@reportsData');

    $router->get('daily-wash-send-receive-report', 'DailyWashSendReceiveReportController@index');
    $router->get('daily-wash-send-receive-report-data', 'DailyWashSendReceiveReportController@reportData');
    $router->post('wash-po-closed', 'DailyWashSendReceiveReportController@washPOClosed');

});

Route::prefix('production')->namespace('Production\Finance')->group(function (Router $router) {
    // production state journal
   $router->get('production-state-journal', 'ProductionStateJournalController@index');
   $router->post('production-state-journal/gather-production-financial-data', 'ProductionStateJournalController@gatherProductionFinancialData');
   $router->post('production-state-journal/generate-journal', 'ProductionStateJournalController@generateJournal');
});

// scan qr code
Route::get('production/production-scan-input', 'ProductionTracking\DailyProductionController@scanInputProcess');
Route::get('production/production-scan-process', 'ProductionTracking\DailyProductionController@scanProcess');
Route::get('production/po-qrcode-scan-data', 'ProductionTracking\DailyProductionController@poData');
Route::get('production/line-qrcode-scan-data', 'ProductionTracking\DailyProductionController@lineData');
//
Route::get('production/bundle-barcode-scan-data', 'ProductionTracking\DailyProductionController@bundleData');

//
Route::get('production/shade_shrinkage_report', 'ProductionTracking\DailyProductionStatusController@shadeShrinkage');

Route::prefix('production')->namespace('ProductionTracking')->group(function (Router $router) {
    Route::resource('bundle-cut','BundleCutController');
    Route::get('bundle-cut/statement/{id}','BundleCutController@statementPdfDownload');
    Route::get('bundle-cut-data-list','BundleCutController@dataTable');
    Route::get('bundle-cut-production-attributes','BundleCutController@prodAttributes');
    Route::get('bundle-cut-data-list/{id}/records','BundleCutController@getRecords');
    Route::get('bundle-cut-multi-records','BundleCutController@multiRecords');
    Route::patch('bundle-cut-data-list/{id}/records','BundleCutController@updateNumberOfItem');
    Route::get('bundle-cut-data-list/{id}/slips','BundleCutController@getSlips');
    Route::get('bundle-cut-country-wise','BundleCutController@getSlipsCountry');
    Route::get('bundle-cut-style-list','BundleCutController@style_list');
    Route::get('bundle-cut-order-list','BundleCutController@order_list');
    Route::get('bundle-cut-po-list','BundleCutController@po_list');
    Route::get('bundle-cut-po-size-list','BundleCutController@po_size_list');
    Route::get('bundle-cut-style-parts-list','BundleCutController@style_parts_list');
    Route::resource('bundle-cut-parts','BundleCutPartsController');
    Route::get('bundle-cut-parts-data-list','BundleCutPartsController@dataTable');
    Route::get('bundle-cut-style-parts/{stl_id}','BundleCutPartsController@style_wise_parts');

    // bundle wise production entry
    Route::post('bundle-wise-production', 'BundleCutController@bundleProd');
    Route::get('bundle-po-size-st/{id}','BundleCutController@getPoSizeRecords');

    // bundle statement
    Route::get('bundle-statement', 'BundleCutController@statement');
    Route::get('bundle-statement-data', 'BundleCutController@statementData');
    Route::get('order-color-wise-statement-list', 'BundleCutController@orderColorWiseStList');
    Route::post('multiple-statement-list-view', 'BundleCutController@multipleStView');
    Route::get('bundle-wise-statement-list/{id}', 'BundleCutController@bunStList');
    Route::get('bundle-statement-show', 'BundleCutController@stView');
    Route::get('get-lines/{unitId}', 'BundleCutController@getLinesByUnit');

    Route::get('style-wise-order-list/{stl_id}','CutPlanStatementController@order_list');
    Route::get('cut-plan-data/{orderId}','CutPlanStatementController@data');

    Route::resource('cut-complete','CutCompleteController');
    Route::get('cut-complete-data-list','CutCompleteController@dataTable');

    Route::resource('cut-plan','CutPlanController');
    Route::get('cut-plan-statement/{id}','CutPlanController@markerStatement');
    Route::get('cut-plan-statement-list/{id}','CutPlanController@statementList');
    Route::get('cut-plan-statement-show/{id}','CutPlanController@statementShow');
    Route::post('cut-plan-get-bundle-info','CutPlanController@lastBundleInfo');
    Route::post('cut-plan-statement-generate','CutPlanController@statementGenerate');
    Route::post('cut-plan-bundle','CutPlanController@cutBundle');
    Route::post('cut-plan-bundle-remove','CutPlanController@bundleRemove');
    Route::get('cut-plan-data-list','CutPlanController@dataTable');
    Route::get('buyer-wise-style-list/{b_id}','CutPlanController@style_list');
    Route::get('buyer-order-list','CutPlanController@order_list');
    Route::get('po-list','CutPlanController@po_list');
    Route::get('ind-style-list','CutPlanController@indStyleList');
    Route::get('style-order-list/{stl_id}','CutPlanController@style_order_list');
    Route::post('order-wise-po-color-list','CutPlanController@po_color_list');
    Route::post('order-wise-po-size-list','CutPlanController@po_size_list');
    Route::post('order-wise-po-size-list-filter','CutPlanController@poFilter');
    Route::post('order-fabric-supplier','CutPlanController@fabric_supplier');
    Route::get('cut-plan-shades','CutPlanController@shades');
    Route::get('cut-plan-shrinkages','CutPlanController@shrinkages');
    Route::get('cut-plan-marker-statement/{id}','CutPlanController@marker_statement');
    Route::post('cut-plan-marker-statement-delete','CutPlanController@markerStatementDelete');
    Route::post('cut-plan-marker-statement-store','CutPlanController@marker_statement_store');
    Route::post('cut-plan-marker-cutting-store','CutPlanController@marker_cutting_store');
    Route::post('cut-plan-marker-cutting-delete','CutPlanController@markerCuttingDelete');
    Route::post('cut-plan-marker-remaining-plies-delete','CutPlanController@remainingPliesDelete');

    Route::get('cut-plan-order-color-achieve-consumption/{id}','CutPlanController@orderColorAchieveConsumption');
    Route::post('cut-plan-order-color-achieve-consumption-data-store','CutPlanController@orderColorAchieveConsumptionStore');

    // 
    Route::post('cut-plan-po-status-update','CutPlanController@poStatusUpdate');


    Route::get('po-production-tracking', 'TrackingController@poProductionGet');
    Route::post('po-production-tracking', 'TrackingController@poProductionPost');
    Route::post('production-data-bank-list','TrackingController@productionDataBankList');
    // Route::get('production-data-bank-list','TrackingController@productionDataBankList');
    Route::get('production-data-bank','TrackingController@productionDataBank');

    Route::resource('laysheet','LaysheetController');
    Route::get('laysheet-data-list','LaysheetController@dataTable');
    Route::get('laysheet-order-list','LaysheetController@orderList');
    Route::get('laysheet-cut-marker-list/{cpm_id}','LaysheetController@cutPlanMarkerList');
    Route::get('laysheet-cut-plan-marker-size-ratio/{cpm_id}/{cp_marker_id}','LaysheetController@cutPlanMarkerSizeRatio');
    Route::post('laysheet-roll-list','LaysheetController@rolls');
    Route::get('laysheet-send-for-approval/{id}','LaysheetController@sendForApproval');
    Route::get('laysheet-change-status/{id}/{status}','LaysheetController@changeStatus');
    Route::post('order-color-issued-rolls','LaysheetController@order_color_issued_rolls');
    Route::get('laysheet-panel-replacement/{id}','LaysheetController@panelReplacementSheet');
    Route::get('laysheet-part-replacement/{id}','LaysheetController@partReplacement');
    Route::post('update-laysheet-part-replacement-data','LaysheetController@updatePartReplacementData');
    Route::post('laysheet-date-change','LaysheetController@laysheetDateChange');
    Route::get('laysheet-po-size-breakdown/{cpm_id}/{cpms_id}','LaysheetController@po_size_wise_cutting');
    Route::get('laysheet-marker-statement/{id}','LaysheetController@marker_statement');
    Route::post('laysheet-marker-statement-update','LaysheetController@marker_statement_update');
    Route::post('laysheet-barcode-scan','LaysheetController@barcodeScan');
    Route::get('laysheet-rollback/{id}/{type}','LaysheetController@laysheet_rollback');
    Route::post('laysheet_data_capture','LaysheetController@laysheet_data_capture');
    Route::get('roll-temp-stage/{roll_no}/{type}','LaysheetController@rollTempStage');
    Route::post('bulk-remove-roll-from-temp-stage','LaysheetController@bulkRemoveRollFromTempStage');
    Route::put('store-laysheet-roll-data/{id}','LaysheetController@storeLaysheetRollData');
    Route::put('remove-laysheet-roll-data/{id}','LaysheetController@removeLaysheetRollData');
    Route::get('laysheet-roll-data/{id}','LaysheetController@laysheetRollData');
    Route::post('laysheet-roll-mismatch-data-update','LaysheetController@laysheetRollMismatchDataUpdate');
    Route::get('temp-roll-list','LaysheetController@tempRollList');

    Route::get('cut-cad-marker-requisition','CutCadMarkerRequisitionController@index');
    Route::get('cut-cad-marker-requisition-data','CutCadMarkerRequisitionController@dataTable');
    Route::post('cut-cad-marker-requisition','CutCadMarkerRequisitionController@cutCcadMarkerRequisition');
    Route::post('cut-cad-marker-requisition-store','CutCadMarkerRequisitionController@store');

    Route::post('/keep-alive', function () {
        return response()->json(['status' => 'alive']);
    })->name('keep-alive');
});
// reports
// Route::get('production/plan-vs-shipment', 'ProductionTracking\PlanVsShipmentController@index');
Route::get('production/plan-vs-shipment', function () {
    return view('production.report.plan-shipment');
});
Route::get('production/plan-vs-shipment-data', 'ProductionTracking\PlanVsShipmentController@data');
Route::get('production/plan-vs-shipment-range-data', 'ProductionTracking\PlanVsShipmentController@rangeData');
Route::get('production/monthly-archive-efficiency-data', 'ProductionTracking\PlanVsShipmentController@efficiencyData');
// qr code generate
Route::get('production/setup/qr-code-generate', 'ProductionTracking\Setup\QrCodeGenerateController@index');
