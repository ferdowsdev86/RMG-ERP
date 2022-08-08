<?php
Route::resource('compliance-category', 'Compliance\CategoryController');
Route::resource('compliance-subCategory', 'Compliance\SubCategoryController');
Route::resource('compliance-item', 'Compliance\ItemController');
Route::resource('compliance-item-transaction', 'Compliance\ItemTransactionCntroller');
Route::get('compliance-item-list', 'Compliance\ItemController@item_list');
Route::resource('compliance-master', 'Compliance\MasterController');
Route::resource('compliance-report', 'Compliance\ReportController');
Route::get('compliance/master/master_file_download/{id}', 'Compliance\MasterController@download');

Route::get('document-management', 'Compliance\ComplianceController@compliance');
Route::get('complianceCategory', 'Compliance\CategoryController@complianceCategory');
Route::get('complianceSubCategory', 'Compliance\SubCategoryController@complianceSubCategory');
Route::get('complianceMaster', 'Compliance\MasterController@complianceMaster');
Route::get('compliance/master-document-data', 'Compliance\MasterController@complianceMasterDocumentData');
Route::get('complianceMaster/excel-report', 'Compliance\MasterController@complianceMasterExcelReport');
Route::get('complianceReport', 'Compliance\MasterController@complianceReport');
Route::get('compliance/details-report', 'Compliance\MasterController@compliance_details_report');
Route::get('compliance/details-report/data', 'Compliance\MasterController@compliance_details_report_data');
Route::post('compliance/details-report-document-dependency', 'Compliance\MasterController@compliance_document_dependency');
Route::post('complianceMasterFileUpload', 'Compliance\MasterController@fileUpload');
Route::post('complianceItemListSearch', 'Compliance\MasterController@complianceItemListSearch');

Route::post('mbmUnit', 'Compliance\MasterController@mbmUnit');
Route::post('masterData', 'Compliance\MasterController@masterData');
Route::get('masterData/excel-report', 'Compliance\MasterController@masterData_excel_report');

Route::get('compliance/details-report/pdf', 'Compliance\MasterController@document_pdf');