<?php

Route::group(['prefix' => 'industrial_engineering', 'namespace' => 'IndustrialEngineering'], function () {
    Route::get('/', 'DashboardController@index');

    Route::group(['namespace' => 'Style'], function () {
        Route::resource('style_list', 'StyleController');
        Route::get('style/list', 'StyleController@list');
        Route::get('style/get_operation_wise_smv', 'StyleController@get_operation_wise_smv');
        Route::post('style/store_operation_cost/{style_id}', 'StyleController@store_operation_cost');
    });
});
Route::get('industrial_engineering/style/style_profile/{styleId}', 'Merch\Style\StyleController@getStyleProfile');

Route::get('download-bulletin-file/{folder}/{file}', 'IndustrialEngineering\Style\StyleController@downloadBulletinFile');
Route::delete('delete-bulletin-file/{style}', 'IndustrialEngineering\Style\StyleController@deleteBulletinFile');
