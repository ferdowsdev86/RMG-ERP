<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/wash')->as('wash.')->group(function (){
    Route::get('/', 'Wash\DashboardController@index');
    // Route::get('/booking/parking-orders', 'Wash\BookingController@getParkingOrders');
    Route::resource('/booking', 'Wash\BookingController');
    Route::get('/get-booking-data', 'Wash\BookingController@getData');    
    Route::get('/booking-history', 'Wash\BookingController@bookingHistory');    
    Route::get('get-order-booking-items', 'Wash\BookingController@getOrderBookingItems');
    Route::post('get-selected-style-stone-types', 'Wash\BookingController@getSelectedStyleStoneTypes');

    Route::get('/pi/{id}/show', 'Wash\PiController@show');
    Route::resource('/pi', 'Wash\PiController');
    Route::get('/get-pi-data', 'Wash\PiController@getData');
    Route::get('/get-pi-data', 'Wash\PiController@getData');
    Route::get('/booking-pi/create/{booking_id}', 'Wash\PiController@create');
});