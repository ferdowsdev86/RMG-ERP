<?php

/*
|--------------------------------------------------------------------------
| MERCHANDISING
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'merchandising', 'namespace' => 'Merch'], function () {
    // Route::get('/', 'DashboardController@index')->middleware(['permission:Manage Dashboard']);
    Route::get('/', function () {
        return view('merch.index');
    })->middleware(['permission:Manage Dashboard']);
    Route::get('/attributes', 'DashboardController@attributes')->middleware(['permission:Manage Dashboard']);
    // Route::get('/', 'DashboardController@barChart');
});
Route::get('dashboard/po-shipment-date-failed','Merch\DashboardController@poShipmentDateFailedList');
Route::post('dashboard/order-po-closed','Merch\DashboardController@orderPoClosed');
Route::post('dashboard/order-po-date-update','Merch\DashboardController@orderPoDateUpdate');
Route::get('dashboard/buyer-payment-overdue','Merch\DashboardController@buyerPaymentOverdue');
Route::get('dashboard/receivable-payable-monitoring','Merch\DashboardController@receivable_and_payable_monitoring');
Route::get('dashboard/current-month-received-paid','Merch\DashboardController@current_month_received_and_paid');
Route::get('dashboard/last-six-month-received-paid','Merch\DashboardController@last_six_month_received_and_paid');

Route::group(['prefix' => 'dashboard', 'namespace' => 'Merch'], function () {
    Route::get('unit-wise-summary', 'DashboardController@unit_wise_summary_data');
    Route::get('shipped-target-achieved', 'DashboardController@shipped_target_achieved');
    Route::get('unit-wise-daily-production', 'DashboardController@unit_wise_daily_production');
    Route::post('order-bom-incomplete', 'DashboardController@order_bom_incomplete');
    Route::post('unit-bom-order-list', 'DashboardController@unit_bom_order_list');
    Route::get('order-bom-details/{order_id}', 'DashboardController@bomMonitoringDetailsReport');
});

Route::get('verify-style-costing-approval-url', 'Merch\Style\StyleApprovalController@verify_approval_url')->withoutMiddleware(['auth']);
Route::get('verify-order-costing-approval-url', 'Merch\Orders\OrderCostingApprovalController@verify_approval_url')->withoutMiddleware(['auth']);
Route::get('verify-order-unit-change-approval-url', 'Merch\Orders\OrderUnitApprovalController@verify_approval_url')->withoutMiddleware(['auth']);
Route::get('verify-tna-email-url', 'Merch\TimeAction\TnaReportController@verify_approval_url')->withoutMiddleware(['auth']);
Route::get('verify-pi-tt-payment-approval-url', 'Merch\PITTPaymentApprovalController@verify_approval_url')->withoutMiddleware(['auth']);

/*
|--------------------------------------------------------------------------
| MERCHANDISING Dashboard
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'merchandising', 'namespace' => 'Merch'], function () {
    Route::get('/bi-dashboard', 'BI\DashboardController@index')->middleware(['permission:Manage Dashboard']);
});

/*
*--------------------------------------------------------------
* Style
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch/style', 'namespace' => 'Merch\Style'], function () {
    // Route::get('/', 'StyleController@showList');
    Route::get('/create', 'StyleController@showForm')->middleware(['permission:Manage Style|Create Style']);
    Route::get('/edit/{stl_id}', 'StyleController@editForm')->middleware(['permission:Manage Style|Edit Style']);
    Route::get('get_buyerAgent', 'StyleController@buyerAgent');

    // Route::get('style_new', 'StyleController@showForm');
    Route::post('check-style-no', 'StyleController@checkStlNo');
    Route::get('get-style-info', 'StyleController@getStyleInfo');
    Route::get('sample_season', 'StyleController@getSampleByBuyer');
    Route::get('remove_image/', 'StyleController@removeGalleryImage');
    Route::post('style_store', 'StyleController@store');
    Route::get('style_list_new', 'StyleController@showList')->middleware(['permission:Manage Style|Style List']);
    Route::get('style_list_attributes', 'StyleController@attributes')->middleware(['permission:Manage Style|Style List']);
    Route::get('style_list', 'StyleController@showListNew')->middleware(['permission:Manage Style|Style List']);
    Route::get('send-ie-to-thread-library-update/{stl_id}', 'StyleController@updateThreadLibraryStatus');
    // Route::get('style_list', function () {
    //     return view('merch.index');
    // })->middleware(['permission:Manage Style|Style List']);
    Route::get('/unlock-style/{style_id}', 'StyleController@unlockStyle');
    Route::get('style-costing-history/{stl_id}', 'StyleController@costingHistory');
    Route::get("delete/{id}", "StyleController@styleDelete");
    Route::get('sample_garments', 'StyleController@garmentsList');

    Route::post('style_list_data', 'StyleController@getData');
    Route::get('style_list_data_new', 'StyleController@getDataNew');
    Route::get('style_new_edit/{stl_id}', 'StyleController@styleDevelopmentEditForm');
    Route::post('style_update', 'StyleController@styleUpdate');

    Route::get('style-wise-order-list/{stl_id}', 'StyleController@stlOrdList');
    Route::get('order-ids-wise-order-list', 'StyleController@planOrdidSList');
    // Route::get('style_copy/{stl_id}', 'StyleController@styleCopyForm');

    Route::get('style_copy/{stl_id}', 'StyleController@styleNewCopyForm');
    Route::post('style_copy_store', 'StyleController@storeNewCopy');
    Route::get('style_copy_search', 'StyleController@styleNewCopySearchForm');

    Route::get('create_bulk', 'StyleController@styleBulkForm');
    // Route::get('style_copy_search', 'StyleController@styleCopySearchForm');
    Route::get('style_profile/{stl_id}', 'StyleController@getStyleProfile')->middleware(['permission:Manage Style|Style View']);

    Route::get('style_profile_test/{stl_id}', 'StyleController@getStyleProfileTest');

    // Route::get('find_bulk', 'StyleController@styleFindBulk');

    Route::post('bulk_store', 'StyleController@storeBulk');

    Route::get('product', 'StyleController@productList');
    Route::get('season', 'StyleController@seasonList');
    Route::get('wash', 'StyleController@washList');
    Route::get('fetchsizegroup/{buyerid}/{p_type}', 'StyleController@fetchSizeGroup');
    Route::get('fetchStyleSizeData/{style_id}', 'StyleController@fetchStyleSizeData');
    Route::post('fetchwashgroup', 'StyleController@fetchWashGroup');
    Route::get('sizegroup', 'StyleController@sizegroupList');
    Route::get('buyerlist', 'StyleController@buyerList');
    Route::get('get_brands_data', 'StyleController@getBrandsData');

    Route::get('get_sz_grp_modal_data', 'StyleController@getSzGrpModalData');
    Route::get('get_sz_grp_details', 'StyleController@getSzGrpDetails');
    Route::get('fetchspecialmechines', 'StyleController@fetchspecialmechines');

    Route::get('style-gallery', 'StyleController@styleGallery');

    // BOM
    Route::get('/bom-list', 'BOMController@index');
    Route::get("/bom-list-data", "BOMController@getListData");
    Route::get('bom/{id}', 'BOMController@show')->middleware(['permission:Manage Style|Create Style BOM']);
    Route::post('bom-ajax-store', 'BOMController@ajaxStore');
    Route::get('bom-single-view/{id}', 'BOMController@bomSingleView');

    // Costing
    Route::get('/costing-list', 'CostingController@index');
    Route::get("/costing-list-data", "CostingController@getListData");
    Route::get('costing/{id}', 'CostingController@show')->middleware(['permission:Manage Style|Create Style Costing']);
    Route::get('costing-by-single-style', 'CostingController@costingByStl')->middleware(['permission:Manage Style|Create Style Costing']);
    Route::post('costing-ajax-store', 'CostingController@ajaxStore');

    // bom & costing
    Route::get('bom-costing/{id}', 'BomCostingController@show')->middleware(['permission:Manage Style|Create Style BOM|Create Style Costing']);

    //approval
    Route::get('/style-approval-list', 'StyleApprovalController@list');
    Route::post('/style-approval-process-data', 'StyleApprovalController@process_data');
    Route::post('/change-style-approve-status', 'StyleApprovalController@changeStyleApproveStatus');
    Route::post('/style-bulk-process-approval', 'StyleApprovalController@processBulkApproval');
    Route::get('/style-costing-details/{mca_id}', 'StyleApprovalController@style_costing_details');

    // import file for costing and style
    Route::post('style-import', 'StyleImportController@import');
});

/*
*--------------------------------------------------------------
* Style Costing
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch', 'middleware' => ['permission:Create Style Costing']], function () {
    Route::get('/style-costing/{id}', 'StyleCostingController@show');
    Route::post('/style-costing', 'StyleCostingController@store');
    Route::get('/style-costing-by-single-style', 'StyleCostingController@sigleStyle');
    Route::get('/style-costing-by-single-quick-costing', 'StyleCostingController@sigleTemplate');
});

/*
*--------------------------------------------------------------
* Quick Costing
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch', 'middleware' => ['permission:Quick Costing']], function () {
    Route::resource('/quick-costing', 'QuickCostingController');
    Route::get('quick-costing-delete/{id}', 'QuickCostingController@destroy');
    Route::get('quick-costing-list', 'QuickCostingController@list');
});

/*
*--------------------------------------------------------------
* Order
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('orders', 'OrderController');
    Route::patch('orders/{order}/mark-as-tba', 'OrderController@markAsTba');
    Route::patch('orders/{order}/unmark-as-tba', 'OrderController@unmarkAsTba');
    Route::get('orders-list-attributes', 'OrderController@listAttributes');
    Route::get('orders-create-attributes', 'OrderController@createAttributes');
    Route::get('orders-create', 'OrderController@create_old');
    Route::post('orders-store', 'OrderController@ordStore');
    Route::get('orders-modify-info', 'OrderController@modify');
    Route::get('get-order-liability', 'OrderController@ordLiability');
    Route::post('orders-modify-update', 'OrderController@modifyUpdate');
    Route::post('order-ref-include', 'OrderController@ordRefInc');
    Route::post('order-ref-allocation', 'OrderController@ordRefAllocate');
    Route::get('orders/unlock-order/{order_id}', 'OrderController@unlockOrder');
    Route::get('orders_new', 'OrderController@indexNew');
    Route::get('orders/costingView/{id}/{view_type}', 'OrderController@costingView');
    Route::get('order-costing-view/{id}', 'OrderController@bomCostingProcess');
    Route::get('order-bom-pre-costing-data', 'OrderController@bomCostingData');
    Route::post('order-bom-pre-costing-data-update', 'OrderController@bomCostingUpdate');
    Route::get('orders/bom-generate/{id}/{view_type}', 'OrderController@bomView');
    Route::post('orders/sizeGroupAdd', 'OrderController@sizeGroupAdd');
    Route::get('monthReservatiionCheck', 'OrderController@monthReservatiionCheck');
    Route::post('/orders-list-data', 'OrderController@list');
    Route::get('/orders-list-data-new', 'OrderController@listNew');
    Route::get('unit-wise-style', 'Orders\OrderController@unitWiseStyle');
    Route::get('/orders-activity', 'OrderController@activityIndex');
    Route::get('orders-activity-list', 'OrderController@activityList');
    Route::get('orders/approval-history/{order_id}/{type}', 'OrderController@approvalHistory');
    // Route::get('orders/costing-approval-history/{order_id}', 'OrderController@approvalHistory');
    Route::get('order_copy_search', 'OrderController@orderCopySearchForm');
    Route::post('order_copy_store', 'OrderController@orderCopy');
    Route::get('unit-reservation-data', 'OrderController@unitReservtion');
    Route::post('check-reservation-for-unit-change', 'OrderController@checkReservtionForUnitChange');
    Route::get('orders/order-wise-po-list/{order_id}', 'OrderController@ordPoList');
    Route::get('orders/order-wise-po-info/{order_id}', 'OrderController@ordPoInfo');
    Route::get('orders/order-wise-booking-list/{order_id}', 'OrderController@ordBookList');
    Route::group(['prefix' => 'order', 'namespace' => 'Orders'], function () {
        //approval
        Route::get('/order-unit-approval-list', 'OrderUnitApprovalController@index');
        Route::post('/order-unit-approval-process-data', 'OrderUnitApprovalController@process_data');
        Route::post('/change-order-unit-approve-status', 'OrderUnitApprovalController@changeOrderUnitApproveStatus');
        Route::post('/order-unit-bulk-process-approval', 'OrderUnitApprovalController@processBulkApproval');
        Route::get('/order-details/{mca_id}', 'OrderUnitApprovalController@order_details');

        Route::get('/costing-approval-list', 'OrderCostingApprovalController@index');
        Route::post('/costing-approval-process-data', 'OrderCostingApprovalController@process_data');
        Route::post('/change-costing-approve-status', 'OrderCostingApprovalController@changeOrderCostingApproveStatus');
        Route::post('/costing-bulk-process-approval', 'OrderCostingApprovalController@processBulkApproval');
    });
    // order copy
    Route::post('orders-copy', 'OrderController@orderCopyNew');
    // Route::post('/order-create-n-reservation', 'OrderController@dirOrder');
});
// Route::get('merch/orders/mnthResCheck','Merch\OrderController@mnthResData');

// Route::get('orders/mnthResCheck/{id}', 'OrderController@mnthResCheck');

Route::group(['prefix' => 'merch/order', 'namespace' => 'Merch\Orders'], function () {
    Route::get("/delete/{id}", "OrderController@orderDelete");

    // BOM
    Route::get('/bom-list', 'BOMController@index');
    Route::post("/bom-list-data", "BOMController@getListData");
    Route::get('bom/{id}', 'BOMController@show');
    Route::get('orderSingleview/{id}', 'BOMController@orderSingleview');
    Route::post('bom-ajax-store', 'BOMController@ajaxStore');


    // Costing
    Route::get('/costing-list', 'CostingController@index');
    Route::get("/costing-list-data", "CostingController@getListData");
    Route::get('costing/{id}', 'CostingController@show');
    Route::get('costingSingleview/{id}', 'CostingController@costingSingleview');
    Route::post('costing-ajax-store', 'CostingController@ajaxStore');

});

/*
*--------------------------------------------------------------
* Order Costing
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::get('/order-costing/{id}', 'OrderCostingController@show');
    Route::post('/order-costing', 'OrderCostingController@store');
    Route::get('/order-costing-by-single-order', 'OrderCostingController@sigleOrder');
});

/*
*--------------------------------------------------------------
* Reservation
*--------------------------------------------------------------
*/

// Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
//     Route::resource('reservation', 'ReservationController');
//     Route::get('reservation_list_data', 'ReservationController@getData');
//     Route::get('reservation/order-entry/{resid}', 'ReservationController@orderEntry');
//     // Route::post('reservation/order-entry-store', 'ReservationController@orderStore');
//     Route::get('reservation/order-list/{resid}', 'ReservationController@orderList');
//     Route::get('check-reservation', 'ReservationController@checkForOrder');
//     Route::get('filter-wise-reservation', 'ReservationController@resFilter');
// });


Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('reservation', 'ReservationController');
    Route::get('/reservation-attributes','ReservationController@attributes');
    Route::get('/reservation-data-lists','ReservationController@dataTable');
    Route::get('/reservation-create','ReservationController@createNew');
    Route::post('/reservation-store','ReservationController@storeNew');


    Route::get('reservation-old', 'ReservationController@indexOld');
    Route::get('reservation_list_data', 'ReservationController@getData');
    Route::get('reservation/order-entry/{resid}', 'ReservationController@orderEntry');
    // Route::post('reservation/order-entry-store', 'ReservationController@orderStore');
    Route::get('reservation/order-list/{resid}', 'ReservationController@orderList');
    Route::get('check-reservation', 'ReservationController@checkForOrder');
    Route::get('filter-wise-reservation', 'ReservationController@resFilter');
});


/*
*--------------------------------------------------------------
* PO (Purchase Order)
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('po', 'POController');
    // Route::get('po/transfer_to_commercial/{id}', 'POController@transfer_to_commercial');
    Route::get('po-list-attributes', 'POController@listAttributes');
    Route::get('po-list', 'POController@list');
    Route::get('po-new', 'POController@newIndex');
    Route::get('po-new-data', 'POController@newData');
    // Route::get('po-export/{id}', 'POController@bomSingleView');
    Route::get('po-order', 'POController@orderWise');
    Route::post('po-process-text', 'POController@process');
    Route::post('import-sample-order-po-excel', 'POController@importSampleOrderPoExcel');
    // po data syn
    Route::get('po-price-log', 'POController@synIndex');
    Route::get('po-price-log-list', 'POController@synList');
    Route::post('po-data-syn', 'POController@poSyn');
    Route::get('po-size-breakdown', 'POController@sizeBreakdown');
    Route::get('single-po-size-breakdown', 'POController@poSizeQty');
    // all po delete
    Route::post('po-all-delete', 'POController@allPoDelete');
    // activity
    Route::get('/po-activity', 'POController@activityIndex');
    Route::get('/po-activity-list-old', 'POController@activityListOld');
    Route::get('/po-activity-list', 'POController@activityList');

    // po manual update
    Route::post('po-manual-update/{id}', 'POController@manualUpdate');
    //PO Profile
    Route::get('po-profile/{id}', 'POController@getPoProfile');
    Route::get('po-sheet/{id}', 'POController@download_report_pdf');
    // po delay code upload
    Route::get('po-priority-update', 'POController@delayCodeUpdate');
    Route::get('po-rfid-update', 'POController@poRfidUpdate');
    Route::get('po-hanger-status-update', 'POController@poHangerStatusUpdate');
    Route::get('po-quick-status-update', 'POController@poQuickUpdate');

    // BOM
    Route::get('po-bom/{id}', 'PO\BOMController@show');
    Route::post('po-bom-ajax-store', 'PO\BOMController@ajaxStore');

    // Costing
    Route::get('po-costing/{id}', 'PO\CostingController@show');
    Route::get('po-excel-view/{id}', 'PO\CostingController@single_view');
    Route::post('po-costing-ajax-store', 'PO\CostingController@ajaxStore');

    // PO Modify
    Route::get('po-modify/{po_id}', 'PoModifyController@edit');
    Route::post('po-modify-manual', 'PoModifyController@modifyManualUpdate');
    Route::post('po-modify-auto', 'PoModifyController@modifyAutoUpdate');
});

/*
*--------------------------------------------------------------
* PO (Purchase Order) Costing
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::get('/purchase-order-costing/{id}', 'PoCostingController@show');
    Route::post('/purchase-order-costing', 'PoCostingController@store');
    Route::get('/purchase-order-costing-by-single-po', 'PoCostingController@siglePoCost');
});

/*
*--------------------------------------------------------------
* Search
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch/search', 'namespace' => 'Merch\Search'], function () {
    Route::get('ajax-item-search', 'AjaxSearchController@item');
    Route::get('ajax-bom-item-search', 'AjaxSearchController@bomItem');
    Route::get('quick-item-search', 'AjaxSearchController@quickItemSearch');
    Route::get('ajax-supplier-article-search', 'AjaxSearchController@article');
    Route::get('ajax-buyer-wise-season-search', 'AjaxSearchController@buyerWiseSeason');
    Route::get('ajax-buyer-wise-style-season-search', 'AjaxSearchController@buyerStlSeason');
    Route::get('ajax-season-wise-style-search', 'AjaxSearchController@seasonWiseStyle');
    Route::get('ajax-style-wise-info', 'AjaxSearchController@styleInfo');
    Route::get('mbm-order-no', 'AjaxSearchController@orderNo');
    Route::get('get-order-search', 'AjaxSearchController@orderSearch');
    Route::get('buyer-order-info-list', 'AjaxSearchController@orderByrSearch');
    Route::get('buyer-style-info-list', 'AjaxSearchController@styleByrSearch');
    Route::get('style-info-by-id', 'AjaxSearchController@styleById');
    Route::get('style-wise-color-info/{stl_id}', 'AjaxSearchController@styleWiseColorInfo');
    Route::get('order-wise-po-color/{ord_id}', 'AjaxSearchController@poColorList');
    Route::get('order-wise-color-bom', 'AjaxSearchController@ordClrBom');
    Route::get('order-wise-color/{ord_id}', 'AjaxSearchController@colorList');
    Route::get('po-no', 'AjaxSearchController@poNo');
    Route::get('group-po-no', 'AjaxSearchController@groupPoNo');
    Route::get('bulk-style-no', 'AjaxSearchController@bulkStyleNo');
    Route::get('sample-courier-style', 'AjaxSearchController@sampleCourierStyles');
    Route::get('ajax-country-port-search', 'AjaxSearchController@port');
    Route::get('ajax-style-search', 'AjaxSearchController@styleSearch');
    Route::get('ajax-style-search-with-buyer-brand', 'AjaxSearchController@stlSearchWithR');
    Route::get('ajax-quick-costing-search', 'AjaxSearchController@templateSearch');
    Route::get('single-style-search', 'AjaxSearchController@singleStlSearch');
});


/*
*--------------------------------------------------------------
* Reports
*--------------------------------------------------------------
*/


Route::group(['prefix' => 'merch/reports', 'namespace' => 'Merch\Report'], function () {
    Route::get('/style_details_final', 'NewReportController@styleDetailsFinal');
    Route::get('style_details', 'NewReportController@styleDetails');
    Route::get('style_details_data', 'NewReportController@getData');
    Route::get('order_details', 'NewReportController@orderDetails');
});

