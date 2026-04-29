<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/accounting')->as('accounting.')->group(function (){
    //cash flow working report items
    Route::get('cash-flow-items', 'Pms\Accounts\CashFlowItemController@index');
    Route::get('cash-flow-item-trash/{id}', 'Pms\Accounts\CashFlowItemController@item_trash');
    Route::get('cash-flow-item-data', 'Pms\Accounts\CashFlowItemController@data');
    Route::post('cash-flow-item-store', 'Pms\Accounts\CashFlowItemController@store');
    Route::get('cash-flow-working-report', 'Pms\Accounts\CashFlowItemController@cash_flow_working_report');
    Route::get('cash-flow-working-report-data', 'Pms\Accounts\CashFlowItemController@cash_flow_working_report_data');
    //manual journal entry - new codes as per vue js
    Route::post('entry-save', 'Myaccounting\EntryController@entrySave');
    //service bill audit for AIT provision
    Route::get('service-bill-audit', 'BillTracking\BillTrackingController@sc_bill_audit');
    Route::get('service-bill-audited', 'BillTracking\BillTrackingController@sc_bill_audited');
    Route::post('service-bill-audit', 'BillTracking\BillTrackingController@sc_bill_audit_save');
    Route::get('service-bill-audit-data', 'BillTracking\BillTrackingController@sc_bill_audit_data');

    //po bill audit for AIT provision
    Route::get('audited-po-list', 'Pms\Purchase\PurchaseController@audited_po');
    Route::get('po-audit', 'Pms\Purchase\PurchaseController@po_audit');
    Route::get('po-audit-data', 'Pms\Purchase\PurchaseController@po_audit_data');
    Route::post('save-audited-po', 'Pms\Purchase\PurchaseController@audited_po_save');
    //bill submitted but not yet audited
    Route::get('bill-submitted-but-not-audited', 'BillTracking\BillTrackingController@billSubmittedButNotAudited');
    //budget
    Route::get('budget', 'Myaccounting\BudgetController@index');
    Route::get('budget/transfer', 'Myaccounting\BudgetController@budgetTransfer');
    Route::get('budget/transfer-data', 'Myaccounting\BudgetController@budgetTransferData');
    Route::get('budget/input', 'Myaccounting\BudgetController@budgetInput');
    Route::get('budget/input-data', 'Myaccounting\BudgetController@budgetInputData');
    Route::get('budget/get-individual-input-data', 'Myaccounting\BudgetController@getIndividualBudgetInputData');
    // Route::get('budget/approve', 'Myaccounting\BudgetController@budgetInput');
    Route::get('budget/approve', 'Myaccounting\BudgetController@budgetApprove');
    Route::get('budget/get-hod-data', 'Myaccounting\BudgetController@hod_data');
    Route::get('budget/get-finance-data', 'Myaccounting\BudgetController@finance_data');
    Route::get('budget/report', 'Myaccounting\BudgetController@budgetReport');
    Route::get('budget/report-data', 'Myaccounting\BudgetController@budgetReportData');
    Route::get('budget/report-data-pdf', 'Myaccounting\BudgetController@budgetReportDataPdf');
    Route::get('cash-budget', 'Myaccounting\BudgetController@index');
    Route::get('cash-budget-data', 'Myaccounting\BudgetController@getData');
    Route::get('cash-budget-data/{coa_id}', 'Myaccounting\BudgetController@getDataDetails');
    Route::post('cash-budget/data-transfer', 'Myaccounting\BudgetController@dataTransfer');
    Route::post('cash-budget/data-input', 'Myaccounting\BudgetController@dataInput');
    Route::get('budget/dept-budget-data', 'Myaccounting\BudgetController@deptBudgetData');
    Route::post('dept-budget-data/store', 'Myaccounting\BudgetController@deptBudgetDataStore');
    Route::get('budget-general-report', 'Myaccounting\BudgetController@generalReport');
    //banking information
    Route::get('bank-fund-flow-summary', 'Myaccounting\BankingInformationController@bankFundFlowSummary');
    Route::get('bank-fund-flow-summary-data', 'Myaccounting\BankingInformationController@bankFundFlowSummaryData');
    //custom query
    Route::get('get-ledger-suppliers/{coa_id}', 'Pms\Accounts\SupplierLedgerController@getLedgerSuppliers');
    Route::get('get-data-backup', 'Myaccounting\CustomController@getDataBackup');
    Route::get('get-data-backup-info', 'Myaccounting\CustomController@getDataBackupInfo');
    Route::post('data-backup-restore', 'Myaccounting\CustomController@dataBackupRestore');
    Route::post('supplier-ledger-backup-restore', 'Myaccounting\CustomController@supplierLedgerBackupRestore');
    Route::post('custom-excel-upload', 'Myaccounting\CustomController@import');
    Route::get('custom-query', 'Myaccounting\CustomController@index');
    Route::get('journal/item/delete/{id}', 'Myaccounting\EntryController@itemDelete');
    //daily trasaction summary
    Route::get('daily-trasaction-summary', 'Myaccounting\LedgerStatementController@dailyTransactionSummary');
    Route::get('daily-trasaction-details/{date}', 'Myaccounting\LedgerStatementController@dailyTransactionDetails');
    //
    Route::get('supplier-aging-report', 'Pms\Accounts\SupplierLedgerController@supplier_aging_report');
    //Route::get('supplier-aging-report1', 'Pms\Accounts\SupplierLedgerController@supplier_aging_report');
    Route::get('supplier-ledger-summary', 'Pms\Accounts\SupplierLedgerController@supplier_ledger_summary');
    Route::post('local-supplier-ledger-data', 'Pms\Accounts\LocalSupplierLedgerController@supplier_ledger_data');
    Route::get('get-supplier-aging-report', 'Pms\Accounts\SupplierLedgerController@supplier_aging_report');
    Route::get('supplier-aging-report/get-info', 'Pms\Accounts\SupplierLedgerController@supplier_aging_report_info');
    Route::get('supplier-aging-report/make-bill-paid/{id}/{type}', 'Pms\Accounts\SupplierLedgerController@make_bill_paid');

    Route::get('get-bank-transactions', 'Pms\BillingMasterController@get_bank_transactions');

    Route::get('courier-document-approval', 'Merch\SampleCourierController@courier_document_approval_list');
    Route::get('courier-bill', 'Merch\SampleCourierController@courier_document_bill');
    Route::get('get-sample-courier-waybills/{bill_receive_id}', 'Merch\SampleCourierController@getSampleCourierWaybills');

    Route::get('courier-bill-payment', 'Merch\SampleCourierController@courier_payments');
    Route::get('courier-bill-payment/{courier_id}', 'Merch\SampleCourierController@courier_payments');
    Route::post('courier-bill-payment', 'Merch\SampleCourierController@courier_bill_settlement');
    Route::get('get-way-bills', 'Commercial\Setup\CourierServiceNameController@get_way_bills');

    Route::get('check-grn-expense-process', 'Myaccounting\GRN\GRNController@check_grn_expense_process');
    Route::get('grn-expense-process', 'Myaccounting\GRN\GRNController@grn_expense_process');
    Route::post('grn-expense-process','Myaccounting\GRN\GRNController@post_grn_expense_process');
    Route::get('supplier-grn-ledger','Myaccounting\GrnController@unbilled');
    Route::get('grn-date-update', 'Myaccounting\GRN\GRNController@getGrnExpenseDate');

    //custom expense process
    Route::get('custom-expense-process', 'BillTracking\BillAuditController@customExpenseList');
    Route::get('get-custom-expense-datatable', 'BillTracking\BillAuditController@customExpenseListDataTable');
    Route::post('custom-expense-process','BillTracking\BillAuditController@customExpenseProcess');

    Route::resource('/','Myaccounting\DashboardController');
    Route::get('get-cheque-number/{bank_account_id}', 'Myaccounting\DashboardController@getChequeNumber');
    Route::get('get-cash-budget-summary', 'Myaccounting\DashboardController@getCashBudgetSummary');
    Route::get('get-receivable-summary', 'Myaccounting\DashboardController@getReceivableSummary');
    Route::get('get-payable-summary', 'Myaccounting\DashboardController@getPayableSummary');
    Route::get('get-cash-balance-summary', 'Myaccounting\DashboardController@getCashBalanceSummary');
    Route::get('get-bank-balance-summary', 'Myaccounting\DashboardController@getBankBalanceSummary');
    Route::post('approval','Myaccounting\DashboardController@approval');
    Route::resource('po-closing-activities','Myaccounting\POClosingActivitiesController');//->middleware('permission:po-closing-activities');
    Route::resource('asset-costing-entries','Myaccounting\FixedAssets\AssetCostingEntriesController');//->middleware('permission:asset-costing-entries');

    //->middleware('permission:cwip-to-asset');
    //--------Chart of accounts Start-------//
    Route::resource('companies','Myaccounting\CompanyController');//->middleware('permission:companies|company-create|company-edit|company-delete');
    Route::resource('cost-centres','Myaccounting\CostCentreController');//->middleware('permission:cost-centres|cost-centre-create|cost-centre-edit|cost-centre-delete');
    Route::get('cost-centres/check-unit-department/{company_id}/{unit_id}/{department_id}','Myaccounting\CostCentreController@checkUnitDepartment');
    Route::get('cost-centres-store','Myaccounting\CostCentreController@dataEntryStore');
    Route::resource('account-groups','Myaccounting\AccountGroupsController');//->middleware('permission:account-groupss|account-groups-create|account-groups-edit|account-groups-delete');
    Route::resource('chart-of-accounts','Myaccounting\ChartOfAccountsController');//->middleware('permission:chart-of-accounts|chart-of-accounts-create|chart-of-accounts-edit|chart-of-accounts-delete');
    Route::post('chart-of-accounts-upload','Myaccounting\ChartOfAccountsController@upload')->name('chart-of-accounts.upload');
    //--------Chart of accounts Start-------//

    //--------Settings Start-------//
    Route::resource('entry-types','Myaccounting\EntryTypesController');//->middleware('permission:entry-types|entry-type-create|entry-type-edit|entry-type-delete');
    Route::resource('tags','Myaccounting\TagsController');//->middleware('permission:tags|tag-create|tag-edit|tag-delete');
    Route::resource('bank-accounts','Myaccounting\BankAccountsController');//->middleware('permission:bank-accounts|bank-account-create|bank-account-edit|bank-account-delete');
    Route::resource('fiscal-years','Myaccounting\FiscalYearsController');//->middleware('permission:fiscal-years|fiscal-year-create|fiscal-year-edit|fiscal-year-delete');
    Route::resource('fiscal-year-closings','Myaccounting\FiscalYearClosingsController');//->middleware('permission:fiscal-year-closings|fiscal-year-closing-run');
    Route::resource('accounts-default-settings','Myaccounting\DefaultSettingsController');//->middleware('permission:reconciliation');
    Route::resource('advance-categories','Myaccounting\AdvanceCategoryController');//->middleware('permission:advance-categories|advance-category-create|advance-category-edit|advance-category-delete');
    //--------Settings End-------//

    //--------Entries Start-------//
    //Route::post('entries/bank-statement-preview','Myaccounting\EntryController@bank_statement_preview');
    Route::get('custom-qry','Myaccounting\EntryController@custom_qry');
    Route::post('entries/missing-journal-entry','Myaccounting\EntryController@missing_journal_entries');
    Route::resource('entries','Myaccounting\EntryController');//->middleware('permission:entries|entry-create|entry-view|entry-edit|entry-delete');
    Route::get('entries-new','Myaccounting\EntryController@new_index');//->middleware('permission:entries|entry-create|entry-view|entry-edit|entry-delete');
    Route::get('get-entry-list','Myaccounting\EntryController@dataTable');//->middleware('permission:entries|entry-create|entry-view|entry-edit|entry-delete');
    Route::get('unit-2-entries', 'Myaccounting\EntryController@unit2entries');
    Route::get('get-purchase-orders', 'Myaccounting\EntryController@getPurchaseOrders');
    //--------Entries End-------//

    //--------Cheque Register Start-------//
    Route::resource('cheque-books','Myaccounting\ChequeBookController');//->middleware('permission:cheque-books|cheque-book-pages|cheque-book-page-damage');
    Route::get('cheque-books/{id}/damage','Myaccounting\ChequeBookController@damage');//->middleware('permission:cheque-book-page-damage');
    Route::post('cheque-books/{id}/damage','Myaccounting\ChequeBookController@damaged');//->middleware('permission:cheque-book-page-damage');

    Route::get('cheque-books/{id}/tag-transactions','Myaccounting\ChequeBookController@tagTransaction');//->middleware('permission:cheque-book-tag-transactions');
    Route::post('cheque-books/{id}/tag-transactions','Myaccounting\ChequeBookController@tagTransactions');//->middleware('permission:cheque-book-tag-transactions');
    Route::get('bank-cheque-book-avaliable-check/{id}','Myaccounting\ChequeBookController@bank_cheque_book_avaliable_check');

    Route::resource('cheque-register','Myaccounting\ChequeRegisterController');//->middleware('permission:cheque-register');
    Route::get('cheque-register-data','Myaccounting\ChequeRegisterController@dataTable');
    Route::post('cheque-date-update','Myaccounting\ChequeRegisterController@chequeDateUpdate');
    Route::post('cheque-print-status-update','Myaccounting\ChequeRegisterController@chequePrintStatusUpdate');
    Route::post('cheque-damage-status-update','Myaccounting\ChequeRegisterController@chequeDamageStatusUpdate');
    Route::post('cheque-register/change-approval-status','Myaccounting\ChequeRegisterController@approvalStatusUpdate');

    //--------Cheque Register End-------//

    //--------Reports Start-------//
    Route::resource('balance-sheet','Myaccounting\BalanceSheetController');//->middleware('permission:balance-sheet|balance-sheet-print|balance-sheet-pdf|balance-sheet-excel');

    Route::resource('profit-loss','Myaccounting\ProfitLossController');//->middleware('permission:profit-loss|profit-loss-print|profit-loss-pdf|profit-loss-excel');

    Route::get('trial-balance','Myaccounting\TrialBalanceController@index')->middleware('permission:trial-balance');
    Route::get('trial-balance-data','Myaccounting\TrialBalanceController@report_data')->middleware('permission:trial-balance');

    Route::get('trial-balance-with-cost-center','Myaccounting\TrialBalanceDetailsController@index');
    Route::post('trial-balance-with-cost-center-data','Myaccounting\TrialBalanceDetailsController@report_data');

    Route::get('ledger-report','Myaccounting\AccountGroupWiseLedgerController@index');
    Route::post('ledger-report-data','Myaccounting\AccountGroupWiseLedgerController@report_data');
    Route::get('ledger-report-unit-list','Myaccounting\AccountGroupWiseLedgerController@unit_list');
    Route::get('ledger-report-cost-center-list/{unit_id}','Myaccounting\AccountGroupWiseLedgerController@cost_center_list');
    Route::get('ledger-report-account-group-list','Myaccounting\AccountGroupWiseLedgerController@account_group_list');
    Route::get('ledger-report-account-group-wise-coa-list/{id}','Myaccounting\AccountGroupWiseLedgerController@account_group_wise_coa_list');
    Route::get('ledger-report-coa-list','Myaccounting\AccountGroupWiseLedgerController@coa_list');
    //Monthly Budget Report
    Route::get('monthly-budget','Myaccounting\MonthlyBudgetController@index');
    Route::post('monthly-budget-data','Myaccounting\MonthlyBudgetController@report_data');

    // Bill Awaiting JNL Entry
    Route::get('bills-awaiting-jnl-entries','Myaccounting\BillAwaitingJnlEntryController@index');
    Route::post('bill-awaiting-jnl-entry-data','Myaccounting\BillAwaitingJnlEntryController@report_data');
    Route::get('bill-awaiting-jnl-entry-invoice', 'Myaccounting\BillAwaitingJnlEntryController@report_invoice');

    //Only closing balance
    Route::get('trial-balance-with-balance','Myaccounting\TrialBalanceController@onlyWithClosingBalance');//->middleware('permission:trial-balance-with-balance|trial-balance-print|trial-balance-pdf|trial-balance-excel');

    Route::resource('ledger-statement','Myaccounting\LedgerStatementController');//->middleware('permission:ledger-statement|ledger-statement-print|ledger-statement-pdf|ledger-statement-excel');
    Route::get('cash-point-employee-ledger','Myaccounting\LedgerStatementController@cashPointEmployeeLedger');//->middleware('permission:ledger-statement|ledger-statement-print|ledger-statement-pdf|ledger-statement-excel');
    Route::get('employee-ledger-statement','Myaccounting\LedgerStatementController@employeeWiseGeneralLedger');
    Route::get('get-ledgers-by-search','Myaccounting\LedgerStatementController@search');
    Route::post('get-cost-centers','Myaccounting\LedgerStatementController@get_cost_centers');

    Route::resource('ledger-entries','Myaccounting\LedgerEntriesController');//->middleware('permission:ledger-entries|ledger-entries-print|ledger-entries-pdf|ledger-entries-excel');

    Route::resource('reconciliation','Myaccounting\ReconciliationController');//->middleware('permission:reconciliation');
    //--------Reports End-------//

    //--------Fixed Assets Start-------//
    Route::resource('fixed-asset-locations','Myaccounting\FixedAssets\FixedAssetLocationsController');//->middleware('permission:fixed-asset-locations|fixed-asset-location-create|fixed-asset-location-edit|fixed-asset-location-delete');

    Route::resource('fixed-asset-distributions','Myaccounting\FixedAssets\FixedAssetDistributionsController');//->middleware('permission:fixed-assets-distributions|fixed-assets-distribution-history');

    Route::resource('my-assets','Myaccounting\FixedAssets\MyFixedAssetsController');//->middleware('permission:my-assets|receive-asset');

    Route::resource('print-fixed-asset-barcodes','Myaccounting\FixedAssets\FixedAssetBarcodeController');//->middleware('permission:fixed-asset-barcode');
    Route::get('get-batches/{item_id}','Myaccounting\FixedAssets\FixedAssetBarcodeController@getBatches');//->middleware('permission:fixed-asset-barcode');

    Route::resource('fixed-asset-inspections','Myaccounting\FixedAssets\FixedAssetInspectionController');//->middleware('permission:fixed-asset-physical-status|fixed-asset-physical-status-update|fixed-asset-physical-status-history');

    Route::resource('fixed-asset-movements','Myaccounting\FixedAssets\FixedAssetMovementController');//->middleware('permission:fixed-asset-movements|fixed-asset-movement-approval|fixed-asset-move');

    //depreciation
    Route::resource('process-depreciation','Myaccounting\FixedAssets\ProcessDepreciationController');//->middleware('permission:process-depreciation');

    Route::resource('depreciation-book','Myaccounting\FixedAssets\DepreciationBookController');//->middleware('permission:process-depreciation');
    Route::post('depreciation-book-data','Myaccounting\FixedAssets\DepreciationBookController@dataTable');

    Route::resource('fixed-assets-valuations','Myaccounting\FixedAssets\FixedAssetsValuationController');//->middleware('permission:fixed-assets-valuations');
    //depreciation

    //disposal
    Route::resource('fixed-asset-disposal','Myaccounting\FixedAssets\FixedAssetDisposalController');//->middleware('permission:fixed-asset-disposal');
    Route::resource('disposed-fixed-assets','Myaccounting\FixedAssets\DisposedFixedAssetsController');//->middleware('permission:fixed-asset-disposal-history');
    Route::get('item-disposal', 'Myaccounting\FixedAssets\DisposalController@itemDisposals');
    Route::post('item-disposal', 'Myaccounting\FixedAssets\DisposalController@itemDisposalStore');
    Route::post('item-disposal/journal', 'Myaccounting\FixedAssets\DisposalController@itemDisposalJournal');
    Route::post('dispose-item', 'Myaccounting\FixedAssets\DisposalController@itemDisposalJournal');
    Route::get('disposed-items', 'Myaccounting\FixedAssets\DisposalController@disposedItems');
    //disposal


    //Fixed Asset Report
    Route::get('fixed-asset-register','Myaccounting\FixedAssets\FixedAssetReportController@assetRegister');//->middleware('permission:fixed-asset-register');
    Route::get('asset-cost-breakdown','Myaccounting\FixedAssets\FixedAssetReportController@assetCostBreakdown');//->middleware('permission:asset-cost-breakdown');
    Route::get('category-wise-asset-register','Myaccounting\FixedAssets\FixedAssetReportController@categoryWiseAssetRegister');//->middleware('permission:category-wise-asset-register');
    Route::get('sub-category-wise-asset-register','Myaccounting\FixedAssets\FixedAssetReportController@subCategoryWiseAssetRegister');//->middleware('permission:sub-category-wise-asset-register');

    Route::get('fixed-asset-report','Myaccounting\FixedAssets\FixedAssetReportController@assetReport');//->middleware('permission:fixed-asset-report');

    Route::get('fixed-asset-report/getSubCategories/{categoryId}','Myaccounting\FixedAssets\FixedAssetReportController@getSubCategories');

    Route::get('fixed-asset-report/getProducts/{subcategoryId}','Myaccounting\FixedAssets\FixedAssetReportController@getProducts');

    Route::get('fixed-asset-report/getBatches/{productId}','Myaccounting\FixedAssets\FixedAssetReportController@getBatches');

    Route::get('fixed-asset-report/getItems/{batch_id}/{userId}','Myaccounting\FixedAssets\FixedAssetReportController@getItems');

    Route::get('cost-center-wise-fixed-asset-report','Myaccounting\FixedAssets\FixedAssetReportController@costCenterWiseReport');//->middleware('permission:cost-center-wise-fixed-asset-report');

    Route::get('fixed-asset-physical-status-report','Myaccounting\FixedAssets\FixedAssetReportController@physicalStatusReport');//->middleware('permission:fixed-asset-physical-status-report');

    Route::get('posted-fixed-asset-movement-status-report','Myaccounting\FixedAssets\FixedAssetReportController@postedFAMovementStatusReport');//->middleware('permission:posted-fixed-asset-movement-status-report');

    Route::resource('asset-history-report','Myaccounting\FixedAssets\AssetHistoryReportController');//->middleware('permission:asset-history-report');

    Route::resource('reconcile-bank-account','Myaccounting\ReconcileBankAccountController');//->middleware('permission:reconcile-bank-account');
    Route::resource('bank-reconciliation-history','Myaccounting\BankReconciliationHistoryController');//->middleware('permission:bank-reconciliation-history');
    Route::resource('bank-reconciliation-statements','Myaccounting\BankReconciliationStatementsController');//->middleware('permission:bank-reconciliation-statements');

    //Currencies
    Route::resource('currency-types','Myaccounting\CurrencyTypeController');//->middleware('permission:currency-types');
    Route::resource('currencies','Myaccounting\CurrencyController');//->middleware('permission:currencies');
    Route::resource('exchange-rates','Myaccounting\ExchangeRateController');//->middleware('permission:exchange-rates');

    //Loans
    Route::resource('loan-types','Myaccounting\Loan\LoanTypeController');//->middleware('permission:loan-types');
    Route::post('stl/process-interest','Myaccounting\Loan\STLController@processInterest'); //->middleware('permission:loans');
    Route::get('loans/quarterly-interest/{loan}','Myaccounting\Loan\LoanController@getQuarterlyInterest')->name('loan.quarterly.process');
    Route::get('loans/loan-settlements', 'Myaccounting\Loan\LoanController@loanSettlementIndex')->name('loan.settlement');
    // Route::get('loans/quarterly-interest/{loan}','Myaccounting\Loan\LoanController@quarterlyInterestIndex');
    Route::resource('stl','Myaccounting\Loan\STLController');//->middleware('permission:loans');
    Route::post('loans/{loan}/paid', 'Myaccounting\Loan\LoanController@paid');
    Route::get('process-quarterly-loan-interests-and-settlement','Myaccounting\Loan\LoanController@quarterlyInterestIndex')->name('loan.quarterly.interest.n.settlement.process');
    Route::post('get-loans-by-type', 'Myaccounting\Loan\LoanController@getLoansByType');
    Route::post('get-quarterly-interests', 'Myaccounting\Loan\LoanController@getQuarterlyInterests');
    Route::post('stl-quarterly-interest-payment', 'Myaccounting\Loan\STLController@quarterlyInterestPayment');
    Route::post('early-sattlement', 'Myaccounting\Loan\STLController@earlySattlement');
    Route::post('partial-payment', 'Myaccounting\Loan\STLController@partialPayment');

    //FDR Routes
    Route::resource('fdr','Myaccounting\Loan\FDRController');
    Route::get('fdr-data','Myaccounting\Loan\FDRController@dataTable');
    Route::post('fdr-renew','Myaccounting\Loan\FDRController@fdrRenew');
    Route::post('fdr-encash','Myaccounting\Loan\FDRController@fdrEncash');

    // LTL routes
    Route::get('/ltl/process-payments', 'Myaccounting\Loan\LTLController@getProcessPayment');
    Route::post('/ltl/process-payments', 'Myaccounting\Loan\LTLController@postProcessPayment');
    Route::post('/ltl/get-quarterly-interests', 'Myaccounting\Loan\LTLController@getQuarterlyInterests');
    Route::post('/ltl/quarterly-interest-payment', 'Myaccounting\Loan\LTLController@quarterlyInterestPayment');
    Route::post('/ltl/quarterly-principal-payment', 'Myaccounting\Loan\LTLController@quarterlyPrincipalPayment');
    Route::resource('ltl', 'Myaccounting\Loan\LTLController');
    Route::post('ltl/{ltl}/active', 'Myaccounting\Loan\LTLController@activate');
    Route::get('ltl/{ltl}/draws', 'Myaccounting\Loan\LTLController@draws');
    Route::post('ltl/{ltl}/draws', 'Myaccounting\Loan\LTLController@createDraw');
    Route::get('ltl-data', 'Myaccounting\Loan\LTLController@dataTable');

    Route::post('/ltl/early-settle/{id}', 'Myaccounting\Loan\LTLController@earlySettle');//nuk


    //Lease Route
    Route::resource('lease','Myaccounting\Loan\LeaseController');
    Route::get('lease-data','Myaccounting\Loan\LeaseController@dataTable');
    Route::get('lease-payment-list','Myaccounting\Loan\LeaseController@payment_list');
    Route::post('lease-payment-update','Myaccounting\Loan\LeaseController@payment_update');


    Route::resource('loan-payments','Myaccounting\Loan\LoanPaymentController');//->middleware('permission:loan-payments');

    Route::resource('supplier-balance', 'Myaccounting\SupplierBalanceController')
    ->middleware('permission:supplier-balance');

    Route::resource('advance-clearings', 'Myaccounting\AdvanceClearingController')
    ->middleware('permission:advance-clearing|advance-clearing-posting');

    Route::resource('bank-currency-transfer', 'Myaccounting\BankCurrencyTransferController')
    ->middleware('permission:bank-currency-transfer|run-bank-currency-transfer');

    //unrealized currency Evaluation
    Route::resource('unrealized-currency-settings', 'Myaccounting\UnrealizedCurrencySettingsController')
    ->middleware('permission:unrealized-currency-settings');

    Route::resource('unrealized-currency-evaluation', 'Myaccounting\UnrealizedCurrencyEvaluationController')
    ->middleware('permission:unrealized-currency-events');

    Route::resource('unrealized-currency-histories', 'Myaccounting\UnrealizedCurrencyHistoriesController')
    ->middleware('permission:unrealized-currency-event-histories');
    //unrealized currency Evaluation

    Route::get('iou-payment-monitoring', 'Myaccounting\IOUController@iou_payment_monitoring');
    Route::post('iou-payment-monitoring-data', 'Myaccounting\IOUController@payment_monitoring_datatable');

    Route::get('iou-list', 'Myaccounting\IOUController@index')->middleware('permission:Finance IOU List');
    Route::get('iou/{id}', 'Myaccounting\IOUController@show')->middleware('permission:Finance IOU View');
    Route::get('iou/{id}/edit', 'Myaccounting\IOUController@edit')->middleware('permission:Finance IOU Edit');
    Route::post('iou-data', 'Myaccounting\IOUController@dataTable');
    Route::post('iou-update', 'Myaccounting\IOUController@update');
    Route::get('iou-cancel/{id}', 'Myaccounting\IOUController@cancel_iou');
    Route::post('iou-cash-adjustment', 'Myaccounting\IOUController@iou_cash_adjustment');
    Route::get('iou-approval-status/{id}', 'Myaccounting\IOUController@approval_iou');
    Route::get('department-wise-employee-list', 'Myaccounting\IOUController@departmentWiseEmployee');

    Route::get('employee-ledger', 'Myaccounting\EmployeeLedgerController@index')->middleware('permission:Employee Ledger');
    Route::post('employee-ledger-data', 'Myaccounting\EmployeeLedgerController@report_data');

    Route::resource('iou-adjustment', 'Myaccounting\IOUAdjustmentController')
    ->middleware('permission:IOU Adjustment List|IOU Adjustment Edit|IOU Adjustment View');
    Route::post('iou-adjustment-data', 'Myaccounting\IOUAdjustmentController@dataTable');

    Route::resource('bill-adjustment', 'Myaccounting\BillingAdjustmentController');
    Route::post('bill-adjustment-data', 'Myaccounting\BillingAdjustmentController@dataTable');
    Route::post('bill-finance-status', 'Myaccounting\BillingAdjustmentController@updateFinanceStatus');
    Route::post('bill-info', 'Myaccounting\BillingAdjustmentController@bill_info');

    Route::get('bill-monitoring', 'Myaccounting\ServiceBillingAdjustmentController@monitoring');
    Route::get('bill-monitoring-list', 'Myaccounting\ServiceBillingAdjustmentController@monitoringList');

    Route::get('service-bill-adjustment', 'Myaccounting\ServiceBillingAdjustmentController@index');
    Route::get('bill-finance-list', 'Myaccounting\ServiceBillingAdjustmentController@dataTable');
    Route::get('bill-finance/get-bill-info', 'Myaccounting\ServiceBillingAdjustmentController@getBillInfo');
    Route::patch('bill-finance/statusChange/{id}', 'Myaccounting\ServiceBillingAdjustmentController@billRecieve');
    Route::get('employee-iou-list/{id}', 'Myaccounting\ServiceBillingAdjustmentController@employee_iou_list');
    Route::get('bill-finance-journals/{id}', 'Myaccounting\ServiceBillingAdjustmentController@bill_journals');
    Route::post('bill-finance-multiple-adjustment', 'Myaccounting\ServiceBillingAdjustmentController@settleMultipleBill');

    Route::get('cf_import_bill_show/{id}', 'Myaccounting\ServiceBillingAdjustmentController@cf_import_bill_show');
    Route::get('cf_export_bill_show/{id}', 'Myaccounting\ServiceBillingAdjustmentController@cf_export_bill_show');
    Route::get('bill_tracking/bill_receive/get-export-categories', 'Myaccounting\ServiceBillingAdjustmentController@getExportCategories');
    Route::get('bill_tracking/bill_receive/getCategories', 'Myaccounting\ServiceBillingAdjustmentController@getCategories');
    Route::get('billReceive/zipDownload/{id}', 'Myaccounting\ServiceBillingAdjustmentController@downloadZipFile');

    Route::post('payment-journal',[
        'uses'=>'Pms\Accounts\SupplierPaymentController@paymentJournal'
    ]);
    Route::post('service-bill-adjustment/change-approval-status','Myaccounting\ServiceBillingAdjustmentController@changeBillApprovalStatus');

    //Vat & Tax Payment
    Route::get('vat-tax-payment', 'Myaccounting\VatTaxPaymentController@index');
    Route::post('vat-tax-payment-data', 'Myaccounting\VatTaxPaymentController@paymentData');
    Route::post('vat-tax-payment-store', 'Myaccounting\VatTaxPaymentController@store');

    Route::get('product-coa-setup','Myaccounting\ProductCOAController@index');
    Route::post('product-coa-list','Myaccounting\ProductCOAController@productList');
    Route::post('product-coa-update','Myaccounting\ProductCOAController@update');

    Route::resource('grn-list','Myaccounting\FixedAssets\CWIPGRNController');
    Route::get('grn-list-data','Myaccounting\FixedAssets\CWIPGRNController@dataTable');
    Route::get('grn-journal/{id}','Myaccounting\FixedAssets\CWIPGRNController@grnJournal');

    Route::get('asset-monitoring-report','Myaccounting\FixedAssets\AssetMonitoringController@index');
    Route::get('asset-monitoring-report-data','Myaccounting\FixedAssets\AssetMonitoringController@reportData');

    Route::resource('asset','Myaccounting\FixedAssets\AssetController');
    Route::get('asset-report','Myaccounting\FixedAssets\AssetController@assetReport');
    Route::get('asset-batch-items','Myaccounting\FixedAssets\AssetController@assetBatchItems');
    Route::get('asset-report-data','Myaccounting\FixedAssets\AssetController@assetReportData');
    Route::get('asset-data','Myaccounting\FixedAssets\AssetController@dataTable');
    Route::post('major-category-save','Myaccounting\FixedAssets\AssetController@majorCategorySave');
    Route::post('minor-category-save','Myaccounting\FixedAssets\AssetController@minorCategorySave');
    Route::get('asset-category','Myaccounting\FixedAssets\AssetController@assetCategory');
    Route::get('asset-category-list','Myaccounting\FixedAssets\AssetController@assetCategoryList');
    Route::get('get-minor-category-list/{major_category_id}','Myaccounting\FixedAssets\AssetController@getMinorCategoryList');
    Route::get('asset-category/report','Myaccounting\FixedAssets\AssetController@assetCategoryReport');
    Route::get('asset-category-items','Myaccounting\FixedAssets\AssetController@assetCategoryItems');
    Route::get('asset-depreciations/{id}','Myaccounting\FixedAssets\AssetController@assetDepreciations');

    Route::get('cwip-to-asset','Myaccounting\FixedAssets\CWIPtoAssetController@index');
    Route::get('cwip-to-asset/{report}','Myaccounting\FixedAssets\CWIPtoAssetController@index');
    Route::get('cwip-to-asset-data','Myaccounting\FixedAssets\CWIPtoAssetController@dataTable');
    Route::get('cwip-to-asset-data/{report}','Myaccounting\FixedAssets\CWIPtoAssetController@dataTable');
    Route::post('cwip-to-asset-booking','Myaccounting\FixedAssets\CWIPtoAssetController@store');
    Route::get('cost-center-list','Myaccounting\FixedAssets\CWIPtoAssetController@costCenterList');
    Route::get('department-list','Myaccounting\FixedAssets\CWIPtoAssetController@departmentList');
    Route::get('employee-list','Myaccounting\FixedAssets\CWIPtoAssetController@employeeList');
    Route::get('line-list','Myaccounting\FixedAssets\CWIPtoAssetController@lines');
    Route::get('project-list','Myaccounting\FixedAssets\CWIPtoAssetController@projectList');
    Route::get('asset-ledger-list','Myaccounting\FixedAssets\CWIPtoAssetController@assetLedgers');
    Route::get('unit-list','Myaccounting\FixedAssets\CWIPtoAssetController@unit_list');
    Route::get('floor-line-list','Myaccounting\FixedAssets\CWIPtoAssetController@floor_line_list');
    Route::post('update-floor-line','Myaccounting\FixedAssets\CWIPtoAssetController@updateFloorLine');
    Route::get('cwip-asset-ledger-list','Myaccounting\FixedAssets\CWIPtoAssetController@cwip_asset_account_list');
    Route::get('location-list','Myaccounting\FixedAssets\CWIPtoAssetController@location_list');

    Route::get('cash-requisition','Myaccounting\CashRequisitionController@index');
    Route::get('cash-requisition-data','Myaccounting\CashRequisitionController@dataTable');
    Route::post('cash-requisition-change-approval-status','Myaccounting\CashRequisitionController@changeStatus');
    Route::get('cash-requisition-send-to-approve/{id}','Myaccounting\CashRequisitionController@sendToApprove');
    Route::post('cash-requisition-store','Myaccounting\CashRequisitionController@store');
    Route::post('cash-requisition-withdraw','Myaccounting\CashRequisitionController@cashWithdraw');

    //Profit Loss Report
    Route::get('income-statement-report','Myaccounting\IncomeStatementReportController@index');
    Route::get('income-statement-report-data','Myaccounting\IncomeStatementReportController@report_data');

    //Operational KPI
    Route::get('operational-kpi-report','Myaccounting\OperationalKPIReportController@index');
    Route::get('operational-kpi-report-data','Myaccounting\OperationalKPIReportController@report_data');
    
    //Operational KPI
    Route::get('production-performance','Myaccounting\ProductionPerformanceReportController@index');
    Route::get('production-performance-data','Myaccounting\ProductionPerformanceReportController@report_data');

    //Operational KPI
    Route::get('operating-and-net-profit-report','Myaccounting\OperatingAndNetProfitController@index');
    Route::get('operating-and-net-profit-report-data','Myaccounting\OperatingAndNetProfitController@report_data');

    //Profit Loss Report
    Route::get('profit-loss-report','Myaccounting\ProfitLossReportController@index');
    Route::get('profit-loss-report-data','Myaccounting\ProfitLossReportController@report_data');
    Route::post('profit-loss-report-data/group-ledgers','Myaccounting\ProfitLossReportController@group_ledgers');

    Route::get('monthly-performance-report','Myaccounting\MonthlyPerformanceReportController@index');

     //Cost Of Material Report
    Route::get('cost-of-material-report','Myaccounting\CostOfMaterialReportController@index');
    Route::get('cost-of-material-report-data','Myaccounting\CostOfMaterialReportController@report_data');
    Route::get('cost-of-material-report-attributes','Myaccounting\CostOfMaterialReportController@attributes');

     //Cost Of Material Report New
    Route::get('cost-of-material-report-new','Myaccounting\CostOfMaterialReportController@indexNew');
    Route::get('cost-of-material-report-data-new','Myaccounting\CostOfMaterialReportController@reportDataNew');
    Route::get('cost-of-material-report-attributes-new','Myaccounting\CostOfMaterialReportController@attributesNew');

    Route::resource('monthly-dollar-rate','Myaccounting\MonthlyDollarRateController');
    Route::get('monthly-dollar-rate-datatable','Myaccounting\MonthlyDollarRateController@dataTable');

    Route::get('monthly-financial-analysis','Myaccounting\MonthlyFinancialAnalysisController@index');

    Route::get('supplier-cash-ledger','Myaccounting\SupplierCashLedgerController@index');
    Route::post('supplier-cash-ledger-data','Myaccounting\SupplierCashLedgerController@report_data');

    Route::resource('monthly-common-salary','Myaccounting\MonthlyCommonSalaryController');
    Route::get('monthly-common-salary-datatable','Myaccounting\MonthlyCommonSalaryController@dataTable');
    Route::get('marketing-employee-list/{month_year}','Myaccounting\MonthlyCommonSalaryController@marketing_employees');
    Route::get('foreign-employee-list','Myaccounting\MonthlyCommonSalaryController@foreign_employees');
    Route::get('monthly-common-salary-dollar-rate/{month_year}','Myaccounting\MonthlyCommonSalaryController@monthly_dollar_rate');
    Route::get('monthly-common-salary-unit-list','Myaccounting\MonthlyCommonSalaryController@units');
    Route::get('monthly-common-salary-cost-center-list','Myaccounting\MonthlyCommonSalaryController@cost_center_list');

    Route::get('monthly-update-profit-loss-report','Myaccounting\MonthlyUpdateProfitLossReportLedgerHeadController@index');
    Route::post('monthly-update-profit-loss-store','Myaccounting\MonthlyUpdateProfitLossReportLedgerHeadController@store');
    Route::get('monthly-update-profit-loss-report/edit/{id}','Myaccounting\MonthlyUpdateProfitLossReportLedgerHeadController@edit');
    Route::get('monthly-update-profit-loss-report-datatable','Myaccounting\MonthlyUpdateProfitLossReportLedgerHeadController@dataTable');
    Route::get('ledger-data-monthly-update-profit-loss','Myaccounting\MonthlyUpdateProfitLossReportLedgerHeadController@ledgerData');
});
Route::get('all-supplier-list', 'Myaccounting\VatTaxPaymentController@supplierList');

// supports
Route::group(['prefix' => 'accounting/supports', 'namespace' => 'Myaccounting\Support'], function () {
    Route::get('po_ijo_check', 'PoIjoCheckController@index');
    Route::get('po_ijo_check_report', 'PoIjoCheckController@reports');
    Route::post('po_ijo_check_report_filter', 'PoIjoCheckController@filterPoIjos');
    // bill monitoring
    Route::get('bill-monitoring-check', 'ServiceBillMonitoringController@index');
    Route::get('bill-monitoring-report', 'ServiceBillMonitoringController@report');
    Route::post('bill-monitoring-report-filter', 'ServiceBillMonitoringController@filter');

    // invoice search
    Route::get('invoice-seach', 'ServiceBillMonitoringController@invSearch');

    // po search
    Route::get('po-seach', 'ServiceBillMonitoringController@poSearch');

    // supplier search
    Route::get('supplier-seach', 'ServiceBillMonitoringController@supplierSearch');

});
