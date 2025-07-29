<?php

use Illuminate\Support\Facades\Route;
Route::resource('industrial_engineering/dashboard', 'MachineInventory\MachineInventoryController');
Route::resource('machine-library', 'MachineInventory\MachineLibraryController');
Route::get('machine-library-list', 'MachineInventory\MachineLibraryController@list');
Route::resource('skill-matrix', 'MachineInventory\SkillMatrixController');
Route::get('skill-matrix-list-data', 'MachineInventory\SkillMatrixController@list_data');
Route::post('skill-matrix-employee-list', 'MachineInventory\SkillMatrixController@employee_list');
Route::get('employee-qrcode-scanner', 'MachineInventory\SkillMatrixController@employee_qrcode_scanner');
Route::get('employee-qrcode-scan-data/{employee_id}', 'MachineInventory\SkillMatrixController@show_employee_id_wise_data');


Route::get('skill-matrix-old', 'MachineInventory\SkillMatrixController@indexOld');// oldFirst loading list
Route::get('skill-matrix-lists', 'MachineInventory\SkillMatrixController@indexList');// First loading list
Route::get('skill-matrix-operation-list-get', 'MachineInventory\SkillMatrixController@skillMatrixOperationData');// First loading list
Route::get('/operation-list-get/{master_id}', 'MachineInventory\SkillMatrixController@operationListGet'); // singel emplyee operationListGet
// report builder summery
Route::get('ie/reports/builder', 'Ie\Reports\ReportBuilderController@index');
Route::get('ie/reports/builder-data', 'Ie\Reports\ReportBuilderController@reports');
Route::get('ie/management-reports/builder', 'Ie\Reports\ReportBuilderController@managementReports');
Route::get('ie/reports/builder/pg-skill-matrix', 'Ie\Reports\ReportBuilderController@pgSkillMatrixReport');

Route::resource('operation-library', 'MachineInventory\OperationListController');
Route::get('operation-library-list', 'MachineInventory\OperationListController@list');

Route::post('skill-matrix/get-point', 'MachineInventory\SkillMatrixController@get_point');
Route::post('skill-matrix/get-final-result', 'MachineInventory\SkillMatrixController@get_final_result');
Route::group(['prefix' => 'ind_eng', 'namespace' => 'MachineInventory'], function () {
    Route::get('/cpms-list', 'CPMController@getCpms');
    Route::post('/cpms', 'CPMController@store');
    Route::put('/cpms/{cpm}', 'CPMController@update');

    Route::get('/day_efficiency/snapshots', 'DayEfficiencyController@getDayEfficiencies');
    Route::post('/day_efficiency/snapshots', 'DayEfficiencyController@storeDayEfficiency');
    
    Route::post('/day_efficiency/snapshots/backups', 'DayEfficiencyController@getPreviousBackupFiles')
        ->middleware('role_or_permission:Super Admin,Day Efficiency Backup File List');

    Route::post('/day_efficiency/snapshots/backups/{filename}', 'DayEfficiencyController@downloadBackupFile')
        ->where('filename', '.*')
        ->middleware('role_or_permission:Super Admin,Day Efficiency Backup File Download');

    Route::delete('/day_efficiency/snapshots/backups/{filename}', 'DayEfficiencyController@deleteBackupFile')
        ->where('filename', '.*')
        ->middleware('role_or_permission:Super Admin,Day Efficiency Backup File Delete');


    Route::get('/day_efficiency/snapshots/{dayEfficiencySnap}', 'DayEfficiencyController@getDayEfficiency');
    Route::get('/day_efficiency/snapshots/backups', 'DayEfficiencyController@getPreviousBackupFiles');

    Route::get('/day_efficiency/style-line-date-wise-smv', 'DayEfficiencyController@styleLineDateWiseSmv');
    Route::post('/day_efficiency/style-line-date-wise-smv', 'DayEfficiencyController@saveStyleLineDateWiseSmv');
    Route::resource('/day_efficiency', 'DayEfficiencyController');
    Route::put('/day_efficiency_remarks_update/{line_id}', 'DayEfficiencyController@day_efficiency_remarks_update');
    Route::get('/day_efficiency_sewing_daily_line_targets/{id}', 'DayEfficiencyController@get_sewing_daily_line_targets');
    Route::get('/day_efficiency_excel_data/{unit_id}/{production_date}', 'DayEfficiencyController@day_efficiency_excel_data');

    //top sheet
    Route::resource('/top_sheet', 'TopSheetController');
    Route::get('/top_sheet_excel_data/{unit_id}/{production_date}', 'TopSheetController@top_sheet_excel_data');
    Route::get('top_sheet_data', 'TopSheetController@getTopSheetData');
    Route::get('top_sheet_pdf_download', 'TopSheetController@pdfDownload');
    Route::post('top_sheet_pdf_download', 'TopSheetController@pdfDownload');

    //LineWiseEfficiency
    Route::resource('/line_wise_efficiency', 'LineWiseEfficiencyController');
    Route::get('/line_wise_efficiency_excel_data/{unit_id}/{production_date}', 'LineWiseEfficiencyController@line_wise_efficiency_excel_data');

    // Line Efficiency Analysis
    Route::get('/line_efficiency_analysis', 'LineEfficiencyAnalysis@index');
    Route::get('/line_efficiency_analysis/get_data', 'LineEfficiencyAnalysis@getData');
    Route::post('/line_efficiency_analysis/get_data', 'LineEfficiencyAnalysis@getData');
    Route::get('/line_efficiency_analysis/get_lines/{unit}', 'LineEfficiencyAnalysis@getLines');
    Route::get('/line_wise_efficiency_excel_data/{unit}/{line}/{start_date}/{end_date}', 'LineEfficiencyAnalysis@line_wise_efficiency_excel_data');
    Route::resource('man_power_requirements', 'ManPowerRequirementsController');
    Route::get('/man-power-requirements-list', 'ManPowerRequirementsController@indexList');
    Route::resource('/thread-tex-consumption', 'ThreadTexConsumptionController');
    Route::post('/thread-tex-consumption-update', 'ThreadTexConsumptionController@update');
    Route::get('/thread-tex-consumption-datatable', 'ThreadTexConsumptionController@dataTable');
    Route::get('/thread-color-list/{stl_id}', 'ThreadTexConsumptionController@colorList');
    Route::get('/thread-library-send-to-merchandiser/{stl_id}', 'ThreadTexConsumptionController@updateStatus');


});
