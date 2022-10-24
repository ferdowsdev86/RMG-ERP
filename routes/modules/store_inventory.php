<?php
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('/', 'DashboardController@index');
    //Reports
    Route::group(['prefix' => 'reports', 'namespace' => 'Reports'], function () {
        Route::get('builder', 'ReportBuilderController@index');
        Route::get('builder/data', 'ReportBuilderController@report_data');
    });

    // search
    Route::get('get-roll/{id}', 'Inspection\FabricInspectionController@getRoll');

    Route::group(['prefix' => 'gate_in'], function () {
        Route::resource('/', GateInController::class);
        Route::get('/slip_data/{master_id}', 'GateInController@slip_data');
        Route::put('/{id}', 'GateInController@update');
        Route::get('/list', 'GateInController@list');
    });
    Route::group(['prefix' => 'challan_received'], function () {
        Route::resource('/', ChallanReceivedController::class);
        Route::get('/list', 'ChallanReceivedController@list');
    });

    Route::group(['prefix' => 'initial_inventory'], function () {
        Route::resource('/', InitialInventoryController::class);
        Route::get('/list', 'InitialInventoryController@list');
        Route::get('/get_pi_info/{id}/{gate_id}', 'InitialInventoryController@get_pi_info');
        Route::get('/get_roll_info/{id}/{gate_id}', 'InitialInventoryController@get_roll_info');
        Route::get('/get_acc_info/{id}/{gate_id}', 'InitialInventoryController@get_acc_info');
        Route::post('/roll_store', 'InitialInventoryController@roll_store');
        Route::post('/acc_store', 'InitialInventoryController@acc_store');
        Route::delete('/roll_delete/{id}', 'InitialInventoryController@roll_delete');
    });

    /* inspection */
    Route::group(['prefix' => 'inspection','namespace' => 'Inspection'], function(){
        /* fabric inspection */
        Route::resource('/fabric-inspection', 'FabricInspectionController');

        Route::get('/fabric-inspection-create/{id}', 'FabricInspectionController@insCreate');
        Route::get('/fabric-inspection-list', 'FabricInspectionController@list');
        Route::get('/fabric-inspection-roll', 'FabricInspectionController@rollList');

        /* Start :: Four Point Inspection */
        Route::get('four-point-inspection', 'FourPointInspectionController@index');
        Route::get('four-point-inspection-table-data', 'FourPointInspectionController@list');
        Route::get('four-point-inspection/fabric-roll/{barcode}', 'FourPointInspectionController@fabric_roll_data');
        Route::post('four-point-inspection/store', 'FourPointInspectionController@store');
        /* End :: Four Point Inspection */

        /* Start :: AQL 1.5 Normal Inspection */
        Route::get('aql-one-point-five-inspection', 'OnePointFiveInspectionController@index');
        Route::get('aql-one-point-five-inspection-table-data', 'OnePointFiveInspectionController@list');
        Route::get('aql-one-point-five-inspection/{barcode}', 'OnePointFiveInspectionController@inspection_data');
        Route::post('aql-one-point-five-inspection/store', 'OnePointFiveInspectionController@store');
        /* End :: AQL 1.5 Normal Inspection */

        /* Start :: AQL 10% Inspection */
        Route::get('non-countable-inspection', 'NonCountableInspectionController@index');
        Route::get('non-countable-inspection-table-data', 'NonCountableInspectionController@list');
        Route::get('non-countable-inspection/{barcode}', 'NonCountableInspectionController@inspection_data');
        Route::post('non-countable-inspection/store', 'NonCountableInspectionController@store');
        /* End :: AQL 10% Inspection */
    });


    Route::group(['prefix' => 'final_inventory'], function () {
        Route::resource('/fabric', FinalInventoryController::class);
        Route::get('/fabric/final_inventory-roll', 'FinalInventoryController@rollList');
        Route::get('/fabric/get_ware_house_list', 'FinalInventoryController@getWareHouse');
        Route::get('/fabric/get_bin_list_id_wise/{warehouse_id}', 'FinalInventoryController@getBinListIdWise');
        Route::get('/fabric/get_bin_list', 'FinalInventoryController@getBinList');
        Route::get('/fabric/get_warehouse_id_bin_wise/{bin_id}', 'FinalInventoryController@getWareHouseBinWise');
        // Route::post('/', 'FinalInventoryController@store');

        Route::resource('/accessories', AccessoriesController::class);
        Route::get('/accessories/final_inventory-roll', 'AccessoriesController@rollList');
        Route::get('/accessories/get_ware_house_list', 'AccessoriesController@getWareHouse');
        Route::get('/accessories/get_bin_list_id_wise/{warehouse_id}', 'AccessoriesController@getBinListIdWise');
        Route::get('/accessories/get_bin_list', 'AccessoriesController@getBinList');
        Route::get('/accessories/get_warehouse_id_bin_wise/{bin_id}', 'AccessoriesController@getWareHouseBinWise');
       
    });

    // Route::group(['prefix' => 'final_inventory'], function () {
    //     Route::resource('/', FinalInventoryController::class);
    //     Route::get('/final_inventory-roll', 'FinalInventoryController@rollList');
    //     Route::get('/get_ware_house_list', 'FinalInventoryController@getWareHouse');
    //     Route::get('/get_bin_list_id_wise/{warehouse_id}', 'FinalInventoryController@getBinListIdWise');
    //     Route::get('/get_bin_list', 'FinalInventoryController@getBinList');
    //     Route::get('/get_warehouse_id_bin_wise/{bin_id}', 'FinalInventoryController@getWareHouseBinWise');
    // });

    Route::group(['prefix' => 'warehouse_inventory'], function () {
        Route::resource('/', WarehouseInventoryController::class);
        Route::get('/list', 'WarehouseInventoryController@list');
        Route::get('/report/{type}', 'WarehouseInventoryController@downloadFile');

    });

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
    });

});


Route::group(['prefix' => 'store_inventory/reports'], function () {
    Route::get('builder', 'StoreInventory\Reports\ReportBuilderController@index');
    Route::group(['prefix' => 'builder'], function () {
        Route::get('data', 'StoreInventory\Reports\ReportBuilderController@report_data');
    });
    Route::get('invoices', 'StoreInventory\Reports\ReportBuilderController@invoice_list');
    Route::get('invoice-comment/{gate_in_id}', 'StoreInventory\Reports\ReportBuilderController@inspection_comment');
});
