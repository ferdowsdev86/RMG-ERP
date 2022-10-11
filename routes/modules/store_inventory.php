<?php
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('/', 'DashboardController@index');

    Route::group(['prefix' => 'gate_in'], function () {
        Route::resource('/', GateInController::class);
        Route::get('/getReceivedData/{master_id}', 'GateInController@getReceivedData');
        Route::put('/{id}', 'GateInController@update');
        Route::get('/list', 'GateInController@list');
    });
    Route::group(['prefix' => 'challan_received'], function () {
        Route::resource('/', ChallanReceivedController::class);
        Route::get('/list', 'ChallanReceivedController@list');
    });

    /* inspection */
    Route::group(['prefix' => 'inspection','namespace' => 'Inspection'], function(){
        /* fabric inspection */
        Route::resource('/fabric-inspection', 'FabricInspectionController');    
        /* Start :: Four Point Inspection */  
        Route::get('four-point-inspection', 'FourPointInspectionController@index');
        Route::get('four-point-inspection-table-data', 'FourPointInspectionController@list');
        Route::get('four-point-inspection/roll-list/{id}', 'FourPointInspectionController@roll_list');

        /* End :: Four Point Inspection */ 
    });

});
