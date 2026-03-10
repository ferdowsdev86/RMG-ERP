<?php
Route::group(['prefix' => 'pms','namespace' => 'Pms','as'=>'pms.', 'middleware' => 'auth'], function(){

    Route::get('/', 'DashboardController@index')->name('dashboard');
    Route::get('iou-payment-monitoring', '\App\Http\Controllers\Myaccounting\IOUController@iou_payment_monitoring');
    Route::post('iou-payment-monitoring-data', '\App\Http\Controllers\Myaccounting\IOUController@payment_monitoring_datatable');
    Route::get('management/local-bills', 'BillingMasterController@managementLocalBills');
    Route::get('management/local-bills-data', 'BillingMasterController@managementLocalBillData');
    Route::post('management/local-bill-status/{id}', 'BillingMasterController@managementLocalBillStatusChange');

    Route::get('iou-monitoring', 'Report\IOUMonitoringController@index')->name('iou.monitoring');
    Route::get('iou-monitoring-data', 'Report\IOUMonitoringController@iou_monitoring_data')->name('iou.monitoring.data');
    Route::post('employee-ijo-list', 'Report\IOUMonitoringController@employee_ijo_list');
    Route::get('employee-iou-list/{id}', 'Report\IOUMonitoringController@employee_iou_list');
    Route::post('iou-limit-update', 'Report\IOUMonitoringController@updateIouLimit')->name('iou.limit.update');
    Route::post('update-user-column-visibilities', 'DashboardController@updateUserColumnVisibilities');
    //warehouse
    Route::resource('warehouse', 'WarehouseController')
    ->middleware('permission:warehouse-list|warehouse-create|warehouse-edit|warehouse-delete');

    //supplier
    Route::resource('/payment-terms', 'PaymentTermController')->middleware('permission:payment-terms-list|payment-terms-create|payment-terms-edit|payment-terms-delete');

    Route::get('supplier/decline-list', 'SupplierController@showDeclineSuppliers')
    ->middleware('permission:supplier-list');

    Route::resource('/iou', 'IOUController')
    ->middleware('permission:IOU List|IOU Create|IOU Edit|IOU View');
    Route::post('/iou-data', 'IOUController@dataTable');
    Route::get('/iou-po-list', 'IOUController@ijo_list');
    Route::get('/iou-approval-status/{id}', 'IOUController@change_approval_status');
    Route::get('/iou-employee-due', 'IOUController@employee_due');
    // employee search
    Route::get('iou-employee-search', 'IOUController@employeeSearch');

    Route::get('supplier/excel-download', 'SupplierController@excelDownload');
    Route::resource('/supplier', 'SupplierController')
    ->middleware('permission:supplier-list|supplier-create|supplier-edit|supplier-delete');

    Route::post('/supplier/{id}/toggle', 'SupplierController@toggle');
    Route::post('/supplier/{id}/toggle-approved', 'SupplierController@toggleForApproval');
    Route::post('/supplier-category-wise-products', 'SupplierController@categoryWiseProducts');

    Route::resource('/return-faq', 'Grn\FaqController')
    ->middleware('permission:faq-list|faq-create|faq-edit|faq-delete');

    Route::get('/supplier/profile/{supplierId}', 'SupplierController@showSupplierProfile')
    ->name('supplier.profile')
    ->middleware('permission:supplier-list');

    Route::get('/supplier/rating/{supplierId}/{grnId}', 'SupplierController@showSupplierRatingFrom')
    ->name('supplier.rating')
    ->middleware('permission:grn-list|upload-po-attachment');

    Route::post('/supplier/rating', 'SupplierController@storeSupplierRating')
    ->name('supplier.rating.store');

    Route::get('/suppliers/import-excel', 'Import\SupplierUploadController@showSupplierImportForm')
    ->name('suppliers.import-excel')
    ->middleware('permission:supplier-list');

    Route::post('/suppliers/import-excel', 'Import\SupplierUploadController@storeSupplierData')
    ->name('suppliers.import-excel');

    Route::get('/supplier/{supplier_id}/create-supplier-log', 'SupplierController@createSupplierLog')
    ->middleware('permission:supplier-list');

    Route::post('/supplier/{supplier_id}/save-supplier-log', 'SupplierController@saveSupplierLog');

    Route::get('/supplier/{log_id}/edit-supplier-log', 'SupplierController@editSupplierLog')
    ->middleware('permission:supplier-list');

    Route::post('/supplier/{log_id}/update-supplier-log', 'SupplierController@updateSupplierLog');
    Route::post('/supplier/{log_id}/delete-supplier-log', 'SupplierController@deleteSupplierLog');

    //Reports
    Route::get('reports/builder', 'Report\ReportBuilderController@index');
    Route::get('reports/builder/data', 'Report\ReportBuilderController@report_data');
    Route::get('reports-po', 'Report\ReportBuilderController@report_po');
    Route::get('reports-bill', 'Report\ReportBuilderController@report_bill');
    Route::get('reports-user', 'Report\ReportBuilderController@report_user');
    Route::get('reports-product', 'Report\ReportBuilderController@report_product');
    Route::get('reports-gate-in', 'Report\ReportBuilderController@report_gate_in');
    Route::get('reports-supplier', 'Report\ReportBuilderController@report_supplier');
    Route::get('reports-local-supplier', 'Report\ReportBuilderController@report_local_supplier');
    Route::post('reports/purchase-tracking', 'Report\ReportBuilderController@purchase_tracking');
    Route::post('reports/purchase-tracking/export', 'Report\ReportBuilderController@exportPurchaseTracking');

    //ijo-parties
    Route::get('local-suppliers', 'SupplierController@localSuppliers');
    Route::get('local-suppliers-data', 'SupplierController@localSupplierData');
    Route::post('local-supplier-store', 'SupplierController@localSupplierStore');

    Route::prefix('/requisition')->as('requisition.')->group(function (){

        Route::resource('type', 'Requisition\RequisitionTypeController');
        Route::resource('/requisition', 'RequisitionController')->middleware('permission:requisition-list|requisition-create|requisition-edit|requisition-delete');

        Route::get('/halt-requisition', 'RequisitionController@halt')
            ->middleware('permission:halt-requisitions|requisition-delete');

        Route::get('/load-project-wise-deliverables/{project?}', 'RequisitionController@loadProjectWiseDeliverables')
            ->name("load-project-wise-deliverables");

        Route::get('/requisition/load-category-wise-product/{categoryId}', 'RequisitionController@loadCategoryWiseProducts');

        Route::get('/requisition/load-category-wise-subcategory/{categoryId}', 'RequisitionController@loadCategoryWiseSubcategory');

        Route::get('/list-view', 'RequisitionController@requisitionListView')
        ->name('list.view.index')
        ->middleware('permission:requisition-list-view');

        Route::get('/list-view-show/{id}', 'RequisitionController@showRequisition')
        ->name('list.view.show');

        Route::post('/approved-status', 'RequisitionController@toggleRequisitionStatus')
        ->name('list.view.approved.status');

        Route::post('/halt-status', 'RequisitionController@haltRequisitionStatus')
        ->name('halt.status');

        //Tracking list
        Route::post('/tracking-show','RequisitionController@showTracking');

        Route::get('notification-all','RequisitionController@notificationAll')
        ->name('view.all.notification')
        ->middleware('permission:notification-list');

        Route::post('/mark-as-read','RequisitionController@markAsRead');
        Route::post('/mark-as-read-all','RequisitionController@markAsReadAll');
        //Delivered Requisiton
        Route::get('delivered-requistion-list','RequisitionController@deliveredRequisitionList')->name('delivered.requistion.list');

        Route::post('delivered-requistion-ack','RequisitionController@deliveredRequisitionAck');

        Route::post('delivered-requistion-search','RequisitionController@deliveredRequisitionSearch')
        ->name('delivered.requistion.search');

        Route::get('history/{id}', 'RequisitionController@history')->name('history');

        Route::get('prod-id-wise-category/{prod_id}', 'RequisitionController@getProdCategory');
    });

    Route::prefix('/store-manage')->as('store-manage.')->group(function (){

        Route::get('/store-requisition', 'StoreController@storeRequisitionListView')
        ->name('store-requisition-list')
        ->middleware('permission:store-requisition');

        Route::post('/store-requisition-search', 'StoreController@storeRequisitionListViewSearch')
        ->name('store-requisition-search');

        Route::post('/product-cogs-account', 'StoreController@productCogsAccount');



        Route::get('store-inventory-compare/{id}', 'StoreController@storeInventoryCompare')->name('store.inventory.compare');
        Route::get('user-list', 'StoreController@user_list');

        //confirm delivery form
        Route::get('store-confirm-delivery/{id}', 'StoreController@confirmDelivery')
        ->name('store-requisition.delivery');
        // ->middleware('permission:confirm-delivery');
        //confirm delivery submit
        Route::post('store-confirm-delivery-submit', 'StoreController@confirmDeliverySubmit')
        ->name('store-requisition.submit');

        Route::get('delivered-requisition/{deliveryStatus?}', 'StoreController@index')
        ->name('delivered-requisition')
        ->middleware('permission:delivered-requisition');

        Route::get('delivered-list', 'StoreController@deliveredList')
        ->name('store.deliverd.requistion.list');

        Route::post('store-delivered-requistion-ack','StoreController@deliveredRequisitionAck');

        Route::post('store-delivered-requistion-search','StoreController@deliveredRequisitionSearch')
        ->name('store.delivered.requistion.search');

        Route::post('store-delivered-requistion-view','StoreController@requisitionDeliveryView');

        Route::get('requisition-delivered-list/{requisitionId?}', 'RequisitionDeliveryController@requisitionDeliveryList')
        ->name('requisition-delivered-list')
        ->middleware('permission:confirm-delivery');

        Route::get('requisition-delivered-detail/{requisitionDeliveryId?}', 'RequisitionDeliveryController@requisitionDeliveryDetail')
        ->name('requisition-delivered-detail');

        //From store department to purchase department
        Route::post('send-to-purchase-department', [
            'as' => 'send.to.purchase.department',
            'uses' => 'StoreController@purchaseDepartment'
        ]);
        //From store department pending delivery
        Route::post('change-action-to-rfp', [
            'as' => 'change.action.to.rfp',
            'uses' => 'StoreController@changeActionToRFP'
        ]);

        Route::post('department-wise-employee', [
            'as' => 'department.wise.employee',
            'uses' => 'StoreController@departmentWiseEmployee'
        ]);


        Route::get('store-rfp-requistion-list', [
            'middleware'=>'permission:store-rfp-requistion-list',
            'as' => 'rfp.requisition.list',
            'uses' => 'StoreController@rfpRequisitionList'
        ]);

        Route::post('store-rfp-requistion-search', [
            'as' => 'rfp.requisition.search',
            'uses' => 'StoreController@rfpRequisitionSearch'
        ]);

        Route::post('rfp-department-wise-employee', [
            'as' => 'rfp.department.wise.employee',
            'uses' => 'StoreController@rfpDepartmentWiseEmployee'
        ]);

        //notification send
        Route::get('requisition-item-list/{id}', [
            'middleware'=>'permission:confirm-delivery',
            'as' => 'requisition.items.list',
            'uses' => 'StoreController@requisitionItemsList'
        ]);

        Route::post('notification-send-to-users', [
            'as' => 'notification.send.to.users',
            'uses' => 'StoreController@sendNotificationToUsers'
        ]);
    });

    Route::prefix('/rfp')->as('rfp.')->group(function (){
        Route::resource('/request-proposal', 'RequestProposalController')
        ->middleware('permission:rfp-list|rfp-create|rfp-edit|rfp-delete|requisition-list');

        Route::get('request-proposal/create/separate','RequestProposalController@createSeparate')
        ->middleware('permission:rfp-create');
        Route::post('request-proposal-combine-info','RequestProposalController@getRequestProposalCombineInfo');

        Route::post('request-proposal/separate/store',[
            'as'=>'request-proposal.separate.store',
            'uses'=>'RequestProposalController@storeSeparate'
        ]);
        Route::post('request-proposal-separate-info','RequestProposalController@getRequestProposalSeparateInfo');
        Route::post('assign_requition_store','RequestProposalController@storeAssignBy');

        Route::get('/request-proposal/details/{product_id}', 'RequestProposalController@requisitionDetailByProductId');

        Route::get('/requisitions', 'RequestProposalController@requisitionIndex')
        ->name('requisitions.list')
        ->middleware('permission:rfp-requisitions-list');

        Route::get('/requisitions/assign', 'RequestProposalController@requisitionAssign')
        ->name('requisitions.assign');


        Route::get('/store-inventory-compare/{id}', 'StoreController@storeInventoryCompare');
        Route::get('/assign-requisition/{id}', 'StoreController@assignRequisition');

        //->middleware('permission:inventory-compare');
        Route::post('/convert-to-rfp', 'RequestProposalController@convertToRfp')
        ->name('convert.to.rfp');

        //puchase delivery
        Route::get('send-to-purchase/{id}', 'RequestProposalController@sendToPurchase')
        ->name('send.to.purchase')
        ->middleware('permission:rfp-requisitions-list');

        Route::get('get-supplier-payment-terms/{id}', 'RequestProposalController@getSupplierPaymentTerms');

        //puchase delivery submit
        Route::post('send-to-purchase-submit', 'RequestProposalController@sendToPurchaseSubmit')
        ->name('store-requisition.purchase');

        //Quotations
        Route::resource('/quotations', 'QuotationController')
        ->middleware('permission:quotations-list|quotations-create|quotations-edit|quotations-delete');

        Route::get('quotations/generate/{id}', [
            'middleware'=>'permission:quotation-generate',
            'as' => 'quotations.generate',
            'uses' => 'QuotationController@quotationGenerate'
        ]);

        Route::post('rfp-quotation-generate-complete', 'RequestProposalController@rfpQuotationgenerateComplete')
            ->name('generate.complete')
            ->middleware('permission:quotation-complete');

        Route::get('history/{id}','RequestProposalController@rfpHistory')
            ->name('history')
            ->middleware('permission:rfp-list');
    });

    Route::get('revised-requisition/{req_id}','RequestProposalController@revisedRequisition');
    Route::post('revised-requisition/store','RequestProposalController@revisedRequisitionStore');
    Route::get('ijo/edit/{id}', 'IJOController@editModal');
    Route::get('internal-job-order', 'IJOController@index')
    ->name('ijo.index');
    Route::post('internal-job-order-data', 'IJOController@dataTable');
    Route::post('internal-job-order-send-to-gate-in', 'IJOController@sendToGateIn');
    Route::get('ijo-details/{id}', 'IJOController@show');
    Route::get('internal-job-order-edit/{id}','IJOController@edit')
        ->name('po.cash.approval.edit');
    Route::post('internal-job-order-update','IJOController@update')
            ->name('po.cash.approval.update');

    Route::get('estimate', 'QuotationController@estimate')
    ->name('estimate.index')
    ->middleware('permission:estimate-list');

    Route::get('estimate/{quotation_id}/send-to-management', 'QuotationController@sendToManagement');

    Route::prefix('/inventory')->as('inventory.')->group(function (){
        Route::resource('/inventory-stock-report','InventoryStockController')
        ->middleware('permission:inventory-stock-report');

        Route::resource('/inventory-summary','InventorySummaryController')
        ->middleware('permission:inventory-summary-list|inventory-summary-create|inventory-summary-edit|inventory-summary-delete');

        Route::get('inventory-summary/{category_id}/get-products','InventorySummaryController@getProduct');
        Route::get('warehouse-wise-product-inventory-details/{productId}',
            'InventorySummaryController@warehouseWiseProductInventoryDetails'
        );

        Route::get('/inventory-logs', [
            'as' => 'inventory.logs',
            'middleware'=>'permission:inventory-logs',
            'uses' => 'InventoryLogsController@index'
        ]);
    });

    // inventory stock
    Route::get('inventory-stock', 'InventoryStockController@stock');
    Route::get('inventory-stock-data', 'InventoryStockController@stockData');

    Route::prefix('/product-management')->as('product-management.')->group(function (){

    Route::resource('/brand', 'BrandController');//->middleware('permission:brand-list|brand-create|brand-edit|brand-delete');

    Route::post('/brand/import', 'BrandController@importBrand')
    ->name('brand.import');

    Route::resource('/category', 'CategoryController')
    ->middleware('permission:category-list|category-create|category-edit|category-delete');

    Route::resource('/sub-category', 'SubCategoryController')
    ->middleware('permission:category-list|category-create|category-edit|category-delete');

    Route::post('/category-import', 'CategoryController@importCategory')
    ->name('category.import');

    Route::get('/sub-category/{id}/create-attributes', 'SubCategoryController@createAttributes');
    Route::post('/sub-category/{id}/update-attributes', 'SubCategoryController@updateAttributes');

    Route::resource('product-unit','ProductUnitController')->middleware('permission:product-unit-list|product-unit-create|product-unit-edit|product-unit-delete');

    Route::resource('/product','ProductController')
    ->middleware('permission:product-list|product-create|product-edit|product-delete');

    Route::post('/product/{id}/toggle','ProductController@toggle')
    ->middleware('permission:product-list|product-create|product-edit|product-delete');

    Route::get('/product/{id}/details','ProductController@details')
    ->middleware('permission:product-list|product-create|product-edit|product-delete');

    Route::get('/product-import-sample','ProductController@importProductSample');
    Route::post('/product/import','ProductController@importProduct')->name('product.import');

    Route::resource('/attributes','AttributeController')
    ->middleware('permission:attributes|attribute-create|attribute-edit|attribute-delete');

    Route::resource('/attribute-options','AttributeOptionController')->middleware('permission:attribute-options|attribute-option-create|attribute-option-edit|attribute-option-delete');

    Route::resource('/product-models','ProductModelController');//->middleware('permission:product-models|product-model-create|product-model-edit|product-model-delete');
    //Route::get('product-category','ProductController@proCat');

    Route::get('/product-copy/{id}', 'ProductController@copyProduct');
    Route::put('/product-copy/update/{id}','ProductController@copyProductCreate')->name('copy.product.create');
    });

    Route::prefix('/fixed-assets')->group(function (){
        Route::get('/category', 'CategoryController@index')
        ->middleware('permission:fixed-assets-categories');

        Route::get('/category/create', 'CategoryController@create')
        ->middleware('permission:fixed-assets-categories');

        Route::get('/category/edit/{id}', 'CategoryController@edit')
        ->middleware('permission:fixed-assets-categories');

        Route::get('/sub-category', 'SubCategoryController@index')
        ->middleware('permission:fixed-asstes-subcategories');

        Route::get('/sub-category/create', 'SubCategoryController@create')
        ->middleware('permission:category-create');
        Route::get('/sub-category/edit/{id}', 'SubCategoryController@edit')
        ->middleware('permission:category-edit');

        Route::get('/product','ProductController@index')
        ->middleware('permission:product-list');

        Route::get('/product/create', 'ProductController@create')
        ->middleware('permission:product-create');
        Route::get('/product/edit/{id}', 'ProductController@edit')
        ->middleware('permission:product-edit');
    });

    Route::prefix('/cwip')->group(function (){
        Route::get('/category', 'CategoryController@index')->middleware('permission:cwip-categories');

        Route::get('/category/create', 'CategoryController@create')->middleware('permission:cwip-categories');
        Route::get('/category/{id}/edit', 'CategoryController@edit')->middleware('permission:cwip-categories');

        Route::get('/sub-category', 'SubCategoryController@index')
        ->middleware('permission:cwip-sub-categories');

        Route::get('/sub-category/create', 'SubCategoryController@create')->middleware('permission:cwip-sub-categories');
        Route::get('/sub-category/{id}/edit', 'SubCategoryController@edit')->middleware('permission:cwip-sub-categories');

        Route::get('/product','ProductController@index')
        ->middleware('permission:cwip-products');
        Route::get('/product/create', 'ProductController@create')->middleware('permission:cwip-product');
        Route::get('/product/{id}/edit', 'ProductController@edit')->middleware('permission:cwip-product');
        Route::get('/product/{id}/get-sub-assets','ProductController@getSubAssets');
    });


    Route::prefix('/quotation')->as('quotation.')->group(function (){

        Route::get('/index', [
            'middleware'=>'permission:quotation-index',
            'as' => 'quotations.index',
            'uses' => 'QuotationController@index'
        ]);
        Route::get('edit/{id}', [
            'uses' => 'QuotationController@edit'
        ]);
        Route::post('update', [
            'uses' => 'QuotationController@update'
        ]);

        Route::get('quotation-items/{id}','QuotationController@quotationItems');

        Route::get('/cs-analysis', [
            'middleware'=>'permission:cs-analysis',
            'as' => 'quotations.cs.analysis',
            'uses' => 'QuotationController@analysisIndex'
        ]);

        Route::get('/cs-compare/{id}', [
            'middleware'=>'permission:cs-analysis',
            'as' => 'quotations.cs.compare',
            'uses' => 'QuotationController@compareGridView'
        ]);

        Route::get('/cs-compare-list/{id}', [
            'middleware'=>'permission:cs-analysis',
            'as' => 'quotations.cs.compare.list',
            'uses' => 'QuotationController@compareListView'
        ]);

        Route::get('/cs-compare-view/{id}/{slug}', [
            'middleware'=>'permission:quotations-approval-list',
            'as' => 'quotations.cs.compare.view',
            'uses' => 'QuotationController@compareView'
        ]);


        Route::get('/cs-compare-view-notification/{id}', 'QuotationController@compareViewNotification');

        Route::get('cs-compare-view-pdf/{id}', 'QuotationController@compareViewPdfView')
            ->middleware('permission:generate-po-list|billing-wise-po-attachment-list|upload-po-attachment|po-cash-approval-list');

        Route::get('/request-proposal-details/{id}', [
            'as' => 'quotations.cs.proposal.details',
            'uses' => 'QuotationController@proposalDetailsView'
        ]);

        Route::post('/cs-compare/store', [
            'as' => 'quotations.cs.compare.store',
            'uses' => 'QuotationController@compareStore'
        ]);

        //Reject all
        Route::post('reject-all-quotation', [
            'as' => 'quotations.reject.all',
            'uses' => 'QuotationController@rejectAll'
        ]);

        Route::post('/cs-compare/approved', [
            'as' => 'quotations.cs.compare.approved',
            'uses' => 'QuotationController@approved'
        ]);

        Route::post('approved-status','QuotationController@toggleQuotationStatus');

        Route::post('/halt-status', [
            'as' => 'halt.status',
            'uses' => 'QuotationController@haltStatus'
        ]);

        Route::post('/approved-view-search', [
            'as' => 'approved.view.search',
            'uses' => 'QuotationController@search'
        ]);

        Route::get('approval-list',[
            'middleware'=>'permission:quotations-approval-list',
            'as'=>'approval.list',
            'uses'=>'QuotationController@approvalList'
        ]);

        Route::get('/generate-po-list', [
            'middleware'=>'permission:generate-po-list',
            'as' => 'quotations.generate.po.list',
            'uses' => 'QuotationController@generatePoList'
        ]);

        //Quotation Reject List
        Route::get('reject-list', [
            'middleware'=>'permission:quotation-reject-list',
            'as' => 'quotations.reject.list',
            'uses' => 'QuotationController@quotationRejectList'
        ]);

        //Estimate Reject List
        Route::get('estimate-approval-list', [
            'middleware'=>'permission:estimate-approval-list',
            'as' => 'quotations.estimate.approval.list',
            'uses' => 'QuotationController@estimateApprovalList'
        ]);

        Route::get('estimate-reject-list', [
            'middleware'=>'permission:estimate-reject-list',
            'as' => 'quotations.estimate.reject.list',
            'uses' => 'QuotationController@estimateRejectList'
        ]);

        Route::post('/generate-po-store', [
            'as' => 'quotations.generate.po.store',
            'uses' => 'QuotationController@generatePoStore'
        ]);

        Route::get('generate-po-process/{id}',[
            'middleware'=>'permission:generate-po-list',
            'as'=>'generate.po.process',
            'uses'=>'QuotationController@generatePoProcess'
        ]);

        Route::get('unit-wise-requisition/{hrUnitId}/{quotationId}','QuotationController@unitWiseRequisition');
        Route::post('get-cost-centres','QuotationController@getCostCentres');
        Route::post('requisition-wise-item-qty','QuotationController@requisitionWiseItemsQty');
        Route::post('complete-quotation','QuotationController@completeQuotation');

       Route::get('history/{id}','QuotationController@csHistory')
        ->name('cs.history')
        ->middleware('permission:quotations-approval-list|quotations-list|generate-po-list');

    });

    Route::group(['prefix' => 'admin','as'=>'admin.'], function() {
        Route::resource('users','UserController')
        ->middleware('permission:user-list|user-create|user-edit|user-delete');

        Route::get('deleted-users','UserController@deleted')
        ->name('users.deleted')
        ->middleware('permission:user-list|user-create|user-edit|user-delete');

        Route::get('restore-user/{id}','UserController@restore')
        ->middleware('permission:user-list|user-create|user-edit|user-delete');

        Route::get('/users-data','UserController@usersDataLoad');
        Route::get('check-user/{id}','UserController@checkUser');
    });

    Route::group(['prefix' => 'acl','as'=>'acl.'], function() {

        Route::resource('roles','Spatie\RoleController')->middleware('permission:role-list|role-create|role-edit|role-delete');
        Route::get('/roles-data','Spatie\RoleController@rolesData');

        Route::resource('permission','Spatie\AclPermissionController')
        ->middleware('permission:permission-list|permission-create|permission-edit|permission-delete');

        Route::get('/approval', 'Spatie\AclPermissionController@approvalSettings')
        ->name('approval-settings');

        Route::resource('menu','Menu\MenuController')
        ->middleware('permission:menu-list|menu-create|menu-edit|menu-delete');

        Route::resource('sub-menu','Menu\SubMenuController')
        ->middleware('permission:sub-menu-list|sub-menu-create|sub-menu-edit|sub-menu-delete');

        //Route::resource('sub-sub-menu','Menu\SubSubMenuController');//->middleware('permission:menu');
        Route::resource('project-menu','\App\Http\Controllers\Myproject\Menu\ProjectMenuController');//->middleware('permission:menu-list|menu-create|menu-edit|menu-delete');
        Route::resource('project-sub-menu','\App\Http\Controllers\Myproject\Menu\ProjectSubMenuController');//->middleware('permission:sub-menu-list|sub-menu-create|sub-menu-edit|sub-menu-delete');

        //Route::resource('project-sub-sub-menu','App\Myproject\Menu\ProjectSubSubMenuController');//->middleware('permission:menu');

        Route::resource('accounting-menu','\App\Http\Controllers\Myaccounting\Menu\AccountsMenuController');//->middleware('permission:accounts-menu-list|accounts-menu-create|accounts-menu-edit|accounts-menu-delete');
        Route::resource('accounting-sub-menu','\App\Http\Controllers\Myaccounting\Menu\AccountsSubMenuController');//->middleware('permission:accounts-sub-menu-list|accounts-sub-menu-create|accounts-sub-menu-edit|accounts-sub-menu-delete');
    });

    Route::prefix('purchase')->as('purchase.')->group(function (){

        Route::get('get-po-supplier-terms/{poId}', 'Purchase\PurchaseController@getPoSupplierTerms');

        Route::post('update-po-supplier-terms/{poId}', 'Purchase\PurchaseController@postPoSupplierTerms');

        Route::get('order-list',[
            'middleware'=>'permission:po-list',
            'as'=>'order-index',
            'uses'=>'Purchase\PurchaseController@index'
        ]);

        Route::get('order-list/edit/{id}', 'Purchase\PurchaseController@editModal');

        Route::get('ijo-list', 'IJOListController@index')->name('ijo.list');
        Route::post('ijo-list-data', 'IJOListController@dataTable')->name('ijo.list');

        Route::get('edit/{id}','Purchase\PurchaseController@edit');
        Route::post('update','Purchase\PurchaseController@update');
        Route::get('search-product','Purchase\PurchaseController@searchProduct');

        Route::get('po-cancelled-list',[
            'middleware'=>'permission:po-list',
            'as'=>'po.cancelled.list',
            'uses'=>'Purchase\PurchaseController@cancelledList'
        ]);

        Route::get('quotation-items/{quotation_id}',[
            'as'=>'quotation.item.show',
            'uses'=>'QuotationController@quotationItems'
        ]);

        Route::get('send-po-to-supplier/{order}',[
            'middleware'=>'permission:send-po-to-supplier',
            'as'=>'send.po.to.supplier',
            'uses'=>'Purchase\PurchaseController@sendPoToSupplier'
        ]);

        Route::get('order-list/{id}/show',[
            //'middleware'=>'permission:purchase-order-show',
            'as'=>'order-list.show',
            'uses'=>'Purchase\PurchaseController@show'
        ]);

        Route::get('cancel-work-order/{id}',[
            'middleware'=>'permission:po-cancel',
            'as'=>'cancel.po',
            'uses'=>'Purchase\PurchaseController@workOrderCancel'
        ]);
        Route::get('restore-work-order/{id}',[
            'middleware'=>'permission:restore-po',
            'as'=>'restore.po',
            'uses'=>'Purchase\PurchaseController@workOrderRestore'
        ]);

        Route::get('order-list/revise/{id}/po',[
            'as'=>'order-list.revise.po',
            'uses'=>'Purchase\PurchaseController@revisePo'
        ]);

        Route::get('unit-wise-requisition/{hrUnitId}/{quotationId}','Purchase\PurchaseController@unitWiseRequisition');
        Route::post('requisition-wise-item-qty','Purchase\PurchaseController@requisitionWiseItemsQty');

        Route::put('order-list/revise/{id}/po/update', 'Purchase\PurchaseController@revisePoUpdate')
            ->name('revise.po.update');

        Route::get('po-amend-list', 'Purchase\PurchaseController@amend_list');
        Route::post('po-amend-list-data', 'Purchase\PurchaseController@amend_list_data');
        Route::get('amend/{id}', 'Purchase\PurchaseController@amend');
        Route::post('amend/update', 'Purchase\PurchaseController@amendUpdate');
        Route::post('po-amend-status-change', 'Purchase\PurchaseController@updateStatus');

    });

    //GRN Route
    Route::prefix('grn')->as('grn.')->group(function (){
        Route::post('challan-upload','Grn\GRNStockInController@uploadChallan');
        Route::get('po-list',[
            'middleware'=>'permission:grn-po-list',
            'as'=>'po.list',
            'uses'=>'Grn\GRNController@poListIndex'
        ]);

        Route::post('po-list-scan', 'Grn\GRNController@scan');

        Route::get('grn-list/create/{id}',[
            'middleware'=>'permission:grn-add|grn-generate',
            'as'=>'grn-list.create',
            'uses'=>'Grn\GRNController@create'
        ]);
        Route::get('po-wise-grn-list',[
            'middleware'=>'permission:po-wise-grn-list',
            'as'=>'po-wise-grn-list.purchaseOrderListAgainstGrn',
            'uses'=>'Grn\GRNController@purchaseOrderListAgainstGrn'
        ]);

        Route::resource('grn-process','Grn\GRNController')
            ->middleware('permission:grn-list|grn-add|grn-edit|grn-delete|grn-search|billing-wise-po-attachment-list|upload-po-attachment');

        Route::post('grn-process-search',[
            'as'=>'grn-process.search',
            'uses'=>'Grn\GRNController@grnProcessSearch'
        ]);

        Route::resource('gate-in-slip', 'Grn\GateInSlipController');
        Route::resource('gate-out', 'Grn\GateOutController');
        Route::resource('gate-out-list', 'Grn\GateOutListController')
        ->middleware('permission:gate-out-list');

        Route::resource('service-confirmation', 'ServiceConfirmationController')
        ->middleware('permission:service-confirmation');

        Route::resource('confirmed-services', 'ConfirmedServicesController')
        ->middleware('permission:confirmed-services');
    });

    //GRN stock in controller
    Route::get('qce-list','Grn\GRNStockInController@index')
    ->name('stockin.grn.list')
    ->middleware('permission:grn-stock-in-list');
    Route::get('grn-list','Grn\GRNStockInController@grnList')
    ->name('grn.list')
    ->middleware('permission:grn-stock-in-list');

    Route::get('grn-slip/{id}','Grn\GRNStockInController@grnSlip')
    ->name('grn.slip')
    ->middleware('permission:grn-stock-in-list');

    Route::get('grn-stock-in-list/{id}','Grn\GRNStockInController@grnStockInList')
    ->name('grn.stock.in.list')
    ->middleware('permission:grn-stock-in-list');

    Route::post('grn-stock-in-list-store','Grn\GRNStockInController@store')
    ->name('grn.stock.in.store');
    Route::get('grn-item/{id}','Grn\GRNStockInController@grn_item');

    //End GRN stock in controller
    Route::prefix('quality-ensure')->as('quality.')->group(function (){

        Route::get('ensure-check/{id}',[
            'middleware'=>'permission:quality-ensure',
            'as'=>'ensure.check',
            'uses'=>'Quality\QualityEnsureController@ensureCheck'
        ]);

        Route::get('ensure-check-get-faqs/{id}','Quality\QualityEnsureController@getFaqs');

        Route::post('ensure-status-save',[
            'as'=>'ensure.status.save',
            'uses'=>'Quality\QualityEnsureController@save'
        ]);

        Route::get('approved-list','Quality\QualityEnsureController@index')
        ->name('ensure.approved.list')
        ->middleware('permission:quality-ensure-approval-list');

        Route::get('approved-list/{id}','Quality\QualityEnsureController@grnWiseApprovedItemList')
        ->name('ensure.approved.single.list')
        ->middleware('permission:quality-ensure-approval-list');

        Route::get('return-list','Quality\QualityEnsureController@returnlList')
        ->name('ensure.return.list')
        ->middleware('permission:quality-ensure-return-list');

        Route::get('return-list/{id}','Quality\QualityEnsureController@grnWiseReturnItemList')
        ->name('ensure.return.single.list')
        ->middleware('permission:quality-ensure-return-list');

        Route::get('return-change-list','Quality\QualityEnsureController@returnChangeList')
        ->name('ensure.return.change.list')
        ->middleware('permission:quality-ensure-return-change-list');

        Route::get('return-change-list/{id}','Quality\QualityEnsureController@grnWiseReturnChangeItemList')
        ->name('ensure.return.change.single.list')
        ->middleware('permission:quality-ensure-return-change-received-list');

        Route::post('return-change-save','Quality\QualityEnsureController@returnChangeReceived')
        ->name('ensure.return.change.received');

        Route::get('approved-item-print-view/{id}/{type}',[
            'as'=>'approved.item.print',
            'uses'=>'Quality\QualityEnsureController@approvedItemPrint'
        ])->middleware('permission:quality-ensure-approval-list');

        Route::get('return-item-print-view/{id}/{type}',[
            'as'=>'return.item.print',
            'uses'=>'Quality\QualityEnsureController@returnItemPrintView'
        ])->middleware('permission:quality-ensure-return-list');

        Route::get('return-replace-item-print-view/{id}/{type}',[
            'as'=>'return.replace.item.print',
            'uses'=>'Quality\QualityEnsureController@returnReplaceItemPrintView'
        ])->middleware('permission:quality-ensure-return-change-list');

    });

    Route::prefix('/billing-audit')->as('billing-audit.')->group(function (){

        Route::get('bill-list',[
            'as'=>'bill.list',
            'uses'=>'BillingMasterController@index'
        ]);
        Route::post('bill-list-datatable',[
            'as'=>'bill.list.datatable',
            'uses'=>'BillingMasterController@dataTable'
        ]);
        Route::get('bill-list-datatable-audit-export-excel-download',[
            'as'=>'bill.list.datatable',
            'uses'=>'BillingMasterController@auditExcelDownload'
        ]);
        Route::post('bill-store',[
            'as'=>'bill.store',
            'uses'=>'BillingMasterController@store'
        ]);
        Route::post('bill-update',[
            'as'=>'bill.update',
            'uses'=>'BillingMasterController@update'
        ]);
        Route::post('bill-status-update',[
            'as'=>'bill.status.update',
            'uses'=>'BillingMasterController@billStatusUpdate'
        ]);
        Route::get('bill-details/{id}',[
            'as'=>'bill.details',
            'uses'=>'BillingMasterController@billDetails'
        ]);
        Route::get('bill-history/{id}',[
            'as'=>'bill.details',
            'uses'=>'BillingMasterController@billHistory'
        ]);
        Route::get('grn_list/{po_id}',[
            'as'=>'grn.list',
            'uses'=>'BillingMasterController@grn_list'
        ]);
        Route::get('bill-send-to-audit/{id}',[
            'as'=>'bill.send.to.audit',
            'uses'=>'BillingMasterController@sendToAudit'
        ]);
        Route::get('bill-data/{id}',[
            'as'=>'bill.data',
            'uses'=>'BillingMasterController@edit'
        ]);
        Route::get('bill-send-to-audit/{id}',[
            'as'=>'bill.send.to.audit',
            'uses'=>'BillingMasterController@sendToAudit'
        ]);
        Route::get('bill-po-list',[
            'uses'=>'BillingMasterController@bill_po_list'
        ]);

        Route::post('bill-attachment-upload',[
            'middleware'=>'permission:upload-po-attachment',
            'as'=>'bill.attachment.upload',
            'uses'=>'ChallanController@attachmentUploadForm'
        ]);
        Route::post('bill-attachment-update',[
            'middleware'=>'permission:upload-po-attachment',
            'as'=>'bill.attachment.update',
            'uses'=>'ChallanController@attachmentUpdate'
        ]);


        Route::get('po-list',[
            'middleware'=>'permission:upload-po-attachment',
            'as'=>'po.list',
            'uses'=>'BillingController@index'
        ]);

        Route::post('po-list-attachment-upload',[
            //'middleware'=>'permission:upload-po-attachment',
            'as'=>'po.list.attachment-upload',
            'uses'=>'BillingController@attachmentUploadForm'
        ]);

        Route::get('po-invoice-list/{id}',[
            'middleware'=>'permission:upload-po-attachment',
            'as'=>'po.invoice.list',
            'uses'=>'BillingController@poInvoiceList'
        ]);

        Route::get('po-invoice-list-grn-details/{grn_id}',[
            'as'=>'po.invoice.list.grn.list',
            'uses'=>'BillingController@poInvoiceListGrndetails'
        ]);

        Route::get('audit-po-invoice-list/{id}',[
            'as'=>'audit.po.invoice.list',
            'uses'=>'BillingController@auditPoInvoiceList'
        ]);

        Route::post('po-attachment-upload',[
            'as'=>'po.attachment.upload',
            'uses'=>'BillingController@billingAttachmentSubmit'
        ]);

        Route::post('grn-attachment-upload',[
            'as'=>'grn.attachment.upload',
            'uses'=>'BillingController@grnAttachmentUpload'
        ]);

        Route::get('po-invoice-print/{id}',[
            'middleware'=>'permission:upload-po-attachment|billing-wise-po-attachment-list|po-cash-approval-list',
            'as'=>'po.invoice.print',
            'uses'=>'BillingController@poInvoicePrint'
        ]);

        Route::get('po-invoice-bills/{id}',[
            'as'=>'po.invoice.bills',
            'uses'=>'BillingController@poInvoiceBills'
        ]);

        Route::get('history/{id}',[
            'middleware'=>'permission:billing-audit-history|upload-po-attachment',
            'as'=>'po.history',
            'uses'=>'BillingController@history'
        ]);

        Route::get('billing-po-attachment-list',[
            'middleware'=>'permission:billing-wise-po-attachment-list',
            'as'=>'po.attachment.list',
            'uses'=>'BillingController@billingPOAttachmentList'
        ]);

        Route::post('po-invoice-approved', 'BillingController@billingUpdateAction')
        ->name('po.invoice.approved');

        Route::get('po-advance',[
            'middleware'=>'permission:po-advance-audit',
            'as'=>'po.advance.list',
            'uses'=>'BillingController@billingPOAdvaneList'
        ]);

        Route::post('po-advance-approved', 'BillingController@poAdvanceUpdateAction')
        ->name('po.advance.approved');

    });

    // approval range setup
    Route::resource('/range-setup','ApprovalRangeSetupController')
    ->middleware('permission: range-setup|range-setup-create|range-setup-edit|range-setup-delete');
    @include('accounts.php');

    Route::match(['get', 'post'], '/stock-update', 'StockUpdateController@index');
    Route::post('product-stock-list','StockUpdateController@productStockList');
    Route::post('stock-update-data','StockUpdateController@update');

    Route::resource('machineries-pi', 'MachineriesPiController');
});
