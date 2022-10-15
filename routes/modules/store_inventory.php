<?php
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('/', 'DashboardController@index');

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
        Route::get('four-point-inspection/roll-list/{id}', 'FourPointInspectionController@roll_list');

        /* End :: Four Point Inspection */
    });

    
    Route::group(['prefix' => 'final_inventory'], function () {
        Route::resource('/', FinalInventoryController::class);
        Route::get('/final_inventory-roll', 'FinalInventoryController@rollList');
    });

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
});

});