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
    Route::get('vehicle/get-locations-by-unit', 'VehicleController@getLocationsByUnit');
    Route::get('vehicle/get-user-n-location', 'VehicleController@getUserNLocation');
    Route::get('vehicle/get-users', 'VehicleController@getUsers');
    Route::resource('vehicle', 'VehicleController');
    Route::get('vehicle-list', 'VehicleController@dataTable');
    Route::resource('bill-type', 'BillTypeController');
    Route::get('bill-type-list', 'BillTypeController@dataTable');
});
