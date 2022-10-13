<?php
Route::group(['prefix' => 'store_inventory', 'namespace' => 'StoreInventory'], function () {
    Route::get('/', 'DashboardController@index');

    Route::group(['prefix' => 'gate_in'], function () {
        Route::resource('/', GateInController::class);
        Route::put('/{id}', 'GateInController@update');
        Route::get('/list', 'GateInController@list');
    });

});
//setup
Route::resource('store_inventory/setup/defect_point', 'StoreInventory\Setup\DefectPointController');
Route::get('store_inventory/setup/defect_point_list', 'StoreInventory\Setup\DefectPointController@list');

Route::resource('store_inventory/setup/warehouse', 'StoreInventory\Setup\WarehouseController');
Route::get('store_inventory/setup/warehouse_list', 'StoreInventory\Setup\WarehouseController@list');

Route::resource('store_inventory/setup/bin', 'StoreInventory\Setup\BinController');
Route::get('store_inventory/setup/bin_list', 'StoreInventory\Setup\BinController@list');
