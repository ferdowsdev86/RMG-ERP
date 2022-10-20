<?php
Route::group(['prefix' => 'indent_tracking', 'namespace' => 'IndentTracking'], function () {
    Route::get('/', 'DashboardController@index');

    Route::group(['prefix' => 'indent'], function () {
        Route::resource('/', IndentController::class);
        Route::get('/list', 'IndentController@list');
        Route::get('/report', 'IndentController@report');
        Route::get('/indent_no', 'IndentController@indentNo');
        Route::patch('/indent_status_update/{id}', 'IndentController@indentStatusUpdate');
        Route::get('/{type}', 'IndentController@downloadFile');
    });
});


