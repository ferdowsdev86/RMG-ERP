<?php

Route::group(['prefix' => 'production'], function(){
    Route::group(['namespace' => 'Production'], function(){

        Route::get('/', 'DashboardController@index');
        Route::get('/group-status-report', 'DashboardController@report');
        // operation
        Route::group(['prefix' => 'operation','namespace' => 'Operation'], function(){
            Route::resource('/daily-production', 'DailyProduction');
            Route::get('/production-unit-date-wise', 'DailyProduction@getProDate');
        });
    });

    Route::group(['prefix' => 'packing','namespace' => 'Commercial\Export\Packing'], function(){
        Route::resource('entry', PackingController::class);
        Route::get('getPackingPoData', 'PackingController@getPoData');
        Route::get('list', 'PackingController@list');
        Route::post('uploadFiles', 'PackingController@uploadFiles');
    });
});

