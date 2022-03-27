<?php

/*
|--------------------------------------------------------------------------
| store
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'store','namespace' => 'Store'], function(){
	Route::get('/', 'DashboardController@index');
});


Route::group(['prefix' => 'store/setup','namespace' => 'Store\Setup','middleware' => 'permission:Store'], function(){
	
	//supplier
	Route::post('bankstore', 'SetupController@bankStore' );
	Route::get('bank_edit/{id}', 'SetupController@bankEdit' );
	Route::post('bank_update', '\SetupController@bankUpdate' );
	Route::get('bank_delete/{id}', 'SetupController@bankDelete' );
});