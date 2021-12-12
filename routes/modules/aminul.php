<?php

// Route::group(['prefix' => 'commercial'], function(){
// import all new route start
	// PI forwarding

	Route::get('commercial/import/pi/pi_forwarding', 'Commercial\Import\PI\PiForwardingController@createlist');

	Route::get('commercial/import/pi/pi_list', 'Commercial\Import\PI\PiForwardingController@pilist_data');

	Route::get('commercial/import/pi/show-form/{id}', 'Commercial\Import\PI\PiForwardingController@showForm');

	Route::get('commercial/import/pi/show-form-pi-dtl-data', 'Commercial\Import\PI\PiForwardingController@getpidtldata');
	Route::post('commercial/import/pi/save-form-pi-for-data', 'Commercial\Import\PI\PiForwardingController@saveForm');
// });
