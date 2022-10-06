<?php
Route::resource('machine-inventory', 'MachineInventory\MachineInventoryController');
Route::resource('machine-library', 'MachineInventory\MachineLibraryController');

// report builder summery
Route::get('ie/reports/builder', 'Ie\Reports\ReportBuilderController@index');
Route::get('ie/reports/builder-data', 'Ie\Reports\ReportBuilderController@reports');