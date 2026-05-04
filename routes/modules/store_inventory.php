<?php

use App\Http\Controllers\StoreInventory\PiForwardingController;
use Illuminate\Support\Facades\Route;

Route::get('store_inventory/pi/view/{pi_id}', 'Merch\ProformaInvoice\ProformaInvoiceController@pIReport');
Route::get('store_inventory/checking-info', 'Merch\ProformaInvoice\ProformaInvoiceController@showList');
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::post('dispatch-email-roll-info', 'RollUpdateController@dispatchEmailRollInfo');

    Route::post('set-warehouse-to-gate-in/{gateIn}', 'FabricInitialInventoryController@setWarehosueToGateIn');

    Route::get('get-headcut-roll-details', 'Reports\ReportBuilderController@getHeadcutRollDetails');
    Route::get('get-issued-roll-details', 'Reports\ReportBuilderController@getIssuedRollDetails');
    
    Route::put('set-bulk-headcut-target', 'Reports\ReportBuilderController@setBulkHeadcutTarget');

    Route::put('set-headcut-target-remarks', 'Reports\ReportBuilderController@setHeadcutTragetRemarks');

    Route::post('update-gsm-on-pi', 'FabricInitialInventoryController@updateGsmOnPi');
    Route::post('update-cw-on-pi', 'FabricInitialInventoryController@updateCwOnPi');
    Route::get('/', 'DashboardController@index');
    Route::get('/attributes', 'DashboardController@attributes');

    Route::get('/thread-stock', 'ThreadStockDataController@index');
    Route::get('/thread-stock-report', 'ThreadStockDataController@reportData');
    Route::post('/thread-stock-update', 'ThreadStockDataController@update');
    Route::get('/thread-stock-report/booking-info/{id}', 'ThreadStockDataController@bookingInfo');
    // Route::get('/download-thread-stock-data-format', 'ThreadStockDataController@downloadExcelFormat');

    Route::post('article-list', 'Reports\ReportBuilderController@articleList');
    Route::post('color-list', 'Reports\ReportBuilderController@colorList');
    //Transfer Inventory
    Route::resource('transfer-inventory-accessories', 'TransferInventoryAccessoriesController');
    Route::get('transfer-inventory-accessories-data', 'TransferInventoryAccessoriesController@dataTable');
    Route::get('transfer-inventory-accessories-user-unit-permission', 'TransferInventoryAccessoriesController@userUnitPermission');

    Route::resource('transfer-inventory', 'TransferInventoryController');
    Route::get('transfer-inventory-attributes', 'TransferInventoryController@attributes');
    Route::get('transfer-inventory-data', 'TransferInventoryController@dataTable');
    Route::post('challan-list', 'TransferInventoryController@challan_list');
    Route::get('roll-list/get_rolls', 'TransferInventoryController@getRolls');
    Route::get('roll-list/{gi_id}', 'TransferInventoryController@roll_list');
    Route::get('raw-material-transfer-list', 'TransferInventoryController@rawMaterialTransferList');
    Route::get('gsl-fabric-return-challan-data/{id}', 'TransferInventoryController@gslFabricReturnData');
    Route::post('gsl-fabric-return-challan-data-update', 'TransferInventoryController@gslFabricReturnDataUpdate');


    // STORE CHALLAN RECEIVE / REJECT
    Route::patch('receive-store-challan/{challan}', 'TransferInventoryController@challanReceiveAction');
    Route::patch('reject-store-challan/{challan}', 'TransferInventoryController@challanRejectAction');

    Route::get('challan-rolls/{challan}', 'TransferInventoryController@challanRolls');

    //GSL Challan
    Route::resource('gsl-challan', 'GSLChallanController');
    Route::get('gsl-challan-attributes', 'GSLChallanController@attributes');
    Route::get('gsl-challan-data', 'GSLChallanController@dataTable');
    Route::post('gsl-challan-roll-list', 'GSLChallanController@rollList');
    Route::post('gsl-challan-challan-status-update', 'GSLChallanController@approveStatusUpdate');
    Route::get('gsl-challan-order-list', 'GSLChallanController@orderList');

    //GSL Challan Receive
    Route::resource('gsl-challan-receive', 'GSLChallanReceiveController');
    Route::get('gsl-challan-receive-data', 'GSLChallanReceiveController@dataTable');

    //Store Wash Challan
    Route::resource('wash-challan', 'StoreWashChallanController');
    Route::get('wash-challan-data', 'StoreWashChallanController@dataTable');
    Route::get('wash-challan-roll-list/{gi_id}', 'StoreWashChallanController@roll_list');

    //Internal Roll Transfer
    Route::get('internal-roll-transfer', 'RollTransferController@index');
    Route::post('internal-roll-transfer-store', 'RollTransferController@store');
    Route::get('internal-transfer-roll-list/{id}', 'RollTransferController@rollList');


    //Reports
    Route::group(['prefix' => 'reports', 'namespace' => 'Reports'], function () {
        Route::get('builder', 'ReportBuilderController@index');
        Route::get('builder-attributes', 'ReportBuilderController@attributes');
        Route::get('builder/data', 'ReportBuilderController@report_data');
        Route::post('four-point-inspection/pass-this-challan', 'ReportBuilderController@passThisChallan');
        Route::post('store_receive_pi_goods', 'ReportBuilderController@store_receive_pi_goods');

        Route::get('get-color-by-challan', 'ReportBuilderController@getColorByChallan');
        Route::get('get-article-by-color-challan', 'ReportBuilderController@getArtByClrChallan');

        Route::patch('four-point-inspection/mark-as-binable', 'ReportBuilderController@markAsBinable');
        Route::post('roll-informations', 'ReportBuilderController@rollInformations');

        Route::get('get-roll-informations', 'ReportBuilderController@getRollInformations');
    });

    // search
    Route::get('get-roll/{id}', 'Inspection\FabricInspectionController@getRoll');

    Route::group(['prefix' => 'pi_forwarding_list'], function () {
        Route::resource('/', PiForwardingController::class);
        Route::post('/return_to_merch', 'PiForwardingController@returnToMerch');
        Route::post('/sent_to_commercial', 'PiForwardingController@sentToCommercial');

        Route::patch('/back-to-merchendiser/{pi}', [PiForwardingController::class, 'backToMerchendiser']);
    });

    Route::group(['prefix' => 'direct_gate_in'], function () {
        Route::resource('/', DirectGateInController::class);
        Route::get('/list', 'DirectGateInController@list');
        Route::get('/{id}/edit', 'DirectGateInController@edit');
        Route::get('/show/{id}', 'DirectGateInController@show');
        Route::post('/update/{id}', 'DirectGateInController@update');
        Route::get('/get_supplier_wise_pi', 'DirectGateInController@getSupplierWisePiData');
        Route::get('/get_supplier_wise_booking_pi', 'DirectGateInController@supplierBookingPiData');
        Route::get('/get_item_wise_pi_data/{pi_id}', 'DirectGateInController@getItemWisePiData');
    });

    Route::group(['prefix' => 'gate_in'], function () {
        Route::get('download-details', 'GateInController@downloadDetails')->middleware('verify_same_origin');
        /*Route::get('/', function (){
            return view('store_inventory.index');
        });*/
        Route::resource('/', GateInController::class);
        Route::get('/list-data', 'GateInController@listData');
        Route::get('/gate-in-export-csv', 'GateInController@exportCsv');
        Route::get('/gate-in-export-excel', 'GateInController@exportExcel');
        Route::get('/gate-in-export-pdf', 'GateInController@exportPdf');
        Route::get('/gate-in-export-print', 'GateInController@exportPrint');
        Route::get('/search_already_gate_in_info', 'GateInController@searchAlreadyGateInInfo');

        Route::get('/slip_data/{master_id}', 'GateInController@slip_data');
        Route::put('/{id}', 'GateInController@update');
        Route::get('/list', 'GateInController@list');
    });

    // TRANSFER RECEIVES
    Route::get('/transfer-receives', 'TransferReceiveController@index');
    Route::get('/transfer-receives/list', 'TransferReceiveController@listData');
    Route::get('/transfer-receives/export-csv', 'TransferReceiveController@exportCsv');
    Route::get('/transfer-receives/export-excel', 'TransferReceiveController@exportExcel');
    Route::get('/transfer-receives/export-pdf', 'TransferReceiveController@exportPdf');
    Route::get('/transfer-receives/export-print', 'TransferReceiveController@exportPrint');
    // Route::get('/transfer-receives/download-details', 'GateInController@downloadDetails')->middleware('verify_same_origin');
    Route::put('/transfer-receives/{id}/receive', 'TransferReceiveController@receive');

    Route::group(['prefix' => 'challan_received'], function () {
        Route::resource('/', ChallanReceivedController::class);
        Route::get('/list', 'ChallanReceivedController@list');

        Route::get('/export-CSV', 'ChallanReceivedController@exportCSV');
        Route::get('/export-Excel', 'ChallanReceivedController@exportExcel');
        Route::get('/export-PDF', 'ChallanReceivedController@exportPDF');
        Route::get('/export-Print', 'ChallanReceivedController@exportPrint');
    });
    //Initial Inventory Fabric
    // Route::get('initial-inventory-fabric','FabricInitialInventoryController@index');
    Route::get('initial-inventory-fabric', function () {
        return view('store_inventory.index');
    });
    Route::get('initial-inventory-fabric-attributes', 'FabricInitialInventoryController@fabAttributes');
    Route::post('back-to-the-draft-mode', 'FabricInitialInventoryController@packingDraft');
    Route::get('initial-inventory-fabric-list', 'FabricInitialInventoryController@list');
    Route::get('initial-inventory-fabric-gate-in-data/{id}', 'FabricInitialInventoryController@gate_in_data');
    Route::post('initial-inventory-fabric-packing-data-store', 'FabricInitialInventoryController@packingDataStore');
    Route::post('initial-inventory-fabric-head-cut-update', 'FabricInitialInventoryController@head_cut_roll_data_update');
    Route::get('initial-inventory-fabric-package-roll-list/{id}', 'FabricInitialInventoryController@package_roll_list');
    Route::get('initial-inventory-fabric-head-cut-excel/{gi_id}/{clr_id}', 'FabricInitialInventoryController@export_head_cut');
    Route::get('initial-inventory-fabric-head-cut-excel-with-gate-in-code/{gateInCode}', 'FabricInitialInventoryController@export_head_cut_with_gate_in_code');
    Route::post('initial-inventory-fabric-color-list', 'FabricInitialInventoryController@color_list');
    Route::patch('save-bin-to-rolls', 'FabricInitialInventoryController@saveBinToRolls');
    Route::patch('set-dispo-no/{fc}', 'FabricInitialInventoryController@setDispoNo');
    Route::get('fabric-grn/{id}', 'FabricInitialInventoryController@fabric_grn');

    Route::group(['prefix' => 'initial_inventory','name' => 'initial.inventory'], function () {
        Route::get('/acc-po-search', 'AccessoriesController@acc_po_search');
        // Route::get('/po-search', 'InitialInventoryController@getPoList');
        Route::get('/initial-inventory-accessories-attributes', 'InitialInventoryController@accessAttributes');
        Route::get('/export-csv', 'InitialInventoryController@exportCsv');
        Route::get('/export-excel', 'InitialInventoryController@exportExcel');
        Route::get('/pdf', 'InitialInventoryController@pdf');
        Route::get('/print', 'InitialInventoryController@printInitialInventory');
        Route::get('/list', 'InitialInventoryController@list'); // Accessories route
        Route::get('/get_pi_info/{gate_id}', 'InitialInventoryController@get_pi_info');
        Route::get('/get_pi_item_data', 'InitialInventoryController@get_pi_item_data');
        Route::delete('/delete-acc-item', 'InitialInventoryController@deleteAccItem');
        Route::delete('/delete-size-row', 'InitialInventoryController@deleteAccsSizeItem');
        Route::get('/get_roll_info/{gate_id}', 'InitialInventoryController@get_roll_info');
        Route::get('/get_acc_info/{gate_id}', 'InitialInventoryController@get_acc_info');
        Route::post('/package_store', 'InitialInventoryController@package_store');
        Route::post('/manual_package_store', 'InitialInventoryController@manual_package_store');
        Route::post('/manual_package_update', 'InitialInventoryController@manual_package_update');
        Route::post('/roll_store', 'InitialInventoryController@roll_store');
        Route::post('/transfer_data_save', 'InitialInventoryController@transfer_data_save');
        Route::post('/transfer_data_next', 'InitialInventoryController@transfer_data_next');
        Route::post('/package_roll_draft', 'InitialInventoryController@package_roll_draft');
        Route::post('/package_roll_store', 'InitialInventoryController@package_roll_store');
        Route::post('/head_cut_roll_data_update', 'InitialInventoryController@head_cut_roll_data_update');
        Route::post('/update_barcode_status', 'InitialInventoryController@update_barcode_status');
        Route::get('/package_roll_list/{gi_id}', 'InitialInventoryController@package_roll_list');
        Route::get('/manual_package_data/{gi_id}', 'InitialInventoryController@manual_package_data');
        Route::delete('/roll_delete/{id}', 'InitialInventoryController@roll_delete');
        Route::get('/store_grn_data/{id}', 'InitialInventoryController@store_grn_data');
        Route::get('/color-list', 'InitialInventoryController@color_list');
        Route::get('/return-to-draft-stage/{id}', 'InitialInventoryController@returnToDraftStage');
        Route::get('/head-cut/export/excel/{gi_id}/{clr_id}', 'InitialInventoryController@export_head_cut');
        Route::resource('/', InitialInventoryController::class)->parameters(['' => 'initial_inventory'])->names('');
    });
    Route::group(['prefix' => 'proforma_invoice'], function () {
        Route::get('/', 'PiForwardingController@showList');
        Route::get('/attributes', 'PiForwardingController@attributes');
    });
    /* inspection */
    Route::group(['prefix' => 'inspection', 'namespace' => 'Inspection'], function () {
        Route::get('rolls-for-cutting', 'RollsForCuttingController@index');

        Route::group(['middleware' => ['can:Shade Shrinkage'], 'prefix' => 'shade-shrinkages'], function () {
            /** Shade Shrinkage */
            Route::get('/challan-invoice-seach', 'ShadeShrinkageController@challanSearch');
            Route::post('/save-as-file', 'ShadeShrinkageController@saveAsFile');
            Route::post('/encrypted-payload', 'ShadeShrinkageController@encryptedPayload');
            Route::get('/list', 'ShadeShrinkageController@list');
            Route::post('/save-shade-shrinkage', 'ShadeShrinkageController@saveShadeShrinkage');
            Route::get('/get-colors-by-challans', 'ShadeShrinkageController@getColorsByChallans');
            Route::get('/download', 'ShadeShrinkageController@downloadExcel')->name('shade-shrinkage-excel');
            Route::get('/download/{hash}', 'ShadeShrinkageController@download')->name('shade-shirnkage-download');
            Route::resource('/', 'ShadeShrinkageController', ['except' => ['show']]);
            Route::post('/create', 'ShadeShrinkageController@create');
        });

        /* fabric inspection */
        Route::resource('/fabric-inspection', 'FabricInspectionController');
        Route::get('/fabric-inspection-attributes', 'FabricInspectionController@attributes');
        Route::get('/fabric-inspection-data', 'FabricInspectionController@dataTable');
        Route::get('/fabric-inspection-new', 'FabricInspectionController@new');
        Route::get('/shrinkage-group-data', 'FabricInspectionController@shrinkageGroupData');
        Route::get('/shrinkage-group', 'FabricInspectionController@shrinkageGroup');
        Route::get('/fabric-inspection-entry', 'FabricInspectionController@inspectionEntry');
        Route::get('/fabric-inspection-group-entry', 'FabricInspectionController@inspectionGroupEntry');
        Route::get('/fabric-inspection-excel', 'FabricInspectionController@inspectionExcel');
        Route::get('/fabric-inspection-excel-by-grp', 'FabricInspectionController@inspectionExcelByGrp');
        Route::post('/fabric-inspection-bulk-store', 'FabricInspectionController@inspectionBulkStore');
        Route::post('/fabric-inspection-bulk-store-by-grp', 'FabricInspectionController@inspectionBulkStoreByGrp');
        Route::post('/fabric-inspection-additional-info-update', 'FabricInspectionController@additional_info_update');
        Route::post('/fabric-inspection-additional-info-update-by-grp', 'FabricInspectionController@additional_info_update_by_grp');
        Route::get('/fabric-inspection-additional-info-get', 'FabricInspectionController@additional_info_get');
        Route::get('/fabric-inspection-additional-info-get-by-grp', 'FabricInspectionController@additional_info_get_by_grp');
        Route::patch('fabric-inspection-style-update/{id}', 'FabricInspectionController@styleUpdate');

        Route::get('/fabric-inspection-create/{id}', 'FabricInspectionController@insCreate');
        Route::get('/fabric-inspection-list', 'FabricInspectionController@list');
        Route::get('/fabric-inspection-roll', 'FabricInspectionController@rollList');
        Route::get('/export-csv-fabric-inspection-roll', 'FabricInspectionController@exportCsvrollList');
        Route::get('/export-excel-fabric-inspection-roll', 'FabricInspectionController@exportExcelrollList');
        Route::get('/export-pdf-fabric-inspection-roll', 'FabricInspectionController@exportPDFrollList');
        Route::get('/export-print-fabric-inspection-roll', 'FabricInspectionController@exportPrintrollList');

        /* Start :: Four Point Inspection */
        // Route::get('four-point-inspection', 'FourPointInspectionController@index');
        Route::get('four-point-inspection', function () {
            return view('store_inventory.index');
        });
        Route::get('four-point-inspection-table-data', 'FourPointInspectionController@list');
        Route::get('four-point-inspection/fabric-roll/{barcode}', 'FourPointInspectionController@fabric_roll_data');
        Route::post('four-point-inspection/store', 'FourPointInspectionController@store');
        Route::post('four-point-inspection-comment-update', 'FourPointInspectionController@commentUpdate');
        /* End :: Four Point Inspection */

        /* Start :: AQL 1.5 Normal Inspection */
        Route::get('aql-one-point-five-inspection', 'OnePointFiveInspectionController@index');
        Route::get('aql-one-point-five-inspection-table-data', 'OnePointFiveInspectionController@list');
        Route::get('aql-one-point-five-inspection/{barcode}', 'OnePointFiveInspectionController@inspection_data');
        Route::patch('aql-one-point-five-inspection/{summary}/update-inspection-date', 'OnePointFiveInspectionController@updateInspectionDate');
        Route::post('aql-one-point-five-inspection/store', 'OnePointFiveInspectionController@store');
        Route::post('aql-one-point-five-inspection-barcode-status', 'OnePointFiveInspectionController@barcode_update');
        /* End :: AQL 1.5 Normal Inspection */

        /* Start :: AQL 10% Inspection */
        Route::get('non-countable-inspection', 'NonCountableInspectionController@index');
        Route::get('non-countable-inspection-table-data', 'NonCountableInspectionController@list');
        Route::get('non-countable-inspection/{barcode}', 'NonCountableInspectionController@inspection_data');
        Route::patch('non-countable-inspection/{summary}/update-inspection-date', 'NonCountableInspectionController@updateInspectionDate');
        Route::post('non-countable-inspection/store', 'NonCountableInspectionController@store');
        /* End :: AQL 10% Inspection */

        /* Start :: Fabric Defect Instruction Point */
        Route::get('fabric-defect-instruction-point', 'FabricDefectInstructionPointController@index');
        Route::get('fabric-defect-instruction-point-table-data', 'FabricDefectInstructionPointController@list');
        // Route::get('fabric-defect-instruction-point/{barcode}', 'FabricDefectInstructionPointController@inspection_data');
        Route::get('fabric-defect-instruction-point-by-challan', 'FabricDefectInstructionPointController@inspection_data');
        Route::post('fabric-defect-instruction-point/store', 'FabricDefectInstructionPointController@store');
        /* End :: Fabric Defect Instruction Point */

        /* Start :: Fabric Inspection Subsidiary */
        Route::get('fabric-inspection-subsidiary', 'FarbricInspectionSubsidiaryController@index');
        Route::get('fabric-inspection-subsidiary-table-data', 'FarbricInspectionSubsidiaryController@list');
        //  Route::get('fabric-inspection-subsidiary/{barcode}', 'FarbricInspectionSubsidiaryController@inspection_data');
        Route::get('fabric-inspection-subsidiary-by-challan', 'FarbricInspectionSubsidiaryController@inspection_data');
        Route::post('fabric-inspection-subsidiary/store', 'FarbricInspectionSubsidiaryController@store');
        /* End :: Fabric Inspection Subsidiary */

        /* Start :: Fabric Weight Record */
        Route::get('fabric-weight-record', 'FarbricWeightRecordController@index');
        Route::get('fabric-weight-record-table-data', 'FarbricWeightRecordController@list');
        // Route::get('fabric-weight-record/{barcode}', 'FarbricWeightRecordController@inspection_data');
        Route::get('fabric-weight-record-by-challan', 'FarbricWeightRecordController@inspection_data');
        Route::post('fabric-weight-record/store', 'FarbricWeightRecordController@store');
        /* End :: Fabric Weight Record */
    });

    Route::group(['prefix' => 'bin_card'], function () {
        Route::get('/', 'BinCardInventoryController@index');
        Route::get('/get_bins', 'BinCardInventoryController@getBins');
        Route::get('/records', 'BinCardInventoryController@records');
        Route::get('/get_bin_card', 'BinCardInventoryController@getBinCard');
        Route::get('/get_bin_card_excel', 'BinCardInventoryController@downloadBinCard');
        Route::post('/set_warehouse_n_bin', 'BinCardInventoryController@setWarehouseNBin');
    });

    Route::group(['prefix' => 'final_inventory'], function () {
        Route::resource('/fabric', FinalInventoryController::class);
        Route::get('/fabric_final_inventory-roll', 'FinalInventoryController@rollList');
        Route::get('/export-csv', 'FinalInventoryController@exportCSV');
        Route::get('/export-excel', 'FinalInventoryController@exportExcel');
        Route::get('/export-pdf', 'FinalInventoryController@exportPDF');
        Route::get('/export-print', 'FinalInventoryController@exportPrint');

        Route::get('/fabric_get_ware_house_list', 'FinalInventoryController@getWareHouse');
        Route::get('/fabric_get_bin_list_id_wise/{warehouse_id}', 'FinalInventoryController@getBinListIdWise');
        Route::get('/fabric_get_bin_list', 'FinalInventoryController@getBinList');
        Route::get('/fabric_get_warehouse_id_bin_wise/{bin_id}', 'FinalInventoryController@getWareHouseBinWise');

        Route::resource('/accessories', AccessoriesController::class);
        Route::get('/accessories-datatable', 'AccessoriesController@dataTable');
        Route::get('/accessories-library-data', 'AccessoriesController@libraryList');
        Route::get('/accessories_final_inventory-roll', 'AccessoriesController@rollList');
        // bin inventory
        Route::get('/bin_inventory', 'FinalInventoryController@binIndex');
        Route::post('/bin_inventory_store', 'FinalInventoryController@binStore');

        Route::get('/get_article_n_gate_in_data', 'FinalInventoryController@getArticleNGateInData');
    });

    // store raw-material requisition/review/issue
    Route::group(['prefix' => 'raw-material'], function () {
        Route::get('/requisition-create', 'RequisitionController@requisitionCreate');
        Route::get('/requisition-review', 'RequisitionController@requisitionReview');
        Route::post('/requisition-store', 'RequisitionController@requisitionStore');
        Route::post('/requisition-review-update', 'RequisitionController@requisitionUpdate');

        // issue
        Route::get('/issue-pending/{id}', 'RequisitionController@issuePending');
        Route::post('/issue-store', 'StoreIssueController@issueRawMaterial');
        // issue pending group data
        Route::post('/issue-pending-group-data', 'RequisitionController@issuePendingGrp');
        Route::post('/issue-pending-group-filter', 'RequisitionController@issuePendingFilter');
    });

    Route::group(['prefix' => 'requisition'], function () {
        Route::get('/requisition-pending', 'RequisitionPendingController@index');
        Route::resource('/requisition-operation', RequisitionController::class);
        Route::get('/requisition-operation-slip-download/{id}', 'RequisitionController@downloadSlip');
        Route::post('/update-delivery-status', 'RequisitionController@deliveryStatusChange');
        Route::get('/filter_data', 'RequisitionController@filterData');
        Route::get('/stock-item-list', 'RequisitionController@orderStockItemList');
        Route::get('requisition-list', 'RequisitionController@list');
        Route::resource('/relaxation', 'FabricRelaxationController');
        Route::get('relaxation-issue', 'FabricRelaxationController@issueIndex');
        Route::get('relaxation-issue-list-data', 'FabricRelaxationController@issueList');
        Route::post('relaxation-issue', 'FabricRelaxationController@issueStore');
        Route::get('relaxation-list-data', 'FabricRelaxationController@list');
        Route::get('order-wise-colors/{unit_id}/{order_id}', 'FabricRelaxationController@orderWiseColorList');
        Route::get('relaxation-roll-list', 'FabricRelaxationController@relaxationRollList');
        Route::get('cut-plan-list', 'FabricRelaxationController@cutPlanList');
        // sub store requisition
        Route::post('/sub-store/get-available-lines', 'SubStoreRequisitionController@getAvailableLines');
        Route::post('/sub-store/get-requisitionables', 'SubStoreRequisitionController@getRequisitionables');
        Route::post('/sub-store/save-issue', 'SubStoreRequisitionController@saveIssue');
        Route::post('/sub-store/get-other-order-item-info', 'SubStoreRequisitionController@getOtherInfo');
        Route::apiResource('/sub-store', SubStoreRequisitionController::class, ['except' => ['show', 'update', 'destroy']]);

        // sub store requisition history
        Route::get('/sub-store-requisition-history', 'SubStoreRequisitionController@history');
        Route::post('/sub-store-requisition-history', 'SubStoreRequisitionController@xhrHistory');
    });

    Route::get('requisition-approval-list', 'RequisitionController@approvalList');
    Route::get('requisition-approval/{id}', 'RequisitionController@approval');
    Route::get('requisition-approved-list', 'RequisitionController@approvedList');

    Route::get('requisition-approval-data', 'RequisitionController@approvalListData');
    Route::get('requisition-approved-data', 'RequisitionController@approvedListData');
    Route::get('requisition-store-data', 'RequisitionController@storeRequisitionList');

    Route::group(['prefix' => 'warehouse_inventory'], function () {
        Route::resource('/', WarehouseInventoryController::class);
        Route::get('/list', 'WarehouseInventoryController@list');
        Route::get('/report/{type}', 'WarehouseInventoryController@downloadFile');
    });

    // Route::get('wash-color-assign', 'WashColorAssignController@index');
    Route::get('wash-color-assign', function () {
        return view('store_inventory.index');
    });
    Route::get('wash-color-roll', 'WashColorAssignController@roll');
    Route::post('wash-color-roll-filter', 'WashColorAssignController@rollFilter');
    Route::post('wash-color-update', 'WashColorAssignController@update');
    Route::post('fabric-wash-challan-generate', 'WashColorAssignController@update');

    Route::group(['middleware' => ['can:Roll Update']], function () {
        Route::resource('roll-update', RollUpdateController::class)->only(['index', 'store']);
    });

    Route::get('roll-update-attributes', 'RollUpdateController@attributes');

    Route::group(['middleware' => ['can:Roll Unbin']], function () {
        Route::resource('roll-unbin', RollUnbinController::class)->only(['index', 'store']);
    });
    Route::get('roll-lookup', 'RollUnbinController@rollLookUp');

    Route::group(['middleware' => ['can:Order Wise Req. Iss Rolls']], function () {
        Route::resource('owrni-rolls', RollReqIssController::class)->only(['index', 'show']);
    });

    Route::group(['middleware' => ['can:Claim Roll View']], function () {
        Route::resource('claimed-rolls', FabricClaimedRollController::class)->only(['index']);
    });
    Route::group(['middleware' => ['can:Claim Roll Return']], function () {
        Route::patch('claimed-rolls/{roll}/return', 'FabricClaimedRollController@reutrnFromClaim');
    });

    Route::group(['middleware' => ['can:Delete Roll View']], function () {
        Route::resource('deleted-rolls', FabricDeletedRollController::class)->only(['index']);
    });

    Route::group(['middleware' => ['can:Delete Roll Return']], function () {
        Route::patch('deleted-rolls/{roll}/return', 'FabricDeletedRollController@reutrnFromDelete');
    });

    Route::group(['middleware' => ['can:Roll back From Manual Issue']], function () {
        Route::resource('rollback-from-manual-issue', RollbackFromManualIssueController::class)->only(['index', 'store']);
    });

    Route::get('get-roll-details', 'RollUpdateController@rollDetails');
    Route::post('save-checked-rolls', 'RollUpdateController@saveCheckedRolls');
    Route::post('save-unchecked-rolls', 'RollUpdateController@saveUncheckedRolls');
    Route::get('challan-invoice-seach', 'RollUpdateController@challanSearch');
    Route::get('challan-roll-info', 'RollUpdateController@challanRolls');
    Route::post('challan-filter-roll-info', 'RollUpdateController@filterRolls');
    Route::post('challan-roll-update', 'RollUpdateController@updateRolls');
    Route::post('challan-roll-approved', 'RollUpdateController@approvedRolls');
    Route::get('challan-roll-excel', 'RollUpdateController@rollsExcel');
    Route::post('challan-roll-excel', 'RollUpdateController@rollsExcel');

    Route::get('erp-stock', 'StockController@eprStock');
    Route::get('erp-inventory-stock', 'StockController@eprInventoryStock');
    Route::post('erp-inventory-stock', 'StockController@eprInventoryStock');
    Route::get('xhr-get-erp-stock-items', 'StockController@erpStockItems');

    Route::get('inventory-transaction', 'StockController@getInventoryTransaction');
    Route::get('xhr-inventory-transaction', 'StockController@postInventoryTransaction');
    Route::post('xhr-inventory-transaction', 'StockController@postInventoryTransaction');
    Route::get('get-erp-stock-items', 'StockController@getErpStockItems');

    Route::get('stock-booking-transaction', 'StockController@getStockBookingTransaction');
    Route::get('stock-booking-transaction-data', 'StockController@getStockBookingTransactionData');

    // Stock
    Route::get('stock', 'StockController@index');
    Route::get('stock_qty_list', 'StockController@stockQty');
    Route::get('stock_data_list', 'StockController@dataTable');

    // Route::get('gate-in-to-inventory', 'GateIn2InventoryController@index');
    Route::get('gate-in-to-inventory', function () {
        return view('store_inventory.index');
    });
    Route::get('stock-check-report', function () {
        return view('store_inventory.index');
    });
    Route::get('stock-check-report-data', 'GateIn2InventoryController@stockCheckData');
    Route::get('get-warehouse-n-bins', 'GateIn2InventoryController@getWarehouseNBins');
    Route::get('gate-in-to-inventory-attributes', 'GateIn2InventoryController@attributes');
    Route::get('gate-in-to-inventory-items', 'GateIn2InventoryController@items');
    Route::get('get-acc-details', 'GateIn2InventoryController@accDetails');
    Route::post('move-acc-inv-to-stock', 'GateIn2InventoryController@accMoveToStock');
    // Route::get('gate-in-to-inventory-report', 'GateIn2InventoryController@getReportOptimized');
    Route::get('gate-in-to-inventory-report', function () {
        $category = request()->query('category');

        if ($category == 1) {
            return app()->call('App\Http\Controllers\StoreInventory\GateIn2InventoryController@getReportOptimized');
        } elseif ($category == 2) {
            // return app()->call('App\Http\Controllers\StoreInventory\GateIn2InventoryController@getReport');
            return app()->call('App\Http\Controllers\StoreInventory\GateIn2InventoryController@getAccessoriesReportOptimized');
        } else {
            abort(404, 'Invalid category');
        }
    });

    Route::get('gate-in-to-inventory-stocks-report', 'GateIn2InventoryController@getStocksReport');

    Route::get('fix-order-stock', 'GateIn2InventoryController@fixNow');
    Route::post('fix-order-stock', 'GateIn2InventoryController@postFixNow');

    Route::post('order-change', 'GateIn2InventoryController@orderChange');

    Route::get('open-time-line', 'GateIn2InventoryController@openTimeLine');
    Route::get('details-from-inspection', 'GateIn2InventoryController@detailsFromInspection');
    Route::post('claim-rolls', 'GateIn2InventoryController@claimRolls');
    Route::post('delete-rolls', 'GateIn2InventoryController@deleteRolls');

    Route::post('mark-as-reject', 'GateIn2InventoryController@markAsReject');
    Route::post('mark-as-liability', 'GateIn2InventoryController@markAsLiability');

    Route::group(['middleware' => ['can:Fabric Transfer From Inprocess']], function () {
        Route::post('transfer-from-gate-in-to-inventory', 'GateIn2InventoryController@transferFromGateInToInventory');
    });

    Route::get('inspection-entry-from-gate-in-to-inventory', 'GateIn2InventoryController@inspectionEntry');
    Route::get('transfer-to-bin-without-stock', 'GateIn2InventoryController@transferToBinWithoutStock');

    // roll wise
    Route::get('ord-clr-wise-roll-info', 'GateIn2InventoryController@ordClrRoll');
    Route::get('order-wise-roll-info', 'GateIn2InventoryController@ordRoll');
    Route::post('order-wise-roll-info', 'GateIn2InventoryController@ordRoll');
    Route::post('order-wise-roll-update', 'GateIn2InventoryController@ordRollUpdate');
    Route::patch('sync-total', 'GateIn2InventoryController@syncTotal');
    Route::patch('sync-total-test', 'GateIn2InventoryController@syncTotalTest');

    Route::post('move-to-inprocess', 'GateIn2InventoryController@moveToInprocess');

    Route::post('return-from-relaxation', 'GateIn2InventoryController@returnFromRelaxation');

    // disposal
    Route::get('order-disposal-list', 'GateIn2InventoryController@getOrdDisposal');
    Route::post('order-disposal-save', 'GateIn2InventoryController@saveOrdDisposal');

    Route::get('gate-fabric-summary-details', 'GateIn2InventoryController@getFabricSummaryDetails');
    Route::get('gate-fabric-summary-details-as-roll', 'GateIn2InventoryController@getFabricSummaryDetailsAsRoll');

    Route::get('get-information-for-merchendiser-action', 'GateIn2InventoryController@getInformationForMerchendiserAction');
    Route::get('merch-roll-moves', 'GateIn2InventoryController@merchRollMoves');

    Route::get('get-non-qc-rolls', 'GateIn2InventoryController@getNonQcRolls');

    //setup
    Route::group(['prefix' => 'setup'], function () {
        Route::resource('/defect_point', 'Setup\DefectPointController');
        Route::get('/defect_point_list', 'Setup\DefectPointController@list');

        Route::resource('/warehouse', 'Setup\WarehouseController');
        Route::get('/warehouse_list', 'Setup\WarehouseController@list');

        Route::resource('/bin', 'Setup\BinController');
        Route::get('/bin_list', 'Setup\BinController@list');

        Route::resource('/accessories_check_point', 'Setup\AccessoriesCheckPointController');
        Route::get('/accessories_check_point_list', 'Setup\AccessoriesCheckPointController@list');
        Route::get('/shrinkage-group', 'Setup\ShrinkageGroupController@index');
        Route::get('/shrinkage_group_data_list', 'Setup\ShrinkageGroupController@list');
    });
});

