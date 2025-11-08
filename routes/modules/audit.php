<?php

use Illuminate\Support\Facades\Route;

//ledger report
Route::get('mbm-accounts/report/ledger-report', 'Audit\AccountGroupWiseLedgerController@index');
Route::post('mbm-accounts/report/ledger-report-data','Audit\AccountGroupWiseLedgerController@report_data');
Route::get('mbm-accounts/report/ledger-report-unit-list','Audit\AccountGroupWiseLedgerController@unit_list');
// Route::get('ledger-report-cost-center-list/{unit_id}','Audit\AccountGroupWiseLedgerController@cost_center_list');
Route::get('mbm-accounts/report/ledger-report-account-group-list','Audit\AccountGroupWiseLedgerController@account_group_list');
Route::get('mbm-accounts/report/ledger-report-account-group-wise-coa-list/{id}','Audit\AccountGroupWiseLedgerController@account_group_wise_coa_list');
Route::get('mbm-accounts/report/ledger-report-coa-list','Audit\AccountGroupWiseLedgerController@coa_list');

Route::prefix('audit')->as('audit.')->group(function (){
    Route::get('/', 'Audit\AuditController@index');
    Route::get('data-transfer', 'Audit\AuditController@dataTransfer');
    Route::post('data-transfer', 'Audit\AuditController@dataTransferStore');
    Route::post('data-delete', 'Audit\AuditController@dataDelete');
    Route::post('entry-head-change', 'Audit\AuditController@auditHeadChange');
    Route::get('get-data', 'Audit\AuditController@getData');
    Route::get('get-audit-data', 'Audit\AuditController@getAuditData');
    Route::get('entries/{id}/edit', 'Audit\AuditController@journalEdit');
    Route::put('update/{id}', 'Audit\AuditController@recordUpdate');
    Route::post('entry-save', 'Audit\AuditController@entrySave');
    Route::post('entry-update', 'Audit\AuditController@entryUpdate');
    Route::post('entry-info', 'Audit\AuditController@getEntryInfo');
    Route::get('get-attributes', 'Audit\AuditController@getAttributes');
    Route::resource('coa','Myaccounting\AuditChartOfAccountsController');
    Route::resource('account-groups','Myaccounting\AuditAccountGroupsController');

    Route::prefix('report')->as('report.')->group(function (){
        Route::get('ledger-statement', 'Audit\AuditController@ledgerStatement');
        Route::get('get-ledger-data', 'Audit\AuditController@getLedgerData');
        Route::get('trial-balance', 'Audit\AuditController@trialBalance');
        Route::post('trial-balance-data','Audit\AuditController@trialBalanceData')->middleware('permission:trial-balance');
    });
});