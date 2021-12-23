<?php

// Route::group(['prefix' => 'commercial'], function(){
// import all new route start
	// PI forwarding
	Route::get('commercial/import/pi/pi_forwarding', 'Commercial\Import\PI\PiForwardingController@createlist');
	Route::get('commercial/import/pi/pi_list', 'Commercial\Import\PI\PiForwardingController@pilist_data');
	Route::get('commercial/import/pi/show-form/{id}', 'Commercial\Import\PI\PiForwardingController@showForm');
	Route::get('commercial/import/pi/show-form-pi-dtl-data', 'Commercial\Import\PI\PiForwardingController@getpidtldata');
	Route::post('commercial/import/pi/save-form-pi-for-data', 'Commercial\Import\PI\PiForwardingController@saveForm');


	Route::get('commercial/import/pi/pi_forwarding_list', 'Commercial\Import\PI\PiForwardingController@pifowdinglist');
	Route::get('commercial/import/pi/pi-forwarding-getlistdata', 'Commercial\Import\PI\PiForwardingController@pifowdinglistdata');
	Route::get('commercial/import/pi/pi-forwarding-edit/{id}', 'Commercial\Import\PI\PiForwardingController@update');
	Route::post('commercial/import/pi/update-form-pi-for-data', 'Commercial\Import\PI\PiForwardingController@updateForm');
	Route::post('commercial/import/pi/pi_forwarding/delete/{id}', 'Commercial\Import\PI\PiForwardingController@delete');
//end of pi forwarding...

// btb start
	Route::get('commercial/import/btb/btb_entry/{id}', 'Commercial\Import\BTB\BTBEntryController@showForm');
// end of btb
	
// });
