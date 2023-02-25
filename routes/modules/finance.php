<?php
Route::group(['prefix' => 'finance'], function () {
    Route::get('/', 'Finance\DashboardController@index');

    Route::group(['prefix' => 'reports'], function () {
        Route::get('builder', 'Finance\Reports\ReportBuilderController@index');
        Route::group(['prefix' => 'builder'], function () {
            Route::get('data', 'Finance\Reports\ReportBuilderController@report_data');
        });
    });
});

?>
