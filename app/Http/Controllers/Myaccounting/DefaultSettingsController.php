<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\AccountDefaultSettings;
use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\AccountClass;

use App,DB;
use Illuminate\Support\Facades\Auth;

class DefaultSettingsController extends Controller
{
    public function index()
    {
        try {
            $all = getAllGroupAndLedgers();
            $accountDefaultSettings = accountDefaultSettings();
            $data = [
                'title' => 'Accounts Default Settings',
                'accountDefaultSettings' => $accountDefaultSettings,
                'accountGroupOptions' => accountGroupOptions([], 0, 0, $all),
                'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, $all),
                'currencyTypes' => CurrencyType::all(),
                'classes' => AccountClass::all(),
                'balanceSheetItems' => isset(json_decode($accountDefaultSettings['balance_sheet_items'], true)[0]) ? json_decode($accountDefaultSettings['balance_sheet_items'], true) : [],
                'profitLossItems' => isset(json_decode($accountDefaultSettings['profit_loss_items'], true)[0]) ? json_decode($accountDefaultSettings['profit_loss_items'], true) : [],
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
            $settings->balance_sheet_items = json_encode(isset($request->balance_sheet_items) ? $request->balance_sheet_items : []);
            $settings->profit_loss_items = json_encode(isset($request->profit_loss_items) ? $request->profit_loss_items : []);
            $settings->save();

            return $this->backWithSuccess("Account Default Settings have been updated.",);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
