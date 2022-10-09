<?php
Route::resource('machine-inventory', 'MachineInventory\MachineInventoryController');
Route::resource('machine-library', 'MachineInventory\MachineLibraryController');
Route::get('machine-library-list', 'MachineInventory\MachineLibraryController@list');