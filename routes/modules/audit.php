<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/audit')->as('audit.')->group(function (){
    Route::get('/', 'Audit\AuditController@index');
    Route::get('/data-transfer', 'Audit\AuditController@dataTransfer');
    Route::post('/data-transfer', 'Audit\AuditController@dataTransferStore');
    Route::get('/get-data', 'Audit\AuditController@getData');
    Route::get('/get-audit-data', 'Audit\AuditController@getAuditData');
    Route::get('/entries/{id}/edit', 'Audit\AuditController@journalEdit');
    Route::put('/update/{id}', 'Audit\AuditController@recordUpdate');
    Route::post('/entry-info', 'Audit\AuditController@getEntryInfo');
    Route::get('/ledger-statement', 'Audit\AuditController@ledgerStatement');
});