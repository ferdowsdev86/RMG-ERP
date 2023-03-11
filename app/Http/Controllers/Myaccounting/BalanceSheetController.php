<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class BalanceSheetController extends Controller
{
    public function index()
    {
        $title = 'Report - Balance Sheet';
        $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
        $from = request()->has('from') ? request()->get('from') : false;
        $to = request()->has('to') ? request()->get('to') : false;

        $assets = '';
        $liabilities = '';
        if($from){
            $assetGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [1])->get();
            $liabilityGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [2, 3])->get();
            $all = getAllGroupAndLedgers();

            $entryItems = EntryItem::with([
                'entry.exchangeRate'
            ])
            ->when($from, function($query) use($from){
                return $query->whereHas('entry', function($query) use($from){
                    return $query->where('date', '>=', $from);
                });
            })
            ->when($to, function($query) use($to){
                return $query->whereHas('entry', function($query) use($to){
                    return $query->where('date', '<=', $to);
                });
            })->get();

            $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
            ->whereHas('entries.items', function($query) use($entryItems){
                return $query->whereIn('id', $entryItems->pluck('id')->toArray());
            })
            ->get();

            if($assetGroups->count() > 0){
                foreach($assetGroups as $key => $group){
                    $assets .= balanceSheet($group, request()->get('from'), request()->get('to'), request()->get('currency_id'), 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all);
                }
                
            }

            if($liabilityGroups->count() > 0){
                foreach($liabilityGroups as $key => $group){
                    $liabilities .= balanceSheet($group, request()->get('from'), request()->get('to'), request()->get('currency_id'), 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all);
                }
            }
        }

        try {
            $data = [
                'title' => $title,
                'accountDefaultSettings' => accountDefaultSettings(),
                'assetGroups' => isset($assetGroups) ? $assetGroups : [],
                'liabilityGroups' => isset($liabilityGroups) ? $liabilityGroups : [],
                'currencyTypes' => CurrencyType::with('currencies')->get(),
                'currency' => Currency::find(request()->get('currency_id')),
                'assets' => $assets,
                'liabilities' => $liabilities
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.balanceSheet.pdf', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.balanceSheet.report', $data);
            }

            return view('accounting.backend.pages.reports.balanceSheet.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
