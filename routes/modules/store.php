<?php

/*
|--------------------------------------------------------------------------
| store
|--------------------------------------------------------------------------
*/

Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	// dashboard
	Route::get('/', 'DashboardController@index');

	// requisition
	Route::resource('requisition', 'RequisitionController');
	Route::get('requisition-approval-list', 'RequisitionController@approvalList');
	Route::get('requisition-approval/{id}', 'RequisitionController@approval');
	Route::get('requisition-approved-list', 'RequisitionController@approvedList');
    Route::get('requisition-isseue-slip', 'RequisitionController@requisitionIsseueSlip');

	// issue pending
	Route::resource('issue-pending', 'IssuePendingController');

	// receive
	Route::resource('receive', 'StoreRecieveController');

	// autocomplete section
	Route::get('supplier-autocomplete', 'AutocompleteController@getSupplier');
	Route::get('item-autocomplete', 'AutocompleteController@getItem');
	Route::get('requisition-auto-redirect', 'AutocompleteController@requisitionCheck');
	Route::get('store-issue-auto-complete', 'AutocompleteController@storeIssueAuto');
	// Route::get('item-code-autocomplete', 'AutocompleteController@getItemByCode');
});


Route::group(['prefix' => 'store/reports','namespace' => 'Store'], function(){
	Route::get('/', 'ReportController@index');
	Route::get('consumption-report', 'ReportController@consumption');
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


Route::group(['prefix' => 'store/setup','namespace' => 'Store\Setup','middleware' => 'permission:Manage Store Setup'], function(){

	//supplier
	Route::resource('supplier', 'SupplierController')->middleware(['permission:Store Supplier Manage']);
	//category
	Route::resource('category', 'CategoryController')->middleware(['permission:Store Category']);
	//Store Sub Category
	Route::resource('sub-category', 'SubCategoryController')->middleware(['permission:Store Sub Category Manage']);
	//item
	Route::resource('item', 'ItemController')->middleware(['permission:Store Item Manage']);
	//rack
	Route::resource('rack', 'RackController')->middleware(['permission:Rack Manage']);
	Route::resource('machine', 'MachineController')->middleware(['permission:Machine Manage']);
});
