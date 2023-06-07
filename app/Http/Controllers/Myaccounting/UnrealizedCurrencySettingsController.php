<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\UnrealizedCurrencyEventSetting;
use \App\Models\PmsModels\Accounts\ChartOfAccount;

use App,DB;
use Illuminate\Support\Facades\Auth;

class UnrealizedCurrencySettingsController extends Controller
{
    public function index()
    {
        try {
            $data = [
                'title' => 'Unrealized Currency Settings',
                'unrealizedCurrencyEventSettings' => unrealizedCurrencyEventSettings(),
                'ledgers' => ChartOfAccount::with([
                    'accountGroup'
                ])->orderBy('code', 'asc')->get()
            ];
            return view('accounting.backend.pages.unrealizedCurrencyEvaluation.settings', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        try{
            $settings = UnrealizedCurrencyEventSetting::findOrFail(1);
            $settings->fill($request->all());
            $settings->asset_ledgers = json_encode(isset($request->asset_ledgers) ? $request->asset_ledgers : []);
            $settings->liability_ledgers = json_encode(isset($request->liability_ledgers) ? $request->liability_ledgers : []);
            $settings->save();

            return $this->backWithSuccess("Unrealized Currency Event Setting have been updated.",);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
