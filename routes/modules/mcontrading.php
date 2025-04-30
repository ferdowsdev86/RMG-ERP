<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/mcontrading')->as('mcontrading.')->group(function (){
    Route::resource('suppliers', 'MconTrading\Contacts\SupplierController');
    Route::resource('customers', 'MconTrading\Contacts\CustomerController');
    Route::resource('products', 'MconTrading\Product\ProductController');
});