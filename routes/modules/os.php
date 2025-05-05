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
    Route::resource('os-orders', 'OsOrdersController');
    Route::get('os-dashboard-data', 'OsOrdersController@dashbardData');
    Route::get('os-orders-transfer-attributes', 'OsOrdersController@transferAttributes');
    Route::get('os-orders-list-attributes', 'OsOrdersController@listAttributes');
    Route::get('os-orders-list', 'OsOrdersController@list');
    Route::get('os-orders-color-list', 'OsOrdersController@clrList');
    Route::get('os-orders-po-list', 'OsOrdersController@poList');
    Route::get('os-buyer-wise-brand-list', 'OsOrdersController@brandList');
    Route::post('os-orders-filter', 'OsOrdersController@ordFilter');
});

Route::get('/os/{any}', function () {
    return view('os.index');
})->where('any', '.*');