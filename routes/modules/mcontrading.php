<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/mcontrading')->as('mcontrading.')->group(function (){
    Route::get('/', 'MconTrading\Product\ProductController@index');
    Route::resource('suppliers', 'MconTrading\Contacts\SupplierController');
    Route::get('supplierData', 'MconTrading\Contacts\SupplierController@data');
    Route::resource('customers', 'MconTrading\Contacts\CustomerController');
    Route::get('customerData', 'MconTrading\Contacts\CustomerController@data');
    Route::resource('products', 'MconTrading\Product\ProductController');
    Route::get('productData', 'MconTrading\Product\ProductController@data');
    Route::resource('warehouses', 'MconTrading\Warehouse\WarehouseController');
    Route::get('warehouseData', 'MconTrading\Warehouse\WarehouseController@data');
    Route::resource('categories', 'MconTrading\Category\CategoryController');
    Route::get('categoryData', 'MconTrading\Category\CategoryController@data');
    Route::resource('bookings', 'MconTrading\Booking\BookingController');
    Route::get('bookingData', 'MconTrading\Booking\BookingController@data');
    Route::resource('sales', 'MconTrading\Sales\SalesController');
});