Route::group(['prefix' => 'store_inventory/reports'], function () {
    // Route::get('builder', 'StoreInventory\Reports\ReportBuilderController@index');
    Route::get('builder', function () {
        return view('store_inventory.index');
    });
    Route::group(['prefix' => 'builder'], function () {
        Route::get('data', 'StoreInventory\Reports\ReportBuilderController@report_data');
    });
    Route::get('invoices', 'StoreInventory\Reports\ReportBuilderController@invoice_list');
    Route::get('po-search', 'StoreInventory\Reports\ReportBuilderController@po_search');
    Route::get('order-search', 'StoreInventory\Reports\ReportBuilderController@order_search');
    Route::get('invoice-comment/{gate_in_id}', 'StoreInventory\Reports\ReportBuilderController@inspection_comment');
    Route::get('po-search', 'StoreInventory\Reports\ReportBuilderController@po_search');
    Route::get('challan-item', 'StoreInventory\Reports\ReportBuilderController@challanItem');
    Route::get('challan-inventory', 'StoreInventory\Reports\ReportBuilderController@challanInv');
});

// issue pending
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    // Route::get('store-issue-pending', 'StoreIssueController@issuePending');
    Route::get('store-issue-pending', function () {
        return view('store_inventory.index');
    });
    Route::get('store-issue-pending-requisition', function () {
        return view('store_inventory.index');
    });
    Route::get('get-cutting-n-sewing-floors', 'StoreIssueController@getCuttingNSewingFloors');
    Route::get('store-issue-pending/{id}', 'StoreIssueController@pendingView');
    Route::get('store-issue-get-roll', 'StoreIssueController@getRoll');
    Route::get('store-issue-pending-list', 'StoreIssueController@issuePendingList');
    Route::get('store-issue-pending-list-data', 'StoreIssueController@issuePendingListdata');
    Route::get('store-issue-order-pending-list-data', 'StoreIssueController@issueOrdPendingListdata');
    Route::post('store-issue-order-pending-issue', 'StoreIssueController@issueOrdPendingSave');
    Route::resource('store-issue', 'StoreIssueController');
    Route::get('store-issue-attributes', 'StoreIssueController@issueAttributes');
    Route::get('stock-order-wise-items', 'StoreIssueController@ordItems');
    Route::get('stock-shrinkage-wise-items', 'StoreIssueController@ordShrinkageItems');
    Route::get('stock-order-wise-item-fabric', 'StoreIssueController@focFabricData');
    Route::post('manual-issue', 'StoreIssueController@manualStore');
    Route::post('search-requisition-no', 'StoreIssueController@searchRequisition');
    Route::get('store-issue', 'StoreIssueController@issue');
    Route::get('store-issue-list', 'StoreIssueController@issueList');

    Route::get('issue-list', 'StoreIssueController@dataTable');
    Route::get('issue-list-details-pdf-download/{id}', 'StoreIssueController@issueListDetailsPDFDownload');

    Route::get('issue-disposal-list', 'StoreIssueController@issueDisposalList');
    Route::get('issue-disposal-list-data', 'StoreIssueController@issueDisposalListData');
    Route::get('issue-disposal-details/{id}', 'StoreIssueController@issueDisposalDetails');
});