/*
*--------------------------------------------------------------
* Page load
*--------------------------------------------------------------
*/
Route::get('merch/page-content-load', 'Merch\PageContentController@index');
/*
*--------------------------------------------------------------
* Setup
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch/setup', 'namespace' => 'Merch\Setup'], function () {

    //Sample type
    Route::get('sampletype', 'SampleController@sampleType');
    Route::post('sampletypestore', 'SampleController@sampletypeStore');
    Route::get('sampletypedelete/{clr_id}', 'SampleController@sampletypeDelete');
    Route::get('sampletypedit/{clr_id}', 'SampleController@sampletypeEdit');
    Route::post('sampletypeupdate', 'SampleController@sampletypeUpdate');
    Route::post('sampletypeupdate-ajax', 'SampleController@sampletypeUpdateAjax');
    Route::get('sampletypecheck', 'SampleController@sampletypeCheck');

    //Product Size
    Route::get('productsize', 'ProductsizeController@productSize');
    Route::get('productsize_brand_generate', 'ProductsizeController@brandGenerate');
    Route::post('productsizestore', 'ProductsizeController@productSizeStore');
    Route::get('sizegroupsave', 'ProductsizeController@sizegroupSave');
    Route::get('productsizedelete/{prdsz_id}', 'ProductsizeController@productSizeDelete');
    Route::get('productsizedit/{prdsz_id}', 'ProductsizeController@productSizeEdit');
    Route::post('productsizeupdate', 'ProductsizeController@productSizeUpdate');

    // Buyer
    Route::get('buyer_info', 'BuyerController@showForm');
    Route::match(['get', 'post'], 'buyer_info_store', 'BuyerController@buyerInfoStore');
    Route::post('ajax_save_buyer', 'BuyerController@ajaxSaveBuyer');
    Route::get('buyerinfo_listdata', 'BuyerController@buyerinfoListData');
    Route::get('buyer_profile/{buyer_id}', 'BuyerController@getBuyerProfile');
    Route::get('buyer_profile_pdf/{buyer_id}', 'BuyerController@pdfBuyer');
    Route::get('buyer_info_edit/{b_id}', 'BuyerController@buyerUpdate');
    Route::post('update', 'BuyerController@buyerUpdateAction');
    Route::get('buyerdelete/{b_id}', 'BuyerController@buyerDelete');

    Route::post('buyer-style-list', 'BuyerController@buyer_style_list');
    Route::post('buyer-sample-list', 'BuyerController@buyer_sample_list');
    Route::post('buyer-order-list', 'BuyerController@buyer_order_list');

    Route::resource('buyer', 'BuyerController');
    Route::post('buyer-update', 'BuyerController@update');
    //Agent
    Route::get('agent', 'AgentController@index');
    Route::post('ajax_save_agent', 'AgentController@ajaxSaveAgent');
    Route::get('agent_edit/{id}', 'AgentController@edit');
    Route::post('agent_update', 'AgentController@update');


    //product Type
    Route::get("product_type", "ProductTypeController@showForm");
    Route::post("product_type_store", "ProductTypeController@store");
    Route::get("product_type_edit/{id}", "ProductTypeController@edit");
    Route::post("product_type_update", "ProductTypeController@update");
    Route::post("product_type_update-ajax", "ProductTypeController@updateAjax");
    Route::get("product_type_delete/{id}", "ProductTypeController@destroy");

    //Garments Type
    Route::get("garments_type", "GarmentsTypeController@showForm");
    Route::post("garments_type_store", "GarmentsTypeController@store");
    Route::get("garments_type_edit/{id}", "GarmentsTypeController@edit");
    Route::post("garments_type_update", "GarmentsTypeController@update");
    Route::post("garments_type_update-ajax", "GarmentsTypeController@updateAjax");
    Route::get("garments_type_delete/{id}", "GarmentsTypeController@destroy");

    //Season Type
    Route::get("season", "SeasonController@showForm");
    Route::post("season_store", "SeasonController@store");
    Route::get("season_edit/{id}", "SeasonController@edit");
    Route::post("season_update", "SeasonController@update");
    Route::get("season_delete/{id}", "SeasonController@destroy");
    Route::get('season_input', 'SeasonController@searchSeason');

    //Supplier
    // Route::get('supplier', 'SupplierController@showForm');
    // Route::get('supplier_data', 'SupplierController@getData');
    // Route::post('supplier', 'SupplierController@saveData');
    // Route::post('ajax_save_supplier', 'SupplierController@ajaxSaveSupplier');
    // Route::get('supplier_delete/{sup_id}', 'SupplierController@SupplierDelete');
    // Route::get('supplier_edit/{sup_id}', 'SupplierController@SupplierEdit');
    // Route::post('supplier_update', 'SupplierController@ajaxUpdateSupplier');

    Route::resource('supplier', 'SupplierController');
    Route::get('supplier-list', 'SupplierController@list');
    Route::patch('supplier_status_change/{id}', 'SupplierController@statusChange');
    Route::post('supplier-update', 'SupplierController@update');


    //Materials item
    Route::get('item', 'MaterialController@itemForm'); ///New Vue file converts
    Route::get('item-old', 'MaterialController@itemFormOld');
    Route::get('item_data', 'MaterialController@itemData');
    Route::get('itemsDatas', 'MaterialController@itemsData'); ///New Vue file converts
    Route::get('items-index', 'MaterialController@indexItems');

    Route::post('item_store', 'MaterialController@itemStore');
    Route::post('item-store-new', 'MaterialController@itemStoreNew');  ///New Vue file converts
    Route::post('item_store_ajax', 'MaterialController@itemStoreAjax');
    Route::post('main_category_store', 'MaterialController@mainCategoryStore');
    Route::get('main_category_delete/{mcat_id}', 'MaterialController@mainCategoryDelete');
    Route::get('item_edit_ajax/{mcat_id}', 'MaterialController@itemEditAjax');
    Route::get('item_edit/{mcat_id}', 'MaterialController@itemEdit');
    Route::post('item_update', 'MaterialController@itemUpdate');
    Route::post("item_update-ajax", "MaterialController@updateAjax");
    Route::get('item_delete/{mcat_id}', 'MaterialController@itemDelete');
    Route::get('get_material_sub_cat_name_suggestion', 'MaterialController@getMaterialSubcategorySuggestion');

    //Materials Color
    Route::get('color', 'MaterialController@color');
    Route::get('color-index', 'MaterialController@indexColor');
    Route::post('colorstore', 'MaterialController@colorStore');
    Route::get('colordelete/{clr_id}', 'MaterialController@colorDelete');
    Route::get('coloredit/{clr_id}', 'MaterialController@colorEdit');
    Route::post('colorupdate', 'MaterialController@colorUpdate');

    //article
    Route::get('article-old', 'ArticleController@articleOld');
    Route::get('article-datas', 'ArticleController@articleData'); ///New Vue file converts
    Route::post('article-store-new', 'ArticleController@articleStoreNew');  ///New Vue file converts
    Route::get('article-index','ArticleController@articleIndex');

    Route::get('article/{sup_id}', 'ArticleController@articleOld');
    Route::get('article', 'ArticleController@articleForm');
    Route::post('article_store', 'ArticleController@articleStore');
    Route::post('ajax_save_article', 'ArticleController@articleAjaxStore');
    Route::get('article_edit/{type}/{a_id}', 'ArticleController@articleEdit');
    // Route::get('composition_edit/{a_id}', 'ArticleController@compositionEdit');
    // Route::get('construction_edit/{a_id}', 'ArticleController@constructionEdit');
    Route::post('article_update', 'ArticleController@articleUpdate');
    Route::post('article_update_ajax', 'ArticleController@updateAjax');
    Route::get('article_delete/{art_id}', 'ArticleController@articleDelete');

    // operation
    Route::get('operation', 'OperationController@operation');
    Route::post('operationstore', 'OperationController@operationStore');
    Route::get('operationdelete/{op_id}', 'OperationController@operationDelete');
    Route::get('operationedit/{op_id}', 'OperationController@operationEdit');
    Route::post('operationupdate', 'OperationController@operationUpdate');
    Route::post('operationupdate-ajax', 'OperationController@operationUpdateAjax');

    //Special Machine
    Route::get('spmachine', 'SpmachineController@spmachine');
    Route::post('spmachinestore', 'SpmachineController@spmachineStore');
    Route::get('spmachinedelete/{spmachine_id}', 'SpmachineController@spmachineDelete');
    Route::get('spmachineedit/{spmachine_id}', 'SpmachineController@spmachineEdit');
    Route::post('spmachineupdate', 'SpmachineController@spmachineUpdate');
    Route::post('spmachineupdate-ajax', 'SpmachineController@spmachineUpdateAjax');

    //Wash Category
    Route::get('wash_category', 'WashCategoryController@showForm');
    Route::post('wash_category_save', 'WashCategoryController@saveForm');
    Route::get('wash_category_edit/{id}', 'WashCategoryController@editForm');
    Route::post('wash_category_update', 'WashCategoryController@updateForm');
    Route::post('wash_category_update-ajax', 'WashCategoryController@updateAjax');
    Route::get('wash_category_delete/{id}', 'WashCategoryController@deleteEntry');

    //Wash Type
    Route::get('wash_type', 'WashTypeController@showForm');
    Route::post('wash_type', 'WashTypeController@saveForm');
    Route::get('wash_type_edit/{id}', 'WashTypeController@editForm');
    Route::post('wash_type_update', 'WashTypeController@updateForm');
    Route::post('wash_type_update-ajax', 'WashTypeController@updateAjax');
    Route::get('wash_type_delete/{id}', 'WashTypeController@deleteWash');
    Route::post('wash_category_add', 'WashTypeController@saveWashCategory');

    //stone setup
    Route::resource('stone_setup', 'StoneSetupController');
    Route::get('stone/category-list', 'StoneSetupController@getCategoryList');
    Route::post('stone/category-save', 'StoneSetupController@categorySave');
    Route::get('stone/type-list', 'StoneSetupController@getTypeList');
    Route::post('stone/type-save', 'StoneSetupController@typeSave');

    //Booking Terms
    Route::get('booking_terms', 'MrBookingTermsController@index');
    Route::post('booking_terms_store', 'MrBookingTermsController@bookingTermsStore');
    Route::get('booking_terms_edit/{id}', 'MrBookingTermsController@bookingTermsEdit');
    Route::post('booking_terms_update', 'MrBookingTermsController@bookingTermsUpdate');


    // TNA Library
    Route::get('tna_library', 'TimeActionController@timeActionForm');
    Route::post('tna_library_store', 'TimeActionController@libraryStore');
    Route::get('library_edit/{id}', 'TimeActionController@libraryEdit');
    Route::post('library_update', 'TimeActionController@libraryUpdate');
    Route::post('tna_library_update-ajax', 'TimeActionController@libraryUpdateAjax');
    Route::get('tna_library_delete/{id}', 'TimeActionController@libraryDelete');

    // TNA Template
    Route::get('tna_template', 'TimeActionController@templateForm');
    Route::post('tna_temp_store', 'TimeActionController@templateStore');
    Route::get('tna_template_edit/{id}', 'TimeActionController@templateEdit');
    Route::post('tna_template_update', 'TimeActionController@templateUpdate');
    Route::post('tna_template_update-ajax', 'TimeActionController@templateUpdateAjax');
    Route::get('tna_template_delete/{id}', 'TimeActionController@templateDelete');

    //Approval Hierarchy
    Route::get('approval', 'ApprovalController@showForm');
    Route::post('approval_store', 'ApprovalController@approvalStore');
    Route::get('approval_edit/{id}', 'ApprovalController@approvalEdit');
    Route::post('approval_update', 'ApprovalController@approvalUpdate');
    Route::get('approv_delete/{id}', 'ApprovalController@deleteApprov');

    Route::resource('team', 'TeamController');
    Route::get('buyer_wise_user_list/{buyer_id}', 'TeamController@buyer_wise_user_list');
    Route::post('buyer_wise_team_list', 'TeamController@buyer_wise_team_list');
    Route::post('user_wise_team_list', 'TeamController@user_wise_team_list');

    Route::resource('factory-capacity', 'FactoryCapacityController');

    //Buyer Notify
    Route::resource('buyer_notify_party', 'BuyerNotifyPartyController');
    Route::get('buyer_notify_party_list', 'BuyerNotifyPartyController@list');
   //Buyer Notify
    Route::resource('buyer_notify_contact', 'BuyerNotifyContactsController');
    Route::get('buyer_notify_contact_list', 'BuyerNotifyContactsController@list');

    Route::post('invoice_count_party', 'BuyerNotifyPartyController@invoiceCount');
    Route::post('update_check_party', 'BuyerNotifyPartyController@updateCheck');

    Route::post('invoice_count_contact', 'BuyerNotifyContactsController@invoiceCount');
    Route::post('update_check_contact', 'BuyerNotifyContactsController@updateCheck');


    //Tex Count
    Route::resource('tex_count', 'TexCountController')->except(['create', 'show', 'edit']);

    //Supplier Shade
    Route::resource('supplier_shade', 'SupplierShadeController');
    Route::get('supplier_shade-attributes', 'SupplierShadeController@attributes');
    Route::get('/supplier_shade-index-data', 'SupplierShadeController@indexList');

    //Size Measurement
    Route::resource('size_measurement', 'SizeMeasurementController');
    Route::post('excel_data_upload', 'SizeMeasurementController@excelDataUpload');
    Route::get('size_measurement_list','SizeMeasurementController@dataTable');



    //Tape color
    Route::resource('tape_color', 'TapeColorController');
    Route::post('tape_color/excel_data_upload', 'TapeColorController@excelDataUpload');

    //Thread brand
    Route::resource('thread_brand', 'ThreadBrandController');

    //Buyer Wise Item
    Route::resource('buyer_wise_item', 'BuyerWiseItemController');
    Route::resource('zipper_standard_size', 'ZipperStandardSizeController');

    // thread_tex_consumption
    Route::resource('thread_tex_consumption', 'ThreadTexConsumptionController')->except(['update']);
    Route::post('thread_tex_consumption_color_existence_check', 'ThreadTexConsumptionController@checkColorExistence');
    Route::post('thread_tex_consumption-update', 'ThreadTexConsumptionController@update');
    Route::get('get_supplier_by_id', 'ThreadTexConsumptionController@get_supplier_by_id');

    Route::get('thread_tex_consumption_datatable', 'ThreadTexConsumptionController@dataTable');
    Route::get('thread_tex_consumption_attributes', 'ThreadTexConsumptionController@attributes');
    Route::get('thread_tex_consumption_get', 'ThreadTexConsumptionController@get_data');
    Route::post('thread_tex_consumption_remarks', 'ThreadTexConsumptionController@storeRemarks');

    //Country
    Route::resource('country', 'CountryController');

    //Brand
    Route::delete('brand_delete/{id}', 'BuyerController@brand_delete');
    Route::post('brand_save', 'BuyerController@brand_save');
    Route::patch('brand_update/{id}', 'BuyerController@brand_update');

    // country wise carton setup
    Route::get('country-carton', 'CountryCartonController@index');

     //Buyer Wise Item
     Route::resource('buyer_wise_supplier', 'BuyerWiseSupplierController');
});

Route::group(['prefix' => 'merch/support', 'namespace' => 'Merch\Support'], function () {
     //Support BOM
     Route::resource('support_bom', 'SupportBOMController');
     Route::get('support_bom_data', 'SupportBOMController@getData');

     Route::get('merch_po_check', 'SupportMerchPoController@index');
     Route::post('merch_po_check', 'SupportMerchPoController@getPo');
});

Route::get('merch/dashboard', 'Merch\DashboardController@index');


//Brand
// Route::get('merch/setup/brand', 'Merch\Setup\BuyerController@brand');
Route::get('merch/setup/Buyer_brand', 'Merch\Setup\BuyerController@Buyer_brand');

Route::post('merch/setup/ajax_save_buyer_brand', 'Merch\Setup\BuyerController@ajaxSaveBuyerBrand');
//Brand Store
Route::post('merch/setup/brandstore', 'Merch\Setup\BuyerController@brandStore');
//Brand Update
Route::get('merch/setup/brandupdate/{b_id}', 'Merch\Setup\BuyerController@brandUpdate');
Route::post('merch/setup/brandUpdateAction', 'Merch\Setup\BuyerController@brandUpdateAction');
//Brand delete
Route::get('merch/setup/brand_delete/{br_id}', 'Merch\Setup\BuyerController@brandDelete');

//drawable items
Route::get('merch/setup/item_tab_index', 'Merch\Setup\MaterialController@itemTabIndex');
Route::post('merch/setup/item_tab_index_store', 'Merch\Setup\MaterialController@storeItemTabIndex');


//Article & Dimension Booking
// Route::get('merch/setup/articledimension', 'Merch\Setup\articledimensionController@article');


//Operation

Route::get('merch/style/fetchoperations', 'Merch\Setup\OperationController@fetchOperations');
// end


Route::get('merch/setup/sub_cat_by_main_cat', 'Merch\Setup\MaterialController@getSubCatByMainCat');
Route::get('merch/setup/item_code', 'Merch\Setup\MaterialController@itemCode');

//Materials Color & Size
Route::get('merch/setup/colorsize', 'Merch\Setup\MaterialController@colorSize');
Route::get('merch/setup/size', 'Merch\Setup\MaterialController@sizeForm');
Route::post('merch/setup/size', 'Merch\Setup\MaterialController@sizeStore');
Route::get('merch/setup/size_delete/{sz_id}', 'Merch\Setup\MaterialController@sizeDelete');
Route::get('merch/setup/size_edit/{sz_id}', 'Merch\Setup\MaterialController@sizeEdit');
Route::post('merch/setup/size_update', 'Merch\Setup\MaterialController@sizeUpdate');
Route::get('merch/setup/size_code', 'Merch\Setup\MaterialController@sizeCode');
Route::get('merch/setup/colors', 'Merch\Setup\MaterialController@index');
Route::get('merch/setup/colors-data', 'Merch\Setup\MaterialController@colorData');


//Article & Dimension Booking

Route::get('merch/setup/comp_delete/{com_id}', 'Merch\Setup\ArticleController@compositionDelete');
Route::get('merch/setup/cons_delete/{cons_id}', 'Merch\Setup\ArticleController@constructionDelete');

Route::get('merch/setup/size_by_item', 'Merch\Setup\ArticleController@getSizeByItem');
Route::get('merch/setup/size_by_item', 'Merch\Setup\ArticleController@getSizeByItem');
Route::get('merch/setup/article_by_supllier', 'Merch\Setup\ArticleController@getArticleBySupplier');
Route::get('merch/setup/composition_by_article', 'Merch\Setup\ArticleController@getCompByArticle');
Route::get('merch/setup/add_new_article', 'Merch\Setup\ArticleController@addNewByArticle');
Route::get('merch/setup/add_new_composition', 'Merch\Setup\ArticleController@addNewComposition');


//Executive Team Setup
Route::get('merch/setup/excecutive_team_setup', 'Merch\Setup\ExcecutiveTeamSetupController@index');
Route::get('merch/setup/excecutive/members', 'Merch\Setup\ExcecutiveTeamSetupController@memberList');
Route::get('merch/setup/excecutive/members_edit', 'Merch\Setup\ExcecutiveTeamSetupController@memberListEdit');
Route::post('merch/setup/excecutive/members_save', 'Merch\Setup\ExcecutiveTeamSetupController@StoreExcecutiveTeam');
Route::get('merch/setup/excecutive/edit_team/{id}', 'Merch\Setup\ExcecutiveTeamSetupController@editTeam');
Route::get('merch/setup/excecutive/delete_team/{id}', 'Merch\Setup\ExcecutiveTeamSetupController@deleteTeam');
Route::post('merch/setup/excecutive/members_update', 'Merch\Setup\ExcecutiveTeamSetupController@updateTeam');


#----------------- Capacity Reservation --------------#
#-------------------------------------------------------------#
Route::get('merch/reservation/reservation', 'Merch\Reservation\ReservationController@showForm');
Route::post('merch/reservation/reservation', 'Merch\Reservation\ReservationController@storeData');
Route::get('merch/reservation/reservation_list', 'Merch\Reservation\ReservationController@getReservationList');
Route::get('merch/reservation/reservation_list_data', 'Merch\Reservation\ReservationController@getReservationListData');
Route::get('merch/reservation/reservation_edit/{res_id}', 'Merch\Reservation\ReservationController@resEdit');
Route::post('merch/reservation/reservation_update', 'Merch\Reservation\ReservationController@resUpdate');



/*Route::get('merch/orders/order_entry/{res_id}', 'Merch\Orders\OrderController@orderEntry');
Route::get('merch/orders/order_entry_direct', 'Merch\Orders\OrderController@orderEntryDirect');
Route::get('merch/orders/order_quantity_direct', 'Merch\Orders\OrderController@orderQuantityDirect');

Route::post('merch/orders/order_entry_direct_save', 'Merch\Orders\OrderController@orderStoreDirect');*/

