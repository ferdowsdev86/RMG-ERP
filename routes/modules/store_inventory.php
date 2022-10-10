<?php
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('/', 'DashboardController@index');

    Route::group(['prefix' => 'gate_in'], function () {
        Route::resource('/', GateInController::class);
        Route::put('/{id}', 'GateInController@update');
        Route::get('/list', 'GateInController@list');
    });

    /* inspection */
    Route::group(['prefix' => 'inspection','namespace' => 'Inspection'], function(){
        /* fabric inspection */
        Route::resource('/fabric-inspection', 'FabricInspectionController');    
        /* Start :: Four Point Inspection */  
        Route::get('four-point-inspection', 'FourPointInspectionController@index');
        Route::get('four-point-inspection-table-data', 'FourPointInspectionController@list');

        /* End :: Four Point Inspection */ 
    });

});
