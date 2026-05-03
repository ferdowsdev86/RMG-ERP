<?php

Route::group(['prefix' => 'production'], function () {
    Route::group(['namespace' => 'Production'], function () {
        Route::group(['prefix' => 'management-reports'], function () {
            Route::get('builder', 'Reports\ManagementReportBuilderController@index');
            Route::group(['prefix' => 'builder'], function () {
                Route::get('data', 'Reports\ManagementReportBuilderController@report_data');
            });

            Route::get('cutting-monitoring-report', 'Reports\CuttingMonitoringReportController@index');
            Route::post('cutting-monitoring-report', 'Reports\CuttingMonitoringReportController@index');
            Route::post('cutting-monitoring-report/remarks', 'Reports\CuttingMonitoringReportController@updateRemarks');
            Route::patch('cutting-monitoring-report/remarks', 'Reports\CuttingMonitoringReportController@updateRemarks');
        });

        Route::get('production-mtd-report', 'Reports\ProductionMtdReportController@index');
        Route::get('po-list-select', 'Reports\ProductionMtdReportController@poList');
        Route::post('production-mtd-report', 'Reports\ProductionMtdReportController@reports');
        Route::post('production-mtd-report-excel', 'Reports\ProductionMtdReportController@excelDownload');

        Route::get('cad-bulk-consumption', 'CADBulkConsumptionAssignController@index');
        Route::get('cad-bulk-consumption-data', 'CADBulkConsumptionAssignController@dataTable');
        Route::post('cad-bulk-consumption-update', 'CADBulkConsumptionAssignController@update');
        Route::get('cad-bulk-consumption-order-data/{order_id}', 'CADBulkConsumptionAssignController@orderData');

        Route::get('cad-style-consumption-consumption', 'CADBulkConsumptionAssignController@styleIndex');
        Route::get('cad-style-costing-consumption-data', 'CADBulkConsumptionAssignController@styleData');
        Route::post('cad-style-costing-consumption-update', 'CADBulkConsumptionAssignController@styleConsUpdate');
        //
        Route::get('/reports/po-wise-production-history','Reports\ManagementReportBuilderController@poBaseProduction');
        Route::get('/reports/po-unit-wise-production-history','Reports\ManagementReportBuilderController@poUnitBaseProduction');
        Route::post('/reports/po-wise-production-update','Reports\ManagementReportBuilderController@poProdUpdate');
        Route::get('/reports/production-date-wise-pt-data','Reports\ManagementReportBuilderController@ptData');
        Route::get('/gsl-order-list','Reports\ManagementReportBuilderController@gslOrderList');
        Route::get('/reports/builder', 'DashboardController@search');
        Route::get('/', 'DashboardController@index');
        Route::get('/modalSummary', 'DashboardController@modalSummary');
        Route::post('/attnSummary', 'DashboardController@attnSummary');
        Route::get('/attnProdDetails', 'DashboardController@attnProdDetails');
        Route::post('/getFloorWiseEmp', 'DashboardController@getFloorWiseEmp');
        Route::get('/weekly-target-data', 'DashboardController@weeklyTargetData');
        Route::get('/monthly-target-data', 'DashboardController@monthlyTargetData');
        Route::get('/group-status-report', 'DashboardController@report');
        Route::get('/group-status-prod-report', 'DashboardController@prodReport');
        Route::get('/group-status-shipment-report', 'DashboardController@shipReport');
        Route::get('/buyer-wise-weekly-production-data', 'DashboardController@buyer_wise_weekly_production_data');
        Route::get('/production-month-wise-weekly-data', 'DashboardController@productionMonthWiseWeeklyData');
        Route::get('/production-month-wise-buyer-production-data', 'DashboardController@productionMonthWiseBuyerProductionData');
        Route::get('/shipment-date-wise-buyer-production-data', 'DashboardController@shipmentDateWiseBuyerProductionData');
        Route::get('/production-details-data', 'DashboardController@productionDetailsData');
        // Route::get('/shipment-monitoring-data', 'DashboardController@shipmentMonitoringReport');
        Route::post('/shipment-monitoring-data-update', 'DashboardController@shipmentMonitoringDataUpdate');
        Route::get('/overall-production-data', 'DashboardController@prodLoadData');
        Route::get('/shipment-target-achieve-data', 'DashboardController@shipmentTargetAchieve');
        Route::get('/shipment-target-achieve-po-data', 'DashboardController@shipmentTargetAcievePo');
        Route::get('/more-than-ot-data', 'DashboardController@otDetails');
        Route::post('/filter-ot-data-employee', 'DashboardController@otEmp');
        Route::get('/daily-efficiency-data', 'DashboardReportController@dailyEfficiencyData');
        Route::get('/daily-manpower-data', 'DashboardReportController@dailyManpowerData');
        Route::get('/dept-ot-data', 'DashboardReportController@deptOTData');
        Route::get('/dept-attn-data', 'DashboardReportController@deptAttnData');
        Route::get('/monthly-efficiency-data', 'DashboardReportController@monthlyEfficiencyData');
        Route::get('/export-invoice', 'ExportInvoiceController@index');
        Route::post('/export-invoice/challan-upload', 'ExportInvoiceController@challan_upload');

        // operation
        Route::group(['prefix' => 'operation', 'namespace' => 'Operation'], function () {
            Route::resource('/daily-production', 'DailyProduction');
            Route::get('/production-unit-date-wise', 'DailyProduction@getProDate');
        });

        Route::resource('sub-contract-wash-challan', "Challan\SubContractWashChallanController");
        Route::get('sub-contract-wash-challan-data', "Challan\SubContractWashChallanController@dataTable");
        Route::post('sub-contract-wash-po-list', "Challan\SubContractWashChallanController@poList");
        Route::get('sub-contract-wash-factories', "Challan\SubContractWashChallanController@factories");
    });

    Route::group(['prefix' => 'packing', 'namespace' => 'Commercial\Export\Packing'], function () {
        Route::resource('entry', PackingController::class);
        Route::get('getPackingPoData', 'PackingController@getPoData');
        Route::get('list', 'PackingController@list');
        Route::post('uploadFiles', 'PackingController@uploadFiles');
        Route::get('downloadFile/{id}', 'PackingController@download');
        Route::delete('deleteFile/{id}', 'PackingController@deleteFile');
        Route::get('edit/{id}', 'PackingController@editPacking');
        Route::get('getPoAsSuggestion', 'PackingController@getPoAsSuggestion');
        Route::get('view/{packing_no}', 'PackingController@viewPacking');
        Route::post('sent_to_commercial/{packing_no}', 'PackingController@sent_to_commercial');
        // packing auto upload
        Route::get('upload-system', 'FileUploadController@index');
        Route::get('po-wise-packing', 'FileUploadController@getPacking');
        Route::get('single-po-size-breakdown', 'FileUploadController@poSizeQty');
        Route::post('file-process-text', 'FileUploadController@process');
        Route::post('auto-packing-delete/{id}', 'FileUploadController@packDelete');
    });

    Route::group(['prefix' => 'challan', 'namespace' => 'Production\Challan'], function () {
        Route::get('receive-list', 'ChallanReceiveController@index');
        Route::get('receive-list-data', 'ChallanReceiveController@dataTable');
        Route::post('receive-list-acknowledge', 'ChallanReceiveController@store');
        Route::post('get-new-challan-no', 'ChallanController@getChallanNo');
        Route::get('dispatch/{id}', 'ChallanController@challanDispatch');

        Route::get('wash-transfer-po-list/{unit_id}', 'ChallanController@wash_trasnsfer_po_list');

        Route::resource('list', ChallanController::class);
        Route::get('challan_list','ChallanController@dataTable');
        Route::get('getPoOrder/{unit_id}/{buyer_id}', 'ChallanController@getPoOrder');
        Route::get('getCatItem', 'ChallanController@getCatItem');
        Route::get('getTransport/{unit_id}/{date}', 'ChallanController@getTransport');
        Route::get('getTransportSl/{unit_id}/{date}/{transport_name}', 'ChallanController@getTransportSl');
        Route::get('truck_receive', 'ChallanController@truckReceiveList');
        Route::post('truck_receive_apporve', 'ChallanController@truckReceiveApporve');
        Route::group(['prefix' => 'report'], function () {
            Route::get('/', 'ChallanController@report');
            Route::get('get_challan_data', 'ChallanController@get_challan_data');
        });
        // gate in/out
        Route::get('/gate-in-out', 'ChallanController@washGateInOut');
        Route::get('/gate-in-out-list', 'ChallanController@gateInOutList');
        Route::post('/gate-in-out-challan', 'ChallanController@gateInOutChallan');
        // po processed
        Route::post('/po-size-qty-update', 'ChallanController@sizeQtyUpdate');
    });
    Route::group(['prefix' => 'newchallan', 'namespace' => 'Production\Challan'], function () {
        Route::get('get-finishing-lines', 'ChallanController@getFinishingLines');
        Route::get('get-po-details', 'ChallanController@getPoDetails');
        Route::get('get-buyer-po-details', 'ChallanController@buyerPoDetails');
        Route::get('get-buyer-details', 'ChallanController@getBuyer');
        Route::post('finishing/store', 'ChallanController@createFinishingChallan');

        Route::post('get-new-challan-no', 'NewChallanController@getChallanNo');
        Route::get('dispatch/{id}', 'NewChallanController@challanDispatch');
        Route::get('wash-production', 'NewChallanController@wash_production');
        Route::post('wash-production-update', 'NewChallanController@wash_production_update');
        Route::get('challan-tracking/{unit}/{date}', 'NewChallanController@challan_tracking');

        Route::get('wash-transfer-po-list/{unit_id}', 'NewChallanController@wash_trasnsfer_po_list');
        Route::get('garments-po-list', 'NewChallanController@garments_po_list');
        Route::resource('list', NewChallanController::class);
        Route::get('downloadpdf/{id}', 'NewChallanController@challan_pdf_download');
        Route::get('challan_list','NewChallanController@dataTable');
        Route::get('getPoOrder/{unit_id}/{buyer_id}', 'NewChallanController@getPoOrder');
        Route::get('getCatItem', 'NewChallanController@getCatItem');
        Route::get('getTransport/{unit_id}/{date}', 'NewChallanController@getTransport');
        Route::get('getTransportSl/{unit_id}/{date}/{transport_name}', 'NewChallanController@getTransportSl');
        Route::get('truck_receive', 'NewChallanController@truckReceiveList');
        Route::post('truck_receive_apporve', 'NewChallanController@truckReceiveApporve');
        Route::post('accessories-data', 'NewChallanController@accessories_data');
        Route::post('purchase-goods', 'NewChallanController@purchaseGoods');
        Route::get('buyer-order-list/{b_id}', 'NewChallanController@buyer_order_list');
        Route::get('buyer-po-list', 'NewChallanController@buyer_po_list');
        Route::get('order-information/{order_id}', 'NewChallanController@order_information');
        Route::get('challan-list/{material_type}', 'NewChallanController@challan_list');
        Route::get('challan-information', 'NewChallanController@challan_information');
        Route::get('challan-information/{id}', 'NewChallanController@challan_information');
        Route::group(['prefix' => 'report'], function () {
            Route::get('/', 'NewChallanController@report');
            Route::get('get_challan_data', 'NewChallanController@get_challan_data');
        });


    });

    // Route::resource('wash-sample-po', 'WashSamplePOController');


    Route::resource('wash-balance', 'ProductionTracking\WashBalanceController');
    Route::get('wash-balance-data', 'ProductionTracking\WashBalanceController@dataTable');
    Route::post('wash-balance-po-list', 'ProductionTracking\WashBalanceController@poList');
    /*
    *--------------------------------------------------------------
    * Setup
    *--------------------------------------------------------------
    */
    Route::group(['prefix' => 'setup', 'namespace' => 'ProductionTracking\Setup'], function () {
         //Cutting Size
         Route::resource('cutting_size','CuttingSizeController');
         //Shade Shrinkage
         Route::resource('shade_shrinkage','ShadeShrinkageController');
         Route::post('shade_shrinkage_filter', 'ShadeShrinkageController@filter');
         //Cutting Percentage
         Route::resource('cutting_percentage','CuttingPercentageController');
         Route::resource('size_category','SizeCategoryController');
    });

    // cutting requisition
    Route::group(['prefix' => 'raw-material', 'namespace' => 'Production'], function(){
        Route::resource('requisitions', 'RequisitionsController');
        Route::get('requisitions/list', 'RequisitionsController@index');
        Route::get('foc-requisitions/create', 'RequisitionsController@focCreate');
        Route::get('foc-requisitions/list', 'RequisitionsController@indexList');
        // cpm 
        Route::get('cpm-info', 'RequisitionsController@cmpInfo');
    });
    // pi review
    Route::get('review-pi-list', 'Merch\ProformaInvoice\ProformaInvoiceController@piReview');


});