/*Route::post('merch/orders/order_entry', 'Merch\Orders\OrderController@orderStore');
Route::get('merch/orders/order_edit/{order_id}', 'Merch\Orders\OrderController@orderEdit');
Route::post('merch/orders/order_update', 'Merch\Orders\OrderController@orderUpdate');
Route::get('merch/orders/season_style', 'Merch\Orders\OrderController@styleList');
Route::get('merch/orders/season_style_direct', 'Merch\Orders\OrderController@styleListdirect');*/

/*Route::get('merch/order_edit/get_port_country_wise', 'Merch\Orders\OrderController@getCountryPorts');

Route::get('merch/orders/order_copy/{order_id}', 'Merch\Orders\OrderController@orderCopyForm');
Route::post('merch/orders/order_copy/{order_id}', 'Merch\Orders\OrderController@orderCopyStore');
Route::get('merch/orders/purchase_order/{order_id}', 'Merch\Orders\OrderController@poEntry');
Route::get('merch/orders/sub_style_generate', 'Merch\Orders\OrderController@generateSubStyle');
Route::post('merch/orders/purchase_order_store', 'Merch\Orders\OrderController@poStore');
Route::get('merch/orders/purchase_order_delete/{order_id}/{po_id}', 'Merch\Orders\OrderController@poDelete');


Route::get('merch/orders/get_size_list', 'Merch\Orders\OrderController@getSizeList');
Route::post('merch/orders/order_po_store', 'Merch\Orders\OrderController@poStoreWithBreakdown');
Route::get('merch/orders/get_selected_colors', 'Merch\Orders\OrderController@getSelectedColors');

Route::get('merch/orders/po/{order_id}/{po_id}/delete', 'Merch\Orders\OrderController@deletePO');

Route::get('merch/orders/get_po_edit_options', 'Merch\Orders\OrderController@getPoEditOptions');*/
//
/*
*--------------------------------------------------------------
* Time and Action
*--------------------------------------------------------------
*/


// TNA Order
Route::get('merch/time_action/tna_order_list',
    'Merch\TimeAction\TnaOrderController@tnaOrderList');
Route::post('merch/time_action/tna_order_list_data',
    'Merch\TimeAction\TnaOrderController@tnaOrderListData');
Route::get('merch/time_action/tna_order', 'Merch\TimeAction\TnaOrderController@orderForm');
// Route::get('merch/orders/po_edit_modal_data', 'Merch\Orders\OrderController@poEdit');
Route::get('merch/time_action/tna_order_edit/{id}',
    'Merch\TimeAction\TnaOrderController@tnaOrderEdit');
Route::post('merch/time_action/tna_order_update',
    'Merch\TimeAction\TnaOrderController@tnaOrderUpdate');
Route::get('merch/time_action/tna_order_delete/{id}',
    'Merch\TimeAction\TnaOrderController@tnaOrderDelete');
//TNA Status
Route::get('merch/time_action/tna_status', 'Merch\TimeAction\TnaStatusController@tnaShowStatus');
Route::get('merch/time_action/report_one', 'Merch\TimeAction\TnaReportController@index');
Route::post('merch/time_action/report_one_data', 'Merch\TimeAction\TnaReportController@report_one_data');
Route::get('merch/time_action/report_two', 'Merch\TimeAction\TnaReportController@report_two');
Route::post('merch/time_action/report_two_data', 'Merch\TimeAction\TnaReportController@report_two_data');
Route::post('merch/time_action/update_tna_action_data', 'Merch\TimeAction\TnaReportController@update_tna_action_data');
Route::get('merch/time_action/stage_history/{id}', 'Merch\TimeAction\TnaReportController@tnaActionHistory');
// Route::get('merch/time_action/send_email', 'Merch\TimeAction\TnaReportController@sendmail');

// Route::post('merch/orders/purchase_order_update', 'Merch\Orders\OrderController@poUpdate');
Route::get('merch/time_action/tna_generate1', 'Merch\TimeAction\TnaOrderController@tnaGenerate1');
Route::get('merch/time_action/tna_generate', 'Merch\TimeAction\TnaOrderController@tnaGenerate');
Route::get('merch/time_action/templates_list', 'Merch\TimeAction\TnaOrderController@templatesList');


Route::post('merch/time_action/tna_generate_store', 'Merch\TimeAction\TnaOrderController@tnaGenerateStore');

