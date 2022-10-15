<?php
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('/', 'DashboardController@index');
    //Reports
    Route::group(['prefix' => 'reports', 'namespace' => 'Reports'], function () {
        Route::get('builder', 'ReportBuilderController@index');
        Route::get('builder/data', 'ReportBuilderController@report_data');
    });
    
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
        Route::post('/roll_store', 'InitialInventoryController@roll_store');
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
    });

    
    Route::group(['prefix' => 'final_inventory'], function () {
        Route::resource('/', FinalInventoryController::class);
        Route::get('/final_inventory-roll', 'FinalInventoryController@rollList');
        Route::get('/get_ware_house_list', 'FinalInventoryController@getWareHouse');
        Route::get('/get_bin_list_id_wise/{warehouse_id}', 'FinalInventoryController@getBinListIdWise');
        Route::get('/get_bin_list', 'FinalInventoryController@getBinList');
        Route::get('/get_warehouse_id_bin_wise/{bin_id}', 'FinalInventoryController@getWareHouseBinWise');
        // Route::post('/', 'FinalInventoryController@store');
    });

});
//setup
Route::resource('store_inventory/setup/defect_point', 'StoreInventory\Setup\DefectPointController');
Route::get('store_inventory/setup/defect_point_list', 'StoreInventory\Setup\DefectPointController@list');

Route::resource('store_inventory/setup/warehouse', 'StoreInventory\Setup\WarehouseController');
Route::get('store_inventory/setup/warehouse_list', 'StoreInventory\Setup\WarehouseController@list');

Route::resource('store_inventory/setup/bin', 'StoreInventory\Setup\BinController');
Route::get('store_inventory/setup/bin_list', 'StoreInventory\Setup\BinController@list');

Route::group(['prefix' => 'store_inventory/reports'], function () {
    Route::get('builder', 'StoreInventory\Reports\ReportBuilderController@index');
    Route::group(['prefix' => 'builder'], function () {
        Route::get('data', 'StoreInventory\Reports\ReportBuilderController@report_data');
    });
    Route::get('invoices', 'StoreInventory\Reports\ReportBuilderController@invoice_list');
    Route::get('invoice-comment/{gate_in_id}', 'StoreInventory\Reports\ReportBuilderController@inspection_comment');
});