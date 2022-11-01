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
	Route::get('requisition-list', 'RequisitionController@list');
	Route::get('requisition-approval-list', 'RequisitionController@approvalList');
	Route::get('requisition-approval/{id}', 'RequisitionController@approval');
	Route::get('requisition-approved-list', 'RequisitionController@approvedList');
    Route::get('requisition-isseue-slip', 'RequisitionController@requisitionIsseueSlip');

	// issue pending
	Route::resource('issue-pending', 'IssuePendingController');
	Route::get('issue-pending-list', 'IssuePendingController@list');
	Route::get('update-delivery-status','IssuePendingController@deliveryStatusUpdate');
	
	// receive
	Route::resource('receive', 'StoreRecieveController');
	Route::get('list', 'StoreRecieveController@list');

	// autocomplete section
	Route::get('supplier-autocomplete', 'AutocompleteController@getSupplier');
	Route::get('item-autocomplete', 'AutocompleteController@getItem');
	Route::get('requisition-auto-redirect', 'AutocompleteController@requisitionCheck');
	Route::get('store-issue-auto-complete', 'AutocompleteController@storeIssueAuto');
	// Route::get('item-code-autocomplete', 'AutocompleteController@getItemByCode');

	// loan issue
	Route::resource('loan-issue', 'LoanIssueController');
	// Route::get('update-delivery-status','IssuePendingController@deliveryStatusUpdate');
	// receive
	Route::resource('loan-receive', 'LoanReceiveController');
	
});


Route::group(['prefix' => 'store/reports','namespace' => 'Store'], function(){
	Route::get('builder', 'ReportController@index');
	Route::get('builder/get-report', 'ReportController@reportData');
});

Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::resource('issue', 'StoreIssueController');
	Route::get('issue-list', 'StoreIssueController@list');
});

Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::resource('stock', 'StockController');
	Route::get('stock/list', 'StockController@list');
	// Route::get('stock-pdf', 'StockController@pdf');
	Route::get('loan-stock', 'StockController@loan');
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

Route::get('mark-all-notification-read', function () {
	auth()->user()->unreadNotifications->markAsRead();
	return back();
})->name('mark.all.read');

Route::get('delete-all-notification', function () {
	auth()->user()->notifications()->delete();
	return back()->with(['status'=>'success','msg'=>'Notifications Deleted Successfully']);
})->name('delete.all.notification');

Route::get('store/notification-data', 'NotificationController@pageDataGet');