//Proforma Invoice
Route::get('merch/proforma_invoice_new/', 'Merch\ProformaInvoice\ProformaInvoiceController@showList');
Route::get('merch/proforma_invoice-attributes', 'Merch\ProformaInvoice\ProformaInvoiceController@attributes');
Route::get('merch/proforma_invoice/', 'Merch\ProformaInvoice\ProformaInvoiceController@showListNew');
// Route::get('merch/proforma_invoice', function () {
//     return view('merch.index');
// });
Route::get('merch/proforma_invoice/getPIListDataNew', 'Merch\ProformaInvoice\ProformaInvoiceController@getPIListDataNew');
Route::get('merch/proforma_invoice/pi-review-data', 'Merch\ProformaInvoice\ProformaInvoiceController@getPIListReveiwData');
Route::get('merch/proforma_invoice/lc_amend_file/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@downloadAmendLcFiles');
Route::get('merch/proforma_invoice/transfer-to-commercial-or-store/{id}/{send}', 'Merch\ProformaInvoice\ProformaInvoiceController@transfer_to_commercial_or_store');
Route::get('merch/proforma_invoice/show-order-list/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@show_order_list');
Route::get('merch/proforma_invoice/show-order-po-list/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@show_order_po_list');
Route::get('merch/proforma_invoice/form', 'Merch\ProformaInvoice\ProformaInvoiceController@showForm');
// Route::get('merch/proforma_invoice/getbookinglist', 'Merch\ProformaInvoice\ProformaInvoiceController@getBookingList');
/// invoice ////
Route::get('merch/proforma_invoice/getbookinglist', 'Merch\ProformaInvoice\ProformaInvoiceController@getBookingItemwise');
Route::get('merch/proforma_invoice/get-booking-list/{search_booking_no}', 'Merch\ProformaInvoice\ProformaInvoiceController@get_pi_booking_list');
Route::get('merch/proforma_invoice/get-booking-order-list/{booking_no}', 'Merch\ProformaInvoice\ProformaInvoiceController@getBookingOrderList');
// c & b approval
Route::post('merch/proforma_invoice/c_n_b_approval', 'Merch\ProformaInvoice\ProformaInvoiceController@cNbApproval');
///////

Route::get('merch/proforma_invoice/getBookingItemPi', 'Merch\ProformaInvoice\ProformaInvoiceController@getBookingItemPi');
Route::get('merch/proforma_invoice/edit/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@edit');
Route::get('merch/proforma_invoice/delete/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@delete');
Route::get('merch/proforma_invoice/pi_report/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@pIReport');
Route::get('merch/proforma_invoice/pi_report_new/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@pIReportNew');
Route::post('merch/proforma_invoice/update', 'Merch\ProformaInvoice\ProformaInvoiceController@update');
Route::get('merch/proforma_invoice/deleteFile/{id}', 'Merch\ProformaInvoice\ProformaInvoiceController@deleteFile');
Route::post('merch/proforma_invoice/store', 'Merch\ProformaInvoice\ProformaInvoiceController@store');
Route::get('merch/proforma_invoice/getPIListData', 'Merch\ProformaInvoice\ProformaInvoiceController@getPIListData');
Route::post('merch/proforma-invoice/check-pi-no', 'Merch\ProformaInvoice\ProformaInvoiceController@checkPi');

Route::post('merch/pi-common-booking', 'Merch\PIController@commonPiStore');
Route::post('merch/pi-update-common-booking', 'Merch\PIController@commonPiUpdate');
/*
*--------------------------------------------------------------
* PI
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('pi', 'PIController');
    Route::post('pi-data-update', 'PIController@update');
    Route::get('pi-delete/{id}', 'PIController@piDelete');
    Route::get('pi-edit/{id}', 'PIController@edit');
    Route::get('booking-place-info', 'PIController@bookingInfo');
    Route::post('selected-booking-info', 'PIController@selectedBook');
    Route::get('pi-wise-files/{id}', 'PIController@piFile');
    Route::get('pi-wise-order-consumption/{id}', 'PIController@piOrdCons');
    Route::post('pi-wise-order-consumption-update', 'PIController@piOrdConsUpdate');
    Route::post('pi-wise-files-store', 'PIController@piFileStore');
    // Route::get('manual-pi', 'PIController@manual_pi');

    // Route::post('selected-manual-pi-item-booking', 'PIController@seletedItem');
    // Route::post('selected-manual-pi-group-item-booking', 'PIController@seletedGroupItem');
    // Route::post('manual-pi-booking', 'PIController@manual_pi_store');
    Route::post('common-pi-booking', 'PIController@commonStore');

    Route::get('pi-partial-create/{booking_no}', 'PIController@partialPIBooking');
    Route::post('pi-partial-data-store', 'PIController@partialPIStore');
    // direct pi
    Route::resource('direct-pi', 'DirectPiController');
    Route::get('search-order-po-autocomplete', 'DirectPiController@searchOrder');
    Route::get('booking/search', 'DirectPiController@bookingSearch');
    Route::get('booking/get-peinding-list', 'DirectPiController@getPeindingList');
    Route::get('style-ex-factory-wise-search', 'DirectPiController@searchStlOrder');
    // pi copy
    Route::get('pi-revise/{id}', 'PIController@reviseIndex');
    Route::get('pi-revise-data/{id}', 'PIController@reviseData');
    Route::post('pi-revise-common-store', 'PIController@commonPiRevise');


    Route::get('proforma-invoice/tt-payment-approval-list', 'PITTPaymentApprovalController@index');
    Route::get('proforma-invoice/pi_approval_report/{pi_id}', 'PITTPaymentApprovalController@pIReport');
    Route::post('proforma-invoice/tt-payment-approval-process-data', 'PITTPaymentApprovalController@process_data');
    Route::post('proforma-invoice/change-tt-payment-approve-status', 'PITTPaymentApprovalController@changeApproveStatus');
    Route::post('proforma-invoice/tt-payment-bulk-process-approval', 'PITTPaymentApprovalController@processBulkApproval');

});

Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::get('manual-pi', 'ManualPIController@create');
    Route::get('manual-pi-order-get-item', 'ManualPIController@getItem');
    Route::post('selected-order-item-manual-pi', 'ManualPIController@seletedItem');
    Route::post('manual-pi-store', 'ManualPIController@store');
    Route::post('manual-pi-common-store', 'ManualPIController@commonStore');
});
Route::resource('merch/block_pi', 'Merch\ProformaInvoice\BlockPiController');
Route::post('merch/block_pi_update/{id}', 'Merch\ProformaInvoice\BlockPiController@update');
Route::get('merch/get_buyer_wise_contract/{id}', 'Merch\ProformaInvoice\BlockPiController@getByrContract');
Route::get('merch/get_contract_wise_order/{id}', 'Merch\ProformaInvoice\BlockPiController@get_contract_wise_order');
Route::get('merch/get_block_pi', 'Merch\ProformaInvoice\BlockPiController@get_block_pi');
//Costing History
Route::get('merch/costing-compare/', 'Merch\Costing\CostingController@showList');
Route::get('merch/costing-compare/{id}', 'Merch\Costing\CostingController@orderWiseCosting');
Route::post('merch/costing/list-data', 'Merch\Costing\CostingController@listData');


/*
*--------------------------------------------------------------
* Order Booking
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('order-booking', 'OrderBookingController');
    Route::get('order-booking-create-attributes', 'OrderBookingController@createAttributes');
    Route::get('order-booking-get-item', 'OrderBookingController@getItem');
    Route::post('thread-stock-data', 'OrderBookingController@threadStockData');
    Route::post('thread-all-stock-data', 'OrderBookingController@threadAllStockData');
    Route::post('thread-details-stock-data', 'OrderBookingController@threadDetailsStockData');
    Route::post('thread-library-data', 'OrderBookingController@fetchThreadLibraryData');
    Route::get('thread-tex-data/{id}', 'OrderBookingController@fetchThreadTexData');
    Route::post('selected-order-item-booking', 'OrderBookingController@seletedItem');
    Route::post('selected-order-item-details', 'OrderBookingController@seletedItemDetails');
    Route::post('selected-order-group-item-booking', 'OrderBookingController@seletedGroupItem');
    Route::post('order-greige-booking', 'OrderBookingController@greigeStore');
    Route::post('order-greige-booking-update', 'OrderBookingController@greigeUpdate');
    Route::post('order-common-booking', 'OrderBookingController@commonStore');
    Route::post('order-partial-common-booking', 'OrderBookingController@commonPartialBookingStore');
    Route::post('order-partial-global-booking', 'OrderBookingController@commonPartialGlobalBookingStore');
    Route::post('order-common-booking-update', 'OrderBookingController@commonUpdate');
    Route::post('order-booking-global-update', 'OrderBookingController@globalUpdate');
    Route::post('thread-consumption-data', 'OrderBookingController@thread_consumption_data');
    Route::post('thread-additional-consumption-data', 'OrderBookingController@thread_additional_consumption_data');
    Route::get('order-booking-remaining-qty/{id}', 'OrderBookingController@edit_partial_booking');
    Route::get('order-booking-increased-qty/{id}', 'OrderBookingController@bookingIncreasedQty');

    // greige to assort booking
    Route::get('order-assort-booking/{id}', 'OrderBookingController@greigeToassort');
    Route::post('order-assort-booking-report', 'OrderBookingController@greigeToassortReport');

    // item-wise-stock-check
    Route::get('item-wise-stock-check', 'OrderBookingController@getStock');
    Route::get('buyer-article-wise-stock', 'OrderBookingController@getArtStock');
    Route::get('buyer-article-wise-inventory-stock', 'OrderBookingController@getArtInvStock');
    Route::get('color-article-wise-stock', 'OrderBookingController@clrArtStock');
    Route::post('order-po-list', 'OrderBookingController@order_po_list');

    //New Booking
     Route::prefix('new-booking')->name('new_booking.')->group(function () {
        Route::get('thread-stock-data', 'NewBooking\NewBookingController@threadStockData')->name('thread.stock.data');
        Route::get('attributes', 'NewBooking\NewBookingController@attributes')->name('attributes');
        Route::get('color-list', 'NewBooking\NewBookingController@colorList')->name('color.list');
        Route::get('supplier-articles/{supplierId}', 'NewBooking\NewBookingController@supplierArticles')->name('supplier.articles');
        Route::get('buyer-items/{buyerId}', 'NewBooking\NewBookingController@buyerItems')->name('buyer.items');
        Route::get('order-wise-item-list', 'NewBooking\NewBookingController@orderWiseItemList')->name('order.wise.item.list');
        Route::get('items/{id}', 'NewBooking\NewBookingController@editBookingItems')->name('items');
        Route::post('generate-item-booking-data', 'NewBooking\NewBookingController@generateItemBookingData')->name('generate.item.booking.data');
        Route::resource('/', 'NewBooking\NewBookingController')->parameters(['' => 'new_booking'])->names('');
    });

    //New PI
     Route::prefix('new-pi')->name('new_pi.')->group(function () {
        Route::get('attributes', 'NewBooking\NewPIController@attributes')->name('attributes');
        Route::get('generate-item-pi-data', 'NewBooking\NewPIController@generateItemPIData')->name('generate.item.pi.data');
        Route::get('items/{id}', 'NewBooking\NewPIController@editPiItems')->name('items');
        Route::get('revise/{id}', 'NewBooking\NewPIController@revisePI')->name('revise');
        Route::post('revise', 'NewBooking\NewPIController@createRevisePI')->name('create.revise');
        Route::get('revise-items/{id}', 'NewBooking\NewPIController@revisePiItems')->name('revise');
        Route::get('cancel/{id}', 'NewBooking\NewPIController@cancelPiItems')->name('cancel');
        Route::resource('/', 'NewBooking\NewPIController')->parameters(['' => 'new_pi'])->names('');
    });
});

/*
*--------------------------------------------------------------
* Order Tracking
*--------------------------------------------------------------
*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::group([ 'namespace' => 'Foc'], function () {
        Route::get('/foc-tracking-old', 'FocTrackingController@index_old');
        Route::resource('/foc-tracking', 'FocTrackingController');
        Route::get('/foc-tracking-data', 'FocTrackingController@dataIndex');
        Route::get('/foc-tracking-data-lists','FocTrackingController@dataTable');
        Route::get('/foc-tracking-data-list', 'FocTrackingController@dataList');
        Route::get('/foc-tracking-get-style', 'FocTrackingController@get_style');
        Route::get('/foc-tracking-get-article', 'FocTrackingController@get_article');
        Route::get('/foc-tracking-get-sales-contract', 'FocTrackingController@get_sales_contract');
    });
    Route::group([ 'namespace' => 'OthersOrder'], function () {
        Route::resource('/others-order', 'OthersOrderController');
        Route::get('/others-order-get-style', 'OthersOrderController@get_style');
        Route::get('/others-order-get-article', 'OthersOrderController@get_article');
        Route::get('/others-order-get-sales-contract', 'OthersOrderController@get_sales_contract');
    });
    Route::resource('order-tracking', 'OrderTrackingController');
    Route::get('order-tracking-get-item', 'OrderTrackingController@getItem');
    Route::post('order-tracking-sent-commercial', 'OrderTrackingController@sendComm');
    Route::post('selected-order-item-tracking', 'OrderTrackingController@seletedItem');
    Route::post('selected-order-group-item-tracking', 'OrderTrackingController@seletedGroupItem');
    Route::post('order-greige-tracking', 'OrderTrackingController@greigeStore');
    Route::post('order-greige-tracking-update', 'OrderTrackingController@greigeUpdate');
    Route::post('order-common-tracking', 'OrderTrackingController@commonStore');
    Route::post('order-common-tracking-update', 'OrderTrackingController@commonUpdate');
    Route::post('order-tracking-global-update', 'OrderTrackingController@globalUpdate');
    Route::post('thread-tracking-consumption-data', 'OrderTrackingController@thread_consumption_data');

    // greige to assort booking
    Route::get('order-assort-tracking/{id}', 'OrderTrackingController@greigeToassort');
    Route::post('order-assort-tracking-report', 'OrderTrackingController@greigeToassortReport');

    Route::get('get_sample_list', 'OrderTrackingController@get_sample_list');
    Route::get('getSampleWiseSizeData', 'OrderTrackingController@getSampleWiseSizeData');
    Route::get('getSampleWiseSizeDataForZipper', 'OrderTrackingController@getSampleWiseSizeDataForZipper');

});


// booking
#-------------------------------------------------------------#
Route::get("merch/order_booking", "Merch\OrderBooking\OrderBookingController@showList");
Route::post("merch/order_booking_data", "Merch\OrderBooking\OrderBookingController@getListData");
Route::get("merch/order_booking/{id}/create", "Merch\OrderBooking\OrderBookingController@showForm");
Route::post("merch/order_booking/{id}/create", "Merch\OrderBooking\OrderBookingController@store");
Route::get("merch/order_booking/{id}/edit", "Merch\OrderBooking\OrderBookingController@editForm");


#-------------------------------------------------------------#
Route::get("merch/order_po_booking_new", "Merch\OrderBooking\OrderPoBookingController@showList");
// Route::get("merch/order_po_booking", "Merch\OrderBooking\OrderPoBookingController@showListNew");
Route::get('merch/order_po_booking', function () {
    return view('merch.index');
});

Route::patch("merch/order_po_booking_new/{bookingMaster}/sent-to-store", "Merch\OrderBooking\OrderPoBookingController@sentToStore");
Route::patch("merch/order_po_booking_new/{bookingMaster}/return-to-merch", "Merch\OrderBooking\OrderPoBookingController@returnToMerch");

Route::get("merch/order_po_booking/download-files/{booking}", "Merch\NewBooking\NewBookingController@downloadFiles");
Route::get("merch/order_po_booking/booking_report_new/{booking}", "Merch\NewBooking\NewBookingController@bookingReport");

Route::get("merch/order-po-booking-list-attributes", "Merch\OrderBooking\OrderPoBookingController@listAttributes");
Route::get("merch/order_po_booking/getPoOrderListDataNew", "Merch\OrderBooking\OrderPoBookingController@getPoOrderListDataNew");
Route::get("merch/order_sample_tracking", "Merch\OrderBooking\OrderPoBookingController@showTrackingList");

Route::get("merch/order_po_booking/getSupOrderList", "Merch\OrderBooking\OrderPoBookingController@getSupOrderList");
Route::get("merch/order_po_booking/showForm", "Merch\OrderBooking\OrderPoBookingController@showForm");
#---------------------------#
Route::get('merch/buyer-supplier/{id}', "Merch\OrderBooking\OrderPoBookingController@getSupplier");

Route::get("merch/order_po_booking/getPoOrderItem2", "Merch\OrderBooking\OrderPoBookingController@getPoOrderItem2");
Route::get("merch/order_po_booking/getPoOrderItem3", "Merch\OrderBooking\OrderPoBookingController@getPoOrderItem3");

#---------------------------#

Route::get("merch/order_po_booking/getPoOrderItem", "Merch\OrderBooking\OrderPoBookingController@getPoOrderItem");
Route::post("merch/order_po_booking/store", "Merch\OrderBooking\OrderPoBookingController@store");

Route::post("merch/order_po_booking/update", "Merch\OrderBooking\OrderPoBookingController@update");
Route::get("merch/order_po_booking/getPoOrderInfo", "Merch\OrderBooking\OrderPoBookingController@getPoOrderInfo");
Route::get("merch/order_po_booking/getPoOrderListData", "Merch\OrderBooking\OrderPoBookingController@getPoOrderListData");
Route::get("merch/order_sample_tracking/getSampleOrderListData", "Merch\OrderBooking\OrderPoBookingController@getSampleOrderListData");

Route::get("merch/order_po_booking/edit/{poBookingId}", "Merch\OrderBooking\OrderPoBookingController@poBookingEdit");
Route::get("merch/order_po_booking/confirm/{poBookingId}", "Merch\OrderBooking\OrderPoBookingController@confirm");
Route::post("merch/order_po_booking/confirm_store/{poBookingId}", "Merch\OrderBooking\OrderPoBookingController@confirmStore");
Route::get("merch/order_po_booking/booking_report/{bookingId}", "Merch\OrderBooking\OrderPoBookingController@bookingReport");
Route::get("merch/order_po_booking/booking_pdf_excel_report/{bookingId}/{type}", "Merch\OrderBooking\OrderPoBookingController@bookingPdfExcelReport")->name('order-po-booking-report');
Route::get("merch/order_po_booking/test-pdf", "Merch\OrderBooking\OrderPoBookingController@testPdf");
Route::get("merch/order_po_booking/delete/{mr_booking_id}", "Merch\OrderBooking\OrderPoBookingController@deleteBooking");

Route::get('merch/order_profile', 'Merch\OrderProfile\ProfileController@index');
// Route::get('merch/orders/order_profile_data','Merch\OrderProfile\ProfileController@orderProfileData');
// Route::get('merch/orders/order_profile_show/{id}','Merch\OrderProfile\ProfileController@orderProfileShow');
// Route::get('merch/orders/order_profile_pdf/{id}','Merch\OrderProfile\ProfileController@orderProfilePdf');

/*-------------------order color and size breakdown-------------*/
// Route::get('merch/order_breakdown','Merch\OrderBreakdown\OrderBreakDownController@index');
// Route::get('merch/getOrder','Merch\OrderBreakdown\OrderBreakDownController@orderData');
// Route::get('merch/order_breakdown/show/{id}','Merch\OrderBreakdown\OrderBreakDownController@show');
// Route::post('merch/order_breakdown_store','Merch\OrderBreakdown\OrderBreakDownController@store');
// Route::get('merch/order_breakdown_edit/{id}','Merch\OrderBreakdown\OrderBreakDownController@edit');
// Route::post('merch/order_breakdown_update','Merch\OrderBreakdown\OrderBreakDownController@update');

