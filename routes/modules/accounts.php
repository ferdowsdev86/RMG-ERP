<?php
Route::prefix('/accounts')->as('accounts.')->group(function (){

    Route::get('supplier-payments',[
        // 'middleware'=>'permission:accounts-list|accounts-create|accounts-edit|accounts-delete',
        'as'=>'supplier.payment.list',
        'uses'=>'Accounts\SupplierPaymentController@index'
    ]);

    Route::post('supplier-payments',[
        //'middleware'=>'permission:accounts-list|accounts-create|accounts-edit|accounts-delete',
        'as'=>'supplier.payment.store',
        'uses'=>'Accounts\SupplierPaymentController@store'
    ]);

    Route::post('billing-list',[
        // 'middleware'=>'permission:accounts-po-attachment-list',
        'as'=>'billing.list',
        'uses'=>'Accounts\SupplierPaymentController@billingList'
    ]);
    Route::post('payment-journal',[
        'uses'=>'Accounts\SupplierPaymentController@paymentJournal'
    ]);

    // Route::post('supplier-ledger-po-wise-generate',[
    //     //'middleware'=>'permission:supplier-ledger-generate',
    //     'as'=>'supplier.ledger.po-wise-generate',
    //     'uses'=>'Accounts\SupplierPaymentController@ledgerPOWiseGenerate'
    // ]);

    // Route::post('supplier-ledger-generate',[
    //     //'middleware'=>'permission:supplier-ledger-generate',
    //     'as'=>'supplier.ledger.generate',
    //     'uses'=>'Accounts\SupplierPaymentController@ledgerGenerate'
    // ]);

    Route::get('accounts-po-invoice-list/{id}',[
        'as'=>'po.invoice.list',
        'uses'=>'Accounts\SupplierPaymentController@poInvoiceList'
    ]);

    Route::get('supplier-ledgers',[
        'middleware'=>'permission:supplier-ledger-generate',
        'as'=>'supplier.ledger',
        'uses'=>'Accounts\SupplierLedgerController@index'
    ]);

    Route::get('local-supplier-ledgers',[
        // 'middleware'=>'permission:supplier-ledger-generate',
        'as'=>'local.supplier.ledger',
        'uses'=>'Accounts\LocalSupplierLedgerController@index'
    ]);

    Route::get('buyer-ledgers',[
        'middleware'=>'permission:supplier-ledger-generate',
        'as'=>'buyer.ledger',
        'uses'=>'Accounts\BuyerLedgerController@index'
    ]);

    Route::get('po-wise-entry-list',[
        'middleware'=>'permission:po-wise-entry-list',
        'as'=>'po.wise.entry.list',
        'uses'=>'Accounts\EntryListController@index'
    ]);

    Route::get('po-wise-entry-list/{po_id}', [
        'middleware' => 'permission:po-wise-entry-list',
        'as' => 'po.wise.entry.show',
        'uses' => 'Accounts\EntryListController@poWiseEntryList'
    ]);

    Route::get('po-wise-entry-list/{po_id}/print', 'Accounts\EntryListController@poWiseEntryListPrint');

    Route::get('supplier-wise-entry-list',[
        'middleware'=>'permission:supplier-wise-entry-list',
        'as'=>'supplier.wise.entry.list',
        'uses'=>'Accounts\EntryListController@supplierWiseEntryList'
    ]);

});

//Purchase Order Cash Approval from Financial Department
Route::get('po-cash-approval','Accounts\CashApprovalController@index')
        ->name('po.cash.approval.list')
        ->middleware('permission:po-cash-approval-list');
Route::get('po-cash-approval/create','Accounts\CashApprovalController@create')
        ->name('po.cash.approval.store')
        ->middleware('permission:po-cash-approval-list');
Route::post('po-cash-approval-store','Accounts\CashApprovalController@store')
        ->name('po.cash.approval.store')
        ->middleware('permission:po-cash-approval-list');
Route::get('po-cash-approval-edit/{id}','Accounts\CashApprovalController@edit')
        ->name('po.cash.approval.edit');
Route::post('po-cash-approval-update','Accounts\CashApprovalController@update')
        ->name('po.cash.approval.update');
//End
