<?php
Route::group(['prefix' => 'indent_tracking', 'namespace' => 'IndentTracking'], function () {
    Route::get('/', 'DashboardController@index');

    Route::group(['prefix' => 'indent'], function () {
        Route::resource('/', IndentController::class);
        Route::get('/list', 'IndentController@list');
        Route::get('/indent_no', 'IndentController@indentNo');
        
    });
});


