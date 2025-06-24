<?php

Route::group(['prefix' => 'industrial_engineering', 'namespace' => 'IndustrialEngineering'], function () {
    Route::get('/', 'DashboardController@index');

    Route::group(['namespace' => 'Style'], function () {
        Route::resource('style_list', 'StyleController');
        Route::get('style/list', 'StyleController@list');
        Route::get('style/get_operation_wise_smv', 'StyleController@get_operation_wise_smv');
        Route::post('style/store_operation_cost/{style_id}', 'StyleController@store_operation_cost');
    });

    Route::resource('operation-config', 'OperationConfig\OperationConfigController');
    Route::get('/operation-config-list', 'OperationConfig\OperationConfigController@indexList');
    Route::post('/part-name-add', 'OperationConfig\OperationConfigController@partNamestore');
    Route::post('/operation-config-update', 'OperationConfig\OperationConfigController@update');
    Route::get('/operation-attributes', 'OperationConfig\OperationConfigController@attributes');
    Route::get('operation-config/by-part/{part}/{unit_id}', 'OperationConfig\OperationConfigController@show');
    Route::get('operation-config-edit/{part}/{unit_id}', 'OperationConfig\OperationConfigController@edit_operations');


    Route::resource('operation-breakdown', 'OperationBreakdown\OperationBreakdownController');
    Route::get('/operation-breakdown-list', 'OperationBreakdown\OperationBreakdownController@indexList');
    Route::get('/operation-breakdown-style-qty/{style_id}', 'OperationBreakdown\OperationBreakdownController@styleQty');
    Route::get('/operation-breakdown-style-shipment-info/{style_id}', 'OperationBreakdown\OperationBreakdownController@shipmentInfo');
    Route::post('/operation-breakdown-part-operations', 'OperationBreakdown\OperationBreakdownController@unitPartOperations');
    Route::get('/operation-breakdown-attributes', 'OperationBreakdown\OperationBreakdownController@attributes');
    Route::get('operation-breakdown/by-part/{part}', 'OperationBreakdown\OperationBreakdownController@show');

    Route::resource('line-layout-plan', 'LineLayoutPlan\LineLayoutPlanController');
    Route::get('/line-layout-plan-list', 'LineLayoutPlan\LineLayoutPlanController@dataTable');
    Route::get('/line-layout-plan-attributes', 'LineLayoutPlan\LineLayoutPlanController@attributes');
    Route::get('/line-layout-plan-styles/{unit_id}/{line_id}', 'LineLayoutPlan\LineLayoutPlanController@styles');
    Route::get('/line-layout-plan-operation-breakdown-data/{id}', 'LineLayoutPlan\LineLayoutPlanController@machine_data');

    Route::resource('process-grades', 'ProcessGrades\ProcessGradesController');
    Route::get('/process-grades-list', 'ProcessGrades\ProcessGradesController@indexList');

    Route::resource('npt-process-library', 'Setup\NptProcessLibraryController');
    Route::get('/npt-process-library-list', 'Setup\NptProcessLibraryController@dataTable');

    Route::resource('new-operation-library', 'Setup\NewOperationLibraryController');
    Route::get('/new-operation-library-list', 'Setup\NewOperationLibraryController@dataTable');

    Route::resource('pressure-foots', 'Setup\PressureFootsController');
    Route::get('/pressure-foots-list', 'Setup\PressureFootsController@dataTable');

    Route::resource('folder', 'Setup\FolderController');
    Route::get('/folder-list', 'Setup\FolderController@dataTable');

    Route::resource('guide', 'Setup\GuideController');
    Route::get('/guide-list', 'Setup\GuideController@dataTable');

    Route::resource('npt-process', 'NptProcessController');
    Route::get('npt-process-list', 'NptProcessController@dataTable');
    Route::get('machine-qrcode-scan-data/{machine_code}', 'NptProcessController@machineQrcodeScanData');
    Route::get('electrician-qrcode-scan-data/{electrician_id}', 'NptProcessController@electricianQrcodeScanData');
    Route::post('npt-process-update-electrician-data', 'NptProcessController@updateElectricianData');
    Route::post('npt-process-update-close-data', 'NptProcessController@updateProcessEndData');



});
Route::get('industrial_engineering/skill-matrices-new', 'MachineInventory\SkillMatrixController@newIndex');
Route::get('industrial_engineering/skill-matrix-new-attributes', 'MachineInventory\SkillMatrixController@newIndexAttributes');
Route::post('skill-matrix-employee-data-get', 'MachineInventory\SkillMatrixController@employeeDataGet');
Route::post('industrial_engineering/skill-matrix-details-store', 'MachineInventory\SkillMatrixController@skillMatrixDetailsStore');




Route::get('industrial_engineering/style/style_profile/{styleId}', 'Merch\Style\StyleController@getStyleProfile');

Route::get('download-bulletin-file/{folder}/{file}', 'IndustrialEngineering\Style\StyleController@downloadBulletinFile');
Route::delete('delete-bulletin-file/{style}', 'IndustrialEngineering\Style\StyleController@deleteBulletinFile');
