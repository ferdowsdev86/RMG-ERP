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

use App,DB;
use Illuminate\Support\Facades\Auth;

class ProfitLossController extends Controller
{
    public function index()
    {
        $title = 'Trading and Profit & Loss Statement';
        $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
        $from = request()->has('from') ? request()->get('from') : false;
        $to = request()->has('to') ? request()->get('to') : false;

        $incomes = '';
        $expenses = '';
        if($from){
            $incomeGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [4])->get();
            $expenseGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [5])->get();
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

            if($incomeGroups->count() > 0){
                foreach($incomeGroups as $key => $group){
                    $incomes .= balanceSheet($group, request()->get('from'), request()->get('to'), request()->get('currency_id'), 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all);
                }
                
            }

            if($expenseGroups->count() > 0){
                foreach($expenseGroups as $key => $group){
                    $expenses .= balanceSheet($group, request()->get('from'), request()->get('to'), request()->get('currency_id'), 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all);
                }
            }
        }

        try {
            $data = [
                'title' => $title,
                'accountDefaultSettings' => accountDefaultSettings(),
                'incomeGroups' => isset($incomeGroups) ? $incomeGroups : [],
                'expenseGroups' => isset($expenseGroups) ? $expenseGroups : [],
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'currency' => Currency::find($currency_id),
                'incomes' => $incomes,
                'expenses' => $expenses
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.profitLoss.pdf', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.profitLoss.report', $data);
            }

            return view('accounting.backend.pages.reports.profitLoss.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
