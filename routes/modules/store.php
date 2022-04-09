<?php

/*
|--------------------------------------------------------------------------
| store
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::get('/', 'DashboardController@index');
});

Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::resource('receive', 'StoreRecieveController');
	Route::get('supplier-autocomplete', 'StoreRecieveController@getSupplier');
	Route::get('item-autocomplete', 'StoreRecieveController@getItem');
});

Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::resource('issue', 'StoreIssueController');
});

Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::resource('stock', 'StockController');
});

Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::resource('barcode', 'BarcodeController');
});


Route::group(['prefix' => 'store/setup','namespace' => 'Store\Setup','middleware' => 'permission:Store Setup'], function(){
	
	//supplier
	Route::resource('supplier', 'SupplierController')->middleware(['permission:Store Supplier']);
	Route::resource('supplier', 'SupplierController')->middleware(['permission:Store Supplier']);
	//category
	Route::resource('category', 'CategoryController')->middleware(['permission:Store Category']);
	//Store Sub Category
	Route::resource('sub-category', 'SubCategoryController')->middleware(['permission:Store Sub Category Manage|Store Sub Category List']);
	//item
	Route::resource('item', 'ItemController')->middleware(['permission:Store Item']);
	//rack
	Route::resource('rack', 'RackController')->middleware(['permission:Store Rack']);
});