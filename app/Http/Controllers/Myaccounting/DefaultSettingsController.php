<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\AccountDefaultSettings;
use \App\Models\PmsModels\Accounts\CurrencyType;

use App,DB;
use Illuminate\Support\Facades\Auth;

class DefaultSettingsController extends Controller
{
    public function index()
    {
        try {
            $all = getAllGroupAndLedgers();
            $data = [
                'title' => 'Accounts Default Settings',
                'accountDefaultSettings' => accountDefaultSettings(),
                'accountGroupOptions' => accountGroupOptions([], 0, 0, $all),
                'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, $all),
                'currencyTypes' => CurrencyType::all(),
            ];
            return view('accounting.backend.pages.settings', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        try{
            $settings = AccountDefaultSettings::findOrFail(1);
            $settings->fill($request->all());
            $settings->save();

            return $this->backWithSuccess("Account Default Settings have been updated.",);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
