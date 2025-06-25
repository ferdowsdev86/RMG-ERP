<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/wash')->as('wash.')->group(function (){
    Route::get('/', 'Wash\DashboardController@index');
    Route::resource('/booking', 'Wash\BookingController');
});