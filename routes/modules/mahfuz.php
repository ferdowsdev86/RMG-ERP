<?php


// Bank Account Type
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