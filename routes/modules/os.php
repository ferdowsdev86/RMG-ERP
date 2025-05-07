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
    // order section
    Route::resource('os-orders', 'OsOrdersController');
    Route::get('os-dashboard-data', 'OsOrdersController@dashbardData');
    Route::get('os-orders-transfer-attributes', 'OsOrdersController@transferAttributes');
    Route::get('os-orders-list-attributes', 'OsOrdersController@listAttributes');
    Route::get('os-orders-list', 'OsOrdersController@list');
    Route::get('os-orders-color-list', 'OsOrdersController@clrList');
    Route::get('os-orders-po-list', 'OsOrdersController@poList');
    Route::get('os-buyer-wise-brand-list', 'OsOrdersController@brandList');
    Route::post('os-orders-filter', 'OsOrdersController@ordFilter');

    // production section
    Route::get('os-production-entry-attributes', 'OsProductionController@entryAttributes');
    Route::get('os-production-entry-load', 'OsProductionController@entryLoad');
    Route::post('os-production-load-order-color', 'OsProductionController@ordClrLoad');
    Route::post('os-production-save', 'OsProductionController@saveProd');

    // production report
    Route::get('os-production-report-data', 'OsProductionController@report');
    
});

Route::get('/os/{any}', function () {
    return view('os.index');
})->where('any', '.*');