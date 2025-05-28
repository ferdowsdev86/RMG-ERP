<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/mcontrading')->as('mcontrading.')->group(function (){
    Route::get('/', 'MconTrading\Import\InvoiceController@index');
    Route::resource('suppliers', 'MconTrading\Contacts\SupplierController');
    Route::get('supplierData', 'MconTrading\Contacts\SupplierController@data');
    Route::resource('customers', 'MconTrading\Contacts\CustomerController');
    Route::get('customerData', 'MconTrading\Contacts\CustomerController@data');
    Route::resource('products', 'MconTrading\Product\ProductController');
    Route::get('productData', 'MconTrading\Product\ProductController@data');
    Route::get('barcode-generate', 'MconTrading\Product\ProductController@BarcodeGenerate');
    Route::resource('warehouses', 'MconTrading\Warehouse\WarehouseController');
    Route::get('warehouseData', 'MconTrading\Warehouse\WarehouseController@data');
    Route::resource('categories', 'MconTrading\Category\CategoryController');
    Route::get('categoryData', 'MconTrading\Category\CategoryController@data');
    Route::resource('bookings', 'MconTrading\Booking\BookingController');
    Route::get('bookingData', 'MconTrading\Booking\BookingController@data');
    Route::resource('pi', 'MconTrading\PI\PIController');
    Route::get('piData', 'MconTrading\PI\PIController@data');
    Route::get('invoice-list', 'MconTrading\Import\InvoiceController@index');
    Route::get('challan-list', 'MconTrading\Import\InvoiceController@challanList');
    Route::get('challan/{id}', 'MconTrading\Import\InvoiceController@challanDownload');
    Route::get('get-invoice-info/{id}', 'MconTrading\Import\InvoiceController@show');
    Route::resource('gate-in-challan', 'MconTrading\GateInController');
    Route::get('gate-in-challan-list-data', 'MconTrading\GateInController@list');
    Route::get('gate-in-entry', 'MconTrading\Import\InvoiceController@gateInEntry');
    Route::post('gate-in-store', 'MconTrading\Import\InvoiceController@gateInStore');
    Route::get('get-challan-info', 'MconTrading\Import\InvoiceController@getChallanInfo');
    Route::get('quality-ensure/{id}', 'MconTrading\Import\InvoiceController@qualityEnsure');
    Route::post('quality-ensure-confirm', 'MconTrading\Import\InvoiceController@qualityEnsureConfirm');
    Route::get('quality-ensure-approved-list', 'MconTrading\Import\InvoiceController@qualityEnsureApprovalList');
    Route::get('grn-list', 'MconTrading\Import\InvoiceController@grnList');
    Route::get('do-grn/{id}', 'MconTrading\Import\InvoiceController@DoGRN');
    Route::get('packing/{id}', 'MconTrading\Import\InvoiceController@packing');
    Route::post('packing-save', 'MconTrading\Import\InvoiceController@packingStore');
    Route::get('package-data/{id}', 'MconTrading\Import\InvoiceController@packageData');
    Route::get('labeling', 'MconTrading\Import\InvoiceController@labeling');
    Route::get('labeling/{id}', 'MconTrading\Import\InvoiceController@labelingInfo');
    Route::post('grn-confirm', 'MconTrading\Import\InvoiceController@GrnConfirm');
    Route::get('stock', 'MconTrading\Product\ProductController@stock');
    Route::get('sales-margin-setup', 'MconTrading\Import\InvoiceController@salesMarginSetup');
    Route::get('sales-margin-setup-data', 'MconTrading\Import\InvoiceController@salesMarginSetupData');
    Route::get('sales-margin-setup/get-item-info/{item_id}', 'MconTrading\Import\InvoiceController@salesMarginSetupItemData');
    Route::post('save-landing-cost', 'MconTrading\Import\InvoiceController@saveLandingCost');
});

/*
|--------------------------------------------------------------------------
| Sales
|--------------------------------------------------------------------------
*/

Route::group(['prefix' => 'mcontrading', 'namespace' => 'MconTrading'], function () {
    /** Purchase Order */
    // Route::group(['prefix' => 'poSaless', 'namespace' => 'Sales'], function () {
    //     // Route::POST('poLists', 'PurchaseOrderController@indexList');
    //     Route::resource('po', 'PurchaseOrderController');
    //     Route::post('/po-store', 'PurchaseOrderController@store');
    // });
    Route::get('customer-receivable-list', 'Sales\DispatchController@customerReceivableList');
    Route::get('customer-receivable', 'Sales\DispatchController@customerReceivable');
    Route::get('customers-receive-invoice-list/{id}', 'Sales\DispatchController@receiveInvoiceList');

    Route::group(['prefix' => 'sales', 'namespace' => 'Sales'], function () {
        Route::get('po-data-list', 'PurchaseOrderController@dataList');
        
        Route::get('po-approval-pending-list', 'PurchaseOrderController@approvalPending');
        Route::get('po-approval-pending-data-list', 'PurchaseOrderController@approvalPendingDataList');
        Route::post('po-approved', 'PurchaseOrderController@poApproved');

        Route::resource('sales-po', 'PurchaseOrderController');
        Route::get('/sales-product-filter', 'PurchaseOrderController@productFilter');
        Route::get('dispatch', 'PurchaseOrderController@dispatchIndex');
        Route::get('dispatch-list', 'PurchaseOrderController@dispatchDataList');
        Route::get('challan', 'PurchaseOrderController@challanIndex');
        Route::get('challan/{id}', 'PurchaseOrderController@challanDetail');
        Route::get('challan-list', 'PurchaseOrderController@challanDataList');
        Route::post('po-info/{id}', 'PurchaseOrderController@poInfo');
        Route::post('/challan-store', 'PurchaseOrderController@challanStore');
        Route::post('/barcode-dispatch-data', 'DispatchController@barcodeDispatch');
       
    });
});

