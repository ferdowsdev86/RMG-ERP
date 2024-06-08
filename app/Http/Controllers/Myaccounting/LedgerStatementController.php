<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;
use \App\Models\PmsModels\Accounts\FiscalYearClosingLedger;

use App,DB;
use App\Models\Hr\Unit;
use Illuminate\Support\Facades\Auth;

class LedgerStatementController extends Controller
{
    public function search(Request $request){
        $qry = getAllGroupAndLedgers2($request->term);
        return $qry;
        return chartOfAccountsOptions2($qry['groups2'], 0, 1, $qry);
    }

    public function index()
    {
        $title = 'Report - Ledger Statement';

        $chart_of_account_id = request()->has('chart_of_account_id') ? request()->get('chart_of_account_id') : 0;
        $hr_unit_id = request()->has('hr_unit_id') ? request()->get('hr_unit_id') : 0;
        $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
        $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
        $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
        $account = ChartOfAccount::find($chart_of_account_id);

        $entries = [];
        $opening_balance = 0;
        if(request()->has('chart_of_account_id')){

            $fiscalYear = FiscalYear::where('start', '<=', $from)->where('end', '>=', $to)->orderBy('id', 'desc')->first();
            $all = getAllGroupAndLedgers();
            $activeFiscalYear = getActiveFiscalYear(auth()->user()->costCentre->company_id);

            $entryItems = EntryItem::with([
                'entry.exchangeRate'
            ])
            ->whereHas('entry', function($query) use($fiscalYear){
                return $query->where('date', '>=', $fiscalYear->start);
            })
            ->whereHas('entry', function($query) use($from){
                return $query->where('date', '<=', $from);
            })
            ->whereHas('entry', function($query) use($activeFiscalYear){
                return $query->where('fiscal_year_id', $activeFiscalYear->id);
            })
            ->get();

            $carryForwarded = FiscalYearClosingLedger::with([
                'fiscalYearClosing.exchangeRate',
                'chartOfAccount'
            ])
            ->whereHas('FiscalYearClosing', function($query) use($activeFiscalYear){
                return $query->where('to_fiscal_year_id', $activeFiscalYear->id);
            })->get();

            $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
            ->whereHas('entries.items', function($query) use($entryItems){
                return $query->whereIn('id', $entryItems->pluck('id')->toArray());
            })
            ->get();

            $opening_balance = ledgerClosingBalance($account->accountGroup, $account, $fiscalYear->start, date('Y-m-d', strtotime($from.' -1 days')), $currency_id, $exchangeRates, $entryItems, $all, auth()->user()->costCentre->company_id, $activeFiscalYear->id);

            $entries = Entry::with([
                'entryType',
                'items.chartOfAccount.accountGroup.accountClass',
                'items.costCentre.unit',
                'exchangeRate.currency'
            ])
            ->whereBetween('date', [$from, $to])
            ->whereHas('items', function($query) use($chart_of_account_id){
                return $query->where('chart_of_account_id', $chart_of_account_id);
            })
            ->when($hr_unit_id > 0, function($q) use ($hr_unit_id){
                $q->whereHas('items.costCentre.unit', function($query) use($hr_unit_id){
                    return $query->where('hr_unit_id', $hr_unit_id);
                });
            })
            ->orderBy('date','asc')
            ->get();
        }

        try {
            $data = [
                'title' => $title,
                'chart_of_account_id' => $chart_of_account_id,
                'from' => $from,
                'to' => $to,
                'accountDefaultSettings' => accountDefaultSettings(),
                'account' => $account,
                'opening_balance' => $opening_balance,
                'currency' => Currency::find($currency_id),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'entries' => $entries,
                'units' => Unit::select('hr_unit_name', 'hr_unit_id')->where('hr_unit_id','<>',5)->get()
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.ledgerStatements.pdf', $data, $title, $title, 'a4', 'L');
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.ledgerStatements.report', $data);
            }

            return view('accounting.backend.pages.reports.ledgerStatements.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
