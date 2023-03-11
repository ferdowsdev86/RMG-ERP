<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App, DB;
use Illuminate\Support\Facades\Auth;

class TrialBalanceController extends Controller
{
    public function index()
    {
        $title = 'Report - Trial Balance';

        try {
            $fiscalYear = FiscalYear::where('closed', 0)->first();
            $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
            $accountDefaultSettings = accountDefaultSettings();
            
            $trialBalance = '';
            if(request()->has('report_type')){
                $all = getAllGroupAndLedgers();

                $entryItems = EntryItem::with([
                    'entry.exchangeRate'
                ])
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '>=', $fiscalYear->start);
                })
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '<=', $fiscalYear->end);
                })
                ->get();

                $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
                ->whereHas('entries.items', function($query) use($entryItems){
                    return $query->whereIn('id', $entryItems->pluck('id')->toArray());
                })
                ->get();
                $groups = AccountGroup::doesntHave('parent')->get();
                if($groups->count() > 0){
                    foreach($groups as $key => $group){
                        $trialBalance .= trialbalance($group, $fiscalYear->start, $fiscalYear->end, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all);
                    }
                }
            }

            $data = [
                'title' => $title,
                'fiscalYear' => $fiscalYear,
                'accountDefaultSettings' => $accountDefaultSettings,
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'currency' => Currency::find($currency_id),
                'trialBalance' => $trialBalance,
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.trialBalance.pdf', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.trialBalance.report', $data);
            }

            return view('accounting.backend.pages.reports.trialBalance.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }


    public function onlyWithClosingBalance()
    {
        $title = 'Report - Trial Balance (Balance)';

        try {
            $fiscalYear = FiscalYear::where('closed', 0)->first();
            $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;

            $accountDefaultSettings = accountDefaultSettings();
            
            $trialBalance = '';
            if(request()->has('report_type')){
                $all = getAllGroupAndLedgers();

                $entryItems = EntryItem::with([
                    'entry.exchangeRate'
                ])
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '>=', $fiscalYear->start);
                })
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '<=', $fiscalYear->end);
                })
                ->get();

                $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
                ->whereHas('entries.items', function($query) use($entryItems){
                    return $query->whereIn('id', $entryItems->pluck('id')->toArray());
                })
                ->get();
                $groups = AccountGroup::doesntHave('parent')->get();
                if($groups->count() > 0){
                    foreach($groups as $key => $group){
                        $trialBalance .= trialbalanceOnlyClosingBalance($group, $fiscalYear->start, $fiscalYear->end, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all);
                    }
                }
            }

            $data = [
                'title' => $title,
                'fiscalYear' => $fiscalYear,
                'accountDefaultSettings' => $accountDefaultSettings,
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'currency' => Currency::find($currency_id),
                'trialBalance' => $trialBalance,
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.trialBalance.onlyWithClosingBalancePDF', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.trialBalance.onlyWithClosingBalanceReport', $data);
            }

            return view('accounting.backend.pages.reports.trialBalance.onlyWithClosingBalance', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
