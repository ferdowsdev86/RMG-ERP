<?php

/*
|--------------------------------------------------------------------------
| Transport Module
|--------------------------------------------------------------------------
*/
Route::get('transport', 'Transport\TransportController@index');
Route::group(['prefix' => 'transport','namespace' => 'Transport'], function(){
    Route::resource('supplier', 'SupplierController');
    Route::get('supplier-list', 'SupplierController@dataTable');
    Route::resource('vehicle', 'VehicleController');
    Route::get('vehicle-list', 'VehicleController@dataTable');
    Route::resource('bill-type', 'BillTypeController');
    Route::get('bill-type-list', 'BillTypeController@dataTable');
});
