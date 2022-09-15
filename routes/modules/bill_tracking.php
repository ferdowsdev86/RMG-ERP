<?php
Route::resource('bill-tracking', 'BillTracking\BillTrackingController');
Route::resource('tracking-booking', 'BillTracking\TrackingBookingController');
Route::resource('bill-receive', 'BillTracking\BillReceiveController');
Route::resource('bill-audit', 'BillTracking\BillAuditController');


Route::patch('bill-receive/statusChange/{id}', 'BillTracking\BillReceiveController@statusChange');