Route::get('merch/order_breakdown', 'Merch\OrderBreakdown\OrderBreakDownControllerNew@index');
Route::get('merch/getOrder', 'Merch\OrderBreakdown\OrderBreakDownControllerNew@orderData');
Route::get('merch/order_breakdown/show/{id}', 'Merch\OrderBreakdown\OrderBreakDownControllerNew@show');
Route::post('merch/order_breakdown_store', 'Merch\OrderBreakdown\OrderBreakDownControllerNew@store');
Route::get('merch/order_breakdown_edit/{id}', 'Merch\OrderBreakdown\OrderBreakDownControllerNew@edit');
Route::post('merch/order_breakdown_update', 'Merch\OrderBreakdown\OrderBreakDownControllerNew@update');

Route::get('merch/order_booking_edit/{id}', 'Merch\OrderBooking\OrderBookingController@edit');
Route::post('merch/order_booking_update', 'Merch\OrderBooking\OrderBookingController@update');

// order bom details
Route::resource('order-bom-details', "Merch\OrderBOM\OrderBomDetailsController");
Route::get('merch/order_bom/single-order-details-info', "Merch\OrderBOM\OrderBomDetailsController@orderIdItemIdWise");
Route::get('merch/order_bom/item-wise-size-group', "Merch\OrderBOM\OrderBomDetailsController@itemWiseSizeGroup");
Route::get('merch/order_bom/item-wise-placement', "Merch\OrderBOM\OrderBomDetailsController@itemWisePlacement");

//MERCHANDISING reporting

Route::get('merch/report/report_view', "Merch\Report\ReportController@getReport");
Route::get('merch/report/loadvscapacity', "Merch\Report\LoadVsCapacity@capacityLoad")->middleware(['permission:Manage Report|Load Vs Capacity']);
Route::get('merch/report/order_details', "Merch\Report\LoadVsCapacity@orderDetailsReport")->middleware(['permission:Manage Report|Order Details']);
Route::get('merch/report/style_report', "Merch\Report\LoadVsCapacity@styleDetailsReport")->middleware(['permission:Manage Report|Style Details']);
Route::get('merch/report/production_status', "Merch\Report\productionUpdateControllar@productionUpdate")->middleware(['permission:Manage Report|Production Status']);
Route::get('merch/report/order_po_details', "Merch\Report\LoadVsCapacity@orderPoDetailsReport")->middleware(['permission:Manage Report|order_po_details']);
Route::get('merch/report/buyerwisereservation', "Merch\Report\ReservationSummaryController@buyerReservation")->middleware(['permission:Manage Report|Capacity Utilization']);

//Reports
Route::get('merch/reports/item-wise-issue', 'Merch\Reports\ReportBuilderController@itemIssue');
// Route::get('merch/reports/builder', 'Merch\Reports\ReportBuilderController@index');
// Route::get('merch/reports/builder', function () {
//     return view('store_inventory.index');
// });
Route::get('merch/reports/builder', 'Merch\Reports\ReportBuilderController@index');
Route::get('merch/reports/builder-attributes', 'Merch\Reports\ReportBuilderController@attributes');
Route::get('merch/reports/builder/data', 'Merch\Reports\ReportBuilderController@report_data');
Route::get('merch/reports/builder/tna_style_order_templates_data', 'Merch\Reports\ReportBuilderController@tna_style_order_templates_data');
Route::get('merch/reports/builder/style_wise_order_list', 'Merch\Reports\ReportBuilderController@style_wise_order_list');
Route::post('merch/reports/builder/tna_traffic_light_report_data', 'Merch\Reports\ReportBuilderController@tnaTrafficLightReport');
Route::post('merch/reports/builder/store-tna-action-data', 'Merch\Reports\ReportBuilderController@store_tna_action_data');
Route::post('merch/reports/builder/get_dependent_data', 'Merch\Reports\ReportBuilderController@getDependentDataList');
Route::get('merch/reports/builder/capacity_utilization_order_details_report_data', 'Merch\Reports\ReportBuilderController@capacity_utilization_order_details_report_data');
Route::get('merch/reports/builder/capacity_utilization_order_po_details_report_data', 'Merch\Reports\ReportBuilderController@capacity_utilization_order_po_details_report_data');
Route::get('merch/reports/builder/bom_monitoring_booking_data/{order_id}/{bm_cost_bk_id}', 'Merch\Reports\ReportBuilderController@bom_monitoring_booking_data');
Route::get('merch/reports/builder/order-bom-details/{order_id}', 'Merch\Reports\ReportBuilderController@orderBomDetailReport');
Route::post('merch/reports/builder/order-item-details', 'Merch\Reports\ReportBuilderController@orderItemDetailReport');
Route::get('merch/reports/builder/style-reconciliation', 'Merch\Reports\ReportBuilderController@styleReconciliation');