// issue return
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('store-return-pending', 'StoreReturnController@issuePending');
    Route::get('store-return-pending/{id}', 'StoreReturnController@pendingView');
    Route::get('store-return-get-roll', 'StoreReturnController@getRoll');
    Route::get('store-return-pending-list', 'StoreReturnController@issuePendingList');
    Route::resource('store-return', 'StoreReturnController');
    Route::get('stock-return-order-wise-items', 'StoreReturnController@ordItems');
    Route::post('manual-return', 'StoreReturnController@manualStore');

    Route::get('store-return', 'StoreReturnController@list');
    Route::get('store-return-list', 'StoreReturnController@issueList');

    Route::get('issue-return-list', 'StoreReturnController@dataTable');

    // cutting end bils
    Route::get('cutting-end-bits', 'StoreReturnController@endBitIndex');
    Route::get('cutting-end-bits-list-data', 'StoreReturnController@endBitList');
    Route::get('cutting-end-bits-rolls', 'StoreReturnController@endBitRoll');
    Route::get('cutting-end-bits-completed-rolls', 'StoreReturnController@endBitCompletedRoll');
    Route::post('cutting-end-bits-return', 'StoreReturnController@endBitRollReturn');
    Route::post('cutting-end-bits-return-store', 'StoreReturnController@endBitRollReturnStore');
    Route::get('search-store-roll-autocomplete', 'StoreReturnController@rollSearch');
    Route::get('search-store-return-roll-autocomplete', 'StoreReturnController@rollReturnSearch');
    //order
    Route::get('orders-roll-info', 'StoreReturnController@ordRolls');
    Route::post('roll-relocation', 'StoreReturnController@rollRe');
    // cutting order change 
    Route::get('orders-issue-roll-info', 'StoreReturnController@ordIssueRolls');
    Route::get('search-store-issue-roll-autocomplete', 'StoreReturnController@issueRollSearch');
    Route::post('issue-roll-reallocation', 'StoreReturnController@rollReAllocation');
});

