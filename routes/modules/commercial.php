<?php
// Route::get('/','Commercial\DashboardController@index');

#--------- Dashboard ------------------ #
// Route::group(['middleware' => ['role:Super Admin']], function () {
Route::group(['prefix' => 'commercial'], function(){

	// Route::get('commercial/dashboard','Commercial\DashboardController@index');
	Route::get('/','Commercial\DashboardController@index');

	Route::group(['prefix' => 'reports'], function(){
		Route::get('builder', 'Commercial\Reports\ReportBuilderController@index');
		Route::group(['prefix' => 'builder'], function(){
			Route::get('data', 'Commercial\Reports\ReportBuilderController@report_data');
			Route::get('fund_position_details_pdf', 'Commercial\Reports\ReportBuilderController@fund_position_details_pdf');
		});
	});

	#--------- Import ------------------ #
	// PI Master_Fabric / Accessories file assign by commercial
	Route::get('import/pi/pi_forwarding_list', 'Commercial\Import\PI\PiForwardingController@pifowdinglist');
	Route::get('import/pi/pi_download/{id}', 'Commercial\Import\PI\PiForwardingController@download');
    Route::get('import/pi/master_fabric', 'Commercial\Import\PI\PiMasterFabricController@showForm');
	Route::get('import/pi/get_order_list', 'Commercial\Import\PI\PiMasterFabricController@getOrderList');

	Route::get('import/pi/get_file_list', 'Commercial\Import\PI\PiMasterFabricController@getFileList');
	Route::get('import/pi/get_supplier_list', 'Commercial\Import\PI\PiMasterFabricController@getSupplierList');

	Route::get('import/pi/get_order_list_by_file', 'Commercial\Import\PI\PiMasterFabricController@getOrderListByFile');

	Route::get('import/pi/get_bom_info', 'Commercial\Import\PI\PiMasterFabricController@getBomInfo');
	Route::post('import/pi/master_fabric', 'Commercial\Import\PI\PiMasterFabricController@saveForm');

	Route::get('import/pi/master_fabric_list', 'Commercial\Import\PI\PiMasterFabricController@piList');
	Route::get('import/pi/master_fabric_list_data', 'Commercial\Import\PI\PiMasterFabricController@piListData');

	Route::get('import/pi/master_fabric/{id}/delete', 'Commercial\Import\PI\PiMasterFabricController@piDelete');
	Route::get('import/pi/master_fabric/{id}/edit', 'Commercial\Import\PI\PiMasterFabricController@editForm');
	Route::post('import/pi/master_fabric/{id}/update', 'Commercial\Import\PI\PiMasterFabricController@updateForm');

	// BTB Entry


	// Route::post('import/ilc/unique_lc', 'Commercial\Import\ILC\BTBEntryController@CheckUniqueLc');
	// Route::post('import/ilc/btb_entry', 'Commercial\Import\ILC\BTBEntryController@saveForm');
	// Route::get('import/ilc/pi_btb_form', 'Commercial\Import\ILC\BTBEntryController@piBtbForm');
	// Route::get('import/ilc/cancel_close_info', 'Commercial\Import\ILC\BTBEntryController@cancelCloseInfo');
	// Route::get('import/ilc/pi_bom_info', 'Commercial\Import\ILC\BTBEntryController@piBomInfo');
	// Route::get('import/ilc/asset_pi_bom_info', 'Commercial\Import\ILC\BTBEntryController@piBomInfoAsset');


	Route::get('import/btb_list', 'Commercial\Import\BTB\BTBController@index');

	Route::group(['prefix' => 'import/btb','namespace' => 'Commercial\Import\BTB'], function(){
		Route::get('file_list/{search_text}', 'BTBController@file_list');
		Route::get('file_information/{file_id}', 'BTBController@file_information');
		Route::post('store', 'BTBController@store');
		Route::post('update', 'BTBController@update');
		Route::get('show/{id}', 'BTBController@show');
		Route::get('edit/{id}', 'BTBController@edit');
		Route::delete('delete/{id}', 'BTBController@destroy');
		Route::post('file-and-supplier-wise-pi-data', 'BTBController@file_and_supplier_wise_pi_data');
	});
	// Route::get('import/ilc/btb_list_data', 'Commercial\Import\ILC\BTBEntryController@btbListData');

	// Route::get('import/ilc/btb/{id}/delete', 'Commercial\Import\ILC\BTBEntryController@btbDelete');

	// Route::get('import/ilc/btb/{id}/edit', 'Commercial\Import\ILC\BTBEntryController@btbEdit');

	// Route::get('import/ilc/btb/{id}/amend', 'Commercial\Import\ILC\BTBEntryController@btbAmend');

	// Route::post('import/ilc/btb_update', 'Commercial\Import\ILC\BTBEntryController@btbUpdate');

	// BTB Asset/ Others

	// Route::get('import/ilc/btb_asset', 'Commercial\Import\ILC\BTBAssetController@showForm');
	// Route::post('import/ilc/btb_asset', 'Commercial\Import\ILC\BTBAssetController@saveForm');
	// Route::get('import/ilc/asset_list', 'Commercial\Import\ILC\BTBAssetController@showList');
	// Route::get('import/ilc/asset_list_data', 'Commercial\Import\ILC\BTBAssetController@assetListData');
	// Route::get('import/ilc/get_file_info', 'Commercial\Import\ILC\BTBAssetController@getFileInfo');

	// Route::get('import/ilc/btb_asset/{id}/delete', 'Commercial\Import\ILC\BTBAssetController@deleteForm');
	// Route::get('import/ilc/btb_asset/{id}/edit', 'Commercial\Import\ILC\BTBAssetController@editForm');
	// Route::post('import/ilc/btb_asset_update', 'Commercial\Import\ILC\BTBAssetController@assetUpdate');

  });

	/*----------- Import Data Entry Routes -------------------*/

	Route::group(['prefix' => 'commercial/import/import_data', 'namespace' => 'Commercial\Import\ImportData'], function(){

		Route::get('entry', 'ImportDataController@showForm');
		Route::get('get_voyage_by_vessel', 'ImportDataController@getVoyageByVessel');
		Route::get('get_unit_name', 'ImportDataController@getUnitName');
		Route::get('get_supplier_list', 'ImportDataController@getSupplierList');
		Route::get('get_ilc_list', 'ImportDataController@getIlcList');
		Route::get('get_pi_list', 'ImportDataController@getPIList');
		Route::get('get_pi_date', 'ImportDataController@getPIDate');
		Route::get('get_pi_bom_list', 'ImportDataController@getPIBomList');
		Route::get('get_pi_bom_list_after_plus_bbtton', 'ImportDataController@getPIBomAfterPlusButton');
		Route::get('get_bom_item_data', 'ImportDataController@getBomItemData');
		Route::post('store', 'ImportDataController@storeForm');
		Route::get('list', 'ImportDataController@showList');
		Route::get('list_data', 'ImportDataController@getImportListData');
		Route::get('edit/{id}', 'ImportDataController@editForm');
		Route::post('edit/{id}', 'ImportDataController@updateData');
		Route::get('{id}/delete', 'ImportDataController@deleteEntry');
	});

	/*----------- Local Chalan Data Entry Routes -------------------*/
	Route::group(['prefix' => 'commercial/import/local_chalan', 'namespace' => 'Commercial\Import\ChalanData'], function(){

		Route::get('entry', 'ChalanController@showForm');
		Route::post('store', 'ChalanController@storeForm');
		Route::get('list', 'ChalanController@showList');
		Route::get('list_data', 'ChalanController@getChalanListData');
		Route::get('{id}/delete', 'ChalanController@deleteEntry');
		Route::get('edit/{id}', 'ChalanController@editForm');
		Route::post('edit/{id}', 'ChalanController@updateData');
		Route::get('getPiDataAtSuggestions', 'ChalanController@getPiData');
		Route::get('getCountryWisePortData', 'ChalanController@getCountryWisePortData');
		Route::get('getBankWiseBtbData', 'ChalanController@getBankWiseBtbData');
	});


	/*-------shipment status--------*/
	Route::group(['prefix' => 'commercial/shipment/',
		'namespace' => 'Commercial\Shipment'], function(){
		Route::get('/','ShipmentController@index');
		Route::get('/details','ShipmentController@shipmentDetails');
		Route::get('/pi/{id}','ShipmentController@piShipment');
		Route::get('/pi_list','ShipmentController@piShipmentList');
		Route::get('/lc_list','ShipmentController@lcShipmentList');
		Route::get('/lc/{id}','ShipmentController@lcShipment');
		Route::get('/order_list','ShipmentController@orderShipmentList');
		Route::get('/order/{id}','ShipmentController@orderShipment');
		Route::get('/cat_order_list','ShipmentController@catOrderShipmentList');
		Route::get('/order/{id}/{category}','ShipmentController@catOrderShipment');
	});



	/*----------- Asset Data Entry Routes -------------------*/
	// Route::get('entry', 'AssetController@showForm');
	// Route::get('get_voyage_by_vessel', 'AssetController@getVoyageByVessel');
	// Route::get('get_unit_name', 'AssetController@getUnitName');
	// Route::get('get_ilc_list', 'AssetController@getIlcList');
	// Route::get('get_pi_list', 'AssetController@getPIList');
	// Route::get('get_pi_date', 'AssetController@getPIDate');
	// Route::get('get_pi_bom_list', 'AssetController@getPIBomList');
	// Route::get('get_pi_bom_list_after_plus_bbtton', 'AssetController@getPIBomAfterPlusButton');
	// Route::get('get_bom_item_data', 'AssetController@getBomItemData');
	// Route::post('store', 'AssetController@storeForm');
	// Route::get('list', 'AssetController@showList');
	// Route::get('list_data', 'AssetController@getData');
	// Route::get('edit/{id}', 'AssetController@editForm');
	// Route::post('edit/{id}', 'AssetController@updateData');
	// Route::post('delete', 'AssetController@destroy');


	Route::get('commercial/export/', 'Commercial\Export\ExportTrackingController@index');
	Route::get('commercial/export/invoice_progress', 'Commercial\Export\ExportTrackingController@invoiceProgress');

	//--EXPORT-Sales Contract

	Route::get('commercial/export/sales_contract/sales_contract_entry', 'Commercial\Export\Salescontract\SalesContractController@entryForm');
	Route::get('commercial/export/sales_contract/getcontractlist', 'Commercial\Export\Salescontract\SalesContractController@getContractList');
	Route::post('commercial/export/sales_contract/sales_contract_store', 'Commercial\Export\Salescontract\SalesContractController@salesStore');
	Route::get('commercial/export/sales_contract/getorderlist', 'Commercial\Export\Salescontract\SalesContractController@getOrderList');
	Route::get('commercial/export/sales_contract/getorderlist_for_amend', 'Commercial\Export\Salescontract\SalesContractController@getOrderListForAmendment');
	Route::get('commercial/export/sales_contract/sales_contract_list', 'Commercial\Export\Salescontract\SalesContractController@salesContractList');
	Route::get('commercial/export/sales_contract/sales_contract_get_data', 'Commercial\Export\Salescontract\SalesContractController@getData');
	Route::get('commercial/export/sales_contract/sales_contract_edit/{id}', 'Commercial\Export\Salescontract\SalesContractController@edit');
	Route::get('commercial/export/sales_contract/sales_contract_download/{id}', 'Commercial\Export\Salescontract\SalesContractController@download');

    Route::post('commercial/export/sales_contract/insert_bank_and_file_data/', 'Commercial\Export\Salescontract\SalesContractController@insert_bank_and_file_data');
	Route::post('commercial/export/sales_contract/sales_contract_update', 'Commercial\Export\Salescontract\SalesContractController@salesUpdate');

	Route::get('commercial/export/sales_contract/sales_contract_delete/{id}','Commercial\Export\Salescontract\SalesContractController@salesDelete');
	Route::get('commercial/export/sales_contract/sales_contract_view/{id}','Commercial\Export\Salescontract\SalesContractController@viewSalesContract');

	//Sales Contract Amendment routes by MATI
	Route::get('commercial/export/sales_contract/amendment/{id}','Commercial\Export\Salescontract\SalesContractController@amendmentForm');
	Route::post('commercial/export/sales_contract/amendment','Commercial\Export\Salescontract\SalesContractController@amendmentStore');

	//--EXPORT-LC Entry
	Route::get('commercial/export/exportlc', 'Commercial\Export\ExportLc\ExportLcController@showForm');
	Route::post('commercial/exportlc/store', 'Commercial\Export\ExportLc\ExportLcController@exportLcStore');
	Route::get('commercial/export/exportlcnolist', 'Commercial\Export\ExportLc\ExportLcController@exportLcnoList');
	Route::get('commercial/export/exportlcinputlist', 'Commercial\Export\ExportLc\ExportLcController@exportInputList');
	Route::get('commercial/export/exportlc_edit/{order_id}/{id}', 'Commercial\Export\ExportLc\ExportLcController@exportLcEdit');
	Route::post('commercial/export/exportlcupdate', 'Commercial\Export\ExportLc\ExportLcController@exportLcUpdate');
	Route::get('commercial/export/exportlclist', 'Commercial\Export\ExportLc\ExportLcController@exportLcList');
	Route::get('commercial/exportlclist_data', 'Commercial\Export\ExportLc\ExportLcController@exportLcListData');
	Route::get('commercial/export/exportlcdelete/{file_id}/{lc_id}', 'Commercial\Export\ExportLc\ExportLcController@exportLcDelete');
	Route::get('commercial/export/exportlc/exportlc-entry-get-file-no', 'Commercial\Export\ExportLc\ExportLcController@getFileNo');

	//--EXPORT-Data Entry

	Route::get('commercial/export/expordataentry', 'Commercial\Export\ExportData\ExportDataEntryController@showForm');
	Route::get('commercial/export/filelist', 'Commercial\Export\ExportData\ExportDataEntryController@fileList');
	Route::get('commercial/export/elclist', 'Commercial\Export\ExportData\ExportDataEntryController@elcList');
	Route::get('commercial/export/invoiceno', 'Commercial\Export\ExportData\ExportDataEntryController@invNo');

	Route::get('commercial/export/elcinfolist', 'Commercial\Export\ExportData\ExportDataEntryController@elcInfoList');
	Route::get('commercial/export/polist', 'Commercial\Export\ExportData\ExportDataEntryController@getPoItems');
	Route::get('commercial/export/destination_list', 'Commercial\Export\ExportData\ExportDataEntryController@destinationList');
	Route::get('commercial/export/polist_by_order', 'Commercial\Export\ExportData\ExportDataEntryController@poListByOrder');
	Route::get('commercial/export/cashincentive', 'Commercial\Export\ExportData\ExportDataEntryController@cashIncentive');

	Route::get('commercial/export/povalues', 'Commercial\Export\ExportData\ExportDataEntryController@poValues');
	Route::post('commercial/export/store_exportdata', 'Commercial\Export\ExportData\ExportDataEntryController@storeExportData');
	//View List
	Route::get('commercial/export/view_exportdata', 'Commercial\Export\ExportData\ExportDataEntryController@viewExportData');
	Route::get('commercial/export/exportdata_ajax', 'Commercial\Export\ExportData\ExportDataEntryController@ajaxExportDataGet');
	//edit
	Route::get('commercial/export/export_data_entry_1a_edit/{id}', 'Commercial\Export\ExportData\ExportDataEntryController@entryEdit');
	Route::post('commercial/export/export_data_entry_1a_update', 'Commercial\Export\ExportData\ExportDataEntryController@entryUpdate');
	Route::get('commercial/export/export_data_entry_1a_delete/{id}', 'Commercial\Export\ExportData\ExportDataEntryController@entryDelete');


	// export lc entry update screen
	Route::get('commercial/export/export-lc-update-screen-data', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreenListData');
	Route::get('commercial/export/export-lc-update-screen-data3', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreenListData3');

	Route::get('commercial/export/export-lc-update-screen-list', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreenList');
	Route::get('commercial/export/export-lc-update-screen-list-3', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreenList3');

	Route::get('commercial/export/export-lc-update-screen', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreen');
	Route::any('commercial/export/export-lc-update-screen-edit/{id}', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreenEdit');
	Route::any('commercial/export/export-lc-update-screen3-edit/{id}', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreen3Edit');
	Route::get('commercial/export/export-lc-entry-update2-delete', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@entryUpdateScreen2Delete');
	Route::get('commercial/export/export-lc-entry-update3-delete', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@entryUpdateScreen3Delete');


	Route::post('commercial/export/export-lc-update-screen-save', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@entryUpdateScreenSave');

	// Route::get('commercial/export/get-invoice-no-by-hr-unit-id/{id}', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@ajaxgetInvoiceNoByUnitId');
	Route::get('commercial/export/get-invoice-no-by-hr-unit-id', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@ajaxgetInvoiceNoByUnitId');

	Route::get('commercial/export/get-pass-book-page-no-by-pass-book-vol-no', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@ajaxgetPassBookPageNoByPassBookVolNo');

	// Route::get('commercial/export/get-agent-code-by-invoice-no/{id}', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@ajaxgetAgentCodeByInvoiceNo');

	Route::get('commercial/export/get-agent-code-by-invoice-no', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@ajaxgetAgentCodeByInvoiceNo');

	Route::get('commercial/export/export-lc-update-screen3', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@getEntryUpdateScreen3');
	Route::post('commercial/export/export-lc-update-screen3-save', 'Commercial\Export\ExportLc\EntryUpdateScreen\ExportLcEntryUpdateScreenController@entryUpdateScreen3Save');


	/*-----------------------------------------------------------------------------------------

	UD Routes
	------------------------------------------------------------------------------------------*/
	Route::get('comm/import/ud_master/list', 'Commercial\Import\UD\UdSystemController@udMasterList');

	Route::get('comm/import/ud_master/list_data', 'Commercial\Import\UD\UdSystemController@getUdMasterListData');
	#form
	Route::get('comm/import/ud_master/new', 'Commercial\Import\UD\UdSystemController@showForm');
	Route::post('comm/import/ud_master/save', 'Commercial\Import\UD\UdSystemController@saveUDmasterInfo');
	#ud amount
	// Route::get('comm/import/ud_amount/get_info_by_file/{id}', 'Commercial\Import\UD\UdSystemController@ajaxGetInfobyFile');
	Route::get('comm/import/ud_amount/get_info_by_file', 'Commercial\Import\UD\UdSystemController@ajaxGetInfobyFile');
	Route::post('comm/import/ud_amount/save', 'Commercial\Import\UD\UdSystemController@saveUDAmount');

	#edit
	Route::get('comm/import/ud_master/edit/{id}', 'Commercial\Import\UD\UdSystemController@editForm');
	#master information
	Route::post('comm/import/ud_master/master_information', 'Commercial\Import\UD\UdSystemController@saveMasterInformation');
	Route::post('comm/import/ud_master/master_information_update', 'Commercial\Import\UD\UdSystemController@updateMasterInformation');
	#library
	Route::post('comm/import/ud_master/library_fabric', 'Commercial\Import\UD\UdSystemController@saveLibraryFabric');
	Route::get('comm/import/ud_master/library_fabric_edit/{id}', 'Commercial\Import\UD\UdSystemController@editLibraryFabric');
	Route::post('comm/import/ud_master/library_fabric_update', 'Commercial\Import\UD\UdSystemController@updateLibraryFabric');
	Route::get('comm/import/ud_master/library_fabric_delete/{id}', 'Commercial\Import\UD\UdSystemController@deleteLibraryFabric');
	Route::post('comm/import/ud_master/library_accessories', 'Commercial\Import\UD\UdSystemController@saveLibraryAccessories');
	Route::get('comm/import/ud_master/library_accessories_edit/{id}', 'Commercial\Import\UD\UdSystemController@editLibraryAccessories');
	Route::post('comm/import/ud_master/library_accessories_update', 'Commercial\Import\UD\UdSystemController@updateLibraryAccessories');
	Route::get('comm/import/ud_master/library_accessories_delete/{id}', 'Commercial\Import\UD\UdSystemController@deleteLibraryAccessories');
	#ud quantity
	Route::get('comm/import/ud_master/get_library_fabric_by_code', 'Commercial\Import\UD\UdSystemController@getLibraryFabricByCode');

	//----------------------------------UD Routes End---------------------------------------------

	//.........
	///---IMPORT =>FOC Entry And Update
	//.........
	Route::get('comm/import/importlc/foc', 'Commercial\Import\ImportLC\FocController@showForm');
	Route::post('comm/import/importlc/focstore', 'Commercial\Import\ImportLC\FocController@focStore');
	Route::get('comm/import/importlc/foclist', 'Commercial\Import\ImportLC\FocController@focList');
	Route::get('comm/import/importlc/foclistdata', 'Commercial\Import\ImportLC\FocController@focListData');

	Route::get('comm/import/importlc/focedit/{lc_id}', 'Commercial\Import\ImportLC\FocController@focEdit');
	Route::post('comm/import/importlc/focupdate/{id}', 'Commercial\Import\ImportLC\FocController@focUpdate');
	Route::get('comm/import/importlc/focdelete/{lc_id}', 'Commercial\Import\ImportLC\FocController@focDelete');

	Route::get('comm/import/importlc/foc/getdata/{id}', 'Commercial\Import\ImportLC\FocController@getData');
	Route::get('comm/import/importlc/foc/getFileorder/{id}', 'Commercial\Import\ImportLC\FocController@getFileorder');
	///---IMPORT =>FOC Entry And Update...end


	/*--------------------Import data entry------------*/
	Route::get('comm/import/importdata/importdata','Commercial\Import\ImportData\ImportDataController@importDataEntry');
	Route::post('comm/import/importdata/voyage','Commercial\Import\ImportData\ImportDataController@vesselVoyage');
	Route::get('comm/import/importdata/importcode','Commercial\Import\ImportData\ImportDataController@autocode');
	Route::get('comm/import/importdata/pidate','Commercial\Import\ImportData\ImportDataController@piDate');
	Route::get('comm/import/importdata/getpiTable','Commercial\Import\ImportData\ImportDataController@piTable');
	Route::get('comm/import/importdata/editTable','Commercial\Import\ImportData\ImportDataController@editTable');
	Route::get('comm/import/importdata/fileUnit','Commercial\Import\ImportData\ImportDataController@fileUnit');
	Route::get('comm/import/importdata/supplierIlcNo','Commercial\Import\ImportData\ImportDataController@supplierIlcNo');
	Route::post('comm/import/importdata/importdatastore','Commercial\Import\ImportData\ImportDataController@importDataStore');
	Route::get('comm/import/importdata/importdataview','Commercial\Import\ImportData\ImportDataController@view');
	Route::get('comm/import/importdata/importdataviews','Commercial\Import\ImportData\ImportDataController@getData');
	Route::match(['get','post'],'comm/import/importdata/importdataedit/{id}','Commercial\Import\ImportData\ImportDataController@edit');
	Route::get('comm/import/importdata/importDelete/{id}','Commercial\Import\ImportData\ImportDataController@destroy');
	/*--------------------Import data entry end------------*/


	/*----------------------LOcal chalan entry screen-----------*/
	Route::get('comm/import/chalan/localchalanlist','Commercial\Import\ChalanData\ChalanController@index');
	Route::get('comm/importchalantdata/fileUnit','Commercial\Import\ChalanData\ChalanController@fileUnit');
	Route::get('comm/import/chalandata/supplierIlcNo','Commercial\Import\ChalanData\ChalanController@supplierIlcNo');
	Route::get('comm/import/chalandata/getpiTable','Commercial\Import\ChalanData\ChalanController@piTable');
	Route::get('comm/import/chalandata/editTable','Commercial\Import\ChalanData\ChalanController@editTable');
	Route::get('comm/import/chalandata/pidate','Commercial\Import\ChalanData\ChalanController@piDate');
	Route::post('comm/import/chalan/chalanstore','Commercial\Import\ChalanData\ChalanController@store');
	Route::get('comm/import/chalan/chalanview','Commercial\Import\ChalanData\ChalanController@view');
	Route::get('comm/import/chalan/chalanviews','Commercial\Import\ChalanData\ChalanController@getData');
	Route::match(['get','post'],'comm/import/chalan/chalanedit/{id}','Commercial\Import\ChalanData\ChalanController@edit');
	Route::get('comm/import/chalan/chalanDelete/{id}','Commercial\Import\ChalanData\ChalanController@destroy');
	/*----------------------LOcal chalan entry screen  end-----------*/


	//----Asset and other data entry screen------------------*/
	Route::get('comm/import/asset/assets','Commercial\Import\AssetData\AssetController@index');
	Route::post('comm/import/asset/assetstore','Commercial\Import\AssetData\AssetController@store');
	Route::post('comm/import/asset/voyage','Commercial\Import\ImportData\ImportDataController@vesselVoyage');
	Route::get('comm/import/asset/assetimportcode','Commercial\Import\ImportData\ImportDataController@autocode');
	Route::get('comm/import/asset/pidate','Commercial\Import\ImportData\ImportDataController@piDate');
	Route::get('comm/import/asset/getpiTable','Commercial\Import\ImportData\ImportDataController@piTable');
	Route::get('comm/import/asset/fileUnit','Commercial\Import\ImportData\ImportDataController@fileUnit');
	Route::get('comm/import/asset/supplierIlcNo','Commercial\Import\ImportData\ImportDataController@supplierIlcNo');
	Route::get('comm/import/asset/assetview','Commercial\Import\AssetData\AssetController@view');
	Route::get('comm/import/asset/assetviews','Commercial\Import\AssetData\AssetController@getData');
	Route::match(['get','post'],'comm/import/asset/assetedit/{id}','Commercial\Import\AssetData\AssetController@edit');

	// ----------- Asset data and chalan data Routes END -------------------------------

	/*------------------New Import Data Entry Route*/
	/*---------------------New Import Data Entry Routes --------------------------*/
	Route::get('comm/newimportdata','Commercial\Import\NewImportData\NewImportController@index');
	Route::get('comm/import/importdata/importcode','Commercial\Import\NewImportData\NewImportController@autocode');
	Route::post('comm/import/importdata/voyage','Commercial\Import\NewImportData\NewImportController@vesselVoyage');
	Route::get('comm/import/importdata/fileUnit','Commercial\Import\NewImportData\NewImportController@fileUnit');
	Route::get('comm/import/importdata/supplierIlcNo','Commercial\Import\NewImportData\NewImportController@supplierIlcNo');

	/*-------------------  Import Data Edit Routes by MATI -------------------------*/
	Route::get('commercial/import/importdata/edit/{id}','Commercial\Import\NewImportData\NewImportController@edit');


	Route::get('comm/pi_no/{id}','Commercial\Import\NewImportData\NewImportController@piNo');
	Route::get('comm/Pi_bom/{id}','Commercial\Import\NewImportData\NewImportController@piBom');
	Route::get('comm/pidate','Commercial\Import\NewImportData\NewImportController@piDate');
	Route::get('comm/bomdata','Commercial\Import\NewImportData\NewImportController@bomData');
	Route::post('comm/newimportstore','Commercial\Import\NewImportData\NewImportController@store');
	Route::get('comm/importdataview','Commercial\Import\NewImportData\NewImportController@view');
	Route::get('comm/importdataviews','Commercial\Import\NewImportData\NewImportController@getData');
	Route::post('comm/importDelete','Commercial\Import\NewImportData\NewImportController@destroy');
	Route::get('comm/piNo','Commercial\Import\NewImportData\NewImportController@suppFilePi');

	/*---------------------New Chalan Data Entry Routes---------------------------*/
	Route::get('comm/newchalandata','Commercial\Import\NewChalanData\NewChalanController@index');
	Route::get('comm/chalan/fileUnit','Commercial\Import\NewChalanData\NewChalanController@fileUnit');
	Route::get('comm/chalan/supplierIlcNo','Commercial\Import\NewChalanData\NewChalanController@supplierIlcNo');
	Route::get('comm/chalan/pi_no/{id}','Commercial\Import\NewChalanData\NewChalanController@piNo');
	Route::get('comm/chalan/pidate','Commercial\Import\NewChalanData\NewChalanController@piDate');
	Route::get('comm/chalan/Pi_bom/{id}','Commercial\Import\NewChalanData\NewChalanController@piBom');
	Route::get('comm/chalan/bomdata','Commercial\Import\NewChalanData\NewChalanController@bomData');
	Route::get('comm/chalan/piNo','Commercial\Import\NewChalanData\NewChalanController@suppFilePi');
	Route::post('comm/chalan/store','Commercial\Import\NewChalanData\NewChalanController@store');
	Route::get('comm/chalan/view','Commercial\Import\NewChalanData\NewChalanController@view');
	Route::get('comm/chalan/views','Commercial\Import\NewChalanData\NewChalanController@getData');
	Route::post('comm/chalan/delete','Commercial\Import\NewChalanData\NewChalanController@destroy');

	/*---------------------New Asset and Other Entry Routes-----------------------*/
	// Route::get('comm/asset/newassetother','Commercial\Import\NewAsstOtherData\NewAssetOtherController@index');
	// Route::get('comm/asset/assetcode','Commercial\Import\NewAsstOtherData\NewAssetOtherController@autocode');
	// Route::post('comm/asset/voyage','Commercial\Import\NewAsstOtherData\NewAssetOtherController@vesselVoyage');
	// Route::get('comm/asset/fileUnit','Commercial\Import\NewAsstOtherData\NewAssetOtherController@fileUnit');
	// Route::get('comm/asset/pi_no/{id}','Commercial\Import\NewAsstOtherData\NewAssetOtherController@piNo');
	// Route::get('comm/asset/piNo','Commercial\Import\NewAsstOtherData\NewAssetOtherController@suppFilePi');
	// Route::get('comm/asset/Pi_bom/{id}','Commercial\Import\NewAsstOtherData\NewAssetOtherController@piBom');
	// Route::get('comm/asset/bomdata','Commercial\Import\NewAsstOtherData\NewAssetOtherController@bomData');
	// Route::get('comm/asset/pidate','Commercial\Import\NewAsstOtherData\NewAssetOtherController@piDate');
	// Route::post('comm/asset/store','Commercial\Import\NewAsstOtherData\NewAssetOtherController@store');
	// Route::get('comm/asset/view','Commercial\Import\NewAsstOtherData\NewAssetOtherController@view');
	// Route::get('comm/asset/views','Commercial\Import\NewAsstOtherData\NewAssetOtherController@getData');
	// Route::post('comm/asset/delete','Commercial\Import\NewAsstOtherData\NewAssetOtherController@destroy');

	// Route::get('comm/asset/assetdataedit/{id}','Commercial\Import\NewAsstOtherData\NewAssetOtherController@edit');


	/*-------------------------------------------
	// shipping guarantee date updated
	----------------------------------------------*/

	Route::get('comm/import/shipping_guarantee_date_update', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@index');
	Route::get('comm/import/shipping_guarantee/get_lc_no_by_file/{id}', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@ajaxGetLcNobyFile');
	Route::get('comm/import/shipping_guarantee/get_data_entry_info_by_file/{id}', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@ajaxGetDataEntrybyFile');
	Route::get('comm/import/importdata/filewise-lcno/{id}', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@filewiselcno');
	Route::get('comm/import/importdata/filewise-supplier/{id}', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@filewisesupplier');
	Route::get('comm/import/importdata/shipping-guarantee-date-update-search', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@shippingGuaranteeSearch');
	Route::get('comm/import/importdata/shipping-guarantee-edit', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@shippingGuaranteeEdit');
	Route::post('comm/import/importdata/shipping-guarantee-date-update-save', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@shippingGuaranteeSave');
	Route::get('comm/import/importdata/shipping-guarantee-date-update-list', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@shippingGuaranteeList');
	Route::get('comm/import/importdata/shipping-guarantee-date-update-list-data', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@getShippingGuaranteeListData');
	Route::get('comm/import/importdata/shipping-guarantee-date-update-by-id', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@getShippingGuaranteeInfoById');
	Route::post('comm/import/shipping-guarantee-date-update-edit', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@shippingGuaranteeDateEdit');
	Route::post('comm/import/shipping-guarantee-date-update-delete', 'Commercial\Import\Shipping_Guarantee_Date_Update\ShippingGuaranteeDateUpdateController@shippingGuaranteeDateDelete');

	// shipping guarantee date updated end----------------------------------------


	//-------------SETUP--------------------------//

	Route::get('commercial/setup/setup', 'Commercial\Setup\SetupController@showForm');
	//PI Type-Routes
	Route::post('commercial/setup/pistore', 'Commercial\Setup\SetupController@piStore' );
	Route::get('commercial/setup/pi_edit/{id}', 'Commercial\Setup\SetupController@piEdit' );
	Route::post('commercial/setup/pi_update', 'Commercial\Setup\SetupController@piUpdate' );
	Route::get('commercial/setup/pi_delete/{id}', 'Commercial\Setup\SetupController@piDelete' );

	//Bank-Routes
	Route::post('commercial/setup/bankstore', 'Commercial\Setup\SetupController@bankStore' );
	Route::get('commercial/setup/bank_edit/{id}', 'Commercial\Setup\SetupController@bankEdit' );
	Route::post('commercial/setup/bank_update', 'Commercial\Setup\SetupController@bankUpdate' );
	Route::get('commercial/setup/bank_delete/{id}', 'Commercial\Setup\SetupController@bankDelete' );

	//Machine-Routes
	Route::post('commercial/setup/machinestore', 'Commercial\Setup\SetupController@machineStore' );
	Route::get('commercial/setup/machine_edit/{id}', 'Commercial\Setup\SetupController@machineEdit' );
	Route::post('commercial/setup/machine_update', 'Commercial\Setup\SetupController@machineUpdate' );
	Route::get('commercial/setup/machine_delete/{id}', 'Commercial\Setup\SetupController@machineDelete' );

	//--L/C Type-Routes
	Route::post('commercial/setup/lcstore', 'Commercial\Setup\SetupController@lcStore' );
	Route::get('commercial/setup/lc_edit_1/{id}', 'Commercial\Setup\SetupController@lcEdit' );
	Route::post('commercial/setup/lc_update', 'Commercial\Setup\SetupController@lcUpdate' );
	Route::get('commercial/setup/lc_delete/{id}', 'Commercial\Setup\SetupController@lcDelete' );

	//--L/C Period
	Route::post('commercial/setup/lcperiodstore', 'Commercial\Setup\SetupController@lcPeriodStore' );
	Route::get('commercial/setup/lc_period_edit_1/{id}', 'Commercial\Setup\SetupController@lcPeriodEdit' );
	Route::post('commercial/setup/lc_period_update', 'Commercial\Setup\SetupController@lcPeriodUpdate' );
	Route::get('commercial/setup/lc_period_delete/{id}', 'Commercial\Setup\SetupController@lcPeriodDelete' );

	//--Item(FOC)-Routes
	Route::post('commercial/setup/itemstore', 'Commercial\Setup\SetupController@itemStore' );
	Route::get('commercial/setup/item_edit_1/{id}', 'Commercial\Setup\SetupController@itemEdit' );
	Route::post('commercial/setup/item_update', 'Commercial\Setup\SetupController@itemUpdate' );
	Route::get('commercial/setup/item_delete/{id}', 'Commercial\Setup\SetupController@itemDelete' );


	//--Port-Routes
	Route::post('commercial/setup/portstore', 'Commercial\Setup\SetupController@portStore' );
	Route::get('commercial/setup/port_edit_1/{id}', 'Commercial\Setup\SetupController@portEdit' );
	Route::post('commercial/setup/port_update', 'Commercial\Setup\SetupController@portUpdate' );
	Route::get('commercial/setup/port_delete/{id}', 'Commercial\Setup\SetupController@portDelete' );

	//--Vessel-Routes
	Route::post('commercial/setup/vesselstore', 'Commercial\Setup\SetupController@vesselStore' );
	Route::get('commercial/setup/vessel_edit/{id}', 'Commercial\Setup\SetupController@vesselEdit' );
	Route::post('commercial/setup/vessel_update', 'Commercial\Setup\SetupController@vesselUpdate' );
	Route::get('commercial/setup/vessel_delete/{id}', 'Commercial\Setup\SetupController@vesselDelete' );

	//--Agent-Routes
	Route::post('commercial/setup/agentstore', 'Commercial\Setup\SetupController@agentStore' );
	Route::get('commercial/setup/agent_edit/{id}', 'Commercial\Setup\SetupController@agentEdit' );
	Route::post('commercial/setup/agent_update', 'Commercial\Setup\SetupController@agentUpdate' );
	Route::get('commercial/setup/agent_delete/{id}', 'Commercial\Setup\SetupController@agentDelete' );

	//--Cash Incentive
	Route::post('commercial/setup/incentivestore', 'Commercial\Setup\SetupController@incentiveStore' );
	Route::get('commercial/setup/incentive_edit/{id}', 'Commercial\Setup\SetupController@incentiveEdit' );
	Route::post('commercial/setup/incentive_update', 'Commercial\Setup\SetupController@incentiveUpdate' );
	Route::get('commercial/setup/incentive_delete/{id}', 'Commercial\Setup\SetupController@incentiveDelete' );

	//--Payment Type
	Route::post('commercial/setup/paymenttype_store', 'Commercial\Setup\SetupController@paymenttypeStore' );
	Route::get('commercial/setup/paymenttype_edit/{id}', 'Commercial\Setup\SetupController@paymenttypeEdit' );
	Route::post('commercial/setup/paymenttype_update', 'Commercial\Setup\SetupController@paymenttypeUpdate' );
	Route::get('commercial/setup/paymenttype_delete/{id}', 'Commercial\Setup\SetupController@paymenttypeDelete' );

	//--Category No
	Route::post('commercial/setup/category_no_store', 'Commercial\Setup\SetupController@categoryNoStore' );
	Route::get('commercial/setup/category_no_edit/{id}', 'Commercial\Setup\SetupController@categoryNoEdit' );
	Route::post('commercial/setup/category_no_update', 'Commercial\Setup\SetupController@categoryNoUpdate' );
	Route::get('commercial/setup/category_no_delete/{id}', 'Commercial\Setup\SetupController@categoryNoDelete' );

	//--Section
	Route::post('commercial/setup/section_store', 'Commercial\Setup\SetupController@sectionStore' );
	Route::get('commercial/setup/section_edit/{id}', 'Commercial\Setup\SetupController@sectionEdit' );
	Route::post('commercial/setup/section_update', 'Commercial\Setup\SetupController@sectionUpdate' );
	Route::get('commercial/setup/section_delete/{id}', 'Commercial\Setup\SetupController@sectionDelete' );

	//--Hub
	Route::post('commercial/setup/hub_store', 'Commercial\Setup\SetupController@hubStore' );
	Route::get('commercial/setup/hub_edit/{id}', 'Commercial\Setup\SetupController@hubEdit' );
	Route::post('commercial/setup/hub_update', 'Commercial\Setup\SetupController@hubUpdate' );
	Route::get('commercial/setup/hub_delete/{id}', 'Commercial\Setup\SetupController@hubDelete' );

	//--Passbook
	Route::post('commercial/setup/passbook_store', 'Commercial\Setup\SetupController@passbookStore' );
	Route::get('commercial/setup/passbook_edit/{id}', 'Commercial\Setup\SetupController@passbookEdit' );
	Route::post('commercial/setup/passbook_update', 'Commercial\Setup\SetupController@passbookUpdate' );
	Route::get('commercial/setup/passbook_delete/{id}', 'Commercial\Setup\SetupController@passbookDelete' );

	//--Insurance
	Route::post('commercial/setup/insurance_store', 'Commercial\Setup\SetupController@insuranceStore' );
	Route::get('commercial/setup/insurance_edit/{id}', 'Commercial\Setup\SetupController@insuranceEdit' );
	Route::post('commercial/setup/insurance_update', 'Commercial\Setup\SetupController@insuranceUpdate' );
	Route::get('commercial/setup/insurance_delete/{id}', 'Commercial\Setup\SetupController@insuranceDelete' );

	//--Period
	Route::post('commercial/setup/period_store', 'Commercial\Setup\SetupController@periodStore' );
	Route::get('commercial/setup/period_edit/{id}', 'Commercial\Setup\SetupController@periodEdit' );
	Route::post('commercial/setup/period_update', 'Commercial\Setup\SetupController@periodUpdate' );
	Route::get('commercial/setup/period_delete/{id}', 'Commercial\Setup\SetupController@periodDelete' );

	//--From Date
	Route::post('commercial/setup/from_date_store', 'Commercial\Setup\SetupController@from_dateStore' );
	Route::get('commercial/setup/from_date_edit/{id}', 'Commercial\Setup\SetupController@from_dateEdit' );
	Route::post('commercial/setup/from_date_update', 'Commercial\Setup\SetupController@from_dateUpdate' );
	Route::get('commercial/setup/from_date_delete/{id}', 'Commercial\Setup\SetupController@from_dateDelete' );

	//--Inco Term
	Route::post('commercial/setup/inco_term_store', 'Commercial\Setup\SetupController@inco_termStore' );
	Route::get('commercial/setup/inco_term_edit/{id}', 'Commercial\Setup\SetupController@inco_termEdit' );
	Route::post('commercial/setup/inco_term_update', 'Commercial\Setup\SetupController@inco_termUpdate' );
	Route::get('commercial/setup/inco_term_delete/{id}', 'Commercial\Setup\SetupController@inco_termDelete' );


	//--Form Dimension
	Route::post('commercial/setup/form_dimension_store', 'Commercial\Setup\SetupController@form_dimensionStore' );
	Route::get('commercial/setup/form_dimension_edit/{id}', 'Commercial\Setup\SetupController@form_dimensionEdit' );
	Route::post('commercial/setup/form_dimension_update', 'Commercial\Setup\SetupController@form_dimensionUpdate' );
	Route::get('commercial/setup/form_dimension_delete/{id}', 'Commercial\Setup\SetupController@form_dimensionDelete' );

	//--Account Type
	Route::post('commercial/setup/account_type_store', 'Commercial\Setup\SetupController@accountTypeStore' );
	Route::get('commercial/setup/account_type_edit/{id}', 'Commercial\Setup\SetupController@accountTypeEdit' );
	Route::post('commercial/setup/account_type_update', 'Commercial\Setup\SetupController@accountTypeUpdate' );
	Route::get('commercial/setup/account_type_delete/{id}', 'Commercial\Setup\SetupController@accountTypeDelete' );



	//---------------------Bank Entry Forms-------------------------------------////
	//Bank Acceptance entry Screen

	Route::get('commercial/bank/bank_acceptance_entry', 'Commercial\Bank\BankController@bankAcceptanceEntryView');
	Route::get('commercial/bank/imp_data_entry_asset', 'Commercial\Bank\BankController@searchResultReturn');
	Route::post('commercial/bank/cm_bank_acceptance_imp_save', 'Commercial\Bank\BankController@entrySave');
	Route::get('commercial/bank/cm_bank_acceptance_imp_entry_preview', 'Commercial\Bank\BankController@entryPreview');
	Route::get('commercial/bank/bank_acceptance_entry_edit/{id}', 'Commercial\Bank\BankController@viewBankAccepEntryEdit');
	Route::post('commercial/bank/cm_bank_acceptance_imp_update', 'Commercial\Bank\BankController@bankAccepEntryUpdate');
	Route::get('commercial/bank/bank_acceptance_entry_delete/{id}', 'Commercial\Bank\BankController@bankAccepEntryDelete');



	//Fund Transffer Entry Screen
	Route::get('commercial/bank/fund_transfer_entry', 'Commercial\Bank\BankFundTransferController@bankFundTransferEntryView');
	Route::get('commercial/bank/get_buyer_and_bank', 'Commercial\Bank\BankFundTransferController@returnBuyerAndBank');

	Route::get('commercial/bank/get_pre_amount', 'Commercial\Bank\BankFundTransferController@returnPreAmount');
	Route::get('commercial/bank/get_pre_amount_from', 'Commercial\Bank\BankFundTransferController@returnPreAmountFrom');

	Route::get('commercial/bank/set_balance', 'Commercial\Bank\BankFundTransferController@setAmount');
	Route::get('commercial/bank/set_balance_edit', 'Commercial\Bank\BankFundTransferController@setAmountInFromEdit');

	Route::get('commercial/bank/get_buyer_balance_to', 'Commercial\Bank\BankFundTransferController@getBuyerBalance');
	Route::get('commercial/bank/get_pre_amount_2', 'Commercial\Bank\BankFundTransferController@returnPreAmount2');
	Route::get('commercial/bank/set_balance_2', 'Commercial\Bank\BankFundTransferController@setAmount2');
	Route::post('commercial/bank/save_entry', 'Commercial\Bank\BankFundTransferController@saveEntry');
	Route::get('commercial/bank/fund_transfer_entry_preview', 'Commercial\Bank\BankFundTransferController@viewFundTransferEntry');
		//edit//
	Route::get('commercial/bank/fund_transfer_from_to_edit/{id}', 'Commercial\Bank\BankFundTransferController@edtiEntry');
	Route::post('commercial/bank/fund_transfer_from_to_update', 'Commercial\Bank\BankFundTransferController@updateFromToEntry');
	Route::post('commercial/bank/fund_transfer_from_update', 'Commercial\Bank\BankFundTransferController@updateFromEntry');

	Route::get('commercial/bank/fund_transfer_entry_delete/{id}', 'Commercial\Bank\BankFundTransferController@deleteEntry');


	//Export Bill Discouting Entry Screen
	Route::get('commercial/bank/export_bill_discounting_entry',
				'Commercial\Bank\BankExportBillDiscountingController@bankExportBillDiscountingEntryView');

	//Export Reimbursement Entry
	Route::get('commercial/bank/bank_export_reibrusment_entry',
				'Commercial\Bank\BankExpReibrusmentController@bankExpReimbrusmentEntryView');
	Route::get('commercial/bank/ajax_get_invoice', 'Commercial\Bank\BankExpReibrusmentController@getInvoiceNo');
	Route::get('commercial/bank/show_search_result', 'Commercial\Bank\BankExpReibrusmentController@getSearchResult');
	Route::post('commercial/bank/save_reimb_entry', 'Commercial\Bank\BankExpReibrusmentController@saveReimbEntry');
	Route::get('commercial/bank/bank_export_reibrusment_entry_preview',
				'Commercial\Bank\BankExpReibrusmentController@viewReimbursementEntry');
	Route::get('commercial/bank/exp_reimbursement_edit/{id}', 'Commercial\Bank\BankExpReibrusmentController@expReimbursementEdit');
	Route::post('commercial/bank/exp_reimb_entry_update', 'Commercial\Bank\BankExpReibrusmentController@updateReimbEntry');
	Route::get('commercial/bank/exp_reimbursement_delete/{id}', 'Commercial\Bank\BankExpReibrusmentController@expReimbursementDelete');

	//Forward Sales Master
	Route::get('commercial/bank/bank_forward_sales_master_entry',
				'Commercial\Bank\BankForwardSalesMasterController@bankForwardSalesMasterView');
			//(..ajax call..)
	Route::get('commercial/bank/bank_forward_sales_amounts_return',
				'Commercial\Bank\BankForwardSalesMasterController@amountsReturn');

	Route::post('commercial/bank/bank_forward_sales_entry_save',
				'Commercial\Bank\BankForwardSalesMasterController@all_entry_save');
			//view the entries
	Route::get('commercial/bank/bank_forward_sales_entry_view',
				'Commercial\Bank\BankForwardSalesMasterController@all_entry_view');
			//edit
	Route::get('commercial/bank/bank_forward_sales_entry_edit/{id}',
				'Commercial\Bank\BankForwardSalesMasterController@entry_edit');
			//update
	Route::post('commercial/bank/bank_forward_sales_entry_update',
				'Commercial\Bank\BankForwardSalesMasterController@entry_update');
			//delete
	Route::get('commercial/bank/bank_forward_sales_entry_delete/{id}',
				'Commercial\Bank\BankForwardSalesMasterController@entry_delete');

	//--------------Section-------------------------------------------------------------------------------//
	Route::get('commercial/export/export_prc_correction',
						'Commercial\Export\Export_PRC_correction\ExportPRCCorrectionCorrection@viewInvoiceList');

	Route::get('commercial/export/export_prc_correction_save',
					'Commercial\Export\Export_PRC_correction\ExportPRCCorrectionCorrection@prc_correction_save');

	Route::get('commercial/export/export_prc_correction_update',
					'Commercial\Export\Export_PRC_correction\ExportPRCCorrectionCorrection@prc_correction_update');

	Route::get('commercial/export/export_prc_correction_delete/{id}',
					'Commercial\Export\Export_PRC_correction\ExportPRCCorrectionCorrection@prc_correction_delete');
	// --------------Section end-------------------------//


	//--------Import Bill Settlement Part---------//

	Route::get('commercial/bank/import_bill_settlement', 'Commercial\Bank\ImportBillSettlementController@selectdata');
	Route::get('commercial/bank/showdata', 'Commercial\Bank\ImportBillSettlementController@showdata');
	Route::post('commercial/bank/enterdata', 'Commercial\Bank\ImportBillSettlementController@enterdata');
	Route::get('commercial/bank/import_bill_settlement_view', 'Commercial\Bank\ImportBillSettlementController@dataList');


	//------Export Bill Discouting Entry Screen---------//
	Route::get('commercial/bank/export_bill_discounting_entry',
				'Commercial\Bank\BankExportBillDiscountingController@bankExportBillDiscountingEntryView');
	Route::get('commercial/bank/getInvoice',
				'Commercial\Bank\BankExportBillDiscountingController@getInvoice');
	Route::get('commercial/bank/showTable',
				'Commercial\Bank\BankExportBillDiscountingController@showTable');
	Route::post('commercial/bank/entryForm',
				'Commercial\Bank\BankExportBillDiscountingController@entryForm');


	//------Payment Planning---------//

	Route::get('commercial/bank/payment_planning',
				'Commercial\Bank\PaymentPlanningController@paymentPlanningView');
	Route::get('commercial/bank/invoiceID',
				'Commercial\Bank\PaymentPlanningController@getInvoice');
	Route::get('commercial/bank/getExpData',
				'Commercial\Bank\PaymentPlanningController@getExpData');
	Route::post('commercial/bank/postExportBills',
				'Commercial\Bank\PaymentPlanningController@postExportBills');

	Route::get('commercial/bank/getBill',
				'Commercial\Bank\PaymentPlanningController@getBill');
	Route::get('commercial/bank/getImpData',
				'Commercial\Bank\PaymentPlanningController@getImpData');
	Route::post('commercial/bank/postImportBills',
				'Commercial\Bank\PaymentPlanningController@postImportBills');
	Route::get('commercial/bank/showPlanningData',
				'Commercial\Bank\PaymentPlanningController@showPlanningData');
	Route::get('commercial/bank/viewPlanningData',
				'Commercial\Bank\PaymentPlanningController@viewPlanningData');
	Route::get('commercial/bank/editPlanningData/{id}',
				'Commercial\Bank\PaymentPlanningController@editPlanningData');
	Route::get('commercial/bank/deletePlanningData/{id}',
				'Commercial\Bank\PaymentPlanningController@deletePlanningData');
	Route::post('commercial/bank/updatePlanningData',
				'Commercial\Bank\PaymentPlanningController@updatePlanningData');

	// report
	Route::get('commercial/report/hsbcform', 'Commercial\Report\FormController@index');
	Route::get('commercial/report/bankform', 'Commercial\Report\ReportController@index');
	Route::post('commercial/report/pdfcreate', 'Commercial\Report\ReportController@CreatePdf');
	// End

	// route file
	Route::group(['prefix' => 'comm/import','namespace' => 'Commercial\Xinnah\Import'], function(){

		//pass book and volume number entry section

		Route::get('pass-book-and-volume-number', 'PassBookVolumeNumberController@index');
		Route::get('pass-book-and-volume-number-list', 'PassBookVolumeNumberController@listOfPassbookVolume');
		Route::get('pass-book-and-volume-number-list-data', 'PassBookVolumeNumberController@listOfPassbookVolumeData');
		Route::get('passbook-and-volume-number-check', 'PassBookVolumeNumberController@checkDataLoad');
		Route::post('pass-book-and-volume-save', 'PassBookVolumeNumberController@saveData');
		Route::post('pass-book-and-volume-action', 'PassBookVolumeNumberController@actionWise');
		Route::get('pass-book-and-volume-number-search', 'PassBookVolumeNumberController@importDataEntrySearch');
		Route::get('filewise-lcno/{fileId}', 'PassBookVolumeNumberController@fileWiseLcNo');
		Route::get('lcnowise-supplier', 'PassBookVolumeNumberController@lcnoWiseSupplier');

		// import data update section
		Route::group(['prefix' => 'import-data-update'], function(){
			Route::get('consignment/{type}', 'ImportDataUpdateController@index');
			Route::get('consignment/{type}/list', 'ImportDataUpdateController@list');
			Route::get('consignment/{type}/{id}/edit', 'ImportDataUpdateController@edit');
			Route::get('consignment-seas-list-data', 'ImportDataUpdateController@listOfSeaData');
			Route::get('consignment-port-list-data', 'ImportDataUpdateController@listOfPortData');
			Route::post('consignment-sea-port-action-delete', 'ImportDataUpdateController@actionWiseDelete');
			Route::get('filewise-value/{fileId}', 'ImportDataUpdateController@fileWiseValue');
			Route::get('valuewise-package/{valueId}', 'ImportDataUpdateController@valueWisePackage');
			Route::get('consignment-seas-port-search', 'ImportDataUpdateController@ConsignmentSeasPortSearch');
			Route::get('consignment-seas-port-check', 'ImportDataUpdateController@checkDataLoad');
			Route::post('consignment-sea-port-save', 'ImportDataUpdateController@saveData');
		});

		//asset/others pi entry section
		Route::group(['prefix' => 'asset'], function(){
			Route::resource('others-pi-entry', 'AssetOtherPIEntryController');
			Route::get('pi-entry-get-machine-type', 'AssetOtherPIEntryController@getMachineType');
			Route::get('load-data-others-pi-entry', 'AssetOtherPIEntryController@loadData');
			Route::post('others-pi-entry-delete', 'AssetOtherPIEntryController@deleteOthersPi');
		});



	});

	// bill of entry section
	Route::match(['get','post'],'commercial/import/billofentry', 'Commercial\Rubel\BillofEntryController@index');
	Route::post('commercial/import/billofentry_fetchlcsup', 'Commercial\Rubel\BillofEntryController@billofentryFetchlcsup');
	Route::post('commercial/import/billofentry_fetchsup', 'Commercial\Rubel\BillofEntryController@billofentryFetchsup');
	Route::post('commercial/import/billofentry_fetchbtbdata', 'Commercial\Rubel\BillofEntryController@billofentry_fetchBtbData');
	Route::post('commercial/import/save_bill_of_entry', 'Commercial\Rubel\BillofEntryController@saveBillOfEntry');
	Route::get('commercial/import/billofentry_list', 'Commercial\Rubel\BillofEntryController@billofentryList');
	Route::get('commercial/import/billofentry_listData', 'Commercial\Rubel\BillofEntryController@billofentryListData');
	Route::post('commercial/import/billofentry_fetchbillentryform', 'Commercial\Rubel\BillofEntryController@billofentry_fetchBillEntryForm');

	// Import C&F Bill Monitoring
	Route::match(['get','post'],'commercial/import/cf_bill_monitoring', 'Commercial\Rubel\CfBillMonitoringController@index');
	Route::get('commercial/import/cf_bill_monitoring_list', 'Commercial\Rubel\CfBillMonitoringController@cfBillMonitoring_list');
	Route::get('commercial/import/cf_bill_monitoring_list_data', 'Commercial\Rubel\CfBillMonitoringController@cfBillMonitoring_listData');
	Route::post('commercial/import/cf_bill_monitoring_search', 'Commercial\Rubel\CfBillMonitoringController@cfBillMonitoring_Search');
	Route::post('commercial/import/cf_bill_monitoring_shipmode_search', 'Commercial\Rubel\CfBillMonitoringController@cfBillMonitoring_shipmodeSearch');
	Route::post('commercial/import/cf_bill_monitoring_save', 'Commercial\Rubel\CfBillMonitoringController@cfBillMonitoring_save');
	Route::post('commercial/import/cf_bill_monitoring_delete/{id}', 'Commercial\Rubel\CfBillMonitoringController@cfBillMonitoring_delete');
	Route::post('commercial/import/cf_bill_monitoring_update/{id}', 'Commercial\Rubel\CfBillMonitoringController@cfBillMonitoring_update');

	// C&F Expenses air
	Route::match(['get','post'],'commercial/import/cf_expenses', 'Commercial\Rubel\CfExpensesController@index');
	Route::get('commercial/import/cf_expenses_list', 'Commercial\Rubel\CfExpensesController@cfExpenses_list');
	Route::get('commercial/import/cfexpenses_fetchlist', 'Commercial\Rubel\CfExpensesController@cfExpenses_listData');
	Route::post('commercial/import/cfexpenses_update/{id}', 'Commercial\Rubel\CfExpensesController@cfExpenses_updateData');
	Route::post('commercial/import/cfexpenses_save', 'Commercial\Rubel\CfExpensesController@cfExpenses_saveData');
	Route::get('commercial/import/cf_expenses_edit/{id}', 'Commercial\Rubel\CfExpensesController@cfExpenses_edit');
	Route::post('commercial/import/cf_expenses_delete/{id}', 'Commercial\Rubel\CfExpensesController@cfExpenses_delete');
	Route::post('commercial/import/cfexpenses_fetchtransdoc', 'Commercial\Rubel\CfExpensesController@cfExpenses_fetchTransDoc');
	Route::post('commercial/import/cfexpenses_fetchentrydata', 'Commercial\Rubel\CfExpensesController@cfExpenses_fetchEntryData');


	// C&F Expenses sea
	Route::match(['get','post'],'commercial/import/cfExpensesSea', 'Commercial\Rubel\CfExpensesSeaController@index');
	Route::get('commercial/import/cfExpensesSea_list', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_list');
	Route::get('commercial/import/cfexpensesSea_fetchlist', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_listData');
	Route::post('commercial/import/cfexpensesSea_update/{id}', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_updateData');
	Route::post('commercial/import/cfexpensesSea_save', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_saveData');
	Route::get('commercial/import/cfExpensesSea_edit/{id}', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_edit');
	Route::post('commercial/import/cfExpensesSea_delete/{id}', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_delete');
	Route::post('commercial/import/cfexpensesSea_fetchtransdoc', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_fetchTransDoc');
	Route::post('commercial/import/cfexpensesSea_fetchentrydata', 'Commercial\Rubel\CfExpensesSeaController@cfExpensesSea_fetchEntryData');


	// Export L/C Entry
	Route::match(['get','post'],'commercial/export/exportLcEntry', 'Commercial\Rubel\ExportLcEntryController@index');
	Route::get('commercial/export/exportLcEntry_list', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_list');
	Route::post('commercial/export/exportLcEntry_fetchunit', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_fetchunit');
	Route::post('commercial/export/exportLcEntry_fetchentryform', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_fetchentryform');
	Route::post('commercial/export/exportLcEntry_save', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_save');
	Route::get('commercial/export/exportLcEntry_fetchlist', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_listData');
	Route::post('commercial/export/exportLcEntry_delete/{id}', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_delete');
	Route::get('commercial/export/exportLcEntry_edit/{id}', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_edit');
	Route::post('commercial/export/exportLcEntry_delete/{id}', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_delete');
	Route::post('commercial/export/exportLcEntry_update/{id}', 'Commercial\Rubel\ExportLcEntryController@exportLcEntry_update');

	// ELC File Close Entry
	Route::match(['get','post'],'commercial/export/elcFileClose', 'Commercial\Rubel\ElcFileCloseController@index');
	Route::post('commercial/export/elcFileClose_save', 'Commercial\Rubel\ElcFileCloseController@elcFileClose_save');
	Route::post('commercial/export/elcFileClose_checkExist', 'Commercial\Rubel\ElcFileCloseController@elcFileClose_checkExist');

	// Export Fabric Consumption Entry
	Route::match(['get','post'],'commercial/export/expFabricConsEntry', 'Commercial\Rubel\ExpFabricConsEntryController@index');
	Route::post('commercial/export/expFabricConsEntry_save', 'Commercial\Rubel\ExpFabricConsEntryController@expFabricConsEntry_save');
	Route::get('commercial/export/expFabricConsEntry_list', 'Commercial\Rubel\ExpFabricConsEntryController@expFabricConsEntry_list');
	Route::post('commercial/export/expFabricConsEntry_fetchunitinvoice', 'Commercial\Rubel\ExpFabricConsEntryController@expFabricConsEntry_fetchunitinvoice');
	Route::post('commercial/export/expFabricConsEntry_fetchentryform', 'Commercial\Rubel\ExpFabricConsEntryController@expFabricConsEntry_fetchentryform');
	Route::get('commercial/export/expFabricConsEntry_fetchrow', 'Commercial\Rubel\ExpFabricConsEntryController@expFabricConsEntry_fetchrow');
	Route::post('commercial/export/expFabricConsEntry_fetchinvdate_qty', 'Commercial\Rubel\ExpFabricConsEntryController@expFabricConsEntry_fetchinvdate_qty');

	Route::post('commercial/export/export_fabric_cons_list','Commercial\Rubel\ExpFabricConsEntryController@exportFabricConsList');

	// Freight Charge
	Route::get('commercial/export/freight_charge', 'Commercial\Rubel\FreightChargeController@index');
	Route::post('commercial/export/ajax_freight_charge_loadtr', 'Commercial\Rubel\FreightChargeController@ajaxFreightChargeLoadtr');
	Route::post('commercial/export/ajax_freight_charge_master_data', 'Commercial\Rubel\FreightChargeController@ajaxFreightChargeMasterData');
	Route::post('commercial/export/freight_charge_fetchinvno', 'Commercial\Rubel\FreightChargeController@freightChargeFetchinvno');
	Route::post('commercial/export/freight_charge_save', 'Commercial\Rubel\FreightChargeController@freightChargeSave');
	Route::get('commercial/export/freight_charge_list_ajax', 'Commercial\Rubel\FreightChargeController@freightChargeList');
	Route::get('commercial/export/freight_charge_list', 'Commercial\Rubel\FreightChargeController@getFreightChargeList');
	Route::get('commercial/export/freight_charge_delete/{id}', 'Commercial\Rubel\FreightChargeController@freightChargeDelete');

	// Export Bill (Sea)
	Route::match(['get','post'],'commercial/export/export_bill_sea', 'Commercial\Rubel\ExportBillSeaController@index');
	Route::get('commercial/export/export_bill_sea_list', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_list');
	Route::get('commercial/export/export_bill_sea_fetchlist', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_listData');
	Route::post('commercial/export/export_bill_sea_update/{id}', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_updateData');
	Route::post('commercial/export/export_bill_sea_save', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_saveData');
	Route::get('commercial/export/export_bill_sea_edit/{id}', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_edit');
	Route::post('commercial/export/export_bill_sea_delete/{id}', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_delete');
	Route::post('commercial/export/export_bill_sea_fetchinvno', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_fetchInvNo');
	Route::post('commercial/export/export_bill_sea_fetchentrydata', 'Commercial\Rubel\ExportBillSeaController@exportBillSea_fetchEntryData');

	// Export Bill (Air)
	Route::match(['get','post'],'commercial/export/export_bill_air', 'Commercial\Rubel\ExportBillAirController@index');
	Route::get('commercial/export/export_bill_air_list', 'Commercial\Rubel\ExportBillAirController@exportBillAir_list');
	Route::get('commercial/export/export_bill_air_fetchlist', 'Commercial\Rubel\ExportBillAirController@exportBillAir_listData');
	Route::post('commercial/export/export_bill_air_update/{id}', 'Commercial\Rubel\ExportBillAirController@exportBillAir_updateData');
	Route::post('commercial/export/export_bill_air_save', 'Commercial\Rubel\ExportBillAirController@exportBillAir_saveData');
	Route::get('commercial/export/export_bill_air_edit/{id}', 'Commercial\Rubel\ExportBillAirController@exportBillAir_edit');
	Route::post('commercial/export/export_bill_air_delete/{id}', 'Commercial\Rubel\ExportBillAirController@exportBillAir_delete');
	Route::post('commercial/export/export_bill_air_fetchinvno', 'Commercial\Rubel\ExportBillAirController@exportBillAir_fetchInvNo');
	Route::post('commercial/export/export_bill_air_fetchentrydata', 'Commercial\Rubel\ExportBillAirController@exportBillAir_fetchEntryData');

	// Cash Incentive
	Route::get('commercial/export/cash_incentive', 'Commercial\Rubel\CashIncentiveController@index');
	Route::get('commercial/export/cash_incentivelist', 'Commercial\Rubel\CashIncentiveController@invoiceList');
	Route::post('commercial/export/ajax_cash_incentive_loadtr', 'Commercial\Rubel\CashIncentiveController@ajaxCashIncentiveLoadtr');
	Route::post('commercial/export/ajax_cash_incentive_master_data', 'Commercial\Rubel\CashIncentiveController@ajaxCashIncentiveMasterData');
	Route::post('commercial/export/cash_incentive_fetchinvno', 'Commercial\Rubel\CashIncentiveController@cashIncentiveFetchinvno');
	Route::post('commercial/export/cash_incentive_save', 'Commercial\Rubel\CashIncentiveController@cashIncentiveSave');


	// Export bill
	Route::resource('commercial/export/exportbill','Commercial\Export\Exportbill\ExportbillController');
	Route::get('commercial/export/invoiceno/{id}','Commercial\Export\Exportbill\ExportbillController@invoiceNo');
	Route::get('commercial/export/invoicedata/{id}','Commercial\Export\Exportbill\ExportbillController@invoiceData');
	Route::get('commercial/export/invoicedatamore/{id}','Commercial\Export\Exportbill\ExportbillController@invoiceDataMore');


	Route::get('commercial/import/pi/pi_forwarding/edit/{id}', 'Commercial\Import\PI\PiForwardingController@edit');

	Route::post('commercial/import/pi/pi-forwarding-update', 'Commercial\Import\PI\PiForwardingController@update');
	Route::get('commercial/import/pi/pi-forwarding-list', 'Commercial\Import\PI\PiForwardingController@showList');
	Route::get('commercial/import/pi/view/{pi_id}', 'Commercial\Import\PI\PiForwardingController@view');

	Route::get('commercial/import/pi/pi_forwarding/cancel_close_info', 'Commercial\Import\PI\PiForwardingController@cancelCloseInfo');

	Route::get('commercial/import/pi/pi_forwarding/pi_master_info', 'Commercial\Import\PI\PiForwardingController@piMasterInfo');
	Route::post('commercial/import/pi/pi_forwarding/check-forward-pi', 'Commercial\Import\PI\PiForwardingController@CheckForwardPi');




	Route::group(['prefix' => 'commercial/query/','namespace' => 'Commercial\Query'], function(){
		//home
		Route::get('/', 'QueryController@commercialQuery');

		//salescontract
		Route::get('sales_contract', 'SalesContractQueryController@index');
		Route::get('sales_contract_unit', 'SalesContractQueryController@salescontractUnits');
		Route::get('sales_contract_list_unit_wise', 'SalesContractQueryController@salescontractUnitBuyerWise');
		Route::get('salescontract_list', 'SalesContractQueryController@salescontractList');
		Route::get('sales_contract_buyer', 'SalesContractQueryController@salescontractBuyers');
		Route::get('sales_contract_list_buyer_wise', 'SalesContractQueryController@salescontractUnitBuyerWise');
		Route::get('print_all_units', 'SalesContractQueryController@printUnitSC');
		Route::get('print_all_buyers', 'SalesContractQueryController@printBuyerSC');


		//shipment
		Route::get('comm_shipment_query', 'ShipmentQueryController@commShipmentQuery');
		Route::get('comm_shipment_query_unit', 'ShipmentQueryController@commShipmentQueryUnit');
		Route::get('comm_shipment_query_buyer', 'ShipmentQueryController@commShipmentQueryBuyer');
		Route::get('comm_shipment_query_supplier', 'ShipmentQueryController@commShipmentQuerySupplier');
		Route::get('comm_shipment_query_ship', 'ShipmentQueryController@commShipmentQueryShipment');
		Route::get('comm_shipment_query_listship', 'ShipmentQueryController@commShipmentQueryListShipment');
		Route::post('comm_shipment_query_print_page', 'ShipmentQueryController@print');


	 });


	//--EXPORT-Sales Contract



	//file profile

	Route::get('commercial/export/file_profile/{file_id}/{sc_id}', 'Commercial\Export\ExportLc\FileProfileController@fileProfileView');
	Route::get('commercial/export/file_profile/btb_data', 'Commercial\Export\ExportLc\FileProfileController@btbData');

	// setup
	Route::resource('commercial/setup/bank_account_type', 'Commercial\Setup\BankAccountTypeController');
    Route::resource('commercial/setup/btb_from_date', 'Commercial\Setup\BtbFromDateController');
    Route::resource('commercial/setup/buyer_address', 'Commercial\Setup\BuyerAddressController');
    Route::resource('commercial/setup/cash_incentive_country', 'Commercial\Setup\CashIncentiveCountryController');
    Route::resource('commercial/setup/cnf_agent', 'Commercial\Setup\CnfAgentController');
    Route::resource('commercial/setup/cnf_agent_contact', 'Commercial\Setup\CnfAgentContactController');
    Route::resource('commercial/setup/courier_service_name', 'Commercial\Setup\CourierServiceNameController');
    Route::resource('commercial/setup/currency', 'Commercial\Setup\CurrencyController');
    Route::resource('commercial/setup/export_hub_name', 'Commercial\Setup\ExportHubNameController');
    Route::resource('commercial/setup/inco_term', 'Commercial\Setup\IncoTermController');
    Route::resource('commercial/setup/insurance_company_name', 'Commercial\Setup\InsuranceCompanyNameController');
    Route::resource('commercial/setup/lc_payment_type', 'Commercial\Setup\LcPaymentTypeController');
    Route::resource('commercial/setup/lc_type', 'Commercial\Setup\LcTypeController');
    Route::resource('commercial/setup/passbook_volume', 'Commercial\Setup\PassbookVolumeController');

// });