//Query
Route::group(['prefix' => 'merch/query/', 'namespace' => 'Merch\Query'], function () {

    Route::get('/', 'QueryController@merchQuery');
    //order
    Route::get('merch_order_query', 'OrderQueryController@merchOrderQuery');
    Route::get('merch_order_query_unit', 'OrderQueryController@merchOrderQueryUnit');
    Route::get('merch_order_query_buyer', 'OrderQueryController@merchOrderQueryBuyer');
    Route::get('merch_order_query_order', 'OrderQueryController@merchOrderQueryOrder');
    Route::get('merch_order_query_listorder', 'OrderQueryController@merchOrderQueryListOrder');
    //style
    Route::get('merch_style_query', 'StyleQueryController@merchStyleQuery');
    Route::get('merch_style_query_buyer', 'StyleQueryController@merchStyleQueryBuyer');
    Route::get('merch_style_query_style', 'StyleQueryController@merchStyleQueryStyle');
    Route::get('merch_style_query_liststyle', 'StyleQueryController@merchStyleQueryListStyle');
    Route::get('prod-style-info', 'StyleQueryController@prodStl');
    //reservation
    Route::get('merch_resv_query', 'ResvQueryController@merchResvQuery');
    Route::get('merch_resv_query_unit', 'ResvQueryController@merchResvQueryUnit');
    Route::get('merch_resv_query_buyer', 'ResvQueryController@merchResvQueryBuyer');
    Route::get('merch_resv_query_resv', 'ResvQueryController@merchResvQueryResv');
    Route::get('merch_resv_query_listresv', 'ResvQueryController@merchResvQueryListResv');

    //purchase order
    Route::get('merch_po_query', 'PoQueryController@merchPoQuery');
    Route::get('merch_po_query_country', 'PoQueryController@merchPoQueryCountry');
    Route::get('merch_po_query_po', 'PoQueryController@merchPoQueryPo');
    Route::get('merch_po_query_listpo', 'PoQueryController@merchPoQueryListPo');

    //order by team
    Route::get('merch_team_query', 'TeamQueryController@merchTeamQuery');
    Route::get('merch_team_query_unit', 'TeamQueryController@merchTeamQueryUnit');
    Route::get('merch_team_query_team', 'TeamQueryController@merchTeamQueryTeam');
    Route::get('merch_team_query_executive', 'TeamQueryController@merchTeamQueryExecutive');
    Route::get('merch_team_query_order', 'TeamQueryController@merchTeamQueryOrder');
    Route::get('merch_team_query_listorder', 'TeamQueryController@merchTeamQueryListOrder');

    //pi
    Route::get('merch_pi_query', 'PiQueryController@merchPiQuery');
    Route::get('merch_pi_query_unit', 'PiQueryController@merchPiQueryUnit');
    Route::get('merch_pi_query_buyer', 'PiQueryController@merchPiQueryBuyer');
    Route::get('merch_pi_query_supplier', 'PiQueryController@merchPiQuerySupplier');
    Route::get('merch_pi_query_pi', 'PiQueryController@merchPiQueryPi');
    Route::get('merch_pi_query_listpi', 'PiQueryController@merchPiQueryListPi');

    //order booking
    Route::get('merch_ob_query', 'BookingQueryController@merchBookingQuery');
    Route::get('merch_ob_query_unit', 'BookingQueryController@merchBookingQueryUnit');
    Route::get('merch_ob_query_buyer', 'BookingQueryController@merchBookingQueryBuyer');
    Route::get('merch_ob_query_supplier', 'BookingQueryController@merchBookingQuerySupplier');
    Route::get('merch_ob_query_ob', 'BookingQueryController@merchBookingQueryBooking');
    Route::get('merch_ob_query_listob', 'BookingQueryController@merchBookingQueryListBooking');


});


Route::get('merch/report/report_view/tna_due_report', "Merch\Report\TimeActionDueReportController@tnaDueViewReport");
Route::get('merch/report/tna_report_ajax_call', "Merch\Report\TimeActionDueReportController@tnaDueReportResult");


//sales contract merch

Route::get('merch/sales_contract/amendment_report_pdf_download_centric/{contract}', 'Merch\Salescontract\SalesContractController@downloadCentric')->name('sales-contract.centric-pdf');
Route::get('merch/sales_contract/amendment_report_pdf_download_iac/{contract}', 'Merch\Salescontract\SalesContractController@downloadIac')->name('sales-contract.iac-pdf');
Route::get('merch/sales_contract/amendment_report_pdf_download_bor/{contract}', 'Merch\Salescontract\SalesContractController@downloadBor')->name('sales-contract.bor-pdf');
Route::get('merch/sales_contract/amendment_report_pdf_download_orb/{contract}', 'Merch\Salescontract\SalesContractController@downloadOrb')->name('sales-contract.orb-pdf');
Route::get('merch/sales_contract/amendment_report_pdf_download_liv/{contract}', 'Merch\Salescontract\SalesContractController@downloadLiv')->name('sales-contract.liv-pdf');
Route::get('merch/sales_contract/amendment_report_pdf_download_lucky/{contract}', 'Merch\Salescontract\SalesContractController@downloadLucky')->name('sales-contract.lucky-pdf');
Route::get('merch/sales_contract/sales_contract_entry', 'Merch\Salescontract\SalesContractController@entryForm');
Route::get('merch/sales_contract/getcontractlist', 'Merch\Salescontract\SalesContractController@getContractList');
Route::post('merch/sales_contract/sales_contract_store', 'Merch\Salescontract\SalesContractController@salesStore');
Route::get('merch/sales_contract/getorderlist', 'Merch\Salescontract\SalesContractController@getOrderList');
Route::get('merch/sales_contract/getorderlist_for_amend', 'Merch\Salescontract\SalesContractController@getOrderListForAmendment');
Route::get('merch/sales_contract/filterOrderListDateWise', 'Merch\Salescontract\SalesContractController@filterOrderListDateWise');
Route::get('merch/sales_contract/filter_order_list_date_wise_for_amend', 'Merch\Salescontract\SalesContractController@filterOrderListDateWiseForAmend');
Route::get('merch/sales_contract/sales_contract_list', 'Merch\Salescontract\SalesContractController@salesContractListNew');
Route::get('merch/sales_contract/sales_contract_list_new', 'Merch\Salescontract\SalesContractController@salesContractList');
Route::get('merch/sales_contract/sales_contract_get_data_new', 'Merch\Salescontract\SalesContractController@getDataNew');
Route::get('merch/sales_contract/sales_contract_get_data', 'Merch\Salescontract\SalesContractController@getData');
Route::get('merch/sales_contract/sales_contract_edit/{id}', 'Merch\Salescontract\SalesContractController@edit');
Route::get('merch/sales_contract/sales_contract_view/{id}', 'Merch\Salescontract\SalesContractController@view');
Route::get('merch/sales_contract/sales_contract_report/{id}', 'Merch\Salescontract\SalesContractController@salesContractReport');
Route::get('merch/sales_contract/report_pdf_download/{id}', 'Merch\Salescontract\SalesContractController@download_report_pdf');
Route::get('merch/sales_contract/report_amend_pdf_download/{id}', 'Merch\Salescontract\SalesContractController@amendPdf');
Route::get('merch/sales_contract/amendment_report_pdf_download/{sales_id}/{amendment_id}', 'Merch\Salescontract\SalesContractController@amendment_report_pdf_download');
Route::get('merch/sales_contract/send_report_via_mail/{id}/{type}', 'Merch\Salescontract\SalesContractController@send_report_via_mail');
Route::get('merch/sales_contract/transfer_to_commercial/{id}', 'Merch\Salescontract\SalesContractController@transfer_to_commercial');
Route::post('merch/sales_contract/sales_contract_update', 'Merch\Salescontract\SalesContractController@salesUpdate');

Route::get('merch/sales_contract/btb_list/{id}', 'Merch\Salescontract\SalesContractController@salesContractBTBList');
Route::get('merch/sales_contract/export_list/{id}', 'Merch\Salescontract\SalesContractController@salesContractExportList');

Route::get('merch/sales_contract/sales_contract_delete/{id}', 'Merch\Salescontract\SalesContractController@salesDelete');

Route::get('merch/sales_contract/amendment/{id}', 'Merch\Salescontract\SalesContractController@amendmentForm');
Route::get('merch/sales_contract/lock-last-amendment/{id}', 'Merch\Salescontract\SalesContractController@lockLastAmendment');
Route::post('merch/sales_contract/amendment', 'Merch\Salescontract\SalesContractController@amendmentStore');
Route::get('merch/sales_contract/apporval_list', 'Merch\Salescontract\SalesContractApprovalController@index');
// Route::post('merch/sales_contract/process-data', 'Merch\Salescontract\SalesContractApprovalController@process_data');
Route::post('merch/sales_contract/process-data', 'Merch\Salescontract\SalesContractApprovalController@process_data');
Route::post('merch/sales_contract/change-sales-approve-status', 'Merch\Salescontract\SalesContractApprovalController@changeApproveStatus');
Route::post('merch/sales_contract/sales-bulk-process-approval', 'Merch\Salescontract\SalesContractApprovalController@processBulkApproval');


//pi to file
Route::get('merch/pi_to_file', 'Merch\PiToFile\PiToFileController@showForm');
Route::get('merch/pi_to_file/pi_bom_info', 'Merch\PiToFile\PiToFileController@piBomInfo');
Route::post('merch/pi_to_file/update', 'Merch\PiToFile\PiToFileController@updatePiToFile');

// Sample requisition


Route::group(['prefix' => 'merch/sample-dashboard', 'namespace' => 'Merch\Sample'], function () {
    Route::get('/summary',          'SampleDashboardController@summary');
    Route::get('/order-submission', 'SampleDashboardController@orderSubmission');
    Route::get('/buyer-brand',      'SampleDashboardController@buyerBrandSummary');
    Route::get('/prev-required',    'SampleDashboardController@prevRequiredCurrentSub');
    Route::get('/balance-details',      'SampleDashboardController@balanceDetails');
    Route::get('/submission-details',   'SampleDashboardController@submissionDetails');
    Route::get('/pcd-fails',        'SampleDashboardController@pcdFails');
    Route::get('/submissions',      'SampleDashboardController@submissionDetail');
    Route::get('/rejections',       'SampleDashboardController@rejections');
    Route::get('/wash-tracking',    'SampleDashboardController@washTracking');
    Route::get('/buyers',           'SampleDashboardController@buyers');
    Route::get('/units',            'SampleDashboardController@units');
    Route::get('/production',       'SampleDashboardController@production');
});

