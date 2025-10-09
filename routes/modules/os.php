<?php

/*
|--------------------------------------------------------------------------
| OUTSIDE(OS)
|--------------------------------------------------------------------------
*/

Route::get('os', function () {
    return view('os.index');
});


Route::group(['namespace' => 'OS'], function () {
    // Dashboard
    Route::get('os-dashboard-data', 'OsDashboardController@dashbardData');
    Route::get('get-os-order-data', 'OsDashboardController@getOsOrderData');
    Route::get('os-prod-data', 'OsDashboardController@prodData');
    Route::get('os-dashboard-details-data', 'OsDashboardController@dashbardDetailsData');
    Route::get('os-dashboard-production-date-filter', 'OsDashboardController@prodFilter');
    // order section
    Route::resource('os-orders', 'OsOrdersController');
    // transfer child
    Route::get('os-orders-transfer-create', 'OsOrdersController@transferCreate');
    Route::get('os-orders-transfer-color-info', 'OsOrdersController@transferClrInfo');
    Route::post('os-orders-transfer-store', 'OsOrdersController@transferStore');
    
    Route::get('os-orders-transfer-attributes', 'OsOrdersController@transferAttributes');
    Route::get('os-orders-list-attributes', 'OsOrdersController@listAttributes');
    Route::get('os-orders-list', 'OsOrdersController@list');
    Route::get('os-orders-color-list', 'OsOrdersController@clrList');
    Route::get('os-orders-po-list', 'OsOrdersController@poList');
    Route::get('os-buyer-wise-brand-list', 'OsOrdersController@brandList');
    Route::post('os-orders-filter', 'OsOrdersController@ordFilter');
    // 
    Route::post('os-order-wise-transfer-color', 'OsOrdersController@transfreOrdClrData');
    

    // status change
    Route::post('os-orders-color-status-change', 'OsOrdersController@changeStatus');
    // approval
    Route::get('os-order-cm-approval-list', 'OsOrderApprovalController@list');
    Route::post('os-order-cm-approval-process-data', 'OsOrderApprovalController@data');
    Route::post('os-order-change-approve-status', 'OsOrderApprovalController@changeStatus');

    // production section
    Route::get('os-production-entry-attributes', 'OsProductionController@entryAttributes');
    Route::get('os-production-entry-load', 'OsProductionController@entryLoad');
    Route::get('os-daily-production-entry', 'OsProductionController@dailyEntry');
    Route::post('os-production-load-order-color', 'OsProductionController@ordClrLoad');
    Route::post('os-production-save', 'OsProductionController@saveProd');
    Route::post('os-daily-production-save', 'OsProductionController@saveDailyProd');

    // production report
    Route::get('os-production-report-data', 'OsProductionController@report');
    Route::get('os-orders-color-report', 'OsProductionController@orderClrReport');    
});

Route::get('/os/{any}', function () {
    return view('os.index');
})->where('any', '.*');