// direct issue
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::resource('direct-issue', 'DirectIssueController');
    Route::get('direct-issue-employees', 'DirectIssueController@employees');
    Route::get('direct-issue-filter', 'DirectIssueController@filter');
    Route::get('direct-issue-list/{type}', 'DirectIssueController@typeList');
    Route::get('get-direct-issue-list/{type}', 'DirectIssueController@getList');

    Route::post('get-order-with-buyer', 'StoreIssueController@getOrderWithBuyer');
    Route::post('get-po-with-buyer-n-order', 'StoreIssueController@getPoWithBuyerNOrder');
});

Route::group(['prefix' => 'direct-inventory', 'namespace' => 'DirectInventory'], function () {
    Route::post('get-items-by-category', 'DirectMachinaryInventoryController@getItemsByCategory');
    Route::get('get-sub-categories', 'DirectInventoryController@getSubCategories');
    Route::get('get-items', 'DirectInventoryController@getItems');

    // Material Inventory
    Route::get('material-receives/get-all-with-pagination', 'DirectMaterialInventoryController@getAllWithPagination');
    Route::post('material-receives/get-all-with-pagination', 'DirectMaterialInventoryController@getAllWithPagination');
    Route::apiResource('material-receives', 'DirectMaterialInventoryController');
    Route::get('material-stocks', 'DirectMaterialInventoryController@materialStocks');
    Route::post('material-stocks', 'DirectMaterialInventoryController@materialStockReports');

    // Machinary Inventory
    Route::get('machinary-receives/get-all-with-pagination', 'DirectMachinaryInventoryController@getAllWithPagination');
    Route::post('machinary-receives/get-all-with-pagination', 'DirectMachinaryInventoryController@getAllWithPagination');
    Route::apiResource('machinary-receives', 'DirectMachinaryInventoryController');
    Route::get('machinary-stocks', 'DirectMachinaryInventoryController@stocks');
    Route::post('machinary-stocks', 'DirectMachinaryInventoryController@stockReports');

    // Stationary Inventory
    Route::get('stationary-receives/get-all-with-pagination', 'DirectStationaryInventoryController@getAllWithPagination');
    Route::post('stationary-receives/get-all-with-pagination', 'DirectStationaryInventoryController@getAllWithPagination');
    Route::apiResource('stationary-receives', 'DirectStationaryInventoryController');
    Route::get('stationary-stocks', 'DirectStationaryInventoryController@stocks');
    Route::post('stationary-stocks', 'DirectStationaryInventoryController@stockReports');

    //Stock Report
    Route::get('stock_report', 'StockReportController@index');
    Route::post('stock_report', 'StockReportController@show');

    // Receive Issue Transaction
    Route::get('receive_n_issue_transaction', 'StockReportController@getReceiveNIssueTransaction');
    Route::get('get-receive_n_issue_transaction', 'StockReportController@postReceiveNIssueTransaction');
    Route::post('get-receive_n_issue_transaction', 'StockReportController@postReceiveNIssueTransaction');
});

