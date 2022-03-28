<?php

/*
|--------------------------------------------------------------------------
| store
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::get('/', 'DashboardController@index');
});


Route::group(['prefix' => 'store/setup','namespace' => 'Store\Setup','middleware' => 'permission:Store'], function(){
	
	//supplier
	Route::resource('supplier', 'SupplierController');
	//category
	Route::resource('supplier', 'SupplierController');
	//item
	Route::resource('supplier', 'SupplierController');
	//rack
	Route::resource('supplier', 'SupplierController');
});