Route::group(['prefix' => 'merch/sample', 'namespace' => 'Merch\Sample'], function () {
    Route::get('/dashboard', 'sampleRequisitionController@index');
    Route::get('/dash-view', 'sampleRequisitionController@dashView');
    Route::get('/production-view', 'sampleRequisitionController@productionView');
    Route::get('/new-dashboard-data', 'sampleRequisitionController@newDashboardData');
    Route::get('/daily_target', 'sampleRequisitionController@dailyTarget');
    Route::get('daily_production', function () {
        return view('merch.index');
    });
    Route::get('/load-attributes', 'ProductionController@attributes');
    Route::get('/srf-qrcode-scan-data', 'ProductionController@srfScan');
    Route::post('/daily_production_entry', 'ProductionController@dailyProdEntry');

    Route::get('/daily-target-data', 'sampleRequisitionController@dailyTargetData');
    Route::post('/daily-target-update', 'sampleRequisitionController@dailyTargetCreate');
    Route::delete('/daily-target-delete/{id}', 'sampleRequisitionController@dailyTargetDelete');
    Route::get('/month-wise-sample-requisition-data', 'sampleRequisitionController@monthWiseData');
    Route::get('/day-wise-details', 'sampleRequisitionController@dayWiseDetails');
    Route::get('/week-wise-details', 'sampleRequisitionController@weekWiseDetails');
    Route::get('/month-wise-details', 'sampleRequisitionController@monthWiseDetails');
    Route::get('/daily-sample-production', 'sampleRequisitionController@dailySampleProduction');
    Route::get('/unit-wise-daily-sample-production', 'sampleRequisitionController@unitDailySampleProduction');
    Route::get('/sample_tracking_report', 'sampleRequisitionController@sampleTrackingReport');
    Route::post('/sample_tracking_report_data', 'sampleRequisitionController@sampleTrackingReportData');
    Route::get('/sample-requisition', 'sampleRequisitionController@report_sample_req');
    Route::get('/sample_requisition', 'sampleRequisitionController@insertForm');
    Route::get('/sample_requisition/edit/{req_no}', 'sampleRequisitionController@editSampleReq');
    Route::get('/sample_requisition/split/{req_no}', 'sampleRequisitionController@splitSampleReq');
    Route::get('/requisition/get-orders', 'sampleRequisitionController@getOrders');
    Route::get('/requisition/get-orders-list', 'sampleRequisitionController@getOrderLists');
    Route::get('/requisition/get-order-code', 'sampleRequisitionController@getOrderCode');
    Route::get('/requisition/get-buyer-styles/{buyer_id}', 'sampleRequisitionController@getBuyerStyles');
    Route::get('/requisition/get-buyer-wise-size/{buyer_id}', 'sampleRequisitionController@getBuyerSize');
    Route::get('/requisition/get-buyer-wise-brand/{buyer_id}', 'sampleRequisitionController@getBuyerBrand');
    Route::get('/sample-requisition-date-history', 'sampleRequisitionController@getReqHistory');
    Route::get('/sample-date-wise-status-history', 'sampleRequisitionController@getReqStatus');
    Route::post('/requisition/update-status', 'sampleRequisitionController@updateStatus');
    Route::post('/sample_req_store', 'sampleRequisitionController@savetData');
    Route::post('/requisition/save', 'sampleRequisitionController@requisitionSave');
    Route::post('/requisition/sample-save', 'sampleRequisitionController@sampleSave');
    Route::post('/requisition/sample-split', 'sampleRequisitionController@sampleSplit');
    Route::get('/requisition/sample-delete/{id}', 'sampleRequisitionController@sampleDelete');
    Route::post('/requisition/update', 'sampleRequisitionController@requisitionUpdate');
    Route::post('/washgroup', 'sampleRequisitionController@washGroup');
    Route::get('/get-requisition-details/{req_no}', 'sampleRequisitionController@getRequisitionDetails');
    Route::get('/requisition-id-wise-details/{req_id}', 'sampleRequisitionController@reqViewDetails');
    Route::get('/sample_requisition_list', 'sampleRequisitionController@list');
    Route::get('/sample_requisition_listcollect', 'sampleRequisitionController@listSelect');
    Route::get('/sample_requisition_edit/{id?}', 'sampleRequisitionController@splreqedit');
    Route::post('/sample_req_update/{id?}', 'sampleRequisitionController@splupdate');
    Route::get('/sample_requisition_delete/{id}', 'sampleRequisitionController@splreqdelete');
    Route::get('/sample_requisition_view/{id}', 'sampleRequisitionController@splreqview');
    Route::get('/sample_requisition_consumption', 'sampleRequisitionController@consumption');
    Route::get('/get_sample_types_id', 'sampleRequisitionController@getSampleTypesId');
    Route::post('/spltrackinsert', 'sampleRequisitionController@stltrack');
    Route::get('/getArtical', 'sampleRequisitionController@getArtical');
    Route::get('/getSampleTypes', 'sampleRequisitionController@getSampleTypes');
    Route::get('/getSampleTrackingHistory', 'sampleRequisitionController@getSampleTrackingHistory');
    Route::get('/getSplReqHistory', 'sampleRequisitionController@getSplReqHistory');
    Route::get('/tna_data/{req_id}', 'sampleRequisitionController@tna_data');
    Route::get('/requisition/get-orders-wise-other-data', 'sampleRequisitionController@ordersOtherData');
    Route::get('/requisition/get-style-wise-other-data', 'sampleRequisitionController@styleOtherData');
    Route::get('/requisition/get-order-wise-other-data', 'sampleRequisitionController@orderOtherData');

});

Route::group(['prefix' => 'merch', 'namespace' => 'Merch\TransferShipmentSchedule'], function () {
    // Route::get('/transfer-shipment-schedule', 'TransferShipmentScheduleController@index');
    Route::get('/transfer-shipment-schedule', function () {
        return view('merch.index');
    });
    Route::get('/transfer-shipment-schedule-attributes', 'TransferShipmentScheduleController@attributes');
    Route::post('/transfer-shipment-schedule/report-data', 'TransferShipmentScheduleController@report_data');
    Route::post('/transfer-shipment-schedule/populate-date', 'TransferShipmentScheduleController@populate_date');
    Route::post('/transfer-shipment-schedule/update-status', 'TransferShipmentScheduleController@update_status');
    Route::get('/transfer-shipment-schedule/sent-commercial', 'TransferShipmentScheduleController@sent_commercial');
    Route::post('/transfer-shipment-schedule/sent-commercial-report', 'TransferShipmentScheduleController@sent_commercial_report');
    Route::get('/transfer-shipment-schedule/report-data-excel', 'TransferShipmentScheduleController@shipment_schedule_excel');
    Route::post('/transfer-shipment-schedule/buyer-fliter', 'TransferShipmentScheduleController@buyer_fliter');
});

Route::resource('merch/contract-pi', 'Merch\ContractPI\ContractPIController');
Route::get('merch/contract-pi-list', 'Merch\ContractPI\ContractPIController@getList');
Route::get('merch/contract-pi-file-list/{search_text}', 'Merch\ContractPI\ContractPIController@file_list');
Route::get('merch/contract-pi-sc-list', 'Merch\ContractPI\ContractPIController@sales_contract_list');
Route::get('merch/contract-pi-order-list/{amend_id}', 'Merch\ContractPI\ContractPIController@sales_contract_order_list');
Route::get('merch/contract-pi-send-to-commercial/{id}', 'Merch\ContractPI\ContractPIController@send_to_commercial');
/// Route get data from API

Route::get('/getorderfromoracle', 'Merch\Merch_api\getMbmOrder@fetchOrder');
Route::get('/getstylefromoracle', 'Merch\Merch_api\getMbmOrder@fetchstyle');
Route::get('/getpofromoracle', 'Merch\Merch_api\getMbmOrder@fetchpo');
Route::get('/getproductionfromoracle', 'Merch\Merch_api\getMbmOrder@fetchproduction');


// Route::get('merch/report/report_view', "Merch\Report\ReportController@getReport");


// Route::group(['prefix' => 'merch/style','namespace' => 'Merch\Style'], function(){
// 	Route::get('/', 'StyleController@showList');
// 	Route::get('/create', 'StyleController@showForm');
// 	Route::get('/edit/{stl_id}', 'StyleController@editForm');

Route::get('merch/test-check', 'Merch\TestController@check');
Route::get('merch/shipment-monitoring', 'Merch\ShipmentMonitoringController@index');
Route::get('merch/shipment-monitoring/export-details', 'Merch\ShipmentMonitoringController@exportDetails');


//PO BOM .............
// Route::get('merch/orders/po_bom/{po_id}/{order_id}/{clr_id}/view', 'Merch\POOrderBOM\POOrderBOMController@showFormPOBOM');
// Route::post('merch/po_bom/store', 'Merch\POOrderBOM\POOrderBOMController@storePOData');
// Route::get('merch/orders/po_bom_list', 'Merch\POOrderBOM\POOrderBOMController@poBOMList');
// Route::post('merch/orders/po_bom_list_data', 'Merch\POOrderBOM\POOrderBOMController@poBOMListData');
//PO BOM Costing
// Route::get("merch/orders/po_costing/{po_id}/{order_id}/create", "Merch\POOrderBOM\POOrderCostingController@");
// Route::get("merch/orders/po_costing/{po_id}/{order_id}/{clr_id}/edit", "Merch\POOrderBOM\POOrderCostingController@editForm");
// Route::post("merch/orders/po_costing/store", "Merch\POOrderBOM\POOrderCostingController@updatePOCosting");

// approval

Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::get('/approval-section', 'ApprovalSectionController@index');
    Route::get('/approval-section/{type}', 'ApprovalSectionController@typeWise');
    Route::post('/approval-section/process/{type}', 'ApprovalSectionController@process');
});

Route::get('merch/get-order-details', 'Merch\TestController@orderWiseItem');

/*Start :: Sub Contract*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    //pi approval on management stage
    Route::get('management-pi-approval', 'ProformaInvoice\ProformaInvoiceController@managementPiApproval');
    Route::get('management-pi-approval-data', 'ProformaInvoice\ProformaInvoiceController@managementPiApprovalData');
    Route::post('management-pi-approval-status/{id}', 'ProformaInvoice\ProformaInvoiceController@managementPiApprovalStatus');
    //sub contract 
    Route::get('/sub-contract/invoice/{id}', 'SubContractController@getInvoiceInfo');
    Route::get('/sub-contract/invoices', 'SubContractController@invoices');
    Route::get('/sub-contract/get-invoices', 'SubContractController@getInvoices');
    Route::post('/sub-contract/get-invoice-list', 'SubContractController@getInvoiceList');
    Route::get('/sub-contract/get-invoice-wise-contract-list/{invoice_no}', 'SubContractController@getContractList');
    Route::get('/sub-contract/get-invoice-details/{id}', 'SubContractController@getInvoiceDetails');
    Route::resource('/sub-contract', 'SubContractController');
    Route::get('/sub-contract-data', 'SubContractController@dataTable');
    Route::get('/get-supplier-contract-list/{supplier_id}', 'SubContractController@supplierContractList');
    Route::get('/sub-contract-audit/{id}', 'SubContractController@sendToAudit');
    Route::post('/sub-contract-audit-approval', 'SubContractController@auditApproval');
    Route::get('/sub-contract-approval', 'SubContractController@pendingApprovalList');
    Route::get('/sub-contract-approval-data', 'SubContractController@pendingApprovalData');
    Route::post('/sub-contract-order-list', 'SubContractController@orderList');
    Route::post('/sub-contract-received', 'SubContractController@receivedStore');
    Route::post('/sub-contract-bill-submit', 'SubContractController@billSubmit');
    Route::post('/bill-submit', 'SubContractController@billSubmit');
    Route::post('/sub-contract-invoice-store', 'SubContractController@invoiceStore');
    Route::get('/sub-contract-advance-invoices/{id}', 'SubContractController@getAdvanceInvoiceList');
});
/*End :: Sub Contract*/

// reconciliation
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('/reconciliation', 'ReconciliationController');
    Route::post('/reconciliation-report', 'ReconciliationController@report');
});

//courier document module start
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::get('sample-courier/new-order', 'SampleCourierController@new_order');
    Route::post('sample-courier/order-create', 'SampleCourierController@order_create');
    Route::resource('sample', 'SampleCourierController');
    Route::post('sample/store', 'SampleCourierController@store');
    Route::post('sample-courier-approval', 'SampleCourierController@sacr_approval');
    Route::post('courier-document-to-hod', 'SampleCourierController@courier_document_to_hod');
    Route::get('get-buyer-orders/{id}', 'SampleCourierController@get_buyer_orders');
    Route::get('get-buyer-orders/{id}/{v}', 'SampleCourierController@get_buyer_orders');
    Route::get('courier-document-view/{id}', 'SampleCourierController@courier_document_view');
    Route::post('courier-document-bill-submit', 'SampleCourierController@courier_document_bill_submit');
    Route::get('get-courier-countries/{id}', 'SampleCourierController@get_courier_countries');
});
//courier document module end

//OS Information
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::get('/os-information', 'OsInformationController@index');
    Route::get('/os-information/datatable', 'OsInformationController@dataTable');
});


/*Start :: Sample Shipment Note*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('/sample-shipment', 'SampleShipmentController');
    Route::get('/sample-shipment-data', 'SampleShipmentController@dataTable');
    Route::post('/sample-shipment-order-list', 'SampleShipmentController@orderList');
});
/*End :: Debit Note*/


/*Start :: Debit Note*/
Route::group(['prefix' => 'merch', 'namespace' => 'Merch'], function () {
    Route::resource('/debit-note', 'DebitNoteController');
    Route::get('/debit-note-data', 'DebitNoteController@dataTable');
    Route::post('/debit-note-ss-list', 'DebitNoteController@SampleShipmentList');
    Route::get('/debit-note-send/{id}', 'DebitNoteController@changeStatus');
});
/*End :: Debit Note*/