Route::group(['prefix' => 'machinary-inventory', 'namespace' => 'DirectInventory'], function () {
    Route::post('get-items-by-category', 'DirectMachinaryInventoryController@getMachinaryItemsByCategory');
});

Route::group(['prefix' => 'stationary-inventory', 'namespace' => 'DirectInventory'], function () {
    Route::post('get-items-by-category', 'DirectMachinaryInventoryController@getStationaryItemsByCategory');
    Route::post('get-items-by-search', 'DirectMachinaryInventoryController@getStationaryItemsBySearch');
});
//
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('order-allocation-dashboard', 'OrderAllocationController@index');
    Route::get('order-allocation-attributes', 'OrderAllocationController@attributes');
    Route::get('order-allocation-data', 'OrderAllocationController@getData');
    Route::post('order-allocation-filter', 'OrderAllocationController@filter');
});

// support
Route::group(['prefix' => 'store_inventory/support', 'namespace' => 'StoreInventory'], function () {
    Route::get('sync-order', function () {
        return view('store_inventory.index');
    });
    Route::get('/sync-order-info', 'SupportController@getOrder');
    Route::post('/sync-order-item', 'SupportController@syncItem');
});

Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('get-warehouses', 'WarehouseInventoryController@getWarehouses');
    Route::get('get-bins', 'WarehouseInventoryController@getBins');
});