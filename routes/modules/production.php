<?php

Route::group(['prefix' => 'production','namespace' => 'Production'], function(){
	Route::get('/', 'DashboardController@index');
	Route::get('/group-status-report', 'DashboardController@report');
	// operation
	Route::group(['prefix' => 'operation','namespace' => 'Operation'], function(){
		Route::resource('/daily-production', 'DailyProduction');
		Route::get('/production-unit-date-wise', 'DailyProduction@getProDate');
	});
});

