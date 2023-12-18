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
});
