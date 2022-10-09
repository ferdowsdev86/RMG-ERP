<?php
Route::resource('machine-inventory', 'MachineInventory\MachineInventoryController');
Route::resource('machine-library', 'MachineInventory\MachineLibraryController');
Route::get('machine-library-list', 'MachineInventory\MachineLibraryController@list');
Route::resource('skill-matrix', 'MachineInventory\SkillMatrixController');
Route::get('skill-matrix-list-data', 'MachineInventory\SkillMatrixController@list_data');
Route::get('skill-matrix-employee-list/{search_text}', 'MachineInventory\SkillMatrixController@employee_list');

// report builder summery
Route::get('ie/reports/builder', 'Ie\Reports\ReportBuilderController@index');
Route::get('ie/reports/builder-data', 'Ie\Reports\ReportBuilderController@reports');
