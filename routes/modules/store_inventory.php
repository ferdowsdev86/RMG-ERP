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
        Route::get('/fabric-inspection-create/{id}', 'FabricInspectionController@insCreate');      
        Route::get('/fabric-inspection-list', 'FabricInspectionController@list');      
    });

});
